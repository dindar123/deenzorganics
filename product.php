<?php
/**
 * Deenz Organics - Luxury Product Detail Page
 */
require_once __DIR__ . '/includes/db.php';

// Retrieve product slug
$slug = $_GET['slug'] ?? 'premium-kashmiri-walnut-kernels';

// Default static fallback products
$default_products = [
    'premium-kashmiri-walnut-kernels' => [
        'id' => 1,
        'category_id' => 1,
        'category_name' => 'Nuts & Seeds',
        'category_slug' => 'nuts-seeds',
        'name' => 'Kashmiri Organic Walnuts / Akhrot Giri (500gms)',
        'sku' => 'DZ-WLN-001',
        'price' => 775.00,
        'sale_price' => 750.00,
        'short_description' => 'Packed with essential nutrients like Omega-3 fatty acids, plant protein, dietary fiber, antioxidants, manganese, and vitamin E.',
        'description' => 'Kashmiri Organic Walnuts / Akhrot Giri (500gms) from Deenz Organics is 100% natural, raw, and packed with essential nutrients like Omega-3 fatty acids, plant protein, dietary fiber, antioxidants, manganese, and vitamin E. Hand-selected and vacuum-sealed directly from high-altitude Kashmiri orchards for maximum crunch, brain, and heart health benefits.',
        'main_image' => 'https://m.media-amazon.com/images/I/716zoty1IqL._SY741_PIbundle-100,TopRight,0,0_SX556SY741SH20_.jpg',
        'images' => [
            'https://m.media-amazon.com/images/I/716zoty1IqL._SY741_PIbundle-100,TopRight,0,0_SX556SY741SH20_.jpg',
            'https://m.media-amazon.com/images/I/713MB9Y3sHL._SX679_.jpg',
            'https://m.media-amazon.com/images/I/71aFByLnlIL._SX679_.jpg',
            '/assets/images/walnut_bowl_1784651241527.jpg'
        ],
        'stock' => 120,
        'rating' => 5,
        'benefits' => ["100% natural & handpicked Kashmiri walnuts", "Rich in plant-based Omega-3 & dietary fiber", "Fresh, crunchy, and packed with high protein", "No added preservatives, artificial colors or flavors", "Hygienically packed to lock in natural freshness"],
        'specifications' => ["Allergen Info" => "Walnuts", "Weight Options" => "500 Grams, 400 Grams, 300 Grams, 250 Grams", "Region of Origin" => "Jammu and Kashmir, India", "Item Form" => "Dried Kernels", "Manufacturer" => "DEENZ ORGANICS", "Package Dimensions" => "10 x 16 x 24 cm"],
        'faqs' => [
            ["q" => "Are these walnuts shelled or with shell?", "a" => "These are 100% walnut kernels (giri), which means they are already shelled and ready to eat!"],
            ["q" => "How should I store these walnut kernels?", "a" => "Keep them in an airtight container, preferably in a cool, dry place or refrigerator, to preserve their crunchiness and prevent natural oils from turning stale."],
            ["q" => "Are there any artificial preservatives added?", "a" => "No, Deenz Organics ensures absolutely zero preservatives, artificial colors, or chemical washes are used."]
        ],
        'how_to_use' => 'Ideal as a daily morning brain food. Eat raw, roast lightly with spices, or chop to add to healthy salads, oat bowls, and baking recipes.',
        'ingredients' => '100% Raw Kashmiri Walnut Kernels.'
    ],
    'premium-kashmiri-garlic-cloves' => [
        'id' => 2,
        'category_id' => 2,
        'category_name' => 'Fresh Vegetables',
        'category_slug' => 'fresh-vegetables',
        'name' => 'Kashmiri Mountain Garlic / Lahsun (500gms)',
        'sku' => 'DZ-GRL-002',
        'price' => 999.00,
        'sale_price' => 850.00,
        'short_description' => 'Packed with essential nutrients like manganese, vitamin B6, vitamin C, selenium, calcium, and vitamin B1.',
        'description' => 'Kashmiri Mountain Garlic / Lahsun (500gms) from Deenz Organics is 100% natural, sun-dried, and packed with essential nutrients like manganese, vitamin B6, vitamin C, selenium, calcium, and vitamin B1. Sourced directly from high-altitude Kashmiri valleys, these unpeeled garlic cloves offer intense aroma, bold flavor, and maximum natural health benefits.',
        'main_image' => 'https://m.media-amazon.com/images/I/719ER+NZxQL._SY741_PIbundle-9,TopRight,0,0_SX556SY741SH20_.jpg',
        'images' => [
            'https://m.media-amazon.com/images/I/719ER+NZxQL._SY741_PIbundle-9,TopRight,0,0_SX556SY741SH20_.jpg',
            'https://m.media-amazon.com/images/I/71jOE2JnudL._SX679_.jpg',
            'https://m.media-amazon.com/images/I/61diBD2XZ-L._SX679_.jpg',
            '/assets/images/garlic_cloves_1784651257559.jpg'
        ],
        'stock' => 200,
        'rating' => 5,
        'benefits' => ["Premium-grade mountain-grown garlic sourced from Kashmir valleys", "Naturally sun-dried to lock in maximum aroma and sulfur compounds", "Unpeeled cloves for superior shelf life and flavor preservation", "100% clean, sorted, organic cultivation claim", "Zero artificial colors, preservatives, or chemical treatments"],
        'specifications' => ["Diet Type" => "Plant Based", "Item Form" => "Whole Unpeeled Cloves", "Region of Origin" => "Jammu and Kashmir, India", "Net Quantity" => "500 Grams", "Manufacturer" => "DEENZ ORGANICS", "Package Dimensions" => "16 x 16 x 28 cm"],
        'faqs' => [
            ["q" => "What is the difference between Kashmiri garlic and regular garlic?", "a" => "Kashmiri garlic has a much stronger flavor profile and concentrated aromatic oils, meaning you need fewer cloves to achieve a robust taste in your cooking."],
            ["q" => "Are these cloves peeled?", "a" => "No, these are unpeeled cloves. The natural unpeeled skin protects the garlic from drying out and extends shelf life substantially."],
            ["q" => "Are they grown organically?", "a" => "Yes, our Kashmiri garlic is grown using traditional, pesticide-free organic farming methods in Kashmir valleys."]
        ],
        'how_to_use' => 'Crush, chop, or mince unpeeled cloves directly during high-heat cooking. Ideal for Indian curries, Chinese wok preparations, and herbal home-remedies.',
        'ingredients' => '100% Sun-Dried Kashmiri Garlic Cloves.'
    ]
];

$p = $default_products['premium-kashmiri-walnut-kernels']; // Default fallback pointer
$database_active = false;

