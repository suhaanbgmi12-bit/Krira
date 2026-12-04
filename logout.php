<?php
/**
 * Krira - Customer Logout
 */

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/includes/auth.php';

$auth = new AuthService();
$auth->logout();

$_SESSION['auth_success'] = 'You have been logged out of Krira successfully.';
header('Location: index.php');
exit;

