<?php get_header(); ?>

<div class="w-full min-h-screen bg-white">
    <!-- Breadcrumb Navigation -->
    <div class="w-full bg-gray-50 border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <nav class="flex items-center gap-2 text-sm" aria-label="Breadcrumb">
                <a href="<?php echo esc_url(home_url()); ?>" class="text-gray-600 hover:text-black transition">
                    Home
                </a>
                <span class="text-gray-400">/</span>
                <a href="<?php echo esc_url(home_url('/shop')); ?>" class="text-gray-600 hover:text-black transition">
                    Shop
                </a>
                <span class="text-gray-400">/</span>
                <span class="text-black font-semibold"><?php the_title(); ?></span>
            </nav>
        </div>
    </div>

    <!-- Product Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-20">
        <?php
        while (have_posts()) :
            the_post();
            global $product;

            if (!$product) {
                echo '<p>' . esc_html__('Product not found.', 'woocommerce') . '</p>';
                return;
            }

            $attachment_ids = $product->get_gallery_image_ids();
            $regular_price = $product->get_regular_price();
            $sale_price = $product->get_sale_price();
            $on_sale = $product->is_on_sale();
            $is_in_stock = $product->is_in_stock();
            $rating_count = $product->get_review_count();
            $average_rating = $product->get_average_rating();
        ?>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12">
            <!-- Product Gallery Section -->
            <div class="flex flex-col gap-4">
                <!-- Main Image Gallery -->
                <div class="product-gallery-main relative bg-gray-100 rounded-2xl overflow-hidden" style="aspect-ratio: 1;">
                    <?php
                    if (has_post_thumbnail()) {
                        echo '<div class="main-image-wrapper w-full h-full flex items-center justify-center">';
                        the_post_thumbnail('full', [
                            'class' => 'w-full h-full object-contain cursor-zoom-in transition-transform duration-300 hover:scale-110',
                            'id' => 'main-product-image'
                        ]);
                        echo '</div>';
                    } else {
                        echo '<div class="w-full h-full flex items-center justify-center"><i class="fa-solid fa-image text-8xl text-gray-300"></i></div>';
                    }
                    ?>
                </div>

                <!-- Thumbnail Gallery -->
                <?php if (!empty($attachment_ids)) : ?>
                    <div class="thumbnail-gallery flex gap-3 overflow-x-auto pb-2">
                        <!-- Featured Image Thumbnail -->
                        <div class="thumbnail-item flex-shrink-0 cursor-pointer overflow-hidden rounded-lg border-2 border-black transition"
                            data-image="<?php echo esc_url(wp_get_attachment_image_url(get_post_thumbnail_id(), 'full')); ?>">
                            <?php the_post_thumbnail('thumbnail', ['class' => 'w-20 h-20 object-cover']); ?>
                        </div>

                        <!-- Gallery Images Thumbnails -->
                        <?php foreach ($attachment_ids as $attachment_id) : ?>
                            <div class="thumbnail-item flex-shrink-0 cursor-pointer overflow-hidden rounded-lg border-2 border-gray-200 hover:border-black transition"
                                data-image="<?php echo esc_url(wp_get_attachment_image_url($attachment_id, 'full')); ?>">
                                <?php echo wp_get_attachment_image($attachment_id, 'thumbnail', false, ['class' => 'w-20 h-20 object-cover']); ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <!-- Product Info Sidebar -->
                <div class="bg-gray-50 rounded-2xl p-6 border border-gray-200">
                    <!-- Availability -->
                    <div class="mb-4">
                        <?php if ($is_in_stock) : ?>
                            <span class="inline-block px-4 py-2 bg-green-100 text-green-700 text-sm font-bold rounded-lg">
                                <i class="fa-solid fa-check mr-2"></i> In Stock
                            </span>
                        <?php else : ?>
                            <span class="inline-block px-4 py-2 bg-red-100 text-red-700 text-sm font-bold rounded-lg">
                                <i class="fa-solid fa-xmark mr-2"></i> Out of Stock
                            </span>
                        <?php endif; ?>
                    </div>

                    <!-- SKU -->
                    <?php if ($product->get_sku()) : ?>
                        <div class="mb-4 pb-4 border-b border-gray-300">
                            <p class="text-sm text-gray-600">
                                <strong>SKU:</strong> <span class="font-mono"><?php echo esc_html($product->get_sku()); ?></span>
                            </p>
                        </div>
                    <?php endif; ?>

                    <!-- Categories -->
                    <div class="mb-4">
                        <p class="text-sm text-gray-600 mb-2"><strong>Categories:</strong></p>
                        <div class="flex flex-wrap gap-2">
                            <?php
                            $categories = $product->get_category_ids();
                            foreach ($categories as $cat_id) {
                                $term = get_term($cat_id, 'product_cat');
                                echo '<a href="' . esc_url(get_term_link($term)) . '" class="text-xs bg-black text-white px-3 py-1 rounded-full hover:bg-gray-800 transition">' . esc_html($term->name) . '</a>';
                            }
                            ?>
                        </div>
                    </div>

                    <!-- Tags -->
                    <?php
                    $tags = $product->get_tag_ids();
                    if (!empty($tags)) :
                    ?>
                        <div>
                            <p class="text-sm text-gray-600 mb-2"><strong>Tags:</strong></p>
                            <div class="flex flex-wrap gap-2">
                                <?php
                                foreach ($tags as $tag_id) {
                                    $term = get_term($tag_id, 'product_tag');
                                    echo '<span class="text-xs bg-gray-200 text-gray-800 px-3 py-1 rounded-full">' . esc_html($term->name) . '</span>';
                                }
                                ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Product Details Section -->
            <div class="flex flex-col">
                <!-- Product Category Badge -->
                <div class="mb-4">
                    <span class="inline-block text-black/60 text-xs font-semibold tracking-widest uppercase">
                        <i class="fa-solid fa-star mr-2"></i>Premium Product
                    </span>
                </div>

                <!-- Product Title -->
                <h1 class="text-4xl lg:text-5xl font-[900] text-black mb-4 tracking-tight leading-tight">
                    <?php the_title(); ?>
                </h1>

                <!-- Rating Section -->
                <div class="flex items-center gap-4 mb-6 pb-6 border-b border-gray-200">
                    <div class="flex items-center gap-2">
                        <?php
                        if ($average_rating > 0) {
                            $full_stars = floor($average_rating);
                            $half_star = $average_rating - $full_stars >= 0.5 ? 1 : 0;
                            $empty_stars = 5 - $full_stars - $half_star;

                            for ($i = 0; $i < $full_stars; $i++) {
                                echo '<i class="fa-solid fa-star text-yellow-400"></i>';
                            }
                            if ($half_star) {
                                echo '<i class="fa-solid fa-star-half-stroke text-yellow-400"></i>';
                            }
                            for ($i = 0; $i < $empty_stars; $i++) {
                                echo '<i class="fa-solid fa-star text-gray-300"></i>';
                            }
                        } else {
                            for ($i = 0; $i < 5; $i++) {
                                echo '<i class="fa-solid fa-star text-gray-300"></i>';
                            }
                        }
                        ?>
                    </div>
                    <span class="text-sm text-gray-600">
                        <?php echo esc_html($average_rating); ?> / 5 (<?php echo esc_html($rating_count); ?> reviews)
                    </span>
                </div>

                <!-- Price Section -->
                <div class="mb-8">
                    <?php if ($on_sale) : ?>
                        <div class="flex items-center gap-4 mb-4">
                            <span class="text-5xl font-bold text-red-600">
                                <?php echo wc_price($sale_price); ?>
                            </span>
                            <span class="text-2xl text-gray-400 line-through">
                                <?php echo wc_price($regular_price); ?>
                            </span>
                            <span class="ml-auto text-xl font-bold bg-gradient-to-r from-red-100 to-red-50 text-red-700 px-5 py-2 rounded-lg border border-red-300">
                                -<?php echo round((($regular_price - $sale_price) / $regular_price) * 100); ?>%
                            </span>
                        </div>
                    <?php else : ?>
                        <span class="text-5xl font-bold text-black">
                            <?php echo wc_price($regular_price); ?>
                        </span>
                    <?php endif; ?>
                </div>

                <!-- Short Description -->
                <div class="mb-8 pb-8 border-b border-gray-200">
                    <div class="text-gray-700 leading-relaxed">
                        <?php
                        $short_description = $product->get_short_description();
                        if ($short_description) {
                            echo wp_kses_post($short_description);
                        }
                        ?>
                    </div>
                </div>

                <!-- Product Attributes -->
                <?php
                $attributes = $product->get_attributes();
                if (!empty($attributes)) :
                ?>
                    <div class="mb-8 pb-8 border-b border-gray-200">
                        <h3 class="text-lg font-bold text-black mb-6">Options</h3>
                        <?php
                        foreach ($attributes as $attribute) {
                            if ($attribute->get_variation()) {
                                continue;
                            }
                            
                            $options = $attribute->get_options();
                            $name = $attribute->get_name();
                            $label = wc_attribute_label($name);
                        ?>
                            <div class="mb-6">
                                <label class="block text-sm font-bold text-black mb-3">
                                    <?php echo esc_html($label); ?>
                                </label>
                                <div class="flex flex-wrap gap-3">
                                    <?php
                                    foreach ($options as $option) {
                                        echo '<label class="relative flex items-center p-3 border-2 border-gray-300 rounded-lg cursor-pointer hover:border-black transition group">';
                                        echo '<input type="radio" name="attribute_' . esc_attr(sanitize_title($name)) . '" value="' . esc_attr($option) . '" class="hidden">';
                                        echo '<span class="text-sm font-semibold text-gray-800 group-hover:text-black">' . esc_html($option) . '</span>';
                                        echo '</label>';
                                    }
                                    ?>
                                </div>
                            </div>
                        <?php
                        }
                        ?>
                    </div>
                <?php endif; ?>

                <!-- Quantity and Add to Cart -->
                <div class="mb-8 flex flex-col sm:flex-row gap-4">
                    <div class="flex items-center border-2 border-black rounded-lg overflow-hidden">
                        <button class="qty-decrease px-4 py-3 hover:bg-gray-100 transition font-bold text-xl">−</button>
                        <input type="number" class="flex-1 px-4 py-3 text-center font-bold border-l border-r border-black" 
                            min="1" value="1" id="product-quantity" name="quantity">
                        <button class="qty-increase px-4 py-3 hover:bg-gray-100 transition font-bold text-xl">+</button>
                    </div>

                    <button id="add-to-cart-single" class="flex-1 px-8 py-4 bg-black text-white font-bold text-lg tracking-widest uppercase relative overflow-hidden group/btn rounded-lg shadow-lg hover:shadow-xl transition-all"
                        data-product-id="<?php echo $product->get_id(); ?>"
                        <?php echo !$is_in_stock ? 'disabled' : ''; ?>>
                        <span class="relative z-10 flex items-center justify-center gap-2">
                            <i class="fa-solid fa-bag-shopping"></i>
                            <?php echo !$is_in_stock ? 'OUT OF STOCK' : 'ADD TO CART'; ?>
                        </span>
                        <span class="absolute inset-0 bg-white transform scale-x-0 origin-left group-hover/btn:scale-x-100 transition-transform duration-400"></span>
                        <span class="absolute inset-0 flex items-center justify-center opacity-0 group-hover/btn:opacity-100 transition-opacity duration-400 text-black font-bold">
                            <i class="fa-solid fa-check text-2xl"></i>
                        </span>
                    </button>
                </div>

                <!-- Additional Info Buttons -->
                <div class="grid grid-cols-2 gap-4 mb-8">
                    <button class="py-3 px-4 border-2 border-black text-black font-bold hover:bg-black hover:text-white transition rounded-lg flex items-center justify-center gap-2">
                        <i class="fa-solid fa-heart"></i>
                        <span class="hidden sm:inline">Wishlist</span>
                    </button>
                    <button class="py-3 px-4 border-2 border-black text-black font-bold hover:bg-black hover:text-white transition rounded-lg flex items-center justify-center gap-2">
                        <i class="fa-solid fa-share-nodes"></i>
                        <span class="hidden sm:inline">Share</span>
                    </button>
                </div>

                <!-- Trust Badges -->
                <div class="bg-gray-50 rounded-2xl p-6 border border-gray-200">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-check-circle text-green-600 text-2xl"></i>
                            <div>
                                <p class="text-xs text-gray-600">Quality Assured</p>
                                <p class="text-sm font-bold">100% Authentic</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-truck text-blue-600 text-2xl"></i>
                            <div>
                                <p class="text-xs text-gray-600">Fast Delivery</p>
                                <p class="text-sm font-bold">Free Shipping</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <i class="fa-solid fa-shield text-purple-600 text-2xl"></i>
                            <div>
                                <p class="text-xs text-gray-600">Your Safety</p>
                                <p class="text-sm font-bold">Secure Payment</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Full Description Section -->
        <div class="mt-16 pt-16 border-t border-gray-200">
            <h2 class="text-3xl lg:text-4xl font-bold text-black mb-8">Product Details</h2>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                <div class="lg:col-span-2">
                    <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
                        <?php
                        $description = $product->get_description();
                        if ($description) {
                            echo wp_kses_post($description);
                        } else {
                            echo '<p>No detailed description available for this product.</p>';
                        }
                        ?>
                    </div>
                </div>

                <!-- Specifications Sidebar -->
                <div class="bg-gray-50 rounded-2xl p-8 border border-gray-200 h-fit">
                    <h3 class="text-xl font-bold text-black mb-6">Specifications</h3>
                    <div class="space-y-4">
                        <?php if ($product->get_sku()) : ?>
                            <div class="pb-4 border-b border-gray-300">
                                <p class="text-sm text-gray-600"><strong>SKU</strong></p>
                                <p class="font-mono text-sm"><?php echo esc_html($product->get_sku()); ?></p>
                            </div>
                        <?php endif; ?>

                        <?php if ($product->get_weight()) : ?>
                            <div class="pb-4 border-b border-gray-300">
                                <p class="text-sm text-gray-600"><strong>Weight</strong></p>
                                <p class="text-sm font-semibold"><?php echo esc_html($product->get_weight()); ?> <?php echo esc_html($product->get_weight_unit()); ?></p>
                            </div>
                        <?php endif; ?>

                        <?php if ($product->get_dimensions()) : ?>
                            <div class="pb-4 border-b border-gray-300">
                                <p class="text-sm text-gray-600"><strong>Dimensions</strong></p>
                                <p class="text-sm font-semibold"><?php echo esc_html($product->get_dimensions()); ?></p>
                            </div>
                        <?php endif; ?>

                        <div class="pt-2">
                            <p class="text-sm text-gray-600"><strong>Type</strong></p>
                            <p class="text-sm font-semibold"><?php echo ucfirst($product->get_type()); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products Section -->
        <div class="mt-20 pt-16 border-t border-gray-200">
            <div class="text-center mb-12">
                <h2 class="text-4xl lg:text-5xl font-bold text-black mb-4">Related Products</h2>
                <p class="text-gray-600 text-lg">You might also like these premium items</p>
            </div>

            <div class="swiper relatedProductsSwiper">
                <div class="swiper-wrapper">
                    <?php
                    $related_products = wc_get_related_products($product->get_id(), 4);
                    if (!empty($related_products)) {
                        foreach ($related_products as $related_id) {
                            $_product = wc_get_product($related_id);
                            $regular_price = $_product->get_regular_price();
                            $sale_price = $_product->get_sale_price();
                            $on_sale = $_product->is_on_sale();
                    ?>
                        <div class="swiper-slide">
                            <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all overflow-hidden border border-gray-100 hover:border-black/20">
                                <div class="relative overflow-hidden bg-gray-100 h-64">
                                    <a href="<?php echo esc_url($_product->get_permalink()); ?>" class="block w-full h-full">
                                        <?php echo $_product->get_image('large', ['class' => 'w-full h-full object-cover hover:scale-110 transition duration-500']); ?>
                                    </a>
                                    <?php if ($on_sale) : ?>
                                        <div class="absolute top-4 right-4 bg-red-600 text-white px-4 py-2 rounded-full text-sm font-bold">
                                            SALE
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="p-5">
                                    <a href="<?php echo esc_url($_product->get_permalink()); ?>">
                                        <h3 class="text-sm font-bold text-black mb-3 line-clamp-2 hover:text-gray-600 transition">
                                            <?php echo $_product->get_title(); ?>
                                        </h3>
                                    </a>
                                    <div class="mb-4">
                                        <?php if ($on_sale) : ?>
                                            <span class="text-lg font-bold text-red-600">
                                                <?php echo wc_price($sale_price); ?>
                                            </span>
                                            <span class="ml-2 text-sm text-gray-400 line-through">
                                                <?php echo wc_price($regular_price); ?>
                                            </span>
                                        <?php else : ?>
                                            <span class="text-lg font-bold text-black">
                                                <?php echo wc_price($regular_price); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <a href="<?php echo esc_url($_product->get_permalink()); ?>" class="w-full block text-center px-4 py-2 bg-black text-white font-bold text-xs rounded hover:bg-gray-800 transition">
                                        View Product
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php
                        }
                    }
                    ?>
                </div>
            </div>
        </div>

        <!-- Reviews Section -->
        <div class="mt-20 pt-16 border-t border-gray-200">
            <?php
            comments_template();
            ?>
        </div>

        <?php endwhile; ?>
    </div>
