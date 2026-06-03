<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\MarketController;
use App\Http\Controllers\EconomyController;
use App\Http\Controllers\TechnologyController;
use App\Http\Controllers\FactoryController;
use App\Http\Controllers\LogisticController;
use App\Http\Controllers\InvestorController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\EventController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/company/setup', [CompanyController::class, 'create'])->name('company.create');
    Route::post('/company/setup', [CompanyController::class, 'store'])->name('company.store');


    Route::get('/dashboard', function () {
        return view('game.dashboard');
    })->name('dashboard');

    Route::prefix('game')->group(function () {
        Route::get('/company', [CompanyController::class, 'index'])->name('game.company');
        Route::get('/company/settings', [CompanyController::class, 'edit'])->name('game.company.settings');
        Route::patch('/company/update', [CompanyController::class, 'update'])->name('game.company.update');

        Route::get('/finance', [FinanceController::class, 'index'])->name('game.finance');
        Route::get('/hr', [EmployeeController::class, 'index'])->name('game.hr');
        Route::get('/products', [ProductController::class, 'index'])->name('game.products');
        Route::get('/market', [MarketController::class, 'index'])->name('game.market');
        Route::get('/economy', [EconomyController::class, 'index'])->name('game.economy');
        Route::get('/technology', [TechnologyController::class, 'index'])->name('game.technology');
        Route::get('/factory', [FactoryController::class, 'index'])->name('game.factory');
        Route::get('/logistics', [LogisticController::class, 'index'])->name('game.logistics');
        Route::get('/investors', [InvestorController::class, 'index'])->name('game.investors');
        Route::get('/media', [MediaController::class, 'index'])->name('game.media');
        Route::get('/legal', [LegalController::class, 'index'])->name('game.legal');
        Route::get('/events', [EventController::class, 'index'])->name('game.events');
    });


    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
