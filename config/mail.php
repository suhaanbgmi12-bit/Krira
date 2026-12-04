<?php
/**
 * Krira - Email Automation Configuration (Web3Forms)
 */

$web3formsKey = getenv('WEB3FORMS_ACCESS_KEY')
    ?: ($_ENV['WEB3FORMS_ACCESS_KEY'] ?? '');

if (empty($web3formsKey) && file_exists(__DIR__ . '/web3forms_key.txt')) {
    $web3formsKey = trim((string) file_get_contents(__DIR__ . '/web3forms_key.txt'));
}

return [
    'admin_email'          => 'singhchandini843@gmail.com',
    'from_name'            => 'Krira Couture Orders',
    'from_email'           => 'orders@krira.com',
    'web3forms_access_key' => $web3formsKey,
    'log_file'             => __DIR__ . '/../data/mail_logs.json',
];
