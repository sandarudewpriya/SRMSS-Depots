<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AllocationController;
use App\Http\Controllers\DepotController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\HelperController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\VehicleController;
use App\Http\Middleware\AdminValidate;
use App\Http\Middleware\UserValidate;
use Illuminate\Support\Facades\Route;

Route::get('/',[HomeController::class,'index'])->name('home');
Route::get('/search',[HomeController::class,'search'])->name('home.search');

Route::middleware(['guest'])->group(function (){
    Route::get('/login',[LoginController::class,'index'])->name('login');
    Route::post('/login',[LoginController::class,'store'])->name('login.store');

    Route::get('/reset-password',[LoginController::class,'passwordResetindex'])->name('password');
    Route::post('/reset-password',[LoginController::class,'resetPassword'])->name('password.reset');
});

Route::middleware(['auth'])->group(function (){
    //Auth
    Route::post('/logout',[LoginController::class,'logout'])->name('logout');
    Route::get('/user/{id}/myprofile',[HomeController::class,'profile'])->name('profile');

//Schedule
    Route::get('/schedule',[ScheduleController::class,'index'])->name('schedule');
    Route::get('/schedule/search',[ScheduleController::class,'search'])->name('schedule.search');
    Route::get('/schedule/create',[ScheduleController::class,'create'])->name('schedule.create');
    Route::post('/schedule/create',[ScheduleController::class,'store'])->name('schedule.store');
    Route::get('/schedule/{id}/update',[ScheduleController::class,'edit'])->name('schedule.edit');
    Route::put('/schedule/{id}/update',[ScheduleController::class,'update'])->name('schedule.update');
    Route::delete('/schedule/{id}/delete',[ScheduleController::class,'destroy'])->name('schedule.delete');
    Route::get('/schedule/export-pdf',[ScheduleController::class,'exportPdf'])->name('schedule.pdf');

//Route
    Route::get('/route',[RouteController::class,'index'])->name('route');
    Route::get('/route/search',[RouteController::class,'search'])->name('route.search');
    Route::get('/route/create',[RouteController::class,'create'])->name('route.create');
    Route::post('/route/create',[RouteController::class,'store'])->name('route.store');
    Route::get('/route/{id}/update',[RouteController::class,'edit'])->name('route.edit');
    Route::put('/route/{id}/update',[RouteController::class,'update'])->name('route.update');
    Route::delete('/route/{id}/delete',[RouteController::class,'destroy'])->name('route.delete');

//Vehicle
    Route::get('/vehicle',[VehicleController::class,'index'])->name('vehicle');
    Route::get('/vehicle/search',[VehicleController::class,'search'])->name('vehicle.search');
    Route::get('/vehicle/create',[VehicleController::class,'create'])->name('vehicle.create');
    Route::post('/vehicle/create',[VehicleController::class,'store'])->name('vehicle.store');
    Route::get('/vehicle/{id}/update',[VehicleController::class,'edit'])->name('vehicle.edit');
    Route::put('/vehicle/{id}/update',[VehicleController::class,'update'])->name('vehicle.update');
    Route::delete('/vehicle/{id}/delete',[VehicleController::class,'destroy'])->name('vehicle.delete');

//Driver
    Route::get('/driver',[DriverController::class,'index'])->name('driver');
    Route::get('/driver/search',[DriverController::class,'search'])->name('driver.search');
    Route::get('/driver/create',[DriverController::class,'create'])->name('driver.create');
    Route::post('/driver/create',[DriverController::class,'store'])->name('driver.store');
    Route::get('/driver/{id}/update',[DriverController::class,'edit'])->name('driver.edit');
    Route::put('/driver/{id}/update',[DriverController::class,'update'])->name('driver.update');
    Route::delete('/driver/{id}/delete',[DriverController::class,'destroy'])->name('driver.delete');

//Helper
    Route::get('/helper',[HelperController::class,'index'])->name('helper');
    Route::get('/helper/search',[HelperController::class,'search'])->name('helper.search');
    Route::get('/helper/create',[HelperController::class,'create'])->name('helper.create');
    Route::post('/helper/create',[HelperController::class,'store'])->name('helper.store');
    Route::get('/helper/{id}/update',[HelperController::class,'edit'])->name('helper.edit');
    Route::put('/helper/{id}/update',[HelperController::class,'update'])->name('helper.update');
    Route::delete('/helper/{id}/delete',[HelperController::class,'destroy'])->name('helper.delete');

//Allocation
    Route::get('/allocation',[AllocationController::class,'index'])->name('allocation');
    Route::get('/allocation/search',[AllocationController::class,'search'])->name('allocation.search');
    Route::get('/allocation/create',[AllocationController::class,'create'])->name('allocation.create');
    Route::post('/allocation/create',[AllocationController::class,'store'])->name('allocation.store');
    //Route::get('/allocation/{id}/update',[AllocationController::class,'edit'])->name('allocation.edit');
    //Route::put('/allocation/{id}/update',[AllocationController::class,'update'])->name('allocation.update');
    Route::delete('/allocation/{id}/delete',[AllocationController::class,'destroy'])->name('allocation.delete');

//Depot
    Route::get('/depot',[DepotController::class,'index'])->name('depot')
        ->middleware(UserValidate::class);
    Route::get('/depot/search',[DepotController::class,'search'])->name('depot.search')
        ->middleware(UserValidate::class);
    Route::get('/depot/create',[DepotController::class,'create'])->name('depot.create')
        ->middleware(UserValidate::class);
    Route::post('/depot/create',[DepotController::class,'store'])->name('depot.store')
        ->middleware(UserValidate::class);
    Route::get('/depot/{id}/update',[DepotController::class,'edit'])->name('depot.edit')
        ->middleware(UserValidate::class);
    Route::put('/depot/{id}/update',[DepotController::class,'update'])->name('depot.update')
        ->middleware(UserValidate::class);
    Route::delete('/depot/{id}/delete',[DepotController::class,'destroy'])->name('depot.delete')
        ->middleware(UserValidate::class);

//Admin
    Route::get('/admin',[AdminController::class,'index'])->name('admin')
        ->middleware(AdminValidate::class);
    Route::get('/admin/search',[AdminController::class,'search'])->name('admin.search')
        ->middleware(AdminValidate::class);
    Route::get('/admin/create',[AdminController::class,'create'])->name('admin.create')
        ->middleware(AdminValidate::class);
    Route::post('/admin/create',[AdminController::class,'store'])->name('admin.store')
        ->middleware(AdminValidate::class);
    Route::get('/admin/{id}/update',[AdminController::class,'edit'])->name('admin.edit')
        ->middleware(AdminValidate::class);
    Route::put('/admin/{id}/update',[AdminController::class,'update'])->name('admin.update')
        ->middleware(AdminValidate::class);
    Route::delete('/admin/{id}/delete',[AdminController::class,'destroy'])->name('admin.delete')
        ->middleware(AdminValidate::class);
});


