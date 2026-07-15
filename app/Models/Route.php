<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Route extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'Route_Number',
        'Name',
        'Start_Town',
        'End_Town',
        'Description',
        'Total_Distance',
        'Map_Link'
    ];

    public function allocation() :HasMany
    {
        return $this->hasMany(Allocation::class,'routes_id');
    }
}
