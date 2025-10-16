<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;
use App\Http\Controllers\TelegramController;


Route::get('/', [MainController::class, 'home1'])->name('home');
Route::get('/nastraivaem', [MainController::class, 'nastraivaem'])->name('nastraivaem');
Route::get('/tarif', [MainController::class, 'tarif'])->name('tarif');
Route::get('/o_kompany', [MainController::class, 'o_kompany'])->name('o_kompany');
Route::get('/partner', [MainController::class, 'partner'])->name('partner');
Route::get('/pomogaem', [MainController::class, 'pomogaem'])->name('pomogaem');
Route::get('/rekvizit', [MainController::class, 'rekvizit'])->name('rekvizit');
Route::get('/vopros', [MainController::class, 'vopros'])->name('vopros');
Route::get('/vostonavlivaem', [MainController::class, 'vostonavlivaem'])->name('vostonavlivaem');
Route::get('/rukovodstvo', [MainController::class, 'rukovodstvo'])->name('rukovodstvo');
Route::get('/efectivnost', [MainController::class, 'efectivnost'])->name('efectivnost');
Route::get('/contact', [MainController::class, 'contact'])->name('contact');

Route::get('/podrobnie__booh_uslugi', [MainController::class, 'podrobnie__booh_uslugi'])->name('podrobnie__booh_uslugi');
Route::get('/podrobnie__kadrovie', [MainController::class, 'podrobnie__kadrovie'])->name('podrobnie__kadrovie');
Route::get('/podrobnie__vostonavlivaem', [MainController::class, 'podrobnie__vostonavlivaem'])->name('podrobnie__vostonavlivaem');
Route::get('/podrobnie__consultacia', [MainController::class, 'podrobnie__consultacia'])->name('podrobnie__consultacia');
Route::get('/podrobnie__youridicheskie', [MainController::class, 'podrobnie__youridicheskie'])->name('podrobnie__youridicheskie');
Route::get('/podrobnie__likvidacia', [MainController::class, 'podrobnie__likvidacia'])->name('podrobnie__likvidacia');
Route::get('/podrobmie__upravlencheskie', [MainController::class, 'podrobmie__upravlencheskie'])->name('podrobmie__upravlencheskie');

Route::get('/rersonalnue__danae', [MainController::class, 'rersonalnue__danae'])->name('rersonalnue__danae');

Route::post('/review/check', [MainController::class, 'review__check']);
Route::post('/review/check1', [MainController::class, 'review__check1']);
Route::post('/review/check2', [MainController::class, 'review__check2']);

Route::post('/send-telegram', [TelegramController::class, 'sendToTelegram']);
