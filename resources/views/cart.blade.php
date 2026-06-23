<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Keranjang Belanja - TUKU</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased flex flex-col min-h-screen">

    <!-- Navbar Component -->
    <x-navbar />

    <!-- Main Content -->
    <main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 w-full">
        
        <h1 class="text-3xl font-bold tracking-tight text-gray-900 mb-8">Keranjang Belanja</h1>

        <div class="lg:grid lg:grid-cols-12 lg:items-start lg:gap-x-12 xl:gap-x-16">
            
            <section aria-labelledby="cart-heading" class="lg:col-span-7">
                <h2 id="cart-heading" class="sr-only">Items in your shopping cart</h2>

                <ul role="list" class="divide-y divide-gray-200 border-b border-t border-gray-200">
                    @forelse($cartItems as $item)
                        <li class="flex py-6 sm:py-10">
                            <div class="flex-shrink-0">
                                @if($item->product->image)
                                    <img src="{{ Storage::url($item->product->image) }}" alt="{{ $item->product->name }}" class="h-24 w-24 rounded-md object-cover object-center sm:h-32 sm:w-32 border border-gray-100 shadow-sm">
                                @else
                                    <div class="h-24 w-24 rounded-md bg-gray-100 flex items-center justify-center text-gray-400 sm:h-32 sm:w-32 border border-gray-100 shadow-sm">
                                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                @endif
                            </div>

                            <div class="ml-4 flex flex-1 flex-col justify-between sm:ml-6">
                                <div class="relative pr-9 sm:grid sm:grid-cols-2 sm:gap-x-6 sm:pr-0">
                                    <div>
                                        <div class="flex justify-between">
                                            <h3 class="text-sm">
                                                <a href="{{ route('produk.showPublic', $item->product->slug) }}" class="font-medium text-gray-700 hover:text-indigo-600 transition">{{ $item->product->name }}</a>
                                            </h3>
                                        </div>
                                        <div class="mt-1 flex text-sm">
                                            <p class="text-gray-500">{{ $item->product->category->name ?? 'Uncategorized' }}</p>
                                        </div>
                                        <p class="mt-1 text-sm font-medium text-gray-900">Rp {{ number_format($item->product->price, 0, ',', '.') }}</p>
                                    </div>

                                    <div class="mt-4 sm:mt-0 sm:pr-9 flex items-center gap-4">
                                        <label for="quantity-{{ $item->id }}" class="sr-only">Quantity, {{ $item->product->name }}</label>
                                        
                                        <!-- Form to update quantity -->
                                        <form action="{{ route('cart.update', $item->id) }}" method="POST" id="update-form-{{ $item->id }}" class="flex items-center border border-gray-300 rounded-md bg-white">
                                            @csrf
                                            <button type="button" onclick="decrementCartQty({{ $item->id }})" class="px-2.5 py-1 text-gray-500 hover:text-indigo-600 hover:bg-gray-50 transition font-bold select-none">-</button>
                                            <input type="number" id="qty-input-{{ $item->id }}" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}" class="w-10 text-center border-none focus:outline-none focus:ring-0 text-sm font-semibold text-gray-800 p-0" readonly>
                                            <button type="button" onclick="incrementCartQty({{ $item->id }})" class="px-2.5 py-1 text-gray-500 hover:text-indigo-600 hover:bg-gray-50 transition font-bold select-none">+</button>
                                        </form>

                                        <div class="absolute right-0 top-0">
                                            <!-- Form to delete cart item -->
                                            <form action="{{ route('cart.destroy', $item->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="-m-2 inline-flex p-2 text-gray-400 hover:text-red-500 transition">
                                                    <span class="sr-only">Hapus</span>
                                                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                        <path d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                    @empty
                        <li class="py-12 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                            <h3 class="mt-2 text-sm font-semibold text-gray-900">Keranjang Kosong</h3>
                            <p class="mt-1 text-sm text-gray-500">Anda belum menambahkan produk apa pun ke keranjang belanja.</p>
                            <div class="mt-6">
                                <a href="{{ route('produk') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition">
                                    Mulai Belanja
                                </a>
                            </div>
                        </li>
                    @endforelse
                </ul>
            </section>

            <!-- Order summary -->
            <section aria-labelledby="summary-heading" class="mt-16 rounded-lg bg-white px-4 py-6 sm:p-6 lg:col-span-5 lg:mt-0 lg:p-8 shadow-sm border border-gray-100">
                <h2 id="summary-heading" class="text-lg font-medium text-gray-900">Ringkasan Pesanan</h2>

                <dl class="mt-6 space-y-4 text-sm text-gray-600">
                    <div class="flex items-center justify-between">
                        <dt>Subtotal</dt>
                        <dd class="text-gray-900 font-medium">Rp {{ number_format($subtotal, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex items-center justify-between border-t border-gray-200 pt-4">
                        <dt class="flex items-center text-sm">
                            <span>Estimasi Ongkir</span>
                        </dt>
                        <dd class="text-gray-900 font-medium">Rp {{ number_format($shipping, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex items-center justify-between border-t border-gray-200 pt-4">
                        <dt class="flex text-sm">
                            <span>Pajak (PPN 11%)</span>
                        </dt>
                        <dd class="text-gray-900 font-medium">Rp {{ number_format($tax, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex items-center justify-between border-t border-gray-200 pt-4 text-base font-bold text-gray-900">
                        <dt>Total Bayar</dt>
                        <dd>Rp {{ number_format($total, 0, ',', '.') }}</dd>
                    </div>
                </dl>

                <div class="mt-6">
                    <button type="button" @if($cartItems->isEmpty()) disabled @endif class="w-full rounded-md border border-transparent bg-indigo-600 px-4 py-3 text-base font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-gray-50 transition-colors disabled:bg-gray-300 disabled:cursor-not-allowed">
                        Lanjut ke Pembayaran
                    </button>
                </div>
            </section>
        </div>
    </main>

    <!-- Footer Component -->
    <x-footer />

    <script>
        function decrementCartQty(itemId) {
            const input = document.getElementById('qty-input-' + itemId);
            let current = parseInt(input.value) || 1;
            if (current > 1) {
                input.value = current - 1;
                document.getElementById('update-form-' + itemId).submit();
            }
        }
        function incrementCartQty(itemId) {
            const input = document.getElementById('qty-input-' + itemId);
            let current = parseInt(input.value) || 1;
            const max = parseInt(input.getAttribute('max')) || 999;
            if (current < max) {
                input.value = current + 1;
                document.getElementById('update-form-' + itemId).submit();
            }
        }
    </script>

    @if(session('success') || session('error'))
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            Swal.fire({
                icon: '{{ session('success') ? 'success' : 'error' }}',
                title: '{{ session('success') ? 'Berhasil' : 'Gagal' }}',
                text: '{{ session('success') ?? session('error') }}',
                timer: 3000,
                showConfirmButton: false
            });
        </script>
    @endif
</body>
</html>
