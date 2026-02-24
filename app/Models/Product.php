<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product
{
    //типізація властивостей для стабільності
    public int $id;
    public string $name;
    public float $price;

    public function __construct(int $id, string $name, float $price)
    {
        $this->id = $id;
        $this->name = $name;
        $this->price = $price;
    }

    // дані (завдання 1.6)
    public static function all(): array
    {
        return [
            new self(1, 'Крем', 15000.50),
            new self(2, 'Тонер', 1200.00),
            new self(3, 'Сироватка', 450.00),
        ];
    }
}
