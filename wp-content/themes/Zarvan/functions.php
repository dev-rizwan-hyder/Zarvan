<?php
/**
 * Zarvan Theme Functions
 */

// Initialize session if not already started
if (!session_id()) {
    session_start();
}

function zarvan_theme_setup()
{
    // Enable featured images for your portfolio items
    add_theme_support('post-thumbnails');
    // Let WordPress manage the <title> tag in the head
    add_theme_support('title-tag');
    // Switch default core markup for search form, comment form, etc. to output valid HTML5
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
    // Add WooCommerce support
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
}
add_action('after_setup_theme', 'zarvan_theme_setup');

function zarvan_enqueue_scripts()
{
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Arimo:ital,wght@0,400..700;1,400..700&display=swap', array(), null);
    // 1. Tailwind (External CDN)
    wp_enqueue_script('tailwind-cdn', 'https://cdn.tailwindcss.com', array(), null, false);

    wp_add_inline_script('tailwind-cdn', "
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        topBarGold: '#8b6e3d',
                        weboGreen: '#00a859',
                        weboBlue: '#0054a6',
                        weboOrange: '#ff6600'
                    },
                    backgroundImage: {
                        'btn-gradient': 'linear-gradient(90deg, #0054a6 0%, #00a859 100%)'
                    }
                }
            }
        };
    ", 'after');

    // 1.1 Font Awesome
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css', array(), '6.5.1');

    // 2. Theme CSS and JS
    $main_css_path = get_template_directory() . '/assets/css/main.css';
    $main_js_path = get_template_directory() . '/assets/js/main.js';
    $style_css_path = get_stylesheet_directory() . '/style.css';

    $main_css_version = file_exists($main_css_path) ? (string) filemtime($main_css_path) : null;
    $main_js_version = file_exists($main_js_path) ? (string) filemtime($main_js_path) : null;
    $style_css_version = file_exists($style_css_path) ? (string) filemtime($style_css_path) : null;

    wp_enqueue_style('theme-main-css', get_template_directory_uri() . '/assets/css/main.css', array(), $main_css_version);
    wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', array(), null);
    wp_enqueue_style('animate-css', 'https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css', array(), '4.1.1');

    // 3. Main Theme style.css
    wp_enqueue_style('main-styles', get_stylesheet_uri(), array(), $style_css_version);
    
    // 3.1 Add to Cart Feedback CSS
    $add_to_cart_feedback_css_path = get_template_directory() . '/assets/css/add-to-cart-feedback.css';
    $add_to_cart_feedback_css_version = file_exists($add_to_cart_feedback_css_path) ? (string) filemtime($add_to_cart_feedback_css_path) : null;
    wp_enqueue_style('add-to-cart-feedback-css', get_template_directory_uri() . '/assets/css/add-to-cart-feedback.css', array(), $add_to_cart_feedback_css_version);

    // 3.2 Login Page CSS
    $login_css_path = get_template_directory() . '/assets/css/login.css';
    $login_css_version = file_exists($login_css_path) ? (string) filemtime($login_css_path) : null;
    wp_enqueue_style('login-css', get_template_directory_uri() . '/assets/css/login.css', array(), $login_css_version);

    // 3.3 Account Page CSS
    $account_css_path = get_template_directory() . '/assets/css/account.css';
    $account_css_version = file_exists($account_css_path) ? (string) filemtime($account_css_path) : null;
    wp_enqueue_style('account-css', get_template_directory_uri() . '/assets/css/account.css', array(), $account_css_version);

    // 4. Custom JavaScript
    wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), null, true);
    wp_enqueue_script('main-js', get_template_directory_uri() . '/assets/js/main.js', array('swiper-js'), $main_js_version, true);
    
    // 5. Hero Section Script (video playback + scroll down button)
    $hero_section_js_path = get_template_directory() . '/assets/js/hero-section.js';
    $hero_section_js_version = file_exists($hero_section_js_path) ? (string) filemtime($hero_section_js_path) : null;
    wp_enqueue_script('hero-section-js', get_template_directory_uri() . '/assets/js/hero-section.js', array(), $hero_section_js_version, true);
    
    // 6. Scroll to Top Button Script
    $scroll_to_top_js_path = get_template_directory() . '/assets/js/scroll-to-top.js';
    $scroll_to_top_js_version = file_exists($scroll_to_top_js_path) ? (string) filemtime($scroll_to_top_js_path) : null;
    wp_enqueue_script('scroll-to-top-js', get_template_directory_uri() . '/assets/js/scroll-to-top.js', array(), $scroll_to_top_js_version, true);
    
    // 7. Add to Cart Feedback Script
    $add_to_cart_feedback_js_path = get_template_directory() . '/assets/js/add-to-cart-feedback.js';
    $add_to_cart_feedback_js_version = file_exists($add_to_cart_feedback_js_path) ? (string) filemtime($add_to_cart_feedback_js_path) : null;
    wp_enqueue_script('add-to-cart-feedback-js', get_template_directory_uri() . '/assets/js/add-to-cart-feedback.js', array(), $add_to_cart_feedback_js_version, true);
    
    // 8. Cart AJAX Handler Script
    $cart_ajax_js_path = get_template_directory() . '/assets/js/cart-ajax.js';
    $cart_ajax_js_version = file_exists($cart_ajax_js_path) ? (string) filemtime($cart_ajax_js_path) : null;
    wp_enqueue_script('cart-ajax-js', get_template_directory_uri() . '/assets/js/cart-ajax.js', array(), $cart_ajax_js_version, true);
    
    // 9. Cart Page Handler Script
    $cart_page_js_path = get_template_directory() . '/assets/js/cart-page.js';
    $cart_page_js_version = file_exists($cart_page_js_path) ? (string) filemtime($cart_page_js_path) : null;
    wp_enqueue_script('cart-page-js', get_template_directory_uri() . '/assets/js/cart-page.js', array(), $cart_page_js_version, true);
}
add_action('wp_enqueue_scripts', 'zarvan_enqueue_scripts');

// Flush rewrite rules on theme activation
function zarvan_on_theme_activation()
{
    flush_rewrite_rules(true);
}
add_action('after_switch_theme', 'zarvan_on_theme_activation');

// Force product rewrite rules on every page load (low priority)
function zarvan_ensure_rewrite_rules()
{
    if (class_exists('WooCommerce')) {
        // Check if rewrite rules are properly set
        $rules = get_option('rewrite_rules');
        if (empty($rules) || !preg_match('/product/i', maybe_serialize($rules))) {
            flush_rewrite_rules(false);
        }
    }
}
add_action('init', 'zarvan_ensure_rewrite_rules', 20);

