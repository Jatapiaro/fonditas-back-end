<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Tymon\JWTAuth\Exceptions\JWTException;
use JWTAuth;
use App\User;
use Illuminate\Http\Response;
use App\Libraries\ErrorResponse;

class AuthController extends Controller{

  public function authenticate(){

    $credentials = request()->only('email','password');

    try {
      $token = JWTAuth::attempt($credentials);
      if ( !$token ) {
        return response()->json(['error' => 'invalid credentials'], 401);
      }
    } catch(JWTException $e) {
      return response()->json(['error' => 'something went wrong'], 500);
    }

    return response()->json(['token' => $token], 200);

  }

  public function store(){

    $data = [];
    $code = Response::HTTP_CREATED;

    try {

      $email = request()->input('user.email');
      $name = request()->input('user.name');
      $last_name = request()->input('user.last_name');
      $password = request()->input('user.password');
      $image = (request()->has('user.photoBase64'))? request()->input('user.photoBase64') : null;


      $user = User::create([
        'name' => $name,
        'last_name' => $last_name,
        'email' => $email,
        'password' => bcrypt($password),
        'photo_url' => $image
      ]);

      $token = JWTAuth::fromUser($user);
      $data['token'] = $token;

    } catch(\Illuminate\Database\QueryException $e){

      return response()->json(['error' => 'the email is already registered'], 422);

    }

    return response()->json($data, $code);

  }

  public function checkAvailability(){

    $email = request()->input('email');
    $data = [];
    $code = Response::HTTP_OK;

    try {
        $result = User::where('email', $email)->firstOrFail();
        $data['available'] = false;
    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        $data['available'] = true;
    } catch (\Illuminate\Database\QueryException $e) {
        return response()->json(['error' => 'there was an error on your request'], 400);
    }
    return response()->json($data, $code);

  }

}
