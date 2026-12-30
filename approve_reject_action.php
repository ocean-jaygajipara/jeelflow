<?php
include('root/config.php'); // DB connection

$pageUrl = "account_receipt_crud.php";

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

// Check for action and id in request
if (isset($_GET['id']) && isset($_GET['action'])) {

    $id = $_GET['id'];
    $action = $_GET['action'];

    // Validation
    if (empty($id) || !in_array($action, ['approve', 'reject'])) {
        header("Location: " . $pageUrl . "?msg=invalid");
        exit;
    }

    // Set the approval status based on action
    $approval_status = ($action == 'approve') ? 'Approved' : 'Rejected';

    // Update query
    $editqry = "UPDATE payment_receipt SET 
                approval_status = '$approval_status',
                last_update = NOW()
                WHERE id = '$id'";

    // Execute query
    $ai_db->aiQuery($editqry);
    
    $sqlReceipt = "SELECT * FROM payment_receipt WHERE id = '$id'";
    $rowReceipt = $ai_db->aiGetQueryObj($sqlReceipt)[0];

    // add data to account transaction
    $getBalanceQuery = "
        SELECT 
            SUM(credit) AS total_credit, 
            SUM(debit) AS total_debit 
        FROM account_transaction 
        WHERE company_id = '".$rowReceipt->company_id."' 
            AND customer_type_id = '".$rowReceipt->customer_type_id."' 
            AND customer_id = '".$rowReceipt->customer_id."'
            AND reference_id = '".$rowReceipt->receipt_id."'
            AND is_deleted = 'No'
    ";
    $balanceResult = $ai_db->aiGetQueryObj($getBalanceQuery);

    $total_credit = $balanceResult[0]->total_credit ?? 0;
    $total_debit = $balanceResult[0]->total_debit ?? 0;

    // Calculate the remaining amount before inserting a new transaction
    $remaining_amount = $total_credit - $total_debit;
    if ($rowReceipt->payment_type == 'Credit') {
        $credit = $rowReceipt->amount;
        $debit = 0;
        $remaining_amount += $rowReceipt->amount; // Increase balance for credit transactions
    } elseif ($rowReceipt->payment_type == 'Debit') {
        $debit = $rowReceipt->amount;
        $credit = 0;
        $remaining_amount -= $rowReceipt->amount; // Decrease balance for debit transactions
    }
    $remaining_amount = abs($remaining_amount);

    $sqlAccount = "select * from account where company_id = '$rowReceipt->company_id' and customer_type_id = '$rowReceipt->customer_type_id' and customer_id = '$rowReceipt->customer_id' and is_deleted = 'No' LIMIT 1";
    $rowAccount = $ai_db->aiGetQueryObj($sqlAccount);

    $sqlSalesMangement = "SELECT * FROM sales_management WHERE id = '$rowReceipt->receipt_id'";
    $rowSalesMangement = $ai_db->aiGetQueryObj($sqlSalesMangement);

    $queryTransaction = "
        INSERT INTO account_transaction SET 
            company_id = '$rowReceipt->company_id',
            reference_id = '$rowReceipt->receipt_id',
            reference_type = '$rowReceipt->receipt_type',
            customer_type_id = '$rowReceipt->customer_type_id',
            customer_id = '$rowReceipt->customer_id',
            amount = '$rowReceipt->amount',
            debit = '$debit',
            credit = '$credit',
            transaction_type = '$rowReceipt->payment_type',
            description = 'Payment received for ".$rowReceipt->receipt_type." ".$rowSalesMangement[0]->sales_management_no." in ".$rowReceipt->payment_by." on ".$rowReceipt->date_of_receipt.". Receipt No: ".$rowReceipt->receipt_no.".',
            payment_date = '".$rowReceipt->date_of_receipt."',
            created_by = '$rowReceipt->created_by',
            created_at = '".date('Y-m-d H:i:s')."',
            is_deleted = 'No',
            created_by_type = '".$_SESSION['login_type']."',
            remaining_amount = '$remaining_amount',
            payment_receipt_id = '$rowReceipt->id',
            account_id = '".$rowAccount[0]->id."',
            status = 'Active'";
    $ai_db->aiQuery($queryTransaction);

    // Redirect with message
    $ai_core->aiGoPage($pageUrl . "?msg=4");

    // Redirect with message
    // if ($result) {
    //     header("Location: " . $pageUrl . "?msg=" . strtolower($approval_status));
    //     exit;
    // } else {
    //     header("Location: " . $pageUrl . "?msg=error");
    //     exit;
    // }
} else {
    header("Location: " . $pageUrl . "?msg=invalid");
    exit;
}
