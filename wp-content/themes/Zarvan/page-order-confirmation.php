<?php
/**
 * Template Name: Order Confirmation
 * Description: Displays order confirmation after COD checkout
 */
get_header();

// Get order ID from URL
$order_id = isset($_GET['order_id']) ? sanitize_text_field($_GET['order_id']) : '';

if (empty($order_id)) {
    ?>
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-12 px-4 md:px-6 lg:px-8">
        <div class="max-w-2xl mx-auto">
            <div class="bg-white rounded-2xl shadow-lg p-8 text-center">
                <i class="fas fa-inbox text-6xl text-gray-300 mb-6"></i>
                <p class="text-gray-600 text-lg mb-8">No order found. Please check your email for order details.</p>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="inline-block bg-gradient-to-r from-[#C04D1B] to-orange-600 text-white px-8 py-4 rounded-xl hover:shadow-lg transition-all font-bold text-lg">
                    <i class="fas fa-home mr-2"></i>Back to Home
                </a>
            </div>
        </div>
    </div>
    <?php
    get_footer();
    return;
}

// Fetch order from database
global $wpdb;
$table_name = $wpdb->prefix . 'zarvan_cod_orders';
$order = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE order_id = %s", $order_id));

if (!$order) {
    ?>
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-12 px-4 md:px-6 lg:px-8">
        <div class="max-w-2xl mx-auto">
            <div class="bg-white rounded-2xl shadow-lg p-8 text-center">
                <i class="fas fa-search text-6xl text-gray-300 mb-6"></i>
                <p class="text-gray-600 text-lg mb-8">Order not found.</p>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="inline-block bg-gradient-to-r from-[#C04D1B] to-orange-600 text-white px-8 py-4 rounded-xl hover:shadow-lg transition-all font-bold text-lg">
                    <i class="fas fa-home mr-2"></i>Back to Home
                </a>
            </div>
        </div>
    </div>
    <?php
    get_footer();
    return;
}

$cart_items = json_decode($order->cart_items, true);
?>