// Add admin menu for rewrite flushing
function zarvan_add_admin_menu()
{
    add_menu_page(
        'Zarvan Flush',
        'Zarvan Flush',
        'manage_options',
        'zarvan_flush',
        'zarvan_flush_page_callback',
        'dashicons-admin-settings',
        99
    );
    
    // Add COD Orders menu
    add_menu_page(
        'COD Orders',
        'COD Orders',
        'manage_options',
        'zarvan_cod_orders',
        'zarvan_cod_orders_page_callback',
        'dashicons-cart',
        98
    );
}
add_action('admin_menu', 'zarvan_add_admin_menu');

/**
 * COD Orders Management Page Callback
 */
function zarvan_cod_orders_page_callback()
{
    if (!current_user_can('manage_options')) {
        wp_die('You do not have permission to access this page');
    }
    
    global $wpdb;
    $table_name = $wpdb->prefix . 'zarvan_cod_orders';
    
    // Handle order status update
    if (isset($_POST['update_order_status']) && isset($_POST['order_id']) && isset($_POST['_wpnonce'])) {
        if (wp_verify_nonce($_POST['_wpnonce'], 'zarvan_update_order_status')) {
            $order_id = sanitize_text_field($_POST['order_id']);
            $new_status = sanitize_text_field($_POST['order_status']);
            $allowed_statuses = ['pending', 'processing', 'completed', 'cancelled'];
            
            if (in_array($new_status, $allowed_statuses)) {
                $wpdb->update(
                    $table_name,
                    ['order_status' => $new_status],
                    ['order_id' => $order_id],
                    ['%s'],
                    ['%s']
                );
                echo '<div class="notice notice-success is-dismissible"><p>Order status updated successfully!</p></div>';
            }
        }
    }
    
    // Get filters
    $search = isset($_GET['search']) ? sanitize_text_field($_GET['search']) : '';
    $status_filter = isset($_GET['status']) ? sanitize_text_field($_GET['status']) : '';
    $paged = isset($_GET['paged']) ? max(1, intval($_GET['paged'])) : 1;
    $per_page = 20;
    
    // Build query
    $where = '1=1';
    if (!empty($search)) {
        $search_term = '%' . $wpdb->esc_like($search) . '%';
        $where .= $wpdb->prepare(" AND (order_id LIKE %s OR email LIKE %s OR phone LIKE %s)", $search_term, $search_term, $search_term);
    }
    if (!empty($status_filter)) {
        $where .= $wpdb->prepare(" AND order_status = %s", $status_filter);
    }
    
    // Get total orders
    $total = $wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE $where");
    
    // Get orders for current page
    $offset = ($paged - 1) * $per_page;
    $orders = $wpdb->get_results("SELECT * FROM $table_name WHERE $where ORDER BY created_at DESC LIMIT $offset, $per_page");
    
    $total_pages = ceil($total / $per_page);
    ?>
    
    <div class="wrap">
        <h1 class="wp-heading-inline">
            <i class="fa fa-shopping-cart"></i> COD Orders Management
        </h1>
        
        <!-- Filters and Search -->
        <div style="margin-top: 20px; padding: 15px; background: #f5f5f5; border-radius: 4px;">
            <form method="GET" action="">
                <input type="hidden" name="page" value="zarvan_cod_orders">
                
                <div style="display: flex; gap: 15px; flex-wrap: wrap; align-items: flex-end;">
                    <div>
                        <label for="search" style="display: block; margin-bottom: 5px; font-weight: bold;">Search</label>
                        <input type="text" id="search" name="search" placeholder="Order ID, Email, Phone..." value="<?php echo esc_attr($search); ?>" style="padding: 8px; width: 250px; border: 1px solid #ccc; border-radius: 4px;">
                    </div>
                    
                    <div>
                        <label for="status" style="display: block; margin-bottom: 5px; font-weight: bold;">Status</label>
                        <select id="status" name="status" style="padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                            <option value="">All Statuses</option>
                            <option value="pending" <?php selected($status_filter, 'pending'); ?>>Pending</option>
                            <option value="processing" <?php selected($status_filter, 'processing'); ?>>Processing</option>
                            <option value="completed" <?php selected($status_filter, 'completed'); ?>>Completed</option>
                            <option value="cancelled" <?php selected($status_filter, 'cancelled'); ?>>Cancelled</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="button button-primary">Filter</button>
                    <a href="<?php echo esc_url(admin_url('admin.php?page=zarvan_cod_orders')); ?>" class="button">Clear</a>
                </div>
            </form>
        </div>
        
        <!-- Orders Table -->
        <table class="wp-list-table widefat fixed striped" style="margin-top: 20px;">
            <thead>
                <tr>
                    <th width="12%">Order ID</th>
                    <th width="15%">Customer</th>
                    <th width="12%">Email</th>
                    <th width="10%">Phone</th>
                    <th width="10%">Total</th>
                    <th width="10%">Status</th>
                    <th width="15%">Date</th>
                    <th width="16%">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 30px;">
                            <p style="color: #999;">No orders found</p>
                        </td>
                    </tr>
                <?php else:
                    foreach ($orders as $order):
                        $status_colors = [
                            'pending' => '#fff3cd',
                            'processing' => '#d1ecf1',
                            'completed' => '#d4edda',
                            'cancelled' => '#f8d7da'
                        ];
                        $bg_color = $status_colors[$order->order_status] ?? '#fff';
                        ?>
                        <tr>
                            <td><strong><?php echo esc_html($order->order_id); ?></strong></td>
                            <td><?php echo esc_html($order->first_name . ' ' . $order->last_name); ?></td>
                            <td><a href="mailto:<?php echo esc_attr($order->email); ?>"><?php echo esc_html($order->email); ?></a></td>
                            <td><a href="tel:<?php echo esc_attr($order->phone); ?>"><?php echo esc_html($order->phone); ?></a></td>
                            <td><strong>Rs<?php echo number_format($order->total, 2); ?></strong></td>
                            <td>
                                <span style="background-color: <?php echo esc_attr($bg_color); ?>; padding: 5px 10px; border-radius: 4px; font-weight: bold; text-transform: capitalize;">
                                    <?php echo esc_html($order->order_status); ?>
                                </span>
                            </td>
                            <td><?php echo esc_html(date('d M Y, H:i', strtotime($order->created_at))); ?></td>
                            <td>
                                <button class="button button-small view-order-details" data-order-id="<?php echo esc_attr($order->order_id); ?>" style="margin-right: 5px;">View</button>
                                <button class="button button-small update-order-status" data-order-id="<?php echo esc_attr($order->order_id); ?>">Update Status</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
        
        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
            <div class="tablenav bottom" style="margin-top: 20px;">
                <div class="tablenav-pages">
                    <?php echo paginate_links([
                        'base' => add_query_arg('paged', '%#%'),
                        'format' => '',
                        'prev_text' => '&laquo;',
                        'next_text' => '&raquo;',
                        'total' => $total_pages,
                        'current' => $paged,
                        'add_args' => array_filter([
                            'search' => $search ? $search : false,
                            'status' => $status_filter ? $status_filter : false
                        ])
                    ]); ?>
                </div>
                <p style="text-align: right; color: #999;">Showing <?php echo min($offset + 1, $total); ?> - <?php echo min($offset + $per_page, $total); ?> of <?php echo $total; ?> orders</p>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Order Details Modal -->
    <div id="order-details-modal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.7); z-index: 10000; overflow-y: auto;">
        <div style="background: white; margin: 50px auto; padding: 30px; border-radius: 8px; max-width: 800px; width: 90%;">
            <button onclick="document.getElementById('order-details-modal').style.display='none'" style="float: right; background: none; border: none; font-size: 24px; cursor: pointer;">&times;</button>
            <h2>Order Details</h2>
            <div id="order-details-content" style="margin-top: 20px;"></div>
        </div>
    </div>
    
    <!-- Update Status Modal -->
    <div id="update-status-modal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.7); z-index: 10000;">
        <div style="background: white; margin: 50px auto; padding: 30px; border-radius: 8px; max-width: 600px; width: 90%;">
            <button onclick="document.getElementById('update-status-modal').style.display='none'" style="float: right; background: none; border: none; font-size: 24px; cursor: pointer;">&times;</button>
            <h2>Update Order Status</h2>
            <form method="POST" style="margin-top: 20px;">
                <input type="hidden" name="order_id" id="update-order-id">
                <?php wp_nonce_field('zarvan_update_order_status'); ?>
                
                <label for="order_status" style="display: block; margin-bottom: 10px; font-weight: bold;">Status</label>
                <select name="order_status" id="order_status" style="width: 100%; padding: 10px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 4px;">
                    <option value="pending">Pending</option>
                    <option value="processing">Processing</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
                
                <button type="submit" name="update_order_status" class="button button-primary">Update Status</button>
            </form>
        </div>
    </div>
    
    <script>
        document.querySelectorAll('.view-order-details').forEach(btn => {
            btn.addEventListener('click', function() {
                const orderId = this.dataset.orderId;
                fetch('<?php echo esc_url(admin_url('admin-ajax.php')); ?>?action=zarvan_get_order_details&order_id=' + orderId)
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            document.getElementById('order-details-content').innerHTML = data.data;
                            document.getElementById('order-details-modal').style.display = 'block';
                        }
                    });
            });
        });
        
        document.querySelectorAll('.update-order-status').forEach(btn => {
            btn.addEventListener('click', function() {
                document.getElementById('update-order-id').value = this.dataset.orderId;
                document.getElementById('update-status-modal').style.display = 'block';
            });
        });
    </script>
    <?php
}

