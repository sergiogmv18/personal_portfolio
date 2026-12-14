<?php

use App\Http\Controllers\GamesAndAppsController;
use App\Http\Controllers\PortofolioController;
use App\Http\Controllers\TranslateController;
use Illuminate\Support\Facades\Route;

Route::get('/',[PortofolioController::class,'index'])->name('index');
Route::post('/contact-send', [PortofolioController::class, 'sendContact'])->name('sendContact');
Route::get('/change-language/{locale}', [TranslateController::class, 'changeLanguage'])->name('change.language');

Route::get('/curriculum-editable', [PortofolioController::class, 'curriculumEditable'])->name('curriculumEditable');

// GAME AND APPS
Route::get('/puzzle-game-privacy-policy', [GamesAndAppsController::class, 'viewToPuzzleGamePrivacyPolicy'])->name('viewToPuzzleGamePrivacyPolicy');
Route::get('/qr-master-privacy-policy', [GamesAndAppsController::class, 'viewToQrMasterPrivacyPolicy'])->name('viewToQrMasterPrivacyPolicy');
Route::get('/biblia-caderno-privacy-policy', [GamesAndAppsController::class, 'viewToBibliaAndCadernoPrivacyPolicy'])->name('viewToBibliaAndCadernoPrivacyPolicy');






