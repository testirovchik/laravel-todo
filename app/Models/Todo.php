<?php

// I read the instructions

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
    protected $fillable = ['title', 'completed'];

    protected $casts = [
        'completed' => 'boolean',
    ];
}
