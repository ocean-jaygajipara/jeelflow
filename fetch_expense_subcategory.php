<?php
include('root/config.php');

if (isset($_POST['category_id'])) {
    $category_id = (int) $_POST['category_id'];
    $person_name = (int) $_POST['person_name'];

    $query = "SELECT id, expense_sub_category_name, min_value, max_value, select_type, price 
              FROM expense_sub_category 
              WHERE expense_category_id = '$category_id' 
              AND sales_executive = '$person_name'
              ORDER BY id ASC";
    $result = $ai_db->aiGetQueryObj($query);

    echo '<option value="">Select Expense Sub Category</option>';
    foreach ($result as $row) {
        echo '<option value="' . $row->id . '" 
                     data-min="' . $row->min_value . '" 
                     data-max="' . $row->max_value . '" 
                     data-type="' . $row->select_type . '" 
                     data-price="' . $row->price . '">
                     ' . $row->expense_sub_category_name . '
              </option>';
    }
}