/**
 * AJAX endpoint to get order details
 */
function zarvan_get_order_details()
{
    if (!current_user_can('manage_options')) {
        wp_send_json_error('You do not have permission');
    }
    
    global $wpdb;
    $table_name = $wpdb->prefix . 'zarvan_cod_orders';
    $order_id = isset($_GET['order_id']) ? sanitize_text_field($_GET['order_id']) : '';
    
    $order = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE order_id = %s", $order_id));
    
    if (!$order) {
        wp_send_json_error('Order not found');
    }
    
    $cart_items = json_decode($order->cart_items, true);
    
    $html = '<table style="width: 100%; border-collapse: collapse;">';
    $html .= '<tr style="background: #f5f5f5; border-bottom: 1px solid #ddd;">';
    $html .= '<td style="padding: 10px;"><strong>Order ID:</strong></td>';
    $html .= '<td style="padding: 10px;">' . esc_html($order->order_id) . '</td>';
    $html .= '</tr>';
    
    $html .= '<tr style="border-bottom: 1px solid #ddd;">';
    $html .= '<td style="padding: 10px;"><strong>Customer:</strong></td>';
    $html .= '<td style="padding: 10px;">' . esc_html($order->first_name . ' ' . $order->last_name) . '</td>';
    $html .= '</tr>';
    
    $html .= '<tr style="background: #f5f5f5; border-bottom: 1px solid #ddd;">';
    $html .= '<td style="padding: 10px;"><strong>Email:</strong></td>';
    $html .= '<td style="padding: 10px;"><a href="mailto:' . esc_attr($order->email) . '">' . esc_html($order->email) . '</a></td>';
    $html .= '</tr>';
    
    $html .= '<tr style="border-bottom: 1px solid #ddd;">';
    $html .= '<td style="padding: 10px;"><strong>Phone:</strong></td>';
    $html .= '<td style="padding: 10px;"><a href="tel:' . esc_attr($order->phone) . '">' . esc_html($order->phone) . '</a></td>';
    $html .= '</tr>';
    
    $html .= '<tr style="background: #f5f5f5; border-bottom: 1px solid #ddd;">';
    $html .= '<td style="padding: 10px;"><strong>Address:</strong></td>';
    $html .= '<td style="padding: 10px;">' . esc_html($order->address . ', ' . $order->city . ' - ' . $order->postal_code) . '</td>';
    $html .= '</tr>';
    
    $html .= '<tr style="border-bottom: 1px solid #ddd;">';
    $html .= '<td style="padding: 10px;"><strong>Status:</strong></td>';
    $html .= '<td style="padding: 10px; text-transform: capitalize;"><strong>' . esc_html($order->order_status) . '</strong></td>';
    $html .= '</tr>';
    
    $html .= '<tr style="background: #f5f5f5; border-bottom: 1px solid #ddd;">';
    $html .= '<td colspan="2" style="padding: 10px;"><strong>Order Items</strong></td>';
    $html .= '</tr>';
    
    foreach ($cart_items as $item) {
        $html .= '<tr style="border-bottom: 1px solid #ddd;">';
        $html .= '<td style="padding: 10px;">' . esc_html($item['product_name']) . ' (x' . intval($item['quantity']) . ')</td>';
        $html .= '<td style="padding: 10px; text-align: right;">Rs' . number_format($item['line_total'], 2) . '</td>';
        $html .= '</tr>';
    }
    
    $html .= '<tr style="background: #f9f9f9; border-bottom: 2px solid #333; font-weight: bold;">';
    $html .= '<td style="padding: 10px;">Total:</td>';
    $html .= '<td style="padding: 10px; text-align: right;">Rs' . number_format($order->total, 2) . '</td>';
    $html .= '</tr>';
    
    if (!empty($order->order_notes)) {
        $html .= '<tr style="background: #fffacd; border-bottom: 1px solid #ddd;">';
        $html .= '<td colspan="2" style="padding: 10px;"><strong>Notes:</strong> ' . nl2br(esc_html($order->order_notes)) . '</td>';
        $html .= '</tr>';
    }
    
    $html .= '</table>';
    
    wp_send_json_success($html);
}
add_action('wp_ajax_zarvan_get_order_details', 'zarvan_get_order_details');

