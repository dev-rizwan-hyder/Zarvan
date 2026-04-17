<?php
/**
 * Checkout Page Template
 * 
 * This template displays the checkout page with billing, shipping, and order review.
 * 
 * @package Zarvan
 */

// Redirect non-logged-in users to login page
if (!is_user_logged_in()) {
    wp_redirect(home_url('/login'));
    exit;
}

get_header();

// If cart is empty, redirect to shop
if (WC()->cart->is_empty()) {
    wp_redirect(home_url('/shop'));
    exit;
}
?>

<main class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-blue-50">
    <!-- Decorative Background Elements -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-0 right-0 w-96 h-96 bg-gradient-to-br from-blue-100/30 to-purple-100/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-80 h-80 bg-gradient-to-tr from-emerald-100/20 to-blue-100/10 rounded-full blur-3xl"></div>
    </div>

    <div class="max-w-[1440px] mx-auto px-6 lg:px-10 py-12 md:py-20 relative z-10">
        
        <!-- Page Title Section with Gradient -->
        <div class="mb-16 pb-12 relative">
            <div class="inline-block mb-4">
                <span class="inline-block px-4 py-2 bg-gradient-to-r from-blue-100 to-purple-100 text-blue-700 text-xs font-bold uppercase tracking-widest rounded-full">
                    <i class="fa-solid fa-lock mr-2 text-blue-600"></i>Secure Checkout
                </span>
            </div>
            <h1 class="text-5xl md:text-7xl font-[900] tracking-tight text-black mb-4 leading-tight">
                Complete Your <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Purchase</span>
            </h1>
            <p class="text-gray-500 text-lg font-medium max-w-2xl">
                Fast, secure, and encrypted checkout process. Your payment information is always protected.
            </p>
        </div>

        <!-- Progress Indicator -->
        <div class="mb-12 flex items-center justify-center md:justify-start">
            <div class="flex items-center gap-2">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-600 to-purple-600 flex items-center justify-center text-white font-bold text-sm">
                    <i class="fa-solid fa-check"></i>
                </div>
                <div class="w-12 h-1 bg-gradient-to-r from-blue-600 to-purple-600"></div>
                <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold text-sm">
                    2
                </div>
                <div class="w-12 h-1 bg-gradient-to-r from-gray-300 to-gray-200"></div>
                <div class="w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center text-gray-600 font-bold text-sm">
                    3
                </div>
                <span class="ml-4 text-sm font-semibold text-gray-700">Step <span class="text-blue-600">2</span> of 3</span>
            </div>
        </div>

        <!-- Checkout Content -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            
            <!-- Checkout Form (Main Content) -->
            <div class="lg:col-span-2">
                <div class="bg-white backdrop-blur-md bg-opacity-95 rounded-2xl shadow-lg border border-white/50 p-8 md:p-12 hover:shadow-xl transition-all duration-300">
                    <?php
                    // Use WooCommerce checkout shortcode
                    echo do_shortcode('[woocommerce_checkout]');
                    ?>
                </div>
            </div>

            <!-- Order Review Sidebar -->
            <div class="lg:col-span-1">
                <div class="sticky top-32 space-y-6">
                    <!-- Order Review Card -->
                    <div class="bg-white backdrop-blur-md bg-opacity-95 rounded-2xl shadow-lg border border-white/50 p-8 hover:shadow-xl transition-all duration-300">
                        <div class="flex items-center gap-3 mb-8 pb-6 border-b border-gray-200">
                            <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-blue-100 to-purple-100 flex items-center justify-center">
                                <i class="fa-solid fa-bag-shopping text-blue-600 text-xl"></i>
                            </div>
                            <h2 class="text-2xl font-bold text-black">Order Summary</h2>
                        </div>
                        
                        <!-- Cart Items Review -->
                        <div class="space-y-4 mb-8 pb-8 border-b border-gray-200 max-h-96 overflow-y-auto">
                            <?php
                            $cart_items = WC()->cart->get_cart();
                            foreach ($cart_items as $cart_item_key => $cart_item) {
                                $product = $cart_item['data'];
                                $quantity = $cart_item['quantity'];
                                $product_price = $product->get_price();
                                $item_total = $quantity * $product_price;
                                $product_name = $product->get_name();
                                $product_image = wp_get_attachment_image_url($product->get_image_id(), 'thumbnail');
                                ?>
                                <div class="flex gap-4 p-4 rounded-xl bg-gray-50 hover:bg-gray-100 transition-colors duration-200">
                                    <!-- Product Image -->
                                    <div class="w-20 h-20 bg-gradient-to-br from-gray-100 to-gray-200 rounded-lg overflow-hidden flex-shrink-0 border border-gray-200">
                                        <?php if ($product_image) { ?>
                                            <img src="<?php echo esc_url($product_image); ?>" alt="<?php echo esc_attr($product_name); ?>" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                                        <?php } else { ?>
                                            <div class="w-full h-full flex items-center justify-center bg-gray-200">
                                                <i class="fa-solid fa-image text-gray-400 text-lg"></i>
                                            </div>
                                        <?php } ?>
                                    </div>

                                    <!-- Product Details -->
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-bold text-black mb-2 uppercase line-clamp-1">
                                            <?php echo esc_html($product_name); ?>
                                        </p>
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs text-gray-600 font-medium bg-blue-50 px-2 py-1 rounded">
                                                Qty: <span class="font-bold text-blue-600"><?php echo esc_html($quantity); ?></span>
                                            </span>
                                            <p class="text-sm font-bold text-black">
                                                <?php echo wp_kses_post(wc_price($item_total)); ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            }
                            ?>
                        </div>

                        <!-- Pricing Summary -->
                        <!-- Items Count -->
                        <div class="flex justify-between items-center py-4 text-sm border-b border-gray-200">
                            <span class="text-gray-600 font-medium">Items:</span>
                            <span class="font-bold text-blue-600 bg-blue-50 px-3 py-1 rounded-full"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
                        </div>

                        <!-- Subtotal -->
                        <div class="flex justify-between items-center py-4 border-b border-gray-200 text-sm">
                            <span class="text-gray-600 font-medium">Subtotal:</span>
                            <span class="font-semibold text-black"><?php echo wp_kses_post(WC()->cart->get_cart_subtotal()); ?></span>
                        </div>

                        <!-- Shipping (if applicable) -->
                        <?php
                        $shipping = WC()->cart->get_shipping_total();
                        if ($shipping > 0 || WC()->cart->needs_shipping()) {
                            ?>
                            <div class="flex justify-between items-center py-4 border-b border-gray-200 text-sm">
                                <span class="text-gray-600 font-medium">Shipping:</span>
                                <span class="font-semibold text-black">
                                    <?php echo $shipping > 0 ? wc_price($shipping) : '<span class="text-blue-600 bg-blue-50 px-2 py-1 rounded text-xs font-bold">Calculated at checkout</span>'; ?>
                                </span>
                            </div>
                            <?php
                        }
                        ?>

                        <!-- Tax (if applicable) -->
                        <?php
                        $tax = WC()->cart->get_total_tax();
                        if ($tax > 0 || get_option('woocommerce_calc_taxes') === 'yes') {
                            ?>
                            <div class="flex justify-between items-center py-4 border-b border-gray-200 text-sm">
                                <span class="text-gray-600 font-medium">Tax:</span>
                                <span class="font-semibold text-black">
                                    <?php echo $tax > 0 ? wc_price($tax) : '<span class="text-gray-500">Calculated</span>'; ?>
                                </span>
                            </div>
                            <?php
                        }
                        ?>

                        <!-- Total with Gradient -->
                        <div class="mt-8 pt-8 pb-6 border-t-2 border-gradient bg-gradient-to-br from-blue-50 to-purple-50 -mx-8 -mb-8 px-8 py-8 rounded-b-2xl">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-700 font-bold text-lg">Total Amount:</span>
                                <span class="text-4xl font-black bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent"><?php echo wp_kses_post(WC()->cart->get_total()); ?></span>
                            </div>
                        </div>

                        <!-- Secure Info Box -->
                        <div class="bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 rounded-xl p-5 mt-6 text-sm text-green-900">
                            <div class="flex items-start gap-3">
                                <div class="w-6 h-6 rounded-full bg-green-600 flex items-center justify-center text-white flex-shrink-0 mt-0.5">
                                    <i class="fa-solid fa-check text-xs"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-green-900">Your payment is completely secure</p>
                                    <p class="text-xs text-green-700 mt-1">End-to-end encrypted with SSL 256-bit technology</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Trust Badges with Enhanced Styling -->
                    <div class="bg-white backdrop-blur-md bg-opacity-95 rounded-2xl shadow-lg border border-white/50 p-8 hover:shadow-xl transition-all duration-300">
                        <p class="text-xs font-bold text-gray-600 uppercase tracking-widest mb-6 text-center">Trusted by thousands</p>
                        <div class="space-y-4">
                            <div class="flex items-center gap-4 p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl border border-green-100">
                                <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-green-100 to-emerald-100 flex items-center justify-center flex-shrink-0">
                                    <i class="fa-solid fa-shield-check text-green-600 text-xl"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-gray-900 text-sm">Secure Payment</p>
                                    <p class="text-xs text-gray-600">256-bit SSL encrypted</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-4 p-4 bg-gradient-to-r from-blue-50 to-cyan-50 rounded-xl border border-blue-100">
                                <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-blue-100 to-cyan-100 flex items-center justify-center flex-shrink-0">
                                    <i class="fa-solid fa-lock text-blue-600 text-xl"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-gray-900 text-sm">Data Protection</p>
                                    <p class="text-xs text-gray-600">Your info is never shared</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-4 p-4 bg-gradient-to-r from-purple-50 to-pink-50 rounded-xl border border-purple-100">
                                <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-purple-100 to-pink-100 flex items-center justify-center flex-shrink-0">
                                    <i class="fa-solid fa-certificate text-purple-600 text-xl"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-gray-900 text-sm">Money Back Guarantee</p>
                                    <p class="text-xs text-gray-600">If you're not satisfied</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Back to Cart Link -->
                    <div class="text-center p-6 bg-gradient-to-r from-gray-50 to-gray-100 rounded-2xl border border-gray-200">
                        <a href="<?php echo esc_url(home_url('/cart')); ?>" class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-700 transition-colors font-semibold group">
                            <i class="fa-solid fa-arrow-left group-hover:-translate-x-1 transition-transform"></i>
                            Return to Cart
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<style>
    /* Custom WooCommerce Checkout Styling */
    .woocommerce-checkout {
        font-family: 'Arimo', sans-serif;
    }

    .woocommerce-checkout form {
        background: transparent;
    }

    .woocommerce-checkout h3 {
        font-size: 1.375rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        text-transform: capitalize;
        letter-spacing: 0.02em;
        border-bottom: 2px solid #e5e7eb;
        padding-bottom: 1rem;
        color: #000;
        background: linear-gradient(120deg, #000, #374151);
        background-size: 200% 200%;
    }

    .woocommerce-checkout-review-order h3 {
        display: none;
    }

    /* Form Fields */
    .form-row {
        margin-bottom: 1.5rem;
    }

    .form-row.form-row-wide {
        display: block;
    }

    .form-row.form-row-first,
    .form-row.form-row-last {
        display: inline-block;
        width: calc(50% - 0.5rem);
    }

    .form-row.form-row-first {
        margin-right: 1rem;
    }

    .woocommerce-checkout label {
        display: block;
        font-weight: 600;
        font-size: 0.9rem;
        margin-bottom: 0.6rem;
        text-transform: capitalize;
        letter-spacing: 0.02em;
        color: #374151;
    }

    .woocommerce-checkout label .required {
        color: #dc2626;
        margin-left: 0.25rem;
    }

    .woocommerce-checkout input[type="text"],
    .woocommerce-checkout input[type="email"],
    .woocommerce-checkout input[type="tel"],
    .woocommerce-checkout input[type="password"],
    .woocommerce-checkout select,
    .woocommerce-checkout textarea {
        border: 2px solid #e5e7eb;
        border-radius: 0.75rem;
        padding: 0.875rem 1rem;
        font-size: 1rem;
        font-family: 'Arimo', sans-serif;
        transition: all 0.3s ease;
        background-color: #fff;
    }

    .woocommerce-checkout input[type="text"]:hover,
    .woocommerce-checkout input[type="email"]:hover,
    .woocommerce-checkout input[type="tel"]:hover,
    .woocommerce-checkout input[type="password"]:hover,
    .woocommerce-checkout select:hover,
    .woocommerce-checkout textarea:hover {
        border-color: #d1d5db;
        background-color: #fafbfc;
    }

    .woocommerce-checkout input[type="text"]:focus,
    .woocommerce-checkout input[type="email"]:focus,
    .woocommerce-checkout input[type="tel"]:focus,
    .woocommerce-checkout input[type="password"]:focus,
    .woocommerce-checkout select:focus,
    .woocommerce-checkout textarea:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        background-color: #fff;
    }

    .woocommerce-checkout input[type="checkbox"] {
        margin-right: 0.5rem;
        cursor: pointer;
        accent-color: #2563eb;
        width: 1.25rem;
        height: 1.25rem;
    }

    /* Validation Errors */
    .woocommerce-error {
        background: linear-gradient(135deg, #fee2e2, #fecaca);
        border: 2px solid #fca5a5;
        border-radius: 1rem;
        color: #7f1d1d;
        padding: 1.25rem;
        margin-bottom: 2rem;
    }

    .woocommerce-error li {
        list-style: none;
        padding: 0;
        margin-bottom: 0.75rem;
        font-weight: 500;
    }

    .woocommerce-error li::before {
        content: "✕ ";
        margin-right: 0.75rem;
        font-weight: bold;
        color: #dc2626;
    }

    /* Place Order Button */
    .woocommerce-checkout #place_order {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #fff;
        border: 2px solid #1d4ed8;
        padding: 1.125rem 2rem;
        font-weight: 700;
        font-size: 1rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-radius: 0.75rem;
        cursor: pointer;
        transition: all 0.3s ease;
        width: 100%;
        margin-top: 1.5rem;
        box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
    }

    .woocommerce-checkout #place_order:hover {
        background: linear-gradient(135deg, #1d4ed8, #1e40af);
        box-shadow: 0 8px 25px rgba(37, 99, 235, 0.4);
        transform: translateY(-2px);
    }

    .woocommerce-checkout #place_order:active {
        transform: translateY(0);
        box-shadow: 0 2px 10px rgba(37, 99, 235, 0.3);
    }

    .woocommerce-checkout #place_order:disabled {
        background: #d1d5db;
        border-color: #d1d5db;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }

    /* Shipping Address */
    #ship-to-different-address {
        margin-bottom: 1.5rem;
        padding: 1.25rem;
        background: linear-gradient(135deg, #f0f9ff, #f0fdf4);
        border-radius: 1rem;
        border: 2px solid #dbeafe;
    }

    #ship-to-different-address label {
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        color: #1f2937;
    }

    /* Order Review Table */
    .woocommerce-checkout-review-order table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 1rem;
    }

    .woocommerce-checkout-review-order table th {
        background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
        padding: 1rem;
        text-align: left;
        font-weight: 700;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #4b5563;
        border-bottom: 2px solid #d1d5db;
    }

    .woocommerce-checkout-review-order table td {
        padding: 1rem;
        border-bottom: 1px solid #e5e7eb;
    }

    .woocommerce-checkout-review-order table tr.cart-subtotal,
    .woocommerce-checkout-review-order table tr.shipping,
    .woocommerce-checkout-review-order table tr.tax {
        font-size: 0.95rem;
    }

    .woocommerce-checkout-review-order table tr.order-total {
        background: linear-gradient(135deg, #e0e7ff, #ede9fe);
        font-weight: 700;
        font-size: 1.25rem;
    }

    .woocommerce-checkout-review-order table tr.order-total td {
        padding: 1.5rem 1rem;
        color: #4c1d95;
    }

    /* Payment Methods */
    .woocommerce-checkout #payment {
        background: linear-gradient(135deg, #f9fafb, #f3f4f6);
        border: 2px solid #e5e7eb;
        padding: 2rem;
        border-radius: 1rem;
        margin-bottom: 1.5rem;
    }

    .woocommerce-checkout #payment ul.payment_methods {
        list-style: none;
        padding: 0;
        margin: 0 0 1.5rem 0;
    }

    .woocommerce-checkout #payment ul.payment_methods li {
        list-style: none;
        padding: 1.25rem;
        margin-bottom: 1rem;
        background-color: #fff;
        border: 2px solid #e5e7eb;
        border-radius: 0.75rem;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .woocommerce-checkout #payment ul.payment_methods li:hover {
        border-color: #bfdbfe;
        background-color: #f0f9ff;
    }

    .woocommerce-checkout #payment ul.payment_methods li input[type="radio"] {
        accent-color: #2563eb;
    }

    .woocommerce-checkout #payment ul.payment_methods li:has(input:checked) {
        border-color: #2563eb;
        background: linear-gradient(135deg, #e0e7ff, #f0f9ff);
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
    }

    .woocommerce-checkout #payment div.payment_box {
        background: linear-gradient(135deg, #f9fafb, #fff);
        padding: 1.25rem;
        margin: 1rem 0;
        border: 2px solid #e5e7eb;
        border-radius: 0.75rem;
    }

    /* Notices */
    .woocommerce-message,
    .woocommerce-notice,
    .woocommerce-info {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        border: 2px solid #6ee7b7;
        border-radius: 1rem;
        color: #065f46;
        padding: 1.25rem;
        margin-bottom: 1.5rem;
        font-weight: 500;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .form-row.form-row-first,
        .form-row.form-row-last {
            display: block;
            width: 100%;
            margin-right: 0;
        }

        .woocommerce-checkout h3 {
            font-size: 1.1rem;
            margin-bottom: 1.25rem;
        }

        .woocommerce-checkout input[type="text"],
        .woocommerce-checkout input[type="email"],
        .woocommerce-checkout input[type="tel"],
        .woocommerce-checkout input[type="password"],
        .woocommerce-checkout select,
        .woocommerce-checkout textarea {
            font-size: 16px;
        }

        .woocommerce-checkout #place_order {
            padding: 1rem 1.5rem;
            font-size: 0.9rem;
        }
    }

    /* Animation - Subtle fade in */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .woocommerce-checkout,
    .sticky {
        animation: fadeInUp 0.6s ease-out;
    }
</style>

<?php
get_footer();
