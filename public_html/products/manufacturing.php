<?php
/**
 * Manufacturing Services Page
 */
?>
<main id="main-content">
    <!-- Page Header -->
    <section class="bg-gradient-to-r from-blue-900 to-blue-800 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-bold mb-4">Manufacturing & Services</h1>
            <p class="text-blue-100 text-lg">Contract manufacturing and custom solutions</p>
        </div>
    </section>
    
    <!-- Services Overview -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-slate-900 mb-12 text-center">Our Manufacturing Services</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-16">
                <!-- Service 1 -->
                <div class="p-8 bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg border-l-4 border-blue-600">
                    <h3 class="text-2xl font-bold text-slate-900 mb-4">Contract Manufacturing (CMO)</h3>
                    <p class="text-slate-600 mb-4">
                        We provide comprehensive contract manufacturing services for pharmaceutical companies looking to outsource production while maintaining quality control.
                    </p>
                    <ul class="space-y-2 text-slate-600 text-sm">
                        <li>✓ Dedicated production lines</li>
                        <li>✓ Flexible batch sizes</li>
                        <li>✓ Quality assurance included</li>
                        <li>✓ Regulatory support</li>
                    </ul>
                </div>
                
                <!-- Service 2 -->
                <div class="p-8 bg-gradient-to-br from-green-50 to-green-100 rounded-lg border-l-4 border-green-600">
                    <h3 class="text-2xl font-bold text-slate-900 mb-4">Technology Transfer</h3>
                    <p class="text-slate-600 mb-4">
                        Specialized services to transfer your pharmaceutical manufacturing processes to our facilities with complete documentation and training.
                    </p>
                    <ul class="space-y-2 text-slate-600 text-sm">
                        <li>✓ Process optimization</li>
                        <li>✓ Scale-up support</li>
                        <li>✓ Training programs</li>
                        <li>✓ Documentation</li>
                    </ul>
                </div>
                
                <!-- Service 3 -->
                <div class="p-8 bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg border-l-4 border-purple-600">
                    <h3 class="text-2xl font-bold text-slate-900 mb-4">Custom Synthesis</h3>
                    <p class="text-slate-600 mb-4">
                        Complex organic and inorganic synthesis services for development and commercial-scale production of specialty chemicals and pharmaceuticals.
                    </p>
                    <ul class="space-y-2 text-slate-600 text-sm">
                        <li>✓ Multi-step synthesis</li>
                        <li>✓ Chiral compounds</li>
                        <li>✓ Research support</li>
                        <li>✓ Scale-up expertise</li>
                    </ul>
                </div>
                
                <!-- Service 4 -->
                <div class="p-8 bg-gradient-to-br from-orange-50 to-orange-100 rounded-lg border-l-4 border-orange-600">
                    <h3 class="text-2xl font-bold text-slate-900 mb-4">Quality & Regulatory Services</h3>
                    <p class="text-slate-600 mb-4">
                        Comprehensive quality assurance, regulatory consulting, and compliance support to ensure your products meet international standards.
                    </p>
                    <ul class="space-y-2 text-slate-600 text-sm">
                        <li>✓ Quality control testing</li>
                        <li>✓ Regulatory documentation</li>
                        <li>✓ Stability studies</li>
                        <li>✓ Certification support</li>
                    </ul>
                </div>
            </div>
            
            <!-- Manufacturing Excellence Gallery Carousel -->
            <div class="my-16">
                <h3 class="text-2xl font-bold text-slate-900 mb-8 text-center">Manufacturing Excellence</h3>
                
                <div class="relative bg-slate-100 rounded-2xl overflow-hidden shadow-xl" style="height: 500px;">
                    <!-- Carousel Container -->
                    <div class="relative w-full h-full">
                        <!-- Slide 1 -->
                        <div class="services-carousel-slide absolute w-full h-full opacity-100">
                            <img src="<?php echo ASSETS_URL; ?>/images/services/01.jpg" alt="Manufacturing Excellence" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                        </div>
                        
                        <!-- Slide 2 -->
                        <div class="services-carousel-slide absolute w-full h-full opacity-0">
                            <img src="<?php echo ASSETS_URL; ?>/images/services/02.jpg" alt="Advanced Technology" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                        </div>
                        
                        <!-- Slide 3 -->
                        <div class="services-carousel-slide absolute w-full h-full opacity-0">
                            <img src="<?php echo ASSETS_URL; ?>/images/services/03.jpg" alt="Quality Assurance" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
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
                            <button class="services-carousel-dot w-2 h-2 rounded-full bg-white opacity-100 transition-all duration-300 hover:opacity-100" data-slide="0"></button>
                            <button class="services-carousel-dot w-2 h-2 rounded-full bg-white opacity-40 transition-all duration-300 hover:opacity-70" data-slide="1"></button>
                            <button class="services-carousel-dot w-2 h-2 rounded-full bg-white opacity-40 transition-all duration-300 hover:opacity-70" data-slide="2"></button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Facilities -->
            <div class="bg-slate-50 rounded-lg p-8">
                <h3 class="text-2xl font-bold text-slate-900 mb-6 text-center">Our Manufacturing Facilities</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="bg-white p-6 rounded-lg">
                        <div class="text-4xl mb-3">🏭</div>
                        <h4 class="font-bold text-slate-900 mb-2">Production Capacity</h4>
                        <p class="text-slate-600 text-sm">5,000+ tons annual capacity with multi-line production</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg">
                        <div class="text-4xl mb-3">🧪</div>
                        <h4 class="font-bold text-slate-900 mb-2">Lab Equipment</h4>
                        <p class="text-slate-600 text-sm">State-of-the-art analytical and testing instruments</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg">
                        <div class="text-4xl mb-3">✓</div>
                        <h4 class="font-bold text-slate-900 mb-2">Certifications</h4>
                        <p class="text-slate-600 text-sm">WHO-GMP, ISO 9001, and international standards</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Process -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-slate-900 mb-12 text-center">Manufacturing Process</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="text-center">
                    <div class="w-16 h-16 bg-blue-600 rounded-full mx-auto mb-4 flex items-center justify-center text-white text-2xl font-bold">1</div>
                    <h4 class="font-bold text-slate-900 mb-2">Requirements</h4>
                    <p class="text-slate-600 text-sm">Understand specifications and requirements</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-blue-600 rounded-full mx-auto mb-4 flex items-center justify-center text-white text-2xl font-bold">2</div>
                    <h4 class="font-bold text-slate-900 mb-2">Feasibility</h4>
                    <p class="text-slate-600 text-sm">Assess and propose optimal approach</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-blue-600 rounded-full mx-auto mb-4 flex items-center justify-center text-white text-2xl font-bold">3</div>
                    <h4 class="font-bold text-slate-900 mb-2">Execution</h4>
                    <p class="text-slate-600 text-sm">Execute with precision and control</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-blue-600 rounded-full mx-auto mb-4 flex items-center justify-center text-white text-2xl font-bold">4</div>
                    <h4 class="font-bold text-slate-900 mb-2">Delivery</h4>
                    <p class="text-slate-600 text-sm">Quality testing and timely delivery</p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- CTA -->
    <section class="bg-blue-600 text-white py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold mb-6">Ready to Partner With Us?</h2>
            <p class="text-lg text-blue-100 mb-8">Let our experienced team handle your pharmaceutical manufacturing and custom synthesis needs.</p>
            <a href="<?php echo BASE_URL; ?>?page=contact-us" class="inline-block bg-white text-blue-600 px-8 py-3 rounded-lg font-bold hover:bg-slate-100 transition">
                Start Your Project
            </a>
        </div>
    </section>
</main>
