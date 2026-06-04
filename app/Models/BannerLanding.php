<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BannerLanding extends Model
{
    use HasFactory;
    protected $table = 'banner_landings';
    protected $guarded = ['id'];
    protected $primaryKey = 'id';
}
