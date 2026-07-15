<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Depot extends Model
{

    public $timestamps = false;

    protected $fillable = [
        'Name',
        'Town'
    ];

    public function allocation() :HasMany
    {
        return $this->hasMany(Allocation::class,'depots_id');
    }

    public function userDepot() :HasMany
    {
        return $this->hasMany(User::class,'depots_id');
    }
}
