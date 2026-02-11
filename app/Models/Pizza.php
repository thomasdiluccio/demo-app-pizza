<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pizza extends Model
{
    /** @use HasFactory<\Database\Factories\PizzaFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'ingredients',
        'image_url',
    ];

    protected function casts(): array
    {
        return [
            'ingredients' => 'array',
        ];
    }
}
