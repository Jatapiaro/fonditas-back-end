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

Route::post('/register', 'AuthController@register');

Route::post('/authenticate', 'AuthController@authenticate');

Route::post('/checkAvailability', 'AuthController@checkAvailability');

Route::get('/user', function (Request $request) {
    return ['name' => 'Jacobo'];
})->middleware('jwt.auth');
