<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Problem extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
    ];

    // Add this relationship
    public function solutions()
    {
        return $this->hasMany(Solution::class);
    }
}