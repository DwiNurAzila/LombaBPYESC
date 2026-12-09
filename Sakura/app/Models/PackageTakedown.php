<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackageTakedown extends Model
{
    use HasFactory;

    protected $fillable = ['package_id', 'admin_id', 'action_type', 'reason', 'vendor_appeal', 'status'];

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
