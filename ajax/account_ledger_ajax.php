<?php

include('../root/config.php');
$action = $_REQUEST['action'];

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

if ($action == 'view_ledger') {
    $company_id = $_REQUEST['company_id'];
    $customer_type_id = $_REQUEST['customer_type_id'];
    $customer_id = $_REQUEST['customer_id'];
    $from_date = $_REQUEST['from_date'];
    $to_date = $_REQUEST['to_date'];

    $qry = "SELECT * FROM account_transaction WHERE company_id = '" . $company_id . "' AND customer_id = '" . $customer_id . "' AND customer_type_id = '" . $customer_type_id . "' AND DATE(created_at) BETWEEN '" . $from_date . "' AND '" . $to_date . "' AND is_deleted = 'No' ORDER BY id ASC";
    $row = $ai_db->aiGetQueryObj($qry);
    $tableRows = '';
    $totalDebit = 0;
    $totalCredit = 0;

    if ($row) {
        foreach ($row as $count => $rowSingle) {
            $tableRows .= '<tr>';
            $tableRows .= '<td>' . ++$count . '</td>';
            $tableRows .= '<td>' . date('d-m-Y', strtotime($rowSingle->created_at)) . '</td>';
            $tableRows .= '<td>' . $rowSingle->description . '</td>';
            $tableRows .= '<td class="right-align">₹' . number_format(empty($rowSingle->debit) ? 0 : $rowSingle->debit, 2) . '</td>';
            $tableRows .= '<td class="right-align">₹' . number_format(empty($rowSingle->credit) ? 0 : $rowSingle->credit, 2) . '</td>';
            $tableRows .= '</tr>';

            $totalDebit += empty($rowSingle->debit) ? 0 : $rowSingle->debit;
            $totalCredit += empty($rowSingle->credit) ? 0 : $rowSingle->credit;
        }

        $closingBalance = $totalDebit - $totalCredit;

        $tableRows .= '<tr>';
        $tableRows .= '<td colspan="3" class="right-align"><strong>Total</strong></td>';
        $tableRows .= '<td class="right-align">₹' . number_format($totalDebit, 2) . '</td>';
        $tableRows .= '<td class="right-align">₹' . number_format($totalCredit, 2) . '</td>';
        $tableRows .= '</tr>';
        $tableRows .= '<tr>';
        $tableRows .= '<td colspan="3" class="right-align"><strong>Closing Balance</strong></td>';
        $tableRows .= '<td class="right-align">₹' . number_format($closingBalance, 2) . '</td>';
        $tableRows .= '</tr>';
    } else {
        $tableRows .= '<tr>';
        $tableRows .= '<td colspan="5" style="text-align: center;"><strong>No data found</strong></td>';
        $tableRows .= '</tr>';
    }
    echo $tableRows;
    exit;
}

if ($action == 'get_customer_type') {
    $company_id = $_REQUEST['company_id'];
    $customer_type_id = $_REQUEST['customer_type_id'];

    $qry = "SELECT * FROM customer WHERE customer_type = '" . $customer_type_id . "' AND company_id = '" . $company_id . "' ORDER BY id DESC";
    $row = $ai_db->aiGetQueryObj($qry);
    $options = '<option value="">Select Customer</option>';
    if ($row) {
        foreach ($row as $rows) {
            $options .= '<option value="' . $rows->id . '">' . $rows->customer_name . ' - ' . $rows->contact_person_name . '</option>';
        }
    }
    echo $options;
    exit;
}

if ($action == 'get_customer') {
    $customer_id = $_REQUEST['customer_id'];
    $qry = "SELECT * FROM customer WHERE id = '" . $customer_id . "'";
    $row = $ai_db->aiGetQueryObj($qry);

    $response = array(
        'customer' => $row[0]
    );
    echo json_encode($response);
    exit;
}
