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
}
add_action('admin_menu', 'zarvan_add_admin_menu');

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



