<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Indicator_Reviewer extends Model
{
    use HasFactory;
    protected $table = 'indicator_reviewer';
    protected $fillable = ['indicator_id','reviewer_id'];
}