function zarvan_flush_page_callback()
{
    if (!current_user_can('manage_options')) {
        wp_die('You do not have permission to access this page');
    }

    if (isset($_POST['zarvan_flush_nonce'])) {
        if (wp_verify_nonce($_POST['zarvan_flush_nonce'], 'zarvan_flush_action')) {
            // Flush rewrite rules hard
            global $wp_rewrite;
            $wp_rewrite->flush_rules(true);
            
            echo '<div class="notice notice-success is-dismissible"><p><strong>Success!</strong> Rewrite rules have been flushed. Product pages should now work correctly.</p></div>';
        }
    }
    ?>
    <div class="wrap">
        <h1>Zarvan Theme - Fix Product Pages</h1>
        <p>If product pages are showing 404 errors, click the button below to fix them.</p>
        <form method="post">
            <?php wp_nonce_field('zarvan_flush_action', 'zarvan_flush_nonce'); ?>
            <button type="submit" class="button button-primary button-large">Fix Product Pages Now</button>
        </form>
    </div>
    <?php
}

/**
 * AJAX: Add Product to Cart
 */
function zarvan_add_to_cart()
{
    check_ajax_referer('zarvan_nonce', 'nonce');
    
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']) ?: 1;

    if ($product_id > 0) {
        WC()->cart->add_to_cart($product_id, $quantity);
        
        wp_send_json_success(array(
            'message' => 'Product added to cart',
            'cart_count' => WC()->cart->get_cart_contents_count(),
            'cart_total' => WC()->cart->get_total(),
            'cart_subtotal' => WC()->cart->get_cart_subtotal(),
            'cart_contents' => WC()->cart->get_cart()
        ));
    } else {
        wp_send_json_error(array('message' => 'Invalid product ID'));
    }
}
add_action('wp_ajax_add_to_cart', 'zarvan_add_to_cart');
add_action('wp_ajax_nopriv_add_to_cart', 'zarvan_add_to_cart');

/**
 * AJAX: Update Cart Item Quantity
 */
function zarvan_update_cart_item()
{
    check_ajax_referer('zarvan_nonce', 'nonce');
    
    $cart_item_key = sanitize_text_field($_POST['cart_item_key']);
    $quantity = intval($_POST['quantity']);

    if ($quantity > 0) {
        WC()->cart->set_quantity($cart_item_key, $quantity, true);
        
        // Get updated cart data
        $cart_item = WC()->cart->get_cart_item($cart_item_key);
        $product = $cart_item['data'];
        $product_price = $product->get_price();
        $item_total = $quantity * $product_price;
        
        wp_send_json_success(array(
            'message' => 'Cart updated',
            'cart_count' => WC()->cart->get_cart_contents_count(),
            'cart_total' => WC()->cart->get_total(),
            'cart_subtotal' => WC()->cart->get_cart_subtotal(),
            'item_total' => wc_price($item_total),
            'quantity' => $quantity
        ));
    } else {
        wp_send_json_error(array('message' => 'Invalid quantity'));
    }
}
add_action('wp_ajax_zarvan_update_cart_item', 'zarvan_update_cart_item');
add_action('wp_ajax_nopriv_zarvan_update_cart_item', 'zarvan_update_cart_item');

/**
 * AJAX: Remove Cart Item
 */
function zarvan_remove_cart_item()
{
    check_ajax_referer('zarvan_nonce', 'nonce');
    
    $cart_item_key = sanitize_text_field($_POST['cart_item_key']);

    WC()->cart->remove_cart_item($cart_item_key);
    
    wp_send_json_success(array(
        'message' => 'Item removed from cart',
        'cart_count' => WC()->cart->get_cart_contents_count(),
        'cart_total' => WC()->cart->get_total(),
        'cart_subtotal' => WC()->cart->get_cart_subtotal(),
        'is_empty' => WC()->cart->is_empty()
    ));
}
add_action('wp_ajax_zarvan_remove_cart_item', 'zarvan_remove_cart_item');
add_action('wp_ajax_nopriv_zarvan_remove_cart_item', 'zarvan_remove_cart_item');

/**
 * AJAX: Refresh Cart Items
 */
function zarvan_refresh_cart_items()
{
    check_ajax_referer('zarvan_nonce', 'nonce');
    
    $cart_items = WC()->cart->get_cart();
    ob_start();
    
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
                <div class="pb-4 mb-4 border-b border-gray-200 last:border-b-0" data-cart-item-key="<?php echo esc_attr($cart_item_key); ?>">
                    <div class="flex gap-4 mb-3">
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
        echo '<p class="text-center text-gray-400 py-8">Your cart is empty</p>';
    }
    
    $items_html = ob_get_clean();
    
    wp_send_json_success(array(
        'items_html' => $items_html,
        'cart_count' => WC()->cart->get_cart_contents_count(),
        'subtotal' => WC()->cart->get_cart_subtotal(),
        'total' => WC()->cart->get_total()
    ));
}
add_action('wp_ajax_zarvan_refresh_cart_items', 'zarvan_refresh_cart_items');
add_action('wp_ajax_nopriv_zarvan_refresh_cart_items', 'zarvan_refresh_cart_items');

/**
 * Enqueue AJAX Nonce
 */
function zarvan_enqueue_ajax_nonce()
{
    wp_localize_script('main-js', 'zarvanAjax', array(
        'nonce' => wp_create_nonce('zarvan_nonce'),
        'ajaxurl' => admin_url('admin-ajax.php')
    ));
}
add_action('wp_enqueue_scripts', 'zarvan_enqueue_ajax_nonce');

/**
 * Create Login Page if it doesn't exist
 */
function zarvan_create_login_page()
{
    // Check if login page already exists
    $login_page = get_page_by_path('login');
    
    if (!$login_page) {
        $page_data = array(
            'post_type'    => 'page',
            'post_title'   => 'Login',
            'post_name'    => 'login',
            'post_status'  => 'publish',
            'post_content' => '[login_page]', // Placeholder content
        );
        
        $page_id = wp_insert_post($page_data);
        
        // Set the page template to page-login.php
        if ($page_id && !is_wp_error($page_id)) {
            update_post_meta($page_id, '_wp_page_template', 'page-login.php');
        }
    }
}
add_action('after_switch_theme', 'zarvan_create_login_page');

