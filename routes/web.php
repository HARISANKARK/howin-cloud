<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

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

Route::get('/', function () {
    return view('auth.login');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


Route::prefix('settings')->name('settings.')->group(function () {

    Route::resource('/permissions', App\Http\Controllers\Settings\PermissionController::class)->except('destroy');
    Route::get('/permissions/destroy/{id}', [App\Http\Controllers\Settings\PermissionController::class,'destroy'])->name('permissions.destroy');

    Route::get('/roles/destroy/{id}', [App\Http\Controllers\Settings\RoleController::class,'destroy'])->name('roles.destroy');
    Route::get('/roles/add-permission/{id}', [App\Http\Controllers\Settings\RoleController::class,'AddPermissionToRole'])->name('roles.add_permission_to_role');
    Route::put('/roles/give-permission/{id}', [App\Http\Controllers\Settings\RoleController::class,'GivePermissionToRole'])->name('roles.give_permission_to_role');
    Route::resource('/roles', App\Http\Controllers\Settings\RoleController::class)->except('destroy');

    Route::resource('/users', App\Http\Controllers\Settings\UserController::class)->except('destroy');
    Route::get('/users/destroy/{id}', [App\Http\Controllers\Settings\UserController::class,'destroy'])->name('users.destroy');

});

Route::group(['middleware'=>['permission:tasks']],function(){
    Route::get('tasks/destroy/{id}',[TaskController::class, 'destroy'])->name('tasks.destroy');   //delete
    Route::resource('tasks', App\Http\Controllers\TaskController::class)->except('destroy');
});
Route::resource('activity-logs', App\Http\Controllers\ActivityLogController::class);