<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackageTimeline extends Model
{
    use HasFactory;

    protected $fillable = ['package_id', 'phase_title', 'activity', 'sort_order'];

    public function package()
    {
        return $this->belongsTo(Package::class);
    }
}
