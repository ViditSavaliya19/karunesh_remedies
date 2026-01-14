<?php
/**
 * Footer Component - Premium Design
 */
?>
<footer class="bg-slate-900 text-white mt-0 relative overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-5">
        <div class="absolute top-0 right-0 w-96 h-96 bg-brand-primary rounded-full translate-x-1/2 -translate-y-1/2"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-brand-primary rounded-full -translate-x-1/2 translate-y-1/2"></div>
    </div>
    
    <!-- Main Footer Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-12 mb-16">
            <!-- Company Info -->
            <div class="lg:col-span-2">
                <div class="flex items-center space-x-3 mb-6">
                    <img src="<?php echo ASSETS_URL; ?>/images/logo.png" alt="Karunesh Remedies Logo" class="h-14 w-auto brightness-0 invert">
                    <div>
                        <h3 class="font-bold text-xl text-white">Karunesh</h3>
                        <p class="text-sm text-brand-primary font-semibold">Remedies Pvt. Ltd.</p>
                    </div>
                </div>
                <p class="text-slate-400 leading-relaxed mb-6 max-w-md">Leading pharmaceutical manufacturer of APIs, bulk drugs, and specialty fine chemicals trusted by global pharma companies for quality and reliability.</p>
                <div class="flex space-x-3">
                    <a href="#" class="w-11 h-11 rounded-xl bg-white/10 hover:bg-brand-primary transition-all duration-300 flex items-center justify-center group">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                    <a href="#" class="w-11 h-11 rounded-xl bg-white/10 hover:bg-brand-primary transition-all duration-300 flex items-center justify-center group">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                    </a>
                    <a href="#" class="w-11 h-11 rounded-xl bg-white/10 hover:bg-brand-primary transition-all duration-300 flex items-center justify-center group">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                    </a>
                </div>
            </div>
            
            <!-- Company Links -->
            <div>
                <h4 class="font-bold text-lg mb-6 text-white">Company</h4>
                <ul class="space-y-4">
                    <li><a href="<?php echo BASE_URL; ?>" class="text-slate-400 hover:text-brand-primary transition-colors duration-300 flex items-center gap-2 group"><span class="w-1.5 h-1.5 bg-brand-primary rounded-full opacity-0 group-hover:opacity-100 transition-opacity"></span>Home</a></li>
                    <li><a href="<?php echo BASE_URL; ?>?page=about-us" class="text-slate-400 hover:text-brand-primary transition-colors duration-300 flex items-center gap-2 group"><span class="w-1.5 h-1.5 bg-brand-primary rounded-full opacity-0 group-hover:opacity-100 transition-opacity"></span>About Us</a></li>
                    <li><a href="<?php echo BASE_URL; ?>?page=services" class="text-slate-400 hover:text-brand-primary transition-colors duration-300 flex items-center gap-2 group"><span class="w-1.5 h-1.5 bg-brand-primary rounded-full opacity-0 group-hover:opacity-100 transition-opacity"></span>Services</a></li>
                    <li><a href="<?php echo BASE_URL; ?>?page=contact-us" class="text-slate-400 hover:text-brand-primary transition-colors duration-300 flex items-center gap-2 group"><span class="w-1.5 h-1.5 bg-brand-primary rounded-full opacity-0 group-hover:opacity-100 transition-opacity"></span>Contact</a></li>
                    <li><a href="<?php echo BASE_URL; ?>?page=careers" class="text-slate-400 hover:text-brand-primary transition-colors duration-300 flex items-center gap-2 group"><span class="w-1.5 h-1.5 bg-brand-primary rounded-full opacity-0 group-hover:opacity-100 transition-opacity"></span>Careers</a></li>
                </ul>
            </div>
            
            <!-- Products -->
            <div>
                <h4 class="font-bold text-lg mb-6 text-white">Products</h4>
                <ul class="space-y-4">
                    <li><a href="<?php echo BASE_URL; ?>?page=products" class="text-slate-400 hover:text-brand-primary transition-colors duration-300 flex items-center gap-2 group"><span class="w-1.5 h-1.5 bg-brand-primary rounded-full opacity-0 group-hover:opacity-100 transition-opacity"></span>APIs</a></li>
                    <li><a href="<?php echo BASE_URL; ?>?page=products" class="text-slate-400 hover:text-brand-primary transition-colors duration-300 flex items-center gap-2 group"><span class="w-1.5 h-1.5 bg-brand-primary rounded-full opacity-0 group-hover:opacity-100 transition-opacity"></span>Fine Chemicals</a></li>
                    <li><a href="<?php echo BASE_URL; ?>?page=products" class="text-slate-400 hover:text-brand-primary transition-colors duration-300 flex items-center gap-2 group"><span class="w-1.5 h-1.5 bg-brand-primary rounded-full opacity-0 group-hover:opacity-100 transition-opacity"></span>Intermediates</a></li>
                    <li><a href="<?php echo BASE_URL; ?>?page=quality-control" class="text-slate-400 hover:text-brand-primary transition-colors duration-300 flex items-center gap-2 group"><span class="w-1.5 h-1.5 bg-brand-primary rounded-full opacity-0 group-hover:opacity-100 transition-opacity"></span>Quality Control</a></li>
                </ul>
            </div>
            
            <!-- Contact Info -->
            <div>
                <h4 class="font-bold text-lg mb-6 text-white">Get In Touch</h4>
                <ul class="space-y-5">
                    <li class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-lg bg-white/10 flex items-center justify-center flex-shrink-0 mt-1">
                            <svg class="w-5 h-5 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <div>
                            <p class="text-slate-500 text-xs uppercase tracking-wider mb-1">Email</p>
                            <a href="mailto:sales@karuneshremedies.com" class="text-white hover:text-brand-primary transition-colors">sales@karuneshremedies.com</a>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-lg bg-white/10 flex items-center justify-center flex-shrink-0 mt-1">
                            <svg class="w-5 h-5 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        </div>
                        <div>
                            <p class="text-slate-500 text-xs uppercase tracking-wider mb-1">Phone</p>
                            <a href="tel:+91XXXXXXXXXX" class="text-white hover:text-brand-primary transition-colors">+91-XXXXX-XXXXX</a>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
        
        <!-- Divider -->
        <div class="border-t border-white/10"></div>
    </div>

    <!-- Bottom Footer -->
    <div class="bg-black/20 py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4 text-sm text-slate-400">
                <p>&copy; 2024 Karunesh Remedies Pvt. Ltd. All rights reserved.</p>
                <p class="text-slate-500 italic">"Deals begin with Handshakes, not Signatures"</p>
                <div class="flex space-x-6">
                    <a href="#" class="hover:text-brand-primary transition-colors">Privacy</a>
                    <a href="#" class="hover:text-brand-primary transition-colors">Terms</a>
                    <a href="#" class="hover:text-brand-primary transition-colors">Disclaimer</a>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- AOS Library -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<!-- Main JavaScript -->
<script src="<?php echo ASSETS_URL; ?>/js/main.js"></script>

</body>
</html>
