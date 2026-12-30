<?php
include('root/config.php');
error_reporting(0);

$page_nm = "Add Team Person ";
$pageUrl = SITE_URL . "team_person";
$tableName = "team_person";

$currentUrl = $_SERVER['HTTP_REFERER'];
// echo "<pre>"; print_r($_SERVER); exit();

$mode = ($_REQUEST['mode']) ? $_REQUEST['mode'] : null;

$edit = null;
$editId = (isset($_REQUEST['eId']) && !empty($_REQUEST['eId'])) ? $_REQUEST['eId'] : null;
if ($editId) {
    $page_nm = "Edit Team Person ";
    $editQuery = "SELECT * FROM team_person WHERE id = '" . $editId . "'";
    $edit = $ai_db->aiGetQueryObj($editQuery);

    $edit = (isset($edit[0]) && !empty($edit[0])) ? $edit[0] : null;
    // print_r($edit);
}
$page_nm = ($mode == "view") ? "View Team Person" : $page_nm;


if ($_POST['mode'] && isset($_POST['mode'])) {

    extract($_POST);
    $editId = (isset($_POST['editId'])) ? $_POST['editId'] : null;
    if (in_array($_POST['mode'],  ['add', 'edit'])) {
        // echo "L-32 ==> ".$editId."</br>";
        if (!isset($company_id)) {
            // print_r($_POST); echo "<br><br>"; exit();
            $_SESSION["message"] = "Company id field is required.";
            $_SESSION["message_typee"] = "error";
            echo '<script type="text/javascript"> window.location.href = "' . $currentUrl . '"; </script> ';
            exit();
        }

        $teamPersonQuery = "INSERT INTO $tableName SET created_at = '" . date('Y-m-d h:i:s') . "'";
        if ($editId) {
            $teamPersonQuery = "UPDATE $tableName SET id = $editId ";
        }

        $teamPersonQuery .= " , `company_id` = '" . $company_id . "'";

        $teamPersonQuery .= " , `team_person_type_name` = '" . $team_person_type_name . "'";
        $teamPersonQuery .= " , `parent_type` = '" . $parent_type . "'";
        $teamPersonQuery .= " , `mobile_no` = '" . $mobile_no . "'";
        $teamPersonQuery .= " , `employee_code` = '" . $employee_code . "'";
        $teamPersonQuery .= " , `username` = '" . $username . "'";

        ($password && !empty($password)) ? $teamPersonQuery .= " , `password` = '" . md5($password) . "'" : null;

        $teamPersonQuery .= " , `min_working_start_time` = '" . $min_working_start_time . "'";
        $teamPersonQuery .= " , `max_working_start_time` = '" . $max_working_start_time . "'";
        $teamPersonQuery .= " , `working_end_time` = '" . $working_end_time . "'";
        $teamPersonQuery .= " , `address` = '" . $address . "'";
        $teamPersonQuery .= " , `country_id` = '" . $country_id . "'";
        $teamPersonQuery .= " , `state_id` = '" . $state_id . "'";
        $teamPersonQuery .= " , `city_id` = '" . $city_id . "'";
        $teamPersonQuery .= " , `route_id` = '" . $route_id . "'";
        $teamPersonQuery .= " , `email` = '" . $email . "'";
        $teamPersonQuery .= " , `birth_date` = '" . $birth_date . "'";
        $teamPersonQuery .= " , `designation_id` = '" . $designation_id . "'";
        ($app_version) ? $teamPersonQuery .= " , `app_version` = '" . $app_version . "'" : null;
        $teamPersonQuery .= " , `role_id` = '" . $role_id . "'";
        $teamPersonQuery .= " , `app_role_id` = '" . $app_role_id . "'";

        // $teamPersonQuery .= " , `status` = '" . STATUS_ACTIVE . "'";
        if ($status) {
            $teamPersonQuery .= " , `status` = '" . $status . "'";
        }
        // DUPLICATE CHECK
        $duplicateCheckQuery = "SELECT * FROM $tableName WHERE company_id = '$company_id' AND (username = '$username' OR employee_code = '$employee_code') AND is_deleted = 'No' ";
        if ($editId) {
            $duplicateCheckQuery .= " AND id != $editId ";
        }
        // echo $duplicateCheckQuery; exit(); 

        $duplicateResult = $ai_db->aiGetQueryObj($duplicateCheckQuery);

        if (count($duplicateResult) > 0) {
            $duplicateResult = (isset($duplicateResult[0])) ? $duplicateResult[0] : [];
            $duplicateError = "This Username already exists for this company!";
            if ($duplicateResult?->username == $username && $duplicateResult?->employee_code == $employee_code) {
                $duplicateError = "This Username or Employee Code already exists for this company!";
            } else if ($duplicateResult?->username == $username) {
                $duplicateError = "This Username already exists for this company!";
            } else if ($duplicateResult?->employee_code == $employee_code) {
                $duplicateError = "This Employee Code already exists for this company!";
            }
            // echo "<pre>"; print_r($duplicateResult); print_r($_POST); exit();

            $_SESSION["message"] = $duplicateError;
            $_SESSION["message_typee"] = "error";
            echo '<script type="text/javascript"> window.location.href = "' . $currentUrl . '"; </script> ';
            exit();
        }

        $redirectUrl = SITE_URL . '/team_person' . "?msg=1";
        if ($editId) {
            $teamPersonQuery .= " WHERE id = $editId ";
            $redirectUrl = SITE_URL . '/team_person' . "?msg=2";
        } else {
            $teamPersonQuery .= " , `status` = '" . STATUS_ACTIVE . "'";
        }

        // echo $teamPersonQuery; echo "<pre>"; print_r($_POST);  exit();

        //  Add Or Edit
        $ai_db->aiQuery($teamPersonQuery);
        $ai_core->aiGoPage($redirectUrl);
        exit();
    }
}
?>
<!doctype html>
<html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-image="img-1" data-sidebar-size="lg"
    data-preloader="disable" data-theme="default" data-topbar="light" data-bs-theme="light" data-theme-color="0">