</div>

<!-- Thumbnail Gallery Script -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const mainImage = document.getElementById('main-product-image');
        const thumbnailItems = document.querySelectorAll('.thumbnail-item');

        thumbnailItems.forEach((item, index) => {
            item.addEventListener('click', function() {
                const imageUrl = this.getAttribute('data-image');
                mainImage.src = imageUrl;

                // Update active state
                thumbnailItems.forEach(t => t.classList.remove('border-black'));
                thumbnailItems.forEach(t => t.classList.add('border-gray-200'));
                this.classList.remove('border-gray-200');
                this.classList.add('border-black');
            });

            // Set first as active
            if (index === 0) {
                item.classList.remove('border-gray-200');
                item.classList.add('border-black');
            }
        });

        // Quantity Controls
        const quantityInput = document.getElementById('product-quantity');
        const decreaseBtn = document.querySelector('.qty-decrease');
        const increaseBtn = document.querySelector('.qty-increase');

        decreaseBtn.addEventListener('click', function() {
            let value = parseInt(quantityInput.value);
            if (value > 1) {
                quantityInput.value = value - 1;
            }
        });

        increaseBtn.addEventListener('click', function() {
            let value = parseInt(quantityInput.value);
            quantityInput.value = value + 1;
        });

        // Add to Cart Handler
        const addToCartBtn = document.getElementById('add-to-cart-single');
        if (addToCartBtn) {
            addToCartBtn.addEventListener('click', function(e) {
                e.preventDefault();
                
                const productId = this.getAttribute('data-product-id');
                const quantity = quantityInput.value || 1;
                const originalHTML = this.innerHTML;
                
                // Disable button and show loading state
                this.disabled = true;
                this.innerHTML = '<span class="relative z-10 flex items-center justify-center gap-2"><i class="fa-solid fa-spinner animate-spin"></i> Loading...</span>';
                this.style.opacity = '0.7';

                // Add to cart via WooCommerce AJAX
                if (typeof wc_add_to_cart_params !== 'undefined') {
                    fetch(wc_add_to_cart_params.wc_ajax_url.toString().replace('%%endpoint%%', 'add_to_cart'), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: 'product_id=' + productId + '&quantity=' + quantity
                    })
                    .then(response => response.json())
                    .then(data => {
                        // Show success message
                        this.innerHTML = '<span class="relative z-10 flex items-center justify-center gap-2"><i class="fa-solid fa-check mr-2"></i>Added to Cart!</span>';
                        this.style.background = '#10b981';
                        this.style.borderColor = '#10b981';
                        this.style.opacity = '1';
                        
                        // Reset button after 2 seconds
                        setTimeout(() => {
                            this.innerHTML = originalHTML;
                            this.style.background = '';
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
                        this.innerHTML = '<span>Error! Try again</span>';
                        setTimeout(() => {
                            this.style.background = '';
                            this.innerHTML = originalHTML;
                        }, 2000);
                    });
                }
            });
        }

        // Related Products Swiper
        if (document.querySelector('.relatedProductsSwiper')) {
            const relatedSwiper = new Swiper('.relatedProductsSwiper', {
                loop: true,
                spaceBetween: 20,
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true
                },
                breakpoints: {
                    320: {
                        slidesPerView: 1,
                        spaceBetween: 15
                    },
                    640: {
                        slidesPerView: 2,
                        spaceBetween: 15
                    },
                    1024: {
                        slidesPerView: 3,
                        spaceBetween: 20
                    },
                    1440: {
                        slidesPerView: 4,
                        spaceBetween: 20
                    }
                }
            });
        }
    });

    // Animation CSS
    const style = document.createElement('style');
    style.textContent = `
        @keyframes ripple {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }
        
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
    `;
    document.head.appendChild(style);
</script>

<?php get_footer(); ?>
