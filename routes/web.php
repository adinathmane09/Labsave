<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LabSaveController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/



// Route::get('/', [LabSaveController::class, 'index']);
// Route::post('/upload', [LabSaveController::class, 'upload']);

// Route::get('/access', [LabSaveController::class, 'accessPage']);
// Route::post('/fetch', [LabSaveController::class, 'fetch']);


Route::get('/', [LabSaveController::class, 'index']);
Route::post('/upload', [LabSaveController::class, 'upload']);
Route::get('/access', [LabSaveController::class, 'accessPage']);
Route::post('/fetch', [LabSaveController::class, 'fetch']);
Route::get('/download-zip/{code}', [LabSaveController::class, 'downloadZip']);

