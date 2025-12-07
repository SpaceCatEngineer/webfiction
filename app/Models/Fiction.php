<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fiction extends Model
{
    protected $fillable = ["name", "content", "rating", "user_id"];
    /** @use HasFactory<\Database\Factories\FictionFactory> */
    use HasFactory;

    public function user() {
        return $this->belongsTo(User::class);
    }
}
