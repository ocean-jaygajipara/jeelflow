<?php

include("root/config.php");

// Source of Inquiry
if ($_POST["source_of_inquiry"] == "source_of_inq_del") {

    for ($count = 0; $count < count($_POST["checkbox_value"]); $count++) {

        $id = $_POST['checkbox_value'][$count];


        $qry_del_su = "UPDATE lead_source SET is_deleted = 'Yes', last_update = '" . date('Y-m-d H:i:s') . "' WHERE id = " . $id;

        $ai_db->aiQuery($qry_del_su);
    }
}

// company_type
if ($_POST["company_type"] == "company_type") {

    for ($count = 0; $count < count($_POST["checkbox_value"]); $count++) {

        $id = $_POST['checkbox_value'][$count];


        $qry_del_su = "UPDATE company_type_mst SET is_deleted = 'Yes', last_update = '" . date('Y-m-d H:i:s') . "' WHERE id = " . $id;

        $ai_db->aiQuery($qry_del_su);
    }
}

if (isset($_POST["inquiry_multiple_delete"]) && $_POST["inquiry_multiple_delete"] == "inquiry_multiple_delete") {
    foreach ($_POST["checkbox_value"] as $id) {
        $qry_del = "UPDATE inquiry 
                    SET is_deleted = 'Yes', 
                        updated_at = '" . date('Y-m-d H:i:s') . "' 
                    WHERE id = " . intval($id);

        $ai_db->aiQuery($qry_del);
    }
}
if (isset($_POST["followup_delete"]) && $_POST["followup_delete"] == "followup_delete") {
    foreach ($_POST["checkbox_value"] as $id) {
        $qry_del = "UPDATE followup 
                    SET is_deleted = 'Yes', 
                        updated_at = '" . date('Y-m-d H:i:s') . "' 
                    WHERE id = " . intval($id);

        $ai_db->aiQuery($qry_del);
    }
}


?>