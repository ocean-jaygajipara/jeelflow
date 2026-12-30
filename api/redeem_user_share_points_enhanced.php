<?php

error_reporting(E_ALL);
/**
 * API: Enhanced Point Sharing with FIFO Logic
 * 
 * This is an enhanced version that uses the helper functions for:
 * - FIFO point deduction
 * - Available points calculation (excluding expired)
 * - Proper hierarchy validation
 */

include('../root/config.php');
include('apifunctions.php');
include(SITE_URL . 'helpers/redeem_point_helper.php'); // Include helper functions

$response = array();
$response['statusCode'] = '400';
$response['message'] = 'Something went wrong';
$response['data'] = (object)array();

try {
    
    $_REQUEST['web_user_type'] = (isset($_REQUEST['web_user_type']) && !empty($_REQUEST['web_user_type']) && strtolower($_REQUEST['web_user_type']) == 'admin') ? 'Super-Admin' : $_REQUEST['web_user_type'];
    extract($_REQUEST);
    // echo "<br><br>redeem_user_share_points_enhanced.php L-24 ==> " . json_encode($_REQUEST) . "</br></br>"; // exit;
    $company_id = trim($_REQUEST['company_id']);

    // Required fields
    if (empty($company_id)) {
        $response['message'] = 'Company id is required';
        logMessage("ERROR: Company id is required. Request: " . json_encode($_REQUEST), 'redeem_user_share_points_enhanced');
        goto gotoExit;
    }

    if (empty($from_user_id)) {
        $response['message'] = 'From user id is required.';
        logMessage("ERROR: From user id is required. Company ID: $company_id", 'redeem_user_share_points_enhanced');
        goto gotoExit;
    }

    if (empty($redeem_user_id)) {
        $response['message'] = 'To user id is required.';
        logMessage("ERROR: To user id is required. Company ID: $company_id, From User ID: $from_user_id", 'redeem_user_share_points_enhanced');
        goto gotoExit;
    }

    if (empty($points)) {
        $response['message'] = 'Points field is required.';
        logMessage("ERROR: Points field is required. Company ID: $company_id, From User ID: $from_user_id, To User ID: $redeem_user_id", 'redeem_user_share_points_enhanced');
        goto gotoExit;
    }

    // Validate points
    $points = (float)$points;
    if ($points <= 0) {
        $response['statusCode'] = '400';
        $response['message'] = 'Points must be greater than 0.';
        logMessage("ERROR: Points must be greater than 0. Points: $points, Company ID: $company_id", 'redeem_user_share_points_enhanced');
        goto gotoExit;
    }

    $request_on = isset($request_on) ? strtolower($request_on) : (isset($_REQUEST['request_on']) ? strtolower($_REQUEST['request_on']) : 'app');
    $isWebRequest = ($request_on == "web");
    if($isWebRequest && strtolower($web_user_type) == 'super-admin'){
        $_REQUEST['from_user_id'] = "0";
        extract($_REQUEST);
    }

    $remarks = isset($remarks) ? trim($remarks) : '';
    $isSuperAdmin = false;

    // Get expire date type and manual expire date (if provided)
    $expire_date_type = isset($expire_date_type) ? trim($expire_date_type) : 'auto';
    $manual_expire_at = isset($manual_expire_at) ? trim($manual_expire_at) : null;

    // Validate expire_date_type
    if (!in_array($expire_date_type, ['auto', 'manual', 'end_of_day'])) {
        $expire_date_type = 'auto'; // Default to auto if invalid
    }

    // Validate manual_expire_at if provided
    if (($expire_date_type == 'manual' || $expire_date_type == 'end_of_day') && empty($manual_expire_at)) {
        $response['message'] = 'Manual expire date is required when expire_date_type is "' . $expire_date_type . '".';
        logMessage("ERROR: Manual expire date missing. Expire Date Type: $expire_date_type, Company ID: $company_id", 'redeem_user_share_points_enhanced');
        goto gotoExit;
    }

    // Validate date format if manual_expire_at is provided
    if (!empty($manual_expire_at)) {
        $dateCheck = strtotime($manual_expire_at);
        if ($dateCheck === false) {
            $response['message'] = 'Invalid expire date format. Please provide a valid date.';
            logMessage("ERROR: Invalid expire date format. Date: $manual_expire_at, Company ID: $company_id", 'redeem_user_share_points_enhanced');
            goto gotoExit;
        }

        // Check if date is in the past
        if ($dateCheck < time()) {
            $response['message'] = 'Expire date cannot be in the past.';
            logMessage("ERROR: Expire date in past. Date: $manual_expire_at, Company ID: $company_id", 'redeem_user_share_points_enhanced');
            goto gotoExit;
        }
    }

    // Get from user details
    $fromUserQuery = "SELECT id, redeem_role_id, name FROM redeem_user WHERE company_id = '" . $company_id . "' AND id = '" . $from_user_id . "' AND is_deleted = 'No'  LIMIT 1";
    $fromUserData = $ai_db->aiGetQuery($fromUserQuery);
    // echo "<br><br>L-107 ==> " . $fromUserQuery . "</br></br>";
    // echo "<br><br>L-106 ==> " . json_encode($fromUserData) . "</br></br>";
    // echo "<br><br>L-108 ==> " . json_encode($_REQUEST) . "</br></br>";
    // exit;

    if (is_array($fromUserData) && empty($fromUserData)) {
        // Request on web check this is super-admin and it's exits on team_person
        if ($isWebRequest) {
            // $fromUserData = $ai_db->aiGetDirectValue('team_person', 'id, role_id AS redeem_role_id, team_person_type_name AS name', "company_id = '" . $company_id . "'  AND id = '" . $from_user_id . "' AND status = 'Active' AND is_deleted = 'No'", true);
            // $fromUserData = $ai_db->aiGetDirectValue('team_person', 'id, role_id AS redeem_role_id, team_person_type_name AS name', "company_id = '" . $company_id . "'  AND id = '" . $from_user_id . "' AND status = 'Active' AND is_deleted = 'No'", false);

            // Get from user details
            $fromUserQuery = "SELECT id, role_id AS redeem_role_id, team_person_type_name, team_person_type_name AS name FROM team_person 
                    WHERE company_id = '" . $company_id . "' 
                    AND id = '" . $from_user_id . "' 
                    AND status = 'Active'
                    AND is_deleted = 'No' 
                    LIMIT 1";
            logMessage("INFO: From user query. " . $fromUserQuery, 'redeem_user_share_points_enhanced');
            $fromUserData = $ai_db->aiGetQuery($fromUserQuery);
        }

        if (is_array($fromUserData) && empty($fromUserData)) {
            $response['message'] = 'From user not found.';
            logMessage("ERROR: From user not found. Company ID: $company_id, From User ID: $from_user_id, Is Web Request: " . ($isWebRequest ? 'Yes' : 'No'), 'redeem_user_share_points_enhanced');
            goto gotoExit;
        }
    }

    $fromUserRoleId = $fromUserData[0]['redeem_role_id'];
    $fromUserName = $fromUserData[0]['name'];

    // Get from user role
    /** Web request check in company_role */
    $fromUserRoleName = '';
    if ($isWebRequest) {
        $fromUserRole = $ai_db->aiGetDirectValue("company_role", '*', " company_id = '" . $company_id . "' AND id = '" . $fromUserRoleId . "' AND status = 'Active' AND is_deleted = 'No'", false);

        if (!$fromUserRole) {

            $fromUserRole = $ai_db->aiGetDirectValue("redeem_roles", '*', " company_id = '" . $company_id . "' AND id = '" . $fromUserRoleId . "' AND is_deleted = 'No' AND status = 'Active'", false);
            if ($fromUserRole) {
                goto redeemRoleFound;
            }
            $response['message'] = 'From company user role not found.';
            logMessage("ERROR: From company user role not found. Company ID: $company_id, Role ID: $fromUserRoleId", 'redeem_user_share_points_enhanced');
            goto gotoExit;
        }

        redeemRoleFound:
        /** If User request on web and parent_id is 0, it's Super-Admin */
        $parentId = isset($fromUserRole['parent_id']) ? $fromUserRole['parent_id'] : null;
        if ($parentId == 0 || $parentId === '0' || $parentId === null) {
            $isSuperAdmin = true;
            $fromUserRoleName = 'Super-Admin';
        } else {
            $fromUserRoleName = isset($fromUserRole['name']) ? $fromUserRole['name'] : '';
        }
    } else {
        $fromUserRole = $ai_db->aiGetDirectValue("redeem_roles", '*', " company_id = '" . $company_id . "' AND id = '" . $fromUserRoleId . "' AND is_deleted = 'No' AND status = 'Active'", false);

        if (!$fromUserRole) {
            $response['message'] = 'From user role not found.';
            logMessage("ERROR: From user role not found. Company ID: $company_id, Role ID: $fromUserRoleId", 'redeem_user_share_points_enhanced');
            goto gotoExit;
        }

        $fromUserRoleName = isset($fromUserRole['name']) ? $fromUserRole['name'] : '';
    }
    // Check if from_user can share points
    $shareableRoles = ["Super-Admin", "Distributor", "Distributers", "Dealer", "Retailer"];
    if (!in_array($fromUserRoleName, $shareableRoles)) {
        // echo "<br><br>L-168 ==> " . $fromUserRoleName . "</br></br>"; exit;
        $response['message'] = 'You do not have permission to share points as "' . $fromUserRoleName . '". Only ' . implode(', ', $shareableRoles) . ' can share points.';
        logMessage("ERROR: Permission denied. From User Role: $fromUserRoleName, Company ID: $company_id, From User ID: $from_user_id", 'redeem_user_share_points_enhanced');
        goto gotoExit;
    }

    // Get to user details
    $toUserQuery = "SELECT id, redeem_role_id, name FROM redeem_user 
                WHERE company_id = '" . $company_id . "' 
                AND id = '" . $redeem_user_id . "' 
                AND is_deleted = 'No' 
                LIMIT 1";
    $toUserData = $ai_db->aiGetQuery($toUserQuery);


    if (empty($toUserData)) {
        $response['message'] = 'To user not found.';
        logMessage("ERROR: To user not found. Company ID: $company_id, To User ID: $redeem_user_id", 'redeem_user_share_points_enhanced');
        goto gotoExit;
    }

    $toUserRoleId = $toUserData[0]['redeem_role_id'];
    $toUserName = $toUserData[0]['name'];

    // Get to user role
    $toUserRole = $ai_db->aiGetDirectValue("redeem_roles", '*', " company_id = '" . $company_id . "' AND id = '" . $toUserRoleId . "' AND is_deleted = 'No' AND status = 'Active'", false);

    if (!$toUserRole) {
        $response['message'] = 'To user role not found.';
        logMessage("ERROR: To user role not found. Company ID: $company_id, To User Role ID: $toUserRoleId", 'redeem_user_share_points_enhanced');
        goto gotoExit;
    }

    $toUserRoleName = isset($toUserRole['name']) ? $toUserRole['name'] : '';
    // echo "<br><br>L-209 ==> " . $toUserRoleName . "</br></br>"; exit;

    // Check hierarchy (only for app requests, web requests are handled by admin)
    if (!$isWebRequest) {
        // Super-Admin can share to anyone
        if ($fromUserRoleName != 'Super-Admin') {
            // Check if to_user role is a child/descendant of from_user role
            $canShare = false;
            $toUserParentId = isset($toUserRole['parent_role_id']) ? $toUserRole['parent_role_id'] : null;

            // If to_user's role has parent_role_id = 0 or null, they can receive points from anyone (like Distributor and Partner)
            if (is_null($toUserParentId) || $toUserParentId == 0 || $toUserParentId === '0') {
                $canShare = true;
            } else {
                // If the to_user's parent_role_id is not null/0, check if this role is the lowest in the hierarchy (has highest sequence)
                // Check if this role's sequence is the highest (i.e., last in sequence DESC)
                $seqQuery = "SELECT id FROM redeem_roles WHERE company_id = '" . $company_id . "' AND is_deleted = 'No' AND status = 'Active' ORDER BY sequence DESC LIMIT 1";
                $lastRoleData = $ai_db->aiGetQuery($seqQuery);
                if (!empty($lastRoleData) && $lastRoleData[0]['id'] == $toUserRoleId) {
                    $canShare = true;
                }

                // Direct child check
                if ($toUserParentId == $fromUserRoleId) {
                    $canShare = true;
                } else {
                    // Check if to_user is a descendant (check parent chain)
                    $currentParentId = $toUserParentId;
                    $maxDepth = 10; // Prevent infinite loops
                    $depth = 0;

                    while ($currentParentId && $depth < $maxDepth) {
                        if ($currentParentId == $fromUserRoleId) {
                            $canShare = true;
                            break;
                        }
                        $parentRole = $ai_db->aiGetDirectValue("redeem_roles", '*', " company_id = '" . $company_id . "' AND id = '" . $currentParentId . "' AND is_deleted = 'No' AND status = 'Active'", false);
                        $currentParentId = isset($parentRole['parent_role_id']) ? $parentRole['parent_role_id'] : null;
                        $depth++;
                    }
                }
            }

            if (!$canShare) {
                $response['message'] = 'You cannot share points to ' . $toUserRoleName . '. You can only share points to roles below you in the hierarchy.';
                logMessage("ERROR: Hierarchy validation failed. From Role: $fromUserRoleName (ID: $fromUserRoleId), To Role: $toUserRoleName (ID: $toUserRoleId), Company ID: $company_id", 'redeem_user_share_points_enhanced');
                goto gotoExit;
            }
        }
    }

    // Use helper function to share points
    $shareResult = sharePoints($ai_db, $company_id, $from_user_id, $redeem_user_id, $points, $remarks, $request_on, $isSuperAdmin, $expire_date_type, $manual_expire_at);

    if (!$shareResult['success']) {
        $response['message'] = $shareResult['message'];
        logMessage("ERROR: sharePoints failed. " . json_encode($shareResult) . " | Company ID: $company_id, From User ID: $from_user_id, To User ID: $redeem_user_id, Points: $points", 'redeem_user_share_points_enhanced');
        goto gotoExit;
    }

    // Get updated user data for response
    $fromUserData = getFormattedRedeemUserData($ai_db, $company_id, null, $from_user_id);
    $toUserData = getFormattedRedeemUserData($ai_db, $company_id, null, $redeem_user_id);

    $response['statusCode'] = "200";
    $response['message'] = "Points shared successfully.";
    $response['data'] = array(
        'from_user' => $fromUserData,
        'to_user' => $toUserData,
        'points_shared' => $points,
        'expire_at' => isset($shareResult['expire_at']) ? $shareResult['expire_at'] : null,
        'expire_date_type' => isset($shareResult['expire_date_type']) ? $shareResult['expire_date_type'] : $expire_date_type,
        'notification' => isset($shareResult['notification']) ? $shareResult['notification'] : null
    );

    // Log successful operation
    logMessage("SUCCESS: Points shared successfully. Company ID: $company_id, From User ID: $from_user_id, To User ID: $redeem_user_id, Points: $points, Is Super Admin: " . ($isSuperAdmin ? 'Yes' : 'No'), 'redeem_user_share_points_enhanced');
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
    logMessage("EXCEPTION: " . $e->getMessage() . " | Stack Trace: " . $e->getTraceAsString() . " | Request: " . json_encode($_REQUEST), 'redeem_user_share_points_enhanced');
    if (!isset($response['data'])) {
        $response['data'] = (object)array();
    }
}

gotoExit:
// Log the API call and response
$logData = array(
    'api' => 'redeem_user_share_points_enhanced',
    'timestamp' => date('Y-m-d H:i:s'),
    'request' => array(
        'company_id' => isset($company_id) ? $company_id : null,
        'from_user_id' => isset($from_user_id) ? $from_user_id : null,
        'redeem_user_id' => isset($redeem_user_id) ? $redeem_user_id : null,
        'points' => isset($points) ? $points : null,
        'request_on' => isset($request_on) ? $request_on : null,
        'is_web_request' => isset($isWebRequest) ? $isWebRequest : false,
        'is_super_admin' => isset($isSuperAdmin) ? $isSuperAdmin : false
    ),
    'response' => array(
        'statusCode' => isset($response['statusCode']) ? $response['statusCode'] : '400',
        'message' => isset($response['message']) ? $response['message'] : 'Unknown error'
    )
);
$logMessage = json_encode($logData, JSON_PRETTY_PRINT);
logMessage($logMessage, 'redeem_user_share_points_enhanced');

if (!isset($response['data'])) {
    $response['data'] = (object)array();
}
setHttpStatusCodeFromResponse($response);
header("Content-Type:application/json");
echo json_encode($response);
exit;
