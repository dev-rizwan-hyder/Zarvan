<?php get_header(); ?>

<section class="relative w-full h-screen overflow-hidden flex items-center justify-center bg-black">

    <div class="absolute inset-0 z-0 pointer-events-none overflow-hidden">
        <video class="absolute inset-0 w-full h-full object-cover" autoplay muted loop playsinline
            style="animation: none; --playback-rate: 0.5;">
            <source src="<?php echo esc_url(get_template_directory_uri() . '/assets/videos/hero.mp4'); ?>"
                type="video/mp4">
            Your browser does not support the video tag.
        </video>
    </div>

    <div class="absolute inset-0 bg-black/70 z-[1]"></div>

    <div class="relative z-10 text-center px-6 md:px-10 max-w-4xl mx-auto">
        <div class="mb-6 md:mb-8 animate-fade-in">
            <h1
                class="text-5xl md:text-7xl lg:text-8xl font-[900] tracking-tighter text-white mb-4 md:mb-6 leading-tight font-sans">
                Discover Our Collections
            </h1>
            <p class="text-lg md:text-xl text-gray-100 font-medium tracking-widest uppercase mb-8 md:mb-12 opacity-90">
                Premium Shirts, Outfits & Fashion for the Discerning
            </p>
        </div>

        <div class="flex flex-col md:flex-row gap-4 md:gap-6 justify-center items-center">
            <a href="<?php echo esc_url(home_url('/tops')); ?>"
                class="w-full md:w-auto px-12 py-4 bg-white text-black font-bold text-sm tracking-[0.2em] uppercase hover:bg-gray-200 transition-all duration-300 transform hover:scale-105">
                Shop Now
            </a>
            <a href="<?php echo esc_url(home_url('/new-arrivals')); ?>"
                class="w-full md:w-auto px-12 py-4 border-2 border-white text-white font-bold text-sm tracking-[0.2em] uppercase hover:bg-white hover:text-black transition-all duration-300 transform hover:scale-105">
                New Arrivals
            </a>
        </div>
    </div>

    <button id="scrollDownBtn"
        class="absolute bottom-10 left-1/2 transform -translate-x-1/2 z-10 animate-bounce w-12 h-12 bg-white rounded-full flex items-center justify-center hover:bg-gray-200 transition-colors shadow-lg">
        <i class="fa-solid fa-chevron-down text-black text-xl"></i>
    </button>
</section>

<!-- Gradient Transition Connector -->
<div class="w-full h-12 md:h-16 bg-gradient-to-b from-black via-gray-900 to-white"></div>

