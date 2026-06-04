<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BaganLanding extends Model
{
    use HasFactory;

    protected $table = 'bagan_landings';
    protected $guarded = ['id'];
    protected $primaryKey = 'id';
}
