<?php
/**
 * Krira - Product Details Page
 */

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/products_data.php';

$productId = (int) ($_GET['id'] ?? 1);
$product   = getProductById($productId);

if (!$product) {
    header('Location: index.php');
    exit;
}

$pageTitle = $product['name'] . ' | ' . APP_NAME;
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';

$catalog = getProductsCatalog();
$relatedProducts = array_filter($catalog, function ($p) use ($product) {
    return $p['id'] !== $product['id'] && $p['category'] === $product['category'];
});
if (count($relatedProducts) < 4) {
    foreach ($catalog as $candidate) {
        if ($candidate['id'] !== $product['id'] && !isset($relatedProducts[$candidate['id']])) {
            $relatedProducts[$candidate['id']] = $candidate;
        }
        if (count($relatedProducts) >= 4) break;
    }
}
?>

<!-- Breadcrumbs -->
<div class="bg-beige-100/80 border-b border-beige-200 py-3">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center space-x-2 text-xs text-beige-600 min-w-0">
            <a href="index.php" class="hover:text-beige-950 transition-colors shrink-0">Home</a>
            <span>/</span>
            <a href="index.php?category=<?= urlencode($product['category']) ?>" class="hover:text-beige-950 transition-colors truncate">
                <?= htmlspecialchars($product['category']) ?>
            </a>
            <span>/</span>
            <span class="text-beige-950 font-semibold truncate">
                <?= htmlspecialchars($product['name']) ?>
            </span>
        </nav>
    </div>
</div>

