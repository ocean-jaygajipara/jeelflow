<?php
include('root/config.php');

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

if ($_POST['action'] == 'btn_submit_next') {
    $company_id = $_POST['company_id'];
    $warehouse_id = $_POST['warehouse_id'];
    $category_id = $_POST['category_id'];
    $subcategory_id = $_POST['subcategory_id'];
    $product_id = $_POST['product_id'];
    $qty = $_POST['qty'];
    $add_stock_date = $_POST['add_stock_date'];
    $product_v_id = $_POST['product_v_id'];
    $remark = $_POST['remark'];
    $is_deleted = "No";


    $add_qry = "INSERT INTO product_stock SET
        company_id='" . $company_id . "',
        warehouse_id ='" . $warehouse_id . "',
        category_id ='" . $category_id . "',
        subcategory_id ='" . $subcategory_id . "',
        product_id ='" . $product_id . "',
        qty ='" . $qty . "',
        remark ='" . $remark . "',
        product_varian_id ='" . $product_v_id . "',
        date ='" . $add_stock_date . "',
        is_deleted ='" . $is_deleted . "'";
    $row_add = $ai_db->aiQuery($add_qry);

    if ($row_add == true) {
        echo "success";
    } else {
        echo "error";
    }
}
