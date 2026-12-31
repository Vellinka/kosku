<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'kos_name',
        'whatsapp_number',
        'address',
        'latitude',
        'longitude',
    ];

    // Helper praktis biar gampang dipanggil di Blade mana pun
    public static function current(): self
    {
        return self::firstOrCreate([], [
            'kos_name' => 'KosKu',
        ]);
    }
}