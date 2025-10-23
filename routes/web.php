<?php

use App\Livewire\Admin\Companies\Create;
use App\Livewire\Admin\Companies\Edit;
use App\Livewire\Admin\Companies\Index;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


    
Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');
    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});






Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', \App\Livewire\Admin\Dashboard::class)->name('dashboard');
    Route::prefix('companies')->name('companies.')->group(function () {
        Route::get('/', Index::class)->name('index');
        Route::get('/create', Create::class)->name('create');
        Route::get('/{id}/edit', Edit::class)->name('edit');

    });

    Route::middleware('company_context')->group(function () {
    // Companies routes

    Route::prefix('departments')->name('departments.')->group(function () { 
        Route::get('/create', \App\Livewire\Admin\Department\Create::class)->name('create');            
        Route::get('/{id}/edit', \App\Livewire\Admin\Department\Edit::class)->name('edit');
        Route::get('/', \App\Livewire\Admin\Department\Index::class)->name('index');            
    });
    Route::prefix('designations')->name('designations.')->group(function () {
            Route::get('/', \App\Livewire\Admin\Designation\Index::class)->name('index');
            Route::get('/create', \App\Livewire\Admin\Designation\Create::class)->name('create');
            Route::get('/{id}/edit', \App\Livewire\Admin\Designation\Edit::class)->name('edit');
        });

    // Employees routes
    Route::prefix('employees')->name('employees.')->group(function () {
        Route::get('/', \App\Livewire\Admin\Employees\Index::class)->name('index');
        Route::get('/create', \App\Livewire\Admin\Employees\Create::class)->name('create');
        Route::get('/{id}/edit', \App\Livewire\Admin\Employees\Edit::class)->name('edit');
    });

    // Contracts routes
    Route::prefix('contracts')->name('contracts.')->group(function () {
        Route::get('/', \App\Livewire\Admin\Contracts\Index::class)->name('index');
        Route::get('/create', \App\Livewire\Admin\Contracts\Create::class)->name('create');
        Route::get('/{id}/edit', \App\Livewire\Admin\Contracts\Edit::class)->name('edit');
    });

    // Payroll routes
    Route::prefix('payrolls')->name('payrolls.')->group(function () {
        Route::get('/', \App\Livewire\Admin\Payroll\Index::class)->name('index');
        Route::get('/{id}/show', \App\Livewire\Admin\Payroll\Show::class)->name('Show');


    });



    Route::prefix('Payment')->name('Payment.')->group(function () {
            Route::get('/', \App\Livewire\Admin\Payment\Index::class)->name('index');
            Route::get('/{id}/Show', \App\Livewire\Admin\Payment\Show::class)->name('Show');        
    });

});
});




require __DIR__.'/auth.php';