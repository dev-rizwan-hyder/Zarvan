<?php
/**
 * Template Name: Checkout
 * Guest checkout - No login or account required
 */
get_header();
?>

<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-12 px-4 md:px-6 lg:px-8">
    <div class="max-w-8xl mx-auto">
        <!-- Enhanced Header with Progress -->
        <div class="mb-12 text-center">
            <div class="inline-flex items-center gap-3 bg-white px-6 py-2 rounded-full shadow-sm mb-6">
                <i class="fas fa-shopping-bag text-[#C04D1B]"></i>
                <span class="text-sm font-semibold text-gray-600">Secure Checkout</span>
            </div>
            <h1 class="text-5xl md:text-6xl font-bold text-gray-900 mb-3">Complete Your Order</h1>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">Secure payment • Fast delivery • No account required • 100% satisfaction guaranteed</p>
        </div>

        <!-- Progress Steps -->
        <div class="mb-12">
            <div class="flex items-center justify-center gap-4 md:gap-8">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[#C04D1B] text-white flex items-center justify-center font-bold">
                        <i class="fas fa-check"></i>
                    </div>
                    <span class="text-sm font-semibold text-gray-900 hidden sm:inline">Cart</span>
                </div>
                
                <div class="h-1 w-8 md:w-16 bg-[#C04D1B]"></div>
                
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[#C04D1B] text-white flex items-center justify-center font-bold">2</div>
                    <span class="text-sm font-semibold text-gray-900 hidden sm:inline">Checkout</span>
                </div>
                
                <div class="h-1 w-8 md:w-16 bg-gray-300"></div>
                
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-gray-300 text-gray-600 flex items-center justify-center font-bold">3</div>
                    <span class="text-sm font-semibold text-gray-600 hidden sm:inline">Confirmation</span>
                </div>
            </div>
        </div>

        <?php
        // Check if cart is empty
        if (WC()->cart->is_empty()) {
            ?>
            <div class="bg-white rounded-2xl shadow-lg p-12 text-center max-w-2xl mx-auto">
                <i class="fas fa-inbox text-6xl text-gray-300 mb-6"></i>
                <p class="text-gray-600 text-lg mb-8">Your cart is empty. Please add products before checking out.</p>
                <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class="inline-block bg-gradient-to-r from-[#C04D1B] to-orange-600 text-white px-8 py-4 rounded-xl hover:shadow-lg transition-all font-bold text-lg">
                    <i class="fas fa-shopping-bag mr-2"></i>Continue Shopping
                </a>
            </div>
            <?php
            get_footer();
            return;
        }
        ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Checkout Form -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                    <form id="zarvan-checkout-form" method="POST" class="space-y-0">
                        <?php wp_nonce_field('custom_checkout_nonce', 'custom_checkout_nonce_field'); ?>

                        <!-- Personal Information Section -->
                        <div class="border-b border-gray-200 p-8 hover:bg-gray-50 transition-colors">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-[#C04D1B] to-orange-600 text-white flex items-center justify-center">
                                    <i class="fas fa-user"></i>
                                </div>
                                <h2 class="text-2xl font-bold text-gray-900">Personal Information</h2>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="first_name" class="block text-sm font-bold text-gray-700 mb-2">First Name <span class="text-red-500">*</span></label>
                                    <input 
                                        type="text" 
                                        id="first_name" 
                                        name="first_name" 
                                        required 
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#C04D1B] focus:border-transparent transition-all bg-gray-50 hover:bg-white"
                                        placeholder="John"
                                    >
                                </div>

                                <div>
                                    <label for="last_name" class="block text-sm font-bold text-gray-700 mb-2">Last Name <span class="text-red-500">*</span></label>
                                    <input 
                                        type="text" 
                                        id="last_name" 
                                        name="last_name" 
                                        required 
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#C04D1B] focus:border-transparent transition-all bg-gray-50 hover:bg-white"
                                        placeholder="Doe"
                                    >
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                                <div>
                                    <label for="email" class="block text-sm font-bold text-gray-700 mb-2">Email Address <span class="text-red-500">*</span></label>
                                    <input 
                                        type="email" 
                                        id="email" 
                                        name="email" 
                                        required 
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#C04D1B] focus:border-transparent transition-all bg-gray-50 hover:bg-white"
                                        placeholder="john@example.com"
                                    >
                                </div>

                                <div>
                                    <label for="phone" class="block text-sm font-bold text-gray-700 mb-2">Phone Number <span class="text-red-500">*</span></label>
                                    <input 
                                        type="tel" 
                                        id="phone" 
                                        name="phone" 
                                        required 
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#C04D1B] focus:border-transparent transition-all bg-gray-50 hover:bg-white"
                                        placeholder="+91 9876543210"
                                    >
                                </div>
                            </div>
                        </div>

                        <!-- Delivery Address Section -->
                        <div class="border-b border-gray-200 p-8 hover:bg-gray-50 transition-colors">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-green-500 to-emerald-600 text-white flex items-center justify-center">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <h2 class="text-2xl font-bold text-gray-900">Delivery Address</h2>
                            </div>

                            <div>
                                <label for="address" class="block text-sm font-bold text-gray-700 mb-2">Street Address <span class="text-red-500">*</span></label>
                                <input 
                                    type="text" 
                                    id="address" 
                                    name="address" 
                                    required 
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#C04D1B] focus:border-transparent transition-all bg-gray-50 hover:bg-white"
                                    placeholder="123 Main Street"
                                >
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                                <div>
                                    <label for="city" class="block text-sm font-bold text-gray-700 mb-2">City <span class="text-red-500">*</span></label>
                                    <input 
                                        type="text" 
                                        id="city" 
                                        name="city" 
                                        required 
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#C04D1B] focus:border-transparent transition-all bg-gray-50 hover:bg-white"
                                        placeholder="Mumbai"
                                    >
                                </div>

                                <div>
                                    <label for="postal_code" class="block text-sm font-bold text-gray-700 mb-2">Postal Code <span class="text-red-500">*</span></label>
                                    <input 
                                        type="text" 
                                        id="postal_code" 
                                        name="postal_code" 
                                        required 
                                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#C04D1B] focus:border-transparent transition-all bg-gray-50 hover:bg-white"
                                        placeholder="400001"
                                    >
                                </div>
                            </div>
                        </div>

                        <!-- Payment Method Section -->
                        <div class="border-b border-gray-200 p-8 hover:bg-gray-50 transition-colors">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-blue-500 to-blue-600 text-white flex items-center justify-center">
                                    <i class="fas fa-credit-card"></i>
                                </div>
                                <h2 class="text-2xl font-bold text-gray-900">Payment Method</h2>
                            </div>

                            <div class="bg-gradient-to-br from-green-50 to-green-100 border-2 border-green-300 rounded-xl p-6">
                                <div class="flex items-start gap-4">
                                    <div class="text-3xl text-green-600 mt-1">
                                        <i class="fas fa-money-bill-wave"></i>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="text-lg font-bold text-gray-900 mb-2">Cash on Delivery</h3>
                                        <p class="text-gray-700 text-sm font-medium mb-2">Pay securely when you receive your order at your doorstep.</p>
                                        <div class="flex items-center gap-2 text-green-700 text-xs font-semibold">
                                            <i class="fas fa-check-circle"></i>
                                            No prepayment required
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="payment_method" value="cod">
                        </div>

                        <!-- Order Notes Section -->
                        <div class="border-b border-gray-200 p-8 hover:bg-gray-50 transition-colors">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-purple-500 to-purple-600 text-white flex items-center justify-center">
                                    <i class="fas fa-sticky-note"></i>
                                </div>
                                <h2 class="text-2xl font-bold text-gray-900">Additional Information</h2>
                            </div>

                            <label for="notes" class="block text-sm font-bold text-gray-700 mb-2">Order Notes <span class="text-gray-500">(Optional)</span></label>
                            <textarea 
                                id="notes" 
                                name="notes" 
                                rows="4" 
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#C04D1B] focus:border-transparent transition-all bg-gray-50 hover:bg-white resize-none"
                                placeholder="Add any special delivery instructions or notes..."
                            ></textarea>
                        </div>

                        <!-- Terms and Conditions -->
                        <div class="p-8 border-b border-gray-200">
                            <label class="flex items-start gap-3 cursor-pointer group">
                                <input 
                                    type="checkbox" 
                                    id="agree_terms" 
                                    name="agree_terms" 
                                    value="1" 
                                    required 
                                    class="w-5 h-5 text-[#C04D1B] mt-1 rounded cursor-pointer"
                                >
                                <span class="text-gray-700 group-hover:text-gray-900">
                                    I agree to the <a href="#" class="text-[#C04D1B] hover:underline font-bold">Terms and Conditions</a> and <a href="#" class="text-[#C04D1B] hover:underline font-bold">Privacy Policy</a> <span class="text-red-500">*</span>
                                </span>
                            </label>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="p-8 bg-gray-50 flex flex-col sm:flex-row gap-4">
                            <a href="<?php echo esc_url(wc_get_cart_url()); ?>" class="flex-1 bg-gray-200 text-gray-900 px-8 py-4 rounded-xl hover:bg-gray-300 transition-all font-bold text-center flex items-center justify-center gap-2">
                                <i class="fas fa-arrow-left"></i>Back to Cart
                            </a>
                            <button 
                                type="submit" 
                                id="zarvan-checkout-submit"
                                class="flex-1 bg-gradient-to-r from-[#C04D1B] to-orange-600 text-white px-8 py-4 rounded-xl hover:shadow-xl transition-all font-bold text-lg flex items-center justify-center gap-2 hover:scale-105"
                            >
                                <i class="fas fa-lock"></i><span id="submit-btn-text">Place Order Securely</span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Trust Badges -->
                <div class="grid grid-cols-3 gap-4">
                    <div class="bg-white rounded-xl p-4 text-center shadow-sm hover:shadow-md transition-all">
                        <i class="fas fa-lock text-2xl text-[#C04D1B] mb-2"></i>
                        <p class="text-xs font-bold text-gray-900">Secure</p>
                        <p class="text-xs text-gray-600">SSL Encrypted</p>
                    </div>
                    <div class="bg-white rounded-xl p-4 text-center shadow-sm hover:shadow-md transition-all">
                        <i class="fas fa-truck text-2xl text-green-600 mb-2"></i>
                        <p class="text-xs font-bold text-gray-900">Fast</p>
                        <p class="text-xs text-gray-600">Quick Delivery</p>
                    </div>
                    <div class="bg-white rounded-xl p-4 text-center shadow-sm hover:shadow-md transition-all">
                        <i class="fas fa-check-circle text-2xl text-blue-600 mb-2"></i>
                        <p class="text-xs font-bold text-gray-900">Reliable</p>
                        <p class="text-xs text-gray-600">100% Safe</p>
                    </div>
                </div>
            </div>

            <!-- Order Summary Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden sticky top-8 transform hover:shadow-2xl transition-all">
                    <!-- Header -->
                    <div class="bg-gradient-to-r from-[#C04D1B] to-orange-600 p-6 text-white">
                        <div class="flex items-center gap-3 mb-2">
                            <i class="fas fa-shopping-bag text-lg"></i>
                            <h2 class="text-2xl font-bold">Order Summary</h2>
                        </div>
                        <p class="text-orange-100 text-sm">Review your items</p>
                    </div>

                    <!-- Items Section -->
                    <div class="p-6 border-b-2 border-gray-100 max-h-96 overflow-y-auto">
                        <?php
                        foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
                            $_product = $cart_item['data'];
                            $quantity = $cart_item['quantity'];
                            $product_name = $_product->get_name();
                            $product_price = $_product->get_price();
                            $line_total = $quantity * $product_price;
                            
                            $image_id = $_product->get_image_id();
                            $image_url = $image_id ? wp_get_attachment_url($image_id) : wc_placeholder_img_src();
                        ?>
                            <div class="flex gap-4 mb-4 pb-4 border-b border-gray-100 last:border-b-0 last:mb-0 last:pb-0">
                                <div class="flex-shrink-0">
                                    <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($product_name); ?>" class="w-20 h-20 object-cover rounded-lg bg-gray-100 hover:scale-110 transition-transform">
                                </div>
                                
                                <div class="flex-1">
                                    <p class="font-bold text-gray-900 text-sm line-clamp-2"><?php echo esc_html($product_name); ?></p>
                                    <div class="flex items-center justify-between mt-2">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-gray-100 text-gray-800">
                                            <i class="fas fa-cubes mr-1"></i><?php echo esc_html($quantity); ?>x
                                        </span>
                                        <p class="font-bold text-[#C04D1B] text-sm"><?php echo wp_kses_post(wc_price($line_total)); ?></p>
                                    </div>
                                </div>
                            </div>
                        <?php
                        }
                        ?>
                    </div>

                    <!-- Totals Section -->
                    <div class="p-6 space-y-3 border-b-2 border-gray-100">
                        <div class="flex justify-between items-center text-gray-600 pb-2">
                            <span class="text-sm">Subtotal</span>
                            <span class="font-semibold"><?php echo wp_kses_post(WC()->cart->get_subtotal()); ?></span>
                        </div>

                        <?php if (WC()->cart->get_cart_tax() > 0) { ?>
                            <div class="flex justify-between items-center text-gray-600 pb-2">
                                <span class="text-sm">Tax</span>
                                <span class="font-semibold"><?php echo wp_kses_post(wc_price(WC()->cart->get_cart_tax())); ?></span>
                            </div>
                        <?php } ?>

                        <?php if (WC()->cart->get_shipping_total() > 0) { ?>
                            <div class="flex justify-between items-center text-gray-600">
                                <span class="text-sm">Shipping</span>
                                <span class="font-semibold"><?php echo wp_kses_post(wc_price(WC()->cart->get_shipping_total())); ?></span>
                            </div>
                        <?php } ?>
                    </div>

                    <!-- Final Total -->
                    <div class="p-6 bg-gradient-to-br from-gray-50 to-gray-100">
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-gray-700 font-bold">Total Amount:</span>
                            <span class="text-3xl font-bold text-[#C04D1B]"><?php echo wp_kses_post(WC()->cart->get_total()); ?></span>
                        </div>
                        <div class="w-full h-1 bg-gradient-to-r from-[#C04D1B] to-orange-600 rounded-full"></div>
                    </div>

                    <!-- Payment Info -->
                    <div class="p-6 bg-gradient-to-br from-green-50 to-emerald-50 border-t-2 border-green-200">
                        <div class="flex items-start gap-3">
                            <i class="fas fa-check-circle text-green-600 text-xl mt-0.5"></i>
                            <div>
                                <p class="font-bold text-green-900 text-sm mb-1">Secure Payment</p>
                                <p class="text-xs text-green-800">Cash on Delivery • SSL Encrypted</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkoutForm = document.getElementById('zarvan-checkout-form');
    const submitBtn = document.getElementById('zarvan-checkout-submit');
    const submitBtnText = document.getElementById('submit-btn-text');
    
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Disable submit button
            submitBtn.disabled = true;
            submitBtn.style.opacity = '0.6';
            submitBtn.style.cursor = 'not-allowed';
            submitBtnText.textContent = 'Processing...';
            
            // Get form data
            const formData = new FormData(checkoutForm);
            formData.append('action', 'zarvan_process_cod_checkout');
            
            // Send AJAX request
            fetch('<?php echo esc_url(admin_url('admin-ajax.php')); ?>', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success message
                    const successDiv = document.createElement('div');
                    successDiv.className = 'fixed top-0 left-0 right-0 bg-green-500 text-white p-4 text-center z-50';
                    successDiv.innerHTML = '<i class="fas fa-check-circle mr-2"></i>' + data.data.message;
                    document.body.appendChild(successDiv);
                    
                    // Redirect after 2 seconds
                    setTimeout(function() {
                        window.location.href = data.data.redirect_url;
                    }, 1500);
                } else {
                    // Show error message
                    const errorDiv = document.createElement('div');
                    errorDiv.className = 'fixed top-4 right-4 bg-red-500 text-white p-4 rounded-xl shadow-lg z-50 max-w-md';
                    errorDiv.innerHTML = '<i class="fas fa-exclamation-circle mr-2"></i>' + data.data.message;
                    document.body.appendChild(errorDiv);
                    
                    // Remove error after 5 seconds
                    setTimeout(function() {
                        errorDiv.remove();
                    }, 5000);
                    
                    // Re-enable submit button
                    submitBtn.disabled = false;
                    submitBtn.style.opacity = '1';
                    submitBtn.style.cursor = 'pointer';
                    submitBtnText.textContent = 'Place Order Securely';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                const errorDiv = document.createElement('div');
                errorDiv.className = 'fixed top-4 right-4 bg-red-500 text-white p-4 rounded-xl shadow-lg z-50 max-w-md';
                errorDiv.innerHTML = '<i class="fas fa-exclamation-circle mr-2"></i>An error occurred. Please try again.';
                document.body.appendChild(errorDiv);
                
                setTimeout(function() {
                    errorDiv.remove();
                }, 5000);
                
                // Re-enable submit button
                submitBtn.disabled = false;
                submitBtn.style.opacity = '1';
                submitBtn.style.cursor = 'pointer';
                submitBtnText.textContent = 'Place Order Securely';
            });
        });
    }
});
</script>

<?php get_footer(); ?>

