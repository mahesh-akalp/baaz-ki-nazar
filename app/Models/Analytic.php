<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Analytic extends Model
{
    use HasFactory;

    public $timestamps = false; // Using viewed_at timestamp instead

    protected $fillable = [
        'news_id',
        'page_url',
        'visitor_ip',
        'referrer',
        'user_agent',
        'viewed_at',
    ];

    protected $casts = [
        'viewed_at' => 'datetime',
    ];

    public function news()
    {
        return $this->belongsTo(News::class);
    }
}
