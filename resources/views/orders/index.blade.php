 @extends('layouts.app')

@section('title', 'Orders | Coffee Shop POS')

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
               class="block rounded-lg px-4 py-3 text-gray-300 hover:bg-gray-800">
                Dashboard
            </a>

            <a href="{{ route('pos.index') }}"
               class="block rounded-lg px-4 py-3 text-gray-300 hover:bg-gray-800">
                POS / New Order
            </a>

            <a href="{{ route('orders.index') }}"
               class="block rounded-lg bg-amber-600 px-4 py-3 font-medium">
                Orders
            </a>

            <a href="#" class="block rounded-lg px-4 py-3 text-gray-300 hover:bg-gray-800">
                Products
            </a>

            <a href="#" class="block rounded-lg px-4 py-3 text-gray-300 hover:bg-gray-800">
                Categories
            </a>

            <a href="#" class="block rounded-lg px-4 py-3 text-gray-300 hover:bg-gray-800">
                Employees
            </a>

            <a href="#" class="block rounded-lg px-4 py-3 text-gray-300 hover:bg-gray-800">
                Reports
            </a>
        </nav>

        <div class="border-t border-gray-700 p-4 text-sm text-gray-400">
            Coffee Shop POS v1.0
        </div>
    </aside>

    <!-- Main Content -->
    <main class="min-w-0 flex-1">

        <!-- Header -->
        <header class="flex items-center justify-between bg-white px-6 py-5 shadow-sm">
            <div>
                <h2 class="text-2xl font-bold">Orders</h2>
                <p class="text-sm text-gray-500">
                    Manage and track customer orders
                </p>
            </div>

            <a href="{{ route('pos.index') }}"
               class="rounded-lg bg-amber-600 px-5 py-3 font-semibold text-white hover:bg-amber-700">
                + New Order
            </a>
        </header>

        <div class="p-6">

        <!-- Order Status Summary Cards -->
<div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">

    <!-- Pending -->
    <div class="rounded-xl border-l-4 border-yellow-500 bg-white p-5 shadow-sm">
        <p class="text-sm font-medium text-gray-500">Pending</p>
        <h3 class="mt-2 text-3xl font-bold text-yellow-600">
            {{ $statusCounts['pending'] ?? 0 }}
        </h3>
        <p class="mt-1 text-xs text-gray-400">Waiting for processing</p>
    </div>

    <!-- Preparing -->
    <div class="rounded-xl border-l-4 border-blue-500 bg-white p-5 shadow-sm">
        <p class="text-sm font-medium text-gray-500">Preparing</p>
        <h3 class="mt-2 text-3xl font-bold text-blue-600">
            {{ $statusCounts['preparing'] ?? 0 }}
        </h3>
        <p class="mt-1 text-xs text-gray-400">Currently in progress</p>
    </div>

    <!-- Ready -->
    <div class="rounded-xl border-l-4 border-green-500 bg-white p-5 shadow-sm">
        <p class="text-sm font-medium text-gray-500">Ready</p>
        <h3 class="mt-2 text-3xl font-bold text-green-600">
            {{ $statusCounts['ready'] ?? 0 }}
        </h3>
        <p class="mt-1 text-xs text-gray-400">Ready for collection</p>
    </div>

    <!-- Completed -->
    <div class="rounded-xl border-l-4 border-gray-500 bg-white p-5 shadow-sm">
        <p class="text-sm font-medium text-gray-500">Completed</p>
        <h3 class="mt-2 text-3xl font-bold text-gray-700">
            {{ $statusCounts['completed'] ?? 0 }}
        </h3>
        <p class="mt-1 text-xs text-gray-400">Finished orders</p>
    </div>

    <!-- Cancelled -->
    <div class="rounded-xl border-l-4 border-red-500 bg-white p-5 shadow-sm">
        <p class="text-sm font-medium text-gray-500">Cancelled</p>
        <h3 class="mt-2 text-3xl font-bold text-red-600">
            {{ $statusCounts['cancelled'] ?? 0 }}
        </h3>
        <p class="mt-1 text-xs text-gray-400">Cancelled orders</p>
    </div>

