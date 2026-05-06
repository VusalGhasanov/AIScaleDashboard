<?php

use App\Http\Controllers\Api\CompanyController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\RecognitionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('companies', CompanyController::class)->names('api.companies');
Route::apiResource('products', ProductController::class)->names('api.products');

Route::post('/recognition/upload', [RecognitionController::class, 'upload'])->name('api.recognition.upload');
Route::get('/recognition/pending', [RecognitionController::class, 'pending'])->name('api.recognition.pending');
Route::post('/recognition/complete/{job}', [RecognitionController::class, 'complete'])->name('api.recognition.complete');
