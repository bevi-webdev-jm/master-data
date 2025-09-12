<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Session;

class Product extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'brand_id',
        'category_id',
        'stock_code',
        'description',
        'size',
        'bar_code',
    ];

    /**
     * Dynamically set the database connection based on the session.
     */
    public function getConnectionName()
    {
        return Session::get('db_connection', 'mysql'); // Default to 'mysql' if not set
    }

    public function brand() {
        return $this->belongsTo('App\Models\Brand');
    }

    public function category() {
        return $this->belongsTo('App\Models\Category');
    }

    public function price_code_products() {
        return $this->hasMany('App\Models\PriceCodeProduct');
    }
}
