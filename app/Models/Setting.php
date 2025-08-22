<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key','value'];

    public $timestamps = true;

    public static function get(string $key, $default = null)
    {
        $row = static::query()->where('key', $key)->first();
        return $row ? static::cast($row->value) : $default;
    }

    public static function set(string $key, $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => is_array($value) ? json_encode($value) : $value]);
    }

    protected static function cast($value)
    {
        if (is_null($value)) return null;
        $trim = trim($value);
        if ($trim === '' ) return '';
        if (in_array(strtolower($trim), ['true','false'])) return strtolower($trim) === 'true';
        if (is_numeric($trim)) return $trim + 0; // cast to int/float
        // try json
        $json = json_decode($value, true);
        return json_last_error() === JSON_ERROR_NONE ? $json : $value;
    }
}
