
@extends('layouts.app')

@section('title', 'Dashboard | Coffee Shop POS')

@section('content')

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="hidden w-64 flex-col bg-gray-900 text-white md:flex">

        <div class="border-b border-gray-700 p-6">
            <h1 class="text-xl font-bold">☕ Coffee House</h1>
            <p class="mt-1 text-sm text-gray-400">Management System</p>
        </div>

        <nav class="flex-1 space-y-2 p-4">

            <a href="{{ route('dashboard') }}"
               class="block rounded-lg bg-amber-600 px-4 py-3 font-medium">
                Dashboard
            </a>

           <a href="{{ route('pos.index') }}"
   class="block rounded-lg px-4 py-3 text-gray-300 hover:bg-gray-800">
    POS / New Order
</a>

            <a href="{{ route('orders.index') }}"
               class="block rounded-lg px-4 py-3 text-gray-300 hover:bg-gray-800">
                Orders
            </a>

            <a href="#"
               class="block rounded-lg px-4 py-3 text-gray-300 hover:bg-gray-800">
                Products
            </a>

            <a href="#"
               class="block rounded-lg px-4 py-3 text-gray-300 hover:bg-gray-800">
                Categories
            </a>

            <a href="#"
               class="block rounded-lg px-4 py-3 text-gray-300 hover:bg-gray-800">
                Employees
            </a>

            <a href="#"
               class="block rounded-lg px-4 py-3 text-gray-300 hover:bg-gray-800">
                Reports
            </a>

        </nav>

        <div class="border-t border-gray-700 p-4 text-sm text-gray-400">
            Coffee Shop POS v1.0
        </div>

    </aside>

    <!-- Main Content -->
    <main class="min-w-0 flex-1">

        <!-- Top Navigation -->
        <header class="flex items-center justify-between bg-white px-6 py-5 shadow-sm">
            <div>
                <h2 class="text-2xl font-bold">Dashboard</h2>
                <p class="text-sm text-gray-500">
                    Welcome to your Coffee Shop POS
                </p>
            </div>

            <div class="text-right">
                <p class="font-semibold">Administrator</p>
                <p class="text-sm text-gray-500">Coffee Shop</p>
            </div>
        </header>

        <div class="p-6">

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-4">

                <div class="rounded-xl bg-white p-6 shadow-sm">
                    <p class="text-sm text-gray-500">Today's Orders</p>
                    <h3 class="mt-3 text-3xl font-bold">{{ $todayOrders }}</h3>
                    <p class="mt-2 text-sm text-gray-400">Total orders today</p>
                </div>

                <div class="rounded-xl bg-white p-6 shadow-sm">
                    <p class="text-sm text-gray-500">Today's Sales</p>
                    <h3 class="mt-3 text-3xl font-bold">@forelse ($todaySales as $sale)</h3>
    <div class="mt-2">
        <span class="text-2xl font-bold">
            {{ $sale->currency->symbol }}{{ number_format($sale->total, $sale->currency->decimal_places) }}
        </span>
        <span class="text-sm text-gray-500">
            {{ $sale->currency->code }}
        </span>
    </div>
@empty
    <h3 class="mt-3 text-3xl font-bold">$0.00</h3>
@endforelse
                    <p class="mt-2 text-sm text-gray-400">Sales summary</p>
                </div>

                <div class="rounded-xl bg-white p-6 shadow-sm">
                    <p class="text-sm text-gray-500">Total Products</p>
                    <h3 class="mt-3 text-3xl font-bold">{{ $totalProducts }}</h3>
                    <p class="mt-2 text-sm text-gray-400">Available products</p>
                </div>

                <div class="rounded-xl bg-white p-6 shadow-sm">
                    <p class="text-sm text-gray-500">Pending Orders</p>
                    <h3 class="mt-3 text-3xl font-bold">{{ $pendingOrders }}</h3>
                    <p class="mt-2 text-sm text-gray-400">Orders awaiting processing</p>
                </div>

            </div>

            <!-- Quick Actions -->
            <div class="mt-8 rounded-xl bg-white p-6 shadow-sm">

                <h3 class="text-lg font-bold">Quick Actions</h3>

                <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

                    <a href="{{ route('orders.index') }}"
                       class="rounded-lg border border-gray-200 p-5 transition hover:border-amber-500 hover:bg-amber-50">

                        <h4 class="font-semibold">View Orders</h4>

                        <p class="mt-2 text-sm text-gray-500">
                            View all customer orders.
                        </p>

                    </a>

                    <a href="#"
                       class="rounded-lg border border-gray-200 p-5 transition hover:border-amber-500 hover:bg-amber-50">

                        <h4 class="font-semibold">Manage Products</h4>

                        <p class="mt-2 text-sm text-gray-500">
                            Manage coffee and food products.
                        </p>

                    </a>

                    <a href="{{ route('pos.index') }}"
                       class="rounded-lg border border-gray-200 p-5 transition hover:border-amber-500 hover:bg-amber-50">

                        <h4 class="font-semibold">Create New Order</h4>

                        <p class="mt-2 text-sm text-gray-500">
                            Start a new customer order.
                        </p>

                    </a>

                </div>

            </div>

            <!-- Recent Orders -->
            
            <!-- Recent Orders -->
            <div class="mt-8 rounded-xl bg-white p-6 shadow-sm">

                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-bold">Recent Orders</h3>

                    <a href="{{ route('orders.index') }}"
                       class="text-sm font-medium text-amber-600 hover:text-amber-700">
                        View All
                    </a>
                </div>

                <div class="mt-5 overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b bg-gray-50 text-gray-500">
                            <tr>
                                <th class="px-4 py-3">Order Number</th>
                                <th class="px-4 py-3">Type</th>
                                <th class="px-4 py-3">Total</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Date</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse ($recentOrders as $order)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-4 font-medium">
                                        {{ $order->order_number }}
                                    </td>

                                    <td class="px-4 py-4">
                                        {{ ucfirst(str_replace('_', ' ', $order->order_type)) }}
                                    </td>

                                    <td class="px-4 py-4 font-medium">
                                        {{ $order->currency->symbol }}{{ number_format($order->total_amount, $order->currency->decimal_places) }}
                                        <span class="text-gray-500">
                                            {{ $order->currency->code }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-4">
                                        <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-700">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-4 text-gray-500">
                                        {{ $order->created_at->format('d M Y, h:i A') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                                        No orders found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>


        </div>

    </main>

</div>

@endsection
