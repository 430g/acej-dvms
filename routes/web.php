<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReceptionistController;
use App\Http\Controllers\VisitorController;
use App\Http\Controllers\ParentController;

// Home page
Route::get('/', function () {
    return redirect('/visitor/request');
});

// Receptionist dashboard
Route::get('/receptionist', [ReceptionistController::class, 'dashboard'])->name('receptionist.dashboard');

// Visitor request form
Route::get('/visitor/request', [VisitorController::class, 'requestForm'])->name('visitor.form');
Route::post('/visitor/request', [VisitorController::class, 'submitRequest'])->name('visitor.submit');

// Parent approval
Route::get('/parent/approve/{visitor_id}', [ParentController::class, 'approve'])->name('parent.approve');
Route::post('/parent/confirm', [ParentController::class, 'confirm'])->name('parent.confirm');
