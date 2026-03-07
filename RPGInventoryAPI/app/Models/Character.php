<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Character extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'name',
        'level',
        'user_id',
    ];

    public function setUser()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
