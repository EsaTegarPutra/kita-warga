<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventLanding extends Model
{
    use HasFactory;
    protected $table = 'event_landings';
    protected $guarded = ['id'];
    protected $primaryKey = 'id';
}
