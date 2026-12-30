<?php
include('../root/config.php');
include('apifunctions.php');
$response = array();
$response['statusCode'] = '400';
$response['message'] = 'Something went wrong';
$response['data'] = (object)array();

try {
    $company_id = trim($_REQUEST['company_id']);

    if (empty($company_id)) {
        $response['statusCode'] = '400';
        $response['message'] = 'Company id is required';
        $response['data'] = (object)array();
        goto gotoExit;
    }

    if (isset($_REQUEST['return_type'])) {
        if ($_REQUEST['return_type'] == "redeem_role_list") {
            
            $current_role_id = isset($_REQUEST['current_role_id']) ? trim($_REQUEST['current_role_id']) : null;
            $current_role = isset($_REQUEST['current_role']) ? trim($_REQUEST['current_role']) : null;
            $currentRoleSequence = 0;

            // If current_role name is provided, get the role ID
            if ($current_role && !$current_role_id) {
                $currentRoleData = $ai_db->aiGetDirectValue("redeem_roles", '*', " company_id = '" . $company_id . "' AND name = '" . $current_role . "' AND is_deleted = 'No'", false);
                if ($currentRoleData && isset($currentRoleData['id'])) {
                    $current_role_id = $currentRoleData['id'];
                    $currentRoleSequence = $currentRoleData['sequence'];
                }
            }
            // print_r($currentRoleData);

            // Build query with hierarchy filter if current_role_id is provided
            $query = "SELECT * FROM `redeem_roles` where company_id ='" . $company_id . "' AND status = 'Active' AND is_deleted='No'";
            
            // If current_role_id is provided, filter to show only descendant roles
            if ($current_role_id) {
                // Get all roles first
                $allRolesQuery = "SELECT * FROM `redeem_roles` where company_id ='" . $company_id . "' AND status = 'Active' AND is_deleted='No'";
                $allRoles = $ai_db->aiGetQuery($allRolesQuery);
                
                // Find all descendant role IDs
                $descendantRoleIds = array();
                $descendantRoleIds[] = (int)$current_role_id; // Include current role itself
                
                // Function to find all descendants recursively
                $findDescendants = function($parentId, $allRoles, &$descendantIds) use (&$findDescendants) {
                    foreach ($allRoles as $role) {
                        if (isset($role['parent_role_id']) && $role['parent_role_id'] == $parentId) {
                            $descendantIds[] = (int)$role['id'];
                            $findDescendants($role['id'], $allRoles, $descendantIds);
                        }
                    }
                };
                
                $findDescendants($current_role_id, $allRoles, $descendantRoleIds);
                
                // Filter to only show descendant roles (excluding the current role itself)
                $descendantRoleIds = array_unique($descendantRoleIds);
                $excludeCurrentRole = array_filter($descendantRoleIds, function($id) use ($current_role_id) {
                    return $id != $current_role_id;
                });
                
                if (count($excludeCurrentRole) > 0) {
                    $query .= " AND (id IN (" . implode(',', $excludeCurrentRole) . ") OR (parent_role_id IS NULL AND sequence > $currentRoleSequence))";
                } else {
                    // No descendants found, but include roles with parent_role_id IS NULL
                    $query .= " AND parent_role_id IS NULL AND sequence > $currentRoleSequence";
                }
            }
            
            $query .= " ORDER BY `sequence` ASC";
            $row = $ai_db->aiGetQuery($query);

            $arr = [];
            if (count($row) > 0) {
                foreach ($row as $mcrow) {
                    $arr[] = array(
                        'id' => $mcrow['id'],
                        "name" => $mcrow['name'],
                        "sequence" => $mcrow['sequence'],
                        "status" => $mcrow['status'],
                        "parent_role_id" => isset($mcrow['parent_role_id']) ? $mcrow['parent_role_id'] : null,
                    );
                }
                $response['statusCode'] = "200";
                $response['message'] = "Roles retrieved successfully";
                $response['data'] = $arr;
            } else {
                $response['statusCode'] = "200";
                $response['message'] = "No record available";
                $response['data'] = [];
            }
        }else{
            $response['statusCode'] = '400';
            $response['message'] = 'This return type not exist.';
            $response['data'] = (object)array();
            goto gotoExit;
        }
    } else {
        $response['statusCode'] = '400';
        $response['message'] = 'Return type is required';
        $response['data'] = (object)array();
        goto gotoExit;
    }
} catch (Exception $e) {
    $response['statusCode'] = '500';
    $response['message'] = 'Internal Server Error: ' . $e->getMessage();
    $response['data'] = (object)array();
}

gotoExit:
setHttpStatusCodeFromResponse($response);
header("Content-Type:application/json");
echo json_encode($response);
exit;
