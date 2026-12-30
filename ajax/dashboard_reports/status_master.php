<?php
require_once("../../root/config.php");


if (isset($_POST['search_type'])) {
    $search_type = $_POST['search_type'];

    if ($search_type == "Order") {
        $orderStatusQuery = "SELECT * FROM status_master WHERE sales_module_type = 'Sales Order' AND is_deleted = '" . IS_DELETED_NO . "'";
    } else if ($search_type == "Quotation") {
        $orderStatusQuery = "SELECT * FROM status_master WHERE sales_module_type = 'Quotation' AND is_deleted = '" . IS_DELETED_NO . "'";
    } else if ($search_type == "Invoice") {
        $orderStatusQuery = "SELECT * FROM status_master WHERE sales_module_type = 'Invoice' AND is_deleted = '" . IS_DELETED_NO . "'";
    }
    $orderStatusQueryResult = $ai_db->aiGetQueryObj($orderStatusQuery);

    echo '<option value="0">Select Status</option>';
    foreach ($orderStatusQueryResult as $row) {
        echo '<option value="' . $row->id . '">' . $row->status_name . '</option>';
    }
}
