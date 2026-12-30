<?php
include('root/config.php');

if (isset($_POST['state_id']) && isset($_POST['country_id']) ) {
    $state_id = $_POST['state_id'];
    $country_id = $_POST['country_id'];
    $company_id = $_POST['company_id'];

    $qry = "SELECT * FROM city WHERE  country_id = '$country_id' AND state_id = '$state_id' ORDER BY city_name ASC";
    $result = $ai_db->aiGetQueryObj($qry);

    echo '<option value="">Select City</option>';
    foreach ($result as $city) {
        echo '<option value="' . $city->id . '">' . $city->city_name . '</option>';
    }
}
?>
