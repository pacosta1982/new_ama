<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Volt::route('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Volt::route('users', 'users.index')
    ->middleware(['auth'])
    ->name('users.index');

Volt::route('users/create', 'users.create')
    ->middleware(['auth'])
    ->name('users.create');

Volt::route('users/{user}/edit', 'users.edit')
    ->middleware(['auth'])
    ->name('users.edit');

Volt::route('roles', 'roles.index')
    ->middleware(['auth'])
    ->name('roles.index');

Volt::route('roles/create', 'roles.create')
    ->middleware(['auth'])
    ->name('roles.create');

Volt::route('roles/{role}/edit', 'roles.edit')
    ->middleware(['auth'])
    ->name('roles.edit');

Volt::route('applicants', 'applicants.index')
    ->middleware(['auth'])
    ->name('applicants.index');

Volt::route('applicants/create', 'applicants.create')
    ->middleware(['auth'])
    ->name('applicants.create');

Route::get('applicants/print', [App\Http\Controllers\ApplicantPrintController::class, 'print'])
    ->middleware(['auth'])
    ->name('applicants.print');

Volt::route('applicants/{applicant}', 'applicants.show')
    ->middleware(['auth'])
    ->name('applicants.show');

Volt::route('applicants/{applicant}/edit', 'applicants.edit')
    ->middleware(['auth'])
    ->name('applicants.edit');

Volt::route('estados', 'estados.index')
    ->middleware(['auth'])
    ->name('estados.index');

Volt::route('estados/create', 'estados.create')
    ->middleware(['auth'])
    ->name('estados.create');

Volt::route('estados/{estado}/edit', 'estados.edit')
    ->middleware(['auth'])
    ->name('estados.edit');

Volt::route('estados/workflow', 'estados.workflow')
    ->middleware(['auth'])
    ->name('estados.workflow');

// Scoring routes
Route::middleware(['auth'])->prefix('scoring')->name('scoring.')->group(function () {
    Route::get('/', [App\Http\Controllers\ScoringCriterioController::class, 'index'])->name('index');
    Route::get('/create', [App\Http\Controllers\ScoringCriterioController::class, 'create'])->name('create');
    Route::post('/', [App\Http\Controllers\ScoringCriterioController::class, 'store'])->name('store');
    Route::get('/{scoring}', [App\Http\Controllers\ScoringCriterioController::class, 'show'])->name('show');
    Route::get('/{scoring}/edit', [App\Http\Controllers\ScoringCriterioController::class, 'edit'])->name('edit');
    Route::put('/{scoring}', [App\Http\Controllers\ScoringCriterioController::class, 'update'])->name('update');
    Route::delete('/{scoring}', [App\Http\Controllers\ScoringCriterioController::class, 'destroy'])->name('destroy');
    Route::post('/recalculate', [App\Http\Controllers\ScoringCriterioController::class, 'recalculate'])->name('recalculate');
    Route::post('/{scoring}/toggle', [App\Http\Controllers\ScoringCriterioController::class, 'toggleActive'])->name('toggle');
});

// Role Permissions routes (Admin only)
Route::middleware(['auth'])->prefix('role-permissions')->name('role-permissions.')->group(function () {
    Route::get('/', [App\Http\Controllers\RolePermissionController::class, 'index'])->name('index');
    Route::get('/{role}/edit', [App\Http\Controllers\RolePermissionController::class, 'edit'])->name('edit');
    Route::put('/{role}', [App\Http\Controllers\RolePermissionController::class, 'update'])->name('update');
});

// Construction Entities routes
Route::middleware(['auth'])->prefix('construction-entities')->name('construction-entities.')->group(function () {
    Route::get('/', [App\Http\Controllers\ConstructionEntityController::class, 'index'])->name('index');
    Route::get('/create', [App\Http\Controllers\ConstructionEntityController::class, 'create'])->name('create');
    Route::post('/', [App\Http\Controllers\ConstructionEntityController::class, 'store'])->name('store');
    Route::get('/{constructionEntity}/edit', [App\Http\Controllers\ConstructionEntityController::class, 'edit'])->name('edit');
    Route::put('/{constructionEntity}', [App\Http\Controllers\ConstructionEntityController::class, 'update'])->name('update');
    Route::delete('/{constructionEntity}', [App\Http\Controllers\ConstructionEntityController::class, 'destroy'])->name('destroy');
});

// ATC Assignment routes
Route::middleware(['auth'])->prefix('atc-assignments')->name('atc-assignments.')->group(function () {
    Route::get('/applicant/{applicant}', [App\Http\Controllers\AtcAssignmentController::class, 'edit'])->name('edit');
    Route::put('/applicant/{applicant}', [App\Http\Controllers\AtcAssignmentController::class, 'update'])->name('update');
    Route::delete('/applicant/{applicant}', [App\Http\Controllers\AtcAssignmentController::class, 'destroy'])->name('destroy');
});

// Scheduled Visits routes
Route::middleware(['auth'])->prefix('scheduled-visits')->name('scheduled-visits.')->group(function () {
    Route::get('/applicant/{applicant}', [App\Http\Controllers\ScheduledVisitController::class, 'index'])->name('index');
    Route::get('/applicant/{applicant}/create', [App\Http\Controllers\ScheduledVisitController::class, 'create'])->name('create');
    Route::post('/applicant/{applicant}', [App\Http\Controllers\ScheduledVisitController::class, 'store'])->name('store');
    Route::get('/applicant/{applicant}/visit/{visit}/edit', [App\Http\Controllers\ScheduledVisitController::class, 'edit'])->name('edit');
    Route::put('/applicant/{applicant}/visit/{visit}', [App\Http\Controllers\ScheduledVisitController::class, 'update'])->name('update');
    Route::delete('/applicant/{applicant}/visit/{visit}', [App\Http\Controllers\ScheduledVisitController::class, 'destroy'])->name('destroy');
    Route::post('/applicant/{applicant}/visit/{visit}/complete', [App\Http\Controllers\ScheduledVisitController::class, 'complete'])->name('complete');
});

// Rubros routes
Route::middleware(['auth'])->prefix('rubros')->name('rubros.')->group(function () {
    Route::get('/', [App\Http\Controllers\RubroController::class, 'index'])->name('index');
    Route::get('/create', [App\Http\Controllers\RubroController::class, 'create'])->name('create')->middleware('can:admin');
    Route::post('/', [App\Http\Controllers\RubroController::class, 'store'])->name('store')->middleware('can:admin');
    Route::get('/{rubro}/edit', [App\Http\Controllers\RubroController::class, 'edit'])->name('edit')->middleware('can:admin');
    Route::put('/{rubro}', [App\Http\Controllers\RubroController::class, 'update'])->name('update')->middleware('can:admin');
    Route::delete('/{rubro}', [App\Http\Controllers\RubroController::class, 'destroy'])->name('destroy')->middleware('can:admin');
});

// Especificaciones Técnicas routes
Route::middleware(['auth'])->prefix('especificaciones-tecnicas')->name('especificaciones-tecnicas.')->group(function () {
    Route::get('/applicant/{applicant}', [App\Http\Controllers\EspecificacionTecnicaController::class, 'index'])->name('index');
    Route::get('/applicant/{applicant}/create', [App\Http\Controllers\EspecificacionTecnicaController::class, 'create'])->name('create');
    Route::post('/applicant/{applicant}', [App\Http\Controllers\EspecificacionTecnicaController::class, 'store'])->name('store');
    Route::get('/applicant/{applicant}/especificacion/{especificacion}/edit', [App\Http\Controllers\EspecificacionTecnicaController::class, 'edit'])->name('edit');
    Route::put('/applicant/{applicant}/especificacion/{especificacion}', [App\Http\Controllers\EspecificacionTecnicaController::class, 'update'])->name('update');
    Route::delete('/applicant/{applicant}/especificacion/{especificacion}', [App\Http\Controllers\EspecificacionTecnicaController::class, 'destroy'])->name('destroy');
});

Route::get('especificaciones-tecnicas/applicant/{applicant}/print', [App\Http\Controllers\EspecificacionTecnicaPrintController::class, 'print'])
    ->middleware(['auth'])
    ->name('especificaciones-tecnicas.print');

// Diagnostico Técnico routes
Route::middleware(['auth'])->prefix('diagnostico-tecnico')->name('diagnostico-tecnico.')->group(function () {
    Route::get('/applicant/{applicant}', App\Livewire\DiagnosticoTecnico\Show::class)->name('show');
    Route::get('/applicant/{applicant}/edit', App\Livewire\DiagnosticoTecnico\Edit::class)->name('edit');
});

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('user-password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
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
