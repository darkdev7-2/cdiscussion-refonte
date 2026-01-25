<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ForumThread;
use App\Models\User;

class ForumPost extends Model
{
    use HasFactory;

    protected $fillable = ['forum_thread_id', 'user_id', 'content', 'is_solution'];

    public function thread()
    {
        return $this->belongsTo(ForumThread::class, 'forum_thread_id');
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