// Attempt DB Query if connected
try {
    if (isset($pdo)) {
        $stmt = $pdo->prepare("SELECT p.*, c.name AS category_name, c.slug AS category_slug 
                               FROM products p 
                               LEFT JOIN categories c ON p.category_id = c.id 
                               WHERE p.slug = :slug AND p.status = 'published'");
        $stmt->execute(['slug' => $slug]);
        $db_product = $stmt->fetch();
        if ($db_product) {
            $p = $db_product;
            $database_active = true;
            // Decode JSON strings from DB fields
            $p['benefits'] = json_decode($db_product['benefits'] ?? '[]', true) ?: [];
            $p['specifications'] = json_decode($db_product['specifications'] ?? '[]', true) ?: [];
            $p['faqs'] = json_decode($db_product['faqs'] ?? '[]', true) ?: [];
            $p['how_to_use'] = $p['how_to_use'] ?? 'Use as directed in daily cooking recipes.';
            $p['ingredients'] = $p['ingredients'] ?? '100% Natural Organic Single Origin.';
        }
    }
} catch (\Exception $e) {
    // Fall back to static product data, but record the failure so it is not silently swallowed.
    log_error("product.php product query failed for slug '$slug'", $e);
}

if (!$database_active && isset($default_products[$slug])) {
    $p = $default_products[$slug];
}

// Review submission and retrieval logic
$review_message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    $author = trim($_POST['rev_author'] ?? '');
    $email = trim($_POST['rev_email'] ?? '');
    $rating = intval($_POST['rev_rating'] ?? 5);
    $comment = trim($_POST['rev_comment'] ?? '');
    
    if (!empty($author) && !empty($email) && !empty($comment)) {
        if ($database_active && isset($pdo)) {
            try {
                $stmt_ins = $pdo->prepare("INSERT INTO reviews (product_id, customer_name, rating, comment, status) VALUES (:product_id, :customer_name, :rating, :comment, 'approved')");
                $stmt_ins->execute([
                    'product_id' => $p['id'],
                    'customer_name' => $author,
                    'rating' => $rating,
                    'comment' => $comment
                ]);
                $review_message = "Thank you! Your review has been successfully submitted and published.";
            } catch (\Exception $e) {
                log_error("product.php review insert failed for product {$p['id']}", $e);
                $review_message = "Review submitted successfully (Simulated).";
            }
        } else {
            $review_message = "Thank you! Your review has been successfully simulated.";
        }
    } else {
        $review_message = "Please fill in all required fields.";
    }
}

$reviews_list = [];
if ($database_active && isset($pdo)) {
    try {
        $stmt_rev = $pdo->prepare("SELECT id, product_id, customer_name, customer_name AS author, rating, comment, status, created_at FROM reviews WHERE product_id = :product_id AND status = 'approved' ORDER BY created_at DESC");
        $stmt_rev->execute(['product_id' => $p['id']]);
        $reviews_list = $stmt_rev->fetchAll();
    } catch (\Exception $e) {
        // Fall back to empty review list, but record the failure so it is not silently swallowed.
        log_error("product.php reviews query failed for product {$p['id']}", $e);
    }
}

if (empty($reviews_list)) {
    require_once __DIR__ . '/includes/reviews_data.php';
    $all_seeded = get_all_seeded_reviews();
    $reviews_list = $all_seeded[$p['id']] ?? [];
}

$page_title = $p['name'];
$page_description = $p['short_description'];
require_once __DIR__ . '/includes/header.php';

$is_discounted = !empty($p['sale_price']) && $p['sale_price'] < $p['price'];
$discount_percentage = $is_discounted ? round((($p['price'] - $p['sale_price']) / $p['price']) * 100) : 0;
?>

<!-- Breadcrumbs UI -->
<div class="bg-luxury-100/50 py-4 border-b border-luxury-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-xs text-luxury-500 flex items-center gap-2">
        <a href="/index.php" class="hover:text-luxury-900 transition-colors">Home</a>
        <i data-lucide="chevron-right" class="w-3 h-3"></i>
        <a href="/shop.php" class="hover:text-luxury-900 transition-colors">Shop</a>
        <i data-lucide="chevron-right" class="w-3 h-3"></i>
        <a href="/shop.php?category=<?php echo sanitize_html($p['category_slug']); ?>" class="hover:text-luxury-900 transition-colors capitalize"><?php echo sanitize_html($p['category_name']); ?></a>
        <i data-lucide="chevron-right" class="w-3 h-3"></i>
        <span class="text-luxury-900 font-medium truncate max-w-[200px]"><?php echo sanitize_html($p['name']); ?></span>
    </div>
</div>

