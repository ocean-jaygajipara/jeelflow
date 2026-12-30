<?php
include('../root/config.php');

$company_id = $_POST['company_id'];

$condition = " WHERE 1 ";
if (!empty($company_id)) {
    $condition .= " AND company_id = '" . intval($company_id) . "' ";
}
$query = "SELECT id, zone_name FROM zone $condition ORDER BY id DESC";
$result = $ai_db->aiGetQueryObj($query);

echo '<option value="">Select zone</option>';
if (!empty($result)) {
    foreach ($result as $row) {
        echo '<option value="' . $row->id . '">' . $row->zone_name . '</option>';
    }
}
?>