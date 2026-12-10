
@extends('layouts.app')

@section('title', 'Products Management')

@section('content')

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-gray-900 text-white p-6 hidden md:block">
        <h1 class="text-2xl font-bold text-amber-400">
            ☕ Coffee House
        </h1>

        <p class="text-xs text-gray-400 mt-1 mb-8">
            Management System
        </p>

        <nav class="space-y-2">

            <a href="{{ route('dashboard') }}"
               class="block rounded-lg px-4 py-3 hover:bg-gray-800">
                Dashboard
            </a>

            <a href="{{ route('pos.index') }}"
               class="block rounded-lg px-4 py-3 hover:bg-gray-800">
                POS / New Order
            </a>

            <a href="{{ route('orders.index') }}"
               class="block rounded-lg px-4 py-3 hover:bg-gray-800">
                Orders
            </a>

            <a href="{{ route('products.index') }}"
               class="block rounded-lg px-4 py-3 bg-amber-500 text-gray-900 font-semibold">
                Products
            </a>

        </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-6 md:p-8">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">

            <div>
                <h2 class="text-3xl font-bold text-gray-800">
                    Products Management
                </h2>

                <p class="text-gray-500 mt-1">
                    Manage your coffee shop products and prices.
                </p>
            </div>

            <button type="button"
                    class="rounded-lg bg-amber-500 px-5 py-3 font-semibold text-gray-900 hover:bg-amber-600">
                + Add Product
            </button>

        </div>

        <!-- Product Count -->
        <div class="mb-6 rounded-xl bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Total Products</p>

            <h3 class="mt-1 text-3xl font-bold text-gray-800">
                {{ $products->total() }}
            </h3>
        </div>

        <!-- Products Table -->
        <div class="overflow-hidden rounded-xl bg-white shadow-sm">

            <div class="border-b border-gray-200 p-5">
                <h3 class="text-lg font-bold text-gray-800">
                    Product List
                </h3>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="bg-gray-50 text-sm text-gray-500">
                        <tr>
                            <th class="px-6 py-4">Product Code</th>
                            <th class="px-6 py-4">Product Name</th>
                            <th class="px-6 py-4">Category</th>
                            <th class="px-6 py-4">Variants / Price</th>
                            <th class="px-6 py-4">Availability</th>
                            <th class="px-6 py-4">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse ($products as $product)

                            <tr class="hover:bg-gray-50">

                                <td class="px-6 py-4 font-medium text-gray-700">
                                    {{ $product->product_code }}
                                </td>

                                <td class="px-6 py-4">
                                    <p class="font-semibold text-gray-800">
                                        {{ $product->name }}
                                    </p>

                                    <p class="text-sm text-gray-500">
                                        {{ $product->description }}
                                    </p>
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $product->category->name ?? 'No Category' }}
                                </td>

                                <td class="px-6 py-4">

                                    @if ($product->variants->isNotEmpty())

                                        @foreach ($product->variants as $variant)

                                            <div class="text-sm text-gray-700">
                                                {{ $variant->name }}:
                                                <span class="font-semibold">
                                                    ${{ number_format((float) $variant->price, 2) }}
                                                </span>
                                            </div>

                                        @endforeach

                                    @elseif ($product->base_price !== null)

                                        <span class="font-semibold">
                                            ${{ number_format((float) $product->base_price, 2) }}
                                        </span>

                                    @else

                                        <span class="text-gray-400">
                                            No price
                                        </span>

                                    @endif

                                </td>

                                <td class="px-6 py-4">

                                    @if ($product->is_available)

                                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                            Available
                                        </span>

                                    @else

                                        <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                            Unavailable
                                        </span>

                                    @endif

                                </td>

                                <td class="px-6 py-4">
                                    <button type="button"
                                            class="text-amber-600 font-semibold hover:text-amber-700">
                                        Edit
                                    </button>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6"
                                    class="px-6 py-10 text-center text-gray-500">
                                    No products found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- Pagination -->
            <div class="border-t border-gray-200 p-5">
                {{ $products->links() }}
            </div>

        </div>

    </main>

</div>

@endsection
