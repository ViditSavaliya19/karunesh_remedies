<?php
/**
 * Bulk Drug API Product Page
 */
?>
<main id="main-content">
    <!-- Page Header -->
    <section class="bg-gradient-to-r from-blue-900 to-blue-800 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-bold mb-4">Bulk Drug API Products</h1>
            <p class="text-blue-100 text-lg">Premium pharmaceutical bulk drugs for formulation</p>
        </div>
    </section>
    
    <!-- Product Overview -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center mb-16">
                <div>
                    <h2 class="text-3xl font-bold text-slate-900 mb-6">High-Quality Bulk Drugs</h2>
                    <p class="text-slate-600 text-lg mb-6">
                        Our bulk drug API products are manufactured under strict WHO-GMP guidelines, ensuring the highest quality standards for pharmaceutical formulation.
                    </p>
                    <ul class="space-y-3 text-slate-600 mb-6">
                        <li class="flex items-start">
                            <span class="text-green-600 font-bold mr-3">✓</span>
                            <span>Purity: 95-99.9%</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-green-600 font-bold mr-3">✓</span>
                            <span>USP/EP/BP grade compliance</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-green-600 font-bold mr-3">✓</span>
                            <span>Custom particle size options</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-green-600 font-bold mr-3">✓</span>
                            <span>Competitive bulk pricing</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-green-600 font-bold mr-3">✓</span>
                            <span>Fast delivery & scalable production</span>
                        </li>
                    </ul>
                    <a href="<?php echo BASE_URL; ?>?page=contact-us" class="inline-block bg-blue-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-blue-700 transition">
                        Request Bulk Quote
                    </a>
                </div>
                <div class="bg-slate-100 rounded-lg p-8 aspect-video flex items-center justify-center">
                    <span class="text-slate-400">[Product Image]</span>
                </div>
            </div>
            
            <!-- Product List -->
            <div class="bg-slate-50 rounded-lg p-8">
                <h3 class="text-2xl font-bold text-slate-900 mb-6">Available Products</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-200">
                            <tr>
                                <th class="px-4 py-3 font-bold text-slate-900">Product Name</th>
                                <th class="px-4 py-3 font-bold text-slate-900">CAS Number</th>
                                <th class="px-4 py-3 font-bold text-slate-900">Purity</th>
                                <th class="px-4 py-3 font-bold text-slate-900">MOQ</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            <tr class="bg-white hover:bg-slate-50">
                                <td class="px-4 py-3">Paracetamol</td>
                                <td class="px-4 py-3">103-90-2</td>
                                <td class="px-4 py-3">99.8%</td>
                                <td class="px-4 py-3">50 kg</td>
                            </tr>
                            <tr class="bg-white hover:bg-slate-50">
                                <td class="px-4 py-3">Ibuprofen</td>
                                <td class="px-4 py-3">15687-27-1</td>
                                <td class="px-4 py-3">99.5%</td>
                                <td class="px-4 py-3">100 kg</td>
                            </tr>
                            <tr class="bg-white hover:bg-slate-50">
                                <td class="px-4 py-3">Aspirin</td>
                                <td class="px-4 py-3">50-78-2</td>
                                <td class="px-4 py-3">99.9%</td>
                                <td class="px-4 py-3">50 kg</td>
                            </tr>
                            <tr class="bg-white hover:bg-slate-50">
                                <td class="px-4 py-3">Metformin HCl</td>
                                <td class="px-4 py-3">1115-70-4</td>
                                <td class="px-4 py-3">99.7%</td>
                                <td class="px-4 py-3">100 kg</td>
                            </tr>
                            <tr class="bg-white hover:bg-slate-50">
                                <td class="px-4 py-3">Atorvastatin Calcium</td>
                                <td class="px-4 py-3">134523-00-7</td>
                                <td class="px-4 py-3">99.2%</td>
                                <td class="px-4 py-3">50 kg</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <p class="text-slate-600 text-sm mt-4">
                    * MOQ = Minimum Order Quantity | Additional products available upon request
                </p>
            </div>
        </div>
    </section>
    
    <!-- Specifications -->
    <section class="py-16 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-slate-900 mb-12 text-center">Technical Specifications</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-lg">
                    <h3 class="text-xl font-bold text-slate-900 mb-4">Quality Standards</h3>
                    <ul class="space-y-2 text-slate-600 text-sm">
                        <li>✓ WHO-GMP Certified</li>
                        <li>✓ ISO 9001:2015</li>
                        <li>✓ USP Grade</li>
                        <li>✓ European Pharmacopoeia</li>
                        <li>✓ British Pharmacopoeia</li>
                    </ul>
                </div>
                
                <div class="bg-white p-8 rounded-lg">
                    <h3 class="text-xl font-bold text-slate-900 mb-4">Testing Methods</h3>
                    <ul class="space-y-2 text-slate-600 text-sm">
                        <li>✓ HPLC Analysis</li>
                        <li>✓ Gas Chromatography</li>
                        <li>✓ Infrared Spectroscopy</li>
                        <li>✓ Melting Point Test</li>
                        <li>✓ Microbial Testing</li>
                    </ul>
                </div>
                
                <div class="bg-white p-8 rounded-lg">
                    <h3 class="text-xl font-bold text-slate-900 mb-4">Documentation</h3>
                    <ul class="space-y-2 text-slate-600 text-sm">
                        <li>✓ Certificate of Analysis</li>
                        <li>✓ Safety Data Sheet</li>
                        <li>✓ Stability Data</li>
                        <li>✓ Export Documentation</li>
                        <li>✓ Quality Certificate</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    
    <!-- CTA -->
    <section class="bg-blue-600 text-white py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold mb-6">Need Bulk Drug Supply?</h2>
            <p class="text-lg text-blue-100 mb-8">Contact us for pricing, samples, and delivery information.</p>
            <a href="<?php echo BASE_URL; ?>?page=contact-us" class="inline-block bg-white text-blue-600 px-8 py-3 rounded-lg font-bold hover:bg-slate-100 transition">
                Request Quote Now
            </a>
        </div>
    </section>
</main>