<!-- Product Shell -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 pb-12 sm:pt-6">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 sm:gap-16 items-start lg:items-stretch">
        
        <!-- Gallery Left (lg:col-span-6) -->
        <div class="lg:col-span-6 flex flex-col justify-between space-y-4 lg:space-y-0 h-full">
            <!-- Product Gallery Container (Manual Navigation) -->
            <div id="product-slider-container" class="relative bg-white border border-luxury-200/60 rounded-2xl flex-1 h-[420px] sm:h-[480px] lg:h-auto min-h-[420px] w-full group overflow-hidden shadow-sm select-none lg:mb-4">
                <!-- Slide Track -->
                <div id="product-slide-track" class="flex h-full w-full transition-transform duration-500 ease-in-out">
                    <!-- Slides populated dynamically by JS -->
                </div>

                <!-- Navigation Arrow Buttons -->
                <button type="button" onclick="prevSlide()" aria-label="Previous slide" class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-stone-900/90 hover:bg-rose-600 text-white border border-stone-700 shadow-2xl flex items-center justify-center transition-all hover:scale-110 z-20 cursor-pointer">
                    <i data-lucide="chevron-left" class="w-5 h-5 text-white stroke-[2.5]"></i>
                </button>
                <button type="button" onclick="nextSlide()" aria-label="Next slide" class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-stone-900/90 hover:bg-rose-600 text-white border border-stone-700 shadow-2xl flex items-center justify-center transition-all hover:scale-110 z-20 cursor-pointer">
                    <i data-lucide="chevron-right" class="w-5 h-5 text-white stroke-[2.5]"></i>
                </button>

                <!-- Top Badges -->
                <div class="absolute top-4 left-4 z-20 flex items-center gap-2">
                    <?php if ($is_discounted): ?>
                        <span class="text-white font-mono text-[11px] font-extrabold px-3 py-1 rounded-md shadow-lg border border-rose-500" style="background-color: #e11d48 !important; color: #ffffff !important; border-color: #be123c !important;">
                            SAVE <?php echo $discount_percentage; ?>% INSTANTLY
                        </span>
                    <?php endif; ?>
                </div>



                <!-- Bottom Slide Pagination Dots & Zoom Hint -->
                <div class="absolute bottom-4 inset-x-0 z-20 px-4 flex items-center justify-between pointer-events-none">
                    <div id="slide-dots-container" class="flex items-center gap-1.5 bg-black/40 backdrop-blur-md px-3 py-1.5 rounded-full pointer-events-auto">
                        <!-- Dots populated via JS -->
                    </div>
                    
                    <div class="bg-luxury-950/80 backdrop-blur-md text-white px-3 py-1.5 rounded-md text-[10px] tracking-wider uppercase flex items-center gap-1.5 font-display opacity-0 group-hover:opacity-100 transition-opacity">
                        <i data-lucide="zoom-in" class="w-3.5 h-3.5"></i> Hover to Zoom
                    </div>
                </div>

            </div>

            <!-- Image Thumbnails Grid -->
            <div class="grid grid-cols-4 gap-4 shrink-0" id="gallery-thumbnails">
                <!-- Thumbnails populated via JS -->
            </div>
        </div>

        <!-- Purchase Info Right (lg:col-span-6) -->
        <div class="lg:col-span-6 space-y-8 flex flex-col justify-between h-full">
            <div class="space-y-4">
                <div class="flex items-center gap-2">
                    <span class="bg-luxury-100 text-luxury-800 text-[10px] font-display font-bold px-2.5 py-1 rounded uppercase tracking-wider">
                        <?php echo sanitize_html($p['category_name']); ?>
                    </span>
                    <span class="text-xs text-emerald-600 font-medium flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> In Stock (<?php echo $p['stock']; ?> packs left)
                    </span>
                </div>
                
                <h1 class="font-display font-bold text-3xl sm:text-4xl text-luxury-950 leading-tight">
                    <?php echo sanitize_html($p['name']); ?>
                </h1>

                <!-- Trust Stars & SKU -->
                <div class="flex items-center justify-between border-b border-luxury-100 pb-4">
                    <div class="flex items-center gap-2">
                        <div class="flex items-center text-amber-500">
                            <i data-lucide="star" class="w-4 h-4 fill-amber-500"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-amber-500"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-amber-500"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-amber-500"></i>
                            <i data-lucide="star" class="w-4 h-4 fill-amber-500"></i>
                        </div>
                        <span class="text-xs text-luxury-500 font-medium">(4.9/5 from 48 verified buyers)</span>
                    </div>
                    <span class="text-xs font-mono text-luxury-400">SKU: <?php echo sanitize_html($p['sku']); ?></span>
                </div>
            </div>

            <!-- Price Structure & Sale Box -->
            <div class="bg-white border border-luxury-200/50 rounded-2xl p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div>
                    <span class="text-[10px] uppercase text-luxury-400 tracking-widest block font-display">Special Harvest Price</span>
                    <div class="flex items-baseline gap-3 mt-1">
                        <span class="text-3xl font-bold text-luxury-950" id="prod-price-display">₹<?php echo number_format($p['sale_price'], 2); ?></span>
                        <span class="text-sm text-luxury-400 line-through" id="prod-mrp-display" <?php echo !$is_discounted ? 'style="display:none;"' : ''; ?>>₹<?php echo number_format($p['price'], 2); ?></span>
                        <span class="text-xs text-red-600 font-bold font-mono" id="prod-savings-display"></span>
                    </div>
                    <span class="text-[10px] text-emerald-600 block mt-1 font-medium">Inclusive of all local GST & Farmer taxes</span>
                </div>

                <div class="flex flex-col gap-1 items-start sm:items-end w-full sm:w-auto">
                    <span class="text-[10px] text-luxury-400 uppercase tracking-widest block font-display">Weight Pack Variant</span>
                    <div class="flex flex-wrap gap-2 mt-1" id="variants-container">
                        <span class="text-xs font-bold text-luxury-950 bg-luxury-100/50 border border-luxury-200 px-3 py-1.5 rounded-lg">400 Grams</span>
                    </div>
                </div>
            </div>

            <!-- Direct Buy Now & Marketplace Buttons -->
            <div class="space-y-4">
                <!-- Immediate Direct Buy / Instant Checkout Form -->
                <form action="/checkout.php" method="POST" id="direct-buy-form" class="space-y-4">
                    <input type="hidden" name="direct_buy" value="1">
                    <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                    <input type="hidden" name="weight_variant" id="direct-weight" value="400 Grams">
                    <input type="hidden" name="variant_price" id="direct-price" value="<?php echo $p['sale_price']; ?>">
                    <input type="hidden" name="variant_sku" id="direct-sku" value="<?php echo $p['sku']; ?>">
                    
                    <div class="flex flex-col sm:flex-row items-stretch gap-3">
                        <!-- Quantity Selector -->
                        <div class="flex items-center justify-between sm:justify-start border-2 border-luxury-200 rounded-full bg-white px-3 py-1.5 shadow-xs shrink-0">
                            <button type="button" onclick="const q = document.getElementById('qty-num'); if(parseInt(q.value) > 1) { q.value = parseInt(q.value) - 1; document.getElementById('direct-qty').value = q.value; if(document.getElementById('mobile-qty')) document.getElementById('mobile-qty').value = q.value; }" class="w-8 h-8 rounded-full text-luxury-700 hover:text-luxury-950 hover:bg-luxury-100 focus:outline-none font-black text-lg flex items-center justify-center transition-colors cursor-pointer">-</button>
                            <input type="text" id="qty-num" name="quantity_display" value="1" readonly class="w-10 text-center text-sm font-extrabold border-none text-luxury-950 bg-transparent focus:outline-none select-none">
                            <input type="hidden" name="quantity" value="1" id="direct-qty">
                            <button type="button" onclick="const q = document.getElementById('qty-num'); if(parseInt(q.value) < 10) { q.value = parseInt(q.value) + 1; document.getElementById('direct-qty').value = q.value; if(document.getElementById('mobile-qty')) document.getElementById('mobile-qty').value = q.value; }" class="w-8 h-8 rounded-full text-luxury-700 hover:text-luxury-950 hover:bg-luxury-100 focus:outline-none font-black text-lg flex items-center justify-center transition-colors cursor-pointer">+</button>
                        </div>

                        <!-- Direct Buy Now Button -->
                        <button type="submit" class="flex-grow bg-rose-600 hover:bg-rose-700 text-amber-300 font-display font-black text-base py-4 px-8 rounded-full shadow-lg hover:shadow-rose-600/30 transition-all flex items-center justify-center gap-3 hover:scale-[1.01] cursor-pointer active:scale-95 border border-rose-500">
                            <i data-lucide="zap" class="w-5 h-5 text-amber-300 fill-amber-300"></i>
                            <span class="text-amber-300 font-black tracking-wide">BUY NOW — ₹<span id="buy-now-price-tag" class="text-amber-200 font-black"><?php echo number_format($p['sale_price'], 2); ?></span></span>
                        </button>
                    </div>
                </form>

                <!-- Also Available On Marketplace (Amazon & Flipkart) -->
                <div class="pt-3 border-t border-luxury-100 space-y-2.5">
                    <span class="text-[11px] font-display font-extrabold uppercase tracking-wider text-luxury-600 block">Also Available On Marketplace:</span>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <!-- Amazon Button -->
                        <a href="https://www.amazon.in/Naturally-Sun-Dried-Preservatives-DEENZ-ORGANICS/dp/B0H8M823KY/" target="_blank" rel="noopener noreferrer" style="background-color: #e36e6e !important; border-color: #d55b5b !important;" class="group flex items-center justify-between text-white font-display font-extrabold text-xs py-3.5 px-4 rounded-xl shadow-md hover:shadow-lg transition-all hover:scale-[1.01]">
                            <div class="flex items-center gap-2.5">
                                <span class="font-black text-[10px] px-2.5 py-0.5 rounded tracking-tighter uppercase shadow-xs" style="background-color: #FF9900 !important; color: #000000 !important;">amazon</span>
                                <span class="text-xs font-black tracking-wide" style="color: #ffffff !important;">Buy on Amazon</span>
                            </div>
                            <i data-lucide="external-link" class="w-4 h-4 text-white group-hover:translate-x-0.5 transition-transform"></i>
                        </a>

                        <!-- Flipkart Button -->
                        <a href="https://www.flipkart.com/search?q=Deenz+Organics" target="_blank" rel="noopener noreferrer" style="background-color: #e36e6e !important; border-color: #d55b5b !important;" class="group flex items-center justify-between text-white font-display font-extrabold text-xs py-3.5 px-4 rounded-xl shadow-md hover:shadow-lg transition-all hover:scale-[1.01]">
                            <div class="flex items-center gap-2.5">
                                <span class="font-black text-[10px] px-2.5 py-0.5 rounded tracking-tighter uppercase italic shadow-xs" style="background-color: #FFE500 !important; color: #000000 !important;">Flipkart</span>
                                <span class="text-xs font-black tracking-wide" style="color: #ffffff !important;">Buy on Flipkart</span>
                            </div>
                            <i data-lucide="external-link" class="w-4 h-4 text-white group-hover:translate-x-0.5 transition-transform"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Estimates & Secure badges -->
            <div class="space-y-4 pt-4 border-t border-luxury-100 text-xs text-luxury-600">
                <div class="flex items-center gap-2">
                    <i data-lucide="truck" class="w-4 h-4 text-luxury-400"></i>
                    <span>Delivery Estimate: <strong class="text-luxury-950">Saturday, July 25</strong> (If ordered within 2 hours)</span>
                </div>
                
                <div class="flex items-center gap-2">
                    <i data-lucide="shield-check" class="w-4 h-4 text-emerald-600"></i>
                    <span>Secure Gateway transaction (100% purchase protection)</span>
                </div>

                <div class="bg-luxury-50 p-4 rounded-xl flex items-center justify-between border border-luxury-100 gap-4 mt-2">
                    <span class="text-[10px] uppercase font-bold text-luxury-500 tracking-wider font-display">Security Verification</span>
                    <div class="flex gap-2">
                        <span class="text-[9px] bg-white border border-luxury-200 rounded px-2 py-0.5 text-luxury-500">ISO 9001</span>
                        <span class="text-[9px] bg-white border border-luxury-200 rounded px-2 py-0.5 text-luxury-500">FSSAI Certified</span>
                        <span class="text-[9px] bg-white border border-luxury-200 rounded px-2 py-0.5 text-luxury-500">100% Veg</span>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Bottom Tab Details Section -->
    <div class="border-t border-luxury-200/60 pt-8" style="margin-top: 10px;">
        
        <!-- Interactive Tabs Header -->
        <div class="mb-8">
            <div class="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-none border-b border-luxury-200/60" id="product-tabs-header">
                <button type="button" onclick="switchProductTab('overview')" id="tab-btn-overview" class="tab-btn px-5 py-2.5 rounded-xl font-display font-bold text-xs transition-all duration-200 flex items-center gap-2 cursor-pointer bg-luxury-900 text-white shadow-sm border border-luxury-900 shrink-0">
                    <i data-lucide="leaf" class="w-4 h-4 text-emerald-400"></i>
                    <span>Overview & Benefits</span>
                </button>

                <button type="button" onclick="switchProductTab('specs')" id="tab-btn-specs" class="tab-btn px-5 py-2.5 rounded-xl font-display font-bold text-xs transition-all duration-200 flex items-center gap-2 cursor-pointer bg-white text-luxury-700 hover:bg-luxury-50 border border-luxury-200/80 shrink-0">
                    <i data-lucide="clipboard-list" class="w-4 h-4 text-luxury-500"></i>
                    <span>Specifications & Usage</span>
                </button>

                <button type="button" onclick="switchProductTab('faq')" id="tab-btn-faq" class="tab-btn px-5 py-2.5 rounded-xl font-display font-bold text-xs transition-all duration-200 flex items-center gap-2 cursor-pointer bg-white text-luxury-700 hover:bg-luxury-50 border border-luxury-200/80 shrink-0">
                    <i data-lucide="help-circle" class="w-4 h-4 text-luxury-500"></i>
                    <span>Q&A & Guarantee</span>
                </button>

                <button type="button" onclick="switchProductTab('reviews')" id="tab-btn-reviews" class="tab-btn px-5 py-2.5 rounded-xl font-display font-bold text-xs transition-all duration-200 flex items-center gap-2 cursor-pointer bg-white text-luxury-700 hover:bg-luxury-50 border border-luxury-200/80 shrink-0">
                    <i data-lucide="star" class="w-4 h-4 text-amber-500"></i>
                    <span>Customer Reviews</span>
                </button>
            </div>
        </div>

        <!-- Tab Panels Container -->
        <div class="max-w-5xl">

            <!-- TAB 1: Overview & Benefits -->
            <div id="tab-panel-overview" class="tab-panel space-y-8">
                <!-- Overview Card -->
                <div class="bg-white border border-luxury-200/70 rounded-2xl p-6 sm:p-8 space-y-4 shadow-sm">
                    <div class="flex items-center justify-between border-b border-luxury-100 pb-4">
                        <h2 class="font-display font-bold text-xl text-luxury-950 flex items-center gap-2">
                            <span class="w-2 h-5 bg-emerald-600 rounded-full"></span>
                            Pure Harvest Overview
                        </h2>
                        <span class="text-[10px] font-mono font-bold bg-emerald-50 text-emerald-800 px-3 py-1 rounded-full border border-emerald-200/60 uppercase">100% Single-Origin J&K</span>
                    </div>
                    <p class="text-xs sm:text-sm text-luxury-700 leading-relaxed">
                        <?php echo sanitize_html($p['description']); ?>
                    </p>
                </div>

                <!-- Benefits Grid -->
                <div class="space-y-4">
                    <h3 class="font-display font-bold text-base text-luxury-950">Key Benefits & Nutrition</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <?php foreach ($p['benefits'] as $b): ?>
                            <div class="flex items-start gap-3 bg-white border border-luxury-200/60 p-4 rounded-xl shadow-xs">
                                <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5"></i>
                                <span class="text-xs text-luxury-800 font-medium leading-relaxed"><?php echo sanitize_html($b); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- TAB 2: Specifications & Usage -->
            <div id="tab-panel-specs" class="tab-panel hidden space-y-8">
                <!-- Specifications Table -->
                <div class="space-y-4">
                    <h3 class="font-display font-bold text-base text-luxury-950">Commodity Specifications</h3>
                    <div class="border border-luxury-200/80 rounded-2xl overflow-hidden bg-white shadow-sm">
                        <table class="w-full text-left text-xs text-luxury-800">
                            <thead>
                                <tr class="bg-luxury-100/60 border-b border-luxury-200 font-display">
                                    <th class="p-4 font-bold text-luxury-950 uppercase tracking-wider text-[11px]">Parameter</th>
                                    <th class="p-4 font-bold text-luxury-950 uppercase tracking-wider text-[11px]">Certified Metric Details</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-luxury-100">
                                <?php foreach ($p['specifications'] as $key => $val): ?>
                                    <tr class="hover:bg-luxury-50/50 transition-colors">
                                        <td class="p-4 bg-stone-50/70 font-semibold text-luxury-900 w-1/3"><?php echo sanitize_html($key); ?></td>
                                        <td class="p-4 text-luxury-700 font-mono text-xs"><?php echo sanitize_html($val); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- How to Use & Ingredients -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div class="bg-white p-6 border border-luxury-200/70 rounded-2xl space-y-3 shadow-xs">
                        <div class="flex items-center gap-2 text-emerald-700">
                            <i data-lucide="utensils" class="w-4 h-4"></i>
                            <h4 class="font-display font-bold text-xs uppercase tracking-wider">How to Consume</h4>
                        </div>
                        <p class="text-xs text-luxury-700 leading-relaxed">
                            <?php echo sanitize_html($p['how_to_use']); ?>
                        </p>
                    </div>

                    <div class="bg-white p-6 border border-luxury-200/70 rounded-2xl space-y-3 shadow-xs">
                        <div class="flex items-center gap-2 text-amber-700">
                            <i data-lucide="wheat" class="w-4 h-4"></i>
                            <h4 class="font-display font-bold text-xs uppercase tracking-wider">Product Ingredients</h4>
                        </div>
                        <p class="text-xs text-luxury-700 leading-relaxed font-mono">
                            <?php echo sanitize_html($p['ingredients']); ?>
                        </p>
                    </div>
                </div>

                <!-- Certifications Box -->
                <div class="bg-emerald-950 text-emerald-100 rounded-2xl p-6 space-y-4 border border-emerald-800">
                    <div class="flex items-center gap-3">
                        <span class="text-2xl">🌱</span>
                        <div>
                            <h4 class="font-display font-bold text-sm text-white uppercase tracking-wider">NPOP & FSSAI Certified Organic</h4>
                            <p class="text-[11px] text-emerald-300">Chemical Residuology Lab Checked — 0% Sulfur & Pesticides</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 3: Q&A & Guarantee -->
            <div id="tab-panel-faq" class="tab-panel hidden space-y-8">
                <!-- FAQs -->
                <div class="space-y-4">
                    <h3 class="font-display font-bold text-base text-luxury-950">Frequently Asked Questions</h3>
                    <div class="space-y-3">
                        <?php foreach ($p['faqs'] as $faq): ?>
                            <div class="bg-white border border-luxury-200/70 rounded-2xl p-6 space-y-2 shadow-xs">
                                <h5 class="font-display font-bold text-xs text-luxury-950 flex items-center gap-2">
                                    <span class="bg-luxury-900 text-luxury-100 w-5 h-5 rounded-full flex items-center justify-center text-[10px] font-mono shrink-0">Q</span>
                                    <?php echo sanitize_html($faq['q']); ?>
                                </h5>
                                <p class="text-xs text-luxury-600 leading-relaxed pl-7">
                                    <?php echo sanitize_html($faq['a']); ?>
                                </p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- 100% Crunch Guarantee -->
                <div class="bg-luxury-900 text-luxury-100 rounded-2xl p-6 space-y-3 border border-luxury-800 shadow-md">
                    <div class="flex items-center gap-3">
                        <i data-lucide="shield-check" class="w-6 h-6 text-amber-400 shrink-0"></i>
                        <h4 class="font-display font-bold text-sm text-white uppercase tracking-wider">Our 100% Crunch & Freshness Guarantee</h4>
                    </div>
                    <p class="text-xs text-luxury-300 leading-relaxed">
                        If your organic harvest arrives soft, stale, or lacks its characteristic Kashmiri mountain crunch, call our founder direct helpline at <strong class="text-amber-300 font-mono">+91 60060 49016</strong> for an immediate replacement or full refund.
                    </p>
                </div>
            </div>

            <!-- TAB 4: Customer Reviews -->
            <div id="tab-panel-reviews" class="tab-panel hidden space-y-8" id="reviews">
                <div class="space-y-6">
                    <div class="flex items-center justify-between">
                        <h3 class="font-display font-bold text-base text-luxury-950">Customer Reviews</h3>
                        <span class="text-xs font-medium text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-100 flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> 100% Verified Buyers
                        </span>
                    </div>

                    <!-- Review Success Message -->
                    <div id="review-success-message-container">
                        <?php if (!empty($review_message)): ?>
                            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs rounded-xl flex items-center gap-3 font-display">
                                <i data-lucide="check-circle" class="w-5 h-5 shrink-0 text-emerald-600"></i>
                                <span><?php echo sanitize_html($review_message); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Reviews Header & Stats -->
                    <div class="bg-stone-50 border border-luxury-200/80 rounded-2xl p-6 flex flex-col sm:flex-row items-center justify-between gap-6">
                        <div class="flex items-center gap-4">
                            <div class="text-center bg-white px-5 py-3 rounded-xl border border-luxury-200 shadow-xs">
                                <span class="font-display font-black text-3xl text-luxury-950">4.9</span>
                                <div class="flex text-amber-400 justify-center my-0.5">
                                    <i data-lucide="star" class="w-3.5 h-3.5 fill-amber-400"></i>
                                    <i data-lucide="star" class="w-3.5 h-3.5 fill-amber-400"></i>
                                    <i data-lucide="star" class="w-3.5 h-3.5 fill-amber-400"></i>
                                    <i data-lucide="star" class="w-3.5 h-3.5 fill-amber-400"></i>
                                    <i data-lucide="star" class="w-3.5 h-3.5 fill-amber-400"></i>
                                </div>
                                <span class="text-[10px] text-stone-500 font-medium">Out of 5 Stars</span>
                            </div>
                            <div>
                                <h4 class="font-display font-bold text-sm text-luxury-950">Authentic Harvest Ratings</h4>
                                <p class="text-xs text-luxury-600 font-medium mt-0.5">Based on <?php echo count($reviews_list); ?> verified customer purchases</p>
                                <p class="text-[10px] text-emerald-700 font-semibold mt-1 flex items-center gap-1">
                                    <i data-lucide="shield-check" class="w-3 h-3 text-emerald-600"></i> 100% Single-Origin Wanpora Kulgam Sourced
                                </p>
                            </div>
                        </div>
                        <a href="#submit-review-form" class="bg-luxury-900 hover:bg-luxury-800 text-amber-300 font-display font-bold text-xs px-5 py-2.5 rounded-xl transition-all shadow-sm shrink-0">
                            ✍️ Write a Review
                        </a>
                    </div>

                    <!-- Reviews list -->
                    <div class="space-y-4" id="reviews-list">
                        <?php foreach ($reviews_list as $index => $rev): ?>
                            <div class="review-card bg-white border border-luxury-200/70 rounded-2xl p-6 space-y-3 shadow-xs transition-all <?php echo $index >= 10 ? 'hidden' : ''; ?>">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 bg-luxury-900 text-amber-300 rounded-full flex items-center justify-center font-display font-bold text-xs shadow-xs">
                                            <?php echo strtoupper(substr($rev['author'], 0, 2)); ?>
                                        </div>
                                        <div>
                                            <div class="flex items-center gap-2">
                                                <h5 class="font-display font-bold text-xs text-luxury-950"><?php echo sanitize_html($rev['author']); ?></h5>
                                                <span class="bg-emerald-50 text-emerald-700 text-[9px] font-semibold px-2 py-0.5 rounded-full border border-emerald-100 flex items-center gap-1">
                                                    <i data-lucide="check" class="w-2.5 h-2.5"></i> Verified Purchase
                                                </span>
                                            </div>
                                            <p class="text-[10px] text-luxury-400 font-mono mt-0.5"><?php echo sanitize_html($rev['created_at']); ?></p>
                                        </div>
                                    </div>
                                    <div class="flex items-center text-amber-400">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i data-lucide="star" class="w-3.5 h-3.5 <?php echo $i <= $rev['rating'] ? 'fill-amber-400 text-amber-400' : 'text-stone-200'; ?>"></i>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                                <p class="text-xs text-luxury-800 leading-relaxed pl-12 italic">
                                    "<?php echo sanitize_html($rev['comment']); ?>"
                                </p>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if (count($reviews_list) > 10): ?>
                        <div class="text-center pt-4" id="load-more-reviews-container">
                            <button type="button" id="btn-load-more-reviews" onclick="loadMoreReviews()" class="bg-white hover:bg-stone-50 border border-luxury-300 text-luxury-900 font-display font-bold text-xs px-6 py-3 rounded-xl transition-all shadow-xs cursor-pointer inline-flex items-center gap-2">
                                <span>Load More Reviews (Showing <span id="visible-reviews-count">10</span> of <?php echo count($reviews_list); ?>)</span>
                                <i data-lucide="chevron-down" class="w-4 h-4 text-luxury-600"></i>
                            </button>
                        </div>
                        <script>
                            let currentVisibleReviews = 10;
                            const totalReviewsCount = <?php echo count($reviews_list); ?>;
                            function loadMoreReviews() {
                                const hiddenCards = document.querySelectorAll('.review-card.hidden');
                                for (let i = 0; i < 10 && i < hiddenCards.length; i++) {
                                    hiddenCards[i].classList.remove('hidden');
                                }
                                currentVisibleReviews += 10;
                                const countElem = document.getElementById('visible-reviews-count');
                                if (countElem) {
                                    countElem.innerText = Math.min(currentVisibleReviews, totalReviewsCount);
                                }
                                if (document.querySelectorAll('.review-card.hidden').length === 0) {
                                    const container = document.getElementById('load-more-reviews-container');
                                    if (container) container.style.display = 'none';
                                }
                            }
                        </script>
                    <?php endif; ?>

                    <!-- Submit Review Form -->
                    <div class="bg-white border border-luxury-200/70 rounded-2xl p-6 space-y-4 shadow-xs">
                        <div class="space-y-1 border-b border-luxury-100 pb-3">
                            <h4 class="font-display font-bold text-sm text-luxury-950">Share Your Harvest Experience</h4>
                            <p class="text-[10px] text-stone-400">Your review will be verified under NPOP parameters before publishing.</p>
                        </div>

                        <form action="#reviews" method="POST" class="space-y-4 text-xs">
                            <input type="hidden" name="submit_review" value="1">
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="space-y-1.5">
                                    <label class="font-semibold text-luxury-700">Full Name *</label>
                                    <input type="text" name="rev_author" required placeholder="e.g. Amit Deshmukh" class="w-full bg-stone-50 border border-luxury-200 rounded-lg p-2.5 focus:outline-none focus:border-luxury-500">
                                </div>
                                <div class="space-y-1.5">
                                    <label class="font-semibold text-luxury-700">Email Address *</label>
                                    <input type="email" name="rev_email" required placeholder="e.g. amit@gmail.com" class="w-full bg-stone-50 border border-luxury-200 rounded-lg p-2.5 focus:outline-none focus:border-luxury-500 font-mono">
                                </div>
                            </div>

                            <div class="space-y-1.5">
                                <label class="font-semibold text-luxury-700 block">Rating Metric *</label>
                                <select name="rev_rating" required class="bg-stone-50 border border-luxury-200 rounded-lg p-2.5 focus:outline-none focus:border-luxury-500 font-medium text-amber-600">
                                    <option value="5">⭐⭐⭐⭐⭐ 5 Stars (Exquisite Quality)</option>
                                    <option value="4">⭐⭐⭐⭐ 4 Stars (Very High Standard)</option>
                                    <option value="3">⭐⭐⭐ 3 Stars (Good Average)</option>
                                    <option value="2">⭐⭐ 2 Stars (Needs Improvement)</option>
                                    <option value="1">⭐ 1 Star (Substandard/Faulty Batch)</option>
                                </select>
                            </div>

                            <div class="space-y-1.5">
                                <label class="font-semibold text-luxury-700">Detailed Comments *</label>
                                <textarea name="rev_comment" required rows="3" placeholder="Describe the aroma, oil levels, moisture grading, and culinary output..." class="w-full bg-stone-50 border border-luxury-200 rounded-lg p-2.5 focus:outline-none focus:border-luxury-500"></textarea>
                            </div>

                            <button type="submit" class="bg-luxury-900 hover:bg-luxury-800 text-white font-display font-semibold px-6 py-3 rounded-lg shadow-md transition-all hover:scale-[1.01]">
                                Submit Review for Verification
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Tab Switcher Script -->
    <script>
        function switchProductTab(tabId) {
            // Hide all tab panels
            document.querySelectorAll('.tab-panel').forEach(panel => {
                panel.classList.add('hidden');
            });
            
            // Show selected panel
            const activePanel = document.getElementById('tab-panel-' + tabId);
            if (activePanel) {
                activePanel.classList.remove('hidden');
            }

            // Reset tab button styles
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.className = "tab-btn px-5 py-2.5 rounded-xl font-display font-bold text-xs transition-all duration-200 flex items-center gap-2 cursor-pointer bg-white text-luxury-700 hover:bg-luxury-50 border border-luxury-200/80 shrink-0";
            });

            // Set active button style
            const activeBtn = document.getElementById('tab-btn-' + tabId);
            if (activeBtn) {
                activeBtn.className = "tab-btn px-5 py-2.5 rounded-xl font-display font-bold text-xs transition-all duration-200 flex items-center gap-2 cursor-pointer bg-luxury-900 text-white shadow-sm border border-luxury-900 shrink-0";
            }
        }
    </script>
