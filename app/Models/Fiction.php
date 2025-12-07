<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fiction extends Model
{
    protected $fillable = ["name", "content", "rating"];
    /** @use HasFactory<\Database\Factories\FictionFactory> */
    use HasFactory;
}
