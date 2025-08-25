<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\UserController;

Route::get('auth/login', [AuthController::class, 'login'])->name('login');
Route::post('auth/login', [AuthController::class, 'auth_login'])->name('auth_login');
Route::get('auth/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('auth/register', [AuthController::class, 'register'])->name('register');
Route::post('auth/register', [AuthController::class, 'auth_register'])->name('auth_register');

Route::group(['middleware' => 'adminuser'], function(){
    Route::get('panel/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

    Route::get('panel/role/list', [RoleController::class, 'list'])->name('role_list');
    Route::get('panel/role/add', [RoleController::class, 'add'])->name('role_add');
    Route::post('panel/role/add', [RoleController::class, 'insert'])->name('role_insert');
    Route::get('panel/role/edit/{id}', [RoleController::class, 'edit'])->name('role_edit');
    Route::put('panel/role/edit/{id}', [RoleController::class, 'update'])->name('role_update');
    Route::patch('panel/role/change_status/{id}', [RoleController::class, 'changeStatus'])->name('role_change_status');
    Route::get('panel/role/delete/{id}', [RoleController::class, 'delete'])->name('role_delete');
    Route::get('panel/roles/export', [RoleController::class, 'exportRole'])->name('role_export');

    Route::get('panel/permission/list', [PermissionController::class, 'list'])->name('permission_list');
    Route::get('panel/permission/add', [PermissionController::class, 'add'])->name('permission_add');
    Route::post('panel/permission/add', [PermissionController::class, 'store'])->name('permission_store');
    Route::get('panel/permission/edit/{id}', [RoleController::class, 'edit'])->name('permission_edit');
    Route::put('panel/permission/edit/{id}', [PermissionController::class, 'update'])->name('permission_update');
    Route::patch('panel/permission/change_status/{id}', [PermissionController::class, 'changeStatus'])->name('permission_change_status');
    Route::get('panel/permission/delete/{id}', [PermissionController::class, 'delete'])->name('permission_delete');
    Route::get('panel/permission/export', [PermissionController::class, 'exportPermission'])->name('permission_export');

    Route::resource('panel/user', UserController::class)->names([
        'index' => 'user_list',
        'create' => 'user_add',
        'store' => 'user_store',
        'edit' => 'user_edit',
        'update' => 'user_update',
        'destroy' => 'user_delete',
    ]);    
});