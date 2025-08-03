<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'preferences' => 'array', 
        ];
    }

    public function isAdmin(): bool
{
    return $this->role === 'admin';
}

public function bookmarks()
{
    return $this->belongsToMany(Video::class, 'bookmarks');
}

public function watchHistories()
{
    return $this->hasMany(WatchHistory::class);
}

public function watchHistory()
{
    return $this->hasMany(WatchHistory::class)->latest();
}

public function watchlist()
{
    return $this->belongsToMany(Video::class, 'watchlists')->withTimestamps();
}

public function subscription()
{
    return $this->hasOne(Subscription::class);
}

public function likedVideos()
{
    return $this->belongsToMany(Video::class, 'likes')->withTimestamps();
}

public function comments()
{
    return $this->hasMany(Comment::class);
}

public function views()
{
    return $this->hasMany(View::class);
}



}
