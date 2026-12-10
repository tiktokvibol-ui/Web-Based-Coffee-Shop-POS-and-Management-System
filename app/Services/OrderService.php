<?php

namespace App\Services;

use Illuminate\Support\Str;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Modifier;
use App\Models\ModifierGroup;
use App\Models\Currency;
use App\Models\ExchangeRate;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    /**
     * Create a new order.
     */
    
/**
 * Create a new order.
 */
public function createOrder(array $data): Order
{
    return DB::transaction(function () use ($data) {

        // Validate order type.
        if (!in_array($data['order_type'] ?? '', ['dine_in', 'takeaway'], true)) {
            throw ValidationException::withMessages([
                'order_type' => 'Invalid order type.',
            ]);
        }

        // Validate order items.
        if (empty($data['items']) || !is_array($data['items'])) {
            throw ValidationException::withMessages([
                'items' => 'An order must contain at least one item.',
            ]);
        }

        // Find active currency.
        $currency = Currency::where('id', $data['currency_id'] ?? null)
            ->where('is_active', true)
            ->first();

        if (!$currency) {
            throw ValidationException::withMessages([
                'currency_id' => 'The selected currency is invalid.',
            ]);
        }

        // Get USD as the base currency.
        $usd = Currency::where('code', 'USD')
            ->where('is_active', true)
            ->first();

        if (!$usd) {
            throw ValidationException::withMessages([
                'currency_id' => 'USD base currency was not found.',
            ]);
        }

        // Determine exchange rate.
        if ($currency->id === $usd->id) {
            $exchangeRate = 1;
        } else {

            $rate = ExchangeRate::where('base_currency_id', $usd->id)
                ->where('target_currency_id', $currency->id)
                ->where('is_active', true)
                ->where('effective_at', '<=', now())
                ->orderByDesc('effective_at')
                ->first();

            if (!$rate) {
                throw ValidationException::withMessages([
                    'currency_id' => 'No active exchange rate is available.',
                ]);
            }

            $exchangeRate = (float) $rate->rate;
        }

        $decimalPlaces = $currency->decimal_places;

        // Validate employee if supplied.
        if (!empty($data['employee_id'])) {
            $employeeExists = \App\Models\Employee::where('id', $data['employee_id'])
                ->where('status', 'active')
                ->exists();

            if (!$employeeExists) {
                throw ValidationException::withMessages([
                    'employee_id' => 'The selected employee is invalid or inactive.',
                ]);
            }
        }

        // Create order.
        $order = Order::create([
            'order_number' => 'ORD-' . strtoupper((string) Str::ulid()),
            'order_type' => $data['order_type'],
            'status' => 'pending',
            'employee_id' => $data['employee_id'] ?? null,
            'currency_id' => $currency->id,
            'exchange_rate' => $exchangeRate,
            'subtotal' => 0,
            'discount_amount' => 0,
            'tax_amount' => 0,
            'total_amount' => 0,
            'notes' => $data['notes'] ?? null,
        ]);

        $orderSubtotal = 0;

        // Process each order item.
        foreach ($data['items'] as $itemData) {

            $product = Product::find($itemData['product_id'] ?? null);

            if (!$product) {
                throw ValidationException::withMessages([
                    'product_id' => 'A selected product does not exist.',
                ]);
            }

            $quantity = filter_var(
                $itemData['quantity'] ?? null,
                FILTER_VALIDATE_INT
            );

            if ($quantity === false || $quantity < 1) {
                throw ValidationException::withMessages([
                    'quantity' => 'Quantity must be a positive whole number.',
                ]);
            }

            // Get validated product price and variant.
            $priceData = $this->getProductPrice(
                $product,
                isset($itemData['variant_id'])
                    ? (int) $itemData['variant_id']
                    : null
            );

            // Validate selected modifiers.
            $modifierIds = $itemData['modifier_ids'] ?? [];

            if (!is_array($modifierIds)) {
                throw ValidationException::withMessages([
                    'modifier_ids' => 'Modifier selections must be an array.',
                ]);
            }

            $selectedModifiers = $this->getSelectedModifiers(
                $product,
                $modifierIds
            );

            // Convert product price into order currency.
            $unitPrice = round(
                $priceData['price'] * $exchangeRate,
                $decimalPlaces
            );

            // Create order item.
            $orderItem = $order->items()->create([
                'product_id' => $product->id,
                'product_variant_id' => $priceData['variant']?->id,
                'product_name' => $product->name,
                'variant_name' => $priceData['variant_name'],
                'unit_price' => $unitPrice,
                'quantity' => $quantity,
                'subtotal' => 0,
                'notes' => $itemData['notes'] ?? null,
            ]);

            // Save modifier snapshots and add their prices.
            foreach ($selectedModifiers as $modifier) {

                $extraPrice = round(
                    (float) $modifier->extra_price * $exchangeRate,
                    $decimalPlaces
                );

                $orderItem->modifiers()->create([
                    'modifier_id' => $modifier->id,
                    'modifier_name' => $modifier->name,
                    'extra_price' => $extraPrice,
                ]);

                $unitPrice += $extraPrice;
            }

            $unitPrice = round($unitPrice, $decimalPlaces);

            $lineSubtotal = round(
                $unitPrice * $quantity,
                $decimalPlaces
            );

            // Update item with its final price.
            $orderItem->update([
                'unit_price' => $unitPrice,
                'subtotal' => $lineSubtotal,
            ]);

            $orderSubtotal += $lineSubtotal;
        }

        $orderSubtotal = round($orderSubtotal, $decimalPlaces);

        // Update final order totals.
        $order->update([
            'subtotal' => $orderSubtotal,
            'total_amount' => $orderSubtotal,
        ]);

        return $order->load([
            'currency',
            'employee',
            'items.product',
            'items.productVariant',
            'items.modifiers',
        ]);
    });
}


    /**
     * Validate product and determine its USD price.
     */
    