<head>

    <meta charset="utf-8">
    <title>Ocean | <?php echo $page_nm; ?></title>
    <meta name="" content="width=device-width, initial-scale=1.0">
    <meta content="  " name="">
    <meta content="" name="">
    <!-- App favicon -->
    <link rel="shortcut icon" href="image/ring.png">

    <!-- Fonts css load -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link id="fontsLink"
        href="https://fonts.googleapis.com/css2?family=Carlito:ital,wght@0,400;0,700;1,400;1,700&amp;display=swap"
        rel="stylesheet">

    <!-- jsvectormap css -->
    <?php include("include/css.php"); ?>
</head>

<body>
    <!-- Begin page -->
    <div id="layout-wrapper">

        <!-- ========== App Menu ========== -->
        <div class="app-menu navbar-menu">
            <!-- LOGO -->
            <div class="navbar-brand-box">
                <?php include("include/logo.php"); ?>
                <button type="button" class="btn btn-sm p-0 fs-3xl header-item float-end btn-vertical-sm-hover"
                    id="vertical-hover">
                    <i class="ri-record-circle-line"></i>
                </button>
                <div class="vertical-menu-btn-wrapper header-item vertical-icon">
                    <button type="button"
                        class="btn btn-sm px-0 fs-xl vertical-menu-btn topnav-hamburger shadow hamburger-icon"
                        id="topnav-hamburger-icon">
                        <i class='bx bx-chevrons-right'></i>
                        <i class='bx bx-chevrons-left'></i>
                    </button>
                </div>
            </div>
            <?php include("include/sidebar.php"); ?>

            <div class="sidebar-background"></div>
        </div>
        <!-- Left Sidebar End -->

        <?php include("include/topbar.php"); ?>

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">

            <div class="page-content">
                <?php
                $breadcrumbArray = [
                    SITE_URL . 'dashboard' => 'Dashboard',
                    SITE_URL . 'team_person.php' => 'HR / Team',
                    SITE_URL . 'team_person' => 'Team Person',
                    '' =>  $page_nm,
                ];
                include("include/breadcrumb.php");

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



                                    <!-- Parent Type Field -->
                                    <div class="col-md-4">
                                        <div class="mb-2">
                                            <label for="parent_type" class="form-label">Parent Type </label>

                                            <select class="form-select select2" id="parent_type" name="parent_type"
                                                <?php if ($_REQUEST['mode'] == "view") echo 'disabled'; ?>>
                                                <option value="">Select Parent</option>
                                                <option value="0" <?php if (isset($edit?->parent_type) && $edit?->parent_type == 0) echo 'selected'; ?>>No Parent</option>

                                                <?php
                                                $parentOptions = $ai_db->aiGetQueryObj("SELECT * FROM team_person ORDER BY id ASC");
                                                foreach ($parentOptions as $parent) {
                                                    $selected = ($edit && isset($edit?->parent_type) && $edit?->parent_type == $parent->id) ? 'selected' : '';
                                                    echo "<option value='{$parent->id}' {$selected}>{$parent->team_person_type_name}</option>";
                                                }
                                                ?>
                                            </select>

                                            <!-- Removed validation message since it's no longer required -->
                                            <!-- <div class="invalid-feedback">Please select the Parent Type</div> -->
                                        </div>
                                    </div>

                                    <!-- Name Field -->
                                    <div class="col-md-4">
                                        <div class="mb-2">
                                            <label for="team_person_type_name" class="form-label">Team Person Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="team_person_type_name" name="team_person_type_name"
                                                value="<?php echo isset($edit?->team_person_type_name) ? $edit?->team_person_type_name : ''; ?>"
                                                placeholder="Enter Team Person Type Name"
                                                <?php if ($_REQUEST['mode'] == "view") echo 'disabled'; ?> required>
                                            <div class="invalid-feedback">Please enter the Team Person Type Name</div>
                                        </div>
                                    </div>


                                    <!-- Employee Code (Text Box)  -->
                                    <div class="col-md-4">
                                        <div class="mb-2">
                                            <label for="employee_code" class="form-label">Employee Code <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="employee_code" name="employee_code"
                                                value="<?php echo isset($edit?->employee_code) ? htmlspecialchars($edit?->employee_code, ENT_QUOTES, 'UTF-8') : ''; ?>"
                                                placeholder="Enter Employee Code"
                                                pattern="^[A-Za-z0-9_-]{3,15}$"
                                                <?php if (isset($_REQUEST['mode']) && $_REQUEST['mode'] == "view") echo 'disabled'; ?> required>
                                            <div class="invalid-feedback">Please enter a valid Employee Code (3-15 characters, letters/numbers only).</div>
                                        </div>
                                    </div>

                                    <!-- Username (Text Box) -->
                                    <div class="col-md-4">
                                        <div class="mb-2">
                                            <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="username" name="username"
                                                value="<?php echo isset($edit?->username) ? htmlspecialchars($edit?->username, ENT_QUOTES, 'UTF-8') : ''; ?>"
                                                placeholder="Enter Username"
                                                pattern="^[A-Za-z0-9_]{3,20}$"
                                                <?php if (isset($_REQUEST['mode']) && $_REQUEST['mode'] == "view") echo 'disabled'; ?> required>
                                            <div class="invalid-feedback">Please enter a valid Username (3-20 characters, letters, numbers, and underscores only).</div>
                                        </div>
                                    </div>


                                    <!-- Password (Text Box) -->
                                    <div class="col-md-4">
                                        <div class="mb-2">
                                            <label for="password" class="form-label">Password <?php echo (!$edit?->password) ? '<span class="text-danger">*</span>' : null ?></label>
                                            <input type="password" class="form-control" id="password" name="password"
                                                placeholder="Enter Password"
                                                pattern="^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,20}$"
                                                <?php if (isset($_REQUEST['mode']) && $_REQUEST['mode'] == "view") echo 'disabled'; ?>
                                                <?php echo ($edit && !$edit?->password) ? 'required' : null ?>>
                                            <div class="invalid-feedback">
                                                Password must be 8-20 characters long and include at least one letter, one number, and one special character.
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Mobile No. (Text Box) -->
                                    <?php
                                    // Assuming you're connected to the database
                                    // Fetch the min and max mobile number length from the company table
                                    $qry = "SELECT mobile_no_min_length, mobile_no_max_length FROM company WHERE id = 1"; // Adjust the query as needed
                                    $companyDetails = $ai_db->aiGetQueryObj($qry);

                                    // Fetch min and max values
                                    $minMobileLength = isset($companyDetails[0]->mobile_no_min_length) ? $companyDetails[0]->mobile_no_min_length : 10; // Default to 10 if not found
                                    $maxMobileLength = isset($companyDetails[0]->mobile_no_max_length) ? $companyDetails[0]->mobile_no_max_length : 10; // Default to 10 if not found
                                    ?>

                                    <div class="col-md-4">
                                        <div class="mb-2">
                                            <label for="mobile_no" class="form-label">Mobile No <span class="text-danger">*</span></label>
                                            <input type="tel" class="form-control" id="mobile_no" name="mobile_no"
                                                value="<?php echo isset($edit?->mobile_no) ? htmlspecialchars($edit?->mobile_no, ENT_QUOTES, 'UTF-8') : ''; ?>"
                                                placeholder="Enter Mobile No"
                                                pattern="^\d{<?php echo $minMobileLength; ?>,<?php echo $maxMobileLength; ?>}$"
                                                minlength="<?php echo $minMobileLength; ?>"
                                                maxlength="<?php echo $maxMobileLength; ?>"
                                                <?php if (isset($_REQUEST['mode']) && $_REQUEST['mode'] == "view") echo 'disabled'; ?> required>
                                            <div class="invalid-feedback">Please enter a valid mobile number with <?php echo $minMobileLength; ?> to <?php echo $maxMobileLength; ?> digits.</div>
                                        </div>
                                    </div>


                                    <!-- Email (Text Box) -->
                                    <div class="col-md-4">
                                        <div class="mb-2">
                                            <label for="email" class="form-label">Email </label>
                                            <input type="email" class="form-control" id="email" name="email"
                                                value="<?php echo isset($edit?->email) ? htmlspecialchars($edit?->email, ENT_QUOTES, 'UTF-8') : ''; ?>"
                                                placeholder="Enter Email" maxlength="100"
                                                <?php if (isset($_REQUEST['mode']) && $_REQUEST['mode'] == "view") echo 'disabled'; ?>>
                                            <div class="invalid-feedback">Please enter a valid Email</div>
                                        </div>
                                    </div>


                                    <!--Address (Text Box)-->
                                    <div class="col-md-4">
                                        <div class="mb-2">
                                            <label for="address" class="form-label">Address </label>
                                            <input type="text" class="form-control" id="address" name="address"
                                                value="<?php echo isset($edit?->address) ? htmlspecialchars($edit?->address, ENT_QUOTES, 'UTF-8') : ''; ?>"
                                                placeholder="Enter Address"
                                                maxlength="255"
                                                <?php if (isset($_REQUEST['mode']) && $_REQUEST['mode'] == "view") echo 'disabled'; ?> required>
                                            <div class="invalid-feedback">Please enter the Address</div>
                                        </div>
                                    </div>


                                    <!--Min. Working Start Time (Time Drop Down) -->
                                    <div class="col-md-4">
                                        <div class="mb-2">
                                            <label for="min_working_start_time" class="form-label">Min. Working Start Time <span class="text-danger">*</span></label>
                                            <input type="time" class="form-control" id="min_working_start_time" name="min_working_start_time"
                                                value="<?php echo isset($edit?->min_working_start_time) ? htmlspecialchars($edit?->min_working_start_time, ENT_QUOTES, 'UTF-8') : ''; ?>"
                                                <?php if (isset($_REQUEST['mode']) && $_REQUEST['mode'] == "view") echo 'disabled'; ?> required>
                                            <div class="invalid-feedback">Please enter the Min. Working Start Time</div>
                                        </div>
                                    </div>

                                    <!--Max. Working Start Time (Time Drop Down) -->
                                    <div class="col-md-4">
                                        <div class="mb-2">
                                            <label for="max_working_start_time" class="form-label">Max. Working Start Time <span class="text-danger">*</span></label>
                                            <input type="time" class="form-control" id="max_working_start_time" name="max_working_start_time"
                                                value="<?php echo isset($edit?->max_working_start_time) ? htmlspecialchars($edit?->max_working_start_time, ENT_QUOTES, 'UTF-8') : ''; ?>"
                                                <?php if (isset($_REQUEST['mode']) && $_REQUEST['mode'] == "view") echo 'disabled'; ?> required>
                                            <div class="invalid-feedback">Please enter the Max. Working Start Time</div>
                                        </div>
                                    </div>

                                    <!--Working End Time (Time Drop Down)-->
                                    <div class="col-md-4">
                                        <div class="mb-2">
                                            <label for="working_end_time" class="form-label">Working End Time <span class="text-danger">*</span></label>
                                            <input type="time" class="form-control" id="working_end_time" name="working_end_time"
                                                value="<?php echo isset($edit?->working_end_time) ? htmlspecialchars($edit?->working_end_time, ENT_QUOTES, 'UTF-8') : ''; ?>"
                                                <?php if (isset($_REQUEST['mode']) && $_REQUEST['mode'] == "view") echo 'disabled'; ?> required>
                                            <div class="invalid-feedback">Please enter the Working End Time</div>
                                        </div>
                                    </div>

                                    <!--Country (Drop down)-->
                                    <div class="col-md-4">
                                        <div class="mb-4">
                                            <label for="address" class="form-label">Country <span class="text-danger">*</span></label>

                                            <?php
                                            $selectedCountryID = isset($edit?->country_id) ? $edit?->country_id : '';
                                            ?>

                                            <select class="form-select select2" id="country_id" name="country_id"
                                                <?php if (isset($_REQUEST['mode']) && $_REQUEST['mode'] == "view") {
                                                    echo 'disabled';
                                                } ?> data-selected="<?php echo $selectedCountryID; ?>">
                                                <option value="">Select Country</option>
                                            </select>

                                            <!-- Optional: remove this if not needed -->
                                            <!-- <div class="invalid-feedback">Please select the Country Name</div> -->
                                        </div>
                                    </div>

                                    <!--State (Drop down)-->
                                    <div class="col-md-4">
                                        <div class="mb-4">
                                            <label for="State" class="form-label">State <span class="text-danger">*</span></label>
                                            <?php
                                            $selectedStateID = isset($edit?->state_id) ? $edit?->state_id : '';
                                            $is_state_disabled = (empty($selectedCountryID) || $_REQUEST['mode'] == "view") ? 'disabled' : '';
                                            ?>

                                            <select class="form-select" id="state_id" name="state_id" <?php echo $is_state_disabled; ?> data-selected="<?php echo $selectedStateID; ?>">
                                                <option value="">Select State</option>
                                            </select>

                                            <!-- Optional: remove this if not needed -->
                                            <!-- <div class="invalid-feedback">Please select the State Name</div> -->
                                        </div>
                                    </div>

                                    <!--City (Drop down)-->
                                    <div class="col-md-4">
                                        <div class="mb-4">
                                            <label for="City" class="form-label">City <span class="text-danger">*</span></label>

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

                                    <!--Route (Drop down)-->
                                    <div class="col-md-4">
                                        <div class="mb-4">
                                            <label for="route_id" class="form-label">Route <span class="text-danger">*</span></label>

                                            <?php
                                            $selectedRouteID = isset($edit?->route_id) ? $edit?->route_id : '';

                                            $is_route_disabled = ($_REQUEST['mode'] == "view") ? 'disabled' : '';
                                            ?>

                                            <select class="form-select" id="route_id" name="route_id" <?php echo $is_route_disabled; ?> data-selected="<?php echo $selectedRouteID; ?>">
                                                <option value="">Select Route</option>
                                            </select>

                                            <!-- Optional: Validation Message -->
                                            <!-- <div class="invalid-feedback">Please select a Route</div> -->
                                        </div>
                                    </div>
                                    <!--Email (Text Box)-->

                                    <!-- Birth Date (Date Picker) -->
                                    <div class="col-md-4">
                                        <div class="mb-2">
                                            <label for="birth_date" class="form-label">Birth Date </label>
                                            <input type="date" class="form-control" id="birth_date" name="birth_date"
                                                value="<?php echo isset($edit?->birth_date) ? htmlspecialchars($edit?->birth_date, ENT_QUOTES, 'UTF-8') : ''; ?>"
                                                max="<?php echo date('Y-m-d'); ?>"
                                                <?php if (isset($_REQUEST['mode']) && $_REQUEST['mode'] == "view") echo 'disabled'; ?>>
                                            <div class="invalid-feedback">Please enter a valid Birth Date</div>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-2">
                                            <label for="designation_id" class="form-label">Designation Name</label>

                                            <select class="form-select select2" id="designation_id" name="designation_id"
                                                <?php if ($_REQUEST['mode'] == "view") echo 'disabled'; ?>>
                                                <option value="">Select Designation Name </option>

                                                <?php
                                                $parentOptions = $ai_db->aiGetQueryObj("SELECT * FROM designation ORDER BY id ASC");
                                                foreach ($parentOptions as $parent) {
                                                    $selected = (isset($edit?->designation_id) && $edit?->designation_id == $parent->id) ? 'selected' : '';
                                                    echo "<option value='{$parent->id}' {$selected}>{$parent->designation_name}</option>";
                                                }
                                                ?>
                                            </select>

                                            <!-- Removed validation message since it's no longer required -->
                                            <!-- <div class="invalid-feedback">Please select the Parent Type</div> -->
                                        </div>
                                    </div>

                                    <!-- Role Field -->
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="role_id" class="form-label">Panel Role </label>
                                            <select class="form-select select2 role_id" id="role_id" name="role_id" <?php if ($_REQUEST['mode'] == "view") echo 'disabled'; ?> data-selected="<?php echo $edit?->role_id; ?>">
                                                <option value="">Select Role</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label for="role_id" class="form-label">App Role</label>
                                            <select class="form-select select2 role_id" id="app_role_id" name="app_role_id" <?php if ($_REQUEST['mode'] == "view") echo 'disabled'; ?> data-selected="<?php echo $edit?->app_role_id; ?>">
                                                <option value="">Select Role</option>
                                            </select>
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
            <!-- main-content -->
            <!-- End Page-content -->
            <?php include("include/footer.php"); ?>
        </div>
        <!-- end main content-->

    </div>
    <!-- JAVASCRIPT -->
    <?php include("include/js.php"); ?>

    <script type="text/javascript">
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


        $(document).on("change", "#company_id", function() {
            var company_id = $(this).val();
            let selectAppRole = $('#app_role_id').attr("data-selected");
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
                            $('#app_role_id').html('<option value="">Select Role</option>');
                            // console.log("Company Role 617", responseData?.data);
                            if (responseData?.data.length > 0) {
                                $.each(responseData?.data, function(index, record) {
                                    let option = "<option value='" + record.id + "'";
                                    if (selectAppRole && selectAppRole == record.id) {
                                        option += "selected";
                                    }
                                    option += ">" + record.name + "</option>";
                                    $('#app_role_id').append(option);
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