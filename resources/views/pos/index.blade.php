


@extends('layouts.app')

@section('title', 'POS | Coffee House')

@section('content')

<div class="min-h-screen bg-gray-100">

    <!-- Header -->
    <header class="flex items-center justify-between bg-white px-6 py-5 shadow-sm">
        <div>
            <h1 class="text-2xl font-bold">☕ Coffee House POS</h1>
            <p class="mt-1 text-sm text-gray-500">Create a new customer order</p>
        </div>

        <a href="{{ route('dashboard') }}"
           class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium hover:bg-gray-100">
            Back to Dashboard
        </a>
    </header>

    <div class="grid grid-cols-1 gap-6 p-6 lg:grid-cols-3">

        <!-- Products Section -->
        <section class="lg:col-span-2">



<!-- Categories -->
<div class="overflow-hidden rounded-xl bg-white p-5 shadow-sm">

    <h2 class="text-lg font-bold">Categories</h2>

    <div class="mt-4 flex flex-nowrap gap-3 overflow-x-auto pb-1">

        <button type="button"
                data-category="all"
                class="category-btn shrink-0 whitespace-nowrap rounded-lg bg-amber-600 px-5 py-2 text-sm font-semibold text-white">
            All Products
        </button>

        @foreach ($categories as $category)
            <button type="button"
                    data-category="{{ $category->id }}"
                    class="category-btn shrink-0 whitespace-nowrap rounded-lg border border-gray-200 px-5 py-2 text-sm font-medium hover:border-amber-500 hover:bg-amber-50">
                {{ $category->name }}
            </button>
        @endforeach

    </div>
</div>



            <!-- Product List -->
            <div class="mt-6">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-lg font-bold">Products</h2>

                    <span class="text-sm text-gray-500">
                        {{ $products->count() }} products available
                    </span>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

                    
@forelse ($products as $product)
 
    <div data-product-category="{{ $product->category_id }}"
         class="product-card rounded-xl bg-white p-5 shadow-sm transition hover:shadow-md">

        <div class="flex h-24 items-center justify-center rounded-lg bg-amber-50">
            <span class="text-4xl">☕</span>
        </div>

        <div class="mt-4">
            <h3 class="font-bold">{{ $product->name }}</h3>

            <p class="mt-1 text-sm text-gray-500">
                {{ $product->category?->name ?? 'Uncategorized' }}
            </p>

            @if ($product->variants->isNotEmpty())

                <p class="mt-3 text-sm font-semibold text-amber-700">
                    From ${{ number_format((float) $product->variants->min('price'), 2) }}
                </p>

                <div class="mt-3 space-y-2">
                    @foreach ($product->variants as $variant)
                        <button
                            type="button"
                            data-add-to-cart
                            data-product-id="{{ $product->id }}"
                            data-product-name="{{ $product->name }}"
                            data-variant-id="{{ $variant->id }}"
                            data-variant-name="{{ $variant->name }}"
                            data-price="{{ $variant->price }}"
                            data-modifiers="{{ $product->modifierGroups->map(fn ($group) => [
    'id' => $group->id,
    'name' => $group->name,
    'is_required' => $group->is_required,
    'min_selections' => $group->min_selections,
    'max_selections' => $group->max_selections,
    'modifiers' => $group->modifiers->map(fn ($modifier) => [
        'id' => $modifier->id,
        'name' => $modifier->name,
        'extra_price' => $modifier->extra_price,
    ])->values(),
])->values()->toJson() }}"
                            class="flex w-full items-center justify-between rounded-lg bg-gray-50 px-3 py-3 text-sm transition hover:bg-amber-100">

                            <span>{{ $variant->name }}</span>

                            <span class="font-semibold">
                                ${{ number_format((float) $variant->price, 2) }}
                                <span class="text-amber-700">+</span>
                            </span>
                        </button>
                    @endforeach
                </div>

            @elseif ($product->base_price !== null)

                <p class="mt-3 text-sm font-semibold text-amber-700">
                    ${{ number_format((float) $product->base_price, 2) }}
                </p>

                <button
                    type="button"
                    data-add-to-cart
                    data-product-id="{{ $product->id }}"
                    data-product-name="{{ $product->name }}"
                    data-variant-id=""
                    data-variant-name=""
                    data-price="{{ $product->base_price }}"
                    data-modifiers="{{ $product->modifierGroups->map(fn ($group) => [
    'id' => $group->id,
    'name' => $group->name,
    'is_required' => $group->is_required,
    'min_selections' => $group->min_selections,
    'max_selections' => $group->max_selections,
    'modifiers' => $group->modifiers->map(fn ($modifier) => [
        'id' => $modifier->id,
        'name' => $modifier->name,
        'extra_price' => $modifier->extra_price,
    ])->values(),
])->values()->toJson() }}"
                    class="mt-3 w-full rounded-lg bg-amber-600 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-700">
                    Add to Cart
                </button>

            @else

                <p class="mt-3 text-sm text-gray-400">
                    No available size
                </p>

            @endif

        </div>
    </div>

