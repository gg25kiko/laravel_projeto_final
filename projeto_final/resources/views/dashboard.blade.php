<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Minhas Encomendas
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border border-gray-700">
                <div class="p-6 text-gray-100">
                    
                    <h3 class="text-lg font-bold mb-4 text-blue-400">Histórico de Compras</h3>

                    @if($orders->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse text-gray-300">
                                <thead>
                                    <tr class="bg-gray-700 text-gray-200 border-b border-gray-600 text-sm uppercase">
                                        <th class="p-4">Encomenda #</th>
                                        <th class="p-4">Data</th>
                                        <th class="p-4">Estado</th>
                                        <th class="p-4">Itens Comprados</th>
                                        <th class="p-4 text-right">Total</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-700">
                                    @foreach($orders as $order)
                                        <tr class="hover:bg-gray-700/50 transition duration-150">
                                            
                                            <td class="p-4 font-bold text-white">
                                                #{{ $order->id }}
                                            </td>

                                            <td class="p-4 text-sm">
                                                {{ $order->created_at->format('d/m/Y H:i') }}
                                            </td>

                                            <td class="p-4">
                                                <span class="bg-green-900 text-green-300 py-1 px-3 rounded-full text-xs font-bold border border-green-700">
                                                    {{ ucfirst($order->status) }}
                                                </span>
                                            </td>

                                            <td class="p-4">
                                                <ul class="text-sm text-gray-400">
                                                    @foreach($order->items as $item)
                                                        <li class="flex items-center gap-2 mb-1">
                                                            <span class="text-gray-200 font-bold">{{ $item->quantity }}x</span> 
                                                            {{ $item->product ? $item->product->name : 'Produto Removido' }}
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </td>

                                            <td class="p-4 text-right font-bold text-blue-400 text-lg">
                                                {{ $order->total_price }} €
                                            </td>

                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-10">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-gray-600 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                            <p class="text-gray-400 text-lg">Ainda não fizeste nenhuma encomenda.</p>
                            <a href="{{ route('home') }}" class="inline-block mt-4 bg-blue-600 hover:bg-blue-500 text-white font-bold py-2 px-6 rounded transition">
                                Começar a Comprar
                            </a>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>