<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoReport extends Model
{

    protected $fillable = ['video_id', 'user_id', 'reason', 'resolved_at'];
    
        public function user() {
        return $this->belongsTo(User::class);
    }
    public function video() {
        return $this->belongsTo(Video::class);
    }
}
