<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ForumThread;

class ForumCategory extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'slug', 'description', 'color', 'order'];

    public function threads()
    {
        return $this->hasMany(ForumThread::class);
    }
}
