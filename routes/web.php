<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\HeroBannerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HRController;
use App\Http\Controllers\MissionVisionController;
use App\Http\Controllers\ObjectiveAdminController;
use App\Http\Controllers\ObjectiveController;
use App\Http\Controllers\PageEditorController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// =============================
// ADMIN PAGE EDITOR + OBJECTIVE
// =============================

Route::middleware('auth')->prefix('page')->group(function () {

    // UI pages (existing)
    Route::controller(PageEditorController::class)->group(function () {
        Route::get('banner', 'banner')->name('page.banner');
        
        Route::get('mission-vision', 'missionVision')->name('page.mission');
        Route::get('why-choose', 'whyChoose')->name('page.why');
        Route::get('services', 'services')->name('page.services');
        Route::get('contact', 'contact')->name('page.contact');
        Route::get('footer', 'footer')->name('page.footer');
    });

    // ADMIN OBJECTIVE CRUD
    Route::controller(ObjectiveAdminController::class)->group(function () {
        Route::get('objective', 'index')->name('page.objective');
        Route::post('objective/store', 'store')->name('page.objective.store');
        Route::put('objective/update', 'update')->name('page.objective.update');
        Route::delete('objective/destroy', 'destroy')->name('page.objective.destroy');
    });

});

// =============================
// HERO BANNER CRUD
// =============================

Route::middleware('auth')->prefix('page')->group(function () {

    Route::controller(HeroBannerController::class)->group(function () {
        Route::get('banner', 'index')->name('page.banner');
        Route::post('banner/store', 'store')->name('page.banner.store');
        
        // Change 'post' to 'put' for updating banner
        Route::put('banner/update', 'update')->name('heroBanner.update');
    });

});

// Define the route for updating the hero banner
Route::put('/hero-banner/update', [HeroBannerController::class, 'update'])->name('hero-banner.update');


// =============================
// MISSION & VISION
// =============================

Route::get('/mission-vision', [MissionVisionController::class, 'index'])->name('mv.index');
Route::post('/mission-vision/store', [MissionVisionController::class, 'store'])->name('mv.store');
Route::post('/mission-vision/update', [MissionVisionController::class, 'update'])->name('mv.update');

// =============================
// SIDEBAR HELPERS
// =============================

function set_active($route) {
    if (is_array($route )) {
        return in_array(Request::path(), $route) ? 'active' : '';
    }
    return Request::path() == $route ? 'active' : '';
}

function set_show($route) {
    if (is_array($route )) {
        return in_array(Request::path(), $route) ? 'show' : '';
    }
    return Request::path() == $route ? 'show' : '';
}

// =============================
// AUTH VIEWS
// =============================

Route::get('/login', function () {
    return view('auth.login');
});

Route::group(['middleware' => 'auth'], function() {
    Route::get('home', function() {
        return view('dashboard.home');
    });
});

Auth::routes();

// =============================
// AUTH CONTROLLERS
// =============================

Route::group(['namespace' => 'App\Http\Controllers\Auth'], function() {
    // login
    Route::controller(LoginController::class)->group(function () {
        Route::get('/login', 'login')->name('login');
        Route::post('/login', 'authenticate');
        Route::get('/logout', 'logout')->name('logout');
        Route::get('logout/page', 'logoutPage')->name('logout/page');
    });

    // register
    Route::controller(RegisterController::class)->group(function () {
        Route::get('/register', 'register')->name('register');
        Route::post('/register', 'storeUser')->name('register');
    });

    // forget password
    Route::controller(ForgotPasswordController::class)->group(function () {
        Route::get('forget-password', 'getEmail')->name('forget-password');
        Route::post('forget-password', 'postEmail')->name('forget-password');
    });

    // reset password
    Route::controller(ResetPasswordController::class)->group(function () {
        Route::get('reset-password/{token}', 'getPassword');
        Route::post('reset-password', 'updatePassword');
    });
});

// =============================
// MAIN APP ROUTES
// =============================

Route::group(['namespace' => 'App\Http\Controllers'], function() {
    // main dashboard
    Route::controller(HomeController::class)->group(function () {
        Route::get('/home', 'index')->middleware('auth')->name('home');
    });

    // account pages
    Route::controller(AccountController::class)->group(function () {
        Route::get('page/account/{user_id}', 'profileDetail')->middleware('auth');
    });

    // HR module
    Route::middleware('auth')->prefix('hr/')->group(function () {
        Route::controller(HRController::class)->group(function () {
            Route::get('employee/list', 'employeeList')->name('hr/employee/list');
            Route::post('employee/save', 'employeeSaveRecord')->name('hr/employee/save');
            Route::post('employee/update', 'employeeUpdateRecord')->name('hr/employee/update');
            Route::post('employee/delete', 'employeeDeleteRecord')->name('hr/employee/delete');

            Route::get('holidays/page', 'holidayPage')->name('hr/holidays/page');
            Route::post('holidays/save', 'holidaySaveRecord')->name('hr/holidays/save');
            Route::post('holidays/delete', 'holidayDeleteRecord')->name('hr/holidays/delete');

            Route::get('leave/employee/page', 'leaveEmployee')->name('hr/leave/employee/page');
            Route::get('create/leave/employee/page', 'createLeaveEmployee')->name('hr/create/leave/employee/page');
            Route::post('create/leave/employee/save', 'saveRecordLeave')->name('hr/create/leave/employee/save');
            Route::get('view/detail/leave/employee/{staff_id}', 'viewDetailLeave');

            Route::get('leave/hr/page', 'leaveHR')->name('hr/leave/hr/page');
            Route::get('attendance/page', 'attendance')->name('hr/attendance/page');
            Route::get('create/leave/hr/page', 'createLeaveHR')->name('hr/create/leave/hr/page');

            Route::post('get/information/leave', 'getInformationLeave')->name('hr/get/information/leave');

            Route::get('attendance/main/page', 'attendanceMain')->name('hr/attendance/main/page');
            Route::get('department/page', 'department')->name('hr/department/page');
            Route::post('department/save', 'saveRecorddepartment')->name('hr/department/save');
            Route::post('department/delete', 'deleteRecorddepartment')->name('hr/department/delete');
        });
    });

    // landing page
    Route::get('/', function() {
        return view('landing.index');
    });

    // ✅ PUBLIC OBJECTIVES LIST (landing/objectiveall or search)
    Route::get('/objectives', [ObjectiveController::class, 'search'])
        ->name('objectives.search');

    // ✅ OBJECTIVE DETAILS
    Route::get('/objectives/{objective}', [ObjectiveController::class, 'show'])
        ->name('objectives.show');
});

