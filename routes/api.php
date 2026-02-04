<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CreatepostController;
use App\Http\Controllers\ConsultarpostController;
use App\Http\Controllers\UpdatepostController;
use App\Http\Controllers\DeletepostController;
use App\Http\Controllers\Admin\loginController;
use App\Http\Controllers\Admin\registerController;
use App\Http\Controllers\Admin\logoutController;
use App\Http\Controllers\Admin\AdminHomeController;

// Route::get('/', function () {
//     return view('welcome');
// });


Route::get("/consultarpost/{Id}", [ConsultarpostController::class ,"consultarpost"]);
Route::post('/createpost', [CreatePostController::class ,'createpost']);
Route::put("/updatepost", [UpdatepostController::class, "updatepost"]);
Route::delete("/deletepost/{Id}", [DeletepostController::class ,"deletepost"]);

Route::prefix('admin')->group(function () {

    // Route::get('/login', [AuthController::class, 'showLogin'])
    //     ->name('admin.login');

      // Route::get('/register', [AuthController::class, 'showRegister'])
    //     ->name('admin.register');

    // Route::get('/', [AdminHomeController::class, 'index'])
    // ->name('admin.home');


    // Route::post('/login', [loginController::class, 'login'])
    //     ->name('admin.login.submit');


    // Route::post('/register', [registerController::class, 'register'])
    //     ->name('admin.register.submit');

    // Route::post('/logout', [LogoutController::class, 'logout'])
    //     ->name('admin.logout');

});
