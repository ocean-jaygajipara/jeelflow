<?php
/**
 * FCM v1 Diagnostic – run to find why access token generation fails.
 * Visit: api/fcm_diagnose.php
 * Remove or protect this file in production.
 */
header('Content-Type: application/json; charset=utf-8');

$steps = [];

// Step 1: Load config
include __DIR__ . '/../root/config.php';
$steps['config_loaded'] = defined('FCM_V1_JSON_PATH') && defined('FCM_PROJECT_ID');
$steps['json_path'] = defined('FCM_V1_JSON_PATH') ? FCM_V1_JSON_PATH : 'not set';
$steps['project_id'] = defined('FCM_PROJECT_ID') ? FCM_PROJECT_ID : 'not set';

if (!$steps['config_loaded']) {
    echo json_encode(['ok' => false, 'steps' => $steps, 'hint' => 'FCM not configured in root/config.php'], JSON_PRETTY_PRINT);
    exit;
}

// Step 2: File exists and readable
$steps['file_exists'] = file_exists(FCM_V1_JSON_PATH);
$steps['file_readable'] = is_readable(FCM_V1_JSON_PATH);

if (!$steps['file_exists'] || !$steps['file_readable']) {
    echo json_encode(['ok' => false, 'steps' => $steps, 'hint' => 'Service account file missing or not readable'], JSON_PRETTY_PRINT);
    exit;
}

// Step 3: JSON valid
$json = json_decode(file_get_contents(FCM_V1_JSON_PATH), true);
$steps['json_valid'] = (bool)$json;
$steps['has_client_email'] = !empty($json['client_email']);
$steps['has_private_key'] = !empty($json['private_key']);

if (!$steps['json_valid'] || !$steps['has_client_email'] || !$steps['has_private_key']) {
    echo json_encode(['ok' => false, 'steps' => $steps, 'hint' => 'Invalid JSON or missing client_email/private_key'], JSON_PRETTY_PRINT);
    exit;
}

// Step 4: Load key and JWT creation (same as helper – use key resource for correct signature)
require_once __DIR__ . '/../helpers/fcm_v1_helper.php';
$privateKeyPem = str_replace('\\n', "\n", $json['private_key']);
$keyResource = openssl_pkey_get_private($privateKeyPem);
$steps['key_loaded'] = ($keyResource !== false);

if (!$steps['key_loaded']) {
    $steps['openssl_error'] = 'openssl_pkey_get_private failed – check key format or re-download JSON from Firebase';
    echo json_encode(['ok' => false, 'steps' => $steps, 'hint' => 'Invalid private key'], JSON_PRETTY_PRINT);
    exit;
}

$payload = [
    'iss' => $json['client_email'],
    'sub' => $json['client_email'],
    'aud' => 'https://oauth2.googleapis.com/token',
    'iat' => time(),
    'exp' => time() + 3600,
    'scope' => 'https://www.googleapis.com/auth/firebase.messaging'
];
$header = ['alg' => 'RS256', 'typ' => 'JWT'];
$segments = [
    rtrim(strtr(base64_encode(json_encode($header)), '+/', '-_'), '='),
    rtrim(strtr(base64_encode(json_encode($payload)), '+/', '-_'), '=')
];
$signingInput = implode('.', $segments);
$sig = '';
$jwtOk = openssl_sign($signingInput, $sig, $keyResource, OPENSSL_ALGO_SHA256);
if (is_resource($keyResource) && function_exists('openssl_pkey_free')) {
    @openssl_pkey_free($keyResource);
}
$steps['jwt_created'] = (bool)$jwtOk;

if (!$jwtOk) {
    $steps['openssl_error'] = 'openssl_sign failed';
    echo json_encode(['ok' => false, 'steps' => $steps, 'hint' => 'JWT signing failed'], JSON_PRETTY_PRINT);
    exit;
}

// Step 5: Token exchange
$jwt = $signingInput . '.' . rtrim(strtr(base64_encode($sig), '+/', '-_'), '=');
$ch = curl_init('https://oauth2.googleapis.com/token');
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => http_build_query(['grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer', 'assertion' => $jwt]),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_TIMEOUT => 30
]);
$res = curl_exec($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);

$steps['token_http_code'] = (int)$code;
$steps['token_curl_error'] = $curlError ?: null;
$steps['token_response_preview'] = $res ? substr($res, 0, 300) : null;

if ($code !== 200) {
    // Retry with SSL verify disabled to check if SSL is the issue
    $ch2 = curl_init('https://oauth2.googleapis.com/token');
    curl_setopt_array($ch2, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query(['grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer', 'assertion' => $jwt]),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => 0,
        CURLOPT_TIMEOUT => 30
    ]);
    $res2 = curl_exec($ch2);
    $code2 = curl_getinfo($ch2, CURLINFO_HTTP_CODE);
    curl_close($ch2);
    $steps['token_retry_no_ssl_http_code'] = (int)$code2;
    $steps['ssl_may_be_issue'] = ($code2 === 200 && $code !== 200);
}

$data = json_decode($res, true);
$steps['has_access_token'] = isset($data['access_token']);

$hint = 'Token exchange failed – check HTTP code and response';
if ($steps['has_access_token']) {
    $hint = 'All steps passed – token generation works';
} elseif (strpos($steps['token_response_preview'] ?? '', 'Invalid JWT Signature') !== false) {
    $hint = 'Invalid JWT Signature: Re-download the service account JSON from Firebase Console (Project settings → Service accounts → Generate new private key) and replace the file on this server. Do not copy-paste; upload the file as-is.';
}

echo json_encode(['ok' => $steps['has_access_token'], 'steps' => $steps, 'hint' => $hint], JSON_PRETTY_PRINT);
