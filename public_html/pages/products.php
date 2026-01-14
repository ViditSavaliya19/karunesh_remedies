<?php
/**
 * Products Page - Karunesh Remedies
 */
?>
<main id="main-content">
    <!-- Page Header -->
    <section class="relative bg-gradient-to-r from-cyan-600 to-cyan-700 text-white py-20 overflow-hidden">
        <!-- Background Image -->
        <div class="absolute inset-0 z-0">
            <img src="<?php echo ASSETS_URL; ?>/images/page_title_bg.jpg" alt="" class="w-full h-full object-cover">
        </div>
        <!-- Gradient Overlay -->
        <div class="absolute inset-0 bg-gradient-to-r from-cyan-600/90 to-cyan-700/85 z-10"></div>
        
        <!-- Content -->
        <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-5xl font-bold mb-4">Our Products</h1>
            <p class="text-xl text-cyan-100">Premium pharmaceutical products for global markets</p>
        </div>
    </section>
    
    <!-- Product Categories -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
                <!-- Category 1 -->
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-8 rounded-lg border-l-4 border-blue-600">
                    <h3 class="text-2xl font-bold text-slate-900 mb-4">Bulk Drugs</h3>
                    <p class="text-slate-600 mb-6">
                        High-purity bulk pharmaceutical drugs manufactured under strict GMP standards. Suitable for formulation and further processing.
                    </p>
                    <ul class="space-y-2 text-slate-600 text-sm mb-6">
                        <li>✓ WHO-GMP certified</li>
                        <li>✓ ISO 9001:2015 compliant</li>
                        <li>✓ Analytical data provided</li>
                        <li>✓ Custom specifications available</li>
                    </ul>
                    <a href="<?php echo BASE_URL; ?>/products/bulk-drug-api.php" class="text-blue-600 font-bold hover:text-blue-700">View Details →</a>
                </div>
                
                <!-- Category 2 -->
                <div class="bg-gradient-to-br from-green-50 to-green-100 p-8 rounded-lg border-l-4 border-green-600">
                    <h3 class="text-2xl font-bold text-slate-900 mb-4">API (Active Pharmaceutical Ingredients)</h3>
                    <p class="text-slate-600 mb-6">
                        Advanced Pharmaceutical Ingredients meeting USP, EP, and BP standards. Precision-manufactured for pharmaceutical formulations.
                    </p>
                    <ul class="space-y-2 text-slate-600 text-sm mb-6">
                        <li>✓ USP/EP/BP grade</li>
                        <li>✓ Complete regulatory documentation</li>
                        <li>✓ Batch consistency</li>
                        <li>✓ Global export ready</li>
                    </ul>
                    <a href="<?php echo BASE_URL; ?>/products/api-intermediates.php" class="text-blue-600 font-bold hover:text-blue-700">View Details →</a>
                </div>
                
                <!-- Category 3 -->
                <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-8 rounded-lg border-l-4 border-purple-600">
                    <h3 class="text-2xl font-bold text-slate-900 mb-4">Intermediates</h3>
                    <p class="text-slate-600 mb-6">
                        Pharmaceutical intermediates for complex drug synthesis. Manufactured with precision for consistent quality.
                    </p>
                    <ul class="space-y-2 text-slate-600 text-sm mb-6">
                        <li>✓ High purity levels</li>
                        <li>✓ Customizable synthesis</li>
                        <li>✓ Scalable production</li>
                        <li>✓ Cost-competitive pricing</li>
                    </ul>
                    <a href="<?php echo BASE_URL; ?>/products/manufacturing.php" class="text-blue-600 font-bold hover:text-blue-700">View Details →</a>
                </div>
            </div>
            
            <!-- Product Specifications Table -->
            <div class="bg-slate-50 rounded-lg p-8">
                <h3 class="text-2xl font-bold text-slate-900 mb-6">Key Features</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-slate-200">
                            <tr>
                                <th class="px-4 py-3 font-bold text-slate-900">Feature</th>
                                <th class="px-4 py-3 font-bold text-slate-900">Specification</th>
                                <th class="px-4 py-3 font-bold text-slate-900">Compliance</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            <tr class="bg-white hover:bg-slate-50">
                                <td class="px-4 py-3 text-slate-700">Manufacturing Standard</td>
                                <td class="px-4 py-3 text-slate-700">GMP Grade</td>
                                <td class="px-4 py-3 text-slate-700">WHO, ISO 9001</td>
                            </tr>
                            <tr class="bg-white hover:bg-slate-50">
                                <td class="px-4 py-3 text-slate-700">Purity Level</td>
                                <td class="px-4 py-3 text-slate-700">95-99.9%</td>
                                <td class="px-4 py-3 text-slate-700">USP/EP/BP</td>
                            </tr>
                            <tr class="bg-white hover:bg-slate-50">
                                <td class="px-4 py-3 text-slate-700">Quality Testing</td>
                                <td class="px-4 py-3 text-slate-700">Comprehensive</td>
                                <td class="px-4 py-3 text-slate-700">HPLC, GC, IR</td>
                            </tr>
                            <tr class="bg-white hover:bg-slate-50">
                                <td class="px-4 py-3 text-slate-700">Documentation</td>
                                <td class="px-4 py-3 text-slate-700">Complete CoA</td>
                                <td class="px-4 py-3 text-slate-700">Export Ready</td>
                            </tr>
                            <tr class="bg-white hover:bg-slate-50">
                                <td class="px-4 py-3 text-slate-700">Packaging</td>
                                <td class="px-4 py-3 text-slate-700">Custom Options</td>
                                <td class="px-4 py-3 text-slate-700">FDA, EU Approved</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Certifications -->
    <section class="py-16 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-slate-900 mb-12 text-center">Quality Certifications</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="bg-white p-6 rounded-lg shadow text-center">
                    <div class="text-4xl mb-3">🏆</div>
                    <h4 class="font-bold text-slate-900">WHO-GMP</h4>
                </div>
                <div class="bg-white p-6 rounded-lg shadow text-center">
                    <div class="text-4xl mb-3">✓</div>
                    <h4 class="font-bold text-slate-900">ISO 9001</h4>
                </div>
                <div class="bg-white p-6 rounded-lg shadow text-center">
                    <div class="text-4xl mb-3">📋</div>
                    <h4 class="font-bold text-slate-900">USP</h4>
                </div>
                <div class="bg-white p-6 rounded-lg shadow text-center">
                    <div class="text-4xl mb-3">🧪</div>
                    <h4 class="font-bold text-slate-900">European Pharmacopoeia</h4>
                </div>
            </div>
        </div>
    </section>
    
    <!-- CTA -->
    <section class="bg-blue-600 text-white py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold mb-6">Interested in Our Products?</h2>
            <p class="text-lg text-blue-100 mb-8">Request samples or quotations for your pharmaceutical needs.</p>
            <a href="<?php echo BASE_URL; ?>?page=contact-us" class="inline-block bg-white text-blue-600 px-8 py-3 rounded-lg font-bold hover:bg-slate-100 transition">
                Request Quote
            </a>
        </div>
    </section>
</main>
