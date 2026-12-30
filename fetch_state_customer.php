<?php
include('root/config.php');

if (isset($_POST['country_id'])) {
    $country_id = $_POST['country_id'];
    $company_id = $_POST['company_id'];

    $qry = "SELECT * FROM state WHERE country_id = '$country_id' ORDER BY state_name ASC";
    $result = $ai_db->aiGetQueryObj($qry);

    echo '<option value="">Select State</option>';
    foreach ($result as $state) {
        echo '<option value="' . $state->id . '">' . $state->state_name . '</option>';
    }
}
