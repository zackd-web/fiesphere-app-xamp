<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ClassTypeController;
use App\Http\Controllers\TopProgramController;
use App\Http\Controllers\FacilityController;

Route::get('/gallery', [GalleryController::class, 'index']);
Route::post('/gallery/store', [GalleryController::class, 'store']);
Route::post('/gallery/update/{id}', [GalleryController::class, 'update']);
Route::delete('/gallery/delete/{id}', [GalleryController::class, 'destroy']);

Route::get('/facility', [FacilityController::class, 'index']);
Route::post('/facility/store', [FacilityController::class, 'store']);
Route::post('/facility/update/{id}', [FacilityController::class, 'update']);
Route::delete('/facility/delete/{id}', [FacilityController::class, 'destroy']);

Route::get('/class-type', [ClassTypeController::class, 'index']);
Route::post('/class-type/store', [ClassTypeController::class, 'store']);
Route::post('/class-type/update/{id}', [ClassTypeController::class, 'update']);
Route::delete('/class-type/delete/{id}', [ClassTypeController::class, 'destroy']);

Route::get('/top-program', [TopProgramController::class, 'index']);
Route::post('/top-program/store', [TopProgramController::class, 'store']);
Route::post('/top-program/update/{id}', [TopProgramController::class, 'update']);
Route::delete('/top-program/delete/{id}', [TopProgramController::class, 'destroy']);