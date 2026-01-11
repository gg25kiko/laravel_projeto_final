<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>O Meu Carrinho</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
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
                    <a href="{{ route('home') }}" class="text-sm font-bold text-gray-300 hover:text-white flex items-center gap-2">
                        ← Continuar a Comprar
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="py-10 max-w-5xl mx-auto px-4">
        
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-white">O Meu Carrinho</h1>
        </div>

        @if(session('success'))
            <div class="bg-green-900 border border-green-600 text-green-100 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-gray-800 p-8 rounded shadow-lg border border-gray-700">
            <table class="w-full text-left border-collapse text-gray-300">
                <thead>
                    <tr class="border-b border-gray-700 text-gray-400 uppercase text-sm">
                        <th class="p-3 w-1/2">Produto</th>
                        <th class="p-3">Preço</th>
                        <th class="p-3">Qtd</th>
                        <th class="p-3">Subtotal</th>
                        <th class="p-3">Ação</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @php $total = 0 @endphp
                    @if(session('cart'))
                        @foreach(session('cart') as $id => $details)
                            @php $total += $details['price'] * $details['quantity'] @endphp
                            <tr class="hover:bg-gray-700/50 transition" data-id="{{ $id }}">
                                <td class="p-4 flex items-center">
                                    @if($details['image'])
                                        <img src="{{ asset('storage/' . $details['image']) }}" class="w-16 h-16 object-cover rounded mr-4 border border-gray-600">
                                    @else
                                        <div class="w-16 h-16 bg-gray-700 rounded mr-4 border border-gray-600 flex items-center justify-center text-xs">Sem Foto</div>
                                    @endif
                                    <span class="font-bold text-white">{{ $details['name'] }}</span>
                                </td>
                                <td class="p-4">{{ $details['price'] }} €</td>
                                <td class="p-4">
                                    <span class="border border-gray-600 bg-gray-900 px-3 py-1 rounded text-white">{{ $details['quantity'] }}</span>
                                </td>
                                <td class="p-4 font-bold text-blue-400">
                                    {{ $details['price'] * $details['quantity'] }} €
                                </td>
                                <td class="p-4">
                                    <button class="remove-from-cart text-red-400 hover:text-red-300 font-bold transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="5" class="text-center p-10 text-gray-500">
                                O carrinho está vazio. 
                                <a href="{{ route('home') }}" class="text-blue-400 hover:underline">Ir comprar algo!</a>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>

            <div class="mt-8 flex justify-end items-center border-t border-gray-700 pt-6">
                <div class="text-2xl font-bold mr-8 text-white">
                    Total: <span class="text-blue-400">{{ $total }} €</span>
                </div>
                
                @if(session('cart'))
                    @guest
                        <a href="{{ route('login') }}" class="bg-yellow-600 hover:bg-yellow-500 text-white px-8 py-3 rounded font-bold transition shadow-lg">
                            Faz Login para Comprar
                        </a>
                    @endguest

                    @auth
                        <form action="{{ route('cart.checkout') }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-green-600 hover:bg-green-500 text-white px-8 py-3 rounded font-bold transition shadow-lg">
                                Finalizar Compra
                            </button>
                        </form>
                    @endauth
                @endif
            </div>
        </div>
    </div>

    <script type="text/javascript">
        $(".remove-from-cart").click(function (e) {
            e.preventDefault();
            var ele = $(this);
            if(confirm("Tens a certeza que queres remover este produto?")) {
                $.ajax({
                    url: '{{ route('remove.from.cart') }}',
                    method: "DELETE",
                    data: {
                        _token: '{{ csrf_token() }}', 
                        id: ele.parents("tr").attr("data-id")
                    },
                    success: function (response) {
                        window.location.reload();
                    }
                });
            }
        });
    </script>
</body>
</html>