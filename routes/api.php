<?php

use App\Http\Controllers\Api\CategoriesController;
use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

//All routes /api must be authenticated
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::group(["middleware" => ["api", "checkPassword", "changeLanguage"]], function () {
    Route::post("get-main-categories", [CategoriesController::class, 'index']);
    Route::post("get-category-byId", [CategoriesController::class, 'getCategoryById']);
    Route::post("change-status", [CategoriesController::class, 'changeStatus']);

    Route::group(['prefix' => 'admin', 'namespace' => 'Api'], function () {
        Route::post("login", [AuthController::class, 'login']);
    });
    Route::group(['prefix' => 'user', 'namespace' => 'Api'], function () {
        Route::post("login", [AuthController::class, 'userLogin']);
    });


});

Route::group(['prefix' => 'admin', "middleware" => ["api", "changeLanguage", "auth.guard:admin-api"]], function () {
    Route::post("logout", [AuthController::class, 'logout']);
    Route::post("create", [CategoriesController::class, 'create']);
    Route::post("update", [CategoriesController::class, 'update']);
    Route::post("delete", [CategoriesController::class, 'delete']);
    Route::post("get-all", [CategoriesController::class, 'index']);
    Route::post('category-by-id',[CategoriesController::class,'getCategoryById']);

});

Route::group(['prefix' => 'user', "middleware" => ["api", "changeLanguage", "auth.guard:user-api"]], function () {
    Route::post("profile", function () {
        return  Auth::user(); //return authenticated user data
    });

});

Route::group(["middleware" => ["api", "checkPassword", "changeLanguage", "auth.guard:admin-api"]], function () {
    Route::get('offers', [CategoriesController::class, 'index']);
    Route::post("logout", [AuthController::class, 'logout']);

});

