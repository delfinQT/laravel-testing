<?php

namespace App\Models;

use Database\Factories\EquipmentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    /** @use HasFactory<EquipmentFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'serial_number',
        'category',
        'status',
        'purchased_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'purchased_at' => 'date',
        ];
    }
}
