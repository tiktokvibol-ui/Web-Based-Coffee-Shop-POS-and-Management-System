@extends('layouts.app')

@section('title', 'Order Details | Coffee Shop POS')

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
                <h2 class="text-2xl font-bold">Order Details</h2>
                <p class="text-sm text-gray-500">
                    Order {{ $order->order_number }}
                </p>
            </div>

            <a href="{{ route('orders.index') }}"
               class="rounded-lg border border-gray-300 px-5 py-3 font-medium text-gray-600 hover:bg-gray-50">
                ← Back to Orders
            </a>
        </header>

        <div class="space-y-6 p-6">

            <!-- Order Information -->
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

                <div class="rounded-xl bg-white p-6 shadow-sm lg:col-span-2">
                    <h3 class="text-lg font-bold">Order Information</h3>

                    <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">

                        <div>
                            <p class="text-sm text-gray-500">Order Number</p>
                            <p class="mt-1 font-semibold">{{ $order->order_number }}</p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Order Type</p>
                            <p class="mt-1 font-semibold">
                                {{ ucfirst(str_replace('_', ' ', $order->order_type)) }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Employee</p>
                            <p class="mt-1 font-semibold">
                                {{ $order->employee?->name ?? 'Not assigned' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Order Date</p>
                            <p class="mt-1 font-semibold">
                                {{ $order->created_at->format('d M Y, h:i A') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Currency</p>
                            <p class="mt-1 font-semibold">
                                {{ $order->currency->code }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Exchange Rate</p>
                            <p class="mt-1 font-semibold">
                                {{ number_format((float) $order->exchange_rate, 2) }}
                            </p>
                        </div>

                    </div>

                    @if ($order->notes)
                        <div class="mt-5 border-t pt-4">
                            <p class="text-sm text-gray-500">Order Notes</p>
                            <p class="mt-1">{{ $order->notes }}</p>
                        </div>
                    @endif
                </div>

                <!-- Status Card -->
                <!-- Status Card -->
<div class="rounded-xl bg-white p-6 shadow-sm">
    <h3 class="text-lg font-bold">Order Status</h3>

    @php
        $statusColors = [
            'pending' => 'bg-yellow-100 text-yellow-700',
            'preparing' => 'bg-blue-100 text-blue-700',
            'ready' => 'bg-green-100 text-green-700',
            'completed' => 'bg-gray-100 text-gray-700',
            'cancelled' => 'bg-red-100 text-red-700',
        ];
    @endphp

    <div class="mt-5">
        <span class="inline-block rounded-full px-4 py-2 text-sm font-semibold {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-700' }}">
            {{ ucfirst($order->status) }}
        </span>
    </div>

    <p class="mt-4 text-sm text-gray-500">
        Current status of this order.
    </p>

    @if (session('success'))
        <div class="mt-4 rounded-lg bg-green-100 p-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('orders.updateStatus', $order) }}"
          method="POST"
          class="mt-5 border-t pt-5">

        @csrf
        @method('PATCH')

        <label for="status" class="mb-2 block text-sm font-medium">
            Update Status
        </label>

        <select
            id="status"
            name="status"
            required
            class="w-full rounded-lg border border-gray-300 px-4 py-3">

            <option value="pending" @selected($order->status === 'pending')>
                Pending
            </option>

            <option value="preparing" @selected($order->status === 'preparing')>
                Preparing
            </option>

            <option value="ready" @selected($order->status === 'ready')>
                Ready
            </option>

            <option value="completed" @selected($order->status === 'completed')>
                Completed
            </option>

            <option value="cancelled" @selected($order->status === 'cancelled')>
                Cancelled
            </option>

        </select>

        @error('status')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror

        <button
            type="submit"
            class="mt-4 w-full rounded-lg bg-amber-600 px-4 py-3 font-semibold text-white hover:bg-amber-700">
            Update Status
        </button>

    </form>
</div>

            </div>

            <!-- Order Items -->
            <div class="rounded-xl bg-white p-6 shadow-sm">

                <h3 class="text-lg font-bold">Ordered Products</h3>

                <div class="mt-5 space-y-5">

                    @foreach ($order->items as $item)

                        <div class="rounded-lg border border-gray-200 p-5">

                            <div class="flex flex-col justify-between gap-3 sm:flex-row">

                                <div>
                                    <h4 class="font-bold">
                                        {{ $item->product_name }}
                                    </h4>

                                    @if ($item->variant_name)
                                        <p class="mt-1 text-sm text-gray-500">
                                            Variant: {{ $item->variant_name }}
                                        </p>
                                    @endif

                                    <p class="mt-1 text-sm text-gray-500">
                                        Quantity: {{ $item->quantity }}
                                    </p>
                                </div>

                                <div class="text-left sm:text-right">
                                    <p class="text-sm text-gray-500">Item Subtotal</p>
                                    <p class="text-lg font-bold">
                                        {{ $order->currency->symbol }}{{ number_format((float) $item->subtotal, $order->currency->decimal_places) }}
                                    </p>
                                </div>

                            </div>

                            <!-- Modifiers -->
                            @if ($item->modifiers->isNotEmpty())
                                <div class="mt-4 border-t pt-4">

                                    <p class="mb-2 text-sm font-semibold text-gray-600">
                                        Selected Options
                                    </p>

                                    <div class="space-y-2">
                                        @foreach ($item->modifiers as $modifier)

                                            <div class="flex justify-between text-sm">
                                                <span class="text-gray-600">
                                                    {{ $modifier->modifier_name }}
                                                </span>

                                                <span class="font-medium">
                                                    @if ((float) $modifier->extra_price > 0)
                                                        +{{ $order->currency->symbol }}{{ number_format((float) $modifier->extra_price, $order->currency->decimal_places) }}
                                                    @else
                                                        Included
                                                    @endif
                                                </span>
                                            </div>

                                        @endforeach
                                    </div>

                                </div>
                            @endif

                            @if ($item->notes)
                                <div class="mt-4 border-t pt-3">
                                    <p class="text-sm text-gray-500">Item Notes</p>
                                    <p class="mt-1 text-sm">{{ $item->notes }}</p>
                                </div>
                            @endif

                        </div>

                    @endforeach

                </div>

            </div>

            <!-- Payment Summary -->
            <div class="flex justify-end">

                <div class="w-full rounded-xl bg-white p-6 shadow-sm sm:max-w-md">

                    <h3 class="text-lg font-bold">Payment Summary</h3>

                    <div class="mt-5 space-y-3">

                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Subtotal</span>
                            <span class="font-medium">
                                {{ $order->currency->symbol }}{{ number_format((float) $order->subtotal, $order->currency->decimal_places) }}
                            </span>
                        </div>

                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Discount</span>
                            <span class="font-medium">
                                {{ $order->currency->symbol }}{{ number_format((float) $order->discount_amount, $order->currency->decimal_places) }}
                            </span>
                        </div>

                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Tax</span>
                            <span class="font-medium">
                                {{ $order->currency->symbol }}{{ number_format((float) $order->tax_amount, $order->currency->decimal_places) }}
                            </span>
                        </div>

                        <div class="border-t pt-4">
                            <div class="flex justify-between">
                                <span class="font-bold">Total</span>
                                <span class="text-xl font-bold text-amber-600">
                                    {{ $order->currency->symbol }}{{ number_format((float) $order->total_amount, $order->currency->decimal_places) }}
                                    {{ $order->currency->code }}
                                </span>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

        </div>
    </main>
</div>

@endsection