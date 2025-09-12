<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Session;

class Account extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'business_unit_id',
        'discount_id',
        'price_code_id',
        'account_code',
        'account_name',
        'short_name',   
    ];

    /**
     * Dynamically set the database connection based on the session.
     */
    public function getConnectionName()
    {
        return Session::get('db_connection', 'mysql'); // Default to 'mysql' if not set
    }

    public function business_unit() {
        return $this->belongsTo('App\Models\BusinessUnit');
    }

    public function discount() {
        return $this->belongsTo('App\Models\Discount');
    }

    public function price_code() {
        return $this->belongsTo('App\Models\PriceCode');
    }
}
