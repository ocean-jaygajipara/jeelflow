<?php
include('root/config.php');  // your DB connection

$company_id = $_POST['company_id'];
$selected_id = isset($_POST['selected_id']) ? $_POST['selected_id'] : '';

$options = '<option value="">Select Expense Category</option>';

if (!empty($company_id)) {
    $query = "SELECT * FROM expence_category WHERE company_id = '$company_id' ORDER BY id ASC";
    $result = $ai_db->aiGetQueryObj($query);
    foreach ($result as $row) {
        $selected = ($selected_id == $row->id) ? 'selected' : '';
        $options .= "<option value='{$row->id}' {$selected}>{$row->expense_category_name}</option>";
    }
}

echo $options;
