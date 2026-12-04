<?php
/**
 * Krira - Order Success & Confirmation Invoice Page
 */

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/firestore.php';

$orderId   = trim($_GET['order_id'] ?? '');
$firestore = new FirestoreService();
$order     = null;

if (!empty($_SESSION['latest_order']) && ($_SESSION['latest_order']['order_id'] ?? '') === $orderId) {
    $order       = $_SESSION['latest_order'];
    $storageMode = $_SESSION['latest_order_storage'] ?? $firestore->getStorageMode();
    $mailSent    = !empty($_SESSION['latest_order_mail_sent']);
} else {
    $order       = $firestore->getOrder($orderId);
    $storageMode = $firestore->getStorageMode();
    $mailSent    = true;
}

if (!$order) {
    header('Location: index.php');
    exit;
}

$pageTitle = 'Order Confirmed #' . $orderId . ' | ' . APP_NAME;
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">

    <div class="text-center mb-8 no-print">
        <div class="w-20 h-20 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center text-3xl mx-auto mb-4 shadow-lg border-2 border-emerald-300">
            <i class="fa-solid fa-check"></i>
        </div>
        <span class="text-xs font-bold uppercase tracking-widest text-beige-600">Cash on Delivery Order Placed</span>
        <h1 class="font-serif text-3xl sm:text-4xl font-bold text-beige-950 mt-1">
            Thank You for Choosing Krira!
        </h1>
        <p class="text-xs sm:text-sm text-beige-700 mt-2 max-w-lg mx-auto">
            Your lehenga &amp; gown couture order is confirmed. Keep the exact cash or UPI ready when our delivery executive arrives.
        </p>

        <div class="mt-4 flex flex-wrap items-center justify-center gap-3">
            <div class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-beige-100 text-beige-900 border border-beige-300">
                <i class="fa-solid fa-database text-beige-700"></i>
                <span>Storage: <strong><?= $storageMode === 'firestore' ? 'Firestore (krira-a93e7)' : 'Local Fallback JSON' ?></strong></span>
            </div>
            <div class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-xl text-xs font-semibold <?= $mailSent ? 'bg-emerald-50 text-emerald-800 border border-emerald-300' : 'bg-amber-50 text-amber-900 border border-amber-300' ?>">
                <i class="fa-solid fa-envelope <?= $mailSent ? 'text-emerald-600' : 'text-amber-600' ?>"></i>
                <span><?= $mailSent ? 'Notification Sent:' : 'Logged for Dispatch:' ?> <strong><?= htmlspecialchars(ADMIN_ORDER_EMAIL) ?></strong></span>
            </div>
        </div>
    </div>

    <!-- Printable Invoice Receipt -->
    <div id="invoice-print-area" class="bg-white rounded-2xl border border-beige-200 p-5 sm:p-10 shadow-lg space-y-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-beige-200 pb-6 gap-4">
            <div>
                <div class="flex items-center space-x-3 mb-1">
                    <div class="w-8 h-8 rounded-full bg-espresso-gradient text-beige-300 flex items-center justify-center font-bold text-sm">
                        <i class="fa-solid fa-gem"></i>
                    </div>
                    <span class="font-serif text-2xl font-bold text-beige-950">KRIRA</span>
                </div>
                <div class="text-[11px] text-beige-600">
                    <?= STORE_ADDRESS ?><br>
                    Phone: <?= STORE_PHONE ?> | Email: <?= STORE_EMAIL ?>
                </div>
            </div>

            <div class="sm:text-right">
                <span class="text-xs font-bold uppercase tracking-wider text-beige-500 block">Cash on Delivery Invoice</span>
                <span class="font-mono text-sm font-bold text-beige-950 block"><?= htmlspecialchars($order['order_id'] ?? '') ?></span>
                <span class="text-xs text-beige-600 block">Date: <?= date('d M Y, h:i A', strtotime($order['created_at'] ?? 'now') ?: time()) ?></span>
                <span class="inline-block mt-1 px-2.5 py-0.5 rounded text-[10px] font-bold bg-beige-200 text-beige-950 uppercase">
                    Payment: Cash on Delivery (COD)
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 bg-beige-50 p-5 rounded-xl border border-beige-200 text-xs">
            <div>
                <span class="font-bold text-beige-950 uppercase tracking-wider block mb-2 text-[10px]">Delivery Destination</span>
                <div class="text-beige-950 font-bold text-sm mb-1"><?= htmlspecialchars($order['customer_info']['full_name'] ?? '') ?></div>
                <div class="text-beige-700 leading-relaxed">
                    <?= nl2br(htmlspecialchars($order['customer_info']['address'] ?? '')) ?><br>
                    <?= htmlspecialchars($order['customer_info']['city'] ?? '') ?>, <?= htmlspecialchars($order['customer_info']['state'] ?? '') ?> - <strong><?= htmlspecialchars($order['customer_info']['pincode'] ?? '') ?></strong><br>
                    Phone: <strong>+91 <?= htmlspecialchars($order['customer_info']['phone'] ?? '') ?></strong>
                    <?php if (!empty($order['customer_info']['email'])): ?>
                        <br>Email: <?= htmlspecialchars($order['customer_info']['email']) ?>
                    <?php endif; ?>
                </div>
            </div>

            <div>
                <span class="font-bold text-beige-950 uppercase tracking-wider block mb-2 text-[10px]">Payment &amp; Delivery Terms</span>
                <div class="space-y-1.5 text-beige-700">
                    <div>Payment Mode: <strong class="text-beige-950">Cash on Delivery</strong></div>
                    <div>Payable to Courier: <strong class="text-beige-950 text-sm">₹<?= number_format($order['financials']['total_amount']) ?></strong></div>
                    <div>Estimated Delivery: <strong class="text-beige-950"><?= date('d M', strtotime('+3 days')) ?> - <?= date('d M Y', strtotime('+5 days')) ?></strong></div>
                    <?php if (!empty($order['customer_info']['notes'])): ?>
                        <div class="pt-2 text-[11px] text-beige-600">
                            <em>Instructions: "<?= htmlspecialchars($order['customer_info']['notes']) ?>"</em>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left border-collapse">
                <thead>
                    <tr class="bg-beige-100 text-beige-950 font-bold border-b border-beige-300">
                        <th class="p-3">Item Details</th>
                        <th class="p-3">Size</th>
                        <th class="p-3 text-center">Qty</th>
                        <th class="p-3 text-right">Unit Price</th>
                        <th class="p-3 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-beige-200">
                    <?php foreach ($order['items'] as $item): ?>
                        <tr>
                            <td class="p-3">
                                <div class="flex items-center space-x-3">
                                    <?php if (!empty($item['image'])): ?>
                                        <img src="<?= htmlspecialchars($item['image']) ?>" alt="thumbnail" class="w-10 h-12 object-cover rounded border border-beige-200 shrink-0">
                                    <?php endif; ?>
                                    <div>
                                        <div class="font-bold text-beige-950"><?= htmlspecialchars($item['name']) ?></div>
                                        <div class="text-[10px] text-beige-600"><?= htmlspecialchars($item['category'] ?? 'Couture Piece') ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="p-3 font-semibold text-beige-800"><?= htmlspecialchars($item['size']) ?></td>
                            <td class="p-3 text-center font-bold text-beige-950"><?= $item['quantity'] ?></td>
                            <td class="p-3 text-right text-beige-700">₹<?= number_format($item['unit_price']) ?></td>
                            <td class="p-3 text-right font-bold text-beige-950">₹<?= number_format($item['subtotal'] ?? ($item['unit_price'] * $item['quantity'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="flex justify-end pt-4 border-t border-beige-200">
            <div class="w-full sm:w-72 space-y-2 text-xs">
                <div class="flex justify-between text-beige-700">
                    <span>Subtotal:</span>
                    <span class="font-bold text-beige-950">₹<?= number_format($order['financials']['subtotal']) ?></span>
                </div>

                <?php if (!empty($order['financials']['discount']) && $order['financials']['discount'] > 0): ?>
                    <div class="flex justify-between text-emerald-700">
                        <span>Coupon Discount:</span>
                        <span>-₹<?= number_format($order['financials']['discount']) ?></span>
                    </div>
                <?php endif; ?>

                <div class="flex justify-between text-beige-700">
                    <span>Express Delivery:</span>
                    <span class="text-emerald-700 font-bold uppercase">Free</span>
                </div>

                <div class="flex justify-between text-sm font-bold text-beige-950 pt-2 border-t border-beige-200">
                    <span>Amount to Collect (COD):</span>
                    <span class="font-serif text-lg">₹<?= number_format($order['financials']['total_amount']) ?></span>
                </div>
            </div>
        </div>

        <div class="pt-6 border-t border-beige-100 text-[11px] text-beige-500 text-center">
            Electronically generated invoice from Krira Couture. Client Concierge: <?= STORE_PHONE ?>.
        </div>
    </div>

    <div class="mt-8 flex flex-wrap items-center justify-center gap-4 no-print">
        <button
            type="button"
            onclick="window.print()"
            class="px-6 py-3 rounded-xl border border-beige-800 text-beige-900 hover:bg-beige-100 font-bold text-xs flex items-center space-x-2 transition-all shadow-sm"
        >
            <i class="fa-solid fa-print"></i>
            <span>Print Invoice / Download PDF</span>
        </button>

        <a
            href="index.php"
            class="px-8 py-3 rounded-xl bg-espresso-gradient hover:opacity-95 text-beige-50 font-bold text-xs tracking-wide shadow-lg flex items-center space-x-2 transition-all"
        >
            <i class="fa-solid fa-bag-shopping text-beige-300"></i>
            <span>Continue Shopping</span>
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
