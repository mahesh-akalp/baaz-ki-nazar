<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ElectionResult extends Model
{
    use HasFactory;

    protected $table = 'election_results';

    protected $fillable = [
        'election_name',
        'party_name',
        'alliance_name',
        'seats_won',
        'seats_leading',
        'total_seats',
        'party_color'
    ];

    protected $casts = [
        'seats_won' => 'integer',
        'seats_leading' => 'integer',
        'total_seats' => 'integer'
    ];
}
