<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EntryCard extends Model
{
    protected $fillable = [
        'resident_id',
        'card_number',
        'type',
        'status',
        'issued_at',
        'expired_at',
        'notes'
    ];

    public function resident()
    {
        return $this->belongsTo(User::class, 'resident_id');
    }
}