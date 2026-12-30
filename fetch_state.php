<?php
include('root/config.php');

if (isset($_POST['country_id'])) {
    $country_id = $_POST['country_id'];
    $selected_state_id = $_POST['selected_state_id'] ?? null;


    $qry = "SELECT * FROM state WHERE country_id = '$country_id' ORDER BY state_name ASC";
    $result = $ai_db->aiGetQueryObj($qry);

    $options = "";

    $options .= '<option value="">Select State</option>';
    foreach ($result as $state) {
        $options .= '<option value="' . $state->id . '" ';
        if($selected_state_id && $selected_state_id == $state->id){
            $options .= ' selected="" ';
        }
        $options .= ' >';
        $options .= $state->state_name;
        $options .= '</option>';
        
        // echo '<option value="' . $state->id . '" '.($selected_state_id == $state->id) ?  : ''.'>' . $state->state_name . '</option>';
    }
    echo $options;
    return $options;
}
