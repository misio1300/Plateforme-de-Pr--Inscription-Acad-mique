<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuperAdmin\EtablissementController;
use App\Http\Controllers\SuperAdmin\FiliereController;
use App\Http\Controllers\SuperAdmin\AdminAccountController;
use App\Http\Controllers\SuperAdmin\DashboardController;
use App\Http\Controllers\SuperAdmin\SuperAdminController;
use App\Http\Controllers\Candidat\CandidatureController;
use App\Http\Controllers\Admin\CandidatureManagerController;
use Inertia\Inertia;


Route::middleware(['auth', 'role:SUPERADMIN'])->prefix('superadmin')->name('superadmin.')->group(function () {


    //dashboard

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    //gestion etablissements

    Route::get('/etablissements', [EtablissementController::class, 'index'])->name('etablissements.index');

    Route::post('/etablissements', [EtablissementController::class, 'store'])->name('etablissements.store');

    Route::put('/etablissements/{etablissement}', [EtablissementController::class, 'update'])->name('etablissements.update');

    Route::patch('etablissements/{etablissement}/toggle', [EtablissementController::class, 'toggleStatus'])->name('etablissements.toggle');

    Route::delete('/etablissements/{etablissement}', [EtablissementController::class, 'destroy'])->name('etablissements.destroy');

    //gestion filieres

    Route::get('/etablissements/{etablissement}/filieres', [FiliereController::class, 'index'])->name('filieres.index');

    Route::post('/etablissements/{etablissement}/filieres', [FiliereController::class, 'store'])->name('filieres.store');

    Route::patch('/filieres/{filiere}/toggle', [FiliereController::class, 'toggleStatus'])->name('filieres.toggle');

    Route::put('/filieres/{filiere}', [FiliereController::class, 'update'])->name('filieres.update');

    Route::delete('/filieres/{filiere}', [FiliereController::class, 'destroy'])->name('filieres.destroy');

    //gestion admins etab

    Route::get('/admins', [AdminAccountController::class, 'index'])->name('admins.index');

    Route::post('/admins', [AdminAccountController::class, 'store'])->name('admins.store');

    Route::put('/admins/{admin}', [AdminAccountController::class, 'update'])->name('admins.update');

    Route::delete('/admins/{admin}', [AdminAccountController::class, 'destroy'])->name('admins.destroy');

    //

    Route::get('session', [SuperAdminController::class, 'sessionIndex'])->name('session.index');

    Route::put('session/{id}', [SuperAdminController::class, 'sessionUpdate'])->name('session.update');
});


Route::middleware(['auth', 'role:ADMIN'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [CandidatureManagerController::class, 'index'])->name('dashboard.index');

    Route::get('/candidatures', [CandidatureManagerController::class, 'gererCandidatures'])->name('candidatures.index');

    Route::get('/candidatures/{candidature}', [CandidatureManagerController::class, 'show'])->name('candidatures.show');

    Route::put('/candidatures/{candidature}/status', [CandidatureManagerController::class, 'updateStatus'])
        ->name('candidatures.status.update');

    Route::get('/admis', [CandidatureManagerController::class, 'admis'])->name('candidatures.admis');

    Route::get('/admis/export', [CandidatureManagerController::class, 'exportExcel'])->name('candidatures.export');
});


Route::middleware(['auth', 'role:CANDIDAT', 'check.session'])->prefix('candidat')->name('candidat.')->group(function () {

    Route::get('/dashboard', [CandidatureController::class, 'index'])->name('dashboard');

    Route::post('/candidature', [CandidatureController::class, 'store'])->name('candidature.store');

    Route::match(['put', 'patch'], '/candidature/{candidature}', [CandidatureController::class, 'update'])->name('candidature.update');

    Route::delete('/candidature/{candidature}', [CandidatureController::class, 'destroy'])->name('candidature.destroy');

    Route::get('/candidature/{candidature}/download', [CandidatureController::class, 'downloadAttestation'])
        ->name('candidature.download');

    Route::get('/filiere/{filiere}/programme/pdf', [CandidatureController::class, 'downloadProgramme'])->name('programme.download');
});



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
