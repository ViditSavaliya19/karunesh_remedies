<?php
/**
 * Manufacturing Services Page
 */
?>
<main id="main-content">
    <!-- Page Header -->
    <section class="relative bg-gradient-to-r from-brand-primary to-brand-dark text-white py-20 overflow-hidden">
        <!-- Background Image -->
        <div class="absolute inset-0 z-0">
            <img src="<?php echo ASSETS_URL; ?>/images/company_image.jpg" alt="" class="w-full h-full object-cover">
        </div>
        <!-- Gradient Overlay -->
        <div class="absolute inset-0 z-10" style="background: linear-gradient(135deg, rgba(132, 204, 22, 0.75) 0%, rgba(34, 197, 94, 0.75) 25%, rgba(20, 184, 166, 0.8) 50%, rgba(6, 182, 212, 0.85) 75%, rgba(15, 118, 110, 0.9) 100%);"></div>
        
        <!-- Content -->
        <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-5xl font-bold mb-4">Global Pharmaceutical Manufacturing Expertise</h1>
            <p class="text-xl text-brand-light">Innovating with backward & forward integration to deliver world-class APIs</p>
        </div>
    </section>

    <!-- API Manufacturing Facility Hero -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <!-- Left Content -->
                <div>
                    <h2 class="text-4xl font-bold text-slate-900 mb-6">State-of-the-Art API Manufacturing Facility</h2>
                    <p class="text-slate-700 text-lg leading-relaxed mb-6">
                        We are WHO-GMP Certified and have Written Confirmation (WC) for export to Europe with regulatory approvals from European authorities.
                    </p>
                    <div class="space-y-4">
                        <div class="flex items-start gap-4">
                            <div class="flex-shrink-0 h-6 w-6 bg-brand-primary rounded-full flex items-center justify-center mt-1">
                                <span class="text-white text-sm font-bold">✓</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900">ICH Guidelines Compliance</h4>
                                <p class="text-slate-600 text-sm">APIs manufactured as per ICH guidelines, WHO-GMP and ISO certified processes</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="flex-shrink-0 h-6 w-6 bg-brand-primary rounded-full flex items-center justify-center mt-1">
                                <span class="text-white text-sm font-bold">✓</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900">21CFR Part 11 Compliance</h4>
                                <p class="text-slate-600 text-sm">Quality Control meets all regulatory requirements for data integrity</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="flex-shrink-0 h-6 w-6 bg-brand-primary rounded-full flex items-center justify-center mt-1">
                                <span class="text-white text-sm font-bold">✓</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900">Multi-Line Production</h4>
                                <p class="text-slate-600 text-sm">3 streams of production line with WHO-GMP Certification for flexibility</p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Right Image Carousel -->
                <div class="flex justify-center">
                    <div class="relative w-full">
                        <div class="relative bg-white rounded-lg p-2 overflow-hidden">
                            <!-- Carousel Container -->
                            <div class="relative w-full h-96 bg-slate-100 rounded-md overflow-hidden">
                                <!-- Slides Wrapper -->
                                <div class="manufacturing-carousel-wrapper flex transition-transform duration-700 ease-in-out" style="transform: translateX(0%);">
                                    <!-- Slide 1 -->
                                    <div class="manufacturing-carousel-slide min-w-full h-96">
                                        <img src="<?php echo ASSETS_URL; ?>/images/services/10.jpg" alt="Manufacturing Facility - Slide 1" class="w-full h-full object-cover">
                                    </div>
                                    
                                    <!-- Slide 2 -->
                                    <div class="manufacturing-carousel-slide min-w-full h-96">
                                        <img src="<?php echo ASSETS_URL; ?>/images/services/02.jpg" alt="Manufacturing Facility - Slide 2" class="w-full h-full object-cover">
                                    </div>
                                    
                                    <!-- Slide 3 -->
                                    <div class="manufacturing-carousel-slide min-w-full h-96">
                                        <img src="<?php echo ASSETS_URL; ?>/images/services/03.jpg" alt="Manufacturing Facility - Slide 3" class="w-full h-full object-cover">
                                    </div>
                                </div>
                                
                                <!-- Previous Button -->
                                <button class="manufacturing-carousel-prev absolute left-4 top-1/2 transform -translate-y-1/2 z-20 bg-white/20 hover:bg-white/40 text-white p-3 rounded-full transition-all duration-300 hover:scale-110 backdrop-blur-md border border-white/30">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                    </svg>
                                </button>
                                
                                <!-- Next Button -->
                                <button class="manufacturing-carousel-next absolute right-4 top-1/2 transform -translate-y-1/2 z-20 bg-white/20 hover:bg-white/40 text-white p-3 rounded-full transition-all duration-300 hover:scale-110 backdrop-blur-md border border-white/30">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Specialty Chemicals & Intermediates -->
    <section class="py-16 bg-gradient-to-b from-slate-50 to-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <!-- Left Image Carousel -->
                <div class="flex justify-center">
                    <div class="relative w-full">
                        <div class="relative bg-white rounded-lg p-2 overflow-hidden">
                            <!-- Carousel Container -->
                            <div class="relative w-full h-96 bg-slate-100 rounded-md overflow-hidden">
                                <!-- Slides Wrapper -->
                                <div class="apis-carousel-wrapper flex transition-transform duration-700 ease-in-out" style="transform: translateX(0%);">
                                    <!-- Slide 1 -->
                                    <div class="apis-carousel-slide min-w-full h-96">
                                        <img src="<?php echo ASSETS_URL; ?>/images/services/API_PHOTO.jpeg" alt="APIs Intermediates - Slide 1" class="w-full h-full object-cover">
                                    </div>
                                    
                                    <!-- Slide 2 -->
                                    <div class="apis-carousel-slide min-w-full h-96">
                                        <img src="<?php echo ASSETS_URL; ?>/images/services/02.jpg" alt="APIs Intermediates - Slide 2" class="w-full h-full object-cover">
                                    </div>
                                    
                                    <!-- Slide 3 -->
                                    <div class="apis-carousel-slide min-w-full h-96">
                                        <img src="<?php echo ASSETS_URL; ?>/images/services/01.jpg" alt="APIs Intermediates - Slide 3" class="w-full h-full object-cover">
                                    </div>
                                </div>
                                
                                <!-- Previous Button -->
                                <button class="apis-carousel-prev absolute left-4 top-1/2 transform -translate-y-1/2 z-20 bg-white/20 hover:bg-white/40 text-white p-3 rounded-full transition-all duration-300 hover:scale-110 backdrop-blur-md border border-white/30">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                    </svg>
                                </button>
                                
                                <!-- Next Button -->
                                <button class="apis-carousel-next absolute right-4 top-1/2 transform -translate-y-1/2 z-20 bg-white/20 hover:bg-white/40 text-white p-3 rounded-full transition-all duration-300 hover:scale-110 backdrop-blur-md border border-white/30">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Right Content -->
                <div>
                    <h2 class="text-4xl font-bold text-slate-900 mb-6">APIs Intermediates</h2>
                    <p class="text-slate-700 text-lg leading-relaxed mb-6">
                        Advanced chemical intermediates and specialty compounds designed for pharmaceutical synthesis and research applications. Our portfolio includes complex organic molecules with precise specifications, supporting innovation in drug development and manufacturing processes worldwide.
                    </p>
                    <p class="text-slate-700 text-lg leading-relaxed mb-6">
                        We have created dedicated facilities for specific reactions like Nitration, Oxidation, Sulfonation and Chloro-Sulfonation. Our key to success is in synthesis of Backward and Forward integration with process optimization and improvisation.
                    </p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Services Overview -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-slate-900 mb-12 text-center">Our Manufacturing Services</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-16">
                <!-- Stat 1 -->
                <div class="bg-gradient-to-br from-brand-primary/10 to-brand-primary/5 rounded-lg p-8 text-center border border-brand-primary/20">
                    <div class="text-5xl font-bold text-brand-primary mb-3">3</div>
                    <p class="text-slate-900 font-semibold text-lg">Production Streams</p>
                    <p class="text-slate-600 text-sm mt-2">Multi-line production with WHO-GMP Certification</p>
                </div>
                
                <!-- Stat 2 -->
                <div class="bg-gradient-to-br from-teal-500/10 to-teal-500/5 rounded-lg p-8 text-center border border-teal-500/20">
                    <div class="text-5xl font-bold text-teal-600 mb-3">15+</div>
                    <p class="text-slate-900 font-semibold text-lg">Years Excellence</p>
                    <p class="text-slate-600 text-sm mt-2">Client relationships spanning 15+ years</p>
                </div>
                
                <!-- Stat 3 -->
                <div class="bg-gradient-to-br from-cyan-500/10 to-cyan-500/5 rounded-lg p-8 text-center border border-cyan-500/20">
                    <div class="text-5xl font-bold text-cyan-600 mb-3">50+</div>
                    <p class="text-slate-900 font-semibold text-lg">Reaction Types</p>
                    <p class="text-slate-600 text-sm mt-2">Specialized facilities for diverse chemistry</p>
                </div>
                
                <!-- Stat 4 -->
                <div class="bg-gradient-to-br from-emerald-500/10 to-emerald-500/5 rounded-lg p-8 text-center border border-emerald-500/20">
                    <div class="text-5xl font-bold text-emerald-600 mb-3">100%</div>
                    <p class="text-slate-900 font-semibold text-lg">Audited Excellence</p>
                    <p class="text-slate-600 text-sm mt-2">Regularly audited by international firms</p>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Service 1 -->
                <div class="p-8 bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg border-l-4 border-blue-600 hover:shadow-lg transition">
                    <div class="text-4xl mb-4">🏭</div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-4">Contract Manufacturing (CMO)</h3>
                    <p class="text-slate-600 mb-4">
                        Comprehensive contract manufacturing services with dedicated production lines, flexible batch sizes, and complete quality assurance.
                    </p>
                    <ul class="space-y-2 text-slate-600 text-sm">
                        <li>✓ Dedicated production lines</li>
                        <li>✓ Flexible batch sizes</li>
                        <li>✓ Quality assurance included</li>
                        <li>✓ Regulatory support</li>
                    </ul>
                </div>
                
                <!-- Service 2 -->
                <div class="p-8 bg-gradient-to-br from-green-50 to-green-100 rounded-lg border-l-4 border-green-600 hover:shadow-lg transition">
                    <div class="text-4xl mb-4">🧪</div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-4">Custom Synthesis</h3>
                    <p class="text-slate-600 mb-4">
                        Complex organic and inorganic synthesis for development and commercial-scale production of specialty chemicals and pharmaceuticals.
                    </p>
                    <ul class="space-y-2 text-slate-600 text-sm">
                        <li>✓ Multi-step synthesis</li>
                        <li>✓ Chiral compounds</li>
                        <li>✓ Research support</li>
                        <li>✓ Scale-up expertise</li>
                    </ul>
                </div>
                
                <!-- Service 3 -->
                <div class="p-8 bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg border-l-4 border-purple-600 hover:shadow-lg transition">
                    <div class="text-4xl mb-4">📋</div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-4">Technology Transfer</h3>
                    <p class="text-slate-600 mb-4">
                        Specialized services to transfer your pharmaceutical manufacturing processes to our facilities with complete documentation and training.
                    </p>
                    <ul class="space-y-2 text-slate-600 text-sm">
                        <li>✓ Process optimization</li>
                        <li>✓ Scale-up support</li>
                        <li>✓ Training programs</li>
                        <li>✓ Complete documentation</li>
                    </ul>
                </div>
                
                <!-- Service 4 -->
                <div class="p-8 bg-gradient-to-br from-orange-50 to-orange-100 rounded-lg border-l-4 border-orange-600 hover:shadow-lg transition">
                    <div class="text-4xl mb-4">✓</div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-4">Quality & Regulatory</h3>
                    <p class="text-slate-600 mb-4">
                        Comprehensive quality assurance, regulatory consulting, and compliance support to ensure products meet international standards.
                    </p>
                    <ul class="space-y-2 text-slate-600 text-sm">
                        <li>✓ Quality control testing</li>
                        <li>✓ Regulatory documentation</li>
                        <li>✓ Stability studies</li>
                        <li>✓ Certification support</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- Core Competencies - Hexagonal Grid -->
    <section class="py-16 bg-gradient-to-b from-slate-50 to-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-slate-900 mb-4 text-center">Our Core Competencies</h2>
            <p class="text-slate-600 text-lg text-center mb-12 max-w-2xl mx-auto">Specialized reaction expertise and manufacturing capabilities across diverse chemical processes</p>
            
            <div class="bg-slate-50 rounded-xl p-12 overflow-x-auto">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Reaction 1 -->
                    <div class="bg-gradient-to-br from-brand-primary/10 to-brand-primary/5 rounded-lg p-6 border border-brand-primary/20 text-center hover:shadow-lg transition">
                        <div class="text-3xl font-bold text-brand-primary mb-3">⚡</div>
                        <h4 class="font-bold text-slate-900 mb-2">Nitration</h4>
                        <p class="text-slate-600 text-sm">Advanced nitration processes for complex molecules</p>
                    </div>
                    
                    <!-- Reaction 2 -->
                    <div class="bg-gradient-to-br from-teal-500/10 to-teal-500/5 rounded-lg p-6 border border-teal-500/20 text-center hover:shadow-lg transition">
                        <div class="text-3xl font-bold text-teal-600 mb-3">🔬</div>
                        <h4 class="font-bold text-slate-900 mb-2">Oxidation</h4>
                        <p class="text-slate-600 text-sm">Precision oxidation with controlled selectivity</p>
                    </div>
                    
                    <!-- Reaction 3 -->
                    <div class="bg-gradient-to-br from-cyan-500/10 to-cyan-500/5 rounded-lg p-6 border border-cyan-500/20 text-center hover:shadow-lg transition">
                        <div class="text-3xl font-bold text-cyan-600 mb-3">⚗️</div>
                        <h4 class="font-bold text-slate-900 mb-2">Sulfonation</h4>
                        <p class="text-slate-600 text-sm">Specialized sulfonation facilities & expertise</p>
                    </div>
                    
                    <!-- Reaction 4 -->
                    <div class="bg-gradient-to-br from-emerald-500/10 to-emerald-500/5 rounded-lg p-6 border border-emerald-500/20 text-center hover:shadow-lg transition">
                        <div class="text-3xl font-bold text-emerald-600 mb-3">💨</div>
                        <h4 class="font-bold text-slate-900 mb-2">Chloro-Sulfonation</h4>
                        <p class="text-slate-600 text-sm">Advanced chloro-sulfonation processes</p>
                    </div>
                    
                    <!-- Reaction 5 -->
                    <div class="bg-gradient-to-br from-blue-500/10 to-blue-500/5 rounded-lg p-6 border border-blue-500/20 text-center hover:shadow-lg transition">
                        <div class="text-3xl font-bold text-blue-600 mb-3">🧪</div>
                        <h4 class="font-bold text-slate-900 mb-2">Halogenation</h4>
                        <p class="text-slate-600 text-sm">Controlled halogenation reactions</p>
                    </div>
                    
                    <!-- Reaction 6 -->
                    <div class="bg-gradient-to-br from-indigo-500/10 to-indigo-500/5 rounded-lg p-6 border border-indigo-500/20 text-center hover:shadow-lg transition">
                        <div class="text-3xl font-bold text-indigo-600 mb-3">⚛️</div>
                        <h4 class="font-bold text-slate-900 mb-2">Esterification</h4>
                        <p class="text-slate-600 text-sm">Efficient ester formation technology</p>
                    </div>
                    
                    <!-- Reaction 7 -->
                    <div class="bg-gradient-to-br from-purple-500/10 to-purple-500/5 rounded-lg p-6 border border-purple-500/20 text-center hover:shadow-lg transition">
                        <div class="text-3xl font-bold text-purple-600 mb-3">🔧</div>
                        <h4 class="font-bold text-slate-900 mb-2">Diazotisation</h4>
                        <p class="text-slate-600 text-sm">Safe diazo compound generation</p>
                    </div>
                    
                    <!-- Reaction 8 -->
                    <div class="bg-gradient-to-br from-rose-500/10 to-rose-500/5 rounded-lg p-6 border border-rose-500/20 text-center hover:shadow-lg transition">
                        <div class="text-3xl font-bold text-rose-600 mb-3">💧</div>
                        <h4 class="font-bold text-slate-900 mb-2">Hydrogenation</h4>
                        <p class="text-slate-600 text-sm">Catalytic hydrogenation processes</p>
                    </div>
                    
                    <!-- Reaction 9 -->
                    <div class="bg-gradient-to-br from-amber-500/10 to-amber-500/5 rounded-lg p-6 border border-amber-500/20 text-center hover:shadow-lg transition">
                        <div class="text-3xl font-bold text-amber-600 mb-3">⬇️</div>
                        <h4 class="font-bold text-slate-900 mb-2">Reduction</h4>
                        <p class="text-slate-600 text-sm">Multiple reduction methodologies</p>
                    </div>
                </div>
                
                <!-- Additional Competencies Row -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
                    <!-- Reaction 10 -->
                    <div class="bg-gradient-to-br from-lime-500/10 to-lime-500/5 rounded-lg p-6 border border-lime-500/20 text-center hover:shadow-lg transition">
                        <div class="text-3xl font-bold text-lime-600 mb-3">🧬</div>
                        <h4 class="font-bold text-slate-900 mb-2">Ammonolysis</h4>
                        <p class="text-slate-600 text-sm">Amine bond formation expertise</p>
                    </div>
                    
                    <!-- Reaction 11 -->
                    <div class="bg-gradient-to-br from-fuchsia-500/10 to-fuchsia-500/5 rounded-lg p-6 border border-fuchsia-500/20 text-center hover:shadow-lg transition">
                        <div class="text-3xl font-bold text-fuchsia-600 mb-3">🔗</div>
                        <h4 class="font-bold text-slate-900 mb-2">Alkylation</h4>
                        <p class="text-slate-600 text-sm">Controlled alkylation reactions</p>
                    </div>
                    
                    <!-- Reaction 12 -->
                    <div class="bg-gradient-to-br from-sky-500/10 to-sky-500/5 rounded-lg p-6 border border-sky-500/20 text-center hover:shadow-lg transition">
                        <div class="text-3xl font-bold text-sky-600 mb-3">⚙️</div>
                        <h4 class="font-bold text-slate-900 mb-2">Grignard</h4>
                        <p class="text-slate-600 text-sm">Advanced Grignard chemistry</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Client Growth Highlights -->
    <section class="py-16 bg-gradient-to-b from-slate-50 to-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-slate-900 mb-12 text-center">Our Client Success Stories</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                <!-- Client Growth -->
                <div class="bg-gradient-to-br from-brand-primary/10 to-brand-primary/5 rounded-lg p-8 border border-brand-primary/20">
                    <div class="flex items-start gap-4">
                        <div class="text-4xl">📈</div>
                        <div>
                            <h3 class="text-2xl font-bold text-slate-900 mb-4">Exclusive Supplier</h3>
                            <p class="text-slate-700 mb-4">
                                We are the exclusive supplier to leading global pharmaceutical companies including Cipla, Sun Pharma and World Medicare with client relationships spanning 10-15 years.
                            </p>
                            <ul class="space-y-2 text-slate-600 text-sm">
                                <li>✓ Long-term partnerships</li>
                                <li>✓ Dedicated support teams</li>
                                <li>✓ Consistent quality delivery</li>
                                <li>✓ Flexible batch management</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <!-- Audited Excellence -->
                <div class="bg-gradient-to-br from-teal-500/10 to-teal-500/5 rounded-lg p-8 border border-teal-500/20">
                    <div class="flex items-start gap-4">
                        <div class="text-4xl">✅</div>
                        <div>
                            <h3 class="text-2xl font-bold text-slate-900 mb-4">Audited Excellence</h3>
                            <p class="text-slate-700 mb-4">
                                Regularly audited by top Indian and international firms ensuring continuous compliance with the highest regulatory standards and operational excellence.
                            </p>
                            <ul class="space-y-2 text-slate-600 text-sm">
                                <li>✓ WHO-GMP Certified</li>
                                <li>✓ ISO 9001 Certified</li>
                                <li>✓ ISO 14001 Certified</li>
                             </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Manufacturing Process -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-slate-900 mb-12 text-center">Manufacturing Process</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <!-- Step 1 -->
                <div class="text-center">
                    <div class="w-20 h-20 bg-gradient-to-br from-brand-primary to-brand-dark rounded-full mx-auto mb-6 flex items-center justify-center text-white text-3xl font-bold shadow-lg">1</div>
                    <h4 class="font-bold text-slate-900 mb-3 text-lg">Requirements Analysis</h4>
                    <p class="text-slate-600 text-sm leading-relaxed">Comprehensive assessment of specifications, regulatory needs, and manufacturing requirements</p>
                </div>
                
                <!-- Step 2 -->
                <div class="text-center">
                    <div class="w-20 h-20 bg-gradient-to-br from-teal-500 to-teal-700 rounded-full mx-auto mb-6 flex items-center justify-center text-white text-3xl font-bold shadow-lg">2</div>
                    <h4 class="font-bold text-slate-900 mb-3 text-lg">Process Development</h4>
                    <p class="text-slate-600 text-sm leading-relaxed">Optimize and develop manufacturing process with feasibility and scale-up studies</p>
                </div>
                
                <!-- Step 3 -->
                <div class="text-center">
                    <div class="w-20 h-20 bg-gradient-to-br from-cyan-500 to-cyan-700 rounded-full mx-auto mb-6 flex items-center justify-center text-white text-3xl font-bold shadow-lg">3</div>
                    <h4 class="font-bold text-slate-900 mb-3 text-lg">Production Execution</h4>
                    <p class="text-slate-600 text-sm leading-relaxed">Execute with precision control, quality assurance, and regulatory compliance monitoring</p>
                </div>
                
                <!-- Step 4 -->
                <div class="text-center">
                    <div class="w-20 h-20 bg-gradient-to-br from-emerald-500 to-emerald-700 rounded-full mx-auto mb-6 flex items-center justify-center text-white text-3xl font-bold shadow-lg">4</div>
                    <h4 class="font-bold text-slate-900 mb-3 text-lg">Quality & Delivery</h4>
                    <p class="text-slate-600 text-sm leading-relaxed">Comprehensive testing, documentation, and timely delivery with full compliance</p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- CTA Section -->
    <section class="relative bg-gradient-to-r from-brand-primary to-brand-dark text-white py-16 overflow-hidden">
        <!-- Decorative Background -->
        <div class="absolute inset-0 z-0">
            <div class="absolute inset-0" style="background: linear-gradient(135deg, rgba(132, 204, 22, 0.1) 0%, rgba(34, 197, 94, 0.1) 100%);"></div>
        </div>
        
        <!-- Content -->
        <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-bold mb-6">Ready to Partner With Karunesh Remedies?</h2>
            <p class="text-xl text-brand-light mb-8 max-w-2xl mx-auto">
                Let our experienced team handle your pharmaceutical manufacturing and custom synthesis needs with world-class quality and regulatory compliance.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="<?php echo BASE_URL; ?>/contact-us" class="inline-block bg-white text-brand-primary px-8 py-4 rounded-lg font-bold hover:bg-slate-100 transition shadow-lg">
                    Start Your Project
                </a>
                <a href="<?php echo BASE_URL; ?>/about-us" class="inline-block bg-brand-light/20 backdrop-blur-sm text-white px-8 py-4 rounded-lg font-bold hover:bg-brand-light/30 transition border border-brand-light/50">
                    Learn More About Us
                </a>
            </div>
        </div>
    </section>
</main>
