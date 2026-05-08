<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EducationArticle extends Model
{
    protected $fillable = ['title', 'category', 'summary', 'content'];
}
