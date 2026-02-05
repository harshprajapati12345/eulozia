@extends('customer.layouts.app')

@section('title', 'Products - Fashion Store')

@section('content')
@php
    // Get category from request (handled by controller but accessible here for breadcrumb)
    $category = request()->get('category', 'all');
    $categoryName = ucfirst($category);

    // Sample product data (in real app, this would come from database/controller)
    $products = [
        [
            'id' => 1,
            'name' => 'Oversized Cotton T-Shirt',
            'price' => 1999,
            'discounted_price' => 1499,
            'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
            'brand' => 'Urban Classic',
            'sizes' => ['S', 'M', 'L', 'XL'],
            'colors' => ['Black', 'White', 'Gray'],
            'material' => 'Cotton',
            'sleeve_length' => 'Full',
            'fit_type' => 'Oversized',
            'pattern' => 'Solid',
            'style' => 'Casual',
            'rating' => 4.5,
            'in_stock' => true,
            'gender' => 'Unisex'
        ],
        [
            'id' => 31,
            'name' => 'Slim Fit Denim Jeans',
            'price' => 3999,
            'discounted_price' => 2999,
            'image' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
            'brand' => 'Denim Co',
            'sizes' => ['28', '30', '32', '34'],
            'colors' => ['Blue', 'Black'],
            'material' => 'Denim',
            'sleeve_length' => 'Full',
            'fit_type' => 'Slim',
            'pattern' => 'Solid',
            'style' => 'Casual',
            'rating' => 4.2,
            'in_stock' => true,
            'gender' => 'Men'
        ],
        [
            'id' => 18,
            'name' => 'Floral Print Summer Dress',
            'price' => 2999,
            'discounted_price' => 1999,
            'image' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
            'brand' => 'Summer Bliss',
            'sizes' => ['XS', 'S', 'M'],
            'colors' => ['Pink', 'Yellow', 'White'],
            'material' => 'Polyester',
            'sleeve_length' => 'Sleeveless',
            'fit_type' => 'Regular',
            'pattern' => 'Printed',
            'style' => 'Casual',
            'rating' => 4.7,
            'in_stock' => true,
            'gender' => 'Women'
        ],
        [
            'id' => 2,
            'name' => 'Formal Linen Shirt',
            'price' => 2499,
            'discounted_price' => 1999,
            'image' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
            'brand' => 'Executive Wear',
            'sizes' => ['M', 'L', 'XL'],
            'colors' => ['White', 'Blue'],
            'material' => 'Linen',
            'sleeve_length' => 'Full',
            'fit_type' => 'Regular',
            'pattern' => 'Solid',
            'style' => 'Formal',
            'rating' => 4.3,
            'in_stock' => false,
            'gender' => 'Men'
        ],
        [
            'id' => 3,
            'name' => 'Kids Printed T-Shirt',
            'price' => 999,
            'discounted_price' => 799,
            'image' => 'https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
            'brand' => 'Kids World',
            'sizes' => ['XS', 'S'],
            'colors' => ['Red', 'Blue', 'Green'],
            'material' => 'Cotton',
            'sleeve_length' => 'Half',
            'fit_type' => 'Regular',
            'pattern' => 'Printed',
            'style' => 'Casual',
            'rating' => 4.6,
            'in_stock' => true,
            'gender' => 'Kids'
        ],
        [
            'id' => 4,
            'name' => 'Wool Blend Sweater',
            'price' => 4999,
            'discounted_price' => 3999,
            'image' => 'https://images.unsplash.com/photo-1434389677669-e08b4cac3105?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
            'brand' => 'Winter Comfort',
            'sizes' => ['S', 'M', 'L', 'XL'],
            'colors' => ['Gray', 'Navy', 'Burgundy'],
            'material' => 'Wool',
            'sleeve_length' => 'Full',
            'fit_type' => 'Regular',
            'pattern' => 'Solid',
            'style' => 'Casual',
            'rating' => 4.4,
            'in_stock' => true,
            'gender' => 'Unisex'
        ]
    ];

    // Extract unique values for filters
    $brands = array_unique(array_column($products, 'brand'));
    $materials = array_unique(array_column($products, 'material'));
    $sleeveLengths = array_unique(array_column($products, 'sleeve_length'));
    $fitTypes = array_unique(array_column($products, 'fit_type'));
    $patterns = array_unique(array_column($products, 'pattern'));
    $styles = array_unique(array_column($products, 'style'));
    $genders = array_unique(array_column($products, 'gender'));

    // Collect all sizes and colors
    $allSizes = [];
    $allColors = [];
    foreach ($products as $product) {
        $allSizes = array_merge($allSizes, $product['sizes']);
        $allColors = array_merge($allColors, $product['colors']);
    }
    $sizes = array_unique($allSizes);
    $colors = array_unique($allColors);
    sort($sizes);