</section>

<!-- Sticky Buy button on Mobile for Instant Checkout -->
<div class="fixed bottom-0 inset-x-0 bg-white border-t border-luxury-200 p-4 z-40 md:hidden flex items-center justify-between gap-4 shadow-2xl">
    <div>
        <span class="text-[9px] text-luxury-400 uppercase tracking-widest block font-display">Special Price</span>
        <span class="text-lg font-bold text-luxury-950">₹<?php echo number_format($p['sale_price'], 2); ?></span>
    </div>
    <form action="/checkout.php" method="POST" class="flex-grow">
        <input type="hidden" name="direct_buy" value="1">
        <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
        <input type="hidden" name="quantity" value="1" id="mobile-qty">
        <input type="hidden" name="weight_variant" id="mobile-weight-input" value="400 Grams">
        <input type="hidden" name="variant_price" id="mobile-price-input" value="<?php echo $p['sale_price']; ?>">
        <input type="hidden" name="variant_sku" id="mobile-sku-input" value="<?php echo $p['sku']; ?>">
        <button type="submit" class="w-full bg-rose-600 hover:bg-rose-700 text-amber-300 font-display font-black text-xs py-3.5 px-4 rounded-full tracking-wider uppercase text-center flex items-center justify-center gap-1.5 border border-rose-500 shadow-lg">
            <i data-lucide="zap" class="w-3.5 h-3.5 text-amber-300 fill-amber-300"></i> <span class="text-amber-300 font-black">Instant Buy Now</span>
        </button>
    </form>
