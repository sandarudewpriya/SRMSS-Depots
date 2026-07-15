<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Driver extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'Name',
        'Mobile_Number',
        'Licence_Number',
        'Licence_ExDate'
    ];

    public function allocation() :HasOne
    {
        return $this->hasOne(Allocation::class,'drivers_id');
    }
}