@empty

    <div class="rounded-xl bg-white p-8 text-center text-gray-500 sm:col-span-2 xl:col-span-3">
        No available products found.
    </div>

@endforelse


                </div>
            </div>

        </section>

        <!-- Order Cart Placeholder -->
        
<!-- Shopping Cart -->

<aside class="rounded-xl bg-white p-6 shadow-sm">

    <h2 class="text-lg font-bold">Current Order</h2>

    <p class="mt-1 text-sm text-gray-500">
        Your selected products
    </p>

    <!-- Order Type -->
    <div class="mt-6">
        <label for="order-type" class="mb-2 block text-sm font-semibold">
            Order Type
        </label>

        <select id="order-type"
                class="w-full rounded-lg border border-gray-300 px-3 py-3 text-sm focus:border-amber-500 focus:outline-none">
            <option value="dine_in">Dine In</option>
            <option value="takeaway">Takeaway</option>
        </select>
    </div>

    <!-- Currency -->
    <div class="mt-4">
        <label for="order-currency" class="mb-2 block text-sm font-semibold">
            Currency
        </label>

        <select id="order-currency"
                class="w-full rounded-lg border border-gray-300 px-3 py-3 text-sm focus:border-amber-500 focus:outline-none">
            <option value="1">USD ($)</option>
            <option value="2">KHR (៛)</option>
        </select>
    </div>

    <!-- Cart Items -->
    <div id="cart-items" class="mt-6 space-y-4">

        <div id="empty-cart"
             class="rounded-lg border-2 border-dashed border-gray-200 p-8 text-center">

            <div class="text-4xl">🛒</div>

            <p class="mt-3 font-medium text-gray-600">
                Your cart is empty
            </p>

            <p class="mt-1 text-sm text-gray-400">
                Select products to start an order.
            </p>
        </div>

    </div>

    <!-- Subtotal and Total -->
    <div class="mt-6 border-t border-gray-200 pt-4">

        <div class="flex justify-between text-sm">
            <span class="text-gray-500">Subtotal</span>
            <span id="cart-subtotal" class="font-semibold">$0.00</span>
        </div>

        <div class="mt-3 flex justify-between text-lg font-bold">
            <span>Total</span>
            <span id="cart-total">$0.00</span>
        </div>

    </div>

    <!-- Place Order -->
    <button type="button"
            id="place-order"
            class="mt-6 w-full rounded-lg bg-amber-600 px-5 py-3 font-semibold text-white transition hover:bg-amber-700 disabled:cursor-not-allowed disabled:opacity-50">
        Place Order
    </button>

</aside>



    </div>

<!-- Product Customization Popup -->
<div id="customization-modal"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">

    <div class="w-full max-w-lg rounded-2xl bg-white shadow-xl">

        <!-- Popup Header -->
        <div class="flex items-center justify-between border-b p-5">
            <div>
                <h2 id="modal-product-name" class="text-xl font-bold">
                    Customize Product
                </h2>

                <p id="modal-variant-name" class="mt-1 text-sm text-gray-500"></p>
            </div>

            <button type="button"
                    id="close-modal"
                    class="rounded-lg px-3 py-2 text-gray-500 hover:bg-gray-100">
                ✕
            </button>
        </div>

        <!-- Popup Content -->
        <div id="modifier-options"
             class="max-h-[60vh] space-y-6 overflow-y-auto p-5">
        </div>

        <!-- Popup Footer -->
        <div class="border-t p-5">

            <div class="mb-4 flex justify-between">
                <span class="font-medium">Total</span>

                <span id="modal-total" class="text-xl font-bold text-amber-700">
                    $0.00
                </span>
            </div>

            <button type="button"
                    id="confirm-add-to-cart"
                    class="w-full rounded-lg bg-amber-600 px-5 py-3 font-semibold text-white hover:bg-amber-700">
                Add to Cart
            </button>

        </div>

    </div>
