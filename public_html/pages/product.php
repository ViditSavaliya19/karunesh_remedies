<?php
/**
 * Product Detail Page (JSON-based)
 */

require_once __DIR__ . '/../includes/functions.php';

// Function to format chemical formula with subscripts
function formatChemicalFormula($formula) {
    if (!$formula) return '-';
    
    // Replace numbers with subscript format
    $formula = preg_replace_callback('/(\d+)/', function($matches) {
        $numbers = str_split($matches[1]);
        return '<sub>' . implode('</sub><sub>', $numbers) . '</sub>';
    }, $formula);
    
    return $formula;
}

// Get slug from query
$slug = isset($_GET['slug']) ? strtolower(trim($_GET['slug'])) : '';

// Mapping of hardcoded slugs to product names for compatibility
$slugMapping = [
    'cetirizine-dihydrochloride' => 'Cetirizine Dihydrochloride',
    'levocetirizine-hydrochloride' => 'Levocetirizine Hydrochloride',
    'bupropion-hydrochloride' => 'Bupropion Hydrochloride',
    'ticagrelor' => 'Ticagrelor',
    'chlorpheniramine-maleate' => 'Chlorpheniramine Maleate',
    'doxofylline' => 'Doxofylline',
    'allopurinol' => 'Allopurinol',
    'cilostazol' => 'Cilostazol',
    'clopidogrel-bisulphate' => 'Clopidogrel Bisulphate',
    'clotrimazole' => 'Clotrimazole',
    'quetiapine-fumarate' => 'Quetiapine Fumarate',
    'benfotiamine' => 'Benfotiamine',
    'etoricoxib' => 'Etoricoxib',
    '4-chloro-benzhydryl-piperazine' => '4-Chloro Benzhydryl Piperazine',
    'r-1-4-chlorophenyl-phenyl-methyl-piperazine' => '(R)-1-[(4-chlorophenyl)phenyl methyl] Piperazine',
    'd-methyl-2-thienylethamino-2-chlorophenyl-acetate-hydrochloride' => '(D-(+)-Methyl-(2-thienylethamino)(2-chlorophenyl)acetate hydrochloride)',
    '2-bromomethyl-1-3-dioxolane' => '2-(Bromomethyl)-1,3-Dioxolane',
    'ketosulfone' => 'Ketosulfone',
    '2-bromo-3-chloropropiophenone' => '2-Bromo-3\'-Chloropropiophenone',
    '4-chloro-benzhydryl-chloride' => '4-Chloro Benzhydryl Chloride',
    'chloro-phenyl-glycine-methyl-ester-tartarate-salt' => '(+) Chloro phenyl glycine methyl ester tartarate salt',
];

// Load product data from JSON
$jsonPath = __DIR__ . '/../assets/images/products/product_details.json';
$product = null;

if (file_exists($jsonPath)) {
    $jsonData = json_decode(file_get_contents($jsonPath), true);
    
    if ($jsonData && isset($slugMapping[$slug])) {
        $productName = $slugMapping[$slug];
        
        // Search in APIs
        foreach ($jsonData['active_pharmaceutical_ingredients'] as $item) {
            if (strcasecmp($item['name'], $productName) === 0) {
                $product = [
                    'name' => $item['name'],
                    'type' => 'API',
                    'cas' => $item['cas_no'],
                    'formula' => $item['formula'],
                    'molecular_weight' => $item['molecular_weight'],
                    'application' => $item['therapeutic_use'],
                    'standards' => $item['standards'],
                    'purity' => $item['purity'],
                    'appearance' => $item['appearance'],
                    'manufacturing_standard' => $item['manufacturing_standard'],
                    'image' => $item['image'],
                ];
                break;
            }
        }
        
        // Search in Intermediates if not found
        if (!$product) {
            foreach ($jsonData['api_intermediates'] as $item) {
                if (strcasecmp($item['name'], $productName) === 0) {
                    $product = [
                        'name' => $item['name'],
                        'type' => 'Intermediate',
                        'cas' => $item['cas_no'],
                        'formula' => $item['formula'],
                        'molecular_weight' => $item['molecular_weight'],
                        'application' => $item['application'],
                        'image' => $item['image'],
                    ];
                    break;
                }
            }
        }
    }
}

