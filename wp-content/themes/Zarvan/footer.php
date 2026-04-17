<footer class="w-full bg-black text-white font-sans pt-16 pb-8 px-6 lg:px-10">
    <div class="max-w-[1440px] mx-auto">
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
            
            <div>
                <h4 class="text-[13px] font-bold tracking-[0.2em] uppercase mb-6 text-gray-400">OUR COMPANY</h4>
                <ul class="space-y-4">
                    <li><a href="/about-us" class="text-[13px] font-bold tracking-widest hover:text-gray-400 transition-colors uppercase">ABOUT US</a></li>
                    <li><a href="/contact-us" class="text-[13px] font-bold tracking-widest hover:text-gray-400 transition-colors uppercase">CONTACT US</a></li>
                    <li><a href="/blogs" class="text-[13px] font-bold tracking-widest hover:text-gray-400 transition-colors uppercase">BLOGS</a></li>
                    <li><a href="/faqs" class="text-[13px] font-bold tracking-widest hover:text-gray-400 transition-colors uppercase">FAQs</a></li>
                    <li><a href="/terms-of-service" class="text-[13px] font-bold tracking-widest hover:text-gray-400 transition-colors uppercase">TERMS OF SERVICE</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-[13px] font-bold tracking-[0.2em] uppercase mb-6 text-gray-400">POLICIES</h4>
                <ul class="space-y-4">
                    <li><a href="/shipping-policy" class="text-[13px] font-bold tracking-widest hover:text-gray-400 transition-colors uppercase leading-relaxed">SHIPPING & <br> HANDLING</a></li>
                    <li><a href="/exchange-policy" class="text-[13px] font-bold tracking-widest hover:text-gray-400 transition-colors uppercase leading-relaxed">EXCHANGE <br> POLICY</a></li>
                    <li><a href="/privacy-policy" class="text-[13px] font-bold tracking-widest hover:text-gray-400 transition-colors uppercase">PRIVACY POLICY</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-[13px] font-bold tracking-[0.2em] uppercase mb-6 text-gray-400">GET IN TOUCH</h4>
                <ul class="space-y-6">
                    <li class="flex items-start gap-2">
                        <span class="text-white text-lg mt-[-4px]">•</span>
                        <div>
                            <span class="block text-[13px] font-bold tracking-widest uppercase">PHONE</span>
                            <a href="tel:+923032308669" class="text-[13px] font-medium text-gray-400 hover:text-white">+92 303 2308669</a>
                        </div>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-white text-lg mt-[-4px]">•</span>
                        <div>
                            <span class="block text-[13px] font-bold tracking-widest uppercase">EMAIL</span>
                            <a href="mailto:zarvan.store2024@gmail.com" class="text-[13px] font-medium text-gray-400 hover:text-white">zarvan.store2024@gmail.com</a>
                        </div>
                    </li>
                </ul>
            </div>

            <div>
                <h4 class="text-[13px] font-bold tracking-[0.2em] uppercase mb-6 text-gray-400">NEWSLETTER</h4>
                <form class="relative mb-8">
                    <input type="email" placeholder="Your email" class="w-full bg-transparent border-b border-white py-2 text-sm focus:outline-none placeholder:text-gray-500 font-medium">
                    <button type="submit" class="absolute right-0 bottom-2 text-[11px] font-bold tracking-widest uppercase hover:text-gray-400 transition-colors">SUBSCRIBE</button>
                </form>
                <div class="flex space-x-4">
                    <a href="https://www.tiktok.com/@zarvan.official?lang=en" target="_blank" rel="noopener noreferrer" class="text-white hover:text-gray-400 transition-colors" title="Follow on TikTok"><i class="fa-brands fa-tiktok text-lg"></i></a>
                    <a href="https://www.facebook.com/zarvan.offical" target="_blank" rel="noopener noreferrer" class="text-white hover:text-gray-400 transition-colors" title="Follow on Facebook"><i class="fa-brands fa-facebook-f text-lg"></i></a>
                    <a href="https://www.instagram.com/zarvaan.official?igsh=dmZodXZpd2czdnpo" target="_blank" rel="noopener noreferrer" class="text-white hover:text-gray-400 transition-colors" title="Follow on Instagram"><i class="fa-brands fa-instagram text-xl"></i></a>
                    <a href="https://www.pinterest.com/zarvaanofficial/" target="_blank" rel="noopener noreferrer" class="text-white hover:text-gray-400 transition-colors" title="Follow on Pinterest"><i class="fa-brands fa-pinterest text-lg"></i></a>
                </div>
            </div>

        </div>

        <div class="border-t border-gray-900 pt-8">
            <p class="text-[11px] text-gray-500 leading-relaxed font-medium">
                Copyright © 2026, Zarvan. All rights reserved. See our terms of use and privacy notice.<br>
                Powered by SWP
            </p>
        </div>
    </div>
</footer>

<!-- WhatsApp Button -->
<a href="https://wa.me/923032308669" target="_blank" rel="noopener noreferrer" class="fixed bottom-20 right-6 w-16 h-16 bg-green-500 hover:bg-green-600 text-white rounded-full flex items-center justify-center shadow-lg transition-all duration-300 z-40 hover:scale-110" title="Chat with us on WhatsApp">
    <i class="fa-brands fa-whatsapp text-4xl"></i>
</a>

<!-- Scroll to Top Button -->
<button id="scrollToTopBtn" onclick="window.scrollTo({top: 0, behavior: 'smooth'})" class="fixed bottom-6 right-6 w-10 h-10 bg-white text-black rounded-full flex items-center justify-center shadow-lg hover:bg-gray-200 transition-all duration-300 z-50 opacity-0 invisible">
    <i class="fa-solid fa-chevron-up"></i>
</button>

<!-- Cart Sidebar -->
<?php get_template_part('cart-sidebar'); ?>

<?php wp_footer(); ?>
</body>
</html>