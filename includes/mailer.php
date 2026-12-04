<?php
/**
 * Krira - Order Notification Mailer Service
 * Dispatches detailed COD order emails to singhchandini843@gmail.com via Web3Forms.
 */

require_once __DIR__ . '/http.php';

class OrderMailer {
    private array $config;
    private string $adminEmail;
    private string $fromName;
    private string $fromEmail;

    public function __construct() {
        $this->config = file_exists(__DIR__ . '/../config/mail.php')
            ? (require __DIR__ . '/../config/mail.php')
            : [];

        $this->adminEmail = $this->config['admin_email'] ?? 'singhchandini843@gmail.com';
        $this->fromName   = $this->config['from_name'] ?? 'Krira Couture Orders';
        $this->fromEmail  = $this->config['from_email'] ?? 'orders@krira.com';
    }

    /**
     * Send order notification email to store owner.
     */
    public function sendOrderNotification(array $order): array {
        $orderId       = $order['order_id'] ?? 'N/A';
        $customer      = $order['customer_info'] ?? [];
        $customerName  = $customer['full_name'] ?? 'Valued Customer';
        $customerPhone = $customer['phone'] ?? 'N/A';
        $customerEmail = !empty($customer['email']) ? $customer['email'] : 'Not provided';
        $totalAmount   = number_format($order['financials']['total_amount'] ?? 0);

        $subject  = "Krira New Order: #{$orderId} - {$customerName} (₹{$totalAmount}) [COD]";
        $textBody = $this->buildPlainTextTemplate($order);

        $sent           = false;
        $deliveryMethod = 'local_log';
        $error          = null;

        // 1. Primary: Web3Forms API delivery to singhchandini843@gmail.com
        if (!empty($this->config['web3forms_access_key'])) {
            $web3Result = $this->sendViaWeb3Forms($order, $subject);
            if ($web3Result['success']) {
                $sent = true;
                $deliveryMethod = 'web3forms_direct';
            } else {
                $error = $web3Result['error'];
            }
        }

        // 2. Fallback: Native PHP mail() for traditional SMTP/sendmail servers
        if (!$sent && function_exists('mail')) {
            $htmlBody = $this->buildHtmlTemplate($order);
            $headers = [
                'MIME-Version: 1.0',
                'Content-type: text/html; charset=UTF-8',
                "From: {$this->fromName} <{$this->fromEmail}>",
                'X-Mailer: PHP/' . phpversion(),
            ];
            if (!empty($customer['email'])) {
                $headers[] = "Reply-To: {$customerName} <{$customer['email']}>";
            }

            if (@mail($this->adminEmail, $subject, $htmlBody, implode("\r\n", $headers))) {
                $sent = true;
                $deliveryMethod = 'php_mail';
            } else {
                $error = $error ?? 'PHP native mail() unconfigured on server';
            }
        }

        // Always record dispatch attempt in data/mail_logs.json
        $this->logEmailDispatch([
            'timestamp'       => date('c'),
            'order_id'        => $orderId,
            'recipients'      => [$this->adminEmail],
            'subject'         => $subject,
            'customer_name'   => $customerName,
            'customer_phone'  => $customerPhone,
            'customer_email'  => $customerEmail,
            'total_amount'    => $totalAmount,
            'sent'            => $sent,
            'delivery_method' => $deliveryMethod,
            'error'           => $error,
            'plain_summary'   => $textBody,
        ]);

        return [
            'success'    => $sent,
            'method'     => $deliveryMethod,
            'recipients' => [$this->adminEmail],
            'message'    => $sent
                ? "Order details successfully mailed to {$this->adminEmail} via {$deliveryMethod}."
                : 'Order email notification recorded in local mail logs (data/mail_logs.json).',
        ];
    }

