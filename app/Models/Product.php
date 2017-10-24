<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
    ];

    /**
     * Get the restaurant that owns the product.
     */
    public function restaurant()
    {
        return $this->belongsTo('App\Models\Restaurant');
    }

}
