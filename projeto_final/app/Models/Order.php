<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'total_price', // O valor total da compra
        'status',      // ex: 'pago', 'pendente'
    ];

    // Uma encomenda pertence a um user (quem comprou)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Uma encomenda não tem "um produto", tem "muitos itens"
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}