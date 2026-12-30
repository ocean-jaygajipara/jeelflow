<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
$response['statusCode'] = '400';
$response['message'] = 'Something went wrong';
$response['data'] = [];

try {
    extract($_REQUEST);
    
    // Required fields
    $company_id = isset($_REQUEST['company_id']) ? trim($_REQUEST['company_id']) : '';
    $user_id = isset($_REQUEST['login_user_id']) ? trim($_REQUEST['login_user_id']) : '';
    
    if (empty($company_id)) {
        $response['message'] = 'Company id is required';
        goto gotoExit;
    }
    
    if (empty($user_id)) {
        $response['message'] = 'User id is required';
        goto gotoExit;
    }
    
    // Get requesting user details to get their state_id
    $requestingUser = $ai_db->aiGetDirectValue("redeem_user", '*', " company_id = '" . $company_id . "' AND id = '" . $user_id . "' AND is_deleted = 'No'", false);
    
    if (!$requestingUser) {
        $response['message'] = 'Requesting user not found';
        goto gotoExit;
    }

    $requestingUserStateId = isset($requestingUser['state_id']) ? $requestingUser['state_id'] : null;
    $requestingUserRoleId = isset($requestingUser['redeem_role_id']) ? $requestingUser['redeem_role_id'] : null;
    
    if (empty($requestingUserStateId)) {
        $response['message'] = 'Requesting user state is not set. Please update your profile with state information.';
        goto gotoExit;
    }
    
    if (empty($requestingUserRoleId)) {
        $response['message'] = 'Requesting user role is not set.';
        goto gotoExit;
    }
    
    // Get current user's role details
    $currentUserRole = $ai_db->aiGetDirectValue("redeem_roles", '*', " company_id = '" . $company_id . "' AND id = '" . $requestingUserRoleId . "' AND is_deleted = 'No' AND status = 'Active'", false);
    
    if (!$currentUserRole) {
        $response['message'] = 'Requesting user role not found.';
        goto gotoExit;
    }
    
    $currentRoleSequence = isset($currentUserRole['sequence']) ? (int)$currentUserRole['sequence'] : 0;
    
    // Get all roles to find child/descendant roles
    $allRolesQuery = "SELECT * FROM `redeem_roles` WHERE company_id = '" . $company_id . "' AND status = 'Active' AND is_deleted = 'No'";
    $allRoles = $ai_db->aiGetQuery($allRolesQuery);
    
    // Find all descendant/child role IDs (roles below current user in hierarchy)
    $childRoleIds = array();
    
    // Function to find all descendants recursively
    $findDescendants = function($parentId, $allRoles, &$descendantIds) use (&$findDescendants) {
        foreach ($allRoles as $role) {
            if (isset($role['parent_role_id']) && $role['parent_role_id'] == $parentId) {
                $descendantIds[] = (int)$role['id'];
                $findDescendants($role['id'], $allRoles, $descendantIds);
            }
        }
    };
    
    // Find all child roles (descendants) of current user's role
    $findDescendants($requestingUserRoleId, $allRoles, $childRoleIds);
    
    // Also include roles with higher sequence (lower in hierarchy) that don't have parent_role_id set
    // This handles cases where roles might be organized by sequence alone
    foreach ($allRoles as $role) {
        $roleSequence = isset($role['sequence']) ? (int)$role['sequence'] : 0;
        $roleParentId = isset($role['parent_role_id']) ? $role['parent_role_id'] : null;
        
        // Include roles with higher sequence (lower in hierarchy) and no parent or null parent
        if ($roleSequence > $currentRoleSequence && ($roleParentId === null || empty($roleParentId))) {
            if (!in_array((int)$role['id'], $childRoleIds) && (int)$role['id'] != (int)$requestingUserRoleId) {
                $childRoleIds[] = (int)$role['id'];
            }
        }
    }
    
    // Remove duplicates and exclude current user's role
    $childRoleIds = array_unique($childRoleIds);
    $childRoleIds = array_filter($childRoleIds, function($id) use ($requestingUserRoleId) {
        return $id != (int)$requestingUserRoleId;
    });
    
    if (empty($childRoleIds)) {
        $response['statusCode'] = '200';
        $response['message'] = 'No child roles found below your role in the hierarchy.';
        $response['data'] = [];
        $response['pagination'] = array(
            'current_page' => '1',
            'per_page' => '10',
            'total_records' => '0',
            'total_pages' => '0',
            'has_next_page' => '0',
            'has_prev_page' => '0'
        );
        goto gotoExit;
    }
    
    // Pagination parameters
    $page = isset($_REQUEST['page']) && is_numeric($_REQUEST['page']) && $_REQUEST['page'] > 0 ? (int)$_REQUEST['page'] : 1;
    $per_page = isset($_REQUEST['per_page']) && is_numeric($_REQUEST['per_page']) && $_REQUEST['per_page'] > 0 ? (int)$_REQUEST['per_page'] : 10;
    $offset = ($page - 1) * $per_page;
    
    // Search parameter
    $search = isset($_REQUEST['search']) ? trim($_REQUEST['search']) : '';
    
    // Optional redeem_role_id filter parameter
    $filterRoleId = isset($_REQUEST['redeem_role_id']) && !empty($_REQUEST['redeem_role_id']) ? trim($_REQUEST['redeem_role_id']) : '';
    
    // Validate filterRoleId if provided - must be one of the child role IDs
    if (!empty($filterRoleId)) {
        $filterRoleIdInt = (int)$filterRoleId;
        if (!in_array($filterRoleIdInt, $childRoleIds)) {
            $response['statusCode'] = '400';
            $response['message'] = 'Invalid redeem_role_id. You can only filter by roles below your role in the hierarchy.';
            goto gotoExit;
        }
    }
    
    // Build WHERE clause for reuse
    $whereClause = "ru.company_id = '" . $company_id . "'
        AND ru.id != '" . $user_id . "'
        AND ru.state_id = '" . $requestingUserStateId . "'
        AND ru.redeem_role_id IN (" . implode(',', $childRoleIds) . ")
        AND ru.is_deleted = 'No'
        AND ru.status = 'Active'
        AND rr.is_deleted = 'No'
        AND rr.status = 'Active'";
    
    // Add search filter if provided
    if (!empty($search)) {
        // Escape search string for security (using global connection)
        global $ai_conn;
        $searchEscaped = mysqli_real_escape_string($ai_conn, $search);
        $whereClause .= " AND (
            ru.name LIKE '%" . $searchEscaped . "%' 
            OR ru.mobile_no LIKE '%" . $searchEscaped . "%' 
            OR ru.email LIKE '%" . $searchEscaped . "%' 
            OR ru.aadhar_number LIKE '%" . $searchEscaped . "%'
        )";
    }
    
    // Add redeem_role_id filter if provided
    if (!empty($filterRoleId)) {
        $filterRoleIdInt = (int)$filterRoleId;
        $whereClause .= " AND ru.redeem_role_id = '" . $filterRoleIdInt . "'";
    }
    
    // Get total count for pagination
    $countQuery = "SELECT COUNT(*) as total
        FROM `redeem_user` ru
        LEFT JOIN `redeem_roles` rr ON ru.redeem_role_id = rr.id
        WHERE " . $whereClause;
    
    $countResult = $ai_db->aiGetQuery($countQuery);
    $totalRecords = isset($countResult[0]['total']) ? (int)$countResult[0]['total'] : 0;
    $totalPages = $per_page > 0 ? ceil($totalRecords / $per_page) : 0;
    
    // Build query to get users from same state with child roles (based on hierarchy)
    // Exclude the requesting user from the list
    $query = "SELECT 
        ru.*,
        rr.name as role_name
        FROM `redeem_user` ru
        LEFT JOIN `redeem_roles` rr ON ru.redeem_role_id = rr.id
        WHERE " . $whereClause . "
        ORDER BY rr.sequence ASC, ru.name ASC
        LIMIT " . $per_page . " OFFSET " . $offset;
    
    $users = $ai_db->aiGetQuery($query);
    
    $arr = [];
    
    if (count($users) > 0) {
        foreach ($users as $user) {
            // Format image URLs
            $profilePhoto = isset($user['profile_photo']) && !empty($user['profile_photo']) ? SITE_URL . $user['profile_photo'] : '';
            $aadharImage1 = isset($user['aadhar_image_1']) && !empty($user['aadhar_image_1']) ? SITE_URL . $user['aadhar_image_1'] : '';
            $aadharImage2 = isset($user['aadhar_image_2']) && !empty($user['aadhar_image_2']) ? SITE_URL . $user['aadhar_image_2'] : '';
            
            // Get state name
            $stateName = '';
            if (!empty($user['state_id'])) {
                $state = $ai_db->aiGetDirectValue("state", "state_name", " id = '" . $user['state_id'] . "' AND is_deleted = 'No'", false);
                $stateName = $state ? $state : '';
            }
            
            // Get city name
            $cityName = '';
            if (!empty($user['city_id'])) {
                $city = $ai_db->aiGetDirectValue("city", "city_name", " id = '" . $user['city_id'] . "' AND is_deleted = 'No'", false);
                $cityName = $city ? $city : '';
            }
            
            $arr[] = array(
                'id' => isset($user['id']) ? (string)$user['id'] : '',
                'company_id' => isset($user['company_id']) ? (string)$user['company_id'] : '',
                'tbl_customer_id' => isset($user['tbl_customer_id']) && !empty($user['tbl_customer_id']) ? (string)$user['tbl_customer_id'] : '',
                'mobile_no' => isset($user['mobile_no']) ? (string)$user['mobile_no'] : '',
                'redeem_role_id' => isset($user['redeem_role_id']) ? (string)$user['redeem_role_id'] : '',
                'role_name' => isset($user['role_name']) ? (string)$user['role_name'] : '',
                'name' => isset($user['name']) ? (string)$user['name'] : '',
                'email' => isset($user['email']) ? (string)$user['email'] : '',
                'aadhar_number' => isset($user['aadhar_number']) ? (string)$user['aadhar_number'] : '',
                'aadhar_image_1' => (string)$aadharImage1,
                'aadhar_image_2' => (string)$aadharImage2,
                'profile_photo' => (string)$profilePhoto,
                'address' => isset($user['address']) ? (string)$user['address'] : '',
                'country_id' => isset($user['country_id']) && !empty($user['country_id']) ? (string)$user['country_id'] : '',
                'state_id' => isset($user['state_id']) && !empty($user['state_id']) ? (string)$user['state_id'] : '',
                'state_name' => (string)$stateName,
                'city_id' => isset($user['city_id']) && !empty($user['city_id']) ? (string)$user['city_id'] : '',
                'city_name' => (string)$cityName,
                'pincode' => isset($user['pincode']) ? (string)$user['pincode'] : '',
                'current_point' => isset($user['current_point']) ? (string)$user['current_point'] : '0',
                'status' => isset($user['status']) ? (string)$user['status'] : '',
            );
        }
    }
    
    $response['statusCode'] = "200";
    $response['message'] = "Nearby users retrieved successfully";
    $response['data'] = $arr;
    $response['pagination'] = array(
        'current_page' => (string)$page,
        'per_page' => (string)$per_page,
        'total_records' => (string)$totalRecords,
        'total_pages' => (string)$totalPages,
        'has_next_page' => ($page < $totalPages) ? '1' : '0',
        'has_prev_page' => ($page > 1) ? '1' : '0'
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

