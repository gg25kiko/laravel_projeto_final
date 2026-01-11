<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    // Tabela de Encomendas (Cabeçalho)
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Quem comprou
        $table->decimal('total_price', 10, 2); // Quanto custou
        $table->string('status')->default('paid'); // Estado (pago, pendente, enviado)
        $table->timestamps();
    });

    // Tabela de Itens (Detalhes)
    Schema::create('order_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('order_id')->constrained()->onDelete('cascade');
        $table->foreignId('product_id')->constrained(); // Qual o produto
        $table->integer('quantity');
        $table->decimal('price', 10, 2); // Preço na altura da compra (importante se o preço mudar depois)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders_tables');
    }
};
