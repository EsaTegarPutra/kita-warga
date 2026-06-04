<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Population extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'populations';
    protected $guarded = ['id'];
    protected $primaryKey = 'id';

    public function familyCard()
    {
        return $this->belongsTo(FamilyCard::class, 'kk_number', 'kk_number');
    }
}
