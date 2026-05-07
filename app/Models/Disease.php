<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Disease extends Model
{
    use HasFactory;

    // Mengizinkan mass assignment untuk operasi CRUD
    protected $fillable = [
        'name',
        'plant_type',
        'description',
        'solution',
    ];
}