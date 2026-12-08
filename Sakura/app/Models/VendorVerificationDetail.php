<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VendorVerificationDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_verification_id',
        'verification_document_id',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
    ];

    public function verification()
    {
        return $this->belongsTo(VendorVerification::class, 'vendor_verification_id');
    }

    public function document()
    {
        return $this->belongsTo(VerificationDocument::class, 'verification_document_id');
    }
}
