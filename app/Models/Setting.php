<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
    ];

    // Method untuk mengambil nilai setting
    public static function get($key, $default = null)
    {
        // Baris ini yang memicu error jika tabel settings belum ada
        return self::where('key', $key)->first()?->value ?? $default;
    }

    // Method untuk menyimpan/mengupdate nilai setting
    public static function set($key, $value)
    {
        return self::updateOrCreate(['key' => $key], ['value' => $value]);
    }
}
