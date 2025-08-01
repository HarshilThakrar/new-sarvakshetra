<?php

namespace Modules\Companies\Http\Controllers;

use Illuminate\Support\Facades\Route;
use Modules\Companies\Http\Controllers\CompaniesController;

Route::group(['prefix' => 'admin/company', 'middleware' => ['auth', 'admin']], function () {
    // Company CRUD Routes
    Route::get('/all', [CompaniesController::class, 'index'])->name('company.list')->middleware('RoutePermissionCheck:company.list');
    Route::get('/create', [CompaniesController::class, 'create'])->name('company.create')->middleware('RoutePermissionCheck:company.create');
    Route::post('/store', [CompaniesController::class, 'store'])->name('company.store')->middleware('RoutePermissionCheck:company.create');
    Route::get('/show/{id}', [CompaniesController::class, 'show'])->name('company.show')->middleware('RoutePermissionCheck:company.list');
    Route::get('/edit/{id}', [CompaniesController::class, 'edit'])->name('company.edit')->middleware('RoutePermissionCheck:company.edit');
    Route::post('/update/{id}', [CompaniesController::class, 'update'])->name('company.update')->middleware('RoutePermissionCheck:company.edit');
    Route::post('/delete/{id}', [CompaniesController::class, 'destroy'])->name('company.delete')->middleware('RoutePermissionCheck:company.delete');

    // DataTable Route
    Route::get('/all/data', [CompaniesController::class, 'getAllCompanyData'])->name('company.getAllData')->middleware('RoutePermissionCheck:company.list');

    // Additional Feature Routes (customize as needed)
    Route::get('/employees/{company_id}', [CompaniesController::class, 'companyEmployees'])->name('company.employees')->middleware('RoutePermissionCheck:company.employees');
    Route::get('/branches/{company_id}', [CompaniesController::class, 'companyBranches'])->name('company.branches')->middleware('RoutePermissionCheck:company.branches');
    
    // Import/Export Routes
    Route::get('/import', [CompaniesController::class, 'importView'])->name('company.import')->middleware('RoutePermissionCheck:company.import');
    Route::post('/import', [CompaniesController::class, 'import'])->name('company.import.store')->middleware('RoutePermissionCheck:company.import');
    Route::get('/export', [CompaniesController::class, 'export'])->name('company.export')->middleware('RoutePermissionCheck:company.export');
});

// Company User Dashboard Routes
Route::group(['prefix' => 'company/dashboard', 'middleware' => ['auth', 'company']], function () {
    Route::get('/profile', [CompaniesController::class, 'profile'])->name('company.profile');
    Route::post('/profile/update', [CompaniesController::class, 'updateProfile'])->name('company.profile.update');
});