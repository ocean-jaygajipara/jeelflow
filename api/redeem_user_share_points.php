<?php
/**
 * API: Point Sharing (Legacy - Consider using redeem_user_share_points_enhanced.php)
 * 
 * This file maintains backward compatibility but uses helper functions where possible.
 * For new implementations, use: api/redeem_user_share_points_enhanced.php
 * 
 * NOTE: This file still uses the old transaction logic. For FIFO-based deduction,
 * please use the enhanced version or update this file to use sharePoints() helper function.
 */
include('../root/config.php');
include('apifunctions.php');
// include('../helpers/redeem_point_helper.php'); // Include helper functions
include(SITE_URL.'helpers/redeem_point_helper.php'); // Include helper functions

$response = array();
$response['statusCode'] = '400';

try {
    extract($_REQUEST);
    $company_id = trim($_REQUEST['company_id']);

    if (empty($company_id)) {
        $response['message'] = 'Company id is required';
        goto gotoExit;
    }

    if (empty($from_user_id)) {
        $response['message'] = 'Login user field id required.';
        goto gotoExit;
    }

    if (empty($transaction_type)) {
        $response['message'] = 'Transaction type required.';
        goto gotoExit;
    }

    if (empty($redeem_user_role_id)) {
        $response['message'] = 'Redeem user role field required.';
        goto gotoExit;
    }
    if (empty($redeem_user_id)) {
        $response['message'] = 'Redeem user id field required.';
        goto gotoExit;
    }
    if (empty($points)) {
        $response['message'] = 'Points field required.';
        goto gotoExit;
    }
    
    // Validate points - must be greater than 0
    $points = (float)$points;
    if ($points <= 0) {
        $response['statusCode'] = '400';
        $response['message'] = 'Points must be greater than 0.';
        goto gotoExit;
    }

    $request_on = isset($request_on) ? strtolower($request_on) : (isset($_REQUEST['request_on']) ? strtolower($_REQUEST['request_on']) : 'app');
    $isWebRequest = ($request_on == "web");

    $fromUserRole = null;
    $fromUserRoleName = '';

    if (!$isWebRequest) {

        if (empty($from_user_role_id)) {
            $response['message'] = 'From user role field required.';
            goto gotoExit;
        }
        if (empty($from_user_id)) {
            $response['message'] = 'From user field id required.';
            goto gotoExit;
        }

        $fromUserRole = $ai_db->aiGetDirectValue("redeem_roles", '*', " company_id = '" . $company_id . "' AND id = '" . $from_user_role_id . "' AND is_deleted = 'No'", false);
        $fromUserRoleName = isset($fromUserRole['name']) ? $fromUserRole['name'] : '';

        // Check if from_user can share points (must be Distributor, Dealer, or Retailer)
        if (!$fromUserRole) {
            $response['message'] = 'Invalid from user role.';
            goto gotoExit;
        }

        $validRoles = ["Super-Admin", "Distributor", "Dealer", "Retailer"];
        if (!in_array($fromUserRoleName, $validRoles)) {
            $response['message'] = 'You have not permission to share points. Only ' . implode(', ', $validRoles) . ' can share points.';
            goto gotoExit;
        }
    }

    // Check hierarchy - verify that to_user role is a child/descendant of from_user role (only for app/mobile requests)
    $toUserRole = $ai_db->aiGetDirectValue("redeem_roles", '*', " company_id = '" . $company_id . "' AND id = '" . $redeem_user_role_id . "' AND is_deleted = 'No'", false);
    if (!$toUserRole) {
        $response['message'] = 'Invalid to user role.';
        goto gotoExit;
    }

    if (!$isWebRequest) {
        // Super-Admin can share to anyone
        if ($fromUserRoleName != 'Super-Admin') {
            // Check if to_user role is a valid child of from_user role
            $canShare = false;
            $toUserParentId = isset($toUserRole['parent_role_id']) ? $toUserRole['parent_role_id'] : null;

            // Direct child check
            if ($toUserParentId == $from_user_role_id) {
                $canShare = true;
            } else {
                // Check if to_user is a descendant (check parent chain)
                $currentParentId = $toUserParentId;
                $maxDepth = 10; // Prevent infinite loops
                $depth = 0;

                while ($currentParentId && $depth < $maxDepth) {
                    if ($currentParentId == $from_user_role_id) {
                        $canShare = true;
                        break;
                    }
                    $parentRole = $ai_db->aiGetDirectValue("redeem_roles", '*', " company_id = '" . $company_id . "' AND id = '" . $currentParentId . "' AND is_deleted = 'No'", false);
                    $currentParentId = isset($parentRole['parent_role_id']) ? $parentRole['parent_role_id'] : null;
                    $depth++;
                }
            }

            if (!$canShare) {
                $toUserRoleName = isset($toUserRole['name']) ? $toUserRole['name'] : 'Unknown';
                $response['message'] = 'You cannot share points to ' . $toUserRoleName . '. You can only share points to roles below you in the hierarchy.';
                goto gotoExit;
            }
        }
    }

    if (isset($from_user_id)) {

        /**  */
        // print_r($_REQUEST);
        // exit;
        // Check if Super-Admin for web requests
        $isSuperAdmin = false;
        if ($isWebRequest) {
            // Check if from_user is in team_person and has parent_id = 0 in company_role
            $teamPersonQuery = "SELECT tp.role_id, cr.parent_id 
                               FROM team_person tp
                               LEFT JOIN company_role cr ON tp.role_id = cr.id
                               WHERE tp.company_id = '" . $company_id . "' 
                               AND tp.id = '" . $from_user_id . "' 
                               AND tp.status = 'Active'
                               AND tp.is_deleted = 'No' 
                               LIMIT 1";
            $teamPersonData = $ai_db->aiGetQuery($teamPersonQuery);
            if (!empty($teamPersonData)) {
                $parentId = isset($teamPersonData[0]['parent_id']) ? $teamPersonData[0]['parent_id'] : null;
                if ($parentId == 0 || $parentId === '0' || $parentId === null) {
                    $isSuperAdmin = true;
                }
            }
        }

        $queryFelds = "INSERT INTO `redeem_point_transactions` SET created_at = '" . date('Y-m-d h:i:s') . "' ";
        $queryFelds .= ", request_from ='".$request_on."'";
        $queryFelds .= ", company_id ='" . $company_id . "'";
        
        if(!$isWebRequest){
            $queryFelds .= ", created_by_id ='" . $from_user_id . "'";
            if (isset($from_user_role_id)) $queryFelds .= ", from_user_role_id ='" . $from_user_role_id . "'";
            if (isset($from_user_id)) $queryFelds .= ", from_user_id ='" . $from_user_id . "'";
        } else {
            // For web requests, set to NULL if Super-Admin, otherwise use provided values
            if ($isSuperAdmin) {
                $queryFelds .= ", from_user_id = 0";
                $queryFelds .= ", from_user_role_id = NULL";
                $queryFelds .= ", created_by_id = NULL";
            } else {
                // For non-Super-Admin web requests, you might want to set these
                // Currently leaving them NULL as per original logic
            }
        }

        if (isset($transaction_type)) $queryFelds .= ", transaction_type ='" . $transaction_type . "'";


        if (isset($redeem_user_role_id)) $queryFelds .= ", redeem_user_role_id ='" . $redeem_user_role_id . "'";
        if (isset($redeem_user_id)) $queryFelds .= ", redeem_user_id ='" . $redeem_user_id . "'";

        if (isset($points)) $queryFelds .= ", points ='" . $points . "'";
        if (isset($remarks)) $queryFelds .= ", remarks ='" . addslashes($remarks) . "'";


        /** From User Debit Point - Check available points (excluding expired) */
        if (!$isWebRequest) {
            // Use helper function to calculate available points
            $availablePoints = calculateAvailablePoints($ai_db, $company_id, $from_user_id);
            
            $whereCondition = " company_id = '" . $company_id . "' AND id = '" . $from_user_id . "' AND  redeem_role_id = '" . $from_user_role_id . "'";
            $fromUserCurrentPoint = $ai_db->aiGetDirectValue("redeem_user", "current_point", $whereCondition, false);
            $fromUserCurrentPoint = (int)$fromUserCurrentPoint;

            if ($transaction_type == "credit") {
                // Check if user has enough available (non-expired) points
                if ($availablePoints < (int)$points) {
                    $response['statusCode'] = '400';
                    $response['message'] = 'You don\'t have enough available points to complete this transfer. Available points: ' . $availablePoints . '. Please check your current point balance and try again.';
                    goto gotoExit;
                }
                $fromUserCurrentPoint = (int)$fromUserCurrentPoint - (int)$points;
            } else if ($transaction_type == "debit") {
                // For debit, also check available points
                if ($availablePoints < (int)$points) {
                    $response['statusCode'] = '400';
                    $response['message'] = 'You don\'t have enough available points to complete this transfer. Available points: ' . $availablePoints . '. Please check your current point balance and try again.';
                    goto gotoExit;
                }
                $fromUserCurrentPoint = (int)$fromUserCurrentPoint - (int)$points;
                if ($fromUserCurrentPoint < 0) {
                    $response['statusCode'] = '400';
                    $response['message'] = 'You don\'t have enough points to complete this transfer. Please check your current point balance and try again.';
                    goto gotoExit;
                }
            }
            $fromUserCurrentPointUpdateQuery = "UPDATE redeem_user SET current_point = '" . $fromUserCurrentPoint . "' WHERE $whereCondition";
            $ai_db->aiQuery($fromUserCurrentPointUpdateQuery);
            $queryFelds .= ", from_user_current_points ='" . $fromUserCurrentPoint . "'";
        }


        /** Update Current point on redeem_user table */
        $whereCondition = " company_id = '" . $company_id . "' AND id = '" . $redeem_user_id . "' AND  redeem_role_id = '" . $redeem_user_role_id . "'";
        $redeemUserCurrentPoint = $ai_db->aiGetDirectValue("redeem_user", "current_point", $whereCondition, false);
        $redeemUserCurrentPoint = (int)$redeemUserCurrentPoint;
        if ($transaction_type == "credit") {
            $redeemUserCurrentPoint = $redeemUserCurrentPoint + (int)$points;
            $remarks .= " <br> $from_user_id " . $transaction_type . " point to " . $redeem_user_id;
        } else if ($transaction_type == "debit") {
            $redeemUserCurrentPoint = $redeemUserCurrentPoint - (int)$points;
            if ($redeemUserCurrentPoint < 0) {
                $response['statusCode'] = '400';
                $response['message'] = 'You don\'t have enough points to complete this transfer. Please check your current point balance and try again.';
                goto gotoExit;
            }
            $remarks .= " <br> $from_user_id " . $transaction_type . " point to " . $redeem_user_id;
        }
        $redeemUserCurrentPointUpdateQuery = "UPDATE redeem_user SET current_point = '" . $redeemUserCurrentPoint . "' WHERE $whereCondition";
        $ai_db->aiQuery($redeemUserCurrentPointUpdateQuery);
        $queryFelds .= ", redeem_user_current_points ='" . $redeemUserCurrentPoint . "'";

        // Set expiration date based on role type
        $toUserRoleName = isset($toUserRole['name']) ? $toUserRole['name'] : '';
        $chainRoles = ["Distributor", "Dealer", "Retailer"];

        if (in_array($toUserRoleName, $chainRoles)) {
            // Chain roles (Distributor, Dealer, Retailer) - use chain_point_expire_day
            $expire_day = RedeemSetting::getValue($ai_db, $company_id, 'chain_point_expire_day', 0);
            $expire_day = (int)$expire_day;
            if ($expire_day > 0) {
                $date = new DateTime();
                $date->modify('+' . $expire_day . ' days');
                $queryFelds .= ", expire_at ='" . $date->format('Y-m-d h:i:s') . "'";
            }
        } else if ($toUserRoleName == "Partner") {
            // Partner role - use partner_point_expire_day
            $expire_day = RedeemSetting::getValue($ai_db, $company_id, 'partner_point_expire_day', 0);
            $expire_day = (int)$expire_day;
            if ($expire_day > 0) {
                $date = new DateTime();
                $date->modify('+' . $expire_day . ' days');
                $queryFelds .= ", expire_at ='" . $date->format('Y-m-d h:i:s') . "'";
            }
        }
        // echo "\n\n".$fromUserCurrentPointUpdateQuery;
        // echo "\n\n".$redeemUserCurrentPointUpdateQuery;
        // echo "\n\n" . $queryFelds;
        // exit;

        $ai_db->aiQuery($queryFelds);

        // Get updated user data for response
        $fromUserData = getFormattedRedeemUserData($ai_db, $company_id, null, $from_user_id);
        $toUserData = getFormattedRedeemUserData($ai_db, $company_id, null, $redeem_user_id);

        $response['statusCode'] = "200";
        $response['message'] = "Points $transaction_type successfully.";
        $response['data'] = array(
            'from_user' => $fromUserData,
            'to_user' => $toUserData
        );
        goto gotoExit;
    } else {
        $response['message'] = 'Login user field id required.';
        goto gotoExit;
    }
    goto gotoExit;
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
    if (!isset($response['data'])) {
        $response['data'] = (object)array();
    }
}

gotoExit:
if (!isset($response['data'])) {
    $response['data'] = (object)array();
}
setHttpStatusCodeFromResponse($response);
header("Content-Type:application/json");
echo json_encode($response);
exit;
