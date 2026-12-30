<?php
include('config.php'); // your database connection

$mode = $_POST['mode'];

if ($mode == 'get_states') {
    $company_id = $_POST['company_id'];
    $country_id = $_POST['country_id'];

    $condition = " WHERE 1 ";
    if (!empty($company_id)) {
        $condition .= " AND company_id = '" . intval($company_id) . "' ";
    }
    if (!empty($country_id)) {
        $condition .= " AND country_id = '" . intval($country_id) . "' ";
    }

    $query = "SELECT id, state_name FROM state $condition ORDER BY state_name ASC";
    $result = $ai_db->aiGetQueryObj($query);

    echo '<option value="">Select State</option>';
    if (!empty($result)) {
        foreach ($result as $row) {
            echo '<option value="' . $row->id . '">' . $row->state_name . '</option>';
        }
    }
} elseif ($mode == 'get_cities') {
    $company_id = $_POST['company_id'];
    $country_id = $_POST['country_id'];
    $state_id   = $_POST['state_id'];

    $condition = " WHERE 1 ";
    if (!empty($company_id)) {
        $condition .= " AND company_id = '" . intval($company_id) . "' ";
    }
    if (!empty($country_id)) {
        $condition .= " AND country_id = '" . intval($country_id) . "' ";
    }
    if (!empty($state_id)) {
        $condition .= " AND state_id = '" . intval($state_id) . "' ";
    }

    $query = "SELECT id, city_name FROM city $condition ORDER BY city_name ASC";
    $result = $ai_db->aiGetQueryObj($query);

    echo '<option value="">Select City</option>';
    if (!empty($result)) {
        foreach ($result as $row) {
            echo '<option value="' . $row->id . '">' . $row->city_name . '</option>';
        }
    }
}
