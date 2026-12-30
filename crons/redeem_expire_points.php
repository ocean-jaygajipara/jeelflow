<?php

/**
 * Cron Job: Expire Redeem Points
 * 
 * This cron function processes expired points and updates user balances.
 * It should be run daily (recommended: once per day at midnight or end of day)
 * 
 * Usage: php crons/redeem_expire_points.php
 * Or set up in crontab: 0 0 * * * php /path/to/crons/redeem_expire_points.php
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

include(__DIR__ . '/../root/config.php');

// Log directory and file (log - same as rest of app)
$logDir = __DIR__ . '/../log';
if (!is_dir($logDir)) {
    mkdir($logDir, 0777, true);
}
$logFileName = 'redeem_expire_points';

// Use global logMessage function from config.php
// Note: Global function uses root/log by default, but we can specify crons/log directory
logMessage("=== Starting Redeem Points Expiration Process ===", $logFileName, $logDir);

try {
    // Get current date and time (end of today)
    $currentDateTime = date('Y-m-d 23:59:59');
    $currentDate = date('Y-m-d');
    
    logMessage("Processing points expired on or before: $currentDateTime", $logFileName, $logDir);
    
    // Find all credit transactions that have expired
    // Only process transactions where expire_at <= current date/time
    // AND transaction_type = 'credit' (only credit transactions have expiration)
    // AND is_deleted = 'No'
    // AND not already processed (remarks doesn't contain 'Expired and deducted')
    $expiredTransactionsQuery = "SELECT 
        id,
        company_id,
        redeem_user_id,
        points,
        expire_at,
        created_at,
        remarks
    FROM redeem_point_transactions 
    WHERE expire_at IS NOT NULL 
    AND expire_at <= '" . $currentDateTime . "'
    AND transaction_type = 'credit'
    AND is_deleted = 'No'
    AND (remarks IS NULL OR remarks NOT LIKE '%Expired and deducted%')
    ORDER BY company_id, redeem_user_id, expire_at ASC";
    
    $expiredTransactions = $ai_db->aiGetQueryObj($expiredTransactionsQuery);
    
    if (!$expiredTransactions || count($expiredTransactions) == 0) {
        logMessage("No expired points found to process.", $logFileName, $logDir);
        logMessage("=== Process Completed ===", $logFileName, $logDir);
        exit(0);
    }
    
    logMessage("Found " . count($expiredTransactions) . " expired transaction(s) to process.", $logFileName, $logDir);
    
    // Group expired points by company_id and redeem_user_id
    $expiredPointsByUser = array();
    $processedTransactionIds = array();
    
    foreach ($expiredTransactions as $transaction) {
        $companyId = isset($transaction->company_id) ? $transaction->company_id : (isset($transaction['company_id']) ? $transaction['company_id'] : null);
        $userId = isset($transaction->redeem_user_id) ? $transaction->redeem_user_id : (isset($transaction['redeem_user_id']) ? $transaction['redeem_user_id'] : null);
        $points = isset($transaction->points) ? (float)$transaction->points : (isset($transaction['points']) ? (float)$transaction['points'] : 0);
        $transactionId = isset($transaction->id) ? $transaction->id : (isset($transaction['id']) ? $transaction['id'] : null);
        $expireAt = isset($transaction->expire_at) ? $transaction->expire_at : (isset($transaction['expire_at']) ? $transaction['expire_at'] : null);
        
        if (!$companyId || !$userId || $points <= 0 || !$transactionId) {
            continue;
        }
        
        $key = $companyId . '_' . $userId;
        
        if (!isset($expiredPointsByUser[$key])) {
            $expiredPointsByUser[$key] = array(
                'company_id' => $companyId,
                'user_id' => $userId,
                'total_expired_points' => 0,
                'transaction_ids' => array(),
                'transaction_count' => 0
            );
        }
        
        $expiredPointsByUser[$key]['total_expired_points'] += $points;
        $expiredPointsByUser[$key]['transaction_ids'][] = $transactionId;
        $expiredPointsByUser[$key]['transaction_count']++;
        $processedTransactionIds[] = $transactionId;
    }
    
    logMessage("Grouped into " . count($expiredPointsByUser) . " user(s) with expired points.", $logFileName, $logDir);
    
    $totalUsersProcessed = 0;
    $totalPointsDeducted = 0;
    $errors = array();
    
    // Process each user's expired points
    foreach ($expiredPointsByUser as $key => $userData) {
        $companyId = $userData['company_id'];
        $userId = $userData['user_id'];
        $expiredPoints = $userData['total_expired_points'];
        $transactionIds = $userData['transaction_ids'];
        $transactionCount = $userData['transaction_count'];
        
        try {
            // Get current user balance
            $userQuery = "SELECT id, name, mobile_no, current_point, redeem_role_id 
                         FROM redeem_user 
                         WHERE company_id = '" . $companyId . "' 
                         AND id = '" . $userId . "' 
                         AND is_deleted = 'No' 
                         LIMIT 1";
            
            $userDataResult = $ai_db->aiGetQueryObj($userQuery);
            
            if (!$userDataResult || count($userDataResult) == 0 || !isset($userDataResult[0])) {
                logMessage("ERROR: User not found (Company ID: $companyId, User ID: $userId)", $logFileName, $logDir);
                $errors[] = "User not found: Company ID $companyId, User ID $userId";
                continue;
            }
            
            $user = is_object($userDataResult[0]) ? (array)$userDataResult[0] : $userDataResult[0];
            $userName = isset($user['name']) ? $user['name'] : 'Unknown';
            $userMobile = isset($user['mobile_no']) ? $user['mobile_no'] : 'Unknown';
            $currentPoint = isset($user['current_point']) ? (float)$user['current_point'] : 0;
            
            // Calculate new balance (deduct expired points)
            $newBalance = $currentPoint - $expiredPoints;
            
            // Ensure balance doesn't go negative (safety check)
            if ($newBalance < 0) {
                logMessage("WARNING: User $userName ($userMobile) would have negative balance. Setting to 0. (Current: $currentPoint, Expired: $expiredPoints)", $logFileName, $logDir);
                $newBalance = 0;
                $expiredPoints = $currentPoint; // Only deduct what's available
            }
            
            // Update user's current_point
            $updateQuery = "UPDATE redeem_user 
                           SET current_point = '" . $newBalance . "',
                               updated_at = '" . date('Y-m-d H:i:s') . "'
                           WHERE company_id = '" . $companyId . "' 
                           AND id = '" . $userId . "' 
                           AND is_deleted = 'No'";
            
            $ai_db->aiQuery($updateQuery);
            
            // Mark transactions as processed by updating a field or adding a flag
            // Since we don't have a dedicated field, we'll add a remark to track expiration
            // Or we can create a log entry
            
            // Update transactions with expiration remark (optional - to track that they've been processed)
            $transactionIdsStr = implode(',', $transactionIds);
            $updateTransactionsQuery = "UPDATE redeem_point_transactions 
                                       SET remarks = CONCAT(IFNULL(remarks, ''), ' | Expired and deducted on " . date('Y-m-d H:i:s') . "')
                                       WHERE id IN (" . $transactionIdsStr . ") 
                                       AND is_deleted = 'No'";
            
            $ai_db->aiQuery($updateTransactionsQuery);
            
            logMessage("SUCCESS: User $userName ($userMobile) - Deducted $expiredPoints points. Balance: $currentPoint -> $newBalance (Transactions: $transactionCount)", $logFileName, $logDir);
            
            $totalUsersProcessed++;
            $totalPointsDeducted += $expiredPoints;
            
        } catch (Exception $e) {
            $errorMsg = "ERROR processing user (Company ID: $companyId, User ID: $userId): " . $e->getMessage();
            logMessage($errorMsg, $logFileName, $logDir);
            $errors[] = $errorMsg;
        }
    }
    
    // Summary
    logMessage("=== Process Summary ===", $logFileName, $logDir);
    logMessage("Total users processed: $totalUsersProcessed", $logFileName, $logDir);
    logMessage("Total points deducted: $totalPointsDeducted", $logFileName, $logDir);
    logMessage("Total transactions processed: " . count($processedTransactionIds), $logFileName, $logDir);
    
    if (count($errors) > 0) {
        logMessage("Total errors: " . count($errors), $logFileName, $logDir);
        foreach ($errors as $error) {
            logMessage("  - $error", $logFileName, $logDir);
        }
    }
    
    logMessage("=== Process Completed Successfully ===", $logFileName, $logDir);
    
} catch (Exception $e) {
    $errorMsg = "FATAL ERROR: " . $e->getMessage();
    logMessage($errorMsg, $logFileName, $logDir);
    logMessage("Stack trace: " . $e->getTraceAsString(), $logFileName, $logDir);
    exit(1);
}

exit(0);

