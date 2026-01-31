<?php
/**
 * Quality Management System (QMS) - Karunesh Remedies
 * Layout inspired by DK Pharmachem QMS page
 */
?>
<main id="main-content">
    <!-- Hero (consistent with other pages) -->
    <section class="relative bg-gradient-to-r from-brand-primary to-brand-dark text-white py-20 overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="<?php echo ASSETS_URL; ?>/images/research.jpg" alt="Quality" class="w-full h-full object-cover">
        </div>
        <div class="absolute inset-0 z-10" style="background: linear-gradient(135deg, rgba(132, 204, 22, 0.75) 0%, rgba(34, 197, 94, 0.75) 25%, rgba(20, 184, 166, 0.8) 50%, rgba(6, 182, 212, 0.85) 75%, rgba(15, 118, 110, 0.9) 100%);"></div>
        <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl sm:text-5xl font-bold mb-4">Quality Management System</h1>
            <p class="text-lg sm:text-xl text-cyan-100">Ensuring global pharmaceutical compliance and reliability</p>
        </div>
    </section>

    <!-- QMS Overview -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-4xl font-bold text-slate-900 mb-6">Built for Global Compliance</h2>
                    <p class="text-slate-700 text-lg leading-relaxed mb-6">Our QMS aligns fully with ICH guidelines and is 21 CFR compliant. We perform in-house Analytical Method Validation (AMV), Process Validation (PV), stability and hold-time studies across APIs and intermediates.</p>
                    <div class="space-y-4">
                        <div class="flex items-start gap-4">
                            <div class="flex-shrink-0 h-6 w-6 bg-brand-primary rounded-full flex items-center justify-center mt-1">
                                <span class="text-white text-sm font-bold">✓</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900">ICH & 21 CFR Compliance</h4>
                                <p class="text-slate-600 text-sm">Meeting the toughest international standards</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="flex-shrink-0 h-6 w-6 bg-brand-primary rounded-full flex items-center justify-center mt-1">
                                <span class="text-white text-sm font-bold">✓</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900">AMV & PV</h4>
                                <p class="text-slate-600 text-sm">We validate and confirm every process</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="flex-shrink-0 h-6 w-6 bg-brand-primary rounded-full flex items-center justify-center mt-1">
                                <span class="text-white text-sm font-bold">✓</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900">Stability Studies</h4>
                                <p class="text-slate-600 text-sm">Long and short-term stability with hold-time studies</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="flex-shrink-0 h-6 w-6 bg-brand-primary rounded-full flex items-center justify-center mt-1">
                                <span class="text-white text-sm font-bold">✓</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900">QA + QC Integration</h4>
                                <p class="text-slate-600 text-sm">Advanced QC lab; QA oversight for precision</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="rounded-lg overflow-hidden">
                    <img src="<?php echo ASSETS_URL; ?>/images/who_qa.jpg" alt="WHO QA" class="w-full h-auto object-cover">
                </div>
            </div>
        </div>
    </section>

    <!-- Accreditation -->
    <section class="py-16 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-slate-900 mb-8 text-center">Accreditation</h2>
            <p class="text-slate-600 text-center mb-12">Recognized and compliant with global regulatory bodies and certifications</p>
            
            <!-- Certificate Photos -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
                <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-slate-200">
                    <img src="<?php echo ASSETS_URL; ?>/images/certificate/WHO_GMP_certificate.jpg" alt="WHO GMP Certificate" class="w-full h-auto object-cover">
                    <div class="p-4 text-center">
                        <h3 class="text-lg font-semibold text-slate-900">WHO GMP Certificate</h3>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-slate-200">
                    <img src="<?php echo ASSETS_URL; ?>/images/certificate/ISO_9001_certificate.jpg" alt="ISO 9001 Certificate" class="w-full h-auto object-cover">
                    <div class="p-4 text-center">
                        <h3 class="text-lg font-semibold text-slate-900">ISO 9001:2015 Certificate</h3>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-slate-200">
                    <img src="<?php echo ASSETS_URL; ?>/images/certificate/ISO_14001_certificate.jpg" alt="ISO 14001 Certificate" class="w-full h-auto object-cover">
                    <div class="p-4 text-center">
                        <h3 class="text-lg font-semibold text-slate-900">ISO 14001 Certificate</h3>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Quality Control & Assurance Detailed Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-slate-900 mb-12 text-center">Quality Control and Quality Assurance</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
                <div class="bg-gradient-to-br from-brand-primary/10 to-brand-primary/5 p-6 rounded-lg border-l-4 border-brand-primary">
                    <h3 class="text-2xl font-bold text-slate-900 mb-4">Quality Control (QC)</h3>
                    <div class="text-slate-700 text-sm leading-relaxed space-y-4">
                        <p>Quality Control at Karunesh Remedies ensures that all APIs meet defined quality, safety, and regulatory requirements through systematic testing and evaluation.</p>
                        
                        <div>
                            <p class="font-semibold text-slate-900 mb-2">QC activities include:</p>
                            <ul class="space-y-2 ml-4">
                                <li class="flex items-start gap-2">
                                    <span class="text-brand-primary font-bold mt-0.5">•</span>
                                    <span>Raw material testing and qualification</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="text-brand-primary font-bold mt-0.5">•</span>
                                    <span>In-process controls and monitoring</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="text-brand-primary font-bold mt-0.5">•</span>
                                    <span>Finished product analysis and testing</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="text-brand-primary font-bold mt-0.5">•</span>
                                    <span>Long-term and short-term stability studies</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <span class="text-brand-primary font-bold mt-0.5">•</span>
                                    <span>Data review using validated analytical methods and calibrated instruments</span>
                                </li>
                            </ul>
                        </div>
                        
                        <p>The QC function conducts in-house Analytical Method Validation (AMV) to establish the accuracy, precision, specificity, robustness, and reliability of analytical methods.</p>
                        
                        <p>QC supports and executes Process Validation (PV) activities by performing analytical testing for validation batches, ensuring that manufacturing processes consistently produce APIs meeting predetermined quality attributes. All activities are documented to maintain data integrity, traceability, and regulatory compliance.</p>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-teal-500/10 to-teal-500/5 p-6 rounded-lg border-l-4 border-teal-600">
                    <h3 class="text-2xl font-bold text-slate-900 mb-4">Quality Assurance (QA)</h3>
                    <p class="text-slate-700 text-sm leading-relaxed">
                        Quality Assurance at Karunesh Remedies is responsible for maintaining an effective quality management system in compliance with cGMP and WHO guidelines. QA oversees documentation control, validations, change management, deviations, CAPA, audits, and batch release, ensuring quality is embedded throughout the product lifecycle.
                    </p>
                </div>
            </div>

            <!-- Quality Excellence Section -->
            <div class="mb-12">
                <h2 class="text-4xl font-bold text-slate-900 mb-2">Quality Excellence</h2>
                <p class="text-slate-700 mb-8">Our team excels in implementing and maintaining rigorous QMS knowledge that drive</p>
                
                <div class="overflow-hidden bg-white border-2" style="border-color: #E7E640;">
                    <div class="grid grid-cols-1 md:grid-cols-3">
                        <!-- QC Column -->
                        <div class="md:border-r" style="border-color: #E7E640;">
                            <div class="px-6 py-4" style="background-color:#E7E640;">
                                <h4 class="text-center font-bold text-lg text-brand-primary">QC</h4>
                            </div>
                            <div class="p-6 space-y-4 min-h-96">
                                <p class="text-black text-sm leading-relaxed"><span class="font-bold mr-3">✦</span>21CFR Part 11 compliant</p>
                                <p class="text-black text-sm leading-relaxed"><span class="font-bold mr-3">✦</span>State-of-the-art QC Department with latest equipment's like IR / GC / HPLC / UV and Karl Fischer</p>
                                <p class="text-black text-sm leading-relaxed"><span class="font-bold mr-3">✦</span>In-house Long term and Short term stability studies</p>
                                <p class="text-black text-sm leading-relaxed"><span class="font-bold mr-3">✦</span>Drug Master File supported by our Quality Control division</p>
                            </div>
                        </div>
                        <!-- ADL Column -->
                        <div class="md:border-r" style="border-color: #E7E640;">
                            <div class="px-6 py-4" style="background-color:#E7E640;">
                                <h4 class="text-center font-bold text-lg text-brand-primary">ADL</h4>
                            </div>
                            <div class="p-6 space-y-4 min-h-96">
                                <p class="text-black text-sm leading-relaxed"><span class="font-bold mr-3">✦</span>In-house Analytical Method Validation for APIs & Intermediates</p>
                            </div>
                        </div>
                        <!-- RA & QA Column -->
                        <div>
                            <div class="px-6 py-4" style="background-color:#E7E640;">
                                <h4 class="text-center font-bold text-lg text-brand-primary">RA & QA</h4>
                            </div>
                            <div class="p-6 space-y-4 min-h-96">
                                <p class="text-black text-sm leading-relaxed"><span class="font-bold mr-3">✦</span>Robust Regulatory and QA department ensures stringent quality control</p>
                                <p class="text-black text-sm leading-relaxed"><span class="font-bold mr-3">✦</span>APIs are manufactured as per ICH Q7A guidelines / GMP norms</p>
                                <p class="text-black text-sm leading-relaxed"><span class="font-bold mr-3">✦</span>ISO 9001-2015 certified</p>
                                <p class="text-black text-sm leading-relaxed"><span class="font-bold mr-3">✦</span>ISO 14001-2015 certified</p>
                                <p class="text-black text-sm leading-relaxed"><span class="font-bold mr-3">✦</span>Written confirmation certificates</p>
                                <p class="text-black text-sm leading-relaxed"><span class="font-bold mr-3">✦</span>WHO GMP certified</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- QA & QC Department Gallery -->
    <section class="py-16 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-slate-900 mb-8 text-center">Our QA & QC Department</h2>
            <p class="text-slate-600 text-center mb-12 text-lg max-w-2xl mx-auto">State-of-the-art facilities and equipment for quality assurance and control</p>
            
            <!-- Photo Gallery Grid - Masonry Layout -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 auto-rows-[280px]">
                <!-- Photo 1 - Large -->
                <div class="group relative overflow-hidden rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 bg-white md:col-span-2 md:row-span-2">
                    <div class="w-full h-full overflow-hidden">
                        <img src="<?php echo ASSETS_URL; ?>/images/qa/QC-01.jpeg" alt="Advanced Laboratory Setup" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    </div>
                    <!-- Blue Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-blue-600/80 via-blue-500/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end justify-center p-6">
                        <div class="text-center">
                            <h3 class="text-white font-bold text-xl">Advanced Laboratory</h3>
                            <p class="text-blue-100 text-sm mt-2">State-of-the-art testing equipment</p>
                        </div>
                    </div>
                </div>
                
                <!-- Photo 2 - Medium -->
                <div class="group relative overflow-hidden rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 bg-white md:col-span-2">
                    <div class="w-full h-full overflow-hidden">
                        <img src="<?php echo ASSETS_URL; ?>/images/qa/QC-02.jpeg" alt="QC Testing Process" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    </div>
                    <!-- Blue Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-blue-600/80 via-blue-500/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end justify-center p-6">
                        <div class="text-center">
                            <h3 class="text-white font-bold text-lg">Quality Testing</h3>
                            <p class="text-blue-100 text-sm mt-2">Precision analytical methods</p>
                        </div>
                    </div>
                </div>
                
                <!-- Photo 3 - Medium -->
                <div class="group relative overflow-hidden rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 bg-white md:col-span-2">
                    <div class="w-full h-full overflow-hidden">
                        <img src="<?php echo ASSETS_URL; ?>/images/qa/QC-03.jpeg" alt="Cleanroom Operations" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    </div>
                    <!-- Blue Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-blue-600/80 via-blue-500/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end justify-center p-6">
                        <div class="text-center">
                            <h3 class="text-white font-bold text-lg">Cleanroom Standards</h3>
                            <p class="text-blue-100 text-sm mt-2">ISO certified controlled environment</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
