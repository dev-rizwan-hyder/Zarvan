<?php
/**
 * Cart Sidebar
 * Displays a sliding sidebar with cart items
 * 
 * @package Zarvan
 */
?>

<div id="cart-sidebar" class="fixed top-0 right-0 h-full w-full md:w-96 bg-white shadow-2xl transform translate-x-full transition-transform duration-300 z-50 flex flex-col overflow-hidden">
    
    <!-- Sidebar Header -->
    <div class="sticky top-0 bg-black text-white px-6 py-5 flex justify-between items-center border-b border-gray-900">
        <h2 class="text-xl font-bold tracking-wider uppercase">Shopping Cart</h2>
        <button id="close-cart-sidebar" class="text-white hover:text-gray-300 transition-colors focus:outline-none">
            <i class="fa-solid fa-xmark text-2xl"></i>
        </button>
    </div>

    <!-- Cart Items Container -->
    <div id="cart-sidebar-content" class="flex-1 overflow-y-auto px-6 py-6 flex flex-col">
        <?php
        // Get the current cart instance
        $cart_items = WC()->cart->get_cart();

        if (!empty($cart_items)) {
            foreach ($cart_items as $cart_item_key => $cart_item) {
                $product = $cart_item['data'];
                $product_id = $cart_item['product_id'];
                $product_name = $product->get_name();
                $product_price = $product->get_price();
                $product_image = wp_get_attachment_image_url($product->get_image_id(), 'thumbnail');
                $quantity = $cart_item['quantity'];
                $item_total = $quantity * $product_price;
                $product_url = $product->get_permalink();
                ?>

                <div class="mb-6 pb-6 border-b border-gray-200 cart-sidebar-item" data-cart-item-key="<?php echo esc_attr($cart_item_key); ?>">
                    <div class="flex gap-4">
                        <!-- Product Image -->
                        <div class="w-20 h-20 bg-gray-100 rounded-sm overflow-hidden flex-shrink-0">
                            <?php if ($product_image) { ?>
                                <img src="<?php echo esc_url($product_image); ?>" alt="<?php echo esc_attr($product_name); ?>" class="w-full h-full object-cover">
                            <?php } else { ?>
                                <div class="w-full h-full flex items-center justify-center bg-gray-200">
                                    <i class="fa-solid fa-image text-gray-400"></i>
                                </div>
                            <?php } ?>
                        </div>

                        <!-- Product Details -->
                        <div class="flex-1">
                            <a href="<?php echo esc_url($product_url); ?>" class="font-bold text-xs text-black hover:text-gray-600 transition-colors block mb-2 uppercase tracking-wider line-clamp-2">
                                <?php echo esc_html($product_name); ?>
                            </a>
                            <p class="text-xs text-gray-600 mb-3 font-semibold">
                                <?php echo wp_kses_post(wc_price($product_price)); ?>
                            </p>

                            <!-- Quantity Controls -->
                            <div class="flex items-center gap-3" data-product-price="<?php echo esc_attr($product_price); ?>">
                                <button class="qty-decrease border border-gray-300 w-6 h-6 flex items-center justify-center hover:bg-gray-100 transition-colors rounded-sm text-xs" data-cart-item-key="<?php echo esc_attr($cart_item_key); ?>">
                                    <i class="fa-solid fa-minus text-[10px]"></i>
                                </button>
                                <span class="qty-display w-5 text-center font-bold text-sm"><?php echo esc_html($quantity); ?></span>
                                <button class="qty-increase border border-gray-300 w-6 h-6 flex items-center justify-center hover:bg-gray-100 transition-colors rounded-sm text-xs" data-cart-item-key="<?php echo esc_attr($cart_item_key); ?>">
                                    <i class="fa-solid fa-plus text-[10px]"></i>
                                </button>
                                <button class="remove-item text-gray-400 hover:text-red-600 transition-colors ml-auto text-xs" data-cart-item-key="<?php echo esc_attr($cart_item_key); ?>">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                            <p class="text-xs font-bold text-black mt-2 item-total">
                                <?php echo wp_kses_post(wc_price($item_total)); ?>
                            </p>
                        </div>
                    </div>
                </div>

                <?php
            }
        } else {
            ?>
            <div class="h-full flex flex-col items-center justify-center text-center">
                <i class="fa-solid fa-bag-shopping text-5xl text-gray-300 mb-4"></i>
                <p class="text-gray-600 font-semibold text-sm">Your cart is empty</p>
                <p class="text-xs text-gray-500 mt-2">Add items to get started!</p>
            </div>
            <?php
        }
        ?>
    </div>

    <!-- Sidebar Footer (Cart Totals & Buttons) -->
    <div class="sticky bottom-0 bg-gray-50 border-t border-gray-200 p-6">
        
        <!-- Cart Summary -->
        <div class="mb-6 space-y-3 text-xs">
            <div class="flex justify-between font-medium text-gray-700">
                <span>Subtotal:</span>
                <span id="cart-sidebar-subtotal" class="font-bold"><?php echo wp_kses_post(WC()->cart->get_cart_subtotal()); ?></span>
            </div>
            <div class="flex justify-between font-bold text-black text-sm pt-3 border-t border-gray-200">
                <span>Total:</span>
                <span id="cart-sidebar-total" class="text-lg"><?php echo wp_kses_post(WC()->cart->get_total()); ?></span>
            </div>
        </div>

        <!-- Action Buttons -->
        <?php if (WC()->cart->get_cart_contents_count() > 0) { ?>
            <a href="<?php echo esc_url(home_url('/checkout')); ?>" 
                class="w-full block text-center bg-black text-white px-4 py-3 rounded-sm font-bold tracking-wider uppercase hover:bg-gray-900 transition-colors mb-3 text-xs">
                Checkout
            </a>
            <a href="<?php echo esc_url(home_url('/cart')); ?>" 
                class="w-full block text-center bg-gray-200 text-black px-4 py-3 rounded-sm font-bold tracking-wider uppercase hover:bg-gray-300 transition-colors mb-2 text-xs">
                View Cart
            </a>
            <button id="continue-shopping-btn" 
                class="w-full text-center text-gray-600 hover:text-black transition-colors text-xs font-semibold">
                Continue Shopping
            </button>
        <?php } else { ?>
            <a href="<?php echo esc_url(home_url('/shop')); ?>" 
                class="w-full block text-center bg-black text-white px-4 py-3 rounded-sm font-bold tracking-wider uppercase hover:bg-gray-900 transition-colors text-xs">
                Start Shopping
            </a>
        <?php } ?>
    </div>
