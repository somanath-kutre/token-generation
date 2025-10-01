<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TokenController;
use App\Http\Controllers\PrintController;
use App\Http\Controllers\NumberController;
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
//  Route::get('/', function () {
//    return view('token');
//  });

// Route::get('/token', [TokenController::class, 'generateToken']);
// Route::get('get-all-session',function(){
//     $session=session()->all();
// });
Route::get('/print', [PrintController::class, 'showdata'])->name('print.view');
Route::get('/main-view', [PrintController::class, 'printdata']);


//Route::get('/', [PrintController::class, 'print']);
Route::get('/print1', [PrintController::class, 'show'])->name('print1');

// ---------------------------------------------------------------------------------------------
Route::get('/', function () {
      return view('buttons');
    });
Route::get('/increment', [NumberController::class, 'increment'])->name('increment');
Route::get('/reset', [NumberController::class, 'reset'])->name('reset');
Route::get('/current-number', [NumberController::class, 'currentNumber'])->name('current.number');
Route::get('/print', [NumberController::class, 'print'])->name('print');
Route::get('/print', [NumberController::class, 'print'])->name('print');