    /**
     * Dispatch formatted order fields via Web3Forms REST API.
     */
    private function sendViaWeb3Forms(array $order, string $subject): array {
        $endpoint = 'https://api.web3forms.com/submit';
        $customer = $order['customer_info'] ?? [];
        $financials = $order['financials'] ?? [];
        $items = $order['items'] ?? [];

        $itemsSummary = [];
        foreach ($items as $item) {
            $name = $item['name'] ?? 'Product';
            $size = $item['size'] ?? 'M';
            $qty  = $item['quantity'] ?? 1;
            $sub  = number_format($item['subtotal'] ?? 0);
            $itemsSummary[] = "• {$name} (Size: {$size}) x {$qty} - ₹{$sub}";
        }

        $addressFormatted = ($customer['address'] ?? '')
            . ', ' . ($customer['city'] ?? '')
            . ', ' . ($customer['state'] ?? '')
            . ' - ' . ($customer['pincode'] ?? '');

        $payload = json_encode([
            'access_key'                  => $this->config['web3forms_access_key'],
            'subject'                     => $subject,
            'from_name'                   => $this->fromName,
            'Order ID'                    => $order['order_id'] ?? 'N/A',
            'Order Date'                  => date('d M Y, h:i A'),
            'Payment Mode'                => 'Cash on Delivery (COD)',
            'Customer Name'               => $customer['full_name'] ?? 'N/A',
            'Mobile Phone'                => '+91 ' . ($customer['phone'] ?? 'N/A'),
            'Customer Email'              => !empty($customer['email']) ? $customer['email'] : 'Not provided',
            'Delivery Address'            => $addressFormatted,
            'Customer Notes'              => !empty($customer['notes']) ? $customer['notes'] : 'None',
            'Items Ordered'               => implode("\n", $itemsSummary),
            'Subtotal'                    => '₹' . number_format($financials['subtotal'] ?? 0),
            'Coupon Discount'             => !empty($financials['discount']) ? ('-₹' . number_format($financials['discount'])) : 'None',
            'Delivery Fee'                => ($financials['shipping'] ?? 0) > 0 ? '₹' . number_format($financials['shipping']) : 'FREE',
            'Total Cash to Collect (COD)' => '₹' . number_format($financials['total_amount'] ?? 0),
        ], JSON_INVALID_UTF8_SUBSTITUTE) ?: '{}';

        $host = !empty($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
        $origin = getenv('WEB3FORMS_ORIGIN') ?: (($isHttps ? 'https://' : 'http://') . $host);

        $result = kriraHttpRequest($endpoint, 'POST', $payload, $this->buildWeb3FormsHeaders($origin), 6);

        // Retry with localhost origin if Web3Forms enforces the registered localhost origin
        if (($result['status'] !== 200 || empty($result['data']['success'])) && $origin !== 'http://localhost') {
            $result = kriraHttpRequest($endpoint, 'POST', $payload, $this->buildWeb3FormsHeaders('http://localhost'), 6);
        }

        if ($result['status'] === 200 && !empty($result['data']['success'])) {
            return ['success' => true, 'response' => $result['data']];
        }

        $errMsg = $result['data']['message'] ?? ($result['error'] ?? 'Unknown Web3Forms error');
        return [
            'success' => false,
            'error'   => "Web3Forms HTTP {$result['status']}: {$errMsg}",
        ];
    }

    private function buildWeb3FormsHeaders(string $origin): array {
        return [
            'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
            'Origin: ' . $origin,
            'Referer: ' . rtrim($origin, '/') . '/',
        ];
    }

    /**
     * Build luxury-beige HTML email body when native PHP mail() fallback is used.
     */
    private function buildHtmlTemplate(array $order): string {
        $orderId    = htmlspecialchars($order['order_id'] ?? '');
        $date       = date('d M Y, h:i A');
        $cust       = $order['customer_info'] ?? [];
        $financials = $order['financials'] ?? [];
        $items      = $order['items'] ?? [];

        $itemsRows = '';
        foreach ($items as $item) {
            $name      = htmlspecialchars($item['name'] ?? 'Product');
            $size      = htmlspecialchars($item['size'] ?? 'M');
            $qty       = (int) ($item['quantity'] ?? 1);
            $unitPrice = number_format($item['unit_price'] ?? 0);
            $subtotal  = number_format($item['subtotal'] ?? 0);

            $itemsRows .= "
            <tr>
                <td style='padding:12px; border-bottom:1px solid #E9DFCF;'>
                    <strong style='color:#261C12;'>{$name}</strong><br>
                    <span style='font-size:12px; color:#725A3E;'>Size: {$size}</span>
                </td>
                <td style='padding:12px; border-bottom:1px solid #E9DFCF; text-align:center;'>{$qty}</td>
                <td style='padding:12px; border-bottom:1px solid #E9DFCF; text-align:right;'>₹{$unitPrice}</td>
                <td style='padding:12px; border-bottom:1px solid #E9DFCF; text-align:right; font-weight:bold; color:#56422D;'>₹{$subtotal}</td>
            </tr>";
        }

        $notesHtml = !empty($cust['notes'])
            ? "<div style='margin-top:12px; padding:10px; background:#F4EFE6; border-left:4px solid #8F7453; font-size:12px; color:#3D2E1E;'><strong>Customer Notes:</strong> " . htmlspecialchars($cust['notes']) . "</div>"
            : '';

        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='utf-8'>
            <title>New COD Order #{$orderId}</title>
        </head>
        <body style='font-family:-apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, Helvetica, Arial, sans-serif; background-color:#FAF8F5; margin:0; padding:20px; color:#261C12;'>
            <table width='100%' cellpadding='0' cellspacing='0' style='max-width:650px; margin:0 auto; background:#ffffff; border-radius:12px; overflow:hidden; border:1px solid #E9DFCF; box-shadow:0 4px 12px rgba(61,46,30,0.06);'>
                <tr>
                    <td style='background:linear-gradient(135deg, #3D2E1E 0%, #261C12 100%); padding:25px 30px; text-align:center; color:#FAF8F5;'>
                        <h1 style='margin:0; font-family:serif; font-size:26px; letter-spacing:2px; color:#D9C8B0;'>KRIRA</h1>
                        <p style='margin:4px 0 0; font-size:11px; text-transform:uppercase; letter-spacing:2px; color:#F4EFE6;'>New Cash on Delivery Order Received</p>
                    </td>
                </tr>
                <tr>
                    <td style='padding:30px;'>
                        <div style='background:#F4EFE6; border:1px solid #E9DFCF; border-radius:8px; padding:15px; margin-bottom:24px; text-align:center;'>
                            <div style='font-size:11px; color:#725A3E; text-transform:uppercase; font-weight:bold;'>Order Reference ID</div>
                            <div style='font-size:20px; font-weight:bold; color:#3D2E1E; margin:4px 0;'>{$orderId}</div>
                            <div style='font-size:12px; color:#56422D;'>Placed on {$date} | <strong>Payment: Cash on Delivery</strong></div>
                        </div>

                        <h2 style='font-size:16px; border-bottom:2px solid #D9C8B0; padding-bottom:6px; margin:0 0 14px 0; color:#3D2E1E;'>Customer Delivery Details</h2>
                        <table width='100%' cellpadding='6' cellspacing='0' style='font-size:13px; margin-bottom:24px;'>
                            <tr>
                                <td width='35%' style='color:#725A3E; font-weight:bold;'>Full Name:</td>
                                <td style='font-weight:bold; font-size:14px; color:#261C12;'>" . htmlspecialchars($cust['full_name'] ?? '') . "</td>
                            </tr>
                            <tr>
                                <td style='color:#725A3E; font-weight:bold;'>Mobile Number:</td>
                                <td><a href='tel:" . htmlspecialchars($cust['phone'] ?? '') . "' style='color:#56422D; font-weight:bold; text-decoration:none;'>+91 " . htmlspecialchars($cust['phone'] ?? '') . "</a></td>
                            </tr>
                            <tr>
                                <td style='color:#725A3E; font-weight:bold;'>Email Address:</td>
                                <td>" . (!empty($cust['email']) ? "<a href='mailto:" . htmlspecialchars($cust['email']) . "' style='color:#56422D; text-decoration:none;'>" . htmlspecialchars($cust['email']) . "</a>" : "<span style='color:#8F7453;'>Not provided</span>") . "</td>
                            </tr>
                            <tr>
                                <td style='color:#725A3E; font-weight:bold; vertical-align:top;'>Delivery Address:</td>
                                <td style='line-height:1.5; color:#261C12;'>" . nl2br(htmlspecialchars($cust['address'] ?? '')) . "<br>" . htmlspecialchars($cust['city'] ?? '') . ", " . htmlspecialchars($cust['state'] ?? '') . " - <strong>" . htmlspecialchars($cust['pincode'] ?? '') . "</strong></td>
                            </tr>
                        </table>
                        {$notesHtml}

                        <h2 style='font-size:16px; border-bottom:2px solid #D9C8B0; padding-bottom:6px; margin:28px 0 14px 0; color:#3D2E1E;'>Items Ordered</h2>
                        <table width='100%' cellpadding='0' cellspacing='0' style='border-collapse:collapse; font-size:13px; margin-bottom:20px;'>
                            <thead>
                                <tr style='background:#F4EFE6; color:#3D2E1E; font-weight:bold;'>
                                    <th style='padding:10px 12px; text-align:left;'>Item</th>
                                    <th style='padding:10px 12px; text-align:center;'>Qty</th>
                                    <th style='padding:10px 12px; text-align:right;'>Price</th>
                                    <th style='padding:10px 12px; text-align:right;'>Total</th>
                                </tr>
                            </thead>
                            <tbody>{$itemsRows}</tbody>
                        </table>

                        <table width='100%' cellpadding='4' cellspacing='0' style='font-size:13px; margin-bottom:20px;'>
                            <tr>
                                <td style='text-align:right; color:#725A3E;'>Subtotal:</td>
                                <td width='120' style='text-align:right; font-weight:bold;'>₹" . number_format($financials['subtotal'] ?? 0) . "</td>
                            </tr>" .
                            (!empty($financials['discount']) ? "
                            <tr>
                                <td style='text-align:right; color:#15803d;'>Coupon Discount:</td>
                                <td style='text-align:right; color:#15803d; font-weight:bold;'>-₹" . number_format($financials['discount']) . "</td>
                            </tr>" : '') . "
                            <tr>
                                <td style='text-align:right; color:#725A3E;'>Delivery:</td>
                                <td style='text-align:right; font-weight:bold; color:#15803d;'>FREE</td>
                            </tr>
                            <tr style='font-size:16px;'>
                                <td style='text-align:right; font-weight:bold; color:#3D2E1E; padding-top:8px; border-top:2px solid #E9DFCF;'>Amount to Collect (COD):</td>
                                <td style='text-align:right; font-weight:bold; color:#3D2E1E; font-size:18px; padding-top:8px; border-top:2px solid #E9DFCF;'>₹" . number_format($financials['total_amount'] ?? 0) . "</td>
                            </tr>
                        </table>

                        <div style='background:#F4EFE6; border:1px solid #D9C8B0; border-radius:8px; padding:15px; font-size:12px; color:#3D2E1E; line-height:1.5;'>
                            <strong>Next Step:</strong> Call customer at <strong>+91 " . htmlspecialchars($cust['phone'] ?? '') . "</strong> to verify address and schedule courier pickup.
                        </div>
                    </td>
                </tr>
                <tr>
                    <td style='background:#261C12; color:#D9C8B0; padding:18px 30px; text-align:center; font-size:11px;'>
                        Krira Couture • Bridal Lehengas &amp; Designer Gowns
                    </td>
                </tr>
            </table>
        </body>
        </html>";
    }

    private function buildPlainTextTemplate(array $order): string {
        $orderId = $order['order_id'] ?? 'N/A';
        $cust    = $order['customer_info'] ?? [];
        $total   = number_format($order['financials']['total_amount'] ?? 0);

        return "KRIRA NEW ORDER: #{$orderId}\n"
            . 'Customer: ' . ($cust['full_name'] ?? '') . "\n"
            . 'Phone: +91 ' . ($cust['phone'] ?? '') . "\n"
            . 'Email: ' . ($cust['email'] ?? 'N/A') . "\n"
            . 'Address: ' . ($cust['address'] ?? '') . ', ' . ($cust['city'] ?? '') . ', ' . ($cust['state'] ?? '') . ' - ' . ($cust['pincode'] ?? '') . "\n"
            . "Payment: Cash on Delivery\n"
            . "Total Amount to Collect: ₹{$total}\n";
    }

    private function logEmailDispatch(array $logEntry): void {
        $file = $this->config['log_file'] ?? (__DIR__ . '/../data/mail_logs.json');
        $dir  = dirname($file);
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }

        $logs = [];
        if (file_exists($file)) {
            $logs = json_decode((string) file_get_contents($file), true) ?: [];
        }

        $logs[] = $logEntry;
        @file_put_contents($file, json_encode($logs, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
    }
}
