<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Session;

class PriceCodeProduct extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'price_code_id',
        'business_unit_id',
        'product_id',
        'price',
        'price_basis',
        'currency',
    ];

    /**
     * Dynamically set the database connection based on the session.
     */
    public function getConnectionName()
    {
        return Session::get('db_connection', 'mysql'); // Default to 'mysql' if not set
    }

    public function price_code() {
        return $this->belongsTo('App\Models\PriceCode');
    }

    public function business_unit() {
        return $this->belongsTo('App\Models\BusinessUnit');
    }

    public function product() {
        return $this->belongsTo('App\Models\Product');
    }
}
