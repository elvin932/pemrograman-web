<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\ProgramController;
Route::post('login',[AuthController::class,'login'])->middleware('throttle:10,1');
Route::middleware('jwt.required')->group(function(){
 Route::apiResource('programs',ProgramController::class);
 Route::get('me',[AuthController::class,'me']);
 Route::post('logout',[AuthController::class,'logout']);
});
