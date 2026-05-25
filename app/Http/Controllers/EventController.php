<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventComment;
use App\Models\EventReaction;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::with('user', 'comments', 'reactions')
            ->whereMonth('starts_at', now()->month)
            ->whereYear('starts_at', now()->year)
            ->orderBy('starts_at')
            ->get();
        
        return view('calendar.index', compact('events'));
    }
    
    public function create()
    {
        return view('calendar.create');
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'starts_at' => 'required|date',
            'ends_at' => 'nullable|date|after:starts_at',
        ]);
        
        Event::create([
            'user_id' => auth()->id(),
            'title' => $validated['title'],
            'description' => $validated['description'],
            'starts_at' => $validated['starts_at'],
            'ends_at' => $validated['ends_at'],
        ]);
        
        return redirect()->route('calendar.index')->with('success', 'Event created');
    }
    
    public function show($id)
    {
        $event = Event::with(['user', 'comments.user', 'reactions.user'])->findOrFail($id);
        return view('calendar.show', compact('event'));
    }
    
    public function edit($id)
    {
        $event = Event::findOrFail($id);
        return view('calendar.edit', compact('event'));
    }
    
    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'starts_at' => 'required|date',
            'ends_at' => 'nullable|date|after:starts_at',
        ]);
        
        $event->update($validated);
        
        return redirect()->route('calendar.index')->with('success', 'Event updated');
    }
    
    public function destroy($id)
    {
        $event = Event::findOrFail($id);
        $event->delete();
        
        return redirect()->route('calendar.index')->with('success', 'Event deleted');
    }
}

class EventCommentController extends Controller
{
    public function store(Request $request, $eventId)
    {
        $event = Event::findOrFail($eventId);
        
        $validated = $request->validate([
            'content' => 'required|string|max:1000',
        ]);
        
        EventComment::create([
            'event_id' => $event->id,
            'user_id' => auth()->id(),
            'content' => $validated['content'],
        ]);
        
        return redirect()->back();
    }
    
    public function destroy($id)
    {
        $comment = EventComment::findOrFail($id);
        $comment->delete();
        
        return redirect()->back();
    }
}

class EventReactionController extends Controller
{
    public function toggle($eventId)
    {
        $event = Event::findOrFail($eventId);
        $userId = auth()->id();
        
        $existing = EventReaction::where('event_id', $event->id)
            ->where('user_id', $userId)
            ->first();
        
        if ($existing) {
            $existing->delete();
            $message = 'Reaction removed';
        } else {
            EventReaction::create([
                'event_id' => $event->id,
                'user_id' => $userId,
                'type' => 'like',
            ]);
            $message = 'Reaction added';
        }
        
        if (request()->ajax()) {
            return response()->json(['message' => $message]);
        }
        
        return redirect()->back();
    }
}
