<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    protected OrderService $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    /**
     * Display orders.
     */
    public function index(Request $request)
{
    // Count orders by status
    $statusCounts = Order::selectRaw('status, COUNT(*) as total')
        ->groupBy('status')
        ->pluck('total', 'status');

    // Get orders
    $query = Order::with(['currency', 'employee']);

    // Search by order number
    if ($request->filled('search')) {
        $query->where(
            'order_number',
            'like',
            '%' . $request->search . '%'
        );
    }

    // Filter by status
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    // Filter by order type
    if ($request->filled('order_type')) {
        $query->where('order_type', $request->order_type);
    }

    // Filter by currency
    if ($request->filled('currency_id')) {
        $query->where('currency_id', $request->currency_id);
    }

    $orders = $query
        ->latest()
        ->paginate(15)
        ->withQueryString();

    return view('orders.index', compact('orders', 'statusCounts'));
}

    /**
     * Store a new order.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_type' => [
                'required',
                Rule::in(['dine_in', 'takeaway']),
            ],

            'currency_id' => [
                'required',
                'integer',
                'exists:currencies,id',
            ],

            'employee_id' => [
                'nullable',
                'integer',
                'exists:employees,id',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'items' => [
                'required',
                'array',
                'min:1',
            ],

            'items.*.product_id' => [
                'required',
                'integer',
                'exists:products,id',
            ],

            'items.*.variant_id' => [
                'nullable',
                'integer',
            ],

            'items.*.quantity' => [
                'required',
                'integer',
                'min:1',
            ],

            'items.*.modifier_ids' => [
                'nullable',
                'array',
            ],

            'items.*.modifier_ids.*' => [
                'integer',
                'distinct',
            ],

            'items.*.notes' => [
                'nullable',
                'string',
                'max:500',
            ],
        ]);

        $order = $this->orderService->createOrder($validated);

        return response()->json([
            'message' => 'Order created successfully.',
            'order' => $order,
        ], 201);
    }

    /**
     * Display one order.
     */
    public function show(Order $order)
{
    $order->load([
        'currency',
        'employee',
        'items.product',
        'items.productVariant',
        'items.modifiers',
    ]);

    return view('orders.show', compact('order'));
}
/**
 * Update order status.
 */
public function updateStatus(Request $request, Order $order)
{
    $validated = $request->validate([
        'status' => [
            'required',
            Rule::in([
                'pending',
                'preparing',
                'ready',
                'completed',
                'cancelled',
            ]),
        ],
    ]);

    $order->update([
        'status' => $validated['status'],
    ]);

    return redirect()
        ->route('orders.show', $order)
        ->with('success', 'Order status updated successfully.');
}
}
