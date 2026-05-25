<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

require __DIR__.'/auth.php';

// Profile Routes
use App\Http\Controllers\ProfileController;

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

Route::get('/profile/{user}', [ProfileController::class, 'show'])->name('profile.show');

// Wall Routes
use App\Http\Controllers\PostController;

Route::get('/wall', [PostController::class, 'index'])->name('wall.index');
Route::post('/posts', [PostController::class, 'store'])->name('posts.store')->middleware('auth');
Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

// Media Routes
use App\Http\Controllers\MediaController;

Route::middleware('auth')->group(function () {
    Route::get('/media/{folder?}', [MediaController::class, 'index'])->name('media.index');
    Route::post('/media', [MediaController::class, 'store'])->name('media.store');
    Route::post('/media/folder', [MediaController::class, 'createFolder'])->name('media.folder.create');
    Route::get('/media/file/{id}', [MediaController::class, 'show'])->name('media.show');
    Route::get('/media/file/{id}/download', [MediaController::class, 'download'])->name('media.download');
    Route::delete('/media/{id}', [MediaController::class, 'destroy'])->name('media.destroy');
    Route::patch('/media/{id}', [MediaController::class, 'rename'])->name('media.rename');
});

// Calendar Routes
use App\Http\Controllers\EventController;
use App\Http\Controllers\EventCommentController;
use App\Http\Controllers\EventReactionController;

Route::get('/calendar', [EventController::class, 'index'])->name('calendar.index');
Route::middleware('auth')->group(function () {
    Route::get('/calendar/events/create', [EventController::class, 'create'])->name('calendar.events.create');
    Route::post('/calendar/events', [EventController::class, 'store'])->name('calendar.events.store');
    Route::get('/calendar/events/{event}/edit', [EventController::class, 'edit'])->name('calendar.events.edit');
    Route::patch('/calendar/events/{event}', [EventController::class, 'update'])->name('calendar.events.update');
    Route::delete('/calendar/events/{event}', [EventController::class, 'destroy'])->name('calendar.events.destroy');
    Route::post('/calendar/events/{event}/comments', [EventCommentController::class, 'store'])->name('calendar.events.comments.store');
    Route::post('/calendar/events/{event}/reactions', [EventReactionController::class, 'toggle'])->name('calendar.events.reactions.toggle');
});
Route::get('/calendar/events/{event}', [EventController::class, 'show'])->name('calendar.events.show');
Route::delete('/calendar/comments/{comment}', [EventCommentController::class, 'destroy'])->name('calendar.comments.destroy');
