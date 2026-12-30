<?php
/**
 * API: Point Share Report (Madela + Share karyela points)
 * 
 * Login user ના મળેલા (credit) અને share કરેલા (debit) points નો report.
 * Filters: date_from, date_to, transaction_type, order_method (FIFO/LIFO), redeem_user_id, redeem_user_role_id
 */

include('../root/config.php');
include('apifunctions.php');

$response = array();
$response['statusCode'] = '400';
$response['message'] = 'Something went wrong';
$response['data'] = (object)array();

try {
    $company_id = isset($_REQUEST['company_id']) ? trim($_REQUEST['company_id']) : '';
    $login_user_id = isset($_REQUEST['login_user_id']) ? trim($_REQUEST['login_user_id']) : '';

    if (empty($company_id)) {
        $response['message'] = 'Company id is required';
        goto gotoExit;
    }

    if (empty($login_user_id)) {
        $response['message'] = 'Login user id is required';
        goto gotoExit;
    }

    // Validate login user exists
    $userCheck = $ai_db->aiGetQuery("SELECT id FROM redeem_user WHERE company_id = '" . (int)$company_id . "' AND id = '" . (int)$login_user_id . "' AND is_deleted = 'No' LIMIT 1");
    if (empty($userCheck)) {
        $response['message'] = 'User not found';
        goto gotoExit;
    }

    // Pagination
    $page = isset($_REQUEST['page']) && is_numeric($_REQUEST['page']) && $_REQUEST['page'] > 0 ? (int)$_REQUEST['page'] : 1;
    $per_page = isset($_REQUEST['per_page']) && is_numeric($_REQUEST['per_page']) && $_REQUEST['per_page'] > 0 ? (int)$_REQUEST['per_page'] : 20;
    $offset = ($page - 1) * $per_page;

    // Filters
    $date_from = isset($_REQUEST['date_from']) ? trim($_REQUEST['date_from']) : '';
    $date_to = isset($_REQUEST['date_to']) ? trim($_REQUEST['date_to']) : '';
    $transaction_type = isset($_REQUEST['transaction_type']) ? strtolower(trim($_REQUEST['transaction_type'])) : 'both';
    $order_method = isset($_REQUEST['order_method']) ? strtoupper(trim($_REQUEST['order_method'])) : 'FIFO';
    $redeem_user_id_filter = isset($_REQUEST['redeem_user_id']) ? (int)$_REQUEST['redeem_user_id'] : 0;
    $redeem_user_role_id_filter = isset($_REQUEST['redeem_user_role_id']) ? (int)$_REQUEST['redeem_user_role_id'] : 0;

    // Validate transaction_type
    if (!in_array($transaction_type, ['credit', 'debit', 'both'])) {
        $transaction_type = 'both';
    }

    // Validate order_method
    if (!in_array($order_method, ['FIFO', 'LIFO'])) {
        $order_method = 'FIFO';
    }

    $orderBy = ($order_method === 'LIFO') ? 'ORDER BY t.created_at DESC, t.id DESC' : 'ORDER BY t.created_at ASC, t.id ASC';

    // Build WHERE - login user's transactions: credit (receive) OR debit (share)
    $whereConditions = array();
    $whereConditions[] = "t.company_id = '" . (int)$company_id . "'";
    $whereConditions[] = "t.is_deleted = 'No'";

    if ($transaction_type === 'credit') {
        $whereConditions[] = "t.transaction_type = 'credit'";
        $whereConditions[] = "t.redeem_user_id = '" . (int)$login_user_id . "'";
    } elseif ($transaction_type === 'debit') {
        $whereConditions[] = "t.transaction_type = 'debit'";
        $whereConditions[] = "t.from_user_id = '" . (int)$login_user_id . "'";
    } else {
        $whereConditions[] = "((t.transaction_type = 'credit' AND t.redeem_user_id = '" . (int)$login_user_id . "') OR (t.transaction_type = 'debit' AND t.from_user_id = '" . (int)$login_user_id . "'))";
    }

    if (!empty($date_from)) {
        $date_from_formatted = date('Y-m-d', strtotime($date_from));
        $whereConditions[] = "DATE(t.created_at) >= '" . $date_from_formatted . "'";
    }
    if (!empty($date_to)) {
        $date_to_formatted = date('Y-m-d', strtotime($date_to));
        $whereConditions[] = "DATE(t.created_at) <= '" . $date_to_formatted . "'";
    }
    if ($redeem_user_id_filter > 0) {
        $whereConditions[] = "(t.redeem_user_id = '" . $redeem_user_id_filter . "' OR t.from_user_id = '" . $redeem_user_id_filter . "')";
    }
    if ($redeem_user_role_id_filter > 0) {
        $whereConditions[] = "(t.redeem_user_role_id = '" . $redeem_user_role_id_filter . "' OR t.from_user_role_id = '" . $redeem_user_role_id_filter . "')";
    }

    $whereClause = implode(' AND ', $whereConditions);

    // Count total
    $countQuery = "SELECT COUNT(*) as total FROM redeem_point_transactions t WHERE " . $whereClause;
    $countResult = $ai_db->aiGetQuery($countQuery);
    $totalRecords = isset($countResult[0]['total']) ? (int)$countResult[0]['total'] : 0;
    $totalPages = $per_page > 0 ? ceil($totalRecords / $per_page) : 0;

    // Fetch transactions with pagination
    $query = "SELECT t.* FROM redeem_point_transactions t 
              WHERE " . $whereClause . " " . $orderBy . " 
              LIMIT " . $per_page . " OFFSET " . $offset;
    $transactions = $ai_db->aiGetQuery($query);

    $report = array();
    $totalPointsReceived = 0;
    $totalPointsShared = 0;

    // Login user's city (for credit: receiver = login user, so city_name = his city)
    $loginUserCityName = '';
    $loginUserCityQuery = "SELECT u.city_id, c.city_name FROM redeem_user u 
        LEFT JOIN city c ON c.id = u.city_id 
        WHERE u.company_id = '" . (int)$company_id . "' AND u.id = '" . (int)$login_user_id . "' AND u.is_deleted = 'No' LIMIT 1";
    $loginUserCityResult = $ai_db->aiGetQuery($loginUserCityQuery);
    if (!empty($loginUserCityResult[0]['city_name'])) {
        $loginUserCityName = $loginUserCityResult[0]['city_name'];
    }

    if (!empty($transactions)) {
        foreach ($transactions as $t) {
            // Same parameters for all rows (credit & debit) - as per redeem_point_transactions.php response structure
            $row = array();
            $row['id'] = isset($t['id']) ? (string)$t['id'] : '';
            $row['transaction_type'] = isset($t['transaction_type']) ? $t['transaction_type'] : '';
            $row['date'] = !empty($t['created_at']) ? date('Y-m-d', strtotime($t['created_at'])) : '';
            $row['points'] = isset($t['points']) ? (string)(float)$t['points'] : '0';
            $row['expiry_date'] = '';
            if (!empty($t['expire_at']) && strtotime($t['expire_at'])) {
                $row['expiry_date'] = date('Y-m-d', strtotime($t['expire_at']));
            }
            $row['point_distribution'] = '';
            $row['from_user_id'] = '';
            $row['from_user_name'] = '';
            $row['from_user_role'] = '';
            $row['city_name'] = '';
            $row['to_user_id'] = '';
            $row['to_user_name'] = '';
            $row['to_user_role'] = '';

            if ($t['transaction_type'] === 'credit') {
                $totalPointsReceived += (float)$t['points'];
                $row['city_name'] = $loginUserCityName;
                if (empty($t['from_user_id']) || $t['from_user_id'] == 0) {
                    $row['point_distribution'] = 'Company Pass';
                } else {
                    $pointDistLabel = getPointDistributionLabel($ai_db, $company_id, $t, 'credit');
                    $row['point_distribution'] = $pointDistLabel['label'] ?? '';
                }
                // to_user_* remain empty for credit (receiver = login user)
            } else {
                $totalPointsShared += (float)$t['points'];
            }

            // Set transaction type based on user roles/rules
            if (
                isset($t['from_user_id']) && ((int)$t['from_user_id'] === (int)$login_user_id)
            ) {
                // If the logged in user is the sender, this is a debit (shared)
                $row['transaction_type'] = 'debit';
            } elseif (
                (isset($t['from_user_id']) && ((int)$t['from_user_id'] === 0)) &&
                (isset($t['redeem_user_id']) && ((int)$t['redeem_user_id'] === (int)$login_user_id))
            ) {
                // If company pass and receiver is the logged in user, this is a credit (received)
                $row['transaction_type'] = 'credit';
            }

            if($t['from_user_id'] > 0){
            $fromUserDetails = $ai_db->aiGetDirectValue("redeem_user", '*', " company_id = '" . (int)$company_id . "' AND id = '" . (int)$t['from_user_id'] . "' AND is_deleted = 'No'", false);
                $row['from_user_id'] = isset($t['from_user_id']) ? (string)$t['from_user_id'] : '';
                $row['from_user_name'] = isset($fromUserDetails['name']) ? $fromUserDetails['name'] : '';
                $row['from_user_role'] = isset($fromUserDetails['redeem_role_id']) ? $ai_db->aiGetDirectValue("redeem_roles", 'name', " company_id = '" . (int)$company_id . "' AND id = '" . $fromUserDetails['redeem_role_id'] . "' AND is_deleted = 'No'", false) : '';
            }else if($t['from_user_id'] == 0){
                $row['from_user_id'] = '0';
                $row['from_user_name'] = 'Company Pass';
                $row['from_user_role'] = '';
            }

            $redeemUserId = isset($t['redeem_user_id']) ? (int)$t['redeem_user_id'] : 0;
            $redeemUserRoleId = isset($t['redeem_user_role_id']) ? (int)$t['redeem_user_role_id'] : 0;
            
            $toUserDetails = getToUserDetailsByRedeemUserId($ai_db, $company_id, $redeemUserId, $redeemUserRoleId);
            $row['point_distribution'] = $toUserDetails['label'];
            $row['city_name'] = $toUserDetails['city_name'];
            $row['to_user_id'] = $redeemUserId > 0 ? (string)$redeemUserId : $t['redeem_user_id'];
            $row['to_user_name'] = $toUserDetails['to_user_name'];
            $row['to_user_role'] = $toUserDetails['to_user_role'];

            // $row['transaction_single'] = $t;

            $report[] = $row;
        }
    }

    // Summary - total points received and shared (with same date/role/user filters)
    $baseWhere = array();
    $baseWhere[] = "company_id = '" . (int)$company_id . "'";
    $baseWhere[] = "is_deleted = 'No'";
    if (!empty($date_from)) {
        $baseWhere[] = "DATE(created_at) >= '" . date('Y-m-d', strtotime($date_from)) . "'";
    }
    if (!empty($date_to)) {
        $baseWhere[] = "DATE(created_at) <= '" . date('Y-m-d', strtotime($date_to)) . "'";
    }
    if ($redeem_user_id_filter > 0) {
        $baseWhere[] = "(redeem_user_id = '" . $redeem_user_id_filter . "' OR from_user_id = '" . $redeem_user_id_filter . "')";
    }
    if ($redeem_user_role_id_filter > 0) {
        $baseWhere[] = "(redeem_user_role_id = '" . $redeem_user_role_id_filter . "' OR from_user_role_id = '" . $redeem_user_role_id_filter . "')";
    }
    $baseWhereStr = implode(' AND ', $baseWhere);

    $totalReceivedQuery = "SELECT COALESCE(SUM(CAST(points AS DECIMAL(10,2))), 0) as total 
        FROM redeem_point_transactions 
        WHERE " . $baseWhereStr . " AND transaction_type = 'credit' AND redeem_user_id = '" . (int)$login_user_id . "'";
    $totalSharedQuery = "SELECT COALESCE(SUM(CAST(points AS DECIMAL(10,2))), 0) as total 
        FROM redeem_point_transactions 
        WHERE " . $baseWhereStr . " AND transaction_type = 'debit' AND from_user_id = '" . (int)$login_user_id . "'";

    $receivedResult = $ai_db->aiGetQuery($totalReceivedQuery);
    $sharedResult = $ai_db->aiGetQuery($totalSharedQuery);
    
    $total_points_received = isset($receivedResult[0]['total']) ? (float)$receivedResult[0]['total'] : 0;
    $total_points_shared = isset($sharedResult[0]['total']) ? (float)$sharedResult[0]['total'] : 0;

    $response['statusCode'] = '200';
    $response['message'] = 'Report retrieved successfully';
    $response['data'] = array(
        'report' => $report,
        'summary' => array(
            'total_points_received' => (string)$total_points_received,
            'total_points_shared' => (string)$total_points_shared,
            'total_transactions' => (string)$totalRecords
        ),
        'filters_applied' => array(
            'date_from' => !empty($date_from) ? date('Y-m-d', strtotime($date_from)) : '',
            'date_to' => !empty($date_to) ? date('Y-m-d', strtotime($date_to)) : '',
            'transaction_type' => $transaction_type,
            'order_method' => $order_method
        )
    );
    $response['pagination'] = array(
        'current_page' => $page,
        'per_page' => $per_page,
        'total_records' => $totalRecords,
        'total_pages' => $totalPages,
        'has_next_page' => $page < $totalPages,
        'has_prev_page' => $page > 1
    );

} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
}

