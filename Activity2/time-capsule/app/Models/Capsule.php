<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Capsule extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'message',
        'owner_name',
        'unlock_date',
        'status'
    ];

    // ✅ Check if capsule is unlocked
    public function isUnlocked()
    {
        return now()->toDateString() >= $this->unlock_date;
    }
}
