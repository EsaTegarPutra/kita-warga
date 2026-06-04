<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GalleryLanding extends Model
{
    use HasFactory;
    protected $table = 'gallery_landings';
    protected $guarded = ['id'];
    protected $primaryKey = 'id';
}
