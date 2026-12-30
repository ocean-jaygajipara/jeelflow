<?php
include('root/config.php');

if (isset($_POST['category_id'])) {

    $category_id = $_POST['category_id'];

    $qry = "SELECT * FROM product_subcategory WHERE category_id = '$category_id' ORDER BY subcategory_name ASC";
    $result = $ai_db->aiGetQueryObj($qry);

    echo '<option value="">Select Sub Category</option>';
    foreach ($result as $sub_category) {
        echo '<option value="' . $sub_category->id . '">' . $sub_category->subcategory_name . '</option>';
    }
}
