<?php
/**
 * Product Category Archive Template
 * Displays products for a specific product category
 */

get_header(); ?>

<div class="w-full min-h-screen bg-white">
    <!-- Category Hero Banner -->
    <div class="w-full bg-gradient-to-r from-black to-gray-900 text-white py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-5xl lg:text-6xl font-[900] tracking-tighter mb-4 leading-tight">
                    <?php single_cat_title(); ?>
                </h1>
                <p class="text-lg text-gray-300 max-w-3xl mx-auto mb-6">
                    <?php 
                    $category_description = term_description();
                    if ($category_description) {
                        echo wp_kses_post($category_description);
                    } else {
                        echo 'Explore our collection of premium ' . esc_html(single_cat_title('', false)) . ' products.';
                    }
                    ?>
                </p>
                
                <!-- Breadcrumb -->
                <div class="flex items-center justify-center gap-2 text-sm text-gray-300">
                    <a href="<?php echo esc_url(home_url()); ?>" class="hover:text-white transition">Home</a>
                    <span>/</span>
                    <a href="<?php echo esc_url(home_url('/shop')); ?>" class="hover:text-white transition">Shop</a>
                    <span>/</span>
                    <span><?php single_cat_title(); ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            
            <!-- Sidebar Filters -->
            <div class="lg:col-span-1">
                <div class="sticky top-4 space-y-6">
                    
                    <!-- Search Filter -->
                    <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm">
                        <h3 class="text-lg font-bold text-black mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-magnifying-glass"></i> Search
                        </h3>
                        <form method="get" class="space-y-3">
                            <input type="text" 
                                name="product_search" 
                                placeholder="Search products..." 
                                value="<?php echo isset($_GET['product_search']) ? esc_attr($_GET['product_search']) : ''; ?>"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-black transition">
                            <button type="submit" class="w-full px-4 py-2 bg-black text-white font-bold rounded-lg hover:bg-gray-800 transition">
                                Search
                            </button>
                        </form>
                    </div>

                    <!-- Price Filter -->
                    <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm">
                        <h3 class="text-lg font-bold text-black mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-dollar-sign"></i> Price Range
                        </h3>
                        <div class="space-y-3">
                            <?php
                            $price_ranges = array(
                                'all' => 'All Prices',
                                '0-100' => 'Under $100',
                                '100-500' => '$100 - $500',
                                '500-1000' => '$500 - $1,000',
                                '1000-9999' => '$1,000+',
                            );
                            
                            $selected_price = isset($_GET['price_range']) ? $_GET['price_range'] : 'all';
                            
                            foreach ($price_ranges as $value => $label) {
                                $is_checked = $selected_price === $value ? 'checked' : '';
                                echo '<label class="flex items-center cursor-pointer hover:text-black transition">';
                                echo '<input type="radio" name="price_range" value="' . esc_attr($value) . '" ' . $is_checked . ' onchange="this.form.submit()" class="mr-3">';
                                echo '<span class="text-gray-700">' . esc_html($label) . '</span>';
                                echo '</label>';
                            }
                            ?>
                        </div>
                    </div>

                    <!-- Related Categories -->
                    <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm">
                        <h3 class="text-lg font-bold text-black mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-layer-group"></i> Other Categories
                        </h3>
                        <div class="space-y-2">
                            <?php
                            $current_cat = get_queried_object();
                            $categories = get_terms(array(
                                'taxonomy' => 'product_cat',
                                'hide_empty' => true,
                                'exclude' => $current_cat->term_id,
                            ));
                            
                            if (!empty($categories)) {
                                foreach (array_slice($categories, 0, 8) as $category) {
                                    echo '<a href="' . esc_url(get_term_link($category)) . '" class="block text-gray-700 hover:text-black hover:pl-2 transition-all duration-200">';
                                    echo '<i class="fa-solid fa-arrow-right text-sm mr-2"></i>' . esc_html($category->name) . ' (' . $category->count . ')';
                                    echo '</a>';
                                }
                            }
                            ?>
                        </div>
                    </div>

                    <!-- Sorting Filter -->
                    <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm">
                        <h3 class="text-lg font-bold text-black mb-4 flex items-center gap-2">
                            <i class="fa-solid fa-arrow-up-down"></i> Sort By
                        </h3>
                        <form method="get" class="space-y-2">
                            <?php
                            $sort_options = array(
                                'newest' => 'Newest First',
                                'price-low' => 'Price: Low to High',
                                'price-high' => 'Price: High to Low',
                                'popular' => 'Most Popular',
                            );
                            
                            $selected_sort = isset($_GET['sort_by']) ? $_GET['sort_by'] : 'newest';
                            
                            foreach ($sort_options as $value => $label) {
                                $is_checked = $selected_sort === $value ? 'checked' : '';
                                echo '<label class="flex items-center cursor-pointer hover:text-black transition">';
                                echo '<input type="radio" name="sort_by" value="' . esc_attr($value) . '" ' . $is_checked . ' onchange="this.form.submit()" class="mr-3">';
                                echo '<span class="text-gray-700">' . esc_html($label) . '</span>';
                                echo '</label>';
                            }
                            ?>
                        </form>
                    </div>

                    <!-- Clear Filters Button -->
                    <a href="<?php echo esc_url(remove_query_arg(array('product_search', 'price_range', 'sort_by'))); ?>" 
                        class="w-full px-4 py-3 border-2 border-black text-black font-bold rounded-lg hover:bg-black hover:text-white transition text-center block">
                        Clear All Filters
                    </a>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="lg:col-span-3">
                <?php
                // Get current category
                $current_cat = get_queried_object();
                
                // Build query args
                $args = array(
                    'post_type'      => 'product',
                    'posts_per_page' => 12,
                    'paged'          => get_query_var('paged') ? get_query_var('paged') : 1,
                    'product_cat'    => $current_cat->slug,
                );

                // Search filter
                if (isset($_GET['product_search']) && !empty($_GET['product_search'])) {
                    $args['s'] = sanitize_text_field($_GET['product_search']);
                }

                // Sorting
                $sort_by = isset($_GET['sort_by']) ? sanitize_text_field($_GET['sort_by']) : 'newest';
                switch ($sort_by) {
                    case 'price-low':
                        $args['meta_key'] = '_price';
                        $args['orderby'] = 'meta_value_num';
                        $args['order'] = 'ASC';
                        break;
                    case 'price-high':
                        $args['meta_key'] = '_price';
                        $args['orderby'] = 'meta_value_num';
                        $args['order'] = 'DESC';
                        break;
                    case 'popular':
                        $args['meta_key'] = 'total_sales';
                        $args['orderby'] = 'meta_value_num';
                        $args['order'] = 'DESC';
                        break;
                    default:
                        $args['orderby'] = 'date';
                        $args['order'] = 'DESC';
                }

                // Price range filter
                if (isset($_GET['price_range']) && !empty($_GET['price_range']) && $_GET['price_range'] !== 'all') {
                    $price_range = sanitize_text_field($_GET['price_range']);
                    list($min_price, $max_price) = explode('-', $price_range);
                    
                    $args['meta_query'] = array(
                        array(
                            'key' => '_price',
                            'value' => array(intval($min_price), intval($max_price)),
                            'compare' => 'BETWEEN',
                            'type' => 'NUMERIC'
                        )
                    );
                }

                $loop = new WP_Query($args);
                
                // Results header
                echo '<div class="mb-8 flex items-center justify-between">';
                echo '<div>';
                echo '<h2 class="text-2xl font-bold text-black mb-2">Products</h2>';
                echo '<p class="text-gray-600">' . $loop->found_posts . ' product' . ($loop->found_posts !== 1 ? 's' : '') . ' found</p>';
                echo '</div>';
                echo '</div>';

                // Products grid
                if ($loop->have_posts()) {
                    echo '<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">';
                    
                    while ($loop->have_posts()) {
                        $loop->the_post();
                        global $product;
                        
                        $regular_price = $product->get_regular_price();
                        $sale_price = $product->get_sale_price();
                        $on_sale = $product->is_on_sale();
                        $is_in_stock = $product->is_in_stock();
                        $average_rating = $product->get_average_rating();
                        $rating_count = $product->get_review_count();
                        ?>
                        
                        <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all overflow-hidden border border-gray-100 hover:border-black/20 group flex flex-col">
                            <!-- Product Image -->
                            <div class="relative overflow-hidden bg-gray-100 h-64">
                                <a href="<?php the_permalink(); ?>" class="block w-full h-full">
                                    <?php
                                    if (has_post_thumbnail()) {
                                        the_post_thumbnail('medium', ['class' => 'w-full h-full object-cover group-hover:scale-110 transition duration-500']);
                                    } else {
                                        echo '<div class="w-full h-full flex items-center justify-center"><i class="fa-solid fa-image text-6xl text-gray-300"></i></div>';
                                    }
                                    ?>
                                </a>
                                
                                <!-- Sale Badge -->
                                <?php if ($on_sale) : ?>
                                    <div class="absolute top-4 right-4 bg-red-600 text-white px-4 py-2 rounded-full text-sm font-bold z-30 shadow-lg">
                                        SALE
                                    </div>
                                <?php endif; ?>

                                <!-- Stock Status -->
                                <?php if (!$is_in_stock) : ?>
                                    <div class="absolute inset-0 bg-black/30 flex items-center justify-center z-20">
                                        <span class="bg-red-600 text-white px-6 py-3 font-bold rounded-lg">OUT OF STOCK</span>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Product Info -->
                            <div class="p-5 flex-grow flex flex-col">
                                <!-- Rating -->
                                <div class="flex items-center gap-2 mb-3">
                                    <?php
                                    if ($average_rating > 0) {
                                        for ($i = 0; $i < 5; $i++) {
                                            if ($i < floor($average_rating)) {
                                                echo '<i class="fa-solid fa-star text-yellow-400 text-sm"></i>';
                                            } else {
                                                echo '<i class="fa-solid fa-star text-gray-300 text-sm"></i>';
                                            }
                                        }
                                    } else {
                                        for ($i = 0; $i < 5; $i++) {
                                            echo '<i class="fa-solid fa-star text-gray-300 text-sm"></i>';
                                        }
                                    }
                                    ?>
                                    <span class="text-xs text-gray-600">(<?php echo $rating_count; ?>)</span>
                                </div>

                                <!-- Title -->
                                <a href="<?php the_permalink(); ?>">
                                    <h3 class="text-sm font-bold text-black mb-3 line-clamp-2 hover:text-gray-600 transition">
                                        <?php the_title(); ?>
                                    </h3>
                                </a>

                                <!-- Price -->
                                <div class="mb-4 flex-grow">
                                    <?php if ($on_sale) : ?>
                                        <div class="flex items-center gap-2">
                                            <span class="text-xl font-bold text-red-600">
                                                <?php echo wc_price($sale_price); ?>
                                            </span>
                                            <span class="text-sm text-gray-400 line-through">
                                                <?php echo wc_price($regular_price); ?>
                                            </span>
                                        </div>
                                    <?php else : ?>
                                        <span class="text-xl font-bold text-black">
                                            <?php echo wc_price($regular_price); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <!-- Buttons -->
                                <div class="flex gap-2">
                                    <a href="<?php the_permalink(); ?>" class="flex-1 px-3 py-2 bg-black text-white font-bold text-xs rounded hover:bg-gray-800 transition text-center">
                                        View Details
                                    </a>
                                    <?php if ($is_in_stock) : ?>
                                        <button class="flex-1 px-3 py-2 border-2 border-black text-black font-bold text-xs rounded hover:bg-black hover:text-white transition add-to-cart-single" 
                                            data-product-id="<?php echo $product->get_id(); ?>">
                                            <i class="fa-solid fa-bag-shopping mr-1"></i> Add
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                    echo '</div>';
                    
                    // Pagination
                    echo '<div class="mt-12 flex justify-center">';
                    echo paginate_links(array(
                        'total' => $loop->max_num_pages,
                        'prev_text' => '<i class="fa-solid fa-chevron-left"></i> Previous',
                        'next_text' => 'Next <i class="fa-solid fa-chevron-right"></i>',
                        'type' => 'list',
                        'add_args' => array(
                            'product_search' => isset($_GET['product_search']) ? sanitize_text_field($_GET['product_search']) : '',
                            'price_range' => isset($_GET['price_range']) ? sanitize_text_field($_GET['price_range']) : '',
                            'sort_by' => isset($_GET['sort_by']) ? sanitize_text_field($_GET['sort_by']) : '',
                        )
                    ));
                    echo '</div>';
                } else {
                    echo '<div class="bg-gray-50 rounded-2xl p-12 text-center border border-gray-200">';
                    echo '<i class="fa-solid fa-search text-6xl text-gray-300 mb-4 block"></i>';
                    echo '<h3 class="text-2xl font-bold text-black mb-2">No Products Found</h3>';
                    echo '<p class="text-gray-600 mb-6">Try adjusting your search or filter criteria</p>';
                    echo '<a href="' . esc_url(remove_query_arg(array('product_search', 'price_range', 'sort_by'))) . '" class="inline-block px-6 py-3 bg-black text-white font-bold rounded-lg hover:bg-gray-800 transition">';
                    echo 'Clear Filters & Try Again';
                    echo '</a>';
                    echo '</div>';
                }
                
                wp_reset_postdata();
                ?>
            </div>
        </div>
    </div>
</div>

<!-- Add to Cart Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const addToCartButtons = document.querySelectorAll('.add-to-cart-single');
    
    addToCartButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            const productId = this.getAttribute('data-product-id');
            const originalHTML = this.innerHTML;
            
            // Disable button and show loading state
            this.disabled = true;
            this.innerHTML = '<i class="fa-solid fa-spinner animate-spin mr-1"></i> Loading...';
            this.style.opacity = '0.7';

            if (typeof wc_add_to_cart_params !== 'undefined') {
                fetch(wc_add_to_cart_params.wc_ajax_url.toString().replace('%%endpoint%%', 'add_to_cart'), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'product_id=' + productId + '&quantity=1'
                })
                .then(response => response.json())
                .then(data => {
                    // Show success message
                    this.innerHTML = '<i class="fa-solid fa-check mr-1"></i> Added to Cart!';
                    this.style.background = '#10b981';
                    this.style.color = 'white';
                    this.style.borderColor = '#10b981';
                    this.style.opacity = '1';
                    
                    setTimeout(() => {
                        this.innerHTML = originalHTML;
                        this.style.background = '';
                        this.style.color = '';
                        this.style.borderColor = '';
                        this.disabled = false;
                    }, 2000);
                    
                    // Update cart fragments without reload
                    return fetch(wc_add_to_cart_params.wc_ajax_url.toString().replace('%%endpoint%%', 'get_refreshed_fragments'), {
                        method: 'POST'
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.fragments) {
                            // Update cart count in header
                            Object.keys(data.fragments).forEach(key => {
                                const element = document.querySelector(key);
                                if (element) {
                                    element.innerHTML = data.fragments[key];
                                }
                            });
                        }
                        
                        // Trigger WooCommerce event
                        if (typeof jQuery !== 'undefined') {
                            jQuery(document.body).trigger('wc_fragments_refreshed');
                        }
                    });
                })
                .catch(error => {
                    console.error('Error:', error);
                    // Reset on error
                    this.innerHTML = originalHTML;
                    this.style.opacity = '1';
                    this.disabled = false;
                    this.style.background = '#ef4444';
                    this.innerHTML = '<i class="fa-solid fa-exclamation-triangle mr-1"></i> Error! Try again';
                    setTimeout(() => {
                        this.style.background = '';
                        this.innerHTML = originalHTML;
                    }, 2000);
                });
            }
        });
    });
});
</script>

<!-- Add Spin Animation CSS -->
<style>
    @keyframes spin {
        from {
            transform: rotate(0deg);
        }
        to {
            transform: rotate(360deg);
        }
    }
    
    .animate-spin {
        animation: spin 1s linear infinite;
    }
</style>

<?php
get_footer();