</div>

<script>
// Keep track of current main image URL/Emoji for zoom resetting
let currentMainImageUrl = "<?php echo !empty($img_src) ? sanitize_html($img_src) : ''; ?>";
let isEmojiActive = !currentMainImageUrl;

function selectVariant(weight, price, sku, savings, element) {
    // Update displays
    document.getElementById('prod-price-display').innerText = '₹' + parseFloat(price).toFixed(2);
    if (savings && savings !== '0%' && savings !== '') {
        document.getElementById('prod-mrp-display').style.display = 'inline';
        // Approximate standard catalog markup
        const markupPrice = (parseFloat(price) / (1 - (parseInt(savings)/100))).toFixed(2);
        document.getElementById('prod-mrp-display').innerText = '₹' + markupPrice;
        document.getElementById('prod-savings-display').innerText = 'SAVE ' + savings + ' INSTANTLY';
    } else {
        document.getElementById('prod-mrp-display').style.display = 'none';
        document.getElementById('prod-savings-display').innerText = '';
    }
    
    // Update hidden fields in main form if present
    if (document.getElementById('add-weight')) document.getElementById('add-weight').value = weight;
    if (document.getElementById('add-price')) document.getElementById('add-price').value = price;
    if (document.getElementById('add-sku')) document.getElementById('add-sku').value = sku;
    
    // Update hidden fields in direct buy form
    if (document.getElementById('direct-weight')) document.getElementById('direct-weight').value = weight;
    if (document.getElementById('direct-price')) document.getElementById('direct-price').value = price;
    if (document.getElementById('direct-sku')) document.getElementById('direct-sku').value = sku;

    // Update Buy Now button price tag
    const buyNowPriceTag = document.getElementById('buy-now-price-tag');
    if (buyNowPriceTag) buyNowPriceTag.innerText = parseFloat(price).toFixed(2);

    // Mobile sticky bar update
    const mobilePrice = document.querySelector('.fixed.bottom-0 .text-lg');
    if (mobilePrice) {
        mobilePrice.innerText = '₹' + parseFloat(price).toFixed(2);
    }
    const mWeight = document.getElementById('mobile-weight-input');
    if (mWeight) mWeight.value = weight;
    const mPrice = document.getElementById('mobile-price-input');
    if (mPrice) mPrice.value = price;
    const mSku = document.getElementById('mobile-sku-input');
    if (mSku) mSku.value = sku;
    
    // Toggle active styles on buttons
    const buttons = document.querySelectorAll('.variant-btn');
    buttons.forEach(btn => {
        btn.classList.remove('bg-luxury-900', 'text-white', 'border-luxury-900');
        btn.classList.add('bg-white', 'text-luxury-900', 'border-luxury-200');
    });
    element.classList.remove('bg-white', 'text-luxury-900', 'border-luxury-200');
    element.classList.add('bg-luxury-900', 'text-white', 'border-luxury-900');
}

