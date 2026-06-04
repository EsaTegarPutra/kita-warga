<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfileLanding extends Model
{
    use HasFactory;

    protected $table = 'profile_landings';
    protected $guarded = ['id'];
    protected $primaryKey = 'id';
}
