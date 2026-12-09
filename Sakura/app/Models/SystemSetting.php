<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemSetting extends Model
{
    use HasFactory;

    protected $fillable = ['key', 'value', 'label'];

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $row = static::where('key', $key)->first();

        return $row ? $row->value : $default;
    }

    public static function setValue(string $key, mixed $value, ?string $label = null): void
    {
        static::updateOrCreate(
            ['key' => $key],
            array_filter(['value' => (string) $value, 'label' => $label], fn ($v) => $v !== null)
        );
    }
}
