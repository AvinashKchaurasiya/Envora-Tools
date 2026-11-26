<?php

use App\Http\Controllers\Admin\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ToolCategoryController as AdminToolCategoryController;
use App\Http\Controllers\Admin\ToolController as AdminToolController;
use App\Http\Controllers\Admin\WebsiteSettingController;
use App\Http\Controllers\ToolController;
use App\Services\ToolService;
use Illuminate\Support\Facades\Route;

Route::get('/', function (ToolService $toolService) {
    return view('welcome', ['tools' => $toolService->visible(6)]);
})->name('home');
Route::get('tools', [ToolController::class, 'index'])->name('tools.index');
Route::get('tools/{tool}', [ToolController::class, 'show'])->name('tools.show');
Route::get('tool-categories/{toolCategory}', [ToolController::class, 'category'])->name('tool-categories.show');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
        Route::post('login', [AuthenticatedSessionController::class, 'store'])
            ->middleware('throttle:5,1')
            ->name('login.store');
    });

    Route::middleware(['auth', 'admin'])->group(function (): void {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::get('settings', [WebsiteSettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [WebsiteSettingController::class, 'update'])->name('settings.update');
        Route::resource('tool-categories', AdminToolCategoryController::class)->except(['show']);
        Route::resource('tools', AdminToolController::class)->except(['show']);
        Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    });
});
