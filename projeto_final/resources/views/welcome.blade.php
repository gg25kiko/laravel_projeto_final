<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>A Minha Loja</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        gray: {
                            800: '#1f2937',
                            900: '#111827',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-900 text-gray-100 font-sans">

    <nav class="bg-gray-800 border-b border-gray-700 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="text-2xl font-bold text-white tracking-tight">
                        Minha<span class="text-blue-500">Loja</span>
                    </a>
                </div>

                <div class="flex items-center">
                    
                    <a href="{{ route('cart.index') }}" class="relative mr-6 text-gray-400 hover:text-blue-400 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        
                        @if(session('cart') && count(session('cart')) > 0)
                            <span class="absolute -top-2 -right-2 bg-red-600 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center">
                                {{ count(session('cart')) }}
                            </span>
                        @endif
                    </a>

                    @auth
                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('admin.products.index') }}" class="mr-4 text-sm font-bold text-gray-300 hover:text-white hidden md:inline-block">
                                Gerir Loja
                            </a>

                            <a href="{{ route('admin.products.create') }}" class="mr-6 bg-blue-600 hover:bg-blue-500 text-white font-bold py-2 px-4 rounded transition hidden md:inline-block">
                                + Novo
                            </a>
                        @endif
                        <div class="relative group h-full flex items-center">
                            <button class="flex items-center text-sm font-medium text-gray-300 hover:text-white focus:outline-none transition cursor-pointer">
                                <div>{{ Auth::user()->name }}</div>
                                <div class="ml-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>

                            <div class="hidden group-hover:block absolute top-12 right-0 w-48 bg-gray-800 rounded-md shadow-lg py-1 z-50 ring-1 ring-black ring-opacity-5 border border-gray-700">
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-gray-700 hover:text-white">
                                    O Meu Perfil
                                </a>
                                <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-gray-700 hover:text-white">
                                    Minhas Encomendas
                                </a>
                                <div class="border-t border-gray-700"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-400 hover:bg-gray-700 hover:text-red-300">
                                        Sair
                                    </button>
                                </form>
                            </div>
                        </div>

                    @else
                        <div class="space-x-4">
                            <a href="{{ route('login') }}" class="text-gray-300 hover:text-white font-semibold">Entrar</a>
                            <a href="{{ route('register') }}" class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded transition">Registar</a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-green-900 border border-green-600 text-green-100 px-4 py-3 rounded relative" role="alert">
                <strong class="font-bold">Sucesso!</strong>
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    <div class="py-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold mb-6 text-white">Novidades</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($products as $product)
                <div class="bg-gray-800 rounded-lg shadow-lg hover:shadow-xl transition duration-200 overflow-hidden border border-gray-700 flex flex-col">
                    <div class="h-48 bg-gray-700 flex items-center justify-center relative">
                        @if($product->image_path)
                            <img src="{{ asset('storage/' . $product->image_path) }}" class="h-full w-full object-cover">
                        @else
                            <span class="text-gray-500">Sem Imagem</span>
                        @endif
                    </div>
                    
                    <div class="p-4 flex flex-col flex-grow">
                        <h3 class="text-lg font-bold text-white truncate">{{ $product->name }}</h3>
                        
                        <div class="flex justify-between items-center text-sm text-gray-400 mb-2">
                            <span>{{ $product->size }}</span>
                            <span class="{{ $product->stock > 0 ? 'text-green-400' : 'text-red-400' }}">
                                Stock: {{ $product->stock }}
                            </span>
                        </div>
                        
                        <div class="mt-auto flex justify-between items-center pt-4">
                            <span class="text-xl font-bold text-blue-400">{{ $product->price }} €</span>
                            
                            @if($product->stock > 0)
                                <a href="{{ route('add.to.cart', $product->id) }}" class="text-sm bg-blue-600 text-white px-3 py-2 rounded hover:bg-blue-500 transition shadow-sm">
                                    Adicionar +
                                </a>
                            @else
                                <button disabled class="text-sm bg-gray-700 text-gray-500 px-3 py-2 rounded cursor-not-allowed border border-gray-600">
                                    Esgotado
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>