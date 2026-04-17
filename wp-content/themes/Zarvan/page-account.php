<?php
/**
 * Template Name: My Account
 * Description: Custom account page for users to manage their profile, orders, and settings
 */

// First check if user is logged in BEFORE getting header
if (!is_user_logged_in()) {
    // Don't use get_header() before redirect
    wp_redirect(home_url('/login'));
    exit;
}

get_header(); 

$current_user = wp_get_current_user();
$user_id = $current_user->ID;

// Determine active tab
$active_tab = isset($_GET['tab']) ? sanitize_text_field($_GET['tab']) : 'dashboard';
?>

<main class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-[1440px] mx-auto px-6 lg:px-10">
        
        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-[900] tracking-tighter text-black lowercase font-arimo mb-2">
                My Account
            </h1>
            <p class="text-gray-600">Welcome back, <span class="font-bold"><?php echo esc_html($current_user->display_name); ?></span>!</p>
        </div>

        <!-- Success Message -->
        <?php if (isset($_GET['profile_updated'])) : ?>
            <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg">
                <i class="fa-solid fa-check-circle mr-2"></i>
                Your profile has been updated successfully!
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            
            <!-- Sidebar Navigation -->
            <aside class="lg:col-span-1">
                <nav class="bg-white rounded-lg shadow-md overflow-hidden sticky top-24">
                    <ul class="divide-y divide-gray-200">
                        <li>
                            <a href="<?php echo esc_url(add_query_arg('tab', 'dashboard', get_permalink())); ?>"
                                class="block px-6 py-4 font-bold text-sm tracking-widest transition-colors <?php echo ($active_tab === 'dashboard') ? 'bg-black text-white' : 'text-black hover:bg-gray-100'; ?>">
                                <i class="fa-solid fa-grid-2 mr-3"></i> DASHBOARD
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo esc_url(add_query_arg('tab', 'orders', get_permalink())); ?>"
                                class="block px-6 py-4 font-bold text-sm tracking-widest transition-colors <?php echo ($active_tab === 'orders') ? 'bg-black text-white' : 'text-black hover:bg-gray-100'; ?>">
                                <i class="fa-solid fa-bag-shopping mr-3"></i> ORDERS
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo esc_url(add_query_arg('tab', 'addresses', get_permalink())); ?>"
                                class="block px-6 py-4 font-bold text-sm tracking-widest transition-colors <?php echo ($active_tab === 'addresses') ? 'bg-black text-white' : 'text-black hover:bg-gray-100'; ?>">
                                <i class="fa-solid fa-map-location-dot mr-3"></i> ADDRESSES
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo esc_url(add_query_arg('tab', 'profile', get_permalink())); ?>"
                                class="block px-6 py-4 font-bold text-sm tracking-widest transition-colors <?php echo ($active_tab === 'profile') ? 'bg-black text-white' : 'text-black hover:bg-gray-100'; ?>">
                                <i class="fa-solid fa-user mr-3"></i> PROFILE
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo esc_url(wp_logout_url(home_url('/'))); ?>"
                                class="block px-6 py-4 font-bold text-sm tracking-widest transition-colors text-red-600 hover:bg-red-50">
                                <i class="fa-solid fa-sign-out mr-3"></i> LOGOUT
                            </a>
                        </li>
                    </ul>
                </nav>
            </aside>

            <!-- Main Content -->
            <section class="lg:col-span-3">
                
                <!-- Dashboard Tab -->
                <?php if ($active_tab === 'dashboard') : ?>
                    <div class="bg-white rounded-lg shadow-md p-8">
                        <h2 class="text-2xl font-bold text-black mb-6 tracking-wider">Dashboard</h2>
                        
                        <!-- Welcome Section -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                            <div class="bg-gradient-to-br from-black to-gray-800 text-white p-6 rounded-lg">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm opacity-90 mb-1">Total Orders</p>
                                        <p class="text-3xl font-bold"><?php echo wc_get_customer_order_count($user_id); ?></p>
                                    </div>
                                    <i class="fa-solid fa-boxes-stacked text-4xl opacity-30"></i>
                                </div>
                            </div>

                            <div class="bg-gradient-to-br from-green-600 to-green-800 text-white p-6 rounded-lg">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm opacity-90 mb-1">Total Spent</p>
                                        <p class="text-3xl font-bold">
                                            <?php 
                                            $customer_orders = wc_get_orders(array('customer' => $user_id, 'return' => 'ids'));
                                            $total_spent = 0;
                                            foreach ($customer_orders as $order_id) {
                                                $order = wc_get_order($order_id);
                                                $total_spent += $order->get_total();
                                            }
                                            echo wc_price($total_spent);
                                            ?>
                                        </p>
                                    </div>
                                    <i class="fa-solid fa-wallet text-4xl opacity-30"></i>
                                </div>
                            </div>

                            <div class="bg-gradient-to-br from-blue-600 to-blue-800 text-white p-6 rounded-lg">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm opacity-90 mb-1">Member Since</p>
                                        <p class="text-lg font-bold">
                                            <?php echo date('M Y', strtotime($current_user->user_registered)); ?>
                                        </p>
                                    </div>
                                    <i class="fa-solid fa-calendar text-4xl opacity-30"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Recent Orders -->
                        <div class="mt-8">
                            <h3 class="text-xl font-bold text-black mb-4">Recent Orders</h3>
                            <?php 
                            $recent_orders = wc_get_orders(array(
                                'customer' => $user_id,
                                'limit' => 5,
                                'orderby' => 'date',
                                'order' => 'DESC'
                            ));
                            
                            if (empty($recent_orders)) {
                                echo '<p class="text-gray-600">You haven\'t placed any orders yet. <a href="' . esc_url(home_url('/')) . '" class="font-bold text-black hover:text-gray-600">Start shopping</a></p>';
                            } else {
                                ?>
                                <div class="overflow-x-auto">
                                    <table class="w-full text-sm">
                                        <thead class="border-b-2 border-black">
                                            <tr class="text-left font-bold tracking-widest">
                                                <th class="pb-3 pl-0">Order</th>
                                                <th class="pb-3">Date</th>
                                                <th class="pb-3">Status</th>
                                                <th class="pb-3 text-right">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-200">
                                            <?php foreach ($recent_orders as $order) : ?>
                                                <tr class="hover:bg-gray-50 transition-colors">
                                                    <td class="py-3 pl-0">
                                                        <a href="<?php echo esc_url($order->get_view_order_url()); ?>" 
                                                            class="text-black font-bold hover:underline">
                                                            #<?php echo esc_html($order->get_order_number()); ?>
                                                        </a>
                                                    </td>
                                                    <td class="py-3"><?php echo esc_html($order->get_date_created()->format('M d, Y')); ?></td>
                                                    <td class="py-3">
                                                        <span class="px-3 py-1 bg-gray-200 text-gray-800 font-bold text-xs rounded-full">
                                                            <?php echo esc_html(wc_get_order_status_name($order->get_status())); ?>
                                                        </span>
                                                    </td>
                                                    <td class="py-3 text-right font-bold"><?php echo wp_kses_post($order->get_formatted_order_total()); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <?php
                            }
                            ?>
                        </div>
                    </div>

                <!-- Orders Tab -->
                <?php elseif ($active_tab === 'orders') : ?>
                    <div class="bg-white rounded-lg shadow-md p-8">
                        <h2 class="text-2xl font-bold text-black mb-6 tracking-wider">My Orders</h2>
                        
                        <?php 
                        $all_orders = wc_get_orders(array(
                            'customer' => $user_id,
                            'orderby' => 'date',
                            'order' => 'DESC'
                        ));
                        
                        if (empty($all_orders)) {
                            echo '<p class="text-gray-600 text-center py-8">You haven\'t placed any orders yet. <a href="' . esc_url(home_url('/')) . '" class="font-bold text-black hover:text-gray-600">Start shopping</a></p>';
                        } else {
                            ?>
                            <div class="overflow-x-auto">
                                <table class="w-full text-sm">
                                    <thead class="border-b-2 border-black">
                                        <tr class="text-left font-bold tracking-widest">
                                            <th class="pb-3 pl-0">Order #</th>
                                            <th class="pb-3">Placed</th>
                                            <th class="pb-3">Items</th>
                                            <th class="pb-3">Status</th>
                                            <th class="pb-3 text-right">Total</th>
                                            <th class="pb-3 text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        <?php foreach ($all_orders as $order) : 
                                            $item_count = $order->get_item_count();
                                        ?>
                                            <tr class="hover:bg-gray-50 transition-colors">
                                                <td class="py-4 pl-0">
                                                    <span class="font-bold text-black">#<?php echo esc_html($order->get_order_number()); ?></span>
                                                </td>
                                                <td class="py-4"><?php echo esc_html($order->get_date_created()->format('M d, Y')); ?></td>
                                                <td class="py-4"><?php echo esc_html($item_count); ?> product<?php echo $item_count !== 1 ? 's' : ''; ?></td>
                                                <td class="py-4">
                                                    <span class="px-3 py-1 bg-gray-200 text-gray-800 font-bold text-xs rounded-full">
                                                        <?php echo esc_html(wc_get_order_status_name($order->get_status())); ?>
                                                    </span>
                                                </td>
                                                <td class="py-4 text-right font-bold"><?php echo wp_kses_post($order->get_formatted_order_total()); ?></td>
                                                <td class="py-4 text-center">
                                                    <a href="<?php echo esc_url($order->get_view_order_url()); ?>" 
                                                        class="text-black font-bold hover:underline">View</a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <?php
                        }
                        ?>
                    </div>

                <!-- Addresses Tab -->
                <?php elseif ($active_tab === 'addresses') : ?>
                    <div class="bg-white rounded-lg shadow-md p-8">
                        <h2 class="text-2xl font-bold text-black mb-6 tracking-wider">Shipping & Billing Addresses</h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Billing Address -->
                            <div class="border-2 border-gray-200 rounded-lg p-6">
                                <div class="flex justify-between items-center mb-4">
                                    <h3 class="text-lg font-bold text-black">Billing Address</h3>
                                    <a href="<?php echo esc_url(wc_get_endpoint_url('edit-address/billing', '', wc_get_page_permalink('myaccount'))); ?>"
                                        class="text-sm font-bold text-black hover:text-gray-600">Edit</a>
                                </div>
                                
                                <address class="not-italic text-gray-700 space-y-1">
                                    <?php 
                                    $billing_first_name = get_user_meta($user_id, 'billing_first_name', true);
                                    $billing_last_name = get_user_meta($user_id, 'billing_last_name', true);
                                    $billing_company = get_user_meta($user_id, 'billing_company', true);
                                    $billing_address = get_user_meta($user_id, 'billing_address_1', true);
                                    $billing_city = get_user_meta($user_id, 'billing_city', true);
                                    $billing_state = get_user_meta($user_id, 'billing_state', true);
                                    $billing_postcode = get_user_meta($user_id, 'billing_postcode', true);
                                    $billing_country = get_user_meta($user_id, 'billing_country', true);
                                    $billing_phone = get_user_meta($user_id, 'billing_phone', true);
                                    
                                    if ($billing_first_name || $billing_last_name) {
                                        echo '<div><strong>' . esc_html($billing_first_name . ' ' . $billing_last_name) . '</strong></div>';
                                    }
                                    if ($billing_company) echo '<div>' . esc_html($billing_company) . '</div>';
                                    if ($billing_address) echo '<div>' . esc_html($billing_address) . '</div>';
                                    if ($billing_city || $billing_postcode) {
                                        echo '<div>' . esc_html($billing_city . ' ' . $billing_postcode) . '</div>';
                                    }
                                    if ($billing_country) {
                                        $countries = WC()->countries->get_countries();
                                        echo '<div>' . esc_html($countries[$billing_country] ?? $billing_country) . '</div>';
                                    }
                                    if ($billing_phone) echo '<div><strong>Phone:</strong> ' . esc_html($billing_phone) . '</div>';
                                    ?>
                                </address>
                                
                                <?php if (!$billing_first_name && !$billing_last_name) : ?>
                                    <p class="text-gray-600 italic">No billing address set</p>
                                <?php endif; ?>
                            </div>

                            <!-- Shipping Address -->
                            <div class="border-2 border-gray-200 rounded-lg p-6">
                                <div class="flex justify-between items-center mb-4">
                                    <h3 class="text-lg font-bold text-black">Shipping Address</h3>
                                    <a href="<?php echo esc_url(wc_get_endpoint_url('edit-address/shipping', '', wc_get_page_permalink('myaccount'))); ?>"
                                        class="text-sm font-bold text-black hover:text-gray-600">Edit</a>
                                </div>
                                
                                <address class="not-italic text-gray-700 space-y-1">
                                    <?php 
                                    $shipping_first_name = get_user_meta($user_id, 'shipping_first_name', true);
                                    $shipping_last_name = get_user_meta($user_id, 'shipping_last_name', true);
                                    $shipping_company = get_user_meta($user_id, 'shipping_company', true);
                                    $shipping_address = get_user_meta($user_id, 'shipping_address_1', true);
                                    $shipping_city = get_user_meta($user_id, 'shipping_city', true);
                                    $shipping_state = get_user_meta($user_id, 'shipping_state', true);
                                    $shipping_postcode = get_user_meta($user_id, 'shipping_postcode', true);
                                    $shipping_country = get_user_meta($user_id, 'shipping_country', true);
                                    
                                    if ($shipping_first_name || $shipping_last_name) {
                                        echo '<div><strong>' . esc_html($shipping_first_name . ' ' . $shipping_last_name) . '</strong></div>';
                                    }
                                    if ($shipping_company) echo '<div>' . esc_html($shipping_company) . '</div>';
                                    if ($shipping_address) echo '<div>' . esc_html($shipping_address) . '</div>';
                                    if ($shipping_city || $shipping_postcode) {
                                        echo '<div>' . esc_html($shipping_city . ' ' . $shipping_postcode) . '</div>';
                                    }
                                    if ($shipping_country) {
                                        $countries = WC()->countries->get_countries();
                                        echo '<div>' . esc_html($countries[$shipping_country] ?? $shipping_country) . '</div>';
                                    }
                                    ?>
                                </address>
                                
                                <?php if (!$shipping_first_name && !$shipping_last_name) : ?>
                                    <p class="text-gray-600 italic">No shipping address set</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                <!-- Profile/Edit Account Tab -->
                <?php elseif ($active_tab === 'profile') : ?>
                    <div class="bg-white rounded-lg shadow-md p-8">
                        <h2 class="text-2xl font-bold text-black mb-8 tracking-wider">Edit Profile</h2>
                        
                        <form method="POST" class="max-w-xl">
                            <?php wp_nonce_field('zarvan_update_profile', 'profile_nonce'); ?>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label class="block font-bold text-sm text-gray-700 mb-2 tracking-wide">First Name</label>
                                    <input type="text" name="first_name" value="<?php echo esc_attr($current_user->first_name); ?>"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-black">
                                </div>
                                <div>
                                    <label class="block font-bold text-sm text-gray-700 mb-2 tracking-wide">Last Name</label>
                                    <input type="text" name="last_name" value="<?php echo esc_attr($current_user->last_name); ?>"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-black">
                                </div>
                            </div>

                            <div class="mb-6">
                                <label class="block font-bold text-sm text-gray-700 mb-2 tracking-wide">Email Address</label>
                                <input type="email" value="<?php echo esc_attr($current_user->user_email); ?>"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100 cursor-not-allowed" disabled>
                                <p class="text-xs text-gray-600 mt-1">Email cannot be changed from here. <a href="<?php echo esc_url(wp_lostpassword_url()); ?>" class="font-bold">Manage password</a></p>
                            </div>

                            <div class="mb-6">
                                <label class="block font-bold text-sm text-gray-700 mb-2 tracking-wide">Bio</label>
                                <textarea name="bio" rows="4"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-black"
                                    placeholder="Tell us about yourself..."><?php echo esc_textarea($current_user->description); ?></textarea>
                            </div>

                            <button type="submit" name="update_profile" 
                                class="bg-black text-white font-bold py-3 px-8 rounded-lg hover:bg-gray-900 transition-colors tracking-wide uppercase text-sm">
                                Save Changes
                            </button>
                        </form>
                    </div>

                <?php endif; ?>

            </section>
        </div>

    </div>
</main>

<?php get_footer(); ?>
