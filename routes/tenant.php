<?php

declare(strict_types=1);

use App\Http\Controllers\Tenant\HomeController;
use App\Http\Controllers\Tenant\StudentController;
use App\Http\Controllers\Tenant\TeacherController;
use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyBySubdomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
|
| Here you can register the tenant routes for your application.
| These routes are loaded by the TenantRouteServiceProvider.
|
| Feel free to customize them however you want. Good luck!
|
*/

Route::middleware([
    'web',
    InitializeTenancyBySubdomain::class,
    PreventAccessFromCentralDomains::class,
])->group(function () {
    
    // Tenant Home Routes
    Route::get('/', [HomeController::class, 'index'])->name('tenant.home');
    Route::get('/about', [HomeController::class, 'about'])->name('tenant.about');
    Route::get('/courses', [HomeController::class, 'courses'])->name('tenant.courses');
    Route::get('/teachers', [HomeController::class, 'teachers'])->name('tenant.teachers');
    Route::get('/contact', [HomeController::class, 'contact'])->name('tenant.contact');
    Route::post('/contact', [HomeController::class, 'contactSubmit'])->name('tenant.contact.submit');
    
    // Student Portal Routes
    Route::prefix('student')->name('student.')->group(function () {
        Route::get('/login', [StudentController::class, 'login'])->name('login');
        Route::post('/login', [StudentController::class, 'authenticate'])->name('authenticate');
        Route::get('/register', [StudentController::class, 'register'])->name('register');
        Route::post('/register', [StudentController::class, 'store'])->name('store');
        
        Route::middleware('auth')->group(function () {
            Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
            Route::get('/profile', [StudentController::class, 'profile'])->name('profile');
            Route::post('/profile', [StudentController::class, 'updateProfile'])->name('profile.update');
            Route::get('/courses', [StudentController::class, 'courses'])->name('courses');
            Route::get('/assignments', [StudentController::class, 'assignments'])->name('assignments');
            Route::get('/grades', [StudentController::class, 'grades'])->name('grades');
            Route::get('/attendance', [StudentController::class, 'attendance'])->name('attendance');
            Route::post('/logout', [StudentController::class, 'logout'])->name('logout');
        });
    });
    
    // Teacher Portal Routes
    Route::prefix('teacher')->name('teacher.')->group(function () {
        Route::get('/login', [TeacherController::class, 'login'])->name('login');
        Route::post('/login', [TeacherController::class, 'authenticate'])->name('authenticate');
        
        Route::middleware('auth')->group(function () {
            Route::get('/dashboard', [TeacherController::class, 'dashboard'])->name('dashboard');
            Route::get('/profile', [TeacherController::class, 'profile'])->name('profile');
            Route::post('/profile', [TeacherController::class, 'updateProfile'])->name('profile.update');
            Route::get('/students', [TeacherController::class, 'students'])->name('students');
            Route::get('/courses', [TeacherController::class, 'courses'])->name('courses');
            Route::get('/assignments', [TeacherController::class, 'assignments'])->name('assignments');
            Route::get('/attendance', [TeacherController::class, 'attendance'])->name('attendance');
            Route::post('/logout', [TeacherController::class, 'logout'])->name('logout');
        });
    });
});
