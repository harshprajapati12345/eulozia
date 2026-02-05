@php
$cartItems = $cartItems ?? [
    [
        'id' => 1,
        'name' => 'Celestial Veil Oversized T-Shirt',
        'color' => 'Black',
        'size' => 'M',
        'price' => 2499,
        'discounted_price' => 2009,
        'quantity' => 1,
        'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=880&q=80'
    ]
];
$subtotal = collect($cartItems)->sum('discounted_price');
$shipping = 0;
$total = $subtotal + $shipping;
@endphp

<!-- Cart Modal -->
<div class="fixed inset-0 z-50 hidden" id="cartModal">
    <!-- Backdrop -->
    <div class="absolute inset-0 bg-black bg-opacity-50" id="cartBackdrop"></div>

    <!-- Drawer -->
    <div
        class="absolute right-0 top-0 h-full w-full max-w-md bg-primary shadow-xl transform transition-transform duration-300 translate-x-full flex flex-col">

        <!-- HEADER (Fixed Top) -->
        <div class="border-b border-gray-700 p-4 flex-shrink-0 bg-primary sticky top-0 z-10">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold text-secondary">Shopping Cart ({{ count($cartItems) }})</h2>
                <button id="closeCart" class="text-secondary hover:text-accent transition-colors duration-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>
            <div class="mt-2 bg-red-600 text-secondary text-sm py-1 px-3 rounded-full inline-block">
                Sale ends in: <span class="font-bold">02h 30m 47s</span>
            </div>
        </div>

        <!-- SCROLLABLE CART CONTENT -->
        <div class="flex-1 overflow-y-auto px-4 py-4 space-y-6">
            @forelse ($cartItems as $item)
                <div class="flex gap-4 pb-6 border-b border-gray-700">
                    <div class="flex-shrink-0 w-20 h-24 bg-gray-800 rounded-lg overflow-hidden">
                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}"
                            class="w-full h-full object-cover">
                    </div>
                    <div class="flex-1">
                        <h3 class="text-secondary font-semibold text-sm mb-1">{{ $item['name'] }}</h3>
                        <p class="text-accent text-xs mb-2">Color: {{ $item['color'] }} | Size:
                            {{ $item['size'] }}</p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                <button
                                    class="w-6 h-6 rounded border border-accent text-accent flex items-center justify-center hover:bg-accent hover:text-primary transition"
                                    data-action="decrease" data-item="{{ $item['id'] }}">-</button>
                                <span
                                    class="text-secondary text-sm font-medium w-6 text-center quantity-display-{{ $item['id'] }}">{{ $item['quantity'] }}</span>
                                <button
                                    class="w-6 h-6 rounded border border-accent text-accent flex items-center justify-center hover:bg-accent hover:text-primary transition"
                                    data-action="increase" data-item="{{ $item['id'] }}">+</button>
                            </div>
                            <div class="text-right">
                                <p class="text-secondary font-bold">₹{{ number_format($item['discounted_price']) }}
                                </p>
                                <p class="text-accent text-sm line-through">₹{{ number_format($item['price']) }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-secondary text-center py-8">Your cart is empty.</p>
            @endforelse

            <!-- Offers Section -->
            <div>
                <div class="flex items-center justify-between mb-3">
                    <h4 class="text-secondary font-semibold">2 offers available</h4>
                    <button class="text-accent text-sm underline hover:text-secondary transition">View all
                        coupons</button>
                </div>
            </div>
        </div>

        <!-- ORDER SUMMARY (Fixed Bottom) -->
        <div class="border-t border-gray-700 p-4 bg-gray-900 flex-shrink-0 sticky bottom-0 z-10">
            <h4 class="text-secondary font-semibold mb-3">Order Summary</h4>

            <div class="flex justify-between items-center mb-4 py-2 border-t border-gray-700">
                <span class="text-secondary font-bold text-lg">Total Payable</span>
                <span class="text-secondary font-bold text-lg">₹{{ number_format($total) }}</span>
            </div>

            <button
                class="w-full bg-accent text-primary py-3 px-6 rounded-lg font-semibold hover:bg-gray-300 transition mb-3">
                PROCEED TO BUY
            </button>
        </div>
    </div>
</div>

<script>
    // Cart Modal Logic
    function openCart() {
        const modal = document.getElementById('cartModal');
        const drawer = modal.querySelector('.transform');
        modal.classList.remove('hidden');
        setTimeout(() => drawer.classList.remove('translate-x-full'), 10);
        document.body.style.overflow = 'hidden';
    }

    function closeCart() {
        const modal = document.getElementById('cartModal');
        const drawer = modal.querySelector('.transform');
        drawer.classList.add('translate-x-full');
        setTimeout(() => {
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }, 300);
    }

    document.addEventListener('DOMContentLoaded', () => {
        const backdrop = document.getElementById('cartBackdrop');
        const closeBtn = document.getElementById('closeCart');
        if(backdrop) backdrop.addEventListener('click', closeCart);
        if(closeBtn) closeBtn.addEventListener('click', closeCart);
        document.addEventListener('keydown', e => e.key === 'Escape' && closeCart());
    });
    // Make openCart function globally available
    window.openCart = openCart;
</script>
    
<style>
    /* Smooth transitions */
    .transform {
        transition: transform 0.3s ease-in-out;
    }

    /* Custom scrollbar for cart */
    #cartModal .overflow-y-auto::-webkit-scrollbar {
        width: 4px;
    }

    #cartModal .overflow-y-auto::-webkit-scrollbar-track {
        background: #374151;
    }

    #cartModal .overflow-y-auto::-webkit-scrollbar-thumb {
        background: #6B7280;
        border-radius: 2px;
    }

    #cartModal .overflow-y-auto::-webkit-scrollbar-thumb:hover {
        background: #9CA3AF;
    }
</style>
