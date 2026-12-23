<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reporter extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'state',
        'district',
        'contact',
        'email',
        'photo',
    ];

    // The only fields sent to the public API. Phone and email stay private.
    protected $visible = ['id', 'name', 'state', 'district', 'photo'];

    public function news()
    {
        return $this->hasMany(News::class);
    }
}
