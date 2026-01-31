<?php
/**
 * Products Page - Karunesh Remedies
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
            <h1 class="text-5xl font-bold mb-4">Explore Our Complete Product Range</h1>
            <p class="text-xl text-brand-light">APIs and Intermediates – all in one place</p>
        </div>
    </section>
    
    <!-- Product Categories Grid -->
    <section class="py-16 bg-gradient-to-b from-white to-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-slate-900 mb-4 text-center">Product Categories</h2>
            <p class="text-black text-lg text-center mb-12 max-w-2xl mx-auto">
                Explore our comprehensive range of pharmaceutical ingredients and intermediates
            </p>
            
            <div class="flex justify-center gap-8 flex-wrap">
                <!-- Category 1: APIs -->
                <a href="#apis-section" class="bg-white rounded-2xl p-8 border-2 border-slate-300 hover:shadow-xl transition-shadow duration-300 text-center text-decoration-none block" style="width: 300px;">
                    <div class="mb-6 flex justify-center"><img src="<?php echo ASSETS_URL; ?>/images/icons/API.webp" alt="APIs" class="h-16 w-16" style="filter: drop-shadow(0 0 0 #1B93AA) brightness(0) saturate(100%) invert(45%) sepia(74%) saturate(385%) hue-rotate(151deg);"></div>
                    <h3 class="text-2xl font-bold text-brand-primary mb-2">APIs</h3>
                    <p class="text-brand-primary font-semibold mb-4 text-sm">Active Pharmaceutical Ingredients</p>
                    <p class="text-black mb-6 leading-relaxed text-sm">
                        Comprehensive range of high-quality APIs for global pharmaceutical manufacturing
                    </p>
                    <p class="text-brand-primary font-bold text-sm">
                        View Products →
                    </p>
                </a>
                
                <!-- Category 2: Intermediates -->
                <a href="#intermediates-section" class="bg-white rounded-2xl p-8 border-2 border-slate-300 hover:shadow-xl transition-shadow duration-300 text-center text-decoration-none block" style="width: 300px;">
                    <div class="mb-6 flex justify-center"><img src="<?php echo ASSETS_URL; ?>/images/icons/INTERMEDIATES.webp" alt="API Intermediates" class="h-16 w-16" style="filter: drop-shadow(0 0 0 #1B93AA) brightness(0) saturate(100%) invert(45%) sepia(74%) saturate(385%) hue-rotate(151deg);"></div>
                    <h3 class="text-2xl font-bold text-brand-primary mb-2">API Intermediates</h3>
                    <p class="text-brand-primary font-semibold mb-4 text-sm">Chemical Intermediates</p>
                    <p class="text-black mb-6 leading-relaxed text-sm">
                        High-purity intermediates for pharmaceutical synthesis and manufacturing
                    </p>
                    <p class="text-brand-primary font-bold text-sm">
                        View Products →
                    </p>
                </a>
                
            </div>
        </div>
    </section>
    
    <!-- Active Pharmaceutical Ingredients Section -->
    <section id="apis-section" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-slate-900 mb-4">Active Pharmaceutical Ingredients (APIs)</h2>
            <p class="text-black text-lg mb-8">Comprehensive range of high-quality APIs for global pharmaceutical manufacturing</p>
            
            <!-- Search and Filter Container -->
            <div class="bg-white rounded-lg p-6 shadow-lg mb-6">
                <div class="flex flex-col md:flex-row gap-4 mb-4">
                    <input 
                        type="text" 
                        id="api-search" 
                        placeholder="Search by Product Name..." 
                        class="flex-1 px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:border-brand-primary transition"
                    />
                    <select 
                        id="api-filter-therapeutic" 
                        class="px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:border-brand-primary transition"
                    >
                        <option value="">All Therapeutic Applications</option>
                        <option value="Antihistaminic">Antihistaminic</option>
                        <option value="Anti-depressant">Anti-depressant</option>
                        <option value="Anti-platelet">Anti-platelet</option>
                        <option value="Bronchodilator">Bronchodilator</option>
                        <option value="Uricosuric agent">Uricosuric agent</option>
                        <option value="Intermittent claudication">Intermittent claudication</option>
                        <option value="Antithrombotic">Antithrombotic</option>
                        <option value="Antifungal">Antifungal</option>
                        <option value="Antipsychotic">Antipsychotic</option>
                        <option value="Antioxidant">Antioxidant</option>
                        <option value="Anti-inflammatory">Anti-inflammatory</option>
                    </select>
                    <select 
                        id="api-filter-pharmacopoeia" 
                        class="px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:border-brand-primary transition"
                    >
                        <option value="">All Pharmacopoeia</option>
                        <option value="BP">BP</option>
                        <option value="EP">EP</option>
                        <option value="USP">USP</option>
                        <option value="IP">IP</option>
                    </select>
                </div>
            </div>
            
            <!-- Products Table -->
            <div class="bg-white rounded-lg overflow-hidden shadow-lg">
                <div class="overflow-x-auto">
                    <table class="w-full" id="api-table">
                        <thead>
                            <tr class="bg-brand-primary text-white">
                                <th class="px-6 py-4 text-left font-bold">Product Name</th>
                                <th class="px-6 py-4 text-left font-bold">Pharmacopoeia</th>
                                <th class="px-6 py-4 text-left font-bold">CAS No.</th>
                                <th class="px-6 py-4 text-left font-bold">Therapeutic Application</th>
                                <th class="px-6 py-4 text-left font-bold">DMF Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            <!-- Cetirizine Dihydrochloride -->
                            <tr class="hover:bg-slate-50 transition cursor-pointer api-row" 
                                data-therapeutic="Antihistaminic" 
                                data-pharmacopoeia="IP/BP/EP/USP">
                                <td class="px-6 py-4 font-semibold text-slate-900"><a class="text-brand-primary hover:text-brand-dark" href="<?php echo BASE_URL; ?>/product/cetirizine-dihydrochloride">Cetirizine Dihydrochloride</a></td>
                                <td class="px-6 py-4 text-slate-700">IP/BP/EP/USP</td>
                                <td class="px-6 py-4 text-slate-700">83881-52-1</td>
                                <td class="px-6 py-4 text-slate-700">
                                    <span class="inline-block px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm border border-blue-300">
                                        Antihistaminic
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-700">DMF available</td>
                            </tr>
                            
                            <!-- Levocetirizine Hydrochloride -->
                            <tr class="hover:bg-slate-50 transition cursor-pointer api-row" 
                                data-therapeutic="Antihistaminic" 
                                data-pharmacopoeia="IP/BP/USP">
                                <td class="px-6 py-4 font-semibold text-slate-900"><a class="text-brand-primary hover:text-brand-dark" href="<?php echo BASE_URL; ?>/product/levocetirizine-hydrochloride">Levocetirizine Hydrochloride</a></td>
                                <td class="px-6 py-4 text-slate-700">IP/BP/USP</td>
                                <td class="px-6 py-4 text-slate-700">130018-77-8</td>
                                <td class="px-6 py-4 text-slate-700">
                                    <span class="inline-block px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm border border-blue-300">
                                        Antihistaminic
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-700">DMF available</td>
                            </tr>
                            
                            <!-- Bupropion Hydrochloride -->
                            <tr class="hover:bg-slate-50 transition cursor-pointer api-row" 
                                data-therapeutic="Anti-depressant" 
                                data-pharmacopoeia="IP/USP">
                                <td class="px-6 py-4 font-semibold text-slate-900"><a class="text-brand-primary hover:text-brand-dark" href="<?php echo BASE_URL; ?>/product/bupropion-hydrochloride">Bupropion Hydrochloride</a></td>
                                <td class="px-6 py-4 text-slate-700">IP/USP</td>
                                <td class="px-6 py-4 text-slate-700">31677-93-7</td>
                                <td class="px-6 py-4 text-slate-700">
                                    <span class="inline-block px-3 py-1 bg-purple-100 text-purple-700 rounded-full text-sm border border-purple-300">
                                        Anti-depressant
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-700">DMF available</td>
                            </tr>
                            
                            <!-- Ticagrelor -->
                            <tr class="hover:bg-slate-50 transition cursor-pointer api-row" 
                                data-therapeutic="Anti-platelet" 
                                data-pharmacopoeia="IP/BP/EP/INH">
                                <td class="px-6 py-4 font-semibold text-slate-900"><a class="text-brand-primary hover:text-brand-dark" href="<?php echo BASE_URL; ?>/product/ticagrelor">Ticagrelor</a></td>
                                <td class="px-6 py-4 text-slate-700">IP/BP/EP/INH</td>
                                <td class="px-6 py-4 text-slate-700">274693-27-5</td>
                                <td class="px-6 py-4 text-slate-700">
                                    <span class="inline-block px-3 py-1 bg-red-100 text-red-700 rounded-full text-sm border border-red-300">
                                        Anti-platelet
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-700">DMF available</td>
                            </tr>
                            
                            <!-- Chlorpheniramine Maleate -->
                            <tr class="hover:bg-slate-50 transition cursor-pointer api-row" 
                                data-therapeutic="Antihistaminic" 
                                data-pharmacopoeia="IP/BP/EP/USP">
                                <td class="px-6 py-4 font-semibold text-slate-900"><a class="text-brand-primary hover:text-brand-dark" href="<?php echo BASE_URL; ?>/product/chlorpheniramine-maleate">Chlorpheniramine Maleate</a></td>
                                <td class="px-6 py-4 text-slate-700">IP/BP/EP/USP</td>
                                <td class="px-6 py-4 text-slate-700">113-92-8</td>
                                <td class="px-6 py-4 text-slate-700">
                                    <span class="inline-block px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm border border-blue-300">
                                        Antihistaminic
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-700">Not Available</td>
                            </tr>
                            
                            <!-- Doxofylline -->
                            <tr class="hover:bg-slate-50 transition cursor-pointer api-row" 
                                data-therapeutic="Bronchodilator" 
                                data-pharmacopoeia="IP/INH">
                                <td class="px-6 py-4 font-semibold text-slate-900"><a class="text-brand-primary hover:text-brand-dark" href="<?php echo BASE_URL; ?>/product/doxofylline">Doxofylline</a></td>
                                <td class="px-6 py-4 text-slate-700">IP/INH</td>
                                <td class="px-6 py-4 text-slate-700">69975-86-6</td>
                                <td class="px-6 py-4 text-slate-700">
                                    <span class="inline-block px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm border border-green-300">
                                        Bronchodilator
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-700">DMF available</td>
                            </tr>
                            
                            <!-- Allopurinol -->
                            <tr class="hover:bg-slate-50 transition cursor-pointer api-row" 
                                data-therapeutic="Uricosuric agent" 
                                data-pharmacopoeia="IP/BP/EP/USP">
                                <td class="px-6 py-4 font-semibold text-slate-900"><a class="text-brand-primary hover:text-brand-dark" href="<?php echo BASE_URL; ?>/product/allopurinol">Allopurinol</a></td>
                                <td class="px-6 py-4 text-slate-700">IP/BP/EP/USP</td>
                                <td class="px-6 py-4 text-slate-700">315-30-0</td>
                                <td class="px-6 py-4 text-slate-700">
                                    <span class="inline-block px-3 py-1 bg-amber-100 text-amber-700 rounded-full text-sm border border-amber-300">
                                        Uricosuric agent
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-700">DMF available</td>
                            </tr>
                            
                            <!-- Cilostazol -->
                            <tr class="hover:bg-slate-50 transition cursor-pointer api-row" 
                                data-therapeutic="Intermittent claudication" 
                                data-pharmacopoeia="IP/USP">
                                <td class="px-6 py-4 font-semibold text-slate-900"><a class="text-brand-primary hover:text-brand-dark" href="<?php echo BASE_URL; ?>/product/cilostazol">Cilostazol</a></td>
                                <td class="px-6 py-4 text-slate-700">IP/USP</td>
                                <td class="px-6 py-4 text-slate-700">73963-72-1</td>
                                <td class="px-6 py-4 text-slate-700">
                                    <span class="inline-block px-3 py-1 bg-cyan-100 text-cyan-700 rounded-full text-sm border border-cyan-300">
                                        Intermittent claudication
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-700">DMF available</td>
                            </tr>
                            
                            <!-- Clopidogrel Bisulphate -->
                            <tr class="hover:bg-slate-50 transition cursor-pointer api-row" 
                                data-therapeutic="Antithrombotic" 
                                data-pharmacopoeia="IP/BP/EP/USP">
                                <td class="px-6 py-4 font-semibold text-slate-900"><a class="text-brand-primary hover:text-brand-dark" href="<?php echo BASE_URL; ?>/product/clopidogrel-bisulphate">Clopidogrel Bisulphate</a></td>
                                <td class="px-6 py-4 text-slate-700">IP/BP/EP/USP</td>
                                <td class="px-6 py-4 text-slate-700">120202-66-6</td>
                                <td class="px-6 py-4 text-slate-700">
                                    <span class="inline-block px-3 py-1 bg-rose-100 text-rose-700 rounded-full text-sm border border-rose-300">
                                        Antithrombotic
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-700">DMF available</td>
                            </tr>
                            
                            <!-- Clotrimazole -->
                            <tr class="hover:bg-slate-50 transition cursor-pointer api-row" 
                                data-therapeutic="Antifungal" 
                                data-pharmacopoeia="IP/BP/EP/USP">
                                <td class="px-6 py-4 font-semibold text-slate-900"><a class="text-brand-primary hover:text-brand-dark" href="<?php echo BASE_URL; ?>/product/clotrimazole">Clotrimazole</a></td>
                                <td class="px-6 py-4 text-slate-700">IP/BP/EP/USP</td>
                                <td class="px-6 py-4 text-slate-700">23593-75-1</td>
                                <td class="px-6 py-4 text-slate-700">
                                    <span class="inline-block px-3 py-1 bg-pink-100 text-pink-700 rounded-full text-sm border border-pink-300">
                                        Antifungal
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-700">DMF available</td>
                            </tr>
                            
                            <!-- Quetiapine Fumarate -->
                            <tr class="hover:bg-slate-50 transition cursor-pointer api-row" 
                                data-therapeutic="Antipsychotic" 
                                data-pharmacopoeia="IP/BP/EP/USP">
                                <td class="px-6 py-4 font-semibold text-slate-900"><a class="text-brand-primary hover:text-brand-dark" href="<?php echo BASE_URL; ?>/product/quetiapine-fumarate">Quetiapine Fumarate</a></td>
                                <td class="px-6 py-4 text-slate-700">IP/BP/EP/USP</td>
                                <td class="px-6 py-4 text-slate-700">111974-72-2</td>
                                <td class="px-6 py-4 text-slate-700">
                                    <span class="inline-block px-3 py-1 bg-indigo-100 text-indigo-700 rounded-full text-sm border border-indigo-300">
                                        Antipsychotic
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-700">DMF available</td>
                            </tr>
                            
                            <!-- Benfotiamine -->
                            <tr class="hover:bg-slate-50 transition cursor-pointer api-row" 
                                data-therapeutic="Antioxidant" 
                                data-pharmacopoeia="INH">
                                <td class="px-6 py-4 font-semibold text-slate-900"><a class="text-brand-primary hover:text-brand-dark" href="<?php echo BASE_URL; ?>/product/benfotiamine">Benfotiamine</a></td>
                                <td class="px-6 py-4 text-slate-700">INH</td>
                                <td class="px-6 py-4 text-slate-700">22457-89-2</td>
                                <td class="px-6 py-4 text-slate-700">
                                    <span class="inline-block px-3 py-1 bg-emerald-100 text-emerald-700 rounded-full text-sm border border-emerald-300">
                                        Antioxidant
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-700">Not Available</td>
                            </tr>
                            
                            <!-- Etoricoxib -->
                            <tr class="hover:bg-slate-50 transition cursor-pointer api-row" 
                                data-therapeutic="Anti-inflammatory" 
                                data-pharmacopoeia="IP/INH">
                                <td class="px-6 py-4 font-semibold text-slate-900"><a class="text-brand-primary hover:text-brand-dark" href="<?php echo BASE_URL; ?>/product/etoricoxib">Etoricoxib</a></td>
                                <td class="px-6 py-4 text-slate-700">IP/INH</td>
                                <td class="px-6 py-4 text-slate-700">202409-33-4</td>
                                <td class="px-6 py-4 text-slate-700">
                                    <span class="inline-block px-3 py-1 bg-lime-100 text-lime-700 rounded-full text-sm border border-lime-300">
                                        Anti-inflammatory
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-slate-700">Not Available</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            
            
        </div>
    </section>
    
    <!-- API Intermediates Section -->
    <section id="intermediates-section" class="py-16 bg-gradient-to-b from-slate-50 to-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-slate-900 mb-4">API Intermediates</h2>
            <p class="text-black text-lg mb-8">High-purity intermediates for pharmaceutical synthesis and manufacturing</p>
            
            <!-- Search Container -->
            <div class="bg-white rounded-lg p-6 shadow-lg mb-6">
                <input 
                    type="text" 
                    id="intermediate-search" 
                    placeholder="Search by Product Name or CAS No..." 
                    class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:outline-none focus:border-brand-primary transition"
                />
            </div>
            
            <!-- Intermediates Table -->
            <div class="bg-white rounded-lg overflow-hidden shadow-lg">
                <div class="overflow-x-auto">
                    <table class="w-full" id="intermediate-table">
                        <thead>
                            <tr class="bg-teal-600 text-white">
                                <th class="px-6 py-4 text-left font-bold">Product Name</th>
                                <th class="px-6 py-4 text-left font-bold">CAS No.</th>
                                <th class="px-6 py-4 text-left font-bold">Category</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            <tr class="hover:bg-slate-50 transition cursor-pointer intermediate-row">
                                <td class="px-6 py-4 font-semibold text-slate-900"><a class="text-brand-primary hover:text-brand-dark" href="<?php echo BASE_URL; ?>/product/4-chloro-benzhydryl-piperazine">4-Chloro Benzhydryl Piperazine</a></td>
                                <td class="px-6 py-4 text-slate-700">303-26-4</td>
                                <td class="px-6 py-4 text-slate-700">
                                    <span class="inline-block px-3 py-1 bg-teal-100 text-teal-700 rounded-full text-sm border border-teal-300">
                                        Intermediate of Cetirizine Dihydrochloride
                                    </span>
                                </td>
                            </tr>
                            <tr class="hover:bg-slate-50 transition cursor-pointer intermediate-row">
                                <td class="px-6 py-4 font-semibold text-slate-900"><a class="text-brand-primary hover:text-brand-dark" href="<?php echo BASE_URL; ?>/product/r-1-4-chlorophenyl-phenyl-methyl-piperazine">(R)-1-[(4-chlorophenyl)phenyl methyl] Piperazine</a></td>
                                <td class="px-6 py-4 text-slate-700">300543-56-0</td>
                                <td class="px-6 py-4 text-slate-700">
                                    <span class="inline-block px-3 py-1 bg-teal-100 text-teal-700 rounded-full text-sm border border-teal-300">
                                        Intermediate of Levocetirizine Hydrochloride
                                    </span>
                                </td>
                            </tr>
                            <tr class="hover:bg-slate-50 transition cursor-pointer intermediate-row">
                                <td class="px-6 py-4 font-semibold text-slate-900"><a class="text-brand-primary hover:text-brand-dark" href="<?php echo BASE_URL; ?>/product/d-methyl-2-thienylethamino-2-chlorophenyl-acetate-hydrochloride">(D-(+)-Methyl-(2-thienylethamino)(2-chlorophenyl)acetate hydrochloride</a></td>
                                <td class="px-6 py-4 text-slate-700">141109-19-5</td>
                                <td class="px-6 py-4 text-slate-700">
                                    <span class="inline-block px-3 py-1 bg-cyan-100 text-cyan-700 rounded-full text-sm border border-cyan-300">
                                        Intermediate of Clopidogrel Bisulfate
                                    </span>
                                </td>
                            </tr>
                            <tr class="hover:bg-slate-50 transition cursor-pointer intermediate-row">
                                <td class="px-6 py-4 font-semibold text-slate-900"><a class="text-brand-primary hover:text-brand-dark" href="<?php echo BASE_URL; ?>/product/2-bromomethyl-1-3-dioxolane">2-(Bromomethyl)-1,3-Dioxolane</a></td>
                                <td class="px-6 py-4 text-slate-700">4360-63-8</td>
                                <td class="px-6 py-4 text-slate-700">
                                    <span class="inline-block px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm border border-blue-300">
                                        Intermediate of Doxofylline
                                    </span>
                                </td>
                            </tr>
                            <tr class="hover:bg-slate-50 transition cursor-pointer intermediate-row">
                                <td class="px-6 py-4 font-semibold text-slate-900"><a class="text-brand-primary hover:text-brand-dark" href="<?php echo BASE_URL; ?>/product/ketosulfone">1-(6-methylpyridin-3-yl)-2-(4-(methylsulfonyl)phenyl)ethan-1-one [Ketosulfone]</a></td>
                                <td class="px-6 py-4 text-slate-700">221615-75-4</td>
                                <td class="px-6 py-4 text-slate-700">
                                    <span class="inline-block px-3 py-1 bg-purple-100 text-purple-700 rounded-full text-sm border border-purple-300">
                                        Intermediate of Etoricoxib
                                    </span>
                                </td>
                            </tr>
                            <tr class="hover:bg-slate-50 transition cursor-pointer intermediate-row">
                                <td class="px-6 py-4 font-semibold text-slate-900"><a class="text-brand-primary hover:text-brand-dark" href="<?php echo BASE_URL; ?>/product/2-bromo-3-chloropropiophenone">2-Bromo-3'-Chloropropiophenone</a></td>
                                <td class="px-6 py-4 text-slate-700">34911-51-8</td>
                                <td class="px-6 py-4 text-slate-700">
                                    <span class="inline-block px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm border border-green-300">
                                        Intermediate of Bupropion Hydrochloride
                                    </span>
                                </td>
                            </tr>
                            <tr class="hover:bg-slate-50 transition cursor-pointer intermediate-row">
                                <td class="px-6 py-4 font-semibold text-slate-900"><a class="text-brand-primary hover:text-brand-dark" href="<?php echo BASE_URL; ?>/product/4-chloro-benzhydryl-chloride">4-Chloro Benzhydryl Chloride</a></td>
                                <td class="px-6 py-4 text-slate-700">134-83-8</td>
                                <td class="px-6 py-4 text-slate-700">
                                    <span class="inline-block px-3 py-1 bg-amber-100 text-amber-700 rounded-full text-sm border border-amber-300">
                                        Intermediate of Cetirizine Dihydrochloride
                                    </span>
                                </td>
                            </tr>
                            <tr class="hover:bg-slate-50 transition cursor-pointer intermediate-row">
                                <td class="px-6 py-4 font-semibold text-slate-900"><a class="text-brand-primary hover:text-brand-dark" href="<?php echo BASE_URL; ?>/product/chloro-phenyl-glycine-methyl-ester-tartarate-salt">(+) Chloro phenyl glycine methyl ester tartarate salt</a></td>
                                <td class="px-6 py-4 text-slate-700">141109-14-4</td>
                                <td class="px-6 py-4 text-slate-700">
                                    <span class="inline-block px-3 py-1 bg-rose-100 text-rose-700 rounded-full text-sm border border-rose-300">
                                        Intermediate of Clopidogrel Bisulfate
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
    
    
    
    
    
    <!-- CTA -->
    <section class="relative bg-gradient-to-r from-brand-primary to-brand-dark text-white py-16 overflow-hidden">
        <!-- Decorative Background -->
        <div class="absolute inset-0 z-0">
            <div class="absolute inset-0" style="background: linear-gradient(135deg, rgba(132, 204, 22, 0.1) 0%, rgba(34, 197, 94, 0.1) 100%);"></div>
        </div>
        
        <!-- Content -->
        <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-bold mb-6">Interested in Our Products?</h2>
            <p class="text-xl text-brand-light mb-8 max-w-2xl mx-auto">
                Request samples or quotations for your pharmaceutical needs. Our expert team is ready to assist you.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="<?php echo BASE_URL; ?>/contact-us" class="inline-block bg-white text-brand-primary px-8 py-4 rounded-lg font-bold hover:bg-slate-100 transition shadow-lg">
                    Request Quote
                </a>
                <a href="<?php echo BASE_URL; ?>/about-us" class="inline-block bg-brand-light/20 backdrop-blur-sm text-white px-8 py-4 rounded-lg font-bold hover:bg-brand-light/30 transition border border-brand-light/50">
                    Learn More
                </a>
            </div>
        </div>
    </section>
    
    <script>
        // API Product Search and Filter
        document.addEventListener('DOMContentLoaded', function() {
            const apiSearch = document.getElementById('api-search');
            const apiTherapeuticFilter = document.getElementById('api-filter-therapeutic');
            const apiPharmacopoeiaFilter = document.getElementById('api-filter-pharmacopoeia');
            const apiRows = document.querySelectorAll('.api-row');
            
            function filterAPIProducts() {
                const searchTerm = apiSearch.value.toLowerCase();
                const therapeuticValue = apiTherapeuticFilter.value;
                const pharmacopoeiaValue = apiPharmacopoeiaFilter.value;
                
                apiRows.forEach(row => {
                    const productName = row.cells[0].textContent.toLowerCase();
                    const therapeutic = row.getAttribute('data-therapeutic');
                    const pharmacopoeia = row.getAttribute('data-pharmacopoeia');
                    
                    const matchesSearch = productName.includes(searchTerm);
                    const matchesTherapeutic = !therapeuticValue || therapeutic === therapeuticValue;
                    const matchesPharmacopoeia = !pharmacopoeiaValue || pharmacopoeia.includes(pharmacopoeiaValue);
                    
                    if (matchesSearch && matchesTherapeutic && matchesPharmacopoeia) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            }
            
            if (apiSearch) apiSearch.addEventListener('input', filterAPIProducts);
            if (apiTherapeuticFilter) apiTherapeuticFilter.addEventListener('change', filterAPIProducts);
            if (apiPharmacopoeiaFilter) apiPharmacopoeiaFilter.addEventListener('change', filterAPIProducts);
            
            // Intermediate Product Search
            const intermediateSearch = document.getElementById('intermediate-search');
            const intermediateRows = document.querySelectorAll('.intermediate-row');
            
            if (intermediateSearch) {
                intermediateSearch.addEventListener('input', function() {
                    const searchTerm = this.value.toLowerCase();
                    
                    intermediateRows.forEach(row => {
                        const productName = row.cells[0].textContent.toLowerCase();
                        const casNo = row.cells[1].textContent.toLowerCase();
                        
                        if (productName.includes(searchTerm) || casNo.includes(searchTerm)) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    });
                });
            }
        });

        // Make entire table rows clickable
        document.querySelectorAll('tbody tr').forEach(row => {
            row.addEventListener('click', function() {
                const link = this.querySelector('a');
                if (link) {
                    window.location.href = link.href;
                }
            });
        });
    </script>
</main>