/**
 * Redirect login page to custom login template
 */
function zarvan_redirect_wp_login()
{
    if (is_page('login') && !is_user_logged_in()) {
        // The page-login.php template handles the login
        return;
    }
}
add_action('template_redirect', 'zarvan_redirect_wp_login');

/**
 * Handle custom login processing
 */
function zarvan_process_custom_login()
{
    if ('POST' === $_SERVER['REQUEST_METHOD']) {
        if (isset($_POST['log']) && isset($_POST['pwd'])) {
            // WordPress will handle the login via wp-login.php
            return;
        }
    }
}
add_action('init', 'zarvan_process_custom_login');

/**
 * Create Account Page if it doesn't exist
 */
function zarvan_create_account_page()
{
    // Check if account page already exists
    $account_page = get_page_by_path('account');
    
    if (!$account_page) {
        $page_data = array(
            'post_type'    => 'page',
            'post_title'   => 'My Account',
            'post_name'    => 'account',
            'post_status'  => 'publish',
            'post_content' => 'My Account Dashboard',
        );
        
        $page_id = wp_insert_post($page_data);
        
        // Set the page template to page-account.php
        if ($page_id && !is_wp_error($page_id)) {
            update_post_meta($page_id, '_wp_page_template', 'page-account.php');
        }
    }
    
    // Flush rewrite rules to ensure the page is accessible
    flush_rewrite_rules(false);
}
add_action('after_switch_theme', 'zarvan_create_account_page');

/**
 * Create account page on every page load if it doesn't exist
 */
function zarvan_ensure_account_page()
{
    if (is_admin()) return;
    
    // Only check once per hour using a transient
    if (get_transient('zarvan_account_page_checked')) return;
    
    // Check if account page exists
    $account_page = get_page_by_path('account');
    
    if (!$account_page) {
        zarvan_create_account_page();
    }
    
    // Set transient for 1 hour
    set_transient('zarvan_account_page_checked', true, HOUR_IN_SECONDS);
}
add_action('wp', 'zarvan_ensure_account_page');

/**
 * Add admin notice if account page doesn't exist
 */
function zarvan_check_account_page_admin_notice()
{
    if (!is_admin()) return;
    if (!current_user_can('manage_options')) return;
    
    // Only on dashboard
    $screen = get_current_screen();
    if ($screen->id !== 'dashboard') return;
    
    $account_page = get_page_by_path('account');
    
    if (!$account_page) {
        ?>
        <div class="notice notice-warning is-dismissible">
            <p><strong>Zarvan Theme:</strong> The 'My Account' page is missing. <a href="<?php echo esc_url(add_query_arg('zarvan_action', 'create_account_page', admin_url('admin.php'))); ?>">Create it now</a></p>
        </div>
        <?php
    }
}
add_action('admin_notices', 'zarvan_check_account_page_admin_notice');

/**
 * Handle admin actions for creating pages
 */
function zarvan_handle_admin_actions()
{
    if (!is_admin()) return;
    if (!current_user_can('manage_options')) return;
    
    if (isset($_GET['zarvan_action']) && $_GET['zarvan_action'] === 'create_account_page') {
        check_admin_referer('zarvan_admin_action');
        zarvan_create_account_page();
        wp_redirect(admin_url('dashboard.php?page_created=account'));
        exit;
    }
    
    if (isset($_GET['zarvan_action']) && $_GET['zarvan_action'] === 'create_checkout_page') {
        check_admin_referer('zarvan_admin_action');
        zarvan_create_checkout_page();
        wp_redirect(admin_url('dashboard.php?page_created=checkout'));
        exit;
    }
}
add_action('admin_init', 'zarvan_handle_admin_actions');

/**
 * Update User Profile
 */
function zarvan_update_user_profile()
{
    if ('POST' === $_SERVER['REQUEST_METHOD'] && isset($_POST['update_profile'])) {
        // Verify nonce
        if (!isset($_POST['profile_nonce']) || !wp_verify_nonce($_POST['profile_nonce'], 'zarvan_update_profile')) {
            wp_die('Security check failed');
        }

        // Check if user is logged in
        if (!is_user_logged_in()) {
            return;
        }

        $user_id = get_current_user_id();
        
        // Update user data
        $result = wp_update_user(array(
            'ID' => $user_id,
            'first_name' => sanitize_text_field($_POST['first_name'] ?? ''),
            'last_name' => sanitize_text_field($_POST['last_name'] ?? ''),
            'description' => sanitize_textarea_field($_POST['bio'] ?? ''),
        ));

        // Redirect back with success message
        if (!is_wp_error($result)) {
            wp_redirect(add_query_arg('profile_updated', '1', get_permalink(get_the_ID())));
            exit;
        }
    }
}
add_action('init', 'zarvan_update_user_profile');

/**
 * Create Checkout Page if it doesn't exist
 */
function zarvan_create_checkout_page()
{
    // Check if checkout page already exists
    $checkout_page = get_page_by_path('checkout');
    
    if (!$checkout_page) {
        $page_data = array(
            'post_type'    => 'page',
            'post_title'   => 'Checkout',
            'post_name'    => 'checkout',
            'post_status'  => 'publish',
            'post_content' => 'Secure Checkout',
        );
        
        $page_id = wp_insert_post($page_data);
        
        // Set the page template to page-checkout.php
        if ($page_id && !is_wp_error($page_id)) {
            update_post_meta($page_id, '_wp_page_template', 'page-checkout.php');
        }
    }
    
    // Flush rewrite rules to ensure the page is accessible
    flush_rewrite_rules(false);
}
add_action('after_switch_theme', 'zarvan_create_checkout_page');

/**
 * Create checkout page on every page load if it doesn't exist
 */
function zarvan_ensure_checkout_page()
{
    if (is_admin()) return;
    
    // Only check once per hour using a transient
    if (get_transient('zarvan_checkout_page_checked')) return;
    
    // Check if checkout page exists
    $checkout_page = get_page_by_path('checkout');
    
    if (!$checkout_page) {
        zarvan_create_checkout_page();
    }
    
    // Set transient for 1 hour
    set_transient('zarvan_checkout_page_checked', true, HOUR_IN_SECONDS);
}
add_action('wp', 'zarvan_ensure_checkout_page');

/**
 * Add admin notice if checkout page doesn't exist
 */
function zarvan_check_checkout_page_admin_notice()
{
    if (!is_admin()) return;
    if (!current_user_can('manage_options')) return;
    
    // Only on dashboard
    $screen = get_current_screen();
    if ($screen->id !== 'dashboard') return;
    
    $checkout_page = get_page_by_path('checkout');
    
    if (!$checkout_page) {
        ?>
        <div class="notice notice-warning is-dismissible">
            <p><strong>Zarvan Theme:</strong> The 'Checkout' page is missing. <a href="<?php echo esc_url(add_query_arg('zarvan_action', 'create_checkout_page', admin_url('admin.php'))); ?>">Create it now</a></p>
        </div>
        <?php
    }
}
add_action('admin_notices', 'zarvan_check_checkout_page_admin_notice');

