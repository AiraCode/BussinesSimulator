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
use App\Http\Controllers\GameController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {

    // Company Setup
    Route::get('/company/setup', [CompanyController::class, 'create'])->name('company.create');
    Route::post('/company/setup', [CompanyController::class, 'store'])->name('company.store');

    // Dashboard
    Route::get('/dashboard', [CompanyController::class, 'index'])->name('dashboard');

    // Game Routes
    Route::prefix('game')->group(function () {
        // Company
        Route::get('/company', [CompanyController::class, 'index'])->name('game.company');
        Route::get('/company/settings', [CompanyController::class, 'edit'])->name('game.company.settings');
        Route::patch('/company/update', [CompanyController::class, 'update'])->name('game.company.update');

        // Game Loop
        Route::post('/next-turn', [GameController::class, 'nextTurn'])->name('game.next-turn');

        // Finance
        Route::get('/finance', [FinanceController::class, 'index'])->name('game.finance');
        Route::post('/finance/loan', [FinanceController::class, 'takeLoan'])->name('game.finance.loan');
        Route::post('/finance/pay-debt', [FinanceController::class, 'payDebt'])->name('game.finance.pay-debt');

        // HR
        Route::get('/hr', [EmployeeController::class, 'index'])->name('game.hr');
        Route::post('/hr/hire', [EmployeeController::class, 'hire'])->name('game.hr.hire');
        Route::delete('/hr/fire/{id}', [EmployeeController::class, 'fire'])->name('game.hr.fire');

        // Products
        Route::get('/products', [ProductController::class, 'index'])->name('game.products');
        Route::post('/products/create', [ProductController::class, 'store'])->name('game.products.store');
        Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('game.products.destroy');

        // Market
        Route::get('/market', [MarketController::class, 'index'])->name('game.market');

        // Economy
        Route::get('/economy', [EconomyController::class, 'index'])->name('game.economy');

        // Technology & Research
        Route::get('/technology', [TechnologyController::class, 'index'])->name('game.technology');
        Route::post('/technology/research/{id}', [TechnologyController::class, 'startResearch'])->name('game.technology.research');

        // Factory
        Route::get('/factory', [FactoryController::class, 'index'])->name('game.factory');
        Route::post('/factory/build', [FactoryController::class, 'build'])->name('game.factory.build');
        Route::post('/factory/upgrade/{id}', [FactoryController::class, 'upgrade'])->name('game.factory.upgrade');

        // Logistics
        Route::get('/logistics', [LogisticController::class, 'index'])->name('game.logistics');
        Route::post('/logistics/upgrade/{id}', [LogisticController::class, 'upgrade'])->name('game.logistics.upgrade');
        Route::post('/logistics/expand', [LogisticController::class, 'expand'])->name('game.logistics.expand');

        // Investors
        Route::get('/investors', [InvestorController::class, 'index'])->name('game.investors');

        // Media & PR
        Route::get('/media', [MediaController::class, 'index'])->name('game.media');
        Route::post('/media/campaign', [MediaController::class, 'launchCampaign'])->name('game.media.campaign');

        // Legal
        Route::get('/legal', [LegalController::class, 'index'])->name('game.legal');

        // Events
        Route::get('/events', [EventController::class, 'index'])->name('game.events');
    });

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
