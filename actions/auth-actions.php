<?php
/**
 * Krira - Authentication Action Handler (Login, Signup, Logout)
 */

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../includes/auth.php';

$auth   = new AuthService();
$isAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
    || (isset($_SERVER['CONTENT_TYPE']) && strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false);

$action = $_POST['action'] ?? $_GET['action'] ?? '';

function resolveSafeRedirect(?string $target, string $default = '../index.php'): string {
    $clean = ltrim(trim((string) $target), './');
    if ($clean === '' || !preg_match('#^[a-zA-Z0-9_-]+\.php(?:\?[a-zA-Z0-9_=&%-]*)?$#', $clean)) {
        return $default;
    }
    return '../' . $clean;
}

function respondAuth(bool $isAjax, array $result, string $successRedirect, string $failureRedirect): void {
    if ($isAjax) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($result);
        exit;
    }

    if (!empty($result['success'])) {
        $_SESSION['auth_success'] = $result['message'];
        header('Location: ' . $successRedirect);
    } else {
        $_SESSION['auth_error'] = $result['message'];
        header('Location: ' . $failureRedirect);
    }
    exit;
}

switch ($action) {
    case 'signup':
        $result = $auth->signUp(
            trim($_POST['name'] ?? ''),
            trim($_POST['email'] ?? ''),
            trim($_POST['password'] ?? ''),
            trim($_POST['phone'] ?? '')
        );
        $redirect = resolveSafeRedirect($_POST['redirect_to'] ?? null, '../index.php');
        respondAuth($isAjax, $result, $redirect, '../signup.php');

    case 'login':
        $result = $auth->login(
            trim($_POST['email'] ?? ''),
            trim($_POST['password'] ?? '')
        );
        $redirect = resolveSafeRedirect($_POST['redirect_to'] ?? null, '../index.php');
        respondAuth($isAjax, $result, $redirect, '../login.php');

    case 'logout':
        $auth->logout();
        respondAuth($isAjax, ['success' => true, 'message' => 'You have been logged out of Krira.'], '../index.php', '../index.php');

    default:
        if ($isAjax) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'message' => 'Invalid authentication action.']);
            exit;
        }
        header('Location: ../login.php');
        exit;
}
