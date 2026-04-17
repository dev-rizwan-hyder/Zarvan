<?php
/**
 * Cart Page
 * This is the template that displays all single products by default.
 * This template can be overridden by copying it to yourtheme/woocommerce/cart/cart.php.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 7.9.0
 */

defined('ABSPATH') || exit;

do_action('woocommerce_before_cart'); ?>

<main class="min-h-screen bg-white">
    <div class="max-w-[1440px] mx-auto px-6 lg:px-10 py-12 md:py-20">
        
        <!-- Page Title Section -->
        <div class="mb-16 pb-8 border-b border-gray-200">
            <h1 class="text-5xl md:text-6xl font-[900] tracking-tighter text-black mb-3">
                Shopping Cart
            </h1>
            <p class="text-gray-600 text-lg font-medium">
                Review your items and proceed to checkout
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            
            <!-- Cart Items (Main Content) -->
            <div class="lg:col-span-2">
                <?php
                $cart_items = WC()->cart->get_cart();
                
                if (!empty($cart_items)) {
                    ?>
                    <div class="space-y-0 divide-y divide-gray-200">
                        <!-- Header -->
                        <div class="pb-6 mb-6">
                            <div class="grid grid-cols-12 gap-4 text-xs font-bold uppercase tracking-wider text-gray-600">
                                <div class="col-span-6">Product</div>
                                <div class="col-span-2 text-center">Qty</div>
                                <div class="col-span-2 text-right">Price</div>
                                <div class="col-span-2 text-right">Total</div>
                            </div>
                        </div>

                        <!-- Cart Items -->
                        <?php
                        foreach ($cart_items as $cart_item_key => $cart_item) {
                            $product = $cart_item['data'];
                            $product_name = $product->get_name();
                            $product_price = $product->get_price();
                            $product_image = wp_get_attachment_image_url($product->get_image_id(), 'medium');
                            $quantity = $cart_item['quantity'];
                            $item_total = $quantity * $product_price;
                            $product_url = $product->get_permalink();
                            $product_id = $cart_item['product_id'];
                            ?>
                            <div class="py-6 flex gap-6 group">
                                <!-- Product Image -->
                                <div class="w-24 h-24 md:w-28 md:h-28 bg-gray-100 rounded-sm overflow-hidden flex-shrink-0">
                                    <?php if ($product_image) { ?>
                                        <img src="<?php echo esc_url($product_image); ?>" alt="<?php echo esc_attr($product_name); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                    <?php } else { ?>
                                        <div class="w-full h-full flex items-center justify-center bg-gray-200">
                                            <i class="fa-solid fa-image text-gray-400 text-2xl"></i>
                                        </div>
                                    <?php } ?>
                                </div>

                                <!-- Product Details -->
                                <div class="flex-1 flex flex-col justify-between">
                                    <div>
                                        <a href="<?php echo esc_url($product_url); ?>" class="text-sm md:text-base font-bold text-black hover:text-gray-600 transition-colors mb-2 block uppercase tracking-wider">
                                            <?php echo esc_html($product_name); ?>
                                        </a>
                                        <p class="text-xs text-gray-600 mb-3">
                                            SKU: <span class="font-semibold text-gray-800"><?php echo esc_html($product->get_sku() ?: 'N/A'); ?></span>
                                        </p>
                                    </div>

                                    <!-- Item Actions -->
                                    <div class="flex items-center gap-3">
                                        <!-- Quantity Controls -->
                                        <div class="flex items-center border border-gray-300 rounded-sm gap-2 px-3 py-2 group/qty" data-cart-item-key="<?php echo esc_attr($cart_item_key); ?>" data-product-price="<?php echo esc_attr($product_price); ?>">
                                            <button class="qty-decrease text-gray-600 hover:text-black transition-colors" data-cart-item-key="<?php echo esc_attr($cart_item_key); ?>" data-quantity="<?php echo esc_attr($quantity); ?>">
                                                <i class="fa-solid fa-minus text-xs"></i>
                                            </button>
                                            <span class="qty-display w-6 text-center text-sm font-bold"><?php echo esc_html($quantity); ?></span>
                                            <button class="qty-increase text-gray-600 hover:text-black transition-colors" data-cart-item-key="<?php echo esc_attr($cart_item_key); ?>" data-quantity="<?php echo esc_attr($quantity); ?>">
                                                <i class="fa-solid fa-plus text-xs"></i>
                                            </button>
                                        </div>

                                        <!-- Remove Button -->
                                        <button class="remove-cart-item-btn text-gray-400 hover:text-red-600 transition-colors ml-4" data-cart-item-key="<?php echo esc_attr($cart_item_key); ?>" title="Remove from cart">
                                            <i class="fa-solid fa-trash text-sm"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- Pricing (Right Side) -->
                                <div class="text-right flex flex-col justify-between items-end min-w-max">
                                    <div>
                                        <p class="text-xs text-gray-600 mb-2">Price</p>
                                        <p class="text-sm font-bold text-black"><?php echo wp_kses_post(wc_price($product_price)); ?></p>
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-black item-total"><?php echo wp_kses_post(wc_price($item_total)); ?></p>
                                    </div>
                                </div>
                            </div>
                            <?php
                        }
                        ?>
                    </div>

                    <!-- Coupon Section -->
                    <div class="mt-12 pt-8 border-t border-gray-200">
                        <p class="text-xs uppercase tracking-widest text-gray-600 font-bold mb-4">Have a coupon?</p>
                        <form class="flex gap-3">
                            <input type="text" placeholder="Enter coupon code" class="flex-1 border border-gray-300 px-4 py-3 rounded-sm text-sm focus:outline-none focus:border-black transition-colors">
                            <button type="submit" class="bg-gray-100 hover:bg-gray-200 text-black px-6 py-3 rounded-sm text-sm font-bold uppercase tracking-widest transition-colors">
                                Apply
                            </button>
                        </form>
                    </div>

                    <?php
                } else {
                    // Empty cart message
                    ?>
                    <div class="text-center py-20">
                        <div class="mb-6">
                            <i class="fa-solid fa-bag-shopping text-7xl text-gray-200"></i>
                        </div>
                        <h2 class="text-3xl font-[900] text-black mb-3 lowercase">Your cart is empty</h2>
                        <p class="text-gray-600 mb-10 text-lg">Start shopping to add items to your cart</p>
                        <a href="<?php echo esc_url(home_url('/shop')); ?>" 
                            class="inline-block bg-black text-white px-10 py-4 rounded-sm font-bold tracking-widest uppercase hover:bg-gray-800 transition-all duration-300 transform hover:scale-105">
                            Continue Shopping
                        </a>
                    </div>
                    <?php
                }
                ?>
            </div>

            <!-- Order Summary Sidebar -->
            <div class="lg:col-span-1">
                <div class="sticky top-32 space-y-8">
                    <!-- Summary Card -->
                    <div class="bg-gray-50 border border-gray-200 p-8 rounded-sm">
                        <h2 class="text-xl font-bold text-black mb-8 lowercase tracking-wide">Order Summary</h2>
                        
                        <!-- Cart Items Count -->
                        <div class="flex justify-between items-center py-4 border-b border-gray-200 text-sm">
                            <span class="text-gray-700 font-medium">Items:</span>
                            <span class="font-bold text-black"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
                        </div>

                        <!-- Subtotal -->
                        <div class="flex justify-between items-center py-4 border-b border-gray-200 text-sm">
                            <span class="text-gray-700 font-medium">Subtotal:</span>
                            <span id="cart-page-subtotal" class="font-semibold text-black"><?php echo wp_kses_post(WC()->cart->get_cart_subtotal()); ?></span>
                        </div>

                        <!-- Shipping (if applicable) -->
                        <?php
                        $shipping = WC()->cart->get_shipping_total();
                        if ($shipping > 0) {
                            ?>
                            <div class="flex justify-between items-center py-4 border-b border-gray-200 text-sm">
                                <span class="text-gray-700 font-medium">Shipping:</span>
                                <span class="font-semibold text-black"><?php echo wc_price($shipping); ?></span>
                            </div>
                            <?php
                        }
                        ?>

                        <!-- Tax (if applicable) -->
                        <?php
                        $tax = WC()->cart->get_total_tax();
                        if ($tax > 0) {
                            ?>
                            <div class="flex justify-between items-center py-4 border-b border-gray-200 text-sm">
                                <span class="text-gray-700 font-medium">Tax:</span>
                                <span class="font-semibold text-black"><?php echo wc_price($tax); ?></span>
                            </div>
                            <?php
                        }
                        ?>

                        <!-- Total -->
                        <div class="flex justify-between items-center py-6 mt-4">
                            <span class="text-lg font-bold text-black">Total:</span>
                            <span id="cart-page-total" class="text-2xl font-[900] text-black"><?php echo wp_kses_post(WC()->cart->get_total()); ?></span>
                        </div>

                        <!-- Info Box -->
                        <div class="bg-blue-50 border border-blue-200 rounded-sm p-4 mt-6 text-xs text-blue-900">
                            <i class="fa-solid fa-info-circle text-blue-600 mr-2"></i>
                            <span class="font-medium">Free shipping on orders over <strong><?php echo wc_price(100); ?></strong></span>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col gap-3">
                        <?php if (WC()->cart->get_cart_contents_count() > 0) { ?>
                            <a href="<?php echo esc_url(home_url('/checkout')); ?>" 
                                class="w-full block text-center bg-black text-white px-6 py-4 rounded-sm font-bold tracking-widest uppercase hover:bg-gray-900 transition-all duration-300 transform hover:scale-105 text-sm">
                                <i class="fa-solid fa-lock mr-2"></i> Secure Checkout
                            </a>
                            <a href="<?php echo esc_url(home_url('/shop')); ?>" 
                                class="w-full block text-center bg-white border-2 border-black text-black px-6 py-4 rounded-sm font-bold tracking-widest uppercase hover:bg-gray-50 transition-all duration-300 text-sm">
                                <i class="fa-solid fa-plus mr-2"></i> Continue Shopping
                            </a>
                        <?php } else { ?>
                            <a href="<?php echo esc_url(home_url('/shop')); ?>" 
                                class="w-full block text-center bg-black text-white px-6 py-4 rounded-sm font-bold tracking-widest uppercase hover:bg-gray-900 transition-all duration-300 transform hover:scale-105 text-sm">
                                Start Shopping
                            </a>
                        <?php } ?>
                    </div>

                    <!-- Trust Badges -->
                    <div class="bg-gray-100 rounded-sm p-6 text-center space-y-4">
                        <div class="flex items-center justify-center gap-2 text-sm font-semibold text-gray-700">
                            <i class="fa-solid fa-shield text-green-600"></i>
                            Secure Payment
                        </div>
                        <div class="flex items-center justify-center gap-2 text-sm font-semibold text-gray-700">
                            <i class="fa-solid fa-truck text-blue-600"></i>
                            Fast Delivery
                        </div>
                        <div class="flex items-center justify-center gap-2 text-sm font-semibold text-gray-700">
                            <i class="fa-solid fa-redo text-purple-600"></i>
                            Easy Returns
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle quantity increase button
    document.querySelectorAll('.qty-increase').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const cartItemKey = this.dataset.cartItemKey;
            let currentQty = parseInt(this.dataset.quantity);
            const displayEl = this.closest('.flex').querySelector('.qty-display');
            
            let newQty = currentQty + 1;
            
            fetch('<?php echo esc_url(admin_url('admin-ajax.php')); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'action=update_cart_item&cart_item_key=' + encodeURIComponent(cartItemKey) + '&quantity=' + newQty + '&security=<?php echo esc_attr(wp_create_nonce('zarvan_nonce')); ?>'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            });
        });
    });

    // Handle quantity decrease button
    document.querySelectorAll('.qty-decrease').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const cartItemKey = this.dataset.cartItemKey;
            let currentQty = parseInt(this.dataset.quantity);
            
            if (currentQty > 1) {
                let newQty = currentQty - 1;
                
                fetch('<?php echo esc_url(admin_url('admin-ajax.php')); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'action=update_cart_item&cart_item_key=' + encodeURIComponent(cartItemKey) + '&quantity=' + newQty + '&security=<?php echo esc_attr(wp_create_nonce('zarvan_nonce')); ?>'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    }
                });
            }
        });
    });

    // Handle remove button clicks
    document.querySelectorAll('.remove-cart-item-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const cartItemKey = this.dataset.cartItemKey;
            
            if (confirm('Are you sure you want to remove this item from your cart?')) {
                fetch('<?php echo esc_url(admin_url('admin-ajax.php')); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'action=remove_cart_item&cart_item_key=' + encodeURIComponent(cartItemKey) + '&security=<?php echo esc_attr(wp_create_nonce('zarvan_nonce')); ?>'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Error removing item from cart');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while removing the item');
                });
            }
        });
    });
});
</script>

<?php do_action('woocommerce_after_cart'); ?>
