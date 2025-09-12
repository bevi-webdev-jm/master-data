<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Session;

class Branch extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'account_id',
        'region_id',
        'area_id',
        'channel_id',
        'branch_code',
        'branch_name',
    ];

    /**
     * Dynamically set the database connection based on the session.
     */
    public function getConnectionName()
    {
        return Session::get('db_connection', 'mysql'); // Default to 'mysql' if not set
    }

    public function account() {
        return $this->belongsTo('App\Models\Account');
    }

    public function region() {
        return $this->belongsTo('App\Models\Region');
    }

    public function area() {
        return $this->belongsTo('App\Models\Area');
    }

    public function channel() {
        return $this->belongsTo('App\Models\Channel');
    }
}
