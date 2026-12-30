<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
$response['statusCode'] = '400';
$response['message'] = 'Something went wrong';
$response['data'] = [];

try {
    extract($_REQUEST);
    
    // Required field
    $company_id = isset($_REQUEST['company_id']) ? trim($_REQUEST['company_id']) : '';
    
    if (empty($company_id)) {
        $response['message'] = 'Company id is required';
        goto gotoExit;
    }

    if (empty($from_user_id)) {
        $response['message'] = 'Login User id is required';
        goto gotoExit;
    }

    if (empty($from_user_role_id)) {
        $response['message'] = 'Login user role id is required';
        goto gotoExit;
    }
    
    // Pagination parameters
    $page = isset($_REQUEST['page']) && is_numeric($_REQUEST['page']) && $_REQUEST['page'] > 0 ? (int)$_REQUEST['page'] : 1;
    $per_page = isset($_REQUEST['per_page']) && is_numeric($_REQUEST['per_page']) && $_REQUEST['per_page'] > 0 ? (int)$_REQUEST['per_page'] : 10;
    $offset = ($page - 1) * $per_page;
    
    // Filter parameters
    $from_user_role_id = isset($_REQUEST['from_user_role_id']) ? trim($_REQUEST['from_user_role_id']) : '';
    $from_user_id = isset($_REQUEST['from_user_id']) ? trim($_REQUEST['from_user_id']) : '';
    $transaction_type = isset($_REQUEST['transaction_type']) ? trim($_REQUEST['transaction_type']) : '';
    $redeem_user_id = isset($_REQUEST['redeem_user_id']) ? trim($_REQUEST['redeem_user_id']) : '';
    $redeem_user_role_id = isset($_REQUEST['redeem_user_role_id']) ? trim($_REQUEST['redeem_user_role_id']) : '';
    
    // Date filters
    $year = isset($_REQUEST['year']) ? trim($_REQUEST['year']) : '';
    $month = isset($_REQUEST['month']) ? trim($_REQUEST['month']) : '';
    $date_from = isset($_REQUEST['date_from']) ? trim($_REQUEST['date_from']) : '';
    $date_to = isset($_REQUEST['date_to']) ? trim($_REQUEST['date_to']) : '';
    
    // Build WHERE clause
    $whereConditions = array();
    $whereConditions[] = "company_id = '" . $company_id . "'";
    $whereConditions[] = "is_deleted = 'No'";
    
    // // Filter by from_user_role_id
    // if (!empty($from_user_role_id)) {
    //     $whereConditions[] = "from_user_role_id = '" . $from_user_role_id . "'";
    // }
    
    // // Filter by from_user_id
    // if (!empty($from_user_id)) {
    //     $whereConditions[] = "from_user_id = '" . $from_user_id . "'";
    // }
    
    // Filter by transaction_type
    if (!empty($transaction_type)) {
        $whereConditions[] = "transaction_type = '" . $transaction_type . "'";
    }
    
    // Filter by redeem_user_id
    if (!empty($redeem_user_id)) {
        $whereConditions[] = "redeem_user_id = '" . $redeem_user_id . "'";
    }
    
    // Filter by redeem_user_role_id
    if (!empty($redeem_user_role_id)) {
        $whereConditions[] = "redeem_user_role_id = '" . $redeem_user_role_id . "'";
    }
    
    // Filter by date_from
    if (!empty($date_from)) {
        $date_from_formatted = date('Y-m-d', strtotime($date_from));
        $whereConditions[] = "DATE(created_at) >= '" . $date_from_formatted . "'";
    }
    
    // Filter by date_to
    if (!empty($date_to)) {
        $date_to_formatted = date('Y-m-d', strtotime($date_to));
        $whereConditions[] = "DATE(created_at) <= '" . $date_to_formatted . "'";
    }
    
    $whereClause = implode(' AND ', $whereConditions);
    
    if (!empty($from_user_role_id) || !empty($from_user_id)) {
        $whereClause .= " AND ((redeem_user_id = '" . $from_user_id . "' AND redeem_user_role_id = '" . $from_user_role_id . "') OR (from_user_id = '" . $from_user_id . "' AND from_user_role_id = '" . $from_user_role_id . "'))";
    }
    // Get total count for pagination
    $countQuery = "SELECT COUNT(*) as total FROM `redeem_point_transactions` WHERE " . $whereClause;
    $countResult = $ai_db->aiGetQuery($countQuery);
    $totalRecords = isset($countResult[0]['total']) ? (int)$countResult[0]['total'] : 0;
    $totalPages = $per_page > 0 ? ceil($totalRecords / $per_page) : 0;
    
    // Get paginated data
    $query = "SELECT * FROM `redeem_point_transactions` WHERE " . $whereClause . " ORDER BY created_at DESC, id DESC LIMIT " . $per_page . " OFFSET " . $offset;
    $transactions = $ai_db->aiGetQuery($query);
    
    $arr = [];
    
    if (count($transactions) > 0) {
        foreach ($transactions as $transaction) {
            // Get from user details if available
            $fromUserName = '';
            $fromUserMobile = '';
            if (!empty($transaction['from_user_id']) && !empty($transaction['from_user_role_id'])) {
                $fromUser = $ai_db->aiGetDirectValue("redeem_user", '*', " company_id = '" . $company_id . "' AND id = '" . $transaction['from_user_id'] . "' AND redeem_role_id = '" . $transaction['from_user_role_id'] . "' AND is_deleted = 'No'", false);
                if ($fromUser) {
                    $fromUserName = isset($fromUser['name']) ? $fromUser['name'] : '';
                    $fromUserMobile = isset($fromUser['mobile_no']) ? $fromUser['mobile_no'] : '';
                }
            }
            
            // Get to user (redeem_user) details if available
            $toUserName = '';
            $toUserMobile = '';
            if (!empty($transaction['redeem_user_id']) && !empty($transaction['redeem_user_role_id'])) {
                $toUser = $ai_db->aiGetDirectValue("redeem_user", '*', " company_id = '" . $company_id . "' AND id = '" . $transaction['redeem_user_id'] . "' AND redeem_role_id = '" . $transaction['redeem_user_role_id'] . "' AND is_deleted = 'No'", false);
                if ($toUser) {
                    $toUserName = isset($toUser['name']) ? $toUser['name'] : '';
                    $toUserMobile = isset($toUser['mobile_no']) ? $toUser['mobile_no'] : '';
                }
            }
            
            // Get role names
            $fromRoleName = '';
            if (!empty($transaction['from_user_role_id'])) {
                $fromRole = $ai_db->aiGetDirectValue("redeem_roles", 'name', " company_id = '" . $company_id . "' AND id = '" . $transaction['from_user_role_id'] . "' AND is_deleted = 'No'", false);
                $fromRoleName = $fromRole ? $fromRole : '';
            }
            
            $toRoleName = '';
            if (!empty($transaction['redeem_user_role_id'])) {
                $toRole = $ai_db->aiGetDirectValue("redeem_roles", 'name', " company_id = '" . $company_id . "' AND id = '" . $transaction['redeem_user_role_id'] . "' AND is_deleted = 'No'", false);
                $toRoleName = $toRole ? $toRole : '';
            }
            
            $makeArr = array(
                'id' => $transaction['id'],
                'company_id' => $transaction['company_id'],
                'from_user_role_id' => isset($transaction['from_user_role_id']) ? $transaction['from_user_role_id'] : null,
                'from_user_role_name' => $fromRoleName,
                'from_user_id' => isset($transaction['from_user_id']) ? $transaction['from_user_id'] : null,
                'from_user_name' => $fromUserName,
                'from_user_mobile' => $fromUserMobile,
                'from_user_current_points' => isset($transaction['from_user_current_points']) ? $transaction['from_user_current_points'] : null,
                'redeem_user_role_id' => isset($transaction['redeem_user_role_id']) ? $transaction['redeem_user_role_id'] : null,
                'redeem_user_role_name' => $toRoleName,
                'redeem_user_id' => isset($transaction['redeem_user_id']) ? $transaction['redeem_user_id'] : null,
                'redeem_user_name' => $toUserName,
                'redeem_user_mobile' => $toUserMobile,
                'redeem_user_current_points' => isset($transaction['redeem_user_current_points']) ? $transaction['redeem_user_current_points'] : null,
                'transaction_type' => isset($transaction['transaction_type']) ? $transaction['transaction_type'] : '',
                'points' => isset($transaction['points']) ? (float)$transaction['points']."" : 0+"",
                'remarks' => isset($transaction['remarks']) ? $transaction['remarks'] : '',
                'expire_at' => isset($transaction['expire_at']) ? $transaction['expire_at'] : null,
                'request_from' => isset($transaction['request_from']) ? $transaction['request_from'] : '',
                'created_at' => isset($transaction['created_at']) ? $transaction['created_at'] : '',
                'created_by_id' => isset($transaction['created_by_id']) ? $transaction['created_by_id'] : null,
            );
            if($from_user_id == $transaction['from_user_id']){
                $makeArr['transaction_from_type'] = 'debit';
            }
            if($from_user_id == $transaction['redeem_user_id']){
                $makeArr['transaction_from_type'] = 'credit';
                
            }
            $arr[] = $makeArr;
        }
    }
    
    // Get year-wise total redeem points (debit transactions)
    // Apply same filters for year-wise calculation
    $yearWiseWhereConditions = array();
    $yearWiseWhereConditions[] = "company_id = '" . $company_id . "'";
    $yearWiseWhereConditions[] = "is_deleted = 'No'";
    $yearWiseWhereConditions[] = "transaction_type = 'debit'";
    
    // Apply user filters if set
    if (!empty($redeem_user_id)) {
        $yearWiseWhereConditions[] = "redeem_user_id = '" . $redeem_user_id . "'";
    }
    if (!empty($redeem_user_role_id)) {
        $yearWiseWhereConditions[] = "redeem_user_role_id = '" . $redeem_user_role_id . "'";
    }
    if (!empty($from_user_role_id) || !empty($from_user_id)) {
        $yearWiseWhereClause = implode(' AND ', $yearWiseWhereConditions);
        $yearWiseWhereClause .= " AND ((redeem_user_id = '" . $from_user_id . "' AND redeem_user_role_id = '" . $from_user_role_id . "') OR (from_user_id = '" . $from_user_id . "' AND from_user_role_id = '" . $from_user_role_id . "'))";
    } else {
        $yearWiseWhereClause = implode(' AND ', $yearWiseWhereConditions);
    }
    
    // Apply date filters if set
    if (!empty($date_from)) {
        $date_from_formatted = date('Y-m-d', strtotime($date_from));
        $yearWiseWhereClause .= " AND DATE(created_at) >= '" . $date_from_formatted . "'";
    }
    if (!empty($date_to)) {
        $date_to_formatted = date('Y-m-d', strtotime($date_to));
        $yearWiseWhereClause .= " AND DATE(created_at) <= '" . $date_to_formatted . "'";
    }
    
    $yearWiseRedeemQuery = "SELECT 
        YEAR(created_at) as year,
        SUM(CAST(points AS DECIMAL(10,2))) as total_redeem_points
        FROM `redeem_point_transactions` 
        WHERE " . $yearWiseWhereClause . "
        GROUP BY YEAR(created_at)
        ORDER BY year DESC";
    
    $yearWiseRedeemResult = $ai_db->aiGetQuery($yearWiseRedeemQuery);
    $yearWiseRedeem = array();
    if (count($yearWiseRedeemResult) > 0) {
        foreach ($yearWiseRedeemResult as $yearData) {
            $yearWiseRedeem[] = array(
                'year' => isset($yearData['year']) ? (int)$yearData['year']."" : "0",
                'total_redeem_points' => isset($yearData['total_redeem_points']) ? (float)$yearData['total_redeem_points']."" : "0"
            );
        }
    }
    
    // Calculate overall total redeem points
    $totalRedeemQuery = "SELECT SUM(CAST(points AS DECIMAL(10,2))) as total_redeem_points
        FROM `redeem_point_transactions` 
        WHERE " . $yearWiseWhereClause;
    $totalRedeemResult = $ai_db->aiGetQuery($totalRedeemQuery);
    $totalRedeemPoints = isset($totalRedeemResult[0]['total_redeem_points']) ? (float)$totalRedeemResult[0]['total_redeem_points'] : 0;
    
    $response['statusCode'] = "200";
    $response['message'] = "Point transactions retrieved successfully";
    $response['data'] = $arr;
    $response['pagination'] = array(
        'current_page' => $page,
        'per_page' => $per_page,
        'total_records' => $totalRecords,
        'total_pages' => $totalPages,
        'has_next_page' => $page < $totalPages,
        'has_prev_page' => $page > 1
    );
    $response['total_redeem'] = array(
        'total_redeem_points' => $totalRedeemPoints."",
        'year_wise' => $yearWiseRedeem
    );
    
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
    if (!isset($response['data'])) {
        $response['data'] = [];
    }
}

gotoExit:
if (!isset($response['data'])) {
    $response['data'] = [];
}
setHttpStatusCodeFromResponse($response);
header("Content-Type:application/json");
echo json_encode($response);
exit;

