<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    {{-- HEADER --}}
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100">
                                Product List
                            </h2>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Manage your product inventory.
                            </p>
                        </div>

                        {{-- TOMBOL AKSI ATAS --}}
                        <div class="flex items-center gap-3">
                            {{-- 1. Tombol Export: HANYA UNTUK ADMIN --}}
                            @if(Auth::user()->role === 'admin')
                                <a href="{{ route('product.export') }}"
                                   class="flex items-center gap-2 bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 text-gray-800 dark:text-gray-200 px-4 py-2 rounded shadow-sm transition text-sm font-medium">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                    </svg>
                                    Export Data
                                </a>
                            @endif

                            {{-- 2. Tombol Add Product: TETAP ADA UNTUK SEMUA --}}
                            <a href="{{ route('product.create') }}"
                               class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded shadow-sm transition text-sm font-medium">
                                + Add Product
                            </a>
                        </div>
                    </div>

                    {{-- FLASH MESSAGE --}}
                    @if (session('success'))
                        <div class="mb-4 px-4 py-3 bg-green-100 text-green-800 rounded border border-green-200">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- TABLE --}}
                    <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
                        <table class="min-w-full text-sm">
                            <thead class="bg-gray-100 dark:bg-gray-700/50">
                                <tr>
                                    <th class="px-4 py-3 font-semibold text-center uppercase tracking-wider">#</th>
                                    <th class="px-4 py-3 font-semibold text-left uppercase tracking-wider">Name</th>
                                    <th class="px-4 py-3 font-semibold text-center uppercase tracking-wider">Quantity</th>
                                    <th class="px-4 py-3 font-semibold text-center uppercase tracking-wider">Price</th>
                                    <th class="px-4 py-3 font-semibold text-center uppercase tracking-wider">Category</th>
                                    <th class="px-4 py-3 font-semibold text-center uppercase tracking-wider">Owner</th>
                                    <th class="px-4 py-3 font-semibold text-center uppercase tracking-wider">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse ($products as $product)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition">
                                    <td class="px-4 py-3 text-center">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-3 font-medium">{{ $product->name }}</td>
                                    <td class="px-4 py-3 text-center">{{ $product->quantity }}</td>
                                    <td class="px-4 py-3 text-center">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 text-center text-gray-500">
                                        {{ $product->category->name ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="px-2 py-1 bg-gray-100 dark:bg-gray-800 rounded text-xs">
                                            {{ $product->user->name ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            {{-- View: Bisa dilihat semua orang --}}
                                            <a href="{{ route('product.show', $product->id) }}"
                                               class="bg-blue-400 hover:bg-blue-500 text-white px-3 py-1 rounded text-xs transition">
                                                View
                                            </a>

                                            {{-- Edit & Delete: HANYA UNTUK ADMIN --}}
                                            @if(Auth::user()->role === 'ADMIN')
                                                <a href="{{ route('product.edit', $product->id) }}"
                                                   class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded text-xs transition">
                                                    Edit
                                                </a>

                                                <form action="{{ route('product.delete', $product->id) }}"
                                                      method="POST" class="inline" 
                                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs transition">
                                                        Delete
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="py-10 text-center text-gray-500 italic">
                                        No products found.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>