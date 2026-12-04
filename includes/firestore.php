<?php
/**
 * Firestore Service Class
 * Handles Google Cloud Firestore REST API operations and local fallback persistence.
 */

require_once __DIR__ . '/http.php';

class FirestoreService {
    private array $config;
    private string $projectId;
    private string $apiKey;
    private string $databaseId;
    private string $ordersCollection;
    private string $fallbackFile;

    public function __construct(?array $config = null) {
        $this->config           = $config ?? (require __DIR__ . '/../config/firebase.php');
        $this->projectId        = trim($this->config['project_id'] ?? '');
        $this->apiKey           = trim($this->config['api_key'] ?? '');
        $this->databaseId       = trim($this->config['database_id'] ?? '(default)');
        $this->ordersCollection = $this->config['collections']['orders'] ?? 'orders';
        $this->fallbackFile     = $this->config['fallback_file'] ?? (__DIR__ . '/../data/orders.json');
    }

    public function isConfigured(): bool {
        return !empty($this->projectId)
            && $this->projectId !== 'YOUR_FIREBASE_PROJECT_ID'
            && !empty($this->apiKey)
            && $this->apiKey !== 'YOUR_FIREBASE_WEB_API_KEY';
    }

    public function getStorageMode(): string {
        return $this->isConfigured() ? 'firestore' : 'local_fallback';
    }

    /**
     * Save an order to Firestore (or local JSON fallback).
     */
    public function createOrder(array $orderData): array {
        $orderId                 = $orderData['order_id'] ?? ('KRIRA-' . strtoupper(bin2hex(random_bytes(4))));
        $orderData['order_id']   = $orderId;
        $orderData['created_at'] = $orderData['created_at'] ?? date('c');

        if (!$this->isConfigured()) {
            return $this->saveToLocalFallback($orderData);
        }

        $endpoint = sprintf(
            'https://firestore.googleapis.com/v1/projects/%s/databases/%s/documents/%s?documentId=%s&key=%s',
            urlencode($this->projectId),
            urlencode($this->databaseId),
            urlencode($this->ordersCollection),
            urlencode($orderId),
            urlencode($this->apiKey)
        );

        $payload = json_encode(['fields' => $this->phpToFirestoreFields($orderData)], JSON_INVALID_UTF8_SUBSTITUTE);
        $httpResult = kriraHttpRequest($endpoint, 'POST', $payload ?: '{}', [], 6);

        if ($httpResult['error'] || ($httpResult['status'] !== 200 && $httpResult['status'] !== 201)) {
            error_log("Firestore API Error (HTTP {$httpResult['status']}): " . ($httpResult['error'] ?: $httpResult['body']));
            $fallbackResult = $this->saveToLocalFallback($orderData);
            $fallbackResult['fallback_reason'] = "Firestore API returned HTTP {$httpResult['status']}";
            return $fallbackResult;
        }

        return [
            'success'  => true,
            'id'       => $orderId,
            'mode'     => 'firestore',
            'message'  => 'Order saved directly to Google Cloud Firestore database.',
            'response' => $httpResult['data'],
        ];
    }

    /**
     * Retrieve an order by its ID from local cache or Firestore.
     */
    public function getOrder(string $orderId): ?array {
        $localOrders = $this->getLocalOrders();
        if (isset($localOrders[$orderId])) {
            return $localOrders[$orderId];
        }

        if ($this->isConfigured()) {
            $endpoint = sprintf(
                'https://firestore.googleapis.com/v1/projects/%s/databases/%s/documents/%s/%s?key=%s',
                urlencode($this->projectId),
                urlencode($this->databaseId),
                urlencode($this->ordersCollection),
                urlencode($orderId),
                urlencode($this->apiKey)
            );

            $httpResult = kriraHttpRequest($endpoint, 'GET', null, [], 6);
            if ($httpResult['status'] === 200 && isset($httpResult['data']['fields'])) {
                return $this->firestoreFieldsToPhp($httpResult['data']['fields']);
            }
        }

        return null;
    }

    private function saveToLocalFallback(array $orderData): array {
        $orders = $this->getLocalOrders();
        $orders[$orderData['order_id']] = $orderData;

        $dir = dirname($this->fallbackFile);
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }

        @file_put_contents(
            $this->fallbackFile,
            json_encode($orders, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE)
        );

        return [
            'success' => true,
            'id'      => $orderData['order_id'],
            'mode'    => 'local_fallback',
            'message' => 'Order saved in local fallback storage (data/orders.json).',
        ];
    }

    public function getLocalOrders(): array {
        if (!file_exists($this->fallbackFile)) {
            return [];
        }
        return json_decode((string) file_get_contents($this->fallbackFile), true) ?: [];
    }

    private function phpToFirestoreFields(array $data): array {
        $fields = [];
        foreach ($data as $key => $val) {
            $fields[$key] = $this->valueToFirestoreField($val);
        }
        return $fields;
    }

    private function valueToFirestoreField($value): array {
        if (is_null($value)) return ['nullValue' => null];
        if (is_bool($value)) return ['booleanValue' => $value];
        if (is_int($value)) return ['integerValue' => (string) $value];
        if (is_float($value)) return ['doubleValue' => $value];
        if (is_string($value)) return ['stringValue' => $value];

        if (is_array($value)) {
            if (empty($value)) {
                return ['arrayValue' => ['values' => []]];
            }
            $isAssoc = array_keys($value) !== range(0, count($value) - 1);
            if ($isAssoc) {
                return ['mapValue' => ['fields' => $this->phpToFirestoreFields($value)]];
            }

            $values = [];
            foreach ($value as $item) {
                $values[] = $this->valueToFirestoreField($item);
            }
            return ['arrayValue' => ['values' => $values]];
        }

        return ['stringValue' => (string) $value];
    }

    private function firestoreFieldsToPhp(array $fields): array {
        $result = [];
        foreach ($fields as $key => $typeVal) {
            $result[$key] = $this->firestoreFieldToPhp($typeVal);
        }
        return $result;
    }

    private function firestoreFieldToPhp(array $typeVal) {
        if (isset($typeVal['stringValue'])) return $typeVal['stringValue'];
        if (isset($typeVal['integerValue'])) return (int) $typeVal['integerValue'];
        if (isset($typeVal['doubleValue'])) return (float) $typeVal['doubleValue'];
        if (isset($typeVal['booleanValue'])) return (bool) $typeVal['booleanValue'];
        if (isset($typeVal['nullValue'])) return null;
        if (isset($typeVal['timestampValue'])) return $typeVal['timestampValue'];
        if (isset($typeVal['mapValue']['fields'])) {
            return $this->firestoreFieldsToPhp($typeVal['mapValue']['fields']);
        }
        if (isset($typeVal['arrayValue']['values'])) {
            return array_map([$this, 'firestoreFieldToPhp'], $typeVal['arrayValue']['values']);
        }
        return null;
    }
}
