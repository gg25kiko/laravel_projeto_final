<x-app-layout>
    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="bg-green-900 border border-green-600 text-green-100 px-4 py-3 rounded relative mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border border-gray-700">
                <table class="w-full text-left border-collapse text-gray-300">
                    <thead>
                        <tr class="bg-gray-700 text-gray-100 border-b border-gray-600">
                            <th class="p-4">Imagem</th>
                            <th class="p-4">Nome</th>
                            <th class="p-4">Preço</th>
                            <th class="p-4">Stock</th>
                            <th class="p-4">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        @foreach($products as $product)
                            <tr class="hover:bg-gray-700 transition duration-150">
                                <td class="p-4">
                                    @if($product->image_path)
                                        <img src="{{ asset('storage/' . $product->image_path) }}" class="w-12 h-12 object-cover rounded border border-gray-600">
                                    @else
                                        <div class="w-12 h-12 bg-gray-700 rounded flex items-center justify-center text-xs text-gray-500 border border-gray-600">N/A</div>
                                    @endif
                                </td>
                                <td class="p-4 font-bold text-white">{{ $product->name }}</td>
                                <td class="p-4 text-blue-400">{{ $product->price }} €</td>
                                <td class="p-4">
                                    @if($product->stock < 5)
                                        <span class="px-2 py-1 bg-red-900 text-red-200 rounded text-xs font-bold">Crítico: {{ $product->stock }}</span>
                                    @else
                                        <span class="text-green-400 font-bold">{{ $product->stock }}</span>
                                    @endif
                                </td>
                                <td class="p-4 flex gap-2">
                                    <a href="{{ route('admin.products.edit', $product->id) }}" class="bg-yellow-600 hover:bg-yellow-500 text-white px-3 py-1 rounded text-sm transition">
                                        Editar
                                    </a>

                                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Tem a certeza que quer apagar?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-600 hover:bg-red-500 text-white px-3 py-1 rounded text-sm transition">
                                            Apagar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>