?>
<main id="main-content">
    <!-- Hero with Request Info -->
    <section class="relative bg-gradient-to-r from-brand-primary to-brand-dark text-white py-16 overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img src="<?php echo ASSETS_URL; ?>/images/page_title_bg.jpg" alt="" class="w-full h-full object-cover">
        </div>
        <div class="absolute inset-0 z-10" style="background: linear-gradient(135deg, rgba(132, 204, 22, 0.75) 0%, rgba(34, 197, 94, 0.75) 25%, rgba(20, 184, 166, 0.8) 50%, rgba(6, 182, 212, 0.85) 75%, rgba(15, 118, 110, 0.9) 100%);"></div>
        <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                <!-- Left: Title & Breadcrumb -->
                <div>
                    <div class="flex items-center gap-2 text-brand-light mb-4">
                        <a href="<?php echo BASE_URL; ?>" class="hover:text-white">Home</a>
                        <span>/</span>
                        <a href="<?php echo BASE_URL; ?>/products" class="hover:text-white">Products</a>
                        <span>/</span>
                        <span><?php echo $product ? htmlspecialchars($product['name']) : 'Product'; ?></span>
                    </div>
                    <h1 class="text-4xl md:text-5xl font-bold mb-2"><?php echo $product ? htmlspecialchars($product['name']) : 'Product Details'; ?></h1>
                    <p class="text-lg text-brand-light">
                        <?php echo $product ? htmlspecialchars($product['type']) : 'Detailed specifications and technical information'; ?>
                    </p>
                </div>

                <!-- Right: Quick Enquiry CTA -->
                <?php if ($product): ?>
                <div class="bg-white bg-opacity-95 rounded-xl shadow-2xl p-6 max-w-sm ml-auto">
                    <h3 class="text-xl font-bold text-brand-primary mb-3">Request Information</h3>
                    <p class="text-black text-sm mb-4">Need detailed specifications, pricing, or samples?</p>
                    <a href="<?php echo BASE_URL; ?>/contact-us" class="inline-block w-full bg-brand-primary hover:bg-brand-dark text-white font-bold px-6 py-3 rounded-lg transition text-center mb-4">Enquire Now</a>
                    <div class="border-t border-slate-200 pt-4 text-black text-xs space-y-2">
                        <p>✓ WHO-GMP Certified</p>
                        <p>✓ Quality Assured</p>
                        <p>✓ Fast Response</p>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="py-16 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <?php if (!$product): ?>
                <div class="bg-red-50 border border-red-200 text-red-700 p-6 rounded-lg">
                    <p class="font-semibold">Product not found.</p>
                    <p class="mt-2">Return to the <a href="<?php echo BASE_URL; ?>/products" class="text-brand-primary font-semibold">Products</a> page.</p>
                </div>
            <?php else: ?>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Left: Large Product Image -->
                <div class="lg:col-span-1">
                    <?php if ($product && isset($product['image'])): ?>
                    <div class="bg-white rounded-xl shadow-lg p-8 sticky top-8">
                        <div class="flex justify-center items-center bg-gradient-to-b from-slate-50 to-slate-100 rounded-lg p-6">
                            <img src="<?php echo ASSETS_URL; ?>/images/products/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="max-h-96 max-w-full object-contain drop-shadow-lg">
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Right: Details Table and Information -->
                <div class="lg:col-span-1">
                    <!-- Product Specifications Table -->
                    <div class="bg-white rounded-xl shadow-lg p-8 mb-6">
                        <h2 class="text-2xl font-bold mb-6">
                            <span style="color: #D4A574;">Product</span> <span style="color: #1B93AA;">Specifications</span>
                        </h2>
                        
                        <div class="overflow-x-auto">
                            <table class="w-full border-collapse">
                                <thead>
                                    <tr style="background-color: #1B93AA;">
                                        <th class="px-6 py-3 text-left text-white font-bold">Attribute</th>
                                        <th class="px-6 py-3 text-left text-white font-bold">Details</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr style="border-bottom: 1px solid #e5e7eb;">
                                        <td class="px-6 py-4 font-semibold" style="color: #1B93AA;">Product Name</td>
                                        <td class="px-6 py-4 text-black"><?php echo htmlspecialchars($product['name'] ?? '-'); ?></td>
                                    </tr>
                                    <tr style="border-bottom: 1px solid #e5e7eb;">
                                        <td class="px-6 py-4 font-semibold" style="color: #1B93AA;">Product Type</td>
                                        <td class="px-6 py-4">
                                            <span class="px-3 py-1 rounded-full text-sm font-semibold" style="background-color: #E7E640; color: #1B93AA;">
                                                <?php echo htmlspecialchars($product['type'] ?? '-'); ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <tr style="border-bottom: 1px solid #e5e7eb;">
                                        <td class="px-6 py-4 font-semibold" style="color: #1B93AA;">CAS Number</td>
                                        <td class="px-6 py-4 font-mono text-black"><?php echo htmlspecialchars($product['cas'] ?? '-'); ?></td>
                                    </tr>
                                    <tr style="border-bottom: 1px solid #e5e7eb;">
                                        <td class="px-6 py-4 font-semibold" style="color: #1B93AA;">Molecular Formula</td>
                                        <td class="px-6 py-4 text-black text-lg font-semibold"><?php echo formatChemicalFormula($product['formula'] ?? '-'); ?></td>
                                    </tr>
                                    <tr style="border-bottom: 1px solid #e5e7eb;">
                                        <td class="px-6 py-4 font-semibold" style="color: #1B93AA;">Molecular Weight</td>
                                        <td class="px-6 py-4 text-black"><?php echo htmlspecialchars($product['molecular_weight'] ?? '-'); ?></td>
                                    </tr>
                                    <tr style="border-bottom: 1px solid #e5e7eb;">
                                        <td class="px-6 py-4 font-semibold" style="color: #1B93AA;">Therapeutic Application</td>
                                        <td class="px-6 py-4 text-black"><?php echo htmlspecialchars($product['application'] ?? '-'); ?></td>
                                    </tr>
                                    <?php if (isset($product['standards']) && is_array($product['standards'])): ?>
                                    <tr style="border-bottom: 1px solid #e5e7eb;">
                                        <td class="px-6 py-4 font-semibold" style="color: #1B93AA;">Pharmacopoeia</td>
                                        <td class="px-6 py-4">
                                            <div class="flex flex-wrap gap-2">
                                                <?php foreach ($product['standards'] as $standard): ?>
                                                    <span class="px-3 py-1 rounded-full text-sm font-semibold bg-blue-100 text-blue-700">
                                                        <?php echo htmlspecialchars(trim($standard)); ?>
                                                    </span>
                                                <?php endforeach; ?>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endif; ?>
                                    <tr style="border-bottom: 1px solid #e5e7eb;">
                                        <td class="px-6 py-4 font-semibold" style="color: #1B93AA;">Manufacturing Standard</td>
                                        <td class="px-6 py-4 text-black"><?php echo htmlspecialchars($product['manufacturing_standard'] ?? 'WHO-GMP Certified'); ?></td>
                                    </tr>
                                    <tr style="border-bottom: 1px solid #e5e7eb;">
                                        <td class="px-6 py-4 font-semibold" style="color: #1B93AA;">Appearance</td>
                                        <td class="px-6 py-4 text-black"><?php echo htmlspecialchars($product['appearance'] ?? '-'); ?></td>
                                    </tr>
                                    <tr>
                                        <td class="px-6 py-4 font-semibold" style="color: #1B93AA;">Purity</td>
                                        <td class="px-6 py-4 text-black"><?php echo htmlspecialchars($product['purity'] ?? '≥99% (HPLC)'); ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Additional Details -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-white rounded-xl shadow-lg p-6">
                            <div class="flex items-center mb-4">
                                <div class="w-12 h-12 rounded-lg bg-brand-primary text-white flex items-center justify-center text-xl font-bold mr-4">📋</div>
                                <h3 class="text-lg font-bold text-slate-900">Specifications</h3>
                            </div>
                            <p class="text-black text-sm leading-relaxed">Detailed specifications, quality parameters, and Certificate of Analysis (CoA) will be provided upon request.</p>
                        </div>

                        <div class="bg-white rounded-xl shadow-lg p-6">
                            <div class="flex items-center mb-4">
                                <div class="w-12 h-12 rounded-lg bg-brand-primary text-white flex items-center justify-center text-xl font-bold mr-4">🔬</div>
                                <h3 class="text-lg font-bold text-slate-900">Quality Assurance</h3>
                            </div>
                            <p class="text-black text-sm leading-relaxed">All products manufactured under strict cGMP standards and quality control measures to ensure pharmaceutical excellence.</p>
                        </div>

                        <div class="bg-white rounded-xl shadow-lg p-6">
                            <div class="flex items-center mb-4">
                                <div class="w-12 h-12 rounded-lg bg-brand-primary text-white flex items-center justify-center text-xl font-bold mr-4">📦</div>
                                <h3 class="text-lg font-bold text-slate-900">Packaging & Storage</h3>
                            </div>
                            <p class="text-black text-sm leading-relaxed">Standard packaging options available. Store in a cool, dry place (2-8°C) as per product-specific guidelines.</p>
                        </div>

                        <div class="bg-white rounded-xl shadow-lg p-6">
                            <div class="flex items-center mb-4">
                                <div class="w-12 h-12 rounded-lg bg-brand-primary text-white flex items-center justify-center text-xl font-bold mr-4">🚚</div>
                                <h3 class="text-lg font-bold text-slate-900">Availability</h3>
                            </div>
                            <p class="text-black text-sm leading-relaxed">Available in bulk quantities. Fast shipping options available. Contact our team for custom requirements.</p>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Other Products Section -->
    <section class="py-8 bg-gradient-to-b from-white to-slate-100 w-full">
        <div class="max-w-full px-0">
            <div class="text-center mb-8 px-4 sm:px-6 lg:px-8">
                <h2 class="text-4xl font-bold mb-4">
                    <span style="color: #1B93AA;">Other</span> <span style="color: #D4A574;">Products</span>
                </h2>
                <p class="text-black text-lg max-w-3xl mx-auto">
                    Discover why leading pharmaceutical companies trust our products for their critical applications
                </p>
            </div>

            <!-- Products Carousel -->
            <div class="relative w-full" style="background-color: #F1F5F9; overflow-y: visible; padding-top: 8px; padding-bottom: 8px;">
                <div class="flex" id="other-products-carousel" style="scroll-behavior: smooth; width: 100%; overflow-x: auto; overflow-y: visible; -webkit-overflow-scrolling: touch; scrollbar-width: none; -ms-overflow-style: none;">
                    <?php 
                        // Load all products and display only popular ones
                        $allProducts = [];
                        if (file_exists($jsonPath)) {
                            $jsonData = json_decode(file_get_contents($jsonPath), true);
                            if ($jsonData) {
                                // Add APIs
                                foreach ($jsonData['active_pharmaceutical_ingredients'] as $item) {
                                    if (strcasecmp($item['name'], $product['name'] ?? '') !== 0 && ($item['popular'] ?? false)) {
                                        $allProducts[] = [
                                            'name' => $item['name'],
                                            'cas' => $item['cas_no'],
                                            'type' => 'API',
                                            'grade' => implode('/', $item['standards']),
                                            'application' => $item['therapeutic_use'],
                                            'description' => $item['appearance'],
                                            'formula' => $item['formula'],
                                            'molecular_weight' => $item['molecular_weight'],
                                        ];
                                    }
                                }
                                // Add Intermediates
                                foreach ($jsonData['api_intermediates'] as $item) {
                                    if (strcasecmp($item['name'], $product['name'] ?? '') !== 0 && ($item['popular'] ?? false)) {
                                        $allProducts[] = [
                                            'name' => $item['name'],
                                            'cas' => $item['cas_no'],
                                            'type' => 'Intermediate',
                                            'grade' => 'Intermediate',
                                            'application' => $item['application'],
                                            'description' => 'High-purity intermediate for pharmaceutical synthesis',
                                            'formula' => $item['formula'],
                                            'molecular_weight' => $item['molecular_weight'],
                                        ];
                                    }
                                }
                            }
                        }
                        
                        // Duplicate products multiple times for infinite carousel effect
                        $displayProducts = $allProducts;
                        if (count($displayProducts) > 0) {
                            $displayProducts = array_merge($displayProducts, $displayProducts, $displayProducts);
                        }
                        
                        foreach ($displayProducts as $index => $otherProduct): 
                            // Generate slug for the product
                            $productSlug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $otherProduct['name'])));
                            $productSlug = trim($productSlug, '-');
                    ?>
                    <div class="flex-shrink-0 py-4" style="width: 33.333%; padding-left: 16px; padding-right: 16px;">
                        <a href="<?php echo BASE_URL; ?>/product/<?php echo urlencode($productSlug); ?>" class="block bg-white rounded-xl p-6 h-full transition hover:shadow-lg" style="text-decoration: none; color: inherit;">
                            <!-- Popular Badge -->
                            <div class="flex justify-between items-start mb-4">
                                <div style="width: 40px; height: 40px; background-color: #E8F4F8; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                    <img src="<?php echo BASE_URL; ?>/assets/images/icons/flask.png" alt="Product" style="width: 24px; height: 24px; object-fit: contain; filter: brightness(0) saturate(100%) invert(47%) sepia(76%) saturate(488%) hue-rotate(145deg) brightness(95%) contrast(92%);">
                                </div>
                                <span class="px-4 py-1 rounded-full text-sm font-bold text-white" style="background-color: #E7E640; color: #1B93AA;">Popular</span>
                            </div>

                            <!-- Product Info -->
                            <h3 class="text-xl font-bold text-slate-900 mb-2"><?php echo htmlspecialchars($otherProduct['name']); ?></h3>
                            <p class="text-sm text-slate-600 mb-1">CAS: <?php echo htmlspecialchars($otherProduct['cas']); ?></p>
                            <p class="text-sm text-slate-600 mb-4">Grade: <?php echo htmlspecialchars($otherProduct['grade']); ?></p>

                            <!-- Application Badge -->
                            <div class="flex items-center gap-2 mb-4">
                                <div style="width: 24px; height: 24px; background-color: #E8F4F8; border-radius: 4px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    <img src="<?php echo BASE_URL; ?>/assets/images/icons/flask.png" alt="Application" style="width: 14px; height: 14px; object-fit: contain; filter: brightness(0) saturate(100%) invert(47%) sepia(76%) saturate(488%) hue-rotate(145deg) brightness(95%) contrast(92%);">
                                </div>
                                <span class="text-sm font-semibold text-slate-700"><?php echo htmlspecialchars($otherProduct['application']); ?></span>
                            </div>

                            <!-- Description -->
                            <p class="text-sm text-slate-600 mb-4 leading-relaxed">
                                <?php echo htmlspecialchars(substr($otherProduct['description'], 0, 80)) . '...'; ?>
                            </p>

                            <!-- Certification -->
                            <div class="flex items-center gap-2 text-sm font-semibold text-slate-700">
                                <span style="color: #1B93AA; font-size: 18px;">✓</span>
                                WHO-GMP Certified
                            </div>
                        </a>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Auto-scroll script for 3-card carousel -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const carousel = document.getElementById('other-products-carousel');
            if (!carousel) return;
            
            let currentIndex = 0;
            const parent = carousel.parentElement;
            
            // Calculate card width as percentage of visible area
            function getCardWidth() {
                return parent.clientWidth / 3; // 3 cards visible at once
            }
            
            function autoScroll() {
                currentIndex++;
                const scrollAmount = getCardWidth();
                
                carousel.style.scrollBehavior = 'smooth';
                carousel.scrollLeft = currentIndex * scrollAmount;
                
                // Reset to beginning when reaching the end
                if (carousel.scrollLeft >= carousel.scrollWidth - parent.clientWidth - 50) {
                    setTimeout(() => {
                        carousel.style.scrollBehavior = 'auto';
                        carousel.scrollLeft = 0;
                        currentIndex = 0;
                        carousel.style.scrollBehavior = 'smooth';
                    }, 500);
                }
            }
            
            // Start auto-scroll every 4 seconds
            setInterval(autoScroll, 4000);
            
            // Reset scroll position on window resize
            window.addEventListener('resize', function() {
                carousel.scrollLeft = currentIndex * getCardWidth();
            });
        });
    </script>

    <style>
        /* Hide scrollbar for all browsers */
        #other-products-carousel::-webkit-scrollbar {
            display: none;
        }
        
        #other-products-carousel {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>

</main>
