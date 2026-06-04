<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BoardController;
use App\Http\Controllers\CashTransactionController;
use App\Http\Controllers\FamilyCardController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LandingSettingController;
use App\Http\Controllers\PopulationController;
use App\Http\Controllers\SupportingDocumentController;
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

// Route::get('/', function () {
//     return view('welcome');
// });

Route::middleware('maintenance.mode')->group(function () {
    Route::get('/', [LandingController::class, 'index'])->name('landing_page');
    Route::get('/profil', [LandingController::class, 'profile'])->name('profile_page');
    Route::get('/kegiatan', [LandingController::class, 'event'])->name('event_page');
    Route::get('/infografis', [LandingController::class, 'infographic'])->name('infographic_page');
    Route::get('/dokumen', [LandingController::class, 'document'])->name('document_page');
});

Route::prefix('admin')->name('admin.')->group(function () {
    // Route::get('/auth/{key?}', [AdminAuthController::class, 'showLogin'])->name('show_login');
    // Route::post('/auth/{key?}', [AdminAuthController::class, 'login'])->name('login');
    Route::get('/auth', [AdminAuthController::class, 'showLogin'])->name('show_login');
    Route::post('/auth', [AdminAuthController::class, 'login'])->name('login');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware('admin.auth')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard_page');
        Route::prefix('pengurus')->name('pengurus.')->group(function () {
            Route::get('/', [BoardController::class, 'listBoard'])->name('board_page');
            Route::post('/store', [BoardController::class, 'storeBoard'])->name('store');
            Route::put('/update/{id}', [BoardController::class, 'updateBoard'])->name('update');
            Route::delete('/destroy/{id}', [BoardController::class, 'destroyBoard'])->name('destroy');
        });

        Route::prefix('penduduk')->name('population.')->group(function () {
            Route::get('/', [PopulationController::class, 'listPopulation'])->name('population_page');
            Route::post('/store', [PopulationController::class, 'storePopulation'])->name('store');
            Route::put('/update/{id}', [PopulationController::class, 'updatePopulation'])->name('update');
            Route::delete('/destroy/{id}', [PopulationController::class, 'destroyPopulation'])->name('destroy');
        });

        Route::prefix('keluarga')->name('family.')->group(function () {
            Route::get('/', action: [FamilyCardController::class, 'listFamilyCard'])->name('family_page');
            Route::post('/store', [FamilyCardController::class, 'storeFamilyCard'])->name('store');
            Route::put('/update/{id}', [FamilyCardController::class, 'updateFamilyCard'])->name('update');
            Route::delete('/destroy/{id}', [FamilyCardController::class, 'destroyFamilyCard'])->name('destroy');
        });

        Route::prefix('keuangan')->name('cash.')->group(function () {
            Route::get('/', [CashTransactionController::class, 'listCashTransaction'])->name('cash_page');
            Route::post('/store', [CashTransactionController::class, 'storeCashTransaction'])->name('store');
            Route::put('/update/{id}', [CashTransactionController::class, 'updateCashTransaction'])->name('update');
            Route::delete('/destroy/{id}', [CashTransactionController::class, 'destroyCashTransaction'])->name('destroy');
        });

        Route::prefix('dokumen')->name('document.')->group(function () {
            Route::get('/', [SupportingDocumentController::class, 'listSupportingDocument'])->name('document_page');
            Route::post('/store', [SupportingDocumentController::class, 'storeSupportingDocument'])->name('store');
            Route::put('/update/{id}', [SupportingDocumentController::class, 'updateSupportingDocument'])->name('update');
            Route::delete('/destroy/{id}', [SupportingDocumentController::class, 'destroySupportingDocument'])->name('destroy');
        });

        Route::prefix('setting')->name('setting.')->group(function () {
            Route::get('/', [LandingSettingController::class, 'index'])->name('setting_page');

            // ===================== GENERAL CONTENT =====================
            Route::prefix('general-landing')->name('general-landing.')->group(function () {
                Route::put('/', [LandingSettingController::class, 'updateGeneralLanding'])->name('update');
            });

            // ===================== PROFILE CONTENT =====================
            Route::prefix('profile-landing')->name('profile-landing.')->group(function () {
                Route::put('/', [LandingSettingController::class, 'updateProfileLanding'])->name('update');
            });

            // ===================== BANNER =====================
            Route::prefix('banner')->name('banner.')->group(function () {
                Route::post('/', [LandingSettingController::class, 'storeBanner'])->name('store');
                Route::put('/{id}', [LandingSettingController::class, 'updateBanner'])->name('update');
                Route::delete('/{id}', [LandingSettingController::class, 'destroyBanner'])->name('destroy');
            });

            // ===================== BANNER CONTENT (Banner Content) =====================
            Route::prefix('banner-content')->name('banner-content.')->group(function () {
                Route::put('/', [LandingSettingController::class, 'updateBannerContent'])->name('update');
            });

            // ===================== GALLERY =====================
            Route::prefix('gallery')->name('gallery.')->group(function () {
                Route::post('/', [LandingSettingController::class, 'storeGallery'])->name('store');
                Route::put('/{id}', [LandingSettingController::class, 'updateGallery'])->name('update');
                Route::delete('/{id}', [LandingSettingController::class, 'destroyGallery'])->name('destroy');
            });

            // ===================== BAGAN =====================
            Route::prefix('bagan')->name('bagan.')->group(function () {
                Route::post('/', [LandingSettingController::class, 'storeBagan'])->name('store');
                Route::put('/{id}', [LandingSettingController::class, 'updateBagan'])->name('update');
                Route::delete('/{id}', [LandingSettingController::class, 'destroyBagan'])->name('destroy');
            });

            // ===================== EVENT =====================
            Route::prefix('event')->name('event.')->group(function () {
                Route::post('/', [LandingSettingController::class, 'storeEvent'])->name('store');
                Route::put('/{id}', [LandingSettingController::class, 'updateEvent'])->name('update');
                Route::delete('/{id}', [LandingSettingController::class, 'destroyEvent'])->name('destroy');
            });
        });
    });
});
