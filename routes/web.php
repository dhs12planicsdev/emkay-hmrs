<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('users/fetch', [UserController::class, 'fetchUsers'])->name('users.fetch');
    Route::resource('users', UserController::class)->names('users');

    Route::get('roles/fetch', [RoleController::class, 'fetchRoles'])->name('roles.fetch');
    Route::resource('roles', RoleController::class)->names('roles');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Calender routes
    Route::get('/calender', function () {
        return view('pages.calender.index');
    })->name('calender.index');

    Route::get('/calender/reminders', function () {
        return view('pages.calender.reminders');
    })->name('calender.reminders');

    Route::get('/calender/reminder-archive', function () {
        return view('pages.calender.reminder-archive');
    })->name('calender.reminder-archive');

    // CRM routes
    Route::get('/crm/staffs', function () {
        return view('pages.crm.staffs');
    })->name('staffs.index');

    Route::get('/crm/employees', function () {
        return view('pages.crm.employees');
    })->name('employees.index');

    // Approvals routes
    Route::get('/approvals', function () {
        return view('pages.approvals.index');
    })->name('approvals.index');

    // HR Review routes
    Route::get('/hr-review', function () {
        return view('pages.hr-review.index');
    })->name('hr-review.index');

    // Company Profile routes
    Route::get('/company-profile/documents', function () {
        return view('pages.company-profile.documents');
    })->name('company-profile.documents');

    Route::get('/company-profile/profile', function () {
        return view('pages.company-profile.profile');
    })->name('company-profile.profile');

    Route::get('/company-profile/rules', function () {
        return view('pages.company-profile.rules');
    })->name('company-profile.rules');
});

require __DIR__.'/auth.php';
