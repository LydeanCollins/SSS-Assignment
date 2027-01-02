<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BuildController;
use App\Http\Controllers\ComponentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [BuildController::class, 'ShowBuilds'])->name('builds.index');
Route::get('/builds/create', [BuildController::class, 'CreateBuild'])->name('builds.create');
Route::post('/builds', [BuildController::class, 'StoreBuild']) ->name('builds.store');
Route::get('/builds/{id}/edit', [BuildController::class, 'EditBuild'])->name('builds.edit');
Route::put('/builds/{id}', [BuildController::class, 'UpdateBuild'])->name('builds.update');
Route::delete('/builds/{id}', [BuildController::class, 'DeleteBuild'])->name('builds.delete'); 


Route::post('/builds/{buildId}/components', [ComponentController::class, 'StoreComponent'])->name('components.store');
Route::delete('/builds/components/{componentId}', [ComponentController::class, 'DeleteComponent'])->name('components.delete');