</div>

</div>





<script>
document.addEventListener('DOMContentLoaded', function () {

    // Shopping cart
    const cart = {};

    const cartItems = document.getElementById('cart-items');
    const subtotalElement = document.getElementById('cart-subtotal');
    const totalElement = document.getElementById('cart-total');
    const orderTypeSelect = document.getElementById('order-type');
    const currencySelect = document.getElementById('order-currency');
    const placeOrderButton = document.getElementById('place-order');

    const exchangeRate = 4100;

    // Format prices according to selected currency
    function formatMoney(amount) {
        if (currencySelect.value === '2') {
            return Math.round(amount * exchangeRate).toLocaleString('en-US') + ' ៛';
        }

        return '$' + amount.toFixed(2);
    }

    // Popup elements
    const modal = document.getElementById('customization-modal');
    const modalProductName = document.getElementById('modal-product-name');
    const modalVariantName = document.getElementById('modal-variant-name');
    const modifierOptions = document.getElementById('modifier-options');
    const modalTotal = document.getElementById('modal-total');
    const closeModalButton = document.getElementById('close-modal');
    const confirmButton = document.getElementById('confirm-add-to-cart');

    // Current product being customized
    let pendingProduct = null;
    let pendingGroups = [];
    let selectedModifiers = {};

    // Category filtering
    const categoryButtons = document.querySelectorAll('.category-btn');
    const productCards = document.querySelectorAll('.product-card');

    categoryButtons.forEach(button => {
        button.addEventListener('click', function () {
            const selectedCategory = this.dataset.category;

            productCards.forEach(card => {
                const productCategory = card.dataset.productCategory;

                card.classList.toggle(
                    'hidden',
                    selectedCategory !== 'all' &&
                    productCategory !== selectedCategory
                );
            });

            categoryButtons.forEach(btn => {
                btn.classList.remove('bg-amber-600', 'text-white');
                btn.classList.add('border', 'border-gray-200');
            });

            this.classList.add('bg-amber-600', 'text-white');
            this.classList.remove('border', 'border-gray-200');
        });
    });

    // Safe text element
    function createText(tag, text, className = '') {
        const element = document.createElement(tag);
        element.textContent = text;
        element.className = className;
        return element;
    }

    // Cart control button
    function createControl(label, action, key) {
        const button = document.createElement('button');

        button.type = 'button';
        button.textContent = label;
        button.dataset.cartAction = action;
        button.dataset.cartKey = key;
        button.className =
            'rounded bg-gray-100 px-3 py-1 font-semibold hover:bg-amber-100';

        return button;
    }

    // Add a product to the cart
    function addToCart(product, modifiers = []) {
        const modifierIds = modifiers
            .map(modifier => modifier.id)
            .sort((a, b) => a - b);

        const key = `${product.productId}-${product.variantId || 'base'}-${modifierIds.join('-')}`;

        const modifierTotal = modifiers.reduce(
            (sum, modifier) => sum + Number(modifier.extra_price),
            0
        );

        const finalPrice = Number(product.price) + modifierTotal;

        if (cart[key]) {
            cart[key].quantity++;
        } else {
            cart[key] = {
                productId: product.productId,
                productName: product.productName,
                variantId: product.variantId,
                variantName: product.variantName,
                price: finalPrice,
                modifiers: modifiers,
                quantity: 1
            };
        }

        renderCart();
    }

    // Open customization popup
    function openCustomization(product, groups) {
        pendingProduct = product;
        pendingGroups = groups;
        selectedModifiers = {};

        modalProductName.textContent = product.productName;
        modalVariantName.textContent = product.variantName || '';

        modifierOptions.replaceChildren();

        groups.forEach(group => {
            selectedModifiers[group.id] = new Set();

            const groupContainer = document.createElement('div');

            groupContainer.appendChild(
                createText('h3', group.name, 'font-semibold text-gray-800')
            );

            const instruction = group.max_selections === 1
                ? 'Choose one option'
                : `Choose up to ${group.max_selections} options`;

            groupContainer.appendChild(
                createText('p', instruction, 'mb-3 text-xs text-gray-500')
            );

            group.modifiers.forEach(modifier => {
                const label = document.createElement('label');

                label.className =
                    'mb-2 flex cursor-pointer items-center justify-between rounded-lg border p-3 hover:bg-amber-50';

                const left = document.createElement('div');
                left.className = 'flex items-center gap-3';

                const input = document.createElement('input');

                input.type = group.max_selections === 1 &&
                             group.min_selections === 1
                    ? 'radio'
                    : 'checkbox';

                input.name = `modifier-group-${group.id}`;
                input.value = modifier.id;
                input.className = 'h-4 w-4 accent-amber-600';

                const modifierName = createText(
                    'span',
                    modifier.name,
                    'text-sm font-medium'
                );

                left.append(input, modifierName);

                const price = Number(modifier.extra_price);

                const priceText = price > 0
                    ? '+' + formatMoney(price)
                    : 'Free';

                label.append(
                    left,
                    createText('span', priceText, 'text-sm text-gray-500')
                );

                input.addEventListener('change', function () {
                    const selected = selectedModifiers[group.id];

                    if (input.type === 'radio') {
                        selected.clear();

                        if (input.checked) {
                            selected.add(Number(modifier.id));
                        }
                    } else {
                        if (input.checked) {
                            if (selected.size >= group.max_selections) {
                                input.checked = false;

                                alert(
                                    `You can select up to ${group.max_selections} options for ${group.name}.`
                                );

                                return;
                            }

                            selected.add(Number(modifier.id));
                        } else {
                            selected.delete(Number(modifier.id));
                        }
                    }

                    updateModalTotal();
                });

                groupContainer.appendChild(label);
            });

            modifierOptions.appendChild(groupContainer);
        });

        updateModalTotal();

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    // Close popup
    function closeModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');

        pendingProduct = null;
        pendingGroups = [];
        selectedModifiers = {};
    }

    closeModalButton.addEventListener('click', closeModal);

    // Click outside popup to close
    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    // Calculate popup total
    function updateModalTotal() {
        if (!pendingProduct) return;

        let total = Number(pendingProduct.price);

        pendingGroups.forEach(group => {
            const selected = selectedModifiers[group.id];

            if (!selected) return;

            group.modifiers.forEach(modifier => {
                if (selected.has(Number(modifier.id))) {
                    total += Number(modifier.extra_price);
                }
            });
        });

        modalTotal.textContent = formatMoney(total);
    }

    // Confirm customization
    confirmButton.addEventListener('click', function () {
        if (!pendingProduct) return;

        // Check required selections
        for (const group of pendingGroups) {
            const selected = selectedModifiers[group.id];
            const count = selected ? selected.size : 0;

            if (count < group.min_selections) {
                alert(`Please choose at least ${group.min_selections} option(s) for ${group.name}.`);
                return;
            }

            if (count > group.max_selections) {
                alert(`You can choose up to ${group.max_selections} options for ${group.name}.`);
                return;
            }
        }

        // Collect selected modifier information
        const modifiers = [];

        pendingGroups.forEach(group => {
            group.modifiers.forEach(modifier => {
                if (selectedModifiers[group.id].has(Number(modifier.id))) {
                    modifiers.push({
                        id: Number(modifier.id),
                        name: modifier.name,
                        extra_price: Number(modifier.extra_price)
                    });
                }
            });
        });

        addToCart(pendingProduct, modifiers);

        closeModal();
    });

    // Product buttons
    document.querySelectorAll('[data-add-to-cart]').forEach(button => {
        button.addEventListener('click', function () {
            const product = {
                productId: this.dataset.productId,
                productName: this.dataset.productName,
                variantId: this.dataset.variantId || '',
                variantName: this.dataset.variantName || '',
                price: Number(this.dataset.price)
            };

            let groups = [];

            try {
                groups = JSON.parse(this.dataset.modifiers || '[]');
            } catch (error) {
                alert('Could not load product customization options.');
                return;
            }

            // Products without modifiers go directly to cart
            if (groups.length === 0) {
                addToCart(product);
                return;
            }

            openCustomization(product, groups);
        });
    });

    // Display cart
    function renderCart() {
        cartItems.replaceChildren();

        const entries = Object.entries(cart);

        if (entries.length === 0) {
            const empty = document.createElement('div');

            empty.className =
                'rounded-lg border-2 border-dashed border-gray-200 p-8 text-center';

            empty.append(
                createText('div', '🛒', 'text-4xl'),
                createText('p', 'Your cart is empty', 'mt-3 font-medium text-gray-600'),
                createText('p', 'Select products to start an order.', 'mt-1 text-sm text-gray-400')
            );

            cartItems.appendChild(empty);
        }

        let subtotal = 0;

        entries.forEach(([key, item]) => {
            const itemTotal = item.price * item.quantity;
            subtotal += itemTotal;

            const row = document.createElement('div');
            row.className = 'border-b border-gray-100 pb-4';

            const top = document.createElement('div');
            top.className = 'flex justify-between gap-2';

            const details = document.createElement('div');

            details.appendChild(
                createText('p', item.productName, 'font-semibold')
            );

            if (item.variantName) {
                details.appendChild(
                    createText('p', item.variantName, 'text-sm text-gray-500')
                );
            }

            if (item.modifiers.length > 0) {
                const modifierNames = item.modifiers
                    .map(modifier => modifier.name)
                    .join(', ');

                details.appendChild(
                    createText('p', modifierNames, 'mt-1 text-xs text-gray-500')
                );
            }

            top.append(
                details,
                createText('span', formatMoney(itemTotal), 'font-semibold')
            );

            const controls = document.createElement('div');
            controls.className = 'mt-3 flex items-center gap-2';

            controls.append(
                createControl('−', 'decrease', key),
                createText('span', String(item.quantity), 'px-2 font-medium'),
                createControl('+', 'increase', key),
                createControl('Remove', 'remove', key)
            );

            row.append(top, controls);
            cartItems.appendChild(row);
        });

        subtotalElement.textContent = formatMoney(subtotal);
        totalElement.textContent = formatMoney(subtotal);
    }

    // Update displayed currency when selection changes
    currencySelect.addEventListener('change', function () {
        renderCart();

        if (pendingProduct) {
            updateModalTotal();
        }
    });

    // Quantity and remove buttons
    cartItems.addEventListener('click', function (event) {
        const button = event.target.closest('[data-cart-action]');

        if (!button) return;

        const key = button.dataset.cartKey;
        const action = button.dataset.cartAction;

        if (!cart[key]) return;

        if (action === 'increase') {
            cart[key].quantity++;
        }

        if (action === 'decrease') {
            cart[key].quantity--;

            if (cart[key].quantity <= 0) {
                delete cart[key];
            }
        }

        if (action === 'remove') {
            delete cart[key];
        }

        renderCart();
    });

    // Place order and save it to Laravel
    placeOrderButton.addEventListener('click', async function () {
        const entries = Object.values(cart);

        if (entries.length === 0) {
            alert('Please add at least one product to your order.');
            return;
        }

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

        if (!csrfToken) {
            alert('CSRF token not found. Please refresh the page.');
            return;
        }

        const orderData = {
            order_type: orderTypeSelect.value,
            currency_id: Number(currencySelect.value),
            items: entries.map(item => ({
                product_id: Number(item.productId),
                variant_id: item.variantId ? Number(item.variantId) : null,
                quantity: item.quantity,
                modifier_ids: item.modifiers.map(modifier => Number(modifier.id))
            }))
        };

        placeOrderButton.disabled = true;
        placeOrderButton.textContent = 'Saving Order...';

        try {
            const response = await fetch('/orders', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(orderData)
            });

            const result = await response.json();

            if (!response.ok) {
                if (result.errors) {
                    const messages = Object.values(result.errors).flat();
                    throw new Error(messages.join('\n'));
                }

                throw new Error(result.message || 'Could not save the order.');
            }

            // Clear cart only after successful order creation
            Object.keys(cart).forEach(key => delete cart[key]);

            renderCart();

            alert(
                `Order saved successfully!\nOrder Number: ${result.order.order_number}`
            );

        } catch (error) {
            alert('Order could not be saved:\n' + error.message);
        } finally {
            placeOrderButton.disabled = false;
            placeOrderButton.textContent = 'Place Order';
        }
    });

    // Initial cart display
    renderCart();

});
</script>




@endsection
