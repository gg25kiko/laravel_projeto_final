<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Novo Produto
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gray-800 p-6 shadow-sm sm:rounded-lg border border-gray-700 text-gray-200">
                
                <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block font-bold mb-1 text-gray-300">Nome:</label>
                        <input type="text" name="name" class="w-full bg-gray-700 border-gray-600 text-white rounded focus:ring-blue-500 focus:border-blue-500" required>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block font-bold mb-1 text-gray-300">Preço (€):</label>
                            <input type="number" step="0.01" name="price" class="w-full bg-gray-700 border-gray-600 text-white rounded focus:ring-blue-500 focus:border-blue-500" required>
                        </div>
                        <div>
                            <label class="block font-bold mb-1 text-gray-300">Stock:</label>
                            <input type="number" name="stock" class="w-full bg-gray-700 border-gray-600 text-white rounded focus:ring-blue-500 focus:border-blue-500" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold mb-1 text-gray-300">Tamanho:</label>
                        <select name="size" class="w-full bg-gray-700 border-gray-600 text-white rounded focus:ring-blue-500 focus:border-blue-500">
                            <option>S</option><option>M</option><option>L</option><option>XL</option>
                        </select>
                    </div>
                    
                    <div class="mb-6">
                        <label class="block font-bold mb-1 text-gray-300">Imagem:</label>
                        <input type="file" name="image" class="w-full bg-gray-700 border-gray-600 text-gray-300 rounded cursor-pointer file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-700">
                    </div>

                    <div class="flex gap-4">
                        <button type="submit" class="bg-green-600 hover:bg-green-500 text-white px-6 py-2 rounded font-bold transition">Guardar</button>
                        <a href="{{ route('admin.products.index') }}" class="bg-gray-600 hover:bg-gray-500 text-white px-6 py-2 rounded transition">Cancelar</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>