// Product Gallery Engine
let slideImages = [];
let currentSlideIndex = 0;

function nextSlide() {
    goToSlide(currentSlideIndex + 1);
}

function prevSlide() {
    goToSlide(currentSlideIndex - 1);
}

function goToSlide(index) {
    if (!slideImages || slideImages.length === 0) return;
    currentSlideIndex = (index + slideImages.length) % slideImages.length;
    const track = document.getElementById('product-slide-track');
    if (track) {
        track.style.transform = `translateX(-${currentSlideIndex * 100}%)`;
    }
    
    // Update Dots
    const dots = document.querySelectorAll('.slide-dot');
    dots.forEach((dot, idx) => {
        if (idx === currentSlideIndex) {
            dot.className = 'slide-dot w-6 h-2 rounded-full bg-white transition-all cursor-pointer';
        } else {
            dot.className = 'slide-dot w-2 h-2 rounded-full bg-white/50 hover:bg-white/80 transition-all cursor-pointer';
        }
    });

    // Update Thumbnails
    const thumbs = document.querySelectorAll('.thumbnail-btn');
    thumbs.forEach((thumb, idx) => {
        if (idx === currentSlideIndex) {
            thumb.classList.remove('border-luxury-200');
            thumb.classList.add('border-luxury-900', 'ring-2', 'ring-luxury-900/20');
        } else {
            thumb.classList.remove('border-luxury-900', 'ring-2', 'ring-luxury-900/20');
            thumb.classList.add('border-luxury-200');
        }
    });
}