<!-- Featured Collections Slider -->
<section class="w-full bg-gradient-to-b from-white via-white to-gray-50 py-16 md:py-24 lg:py-32 relative overflow-hidden -mt-0.5">
    <!-- Decorative Background Elements -->
    <div class="absolute top-20 left-10 w-96 h-96 bg-black/3 rounded-full blur-3xl opacity-20 pointer-events-none"></div>
    <div class="absolute bottom-0 right-20 w-96 h-96 bg-black/3 rounded-full blur-3xl opacity-20 pointer-events-none"></div>
    
    <div class="w-full px-6 lg:px-12 relative z-10">
        <!-- Section Header with Premium Styling -->
        <div class="text-center mb-20 md:mb-24">
            <!-- Decorative Top Badge -->
            <div class="inline-block mb-8">
                <div class="flex items-center gap-3 px-6 py-2 bg-black/5 backdrop-blur-sm rounded-full border border-black/10">
                    <i class="fa-solid fa-crown text-black text-sm"></i>
                    <span class="text-black font-bold text-xs tracking-widest uppercase">Curated Collection</span>
                    <i class="fa-solid fa-crown text-black text-sm"></i>
                </div>
            </div>
            
            <!-- Main Heading -->
            <h2 class="text-5xl md:text-6xl lg:text-7xl font-[900] tracking-tighter text-black mb-6 leading-tight">
                Premium Shirts <span class="bg-gradient-to-r from-black to-gray-600 bg-clip-text text-transparent">Collection</span>
            </h2>
            
            <!-- Subheading -->
            <p class="text-gray-600 text-lg md:text-xl max-w-3xl mx-auto leading-relaxed font-light">
                Handpicked designs featuring the finest fabrics and exceptional craftsmanship. Elevate your wardrobe with timeless elegance.
            </p>
            
            <!-- Decorative Line -->
            <div class="flex items-center justify-center gap-4 mt-8">
                <div class="w-16 h-1 bg-gradient-to-r from-transparent to-black"></div>
                <div class="w-2 h-2 bg-black rounded-full"></div>
                <div class="w-16 h-1 bg-gradient-to-l from-transparent to-black"></div>
            </div>
        </div>

        <!-- Swiper Slider -->
        <div class="swiper featuredCollectionsSwiper relative px-4 md:px-8 lg:px-12">
            <div class="swiper-wrapper">
                <?php
                $args = array(
                    'post_type' => 'product',
                    'posts_per_page' => 12,
                    'product_cat' => 'shirts'
                );
                $loop = new WP_Query($args);
                while ($loop->have_posts()):
                    $loop->the_post();
                    global $product;
                    
                    $regular_price = $product->get_regular_price();
                    $sale_price = $product->get_sale_price();
                    $on_sale = $product->is_on_sale();
                ?>

                    <div class="swiper-slide">
                        <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden h-full flex flex-col group border border-gray-100 hover:border-black/20">
                            <!-- Product Image Container -->
                            <div class="relative overflow-hidden bg-gradient-to-br from-gray-50 to-gray-100 h-80 group/img">
                                <a href="<?php the_permalink(); ?>" class="block w-full h-full">
                                    <?php 
                                    // Get featured image
                                    if (has_post_thumbnail()) {
                                        the_post_thumbnail('large', ['class' => 'w-full h-full object-cover group-hover/img:scale-110 transition duration-700 absolute inset-0 z-10 opacity-100 group-hover/img:opacity-0']);
                                    } else {
                                        echo '<div class="w-full h-full flex items-center justify-center"><i class="fa-solid fa-image text-6xl text-gray-200"></i></div>';
                                    }
                                    
                                    // Get gallery images
                                    $attachment_ids = $product->get_gallery_image_ids();
                                    
                                    if (!empty($attachment_ids) && count($attachment_ids) > 0) {
                                        $first_gallery_image = wp_get_attachment_image(
                                            $attachment_ids[0],
                                            'large',
                                            false,
                                            ['class' => 'w-full h-full object-cover group-hover/img:scale-110 transition duration-700 absolute inset-0 z-20 opacity-0 group-hover/img:opacity-100']
                                        );
                                        echo $first_gallery_image;
                                    }
                                    ?>
                                </a>
                                
                                <!-- Sale Badge - Premium Style -->
                                <?php if ($on_sale): ?>
                                    <div class="absolute top-4 right-4 bg-red-600 text-white px-5 py-2.5 rounded-full text-sm font-bold z-30 shadow-lg">
                                        SALE
                                    </div>
                                <?php endif; ?>
                                
                                <!-- Overlay Effect on Hover -->
                                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition-all duration-300 z-5"></div>
                            </div>

                            <!-- Product Details -->
                            <div class="p-7 flex-grow flex flex-col">
                                <!-- Product Category/Tag -->
                                <div class="mb-3">
                                    <span class="inline-block text-black/60 text-xs font-semibold tracking-widest uppercase">Premium</span>
                                </div>
                                
                                <!-- Product Title -->
                                <a href="<?php the_permalink(); ?>">
                                    <h3 class="text-lg font-bold text-black mb-3 line-clamp-2 hover:text-gray-600 transition-colors duration-300 group-hover:underline">
                                        <?php the_title(); ?>
                                    </h3>
                                </a>

                                <!-- Price Section with Better Styling -->
                                <div class="mb-5 flex-grow">
                                    <?php if ($on_sale): ?>
                                        <div class="flex items-center gap-3 flex-wrap">
                                            <span class="text-3xl font-bold text-red-600">
                                                <?php echo wc_price($sale_price); ?>
                                            </span>
                                            <span class="text-base text-gray-400 line-through">
                                                <?php echo wc_price($regular_price); ?>
                                            </span>
                                            <?php 
                                            $discount = round((($regular_price - $sale_price) / $regular_price) * 100);
                                            ?>
                                            <span class="ml-auto text-sm font-bold bg-gradient-to-r from-green-100 to-green-50 text-green-700 px-3 py-1 rounded-lg border border-green-200">
                                                -<?php echo $discount; ?>%
                                            </span>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-3xl font-bold text-black">
                                            <?php echo wc_price($regular_price); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <!-- Add to Cart Button - Premium Design -->
                                <button class="add-to-cart-btn w-full px-6 py-3.5 bg-black text-white font-bold text-sm tracking-widest uppercase rounded-lg border-2 border-black hover:bg-white hover:text-black hover:border-black transition-all duration-300 shadow-md hover:shadow-lg" 
                                    data-product-id="<?php echo $product->get_id(); ?>" 
                                    data-quantity="1">
                                    <span class="flex items-center justify-center gap-2">
                                        <i class="fa-solid fa-bag-shopping"></i>
                                        ADD TO CART
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>

                <?php endwhile;
                wp_reset_query(); ?>
            </div>
            <!-- Pagination - Enhanced -->
            <div class="swiper-pagination mt-16 !pb-0">
                <style>
                    .swiper-pagination-bullet {
                        width: 10px;
                        height: 10px;
                        background: #d1d5db;
                        transition: all 0.3s ease;
                    }
                    .swiper-pagination-bullet-active {
                        background: #000;
                        width: 32px;
                        border-radius: 5px;
                    }
                </style>
            </div>
        </div>
    </div>
</section>

<!-- Hero CSS Animations -->
<style>
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fade-in {
        animation: fadeIn 0.8s ease-out;
    }

    @keyframes bounce {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-10px);
        }
    }

    .animate-bounce {
        animation: bounce 2s infinite;
    }

    /* Loading spinner animation */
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

<!-- Featured Collections Slider Script -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const featuredSwiper = new Swiper('.featuredCollectionsSwiper', {
            loop: true,
            spaceBetween: 20,
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
                dynamicBullets: true
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev'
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

        // Add to Cart Button Handler
        const addToCartButtons = document.querySelectorAll('.add-to-cart-btn');
        addToCartButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                
                const productId = this.getAttribute('data-product-id');
                const quantity = this.getAttribute('data-quantity') || 1;
                const originalHTML = this.innerHTML;
                
                // Disable button and show loading state
                this.disabled = true;
                this.innerHTML = '<span class="flex items-center justify-center gap-2"><i class="fa-solid fa-spinner animate-spin"></i> Loading...</span>';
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
                        this.innerHTML = '<span class="flex items-center justify-center gap-2"><i class="fa-solid fa-check"></i> Added to Cart!</span>';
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
                        this.style.background = 'red';
                        this.innerHTML = '<span>Error! Try again</span>';
                        setTimeout(() => {
                            this.style.background = '';
                            this.innerHTML = originalHTML;
                        }, 2000);
                    });
                }
            });
        });
    });

    // Ripple animation CSS (kept for future use)
    const style = document.createElement('style');
    style.textContent = `
        @keyframes ripple {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(style);
</script>

<?php get_footer(); ?>