gotoExit:
if (!isset($response['data']) || !is_array($response['data'])) {
    $response['data'] = array(
        'report' => array(),
        'summary' => array('total_points_received' => '0', 'total_points_shared' => '0', 'total_transactions' => '0'),
        'filters_applied' => array()
    );
}
// Convert null to empty string for consistent JSON response
if (isset($response['data']) && is_array($response['data'])) {
    $response['data'] = convertNullToEmptyString($response['data']);
}
setHttpStatusCodeFromResponse($response);
header("Content-Type: application/json");
echo json_encode($response);
exit;

/**
 * Get point distribution label (Role: City - Name) for credit/debit
 */
function getPointDistributionLabel($ai_db, $company_id, $row, $type) {
    $result = array('label' => '', 'name' => '', 'role' => '', 'city' => '');
    $userId = null;
    $roleId = null;

    if ($type === 'credit') {
        $userId = isset($row['from_user_id']) ? (int)$row['from_user_id'] : 0;
        $roleId = isset($row['from_user_role_id']) ? (int)$row['from_user_role_id'] : 0;
    } else {
        $userId = isset($row['redeem_user_id']) ? (int)$row['redeem_user_id'] : 0;
        $roleId = isset($row['redeem_user_role_id']) ? (int)$row['redeem_user_role_id'] : 0;
    }

    if ($userId <= 0) {
        return $result;
    }

    $userQuery = "SELECT name, redeem_role_id, city_id FROM redeem_user 
        WHERE id = '" . $userId . "' AND company_id = '" . (int)$company_id . "' AND is_deleted = 'No' LIMIT 1";
    $userData = $ai_db->aiGetQuery($userQuery);
    
    if (empty($userData)) {
        $result['label'] = 'User #' . $userId;
        return $result;
    }

    $userName = $userData[0]['name'];
    $cityId = isset($userData[0]['city_id']) ? $userData[0]['city_id'] : 0;
    $roleIdUsed = !empty($roleId) ? $roleId : $userData[0]['redeem_role_id'];

    $roleName = '';
    if ($roleIdUsed) {
        $roleData = $ai_db->aiGetQuery("SELECT name FROM redeem_roles WHERE company_id = '" . (int)$company_id . "' AND id = '" . $roleIdUsed . "' AND is_deleted = 'No' LIMIT 1");
        $roleName = !empty($roleData[0]['name']) ? $roleData[0]['name'] : '';
    }

    $cityName = '';
    if ($cityId) {
        $cityData = $ai_db->aiGetQuery("SELECT city_name FROM city WHERE id = '" . (int)$cityId . "' LIMIT 1");
        $cityName = !empty($cityData[0]['city_name']) ? $cityData[0]['city_name'] : '';
    }

    $result['name'] = $userName;
    $result['role'] = $roleName;
    $result['city'] = $cityName;
    $result['label'] = ($roleName ? $roleName . ': ' : '') . ($cityName ? $cityName . ' - ' : '') . $userName;

    return $result;
}

