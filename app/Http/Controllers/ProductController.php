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
use Illuminate\Database\Eloquent\ModelNotFoundException as ModelNotFoundException;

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
              if( request()->has('product.photo_url') ){
                $product->photo_url =  request()->input('product.photo_url');
              }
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
    * Modifies the value of a product.
    * @return Response
    */
    public function update() {

        $data = [];
        $code = 200;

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

              $product = Product::findOrFail( request()->input('product.id') );
              $product->name = request()->input('product.name');
              $product->description = request()->input('product.description');
              $product->category = request()->input('product.category');
              $product->price = request()->input('product.price');
              if( request()->has('product.photo_url') ){
                $product->photo_url =  request()->input('product.photo_url');
              }
              $product->save();
              $data['product'] = $product;

            }

        } catch ( \Illuminate\Database\QueryException $e ) {
            // There was an error
            $code = Response::HTTP_UNPROCESSABLE_ENTITY;
            $data = [];
            $data['error'] = ErrorResponse::create($code, $e->getMessage());
        } catch( ModelNotFoundException $e ) {
            return response()->json(['error' => 'invalid operation'], 406);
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

            $activeProducts = $restaurant->products;
            /*foreach ( $activeProducts as $p ) {
                $product->active = false;
                $product->sold_out = false;
                $product->save();
            }*/

            $products = request()->input('products');

            $productsResponse = array();

            foreach ( $products as $p ) {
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
            $data['allProd'] = $activeProducts;
            return response()->json( $data, 200 );
        }
    }

}
