<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CalculatorLog extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'budget', 'venue_type', 'guest_count', 'result_json'];

    protected $casts = [
        'result_json' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
