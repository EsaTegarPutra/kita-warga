<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SupportingDocument extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'supporting_documents';
    protected $guarded = ['id'];
    protected $primaryKey = 'id';
}