/**
 * Custom Easypaisa Payment Gateway
 */


/**
 * Create Payment Voucher Page if it doesn't exist
 */
function zarvan_create_payment_voucher_page()
{
    $voucher_page = get_page_by_path('payment-voucher');
    
    if (!$voucher_page) {
        $page_data = array(
            'post_type'    => 'page',
            'post_title'   => 'Payment Voucher',
            'post_name'    => 'payment-voucher',
            'post_status'  => 'publish',
            'post_content' => 'Payment Details',
        );
        
        $page_id = wp_insert_post($page_data);
        
        if ($page_id && !is_wp_error($page_id)) {
            update_post_meta($page_id, '_wp_page_template', 'page-payment-voucher.php');
        }
    }
    
    flush_rewrite_rules(false);
}
add_action('after_switch_theme', 'zarvan_create_payment_voucher_page');

/**
 * Create Confirmation Page if it doesn't exist
 */
function zarvan_create_confirmation_page()
{
    $confirmation_page = get_page_by_path('confirmation');
    
    if (!$confirmation_page) {
        $page_data = array(
            'post_type'    => 'page',
            'post_title'   => 'Payment Confirmation',
            'post_name'    => 'confirmation',
            'post_status'  => 'publish',
            'post_content' => 'Upload Receipt',
        );
        
        $page_id = wp_insert_post($page_data);
        
        if ($page_id && !is_wp_error($page_id)) {
            update_post_meta($page_id, '_wp_page_template', 'page-confirmation.php');
        }
    }
    
    flush_rewrite_rules(false);
}
add_action('after_switch_theme', 'zarvan_create_confirmation_page');

/**
 * Create Custom COD Orders Table on Theme Activation
 */
function zarvan_create_cod_orders_table()
{
    global $wpdb;
    $table_name = $wpdb->prefix . 'zarvan_cod_orders';
    $charset_collate = $wpdb->get_charset_collate();
    
    // Check if table already exists
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") == $table_name) {
        return;
    }
    
    $sql = "CREATE TABLE $table_name (
        id BIGINT(20) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        order_id VARCHAR(50) NOT NULL UNIQUE,
        first_name VARCHAR(100) NOT NULL,
        last_name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        phone VARCHAR(20) NOT NULL,
        address VARCHAR(255) NOT NULL,
        city VARCHAR(100) NOT NULL,
        postal_code VARCHAR(20) NOT NULL,
        order_notes LONGTEXT,
        cart_items LONGTEXT NOT NULL,
        subtotal DECIMAL(10, 2) NOT NULL,
        tax DECIMAL(10, 2) DEFAULT 0,
        shipping DECIMAL(10, 2) DEFAULT 0,
        total DECIMAL(10, 2) NOT NULL,
        payment_method VARCHAR(50) DEFAULT 'cod',
        order_status VARCHAR(50) DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_order_id (order_id),
        INDEX idx_email (email),
        INDEX idx_status (order_status),
        INDEX idx_created_at (created_at)
    ) $charset_collate;";
    
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}
add_action('after_switch_theme', 'zarvan_create_cod_orders_table');
add_action('wp_loaded', 'zarvan_create_cod_orders_table');

/**
 * Generate Unique Order ID
 */
function zarvan_generate_order_id()
{
    global $wpdb;
    $table_name = $wpdb->prefix . 'zarvan_cod_orders';
    $prefix = 'ORD-';
    $timestamp = date('Ymd');
    $random = strtoupper(substr(md5(time() . rand()), 0, 6));
    $order_id = $prefix . $timestamp . '-' . $random;
    
    // Verify it's unique
    while ($wpdb->get_var($wpdb->prepare("SELECT id FROM $table_name WHERE order_id = %s", $order_id))) {
        $random = strtoupper(substr(md5(time() . rand()), 0, 6));
        $order_id = $prefix . $timestamp . '-' . $random;
    }
    
    return $order_id;
}

/**
 * Process COD Checkout Form
 */
function zarvan_process_cod_checkout()
{
    global $wpdb;
    
    // Verify nonce
    if (!isset($_POST['custom_checkout_nonce_field']) || !wp_verify_nonce($_POST['custom_checkout_nonce_field'], 'custom_checkout_nonce')) {
        wp_send_json_error(['message' => 'Security verification failed']);
    }
    
    // Get form data
    $first_name = isset($_POST['first_name']) ? sanitize_text_field($_POST['first_name']) : '';
    $last_name = isset($_POST['last_name']) ? sanitize_text_field($_POST['last_name']) : '';
    $email = isset($_POST['email']) ? sanitize_email($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? sanitize_text_field($_POST['phone']) : '';
    $address = isset($_POST['address']) ? sanitize_text_field($_POST['address']) : '';
    $city = isset($_POST['city']) ? sanitize_text_field($_POST['city']) : '';
    $postal_code = isset($_POST['postal_code']) ? sanitize_text_field($_POST['postal_code']) : '';
    $order_notes = isset($_POST['notes']) ? sanitize_textarea_field($_POST['notes']) : '';
    $payment_method = isset($_POST['payment_method']) ? sanitize_text_field($_POST['payment_method']) : 'cod';
    $agree_terms = isset($_POST['agree_terms']) ? sanitize_text_field($_POST['agree_terms']) : '';
    
    // Validate required fields
    if (empty($first_name) || empty($last_name) || empty($email) || empty($phone) || 
        empty($address) || empty($city) || empty($postal_code) || empty($agree_terms)) {
        wp_send_json_error(['message' => 'Please fill in all required fields']);
    }
    
    // Validate email
    if (!is_email($email)) {
        wp_send_json_error(['message' => 'Please enter a valid email address']);
    }
    
    // Get cart data
    if (!WC()->cart || WC()->cart->is_empty()) {
        wp_send_json_error(['message' => 'Your cart is empty']);
    }
    
    // Prepare cart items data
    $cart_items = [];
    $cart_subtotal = 0;
    
    foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
        $_product = $cart_item['data'];
        $quantity = $cart_item['quantity'];
        $product_id = $_product->get_id();
        $product_name = $_product->get_name();
        $product_price = $_product->get_price();
        $line_total = $quantity * $product_price;
        
        $cart_items[] = [
            'product_id' => $product_id,
            'product_name' => $product_name,
            'quantity' => $quantity,
            'price' => $product_price,
            'line_total' => $line_total
        ];
        
        $cart_subtotal += $line_total;
    }
    
    // Calculate totals
    $tax = WC()->cart->get_cart_tax();
    $shipping = WC()->cart->get_shipping_total();
    $total = WC()->cart->get_total() ? floatval(WC()->cart->get_total(false)) : ($cart_subtotal + $tax + $shipping);
    
    // Generate unique order ID
    $order_id = zarvan_generate_order_id();
    
    // Prepare table name
    $table_name = $wpdb->prefix . 'zarvan_cod_orders';
    
    // Insert into database
    $inserted = $wpdb->insert(
        $table_name,
        [
            'order_id' => $order_id,
            'first_name' => $first_name,
            'last_name' => $last_name,
            'email' => $email,
            'phone' => $phone,
            'address' => $address,
            'city' => $city,
            'postal_code' => $postal_code,
            'order_notes' => $order_notes,
            'cart_items' => json_encode($cart_items),
            'subtotal' => $cart_subtotal,
            'tax' => $tax,
            'shipping' => $shipping,
            'total' => $total,
            'payment_method' => $payment_method,
            'order_status' => 'pending'
        ],
        [
            '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s',
            '%f', '%f', '%f', '%f', '%s', '%s'
        ]
    );
    
    if ($inserted) {
        // Send admin email notification
        zarvan_send_cod_order_notification($order_id, $first_name, $last_name, $email, $phone, $address, $city, $postal_code, $cart_items, $total);
        
        // Clear cart
        WC()->cart->empty_cart();
        
        // Return success with order ID
        wp_send_json_success([
            'message' => 'Order placed successfully!',
            'order_id' => $order_id,
            'redirect_url' => home_url('/order-confirmation/?order_id=' . urlencode($order_id))
        ]);
    } else {
        wp_send_json_error(['message' => 'Failed to process order. Please try again.']);
    }
}
add_action('wp_ajax_zarvan_process_cod_checkout', 'zarvan_process_cod_checkout');
add_action('wp_ajax_nopriv_zarvan_process_cod_checkout', 'zarvan_process_cod_checkout');

