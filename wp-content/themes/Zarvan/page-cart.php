<?php
/* Template Name: Cart Page */
get_header();
?>

<?php
// Create nonce for AJAX requests
$cart_nonce = wp_create_nonce('zarvan_nonce');
?>

<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-12 px-4 md:px-6 lg:px-8">
    <div class="max-w-8xl mx-auto">
        <!-- Enhanced Header -->
        <div class="mb-12 text-center">
            <div class="inline-flex items-center gap-3 bg-white px-6 py-2 rounded-full shadow-sm mb-6">
                <i class="fas fa-shopping-bag text-[#C04D1B]"></i>
                <span class="text-sm font-semibold text-gray-600">Your Shopping Bag</span>
            </div>
            <h1 class="text-5xl md:text-6xl font-bold text-gray-900 mb-3">Shopping Cart</h1>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">Review your items and prepare to checkout securely</p>
            <div class="flex items-center justify-center gap-4 md:gap-8 mt-6">
                <!-- Cart Step - ACTIVE -->
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[#C04D1B] to-orange-600 text-white flex items-center justify-center font-bold shadow-lg ring-4 ring-orange-100">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <span class="text-sm font-bold text-[#C04D1B] hidden sm:inline">Cart</span>
                </div>

                <!-- Connector Line -->
                <div class="h-1 w-8 md:w-16 bg-gray-300"></div>

                <!-- Checkout Step - INACTIVE -->
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-gray-300 text-gray-600 flex items-center justify-center font-bold shadow-lg">
                        <span class="text-lg">2</span>
                    </div>
                    <span class="text-sm font-semibold text-gray-600 hidden sm:inline">Checkout</span>
                </div>

                <!-- Connector Line -->
                <div class="h-1 w-8 md:w-16 bg-gray-300"></div>

                <!-- Order Complete Step - INACTIVE -->
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-gray-300 text-gray-600 flex items-center justify-center font-bold shadow-lg">
                        <span class="text-lg">3</span>
                    </div>
                    <span class="text-sm font-semibold text-gray-600 hidden sm:inline">Complete</span>
                </div>
            </div>
        </div>

        <?php
        // Check if cart has items (works on any page with cart access)
        if (function_exists('WC') && !WC()->cart->is_empty()):
            ?>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Cart Items Section -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Cart Table -->
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                        <!-- Table Header -->
                        <div
                            class="hidden md:grid grid-cols-12 gap-4 p-6 bg-gradient-to-r from-[#C04D1B] to-orange-600 text-white font-bold text-sm">
                            <div class="col-span-1">Image</div>
                            <div class="col-span-4">Product</div>
                            <div class="col-span-2">Price</div>
                            <div class="col-span-2">Quantity</div>
                            <div class="col-span-2">Total</div>
                            <div class="col-span-1">Remove</div>
                        </div>

                        <!-- Table Items -->
                        <div class="divide-y divide-gray-200">
                            <?php
                            foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item):
                                $_product = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);
                                $product_id = apply_filters('woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key);

                                if ($_product && $_product->exists() && $cart_item['quantity'] > 0):
                                    $product_permalink = apply_filters('woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink() : '', $cart_item, $cart_item_key);
                                    ?>
                                    <div
                                        class="grid grid-cols-1 md:grid-cols-12 gap-4 p-6 items-center hover:bg-gradient-to-r hover:from-orange-50 hover:to-gray-50 transition-all duration-200 border-b-2 last:border-b-0 md:border-b-0">
                                        <!-- Product Image -->
                                        <div class="md:col-span-1">
                                            <div
                                                class="bg-gray-200 rounded-xl overflow-hidden h-24 w-24 shadow-md hover:shadow-lg hover:scale-105 transition-all">
                                                <?php
                                                $image_id = $_product->get_image_id();
                                                $image_url = $image_id ? wp_get_attachment_url($image_id) : wc_placeholder_img_src();
                                                ?>
                                                <img src="<?php echo esc_url($image_url); ?>"
                                                    alt="<?php echo esc_attr($_product->get_name()); ?>"
                                                    class="w-full h-full object-cover">
                                            </div>
                                        </div>

                                        <!-- Product Details -->
                                        <div class="md:col-span-4 space-y-2">
                                            <div class="font-bold text-gray-900 text-lg hover:text-[#C04D1B] transition-colors">
                                                <?php
                                                if (!$product_permalink) {
                                                    echo wp_kses_post(apply_filters('woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key));
                                                } else {
                                                    echo wp_kses_post(apply_filters('woocommerce_cart_item_name', sprintf('<a href="%s" class="hover:underline">%s</a>', esc_url($product_permalink), $_product->get_name()), $cart_item, $cart_item_key));
                                                }
                                                ?>
                                            </div>
                                            <div class="text-sm text-gray-600">
                                                <i class="fas fa-barcode text-gray-400 mr-1"></i>SKU:
                                                <?php echo $_product->get_sku() ?: 'N/A'; ?>
                                            </div>
                                        </div>

                                        <!-- Price -->
                                        <div class="md:col-span-2">
                                            <span class="md:hidden font-bold text-gray-700 block mb-1">Price</span>
                                            <span class="text-gray-900 font-bold text-lg block">
                                                <?php echo apply_filters('woocommerce_cart_item_price', WC()->cart->get_product_price($_product), $cart_item, $cart_item_key); ?>
                                            </span>
                                        </div>

                                        <!-- Quantity Controls -->
                                        <div class="md:col-span-2">
                                            <span class="md:hidden font-bold text-gray-700 block mb-2">Quantity</span>
                                            <div
                                                class="flex items-center border-2 border-gray-300 rounded-xl w-fit hover:border-[#C04D1B] transition-colors">
                                                <button type="button"
                                                    class="px-4 py-2 text-gray-600 hover:bg-gray-100 transition-colors font-bold text-lg"
                                                    onclick="updateQuantity(this, -1)">
                                                    <i class="fas fa-minus"></i>
                                                </button>
                                                <input type="number" value="<?php echo $cart_item['quantity']; ?>"
                                                    class="w-14 text-center border-l border-r border-gray-300 py-2 font-bold text-lg focus:outline-none"
                                                    min="1" data-cart-key="<?php echo $cart_item_key; ?>">
                                                <button type="button"
                                                    class="px-4 py-2 text-gray-600 hover:bg-gray-100 transition-colors font-bold text-lg"
                                                    onclick="updateQuantity(this, 1)">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Line Total -->
                                        <div class="md:col-span-2">
                                            <span class="md:hidden font-bold text-gray-700 block mb-1">Total</span>
                                            <span class="text-2xl font-bold text-[#C04D1B] block"
                                                id="item-total-<?php echo esc_attr($cart_item_key); ?>"
                                                data-cart-key="<?php echo esc_attr($cart_item_key); ?>"
                                                data-item-price="<?php echo $_product->get_price(); ?>"
                                                data-item-quantity="<?php echo $cart_item['quantity']; ?>">
                                                <?php echo apply_filters('woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal($_product, $cart_item['quantity']), $cart_item, $cart_item_key); ?>
                                            </span>
                                        </div>

                                        <!-- Remove Button -->
                                        <div class="md:col-span-1 text-center">
                                            <button type="button" onclick="removeItem('<?php echo esc_attr($cart_item_key); ?>')"
                                                class="text-red-600 hover:text-red-800 font-bold transition-colors text-xl hover:scale-125 transform duration-200 w-full">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <?php
                                endif;
                            endforeach;
                            ?>
                        </div>
                    </div>

                    <!-- Coupon Section -->
                    <div class="bg-white rounded-2xl shadow-lg p-8">
                        <div class="flex items-center gap-3 mb-6">
                            <div
                                class="w-10 h-10 rounded-lg bg-gradient-to-br from-purple-500 to-purple-600 text-white flex items-center justify-center">
                                <i class="fas fa-tag"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900">Have a Coupon Code?</h3>
                        </div>
                        <form method="post" class="flex flex-col sm:flex-row gap-4">
                            <input type="text" name="coupon_code" placeholder="Enter your coupon code here..."
                                class="flex-1 border-2 border-gray-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all hover:border-gray-400 font-medium">
                            <button type="submit" name="apply_coupon"
                                class="bg-gradient-to-r from-purple-600 to-purple-700 text-white px-8 py-3 font-bold rounded-xl hover:shadow-lg transition-all hover:scale-105 flex items-center justify-center gap-2 whitespace-nowrap">
                                <i class="fas fa-check-circle"></i>Apply Code
                            </button>
                        </form>
                    </div>

                    <!-- Trust Badges -->
                    <div class="grid grid-cols-3 gap-4">
                        <div
                            class="bg-white rounded-xl p-4 text-center shadow-sm hover:shadow-md hover:scale-105 transition-all">
                            <i class="fas fa-lock text-2xl text-[#C04D1B] mb-2"></i>
                            <p class="text-xs font-bold text-gray-900">100% Secure</p>
                            <p class="text-xs text-gray-600">SSL Encrypted</p>
                        </div>
                        <div
                            class="bg-white rounded-xl p-4 text-center shadow-sm hover:shadow-md hover:scale-105 transition-all">
                            <i class="fas fa-undo text-2xl text-green-600 mb-2"></i>
                            <p class="text-xs font-bold text-gray-900">Easy Returns</p>
                            <p class="text-xs text-gray-600">30 Days Return</p>
                        </div>
                        <div
                            class="bg-white rounded-xl p-4 text-center shadow-sm hover:shadow-md hover:scale-105 transition-all">
                            <i class="fas fa-headset text-2xl text-blue-600 mb-2"></i>
                            <p class="text-xs font-bold text-gray-900">24/7 Support</p>
                            <p class="text-xs text-gray-600">Always Here</p>
                        </div>
                    </div>
                </div>

                <!-- Cart Summary Sidebar -->
                <div class="lg:col-span-1">
                    <div
                        class="bg-white rounded-2xl shadow-xl overflow-hidden sticky top-8 transform hover:shadow-2xl transition-all">
                        <!-- Header -->
                        <div class="bg-gradient-to-r from-[#C04D1B] to-orange-600 p-6 text-white">
                            <div class="flex items-center gap-3 mb-2">
                                <i class="fas fa-receipt text-lg"></i>
                                <h3 class="text-2xl font-bold">Price Details</h3>
                            </div>
                            <p class="text-orange-100 text-sm">Your order breakdown</p>
                        </div>

                        <!-- Summary Items -->
                        <div class="p-6 space-y-4 border-b-2 border-gray-100">
                            <!-- Total Items -->
                            <div class="flex justify-between items-center pb-4 border-b border-gray-200">
                                <span class="text-gray-700 font-medium flex items-center gap-2">
                                    <i class="fas fa-box text-[#C04D1B]"></i>Total Items
                                </span>
                                <span class="font-bold text-gray-900 text-lg" id="cart-item-count">
                                    <?php
                                    $total_qty = 0;
                                    foreach (WC()->cart->get_cart() as $cart_item) {
                                        $total_qty += $cart_item['quantity'];
                                    }
                                    echo $total_qty;
                                    ?>
                                </span>
                            </div>

                            <!-- Subtotal -->
                            <div class="flex justify-between items-center pb-4 border-b border-gray-200">
                                <span class="text-gray-700 font-medium flex items-center gap-2">
                                    <i class="fas fa-calculator text-green-600"></i>Subtotal
                                </span>
                                <span class="font-bold text-gray-900" id="cart-subtotal">
                                    Rs <?php
                                    $subtotal = WC()->cart->get_subtotal();
                                    echo number_format((int) $subtotal);
                                    ?>
                                </span>
                            </div>

                            <!-- Shipping -->
                            <div class="flex justify-between items-center pb-4 border-b border-gray-200">
                                <span class="text-gray-700 font-medium flex items-center gap-2">
                                    <i class="fas fa-truck text-blue-600"></i>Shipping
                                </span>
                                <span class="font-bold text-gray-900" id="cart-shipping">
                                    <?php
                                    $shipping_total = WC()->cart->get_shipping_total();
                                    echo $shipping_total > 0 ? 'Rs ' . number_format((int) $shipping_total) : '<span class="text-green-600">FREE</span>';
                                    ?>
                                </span>
                            </div>

                            <!-- Discount -->
                            <?php if (WC()->cart->get_discount_total() > 0): ?>
                                <div class="flex justify-between items-center pb-4 border-b border-gray-200">
                                    <span class="text-gray-700 font-medium flex items-center gap-2">
                                        <i class="fas fa-tag text-purple-600"></i>Discount
                                    </span>
                                    <span class="font-bold text-green-600">
                                        -Rs <?php echo number_format((int) WC()->cart->get_discount_total()); ?>
                                    </span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Final Total -->
                        <div class="p-6 bg-gradient-to-br from-[#C04D1B] to-orange-600 text-white">
                            <div class="text-center mb-4">
                                <p class="text-orange-100 text-sm font-medium mb-1">You have to pay</p>
                                <span class="text-4xl font-bold" id="cart-total">
                                    Rs <?php
                                    $total = WC()->cart->get_total();
                                    // Extract just the number from the total
                                    if (is_numeric($total)) {
                                        echo number_format((int) $total);
                                    } else {
                                        echo wp_kses_post($total);
                                    }
                                    ?>
                                </span>
                            </div>
                            <div class="w-full h-1 bg-orange-400 rounded-full opacity-50"></div>
                        </div>

                        <!-- Checkout Buttons -->
                        <div class="p-6 space-y-3 bg-gray-50">
                            <a href="<?php echo esc_url(home_url('/checkout')); ?>"
                                class="w-full bg-gradient-to-r from-[#C04D1B] to-orange-600 text-white px-6 py-4 font-bold rounded-xl text-center hover:shadow-xl transition-all block text-lg flex items-center justify-center gap-2 hover:scale-105 transform duration-200">
                                <i class="fas fa-lock"></i>Proceed to Checkout
                            </a>

                            <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>"
                                class="w-full border-2 border-[#C04D1B] text-[#C04D1B] hover:bg-[#C04D1B] hover:text-white px-6 py-4 font-bold rounded-xl text-center transition-all block flex items-center justify-center gap-2">
                                <i class="fas fa-shopping-bag"></i>Continue Shopping
                            </a>
                        </div>

                        <!-- Offer Badge -->
                        <div class="px-6 py-4 bg-gradient-to-r from-green-50 to-emerald-50 border-t-2 border-green-200">
                            <div class="flex items-start gap-3">
                                <i class="fas fa-star text-yellow-500 text-lg mt-0.5"></i>
                                <div>
                                    <p class="font-bold text-green-900 text-sm mb-1">Exclusive Offer!</p>
                                    <p class="text-xs text-green-800">Free shipping on orders above Rs 500</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php
        else:
            // Empty Cart
            ?>
            <div class="bg-white rounded-2xl shadow-xl p-16 text-center max-w-2xl mx-auto">
                <div
                    class="w-24 h-24 rounded-full bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center mx-auto mb-8 shadow-lg">
                    <i class="fas fa-inbox text-6xl text-gray-300"></i>
                </div>
                <h2 class="text-4xl font-bold text-gray-900 mb-3">Your Cart is Empty</h2>
                <p class="text-gray-600 text-lg mb-10 max-w-md mx-auto">Looks like you haven't added anything yet! Explore
                    our amazing collection and start shopping.</p>
                <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>"
                    class="inline-flex items-center gap-2 bg-gradient-to-r from-[#C04D1B] to-orange-600 text-white px-12 py-4 font-bold rounded-xl hover:shadow-xl transition-all text-lg hover:scale-105 transform duration-200">
                    <i class="fas fa-shopping-bag"></i>Start Shopping Now
                </a>
            </div>

            <?php
        endif;
        ?>
    </div>
</div>

<script>
    const cartNonce = '<?php echo esc_js($cart_nonce); ?>';
    const ajaxUrl = '<?php echo esc_js(admin_url('admin-ajax.php')); ?>';

    // Format number as "Rs X,XXX"
    function formatCurrency(amount) {
        const numberFormatter = new Intl.NumberFormat('en-IN', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        });
        return 'Rs ' + numberFormatter.format(amount);
    }

    // Directly update the Total element with aggressive persistence
    function updateTotalAmount(amount) {
        const totalElement = document.getElementById('cart-total');
        const formattedAmount = formatCurrency(amount);

        if (!totalElement) {
            console.error('✗ Total element NOT FOUND!');
            return;
        }

        // Disable interactions during update
        totalElement.style.pointerEvents = 'none';

        // Method 1: Remove all children first
        while (totalElement.firstChild) {
            totalElement.removeChild(totalElement.firstChild);
        }

        // Method 2: Set content multiple ways for redundancy
        totalElement.textContent = formattedAmount;
        totalElement.innerText = formattedAmount;
        totalElement.innerHTML = formattedAmount;

        // Store value in data attribute for reference
        totalElement.setAttribute('data-total-value', amount);

        console.log('✓ Total Updated to:', formattedAmount);

        // Re-enable interactions
        setTimeout(() => {
            totalElement.style.pointerEvents = 'auto';
        }, 100);

        // Verify and correct if it changed
        setTimeout(() => {
            if (totalElement.textContent.trim() !== formattedAmount) {
                console.warn('⚠️ Total was modified, recovering...');
                totalElement.textContent = formattedAmount;
                totalElement.innerHTML = formattedAmount;
            }
        }, 150);
    }

    // Calculate and update all cart totals instantly
    function updateAllTotals() {
        let subtotal = 0;
        let totalItems = 0;

        // Calculate subtotal from all items
        document.querySelectorAll('[data-item-price][data-item-quantity]').forEach(item => {
            const price = parseFloat(item.getAttribute('data-item-price'));
            const qty = parseInt(item.getAttribute('data-item-quantity'));
            subtotal += (price * qty);
            totalItems += qty;
        });

        // Get elements
        const itemCountElement = document.getElementById('cart-item-count');

        // Format subtotal and total
        const formattedAmount = formatCurrency(subtotal);

        console.log('📊 Updating cart totals - Amount:', formattedAmount, 'Items:', totalItems);

        // Update Total with multiple delays to ensure it overwrites anything
        updateTotalAmount(subtotal);

        // Double-check after delays
        setTimeout(() => {
            updateTotalAmount(subtotal);
        }, 100);

        setTimeout(() => {
            updateTotalAmount(subtotal);
        }, 250);

        // Update Item Count
        if (itemCountElement) {
            itemCountElement.textContent = totalItems;
            console.log('✓ Item Count Updated:', totalItems);
        }
    }

    function removeItem(cartKey) {
        // Send AJAX request to remove item
        const data = {
            action: 'zarvan_remove_cart_item',
            cart_item_key: cartKey,
            nonce: cartNonce
        };

        console.log('🗑️ Removing item:', cartKey);

        fetch(ajaxUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: new URLSearchParams(data),
            keepalive: true
        })
            .then(response => response.json())
            .then(result => {
                console.log('Remove response:', result);
                if (result.success) {
                    // Remove the item row from DOM with animation
                    const itemRow = document.querySelector('[data-cart-key="' + cartKey + '"]').closest('.grid, .ng-grid');
                    if (itemRow) {
                        itemRow.style.opacity = '0';
                        itemRow.style.transform = 'translateX(-20px)';
                        setTimeout(() => {
                            itemRow.remove();
                            updateAllTotals();
                            // Reload page if cart is now empty
                            if (document.querySelectorAll('[data-cart-key]').length === 0) {
                                location.reload();
                            }
                        }, 300);
                    }
                    console.log('✓ Item removed successfully');
                } else {
                    console.error('❌ Remove failed:', result.data.message);
                }
            })
            .catch(error => {
                console.error('❌ Remove error:', error);
                alert('Error removing item. Please try again.');
            });
    }

    function updateQuantity(button, change) {
        const input = button.parentElement.querySelector('input[type="number"]');
        const cartKey = input.getAttribute('data-cart-key');
        const newQuantity = parseInt(input.value) + change;

        if (newQuantity < 1) return;

        input.value = newQuantity;

        // Update item element data for instant calculation
        const itemElement = document.getElementById('item-total-' + cartKey);
        if (itemElement && itemElement.hasAttribute('data-item-price')) {
            const price = parseFloat(itemElement.getAttribute('data-item-price'));
            const newItemTotal = price * newQuantity;

            // Update quantity data
            itemElement.setAttribute('data-item-quantity', newQuantity);

            // Format and display item total instantly
            itemElement.textContent = formatCurrency(newItemTotal);

            // Update cart totals instantly
            updateAllTotals();
        }

        // Send AJAX request in background to persist (non-blocking)
        const data = {
            action: 'zarvan_update_cart_item',
            cart_item_key: cartKey,
            quantity: newQuantity,
            nonce: cartNonce
        };

        fetch(ajaxUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: new URLSearchParams(data),
            keepalive: true
        })
            .then(response => response.json())
            .then(result => {
                if (result.success && result.data) {
                    console.log('Server sync confirmed');
                }
            })
            .catch(error => {
                console.error('Fetch error:', error);
            });
    }

    // Handle direct input change (when user types in the field)
    document.querySelectorAll('input[data-cart-key]').forEach(input => {
        input.addEventListener('change', function () {
            const cartKey = this.getAttribute('data-cart-key');
            let newQuantity = parseInt(this.value);

            if (newQuantity < 1) {
                this.value = 1;
                newQuantity = 1;
            }

            // Update item element for instant calculation
            const itemElement = document.getElementById('item-total-' + cartKey);
            if (itemElement && itemElement.hasAttribute('data-item-price')) {
                const price = parseFloat(itemElement.getAttribute('data-item-price'));
                const newItemTotal = price * newQuantity;

                // Update quantity data
                itemElement.setAttribute('data-item-quantity', newQuantity);

                // Format and display item total instantly
                itemElement.textContent = formatCurrency(newItemTotal);

                // Update cart totals instantly
                updateAllTotals();
            }

            // Send AJAX request in background
            const data = {
                action: 'zarvan_update_cart_item',
                cart_item_key: cartKey,
                quantity: newQuantity,
                nonce: cartNonce
            };

            fetch(ajaxUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: new URLSearchParams(data),
                keepalive: true
            })
                .then(response => response.json())
                .then(result => {
                    if (result.success && result.data) {
                        console.log('Server sync confirmed');
                    }
                })
                .catch(error => {
                    console.error('Fetch error:', error);
                });
        });
    });
    // Initialize totals on page load
    document.addEventListener('DOMContentLoaded', function () {
        console.log('🔄 Initializing cart totals on page load...');
        updateAllTotals();
    });
</script>

<?php get_footer(); ?>
