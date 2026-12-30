<?php
/**
 * FCM HTTP v1 API – Secure (OAuth2 + Service Account)
 * Use this instead of Legacy Server Key for new work.
 *
 * Setup:
 * 1. Firebase Console → Project settings → Service accounts → Generate new private key (JSON).
 * 2. Save JSON in a safe path (e.g. root/config/firebase-service-account.json) – do NOT commit to public repo.
 * 3. In config: FCM_V1_JSON_PATH, FCM_PROJECT_ID
 */

if (!function_exists('fcm_v1_get_access_token')) {

    /**
     * Get OAuth2 access token from service account JSON (for FCM v1 API).
     *
     * @param string $jsonPath Full path to service account JSON file
     * @return string|null Access token or null on failure
     */
    function fcm_v1_get_access_token($jsonPath)
    {
        if (!file_exists($jsonPath) || !is_readable($jsonPath)) {
            return null;
        }
        $json = json_decode(file_get_contents($jsonPath), true);
        if (!$json || empty($json['client_email']) || empty($json['private_key'])) {
            return null;
        }

        $clientEmail = $json['client_email'];
        // Normalize private key: JSON may have literal \n; openssl needs real newlines
        $privateKeyPem = str_replace('\\n', "\n", $json['private_key']);
        $privateKey = openssl_pkey_get_private($privateKeyPem);
        if ($privateKey === false) {
            error_log('FCM v1: Invalid private key – re-download service account JSON from Firebase Console.');
            return null;
        }
        $now = time();
        $payload = [
            'iss' => $clientEmail,
            'sub' => $clientEmail,
            'aud' => 'https://oauth2.googleapis.com/token',
            'iat' => $now,
            'exp' => $now + 3600,
            'scope' => 'https://www.googleapis.com/auth/firebase.messaging'
        ];

        $jwt = fcm_v1_create_jwt_rs256($payload, $privateKey);
        if (is_resource($privateKey) && function_exists('openssl_pkey_free')) {
            @openssl_pkey_free($privateKey);
        }
        if (!$jwt) {
            return null;
        }

        $ch = curl_init('https://oauth2.googleapis.com/token');
        $sslVerify = defined('FCM_SSL_VERIFY') ? FCM_SSL_VERIFY : true;
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query([
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion' => $jwt
            ]),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
            CURLOPT_SSL_VERIFYPEER => $sslVerify,
            CURLOPT_SSL_VERIFYHOST => $sslVerify ? 2 : 0,
            CURLOPT_TIMEOUT => 30
        ]);
        $res = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($code !== 200 || !$res) {
            error_log('FCM v1: Token fetch failed. HTTP ' . $code . ' ' . substr($res ?: '', 0, 200));
            return null;
        }
        $data = json_decode($res, true);
        return isset($data['access_token']) ? $data['access_token'] : null;
    }

    /**
     * Create JWT signed with RS256 (for Google OAuth2).
     * @param array $payload JWT claims
     * @param mixed $privateKey OpenSSL key resource from openssl_pkey_get_private() or PEM string
     */
    function fcm_v1_create_jwt_rs256(array $payload, $privateKey)
    {
        $header = ['alg' => 'RS256', 'typ' => 'JWT'];
        $segments = [
            fcm_v1_base64url_encode(json_encode($header)),
            fcm_v1_base64url_encode(json_encode($payload))
        ];
        $signingInput = implode('.', $segments);

        $sig = '';
        $ok = openssl_sign($signingInput, $sig, $privateKey, OPENSSL_ALGO_SHA256);
        if (!$ok) {
            return null;
        }
        $segments[] = fcm_v1_base64url_encode($sig);
        return implode('.', $segments);
    }

    function fcm_v1_base64url_encode($data)
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    /**
     * Send FCM notification via HTTP v1 API (one token per call in v1; loop for multiple).
     *
     * @param string $projectId Firebase project ID
     * @param string $accessToken OAuth2 access token from fcm_v1_get_access_token
     * @param string|array $tokens Single token or array of tokens
     * @param string $title Notification title
     * @param array $payload Must have 'message' key for body; can have type, data, etc.
     * @return array ['success' => bool, 'results' => array, 'raw' => string]
     */
    function fcm_v1_send($projectId, $accessToken, $tokens, $title, array $payload)
    {
        $tokens = is_array($tokens) ? $tokens : [$tokens];
        $url = 'https://fcm.googleapis.com/v1/projects/' . $projectId . '/messages:send';
        $body = isset($payload['message']) ? $payload['message'] : '';
        $results = [];

        foreach ($tokens as $token) {
            $token = trim($token);
            if ($token === '') {
                continue;
            }
            // All values must be string; if not found or null use "" (empty string)
            $dataMap = [];
            foreach ($payload as $k => $v) {
                $dataMap[$k] = ($v === null || $v === '') ? '' : (string)$v;
            }
            $message = [
                'message' => [
                    'token' => $token,
                    'notification' => ['title' => $title, 'body' => $body],
                    'data' => $dataMap,
                    'android' => ['priority' => 'high'],
                    'apns' => [
                        'headers' => ['apns-priority' => '10'],
                        'payload' => ['aps' => ['content-available' => 1]]
                    ]
                ]
            ];

            $ch = curl_init($url);
            $sslVerify = defined('FCM_SSL_VERIFY') ? FCM_SSL_VERIFY : true;
            curl_setopt_array($ch, [
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => json_encode($message),
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_HTTPHEADER => [
                    'Authorization: Bearer ' . $accessToken,
                    'Content-Type: application/json'
                ],
                CURLOPT_SSL_VERIFYPEER => $sslVerify,
                CURLOPT_SSL_VERIFYHOST => $sslVerify ? 2 : 0,
                CURLOPT_TIMEOUT => 30
            ]);
            $raw = curl_exec($ch);
            $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            $results[] = [
                'token' => $token,
                'http_code' => $code,
                'raw' => $raw,
                'success' => ($code >= 200 && $code < 300)
            ];
        }

        $allOk = count($results) > 0 && array_reduce($results, function ($c, $r) {
            return $c && !empty($r['success']);
        }, true);

        return [
            'success' => $allOk,
            'results' => $results
        ];
    }
}
