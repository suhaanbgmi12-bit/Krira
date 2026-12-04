<?php
/**
 * Krira - Homepage & Luxury Lehengas and Designer Gowns Catalog
 */

require_once __DIR__ . '/config/app.php';
$pageTitle = APP_NAME . ' | ' . APP_TAGLINE;
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
require_once __DIR__ . '/includes/products_data.php';

$allProducts = getProductsCatalog();
$categories  = getCategories();

$selectedCategory = $_GET['category'] ?? 'All';
$searchQuery      = trim($_GET['search'] ?? '');
$sortBy           = $_GET['sort'] ?? 'default';

$filteredProducts = array_filter($allProducts, function ($p) use ($selectedCategory, $searchQuery) {
    $matchesCategory = ($selectedCategory === 'All' || $p['category'] === $selectedCategory);
    if (!$matchesCategory || empty($searchQuery)) {
        return $matchesCategory;
    }

    $q = strtolower($searchQuery);
    return (strpos(strtolower($p['name']), $q) !== false)
        || (strpos(strtolower($p['fabric']), $q) !== false)
        || (strpos(strtolower($p['work']), $q) !== false)
        || (strpos(strtolower($p['description']), $q) !== false)
        || (strpos(strtolower($p['category']), $q) !== false);
});

if ($sortBy === 'price_asc') {
    usort($filteredProducts, fn($a, $b) => $a['price'] <=> $b['price']);
} elseif ($sortBy === 'price_desc') {
    usort($filteredProducts, fn($a, $b) => $b['price'] <=> $a['price']);
} elseif ($sortBy === 'rating') {
    usort($filteredProducts, fn($a, $b) => $b['rating'] <=> $a['rating']);
}
?>

