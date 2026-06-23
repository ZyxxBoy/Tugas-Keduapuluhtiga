<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $product->name }} - {{ config('app.name', 'TokoOnline') }}</title>
    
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
    <main class="flex-grow pt-10 pb-16 sm:pt-16 sm:pb-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="lg:grid lg:grid-cols-2 lg:gap-x-8 lg:items-start">
                
                <!-- Product Image -->
                <div class="flex flex-col-reverse">
                    <div class="w-full aspect-w-1 aspect-h-1 bg-gray-200 rounded-lg overflow-hidden border border-gray-100 shadow-sm">
                        @if($product->image)
                            <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-center object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400 bg-gray-100">
                                <svg class="h-24 w-24" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Product Info -->
                <div class="mt-10 px-4 sm:px-0 lg:mt-0">
                    <h1 class="text-3xl font-extrabold tracking-tight text-gray-900">{{ $product->name }}</h1>
                    
                    <div class="mt-3">
                        <h2 class="sr-only">Product information</h2>
                        <p class="text-3xl text-gray-900 font-semibold">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    </div>

                    <div class="mt-3">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-indigo-100 text-indigo-800">
                            {{ $product->category->name ?? 'Uncategorized' }}
                        </span>
                    </div>

                    <div class="mt-6 border-t border-gray-200 pt-6">
                        <h3 class="text-lg font-medium text-gray-900">Deskripsi</h3>
                        <div class="mt-4 prose prose-sm text-gray-600">
                            {{ $product->description ?? 'Tidak ada deskripsi untuk produk ini.' }}
                        </div>
                    </div>

                    <!-- Actions -->
                    <form action="{{ route('cart.add') }}" method="POST" class="mt-8">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        
                        <!-- Quantity Selector -->
                        <div class="flex items-center gap-4 mb-6">
                            <span class="text-sm font-medium text-gray-700">Jumlah:</span>
                            <div class="flex items-center border border-gray-300 rounded-md bg-white">
                                <button type="button" onclick="decrementQty()" class="px-3 py-1.5 text-gray-500 hover:text-indigo-600 hover:bg-gray-50 transition font-bold select-none">-</button>
                                <input type="number" id="qty-input" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="w-16 text-center border-none focus:outline-none focus:ring-0 text-sm font-semibold text-gray-800" readonly>
                                <button type="button" onclick="incrementQty()" class="px-3 py-1.5 text-gray-500 hover:text-indigo-600 hover:bg-gray-50 transition font-bold select-none">+</button>
                            </div>
                            <span class="text-xs text-gray-500">Stok tersedia: <span class="font-semibold text-gray-700">{{ $product->stock }}</span></span>
                        </div>

                        <!-- Actions Buttons -->
                        <div class="flex gap-4">
                            @if($product->stock > 0)
                                <button type="submit" class="flex-1 bg-indigo-50 border border-indigo-600 rounded-md py-3 px-6 flex items-center justify-center text-base font-medium text-indigo-700 hover:bg-indigo-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition">
                                    Tambah ke Keranjang
                                </button>
                                <button type="submit" name="buy_now" value="1" class="flex-1 bg-indigo-600 border border-transparent rounded-md py-3 px-6 flex items-center justify-center text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition">
                                    Beli Langsung
                                </button>
                            @else
                                <button type="button" disabled class="flex-1 bg-gray-200 border border-transparent rounded-md py-3 px-6 flex items-center justify-center text-base font-medium text-gray-400 cursor-not-allowed">
                                    Stok Habis
                                </button>
                            @endif
                        </div>
                    </form>

                    <script>
                        function decrementQty() {
                            const input = document.getElementById('qty-input');
                            let current = parseInt(input.value) || 1;
                            if (current > 1) {
                                input.value = current - 1;
                            }
                        }
                        function incrementQty() {
                            const input = document.getElementById('qty-input');
                            let current = parseInt(input.value) || 1;
                            const max = parseInt(input.getAttribute('max')) || 999;
                            if (current < max) {
                                input.value = current + 1;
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
                </div>
            </div>
            
            <!-- Related Products -->
            @if($related_products->count() > 0)
            <div class="mt-24">
                <h2 class="text-2xl font-extrabold tracking-tight text-gray-900">Produk Terkait</h2>
                <div class="mt-6 grid grid-cols-1 gap-y-10 sm:grid-cols-2 gap-x-6 lg:grid-cols-4 xl:gap-x-8">
                    @foreach($related_products as $related)
                        <div class="group relative flex flex-col bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow duration-300 p-4 border border-gray-100 h-full">
                            <div class="w-full min-h-80 bg-gray-200 aspect-w-1 aspect-h-1 rounded-md overflow-hidden group-hover:opacity-75 lg:h-60 lg:aspect-none">
                                @if($related->image)
                                    <img src="{{ Storage::url($related->image) }}" alt="{{ $related->name }}" class="w-full h-full object-center object-cover lg:w-full lg:h-full">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-gray-200 text-gray-500">No Image</div>
                                @endif
                            </div>
                            <div class="mt-4 flex flex-col flex-grow justify-between">
                                <div>
                                    <h3 class="text-sm text-gray-700 font-medium">
                                        <a href="{{ route('produk.showPublic', $related->slug) }}">
                                            <span aria-hidden="true" class="absolute inset-0"></span>
                                            {{ $related->name }}
                                        </a>
                                    </h3>
                                    <p class="mt-1 text-sm text-gray-500">{{ $related->category->name ?? '' }}</p>
                                </div>
                                <p class="text-sm font-semibold text-gray-900">Rp {{ number_format($related->price, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </main>

    <!-- Footer Component -->
    <x-footer />

</body>
</html>
