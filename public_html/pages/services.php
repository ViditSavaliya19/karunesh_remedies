<?php
/**
 * Services Page - Karunesh Remedies
 * Focused on APIs and Intermediates Manufacturing
 */
?>
<main id="main-content">
    <!-- Page Header -->
    <section class="relative bg-gradient-to-r from-brand-primary to-brand-dark text-white py-20 overflow-hidden">
        <!-- Background Image -->
        <div class="absolute inset-0 z-0">
            <img src="<?php echo ASSETS_URL; ?>/images/page_title_bg.jpg" alt="" class="w-full h-full object-cover">
        </div>
        <!-- Gradient Overlay -->
        <div class="absolute inset-0 z-10" style="background: linear-gradient(135deg, rgba(132, 204, 22, 0.75) 0%, rgba(34, 197, 94, 0.75) 25%, rgba(20, 184, 166, 0.8) 50%, rgba(6, 182, 212, 0.85) 75%, rgba(15, 118, 110, 0.9) 100%);"></div>
        
        <!-- Content -->
        <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-5xl font-bold mb-4">Our Manufacturing Services</h1>
            <p class="text-xl text-brand-light">Specialized in APIs and Intermediates Production</p>
        </div>
    </section>
    
    <!-- Service Categories Grid -->
    <section class="py-16 bg-gradient-to-b from-white to-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-slate-900 mb-4 text-center">What We Manufacture</h2>
            <p class="text-black text-lg text-center mb-12 max-w-2xl mx-auto">
                Expert manufacturing of Active Pharmaceutical Ingredients and Chemical Intermediates
            </p>
            
            <div class="flex justify-center gap-8 flex-wrap">
                <!-- APIs -->
                <a href="#apis-section" class="bg-white rounded-2xl p-8 border-2 border-slate-300 hover:shadow-xl transition-shadow duration-300 text-center text-decoration-none block" style="width: 300px;">
                    <div class="mb-6 flex justify-center"><img src="<?php echo ASSETS_URL; ?>/images/icons/API.webp" alt="APIs" class="h-16 w-16" style="filter: drop-shadow(0 0 0 #1B93AA) brightness(0) saturate(100%) invert(45%) sepia(74%) saturate(385%) hue-rotate(151deg);"></div>
                    <h3 class="text-2xl font-bold text-brand-primary mb-2">APIs</h3>
                    <p class="text-brand-primary font-semibold mb-4 text-sm">Active Pharmaceutical Ingredients</p>
                    <p class="text-black mb-6 leading-relaxed text-sm">
                        High-quality APIs manufactured to international standards (BP, EP, USP, IP)
                    </p>
                    <p class="text-brand-primary font-bold text-sm">
                        View Details →
                    </p>
                </a>
                
                <!-- API Intermediates -->
                <a href="#intermediates-section" class="bg-white rounded-2xl p-8 border-2 border-slate-300 hover:shadow-xl transition-shadow duration-300 text-center text-decoration-none block" style="width: 300px;">
                    <div class="mb-6 flex justify-center"><img src="<?php echo ASSETS_URL; ?>/images/icons/INTERMEDIATES.webp" alt="API Intermediates" class="h-16 w-16" style="filter: drop-shadow(0 0 0 #1B93AA) brightness(0) saturate(100%) invert(45%) sepia(74%) saturate(385%) hue-rotate(151deg);"></div>
                    <h3 class="text-2xl font-bold text-brand-primary mb-2">API Intermediates</h3>
                    <p class="text-brand-primary font-semibold mb-4 text-sm">Chemical Intermediates</p>
                    <p class="text-black mb-6 leading-relaxed text-sm">
                        High-purity intermediates for pharmaceutical synthesis and manufacturing processes
                    </p>
                    <p class="text-brand-primary font-bold text-sm">
                        View Details →
                    </p>
                </a>
            </div>
        </div>
    </section>
    
    <!-- APIs Manufacturing Details -->
    <section id="apis-section" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-slate-900 mb-6">Active Pharmaceutical Ingredients (APIs) Manufacturing</h2>
            <p class="text-black text-lg mb-12 max-w-3xl">
                We specialize in manufacturing high-quality APIs that meet the stringent requirements of global pharmaceutical companies and regulatory bodies.
            </p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center mb-12">
                <div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-4">Our API Manufacturing Capabilities</h3>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-3">
                            <div class="flex-shrink-0 h-6 w-6 bg-brand-primary rounded-full flex items-center justify-center mt-0.5">
                                <span class="text-white text-sm font-bold">✓</span>
                            </div>
                            <span class="text-slate-700">WHO-GMP certified manufacturing facilities</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="flex-shrink-0 h-6 w-6 bg-brand-primary rounded-full flex items-center justify-center mt-0.5">
                                <span class="text-white text-sm font-bold">✓</span>
                            </div>
                            <span class="text-slate-700">Multi-pharmacopoeia compliance (BP, EP, USP, IP)</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="flex-shrink-0 h-6 w-6 bg-brand-primary rounded-full flex items-center justify-center mt-0.5">
                                <span class="text-white text-sm font-bold">✓</span>
                            </div>
                            <span class="text-slate-700">State-of-the-art analytical capabilities (HPLC, GC, IR, UV)</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="flex-shrink-0 h-6 w-6 bg-brand-primary rounded-full flex items-center justify-center mt-0.5">
                                <span class="text-white text-sm font-bold">✓</span>
                            </div>
                            <span class="text-slate-700">In-house Analytical Method Validation (AMV)</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="flex-shrink-0 h-6 w-6 bg-brand-primary rounded-full flex items-center justify-center mt-0.5">
                                <span class="text-white text-sm font-bold">✓</span>
                            </div>
                            <span class="text-slate-700">Process Validation (PV) capabilities</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="flex-shrink-0 h-6 w-6 bg-brand-primary rounded-full flex items-center justify-center mt-0.5">
                                <span class="text-white text-sm font-bold">✓</span>
                            </div>
                            <span class="text-slate-700">Stability studies (long-term and short-term)</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="flex-shrink-0 h-6 w-6 bg-brand-primary rounded-full flex items-center justify-center mt-0.5">
                                <span class="text-white text-sm font-bold">✓</span>
                            </div>
                            <span class="text-slate-700">Competitive pricing and scalable production</span>
                        </li>
                    </ul>
                </div>
                <div class="bg-gradient-to-br from-brand-primary/10 to-brand-primary/5 rounded-lg p-8 border-l-4 border-brand-primary">
                    <h4 class="text-xl font-bold text-slate-900 mb-4">Quality Assurance</h4>
                    <p class="text-slate-700 text-sm leading-relaxed mb-4">
                        Every API batch undergoes rigorous quality control testing and documentation to ensure compliance with international standards and customer specifications.
                    </p>
                    <div class="bg-white rounded p-4 mt-4">
                        <p class="text-sm text-slate-700 font-semibold mb-2">Documentation provided:</p>
                        <ul class="space-y-1 text-sm text-slate-600">
                            <li>• Certificate of Analysis (CoA)</li>
                            <li>• Material Safety Data Sheet (MSDS)</li>
                            <li>• Quality Certificates</li>
                            <li>• Stability Data</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- API Intermediates Manufacturing Details -->
    <section id="intermediates-section" class="py-16 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-slate-900 mb-6">API Intermediates Manufacturing</h2>
            <p class="text-black text-lg mb-12 max-w-3xl">
                Our intermediate manufacturing services support the pharmaceutical supply chain with high-purity, consistently quality chemical intermediates.
            </p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div class="bg-gradient-to-br from-teal-500/10 to-teal-500/5 rounded-lg p-8 border-l-4 border-teal-600">
                    <h4 class="text-xl font-bold text-slate-900 mb-4">Intermediates Expertise</h4>
                    <p class="text-slate-700 text-sm leading-relaxed mb-4">
                        We manufacture a comprehensive range of chemical intermediates used in pharmaceutical API synthesis with precision and consistency.
                    </p>
                    <div class="bg-white rounded p-4 mt-4">
                        <p class="text-sm text-slate-700 font-semibold mb-2">Our strengths:</p>
                        <ul class="space-y-1 text-sm text-slate-600">
                            <li>• High-purity standards</li>
                            <li>• Custom synthesis capabilities</li>
                            <li>• GMP compliant production</li>
                            <li>• Technical grade to pharma grade</li>
                        </ul>
                    </div>
                </div>
                <div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-4">Why Choose Our Intermediates</h3>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-3">
                            <div class="flex-shrink-0 h-6 w-6 bg-brand-primary rounded-full flex items-center justify-center mt-0.5">
                                <span class="text-white text-sm font-bold">✓</span>
                            </div>
                            <span class="text-slate-700">Precision chemical synthesis and purification</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="flex-shrink-0 h-6 w-6 bg-brand-primary rounded-full flex items-center justify-center mt-0.5">
                                <span class="text-white text-sm font-bold">✓</span>
                            </div>
                            <span class="text-slate-700">GMP manufacturing standards</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="flex-shrink-0 h-6 w-6 bg-brand-primary rounded-full flex items-center justify-center mt-0.5">
                                <span class="text-white text-sm font-bold">✓</span>
                            </div>
                            <span class="text-slate-700">Full analytical characterization</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="flex-shrink-0 h-6 w-6 bg-brand-primary rounded-full flex items-center justify-center mt-0.5">
                                <span class="text-white text-sm font-bold">✓</span>
                            </div>
                            <span class="text-slate-700">Custom synthesis to specification</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="flex-shrink-0 h-6 w-6 bg-brand-primary rounded-full flex items-center justify-center mt-0.5">
                                <span class="text-white text-sm font-bold">✓</span>
                            </div>
                            <span class="text-slate-700">Batch production from kg to multi-ton scale</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <div class="flex-shrink-0 h-6 w-6 bg-brand-primary rounded-full flex items-center justify-center mt-0.5">
                                <span class="text-white text-sm font-bold">✓</span>
                            </div>
                            <span class="text-slate-700">Competitive pricing with quality assurance</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Why Choose Us -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-slate-900 mb-12 text-center">Why Choose Karunesh Remedies</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-gradient-to-br from-slate-50 to-white rounded-xl p-8 border border-slate-200">
                    <div class="text-4xl font-bold text-brand-primary mb-4">17+</div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">Years of Experience</h3>
                    <p class="text-slate-600 text-sm">Trusted by pharmaceutical companies worldwide for quality API and intermediate manufacturing</p>
                </div>
                
                <div class="bg-gradient-to-br from-slate-50 to-white rounded-xl p-8 border border-slate-200">
                    <div class="text-4xl font-bold text-brand-primary mb-4">100+</div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">Products Manufactured</h3>
                    <p class="text-slate-600 text-sm">Diverse portfolio of APIs and intermediates across multiple therapeutic categories</p>
                </div>
                
                <div class="bg-gradient-to-br from-slate-50 to-white rounded-xl p-8 border border-slate-200">
                    <div class="text-4xl font-bold text-brand-primary mb-4">ISO/WHO</div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">Certified</h3>
                    <p class="text-slate-600 text-sm">WHO-GMP certified with multiple ISO certifications ensuring highest quality standards</p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- CTA -->
    <section class="bg-brand-primary text-white py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-bold mb-6">Ready to Partner With Us?</h2>
            <p class="text-lg text-brand-light mb-8">Contact our team to discuss your API and intermediate manufacturing requirements.</p>
            <a href="<?php echo BASE_URL; ?>/contact-us" class="inline-block bg-white text-brand-primary px-8 py-3 rounded-lg font-bold hover:bg-slate-100 transition">
                Get in Touch
            </a>
        </div>
    </section>
</main>
