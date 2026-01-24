<?php
/**
 * Footer Component - Professional Pharma Design (DK Style)
 * Color Palette:
 * - Primary Cyan: #1B93AA (main brand)
 * - Secondary Yellow: #E7E640 (accent)
 */
?>
<!-- Yellow Quote Banner - Overlapping Style -->
<div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-[#E7E640] rounded-3xl px-8 md:px-12 py-8 md:py-10 transform translate-y-1/2">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <h3 class="text-xl md:text-2xl lg:text-[28px] font-bold text-[#0F172A] leading-snug">
                Deals begin with Handshakes, not<br class="hidden md:block"> Signatures.
            </h3>
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-full bg-transparent border-2 border-[#1B93AA] flex items-center justify-center flex-shrink-0">
                    <svg class="w-7 h-7 text-[#1B93AA]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <div class="text-left">
                    <p class="text-[#0F172A]/70 text-sm">Have Questions? We're Here to Help</p>
                    <a href="mailto:info@karuneshremedies.com" class="text-[#0F172A] text-base md:text-lg font-bold hover:underline">info@karuneshremedies.com</a>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="bg-[#1B93AA] text-white mt-0 relative overflow-hidden">
    <!-- Main Footer Content with top padding for overlap -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 md:pt-28 pb-12 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8 lg:gap-12 mb-8">
            <!-- Company Info -->
            <div class="lg:col-span-1">
                <div class="mb-8">
                    <div class="flex items-center gap-3 bg-white rounded-lg p-3 w-fit">
                        <img src="<?php echo ASSETS_URL; ?>/images/logo.png" alt="Karunesh Remedies Logo" class="h-16 md:h-20 w-auto">
                    </div>
                </div>
                <div class="mt-8">
                    <p class="text-white/80 text-sm mb-3">Follow us on:</p>
                    <div class="flex gap-3">
                        <a href="#" class="w-10 h-10 bg-[#E7E640] rounded-full flex items-center justify-center hover:bg-[#d4d339] transition-colors group">
                            <svg class="w-5 h-5 text-[#1B93AA]" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Company Links -->
            <div>
                <h4 class="text-lg mb-6 text-[#E7E640] flex items-center gap-2 font-semibold">
                    <span class="underline decoration-[#E7E640] decoration-2 underline-offset-4">Company</span>
                    <span class="w-2 h-2 bg-[#E7E640] rounded-full"></span>
                </h4>
                <ul class="space-y-4">
                    <li><a href="<?php echo BASE_URL; ?>/home" class="text-white/80 hover:text-[#E7E640] transition-colors duration-300 text-sm flex items-center gap-2 group"><span class="w-1.5 h-1.5 bg-[#E7E640] rounded-full group-hover:scale-125 transition-transform"></span>Home</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/about-us" class="text-white/80 hover:text-[#E7E640] transition-colors duration-300 text-sm flex items-center gap-2 group"><span class="w-1.5 h-1.5 bg-[#E7E640] rounded-full group-hover:scale-125 transition-transform"></span>About Us</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/services" class="text-white/80 hover:text-[#E7E640] transition-colors duration-300 text-sm flex items-center gap-2 group"><span class="w-1.5 h-1.5 bg-[#E7E640] rounded-full group-hover:scale-125 transition-transform"></span>Services</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/quality-control" class="text-white/80 hover:text-[#E7E640] transition-colors duration-300 text-sm flex items-center gap-2 group"><span class="w-1.5 h-1.5 bg-[#E7E640] rounded-full group-hover:scale-125 transition-transform"></span>Quality Control</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/contact-us" class="text-white/80 hover:text-[#E7E640] transition-colors duration-300 text-sm flex items-center gap-2 group"><span class="w-1.5 h-1.5 bg-[#E7E640] rounded-full group-hover:scale-125 transition-transform"></span>Contact Us</a></li>
                </ul>
            </div>
            
            <!-- Products -->
            <div>
                <h4 class="text-lg mb-6 text-[#E7E640] font-semibold flex items-center gap-2">
                    <span class="underline decoration-[#E7E640] decoration-2 underline-offset-4">Our Products</span>
                    <span class="w-2 h-2 bg-[#E7E640] rounded-full"></span>
                </h4>
                <ul class="space-y-4">
                    <li><a href="<?php echo BASE_URL; ?>/products" class="text-white/80 hover:text-[#E7E640] transition-colors duration-300 text-sm flex items-center gap-2 group"><span class="w-1.5 h-1.5 bg-[#E7E640] rounded-full group-hover:scale-125 transition-transform"></span>APIs</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/products" class="text-white/80 hover:text-[#E7E640] transition-colors duration-300 text-sm flex items-center gap-2 group"><span class="w-1.5 h-1.5 bg-[#E7E640] rounded-full group-hover:scale-125 transition-transform"></span>APIs Intermediates</a></li>
                </ul>
            </div>
            
            <!-- Contact Details -->
            <div>
                <h4 class="text-lg mb-6 text-[#E7E640] font-semibold flex items-center gap-2">
                    <span class="underline decoration-[#E7E640] decoration-2 underline-offset-4">Contact Details</span>
                    <span class="w-2 h-2 bg-[#E7E640] rounded-full"></span>
                </h4>
                <div class="space-y-4 text-white/80 text-sm">
                    <div class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-[#E7E640] mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"/>
                        </svg>
                        <div class="leading-relaxed">Plot No. 417/2, 417/1/A, 417/1/B, Phase-II, GIDC Estate, Panoli. Tal: Ankleshwar, Dist: Bharuch, Panoli - 394116, Gujarat, India</div>
                    </div>
                    <div class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-[#E7E640] mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                        </svg>
                        <div class="leading-relaxed">
                            <div><a href="mailto:info@karuneshremedies.com" class="hover:text-[#E7E640] transition-colors">info@karuneshremedies.com</a></div>
                            <div><a href="mailto:kremedies@gmail.com" class="hover:text-[#E7E640] transition-colors">kremedies@gmail.com</a></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Key Personnel -->
            <div>
                <h4 class="text-lg mb-6 text-[#E7E640] font-semibold flex items-center gap-2">
                    <span class="underline decoration-[#E7E640] decoration-2 underline-offset-4">Key Personnel</span>
                    <span class="w-2 h-2 bg-[#E7E640] rounded-full"></span>
                </h4>
                <div class="space-y-4">
                    <div>
                        <h5 class="text-white font-semibold text-sm mb-2">Mr. Pankaj B. Mangroliya</h5>
                        <div class="space-y-1 text-white/80 text-sm">
                            <div class="flex items-center gap-2">
                                <svg class="w-3.5 h-3.5 text-[#E7E640]" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.92 7.02C17.45 6.18 16.51 5.6 15.5 5.6c-.41 0-.82.1-1.2.29L9.79 8.5c-.15.15-.35.22-.57.22-.4 0-.76-.16-.99-.43l-.29-.29c-.19-.19-.5-.19-.69 0l-2.2 2.2c-.19.19-.19.5 0 .69l.29.29c.27.27.43.63.43.99 0 .22-.07.42-.22.57l-2.88 4.51c-.19.38-.29.79-.29 1.2 0 1.01.58 1.95 1.42 2.42.49.28 1.04.42 1.6.42 1.13 0 2.2-.44 3-1.25l2.2-2.2c.19-.19.19-.5 0-.69l-.29-.29c-.27-.27-.43-.63-.43-.99 0-.22.07-.42.22-.57l4.51 2.88c.38.19.79.29 1.2.29 1.01 0 1.95-.58 2.42-1.42.28-.49.42-1.04.42-1.6 0-1.13-.44-2.2-1.25-3"/>
                                </svg>
                                <a href="tel:+919825425370" class="hover:text-[#E7E640] transition-colors">+91 98254 25370</a>
                            </div>
                            <div>
                                <h5 class="text-white font-semibold text-sm mb-2">Marketing department</h5>
                                <div class="flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5 text-[#E7E640]" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M17.92 7.02C17.45 6.18 16.51 5.6 15.5 5.6c-.41 0-.82.1-1.2.29L9.79 8.5c-.15.15-.35.22-.57.22-.4 0-.76-.16-.99-.43l-.29-.29c-.19-.19-.5-.19-.69 0l-2.2 2.2c-.19.19-.19.5 0 .69l.29.29c.27.27.43.63.43.99 0 .22-.07.42-.22.57l-2.88 4.51c-.19.38-.29.79-.29 1.2 0 1.01.58 1.95 1.42 2.42.49.28 1.04.42 1.6.42 1.13 0 2.2-.44 3-1.25l2.2-2.2c.19-.19.19-.5 0-.69l-.29-.29c-.27-.27-.43-.63-.43-.99 0-.22.07-.42.22-.57l4.51 2.88c.38.19.79.29 1.2.29 1.01 0 1.95-.58 2.42-1.42.28-.49.42-1.04.42-1.6 0-1.13-.44-2.2-1.25-3"/>
                                    </svg>
                                    <a href="tel:+919099882662" class="hover:text-[#E7E640] transition-colors">+91 9099882662</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Section with Yellow Line -->
    <div class="border-t-2 border-[#E7E640]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-white/80 text-sm">&copy; <?php echo date('Y'); ?> <span class="text-[#E7E640] font-semibold">Karunesh Remedies</span>. All Rights Reserved.</p>
                <div class="flex gap-6">
                    <a href="#" class="text-white/70 hover:text-[#E7E640] text-sm transition-colors">Privacy Policy</a>
                    <a href="#" class="text-white/70 hover:text-[#E7E640] text-sm transition-colors">Terms of Service</a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scroll to Top Button -->
    <button 
        onclick="window.scrollTo({top: 0, behavior: 'smooth'})" 
        class="fixed bottom-6 right-6 w-12 h-12 bg-[#E7E640] rounded-full shadow-lg flex items-center justify-center hover:bg-[#d4d339] transition-all duration-300 group z-50 hover:scale-110"
        aria-label="Scroll to top"
    >
        <svg class="w-5 h-5 text-[#1B93AA]" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"></path>
        </svg>
    </button>
</footer>

<!-- AOS Library -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<!-- Main JavaScript -->
<script src="<?php echo ASSETS_URL; ?>/js/main.js"></script>

</body>
</html>
