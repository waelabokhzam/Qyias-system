<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Indicator extends Model
{
    use HasFactory;
      protected $table = 'indicator';
      protected $fillable = [
        'reference_number',
        'indicator_name',
        'description',
        'requirements',
        'deadline',
        'evidence_documents',
        'status',
        'owner_id',
        'ar_rej',
        'notes',
        'is_completed',
    ];


    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
    public function reviewers()
{
    return $this->belongsToMany(
        User::class,
        'indicator_reviewer',
        'indicator_id',
        'reviewer_id'
    )->withTimestamps();
}
public function documents() {
    return $this->hasMany(Document::class);
}
}
