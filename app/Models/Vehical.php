<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Vehical extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'Bus_Number',
        'Seating_Capacity',
        'Service_Date',
        'Service_Mileage',
        'Licence_Update',
        'KM_Per_Litter',
        'Engin_Capacity'
    ];

    public function allocation() :HasOne
    {
        return $this->hasOne(Allocation::class,'vehicals_id');
    }
}
