<?php

// error_reporting(E_ALL);

$page_nm = "Request for Gift";

include('include/main_header.php');
if (file_exists(__DIR__ . '/helpers/redeem_point_helper.php')) {
    include_once(__DIR__ . '/helpers/redeem_point_helper.php');
}

// echo "<br><br><br><br><br>";
// echo
$pageUrl = SITE_URL . "redeem_request_for_gift";
$tableName = "redeem_user_request_for_gift";

$currentYear = date("Y");
$currentMonth = strtolower(date("F"));
$imageUrl1 = "uploads/redeem/user-detail/aadhar/{$currentYear}/{$currentMonth}/";
$imageUrl2 = "uploads/redeem/user-detail/{$currentYear}/{$currentMonth}/";
$dispatchImageUrl = "uploads/redeem/dispatch/{$currentYear}/{$currentMonth}/";

$currentUrl = $_SERVER['HTTP_REFERER'];

$main_menu_id = MAIN_MENU_JEEL_LOYALITY;
$sub_menu_id = SUB_MENU_REDEEM_REQUEST_FOR_GIFT;
$permissionAdd = ($ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag') == true) ? true : false;
$permissionEdit = ($ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag') == true) ? true : false;
$permissionDelete = ($ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag') == true) ? true : false;

//  Forcefully 
$permissionAdd = false;
// $permissionDelete = false;

$mode = ($_REQUEST['mode']) ? $_REQUEST['mode'] : "Add";
// $page_nm = ($mode == "view") ? "View ".$page_nm : $page_nm;

$edit = null;
$editId = (isset($_REQUEST['eId']) && !empty($_REQUEST['eId'])) ? $_REQUEST['eId'] : null;

// echo "<br><br>";print_r($_REQUEST);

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
    if (in_array($_POST['mode'],  ['add', 'edit'])) {
        // echo "<br><br>L-55 ==> " . $editId . "</br></br>";
        // print_r($_REQUEST);
        // echo "<br><br>";
        // print_r($_FILES);
        // exit;
        if (!isset($company_id)) {
            // print_r($_POST); echo "<br><br>"; exit();
            $_SESSION["message"] = "Company id field is required.";
            $_SESSION["message_typee"] = "error";
            echo '<script type="text/javascript"> window.location.href = "' . $currentUrl . '"; </script> ';
            exit();
        }

        $redirectUrl = $pageUrl . "?msg=1";
        if ($editId) {
            $modelQuery .= " WHERE id = $editId ";
            $redirectUrl = $pageUrl . "?msg=2";
        }

        $modelQuery = "INSERT INTO $tableName SET created_at = '" . date('Y-m-d h:i:s') . "'";
        if ($editId) {
            $modelQuery = "UPDATE $tableName SET updated_at = '" . date('Y-m-d h:i:s') . "', updated_by_id = '" . $_SESSION['login_id'] . "'";
        }

        $modelQuery .= " , `company_id` = '" . $company_id . "'";

        if (!$editId) {
            $modelQuery .= " , `created_by_id` = '" . $_SESSION['login_id'] . "'";
        }

        // echo "<br><br> L-89 ==> ". $modelQuery . "<br><br>". $status;
        // exit;
        $isChangeCurrentValue = null;
        if ($status) {
            $modelQuery .= " , `status` = '" . $status . "'";
            if ($status == 'dispatch') {
                // print_r($edit); exit;
                $currentPoint = (int)$ai_db->aiGetDirectValue('redeem_user', 'current_point', ' id = "' . $edit->request_user_id . '"');
                if ($currentPoint <= 0) {
                    $_SESSION["message"] = "The user’s current points are less than zero. Points can be collected after dispatch.";
                    $_SESSION["message_typee"] = "error";
                    echo '<script type="text/javascript"> window.location.href = "' . $currentUrl . '"; </script> ';
                    exit();
                }
                if ($currentPoint) {
                    $currentPoint = $currentPoint - $edit->product_point;
                    if ($currentPoint < 0) {
                        $_SESSION["message"] = "Insufficient points in your account.";
                        $_SESSION["message_typee"] = "error";
                        echo '<script type="text/javascript"> window.location.href = "' . $currentUrl . '"; </script> ';
                        exit();
                    }

                    $updateCurrentPointQuery = 'UPDATE redeem_user SET current_point = "' . $currentPoint . '"  WHERE id = "' . $edit->request_user_id . '"';
                    $ai_db->aiQuery($updateCurrentPointQuery);
                }
                // echo $currentPoint;

                $modelQuery .= " , `dispatch_by_id` = '" . $_SESSION['login_id'] . "'";
                $modelQuery .= " , `dispatch_at` = '" . date('Y-m-d H:i:s') . "'";

                // Handle dispatch_image upload
                $dispatch_image_path = isset($_POST['dispatch_image_old']) ? $_POST['dispatch_image_old'] : '';
                if (isset($_FILES['dispatch_image']) && $_FILES['dispatch_image']['error'] === 0) {
                    // Create upload folder recursively (aiUpload only does mkdir without recursive)
                    $dispatchUploadDir = __DIR__ . '/' . $dispatchImageUrl;
                    if (!is_dir($dispatchUploadDir)) {
                        mkdir($dispatchUploadDir, 0777, true);
                    }
                    // echo "<br><br> L-128 ==> " . $dispatchUploadDir;
                    // exit;
                    $uploadedFile = $ai_core->aiUpload($_FILES['dispatch_image'], $dispatchUploadDir, 'image', isset($_POST['dispatch_image_old']) ? $_POST['dispatch_image_old'] : '');
                    if (!empty($uploadedFile)) {
                        $dispatch_image_path = $dispatchImageUrl . $uploadedFile;
                    }
                }
                // echo "<br><br> L-133 ==> ";
                // exit;
                $modelQuery .= " , `dispatch_image` = '" . addslashes($dispatch_image_path ?? '') . "'";
            } else if ($status == 'cancel') {
                $modelQuery .= " , `cancel_by_id` = '" . $_SESSION['login_id'] . "'";
                $modelQuery .= " , `cancel_at` = '" . date('Y-m-d h:i:s') . "'";
            }
        }

        if ($editId) {
            $modelQuery .= " WHERE id = $editId ";
            if (isset($session_company_id) && !empty($session_company_id)) {
                $modelQuery .= " AND company_id = '" . $session_company_id . "' ";
            }
        }

        // echo "<br><br>" . $modelQuery;
        // exit;

        //  Add Or Edit
        $ai_db->aiQuery($modelQuery);

        // When admin dispatches gift from admin panel, notify the requesting user
        if ($editId && isset($status) && $status === 'dispatch' && function_exists('sendRedeemGiftStatusNotification')) {
            try {
                sendRedeemGiftStatusNotification($ai_db, $company_id, $editId, 'dispatch');
            } catch (Exception $e) {
                if (function_exists('logMessage')) {
                    logMessage("EXCEPTION in sendRedeemGiftStatusNotification (dispatch): " . $e->getMessage(), 'redeem_request_for_gift');
                }
            }
        }

        $ai_core->aiGoPage($redirectUrl);
        exit();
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
                            $redeem_roles = $ai_db->aiGetQueryObj("SELECT * FROM redeem_roles WHERE company_id = $session_company_id ORDER BY id ASC");
                        }
                        ?>

                        <div class="col-lg-3 col-md-4">
                            <div class="mb-2">
                                <label for="redeem_role_id" class="form-label"> Requested Date </label>
                                <input type="text" class="form-control " value="<?php echo (!empty($edit->created_at) && strtotime($edit->created_at)) ? date('d-m-Y H:i A', strtotime($edit->created_at)) : ''; ?>" disabled>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-4">
                            <div class="mb-2">
                                <label for="redeem_role_id" class="form-label"> User Name </label>
                                <input type="text" class="form-control " value="<?php echo $ai_db->aiGetDirectValue('redeem_user', 'name', ' id =' . $edit->request_user_id . " AND company_id ='" . $edit->company_id . "'"); ?>" disabled>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4">
                            <div class="mb-2">
                                <label for="redeem_role_id" class="form-label"> User Mobile </label>
                                <input type="text" class="form-control " value="<?php echo $ai_db->aiGetDirectValue('redeem_user', 'mobile_no', ' id =' . $edit->request_user_id . " AND company_id ='" . $edit->company_id . "'"); ?>" disabled>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4">
                            <div class="mb-2">
                                <label for="redeem_role_id" class="form-label"> User Current Point </label>
                                <input type="text" class="form-control " value="<?php echo $ai_db->aiGetDirectValue('redeem_user', 'current_point', ' id =' . $edit->request_user_id . " AND company_id ='" . $edit->company_id . "'"); ?>" disabled>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-4">
                            <div class="mb-2">
                                <label for="redeem_role_id" class="form-label"> Product Name </label>
                                <input type="text" class="form-control " value="<?php echo htmlspecialchars($ai_db->aiGetDirectValue('redeem_gift_product_master', 'product_name', ' id =' . $edit->redeem_product_id . " AND company_id ='" . $edit->company_id . "'")); ?>" disabled>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-4">
                            <div class="mb-2">
                                <label for="redeem_role_id" class="form-label"> Product Image </label>
                                <!-- <input type="text" class="form-control " value="<?php echo $ai_db->aiGetDirectValue('redeem_gift_product_master', 'product_image', ' id =' . $edit->redeem_product_id . " AND company_id ='" . $edit->company_id . "'"); ?>" disabled> -->
                                <br>
                                <img src="<?php echo SITE_URL . $ai_db->aiGetDirectValue('redeem_gift_product_master', 'product_image', ' id =' . $edit->redeem_product_id . " AND company_id ='" . $edit->company_id . "'"); ?>" width="100" />
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-4">
                            <div class="mb-2">
                                <label for="redeem_role_id" class="form-label"> Product Point </label>
                                <input type="text" class="form-control " value="<?= $edit->product_point; ?>" disabled>
                            </div>
                        </div>

                        <!--Address (Text Box)-->
                        <div class="col-lg-3 col-md-4">
                            <div class="mb-2">
                                <label for="address" class="form-label">Address </label>
                                <input type="text" class="form-control" id="address" value="<?php echo isset($edit?->address) ? htmlspecialchars($edit?->address, ENT_QUOTES, 'UTF-8') : ''; ?>"
                                    placeholder="Enter Address"
                                    maxlength="255"
                                    disabled
                                    <?php if (isset($_REQUEST['mode']) && $_REQUEST['mode'] == "view") echo 'disabled'; ?>>
                                <div class="invalid-feedback">Please enter the Address</div>
                            </div>
                        </div>

                        <!-- Coutnry  -->
                        <div class="col-lg-3 col-md-4 d-none">
                            <div class="mb-2">
                                <label for="redeem_role_id" class="form-label"> Coutnry </label>
                                <input type="text" class="form-control " value="<?php echo $ai_db->aiGetDirectValue('country', 'country_name', ' id =' . $edit->country_id); ?>" disabled>
                            </div>
                        </div>

                        <!-- state  -->
                        <div class="col-lg-3 col-md-4">
                            <div class="mb-2">
                                <label for="redeem_role_id" class="form-label"> State </label>
                                <input type="text" class="form-control " value="<?php echo $ai_db->aiGetDirectValue('state', 'state_name', ' id =' . $edit->state_id); ?>" disabled>
                            </div>
                        </div>

                        <!-- city  -->
                        <div class="col-lg-3 col-md-4">
                            <div class="mb-2">
                                <label for="redeem_role_id" class="form-label"> State </label>
                                <input type="text" class="form-control " value="<?php echo $ai_db->aiGetDirectValue('city', 'city_name', ' id =' . $edit->city_id); ?>" disabled>
                            </div>
                        </div>

                        <!-- pincode  -->
                        <div class="col-lg-3 col-md-4">
                            <div class="mb-2">
                                <label for="redeem_role_id" class="form-label"> State </label>
                                <input type="text" class="form-control " value="<?php echo $edit->pincode; ?>" disabled>
                            </div>
                        </div>
                        <?php
                        $fromStatus = JEEL_FLOW_GIFT_REQUEST_STATUS;
                        $isDisabled = false;
                        if ($edit?->status == "dispatch") {
                            $isDisabled = true;
                            $fromStatus = [];
                            $fromStatus['dispatch'] = "Dispatch";
                        } else if ($edit?->status == "cancel") {
                            $isDisabled = true;
                            $fromStatus = [];
                            $fromStatus['cancel'] = "Cancel";
                        }
                        ?>

                        <!-- Status -->
                        <div class="col-lg-3 col-md-4">
                            <label for="status" class="label">Status</label>
                            <span class="text-danger">*</span>
                            <select class="form-select" id="gift_status" name="status" required
                                <?php if (($_REQUEST['mode'] == "view") || $isDisabled) echo 'disabled'; ?>>
                                <option value="">Select Status</option>
                                <?php
                                foreach ($fromStatus as $key => $value) {
                                ?>
                                    <option value="<?= $key ?>" <?php echo (isset($edit?->status) && $edit?->status == $key) ? 'selected' : ''; ?>><?= $value ?></option>
                                <?php
                                }
                                ?>
                            </select>
                            <div class="invalid-feedback">Please select the Status</div>
                        </div>

                        <!-- Dispatch Image (shown only when Status = Dispatch) -->
                        <div class="col-lg-3 col-md-4" id="dispatch_image_container" style="display: <?php echo (isset($edit?->status) && $edit?->status == 'dispatch') ? 'block' : 'none'; ?>;">
                            <div class="mb-2">
                                <label for="dispatch_image" class="form-label">Dispatch Image</label>
                                <input type="file" class="form-control" id="dispatch_image" name="dispatch_image" accept="image/*">
                                <input type="hidden" name="dispatch_image_old" value="<?php echo isset($edit?->dispatch_image) ? htmlspecialchars($edit?->dispatch_image, ENT_QUOTES, 'UTF-8') : ''; ?>">
                                <?php if (isset($edit?->dispatch_image) && !empty($edit?->dispatch_image)) { ?>
                                    <div class="mt-2">
                                        <img src="<?php echo SITE_URL . $edit->dispatch_image; ?>" alt="Dispatch" width="100" class="border rounded">
                                    </div>
                                <?php } ?>
                            </div>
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

include('include/main_footer.php');

?>
<script>
    $(document).ready(function() {
        $("#company_id").trigger('change');

        // Initially disable state and city if no selection
        if ($('#country_id').val() == '') {
            $('#state_id').prop('disabled', true);
            $('#city_id').prop('disabled', true);
            $('#route_id').prop('disabled', true);
        }
        var company_id = $('.company_id').val();
        if (company_id != '') {
            $(".company_id").trigger('change');
        }

        // Show/hide dispatch_image field based on status
        function toggleDispatchImageField() {
            var status = $('#gift_status').val();
            if (status === 'dispatch') {
                $('#dispatch_image_container').show();
            } else {
                $('#dispatch_image_container').hide();
            }
        }
        toggleDispatchImageField();
        $(document).on('change', '#gift_status', toggleDispatchImageField);
    });



    // change company 
    $(document).on("change", "#company_id", function() {
        var company_id = $(this).val();
        let selectRole = $('#role_id').attr("data-selected");
        // console.log(company_id);
        if (company_id) {
            $.ajax({
                url: "<?php echo SITE_URL . "api/company_role.php"; ?>",
                type: "POST",
                data: {
                    company_id: company_id
                },
                dataType: "json",
                success: function(response) {
                    // const responseData = JSON.parse(response);
                    const responseData = response;
                    if (responseData?.statusCode == "200") {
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
</script>

<?php include("ajax/ajax_country_state_city_area_assign.php"); ?>

</body>

</html>