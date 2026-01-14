<?php
/**
 * Homepage - Karunesh Remedies
 * Professional Pharmaceutical Manufacturer Website
 * Premium Design with Smooth Animations
 */
?>
<main id="main-content">
    <!-- Hero Section with Image Carousel & Ken Burns Effect -->
    <section class="relative w-full overflow-hidden hero-carousel" style="background: #1a1a1a;">
        <!-- Carousel Container -->
        <div class="relative w-full h-full">
            <!-- Slide 1 -->
            <div class="carousel-slide absolute w-full h-full opacity-100 carousel-image-wrapper" 
                 data-title="Premium Pharmaceutical Solutions" 
                 data-description="Leading manufacturer of bulk drugs, APIs, and pharmaceutical intermediates with 25+ years of excellence">
                <img src="<?php echo ASSETS_URL; ?>/images/hero1.jpg" alt="Pharmaceutical Excellence" class="w-full h-full object-cover ken-burns-image">
                <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/40 to-transparent"></div>
            </div>
            
            <!-- Slide 2 -->
            <div class="carousel-slide absolute w-full h-full opacity-0 carousel-image-wrapper" 
                 data-title="Worldwide Pharmaceutical Exports" 
                 data-description="Trusted export partner delivering quality APIs and bulk drugs to 40+ countries across 5 continents">
                <img src="<?php echo ASSETS_URL; ?>/images/hero2.png" alt="Manufacturing Facility" class="w-full h-full object-cover ken-burns-image">
                <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/40 to-transparent"></div>
            </div>
            
            <!-- Slide 3 -->
            <div class="carousel-slide absolute w-full h-full opacity-0 carousel-image-wrapper" 
                 data-title="Certified Manufacturing Excellence" 
                 data-description="WHO-GMP & ISO certified facilities ensuring consistent quality and regulatory compliance worldwide">
                <img src="<?php echo ASSETS_URL; ?>/images/hero3.png" alt="Quality Control" class="w-full h-full object-cover ken-burns-image">
                <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/40 to-transparent"></div>
            </div>
            
            <!-- Slide 4 -->
            <div class="carousel-slide absolute w-full h-full opacity-0 carousel-image-wrapper" 
                 data-title="Advanced Research Capabilities" 
                 data-description="Custom synthesis and contract manufacturing backed by cutting-edge R&D infrastructure">
                <img src="<?php echo ASSETS_URL; ?>/images/hero4.jpg" alt="Expert Team" class="w-full h-full object-cover ken-burns-image">
                <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/40 to-transparent"></div>
            </div>

            <!-- Content Overlay with Staggered Animations -->
            <div class="absolute inset-0 flex items-center z-10 px-4 sm:px-6 lg:px-8 pb-16 sm:pb-20">
                <div class="max-w-7xl mx-auto w-full">
                    <div class="max-w-3xl">
                        <div class="hero-content-animate">
                            <span class="inline-block bg-white/10 backdrop-blur-md text-white px-5 py-2.5 rounded-full text-sm font-semibold mb-6 border border-white/20 animate-fadeInUp" style="animation-delay: 0.2s;">
                                <span class="inline-block w-2 h-2 bg-green-400 rounded-full mr-2 animate-pulse"></span>
                                WHO-GMP & ISO Certified Manufacturer
                            </span>
                        </div>
                        <h1 id="carousel-title" class="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-bold mb-6 leading-tight text-white animate-fadeInUp" style="animation-delay: 0.4s;">
                            <span class="block">Premium</span>
                            <span class="block gradient-text bg-gradient-to-r from-cyan-300 via-brand-primary to-blue-300 bg-clip-text text-transparent">Pharmaceutical</span>
                            <span class="block">Solutions</span>
                        </h1>
                        <p id="carousel-description" class="text-lg sm:text-xl md:text-2xl text-white/90 mb-8 font-light leading-relaxed max-w-2xl animate-fadeInUp" style="animation-delay: 0.6s;">
                            Leading manufacturer of bulk drugs, APIs, and pharmaceutical intermediates with 25+ years of excellence
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4 animate-fadeInUp" style="animation-delay: 0.8s;">
                            <a href="<?php echo BASE_URL; ?>?page=contact-us" class="btn-premium group bg-brand-primary text-white px-8 py-4 rounded-xl font-bold inline-flex items-center justify-center gap-2 text-lg shadow-2xl shadow-brand-primary/30">
                                Get Free Quote
                                <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                </svg>
                            </a>
                            <a href="<?php echo BASE_URL; ?>?page=products" class="btn-premium group border-2 border-white/30 text-white px-8 py-4 rounded-xl font-bold backdrop-blur-sm bg-white/5 inline-flex items-center justify-center gap-2 text-lg hover:bg-white hover:text-slate-900">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                View Products
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Carousel Controls - Modern Dots -->
            <div class="absolute bottom-6 sm:bottom-8 left-1/2 transform -translate-x-1/2 z-20 flex gap-3 pointer-events-auto">
                <button class="carousel-dot w-12 h-1.5 rounded-full bg-white opacity-100 transition-all duration-500 hover:opacity-100 cursor-pointer shadow-lg" data-slide="0"></button>
                <button class="carousel-dot w-8 h-1.5 rounded-full bg-white opacity-40 transition-all duration-500 hover:opacity-70 cursor-pointer shadow-lg" data-slide="1"></button>
                <button class="carousel-dot w-8 h-1.5 rounded-full bg-white opacity-40 transition-all duration-500 hover:opacity-70 cursor-pointer shadow-lg" data-slide="2"></button>
                <button class="carousel-dot w-8 h-1.5 rounded-full bg-white opacity-40 transition-all duration-500 hover:opacity-70 cursor-pointer shadow-lg" data-slide="3"></button>
            </div>

            <!-- Previous Button -->
            <button class="carousel-prev absolute left-4 sm:left-8 lg:left-12 top-1/2 transform -translate-y-1/2 z-20 bg-white/10 hover:bg-white/30 text-white p-3 sm:p-4 rounded-full transition-all duration-300 hover:scale-110 active:scale-95 backdrop-blur-md pointer-events-auto border border-white/20 group">
                <svg class="w-5 h-5 sm:w-6 sm:h-6 transform group-hover:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </button>

            <!-- Next Button -->
            <button class="carousel-next absolute right-4 sm:right-8 lg:right-12 top-1/2 transform -translate-y-1/2 z-20 bg-white/10 hover:bg-white/30 text-white p-3 sm:p-4 rounded-full transition-all duration-300 hover:scale-110 active:scale-95 backdrop-blur-md pointer-events-auto border border-white/20 group">
                <svg class="w-5 h-5 sm:w-6 sm:h-6 transform group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </button>

            <!-- Scroll Indicator -->
            <div class="absolute bottom-20 sm:bottom-24 right-8 z-20 hidden lg:flex flex-col items-center gap-2 text-white/60">
                <span class="text-xs uppercase tracking-widest rotate-90 origin-center mb-8">Scroll</span>
                <div class="w-px h-16 bg-gradient-to-b from-white/60 to-transparent animate-pulse"></div>
            </div>
        </div>
    </section>

    <!-- Laboratory / About Section - Like Reference Design -->
    <section class="py-20 bg-white overflow-hidden relative">
        <!-- Background Decorative Elements -->
        <div class="absolute top-20 right-0 w-96 h-96 opacity-5">
            <img src="<?php echo ASSETS_URL; ?>/images/hero2.png" alt="" class="w-full h-full object-cover">
        </div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20 items-center">
                <!-- Left Side - Doctor Image with Hexagon Decorations -->
                <div class="relative" data-aos="fade-right">
                    <!-- Hexagon Decorations -->
                    <div class="absolute -left-8 bottom-1/4 w-32 h-36 z-0">
                        <svg viewBox="0 0 100 115" class="w-full h-full">
                            <polygon points="50 0, 100 28.75, 100 86.25, 50 115, 0 86.25, 0 28.75" fill="none" stroke="#1B94AB" stroke-width="3" class="animate-pulse"/>
                        </svg>
                    </div>
                    <div class="absolute top-1/4 right-10 w-24 h-28 z-0">
                        <svg viewBox="0 0 100 115" class="w-full h-full">
                            <polygon points="50 0, 100 28.75, 100 86.25, 50 115, 0 86.25, 0 28.75" fill="none" stroke="#10B981" stroke-width="2" opacity="0.6"/>
                        </svg>
                    </div>
                    
                    <!-- Doctor Image -->
                    <div class="relative z-10">
                        <img src="<?php echo ASSETS_URL; ?>/images/doctor.png" alt="Pharmaceutical Expert" class="w-full max-w-lg mx-auto relative z-10">
                        
                        <!-- Years of Experience Badge -->
                        <div class="absolute bottom-10 right-0 lg:right-10 bg-white px-8 py-6 rounded-lg shadow-xl border-2 border-dashed border-brand-primary z-20" data-aos="zoom-in" data-aos-delay="300">
                            <div class="text-center">
                                <span class="text-5xl font-bold text-brand-primary block counter" data-target="17">0</span>
                                <span class="text-slate-600 text-sm">Years of<br>Experience</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Right Side - Content -->
                <div data-aos="fade-left">
                    <span class="inline-block bg-brand-light text-brand-primary px-5 py-2 rounded-full text-sm font-semibold mb-6 uppercase tracking-wider">Laboratory</span>
                    
                    <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-slate-900 mb-6 leading-tight">
                        We Provide Reliable & High-Quality Service
                    </h2>
                    
                    <p class="text-slate-600 text-lg leading-relaxed mb-6">
                        Karunesh Remedies is working from 2007 and is well known cGMP authorized Active Pharmaceutical Ingredients and Pharmaceutical Exporting and Manufacturing Division. The company is operating from the Indian chemical hub, which is GIDC Panoli, Ankleshwar, Gujarat.
                    </p>
                    
                    <p class="text-slate-700 font-medium mb-6">We are undertaking following services:</p>
                    
                    <ul class="space-y-4 mb-8">
                        <li class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-brand-primary flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-slate-700">Scale up studies for any given process</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-brand-primary flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-slate-700">Regulatory documentation, including DMFs (CTD format)</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-brand-primary flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-slate-700">Custom synthesis and contract manufacturing</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-brand-primary flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-slate-700">Quality assurance and compliance support</span>
                        </li>
                    </ul>
                    
                    <a href="<?php echo BASE_URL; ?>?page=about-us" class="btn-premium inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white px-8 py-4 rounded-lg font-semibold shadow-lg transition-all duration-300">
                        Know More
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section with Counter Animation -->
    <section class="py-20 bg-brand-primary relative overflow-hidden">
        <!-- Background Decorative Shapes -->
        <div class="absolute inset-0">
            <!-- Top left blob -->
            <div class="absolute top-0 left-0 w-64 h-64 bg-white/10 rounded-full -translate-x-1/2 -translate-y-1/2 blur-3xl"></div>
            <!-- Bottom right blob -->
            <div class="absolute bottom-0 right-0 w-96 h-96 bg-white/5 rounded-full translate-x-1/3 translate-y-1/3 blur-2xl"></div>
            <!-- Decorative rounded rectangle -->
            <div class="absolute top-1/2 right-20 -translate-y-1/2 w-48 h-32 bg-white/5 rounded-3xl rotate-12 hidden lg:block"></div>
        </div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 lg:gap-12">
                <!-- Stat 1 -->
                <div class="text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="flex justify-center mb-4">
                        <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center backdrop-blur-sm">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="text-4xl md:text-5xl font-bold text-white mb-2">
                        <span class="counter" data-target="320">0</span>+
                    </div>
                    <p class="text-white/80 font-medium">Hours Generated</p>
                </div>
                
                <!-- Stat 2 -->
                <div class="text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="flex justify-center mb-4">
                        <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center backdrop-blur-sm">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="text-4xl md:text-5xl font-bold text-white mb-2">
                        <span class="counter" data-target="94">0</span>k+
                    </div>
                    <p class="text-white/80 font-medium">Tasks Completed</p>
                </div>
                
                <!-- Stat 3 -->
                <div class="text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="flex justify-center mb-4">
                        <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center backdrop-blur-sm">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="text-4xl md:text-5xl font-bold text-white mb-2">
                        <span class="counter" data-target="50">0</span>k+
                    </div>
                    <p class="text-white/80 font-medium">Worldwide Users</p>
                </div>
                
                <!-- Stat 4 -->
                <div class="text-center" data-aos="fade-up" data-aos-delay="400">
                    <div class="flex justify-center mb-4">
                        <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center backdrop-blur-sm">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="text-4xl md:text-5xl font-bold text-white mb-2">
                        <span class="counter" data-target="45">0</span>k+
                    </div>
                    <p class="text-white/80 font-medium">Projects Completed</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Premium Hot Products Section -->
    <section class="py-20 bg-gradient-to-b from-white via-slate-50 to-white overflow-hidden" itemscope itemtype="https://schema.org/ItemList">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="text-center mb-12" data-aos="fade-up">
                <span class="inline-block bg-gradient-to-r from-brand-primary to-cyan-500 text-white px-6 py-2 rounded-full text-sm font-bold mb-4 uppercase tracking-wider shadow-lg">
                    Our Products
                </span>
                <h2 class="text-4xl md:text-5xl font-bold text-slate-900 mb-4" itemprop="name">
                    Premium <span class="text-brand-primary">API Products</span>
                </h2>
                <p class="text-lg text-slate-600 max-w-2xl mx-auto">
                    High-quality Active Pharmaceutical Ingredients manufactured under WHO-GMP standards
                </p>
            </div>
            
            <!-- Products Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6" data-aos="fade-up" data-aos-delay="100">
                <?php 
                $products = [
                    ['name' => 'Cetirizine Dihydrochloride', 'category' => 'Antihistamine'],
                    ['name' => 'Levocetirizine Hydrochloride', 'category' => 'Antihistamine'],
                    ['name' => 'Bupropion Hydrochloride', 'category' => 'Antidepressant'],
                    ['name' => 'Ticagrelor', 'category' => 'Antiplatelet'],
                    ['name' => 'Chlorpheniramine Maleate', 'category' => 'Antihistamine'],
                    ['name' => 'Doxofylline', 'category' => 'Bronchodilator'],
                    ['name' => 'Etoricoxib', 'category' => 'NSAID'],
                    ['name' => 'Benfotiamine', 'category' => 'Vitamin Derivative'],
                    ['name' => 'Cilostazol', 'category' => 'Antiplatelet'],
                    ['name' => 'Clopidogrel Bisulphate', 'category' => 'Antiplatelet'],
                    ['name' => 'Clotrimazole', 'category' => 'Antifungal'],
                    ['name' => 'Quetiapine Fumarate', 'category' => 'Antipsychotic']
                ];
                
                foreach($products as $index => $product): 
                ?>
                <a href="<?php echo BASE_URL; ?>?page=products" 
                   class="group relative bg-white rounded-xl p-6 shadow-md hover:shadow-2xl transition-all duration-500 border border-slate-100 hover:border-brand-primary/30 card-lift overflow-hidden"
                   itemprop="itemListElement" itemscope itemtype="https://schema.org/Product"
                   data-aos="fade-up" data-aos-delay="<?php echo 100 + ($index * 50); ?>">
                    
                    <!-- Decorative Background -->
                    <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-brand-primary/5 to-transparent rounded-bl-full opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    
                    <!-- Icon -->
                    <div class="flex items-start gap-4 relative z-10">
                        <div class="flex-shrink-0 w-12 h-12 bg-gradient-to-br from-brand-light to-brand-primary/20 rounded-xl flex items-center justify-center group-hover:scale-110 group-hover:rotate-6 transition-all duration-500">
                            <svg class="w-6 h-6 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                            </svg>
                        </div>
                        
                        <div class="flex-1">
                            <h3 class="font-bold text-slate-900 mb-2 group-hover:text-brand-primary transition-colors leading-tight" itemprop="name">
                                <?php echo $product['name']; ?>
                            </h3>
                            <span class="inline-block bg-slate-100 group-hover:bg-brand-light text-slate-600 group-hover:text-brand-primary text-xs px-3 py-1 rounded-full font-medium transition-colors">
                                <?php echo $product['category']; ?>
                            </span>
                        </div>
                    </div>
                    
                    <!-- Arrow Icon -->
                    <div class="mt-4 flex items-center gap-2 text-brand-primary opacity-0 group-hover:opacity-100 transition-all duration-300 transform translate-x-0 group-hover:translate-x-2">
                        <span class="text-sm font-semibold">View Details</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
            
            <!-- View All Button -->
            <div class="text-center mt-12" data-aos="fade-up" data-aos-delay="200">
                <a href="<?php echo BASE_URL; ?>?page=products" class="btn-premium inline-flex items-center gap-3 bg-gradient-to-r from-brand-primary to-cyan-600 text-white px-10 py-4 rounded-xl font-bold shadow-xl hover:shadow-2xl transition-all duration-300 group">
                    View All Products
                    <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Core Values Section -->
    <section class="py-24 bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16" data-aos="fade-up">
                <span class="inline-block bg-brand-light text-brand-primary px-4 py-2 rounded-full text-sm font-semibold mb-4">Why Us</span>
                <h2 class="text-3xl md:text-5xl font-bold text-slate-900 mb-4">Why Choose Karunesh Remedies?</h2>
                <p class="text-lg md:text-xl text-slate-600 max-w-2xl mx-auto">Performance excellence driven by consistency, credibility, and continuous growth</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Value 1 -->
                <div class="group bg-white p-8 rounded-2xl border border-slate-100 hover:border-brand-primary/20 hover:shadow-xl transition-all duration-500 card-lift" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-16 h-16 bg-gradient-to-br from-brand-light to-brand-primary/10 rounded-2xl mb-6 flex items-center justify-center group-hover:scale-110 group-hover:rotate-3 transition-transform duration-500">
                        <svg class="w-8 h-8 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3 group-hover:text-brand-primary transition-colors">GMP & ISO Certified</h3>
                    <p class="text-slate-600 leading-relaxed">ISO 9001, WHO-GMP certified manufacturing facilities ensuring highest quality standards and regulatory compliance globally.</p>
                </div>
                
                <!-- Value 2 -->
                <div class="group bg-white p-8 rounded-2xl border border-slate-100 hover:border-brand-primary/20 hover:shadow-xl transition-all duration-500 card-lift" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-16 h-16 bg-gradient-to-br from-brand-light to-brand-primary/10 rounded-2xl mb-6 flex items-center justify-center group-hover:scale-110 group-hover:rotate-3 transition-transform duration-500">
                        <svg class="w-8 h-8 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3 group-hover:text-brand-primary transition-colors">Global Reach</h3>
                    <p class="text-slate-600 leading-relaxed">Exporting to 50+ countries with export-ready products, proper documentation, and commitment to regulatory requirements.</p>
                </div>
                
                <!-- Value 3 -->
                <div class="group bg-white p-8 rounded-2xl border border-slate-100 hover:border-brand-primary/20 hover:shadow-xl transition-all duration-500 card-lift" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-16 h-16 bg-gradient-to-br from-brand-light to-brand-primary/10 rounded-2xl mb-6 flex items-center justify-center group-hover:scale-110 group-hover:rotate-3 transition-transform duration-500">
                        <svg class="w-8 h-8 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3 group-hover:text-brand-primary transition-colors">Advanced Infrastructure</h3>
                    <p class="text-slate-600 leading-relaxed">State-of-the-art manufacturing facilities equipped with modern technology and staffed by skilled pharmaceutical professionals.</p>
                </div>

                <!-- Value 4 -->
                <div class="group bg-white p-8 rounded-2xl border border-slate-100 hover:border-brand-primary/20 hover:shadow-xl transition-all duration-500 card-lift" data-aos="fade-up" data-aos-delay="400">
                    <div class="w-16 h-16 bg-gradient-to-br from-brand-light to-brand-primary/10 rounded-2xl mb-6 flex items-center justify-center group-hover:scale-110 group-hover:rotate-3 transition-transform duration-500">
                        <svg class="w-8 h-8 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3 group-hover:text-brand-primary transition-colors">Innovation Focus</h3>
                    <p class="text-slate-600 leading-relaxed">Continuous research and development to deliver innovative pharmaceutical solutions that meet evolving market demands.</p>
                </div>

                <!-- Value 5 -->
                <div class="group bg-white p-8 rounded-2xl border border-slate-100 hover:border-brand-primary/20 hover:shadow-xl transition-all duration-500 card-lift" data-aos="fade-up" data-aos-delay="500">
                    <div class="w-16 h-16 bg-gradient-to-br from-brand-light to-brand-primary/10 rounded-2xl mb-6 flex items-center justify-center group-hover:scale-110 group-hover:rotate-3 transition-transform duration-500">
                        <svg class="w-8 h-8 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3 group-hover:text-brand-primary transition-colors">Strategic Partnerships</h3>
                    <p class="text-slate-600 leading-relaxed">Strong partnerships with leading pharmaceutical companies worldwide, built on trust, quality, and consistent performance.</p>
                </div>

                <!-- Value 6 -->
                <div class="group bg-white p-8 rounded-2xl border border-slate-100 hover:border-brand-primary/20 hover:shadow-xl transition-all duration-500 card-lift" data-aos="fade-up" data-aos-delay="600">
                    <div class="w-16 h-16 bg-gradient-to-br from-brand-light to-brand-primary/10 rounded-2xl mb-6 flex items-center justify-center group-hover:scale-110 group-hover:rotate-3 transition-transform duration-500">
                        <svg class="w-8 h-8 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3 group-hover:text-brand-primary transition-colors">Sustainability</h3>
                    <p class="text-slate-600 leading-relaxed">Committed to eco-friendly practices, waste management, and minimizing carbon footprint in all operations.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Manufacturing Excellence -->
    <section class="py-24 bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div data-aos="fade-right">
                    <span class="inline-block bg-brand-light text-brand-primary px-4 py-2 rounded-full text-sm font-semibold mb-4">Manufacturing</span>
                    <h2 class="text-3xl md:text-5xl font-bold text-slate-900 mb-6">Manufacturing Excellence</h2>
                    <p class="text-lg text-slate-600 mb-8 leading-relaxed">
                        Our state-of-the-art manufacturing facilities are equipped with the latest technology and staffed by experienced pharmaceutical professionals committed to delivering consistent quality.
                    </p>
                    <ul class="space-y-6">
                        <li class="flex gap-4 group" data-aos="fade-up" data-aos-delay="100">
                            <span class="flex-shrink-0 w-12 h-12 bg-brand-light rounded-xl flex items-center justify-center group-hover:bg-brand-primary group-hover:scale-110 transition-all duration-300">
                                <svg class="w-6 h-6 text-brand-primary group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </span>
                            <div>
                                <h4 class="font-bold text-slate-900 text-lg">WHO-GMP Certified Facilities</h4>
                                <p class="text-slate-600">Globally recognized manufacturing standards</p>
                            </div>
                        </li>
                        <li class="flex gap-4 group" data-aos="fade-up" data-aos-delay="200">
                            <span class="flex-shrink-0 w-12 h-12 bg-brand-light rounded-xl flex items-center justify-center group-hover:bg-brand-primary group-hover:scale-110 transition-all duration-300">
                                <svg class="w-6 h-6 text-brand-primary group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </span>
                            <div>
                                <h4 class="font-bold text-slate-900 text-lg">Advanced Technology</h4>
                                <p class="text-slate-600">Modern equipment and automation systems</p>
                            </div>
                        </li>
                        <li class="flex gap-4 group" data-aos="fade-up" data-aos-delay="300">
                            <span class="flex-shrink-0 w-12 h-12 bg-brand-light rounded-xl flex items-center justify-center group-hover:bg-brand-primary group-hover:scale-110 transition-all duration-300">
                                <svg class="w-6 h-6 text-brand-primary group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </span>
                            <div>
                                <h4 class="font-bold text-slate-900 text-lg">Quality Assurance</h4>
                                <p class="text-slate-600">Rigorous testing and quality control protocols</p>
                            </div>
                        </li>
                        <li class="flex gap-4 group" data-aos="fade-up" data-aos-delay="400">
                            <span class="flex-shrink-0 w-12 h-12 bg-brand-light rounded-xl flex items-center justify-center group-hover:bg-brand-primary group-hover:scale-110 transition-all duration-300">
                                <svg class="w-6 h-6 text-brand-primary group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </span>
                            <div>
                                <h4 class="font-bold text-slate-900 text-lg">Expert Team</h4>
                                <p class="text-slate-600">Experienced pharmaceutical professionals</p>
                            </div>
                        </li>
                    </ul>
                    <a href="<?php echo BASE_URL; ?>?page=services" class="btn-premium inline-flex items-center gap-2 mt-10 bg-brand-primary text-white px-8 py-4 rounded-xl font-bold shadow-lg shadow-brand-primary/30">
                        Explore Our Services
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                </div>
                <div class="relative" data-aos="fade-left">
                    <!-- Services Image Carousel -->
                    <div class="relative rounded-2xl overflow-hidden shadow-2xl" style="height: 500px; z-index: 1;">
                        <!-- Carousel Container -->
                        <div class="relative w-full h-full">
                            <!-- Slide 1 -->
                            <div class="services-carousel-slide absolute w-full h-full opacity-100">
                                <img src="<?php echo ASSETS_URL; ?>/images/services/01.jpg" alt="Manufacturing Facility" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-t from-brand-primary/20 to-transparent"></div>
                            </div>
                            
                            <!-- Slide 2 -->
                            <div class="services-carousel-slide absolute w-full h-full opacity-0">
                                <img src="<?php echo ASSETS_URL; ?>/images/services/02.jpg" alt="Advanced Technology" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-t from-brand-primary/20 to-transparent"></div>
                            </div>
                            
                            <!-- Slide 3 -->
                            <div class="services-carousel-slide absolute w-full h-full opacity-0">
                                <img src="<?php echo ASSETS_URL; ?>/images/services/03.jpg" alt="Quality Control" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-t from-brand-primary/20 to-transparent"></div>
                            </div>

                            <!-- Previous Button -->
                            <button class="services-carousel-prev absolute left-4 top-1/2 transform -translate-y-1/2 z-20 bg-white/20 hover:bg-white/40 text-white p-3 rounded-full transition-all duration-300 hover:scale-110 backdrop-blur-md border border-white/30">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                </svg>
                            </button>

                            <!-- Next Button -->
                            <button class="services-carousel-next absolute right-4 top-1/2 transform -translate-y-1/2 z-20 bg-white/20 hover:bg-white/40 text-white p-3 rounded-full transition-all duration-300 hover:scale-110 backdrop-blur-md border border-white/30">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </button>

                            <!-- Dots Navigation -->
                            <div class="absolute bottom-6 left-1/2 transform -translate-x-1/2 z-20 flex gap-2">
                                <button class="services-carousel-dot w-2.5 h-2.5 rounded-full bg-white opacity-100 transition-all duration-300 hover:opacity-100 shadow-lg" data-slide="0"></button>
                                <button class="services-carousel-dot w-2.5 h-2.5 rounded-full bg-white opacity-40 transition-all duration-300 hover:opacity-70 shadow-lg" data-slide="1"></button>
                                <button class="services-carousel-dot w-2.5 h-2.5 rounded-full bg-white opacity-40 transition-all duration-300 hover:opacity-70 shadow-lg" data-slide="2"></button>
                            </div>
                        </div>
                    </div>
                    <!-- Floating Stats Card -->
                    <div class="absolute -bottom-8 -left-8 bg-white p-6 rounded-2xl shadow-xl" style="z-index: 10;" data-aos="zoom-in" data-aos-delay="300">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 bg-brand-primary rounded-xl flex items-center justify-center">
                                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                                </svg>
                            </div>
                            <div>
                                <div class="text-2xl font-bold text-slate-900">WHO-GMP</div>
                                <div class="text-slate-500">Certified</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="relative py-24 bg-gradient-to-br from-slate-900 via-slate-800 to-brand-primary overflow-hidden">
        <!-- Background Effects -->
        <div class="absolute inset-0">
            <div class="absolute top-0 left-1/4 w-96 h-96 bg-brand-primary/30 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-cyan-500/20 rounded-full blur-3xl"></div>
        </div>
        
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <div data-aos="fade-up">
                <span class="inline-block bg-white/10 backdrop-blur-md text-white px-4 py-2 rounded-full text-sm font-semibold mb-6 border border-white/20">
                    Partner With Us
                </span>
                <h2 class="text-3xl md:text-5xl font-bold text-white mb-6">Ready to Partner With Karunesh Remedies?</h2>
                <p class="text-xl text-white/80 mb-10 leading-relaxed max-w-2xl mx-auto">
                    Get a custom quote for your pharmaceutical needs. Our expert team is ready to support your requirements and deliver excellence.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="<?php echo BASE_URL; ?>?page=contact-us" class="btn-premium group inline-flex items-center justify-center gap-2 bg-white text-slate-900 px-8 py-4 rounded-xl font-bold shadow-2xl hover:bg-brand-light">
                        Contact Our Team
                        <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                    <a href="mailto:sales@karuneshremedies.com" class="btn-premium inline-flex items-center justify-center gap-2 border-2 border-white/30 text-white px-8 py-4 rounded-xl font-bold backdrop-blur-sm bg-white/5 hover:bg-white hover:text-slate-900">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        Email Us
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>
