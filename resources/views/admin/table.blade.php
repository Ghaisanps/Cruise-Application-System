<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Meja {{ $table }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <header class="bg-white shadow p-4 flex justify-between items-center">
        <h1 class="text-xl font-bold">Menu Meja {{ $table }}</h1>
        <div class="relative">
            <button id="cartBtn" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                Keranjang (<span id="cartCount">0</span>)
            </button>
            <div id="cartDropdown" class="hidden absolute right-0 mt-2 w-64 bg-white border rounded shadow-lg p-4 z-50">
                <h2 class="font-bold mb-2">Keranjang</h2>
                <ul id="cartItems" class="mb-2"></ul>
                <p class="font-semibold">Total: Rp <span id="cartTotal">0</span></p>
                <button id="checkoutBtn" class="w-full mt-2 bg-green-500 hover:bg-green-600 text-white py-2 rounded">
                    Checkout
                </button>
            </div>
        </div>
    </header>

    <main class="p-4">
        @php
            $categories = $menus->groupBy('category');
        @endphp

        @foreach($categories as $category => $items)
        <section class="mb-6">
            <h2 class="text-lg font-bold mb-3">{{ $category }}</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                @foreach($items as $menu)
                <div class="bg-white p-4 rounded shadow flex flex-col">
                    @if($menu->image)
                        <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="w-full h-40 object-cover rounded mb-2">
                    @endif
                    <h3 class="text-md font-semibold">{{ $menu->name }}</h3>
                    <p class="text-gray-600 text-sm flex-grow">{{ $menu->description }}</p>
                    <p class="font-bold mt-2">Rp {{ number_format($menu->price,0,',','.') }}</p>
                    <p class="mt-1">
                        <span class="px-2 py-1 rounded text-white {{ $menu->status === 'tersedia' ? 'bg-green-500' : 'bg-red-500' }}">
                            {{ ucfirst($menu->status) }}
                        </span>
                    </p>
                    <button class="mt-2 bg-blue-500 hover:bg-blue-600 text-white px-2 py-1 rounded add-to-cart"
                        data-id="{{ $menu->id_menu }}"
                        data-name="{{ $menu->name }}"
                        data-price="{{ $menu->price }}">
                        Tambah ke Keranjang
                    </button>
                </div>
                @endforeach
            </div>
        </section>
        @endforeach
    </main>

    <script>
        const cartBtn = document.getElementById('cartBtn');
        const cartDropdown = document.getElementById('cartDropdown');
        const cartItemsEl = document.getElementById('cartItems');
        const cartCountEl = document.getElementById('cartCount');
        const cartTotalEl = document.getElementById('cartTotal');
        const checkoutBtn = document.getElementById('checkoutBtn');

        let cart = [];

        // Toggle cart dropdown
        cartBtn.addEventListener('click', () => {
            cartDropdown.classList.toggle('hidden');
        });

        // Add to cart
        document.querySelectorAll('.add-to-cart').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                const name = btn.dataset.name;
                const price = parseInt(btn.dataset.price);

                const exist = cart.find(item => item.id == id);
                if(exist) {
                    exist.qty++;
                } else {
                    cart.push({id, name, price, qty: 1});
                }
                updateCart();
            });
        });

        function updateCart() {
            cartItemsEl.innerHTML = '';
            let total = 0;
            cart.forEach(item => {
                total += item.price * item.qty;
                const li = document.createElement('li');
                li.textContent = `${item.name} x${item.qty} - Rp ${item.price * item.qty}`;
                cartItemsEl.appendChild(li);
            });
            cartCountEl.textContent = cart.reduce((a,b)=>a+b.qty,0);
            cartTotalEl.textContent = total;
        }

        checkoutBtn.addEventListener('click', () => {
            alert('Checkout berhasil! Total: Rp ' + cartTotalEl.textContent);
            cart = [];
            updateCart();
            cartDropdown.classList.add('hidden');
        });
    </script>

</body>
</html>
