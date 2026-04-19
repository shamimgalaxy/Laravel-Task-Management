<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MyTaskController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\CandidateAuthController;


Route::get('/dashboard', function () {
    return view('admin.home.index');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Category routes
Route::get('/category/add', [CategoryController::class, 'add'])->name('category.add');
Route::post('/category/new', [CategoryController::class, 'create'])->name('category.create');
Route::get('/category/manage', [CategoryController::class, 'manage'])->name('category.manage');
Route::get('/category/edit/{id}', [CategoryController::class, 'edit'])->name('category.edit');
Route::post('/category/update/{id}', [CategoryController::class, 'update'])->name('category.update');
Route::get('/category/delete/{id}', [CategoryController::class, 'delete'])->name('category.delete');

// Task routes
Route::get('/task/add', [TaskController::class, 'add'])->name('task.add');
Route::post('/task/new', [TaskController::class, 'create'])->name('task.create');
Route::get('/task/manage', [TaskController::class, 'manage'])->name('task.manage');
Route::get('/task/edit/{id}', [TaskController::class, 'edit'])->name('task.edit');
Route::post('/task/update/{id}', [TaskController::class, 'update'])->name('task.update');
Route::get('/task/delete/{id}', [TaskController::class, 'delete'])->name('task.delete');

// Submission routes

Route::get('/submission/manage', [SubmissionController::class, 'manage'])->name('submission.manage');
Route::get('/submission/approve/{id}', [SubmissionController::class, 'approve'])->name('submission.approve');
Route::get('/submission/reject/{id}', [SubmissionController::class, 'reject'])->name('submission.reject');

//  user task browsing
Route::get('/', [MyTaskController::class, 'index'])->name('home');
Route::get('/task-category/{id}', [MyTaskController::class, 'category'])->name('task-category');
Route::get('/task-detail/{id}', [MyTaskController::class, 'detail'])->name('task-detail');



//  Login/Register Page
Route::get('/candidate/login', [CandidateAuthController::class, 'showLogin'])->name('candidate.login.form');
Route::get('/candidate/register', [CandidateAuthController::class, 'index'])->name('candidate.register.form'); 


Route::post('/candidate/login', [CandidateAuthController::class, 'login'])->name('candidate.login');
Route::post('/candidate/register', [CandidateAuthController::class, 'register'])->name('candidate.register');


Route::middleware('candidate')->group(function () {
    Route::get('/candidate/dashboard', [SubmissionController::class, 'dashboard'])->name('candidate.dashboard');
    Route::get('/candidate/profile', [CandidateAuthController::class, 'profile'])->name('candidate.profile');
    Route::get('/candidate/logout', [CandidateAuthController::class, 'logout'])->name('candidate.logout');
    Route::post('/submit-task/{id}', [SubmissionController::class, 'submitTask'])->name('submit.task'); 





Route::get('/submission/all', [SubmissionController::class, 'manage'])->name('admin.all');

Route::get('/submission/detail/{id}', [SubmissionController::class, 'detail'])->name('submission.detail');
Route::get('/submission/edit/{id}', [SubmissionController::class, 'edit'])->name('submission.edit');



Route::post('/submission/update/{id}', [SubmissionController::class, 'update'])->name('submission.update');
Route::delete('/submission/delete/{id}', [SubmissionController::class, 'delete'])->name('submission.delete');

});


require __DIR__.'/auth.php';