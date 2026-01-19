<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Home');

});

Route::get('/helpdesk', function () {
    return Inertia::render('Helpdesk'); // This maps to Helpdesk.vue
})->name('helpdesk');


Route::resource('tasks', TaskController::class)->only([
    'index', 'create', 'store', 'show'
])->names([
    'index' => 'task.index',
    'create' => 'task.create',
    'store' => 'task.store',
    'show' => 'task.show',
]);



Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