/**
 * Validate product and determine its USD price.
 */
private function getProductPrice(
    Product $product,
    ?int $variantId
): array {

    if (!$product->is_available) {
        throw ValidationException::withMessages([
            'product_id' => 'This product is currently unavailable.',
        ]);
    }

    // If a variant ID was provided, validate it.
    if ($variantId !== null) {

        $variant = $product->variants()
            ->where('id', $variantId)
            ->where('is_available', true)
            ->first();

        if (!$variant) {
            throw ValidationException::withMessages([
                'variant_id' => 'The selected variant is invalid or unavailable.',
            ]);
        }

        return [
            'variant' => $variant,
            'price' => (float) $variant->price,
            'variant_name' => $variant->name,
        ];
    }

    // Find all available variants.
    $variants = $product->variants()
        ->where('is_available', true)
        ->get();

    // Automatically select the only available variant.
    if ($variants->count() === 1) {

        $variant = $variants->first();

        return [
            'variant' => $variant,
            'price' => (float) $variant->price,
            'variant_name' => $variant->name,
        ];
    }

    // Multiple variants require staff selection.
    if ($variants->count() > 1) {
        throw ValidationException::withMessages([
            'variant_id' => 'Please select a product size.',
        ]);
    }

    // No variants: use the product's base price.
    if ($product->base_price !== null) {
        return [
            'variant' => null,
            'price' => (float) $product->base_price,
            'variant_name' => null,
        ];
    }

    throw ValidationException::withMessages([
        'product_id' => 'This product has no available price.',
    ]);
}


    /**
     * Validate and retrieve selected modifiers.
     */
    
/**
 * Validate and retrieve selected modifiers.
 */
private function getSelectedModifiers(
    Product $product,
    array $modifierIds
): array {

    // Reject duplicate modifier IDs.
    if (count($modifierIds) !== count(array_unique($modifierIds))) {
        throw ValidationException::withMessages([
            'modifier_ids' => 'Duplicate modifiers are not allowed.',
        ]);
    }

    // Load active modifier groups assigned to this product.
    $groups = $product->modifierGroups()
        ->where('is_active', true)
        ->with(['modifiers' => function ($query) {
            $query->where('is_available', true);
        }])
        ->get();

    // Retrieve selected modifiers from these groups only.
    $selectedModifiers = Modifier::whereIn('id', $modifierIds)
        ->where('is_available', true)
        ->whereIn('modifier_group_id', $groups->pluck('id'))
        ->get();

    // Reject invalid or unavailable modifier IDs.
    if ($selectedModifiers->count() !== count($modifierIds)) {
        throw ValidationException::withMessages([
            'modifier_ids' => 'One or more selected modifiers are invalid or unavailable.',
        ]);
    }

    // Validate each modifier group.
    foreach ($groups as $group) {

        $selectedCount = $selectedModifiers
            ->where('modifier_group_id', $group->id)
            ->count();

        $minimum = $group->is_required
            ? max(1, $group->min_selections)
            : $group->min_selections;

        if ($selectedCount < $minimum) {
            throw ValidationException::withMessages([
                'modifier_ids' => "Please select at least {$minimum} option(s) from {$group->name}.",
            ]);
        }

        if ($selectedCount > $group->max_selections) {
            throw ValidationException::withMessages([
                'modifier_ids' => "You can select a maximum of {$group->max_selections} option(s) from {$group->name}.",
            ]);
        }
    }

    return $selectedModifiers->all();
}

}
