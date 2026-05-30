<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'plan_type', 'daily_note_views', 'last_note_view_date',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_banned' => 'boolean',
            'last_note_view_date' => 'date',
        ];
    }

    // Relationships
    public function notes(): HasMany
    {
        return $this->hasMany(Note::class);
    }

    public function managedGroups(): HasMany
    {
        return $this->hasMany(StudyGroup::class, 'admin_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function likes()
    {
        return $this->hasMany(NoteLike::class);
    }

    public function bookmarks()
    {
        return $this->hasMany(Bookmark::class);
    }

    public function followers()
    {
        return $this->belongsToMany(User::class, 'followers', 'user_id', 'follower_id');
    }

    public function following()
    {
        return $this->belongsToMany(User::class, 'followers', 'follower_id', 'user_id');
    }

    public function bounties()
    {
        return $this->hasMany(Bounty::class);
    }

    public function isPremium()
    {
        return $this->plan_type === 'premium';
    }

    public function canViewNote()
    {
        if ($this->isPremium()) {
            return true;
        }

        if ($this->last_note_view_date?->toDateString() !== now()->toDateString()) {
            $this->daily_note_views = 0;
            $this->last_note_view_date = now();
            $this->save();
        }

        return $this->daily_note_views < 2;
    }

    public function incrementNoteView()
    {
        if ($this->isPremium()) return;

        if ($this->last_note_view_date?->toDateString() !== now()->toDateString()) {
            $this->daily_note_views = 0;
        }
        $this->daily_note_views++;
        $this->last_note_view_date = now();
        $this->save();
    }
}
