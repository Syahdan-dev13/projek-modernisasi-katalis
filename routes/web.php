<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;

Route::get('/', [PublicController::class, 'index'])->name('home');
Route::post('/login', [PublicController::class, 'login'])->name('login.post');
Route::get('/refresh-captcha', [PublicController::class, 'refreshCaptcha'])->name('captcha.refresh');
Route::get('/informasi', [PublicController::class, 'informations'])->name('informations');
Route::get('/informasi/{id}', [PublicController::class, 'informationDetail'])->name('information.detail');
Route::get('/faq', [PublicController::class, 'faqs'])->name('faqs');
