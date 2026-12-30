<?php
include('root/config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id =  $_POST['expense_id'];
    $status = $_POST['status'];
    $pass_amount = $_POST['pass_amount'];;
    $remark = htmlspecialchars($_POST['remark'], ENT_QUOTES, 'UTF-8');

    // Validation
    if ($id <= 0 || empty($status) || empty($remark)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid input data'
        ]);
        exit;
    }

    if ($status === "Pass" && ($pass_amount === null || $pass_amount <= 0)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Please enter a valid pass amount!'
        ]);
        exit;
    }

    $updateQuery = "UPDATE team_expense 
                    SET expense_status = '$status', 
                        pass_amount = " . ($pass_amount !== null ? "'$pass_amount'" : "NULL") . ", 
                        exp_status_remark = '$remark', 
                        last_update = CURRENT_TIMESTAMP 
                    WHERE id = '$id'";

    $result = $ai_db->aiQuery($updateQuery);

    if ($result) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Expense status updated successfully!',
            'last_update' => date('Y-m-d H:i:s')
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Error updating record!'
        ]);
    }
}