<!-- Luxury Beige Hero Section -->
<section class="relative bg-luxury-hero text-beige-950 overflow-hidden py-10 sm:py-16 md:py-20 border-b border-beige-300/70">
    <!-- Subtle geometric Champagne Grid & soft Ambient Glows (Clipped Safely) -->
    <div class="absolute inset-0 opacity-30 bg-[radial-gradient(#AD9270_1px,transparent_1px)] [background-size:20px_20px] pointer-events-none"></div>
    <div class="absolute -top-24 -right-24 w-80 h-80 bg-beige-300/60 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-24 -left-24 w-80 h-80 bg-beige-400/40 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">

            <div class="lg:col-span-7 min-w-0 space-y-5 sm:space-y-6 text-center lg:text-left">
                <div class="inline-flex flex-wrap items-center justify-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white/80 backdrop-blur-sm border border-beige-300 text-beige-800 text-[11px] tracking-wider uppercase font-semibold shadow-sm">
                    <span>✨ Krira Atelier</span>
                    <span>•</span>
                    <span>Bridal Lehengas &amp; Couture Gowns</span>
                </div>

                <h1 class="font-serif text-3xl sm:text-5xl lg:text-6xl font-bold leading-tight tracking-tight text-beige-950">
                    Elegance Draped in <span class="text-champagne-gradient italic">Timeless Luxury</span> Couture
                </h1>

                <p class="text-beige-800 text-sm sm:text-lg max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                    Discover champagne zardozi bridal lehengas, shimmering reception gowns, pastel sangeet silhouettes, and bespoke designer couture handcrafted for unforgettable celebrations.
                </p>

                <div class="pt-2 flex flex-wrap gap-3 sm:gap-4 justify-center lg:justify-start">
                    <a href="#catalog" class="px-6 sm:px-8 py-3.5 rounded-full bg-espresso-gradient text-beige-50 font-bold text-xs sm:text-sm tracking-wide shadow-lg hover:scale-[1.02] transition-all duration-300 flex items-center space-x-2">
                        <span>Explore Lehengas &amp; Gowns</span>
                        <i class="fa-solid fa-arrow-right text-xs text-beige-300"></i>
                    </a>
                    <a href="index.php?category=<?= urlencode('Bridal Lehengas') ?>" class="px-6 py-3.5 rounded-full bg-white/80 border border-beige-400 text-beige-900 font-semibold text-xs sm:text-sm hover:bg-white transition-all">
                        Bridal Edit
                    </a>
                </div>

                <div class="pt-5 grid grid-cols-3 gap-3 sm:gap-4 border-t border-beige-300/80 max-w-lg mx-auto lg:mx-0 text-center">
                    <div>
                        <div class="font-serif text-xl sm:text-2xl font-bold text-beige-900">12+</div>
                        <div class="text-[10px] sm:text-[11px] text-beige-700 uppercase tracking-wider">Couture Pieces</div>
                    </div>
                    <div>
                        <div class="font-serif text-xl sm:text-2xl font-bold text-beige-900">4.9 ★</div>
                        <div class="text-[10px] sm:text-[11px] text-beige-700 uppercase tracking-wider">Client Rating</div>
                    </div>
                    <div>
                        <div class="font-serif text-xl sm:text-2xl font-bold text-emerald-700">COD</div>
                        <div class="text-[10px] sm:text-[11px] text-beige-700 uppercase tracking-wider">Cash on Delivery</div>
                    </div>
                </div>
            </div>

            <!-- Hero Featured Look Showcase -->
            <div class="lg:col-span-5 min-w-0 relative">
                <div class="relative mx-auto max-w-sm w-full">
                    <div class="relative rounded-2xl overflow-hidden shadow-2xl border-2 border-beige-300 bg-beige-200 group">
                        <img
                            src="assets/images/champagne-bridal-lehenga-1.jpg"
                            alt="Champagne Pearl-Tassel Bridal Lehenga"
                            class="w-full h-[360px] sm:h-[460px] object-cover object-top group-hover:scale-105 transition-transform duration-700"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-beige-950/90 via-beige-950/20 to-transparent"></div>
                        <div class="absolute bottom-5 left-5 right-5 text-beige-50 space-y-1.5">
                            <span class="inline-block px-2.5 py-0.5 rounded bg-beige-300 text-beige-950 text-[10px] font-bold uppercase tracking-wider">
                                Signature Bridal Look
                            </span>
                            <h3 class="font-serif text-lg sm:text-xl font-bold text-white">Champagne Pearl Bridal Lehenga</h3>
                            <p class="text-xs text-beige-200">Raw Silk • Pearl Fringe • Scalloped Dupatta</p>
                            <div class="flex items-center justify-between pt-1.5">
                                <span class="font-serif text-lg font-bold text-beige-200">₹14,999 <span class="line-through text-xs text-beige-400">₹24,999</span></span>
                                <a href="product.php?id=1" class="text-xs font-semibold underline text-beige-200 hover:text-white">View Piece →</a>
                            </div>
                        </div>
                    </div>

                    <!-- Safe Responsive Floating Badge (No Negative Edge Overflow on Phones) -->
                    <div class="mt-4 sm:mt-0 sm:absolute sm:-bottom-5 sm:left-4 bg-white/95 backdrop-blur-sm text-beige-950 px-4 py-3 rounded-xl shadow-lg flex items-center space-x-3 border border-beige-200">
                        <div class="w-9 h-9 rounded-full bg-beige-100 text-beige-800 flex items-center justify-center font-bold shrink-0">
                            <i class="fa-solid fa-truck-fast"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-beige-950">Free Pan-India COD Shipping</div>
                            <div class="text-[11px] text-beige-600">Inspect &amp; Pay at Doorstep</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Category Pills & Filter Bar -->
