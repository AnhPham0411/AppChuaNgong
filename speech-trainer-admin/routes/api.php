<?php
use App\Http\Controllers\Api\CompareController;
use Illuminate\Support\Facades\Route;


Route::post('/analyze', [CompareController::class, 'analyze']);