</div>
            <!-- Search and Filters -->
            <div class="rounded-xl bg-white p-6 shadow-sm">

                <form method="GET" action="{{ route('orders.index') }}"
                      class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">

                    <div class="xl:col-span-2">
                        <label for="search" class="mb-2 block text-sm font-medium">
                            Search Order
                        </label>
                        <input
                            type="text"
                            id="search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Enter order number..."
                            class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-amber-500 focus:outline-none">
                    </div>

                    <div>
                        <label for="status" class="mb-2 block text-sm font-medium">
                            Status
                        </label>
                        <select id="status" name="status"
                                class="w-full rounded-lg border border-gray-300 px-4 py-3">
                            <option value="">All Statuses</option>
                            @foreach (['pending', 'preparing', 'ready', 'completed', 'cancelled'] as $status)
                                <option value="{{ $status }}"
                                    @selected(request('status') === $status)>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="order_type" class="mb-2 block text-sm font-medium">
                            Order Type
                        </label>
                        <select id="order_type" name="order_type"
                                class="w-full rounded-lg border border-gray-300 px-4 py-3">
                            <option value="">All Types</option>
                            <option value="dine_in" @selected(request('order_type') === 'dine_in')>
                                Dine In
                            </option>
                            <option value="takeaway" @selected(request('order_type') === 'takeaway')>
                                Takeaway
                            </option>
                        </select>
                    </div>

                    <div>
                        <label for="currency_id" class="mb-2 block text-sm font-medium">
                            Currency
                        </label>
                        <select id="currency_id" name="currency_id"
                                class="w-full rounded-lg border border-gray-300 px-4 py-3">
                            <option value="">All Currencies</option>
                            <option value="1" @selected(request('currency_id') == '1')>
                                USD
                            </option>
                            <option value="2" @selected(request('currency_id') == '2')>
                                KHR
                            </option>
                        </select>
                    </div>

                    <div class="flex items-end gap-2 sm:col-span-2 xl:col-span-5">
                        <button type="submit"
                                class="rounded-lg bg-amber-600 px-5 py-3 font-semibold text-white hover:bg-amber-700">
                            Search / Filter
                        </button>

                        <a href="{{ route('orders.index') }}"
                           class="rounded-lg border border-gray-300 px-5 py-3 font-medium text-gray-600 hover:bg-gray-50">
                            Reset
                        </a>
                    </div>

                </form>
            </div>

            <!-- Orders Table -->
            <div class="mt-8 rounded-xl bg-white p-6 shadow-sm">

                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold">All Orders</h3>
                        <p class="mt-1 text-sm text-gray-500">
                            {{ $orders->total() }} orders found
                        </p>
                    </div>
                </div>

                <div class="mt-5 overflow-x-auto">
                    <table class="w-full text-left text-sm">

                        <thead class="border-b bg-gray-50 text-gray-500">
                            <tr>
                                <th class="px-4 py-3">Order Number</th>
                                <th class="px-4 py-3">Type</th>
                                <th class="px-4 py-3">Employee</th>
                                <th class="px-4 py-3">Total</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Date</th>
                                <th class="px-4 py-3">Action</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            @forelse ($orders as $order)

                                <tr class="hover:bg-gray-50">

                                    <td class="px-4 py-4 font-semibold">
                                        {{ $order->order_number }}
                                    </td>

                                    <td class="px-4 py-4">
                                        {{ ucfirst(str_replace('_', ' ', $order->order_type)) }}
                                    </td>

                                    <td class="px-4 py-4">
                                        {{ $order->employee?->name ?? '—' }}
                                    </td>

                                    <td class="px-4 py-4 font-semibold">
                                        {{ $order->currency->symbol }}{{ number_format((float) $order->total_amount, $order->currency->decimal_places) }}
                                        <span class="text-gray-500">
                                            {{ $order->currency->code }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-4">
                                        @php
                                            $statusColors = [
                                                'pending' => 'bg-yellow-100 text-yellow-700',
                                                'preparing' => 'bg-blue-100 text-blue-700',
                                                'ready' => 'bg-green-100 text-green-700',
                                                'completed' => 'bg-gray-100 text-gray-700',
                                                'cancelled' => 'bg-red-100 text-red-700',
                                            ];
                                        @endphp

                                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-700' }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-4 text-gray-500">
                                        {{ $order->created_at->format('d M Y, h:i A') }}
                                    </td>

                                    <td class="px-4 py-4">
                                        <a href="{{ route('orders.show', $order) }}"
                                           class="font-semibold text-amber-600 hover:text-amber-700">
                                            View
                                        </a>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="px-4 py-10 text-center text-gray-500">
                                        No orders found.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $orders->links() }}
                </div>

            </div>

        </div>
    </main>
</div>

@endsection