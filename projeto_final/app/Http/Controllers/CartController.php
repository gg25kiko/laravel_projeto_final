<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;      // <--- NOVO
use App\Models\OrderItem;  // <--- NOVO
use Illuminate\Support\Facades\DB; // <--- NOVO (Para transações)
use Illuminate\Support\Facades\Log;

class CartController extends Controller
{

    public function index()
    {
        return view('cart');
    }

    public function addToCart($id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        // Debug
        Log::info('A adicionar ao carrinho: ' . $product->name);

        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->price,
                "image" => $product->image_path
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Produto adicionado ao carrinho!');
    }

    public function remove(Request $request)
    {
        if($request->id) {
            $cart = session()->get('cart');
            if(isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }
            session()->flash('success', 'Produto removido com sucesso');
        }
    }

    // --- NOVA FUNÇÃO DE CHECKOUT ---
    public function checkout()
    {
        Log::info('Iniciando processo de checkout...');

        $cart = session()->get('cart');

        // 1. Verificar se o carrinho está vazio
        if (!$cart || count($cart) == 0) {
            return redirect()->route('home')->with('error', 'O carrinho está vazio!');
        }

        // Iniciar Transação de BD (Segurança total)
        try {
            DB::beginTransaction();

            $total = 0;
            foreach ($cart as $id => $details) {
                $total += $details['price'] * $details['quantity'];
            }

            // 2. Criar a Encomenda
            $order = Order::create([
                'user_id' => auth()->id(), // Requer login!
                'total_price' => $total,
                'status' => 'pago',
            ]);

            Log::info('Encomenda criada. ID: ' . $order->id);

            // 3. Processar cada item
            foreach ($cart as $id => $details) {
                $product = Product::findOrFail($id);

                // Verificação de Stock Extra (Segurança)
                if ($product->stock < $details['quantity']) {
                    throw new \Exception("O produto {$product->name} já não tem stock suficiente.");
                }

                // Criar Item da Encomenda
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $id,
                    'quantity' => $details['quantity'],
                    'price' => $details['price']
                ]);

                // 4. ABATER O STOCK
                $product->decrement('stock', $details['quantity']);
                Log::info("Stock abatido para produto {$id}. Novo stock: " . ($product->stock - $details['quantity']));
            }

            // Confirmar Transação
            DB::commit();

            // 5. Limpar Carrinho
            session()->forget('cart');
            Log::info('Carrinho limpo e compra finalizada.');

            return redirect()->route('home')->with('success', 'Compra realizada com sucesso! Obrigado.');

        } catch (\Exception $e) {
            // Se algo correu mal, desfaz tudo na BD
            DB::rollBack();
            Log::error('Erro no checkout: ' . $e->getMessage());
            return redirect()->back()->with('success', 'Erro: ' . $e->getMessage()); // Uso 'success' para aparecer verde ou cria uma flash 'error' vermelha
        }
    }
}