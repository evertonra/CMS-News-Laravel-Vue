<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

    protected $fillable = ['nome', 'status', 'order'];

    protected $casts = [
        'status' => 'boolean',
    ];
}
