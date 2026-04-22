<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NoteController;
Route::get('/', function () {
    return view('notes.create');
});
Route::resource('notes', NoteController::class);