<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Session;

class PriceCode extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'code',
    ];

    /**
     * Dynamically set the database connection based on the session.
     */
    public function getConnectionName()
    {
        return Session::get('db_connection', 'mysql'); // Default to 'mysql' if not set
    }

    public function accounts() {
        return $this->hasMany('App\Models\Account');
    }

    public function price_code_products() {
        return $this->hasMany('App\Models\PriceCodeProduct');
    }
}
