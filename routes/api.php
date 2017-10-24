<?php

use Illuminate\Http\Request;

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

Route::post('/register', 'AuthController@store');

Route::post('/authenticate', 'AuthController@authenticate');

Route::post('/checkAvailability', 'AuthController@checkAvailability');

Route::group(['middleware' => ['jwt.auth']], function(){

    Route::get('/user', function (Request $request) {
        return ['name' => 'Jacobo'];
    });

    /*
    |--------------------------------------------------------------------------
    | Rutas de fonditas
    |--------------------------------------------------------------------------
    */
    Route::get('/restaurants', 'RestaurantController@index')->name('restaurants.index');
    Route::post('/restaurants', 'RestaurantController@store')->name('restaurants.store');

    /*
    |--------------------------------------------------------------------------
    | Rutas de productos de fonditas
    |--------------------------------------------------------------------------
    */
    //Route::get('/products', 'ProductController@index')->name('products.index');
    Route::post('/products', 'ProductController@store')->name('products.store');


});
