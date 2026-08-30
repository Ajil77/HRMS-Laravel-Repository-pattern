<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DesignationController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\JobPortalController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/auth/login');
Route::prefix('auth')->controller(AuthController::class)->group(function () {
    Route::get('login', 'login')->name('login');
    Route::post('login', 'postLogin')->name('login.post');
    Route::get('forgot-password', 'forgotPassword')->name('password.forgot');
    Route::post('email-check', 'emailCheck')->name('email.check');
    Route::put('update-password', 'updatePassword')->name('password.update');
});

Route::middleware(['auth'])->group(function () {
    Route::controller(AuthController::class)->group(function () {
        Route::post('logout', 'logout')->name('logout');
    });

    Route::controller(DashboardController::class)->group(function () {
        Route::get('dashboard', 'index')->name('dashboard');

    });

    Route::controller(DepartmentController::class)->prefix('departments')->name('departments.')->group(function () {
        Route::get('/', 'index')->name('index')->middleware('department.auth:viewAny');
        Route::post('/', 'store')->name('store')->middleware('department.auth:create');
        Route::put('{department}', 'update')->name('update')->middleware('department.auth:update');
        Route::delete('{department}', 'destroy')->name('destroy')->middleware('department.auth:delete');
    });

    // Designations Management
    Route::controller(DesignationController::class)->prefix('designations')->name('designations.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::put('{designation}', 'update')->name('update');
        Route::delete('{designation}', 'destroy')->name('destroy');
    });

    // Employees Management
    Route::controller(EmployeeController::class)->group(function () {
        Route::get('employees', 'index')->name('employees.index');
        Route::post('employees', 'store')->name('employees.store');
        Route::put('employees/{user}', 'update')->name('employees.update');
        Route::delete('employees/{user}', 'destroy')->name('employees.destroy');

        Route::get('profiles/edit/{id}', 'show')->name('profiles.edit');
        Route::put('profiles/{id}', 'updateProfile')->name('profiles.update');

        Route::get('designations/{id}', 'getDesgnation');
    });

    // Clients Management
    Route::controller(ClientController::class)->prefix('clients')->name('clients.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::put('{client}', 'update')->name('update');
        Route::delete('{client}', 'destroy')->name('destroy');
    });

    // Holidays Management
    Route::controller(HolidayController::class)->prefix('holidays')->name('holidays.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::put('{holiday}', 'update')->name('update');
        Route::delete('{holiday}', 'destroy')->name('destroy');
    });

    // project
    Route::controller(ProjectController::class)->prefix('projects')->name('projects.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::put('{project}', 'update')->name('update');
        Route::delete('{project}', 'destroy')->name('destroy');
    });
    Route::controller(TaskController::class)->prefix('tasks')->name('tasks.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('{projectId}', 'getMembers');
        Route::post('/', 'store')->name('store');
        Route::put('{task}', 'update')->name('update');
        Route::delete('{task}', 'destroy')->name('destroy');
        Route::get('board/{id}', 'editStatus')->name('edit');
        Route::post('update-status', 'updateStatus')->name('update.status');

    });
    Route::controller(AttendanceController::class)->prefix('attendances')->name('attendances.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/admin', 'adminAttendance')->name('admin.index');
        // Route::post('checkin', 'checkin')->name('checkin');
        // Route::post('checkout', 'checkout')->name('checkout');
    });

    Route::controller(JobPortalController::class)->prefix('jobportals')->name('jobportals.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::put('{jobportal}', 'update')->name('update');
        Route::delete('{jobportal}', 'destroy')->name('destroy');
    });
});
