<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',   // Pertence a qual encomenda?
        'product_id', // Qual produto foi comprado?
        'quantity',   // Quantos?
        'price',      // Quanto custava na altura?
    ];

    // Este item é de um produto específico
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Este item pertence a uma encomenda mãe
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}