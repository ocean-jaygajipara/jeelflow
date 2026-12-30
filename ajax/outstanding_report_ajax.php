<?php
include('../root/config.php');
$action = $_POST['action'];

function getFinancialYearStart()
{
    $currentMonth = date('m');
    $currentYear = date('Y');

    if ($currentMonth < 4) {
        $financialYearStart = ($currentYear - 1) . "-04-01";
    } else {
        $financialYearStart = $currentYear . "-04-01";
    }
    return $financialYearStart;
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($action == 'get_outstanding') {
    $company_id = $_POST['company_id'];
    $customer_type_id = $_POST['customer_type_id'];
    $customer_id = $_POST['customer_id'];
    $outstanding_date = $_POST['outstanding_date'];

    $where = 'c.id = ac.customer_id';
    if ($company_id) {
        $where .= " AND c.company_id = '" . $company_id . "'";
    }

    if ($customer_type_id) {
        $where .= " AND c.customer_type = '" . $customer_type_id . "'";
    }

    if ($customer_id) {
        $where .= " AND c.id = '" . $customer_id . "'";
    }

    if ($outstanding_date) {
        $where .= " AND DATE(ac.payment_date) BETWEEN '" . getFinancialYearStart() . "' AND '" . $outstanding_date . "'";
    }

    $sql = "SELECT 
                    c.customer_name, 
                    c.contact_person_name, 
                    c.mobile_no, 
                    c.client_code, 
                    SUM(ac.debit) AS total_debit,
                    SUM(ac.credit) AS total_credit,
                    COALESCE(SUM(ac.debit), 0) - COALESCE(SUM(ac.credit), 0) AS remaining_amount 
                    FROM 
                    customer c 
                    JOIN 
                    account_transaction ac 
                    ON c.id = ac.customer_id WHERE $where AND ac.is_deleted='No' GROUP BY c.id;";
    $resultOutstanding = $ai_db->aiGetQueryObj($sql);
    $html = '';
    $header = '';

    if (count($resultOutstanding) > 0) {
        $total_debit = 0;
        $total_outstanding = 0;
        $total = 0;

        if (!empty($customer_id)) {
            $header .= '<div class="bold">' . $resultOutstanding[0]->customer_name . ' (' . $resultOutstanding[0]->client_code . ')</div>';
            $header .= '<div>XXXXXXXXXXXX</div>';
            $header .= '<div class="bold" style="font-size: 18px;">Receivables : ' . $resultOutstanding[0]->contact_person_name . '</div>';
            $header .= '<div>All Bills As On <strong>' . $outstanding_date . '</strong></div>';
        }

        foreach ($resultOutstanding as $row) {
            $html .= '<tr>';
            $html .= '<td>' . $row->customer_name . ' (' . $row->client_code . ') - ' . $row->contact_person_name . '</td>';
            $html .= '<td>' . $row->mobile_no . '</td>';
            $html .= '<td class="right-align">' . number_format($row->remaining_amount, 2) . '</td>';
            $html .= '</tr>';

            $total_debit += $row->total_debit;
            $total_outstanding += $row->remaining_amount;
            $total += $row->remaining_amount;
        }

        $html .= '<tr class="total-row">';
        $html .= '<td style="text-align: center;" colspan="2">Total</td>';
        $html .= '<td class="right-align">' . number_format($total_outstanding, 2) . '</td>';
        $html .= '</tr>';
    } else {
        $html = '<tr><td colspan="3" style="text-align: center;">No outstanding records found.</td></tr>';
    }

    $response = array();
    $response['html'] = $html;
    $response['header'] = $header;
    echo json_encode($response);
}
