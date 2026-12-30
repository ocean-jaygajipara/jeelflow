<?php
include("root/config.php");

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

if (isset($_POST['filter_subcategory_id'])) {
    $filter_subcategory_id = $_POST['filter_subcategory_id'];
    $filter_category_id = $_POST['filter_category_id'];

    $sql = "SELECT * FROM product WHERE category_id ='" . $filter_category_id . "' AND subcategory_id ='" . $filter_subcategory_id . "' AND status='Active' AND is_deleted='No'";
    $result = $ai_db->aiGetQueryObj($sql);

    echo '<option value="0">Select Products</option>';
    foreach ($result as $row) {
        echo '<option value="' . $row->id . '">' . $row->product_name . '</option>';
    }
}