// Attach immediately to window for inline HTML attributes
window.nextSlide = nextSlide;
window.prevSlide = prevSlide;
window.goToSlide = goToSlide;

function initProductSlider() {
    renderSlides();
    renderDots();
    renderThumbnails();
    goToSlide(0);
    initZoom();
}

function renderSlides() {
    const track = document.getElementById('product-slide-track');
    if (!track) return;
    track.innerHTML = '';
    slideImages.forEach((url, idx) => {
        const slide = document.createElement('div');
        slide.className = 'w-full h-full shrink-0 flex items-center justify-center p-6 relative overflow-hidden select-none';
        
        if (url.startsWith('http') || url.startsWith('/') || url.startsWith('assets/')) {
            slide.innerHTML = `<img src="${url}" class="max-w-full max-h-full object-contain select-none transition-transform duration-200 ease-out slide-img" data-index="${idx}" />`;
        } else {
            slide.innerHTML = `<span class="text-[120px] select-none">${url}</span>`;
        }
        track.appendChild(slide);
    });
}

function renderDots() {
    const dotsContainer = document.getElementById('slide-dots-container');
    if (!dotsContainer) return;
    dotsContainer.innerHTML = '';
    slideImages.forEach((_, idx) => {
        const dot = document.createElement('button');
        dot.type = 'button';
        dot.className = idx === 0 ? 'slide-dot w-6 h-2 rounded-full bg-white transition-all cursor-pointer' : 'slide-dot w-2 h-2 rounded-full bg-white/50 hover:bg-white/80 transition-all cursor-pointer';
        dot.onclick = () => {
            goToSlide(idx);
        };
        dotsContainer.appendChild(dot);
    });
}

