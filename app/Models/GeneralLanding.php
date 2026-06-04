<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GeneralLanding extends Model
{
    use HasFactory;

    protected $table = 'general_landings';
    protected $guarded = ['id'];
    protected $casts = [
        'maintenance_mode' => 'boolean',
    ];
}
