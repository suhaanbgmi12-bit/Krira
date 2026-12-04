<?php
/**
 * Krira - Shared HTTP Client Helper
 * Single unified transport (PHP cURL -> HTTPS stream -> CLI curl fallback).
 */

if (defined('KRIRA_HTTP_HELPER_LOADED')) {
    return;
}
define('KRIRA_HTTP_HELPER_LOADED', true);

/**
 * Execute an HTTP/HTTPS request cleanly across serverless, container, and local environments.
 *
 * @param string      $url          Target URL
 * @param string      $method       HTTP method ('GET', 'POST', etc.)
 * @param string|null $body         Raw request payload (typically JSON)
 * @param array       $extraHeaders Additional header strings ("Key: Value")
 * @param int         $timeout      Timeout in seconds
 * @return array{status:int, body:string, data:array, error:?string}
 */
function kriraHttpRequest(
    string $url,
    string $method = 'GET',
    ?string $body = null,
    array $extraHeaders = [],
    int $timeout = 10
): array {
    $method = strtoupper($method);
    $headers = array_merge([
        'Content-Type: application/json',
        'Accept: application/json',
    ], $extraHeaders);

    // 1. Primary: PHP cURL extension
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        $options = [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST  => $method,
            CURLOPT_TIMEOUT        => $timeout,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_HTTPHEADER     => $headers,
        ];

        if ($body !== null && $method !== 'GET') {
            $options[CURLOPT_POSTFIELDS] = $body;
        }

        curl_setopt_array($ch, $options);
        $response = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch) ?: null;
        curl_close($ch);

        return [
            'status' => $status,
            'body'   => is_string($response) ? $response : '',
            'data'   => is_string($response) ? (json_decode($response, true) ?: []) : [],
            'error'  => $error,
        ];
    }

    // 2. Secondary: Native HTTPS stream wrapper
    if (in_array('https', stream_get_wrappers(), true)) {
        try {
            $httpOptions = [
                'method'        => $method,
                'header'        => implode("\r\n", $headers) . "\r\n",
                'timeout'       => $timeout,
                'ignore_errors' => true,
            ];

            if ($body !== null && $method !== 'GET') {
                $httpOptions['content'] = $body;
            }

            $context = stream_context_create([
                'http' => $httpOptions,
                'ssl'  => ['verify_peer' => true],
            ]);
            $response = @file_get_contents($url, false, $context);

            $status = 0;
            $respHeaders = function_exists('http_get_last_response_headers')
                ? (http_get_last_response_headers() ?: [])
                : ($GLOBALS['http_response_header'] ?? []);

            if (!empty($respHeaders) && is_array($respHeaders) && preg_match('/HTTP\/\S+\s+(\d+)/', $respHeaders[0], $m)) {
                $status = (int) $m[1];
            }

            if ($status > 0 || $response !== false) {
                $bodyStr = is_string($response) ? $response : '';
                return [
                    'status' => $status,
                    'body'   => $bodyStr,
                    'data'   => json_decode($bodyStr, true) ?: [],
                    'error'  => ($response === false) ? 'Request failed via stream context' : null,
                ];
            }
        } catch (\Throwable $e) {
            // Fall through to system CLI curl
        }
    }

    // 3. Tertiary: System curl CLI fallback (for Windows dev environments without ext-curl/openssl)
    if (function_exists('shell_exec')) {
        $curlBin = DIRECTORY_SEPARATOR === '\\' ? 'curl.exe' : 'curl';
        $tmpFile = null;
        $dataFlag = '';

        if ($body !== null && $method !== 'GET') {
            $tmpFile = tempnam(sys_get_temp_dir(), 'krira_http_');
            if ($tmpFile !== false) {
                file_put_contents($tmpFile, $body);
                $dataFlag = ' -d ' . escapeshellarg('@' . str_replace('\\', '/', $tmpFile));
            }
        }

        $headerFlags = '';
        foreach ($headers as $h) {
            $headerFlags .= ' -H ' . escapeshellarg($h);
        }

        $cmd = sprintf(
            '%s --max-time %d -s -w "\n%%{http_code}" -X %s %s%s%s',
            $curlBin,
            $timeout,
            escapeshellarg($method),
            escapeshellarg($url),
            $headerFlags,
            $dataFlag
        );

        $output = @shell_exec($cmd);
        if ($tmpFile && file_exists($tmpFile)) {
            @unlink($tmpFile);
        }

        if (is_string($output) && trim($output) !== '') {
            $lines = explode("\n", trim($output));
            $statusCode = (int) array_pop($lines);
            $respBody = implode("\n", $lines);

            return [
                'status' => $statusCode,
                'body'   => $respBody,
                'data'   => json_decode($respBody, true) ?: [],
                'error'  => null,
            ];
        }
    }

    return [
        'status' => 0,
        'body'   => '',
        'data'   => [],
        'error'  => 'No usable HTTP transport available (enable ext-curl or openssl).',
    ];
}
