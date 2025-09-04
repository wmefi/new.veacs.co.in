<?php

use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\LiveCmesController;
use App\Http\Controllers\Admin\PhotosController;
use App\Http\Controllers\Admin\ReportsCmesController;
use App\Http\Controllers\Frontend\ClientController;
use Illuminate\Support\Facades\Route;

// =========  Frontend  =========
    Route::get('/', [ClientController::class, 'home'])->name('home');
    Route::get('/aboutUs', [ClientController::class, 'aboutUs'])->name('aboutUs');
    Route::get('/liveCmes', [ClientController::class, 'liveCmes'])->name('liveCmes');
    Route::get('/sevices', [ClientController::class, 'sevices'])->name('sevices');
    Route::get('/photos', [ClientController::class, 'photos'])->name('photos');
    Route::get('/contactUs', [ClientController::class, 'contactUs'])->name('contactUs');
    Route::post('/inquiry', [ClientController::class, 'inquiry'])->name('inquiry');
    Route::get('/reportCmes/{token}', [ClientController::class, 'reportCmes'])->name('reportCmes');
    Route::get('/captcha', [ClientController::class, 'generate'])->name('captcha.generate');

// =========  Admin  =========
Route::group(['prefix' => 'admin', 'namespace' => 'Admin'], function () {
    Route::get('/', [LoginController::class, 'showLoginForm']);
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('adminlogin', [LoginController::class, 'login'])->name('adminlogin');
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');

    Route::group(['middleware' => ['auth:admin', 'redirect_to_dashboard']], function () {
        Route::get('/dashboard', [HomeController::class, 'index'])->name('admin.dashboard');

        // =========  Manage Admins  =========
        Route::get('/adminList', [AdminController::class, 'adminList'])->name('adminList');
        Route::get('/addAdmin', [AdminController::class, 'addAdmin'])->name('addAdmin');
        Route::get('/editAdmin/{token}', [AdminController::class, 'editAdmin'])->name('editAdmin');
        Route::post('/addUpdateAdmin/{token?}', [AdminController::class, 'addUpdateAdmin'])->name('addUpdateAdmin');
        Route::put('/addUpdateAdmin/{token?}', [AdminController::class, 'addUpdateAdmin'])->name('addUpdateAdmin');
        Route::delete('/deleteAdmin/{token}', [AdminController::class, 'deleteAdmin'])->name('deleteAdmin');
        // =========  Manage Admins  =========

        // =========  Manage Photos  =========
        Route::get('/photosList', [PhotosController::class, 'photosList'])->name('photosList');
        Route::get('/addPhotos', [PhotosController::class, 'addPhotos'])->name('addPhotos');
        Route::post('/addUpdatePhotos/{token?}', [PhotosController::class, 'addUpdatePhotos'])->name('addUpdatePhotos');
        Route::get('/editPhotos/{token}', [PhotosController::class, 'editPhotos'])->name('editPhotos');
        Route::put('/addUpdatePhotos/{token?}', [PhotosController::class, 'addUpdatePhotos'])->name('addUpdatePhotos');
        Route::delete('/deletePhotos/{token}', [PhotosController::class, 'deletePhotos'])->name('deletePhotos');
        // =========  Manage Photos  =========

        // =========  Manage Contact US  =========
        Route::get('/inquiryList', [ContactController::class, 'inquiryList'])->name('inquiryList');
        Route::get('/contactList', [ContactController::class, 'contactList'])->name('contactList');
        Route::get('/editContactUs/{token}', [ContactController::class, 'editContactUs'])->name('editContactUs');
        Route::put('/addUpdateContactUs/{token}', [ContactController::class, 'addUpdateContactUs'])->name('addUpdateContactUs');
        // =========  Manage Contact US  =========

        // =========  Manage Live CMEs  =========
        Route::get('/liveCmesList', [LiveCmesController::class, 'liveCmesList'])->name('liveCmesList');
        Route::get('/addLiveCmes', [LiveCmesController::class, 'addLiveCmes'])->name('addLiveCmes');
        Route::post('/addUpdateLiveCmes/{token?}', [LiveCmesController::class, 'addUpdateLiveCmes'])->name('addUpdateLiveCmes');
        Route::get('/editLiveCmes/{token}', [LiveCmesController::class, 'editLiveCmes'])->name('editLiveCmes');
        Route::put('/addUpdateLiveCmes/{token?}', [LiveCmesController::class, 'addUpdateLiveCmes'])->name('addUpdateLiveCmes');
        Route::delete('/deleteLiveCmes/{token}', [LiveCmesController::class, 'deleteLiveCmes'])->name('deleteLiveCmes');
        // =========  Manage Live CMEs  =========

        // =========  Manage Live CME Reports  =========
        Route::get('/reportCmesList', [ReportsCmesController::class, 'reportCmesList'])->name('reportCmesList');
        Route::get('/addReportCmes', [ReportsCmesController::class, 'addReportCmes'])->name('addReportCmes');
        Route::post('/addUpdateReportCmes/{token?}', [ReportsCmesController::class, 'addUpdateReportCmes'])->name('addUpdateReportCmes');
        Route::get('/editReportCmes/{token}', [ReportsCmesController::class, 'editReportCmes'])->name('editReportCmes');
        Route::put('/addUpdateReportCmes/{token?}', [ReportsCmesController::class, 'addUpdateReportCmes'])->name('addUpdateReportCmes');
        Route::delete('/deleteReportCmes/{token}', [ReportsCmesController::class, 'deleteReportCmes'])->name('deleteReportCmes');
        Route::get('/openReportCmeFile/{folder}/{token}', [ReportsCmesController::class, 'openReportCmeFile'])->name('openReportCmeFile');
        // =========  Manage Live CME Reports  =========

        // =========  Manage Activity Log  =========
        Route::get('/activityLog', [ActivityLogController::class, 'activityLog'])->name('activityLog');
        // =========  Manage Imports  =========
    });
});
