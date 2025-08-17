<?php

use App\Http\Controllers\MainController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Main website routes (central domain)
Route::get('/', [MainController::class, 'index'])->name('home');
Route::get('/institutes', [MainController::class, 'institutes'])->name('institutes');
Route::get('/institute/{institute}', [MainController::class, 'showInstitute'])->name('institute.show');
Route::get('/pricing', [MainController::class, 'pricing'])->name('pricing');
Route::get('/about', [MainController::class, 'about'])->name('about');
Route::get('/contact', [MainController::class, 'contact'])->name('contact');
Route::post('/contact', [MainController::class, 'contactSubmit'])->name('contact.submit');

// Onboarding routes for new coaching institutes
Route::prefix('onboarding')->name('onboarding.')->group(function () {
    Route::get('/', [OnboardingController::class, 'index'])->name('index');
    Route::get('/step/{step}', [OnboardingController::class, 'step'])->name('step');
    Route::post('/step/{step}', [OnboardingController::class, 'processStep'])->name('process');
    Route::get('/complete', [OnboardingController::class, 'complete'])->name('complete');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin routes for coaching institute owners
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    
    // Institute management
    Route::get('/institute', [App\Http\Controllers\Admin\InstituteController::class, 'show'])->name('institute.show');
    Route::get('/institute/edit', [App\Http\Controllers\Admin\InstituteController::class, 'edit'])->name('institute.edit');
    Route::put('/institute', [App\Http\Controllers\Admin\InstituteController::class, 'update'])->name('institute.update');
    Route::get('/institute/settings', [App\Http\Controllers\Admin\InstituteController::class, 'settings'])->name('institute.settings');
    Route::put('/institute/settings', [App\Http\Controllers\Admin\InstituteController::class, 'updateSettings'])->name('institute.settings.update');
    
    // Student management
    Route::resource('students', App\Http\Controllers\Admin\StudentController::class);
    Route::post('/students/{student}/toggle-status', [App\Http\Controllers\Admin\StudentController::class, 'toggleStatus'])->name('students.toggle-status');
    
    // Teacher management
    Route::resource('teachers', App\Http\Controllers\Admin\TeacherController::class);
    Route::post('/teachers/{teacher}/toggle-status', [App\Http\Controllers\Admin\TeacherController::class, 'toggleStatus'])->name('teachers.toggle-status');
    
    // Course management
    Route::resource('courses', App\Http\Controllers\Admin\CourseController::class);
    
    // Assignment management
    Route::resource('assignments', App\Http\Controllers\Admin\AssignmentController::class);
    
    // Notification management
    Route::get('/notifications', [App\Http\Controllers\Admin\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications', [App\Http\Controllers\Admin\NotificationController::class, 'store'])->name('notifications.store');
    Route::delete('/notifications/{notification}', [App\Http\Controllers\Admin\NotificationController::class, 'destroy'])->name('notifications.destroy');
});

require __DIR__.'/auth.php';