<!-- Main Product Details Section -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-14">

        <!-- Left: Image Gallery -->
        <div class="lg:col-span-5 min-w-0 space-y-4">
            <div class="relative bg-white rounded-2xl overflow-hidden border border-beige-200 shadow-md aspect-[3/4]">
                <?php if (!empty($product['badge'])): ?>
                    <span class="absolute top-4 left-4 z-10 px-3 py-1 rounded-md text-xs font-bold uppercase tracking-wider bg-beige-900 text-beige-50 shadow">
                        <?= htmlspecialchars($product['badge']) ?>
                    </span>
                <?php endif; ?>

                <img
                    id="main-product-img"
                    src="<?= htmlspecialchars($product['image']) ?>"
                    alt="<?= htmlspecialchars($product['name']) ?>"
                    class="w-full h-full object-cover object-top transition-transform duration-500"
                >
            </div>

            <?php if (!empty($product['gallery'])): ?>
                <div class="flex items-center space-x-3 overflow-x-auto pb-2 scrollbar-none">
                    <?php foreach ($product['gallery'] as $index => $thumb): ?>
                        <button
                            type="button"
                            class="gallery-thumb flex-shrink-0 w-20 h-24 rounded-xl overflow-hidden border-2 transition-all <?= $index === 0 ? 'ring-2 ring-beige-800 border-transparent' : 'border-beige-300 opacity-70 hover:opacity-100' ?>"
                            data-full-src="<?= htmlspecialchars($thumb) ?>"
                        >
                            <img src="<?= htmlspecialchars($thumb) ?>" alt="Angle view" class="w-full h-full object-cover object-top">
                        </button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Right: Purchasing Controls & Specifications -->
        <div class="lg:col-span-7 min-w-0 flex flex-col justify-between space-y-6">
            <div>
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="text-xs font-bold uppercase tracking-widest text-beige-600">
                        <?= htmlspecialchars($product['category']) ?>
                    </span>
                    <span class="text-xs font-medium text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full flex items-center">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span>
                        Cash on Delivery Available
                    </span>
                </div>

                <h1 class="font-serif text-2xl sm:text-3xl font-bold text-beige-950 mt-2 mb-3">
                    <?= htmlspecialchars($product['name']) ?>
                </h1>

                <div class="flex flex-wrap items-center gap-3 mb-6">
                    <div class="flex items-center bg-beige-100 text-beige-900 px-2.5 py-1 rounded-md text-xs font-bold border border-beige-200">
                        <span><?= $product['rating'] ?></span>
                        <i class="fa-solid fa-star text-amber-500 text-[10px] ml-1"></i>
                    </div>
                    <span class="text-xs text-beige-600">Based on <?= $product['reviews_count'] ?> verified clients</span>
                    <span class="text-beige-300">•</span>
                    <span class="text-xs text-emerald-700 font-semibold">SKU: KRI-<?= str_pad((string) $product['id'], 4, '0', STR_PAD_LEFT) ?></span>
                </div>

                <!-- Price Box -->
                <div class="bg-beige-100 p-4 rounded-xl border border-beige-200 mb-6">
                    <div class="flex flex-wrap items-baseline gap-3">
                        <span class="font-serif text-3xl font-extrabold text-beige-950">
                            ₹<?= number_format($product['price']) ?>
                        </span>
                        <span class="text-sm text-beige-500 line-through">
                            ₹<?= number_format($product['original_price']) ?>
                        </span>
                        <span class="text-xs font-bold text-emerald-700 bg-emerald-100/80 px-2 py-0.5 rounded">
                            <?= $product['discount'] ?>% OFF (Couture Special)
                        </span>
                    </div>
                    <p class="text-[11px] text-beige-700 mt-1">Inclusive of all taxes. Free Cash on Delivery shipping across India.</p>
                </div>

                <p class="text-sm text-beige-800 leading-relaxed mb-6">
                    <?= htmlspecialchars($product['description']) ?>
                </p>

                <!-- Order Form -->
                <form action="actions/cart-actions.php" method="POST" id="main-product-form" class="ajax-add-to-cart space-y-6">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <input type="hidden" name="size" id="selected-size-input" value="<?= in_array('M', $product['sizes'], true) ? 'M' : ($product['sizes'][0] ?? 'M') ?>">

                    <!-- Size Selector -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="text-xs font-bold text-beige-900 uppercase tracking-wider">
                                Select Size:
                            </label>
                            <button type="button" onclick="document.getElementById('size-guide-modal').classList.remove('hidden')" class="text-xs text-beige-700 font-semibold hover:underline flex items-center">
                                <i class="fa-solid fa-ruler-horizontal mr-1 text-[11px]"></i> Size Chart Guide
                            </button>
                        </div>
                        <div class="flex flex-wrap gap-2.5">
                            <?php $defaultSize = in_array('M', $product['sizes'], true) ? 'M' : ($product['sizes'][0] ?? 'M'); ?>
                            <?php foreach ($product['sizes'] as $size): ?>
                                <button
                                    type="button"
                                    data-size="<?= htmlspecialchars($size) ?>"
                                    class="size-select-btn px-4 py-2.5 rounded-xl border text-xs font-bold transition-all <?= $size === $defaultSize ? 'bg-beige-900 text-beige-50 border-beige-900' : 'bg-white text-beige-900 border-beige-300 hover:border-beige-800' ?>"
                                >
                                    <?= htmlspecialchars($size) ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Quantity Stepper -->
                    <div>
                        <label class="text-xs font-bold text-beige-900 uppercase tracking-wider block mb-2">
                            Quantity:
                        </label>
                        <div class="inline-flex items-center border border-beige-300 rounded-xl bg-white p-1">
                            <button type="button" class="w-8 h-8 rounded-lg text-beige-800 hover:bg-beige-100 font-bold" onclick="let q = document.getElementById('qty-input'); if(q.value > 1) q.value--;">-</button>
                            <input type="number" name="quantity" id="qty-input" value="1" min="1" max="10" class="w-12 text-center text-sm font-bold border-none focus:outline-none text-beige-950" readonly>
                            <button type="button" class="w-8 h-8 rounded-lg text-beige-800 hover:bg-beige-100 font-bold" onclick="let q = document.getElementById('qty-input'); if(q.value < 10) q.value++;">+</button>
                        </div>
                    </div>

                    <!-- Dual CTAs -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                        <button
                            type="submit"
                            class="w-full py-4 px-6 rounded-xl border-2 border-beige-800 text-beige-900 hover:bg-beige-100 font-bold text-sm tracking-wide transition-all shadow-sm flex items-center justify-center space-x-2"
                        >
                            <i class="fa-solid fa-bag-shopping"></i>
                            <span>Add to Bag</span>
                        </button>

                        <button
                            type="button"
                            class="w-full py-4 px-6 rounded-xl bg-espresso-gradient hover:opacity-95 text-beige-50 font-bold text-sm tracking-wide shadow-lg transition-all flex items-center justify-center space-x-2"
                            onclick="submitBuyNow()"
                        >
                            <i class="fa-solid fa-bolt text-beige-300"></i>
                            <span>Buy Now (Cash on Delivery)</span>
                        </button>
                    </div>
                </form>

                <!-- Garment Details -->
                <div class="mt-8 border-t border-beige-200 pt-6 space-y-4">
                    <h3 class="text-xs font-bold text-beige-950 uppercase tracking-wider">Couture Details &amp; Specifications</h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                        <div class="bg-white p-3.5 rounded-xl border border-beige-200">
                            <span class="text-beige-500 block text-[10px] uppercase font-semibold">Fabric</span>
                            <span class="font-bold text-beige-950"><?= htmlspecialchars($product['fabric']) ?></span>
                        </div>
                        <div class="bg-white p-3.5 rounded-xl border border-beige-200">
                            <span class="text-beige-500 block text-[10px] uppercase font-semibold">Embroidery / Craft</span>
                            <span class="font-bold text-beige-950"><?= htmlspecialchars($product['work']) ?></span>
                        </div>
                        <div class="bg-white p-3.5 rounded-xl border border-beige-200">
                            <span class="text-beige-500 block text-[10px] uppercase font-semibold">Color</span>
                            <span class="font-bold text-beige-950 flex items-center mt-0.5">
                                <span class="w-3 h-3 rounded-full mr-2 border border-beige-300 shrink-0" style="background-color: <?= htmlspecialchars($product['color_hex']) ?>;"></span>
                                <?= htmlspecialchars($product['color']) ?>
                            </span>
                        </div>
                        <div class="bg-white p-3.5 rounded-xl border border-beige-200">
                            <span class="text-beige-500 block text-[10px] uppercase font-semibold">Care Instruction</span>
                            <span class="font-bold text-beige-950">Dry Clean Only</span>
                        </div>
                    </div>

                    <?php if (!empty($product['features'])): ?>
                        <div class="bg-white p-4 rounded-xl border border-beige-200 text-xs text-beige-800 space-y-2">
                            <div class="font-bold text-beige-950 mb-1">Set Highlights:</div>
                            <ul class="list-disc pl-4 space-y-1">
                                <?php foreach ($product['features'] as $f): ?>
                                    <li><?= htmlspecialchars($f) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Couture Pieces -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 border-t border-beige-200">
    <div class="flex flex-wrap items-center justify-between gap-2 mb-8">
        <div>
            <span class="text-xs font-bold text-beige-600 uppercase tracking-widest">Curated Matches</span>
            <h2 class="font-serif text-2xl font-bold text-beige-950">More Lehengas &amp; Gowns</h2>
        </div>
        <a href="index.php" class="text-xs font-bold text-beige-800 hover:underline">View All Couture →</a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php foreach (array_slice($relatedProducts, 0, 4) as $rel): ?>
            <div class="product-card bg-white rounded-2xl overflow-hidden border border-beige-200 p-3 flex flex-col justify-between min-w-0">
                <a href="product.php?id=<?= $rel['id'] ?>" class="aspect-[3/4] block rounded-xl overflow-hidden bg-beige-100 mb-3">
                    <img src="<?= htmlspecialchars($rel['image']) ?>" alt="<?= htmlspecialchars($rel['name']) ?>" class="w-full h-full object-cover object-top">
                </a>
                <div class="min-w-0">
                    <span class="text-[10px] font-bold text-beige-600 uppercase block truncate"><?= htmlspecialchars($rel['category']) ?></span>
                    <h4 class="font-serif font-bold text-sm text-beige-950 truncate">
                        <a href="product.php?id=<?= $rel['id'] ?>"><?= htmlspecialchars($rel['name']) ?></a>
                    </h4>
                    <div class="mt-2 flex items-baseline justify-between">
                        <span class="font-bold text-sm text-beige-950">₹<?= number_format($rel['price']) ?></span>
                        <a href="product.php?id=<?= $rel['id'] ?>" class="text-[11px] text-beige-800 underline font-semibold">View</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Size Chart Guide Modal -->
