<?php
/**
 * Projects Page - Karunesh Remedies
 */
?>
<main id="main-content">
    <!-- Page Header -->
    <section class="bg-gradient-to-r from-blue-900 to-blue-800 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-bold mb-4">Our Projects & Case Studies</h1>
            <p class="text-blue-100 text-lg">Successful pharmaceutical manufacturing projects</p>
        </div>
    </section>
    
    <!-- Projects -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-16">
                <!-- Project 1 -->
                <div class="bg-slate-50 p-8 rounded-lg border-l-4 border-blue-600">
                    <h3 class="text-2xl font-bold text-slate-900 mb-4">Large-Scale API Manufacturing</h3>
                    <div class="space-y-3 text-slate-600 mb-6">
                        <p><strong>Client:</strong> Multi-national Pharmaceutical Company</p>
                        <p><strong>Project:</strong> High-volume API production for global markets</p>
                        <p><strong>Scale:</strong> 500+ tons annual capacity</p>
                        <p><strong>Result:</strong> Successful export to 15+ countries</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">API Manufacturing</span>
                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">Export</span>
                    </div>
                </div>
                
                <!-- Project 2 -->
                <div class="bg-slate-50 p-8 rounded-lg border-l-4 border-green-600">
                    <h3 class="text-2xl font-bold text-slate-900 mb-4">Bulk Drug Formulation Development</h3>
                    <div class="space-y-3 text-slate-600 mb-6">
                        <p><strong>Client:</strong> Leading Generic Pharmaceutical Manufacturer</p>
                        <p><strong>Project:</strong> Custom bulk drug synthesis for specialized formulations</p>
                        <p><strong>Scale:</strong> 200+ tons per annum</p>
                        <p><strong>Result:</strong> Consistent quality with zero non-conformance</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">Bulk Drugs</span>
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">Custom Solutions</span>
                    </div>
                </div>
                
                <!-- Project 3 -->
                <div class="bg-slate-50 p-8 rounded-lg border-l-4 border-purple-600">
                    <h3 class="text-2xl font-bold text-slate-900 mb-4">Intermediate Chemical Synthesis</h3>
                    <div class="space-y-3 text-slate-600 mb-6">
                        <p><strong>Client:</strong> European Research Pharmaceutical</p>
                        <p><strong>Project:</strong> Complex intermediate synthesis for drug development</p>
                        <p><strong>Scale:</strong> R&D to commercial scale-up</p>
                        <p><strong>Result:</strong> Successful technology transfer and production</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm">Intermediates</span>
                        <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm">R&D Support</span>
                    </div>
                </div>
                
                <!-- Project 4 -->
                <div class="bg-slate-50 p-8 rounded-lg border-l-4 border-orange-600">
                    <h3 class="text-2xl font-bold text-slate-900 mb-4">Quality Improvement Initiative</h3>
                    <div class="space-y-3 text-slate-600 mb-6">
                        <p><strong>Client:</strong> Domestic Pharmaceutical Company</p>
                        <p><strong>Project:</strong> WHO-GMP certification and quality upgradation</p>
                        <p><strong>Scale:</strong> Facility-wide improvement</p>
                        <p><strong>Result:</strong> Successful WHO-GMP certification in 18 months</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <span class="bg-orange-100 text-orange-800 px-3 py-1 rounded-full text-sm">Quality</span>
                        <span class="bg-orange-100 text-orange-800 px-3 py-1 rounded-full text-sm">Certification</span>
                    </div>
                </div>
            </div>
            
            <!-- Statistics -->
            <div class="bg-gradient-to-r from-blue-50 to-blue-100 p-8 rounded-lg">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                    <div>
                        <h3 class="text-3xl font-bold text-blue-900">50+</h3>
                        <p class="text-slate-600 mt-2">Projects Completed</p>
                    </div>
                    <div>
                        <h3 class="text-3xl font-bold text-blue-900">15+</h3>
                        <p class="text-slate-600 mt-2">Countries Served</p>
                    </div>
                    <div>
                        <h3 class="text-3xl font-bold text-blue-900">100%</h3>
                        <p class="text-slate-600 mt-2">On-Time Delivery</p>
                    </div>
                    <div>
                        <h3 class="text-3xl font-bold text-blue-900">1000+</h3>
                        <p class="text-slate-600 mt-2">Tons Produced</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- CTA -->
    <section class="bg-blue-600 text-white py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold mb-6">Ready for Your Next Project?</h2>
            <p class="text-lg text-blue-100 mb-8">Let us help you bring your pharmaceutical manufacturing dreams to reality.</p>
            <a href="<?php echo BASE_URL; ?>?page=contact-us" class="inline-block bg-white text-blue-600 px-8 py-3 rounded-lg font-bold hover:bg-slate-100 transition">
                Start Your Project
            </a>
        </div>
    </section>
</main>
