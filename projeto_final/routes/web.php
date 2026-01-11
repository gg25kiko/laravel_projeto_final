<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PÁGINA INICIAL (A Montra - Pública)
|--------------------------------------------------------------------------
*/
Route::get('/', [ProductController::class, 'index'])->name('home');

/*
|--------------------------------------------------------------------------
| CARRINHO DE COMPRAS (Acessível a todos ou só logados, tu decides)
|--------------------------------------------------------------------------
*/
Route::get('/carrinho', [CartController::class, 'index'])->name('cart.index');
Route::get('/adicionar-ao-carrinho/{id}', [CartController::class, 'addToCart'])->name('add.to.cart');
Route::delete('/remover-do-carrinho', [CartController::class, 'remove'])->name('remove.from.cart');

/*
|--------------------------------------------------------------------------
| UTILIZADORES AUTENTICADOS (Regular Users + Admins)
|--------------------------------------------------------------------------
| Acesso ao Dashboard (Histórico de Encomendas) e Perfil.
*/
Route::middleware('auth')->group(function () {
    
    // Historico de encomendas)
    Route::get('/dashboard', function () {
        // Busca as encomendas do user logado
        // 'with' carrega logo os itens e os produtos para ser mais rápido (Eager Loading)
        $orders = Auth::user()->orders()->with('items.product')->latest()->get();
        
        return view('dashboard', compact('orders'));
    })->name('dashboard');

    // Perfil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
});

/*
|--------------------------------------------------------------------------
| ÁREA DE ADMINISTRAÇÃO (Protegida pelo Middleware 'admin')
|--------------------------------------------------------------------------
| AQUI ESTÁ A CORREÇÃO: Adicionei 'admin' à lista de middlewares.
| Se o user não tiver role='admin', recebe erro 403.
*/
Route::middleware(['auth', 'admin'])->group(function () {
    
    // Listar Produtos (Painel Admin)
    Route::get('/admin/products', [ProductController::class, 'adminIndex'])
        ->name('admin.products.index');

    // Criar Produto
    Route::get('/admin/products/create', [ProductController::class, 'create'])
        ->name('admin.products.create');
    Route::post('/admin/products', [ProductController::class, 'store'])
        ->name('admin.products.store');

    // Editar Produto
    Route::get('/admin/products/{id}/edit', [ProductController::class, 'edit'])
        ->name('admin.products.edit');
    Route::put('/admin/products/{id}', [ProductController::class, 'update'])
        ->name('admin.products.update');

    // Apagar Produto
    Route::delete('/admin/products/{id}', [ProductController::class, 'destroy'])
        ->name('admin.products.destroy');
});

require __DIR__.'/auth.php';