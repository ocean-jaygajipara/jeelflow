<?php
include('root/config.php');

extract($_REQUEST);

if (isset($id) && !empty($id)) {
    // print_r($_REQUEST); print_r($_SESSION);
    $customerDetailQuery = "SELECT * FROM customer WHERE is_deleted = 'No' AND id = '" . $id . "'";
    $customerDetailQuery .= " AND company_id = '" . $_SESSION['company_id'] . "'";
    $customerDetailQuery .= " ORDER BY id DESC";
    // echo $customerDetailQuery; exit;
    $getCustomerDetail = $ai_db->aiGetQueryObj("SELECT * FROM customer WHERE is_deleted = 'No' AND id = '" . $id . "' ORDER BY id DESC");
    if (isset($getCustomerDetail['0']?->id)) {
        $getCustomerDetail = $getCustomerDetail['0'];
    }

    /** Check this user all ready converted. */
    if (isset($getCustomerDetail?->redeem_user_id) && $getCustomerDetail?->redeem_user_id) {

        $_SESSION["message"] = "All ready convert to Redeem user.";
        $_SESSION["message_type"] = "warning";
        // alert('All ready convert to Redeem user.');
        echo "<script>
        window.location.href = '" . SITE_URL . "customer_crud.php';
        </script>";
        exit;
    }

    // echo "<br><br> getCustomerDetail ====> "; print_r($getCustomerDetail);
    /** Check the Current User Role exist or not  */
    $customerType = (object)$ai_db->aiGetDirectValue("customer_type", '*', ' id = ' . $getCustomerDetail?->customer_type, false);
    // echo "<br><br> customerType ======> "; print_r($customerType);

    if ($customerType && $customerType?->id && $customerType?->customer_type && $getCustomerDetail?->mobile_no) {
        /** Check the current custer rules exist in redeem rules */
        $redeemRole = $ai_db->aiGetDirectValue("redeem_roles", '*', ' name = "' . $customerType?->customer_type . '" AND company_id = "' . $getCustomerDetail?->company_id . '"', false);
        if (empty($redeemRole)) {
            $redeemRoleQuery = "INSERT INTO redeem_roles SET company_id = '" . $getCustomerDetail?->company_id . "', name = '" . $customerType?->customer_type . "' ";
            $ai_db->aiQuery($redeemRoleQuery);
            $redeemRole = $ai_db->aiGetDirectValue("redeem_roles", '*', ' name = "' . $customerType?->customer_type . '" AND company_id = "' . $getCustomerDetail?->company_id . '"', false);
        }
        $redeemRole = (object)$redeemRole;
        // echo "<br><br>redeemRole ===> "; print_r($redeemRole);

        /** Convert customer to redeem user with same type */
        // echo "<br><br>redeemUser ===> ";
        $redeemUser = $ai_db->aiGetDirectValue("redeem_user", '*', ' mobile_no = "' . $getCustomerDetail?->mobile_no . '" AND company_id = "' . $getCustomerDetail?->company_id . '" AND redeem_role_id = "' . $redeemRole?->id . '"', false);
        if (empty($redeemUser)) {
            $redeemUserQuery = 'INSERT INTO redeem_user SET company_id = "' . $getCustomerDetail?->company_id . '" ';
            $redeemUserQuery .= ', mobile_no = "' . $getCustomerDetail?->mobile_no . '" ';
            $redeemUserQuery .= ', redeem_role_id = "' . $redeemRole?->id . '" ';

            if ($getCustomerDetail?->customer_name) {
                $redeemUserQuery .= ', name = "' . $getCustomerDetail?->customer_name . '" ';
            }
            if ($getCustomerDetail?->email) {
                $redeemUserQuery .= ', email = "' . $getCustomerDetail?->email . '" ';
            }
            $address = "";
            if ($getCustomerDetail?->address_line1) $address .= $getCustomerDetail?->address_line1;
            $redeemUserQuery .= ', address = "' . $address . '" ';

            if ($getCustomerDetail?->country_id) $redeemUserQuery .= ', country_id = "' . $getCustomerDetail?->country_id . '" ';
            if ($getCustomerDetail?->state_id) $redeemUserQuery .= ', state_id = "' . $getCustomerDetail?->state_id . '" ';
            if ($getCustomerDetail?->city_id) $redeemUserQuery .= ', city_id = "' . $getCustomerDetail?->city_id . '" ';
            if ($getCustomerDetail?->pincode) $redeemUserQuery .= ', pincode = "' . $getCustomerDetail?->pincode . '" ';

            if ($getCustomerDetail?->id) $redeemUserQuery .= ', tbl_customer_id = "' . $getCustomerDetail?->id . '" ';

            $redeemUserQuery .= ', status = "Active" ';
            $redeemUserQuery .= ', created_by_id = "' . $_SESSION['aid'] . '" ';
            $redeemUserQuery .= ', created_at = "' . date("Y-m-d h:i:s") . '" ';
            // echo $redeemUserQuery; exit; 
            $ai_db->aiQuery($redeemUserQuery);
            $redeemUser = (object)$ai_db->aiGetDirectValue("redeem_user", '*', ' mobile_no = "' . $getCustomerDetail?->mobile_no . '" AND company_id = "' . $getCustomerDetail?->company_id . '" AND redeem_role_id = "' . $redeemRole?->id . '"', false);
        }
        $redeemUser = (object)$redeemUser;

        if (empty($getCustomerDetail?->redeem_user_id)) {
            /** Update redeem user id on customer table  */
            $ai_db->aiQuery('UPDATE `customer` SET redeem_user_id="' . $redeemUser?->id . '" WHERE id = "' . $getCustomerDetail?->id . '"');
        }
    }
    // echo "<br><br>"; print_r($getCustomerDetail);
    $_SESSION["message"] = "Successfully convert to Redeem user.";
    $_SESSION["message_type"] = "success";
    // alert('Successfully convert to Redeem user.');
    echo "<script>
        window.location.href = '" . SITE_URL . "customer_crud.php';
        </script>";
    exit;
} else {
    $_SESSION["message"] = "Id field is required.";
    $_SESSION["message_typee"] = "error";
    echo "<script>
        window.location.href = '" . SITE_URL . "customer_crud.php';
    </script>";
    exit;
}
