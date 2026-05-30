<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class NoteLike extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'note_id'];
}
