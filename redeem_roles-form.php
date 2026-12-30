<?php

// error_reporting(E_ALL);

$page_nm = "Redeem Role";

include('include/main_header.php');

// echo "<br><br><br><br><br>"; echo
$pageUrl = SITE_URL . "redeem_roles";
$tableName = "redeem_roles";

$currentUrl = $_SERVER['HTTP_REFERER'];


$main_menu_id = MAIN_MENU_JEEL_LOYALITY;
$sub_menu_id = SUB_MENU_REDEEM_ROLE;
$permissionAdd = ($ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag') == true) ? true : false;
$permissionEdit = ($ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag') == true) ? true : false;
$permissionDelete = ($ai_core->hasPermission($session_company_id, $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag') == true) ? true : false;

$mode = ($_REQUEST['mode']) ? $_REQUEST['mode'] : "Add";
// $page_nm = ($mode == "view") ? "View ".$page_nm : $page_nm;

$edit = null;
$editId = (isset($_REQUEST['eId']) && !empty($_REQUEST['eId'])) ? $_REQUEST['eId'] : null;

// echo "<br><br>";print_r($_REQUEST);

if ($editId) {
    $mode = "Edit";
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
        // echo "L-36 ==> " . $editId . "</br>"; print_r($_REQUEST);
        if (!isset($company_id)) {
            // print_r($_POST); echo "<br><br>"; exit();
            $_SESSION["message"] = "Company id field is required.";
            $_SESSION["message_typee"] = "error";
            echo '<script type="text/javascript"> window.location.href = "' . $currentUrl . '"; </script> ';
            exit();
        }

        $modelQuery = "INSERT INTO $tableName SET created_at = '" . date('Y-m-d h:i:s') . "'";
        if ($editId) {
            $modelQuery = "UPDATE $tableName SET id = $editId ";
        }

        $modelQuery .= " , `company_id` = '" . $company_id . "'";

        $modelQuery .= " , `name` = '" . $name . "'";
        $modelQuery .= " , `created_by_id` = '" . $_SESSION['login_id'] . "'";
        
        // Hierarchy fields
        if (isset($parent_role_id) && !empty($parent_role_id)) {
            $modelQuery .= " , `parent_role_id` = '" . $parent_role_id . "'";
        } else {
            $modelQuery .= " , `parent_role_id` = NULL";
        }
        
        if (isset($sequence) && !empty($sequence)) {
            $modelQuery .= " , `sequence` = '" . $sequence . "'";
        } else {
            $modelQuery .= " , `sequence` = '0'";
        }
        
        // App login enabled field
        $app_login_enabled = isset($app_login_enabled) ? $app_login_enabled : 'No';
        $modelQuery .= " , `app_login_enabled` = '" . $app_login_enabled . "'";
        
        // $modelQuery .= " , `status` = '" . STATUS_ACTIVE . "'";
        if ($status) {
            $modelQuery .= " , `status` = '" . $status . "'";
        }
        // DUPLICATE CHECK
        $duplicateCheckQuery = "SELECT * FROM $tableName WHERE company_id = '$company_id' AND (name = '$name') AND is_deleted = 'No' ";
        if ($editId) {
            $duplicateCheckQuery .= " AND id != $editId ";
        }
        // echo $duplicateCheckQuery; exit(); 

        $duplicateResult = $ai_db->aiGetQueryObj($duplicateCheckQuery);

        if (count($duplicateResult) > 0) {
            $duplicateResult = (isset($duplicateResult[0])) ? $duplicateResult[0] : [];
            $duplicateError = "This role already exists for this company!";
            if ($duplicateResult?->name == $name) {
                $duplicateError = "This role already exists for this company!";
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
        } else {
            $modelQuery .= " , `status` = '" . STATUS_ACTIVE . "'";
        }

        // echo $modelQuery; echo "<pre>"; print_r($_POST);  exit();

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
        '' => $mode.' '.$page_nm,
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
                            <input type="hidden" class="form-control" id="company_id" name="company_id"
                                value="<?php echo isset($edit?->company_id) ? $edit?->company_id : $session_company_id; ?>" required>
                        <?php
                        }
                        ?>



                        <!-- Name (Text Box) -->
                        <div class="col-md-4">
                            <div class="mb-2">
                                <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name"
                                    value="<?php echo isset($edit?->name) ? htmlspecialchars($edit?->name, ENT_QUOTES, 'UTF-8') : ''; ?>"
                                    placeholder="Enter name (e.g., Super-Admin, Distributor, Dealer, Retailer, Partner)"
                                    <?php if (isset($_REQUEST['mode']) && $_REQUEST['mode'] == "view") echo 'disabled'; ?> required>
                                <div class="invalid-feedback">Please enter a valid name (3-20 characters, letters, numbers, and underscores only).</div>
                            </div>
                        </div>

                        <!-- Parent Role (Hierarchy) -->
                        <div class="col-md-4">
                            <div class="mb-2">
                                <label for="parent_role_id" class="form-label">Parent Role</label>
                                <select class="form-select" id="parent_role_id" name="parent_role_id"
                                    <?php if (isset($_REQUEST['mode']) && $_REQUEST['mode'] == "view") echo 'disabled'; ?>>
                                    <option value="">Select Parent Role (None for top level)</option>
                                    <?php
                                    $parentRoleWhere = "WHERE is_deleted = '" . IS_DELETED_NO . "' AND company_id = '" . (isset($edit?->company_id) ? $edit?->company_id : $session_company_id) . "'";
                                    if ($editId) {
                                        $parentRoleWhere .= " AND id != '" . $editId . "'";
                                    }
                                    $parentRoles = $ai_db->aiGetQueryObj("SELECT * FROM $tableName $parentRoleWhere ORDER BY sequence ASC, name ASC");
                                    $selectedParentId = isset($edit?->parent_role_id) ? $edit?->parent_role_id : '';
                                    foreach ($parentRoles as $parentRole) {
                                        $selected = ($selectedParentId == $parentRole->id) ? 'selected' : '';
                                        echo "<option value='{$parentRole->id}' {$selected}>{$parentRole->name}</option>";
                                    }
                                    ?>
                                </select>
                                <small class="form-text text-muted">Select parent role for hierarchy (e.g., Super-Admin > Distributor > Dealer > Retailer > Partner)</small>
                            </div>
                        </div>

                        <!-- Sequence -->
                        <div class="col-md-4">
                            <div class="mb-2">
                                <label for="sequence" class="form-label">Sequence</label>
                                <input type="number" class="form-control" id="sequence" name="sequence"
                                    value="<?php echo isset($edit?->sequence) ? $edit?->sequence : '0'; ?>"
                                    placeholder="Enter sequence (lower number = higher priority)"
                                    min="0"
                                    <?php if (isset($_REQUEST['mode']) && $_REQUEST['mode'] == "view") echo 'disabled'; ?>>
                                <small class="form-text text-muted">Lower number = higher in hierarchy (e.g., Super-Admin: 1, Distributor: 2, Dealer: 3, Retailer: 4, Partner: 5)</small>
                            </div>
                        </div>

                        <!-- App Login Enabled -->
                        <div class="col-md-4">
                            <div class="mb-2">
                                <label for="app_login_enabled" class="form-label">Can Login on Partner App</label>
                                <select class="form-select" id="app_login_enabled" name="app_login_enabled"
                                    <?php if (isset($_REQUEST['mode']) && $_REQUEST['mode'] == "view") echo 'disabled'; ?> required>
                                    <?php
                                    $appLoginEnabled = isset($edit?->app_login_enabled) ? $edit?->app_login_enabled : 'No';
                                    ?>
                                    <option value="Yes" <?php echo ($appLoginEnabled == 'Yes') ? 'selected' : ''; ?>>Yes</option>
                                    <option value="No" <?php echo ($appLoginEnabled == 'No') ? 'selected' : ''; ?>>No</option>
                                </select>
                                <small class="form-text text-muted">If "No", users with this role cannot login to the Partner application</small>
                            </div>
                        </div>

                        <!-- Submit / Back Buttons -->
                        <div class="col-12">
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

</body>

</html>