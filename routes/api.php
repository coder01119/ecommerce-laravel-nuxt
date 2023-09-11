<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\APIController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/login', [APIController::class, 'login']);
Route::post('/login/token', [APIController::class, 'create_token']);
Route::post('/register', [APIController::class, 'register']);
Route::post('/forget-password', [APIController::class, 'forget_pass']);
Route::post('/reset-password', [APIController::class, 'reset_pass']);

Route::middleware('auth:sanctum')->group( function() {
    // Customer APIs
    Route::get("/customers", [CustomerController::class, 'index']);
    Route::get("/customers/{customer}", [CustomerController::class, 'show']);
    Route::post("/customers", [CustomerController::class, 'store']);
    Route::put("/customers/{customer}", [CustomerController::class, 'update']);
    Route::delete("/customers/{customer}", [CustomerController::class, 'destroy']);

    Route::controller(CategoryController::class)->group(function() {
        Route::prefix('categories')->group(function () {
            Route::get("/", "index");
            Route::get("/{category}", "show");
            Route::post("/", "store");
            Route::put("/{category}", "update");
            Route::delete("/{category}", "destroy");
        });
    });
});