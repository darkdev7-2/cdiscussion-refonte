<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ForumCategory;
use App\Models\ForumPost;
use App\Models\User;

class ForumThread extends Model
{
    use HasFactory;

    protected $fillable = ['forum_category_id', 'user_id', 'title', 'slug', 'is_locked', 'is_pinned', 'views_count'];

    public function category()
    {
        return $this->belongsTo(ForumCategory::class, 'forum_category_id');
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function posts()
    {
        return $this->hasMany(ForumPost::class);
    }

    public function latestPost()
    {
        return $this->hasOne(ForumPost::class)->latestOfMany();
    }
}
