<?php
/**
 * Krira - Common Footer Include
 */
require_once __DIR__ . '/products_data.php';
$footerCategories = getCategories();
?>
<footer class="bg-beige-950 text-beige-100 mt-auto border-t border-beige-400/30 w-full">
    <!-- Value Propositions Banner -->
    <div class="border-b border-beige-200/10 bg-beige-900/50 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                <div class="flex flex-col items-center">
                    <div class="w-12 h-12 rounded-full bg-beige-400/15 text-beige-300 flex items-center justify-center mb-3">
                        <i class="fa-solid fa-truck-fast text-xl"></i>
                    </div>
                    <h4 class="font-semibold text-sm text-beige-50">Free Express Delivery</h4>
                    <p class="text-xs text-beige-300/80 mt-1">Across all pin-codes in India</p>
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-12 h-12 rounded-full bg-beige-400/15 text-beige-300 flex items-center justify-center mb-3">
                        <i class="fa-solid fa-hand-holding-dollar text-xl"></i>
                    </div>
                    <h4 class="font-semibold text-sm text-beige-50">Cash on Delivery</h4>
                    <p class="text-xs text-beige-300/80 mt-1">Pay at doorstep with zero extra fee</p>
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-12 h-12 rounded-full bg-beige-400/15 text-beige-300 flex items-center justify-center mb-3">
                        <i class="fa-solid fa-certificate text-xl"></i>
                    </div>
                    <h4 class="font-semibold text-sm text-beige-50">Artisan Couture Craft</h4>
                    <p class="text-xs text-beige-300/80 mt-1">Pure Raw Silk, Tulle &amp; Velvet</p>
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-12 h-12 rounded-full bg-beige-400/15 text-beige-300 flex items-center justify-center mb-3">
                        <i class="fa-solid fa-arrows-rotate text-xl"></i>
                    </div>
                    <h4 class="font-semibold text-sm text-beige-50">Easy Size Exchange</h4>
                    <p class="text-xs text-beige-300/80 mt-1">Hassle-free 7-day alteration &amp; fit</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Footer Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-14">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 sm:gap-10">
            <!-- Brand Column -->
            <div class="space-y-4 min-w-0">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full bg-beige-300 text-beige-950 flex items-center justify-center font-bold shrink-0">
                        <i class="fa-solid fa-gem"></i>
                    </div>
                    <span class="font-serif text-2xl font-bold tracking-tight text-beige-50">KRIRA</span>
                </div>
                <p class="text-xs text-beige-200/80 leading-relaxed">
                    A dedicated luxury atelier for bridal lehengas, embroidered festive lehengas, and statement evening gowns crafted with timeless finesse.
                </p>
                <div class="flex space-x-3 text-beige-300 pt-2">
                    <a href="#catalog" aria-label="Instagram" class="w-8 h-8 rounded-full bg-white/5 hover:bg-beige-300 hover:text-beige-950 flex items-center justify-center transition-all"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#catalog" aria-label="Facebook" class="w-8 h-8 rounded-full bg-white/5 hover:bg-beige-300 hover:text-beige-950 flex items-center justify-center transition-all"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#catalog" aria-label="Pinterest" class="w-8 h-8 rounded-full bg-white/5 hover:bg-beige-300 hover:text-beige-950 flex items-center justify-center transition-all"><i class="fa-brands fa-pinterest-p"></i></a>
                    <a href="#catalog" aria-label="WhatsApp" class="w-8 h-8 rounded-full bg-white/5 hover:bg-beige-300 hover:text-beige-950 flex items-center justify-center transition-all"><i class="fa-brands fa-whatsapp"></i></a>
                </div>
            </div>

            <!-- Collections -->
            <div class="min-w-0">
                <h4 class="font-serif text-beige-300 font-bold text-sm uppercase tracking-wider mb-4">Lehengas &amp; Gowns</h4>
                <ul class="space-y-2 text-xs text-beige-200/80">
                    <?php foreach ($footerCategories as $catKey => $catLabel): ?>
                        <?php if ($catKey === 'All') continue; ?>
                        <li>
                            <a href="index.php?category=<?= urlencode($catKey) ?>" class="hover:text-beige-300 transition-colors">
                                <?= htmlspecialchars($catLabel) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Customer Service -->
            <div class="min-w-0">
                <h4 class="font-serif text-beige-300 font-bold text-sm uppercase tracking-wider mb-4">Customer Care</h4>
                <ul class="space-y-2 text-xs text-beige-200/80">
                    <li><a href="login.php" class="hover:text-beige-300 transition-colors">My Account / Sign In</a></li>
                    <li><a href="signup.php" class="hover:text-beige-300 transition-colors">Register Account</a></li>
                    <li><a href="cart.php" class="hover:text-beige-300 transition-colors">Shopping Bag</a></li>
                    <li><a href="checkout.php" class="hover:text-beige-300 transition-colors">Cash on Delivery Policy</a></li>
                    <li><a href="test-firebase.php" class="text-beige-300 hover:underline">Database &amp; Email Status</a></li>
                </ul>
            </div>

            <!-- Contact & Studio -->
            <div class="min-w-0">
                <h4 class="font-serif text-beige-300 font-bold text-sm uppercase tracking-wider mb-4">Krira Atelier</h4>
                <div class="space-y-3 text-xs text-beige-200/80 break-words">
                    <p class="flex items-start space-x-2">
                        <i class="fa-solid fa-location-dot text-beige-300 mt-0.5 shrink-0"></i>
                        <span><?= STORE_ADDRESS ?></span>
                    </p>
                    <p class="flex items-center space-x-2">
                        <i class="fa-solid fa-phone text-beige-300 shrink-0"></i>
                        <span><?= STORE_PHONE ?></span>
                    </p>
                    <p class="flex items-center space-x-2">
                        <i class="fa-solid fa-envelope text-beige-300 shrink-0"></i>
                        <span class="break-all"><?= STORE_EMAIL ?></span>
                    </p>
                    <div class="pt-2">
                        <span class="inline-block px-3 py-1 bg-white/10 rounded text-[11px] text-beige-200">
                            Cash on Delivery • Free Shipping
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Bar -->
    <div class="border-t border-white/10 py-5 bg-black/25">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between text-xs text-beige-300/70 gap-3 text-center sm:text-left">
            <p>© <?= date('Y') ?> Krira Couture. All rights reserved.</p>
            <div class="flex items-center space-x-3">
                <span>Payment Mode:</span>
                <span class="bg-white/10 px-2.5 py-0.5 rounded text-[11px] text-emerald-300 font-bold">Cash on Delivery (COD)</span>
            </div>
        </div>
    </div>
</footer>

<!-- Toast Notifications Container -->
<div id="toast-container" class="fixed bottom-4 left-4 right-4 sm:left-auto sm:right-5 sm:bottom-5 sm:max-w-md z-50 flex flex-col space-y-3 pointer-events-none"></div>

<!-- Custom Scripts -->
<script src="assets/js/main.js"></script>
</body>
</html>
