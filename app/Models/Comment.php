<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        'news_id',
        'user_id',
        'name',
        'email',
        'comment',
        'status',
        'ip_address',
        'parent_id',
    ];

    // The only fields sent to the public API. The reader's email and IP address stay private.
    protected $visible = ['id', 'news_id', 'parent_id', 'name', 'comment', 'created_at', 'replies'];

    public function news()
    {
        return $this->belongsTo(News::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function replies()
    {
        return $this->hasMany(Comment::class, 'parent_id')->where('status', 'approved');
    }

    public function parent()
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }
}
