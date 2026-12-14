<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasFactory;

    protected $table = 'site_settings';

    protected $fillable = ['key', 'value'];

    public static function getValue(string $key, $default = null)
    {
        $row = static::query()->where('key', $key)->first();
        if (! $row || $row->value === null || $row->value === '') {
            return $default;
        }

        return $row->value;
    }

    public static function getMany(array $keysWithDefaults): array
    {
        $keys = array_keys($keysWithDefaults);
        $rows = static::query()->whereIn('key', $keys)->pluck('value', 'key')->toArray();
        $result = [];
        foreach ($keysWithDefaults as $key => $default) {
            $val = $rows[$key] ?? null;
            $result[$key] = ($val === null || $val === '') ? $default : $val;
        }

        return $result;
    }

    public static function setValue(string $key, $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
    }

    public static function setMany(array $data): void
    {
        foreach ($data as $key => $value) {
            static::setValue($key, is_bool($value) ? ($value ? '1' : '0') : $value);
        }
    }
}
