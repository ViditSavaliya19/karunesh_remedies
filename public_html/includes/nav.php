<?php
/**
 * Navigation Component - Premium Design
 */
?>
<nav id="main-nav" class="bg-white/95 backdrop-blur-md shadow-sm fixed top-0 left-0 right-0 z-50 transition-all duration-500">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20 md:h-24 transition-all duration-300">
            <!-- Logo -->
            <div class="flex-shrink-0">
                <a href="<?php echo BASE_URL; ?>" class="flex items-center space-x-2 group">
                    <img src="<?php echo ASSETS_URL; ?>/images/logo.png" alt="Karunesh Remedies Logo" class="h-16 md:h-20 w-auto transition-transform duration-300 group-hover:scale-105">
                </a>
            </div>
            
            <!-- Desktop Menu -->
            <div class="hidden md:flex space-x-1 lg:space-x-2">
                <a href="<?php echo BASE_URL; ?>" class="nav-link relative px-4 py-2 text-slate-700 hover:text-brand-primary font-medium transition-all duration-300 rounded-lg hover:bg-brand-light">Home</a>
                <a href="<?php echo BASE_URL; ?>/about-us" class="nav-link relative px-4 py-2 text-slate-700 hover:text-brand-primary font-medium transition-all duration-300 rounded-lg hover:bg-brand-light">About</a>
                <a href="<?php echo BASE_URL; ?>/manufacturing" class="nav-link relative px-4 py-2 text-slate-700 hover:text-brand-primary font-medium transition-all duration-300 rounded-lg hover:bg-brand-light">Manufacturing</a>
                <a href="<?php echo BASE_URL; ?>/services" class="nav-link relative px-4 py-2 text-slate-700 hover:text-brand-primary font-medium transition-all duration-300 rounded-lg hover:bg-brand-light">Services</a>
                <a href="<?php echo BASE_URL; ?>/products" class="nav-link relative px-4 py-2 text-slate-700 hover:text-brand-primary font-medium transition-all duration-300 rounded-lg hover:bg-brand-light">Products</a>
                <a href="<?php echo BASE_URL; ?>/quality-control" class="nav-link relative px-4 py-2 text-slate-700 hover:text-brand-primary font-medium transition-all duration-300 rounded-lg hover:bg-brand-light">Quality</a>
                <a href="<?php echo BASE_URL; ?>/contact-us" class="nav-link relative px-4 py-2 text-slate-700 hover:text-brand-primary font-medium transition-all duration-300 rounded-lg hover:bg-brand-light">Contact</a>
                <a href="<?php echo ASSETS_URL; ?>/Karunesh Remedies Brochure.pdf" target="_blank" rel="noopener noreferrer" class="nav-link relative px-4 py-2 text-slate-700 hover:text-brand-primary font-medium transition-all duration-300 rounded-lg hover:bg-brand-light flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                    </svg>
                    Brochure
                </a>
            
            <!-- CTA Button -->
            <div class="hidden sm:flex items-center space-x-4">
                <a href="<?php echo BASE_URL; ?>/contact-us" class="btn-premium bg-brand-primary text-white px-6 py-2.5 rounded-lg font-semibold shadow-lg hover:shadow-xl transition-all duration-300">
                    Get Quote
                </a>
            </div>
            
            <!-- Mobile Menu Button -->
            <div class="md:hidden">
                <button id="mobile-menu-btn" class="inline-flex items-center justify-center p-2 rounded-lg text-slate-700 hover:bg-brand-light focus:outline-none transition-colors duration-300">
                    <svg class="w-6 h-6 menu-icon transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                    <svg class="w-6 h-6 close-icon hidden transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden overflow-hidden transition-all duration-500 max-h-0 opacity-0">
            <div class="pb-4 pt-2 space-y-1 border-t border-slate-200">
                <a href="<?php echo BASE_URL; ?>" class="block px-4 py-3 text-slate-700 hover:bg-brand-light hover:text-brand-primary rounded-lg transition-all duration-300 transform hover:translate-x-2">Home</a>
                <a href="<?php echo BASE_URL; ?>/about-us" class="block px-4 py-3 text-slate-700 hover:bg-brand-light hover:text-brand-primary rounded-lg transition-all duration-300 transform hover:translate-x-2">About</a>
                <a href="<?php echo BASE_URL; ?>/manufacturing" class="block px-4 py-3 text-slate-700 hover:bg-brand-light hover:text-brand-primary rounded-lg transition-all duration-300 transform hover:translate-x-2">Manufacturing</a>
                <a href="<?php echo BASE_URL; ?>/services" class="block px-4 py-3 text-slate-700 hover:bg-brand-light hover:text-brand-primary rounded-lg transition-all duration-300 transform hover:translate-x-2">Services</a>
                <a href="<?php echo BASE_URL; ?>/products" class="block px-4 py-3 text-slate-700 hover:bg-brand-light hover:text-brand-primary rounded-lg transition-all duration-300 transform hover:translate-x-2">Products</a>
                <a href="<?php echo BASE_URL; ?>/quality-control" class="block px-4 py-3 text-slate-700 hover:bg-brand-light hover:text-brand-primary rounded-lg transition-all duration-300 transform hover:translate-x-2">Quality Control</a>
                <a href="<?php echo BASE_URL; ?>/contact-us" class="block px-4 py-3 text-slate-700 hover:bg-brand-light hover:text-brand-primary rounded-lg transition-all duration-300 transform hover:translate-x-2">Contact</a>
                <a href="<?php echo ASSETS_URL; ?>/Karunesh Remedies Brochure.pdf" target="_blank" rel="noopener noreferrer" class="block px-4 py-3 text-slate-700 hover:bg-brand-light hover:text-brand-primary rounded-lg transition-all duration-300 transform hover:translate-x-2 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                    </svg>
                    Download Brochure
                </a>
                    <a href="<?php echo BASE_URL; ?>/contact-us" class="btn-premium block text-center bg-brand-primary text-white px-6 py-3 rounded-lg font-semibold shadow-lg">
                        Get Quote
                    </a>
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- Spacer for fixed nav -->
<div class="h-20 md:h-24"></div>