@endphp

<main class="py-8">
    <!-- Breadcrumb -->
    <section class="bg-primary mb-8">
        <div class="container mx-auto px-6 py-4">
            <nav class="flex" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2 text-sm">
                    <li>
                        <a href="{{ url('/') }}" class="text-secondary transition-colors duration-300 flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            Home
                        </a>
                    </li>
                    <li class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                        <span class="ml-2 text-secondary">{{ $categoryName }}</span>
                    </li>
                </ol>
            </nav>
        </div>
    </section>

    <div class="container mx-auto px-4">
        <!-- Mobile Filter Button -->
        <div class="lg:hidden flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold text-secondary">{{ $categoryName }} Collection</h1>
            <button id="mobileFilterToggle"
                class="bg-accent text-primary px-4 py-2 rounded hover:bg-gray-300 transition-colors duration-300 font-semibold flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                </svg>
                Filters
            </button>
        </div>

        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Desktop Filters Sidebar - 25% -->
            <div class="hidden lg:block lg:w-1/4">
                <div class="bg-primary rounded-lg p-6 sticky top-4">
                    <!-- Header -->
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-bold text-secondary">Filters</h2>
                        <button id="clearAllFilters"
                            class="text-accent text-sm hover:text-secondary transition-colors duration-300">
                            Clear All
                        </button>
                    </div>

                    <!-- Filter Sections -->
                    <div class="space-y-6">
                        <!-- Gender Filter -->
                        <div class="filter-section">
                            <h3
                                class="text-secondary font-semibold mb-3 flex justify-between items-center cursor-pointer filter-toggle">
                                Gender
                                <svg class="w-4 h-4 transform transition-transform" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </h3>
                            <div class="filter-content hidden">
                                <div class="space-y-2">
                                    @foreach ($genders as $gender)
                                        <label class="flex items-center">
                                            <input type="checkbox" name="gender" value="{{ strtolower($gender) }}"
                                                class="filter-checkbox rounded bg-gray-800 border-gray-700 text-accent focus:ring-accent">
                                            <span class="ml-2 text-accent text-sm">{{ $gender }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Price Range -->
                        <div class="filter-section">
                            <h3
                                class="text-secondary font-semibold mb-3 flex justify-between items-center cursor-pointer filter-toggle">
                                Price Range
                                <svg class="w-4 h-4 transform transition-transform" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </h3>
                            <div class="filter-content hidden">
                                <div class="mb-4">
                                    <input type="range" id="priceRange" min="0" max="10000" step="100" value="10000"
                                        class="w-full h-2 bg-gray-700 rounded-lg appearance-none cursor-pointer">
                                    <div class="flex justify-between text-accent text-sm mt-2">
                                        <span>₹0</span>
                                        <span>₹10,000</span>
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <button
                                        class="price-preset text-accent text-sm bg-gray-800 py-2 rounded hover:bg-gray-700 transition-colors duration-300"
                                        data-min="0" data-max="999">Under ₹999</button>
                                    <button
                                        class="price-preset text-accent text-sm bg-gray-800 py-2 rounded hover:bg-gray-700 transition-colors duration-300"
                                        data-min="1000" data-max="1999">₹1k-₹2k</button>
                                    <button
                                        class="price-preset text-accent text-sm bg-gray-800 py-2 rounded hover:bg-gray-700 transition-colors duration-300"
                                        data-min="2000" data-max="2999">₹2k-₹3k</button>
                                    <button
                                        class="price-preset text-accent text-sm bg-gray-800 py-2 rounded hover:bg-gray-700 transition-colors duration-300"
                                        data-min="3000" data-max="10000">Above ₹3k</button>
                                </div>
                            </div>
                        </div>

                        <!-- Brand Filter -->
                        <div class="filter-section">
                            <h3
                                class="text-secondary font-semibold mb-3 flex justify-between items-center cursor-pointer filter-toggle">
                                Brand
                                <svg class="w-4 h-4 transform transition-transform" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </h3>
                            <div class="filter-content hidden">
                                <div class="space-y-2 max-h-48 overflow-y-auto">
                                    @foreach ($brands as $brand)
                                        <label class="flex items-center">
                                            <input type="checkbox" name="brand" value="{{ strtolower($brand) }}"
                                                class="filter-checkbox rounded bg-gray-800 border-gray-700 text-accent focus:ring-accent">
                                            <span class="ml-2 text-accent text-sm">{{ $brand }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Size Filter -->
                        <div class="filter-section">
                            <h3
                                class="text-secondary font-semibold mb-3 flex justify-between items-center cursor-pointer filter-toggle">
                                Size
                                <svg class="w-4 h-4 transform transition-transform" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </h3>
                            <div class="filter-content hidden">
                                <div class="grid grid-cols-3 gap-2">
                                    @foreach ($sizes as $size)
                                        <label class="inline-flex items-center">
                                            <input type="checkbox" name="size" value="{{ $size }}"
                                                class="filter-checkbox hidden peer">
                                            <span
                                                class="w-full px-3 py-2 border border-accent text-accent rounded text-sm text-center cursor-pointer transition-all duration-300 peer-checked:bg-accent peer-checked:text-primary peer-checked:border-accent">
                                                {{ $size }}
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>


                        <!-- Color Filter -->
                        <div class="filter-section">
                            <h3
                                class="text-secondary font-semibold mb-3 flex justify-between items-center cursor-pointer filter-toggle">
                                Color
                                <svg class="w-4 h-4 transform transition-transform" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </h3>
                            <div class="filter-content hidden">
                                <div class="grid grid-cols-4 gap-2">
                                    @php
                                        $colorMap = [
                                            'Black' => '#000000',
                                            'White' => '#FFFFFF',
                                            'Gray' => '#6B7280',
                                            'Blue' => '#3B82F6',
                                            'Red' => '#EF4444',
                                            'Green' => '#10B981',
                                            'Yellow' => '#F59E0B',
                                            'Pink' => '#EC4899',
                                            'Purple' => '#8B5CF6',
                                            'Navy' => '#1E3A8A',
                                            'Burgundy' => '#831843'
                                        ];
                                    @endphp
                                    @foreach ($colors as $color)
                                        @php $colorCode = $colorMap[$color] ?? '#6B7280'; @endphp
                                        <label class="inline-flex items-center justify-center">
                                            <input type="checkbox" name="color" value="{{ strtolower($color) }}"
                                                class="filter-checkbox hidden peer">
                                            <span
                                                class="w-8 h-8 rounded-full border-2 border-gray-600 cursor-pointer transition-all duration-300 peer-checked:border-accent"
                                                style="background-color: {{ $colorCode }};"></span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Material Filter -->
                        <div class="filter-section">
                            <h3
                                class="text-secondary font-semibold mb-3 flex justify-between items-center cursor-pointer filter-toggle">
                                Material
                                <svg class="w-4 h-4 transform transition-transform" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </h3>
                            <div class="filter-content hidden">
                                <div class="space-y-2">
                                    @foreach ($materials as $material)
                                        <label class="flex items-center">
                                            <input type="checkbox" name="material"
                                                value="{{ strtolower($material) }}"
                                                class="filter-checkbox rounded bg-gray-800 border-gray-700 text-accent focus:ring-accent">
                                            <span class="ml-2 text-accent text-sm">{{ $material }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Sleeve Length -->
                        <div class="filter-section">
                            <h3
                                class="text-secondary font-semibold mb-3 flex justify-between items-center cursor-pointer filter-toggle">
                                Sleeve Length
                                <svg class="w-4 h-4 transform transition-transform" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </h3>
                            <div class="filter-content hidden">
                                <div class="space-y-2">
                                    @foreach ($sleeveLengths as $sleeve)
                                        <label class="flex items-center">
                                            <input type="checkbox" name="sleeve_length"
                                                value="{{ strtolower($sleeve) }}"
                                                class="filter-checkbox rounded bg-gray-800 border-gray-700 text-accent focus:ring-accent">
                                            <span class="ml-2 text-accent text-sm">{{ $sleeve }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Fit Type -->
                        <div class="filter-section">
                            <h3
                                class="text-secondary font-semibold mb-3 flex justify-between items-center cursor-pointer filter-toggle">
                                Fit Type
                                <svg class="w-4 h-4 transform transition-transform" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </h3>
                            <div class="filter-content hidden">
                                <div class="space-y-2">
                                    @foreach ($fitTypes as $fit)
                                        <label class="flex items-center">
                                            <input type="checkbox" name="fit_type" value="{{ strtolower($fit) }}"
                                                class="filter-checkbox rounded bg-gray-800 border-gray-700 text-accent focus:ring-accent">
                                            <span class="ml-2 text-accent text-sm">{{ $fit }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Pattern -->
                        <div class="filter-section">
                            <h3
                                class="text-secondary font-semibold mb-3 flex justify-between items-center cursor-pointer filter-toggle">
                                Pattern
                                <svg class="w-4 h-4 transform transition-transform" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </h3>
                            <div class="filter-content hidden">
                                <div class="space-y-2">
                                    @foreach ($patterns as $pattern)
                                        <label class="flex items-center">
                                            <input type="checkbox" name="pattern"
                                                value="{{ strtolower($pattern) }}"
                                                class="filter-checkbox rounded bg-gray-800 border-gray-700 text-accent focus:ring-accent">
                                            <span class="ml-2 text-accent text-sm">{{ $pattern }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Style -->
                        <div class="filter-section">
                            <h3
                                class="text-secondary font-semibold mb-3 flex justify-between items-center cursor-pointer filter-toggle">
                                Style
                                <svg class="w-4 h-4 transform transition-transform" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </h3>
                            <div class="filter-content hidden">
                                <div class="space-y-2">
                                    @foreach ($styles as $style)
                                        <label class="flex items-center">
                                            <input type="checkbox" name="style" value="{{ strtolower($style) }}"
                                                class="filter-checkbox rounded bg-gray-800 border-gray-700 text-accent focus:ring-accent">
                                            <span class="ml-2 text-accent text-sm">{{ $style }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Discount -->
                        <div class="filter-section">
                            <h3
                                class="text-secondary font-semibold mb-3 flex justify-between items-center cursor-pointer filter-toggle">
                                Discount
                                <svg class="w-4 h-4 transform transition-transform" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </h3>
                            <div class="filter-content hidden">
                                <div class="space-y-2">
                                    <label class="flex items-center">
                                        <input type="checkbox" name="discount" value="10"
                                            class="filter-checkbox rounded bg-gray-800 border-gray-700 text-accent focus:ring-accent">
                                        <span class="ml-2 text-accent text-sm">10% and above</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="discount" value="20"
                                            class="filter-checkbox rounded bg-gray-800 border-gray-700 text-accent focus:ring-accent">
                                        <span class="ml-2 text-accent text-sm">20% and above</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="discount" value="30"
                                            class="filter-checkbox rounded bg-gray-800 border-gray-700 text-accent focus:ring-accent">
                                        <span class="ml-2 text-accent text-sm">30% and above</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="discount" value="40"
                                            class="filter-checkbox rounded bg-gray-800 border-gray-700 text-accent focus:ring-accent">
                                        <span class="ml-2 text-accent text-sm">40% and above</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Availability -->
                        <div class="filter-section">
                            <h3
                                class="text-secondary font-semibold mb-3 flex justify-between items-center cursor-pointer filter-toggle">
                                Availability
                                <svg class="w-4 h-4 transform transition-transform" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </h3>
                            <div class="filter-content hidden">
                                <div class="space-y-2">
                                    <label class="flex items-center">
                                        <input type="checkbox" name="availability" value="in_stock"
                                            class="filter-checkbox rounded bg-gray-800 border-gray-700 text-accent focus:ring-accent">
                                        <span class="ml-2 text-accent text-sm">In Stock</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="availability" value="out_of_stock"
                                            class="filter-checkbox rounded bg-gray-800 border-gray-700 text-accent focus:ring-accent">
                                        <span class="ml-2 text-accent text-sm">Out of Stock</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Rating -->
                        <div class="filter-section">
                            <h3
                                class="text-secondary font-semibold mb-3 flex justify-between items-center cursor-pointer filter-toggle">
                                Customer Rating
                                <svg class="w-4 h-4 transform transition-transform" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </h3>
                            <div class="filter-content hidden">
                                <div class="space-y-2">
                                    @for ($i = 4; $i >= 1; $i--)
                                        <label class="flex items-center">
                                            <input type="checkbox" name="rating" value="{{ $i }}"
                                                class="filter-checkbox rounded bg-gray-800 border-gray-700 text-accent focus:ring-accent">
                                            <span class="ml-2 text-accent text-sm flex items-center">
                                                @for ($j = 1; $j <= 5; $j++)
                                                    <svg class="w-4 h-4 {{ $j <= $i ? 'text-yellow-400' : 'text-gray-600' }}"
                                                        fill="currentColor" viewBox="0 0 20 20">
                                                        <path
                                                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                    </svg>
                                                @endfor
                                                & above
                                            </span>
                                        </label>
                                    @endfor
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Products Grid - 75% -->
            <div class="w-full lg:w-3/4">
                <!-- Desktop Header -->
                <div class="bg-primary rounded-lg p-6 mb-6 hidden lg:block">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            <h1 class="text-2xl font-bold text-secondary mb-2">{{ $categoryName }} Collection
                            </h1>
                            <p class="text-accent">Showing <span
                                    id="productCount">{{ count($products) }}</span> products</p>
                        </div>
                        <div class="flex items-center space-x-4 mt-4 lg:mt-0">
                            <div class="flex items-center space-x-2">
                                <span class="text-accent text-sm">Sort by:</span>
                                <select id="sortBy"
                                    class="bg-gray-800 text-secondary px-3 py-2 rounded focus:outline-none focus:ring-2 focus:ring-accent">
                                    <option value="featured">Featured</option>
                                    <option value="price_low">Price: Low to High</option>
                                    <option value="price_high">Price: High to Low</option>
                                    <option value="newest">Newest First</option>
                                    <option value="rating">Customer Rating</option>
                                    <option value="discount">Best Discount</option>
                                </select>
                            </div>
                            <div class="hidden lg:flex items-center space-x-2">
                                <button id="gridView"
                                    class="p-2 rounded hover:bg-gray-800 transition-colors duration-300 text-secondary">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                    </svg>
                                </button>
                                <button id="listView"
                                    class="p-2 rounded hover:bg-gray-800 transition-colors duration-300 text-accent">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 6h16M4 12h16M4 18h16" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Products Grid -->
                <div id="productsContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($products as $product)
                        <div class="product-card bg-primary rounded-lg overflow-hidden hover:shadow-2xl transition-all duration-300"
                            data-product='@json($product)'>
                            <div class="relative">
                                <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}"
                                    class="w-full h-64 object-cover">
                                @if ($product['discounted_price'] < $product['price'])
                                    <div
                                        class="absolute top-2 left-2 bg-red-600 text-secondary px-2 py-1 rounded text-sm font-semibold">
                                        {{ round((($product['price'] - $product['discounted_price']) / $product['price']) * 100) }}%
                                        OFF
                                    </div>
                                @endif
                                @if (!$product['in_stock'])
                                    <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center">
                                        <span class="bg-gray-800 text-accent px-3 py-1 rounded text-sm">Out of Stock</span>
                                    </div>
                                @endif
                                <button
                                    class="absolute top-2 right-2 bg-primary bg-opacity-70 text-secondary p-2 rounded-full hover:bg-opacity-100 transition-all duration-300">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                    </svg>
                                </button>
                            </div>
                            <div class="p-4">
                                <h3 class="text-secondary font-semibold mb-2 truncate">{{ $product['name'] }}</h3>
                                <p class="text-accent text-sm mb-2">{{ $product['brand'] }}</p>
                                <div class="flex items-center mb-3">
                                    <div class="flex items-center">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <svg class="w-4 h-4 {{ $i <= floor($product['rating']) ? 'text-yellow-400' : 'text-gray-600' }}"
                                                fill="currentColor" viewBox="0 0 20 20">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                        @endfor
                                        <span class="text-accent text-sm ml-1">({{ $product['rating'] }})</span>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-2">
                                        <span
                                            class="text-secondary font-bold text-lg">₹{{ number_format($product['discounted_price']) }}</span>
                                        @if ($product['discounted_price'] < $product['price'])
                                            <span
                                                class="text-accent text-sm line-through">₹{{ number_format($product['price']) }}</span>
                                        @endif
                                    </div>
                                    <button
                                        onclick="window.location.href='{{ route('products.show', $product['id']) }}'"
                                        class="bg-accent text-primary px-4 py-2 rounded hover:bg-gray-300 transition-colors duration-300 {{ !$product['in_stock'] ? 'opacity-50 cursor-not-allowed' : '' }}"
                                        {{ !$product['in_stock'] ? 'disabled' : '' }}>
                                        View Details
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- No Results Message -->
                <div id="noResults" class="hidden text-center py-12">
                    <svg class="w-16 h-16 text-accent mx-auto mb-4" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <h3 class="text-xl font-semibold text-secondary mb-2">No products found</h3>
                    <p class="text-accent mb-4">Try adjusting your filters to find what you're looking for.</p>
                    <button id="resetFilters"
                        class="bg-accent text-primary px-6 py-2 rounded hover:bg-gray-300 transition-colors duration-300">
                        Reset All Filters
                    </button>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Mobile Filter Sidebar -->
<div id="mobileFilterSidebar" class="fixed inset-0 z-50 hidden lg:hidden">
    <!-- Overlay -->
    <div id="mobileFilterOverlay" class="absolute inset-0 bg-black bg-opacity-50"></div>
    
    <!-- Sidebar -->
    <div class="absolute left-0 top-0 h-full w-4/5 max-w-sm bg-primary overflow-y-auto transform transition-transform duration-300 -translate-x-full">
        <div class="p-4">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-secondary">Filters</h2>
                <button id="closeMobileFilters" class="text-secondary hover:text-accent transition-colors duration-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>
            
            <!-- Mobile Filter Content -->
            <div class="space-y-6">
                 <!-- Price Range (Mobile) -->
                <div class="filter-section">
                    <h3 class="text-secondary font-semibold mb-3">Price Range</h3>
                    <input type="range" id="mobilePriceRange" min="0" max="10000" step="100" value="10000"
                        class="w-full h-2 bg-gray-700 rounded-lg appearance-none cursor-pointer">
                    <div class="flex justify-between text-accent text-sm mt-2">
                        <span>₹0</span>
                        <span>₹10,000</span>
                    </div>
                </div>

                <!-- Shared Filter Rendering for Mobile -->
                @php
                    $filterCategories = [
                        ['name' => 'Gender', 'type' => 'gender', 'options' => $genders],
                        ['name' => 'Brand', 'type' => 'brand', 'options' => $brands],
                        ['name' => 'Material', 'type' => 'material', 'options' => $materials],
                        ['name' => 'Fit Type', 'type' => 'fit_type', 'options' => $fitTypes],
                        ['name' => 'Pattern', 'type' => 'pattern', 'options' => $patterns],
                        ['name' => 'Style', 'type' => 'style', 'options' => $styles],
                    ];
                @endphp

                @foreach ($filterCategories as $category)
                    <div class="filter-section">
                        <h3 class="text-secondary font-semibold mb-3 flex justify-between items-center cursor-pointer filter-toggle">
                            {{ $category['name'] }}
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </h3>
                        <div class="filter-content hidden">
                            <div class="space-y-2">
                                @foreach ($category['options'] as $option)
                                    <label class="flex items-center">
                                        <input type="checkbox" name="{{ $category['type'] }}" value="{{ strtolower($option) }}"
                                            class="filter-checkbox rounded bg-gray-800 border-gray-700 text-accent focus:ring-accent">
                                        <span class="ml-2 text-accent text-sm">{{ $option }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach

                <!-- Apply Filters Button -->
                <div class="sticky bottom-0 bg-primary pt-4 pb-2">
                    <button id="applyMobileFilters"
                        class="w-full bg-accent text-primary py-3 rounded font-semibold hover:bg-gray-300 transition-colors duration-300">
                        Apply Filters
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .rotate-180 {
        transform: rotate(180deg);
    }

    .filter-toggle svg {
        transition: transform 0.3s ease-in-out;
    }

    .max-h-48::-webkit-scrollbar {
        width: 4px;
    }

    .max-h-48::-webkit-scrollbar-track {
        background: #374151;
    }

    .max-h-48::-webkit-scrollbar-thumb {
        background: #6B7280;
        border-radius: 2px;
    }

    .max-h-48::-webkit-scrollbar-thumb:hover {
        background: #9CA3AF;
    }

    input[type="range"] {
        -webkit-appearance: none;
        appearance: none;
        background: transparent;
        cursor: pointer;
    }

    input[type="range"]::-webkit-slider-track {
        background: #374151;
        height: 8px;
        border-radius: 4px;
    }

    input[type="range"]::-webkit-slider-thumb {
        -webkit-appearance: none;
        appearance: none;
        background: #D1D5DB;
        height: 20px;
        width: 20px;
        border-radius: 50%;
        cursor: pointer;
    }

    .product-card {
        transition: all 0.3s ease-in-out;
    }

    .product-card:hover {
        transform: translateY(-4px);
    }
</style>

<script>
    // Product data passed from Blade to JS
    const allProducts = @json($products);
    let filteredProducts = [...allProducts];
    let currentView = 'grid';

    // Filter state
    const filters = {
        gender: [],
        price: { min: 0, max: 10000 },
        brand: [],
        size: [],
        color: [],
        material: [],
        sleeve_length: [],
        fit_type: [],
        pattern: [],
        style: [],
        discount: [],
        availability: [],
        rating: []
    };

    document.addEventListener('DOMContentLoaded', function () {
        const productsContainer = document.getElementById('productsContainer');
        const productCount = document.getElementById('productCount');
        const noResults = document.getElementById('noResults');
        const sortBy = document.getElementById('sortBy');
        const gridView = document.getElementById('gridView');
        const listView = document.getElementById('listView');

        // Setup filter toggles
        document.querySelectorAll('.filter-toggle').forEach(toggle => {
            toggle.addEventListener('click', function () {
                this.nextElementSibling.classList.toggle('hidden');
                this.querySelector('svg').classList.toggle('rotate-180');
            });
        });

        // Filter checkbox logic
        document.querySelectorAll('.filter-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', function () {
                const type = this.name;
                const value = this.value;
                if (this.checked) {
                    filters[type].push(value);
                } else {
                    filters[type] = filters[type].filter(v => v !== value);
                }
                applyFilters();
            });
        });

        // Price range logic
        const priceRange = document.getElementById('priceRange');
        if (priceRange) {
            priceRange.addEventListener('input', function () {
                filters.price.max = parseInt(this.value);
                applyFilters();
            });
        }

        // Price presets
        document.querySelectorAll('.price-preset').forEach(btn => {
            btn.addEventListener('click', function() {
                filters.price.min = parseInt(this.dataset.min);
                filters.price.max = parseInt(this.dataset.max);
                if (priceRange) priceRange.value = filters.price.max;
                applyFilters();
            });
        });

        // Sorting
        sortBy?.addEventListener('change', applyFilters);

        // View toggle
        gridView?.addEventListener('click', () => switchView('grid'));
        listView?.addEventListener('click', () => switchView('list'));

        function applyFilters() {
            filteredProducts = allProducts.filter(p => {
                if (filters.gender.length > 0 && !filters.gender.includes(p.gender.toLowerCase())) return false;
                if (p.discounted_price < filters.price.min || p.discounted_price > filters.price.max) return false;
                if (filters.brand.length > 0 && !filters.brand.includes(p.brand.toLowerCase())) return false;
                if (filters.material.length > 0 && !filters.material.includes(p.material.toLowerCase())) return false;
                if (filters.fit_type.length > 0 && !filters.fit_type.includes(p.fit_type.toLowerCase())) return false;
                // Add other checks similarly
                return true;
            });

            // Apply Sort
            const sortVal = sortBy.value;
            if (sortVal === 'price_low') filteredProducts.sort((a,b) => a.discounted_price - b.discounted_price);
            if (sortVal === 'price_high') filteredProducts.sort((a,b) => b.discounted_price - a.discounted_price);
            if (sortVal === 'rating') filteredProducts.sort((a,b) => b.rating - a.rating);

            renderProducts();
        }

        function renderProducts() {
            productCount.textContent = filteredProducts.length;
            if (filteredProducts.length === 0) {
                productsContainer.classList.add('hidden');
                noResults.classList.remove('hidden');
            } else {
                productsContainer.classList.remove('hidden');
                noResults.classList.add('hidden');
                
                productsContainer.innerHTML = filteredProducts.map(p => {
                    const discount = p.discounted_price < p.price ? Math.round(((p.price - p.discounted_price) / p.price) * 100) : 0;
                    const isList = currentView === 'list';
                    
                    if (isList) {
                        return `
                            <div class="product-card bg-primary rounded-lg overflow-hidden hover:shadow-2xl transition-all duration-300 flex flex-col md:flex-row">
                                <div class="md:w-1/3 relative">
                                    <img src="${p.image}" class="w-full h-48 md:h-full object-cover">
                                    ${discount > 0 ? `<div class="absolute top-2 left-2 bg-red-600 px-2 py-1 rounded text-sm">${discount}% OFF</div>` : ''}
                                </div>
                                <div class="p-6 md:w-2/3 flex flex-col justify-between">
                                    <div>
                                        <h3 class="text-secondary font-semibold text-lg mb-2">${p.name}</h3>
                                        <p class="text-accent text-sm mb-2">${p.brand}</p>
                                        <div class="flex items-center text-yellow-400 text-sm">★ ${p.rating}</div>
                                    </div>
                                    <div class="flex items-center justify-between mt-4">
                                        <span class="text-secondary font-bold text-lg">₹${p.discounted_price.toLocaleString()}</span>
                                        <button onclick="window.location.href='/product/${p.id}'" class="bg-accent text-primary px-6 py-2 rounded">View Details</button>
                                    </div>
                                </div>
                            </div>
                        `;
                    }

                    return `
                        <div class="product-card bg-primary rounded-lg overflow-hidden hover:shadow-2xl transition-all duration-300">
                            <div class="relative">
                                <img src="${p.image}" class="w-full h-64 object-cover">
                                ${discount > 0 ? `<div class="absolute top-2 left-2 bg-red-600 px-2 py-1 rounded text-sm">${discount}% OFF</div>` : ''}
                            </div>
                            <div class="p-4">
                                <h3 class="text-secondary font-semibold mb-2 truncate">${p.name}</h3>
                                <div class="flex items-center justify-between">
                                    <span class="text-secondary font-bold">₹${p.discounted_price.toLocaleString()}</span>
                                    <button onclick="window.location.href='/product/${p.id}'" class="bg-accent text-primary px-4 py-2 rounded text-sm">Details</button>
                                </div>
                            </div>
                        </div>
                    `;
                }).join('');
            }
        }

        function switchView(view) {
            currentView = view;
            if (view === 'grid') {
                productsContainer.className = 'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6';
                gridView?.classList.add('text-secondary');
                listView?.classList.remove('text-secondary');
            } else {
                productsContainer.className = 'flex flex-col gap-6';
                listView?.classList.add('text-secondary');
                gridView?.classList.remove('text-secondary');
            }
            renderProducts();
        }

        // Mobile sidebar logic
        const mobileToggle = document.getElementById('mobileFilterToggle');
        const mobileSidebar = document.getElementById('mobileFilterSidebar');
        const mobileClose = document.getElementById('closeMobileFilters');
        
        mobileToggle?.addEventListener('click', () => mobileSidebar.classList.remove('hidden'));
        mobileClose?.addEventListener('click', () => mobileSidebar.classList.add('hidden'));

        renderProducts();
    });
</script>
@endsection
