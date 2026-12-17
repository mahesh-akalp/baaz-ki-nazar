<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CricketMatch extends Model
{
    use HasFactory;

    protected $table = 'cricket_matches';

    protected $fillable = [
        'match_title',
        'team_a',
        'team_b',
        'team_a_score',
        'team_b_score',
        'status_message',
        'is_live'
    ];

    protected $casts = [
        'is_live' => 'boolean'
    ];
}
