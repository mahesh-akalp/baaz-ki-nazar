<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'designation',
        'profile_photo',
        'biography',
        'social_links',
        'email',
        'mobile',
    ];

    // The only fields sent to the public API. Phone, email and login account stay private.
    protected $visible = ['id', 'name', 'designation', 'profile_photo', 'biography', 'social_links'];

    protected $casts = [
        'social_links' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function news()
    {
        return $this->hasMany(News::class);
    }
}
