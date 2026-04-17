/**
 * Cart Page AJAX Handler
 * Updates cart without page reload
 */

document.addEventListener('DOMContentLoaded', function() {
    // Handle quantity buttons on cart page (NEW - for button-based controls)
    document.querySelectorAll('.qty-decrease').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const qtyContainer = this.closest('[data-cart-item-key]');
            if (qtyContainer) {
                const cartItemKey = qtyContainer.dataset.cartItemKey;
                const qtyDisplay = qtyContainer.querySelector('.qty-display');
                if (qtyDisplay) {
                    const currentQty = parseInt(qtyDisplay.innerHTML) || 1;
                    if (currentQty > 1) {
                        updateCartItemQuantity(cartItemKey, currentQty - 1, qtyContainer);
                    }
                }
            }
        });
    });

    document.querySelectorAll('.qty-increase').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const qtyContainer = this.closest('[data-cart-item-key]');
            if (qtyContainer) {
                const cartItemKey = qtyContainer.dataset.cartItemKey;
                const qtyDisplay = qtyContainer.querySelector('.qty-display');
                if (qtyDisplay) {
                    const currentQty = parseInt(qtyDisplay.innerHTML) || 0;
                    updateCartItemQuantity(cartItemKey, currentQty + 1, qtyContainer);
                }
            }
        });
    });

    // Handle quantity input changes on cart page
    const quantityInputs = document.querySelectorAll('input[name="cart[*][qty]"], input[name*="[qty]"]');
    
    quantityInputs.forEach(input => {
        // Store original quantity
        input.dataset.originalQty = input.value;
        
        input.addEventListener('change', function() {
            updateCartItem(this);
        });
    });

    // Handle remove buttons on cart page
    const removeButtons = document.querySelectorAll('a.remove, a.product-remove, .product-remove a, .remove-cart-item-btn');
    
    removeButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Get cart item key from data attribute or href
            let cartItemKey = this.dataset.cartItemKey || 
                            this.getAttribute('data-product_id') || 
                            this.getAttribute('href')?.split('remove=')[1] ||
                            this.getAttribute('href')?.split('cart_item_key=')[1];
            
            if (cartItemKey) {
                removeCartItem(cartItemKey);
            }
        });
    });

    // Update cart item quantity via AJAX (Optimistic Update for buttons)
    function updateCartItemQuantity(cartItemKey, newQty, qtyContainer) {
        if (!cartItemKey || newQty < 1 || typeof zarvanAjax === 'undefined') return;

        const qtyDisplay = qtyContainer.querySelector('.qty-display');
        const productPrice = parseFloat(qtyContainer.dataset.productPrice) || 0;
        const cartItem = qtyContainer.closest('div.py-6') || qtyContainer.closest('.cart-item-row');
        const itemTotalEl = cartItem?.querySelector('.item-total, [data-title="Total"], .product-subtotal');
        
        if (!qtyDisplay) {
            console.error('qty-display not found for cart item key:', cartItemKey);
            return;
        }

        const oldQty = parseInt(qtyDisplay.innerHTML);
        const oldItemTotal = itemTotalEl ? itemTotalEl.innerHTML : '';

        // Immediately update quantity display (Optimistic Update) - using innerHTML for better consistency
        qtyDisplay.innerHTML = newQty;
        console.log('Updated qty display to:', newQty, 'for key:', cartItemKey);
        
        // Immediately calculate and update item total (no wait for server)
        if (itemTotalEl && productPrice > 0) {
            const newItemTotal = (newQty * productPrice).toFixed(2);
            // Format with currency symbol (will be replaced with server response for exact formatting)
            itemTotalEl.innerHTML = '$' + newItemTotal;
            console.log('Updated item total to: $' + newItemTotal);
        }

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
                // Update item total with confirmed values from server (exact formatting)
                if (itemTotalEl && data.data.item_total) {
                    itemTotalEl.innerHTML = data.data.item_total;
                }
                
                // Update cart totals
                updateCartTotals(data.data);
                
                // Update header cart count
                updateHeaderCartCount(data.data.cart_count);
                
                // Refresh sidebar to keep it in sync
                refreshCartSidebar();
            } else {
                // Revert on error
                qtyDisplay.textContent = oldQty;
                if (itemTotalEl) itemTotalEl.innerHTML = oldItemTotal;
            }
        })
        .catch(error => {
            console.error('Error updating cart:', error);
            // Revert on error
            qtyDisplay.textContent = oldQty;
            if (itemTotalEl) itemTotalEl.innerHTML = oldItemTotal;
        });
    }

    function updateCartItem(input) {
        const cartRow = input.closest('[data-product_id], tr.cart-item, .cart-item');
        if (!cartRow) return;
        
        const quantity = parseInt(input.value) || 0;
        const productId = cartRow.dataset.productId || 
                         cartRow.querySelector('a[href*="product"]')?.getAttribute('href')?.split('/')[5];
        
        if (quantity < 1) {
            input.value = input.dataset.originalQty;
            return;
        }

        // Store original values for reverting on error
        const originalQty = parseInt(input.dataset.originalQty) || 0;
        const rowTotal = cartRow.querySelector('.product-subtotal, [data-title="Total"]');
        const oldRowTotal = rowTotal ? rowTotal.innerHTML : '';
        const oldSubtotal = document.querySelector('.cart-subtotal .woocommerce-Price-amount')?.innerHTML || '';
        const oldTotal = document.querySelector('.order-total .woocommerce-Price-amount')?.innerHTML || '';
        const oldCartCount = document.getElementById('cart-count-badge')?.textContent || '';

        // Get the cart item key - try multiple methods
        let cartItemKey = null;
        const woocommerceForm = input.closest('form');
        
        if (woocommerceForm) {
            const allInputs = woocommerceForm.querySelectorAll('input');
            allInputs.forEach(inp => {
                if (inp.name && inp.name.includes('cart[') && inp.name.includes('][qty]')) {
                    const match = inp.name.match(/cart\[(.*?)\]\[qty\]/);
                    if (match && inp === input) {
                        cartItemKey = match[1];
                    }
                }
            });
        }

        if (!cartItemKey) {
            // Fallback: just use product ID
            cartItemKey = productId;
        }

        if (cartItemKey && typeof zarvanAjax !== 'undefined') {
            // Optimistic update: update immediately
            input.dataset.originalQty = quantity;

            // Send AJAX in background
            fetch(zarvanAjax.ajaxurl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'action=zarvan_update_cart_item&cart_item_key=' + encodeURIComponent(cartItemKey) + '&quantity=' + quantity + '&nonce=' + zarvanAjax.nonce
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update row total with confirmed data from server
                    if (rowTotal && data.data.item_total) {
                        rowTotal.innerHTML = data.data.item_total;
                    }
                    
                    // Update cart totals
                    updateCartTotals(data.data);
                    
                    // Update header cart count
                    updateHeaderCartCount(data.data.cart_count);
                } else {
                    // Revert on error
                    input.value = originalQty;
                    input.dataset.originalQty = originalQty;
                    if (rowTotal) rowTotal.innerHTML = oldRowTotal;
                    const subtotalEl = document.querySelector('.cart-subtotal .woocommerce-Price-amount');
                    if (subtotalEl) subtotalEl.innerHTML = oldSubtotal;
                    const totalEl = document.querySelector('.order-total .woocommerce-Price-amount');
                    if (totalEl) totalEl.innerHTML = oldTotal;
                    const cartBadge = document.getElementById('cart-count-badge');
                    if (cartBadge) cartBadge.textContent = oldCartCount;
                }
            })
            .catch(error => {
                console.error('Error updating cart:', error);
                // Revert on error
                input.value = originalQty;
                input.dataset.originalQty = originalQty;
                if (rowTotal) rowTotal.innerHTML = oldRowTotal;
                const subtotalEl = document.querySelector('.cart-subtotal .woocommerce-Price-amount');
                if (subtotalEl) subtotalEl.innerHTML = oldSubtotal;
                const totalEl = document.querySelector('.order-total .woocommerce-Price-amount');
                if (totalEl) totalEl.innerHTML = oldTotal;
                const cartBadge = document.getElementById('cart-count-badge');
                if (cartBadge) cartBadge.textContent = oldCartCount;
            });
        }
    }

    function removeCartItem(cartItemKey) {
        if (typeof zarvanAjax === 'undefined') return;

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
                // Find and remove the cart row
                const cartRow = document.querySelector('[data-product_id], tr.cart-item, .cart-item');
                if (cartRow) {
                    cartRow.style.opacity = '0.5';
                    cartRow.style.pointerEvents = 'none';
                    setTimeout(() => {
                        cartRow.remove();
                    }, 300);
                }
                
                // Update cart totals
                updateCartTotals(data.data);
                
                // Update header cart count
                updateHeaderCartCount(data.data.cart_count);
                
                // Refresh sidebar to keep it in sync
                refreshCartSidebar();
                
                // If cart is empty, reload to show empty state
                if (data.data.is_empty) {
                    setTimeout(() => {
                        location.reload();
                    }, 500);
                }
            }
        })
        .catch(error => {
            console.error('Error removing from cart:', error);
        });
    }

    function updateCartTotals(data) {
        // Update cart page totals
        const subtotalEl = document.getElementById('cart-page-subtotal') || 
                          document.querySelector('.cart-subtotal, [data-title="Subtotal"]');
        const totalEl = document.getElementById('cart-page-total') || 
                       document.querySelector('.order-total, [data-title="Total"]');
        
        if (subtotalEl && data.cart_subtotal) {
            subtotalEl.innerHTML = data.cart_subtotal;
        }
        if (totalEl && data.cart_total) {
            totalEl.innerHTML = data.cart_total;
        }
    }

    function updateHeaderCartCount(count) {
        const cartCountBadge = document.getElementById('cart-count-badge');
        if (cartCountBadge) {
            cartCountBadge.textContent = count;
        }
    }

    // Refresh cart sidebar to keep it in sync with cart page updates
    function refreshCartSidebar() {
        if (typeof zarvanAjax === 'undefined') return;

        fetch(zarvanAjax.ajaxurl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action=zarvan_refresh_cart_items&nonce=' + zarvanAjax.nonce
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update cart items container in sidebar
                const itemsContainer = document.getElementById('cart-sidebar-content');
                if (itemsContainer && data.data.items_html) {
                    itemsContainer.innerHTML = data.data.items_html;
                    console.log('Cart sidebar updated from cart page');
                    
                    // Reattach event listeners to new items
                    attachCartSidebarListeners();
                }
                
                // Update sidebar totals
                const subtotal = document.getElementById('cart-sidebar-subtotal');
                if (subtotal && data.data.subtotal) {
                    subtotal.innerHTML = data.data.subtotal;
                }
                
                const total = document.getElementById('cart-sidebar-total');
                if (total && data.data.total) {
                    total.innerHTML = data.data.total;
                }
            }
        })
        .catch(error => console.error('Error refreshing cart sidebar:', error));
    }

    // Reattach event listeners to cart sidebar buttons
    function attachCartSidebarListeners() {
        // Quantity increase/decrease
        document.querySelectorAll('#cart-sidebar .qty-increase').forEach(btn => {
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

        document.querySelectorAll('#cart-sidebar .qty-decrease').forEach(btn => {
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

        // Remove button
        document.querySelectorAll('#cart-sidebar .remove-item').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const cartItemKey = this.dataset.cartItemKey;
                removeCartItemFromSidebar(cartItemKey);
            });
        });
    }

    // Update cart item via sidebar buttons
    function updateCartItem(cartItemKey, newQty) {
        if (!cartItemKey || newQty < 1 || typeof zarvanAjax === 'undefined') return;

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
                // Refresh sidebar display
                refreshCartSidebar();
            }
        })
        .catch(error => console.error('Error updating cart:', error));
    }

    // Remove cart item via sidebar buttons (note: different from the removeCartItem in main function)
    function removeCartItemFromSidebar(cartItemKey) {
        if (!cartItemKey || typeof zarvanAjax === 'undefined') return;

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
                // Refresh sidebar display
                refreshCartSidebar();
            }
        })
        .catch(error => console.error('Error removing from cart:', error));
    }
});
