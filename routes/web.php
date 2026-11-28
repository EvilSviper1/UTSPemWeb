<?php

use Illuminate\Support\Facades\Route;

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

Route::get('/', [App\Http\Controllers\MemberController::class, 'index'])->name('members.index');
Route::get('/members/create', [App\Http\Controllers\MemberController::class, 'create'])->name('members.create');
Route::post('/members', [App\Http\Controllers\MemberController::class, 'store'])->name('members.store');
Route::get('/members/{member}/edit', [App\Http\Controllers\MemberController::class, 'edit'])->name('members.edit');
Route::put('/members/{member}', [App\Http\Controllers\MemberController::class, 'update'])->name('members.update');
Route::delete('/members/{member}', [App\Http\Controllers\MemberController::class, 'destroy'])->name('members.destroy');
