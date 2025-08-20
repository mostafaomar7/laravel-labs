<?php

use App\Http\Controllers\CommentContoller;
use App\Http\Controllers\TrashController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::get('/',[PostController::class,'index'])->name('posts.index');

Route::resource('posts', PostController::class);

Route::post('/posts/{post}/comments', [CommentContoller::class, 'addComment'])->name('posts.comments');

Route::get('/trash', [TrashController::class, 'trash'])->name('trash');
Route::post('/trash/{id}/restore', [TrashController::class, 'restore'])->name('trash.restore');
Route::delete('/trash/{id}/force-delete', [TrashController::class, 'forceDelete'])->name('trash.forceDelete');
