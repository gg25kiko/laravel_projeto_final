<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Necessário para apagar imagens
use Illuminate\Support\Facades\Log;     // Necessário para Debug

class ProductController extends Controller
{
    // --- PARTE PÚBLICA ---

    public function index()
    {
        Log::info('Visitante acessou a Homepage.');
        $products = Product::all();
        return view('welcome', compact('products'));
    }

    // --- PARTE DE ADMINISTRAÇÃO (CRUD) ---

    // 1. LISTAR (Admin Dashboard de Produtos)
    public function adminIndex()
    {
        Log::info('Admin acessou a lista de produtos.');
        $products = Product::all(); // Podes mudar para Product::paginate(10) no futuro
        return view('admin.products.index', compact('products'));
    }

    // 2. CRIAR (Formulário)
    public function create()
    {
        Log::info('Admin acessou o formulário de criação.');
        return view('admin.products.create');
    }

    // 3. GUARDAR (Ação de BD)
    public function store(Request $request)
    {
        Log::info('Tentativa de criar produto', $request->all());

        $data = $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'size' => 'required',
            'image' => 'nullable|image',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $data['image_path'] = $path;
            Log::info('Imagem guardada em: ' . $path);
        }

        Product::create($data);
        
        Log::info('Produto criado com sucesso.');
        return redirect()->route('admin.products.index')->with('success', 'Produto criado com sucesso!');
    }

    // 4. EDITAR (Formulário com dados preenchidos)
    public function edit($id)
    {
        Log::info('Admin vai editar o produto ID: ' . $id);
        $product = Product::findOrFail($id);
        return view('admin.products.edit', compact('product'));
    }

    // 5. ATUALIZAR (Ação de BD)
    public function update(Request $request, $id)
    {
        Log::info('Tentativa de atualizar produto ID: ' . $id);
        
        $product = Product::findOrFail($id);

        $data = $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'size' => 'required',
            'image' => 'nullable|image',
        ]);

        // Se carregou nova imagem, apaga a velha e guarda a nova
        if ($request->hasFile('image')) {
            if ($product->image_path) {
                Storage::disk('public')->delete($product->image_path);
                Log::info('Imagem antiga apagada.');
            }
            $path = $request->file('image')->store('products', 'public');
            $data['image_path'] = $path;
            Log::info('Nova imagem guardada em: ' . $path);
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Produto atualizado!');
    }

    // 6. APAGAR (Ação Destrutiva)
    public function destroy($id)
    {
        Log::info('Tentativa de apagar produto ID: ' . $id);
        
        $product = Product::findOrFail($id);

        // Apagar imagem se existir
        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }

        $product->delete();

        Log::info('Produto apagado com sucesso.');
        return redirect()->route('admin.products.index')->with('success', 'Produto eliminado!');
    }
}