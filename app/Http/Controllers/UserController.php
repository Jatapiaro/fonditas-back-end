<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Tymon\JWTAuth\Exceptions\JWTException;
use JWTAuth;
use App\User;
use App\Models\Order;
use Illuminate\Http\Response;
use App\Libraries\ErrorResponse;

class UserController extends Controller{

    public function myOrders() {
        $token = JWTAuth::getToken();
        if ( !$token ) {

          return response()->json(['error' => 'invalid credentials'], 401);

        } else {

            $user = JWTAuth::toUser( $token );
            $data['orders'] = $user->orders()->get();
            return response()->json( $data );

        }
    }

    public function myRestaurant() {

        $token = JWTAuth::getToken();

        if ( !$token ) {
            return response()->json(['error' => 'invalid credentials'], 401);
        } else {

            $user = JWTAuth::toUser( $token );
            $restaurant = $user->restaurant;
            if ( is_null( $restaurant ) ){
              return response()->json(['error' => 'invalid operation'], 406);
            }
            $data['restaurant'] = $user->restaurant;
            return response()->json( $data );

        }
    }

}