</div>

<!-- Cart Sidebar Overlay -->
<div id="cart-sidebar-overlay" class="fixed inset-0 bg-black/60 hidden z-40 backdrop-blur-sm" onclick="document.getElementById('close-cart-sidebar').click();"></div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Open cart sidebar button
    const cartToggleBtn = document.querySelector('[data-toggle-cart]');
    if (cartToggleBtn) {
        cartToggleBtn.addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('cart-sidebar').classList.remove('translate-x-full');
            document.getElementById('cart-sidebar-overlay').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        });
    }

    // Close cart sidebar button
    const closeBtn = document.getElementById('close-cart-sidebar');
    if (closeBtn) {
        closeBtn.addEventListener('click', function() {
            document.getElementById('cart-sidebar').classList.add('translate-x-full');
            document.getElementById('cart-sidebar-overlay').classList.add('hidden');
            document.body.style.overflow = 'auto';
        });
    }

    // Continue shopping button
    const continueShopping = document.getElementById('continue-shopping-btn');
    if (continueShopping) {
        continueShopping.addEventListener('click', function() {
            document.getElementById('close-cart-sidebar').click();
        });
    }

    // Quantity increase/decrease
    document.querySelectorAll('.qty-increase').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const cartItemKey = this.dataset.cartItemKey;
            const currentQtyEl = this.parentElement.querySelector('.qty-display');
            if (currentQtyEl) {
                const currentQty = parseInt(currentQtyEl.textContent) || 0;
                updateCartItem(cartItemKey, currentQty + 1);
            }
        });
    });

    document.querySelectorAll('.qty-decrease').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const cartItemKey = this.dataset.cartItemKey;
            const currentQtyEl = this.parentElement.querySelector('.qty-display');
            if (currentQtyEl) {
                const currentQty = parseInt(currentQtyEl.textContent) || 1;
                if (currentQty > 1) {
                    updateCartItem(cartItemKey, currentQty - 1);
                }
            }
        });
    });

    // Remove item
    document.querySelectorAll('.remove-item').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const cartItemKey = this.dataset.cartItemKey;
            removeCartItem(cartItemKey);
        });
    });

    // Update cart item via AJAX (Optimistic Update)
    function updateCartItem(cartItemKey, newQty) {
        if (!cartItemKey || newQty < 1 || typeof zarvanAjax === 'undefined') return;

        const cartItem = document.querySelector(`[data-cart-item-key="${cartItemKey}"]`);
        if (!cartItem) return;

        // Store old values in case we need to revert
        const qtyDisplay = cartItem.querySelector('.qty-display');
        const itemTotalEl = cartItem.querySelector('.item-total');
        const qtyControlsDiv = cartItem.querySelector('[data-product-price]');
        const productPrice = qtyControlsDiv ? parseFloat(qtyControlsDiv.dataset.productPrice) : 0;
        const cartCountBadge = document.getElementById('cart-count-badge');
        const sidebarSubtotal = document.getElementById('cart-sidebar-subtotal');
        const sidebarTotal = document.getElementById('cart-sidebar-total');

        if (!qtyDisplay || !itemTotalEl) return;

        const oldQty = parseInt(qtyDisplay.textContent);
        const oldItemTotal = itemTotalEl.innerHTML;
        const oldCartCount = cartCountBadge ? cartCountBadge.textContent : '';
        const oldSubtotal = sidebarSubtotal ? sidebarSubtotal.innerHTML : '';
        const oldTotal = sidebarTotal ? sidebarTotal.innerHTML : '';

        // Immediately update UI (Optimistic Update)
        qtyDisplay.textContent = newQty;
        
        // Don't update item total yet - let server provide the correctly formatted price
        // This avoids currency issues and ensures accuracy

        // Send AJAX in background
        fetch(zarvanAjax.ajaxurl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action=zarvan_update_cart_item&cart_item_key=' + encodeURIComponent(cartItemKey) + '&quantity=' + newQty + '&nonce=' + zarvanAjax.nonce
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update with confirmed values from server
                if (data.data.item_total) {
                    itemTotalEl.innerHTML = data.data.item_total;
                }
                if (cartCountBadge && data.data.cart_count) {
                    cartCountBadge.textContent = data.data.cart_count;
                }
                if (sidebarSubtotal && data.data.cart_subtotal) {
                    sidebarSubtotal.innerHTML = data.data.cart_subtotal;
                }
                if (sidebarTotal && data.data.cart_total) {
                    sidebarTotal.innerHTML = data.data.cart_total;
                }
            } else {
                // Revert on error
                qtyDisplay.textContent = oldQty;
                itemTotalEl.innerHTML = oldItemTotal;
                if (cartCountBadge) cartCountBadge.textContent = oldCartCount;
                if (sidebarSubtotal) sidebarSubtotal.innerHTML = oldSubtotal;
                if (sidebarTotal) sidebarTotal.innerHTML = oldTotal;
            }
        })
        .catch(error => {
            console.error('Error updating cart:', error);
            // Revert on error
            qtyDisplay.textContent = oldQty;
            itemTotalEl.innerHTML = oldItemTotal;
            if (cartCountBadge) cartCountBadge.textContent = oldCartCount;
            if (sidebarSubtotal) sidebarSubtotal.innerHTML = oldSubtotal;
            if (sidebarTotal) sidebarTotal.innerHTML = oldTotal;
        });
    }

    // Remove cart item via AJAX
    function removeCartItem(cartItemKey) {
        fetch(zarvanAjax.ajaxurl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action=zarvan_remove_cart_item&cart_item_key=' + encodeURIComponent(cartItemKey) + '&nonce=' + zarvanAjax.nonce
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Remove item from sidebar
                const cartItem = document.querySelector(`[data-cart-item-key="${cartItemKey}"]`);
                if (cartItem) {
                    cartItem.style.opacity = '0.5';
                    cartItem.style.pointerEvents = 'none';
                    setTimeout(() => {
                        cartItem.remove();
                    }, 300);
                }
                
                // Update header cart count
                const cartCountBadge = document.getElementById('cart-count-badge');
                if (cartCountBadge) {
                    cartCountBadge.textContent = data.data.cart_count;
                }
                
                // Update sidebar totals
                const sidebarSubtotal = document.getElementById('cart-sidebar-subtotal');
                const sidebarTotal = document.getElementById('cart-sidebar-total');
                if (sidebarSubtotal) {
                    sidebarSubtotal.innerHTML = data.data.cart_subtotal;
                }
                if (sidebarTotal) {
                    sidebarTotal.innerHTML = data.data.cart_total;
                }
                
                // If cart is now empty, reload to show empty state
                if (data.data.is_empty) {
                    setTimeout(() => {
                        location.reload();
                    }, 500);
                }
            }
        });
    }
});
</script>
