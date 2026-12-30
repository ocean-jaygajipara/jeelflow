<?php
include('root/config.php');

$page_nm = "Sales Order Status";
$pageUrl = "sales_order_status_crud.php";
$tableName = "sales_order_status";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = (int) $_POST['id'];
    $display_record = intval($_POST['display_record']);

    if ($id <= 0) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid ID'
        ]);
        exit;
    }

    // Permissions check (optional)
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

    // Check for duplicate display_record (except for the current id)
    $duplicateCheckQuery = "SELECT id FROM $tableName WHERE display_record = '$display_record' AND id != '$id'";
    $duplicateResult = $ai_db->aiGetQueryObj($duplicateCheckQuery);

    if (count($duplicateResult) > 0) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Duplicate detected! This Display Record number already exists.'
        ]);
        exit;
    }

    // If no duplicate found, update the record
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
