<?php

use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\Settings\TwoFactor;

use App\Livewire\Admin\AdminDashboard;

use App\Livewire\Students\StudentList;
use App\Livewire\Students\AddStudent;
use App\Livewire\Students\EditStudent;
use App\Livewire\Grades\GradeList;
use App\Livewire\Grades\AddEditGrade;
use App\Livewire\Attendance\AttendancePage;

use Illuminate\Support\Facades\Route;

use Laravel\Fortify\Features;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified', 'teacher'])
    ->name('teacher.dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');

    Route::get('settings/two-factor', TwoFactor::class)
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/student/list', StudentList::class)->name('student.index');
    Route::get('/student/create', AddStudent::class)->name('student.create');
    Route::get('/student/edit/{id}', EditStudent::class)->name('student.edit');

    Route::get('/grade/list', GradeList::class)->name('grade.index');
    Route::get('/grade/create', AddEditGrade::class)->name('grade.create');
    Route::get('/grade/edit/{id}', AddEditGrade::class)->name('grade.edits');

    Route::get('/attendance',AttendancePage::class)->name('attendance.page');
});

Route::middleware(['admin', 'auth'])->group(function () {
    Route::get('/admin/dashboard', AdminDashboard::class)->name('admin.dashboard');
});

require __DIR__.'/auth.php';
