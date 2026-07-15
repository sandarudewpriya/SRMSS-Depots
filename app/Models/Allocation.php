<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Allocation extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'depots_id',
        'vehicals_id',
        'drivers_id',
        'helpers_id',
        'routes_id',
        'users_id'
    ];

    public function schedule() :HasMany
    {
        return $this->hasMany(Schedule::class,'allocations_id');
    }

    public function user() :BelongsTo
    {
        return $this->belongsTo(User::class,'users_id');
    }

    public function route() :BelongsTo
    {
        return $this->belongsTo(Route::class,'routes_id');
    }

    public function depot() :BelongsTo
    {
        return $this->belongsTo(Depot::class,'depots_id');
    }
//HasOne to
    public function vehical() :BelongsTo
    {
        return $this->belongsTo(Vehical::class,'vehicals_id');
    }
//HasOne to
    public function helper() :BelongsTo
    {
        return $this->belongsTo(Helper::class,'helpers_id');
    }
//HasOne to
    public function driver() :BelongsTo
    {
        return $this->belongsTo(Driver::class,'drivers_id');
    }

}
