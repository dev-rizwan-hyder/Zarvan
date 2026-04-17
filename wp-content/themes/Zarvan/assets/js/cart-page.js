/**
 * Cart Page - Quantity Updates
 * Handles instant quantity updates on the cart page
 */

document.addEventListener('DOMContentLoaded', function() {
    console.log('Cart page script loaded');

    // Find all decrease buttons
    const decreaseButtons = document.querySelectorAll('button.qty-decrease');
    console.log('Found decrease buttons:', decreaseButtons.length);

    decreaseButtons.forEach((btn, index) => {
        console.log('Attaching listener to decrease button', index);
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            handleQuantityChange(this, 'decrease');
        });
    });

    // Find all increase buttons
    const increaseButtons = document.querySelectorAll('button.qty-increase');
    console.log('Found increase buttons:', increaseButtons.length);

    increaseButtons.forEach((btn, index) => {
        console.log('Attaching listener to increase button', index);
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            handleQuantityChange(this, 'increase');
        });
    });

    function handleQuantityChange(button, action) {
        console.log('Quantity change triggered:', action);

        // Find the parent row
        const row = button.closest('div.py-6');
        if (!row) {
            console.error('Could not find row');
            return;
        }

        // Find qty display in this row
        const qtyDisplay = row.querySelector('.qty-display');
        if (!qtyDisplay) {
            console.error('Could not find qty-display');
            return;
        }

        console.log('Current qty display HTML:', qtyDisplay.innerHTML);
        let currentQty = parseInt(qtyDisplay.innerHTML);
        console.log('Parsed current qty:', currentQty);

        if (isNaN(currentQty)) currentQty = 1;

        // Calculate new quantity
        let newQty = currentQty;
        if (action === 'increase') {
            newQty = currentQty + 1;
        } else if (action === 'decrease' && currentQty > 1) {
            newQty = currentQty - 1;
        } else if (action === 'decrease') {
            return; // Don't go below 1
        }

        console.log('New qty:', newQty);

        // Update display immediately
        qtyDisplay.innerHTML = newQty;

        // Find the price display
        const itemTotalEl = row.querySelector('.item-total');
        if (itemTotalEl) {
            console.log('Found item-total element');
            // Try to find the price per unit
            const qtyContainer = row.querySelector('[data-product-price]');
            if (qtyContainer) {
                const unitPrice = parseFloat(qtyContainer.dataset.productPrice);
                if (unitPrice > 0) {
                    const newTotal = (newQty * unitPrice);
                    itemTotalEl.innerHTML = 'Rs' + newTotal;
                    console.log('Updated price to Rs' + newTotal);
                }
            }
        }

        // Get cart item key
        const cartItemKeyEl = row.querySelector('[data-cart-item-key]');
        if (!cartItemKeyEl) {
            console.error('Could not find cart item key');
            return;
        }

        const cartItemKey = cartItemKeyEl.dataset.cartItemKey;
        console.log('Cart item key:', cartItemKey);

        // Send AJAX update in background
        if (typeof zarvanAjax !== 'undefined') {
            fetch(zarvanAjax.ajaxurl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'action=zarvan_update_cart_item&cart_item_key=' + encodeURIComponent(cartItemKey) + '&quantity=' + newQty + '&nonce=' + zarvanAjax.nonce
            })
            .then(response => response.json())
            .then(data => {
                console.log('AJAX response:', data);
                if (data.success) {
                    // Update totals
                    const subtotalEl = document.getElementById('cart-page-subtotal');
                    if (subtotalEl && data.data.cart_subtotal) {
                        subtotalEl.innerHTML = data.data.cart_subtotal;
                    }

                    const totalEl = document.getElementById('cart-page-total');
                    if (totalEl && data.data.cart_total) {
                        totalEl.innerHTML = data.data.cart_total;
                    }

                    // Update header
                    const badge = document.getElementById('cart-count-badge');
                    if (badge && data.data.cart_count) {
                        badge.textContent = data.data.cart_count;
                    }

                    // Refresh sidebar
                    if (typeof refreshCartSidebar !== 'undefined') {
                        refreshCartSidebar();
                    }
                }
            })
            .catch(error => console.error('Error:', error));
        }
    }
});
