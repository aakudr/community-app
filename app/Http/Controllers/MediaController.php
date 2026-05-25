namespace App\Http\Controllers;

use App\Models\MediaFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function index($folder = 'root')
    {
        $folders = MediaFile::select('folder')->distinct()->pluck('folder');
        $files = MediaFile::where('folder', $folder)->latest()->paginate(20);
        
        return view('media.index', compact('files', 'folder', 'folders'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpeg,png,gif,webp,mp4,webm|max:20480',
            'folder' => 'nullable|string|alpha_dash',
        ]);
        
        $file = $request->file('file');
        $folder = $request->input('folder', 'root');
        
        $path = $file->store('media/' . $folder, 'public');
        
        MediaFile::create([
            'user_id' => auth()->id(),
            'filename' => basename($path),
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'path' => $path,
            'folder' => $folder,
        ]);
        
        return redirect()->route('media.index', $folder)->with('success', 'File uploaded successfully');
    }
    
    public function createFolder(Request $request)
    {
        $request->validate([
            'name' => 'required|string|alpha_dash|max:50',
        ]);
        
        // Folders are virtual - they're just strings in the media_files table
        // This validates the folder name for future uploads
        
        return redirect()->route('media.index', $request->name)->with('success', 'Folder created');
    }
    
    public function show($id)
    {
        $file = MediaFile::findOrFail($id);
        return view('media.show', compact('file'));
    }
    
    public function download($id)
    {
        $file = MediaFile::findOrFail($id);
        
        return Storage::disk('public')->download($file->path, $file->original_name);
    }
    
    public function destroy($id)
    {
        $file = MediaFile::findOrFail($id);
        
        Storage::disk('public')->delete($file->path);
        $file->delete();
        
        return redirect()->route('media.index', $file->folder)->with('success', 'File deleted');
    }
    
    public function rename(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
        
        $file = MediaFile::findOrFail($id);
        $file->update(['original_name' => $request->name]);
        
        return redirect()->back()->with('success', 'File renamed');
    }
}