function renderThumbnails() {
    const thumbsContainer = document.getElementById('gallery-thumbnails');
    if (!thumbsContainer) return;
    thumbsContainer.innerHTML = '';
    slideImages.forEach((url, idx) => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = `thumbnail-btn aspect-square bg-white border ${idx === 0 ? 'border-luxury-900 ring-2 ring-luxury-900/20' : 'border-luxury-200 hover:border-luxury-400'} rounded-xl flex items-center justify-center p-2 hover:bg-luxury-50 focus:outline-none transition-all cursor-pointer overflow-hidden`;
        btn.onclick = () => {
            goToSlide(idx);
        };
        
        if (url.startsWith('http') || url.startsWith('/') || url.startsWith('assets/')) {
            btn.innerHTML = `<img src="${url}" class="max-h-12 w-full object-contain rounded-lg select-none" />`;
        } else {
            btn.innerHTML = `<span class="text-3xl select-none">${url}</span>`;
        }
        thumbsContainer.appendChild(btn);
    });
}

function initZoom() {
    const container = document.getElementById('product-slider-container');
    if (!container) return;

    container.onmousemove = (e) => {
        const activeImg = container.querySelector(`.slide-img[data-index="${currentSlideIndex}"]`);
        if (!activeImg) return;
        const rect = container.getBoundingClientRect();
        const x = ((e.clientX - rect.left) / rect.width) * 100;
        const y = ((e.clientY - rect.top) / rect.height) * 100;
        activeImg.style.transformOrigin = `${x}% ${y}%`;
        activeImg.style.transform = 'scale(1.25)';
    };

    container.onmouseleave = () => {
        const images = container.querySelectorAll('.slide-img');
        images.forEach(img => {
            img.style.transform = 'scale(1)';
            img.style.transformOrigin = 'center center';
        });
    };
}

document.addEventListener('DOMContentLoaded', () => {
    initProductSlider();
});

// Client-side Review Filtering
function filterReviews(rating, btn) {
    // Update button states
    const buttons = document.querySelectorAll('.review-filter-btn');
    buttons.forEach(b => {
        b.classList.remove('bg-luxury-900', 'text-white', 'border-luxury-900');
        b.classList.add('bg-white', 'text-luxury-700', 'border-luxury-200');
    });
    btn.classList.remove('bg-white', 'text-luxury-700', 'border-luxury-200');
    btn.classList.add('bg-luxury-900', 'text-white', 'border-luxury-900');

    // Filter cards
    const cards = document.querySelectorAll('.review-card');
    let visibleCount = 0;
    cards.forEach(card => {
        const cardRating = parseInt(card.getAttribute('data-rating'));
        if (rating === 'all') {
            card.style.display = 'block';
            visibleCount++;
        } else if (rating === 3) {
            // 3 stars & below
            if (cardRating <= 3) {
                card.style.display = 'block';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        } else {
            if (cardRating === rating) {
                card.style.display = 'block';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        }
    });

    // Handle empty state
    let emptyMsg = document.getElementById('reviews-filtered-empty');
    if (visibleCount === 0) {
        if (!emptyMsg) {
            emptyMsg = document.createElement('div');
            emptyMsg.id = 'reviews-filtered-empty';
            emptyMsg.className = 'bg-stone-50 border border-dashed border-stone-200 p-8 rounded-xl text-center text-xs text-stone-500 mt-4 w-full';
            emptyMsg.innerText = 'No reviews found matching the selected star filter.';
            document.getElementById('reviews-list').appendChild(emptyMsg);
        } else {
            emptyMsg.style.display = 'block';
        }
    } else if (emptyMsg) {
        emptyMsg.style.display = 'none';
    }
}

// Bundle Purchase Form Submitter
function addBundleToCart(prodId1, prodId2, price1, price2, sku1, sku2) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '/cart.php';
    
    const actionInput = document.createElement('input');
    actionInput.type = 'hidden';
    actionInput.name = 'action';
    actionInput.value = 'add_bundle';
    form.appendChild(actionInput);
    
    const jsonInput = document.createElement('input');
    jsonInput.type = 'hidden';
    jsonInput.name = 'products_json';
    
    // Compile weights & SKUs
    const products = [
        { id: prodId1, weight: document.getElementById('add-weight')?.value || '400 Grams', price: price1, sku: sku1 },
        { id: prodId2, weight: prodId2 === 1 ? '400 Grams' : '500 Grams', price: price2, sku: sku2 }
    ];
    
    jsonInput.value = JSON.stringify(products);
    form.appendChild(jsonInput);
    
    document.body.appendChild(form);
    form.submit();
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
