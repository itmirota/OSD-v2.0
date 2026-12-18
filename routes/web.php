<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DepartementController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\WorkAreaController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\EmployeeController;

Route::resource('departements', DepartementController::class);

Route::resource('divisions', DivisionController::class);

Route::resource('bagian', SectionController::class);

Route::resource('work-area', WorkAreaController::class);

Route::resource('positions', PositionController::class);

Route::resource('employees', EmployeeController::class);

Route::get(
    '/karyawan-nonaktif',
    [EmployeeController::class, 'inactiveEmployee']
)->name('karyawan-nonaktif');

Route::get(
    '/departements/{departement}/divisions',
    [DivisionController::class, 'byDepartement']
)->name('departements.divisions');

Route::get(
    '/divisions/{division}/sections',
    [SectionController::class, 'byDivision']
)->name('divisions.sections');



Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
