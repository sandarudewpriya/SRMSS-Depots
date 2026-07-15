<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Schedule extends Model
{
    public $timestamps = false;
    protected $fillable = [
        'Date',
        'Time',
        'Status',
        'allocations_id'
    ];

    public function allocation() :BelongsTo
    {
        return $this->belongsTo(Allocation::class,'allocations_id');
    }
}
