<?php
/**
 * Krira - Customer Login Page
 */

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/auth.php';

$auth = new AuthService();
if ($auth->isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$pageTitle = 'Login to Your Account | ' . APP_NAME;
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';

$redirectTo = $_GET['redirect'] ?? 'index.php';
?>

<div class="max-w-md mx-auto px-4 py-12 sm:py-20 w-full">
    <div class="bg-white rounded-3xl border border-beige-200 p-6 sm:p-10 shadow-xl relative overflow-hidden">
        <div class="absolute top-0 left-0 right-0 h-2 bg-gradient-to-r from-beige-400 via-beige-800 to-beige-400"></div>

        <div class="text-center mb-8">
            <div class="w-14 h-14 rounded-full bg-espresso-gradient text-beige-300 flex items-center justify-center text-xl mx-auto mb-3 shadow-md">
                <i class="fa-solid fa-gem"></i>
            </div>
            <h1 class="font-serif text-2xl sm:text-3xl font-bold text-beige-950">Welcome to Krira</h1>
            <p class="text-xs text-beige-600 mt-1">Sign in with your email to access saved orders and express checkout</p>
        </div>

        <?php if (!empty($_SESSION['auth_error'])): ?>
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs flex items-center justify-between gap-2">
                <div class="flex items-center space-x-2">
                    <i class="fa-solid fa-circle-exclamation text-base shrink-0"></i>
                    <span><?= htmlspecialchars($_SESSION['auth_error']) ?></span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-800 shrink-0">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <?php unset($_SESSION['auth_error']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['auth_success'])): ?>
            <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-center justify-between gap-2">
                <div class="flex items-center space-x-2">
                    <i class="fa-solid fa-circle-check text-base shrink-0"></i>
                    <span><?= htmlspecialchars($_SESSION['auth_success']) ?></span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800 shrink-0">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <?php unset($_SESSION['auth_success']); ?>
        <?php endif; ?>

        <form action="actions/auth-actions.php" method="POST" class="space-y-5 text-xs">
            <input type="hidden" name="action" value="login">
            <input type="hidden" name="redirect_to" value="<?= htmlspecialchars($redirectTo) ?>">

            <div>
                <label class="block font-bold text-beige-900 mb-1.5 uppercase tracking-wider text-[11px]">Email Address</label>
                <div class="relative">
                    <span class="absolute left-3.5 top-3 text-beige-400"><i class="fa-regular fa-envelope"></i></span>
                    <input
                        type="email"
                        name="email"
                        required
                        placeholder="you@example.com"
                        class="w-full pl-10 pr-4 py-3 bg-beige-50 border border-beige-300 rounded-xl focus:ring-2 focus:ring-beige-700 focus:bg-white transition-all text-xs text-beige-950"
                    >
                </div>
            </div>

            <div>
                <label class="block font-bold text-beige-900 mb-1.5 uppercase tracking-wider text-[11px]">Password</label>
                <div class="relative">
                    <span class="absolute left-3.5 top-3 text-beige-400"><i class="fa-solid fa-lock"></i></span>
                    <input
                        type="password"
                        name="password"
                        required
                        placeholder="••••••••"
                        class="w-full pl-10 pr-4 py-3 bg-beige-50 border border-beige-300 rounded-xl focus:ring-2 focus:ring-beige-700 focus:bg-white transition-all text-xs text-beige-950"
                    >
                </div>
            </div>

            <button
                type="submit"
                class="w-full py-3.5 px-4 rounded-xl bg-espresso-gradient hover:opacity-95 text-beige-50 font-bold text-sm tracking-wide shadow-lg transition-all flex items-center justify-center space-x-2"
            >
                <span>Log In</span>
                <i class="fa-solid fa-arrow-right text-xs text-beige-300"></i>
            </button>
        </form>

        <div class="mt-8 pt-6 border-t border-beige-200 text-center text-xs text-beige-700 space-y-3">
            <p>
                Don't have an account yet?
                <a href="signup.php<?= !empty($redirectTo) ? '?redirect=' . urlencode($redirectTo) : '' ?>" class="font-bold text-beige-950 underline hover:text-beige-700">
                    Create a Krira account
                </a>
            </p>
            <p>
                <a href="index.php" class="text-beige-500 hover:text-beige-800 text-[11px]">
                    ← Return to Store as Guest
                </a>
            </p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
