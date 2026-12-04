<?php
/**
 * Krira - Navigation Bar Include
 */

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/products_data.php';

$currentCategory = $_GET['category'] ?? 'All';
$auth = new AuthService();
$currentUser = $auth->getCurrentUser();
$navCategories = getCategories();
?>

<!-- Announcement Strip -->
<div class="bg-beige-950 text-beige-100 text-[11px] sm:text-xs py-2 px-3 sm:px-4 text-center font-medium tracking-wide flex flex-wrap items-center justify-center gap-x-2 gap-y-1 border-b border-beige-400/25">
    <span class="text-beige-300"><i class="fa-solid fa-sparkles"></i></span>
    <span><strong>COUTURE SEASON SALE:</strong> Use code <strong class="bg-beige-300 text-beige-950 px-2 py-0.5 rounded text-[10px] sm:text-[11px] font-bold">UTSAV20</strong> for 20% OFF | Free Cash on Delivery Across India</span>
</div>

<!-- Main Header -->
<header class="sticky top-0 z-40 bg-beige-50/95 backdrop-blur-md border-b border-beige-200 shadow-sm transition-all duration-300 w-full">
    <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 sm:h-20 gap-2">

            <!-- Mobile Menu Toggle -->
            <button
                id="mobile-menu-btn"
                type="button"
                aria-label="Toggle navigation menu"
                class="md:hidden text-beige-900 hover:text-beige-700 p-2 -ml-1 focus:outline-none shrink-0"
                onclick="document.getElementById('mobile-nav').classList.toggle('hidden')"
            >
                <i class="fa-solid fa-bars text-xl"></i>
            </button>

            <!-- Brand Logo: KRIRA -->
            <a href="index.php" class="flex items-center space-x-2.5 sm:space-x-3 group min-w-0">
                <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-espresso-gradient flex items-center justify-center shadow-md text-beige-300 group-hover:scale-105 transition-transform duration-300 shrink-0">
                    <i class="fa-solid fa-gem text-sm sm:text-lg"></i>
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="font-serif text-xl sm:text-3xl font-bold tracking-tight text-beige-950 group-hover:text-beige-700 transition-colors leading-none">
                        KRIRA
                    </span>
                    <span class="text-[9px] sm:text-[10px] tracking-widest uppercase font-semibold text-beige-600 mt-0.5 truncate">
                        Lehengas &amp; Gowns
                    </span>
                </div>
            </a>

            <!-- Search Bar (Desktop) -->
            <div class="hidden lg:flex items-center flex-1 max-w-md mx-8">
                <form action="index.php" method="GET" class="w-full relative">
                    <input
                        type="text"
                        name="search"
                        value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
                        placeholder="Search bridal lehengas, reception gowns, silk..."
                        class="w-full pl-10 pr-4 py-2 text-sm bg-beige-100/80 border border-beige-300 rounded-full focus:outline-none focus:ring-2 focus:ring-beige-700 focus:bg-white transition-all placeholder:text-beige-500 text-beige-950"
                    >
                    <span class="absolute left-3.5 top-2.5 text-beige-500">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    </span>
                </form>
            </div>

            <!-- Right Action Icons: Auth & Cart -->
            <div class="flex items-center space-x-2 sm:space-x-4 shrink-0">
                <?php if ($currentUser): ?>
                    <div class="relative group">
                        <button type="button" class="flex items-center space-x-2 text-xs font-semibold text-beige-900 bg-beige-100 px-2.5 sm:px-3 py-1.5 rounded-full border border-beige-300 hover:bg-beige-200 transition-colors">
                            <span class="w-6 h-6 rounded-full bg-beige-800 text-beige-100 flex items-center justify-center text-[11px] font-bold shrink-0">
                                <?= strtoupper(substr($currentUser['name'] ?: $currentUser['email'], 0, 1)) ?>
                            </span>
                            <span class="hidden sm:inline max-w-[100px] truncate">
                                <?= htmlspecialchars(explode(' ', $currentUser['name'])[0] ?: 'Account') ?>
                            </span>
                            <i class="fa-solid fa-chevron-down text-[10px] text-beige-500"></i>
                        </button>
                        <div class="absolute right-0 mt-1 w-48 bg-white rounded-2xl shadow-xl border border-beige-200 py-2 hidden group-hover:block z-50">
                            <div class="px-4 py-2 border-b border-beige-100 text-[11px]">
                                <div class="font-bold text-beige-950 truncate"><?= htmlspecialchars($currentUser['name']) ?></div>
                                <div class="text-beige-500 truncate"><?= htmlspecialchars($currentUser['email']) ?></div>
                            </div>
                            <a href="checkout.php" class="block px-4 py-2 text-xs text-beige-900 hover:bg-beige-50">Saved Cart</a>
                            <a href="test-firebase.php" class="block px-4 py-2 text-xs text-beige-900 hover:bg-beige-50">Database Status</a>
                            <div class="border-t border-beige-100 my-1"></div>
                            <a href="logout.php" class="block px-4 py-2 text-xs text-red-700 font-semibold hover:bg-red-50">Log Out</a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="hidden sm:flex items-center space-x-2 text-xs font-semibold">
                        <a href="login.php" class="text-beige-900 hover:text-beige-700 px-3 py-1.5 transition-colors">
                            Sign In
                        </a>
                        <a href="signup.php" class="bg-beige-900 text-beige-50 hover:bg-beige-950 px-3.5 py-1.5 rounded-full shadow-sm transition-colors">
                            Register
                        </a>
                    </div>
                <?php endif; ?>

                <!-- Shopping Bag / Cart -->
                <a href="cart.php" class="relative flex items-center space-x-2 text-beige-900 hover:text-beige-700 transition-colors group p-1.5 sm:p-2">
                    <div class="relative">
                        <i class="fa-solid fa-bag-shopping text-xl sm:text-2xl group-hover:scale-110 transition-transform"></i>
                        <span class="cart-count-badge absolute -top-1.5 -right-2 bg-beige-800 text-beige-50 border-2 border-beige-50 text-[10px] font-bold w-5 h-5 rounded-full flex items-center justify-center <?= $cartCount > 0 ? '' : 'hidden' ?>">
                            <?= $cartCount ?>
                        </span>
                    </div>
                    <span class="hidden md:inline font-semibold text-sm">Bag</span>
                </a>
            </div>
        </div>

        <!-- Desktop Category Menu Bar -->
        <nav class="hidden md:flex items-center justify-center flex-wrap gap-x-7 gap-y-2 py-3 border-t border-beige-200 text-xs font-semibold uppercase tracking-wider text-beige-700">
            <?php foreach ($navCategories as $catKey => $catLabel): ?>
                <?php
                    $isActive = ($catKey === 'All')
                        ? (empty($_GET['category']) || $_GET['category'] === 'All')
                        : ($currentCategory === $catKey);
                    $href = ($catKey === 'All') ? 'index.php' : ('index.php?category=' . urlencode($catKey));
                ?>
                <a
                    href="<?= $href ?>"
                    class="<?= $isActive ? 'text-beige-950 font-bold border-b-2 border-beige-800 pb-1' : 'hover:text-beige-950 transition-colors pb-1' ?>"
                >
                    <?= htmlspecialchars($catLabel) ?>
                </a>
            <?php endforeach; ?>
        </nav>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div id="mobile-nav" class="hidden md:hidden bg-beige-50 border-t border-beige-200 px-4 pt-3 pb-6 space-y-3">
        <form action="index.php" method="GET" class="relative mb-3">
            <input
                type="text"
                name="search"
                value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
                placeholder="Search lehengas &amp; designer gowns..."
                class="w-full pl-10 pr-4 py-2 text-sm bg-white border border-beige-300 rounded-lg text-beige-950 focus:outline-none focus:ring-2 focus:ring-beige-700"
            >
            <span class="absolute left-3 top-2.5 text-beige-500">
                <i class="fa-solid fa-magnifying-glass text-xs"></i>
            </span>
        </form>

        <div class="grid grid-cols-2 gap-2 text-xs font-semibold">
            <?php foreach ($navCategories as $catKey => $catLabel): ?>
                <?php $href = ($catKey === 'All') ? 'index.php' : ('index.php?category=' . urlencode($catKey)); ?>
                <a href="<?= $href ?>" class="px-3 py-2 rounded-lg bg-beige-100 border border-beige-200 text-beige-900 truncate">
                    <?= htmlspecialchars($catLabel) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <div class="pt-3 border-t border-beige-200 flex items-center justify-between text-xs">
            <?php if ($currentUser): ?>
                <div class="flex items-center justify-between w-full">
                    <span class="font-bold text-beige-950 truncate">Hi, <?= htmlspecialchars($currentUser['name'] ?: 'User') ?></span>
                    <div class="flex items-center space-x-3 shrink-0">
                        <a href="test-firebase.php" class="text-beige-700 font-semibold underline">Status</a>
                        <a href="logout.php" class="text-red-700 font-bold underline">Log Out</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="flex items-center space-x-3 w-full">
                    <a href="login.php" class="flex-1 text-center py-2 rounded-lg border border-beige-800 text-beige-900 font-bold">Sign In</a>
                    <a href="signup.php" class="flex-1 text-center py-2 rounded-lg bg-beige-900 text-beige-50 font-bold">Register</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</header>
