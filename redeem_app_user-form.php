<?php

// error_reporting(E_ALL);

$page_nm = "Redeem App User";

include('include/main_header.php');

// echo "<br><br><br><br><br>";
// echo
$pageUrl = SITE_URL . "redeem_app_user";
$tableName = "redeem_user";

$currentYear = date("Y");
$currentMonth = strtolower(date("F"));
$imageUrl1 = "uploads/redeem/user-detail/aadhar/{$currentYear}/{$currentMonth}/";
$imageUrl2 = "uploads/redeem/user-detail/{$currentYear}/{$currentMonth}/";

$currentUrl = $_SERVER['HTTP_REFERER'];

$main_menu_id = MAIN_MENU_JEEL_LOYALITY;
$sub_menu_id = SUB_MENU_REDEEM_APP_USER;
$permissionAdd = ($ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag') == true) ? true : false;
$permissionEdit = ($ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag') == true) ? true : false;
$permissionDelete = ($ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag') == true) ? true : false;

$mode = ($_REQUEST['mode']) ? $_REQUEST['mode'] : "Add";
// $page_nm = ($mode == "view") ? "View ".$page_nm : $page_nm;

$edit = null;
$editId = (isset($_REQUEST['eId']) && !empty($_REQUEST['eId'])) ? $_REQUEST['eId'] : null;

// echo "<br><br>";print_r($_REQUEST);

if ($editId) {
    // $mode = "Edit";
    $page_nm = $page_nm;
    $editQuery = "SELECT * FROM $tableName WHERE id = '" . $editId . "'";
    $edit = $ai_db->aiGetQueryObj($editQuery);

    $edit = (isset($edit[0]) && !empty($edit[0])) ? $edit[0] : null;
    // print_r($edit);
}

if ($_POST['mode'] && isset($_POST['mode'])) {

    extract($_POST);
    $editId = (isset($_POST['editId'])) ? $_POST['editId'] : null;
    if (in_array($_POST['mode'],  ['add', 'edit'])) {
        // echo "<br><br>L-47 ==> " . $editId . "</br></br>";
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
        // DUPLICATE CHECK
        $duplicateCheckQuery = "SELECT * FROM $tableName WHERE company_id = '$company_id' AND (mobile_no = '$mobile_no' OR aadhar_number = '$aadhar_number') AND is_deleted = 'No' ";
        if ($editId) {
            $duplicateCheckQuery .= " AND id != $editId ";
        }
        // echo $duplicateCheckQuery; exit();

        $duplicateResult = $ai_db->aiGetQueryObj($duplicateCheckQuery);

        if (count($duplicateResult) > 0) {
            $duplicateResult = (isset($duplicateResult[0])) ? $duplicateResult[0] : [];
            $duplicateError = "This user already exists for this company!";
            if ($duplicateResult?->aadhar_number == $aadhar_number) {
                $duplicateError = "This user aadhar number already exists for this company!";
            }
            if ($duplicateResult?->mobile_no == $mobile_no) {
                $duplicateError = "This user mobile no already exists for this company!";
            }
            // echo "<pre>"; print_r($duplicateResult); print_r($_POST); exit();

            $_SESSION["message"] = $duplicateError;
            $_SESSION["message_typee"] = "error";
            echo '<script type="text/javascript"> window.location.href = "' . $currentUrl . '"; </script> ';
            exit();
        }

        $redirectUrl = $pageUrl . "?msg=1";
        if ($editId) {
            $modelQuery .= " WHERE id = $editId ";
            $redirectUrl = $pageUrl . "?msg=2";
        }

        // echo $modelQuery; echo "<pre>"; print_r($_REQUEST); print_r($_FILES);  exit();
        // Create upload folders recursively (aiUpload only does mkdir without recursive)
        if (!is_dir($imageUrl1)) mkdir($imageUrl1, 0777, true);
        if (!is_dir($imageUrl2)) mkdir($imageUrl2, 0777, true);

        $aadhar_image_1_path = $_REQUEST['aadhar_image_1_old'];
        if ($_FILES['aadhar_image_1']['error'] == 0) {
            $aadhar_image_1_path = $ai_core->aiUpload($_FILES['aadhar_image_1'], $imageUrl1, 'image', $_POST['aadhar_image_1_old']);
            $aadhar_image_1_path = $imageUrl1 . $aadhar_image_1_path;
        }

        $aadhar_image_2_path = $_REQUEST['aadhar_image_2_old'];
        if ($_FILES['aadhar_image_2']['error'] == 0) {
            $aadhar_image_2_path = "";
            $aadhar_image_2_path = $ai_core->aiUpload($_FILES['aadhar_image_2'], $imageUrl1, 'image', $_POST['aadhar_image_2_old']);
            $aadhar_image_2_path = $imageUrl1 . $aadhar_image_2_path;
        }

        $profile_photo_path = $_REQUEST['profile_photo_old'];
        if ($_FILES['profile_photo']['error'] == 0) {
            $profile_photo_path = "";
            $profile_photo_path = $ai_core->aiUpload($_FILES['profile_photo'], $imageUrl2, 'image', $_POST['profile_photo_old']);
            $profile_photo_path = $imageUrl2 . $profile_photo_path;
        }

        $modelQuery = "INSERT INTO $tableName SET created_at = '" . date('Y-m-d h:i:s') . "'";
        if ($editId) {
            $modelQuery = "UPDATE $tableName SET updated_at = '" . date('Y-m-d h:i:s') . "'";
        }

        $modelQuery .= " , `company_id` = '" . $company_id . "'";

        $modelQuery .= " , `redeem_role_id` = '" . $redeem_role_id . "'";
        $modelQuery .= " , `mobile_no` = '" . $mobile_no . "'";
        $modelQuery .= " , `name` = '" . $name . "'";
        $modelQuery .= " , `email` = '" . $email . "'";
        $modelQuery .= " , `aadhar_number` = '" . $aadhar_number . "'";
        $modelQuery .= " , `aadhar_image_1` = '" . $aadhar_image_1_path . "'";
        $modelQuery .= " , `aadhar_image_2` = '" . $aadhar_image_2_path . "'";
        $modelQuery .= " , `profile_photo` = '" . $profile_photo_path . "'";
        $modelQuery .= " , `address` = '" . $address . "'";
        $modelQuery .= " , `country_id` = '" . $country_id . "'";
        $modelQuery .= " , `state_id` = '" . $state_id . "'";
        $modelQuery .= " , `city_id` = '" . $city_id . "'";
        if (!$editId) {
            $modelQuery .= " , `created_by_id` = '" . $_SESSION['login_id'] . "'";
        }
        // $modelQuery .= " , `status` = '" . STATUS_ACTIVE . "'";
        if ($status) {
            $modelQuery .= " , `status` = '" . $status . "'";
        } else {
            $modelQuery .= " , `status` = '" . STATUS_ACTIVE . "'";
        }

        if ($editId) {
            $modelQuery .= " WHERE id = $editId ";
        }

        // echo "<br><br>" . $modelQuery;
        // exit;

        //  Add Or Edit
        $ai_db->aiQuery($modelQuery);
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
        '' => ucfirst($mode) . ' ' . $page_nm,
    ];
    include("include/breadcrumb.php");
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
                            <div class="col-md-4">
                                <div class="mb-2">
                                    <label for="company_id" class="form-label">Company <span class="text-danger">*</span></label>

                                    <?php
                                    // Fetch companies from DB
                                    $companies = $ai_db->aiGetQueryObj("SELECT id, company_name FROM company ORDER BY id ASC");

                                    // Single company handling (disable dropdown if only one company exists)
                                    $singleCompany = (count($companies) === 1) ? $companies[0] : null;
                                    $selectedCompanyID = ($edit && isset($edit?->company_id)) ? $edit?->company_id : '';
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
                            $redeem_roles = $ai_db->aiGetQueryObj("SELECT * FROM redeem_roles WHERE company_id = $session_company_id AND is_deleted = 'No' ORDER BY id ASC");
                        }
                        ?>

                        <div class="col-md-4">
                            <div class="mb-2">
                                <label for="redeem_role_id" class="form-label">Select Redeem Role <span class="text-danger">*</span></label>

                                <select class="form-select redeem_role_id" id="redeem_role_id" name="redeem_role_id" required
                                    <?php if (($_REQUEST['mode'] == "view")) echo 'disabled'; ?>
                                    data-selected="<?php echo ($edit && isset($edit?->redeem_role_id)) ? $edit?->redeem_role_id : ''; ?>">
                                    <option value="">Select Redeem Role</option>
                                    <?php 
                                    if (isset($redeem_roles) && count($redeem_roles) > 0) {
                                        foreach ($redeem_roles as $redeem_role) {
                                            $selected = ($edit && $edit?->redeem_role_id == $redeem_role->id) ? 'selected' : '';
                                            echo "<option value='{$redeem_role->id}' {$selected}>{$redeem_role->name}</option>";
                                        }
                                    }
                                    ?>
                                </select>

                                <div class="invalid-feedback">Please select a Company</div>
                            </div>
                        </div>

                        <!-- Mobile No -->
                        <div class="col-md-4">
                            <label for="mobile_no" class="label">Mobile No</label>
                            <span class="text-danger">*</span>
                            <input type="text" class="form-control" id="mobile_no" name="mobile_no"
                                value="<?php echo isset($edit?->mobile_no) ? $edit?->mobile_no : ''; ?>"
                                placeholder="Enter Mobile No"
                                <?php if ($_REQUEST['mode'] == "view") {
                                    echo 'disabled';
                                } ?> required>
                            <div class="invalid-feedback">Please enter the Mobile No</div>
                        </div>

                        <!-- Name -->
                        <div class="col-md-4">
                            <label for="name" class="label">Name</label>
                            <span class="text-danger">*</span>
                            <input type="text" class="form-control" id="name" name="name"
                                value="<?php echo isset($edit?->name) ? $edit?->name : ''; ?>"
                                placeholder="Enter Name"
                                <?php if ($_REQUEST['mode'] == "view") {
                                    echo 'disabled';
                                } ?> required>
                            <div class="invalid-feedback">Please enter the name</div>
                        </div>

                        <!-- email -->
                        <div class="col-md-4">
                            <label for="email" class="label">Email</label>
                            <span class="text-danger">*</span>
                            <input type="text" class="form-control" id="email" name="email"
                                value="<?php echo isset($edit?->email) ? $edit?->email : ''; ?>"
                                placeholder="Enter min purches point"
                                <?php if ($_REQUEST['mode'] == "view") {
                                    echo 'disabled';
                                } ?>>
                            <div class="invalid-feedback">Please enter the emails</div>
                        </div>

                        <!--Address (Text Box)-->
                        <div class="col-md-4">
                            <div class="mb-2">
                                <label for="address" class="form-label">Address </label>
                                <input type="text" class="form-control" id="address" name="address"
                                    value="<?php echo isset($edit?->address) ? htmlspecialchars($edit?->address, ENT_QUOTES, 'UTF-8') : ''; ?>"
                                    placeholder="Enter Address"
                                    maxlength="255"
                                    <?php if (isset($_REQUEST['mode']) && $_REQUEST['mode'] == "view") echo 'disabled'; ?>>
                                <div class="invalid-feedback">Please enter the Address</div>
                            </div>
                        </div>

                        <!--Country (Drop down)-->
                        <div class="col-md-4">
                            <div class="mb-4">
                                <label for="address" class="form-label">Country</label>

                                <?php
                                $selectedCountryID = isset($edit?->country_id) ? $edit?->country_id : '';
                                ?>

                                <select class="form-select select2" id="country_id" name="country_id"
                                    <?php if (($_REQUEST['mode'] == "view")) echo 'disabled'; ?> data-selected="<?php echo $selectedCountryID; ?>">
                                    <option value="">Select Country</option>
                                </select>

                                <!-- Optional: remove this if not needed -->
                                <!-- <div class="invalid-feedback">Please select the Country Name</div> -->
                            </div>
                        </div>

                        <!--State (Drop down)-->
                        <div class="col-md-4">
                            <div class="mb-4">
                                <label for="State" class="form-label">State</label>
                                <?php
                                $selectedStateID = isset($edit?->state_id) ? $edit?->state_id : '';
                                $is_state_disabled = (empty($selectedCountryID) || $_REQUEST['mode'] == "view") ? 'disabled' : '';
                                ?>

                                <select class="form-select" id="state_id" name="state_id" <?php echo $is_state_disabled; ?> data-selected="<?php echo $selectedStateID; ?>" <?php if (($_REQUEST['mode'] == "view")) echo 'disabled'; ?>>
                                    <option value="">Select State</option>
                                </select>

                                <!-- Optional: remove this if not needed -->
                                <!-- <div class="invalid-feedback">Please select the State Name</div> -->
                            </div>
                        </div>

                        <!--City (Drop down)-->
                        <div class="col-md-4">
                            <div class="mb-4">
                                <label for="City" class="form-label">City</label>

                                <?php
                                $selectedCityID = isset($edit?->city_id) ? $edit?->city_id : '';
                                $is_city_disabled = (empty($selectedStateID) || $_REQUEST['mode'] == "view") ? 'disabled' : '';
                                ?>

                                <select class="form-select" id="city_id" name="city_id" <?php echo $is_city_disabled; ?> data-selected="<?php echo $selectedCityID; ?>">
                                    <option value="">Select City</option>
                                </select>

                                <!-- Optional: remove this if not needed -->
                                <!-- <div class="invalid-feedback">Please select the City Name</div> -->
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="col-md-4">
                            <label for="status" class="label">Status</label>
                            <span class="text-danger">*</span>
                            <select class="form-select" id="" name="status" required
                                <?php if (($_REQUEST['mode'] == "view")) echo 'disabled'; ?>>
                                <option value="">Select Status</option>
                                <!-- JEEL_FLOW_PARTNER_STATUS -->
                                <?php
                                foreach (JEEL_FLOW_PARTNER_STATUS as $key => $value) {
                                ?>
                                    <option value="<?= $key ?>" <?php echo (isset($edit?->status) && $edit?->status == $key) ? 'selected' : ''; ?>><?= $value ?></option>
                                <?php
                                }
                                ?>
                            </select>
                            <div class="invalid-feedback">Please select the Status</div>
                        </div>

                        <!-- aadhar_number -->
                        <div class="col-md-4">
                            <label for="aadhar_number" class="label">Aadhar Number</label>
                            <span class="text-danger">*</span>
                            <input type="text" class="form-control" id="aadhar_number" name="aadhar_number"
                                value="<?php echo isset($edit?->aadhar_number) ? $edit?->aadhar_number : ''; ?>"
                                placeholder="Enter aadhar number"
                                <?php if ($_REQUEST['mode'] == "view") {
                                    echo 'disabled';
                                } ?>>
                            <div class="invalid-feedback">Please enter the aadhar numbers</div>
                        </div>

                        <!-- Aadhar Image 1 -->
                        <div class="col-md-4">
                            <label class="form-label">
                                Aadhar Image 1
                                <small class="text-muted">minimum image size 512 x 512</small>
                            </label>
                            <?php if ($_REQUEST['mode'] != "view") { ?>
                                <div class="border border-secondary rounded d-flex align-items-center justify-content-center" style="height: 150px; background-color: #f9f9f9;">
                                    <input type="file" class="form-control" style="opacity: 0; position: absolute; height: 150px; width: 100%;" id="aadhar_image_1" name="aadhar_image_1" onchange="previewImage(event, 'headerImagePreview')" accept="image/*">
                                    <p class="text-muted m-0">Drop in your image or click the box to add one!</p>
                                </div>
                            <?php } ?>
                            <!-- Image Preview Box -->
                            <div style="margin-top: 10px;">
                                <img id="headerImagePreview" src="<?php echo $edit?->aadhar_image_1 ? SITE_URL . $edit?->aadhar_image_1 : '#'; ?>" alt="Image Preview" style="display: <?php echo $edit?->aadhar_image_1 ? 'block' : 'none'; ?>; width: 300px;  object-fit: cover; border: 1px solid #ddd;" onerror="this.onerror=null; this.src=''; this.style.display='none';">
                                <input type="hidden" name="aadhar_image_1_old" value="<?php echo $edit?->aadhar_image_1; ?>">
                            </div>
                        </div>

                        <!-- Aadhar Image 2 -->
                        <div class="col-md-4">
                            <label class="form-label">
                                Aadhar Image 2
                                <small class="text-muted">minimum image size 512 x 512</small>
                            </label>
                            <?php if ($_REQUEST['mode'] != "view") { ?>
                                <div class="border border-secondary rounded d-flex align-items-center justify-content-center" style="height: 150px; background-color: #f9f9f9;">
                                    <input type="file" class="form-control" style="opacity: 0; position: absolute; height: 150px; width: 100%;" id="aadhar_image_2" name="aadhar_image_2" onchange="previewImage(event, 'aadharImage2Preview')" accept="image/*">
                                    <p class="text-muted m-0">Drop in your image or click the box to add one!</p>
                                </div>
                            <?php } ?>
                            <!-- Image Preview Box -->
                            <div style="margin-top: 10px;">
                                <img id="aadharImage2Preview" src="<?php echo $edit?->aadhar_image_2 ? SITE_URL . $edit?->aadhar_image_2 : '#'; ?>" alt="Image Preview" style="display: <?php echo $edit?->aadhar_image_2 ? 'block' : 'none'; ?>; width: 300px;  object-fit: cover; border: 1px solid #ddd;" onerror="this.onerror=null; this.src=''; this.style.display='none';">
                                <input type="hidden" name="aadhar_image_2_old" value="<?php echo $edit?->aadhar_image_2; ?>">
                            </div>
                        </div>

                        <!-- Profile Photo -->
                        <div class="col-md-4">
                            <label class="form-label">
                                Profile Photo
                                <small class="text-muted">minimum image size 512 x 512</small>
                            </label>
                            <?php if ($_REQUEST['mode'] != "view") { ?>
                                <div class="border border-secondary rounded d-flex align-items-center justify-content-center" style="height: 150px; background-color: #f9f9f9;">
                                    <input type="file" class="form-control" style="opacity: 0; position: absolute; height: 150px; width: 100%;" id="profile_photo" name="profile_photo" onchange="previewImage(event, 'profilePhotoPreview')" accept="image/*">
                                    <p class="text-muted m-0">Drop in your image or click the box to add one!</p>
                                </div>
                            <?php } ?>
                            <!-- Image Preview Box -->
                            <div style="margin-top: 10px;">
                                <img id="profilePhotoPreview" src="<?php echo $edit?->profile_photo ? SITE_URL . $edit?->profile_photo : '#'; ?>" alt="Image Preview" style="display: <?php echo $edit?->profile_photo ? 'block' : 'none'; ?>; width: 300px;  object-fit: cover; border: 1px solid #ddd;" onerror="this.onerror=null; this.src=''; this.style.display='none';">
                                <input type="hidden" name="profile_photo_old" value="<?php echo $edit?->profile_photo; ?>">
                            </div>
                        </div>
                        
                        <!-- Verification Section (Only for Partner Role) -->
                        <?php
                        if ($editId) {
                            // Get user role name
                            $userRoleQuery = "SELECT rr.name as role_name FROM redeem_user ru
                                            LEFT JOIN redeem_roles rr ON ru.redeem_role_id = rr.id
                                            WHERE ru.id = '" . $editId . "' AND ru.company_id = '" . (isset($edit->company_id) ? $edit->company_id : $session_company_id) . "'
                                            LIMIT 1";
                            $userRoleData = $ai_db->aiGetQuery($userRoleQuery);
                            $userRoleName = !empty($userRoleData) && isset($userRoleData[0]['role_name']) ? strtolower(trim($userRoleData[0]['role_name'])) : '';
                            $isPartner = ($userRoleName == 'partner');
                            
                            if ($isPartner) {
                                $currentStatus = isset($edit->status) ? $edit->status : '';
                                $verifiedBy = isset($edit->verified_by_id) ? $edit->verified_by_id : null;
                                $verifiedAt = isset($edit->verified_at) ? $edit->verified_at : null;
                                $verificationRemarks = isset($edit->verification_remarks) ? $edit->verification_remarks : '';
                                $isPendingVerification = ($currentStatus == 'verify-pending');
                                
                        ?>

                        <div id="partner-verification-details-container" style="<?php echo $isPartner ? 'display: block;' : 'display: none;'; ?>">
                            <div class="col-12">
                                <hr>
                                <h5 class="mb-3">Partner Verification Details</h5>
                            </div>
                            
                            <!-- Verification Status Badge -->
                            <div class="col-md-4">
                                <div class="mb-2">
                                    <label class="form-label">Verification Status</label>
                                    <div>
                                        <?php
                                        $badgeClass = 'secondary';
                                        $badgeText = 'Pending Verification';
                                        if ($currentStatus == 'Active') {
                                            $badgeClass = 'success';
                                            $badgeText = 'Verified (Active)';
                                        } else if ($currentStatus == 'verify-rejected') {
                                            $badgeClass = 'danger';
                                            $badgeText = 'Rejected';
                                        } else if ($currentStatus == 'verify-pending') {
                                            $badgeClass = 'warning';
                                            $badgeText = 'Pending Verification';
                                        }
                                        ?>
                                        <span class="badge bg-<?php echo $badgeClass; ?> fs-6"><?php echo $badgeText; ?></span>
                                    </div>
                                </div>
                            </div>

                            <!-- Current Status Display -->
                            <div class="col-md-4">
                                <div class="mb-2">
                                    <label class="form-label">Current Status</label>
                                    <input type="text" class="form-control" value="<?php echo ucfirst(str_replace('-', ' ', $currentStatus)); ?>" disabled>
                                </div>
                            </div>

                            <!-- Verification Actions (only if pending verification) -->
                            <?php if ($isPendingVerification && $_REQUEST['mode'] != 'view') { ?>
                            <div class="col-12">
                                <div class="card border-primary">
                                    <div class="card-header bg-primary text-white">
                                        <h6 class="text-white">Verify Partner User</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-12 mb-3">
                                                <label class="form-label">Verification Remarks</label>
                                                <textarea class="form-control" id="verification_remarks" rows="3" placeholder="Enter verification remarks (optional)"><?php echo htmlspecialchars($verificationRemarks); ?></textarea>
                                            </div>
                                            <div class="col-md-12">
                                                <button type="button" class="btn btn-success me-2" onclick="verifyPartnerUser('verify')">
                                                    <i class="fa fa-check"></i> Verify User (Set to Active)
                                                </button>
                                                <button type="button" class="btn btn-danger" onclick="verifyPartnerUser('reject')">
                                                    <i class="fa fa-times"></i> Reject Verification
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php } ?>

                            <!-- Verification Details (if verified/rejected) -->
                            <?php if (!$isPendingVerification && !empty($verifiedAt)) { ?>
                            <div class="col-12">
                                <div class="alert alert-<?php echo $currentStatus == 'Active' ? 'success' : 'danger'; ?>">
                                    <strong>Verification <?php echo $currentStatus == 'Active' ? 'Verified' : 'Rejected'; ?>:</strong><br>
                                    <?php if ($verifiedBy) { ?>
                                        Verified by: <?php echo $ai_core->aiGetValue('team_person', 'team_person_type_name', 'id', $verifiedBy); ?><br>
                                    <?php } ?>
                                    Verified at: <?php echo date('d-m-Y H:i A', strtotime($verifiedAt)); ?><br>
                                    <?php if (!empty($verificationRemarks)) { ?>
                                        Remarks: <?php echo htmlspecialchars($verificationRemarks); ?>
                                    <?php } ?>
                                </div>
                            </div>
                            <?php } ?>

                            <?php
                                } // End if isPartner
                            } // End if editId
                            ?>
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
        // Initially disable state and city if no selection
        if ($('#country_id').val() == '') {
            $('#state_id').prop('disabled', true);
            $('#city_id').prop('disabled', true);
            $('#route_id').prop('disabled', true);
        }

        if ($('#redeem_role_id').val() == '<?php echo $partnerRoleId; ?>') {
            $("#partner-verification-details-container").show();
        } else {
            $("#partner-verification-details-container").hide();
        }
        
        var company_id = $('.company_id').val();
        if (company_id != '') {
            // Trigger company change to load redeem roles
            $("#company_id").trigger('change');
        } else {
            // If no company selected, show empty redeem role dropdown
            $('#redeem_role_id').html('<option value="">Select Redeem Role</option>');
        }
    });



    // change company 
    $(document).on("change", "#company_id", function() {
        var company_id = $(this).val();
        let selectRole = $('#role_id').attr("data-selected");
        let selectRedeemRole = $('#redeem_role_id').attr("data-selected") || '<?php echo isset($edit?->redeem_role_id) ? $edit?->redeem_role_id : ''; ?>';
        
        // console.log(company_id);
        if (company_id) {
            // Load company roles (if role_id exists)
            if ($('#role_id').length > 0) {
                $.ajax({
                    url: "<?php echo SITE_URL . "api/company_role.php"; ?>",
                    type: "POST",
                    data: {
                        company_id: company_id
                    },
                    dataType: "json",
                    success: function(response) {
                        const responseData = response;
                        if (responseData?.statusCode == "200") {
                            $('#role_id').html('<option value="">Select Role</option>');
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
                });
            }
            
            // Load redeem roles
            $.ajax({
                url: "<?php echo SITE_URL . "api/redeem_master_api.php"; ?>",
                type: "GET",
                data: {
                    company_id: company_id,
                    return_type: "redeem_role_list"
                },
                dataType: "json",
                success: function(response) {
                    const responseData = response;
                    if (responseData?.statusCode == "200") {
                        $('#redeem_role_id').html('<option value="">Select Redeem Role</option>');
                        if (responseData?.data && responseData?.data.length > 0) {
                            $.each(responseData?.data, function(index, record) {
                                let option = "<option value='" + record.id + "'";
                                if (selectRedeemRole && selectRedeemRole == record.id) {
                                    option += " selected";
                                }
                                option += ">" + record.name + "</option>";
                                $('#redeem_role_id').append(option);
                            });
                        } else {
                            $('#redeem_role_id').html('<option value="">No roles available</option>');
                        }
                    } else {
                        $('#redeem_role_id').html('<option value="">No roles available</option>');
                        if (responseData?.message) {
                            toastr.warning(responseData.message, "Warning");
                        }
                    }
                },
                error: function(XMLHttpRequest, textStatus, errorThrown) {
                    console.log("Redeem Role XMLHttpRequest", XMLHttpRequest);
                    console.log("Redeem Role textStatus", textStatus);
                    console.log("Redeem Role errorThrown", errorThrown);
                    $('#redeem_role_id').html('<option value="">Error loading roles</option>');
                }
            });
        } else {
            // Reset redeem role dropdown if no company selected
            $('#redeem_role_id').html('<option value="">Select Redeem Role</option>');
        }
    });

// Listen for change on #redeem_role_id and check if selected option value (lowercase) == 'partner'
$(document).on("change", "#redeem_role_id", function() {
    var selectedValue = ($("#redeem_role_id option:selected").text() || '').toLowerCase();
    $("#partner-verification-details-container").toggle(selectedValue == '<?php echo $partnerRoleId; ?>');
});

</script>
<?php include("ajax/ajax_country_state_city_area_assign.php"); ?>
<script>
function verifyPartnerUser(action) {
    var userId = <?php echo $editId ? $editId : 'null'; ?>;
    var companyId = <?php echo isset($edit->company_id) ? $edit->company_id : (isset($session_company_id) ? $session_company_id : 'null'); ?>;
    var remarks = $('#verification_remarks').val();
    
    if (!userId) {
        toastr.error('User ID not found', 'Error');
        return;
    }
    
    if (!companyId) {
        toastr.error('Company ID not found', 'Error');
        return;
    }
    
    if (!confirm('Are you sure you want to ' + action + ' this Partner user verification?')) {
        return;
    }
    
    $.ajax({
        url: '<?php echo SITE_URL; ?>api/redeem_user_verify.php',
        type: 'POST',
        data: {
            company_id: companyId,
            user_id: userId,
            action: action,
            verification_remarks: remarks
        },
        dataType: 'json',
        success: function(response) {
            if (response.statusCode == '200') {
                toastr.success(response.message, 'Success');
                setTimeout(function() {
                    window.location.reload();
                }, 1500);
            } else {
                toastr.error(response.message, 'Error');
            }
        },
        error: function(xhr, status, error) {
            toastr.error('An error occurred while verifying user', 'Error');
            console.error('Verification error:', error);
        }
    });
}
</script>

</body>

</html>