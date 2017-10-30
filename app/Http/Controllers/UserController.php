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

}
