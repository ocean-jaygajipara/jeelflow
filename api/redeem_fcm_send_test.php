<?php
/**
 * Demo API: Send test FCM notification to given device token(s)
 * Use from FCM Demo page or Postman for testing.
 */
include('../root/config.php');

header('Content-Type: application/json; charset=utf-8');

$response = ['success' => false, 'message' => ''];

// Optional: require admin session for security (uncomment to restrict)
// if (!isset($_SESSION['login_id']) || empty($_SESSION['login_id'])) {
//     http_response_code(401);
//     echo json_encode(['success' => false, 'message' => 'Unauthorized']);
//     exit;
// }

$hasV1 = defined('FCM_V1_JSON_PATH') && defined('FCM_PROJECT_ID') && FCM_V1_JSON_PATH && FCM_PROJECT_ID;
if (!$hasV1) {
    $response['message'] = 'FCM v1 not configured. Add FCM_V1_JSON_PATH + FCM_PROJECT_ID in root/config.php.';
    echo json_encode($response);
    exit;
}
if (!file_exists(FCM_V1_JSON_PATH) || !is_readable(FCM_V1_JSON_PATH)) {
    $response['message'] = 'Service account file not found or not readable: ' . basename(FCM_V1_JSON_PATH);
    echo json_encode($response);
    exit;
}

$device_token = isset($_REQUEST['device_token']) ? trim($_REQUEST['device_token']) : '';
$title = isset($_REQUEST['title']) ? trim($_REQUEST['title']) : 'Test Notification';
$message = isset($_REQUEST['message']) ? trim($_REQUEST['message']) : 'This is a test message from FCM Demo.';
// Optional data keys (match Postman: screen, totalPoints, redeem_id)
$screen = isset($_REQUEST['screen']) ? trim($_REQUEST['screen']) : '';
$totalPoints = isset($_REQUEST['totalPoints']) ? trim($_REQUEST['totalPoints']) : '';
$redeem_id = isset($_REQUEST['redeem_id']) ? trim($_REQUEST['redeem_id']) : '';

if (empty($device_token)) {
    $response['message'] = 'device_token is required.';
    echo json_encode($response);
    exit;
}

$tokens = array_filter(array_map('trim', explode(',', $device_token)));
if (empty($tokens)) {
    $response['message'] = 'Invalid device_token.';
    echo json_encode($response);
    exit;
}

try {
    $payload = [
        'message' => $message,
        'type' => 'test',
        'title' => $title
    ];
    if ($screen !== '') $payload['screen'] = $screen;
    if ($totalPoints !== '') $payload['totalPoints'] = $totalPoints;
    if ($redeem_id !== '') $payload['redeem_id'] = $redeem_id;
    
    $result = $ai_core->sendPushNotificationSecure($tokens, $payload, $title);

    if (is_array($result) && !empty($result['success'])) {
        $response['success'] = true;
        $response['message'] = 'Notification sent successfully.';
        $response['fcm_response'] = $result;
    } else {
        $response['message'] = 'Failed to send. Check FCM config.';
        if ($result === false || $result === null) {
            $response['message'] = 'Access token generation failed. Verify FCM_V1_JSON_PATH and service account file in root/config.php.';
        } elseif (is_array($result) && !empty($result['results'][0]['raw'])) {
            $raw = json_decode($result['results'][0]['raw'], true);
            $errorCode = $raw['error']['details'][0]['errorCode'] ?? '';
            if ($errorCode === 'SENDER_ID_MISMATCH') {
                $response['message'] = 'SenderId mismatch: token is from a different Firebase project.';
            }
        }
        $response['fcm_response'] = $result;
    }
} catch (Exception $e) {
    $response['message'] = 'Error: ' . $e->getMessage();
}

echo json_encode($response);
exit;