<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-12 px-4 md:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Success Animation -->
        <div class="text-center mb-12">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-green-100 rounded-full mb-6 animate-pulse">
                <i class="fas fa-check text-4xl text-green-600"></i>
            </div>
            <h1 class="text-5xl md:text-6xl font-bold text-gray-900 mb-4">Order Confirmed!</h1>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">Thank you for your order. We've received it and will contact you shortly to confirm delivery details.</p>
        </div>

        <!-- Order Details Card -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden mb-8">
            <!-- Header -->
            <div class="bg-gradient-to-r from-[#C04D1B] to-orange-600 p-6 text-white">
                <h2 class="text-2xl font-bold mb-2">Order Details</h2>
                <p class="text-orange-100">Reference #<?php echo esc_html($order_id); ?></p>
            </div>

            <!-- Content -->
            <div class="p-8">
                <!-- Order Status and Timeline -->
                <div class="mb-8">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Order Status</h3>
                    <div class="flex items-center justify-between">
                        <div class="flex flex-col items-center">
                            <div class="w-12 h-12 rounded-full bg-green-500 text-white flex items-center justify-center mb-2">
                                <i class="fas fa-check"></i>
                            </div>
                            <span class="text-sm font-semibold text-gray-600">Order Placed</span>
                        </div>
                        <div class="flex-1 h-1 bg-gray-300 mx-3 mb-8"></div>
                        <div class="flex flex-col items-center">
                            <div class="w-12 h-12 rounded-full bg-yellow-400 text-white flex items-center justify-center mb-2">
                                <i class="fas fa-phone"></i>
                            </div>
                            <span class="text-sm font-semibold text-gray-600">Confirmation</span>
                        </div>
                        <div class="flex-1 h-1 bg-gray-300 mx-3 mb-8"></div>
                        <div class="flex flex-col items-center">
                            <div class="w-12 h-12 rounded-full bg-gray-300 text-gray-600 flex items-center justify-center mb-2">
                                <i class="fas fa-truck"></i>
                            </div>
                            <span class="text-sm font-semibold text-gray-600">Shipped</span>
                        </div>
                    </div>
                </div>

                <!-- Customer Info -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8 pb-8 border-b-2 border-gray-100">
                    <div>
                        <h4 class="font-bold text-gray-900 mb-4">Delivery To</h4>
                        <div class="space-y-2 text-gray-700">
                            <p class="font-semibold text-gray-900"><?php echo esc_html($order->first_name . ' ' . $order->last_name); ?></p>
                            <p><?php echo esc_html($order->address); ?></p>
                            <p><?php echo esc_html($order->city); ?> - <?php echo esc_html($order->postal_code); ?></p>
                            <p class="text-sm"><strong>Phone:</strong> <a href="tel:<?php echo esc_attr($order->phone); ?>" class="text-[#C04D1B] hover:underline"><?php echo esc_html($order->phone); ?></a></p>
                        </div>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900 mb-4">Order Information</h4>
                        <div class="space-y-2 text-gray-700">
                            <div class="flex justify-between">
                                <span>Order ID:</span>
                                <span class="font-semibold text-gray-900"><?php echo esc_html($order_id); ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span>Order Date:</span>
                                <span class="font-semibold text-gray-900"><?php echo esc_html(date('d M Y, H:i', strtotime($order->created_at))); ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span>Payment Method:</span>
                                <span class="font-semibold text-gray-900">Cash on Delivery</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Status:</span>
                                <span class="inline-block px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm font-semibold">Pending</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="mb-8">
                    <h4 class="font-bold text-gray-900 mb-4">Order Items</h4>
                    <div class="space-y-4">
                        <?php foreach ($cart_items as $item): ?>
                        <div class="flex items-center justify-between pb-4 border-b border-gray-100 last:border-b-0 last:pb-0">
                            <div>
                                <p class="font-semibold text-gray-900"><?php echo esc_html($item['product_name']); ?></p>
                                <p class="text-sm text-gray-600">Qty: <?php echo esc_html($item['quantity']); ?></p>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-[#C04D1B]">Rs<?php echo number_format($item['line_total'], 2); ?></p>
                                <p class="text-sm text-gray-600">@ Rs<?php echo number_format($item['price'], 2); ?> each</p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Order Total -->
                <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl p-6">
                    <div class="space-y-3">
                        <div class="flex justify-between text-gray-700">
                            <span>Subtotal:</span>
                            <span>Rs<?php echo number_format($order->subtotal, 2); ?></span>
                        </div>
                        <?php if ($order->tax > 0): ?>
                        <div class="flex justify-between text-gray-700">
                            <span>Tax (GST):</span>
                            <span>Rs<?php echo number_format($order->tax, 2); ?></span>
                        </div>
                        <?php endif; ?>
                        <?php if ($order->shipping > 0): ?>
                        <div class="flex justify-between text-gray-700">
                            <span>Shipping:</span>
                            <span>Rs<?php echo number_format($order->shipping, 2); ?></span>
                        </div>
                        <?php endif; ?>
                        <div class="border-t-2 border-gray-200 pt-3 flex justify-between">
                            <span class="font-bold text-gray-900">Total Amount:</span>
                            <span class="text-2xl font-bold text-[#C04D1B]">Rs<?php echo number_format($order->total, 2); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Information -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- What Happens Next -->
            <div class="bg-white rounded-2xl shadow-lg p-8">
                <div class="flex items-start gap-4 mb-6">
                    <div class="w-10 h-10 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 mb-4">What Happens Next?</h3>
                        <ul class="space-y-3 text-gray-700 text-sm">
                            <li class="flex gap-3">
                                <i class="fas fa-check text-green-600 mt-1 flex-shrink-0"></i>
                                <span>We'll review your order and prepare it for shipment</span>
                            </li>
                            <li class="flex gap-3">
                                <i class="fas fa-check text-green-600 mt-1 flex-shrink-0"></i>
                                <span>You'll receive a call to confirm delivery timing</span>
                            </li>
                            <li class="flex gap-3">
                                <i class="fas fa-check text-green-600 mt-1 flex-shrink-0"></i>
                                <span>Payment is collected at the time of delivery</span>
                            </li>
                            <li class="flex gap-3">
                                <i class="fas fa-check text-green-600 mt-1 flex-shrink-0"></i>
                                <span>You'll get an email receipt after payment</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Contact Support -->
            <div class="bg-white rounded-2xl shadow-lg p-8">
                <div class="flex items-start gap-4 mb-6">
                    <div class="w-10 h-10 rounded-lg bg-purple-100 text-purple-600 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-headset"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-900 mb-4">Need Help?</h3>
                        <p class="text-gray-700 text-sm mb-4">If you have any questions about your order, please contact our support team.</p>
                        <div class="space-y-2">
                            <p class="text-gray-700">
                                <strong>Email:</strong><br>
                                <a href="mailto:<?php echo esc_attr(get_option('admin_email')); ?>" class="text-[#C04D1B] hover:underline"><?php echo esc_html(get_option('admin_email')); ?></a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="px-8 py-4 bg-gray-200 text-gray-900 rounded-xl hover:bg-gray-300 transition-all font-bold text-center flex items-center justify-center gap-2">
                <i class="fas fa-home"></i>Back to Home
            </a>
            <a href="<?php echo esc_url(home_url('/shop')); ?>" class="px-8 py-4 bg-gradient-to-r from-[#C04D1B] to-orange-600 text-white rounded-xl hover:shadow-lg transition-all font-bold text-center flex items-center justify-center gap-2">
                <i class="fas fa-shopping-bag"></i>Continue Shopping
            </a>
        </div>
    </div>
</div>

<?php get_footer(); ?>