/**
 * Send COD Order Notification Email to Admin
 */
function zarvan_send_cod_order_notification($order_id, $first_name, $last_name, $email, $phone, $address, $city, $postal_code, $cart_items, $total)
{
    $admin_email = get_option('admin_email');
    $site_name = get_bloginfo('name');
    
    $subject = "New COD Order - $order_id - $site_name";
    
    $email_content = "
    <html>
        <body style='font-family: Arial, sans-serif; color: #333;'>
            <div style='max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px;'>
                <h2 style='color: #C04D1B; border-bottom: 3px solid #C04D1B; padding-bottom: 10px;'>New Cash on Delivery Order Received</h2>
                
                <h3 style='color: #333; margin-top: 20px;'>Order Details</h3>
                <table style='width: 100%; border-collapse: collapse;'>
                    <tr style='background-color: #f9f9f9;'>
                        <td style='padding: 10px; border: 1px solid #ddd;'><strong>Order ID:</strong></td>
                        <td style='padding: 10px; border: 1px solid #ddd;'>$order_id</td>
                    </tr>
                    <tr style='background-color: #fff;'>
                        <td style='padding: 10px; border: 1px solid #ddd;'><strong>Order Date:</strong></td>
                        <td style='padding: 10px; border: 1px solid #ddd;'>" . date('Y-m-d H:i:s') . "</td>
                    </tr>
                    <tr style='background-color: #f9f9f9;'>
                        <td style='padding: 10px; border: 1px solid #ddd;'><strong>Status:</strong></td>
                        <td style='padding: 10px; border: 1px solid #ddd;'><span style='background-color: #fff3cd; color: #856404; padding: 5px 10px; border-radius: 4px;'>Pending</span></td>
                    </tr>
                </table>
                
                <h3 style='color: #333; margin-top: 20px;'>Customer Information</h3>
                <table style='width: 100%; border-collapse: collapse;'>
                    <tr style='background-color: #f9f9f9;'>
                        <td style='padding: 10px; border: 1px solid #ddd;'><strong>Name:</strong></td>
                        <td style='padding: 10px; border: 1px solid #ddd;'>$first_name $last_name</td>
                    </tr>
                    <tr style='background-color: #fff;'>
                        <td style='padding: 10px; border: 1px solid #ddd;'><strong>Email:</strong></td>
                        <td style='padding: 10px; border: 1px solid #ddd;'><a href='mailto:$email'>$email</a></td>
                    </tr>
                    <tr style='background-color: #f9f9f9;'>
                        <td style='padding: 10px; border: 1px solid #ddd;'><strong>Phone:</strong></td>
                        <td style='padding: 10px; border: 1px solid #ddd;'><a href='tel:$phone'>$phone</a></td>
                    </tr>
                    <tr style='background-color: #fff;'>
                        <td style='padding: 10px; border: 1px solid #ddd;'><strong>Delivery Address:</strong></td>
                        <td style='padding: 10px; border: 1px solid #ddd;'>$address, $city - $postal_code</td>
                    </tr>
                </table>
                
                <h3 style='color: #333; margin-top: 20px;'>Order Items</h3>
                <table style='width: 100%; border-collapse: collapse;'>
                    <thead>
                        <tr style='background-color: #C04D1B; color: white;'>
                            <th style='padding: 10px; border: 1px solid #ddd; text-align: left;'>Product Name</th>
                            <th style='padding: 10px; border: 1px solid #ddd; text-align: center;'>Quantity</th>
                            <th style='padding: 10px; border: 1px solid #ddd; text-align: right;'>Price</th>
                            <th style='padding: 10px; border: 1px solid #ddd; text-align: right;'>Total</th>
                        </tr>
                    </thead>
                    <tbody>";
    
    foreach ($cart_items as $item) {
        $email_content .= "
                        <tr style='background-color: #f9f9f9;'>
                            <td style='padding: 10px; border: 1px solid #ddd;'>" . esc_html($item['product_name']) . "</td>
                            <td style='padding: 10px; border: 1px solid #ddd; text-align: center;'>" . $item['quantity'] . "</td>
                            <td style='padding: 10px; border: 1px solid #ddd; text-align: right;'>Rs" . number_format($item['price'], 2) . "</td>
                            <td style='padding: 10px; border: 1px solid #ddd; text-align: right;'>Rs" . number_format($item['line_total'], 2) . "</td>
                        </tr>";
    }
    
    $email_content .= "
                    </tbody>
                </table>
                
                <div style='background-color: #f9f9f9; padding: 15px; margin-top: 20px; border-radius: 4px;'>
                    <div style='display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 8px;'>
                        <span><strong>Total Order Value:</strong></span>
                        <span><strong>Rs" . number_format($total, 2) . "</strong></span>
                    </div>
                    <div style='display: flex; justify-content: space-between; font-size: 14px;'>
                        <span><strong>Payment Method:</strong></span>
                        <span><strong>Cash on Delivery (COD)</strong></span>
                    </div>
                </div>
                
                <div style='margin-top: 20px; padding: 15px; background-color: #e8f4f8; border-left: 4px solid #0073aa; border-radius: 4px;'>
                    <p style='margin: 0; color: #0073aa;'><strong>Action Required:</strong></p>
                    <p style='margin: 10px 0 0 0; color: #333;'>Please verify the order and prepare for delivery. Contact the customer if needed.</p>
                </div>
                
                <hr style='margin: 20px 0; border: none; border-top: 1px solid #ddd;'>
                <p style='text-align: center; color: #666; font-size: 12px;'>
                    This is an automated email from $site_name. Please do not reply to this email.
                </p>
            </div>
        </body>
    </html>";
    
    // Set headers for HTML email
    $headers = ['Content-Type: text/html; charset=UTF-8'];
    
    // Send email
    wp_mail($admin_email, $subject, $email_content, $headers);
    
    // Also send customer confirmation email
    zarvan_send_customer_order_confirmation($email, $first_name, $order_id, $cart_items, $total);
}

