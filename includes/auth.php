<?php
/**
 * Krira - Authentication Service using Firebase Auth REST API & Local Fallback
 */

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/http.php';

class AuthService {
    private array $firebaseConfig;
    private string $apiKey;
    private string $usersFallbackFile;

    public function __construct() {
        $this->firebaseConfig = file_exists(__DIR__ . '/../config/firebase.php')
            ? (require __DIR__ . '/../config/firebase.php')
            : [];
        $this->apiKey = trim($this->firebaseConfig['api_key'] ?? '');
        $this->usersFallbackFile = $this->firebaseConfig['users_fallback_file'] ?? (__DIR__ . '/../data/users.json');
    }

    public function isLoggedIn(): bool {
        return !empty($_SESSION['user']);
    }

    public function getCurrentUser(): ?array {
        return $_SESSION['user'] ?? null;
    }

    /**
     * Register a new user with Firebase Auth & local fallback storage.
     */
    public function signUp(string $name, string $email, string $password, string $phone = ''): array {
        $email = trim(strtolower($email));
        $name  = trim($name);
        $phone = trim($phone);

        if (empty($name) || empty($email) || empty($password)) {
            return ['success' => false, 'message' => 'Please provide your full name, email, and password.'];
        }

        if (strlen($password) < 6) {
            return ['success' => false, 'message' => 'Password must be at least 6 characters long.'];
        }

        $uid = null;

        if (!empty($this->apiKey) && $this->apiKey !== 'YOUR_FIREBASE_WEB_API_KEY') {
            $endpoint = 'https://identitytoolkit.googleapis.com/v1/accounts:signUp?key=' . urlencode($this->apiKey);
            $response = kriraHttpRequest($endpoint, 'POST', json_encode([
                'email'             => $email,
                'password'          => $password,
                'returnSecureToken' => true,
            ]));

            if ($response['status'] === 200 && !empty($response['data']['localId'])) {
                $uid = $response['data']['localId'];
                $updateEndpoint = 'https://identitytoolkit.googleapis.com/v1/accounts:update?key=' . urlencode($this->apiKey);
                kriraHttpRequest($updateEndpoint, 'POST', json_encode([
                    'idToken'           => $response['data']['idToken'],
                    'displayName'       => $name,
                    'returnSecureToken' => false,
                ]));
            } elseif (($response['data']['error']['message'] ?? '') === 'EMAIL_EXISTS') {
                return ['success' => false, 'message' => 'An account with this email address already exists. Please log in instead.'];
            }
        }

        if (!$uid) {
            if ($this->getLocalUser($email)) {
                return ['success' => false, 'message' => 'An account with this email already exists. Please log in.'];
            }
            $uid = 'USR-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));
        }

        $userProfile = [
            'uid'           => $uid,
            'name'          => $name,
            'email'         => $email,
            'phone'         => $phone,
            'created_at'    => date('c'),
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        ];
        $this->saveLocalUser($userProfile);

        $_SESSION['user'] = [
            'uid'   => $uid,
            'name'  => $name,
            'email' => $email,
            'phone' => $phone,
        ];

        return [
            'success' => true,
            'message' => 'Welcome to Krira! Your account has been created successfully.',
            'user'    => $_SESSION['user'],
        ];
    }

    /**
     * Authenticate an existing user via Firebase Auth or local fallback.
     */
    public function login(string $email, string $password): array {
        $email = trim(strtolower($email));

        if (empty($email) || empty($password)) {
            return ['success' => false, 'message' => 'Please enter your email and password.'];
        }

        $localUser = $this->getLocalUser($email);

        if (!empty($this->apiKey) && $this->apiKey !== 'YOUR_FIREBASE_WEB_API_KEY') {
            $endpoint = 'https://identitytoolkit.googleapis.com/v1/accounts:signInWithPassword?key=' . urlencode($this->apiKey);
            $response = kriraHttpRequest($endpoint, 'POST', json_encode([
                'email'             => $email,
                'password'          => $password,
                'returnSecureToken' => true,
            ]));

            if ($response['status'] === 200 && !empty($response['data']['localId'])) {
                $data = $response['data'];
                $name = !empty($data['displayName']) ? $data['displayName'] : ($localUser['name'] ?? explode('@', $email)[0]);

                $_SESSION['user'] = [
                    'uid'   => $data['localId'],
                    'name'  => $name,
                    'email' => $email,
                    'phone' => $localUser['phone'] ?? '',
                ];

                return [
                    'success' => true,
                    'message' => 'Logged in successfully! Welcome back to Krira.',
                    'user'    => $_SESSION['user'],
                ];
            }
        }

        if ($localUser && !empty($localUser['password_hash']) && password_verify($password, $localUser['password_hash'])) {
            $_SESSION['user'] = [
                'uid'   => $localUser['uid'],
                'name'  => $localUser['name'],
                'email' => $localUser['email'],
                'phone' => $localUser['phone'] ?? '',
            ];
            return [
                'success' => true,
                'message' => 'Logged in successfully! Welcome back to Krira.',
                'user'    => $_SESSION['user'],
            ];
        }

        return ['success' => false, 'message' => 'Invalid email or password. Please try again or create an account.'];
    }

    public function logout(): void {
        unset($_SESSION['user']);
    }

    private function getLocalUsers(): array {
        if (!file_exists($this->usersFallbackFile)) {
            return [];
        }
        return json_decode((string) file_get_contents($this->usersFallbackFile), true) ?: [];
    }

    private function getLocalUser(string $email): ?array {
        $users = $this->getLocalUsers();
        return $users[strtolower($email)] ?? null;
    }

    private function saveLocalUser(array $userProfile): void {
        $users = $this->getLocalUsers();
        $users[strtolower($userProfile['email'])] = $userProfile;

        $dir = dirname($this->usersFallbackFile);
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }

        @file_put_contents(
            $this->usersFallbackFile,
            json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE)
        );
    }
}
