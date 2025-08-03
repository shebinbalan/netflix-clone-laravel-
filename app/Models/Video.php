<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{


    protected $fillable = ['title','slug', 'description', 'category_id', 'file_path', 'thumbnail','label','duration','preview_path','publish_at'];


    protected $casts = [
    'ab_variant' => 'string',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function bookmarks()
    {
        return $this->belongsToMany(User::class, 'bookmarks');
    }

    public function history()
    {
        return $this->hasMany(WatchHistory::class);
    }

    public function watchlistedBy()
{
    return $this->belongsToMany(User::class, 'watchlists')->withTimestamps();
}

public function likedBy()
{
    return $this->belongsToMany(User::class, 'likes')->withTimestamps();
}

public function comments()
{
    return $this->hasMany(Comment::class)->latest();
}

public function views()
{
    return $this->hasMany(View::class);
}
public function likes()
{
    return $this->belongsToMany(User::class, 'likes')->withTimestamps();
}

protected static function booted()
{
    static::creating(function ($video) {
        $video->slug = Str::slug($video->title) . '-' . uniqid();
    });
}

public function tags()
{
    return $this->belongsToMany(Tag::class);
}

}