/**
 * Send Customer Order Confirmation Email
 */
function zarvan_send_customer_order_confirmation($customer_email, $customer_name, $order_id, $cart_items, $total)
{
    $site_name = get_bloginfo('name');
    $admin_email = get_option('admin_email');
    
    $subject = "Order Confirmation - $order_id - $site_name";
    
    $email_content = "
    <html>
        <body style='font-family: Arial, sans-serif; color: #333;'>
            <div style='max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px;'>
                <h2 style='color: #C04D1B; border-bottom: 3px solid #C04D1B; padding-bottom: 10px;'>Order Confirmed!</h2>
                <p style='font-size: 16px; margin: 20px 0;'>Hello <strong>$customer_name</strong>,</p>
                <p style='font-size: 14px; margin: 15px 0;'>Thank you for your order! We've received your order and it will be delivered to your address via Cash on Delivery (COD).</p>
                
                <h3 style='color: #333; margin-top: 20px;'>Order Summary</h3>
                <table style='width: 100%; border-collapse: collapse; margin-bottom: 20px;'>
                    <tr style='background-color: #f9f9f9;'>
                        <td style='padding: 10px; border: 1px solid #ddd;'><strong>Order ID:</strong></td>
                        <td style='padding: 10px; border: 1px solid #ddd;'>$order_id</td>
                    </tr>
                    <tr style='background-color: #fff;'>
                        <td style='padding: 10px; border: 1px solid #ddd;'><strong>Order Date:</strong></td>
                        <td style='padding: 10px; border: 1px solid #ddd;'>" . date('Y-m-d H:i:s') . "</td>
                    </tr>
                    <tr style='background-color: #f9f9f9;'>
                        <td style='padding: 10px; border: 1px solid #ddd;'><strong>Payment Method:</strong></td>
                        <td style='padding: 10px; border: 1px solid #ddd;'>Cash on Delivery</td>
                    </tr>
                </table>
                
                <h3 style='color: #333; margin-top: 20px;'>Items Ordered</h3>
                <table style='width: 100%; border-collapse: collapse; margin-bottom: 20px;'>
                    <thead>
                        <tr style='background-color: #C04D1B; color: white;'>
                            <th style='padding: 10px; border: 1px solid #ddd; text-align: left;'>Product</th>
                            <th style='padding: 10px; border: 1px solid #ddd; text-align: center;'>Quantity</th>
                            <th style='padding: 10px; border: 1px solid #ddd; text-align: right;'>Total</th>
                        </tr>
                    </thead>
                    <tbody>";
    
    foreach ($cart_items as $item) {
        $email_content .= "
                        <tr style='background-color: #f9f9f9;'>
                            <td style='padding: 10px; border: 1px solid #ddd;'>" . esc_html($item['product_name']) . "</td>
                            <td style='padding: 10px; border: 1px solid #ddd; text-align: center;'>" . $item['quantity'] . "</td>
                            <td style='padding: 10px; border: 1px solid #ddd; text-align: right;'>Rs" . number_format($item['line_total'], 2) . "</td>
                        </tr>";
    }
    
    $email_content .= "
                    </tbody>
                </table>
                
                <div style='background-color: #f0f0f0; padding: 15px; border-radius: 4px; text-align: right;'>
                    <h3 style='color: #C04D1B; margin: 0 0 10px 0;'>Order Total: Rs" . number_format($total, 2) . "</h3>
                </div>
                
                <div style='margin-top: 20px; padding: 15px; background-color: #d4edda; border-left: 4px solid #28a745; border-radius: 4px;'>
                    <p style='margin: 0; color: #155724;'><strong>✓ Next Steps:</strong></p>
                    <ul style='margin: 10px 0 0 20px; color: #155724;'>
                        <li>Our team will contact you shortly to confirm delivery details</li>
                        <li>You can track your order status from your account</li>
                        <li>Payment will be collected at the time of delivery</li>
                    </ul>
                </div>
                
                <hr style='margin: 20px 0; border: none; border-top: 1px solid #ddd;'>
                <p style='text-align: center; color: #666; font-size: 12px;'>
                    If you have any questions, please contact us at <a href='mailto:$admin_email'>$admin_email</a>
                </p>
                <p style='text-align: center; color: #999; font-size: 12px; margin: 10px 0 0 0;'>
                    Thank you for shopping with $site_name!
                </p>
            </div>
        </body>
    </html>";
    
    $headers = ['Content-Type: text/html; charset=UTF-8'];
    wp_mail($customer_email, $subject, $email_content, $headers);
}

/**
 * Create Order Confirmation Page Template
 */
function zarvan_create_order_confirmation_page()
{
    $confirmation_page = get_page_by_path('order-confirmation');
    
    if (!$confirmation_page) {
        $page_data = array(
            'post_type'    => 'page',
            'post_title'   => 'Order Confirmation',
            'post_name'    => 'order-confirmation',
            'post_status'  => 'publish',
            'post_content' => 'Your order has been placed successfully!',
        );
        
        $page_id = wp_insert_post($page_data);
        
        if ($page_id && !is_wp_error($page_id)) {
            update_post_meta($page_id, '_wp_page_template', 'page-order-confirmation.php');
        }
    }
}
add_action('after_switch_theme', 'zarvan_create_order_confirmation_page');
add_action('wp_loaded', 'zarvan_create_order_confirmation_page');



