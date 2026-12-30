<?php
include('root/config.php');

$page_nm = "Follow-up Status";  // Your module name
$pageUrl = "followup_status_crud.php";  // Main CRUD page (for redirects if needed)
$tableName = "followup_status";

// Only proceed if this is a POST request (AJAX call)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get and validate inputs
    $id = (int) $_POST['id'];
    $display_record = intval($_POST['display_record']);

    // Basic validation
    if ($id <= 0) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid ID'
        ]);
        exit;
    }

    // Optional: Check permissions (if you need to restrict)
    if ($_SESSION['login_type'] != "ADMIN") {
        $ManageRolePermissionQry = "SELECT * FROM tbl_role_permissions WHERE role_id = '" . $_SESSION['role_id'] . "' AND module_key = 'followup_status'";
        $permissionResult = $ai_db->aiGetQueryObj($ManageRolePermissionQry);

        if (!$permissionResult || $permissionResult[0]->can_update != '1') {
            echo json_encode([
                'status' => 'error',
                'message' => 'You do not have permission to update records!'
            ]);
            exit;
        }
    }

    // Perform the update query
    $updateQuery = "UPDATE $tableName 
                    SET display_record = '$display_record', 
                        last_update = CURRENT_TIMESTAMP 
                    WHERE id = '$id'";

    $result = $ai_db->aiQuery($updateQuery);

    if ($result) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Display Record updated successfully!'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Error updating record!'
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request'
    ]);
}
