<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Solution extends Model
{
    use HasFactory;

    protected $fillable = [
        'problem_id',
        'title',
        'description',
    ];

    // Add this relationship
    public function problem()
    {
        return $this->belongsTo(Problem::class);
    }
}