<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Notifications\CommentLiked;

class Comment extends Model
{
 protected $fillable = ['user_id', 'video_id', 'body', 'rating','is_approved',
    'is_flagged',];


 
public function user() {
    return $this->belongsTo(User::class);
}

public function video() {
    return $this->belongsTo(Video::class);
}

public function likes() {
    return $this->belongsToMany(User::class, 'comment_likes')->withTimestamps();
}

public function like()
{
    // Assuming likes are saved already...
    $this->user->notify(new CommentLiked($this));
}

}
