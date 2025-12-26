<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SharedData extends Model
{
    protected $table = 'shared_data';

    protected $fillable = [
        'share_code',
        'files',
        'text_data',
        'expires_at'
    ];

    protected $casts = [
        'files' => 'array',
        'expires_at' => 'datetime'
    ];
}
