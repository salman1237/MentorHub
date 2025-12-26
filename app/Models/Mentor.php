<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mentor extends Model
{
    protected $fillable = [
        'name',
        'designation',
        'company',
        'description',
        'image_path',
        'display_order',
        'is_active'
    ];
}
