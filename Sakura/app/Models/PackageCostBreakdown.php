<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackageCostBreakdown extends Model
{
    use HasFactory;

    protected $fillable = ['package_id', 'item_name', 'pos_key', 'description', 'estimated_price', 'sort_order'];

    public function package()
    {
        return $this->belongsTo(Package::class);
    }
}