<div id="size-guide-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-beige-200">
        <div class="flex items-center justify-between border-b border-beige-200 pb-4 mb-4">
            <h3 class="font-serif text-lg font-bold text-beige-950">Krira Couture Size Guide (Inches)</h3>
            <button type="button" onclick="document.getElementById('size-guide-modal').classList.add('hidden')" class="text-beige-500 hover:text-beige-950 text-lg">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left border-collapse">
                <thead>
                    <tr class="bg-beige-100 text-beige-950 font-bold border-b border-beige-300">
                        <th class="p-2.5">Size</th>
                        <th class="p-2.5">Bust (in)</th>
                        <th class="p-2.5">Waist (in)</th>
                        <th class="p-2.5">Hip (in)</th>
                        <th class="p-2.5">Lehenga / Gown Length</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-beige-100">
                    <tr><td class="p-2.5 font-bold">XS</td><td class="p-2.5">32-34</td><td class="p-2.5">26-28</td><td class="p-2.5">36-38</td><td class="p-2.5">42 / 58 in</td></tr>
                    <tr class="bg-beige-50/70"><td class="p-2.5 font-bold">S</td><td class="p-2.5">34-36</td><td class="p-2.5">28-30</td><td class="p-2.5">38-40</td><td class="p-2.5">42 / 58 in</td></tr>
                    <tr><td class="p-2.5 font-bold">M</td><td class="p-2.5">36-38</td><td class="p-2.5">30-32</td><td class="p-2.5">40-42</td><td class="p-2.5">43 / 59 in</td></tr>
                    <tr class="bg-beige-50/70"><td class="p-2.5 font-bold">L</td><td class="p-2.5">38-40</td><td class="p-2.5">32-34</td><td class="p-2.5">42-44</td><td class="p-2.5">43 / 60 in</td></tr>
                    <tr><td class="p-2.5 font-bold">XL</td><td class="p-2.5">40-42</td><td class="p-2.5">34-36</td><td class="p-2.5">44-46</td><td class="p-2.5">44 / 60 in</td></tr>
                    <tr class="bg-beige-50/70"><td class="p-2.5 font-bold">XXL</td><td class="p-2.5">42-44</td><td class="p-2.5">36-38</td><td class="p-2.5">46-48</td><td class="p-2.5">44 / 60 in</td></tr>
                </tbody>
            </table>
        </div>
        <p class="text-[11px] text-beige-600 mt-4 leading-relaxed">
            * Every Krira lehenga choli and gown includes generous inner seams (2 inches) for complimentary boutique tailoring.
        </p>
    </div>
</div>

<script>
function submitBuyNow() {
    const form = document.getElementById('main-product-form');
    if (!form) return;

    ['redirect_to_checkout', 'action'].forEach((name) => {
        if (!form.querySelector(`input[name="${name}"]`)) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = name;
            form.appendChild(input);
        }
    });

    form.querySelector('input[name="redirect_to_checkout"]').value = '1';
    form.querySelector('input[name="action"]').value = 'add';
    form.classList.remove('ajax-add-to-cart');
    form.submit();
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
