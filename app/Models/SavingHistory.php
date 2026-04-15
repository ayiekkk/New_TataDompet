<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SavingHistory extends Model
{
    protected $fillable = [
        'saving_id',
        'user_id',
        'amount',
        'date'
    ];

    public function savingRecord()
    {
        return $this->belongsTo(Saving::class);
    }
}
