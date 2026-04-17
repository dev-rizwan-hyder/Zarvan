<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <header
        class="sticky top-0 z-50 w-full bg-white/95 backdrop-blur-md font-sans border-b border-gray-100/30 transition-all duration-300">
        <div class="w-full bg-black/80 py-2.5 text-center px-4">
            <p class="text-white text-[11px] md:text-xs tracking-[0.2em] uppercase font-medium">
                Zarvan's Sale of the Season is Live Now!
            </p>
        </div>

        <div class="max-w-[1440px] mx-auto px-6 lg:px-10 pb-4 pt-6">
            <div class="hidden md:flex justify-end space-x-5 mb-[-10px] relative z-10">
                <a href="https://www.tiktok.com/@zarvan.official?lang=en" target="_blank" rel="noopener noreferrer" class="text-black/70 hover:text-black transition-colors" title="Follow on TikTok"><i
                        class="fa-brands fa-tiktok text-base"></i></a>
                <a href="https://www.facebook.com/zarvan.offical" target="_blank" rel="noopener noreferrer" class="text-black/70 hover:text-black transition-colors" title="Follow on Facebook"><i
                        class="fa-brands fa-facebook-f text-base"></i></a>
                <a href="https://www.instagram.com/zarvaan.official?igsh=dmZodXZpd2czdnpo" target="_blank" rel="noopener noreferrer" class="text-black/70 hover:text-black transition-colors" title="Follow on Instagram"><i
                        class="fa-brands fa-instagram text-lg"></i></a>
                <a href="https://www.pinterest.com/zarvaanofficial/" target="_blank" rel="noopener noreferrer" class="text-black/70 hover:text-black transition-colors" title="Follow on Pinterest"><i
                        class="fa-brands fa-pinterest text-base"></i></a>
            </div>

            <div class="flex justify-center mt-[-40px]">
                <a href="<?php echo esc_url(home_url('/')); ?>"
                    class="text-5xl md:text-6xl font-[900] tracking-tighter lowercase text-black select-none font-arimo">
                    zarvan
                </a>
            </div>

            <div class="flex items-center justify-between mt-4">
                <div class="w-1/12 md:w-1/4 flex justify-start">
                    <button class="text-black/70 hover:text-black transition-colors focus:outline-none">
                        <i class="fa-solid fa-magnifying-glass text-xl"></i>
                    </button>
                </div>

                <nav class="hidden lg:block">
                    <ul class="flex items-center space-x-8 whitespace-nowrap">
                        <?php
                        $nav_item_class = "relative text-[16px] font-bold tracking-widest hover:text-gray-500 transition-colors py-1 group cursor-pointer";
                        $underline_class = "absolute bottom-0 left-0 w-0 h-[1.5px] bg-black transition-all duration-300 group-hover:w-full";
                        ?>

                        <li class="<?php echo $nav_item_class; ?>"><a href="<?php echo esc_url(home_url('/')); ?>">HOME</a><span
                                class="<?php echo $underline_class; ?>"></span></li>
                        <li class="<?php echo $nav_item_class; ?>"><a href="<?php echo esc_url(home_url('/product-category/new-arrivals/')); ?>">NEW ARRIVALS</a><span
                                class="<?php echo $underline_class; ?>"></span></li>

                        <!-- Shirts with Dropdown -->
                        <li class="relative group">
                            <span class="<?php echo $nav_item_class; ?> flex items-center gap-1">
                                SHIRTS
                                <i
                                    class="fa-solid fa-chevron-down text-[9px] mt-0.5 group-hover:rotate-180 transition-transform duration-300"></i>
                                <span class="<?php echo $underline_class; ?>"></span>
                            </span>

                            <!-- Dropdown Menu -->
                            <ul
                                class="absolute left-0 top-full hidden group-hover:block bg-white border border-gray-200 shadow-lg py-2 min-w-[200px] z-50">
                                <li class="relative group/item">
                                    <a href="<?php echo esc_url(home_url('/product-category/full-sleeves/')); ?>"
                                        class="block px-6 py-2 text-sm font-bold tracking-widest text-black hover:text-gray-500 transition-colors relative">
                                        FULL SLEEVES
                                        <span class="absolute bottom-1 left-6 w-0 h-[1.5px] bg-black transition-all duration-300 group-hover/item:w-[calc(100%-48px)]"></span>
                                    </a>
                                </li>
                                <li class="relative group/item border-t border-gray-200">
                                    <a href="<?php echo esc_url(home_url('/product-category/half-sleeves/')); ?>"
                                        class="block px-6 py-2 text-sm font-bold tracking-widest text-black hover:text-gray-500 transition-colors relative">
                                        HALF SLEEVES
                                        <span class="absolute bottom-1 left-6 w-0 h-[1.5px] bg-black transition-all duration-300 group-hover/item:w-[calc(100%-48px)]"></span>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="<?php echo $nav_item_class; ?>"><a href="<?php echo esc_url(home_url('/product-category/oversized/')); ?>">OVERSIZED</a><span
                                class="<?php echo $underline_class; ?>"></span></li>
                        <li class="<?php echo $nav_item_class; ?>"><a href="<?php echo esc_url(home_url('/product-category/polos/')); ?>">POLOS</a><span
                                class="<?php echo $underline_class; ?>"></span></li>
                        <li class="<?php echo $nav_item_class; ?>"><a href="<?php echo esc_url(home_url('/product-category/sandoz/')); ?>">SANDOZ</a><span
                                class="<?php echo $underline_class; ?>"></span></li>
                        <li class="<?php echo $nav_item_class; ?>"><a href="<?php echo esc_url(home_url('/product-category/customize/')); ?>">CUSTOMIZE PRINT</a><span
                                class="<?php echo $underline_class; ?>"></span></li>
                        <li class="<?php echo $nav_item_class; ?>"><a href="<?php echo esc_url(home_url('/product-category/fragrances/')); ?>">FRAGRANCES</a><span
                                class="<?php echo $underline_class; ?>"></span></li>
                    </ul>
                </nav>

                <div class="w-1/12 md:w-1/4 flex justify-end items-center space-x-6">
                    <?php if (is_user_logged_in()) : ?>
                        <!-- My Account Button (Logged In) -->
                        <a href="<?php echo esc_url(home_url('/account')); ?>"
                            class="hidden md:inline-flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-gray-100 transition-colors group"
                            title="My Account">
                            <i class="fa-regular fa-user text-xl text-black/70 group-hover:text-black"></i>
                        </a>
                    <?php else : ?>
                        <!-- Login Button (Not Logged In) -->
                        <a href="<?php echo esc_url(home_url('/login')); ?>"
                            class="hidden md:inline-flex items-center gap-2 px-4 py-2 bg-black text-white rounded-lg hover:bg-gray-800 transition-colors font-bold text-sm tracking-widest">
                            <i class="fa-regular fa-user text-lg"></i>
                            <span class="hidden lg:inline">LOGIN</span>
                        </a>
                    <?php endif; ?>
                    
                    <!-- Cart Button -->
                    <button data-toggle-cart class="relative text-black/70 hover:text-black transition-colors focus:outline-none">
                        <i class="fa-solid fa-bag-shopping text-2xl"></i>
                        <span id="cart-count-badge"
                            class="absolute -bottom-1 -right-1 bg-black text-white text-[9px] w-4 h-4 flex items-center justify-center rounded-full font-bold ring-2 ring-white"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
                    </button>
                </div>
            </div>
        </div>
    </header>