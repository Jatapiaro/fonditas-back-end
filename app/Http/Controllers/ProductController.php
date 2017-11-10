<?php

namespace App\Http\Controllers;

use App\User;
use App\Models\Restaurant;
use App\Models\Product;
use App\Http\Controllers\Controller;
use Illuminate\Http\Response;
use App\Libraries\ErrorResponse;
use Tymon\JWTAuth\Exceptions\JWTException;
use JWTAuth;

class ProductController extends Controller
{
    /**
     * Store a new product for a restaurant.
     * @return Response
     */
    public function store() {

        $data = [];
        $code = Response::HTTP_CREATED;

        try {

            $token = JWTAuth::getToken();
            if ( !$token ) {

              return response()->json(['error' => 'invalid credentials'], 401);

            } else {

              $user = JWTAuth::toUser( $token );
              $restaurant = $user->restaurant;

              if ( is_null( $restaurant ) ){
                return response()->json(['error' => 'invalid operation'], 406);
              }

              $product = new Product();
              $product->name = request()->input('product.name');
              $product->description = request()->input('product.description');
              $product->category = request()->input('product.category');
              $product->price = request()->input('product.price');
              $product->restaurant_id = $restaurant->id;
              $product->save();
              $data['product'] = $product;

            }

        } catch ( \Illuminate\Database\QueryException $e ) {
            // There was an error
            $code = Response::HTTP_UNPROCESSABLE_ENTITY;
            $data = [];
            $data['error'] = ErrorResponse::create($code, $e->getMessage());
        }
        return response()->json($data, $code);
    }

    /**
     * Update the status of a product.
     * @return Response
     */
    public function activeProducts() {
        $data = [];
        $token = JWTAuth::getToken();
        if ( !$token ) {
            return response()->json(['error' => 'invalid credentials'], 401);
        } else {

            $user = JWTAuth::toUser( $token );
            $restaurant = $user->restaurant;
            if ( is_null( $restaurant ) ){
              return response()->json(['error' => 'invalid operation'], 406);
            }

            $products = request()->input('products');

            $productsResponse = array();

            foreach ($products as $p ) {
                $product = Product::find($p);
                if ( !is_null( $product ) ) {
                    if ( $product->restaurant_id == $restaurant->id ) {
                        $product->active = true;
                        $product->save();
                        array_push($productsResponse, $product);
                    }
                }
            }

            $data['products'] = $productsResponse;
            return response()->json( $data, 200 );
        }
    }

}
