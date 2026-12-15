<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TagController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {

    // Project routes
    Route::resource('projects', ProjectController::class);

    // Task routes
    Route::resource('projects.tasks', TaskController::class);

    // Display tasks assigned to the authenticated user.
    Route::get('/my-tasks', [TaskController::class, 'myTasks'])
    ->name('tasks.my-tasks');

    // Tag resource routes (accessible to all authenticated users).
      Route::resource('tags', TagController::class)
        ->except(['show']);

    // Allow an assigned user to update only the task status.
    Route::patch(
    '/projects/{project}/tasks/{task}/status',
    [TaskController::class, 'updateStatus']
    )->name('projects.tasks.update-status');


});

require __DIR__.'/auth.php';
