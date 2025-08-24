<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\JobController;
use App\Http\controllers\Admin\JobApprovalController;
Route::get('/jobs/search',[JobController::class,'search'])->name('jobs.search');
Route::put('/jobs/{job}/approve', [JobApprovalController::class,'approve'])->name('jobs.approve')
->middleware(['auth', 'isAdmin']);
Route::put('/jobs/{job}/reject', [JobApprovalController::class,'reject'])->name('jobs.reject')
->middleware(['auth', 'isAdmin']);
Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/create', [JobController::class, 'create'])
    ->middleware(['auth', 'isEmployer'])->name('jobs.create');
Route::post('/jobs', [JobController::class, 'store'])
    ->middleware(['auth', 'isEmployer'])->name('jobs.store');
Route::get('/jobs/{job}', [JobController::class, 'show'])->name('jobs.show');
Route::get('/jobs/{job}/edit', [JobController::class, 'edit'])
    ->middleware(['auth', 'isEmployer'])->name('jobs.edit');
Route::put('/jobs/{job}', [JobController::class, 'update'])
    ->middleware(['auth', 'isEmployer'])->name('jobs.update');
Route::delete('/jobs/{job}', [JobController::class, 'destroy'])
    ->middleware(['auth', 'isEmployer'])->name('jobs.destroy');
Route::get('/applications', [ApplicationController::class, 'applications'])
    ->middleware(['auth', 'isCandidate'])->name('applications.index');

Route::resource('/categories', CategoryController::class);
Route::resource('/applications', ApplicationController::class);
Route::delete('/applications/{application}', [ApplicationController::class,'destroy'])
->name('applications.destroy');
Route::get('/applications/{application}/resume',[ApplicationController::class,'downloadResume']);

Route::middleware(['auth'])->group(function () {
Route::get('/jobs/{job}/apply',[ApplicationController::class,'create'])->name('applications.create');
Route::post('/jobs/{job}/apply',[ApplicationController::class,'store'])
->middleware(['auth','isCandidate'])->name('jobs.apply');

Route::put('/applications/{application}/resume',[ApplicationController::class,'remove'])
->middleware(['auth','isAdmin'])->name('jobs.remove');

Route::put('/jobs/{job}/approve', [JobController::class,'approve'])
->middleware(['auth','isAdmin'])->name('jobs.approve');
Route::put('/jobs/{job}/reject', [JobController::class,'reject'])
->middleware(['auth','isAdmin'])->name('jobs.reject');
});
Route::get('/applications/{application}/resume',[ApplicationController::class,'downloadResume']);


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
use App\Http\Controllers\Auth\AuthenticatedSessionController;
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
use App\Http\Controllers\Auth\RegisteredUserController;
require __DIR__.'/auth.php';

Route::get('/', function () {
    return view('welcome');
});
