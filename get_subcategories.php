<?php
include('root/config.php'); // your database connection file

$mode = isset($_POST['mode']) ? $_POST['mode'] : '';

if ($mode == 'get_sub_categories') {

    $category_id = isset($_POST['category_id']) ? intval($_POST['category_id']) : 0;

    $condition = " WHERE 1 ";
    if (!empty($category_id)) {
        $condition .= " AND complain_category_id = '" . $category_id . "' ";
    }

    $query = "SELECT id, complain_sub_category_name FROM complain_sub_category $condition ORDER BY complain_sub_category_name ASC";
    $result = $ai_db->aiGetQueryObj($query);

    echo '<option value="">Select Complain Sub Category</option>';

    if (!empty($result)) {
        foreach ($result as $row) {
            echo '<option value="' . $row->id . '">' . $row->complain_sub_category_name . '</option>';
        }
    }

} else {
    echo '<option value="">Invalid Request</option>';
}
?>