/**
 * Get to_user details by redeem_user_id and redeem_user_role_id (for debit).
 * Same lookup as redeem_point_transactions.php: redeem_user by id + redeem_role_id, then role name and city.
 */
function getToUserDetailsByRedeemUserId($ai_db, $company_id, $redeem_user_id, $redeem_user_role_id) {
    $out = array('to_user_name' => '', 'to_user_role' => '', 'city_name' => '', 'label' => '');
    if ($redeem_user_id <= 0) {
        return $out;
    }
    $toUser = null;
    if (!empty($redeem_user_role_id)) {
        $toUser = $ai_db->aiGetDirectValue("redeem_user", '*', " company_id = '" . (int)$company_id . "' AND id = '" . (int)$redeem_user_id . "' AND redeem_role_id = '" . (int)$redeem_user_role_id . "' AND is_deleted = 'No'", false);
    }
    if (!$toUser) {
        $toUser = $ai_db->aiGetDirectValue("redeem_user", '*', " company_id = '" . (int)$company_id . "' AND id = '" . (int)$redeem_user_id . "' AND is_deleted = 'No'", false);
    }
    if (!$toUser || !is_array($toUser)) {
        $out['label'] = 'User #' . $redeem_user_id;
        return $out;
    }
    $out['to_user_name'] = isset($toUser['name']) ? $toUser['name'] : '';
    $cityId = isset($toUser['city_id']) ? (int)$toUser['city_id'] : 0;
    $roleIdUsed = ($redeem_user_role_id > 0) ? (int)$redeem_user_role_id : (isset($toUser['redeem_role_id']) ? (int)$toUser['redeem_role_id'] : 0);
    if ($roleIdUsed > 0) {
        $toRole = $ai_db->aiGetDirectValue("redeem_roles", 'name', " company_id = '" . (int)$company_id . "' AND id = '" . $roleIdUsed . "' AND is_deleted = 'No'", false);
        $out['to_user_role'] = $toRole ? $toRole : '';
    }
    if ($cityId > 0) {
        $cityName = $ai_db->aiGetDirectValue("city", "city_name", " id = '" . $cityId . "'", false);
        $out['city_name'] = $cityName ? $cityName : '';
    }
    $out['label'] = ($out['to_user_role'] ? $out['to_user_role'] . ': ' : '') . ($out['city_name'] ? $out['city_name'] . ' - ' : '') . $out['to_user_name'];
    return $out;
}
