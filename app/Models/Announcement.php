<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'title',
        'body',
        'date',
        'file_path',
        'club_id',
        'posted_by',
    ];

    protected $casts = [
        'date' => 'date',
    ];
}

