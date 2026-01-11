<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // cria coisas aleatorias na bd (obg gemini)
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // campos que podem ser preenchidos
    protected $fillable = [
        'name',
        'description',
        'size',
        'price',
        'stock',
        'image_path',
    ];

    // um produto pode estar em varias encomendas
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}