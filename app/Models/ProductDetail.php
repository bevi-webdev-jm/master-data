<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Session;

class ProductDetail extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'product_id',
        'weight',
        'volume',
        'pallet',
        'core_group',
        'stock_uom',
        'order_uom',
        'other_uom',
        'order_uom_conversion',
        'other_uom_conversion',
        'order_uom_operator',
        'other_uom_operator',
    ];

    /**
     * Dynamically set the database connection based on the session.
     */
    public function getConnectionName()
    {
        return Session::get('db_connection', 'mysql'); // Default to 'mysql' if not set
    }

    public function product() {
        return $this->belongsTo('App\Models\Product');
    }
}
