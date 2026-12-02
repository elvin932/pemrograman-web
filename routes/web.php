<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{GadgetController,ProgramController};
Route::get('/',[GadgetController::class,'index']);
Route::resource('program',ProgramController::class);
