<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bounty extends Model
{
    protected $fillable = ['user_id', 'title', 'description', 'reward_coins', 'status', 'fulfilled_by_note_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function fulfilledByNote()
    {
        return $this->belongsTo(Note::class, 'fulfilled_by_note_id');
    }
}
