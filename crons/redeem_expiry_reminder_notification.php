<?php

/**
 * Cron Job: Redeem Points Expiry Reminder Notification
 *
 * PURPOSE:
 *   Sends FCM (Firebase) push notifications to app users whose redeem points
 *   will expire within the next 3 days. Schedule: 3 times/day (9 AM, 1 PM, 6 PM)
 *   or every 1 hour – see SCHEDULE OPTIONS below.
 *
 * PREREQUISITES:
 *   - FCM configured in root/config.php:
 *     - FCM_V1_JSON_PATH (service account JSON path)
 *     - FCM_PROJECT_ID (Firebase project ID)
 *   - redeem_user records must have device_token set for notifications to send.
 *
 * SCHEDULE OPTIONS:
 *
 *   Option A – 3 times per day (9 AM, 1 PM, 6 PM):
 *     - 09:00, 13:00, 18:00
 *     Crontab: 0 9,13,18 * * * php /full/path/to/crons/redeem_expiry_reminder_notification.php
 *
 *   Option B – Every 1 hour:
 *     - Runs at the start of every hour (00:00, 01:00, 02:00, ... 23:00)
 *     Crontab: 0 * * * * php /full/path/to/crons/redeem_expiry_reminder_notification.php
 *
 * CRONTAB (Linux / server) – use one of the lines below (adjust path):
 *   0 9,13,18 * * * php /full/path/to/RKIrrigation/crons/redeem_expiry_reminder_notification.php
 *   0 * * * * php /full/path/to/RKIrrigation/crons/redeem_expiry_reminder_notification.php
 *
 * WINDOWS (Task Scheduler):
 *   For 9 AM, 1 PM, 6 PM: create 3 triggers at 09:00, 13:00, 18:00.
 *   For every 1 hour: create one task, trigger "Repeat task every 1 hour" for 24 hours.
 *   Action: php.exe "C:\xampp\htdocs\...\RKIrrigation\crons\redeem_expiry_reminder_notification.php"
 *
 * MANUAL RUN:
 *   php crons/redeem_expiry_reminder_notification.php
 *   (from project root, or use full path to this file)
 *
 * LOGS:
 *   log/redeem_expiry_reminder_YYYY-MM-DD.log
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

include(__DIR__ . '/../root/config.php');
include(__DIR__ . '/../helpers/redeem_point_helper.php');

$logDir = __DIR__ . '/../log';
if (!is_dir($logDir)) {
    mkdir($logDir, 0777, true);
}
$logFileName = 'redeem_expiry_reminder';

logMessage("=== Starting Redeem Expiry Reminder Notification ===", $logFileName, $logDir);

$hasLegacy = defined('PUSH_NOTIFICATION') && !empty(constant('PUSH_NOTIFICATION'));
$hasV1 = defined('FCM_V1_JSON_PATH') && defined('FCM_PROJECT_ID') && FCM_V1_JSON_PATH && FCM_PROJECT_ID && file_exists(FCM_V1_JSON_PATH);
if (!$hasLegacy && !$hasV1) {
    logMessage("WARNING: No FCM config. Set PUSH_NOTIFICATION (Legacy) or FCM_V1_JSON_PATH + FCM_PROJECT_ID (recommended) in config.", $logFileName, $logDir);
    exit(0);
}

try {
    $today = date('Y-m-d');
    $threeDaysLater = date('Y-m-d', strtotime('+3 days'));
    
    logMessage("Processing users with points expiring between $today and $threeDaysLater (3 days)", $logFileName, $logDir);

    // Get credit transactions where expire_at is within next 3 days (inclusive) – continuous reminder for 3 days
    // Group by user; device_token from JOIN so we don't query again in loop
    $query = "SELECT 
        ru.mobile_no,
        ru.redeem_role_id,
        MAX(rr.name) AS role_name,
        rpt.redeem_user_id,
        rpt.company_id,
        MIN(rpt.expire_at) as nearest_expire_at,
        SUM(rpt.points) as total_expiring_points,
        MAX(ru.device_token) as device_token
    FROM redeem_point_transactions rpt
    INNER JOIN redeem_user ru ON ru.id = rpt.redeem_user_id 
        AND ru.company_id = rpt.company_id 
        AND ru.is_deleted = 'No'
        AND ru.device_token IS NOT NULL 
        AND ru.device_token != ''
    LEFT JOIN redeem_roles rr ON ru.redeem_role_id = rr.id AND rr.company_id = ru.company_id AND rr.is_deleted = 'No'
    WHERE rpt.expire_at IS NOT NULL
    AND rpt.expire_at >= '" . $today . " 00:00:00'
    AND rpt.expire_at <= '" . $threeDaysLater . " 23:59:59'
    AND rpt.transaction_type = 'credit'
    AND rpt.is_deleted = 'No'
    GROUP BY rpt.redeem_user_id, rpt.company_id";

    logMessage($query, $logFileName, $logDir);

    $usersToNotify = $ai_db->aiGetQueryObj($query);
    
    if (!$usersToNotify || count($usersToNotify) == 0) {
        logMessage("No users found with points expiring in next 3 days.", $logFileName, $logDir);
        logMessage("=== Process Completed ===", $logFileName, $logDir);
        exit(0);
    }
    
    logMessage("Found " . count($usersToNotify) . " user(s) to notify.", $logFileName, $logDir);

    $sentCount = 0;
    foreach ($usersToNotify as $row) {
        $userId = isset($row->redeem_user_id) ? $row->redeem_user_id : (isset($row['redeem_user_id']) ? $row['redeem_user_id'] : 0);
        
        $mobileNo = isset($row->mobile_no) ? $row->mobile_no : (isset($row['mobile_no']) ? $row['mobile_no'] : '');
        
        $redeemRoleId = isset($row->redeem_role_id) ? $row->redeem_role_id : (isset($row['redeem_role_id']) ? $row['redeem_role_id'] : 0);

        $companyId = isset($row->company_id) ? $row->company_id : (isset($row['company_id']) ? $row['company_id'] : 0);
        
        $nearestExpire = isset($row->nearest_expire_at) ? $row->nearest_expire_at : (isset($row['nearest_expire_at']) ? $row['nearest_expire_at'] : '');
        
        $totalPoints = isset($row->total_expiring_points) ? (float)$row->total_expiring_points : (isset($row['total_expiring_points']) ? (float)$row['total_expiring_points'] : 0);
        $deviceToken = isset($row->device_token) ? $row->device_token : (isset($row['device_token']) ? $row['device_token'] : '');

        if (!$userId || !$companyId || $totalPoints <= 0 || empty($deviceToken)) {
            continue;
        }

        $expireDateFormatted = !empty($nearestExpire) ? date('d.m.Y', strtotime($nearestExpire)) : 'soon';
        $message = "Your " . (int)$totalPoints . " points will expire on " . $expireDateFormatted . ". Redeem them before expiry!";

        $roleName = (isset($row->role_name) && $row->role_name !== null && $row->role_name !== '') ? trim((string)$row->role_name) : (isset($row['role_name']) && $row['role_name'] !== null && $row['role_name'] !== '' ? trim((string)$row['role_name']) : '');
        $payload = [
            'message' => (string)$message,
            'type' => 'points_expiry_reminder',
            'points' => (string)(int)$totalPoints,
            'expire_at' => $nearestExpire !== null && $nearestExpire !== '' ? (string)$nearestExpire : '',
            'role_type' => (string)($roleName !== '' ? $roleName : ''),
        ];
        $title = 'Points Expiring Soon';

        try {
            $ai_core->sendPushNotificationSecure([$deviceToken], $payload, $title);
            logMessage("SUCCESS: Notification sent to user ID $userId (Company: $companyId, Mobile: $mobileNo, Redeem Role: $redeemRoleId). Points: $totalPoints, Expire: $expireDateFormatted", $logFileName, $logDir);
            $sentCount++;
        } catch (Exception $e) {
            logMessage("ERROR: Failed to send notification to user ID $userId: " . $e->getMessage(), $logFileName, $logDir);
        }
    }

    logMessage("=== Process Completed. Sent $sentCount notification(s) ===", $logFileName, $logDir);

} catch (Exception $e) {
    logMessage("FATAL ERROR: " . $e->getMessage(), $logFileName, $logDir);
    logMessage("Stack trace: " . $e->getTraceAsString(), $logFileName, $logDir);
    exit(1);
}

exit(0);