<section id="catalog" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 sm:pt-12 pb-4 sm:pb-6">
    <div class="flex flex-col md:flex-row md:items-end justify-between border-b border-beige-200 pb-5 sm:pb-6 gap-4">
        <div class="min-w-0">
            <span class="text-xs font-bold text-beige-600 uppercase tracking-widest mb-1 block">Bridal &amp; Evening Wardrobe</span>
            <h2 class="font-serif text-2xl sm:text-3xl font-bold text-beige-950">
                <?= htmlspecialchars($categories[$selectedCategory] ?? 'Lehengas & Designer Gowns') ?>
            </h2>
            <?php if (!empty($searchQuery)): ?>
                <p class="text-sm text-beige-700 mt-1">
                    Showing results for "<strong><?= htmlspecialchars($searchQuery) ?></strong>"
                    <a href="index.php" class="text-beige-900 underline ml-2 text-xs font-semibold">Clear Search</a>
                </p>
            <?php endif; ?>
        </div>

        <!-- Sorting selector -->
        <div class="flex items-center space-x-3 text-sm shrink-0">
            <label for="catalog-sort" class="text-beige-600 text-xs">Sort by:</label>
            <select
                id="catalog-sort"
                class="bg-white border border-beige-300 text-beige-900 text-xs font-medium rounded-lg px-3 py-2 focus:ring-beige-700 focus:border-beige-700"
                onchange="window.location.href = this.value"
            >
                <option value="index.php?category=<?= urlencode($selectedCategory) ?>&search=<?= urlencode($searchQuery) ?>&sort=default" <?= $sortBy === 'default' ? 'selected' : '' ?>>Featured</option>
                <option value="index.php?category=<?= urlencode($selectedCategory) ?>&search=<?= urlencode($searchQuery) ?>&sort=price_asc" <?= $sortBy === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
                <option value="index.php?category=<?= urlencode($selectedCategory) ?>&search=<?= urlencode($searchQuery) ?>&sort=price_desc" <?= $sortBy === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
                <option value="index.php?category=<?= urlencode($selectedCategory) ?>&search=<?= urlencode($searchQuery) ?>&sort=rating" <?= $sortBy === 'rating' ? 'selected' : '' ?>>Top Rated</option>
            </select>
        </div>
    </div>

    <!-- Category Filter Pills -->
    <div class="flex items-center gap-2 overflow-x-auto py-4 scrollbar-none max-w-full">
        <?php foreach ($categories as $catKey => $catLabel): ?>
            <a
                href="index.php?category=<?= urlencode($catKey) ?>"
                class="whitespace-nowrap px-4 py-2 rounded-full text-xs font-semibold tracking-wide transition-all shrink-0 <?= ($selectedCategory === $catKey) ? 'bg-beige-900 text-beige-50 shadow-sm' : 'bg-white text-beige-800 border border-beige-300 hover:border-beige-700 hover:bg-beige-100' ?>"
            >
                <?= htmlspecialchars($catLabel) ?>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<!-- Product Catalog Grid -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <?php if (empty($filteredProducts)): ?>
        <div class="text-center py-16 bg-white rounded-2xl border border-beige-200 p-8">
            <div class="w-16 h-16 mx-auto rounded-full bg-beige-100 text-beige-800 flex items-center justify-center text-2xl mb-4">
                <i class="fa-solid fa-vest-patches"></i>
            </div>
            <h3 class="font-serif text-xl font-bold text-beige-950">No lehengas or gowns found</h3>
            <p class="text-beige-600 text-sm mt-1">We couldn't find any couture pieces matching your search.</p>
            <a href="index.php" class="inline-block mt-4 px-6 py-2.5 rounded-full bg-beige-900 text-beige-50 text-xs font-semibold">View All Couture</a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-7">
            <?php foreach ($filteredProducts as $product): ?>
                <div class="product-card bg-white rounded-2xl overflow-hidden border border-beige-200 flex flex-col justify-between group min-w-0">

                    <!-- Card Top / Image Area -->
                    <div class="relative">
                        <?php if (!empty($product['badge'])): ?>
                            <span class="absolute top-3 left-3 z-10 px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider shadow-sm <?= ($product['badge'] === 'Bestseller' || $product['badge'] === 'Bridal Couture' || $product['badge'] === 'Luxury Royal') ? 'bg-beige-200 text-beige-950 border border-beige-300' : 'bg-beige-900 text-beige-50' ?>">
                                <?= htmlspecialchars($product['badge']) ?>
                            </span>
                        <?php endif; ?>

                        <a href="product.php?id=<?= $product['id'] ?>" class="block img-zoom-container aspect-[3/4] bg-beige-100">
                            <img
                                src="<?= htmlspecialchars($product['image']) ?>"
                                alt="<?= htmlspecialchars($product['name']) ?>"
                                class="w-full h-full object-cover object-top"
                                loading="lazy"
                            >
                        </a>
                    </div>

                    <!-- Card Body -->
                    <div class="p-4 sm:p-5 flex-1 flex flex-col justify-between min-w-0">
                        <div class="min-w-0">
                            <div class="flex items-center justify-between gap-2 text-[11px] text-beige-600 font-medium mb-1.5 min-w-0">
                                <span class="text-beige-700 font-bold uppercase tracking-wider truncate"><?= htmlspecialchars($product['category']) ?></span>
                                <span class="truncate text-right shrink"><?= htmlspecialchars($product['fabric']) ?></span>
                            </div>

                            <h3 class="font-serif font-bold text-base text-beige-950 group-hover:text-beige-700 transition-colors line-clamp-1 mb-2">
                                <a href="product.php?id=<?= $product['id'] ?>">
                                    <?= htmlspecialchars($product['name']) ?>
                                </a>
                            </h3>

                            <div class="flex items-center space-x-1.5 text-xs mb-3">
                                <div class="flex items-center text-amber-500 text-[11px]">
                                    <i class="fa-solid fa-star"></i>
                                    <span class="ml-1 font-bold text-beige-900"><?= $product['rating'] ?></span>
                                </div>
                                <span class="text-beige-500 text-[11px]">(<?= $product['reviews_count'] ?> reviews)</span>
                            </div>
                        </div>

                        <!-- Price & Action Buttons -->
                        <div class="pt-3 border-t border-beige-200">
                            <div class="flex items-baseline justify-between mb-3 gap-2">
                                <div class="min-w-0">
                                    <span class="font-serif text-lg font-bold text-beige-950">
                                        ₹<?= number_format($product['price']) ?>
                                    </span>
                                    <span class="text-xs text-beige-400 line-through ml-1.5">
                                        ₹<?= number_format($product['original_price']) ?>
                                    </span>
                                </div>
                                <span class="text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded shrink-0">
                                    <?= $product['discount'] ?>% OFF
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <form action="actions/cart-actions.php" method="POST" class="ajax-add-to-cart min-w-0">
                                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                    <input type="hidden" name="size" value="M">
                                    <input type="hidden" name="quantity" value="1">
                                    <button
                                        type="submit"
                                        class="w-full py-2 px-2 sm:px-3 rounded-lg bg-beige-800 hover:bg-beige-950 text-beige-50 text-xs font-semibold tracking-wide transition-colors flex items-center justify-center space-x-1 shadow-sm"
                                    >
                                        <i class="fa-solid fa-bag-shopping text-[11px] shrink-0"></i>
                                        <span class="truncate">Add to Bag</span>
                                    </button>
                                </form>

                                <a
                                    href="product.php?id=<?= $product['id'] ?>"
                                    class="py-2 px-2 sm:px-3 rounded-lg border border-beige-300 text-beige-900 hover:bg-beige-100 text-xs font-semibold tracking-wide transition-colors text-center flex items-center justify-center"
                                >
                                    Details
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<!-- Atelier Highlights Section -->
<section class="bg-beige-100 border-t border-b border-beige-200 py-14 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-10 sm:mb-12">
            <span class="text-xs font-bold text-beige-600 uppercase tracking-widest">Tailored With Perfection</span>
            <h2 class="font-serif text-2xl sm:text-3xl font-bold text-beige-950 mt-1">Why Brides &amp; Guests Choose Krira</h2>
            <p class="text-sm text-beige-700 mt-2">Every lehenga and couture gown honours fine handloom artistry, structured tailoring, and effortless drape.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8">
            <div class="bg-white p-6 rounded-2xl border border-beige-200 shadow-sm">
                <div class="w-12 h-12 rounded-xl bg-beige-100 text-beige-700 flex items-center justify-center text-xl mb-4">
                    <i class="fa-solid fa-gem"></i>
                </div>
                <h3 class="font-serif font-bold text-lg text-beige-950 mb-2">Hand-Embroidered Finishes</h3>
                <p class="text-xs text-beige-700 leading-relaxed">
                    Detailed pearl fringes, champagne sequins, crystal beadwork, and traditional zardozi embroidery crafted in boutique workshops.
                </p>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-beige-200 shadow-sm">
                <div class="w-12 h-12 rounded-xl bg-beige-100 text-beige-700 flex items-center justify-center text-xl mb-4">
                    <i class="fa-solid fa-hand-holding-dollar"></i>
                </div>
                <h3 class="font-serif font-bold text-lg text-beige-950 mb-2">Zero-Risk Cash on Delivery</h3>
                <p class="text-xs text-beige-700 leading-relaxed">
                    Reserve your wedding lehenga or reception gown with complete confidence. Pay in cash or UPI upon doorstep arrival.
                </p>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-beige-200 shadow-sm">
                <div class="w-12 h-12 rounded-xl bg-beige-100 text-beige-700 flex items-center justify-center text-xl mb-4">
                    <i class="fa-solid fa-cloud-bolt"></i>
                </div>
                <h3 class="font-serif font-bold text-lg text-beige-950 mb-2">Instant Atelier Dispatch Alerts</h3>
                <p class="text-xs text-beige-700 leading-relaxed">
                    Connected live with Google Cloud Firestore and automated order mailers so your fitting request reaches us in seconds.
                </p>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
