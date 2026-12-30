<?php

// error_reporting(E_ALL);

$page_nm = "Share Points";

include('include/main_header.php');

// echo "<br><br><br><br><br>";
// echo
$pageUrl = SITE_URL . "redeem_share_points";
$tableName = "redeem_point_transactions";

$currentYear = date("Y");
$currentMonth = strtolower(date("F"));
$imageUrl1 = "uploads/redeem/user-detail/aadhar/{$currentYear}/{$currentMonth}/";
$imageUrl2 = "uploads/redeem/user-detail/{$currentYear}/{$currentMonth}/";

$currentUrl = $_SERVER['HTTP_REFERER'];

$main_menu_id = MAIN_MENU_JEEL_LOYALITY;
$sub_menu_id = SUB_MENU_REDEEM_SHARE_POINT;
$permissionAdd = ($ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag') == true) ? true : false;
$permissionEdit = ($ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag') == true) ? true : false;
$permissionDelete = ($ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag') == true) ? true : false;

//  Forcefully 
// $permissionAdd = false;
// $permissionDelete = false;

$mode = ($_REQUEST['mode']) ? $_REQUEST['mode'] : "Add";
// $page_nm = ($mode == "view") ? "View ".$page_nm : $page_nm;
// echo "<br><br><pre>L-55 ==> " . $editId . "</br></br>";
// print_r($_SESSION); exit;

$edit = null;
$editId = (isset($_REQUEST['eId']) && !empty($_REQUEST['eId'])) ? $_REQUEST['eId'] : null;

// echo "<br><br>"; print_r($_REQUEST);

if ($editId) {
    $mode = "Edit";
    $page_nm = $page_nm;
    // echo 
    $editQuery = "SELECT * FROM $tableName WHERE id = '" . $editId . "'";
    $edit = $ai_db->aiGetQueryObj($editQuery);

    $edit = (isset($edit[0]) && !empty($edit[0])) ? $edit[0] : null;
    // print_r($edit);
}

if ($_POST['mode'] && isset($_POST['mode'])) {

    extract($_POST);
    $editId = (isset($_POST['editId'])) ? $_POST['editId'] : null;
    
        // echo "<br><br>HIDE</br></br>";
        // echo "<br><br>L-57 ==> " . $editId . "</br></br>";
        // print_r($_SESSION)."<br>";
        // print_r($_REQUEST);
        // echo "<br><br>";
        // print_r($_FILES);
        // exit;

    if (in_array($_POST['mode'],  ['add', 'edit'])) {
        if (!isset($company_id)) {
            $_SESSION["message"] = "Company id field is required.";
            $_SESSION["message_typee"] = "error";
            echo '<script type="text/javascript"> window.location.href = "' . $currentUrl . '"; </script> ';
            exit();
        }

        // Use API for point sharing (only for add mode, edit can use direct DB if needed)
        if ($_POST['mode'] == 'add') {
            // If from_user_role_id/from_user_id are not provided, default them from session (Super Admin)
            if (!isset($from_user_role_id) || empty($from_user_role_id)) {
                $from_user_role_id = isset($_SESSION['role_id']) ? $_SESSION['role_id'] : '';
            }
            // Set from_user_id to login user id
            if (!isset($from_user_id) || empty($from_user_id)) {
                $from_user_id = isset($_SESSION['login_id']) && !empty($_SESSION['login_id']) ? $_SESSION['login_id'] : '';
            }

            // Validate required fields before API call
            if (empty($from_user_id)) {
                $_SESSION["message"] = "User ID is required. Please ensure you are logged in.";
                $_SESSION["message_typee"] = "error";
                $ai_core->aiGoPage($pageUrl . "?msg=0");
                exit();
            }

            if (empty($redeem_user_id)) {
                $_SESSION["message"] = "Please select a receiver (To User).";
                $_SESSION["message_typee"] = "error";
                $ai_core->aiGoPage($pageUrl . "?msg=0");
                exit();
            }

            if (empty($redeem_user_role_id)) {
                $_SESSION["message"] = "Please select a receiver role (To User Role).";
                $_SESSION["message_typee"] = "error";
                $ai_core->aiGoPage($pageUrl . "?msg=0");
                exit();
            }

            if (empty($points) || $points <= 0) {
                $_SESSION["message"] = "Points must be greater than 0.";
                $_SESSION["message_typee"] = "error";
                $ai_core->aiGoPage($pageUrl . "?msg=0");
                exit();
            }

            // Get expire date type and manual expire date
            $expire_date_type = isset($expire_date_type) ? trim($expire_date_type) : 'auto';
            $manual_expire_at = isset($manual_expire_at) ? trim($manual_expire_at) : null;
            
            // Validate expire date if manual type is selected
            if (($expire_date_type == 'manual' || $expire_date_type == 'end_of_day') && empty($manual_expire_at)) {
                $_SESSION["message"] = "Expire date is required when using manual or end of day expiration.";
                $_SESSION["message_typee"] = "error";
                $ai_core->aiGoPage($pageUrl . "?msg=0");
                exit();
            }

            // Prepare API request data
            $apiData = array(
                'company_id' => $company_id,
                'request_on' => 'web',
                'web_user_type' => isset($_SESSION['login_type']) ? $_SESSION['login_type'] : 'Super-Admin',
                'from_user_id' => isset($from_user_id) ? $from_user_id : '',
                'redeem_user_id' => isset($redeem_user_id) ? $redeem_user_id : '',
                
                'transaction_type' => isset($transaction_type) ? $transaction_type : 'credit',
                'points' => isset($points) ? $points : 0,
                'remarks' => isset($remarks) ? $remarks : '',
                'expire_date_type' => $expire_date_type,
                'manual_expire_at' => $manual_expire_at
            );
            // echo "<br><br>L-139 ==> " . json_encode($apiData) . "</br></br>"; exit;

            // Call API using cURL
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, SITE_URL . 'api/redeem_user_share_points_enhanced.php');
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($apiData));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

            $apiResponse = curl_exec($ch);
            $curlError = curl_error($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            // echo "<br><br>L-156 ==> " . json_encode($apiData) . "</br></br>";
            // echo "<br><br>L-153 ==> " . $apiResponse . "</br></br>";
            // echo "<br><br>L-154 ==> " . $curlError . "</br></br>";
            // echo "<br><br>L-155 ==> " . $httpCode . "</br></br>";
            // exit;
            // Check for curl errors
            if ($apiResponse === false || !empty($curlError)) {
                $_SESSION["message"] = "API connection error: " . $curlError . ". Please try again.";
                $_SESSION["message_typee"] = "error";
                $ai_core->aiGoPage($pageUrl . "?msg=0");
                exit();
            }

            $response = json_decode($apiResponse, true);

            // Check if response is valid JSON
            if (json_last_error() !== JSON_ERROR_NONE) {
                $_SESSION["message"] = "Invalid API response. Please try again.";
                $_SESSION["message_typee"] = "error";
                $ai_core->aiGoPage($pageUrl . "?msg=0");
                exit();
            }

            if ($response && isset($response['statusCode']) && $response['statusCode'] == '200') {
                $_SESSION["message"] = isset($response['message']) && !empty($response['message']) ? $response['message'] : "Points shared successfully.";
                $_SESSION["message_type"] = "success";
                $ai_core->aiGoPage($pageUrl);
                $ai_core->aiGoPage($pageUrl . "?msg=1");
            } else {
                $_SESSION["message"] = isset($response['message']) && !empty($response['message']) ? $response['message'] : "Failed to share points. Please try again.";
                $_SESSION["message_typee"] = "error";
                $ai_core->aiGoPage($pageUrl . "?msg=0");
            }
            exit();
        } else {
            // Edit mode - use direct DB update (if needed in future)
            $_SESSION["message"] = "Edit functionality not available. Please delete and create new transaction.";
            $_SESSION["message_typee"] = "error";
            $ai_core->aiGoPage($pageUrl);
            exit();
        }
    }
}

if (!$permissionEdit && $editId) {
    $ai_core->aiGoPage("404.php");
} else if (!$permissionAdd && !$editId) {
    $ai_core->aiGoPage("404.php");
}


?>
<div class="page-content">
    <?php
    $breadcrumbArray = [
        SITE_URL . 'dashboard' => 'Dashboard',
        $pageUrl => $page_nm,
        '' => $mode . ' ' . $page_nm,
    ];
    include("include/breadcrumb.php");

    // echo "<br><br>"; echo !$permissionEdit; echo "<br><br>"; echo $editId;
    // echo "<br><br>";print_r($_REQUEST);
    // echo $mode;
    ?>
    <!-- container-fluid -->

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <?php echo $page_nm; ?>
                    </h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <form id="validationForm" class="row g-3 needs-validation" novalidate method="POST" enctype="multipart/form-data">
                        <!-- Hidden Fields -->
                        <input type="hidden" name="mode" id="mode" value="<?php echo ($edit) ? 'edit' : 'add'; ?>" />
                        <?php if ($editId) {
                            echo '<input type="hidden" name="editId" id="editId" value="' . $editId . '" />';
                        } ?>

                        <?php
                        if (!$session_company_id) {
                        ?>
                            <!-- Company Selection -->
                            <div class="col-lg-3 col-md-4">
                                <div class="mb-2">
                                    <label for="company_id" class="form-label">Company <span class="text-danger">*</span></label>

                                    <?php
                                    // Fetch companies from DB
                                    $companies = $ai_db->aiGetQueryObj("SELECT id, company_name FROM company ORDER BY id ASC");

                                    // Single company handling (disable dropdown if only one company exists)
                                    $singleCompany = (count($companies) === 1) ? $companies[0] : null;
                                    $selectedCompanyID = ($edit && isset($edit->company_id)) ? $edit->company_id : '';
                                    if ($singleCompany) {
                                        echo '<input type="hidden" name="company_id" id="company_id" value="' . $selectedCompanyID . '" />';
                                    }
                                    ?>

                                    <select class="form-select company_id" id="company_id" name="company_id" required
                                        <?php if (($_REQUEST['mode'] == "view" || $singleCompany) && $selectedCompanyID) echo 'disabled'; ?>>
                                        <option value="">Select Company</option>
                                        <?php foreach ($companies as $company) {
                                            $selected = ($selectedCompanyID == $company->id || ($singleCompany && $singleCompany->id == $company->id)) ? 'selected' : '';
                                            echo "<option value='{$company->id}' {$selected}>{$company->company_name}</option>";
                                        } ?>
                                    </select>

                                    <div class="invalid-feedback">Please select a Company</div>
                                </div>
                            </div>
                        <?php
                        } else {
                        ?>
                            <input type="hidden" class="form-control company_id" id="company_id" name="company_id"
                                value="<?php echo isset($edit?->company_id) ? $edit?->company_id : $session_company_id; ?>" required>
                        <?php
                            // Get roles that can share points (Distributor, Dealer, Retailer)
                            $redeem_roles = $ai_db->aiGetQueryObj("SELECT * FROM redeem_roles WHERE is_deleted = 'No' AND company_id = $session_company_id AND name IN ('Distributor', 'Dealer', 'Retailer') ORDER BY sequence ASC, name ASC");
                        }
                        ?>

                        <!-- From User Role (Who is sharing) -->
                        <!-- <div class="col-lg-3 col-md-4">
                            <div class="mb-2">
                                <label for="from_user_role_id" class="form-label">From User Role <span class="text-danger">*</span></label>
                                <select class="form-select" id="from_user_role_id" name="from_user_role_id" required
                                    <?php if (($_REQUEST['mode'] == "view")) echo 'disabled'; ?>>
                                    <option value="">Select From User Role</option>
                                    <?php
                                    foreach ($redeem_roles as $redeem_role) {
                                        $selected = ($edit && isset($edit->from_user_role_id) && $edit->from_user_role_id == $redeem_role->id) ? 'selected' : '';
                                        echo "<option value='{$redeem_role->id}' {$selected}>{$redeem_role->name}</option>";
                                    }
                                    ?>
                                </select>
                                <small class="form-text text-muted">Select the role of the user sharing points</small>
                                <div class="invalid-feedback">Please select a From User Role</div>
                            </div>
                        </div> -->

                        <!-- From User (Who is sharing) -->
                        <!-- <div class="col-lg-3 col-md-4">
                            <div class="mb-2">
                                <label for="from_user_id" class="form-label">From User <span class="text-danger">*</span></label>
                                <select class="form-select select2" id="from_user_id" name="from_user_id" required
                                    <?php if (($_REQUEST['mode'] == "view")) echo 'disabled'; ?>>
                                    <option value="">Select From User</option>
                                </select>
                                <small class="form-text text-muted">Select the user who is sharing points</small>
                                <div class="invalid-feedback">Please select a From User</div>
                            </div>
                        </div> -->

                        <!-- To User Role (Receiver Role) -->
                        <div class="col-lg-3 col-md-4">
                            <div class="mb-2">
                                <label for="redeem_user_role_id" class="form-label">To User Role <span class="text-danger">*</span></label>
                                <select class="form-select" id="redeem_user_role_id" name="redeem_user_role_id" required
                                    <?php if (($_REQUEST['mode'] == "view")) echo 'disabled'; ?>
                                    data-selected="<?php echo ($edit && isset($edit->redeem_user_role_id)) ? $edit->redeem_user_role_id : ''; ?>">
                                    <option value="">Select To User Role</option>
                                    <?php
                                    // Load roles only if company_id is available (for edit mode)
                                    if (isset($edit?->company_id) || $session_company_id) {
                                        $companyIdForRoles = isset($edit->company_id) ? $edit->company_id : $session_company_id;
                                        $all_roles = $ai_db->aiGetQueryObj("SELECT * FROM redeem_roles WHERE is_deleted = 'No' AND Status = 'Active' AND company_id = '" . $companyIdForRoles . "' ORDER BY sequence ASC, name ASC");
                                        foreach ($all_roles as $role) {
                                            $selected = ($edit && isset($edit->redeem_user_role_id) && $edit->redeem_user_role_id == $role->id) ? 'selected' : '';
                                            echo "<option value='{$role->id}' {$selected} data-parent='{$role->parent_role_id}'>{$role->name}</option>";
                                        }
                                    }
                                    ?>
                                </select>
                                <small class="form-text text-muted">Select the role of the user receiving points</small>
                                <div class="invalid-feedback">Please select a To User Role</div>
                            </div>
                        </div>

                        <!-- To User (Receiver) -->
                        <div class="col-lg-3 col-md-4">
                            <div class="mb-2">
                                <label for="redeem_user_id" class="form-label">To User <span class="text-danger">*</span></label>
                                <select class="form-select select2" id="redeem_user_id" name="redeem_user_id" required
                                    <?php if (($_REQUEST['mode'] == "view")) echo 'disabled'; ?>
                                    data-selected="<?php echo ($edit && isset($edit->redeem_user_id)) ? $edit->redeem_user_id : ''; ?>">
                                    <option value="">Select Receiver</option>
                                    <?php
                                    // Load user if editing and role/user are available
                                    if ($editId && isset($edit->redeem_user_role_id) && isset($edit->redeem_user_id)) {
                                        $userQuery = "SELECT id, name, mobile_no, current_point FROM redeem_user 
                                                     WHERE company_id = '" . (isset($edit->company_id) ? $edit->company_id : $session_company_id) . "' 
                                                     AND redeem_role_id = '" . $edit->redeem_user_role_id . "' 
                                                     AND id = '" . $edit->redeem_user_id . "' 
                                                     AND is_deleted = 'No' 
                                                     LIMIT 1";
                                        $userData = $ai_db->aiGetQuery($userQuery);
                                        if (!empty($userData)) {
                                            $user = $userData[0];
                                            echo "<option value='{$user['id']}' selected data-current_point='{$user['current_point']}'>
                                                    {$user['name']} ({$user['mobile_no']}) - Points: {$user['current_point']}
                                                  </option>";
                                        }
                                    }
                                    ?>
                                </select>
                                <small class="form-text text-muted">Select the user receiving points</small>
                                <div class="invalid-feedback">Please select a Receiver</div>
                            </div>
                        </div>

                        <!-- transaction type  -->
                        <div class="col-lg-3 col-md-4 d-none">
                            <div class="mb-2">
                                <label for="transaction_type" class="form-label"> Select transaction type </label>

                                <select class="form-select transaction_type" id="transaction_type" name="transaction_type" required
                                    <?php if (($_REQUEST['mode'] == "view")) echo 'disabled'; ?>>
                                    <option value="">Select transaction type</option>
                                    <?php foreach ($JEEL_FLOW_PARTNR_TRANSACTION_TYPES as $key => $value) {
                                        $selected = (($edit && $edit?->transaction_type) || 'credit' == $key) ? 'selected' : '';
                                        echo "<option value='{$key}' {$selected}>{$value}</option>";
                                    } ?>
                                </select>

                                <div class="invalid-feedback">Please select a Company</div>
                            </div>
                        </div>

                        <!-- Current Points (auto show after selecting To User) -->
                        <div class="col-lg-3 col-md-4">
                            <label class="form-label">Current Points</label>
                            <input type="text" class="form-control" id="current_point" name="current_point"
                                value="" readonly placeholder="0.00">
                        </div>



                        <!-- Points -->
                        <div class="col-lg-3 col-md-4">
                            <label class="form-label">Points to Share</label>
                            <input type="number" class="form-control" id="points" name="points"
                                value="<?php echo $edit?->points ?? ''; ?>" min="1" required>
                        </div>

                        <!-- Expire Date Type -->
                        <div class="col-lg-3 col-md-4">
                            <label class="form-label">Expire Date Type <span class="text-danger">*</span></label>
                            <select class="form-select" id="expire_date_type" name="expire_date_type" required
                                <?php if (($_REQUEST['mode'] == "view")) echo 'disabled'; ?>>
                                <option value="auto" <?php echo (!isset($edit?->expire_date_type) || $edit?->expire_date_type == 'auto') ? 'selected' : ''; ?>>Auto (Based on Role Settings)</option>
                                <option value="manual" <?php echo (isset($edit?->expire_date_type) && $edit?->expire_date_type == 'manual') ? 'selected' : ''; ?>>Manual Date</option>
                                <option value="end_of_day" <?php echo (isset($edit?->expire_date_type) && $edit?->expire_date_type == 'end_of_day') ? 'selected' : ''; ?>>End of Day</option>
                            </select>
                            <small class="form-text text-muted">Select how expire date should be calculated</small>
                        </div>

                        <!-- Manual Expire Date (shown when manual or end_of_day selected) -->
                        <div class="col-lg-3 col-md-4" id="manual_expire_date_container" style="display: none;">
                            <label class="form-label">Expire Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="manual_expire_at" name="manual_expire_at"
                                value="<?php echo isset($edit?->expire_at) ? date('Y-m-d', strtotime($edit->expire_at)) : ''; ?>"
                                min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>"
                                <?php if (($_REQUEST['mode'] == "view")) echo 'disabled'; ?>>
                            <small class="form-text text-muted" id="expire_date_hint">Select expire date</small>
                        </div>

                        <!-- Remarks -->
                        <div class="col-lg-6">
                            <label class="form-label">Remarks</label>
                            <textarea class="form-control" name="remarks" id="remarks"
                                placeholder="Enter remarks"><?php echo $edit?->remarks ?? ''; ?></textarea>
                        </div>

                        <!-- Submit / Back Buttons -->
                        <div class="col-12 text-center">
                            <?php if ($_REQUEST['mode'] == 'view') { ?>
                                <a href="<?php echo $pageUrl; ?>" class="btn btn-danger">Back</a>
                            <?php } else { ?>
                                <button class="btn btn-primary me-2" type="submit" name="btn_submit">Submit</button>
                                <a href="<?php echo $pageUrl; ?>" class="btn btn-danger">Back</a>
                            <?php } ?>
                        </div>
                    </form>

                </div>

            </div>
        </div>
    </div>

</div>
<?php
// print_r($_SESSION);
// print_r($_SESSION['login_id']);
include('include/main_footer.php');

?>
<script>
    $(document).ready(function() {
        // Trigger company change to load roles if company is already selected
        var companyId = $("#company_id").val();
        if (companyId) {
            // Load roles first
            $("#company_id").trigger('change');
            
            // If editing and role is already selected, load users for that role
            var selectedRoleId = $('#redeem_user_role_id').val();
            var selectedUserId = $('#redeem_user_id').attr("data-selected");
            if (selectedRoleId && companyId) {
                // Wait for roles to load, then load users
                setTimeout(function() {
                    $('#redeem_user_role_id').trigger('change');
                }, 800);
            }
        }
    });

    // change company - Load redeem roles dynamically
    $(document).on("change", "#company_id", function() {
        var company_id = $(this).val();
        let selectRedeemRole = $('#redeem_user_role_id').attr("data-selected");
        
        // Reset role and user dropdowns
        $('#redeem_user_role_id').html('<option value="">Select To User Role</option>');
        $('#redeem_user_id').html('<option value="">Select Receiver</option>');
        $('#current_point').val('');
        
        if (company_id) {
            // Load redeem roles for the selected company
            $.ajax({
                url: "<?php echo SITE_URL . "api/redeem_master_api.php"; ?>",
                type: "GET",
                data: {
                    company_id: company_id,
                    return_type: "redeem_role_list"
                },
                dataType: "json",
                success: function(response) {
                    if (response?.statusCode == "200") {
                        $('#redeem_user_role_id').html('<option value="">Select To User Role</option>');
                        if (response?.data && response?.data.length > 0) {
                            $.each(response?.data, function(index, record) {
                                let option = "<option value='" + record.id + "'";
                                if (selectRedeemRole && selectRedeemRole == record.id) {
                                    option += " selected";
                                }
                                option += " data-parent='" + (record.parent_role_id || '') + "'>" + record.name + "</option>";
                                $('#redeem_user_role_id').append(option);
                            });
                        } else {
                            $('#redeem_user_role_id').html('<option value="">No roles available</option>');
                        }
                    } else {
                        $('#redeem_user_role_id').html('<option value="">Error loading roles</option>');
                        if (response?.message) {
                            toastr.warning(response.message, "Warning");
                        }
                    }
                },
                error: function(XMLHttpRequest, textStatus, errorThrown) {
                    console.log("Redeem Role Error:", textStatus, errorThrown);
                    $('#redeem_user_role_id').html('<option value="">Error loading roles</option>');
                    toastr.error("Error loading roles. Please try again.", "Error");
                }
            });
        } else {
            // Reset if no company selected
            $('#redeem_user_role_id').html('<option value="">Select To User Role</option>');
            $('#redeem_user_id').html('<option value="">Select Receiver</option>');
        }
    });

    // change client_code 
    $(document).on("input", "#client_code", function() {
        var company_id = $("#company_id").val();
        if (!company_id) {
            company_id = "<?php echo ($_SESSION['company_id']) ? $_SESSION['company_id'] : ""; ?>";
        }
        var is_admin = "<?php echo (isset($_SESSION['IS_MASTER_ADMIN'])) ? $_SESSION['IS_MASTER_ADMIN'] : ""; ?>";
        var login_id = "<?php echo (isset($_SESSION['aid'])) ? $_SESSION['aid'] : ""; ?>";

        // console.log(company_id);
        if (company_id && login_id) {
            $.ajax({
                url: "<?php echo SITE_URL . "api/get_customer.php"; ?>",
                type: "POST",
                data: {
                    is_admin: is_admin,
                    r_from: 'w',
                    company_id: company_id,
                    // login_id: login_id,
                    filter_by_search: $(this).val(),
                },
                dataType: "json",
                success: function(response) {
                    // const responseData = JSON.parse(response);
                    const responseData = response;
                    if (responseData?.statusCode == "200") {
                        /*
                        $('#role_id').html('<option value="">Select Role</option>');
                        // console.log("Company Role 617", responseData?.data);
                        if (responseData?.data.length > 0) {
                            $.each(responseData?.data, function(index, record) {
                                let option = "<option value='" + record.id + "'";
                                if (selectRole && selectRole == record.id) {
                                    option += "selected";
                                }
                                option += ">" + record.name + "</option>";
                                $('#role_id').append(option);
                            });
                        } else {
                            toastr.error("No role found for this company", "Error");
                        }
                            */
                    } else {
                        toastr.error("No role found for this company", "Error");
                    }
                },
                error: function(XMLHttpRequest, textStatus, errorThrown) {
                    console.log("Company XMLHttpRequest", XMLHttpRequest);
                    console.log("Company textStatus", textStatus);
                    console.log("Company errorThrown", errorThrown);
                }
            })
        }
    });

    // Load from users when from_user_role_id changes
    $(document).on("change", "#from_user_role_id", function() {
        var company_id = $("#company_id").val();
        var role_id = $(this).val();

        if (company_id && role_id) {
            $.post("<?php echo SITE_URL; ?>api/redeem_get_users.php", {
                    company_id: company_id,
                    redeem_role_id: role_id
                },
                function(res) {
                    if (res.statusCode == 200) {
                        let options = '<option value="">Select From User</option>';
                        res.data.forEach(function(u) {
                            options += `<option value="${u.id}" data-current_point="${u.current_point}">
                        ${u.name} (${u.mobile_no}) - Points: ${u.current_point}
                    </option>`;
                        });
                        $("#from_user_id").html(options);
                    } else {
                        $("#from_user_id").html('<option value="">No users found</option>');
                    }
                }, 'json');
        } else {
            $("#from_user_id").html('<option value="">Select From User Role first</option>');
        }
    });

    // Filter to_user_role_id options based on from_user_role_id (hierarchy)
    $(document).on("change", "#from_user_role_id", function() {
        var fromRoleId = $(this).val();
        if (fromRoleId) {
            // Enable all roles that are children of from_user_role_id
            $("#redeem_user_role_id option").each(function() {
                var $option = $(this);
                var parentId = $option.data('parent');
                if ($option.val() == '') {
                    $option.show();
                } else if (parentId == fromRoleId || parentId == null) {
                    // Show direct children or check if it's a descendant
                    $option.show();
                } else {
                    // Check if it's a descendant (simplified - will be validated by API)
                    $option.show(); // Show all, API will validate hierarchy
                }
            });
        }
    });

    // Load to users when redeem_user_role_id changes
    $(document).on("change", "#redeem_user_role_id", function() {
        var company_id = $("#company_id").val();
        var role_id = $(this).val();
        var selectedUserId = $('#redeem_user_id').attr("data-selected");

        if (company_id && role_id) {
            $.post("<?php echo SITE_URL; ?>api/redeem_get_users.php", {
                    company_id: company_id,
                    redeem_role_id: role_id
                },
                function(res) {
                    if (res.statusCode == 200) {
                        let options = '<option value="">Select Receiver</option>';
                        res.data.forEach(function(u) {
                            let selected = (selectedUserId && selectedUserId == u.id) ? ' selected' : '';
                            options += `<option value="${u.id}" data-current_point="${u.current_point}"${selected}>
                        ${u.name} (${u.mobile_no}) - Points: ${u.current_point}
                    </option>`;
                        });
                        $("#redeem_user_id").html(options);
                        
                        // If user was pre-selected, trigger change to update current point
                        if (selectedUserId) {
                            $('#redeem_user_id').trigger('change');
                        } else {
                            $("#current_point").val(''); // clear current point field
                        }
                    } else {
                        $("#redeem_user_id").html('<option value="">No users found</option>');
                        $("#current_point").val('');
                    }
                }, 'json');
        } else {
            $("#redeem_user_id").html('<option value="">Select To User Role first</option>');
            $("#current_point").val('');
        }
    });

    // Update current point when to user is selected
    $(document).on("change", "#redeem_user_id", function() {
        var selected = $(this).find(':selected');
        var currentPoint = selected.data('current_point') || 0;
        $("#current_point").val(currentPoint);
    });

    // Update current point when from user is selected (for reference)
    $(document).on("change", "#from_user_id", function() {
        var selected = $(this).find(':selected');
        var currentPoint = selected.data('current_point') || 0;
        // You can show this in a separate field if needed
    });

    // Handle expire date type change
    $(document).on("change", "#expire_date_type", function() {
        var expireType = $(this).val();
        var $container = $("#manual_expire_date_container");
        var $dateInput = $("#manual_expire_at");
        var $hint = $("#expire_date_hint");
        
        if (expireType == 'manual') {
            $container.show();
            $dateInput.prop('required', true);
            $hint.text('Select the exact expire date and time will be set to current time');
        } else if (expireType == 'end_of_day') {
            $container.show();
            $dateInput.prop('required', true);
            $hint.text('Expire date will be set to end of selected day (23:59:59)');
        } else {
            $container.hide();
            $dateInput.prop('required', false);
            $dateInput.val('');
        }
    });

    // Trigger change on page load to show/hide manual date field
    $(document).ready(function() {
        $("#expire_date_type").trigger('change');
    });
</script>

</body>

</html>