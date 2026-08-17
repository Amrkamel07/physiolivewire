<?php

use App\Livewire\AppointmentManager;
use App\Livewire\AttendedReservations;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Auth\UserProfile;
use App\Livewire\ClinicalSettings;
use App\Livewire\Dashboard;
use App\Livewire\EmployeeAttendance;
use App\Livewire\EquipmentManager;
use App\Livewire\NewsManager;
use App\Livewire\OffersManager;
use App\Livewire\PatientManager;
use App\Livewire\PatientProfile;
use App\Livewire\PatientProgress;
use App\Livewire\PatientSheetsIndex;
use App\Livewire\PatientSheetForm;
use App\Livewire\ReservationManager;
use App\Livewire\TransactionsManager;
use App\Livewire\UserManager;
use App\Models\Patient;
use App\Models\PatientSheet;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\PatientDischargeController;




Route::get('/auth/google', [GoogleController::class, 'redirect'])
    ->name('google.login');

Route::get('/auth/google/callback', [GoogleController::class, 'callback'])
    ->name('google.callback');

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/login', Login::class)->name('login');
Route::get('/register', Register::class)->name('register');
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect()->route('home');
})->name('logout');

Route::middleware('dashboard.access')->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/appointments', AppointmentManager::class)->name('appointments.index');
    Route::get('/reservations', ReservationManager::class)->name('reservations.index');
    Route::get('/reservation', ReservationManager::class)->name('reservation.index');
    Route::get('/attended-reservations', AttendedReservations::class)->name('reservations.attended');
    Route::get('/equipment', EquipmentManager::class)->name('equipment.index');
    Route::get('/inventory', EquipmentManager::class)->name('inventory.index');
    Route::get('/attendance', EmployeeAttendance::class)->name('attendance.index');
    Route::get('/staff', EmployeeAttendance::class)->name('staff.index');
    Route::get('/transactions', TransactionsManager::class)->name('transactions.index');
    Route::get('/offers', OffersManager::class)->name('offers.index');
    Route::get('/news', NewsManager::class)->name('news.index');
    Route::get('/users', UserManager::class)->name('users.index');
    Route::get('/profile', UserProfile::class)->name('profile');

    Route::get('/patients', PatientManager::class)
        ->name('patients.index');



    Route::get('/patients/{patient}/progress', PatientProfile::class)
        ->name('patients.progress.show');

    Route::get('/patients/{patient}/progress/discharge', [PatientDischargeController::class, 'show'])
        ->name('patients.progress.discharge')
        ->middleware('auth');

    Route::get('/patients/{patient}/progress/plans/{plan}/discharge', [PatientDischargeController::class, 'showPlan'])
        ->name('patients.progress.plans.discharge')
        ->middleware('auth');

    Route::get('/progress', PatientProgress::class)
        ->name('progress.index');

    Route::get('/patients/{patient}/profile', PatientProfile::class)
        ->name('patients.profile');

    Route::get('/patients/{patient}/sheets', PatientSheetsIndex::class)
        ->name('patients.sheets.index');

    Route::get('/patients/{patient}/sheets/create', PatientSheetForm::class)
        ->name('patients.sheets.create');

    Route::get('/patients/{patient}/sheets/{sheet}/edit', PatientSheetForm::class)
        ->name('patients.sheets.edit');

    Route::get('/patients/{patient}/sheets/{sheet}/print', function (Patient $patient, PatientSheet $sheet) {
        abort_if($sheet->patient_id !== $patient->id, 404);

        return view('patient-sheets.print', [
            'patient' => $patient,
            'sheet' => $sheet,
        ]);
    })->name('patients.sheets.print');

    Route::get('/clinical-settings', ClinicalSettings::class)
        ->name('clinical.settings');

    Route::get('/patients/{patient}/sheets/latest/print', function (Patient $patient) {
        $sheet = $patient->sheets()->latest()->firstOrFail();

        return view('patient-sheets.print', [
            'patient' => $patient,
            'sheet' => $sheet,
        ]);
    })->name('patients.sheets.latest.print');
});
