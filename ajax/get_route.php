<?php
include('../root/config.php');

$company_id = $_POST['company_id'];
$state_id = $_POST['state_id'];
$city_id = $_POST['city_id'];
$country_id = $_POST['country_id'];

$condition = " WHERE 1 ";
if (!empty($state_id)) {
    $condition .= " AND state_id = '" . intval($state_id) . "' ";
}
if (!empty($country_id)) {
    $condition .= " AND country_id = '" . intval($country_id) . "' ";
}
if (!empty($city_id)) {
    $condition .= " AND city_id = '" . intval($city_id) . "' ";
}

$query = "SELECT id, route_name FROM route $condition ORDER BY id DESC";
$result = $ai_db->aiGetQueryObj($query);

echo '<option value="">Select Route</option>';
if (!empty($result)) {
    foreach ($result as $row) {
        echo '<option value="' . $row->id . '">' . $row->route_name . '</option>';
    }
}
?>