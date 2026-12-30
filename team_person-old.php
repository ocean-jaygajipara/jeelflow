<?php
include('root/config.php');
$page_nmadd = " Add Team Person ";
$page_nmupdate = " Edit Team Person ";
$page_nmview = " View Team Person ";

$page_nm = "Team Person ";
$pageUrl = "team_person.php";
$tableName = "team_person";

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

if ($_GET['mode'] != '') {
    $id = (int) $_REQUEST['id'];

    if (isset($_POST['btn_submit'])) {

        $company_id = $_POST['company_id'];
        $team_person_type_name = trim($_POST['team_person_type_name']);
        $parent_type = $_POST['parent_type'];
        $designation_id = $_POST['designation_id'];

        $mobile_no = $_POST['mobile_no'];
        $employee_code = $_POST['employee_code'];
        $username = $_POST['username'];
        $password = $_POST['password'];
        $min_working_start_time = $_POST['min_working_start_time'];
        $max_working_start_time = $_POST['max_working_start_time'];
        $working_end_time = $_POST['working_end_time'];
        $address = $_POST['address'];
        $country_id = $_POST['country_id'];
        $state_id = $_POST['state_id'];
        $city_id = $_POST['city_id'];
        $route_id = $_POST['route_id'];
        $email = $_POST['email'];
        $birth_date = $_POST['birth_date'];
        $status = STATUS_ACTIVE;


        // DUPLICATE CHECK
        $duplicateCheckQuery = "SELECT * FROM $tableName WHERE company_id = '$company_id' AND username = '$username' AND employee_code = '$employee_code' AND is_deleted = 'No'";
        if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {
            $duplicateCheckQuery .= " AND id != '$id'";
        }

        $duplicateResult = $ai_db->aiGetQueryObj($duplicateCheckQuery);

        if (count($duplicateResult) > 0) {
            $duplicateError = "This Username already exists for this company!";
        } else {

            // ADD
            if ($_POST['id'] == '' && $_POST['mode'] == 'add') {

                //echo "<pre>";print_r($_POST);die;
                $IS_DELETED_NO = IS_DELETED_NO;
                $query = "INSERT INTO $tableName SET 
                    company_id = '$company_id',
                    team_person_type_name = '$team_person_type_name',
                    parent_type = '$parent_type',
                    designation_id = '$designation_id',
                    mobile_no = '$mobile_no',
                    employee_code = '$employee_code',
                    username = '$username',
                    password = '$password',
                    min_working_start_time = '$min_working_start_time',
                    max_working_start_time	 = '$max_working_start_time	',
                    working_end_time = '$working_end_time',
                    address = '$address',
                    country_id = '$country_id',
                    state_id = '$state_id',
                    city_id = '$city_id',
                    route_id = '$route_id',
                    email = '$email',
                    birth_date = '$birth_date',
                    is_deleted = '$IS_DELETED_NO'";

                $ai_db->aiQuery($query);
                $ai_core->aiGoPage($pageUrl . "?msg=1");
            }

            // echo "test";die;

            // EDIT
            if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {

                $editqry = "UPDATE $tableName SET 
                    company_id = '$company_id',
                    team_person_type_name = '$team_person_type_name',
                    parent_type = '$parent_type',
                    mobile_no = '$mobile_no',
                    designation_id = '$designation_id',
                    employee_code = '$employee_code',
                    username = '$username',
                    password = '$password',
                    min_working_start_time = '$min_working_start_time',
                    max_working_start_time	 = '$max_working_start_time	',
                    working_end_time = '$working_end_time',
                    address = '$address',
                    country_id = '$country_id',
                    state_id = '$state_id',
                    city_id = '$city_id',
                    route_id = '$route_id',
                    email = '$email',
                    birth_date = '$birth_date'
                    WHERE id = $id";

                $ai_db->aiQuery($editqry);
                $ai_core->aiGoPage($pageUrl . "?msg=2");
            }
        }
    }

    if ($_REQUEST['mode'] == "team_person_rols" && $_REQUEST['id'] != "") {

        $allowed_view = array(1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27);
        $allowed_insert = array(1, 3, 4, 5, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 23, 25, 26);
        $allowed_update = array(3, 4, 5, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 23, 25, 26);
        $allowed_delete =  array(3, 4, 5, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 23, 25, 26);
        $allowed_share = array(12, 15, 17, 18, 19, 20, 21, 22, 23, 24, 27);
        $allowed_approved = array(12, 14, 17, 18, 23, 25, 26);

        // if (!isset($_REQUEST['id']) && empty($_REQUEST['id'])) {
        //     header("Location: plan_master_manage.php");
        //     exit();
        // }

        $plan_id = $_REQUEST['id'];
        $get_edit_plan_query = "SELECT * FROM plan_master where id =" . $plan_id;
        $result_edit_plan_query = $ai_db->aiGetQueryObj($get_edit_plan_query);

        if (count($result_edit_plan_query) <= 0) {
            header("Location: plan_master_manage.php");
            exit();
        }

        $plan_data = $result_edit_plan_query[0];

        //echo "<pre>";print_r($plan_data->name);die();
        $get_edit_plan_permissions_query = "SELECT pmp.*, mm.is_editable,mm.customer_type_id 
                                        FROM plan_module_permissions pmp
                                        JOIN module_master mm ON pmp.module_master_id = mm.id
                                        WHERE pmp.plan_master_id = " . (int)$plan_id;


        $result_edit_plan_permissions_query = $ai_db->aiGetQueryObj($get_edit_plan_permissions_query);
        //echo "<pre>";print_r($result_edit_plan_permissions_query);die();

        $get_module_query = "SELECT * FROM module_master ORDER BY id ASC";
        $modules = $ai_db->aiGetQueryObj($get_module_query);

        //echo "<pre>"; print_r($result); die;
    }

    // STATUS CHANGE
    if ($_GET['id'] != '' && ($_GET['mode'] == 'Active' || $_GET['mode'] == 'Deactive')) {

        $status = ($_GET['mode'] == 'Active') ? STATUS_ACTIVE : STATUS_DEACTIVE;
        $ai_db->aiQuery("UPDATE $tableName SET status = '" . $status . "' WHERE id = $id");
        $ai_core->aiGoPage($pageUrl . "?msg=2");

        echo "<pre>";
        print_r($status);
        die;
    }

    // DELETE (Soft delete using is_deleted)
    if ($_GET['mode'] == 'delete' && $id != '') {
        $ai_db->aiQuery("UPDATE $tableName SET is_deleted = '" . IS_DELETED_YES . "' WHERE id = $id");
        $ai_core->aiGoPage($pageUrl . "?msg=3");
    }

    // FETCH FOR EDIT/VIEW
    if ($id != '') {
        $qry = "SELECT * FROM $tableName WHERE id = $id AND is_deleted = '" . IS_DELETED_NO . "'";
        $row_edit = $ai_db->aiGetQueryObj($qry);
    }
} else {

    // LISTING (Only active records excluding deleted ones)
    $whereClause = "WHERE is_deleted = '" . IS_DELETED_NO . "'";

    if (!empty($_POST['designation_id'])) {
        $designation_id = $_POST['designation_id'];
        $whereClause .= " AND designation_id = '$designation_id'";
    }
    $qry = "SELECT * FROM $tableName $whereClause ORDER BY id ASC";
    $result = $ai_db->aiGetQueryObj($qry);
}

if ($id != '' && empty($duplicateError)) {
    // Only load from DB when there’s NO error in submission
    $qry1 = "SELECT * FROM $tableName WHERE id = $id AND is_deleted = '" . IS_DELETED_NO . "'";
    $mc_row = $ai_db->aiGetQueryObj($qry1);
}

// If there's an error (duplicate), repopulate with POST values
if (!empty($duplicateError)) {
    $mc_row[0] = (object)[
        'team_person_type_name' => $team_person_type_name,
        'company_id' => $company_id,
        'parent_type' => $parent_type,
        'status' => $status
    ];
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
        <!-- Vertical Overlay-->
        <div class="vertical-overlay"></div>

        <div class="topbar-wrapper shadow">
            <div class="topbar-wrapper shadow">
                <div class="topbar-wrapper shadow">
                    <header id="page-topbar">
                        <div class="layout-width">
                            <div class="navbar-header">
                                <div class="d-flex">
                                    <!-- LOGO -->
                                    <div class="navbar-brand-box horizontal-logo">
                                        <?php include("include/logo.php"); ?>
                                    </div>
                                    <div class="header-item flex-shrink-0 me-3 vertical-btn-wrapper">
                                        <button type="button"
                                            class="btn btn-sm px-0 fs-xl vertical-menu-btn topnav-hamburger border hamburger-icon"
                                            id="topnav-hamburger-icon">
                                            <i class='bx bx-chevrons-right arrow-right'></i>
                                            <i class='bx bx-chevrons-left arrow-left'></i>
                                        </button>
                                    </div>

                                    <h4 class="mb-sm-0 header-item page-title lh-base"><?php echo $page_nm; ?></h4>
                                </div>
                                <?php include("include/header.php"); ?>
                            </div>
                        </div>
                    </header>
                </div>
            </div>
            <?php include("include/menu.php"); ?>
        </div>

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">
                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                                        <li class="breadcrumb-item">
                                            <a class="" href="#HRTeam" data-bs-toggle="collapse" role="button"
                                                aria-expanded="false" aria-controls="HRTeam">
                                                <span>HR / Team</span>
                                            </a>
                                        </li>
                                        <li class="breadcrumb-item active"><a href="<?php echo $pageUrl; ?>"><?php echo $page_nm; ?></a></li>
                                        <?php
                                        if (isset($_GET['mode']) && $_GET['mode'] === 'add') {
                                        ?>
                                            <li class="breadcrumb-item active"><?php echo $page_nmadd; ?></li>
                                        <?php } ?>
                                        <?php
                                        if (isset($_GET['mode']) && $_GET['mode'] === 'edit') {
                                        ?>
                                            <li class="breadcrumb-item active"><?php echo $page_nmupdate; ?></li>
                                        <?php } ?>
                                        <?php
                                        if (isset($_GET['mode']) && $_GET['mode'] === 'view') {
                                        ?>
                                            <li class="breadcrumb-item active"><?php echo $page_nmview; ?></li>
                                        <?php } ?>

                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php if ($_REQUEST['mode'] != '') { ?>

                        <?php if ($_REQUEST['mode'] == 'team_person_rols') { ?>
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title mb-0">Application Rights</h4>
                                    </div><!-- end card header -->
                                    <div class="card-body">
                                        <form id="validationForm" class="row g-3 needs-validation" novalidate method="POST"
                                            enctype="multipart/form-data" action="<?php echo $formAction; ?>">
                                            <!-- Hidden Fields -->
                                            <input type="hidden" name="mode" id="mode" value="<?php echo $_REQUEST['mode']; ?>" />
                                            <input type="hidden" name="id" id="id" value="<?php echo $_REQUEST['id']; ?>" />

                                            <div class="table-responsive">
                                                <table class="table table-bordered bg-white">
                                                    <thead class="bg-light text-dark">
                                                        <tr>
                                                            <th scope="col">Role</th>
                                                            <th class="text-center">View</th>
                                                            <th class="text-center">Insert</th>
                                                            <th class="text-center">Update</th>
                                                            <th class="text-center">Delete</th>
                                                            <th class="text-center">Share</th>
                                                            <th class="text-center">Approved</th>
                                                            <th class="text-center">
                                                                <input type="checkbox" class="me-2 check_all_table" id="check_all_table" value="1">
                                                                Check All
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($result_edit_plan_permissions_query as $row_module) : ?>
                                                            <tr>
                                                                <td>
                                                                    <?php if ($row_module->is_editable ==  "No") { ?>
                                                                        <span class="">
                                                                            <?= $row_module->customer_type_id != 0 ? "Customer Type >" : '' ?>
                                                                            <?= $row_module->module_name ?>
                                                                        </span>
                                                                        <input type="hidden" name="permissions[<?= $row_module->id ?>][module_name]" value="<?= $row_module->module_name ?>">
                                                                    <?php } else { ?>
                                                                        <input type="text" name="permissions[<?= $row_module->id ?>][module_name]" value="<?= $row_module->module_name ?>" class="form-control">
                                                                    <?php } ?>
                                                                    <input type="hidden" name="permissions[<?= $row_module->id ?>][module_master_id]" value="<?= $row_module->module_master_id ?>">

                                                                </td>
                                                                <td class="text-center">
                                                                    <?php
                                                                    if (in_array($row_module->module_master_id, $allowed_view)) {
                                                                    ?>
                                                                        <input type="checkbox" name="permissions[<?= $row_module->id ?>][view]" value="1" <?= isset($row_module->view_flag) && $row_module->view_flag == 1 ? 'checked' : '' ?> class="check_all_row<?= $row_module->id ?> check_all">
                                                                    <?php
                                                                    }
                                                                    ?>
                                                                </td>
                                                                <td class="text-center">
                                                                    <?php
                                                                    if (in_array($row_module->module_master_id, $allowed_insert)) {
                                                                    ?>
                                                                        <input type="checkbox" name="permissions[<?= $row_module->id ?>][insert]" value="1" <?= isset($row_module->insert_flag) && $row_module->insert_flag == 1 ? 'checked' : '' ?> class="check_all_row<?= $row_module->id ?> check_all">
                                                                    <?php
                                                                    }
                                                                    ?>
                                                                </td>
                                                                <td class="text-center">
                                                                    <?php
                                                                    if (in_array($row_module->module_master_id, $allowed_update)) {
                                                                    ?>
                                                                        <input type="checkbox" name="permissions[<?= $row_module->id ?>][update]" value="1" <?= isset($row_module->update_flag) && $row_module->update_flag == 1 ? 'checked' : '' ?> class="check_all_row<?= $row_module->id ?> check_all">
                                                                    <?php
                                                                    }
                                                                    ?>
                                                                </td>
                                                                <td class="text-center">
                                                                    <?php
                                                                    if (in_array($row_module->module_master_id, $allowed_delete)) {
                                                                    ?>
                                                                        <input type="checkbox" name="permissions[<?= $row_module->id ?>][delete]" value="1" <?= isset($row_module->delete_flag) && $row_module->delete_flag == 1 ? 'checked' : '' ?> class="check_all_row<?= $row_module->id ?> check_all">
                                                                    <?php
                                                                    }
                                                                    ?>
                                                                </td>
                                                                <td class="text-center">
                                                                    <?php
                                                                    if (in_array($row_module->module_master_id, $allowed_share)) {
                                                                    ?>
                                                                        <input type="checkbox" name="permissions[<?= $row_module->id ?>][share]" value="1" <?= isset($row_module->share_flag) && $row_module->share_flag == 1 ? 'checked' : '' ?> class="check_all_row<?= $row_module->id ?> check_all">
                                                                    <?php
                                                                    }
                                                                    ?>
                                                                </td>
                                                                <td class="text-center">
                                                                    <?php
                                                                    if (in_array($row_module->module_master_id, $allowed_approved)) {
                                                                    ?>
                                                                        <input type="checkbox" name="permissions[<?= $row_module->id ?>][approved]" value="1" <?= isset($row_module->approved_flag) && $row_module->approved_flag == 1 ? 'checked' : '' ?> class="check_all_row<?= $row_module->id ?> check_all">
                                                                    <?php
                                                                    }
                                                                    ?>
                                                                </td>
                                                                <td class="text-center d-flex align-items-center justify-content-center">
                                                                    <input type="checkbox" class="me-2 check_all_row check_all" id="check_all_row_<?= $row_module->id ?>" data-module-id="<?= $row_module->id ?>" value="1">
                                                                    <button class="btn btn-primary btn-sm" type="button"><i class="fas fa-pen"></i> UPDATE TO ALL USERS</button>
                                                                </td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>

                                            <!-- Submit / Back Buttons -->
                                            <div class="col-12 d-flex justify-content-start">
                                                <?php if ($_REQUEST['mode'] == 'view') { ?>
                                                    <a href="<?php echo $pageUrl; ?>" class="btn btn-secondary me-2">Back</a>
                                                <?php } else { ?>
                                                    <button type="submit" name="btn_submit" class="btn btn-success me-2">Submit</button>
                                                    <a href="<?php echo $pageUrl; ?>" class="btn btn-secondary">Back</a>
                                                <?php } ?>
                                            </div>
                                        </form>

                                    </div>

                                </div>
                            </div>
                        <?php } else { ?>
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title mb-0">Add <?php echo $page_nm; ?> </h4>
                                    </div><!-- end card header -->
                                    <div class="card-body">
                                        <form id="validationForm" class="row g-3 needs-validation" novalidate method="POST" enctype="multipart/form-data">
                                            <!-- Hidden Fields -->
                                            <input type="hidden" name="mode" id="mode" value="<?php echo $_REQUEST['mode']; ?>" />
                                            <input type="hidden" name="id" id="id" value="<?php echo $_REQUEST['id']; ?>" />

                                            <!-- Company Selection -->
                                            <div class="col-md-4">
                                                <div class="mb-2">
                                                    <label for="company_id" class="form-label">Company <span class="text-danger">*</span></label>

                                                    <?php
                                                    // Fetch companies from DB
                                                    $companies = $ai_db->aiGetQueryObj("SELECT * FROM company ORDER BY id ASC");

                                                    // Single company handling (disable dropdown if only one company exists)
                                                    $singleCompany = (count($companies) === 1) ? $companies[0] : null;
                                                    $selectedCompanyID = isset($mc_row[0]->company_id) ? $mc_row[0]->company_id : '';
                                                    ?>

                                                    <select class="form-select" id="company_id" name="company_id" required
                                                        <?php if ($_REQUEST['mode'] == "view" || $singleCompany) echo 'disabled'; ?>>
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

                                                    <select class="form-select" id="parent_type" name="parent_type"
                                                        <?php if ($_REQUEST['mode'] == "view") echo 'disabled'; ?>>
                                                        <option value="">Select Parent</option>
                                                        <option value="0" <?php if (isset($mc_row[0]->parent_type) && $mc_row[0]->parent_type == 0) echo 'selected'; ?>>No Parent</option>

                                                        <?php
                                                        $parentOptions = $ai_db->aiGetQueryObj("SELECT * FROM team_person ORDER BY id ASC");
                                                        foreach ($parentOptions as $parent) {
                                                            $selected = (isset($mc_row[0]->parent_type) && $mc_row[0]->parent_type == $parent->id) ? 'selected' : '';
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
                                                        value="<?php echo isset($mc_row[0]->team_person_type_name) ? $mc_row[0]->team_person_type_name : ''; ?>"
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
                                                        value="<?php echo isset($mc_row[0]->employee_code) ? htmlspecialchars($mc_row[0]->employee_code, ENT_QUOTES, 'UTF-8') : ''; ?>"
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
                                                        value="<?php echo isset($mc_row[0]->username) ? htmlspecialchars($mc_row[0]->username, ENT_QUOTES, 'UTF-8') : ''; ?>"
                                                        placeholder="Enter Username"
                                                        pattern="^[A-Za-z0-9_]{3,20}$"
                                                        <?php if (isset($_REQUEST['mode']) && $_REQUEST['mode'] == "view") echo 'disabled'; ?> required>
                                                    <div class="invalid-feedback">Please enter a valid Username (3-20 characters, letters, numbers, and underscores only).</div>
                                                </div>
                                            </div>


                                            <!-- Password (Text Box) -->
                                            <div class="col-md-4">
                                                <div class="mb-2">
                                                    <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                                                    <input type="password" class="form-control" id="password" name="password"
                                                        placeholder="Enter Password"
                                                        pattern="^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,20}$"
                                                        <?php if (isset($_REQUEST['mode']) && $_REQUEST['mode'] == "view") echo 'disabled'; ?> required>
                                                    <div class="invalid-feedback">
                                                        Password must be 8-20 characters long and include at least one letter, one number, and one special character.
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Mobile No. (Text Box) -->
                                            <div class="col-md-4">
                                                <div class="mb-2">
                                                    <label for="mobile_no" class="form-label">Mobile No <span class="text-danger">*</span></label>
                                                    <input type="tel" class="form-control" id="mobile_no" name="mobile_no"
                                                        value="<?php echo isset($mc_row[0]->mobile_no) ? htmlspecialchars($mc_row[0]->mobile_no, ENT_QUOTES, 'UTF-8') : ''; ?>"
                                                        placeholder="Enter Mobile No"
                                                        pattern="^\d{10}$"
                                                        <?php if (isset($_REQUEST['mode']) && $_REQUEST['mode'] == "view") echo 'disabled'; ?> required>
                                                    <div class="invalid-feedback">Please enter a valid 10-digit Mobile No.</div>
                                                </div>
                                            </div>

                                            <!-- Email (Text Box) -->
                                            <div class="col-md-4">
                                                <div class="mb-2">
                                                    <label for="email" class="form-label">Email </label>
                                                    <input type="email" class="form-control" id="email" name="email"
                                                        value="<?php echo isset($mc_row[0]->email) ? htmlspecialchars($mc_row[0]->email, ENT_QUOTES, 'UTF-8') : ''; ?>"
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
                                                        value="<?php echo isset($mc_row[0]->address) ? htmlspecialchars($mc_row[0]->address, ENT_QUOTES, 'UTF-8') : ''; ?>"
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
                                                        value="<?php echo isset($mc_row[0]->min_working_start_time) ? htmlspecialchars($mc_row[0]->min_working_start_time, ENT_QUOTES, 'UTF-8') : ''; ?>"
                                                        <?php if (isset($_REQUEST['mode']) && $_REQUEST['mode'] == "view") echo 'disabled'; ?> required>
                                                    <div class="invalid-feedback">Please enter the Min. Working Start Time</div>
                                                </div>
                                            </div>

                                            <!--Max. Working Start Time (Time Drop Down) -->
                                            <div class="col-md-4">
                                                <div class="mb-2">
                                                    <label for="max_working_start_time" class="form-label">Max. Working Start Time <span class="text-danger">*</span></label>
                                                    <input type="time" class="form-control" id="max_working_start_time" name="max_working_start_time"
                                                        value="<?php echo isset($mc_row[0]->max_working_start_time) ? htmlspecialchars($mc_row[0]->max_working_start_time, ENT_QUOTES, 'UTF-8') : ''; ?>"
                                                        <?php if (isset($_REQUEST['mode']) && $_REQUEST['mode'] == "view") echo 'disabled'; ?> required>
                                                    <div class="invalid-feedback">Please enter the Max. Working Start Time</div>
                                                </div>
                                            </div>


                                            <!--Working End Time (Time Drop Down)-->
                                            <div class="col-md-4">
                                                <div class="mb-2">
                                                    <label for="working_end_time" class="form-label">Working End Time <span class="text-danger">*</span></label>
                                                    <input type="time" class="form-control" id="working_end_time" name="working_end_time"
                                                        value="<?php echo isset($mc_row[0]->working_end_time) ? htmlspecialchars($mc_row[0]->working_end_time, ENT_QUOTES, 'UTF-8') : ''; ?>"
                                                        <?php if (isset($_REQUEST['mode']) && $_REQUEST['mode'] == "view") echo 'disabled'; ?> required>
                                                    <div class="invalid-feedback">Please enter the Working End Time</div>
                                                </div>
                                            </div>


                                            <!--Country (Drop down)-->
                                            <div class="col-md-4">
                                                <div class="mb-4">
                                                    <label for="address" class="form-label">Country <span class="text-danger">*</span></label>

                                                    <?php
                                                    $qry_country = "SELECT * FROM country WHERE 1";
                                                    // if (!empty($selectedCompanyID)) {
                                                    //     $qry_country .= " AND company_id = '$selectedCompanyID'";
                                                    // }
                                                    $qry_country .= " ORDER BY id ASC";
                                                    $country_rows = $ai_db->aiGetQueryObj($qry_country);

                                                    $selectedCountryID = isset($mc_row[0]->country_id) ? $mc_row[0]->country_id : '';
                                                    ?>

                                                    <select class="form-select" id="country_id" name="country_id"
                                                        <?php if ($_REQUEST['mode'] == "view") {
                                                            echo 'disabled';
                                                        } ?>>
                                                        <option value="">Select Country</option>
                                                        <?php foreach ($country_rows as $c_row) {
                                                            $selected = ($selectedCountryID == $c_row->id) ? 'selected' : '';
                                                        ?>
                                                            <option value="<?php echo $c_row->id; ?>" <?php echo $selected; ?>>
                                                                <?php echo $c_row->country_name; ?>
                                                            </option>
                                                        <?php } ?>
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
                                                    $selectedStateID = isset($mc_row[0]->state_id) ? $mc_row[0]->state_id : '';

                                                    $qry_state = "SELECT * FROM state WHERE 1";
                                                    // if (!empty($selectedCompanyID)) {
                                                    //     $qry_state .= " AND company_id = '$selectedCompanyID'";
                                                    // }
                                                    if (!empty($selectedCountryID)) {
                                                        $qry_state .= " AND country_id = '$selectedCountryID'";
                                                    }
                                                    $qry_state .= " ORDER BY id ASC";

                                                    $state_rows = $ai_db->aiGetQueryObj($qry_state);

                                                    $is_state_disabled = (empty($selectedCountryID) || $_REQUEST['mode'] == "view") ? 'disabled' : '';
                                                    ?>

                                                    <select class="form-select" id="state_id" name="state_id" <?php echo $is_state_disabled; ?>>
                                                        <option value="">Select State</option>
                                                        <?php foreach ($state_rows as $s_row) {
                                                            $selected = ($selectedStateID == $s_row->id) ? 'selected' : '';
                                                        ?>
                                                            <option value="<?php echo $s_row->id; ?>" <?php echo $selected; ?>>
                                                                <?php echo $s_row->state_name; ?>
                                                            </option>
                                                        <?php } ?>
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
                                                    $selectedCityID = isset($mc_row[0]->city_id) ? $mc_row[0]->city_id : '';

                                                    $qry_city = "SELECT * FROM city WHERE 1";
                                                    // if (!empty($selectedCompanyID)) {
                                                    //     $qry_city .= " AND company_id = '$selectedCompanyID'";
                                                    // }
                                                    if (!empty($selectedCountryID)) {
                                                        $qry_city .= " AND country_id = '$selectedCountryID'";
                                                    }
                                                    if (!empty($selectedStateID)) {
                                                        $qry_city .= " AND state_id = '$selectedStateID'";
                                                    }
                                                    $qry_city .= " ORDER BY id ASC";

                                                    $city_rows = $ai_db->aiGetQueryObj($qry_city);

                                                    $is_city_disabled = (empty($selectedStateID) || $_REQUEST['mode'] == "view") ? 'disabled' : '';
                                                    ?>

                                                    <select class="form-select" id="city_id" name="city_id" <?php echo $is_city_disabled; ?>>
                                                        <option value="">Select City</option>
                                                        <?php foreach ($city_rows as $city_row) {
                                                            $selected = ($selectedCityID == $city_row->id) ? 'selected' : '';
                                                        ?>
                                                            <option value="<?php echo $city_row->id; ?>" <?php echo $selected; ?>>
                                                                <?php echo $city_row->city_name; ?>
                                                            </option>
                                                        <?php } ?>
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
                                                    $selectedRouteID = isset($mc_row[0]->route_id) ? $mc_row[0]->route_id : '';

                                                    // Fetch available routes from the database
                                                    $qry_route = "SELECT * FROM route WHERE 1";
                                                    if (!empty($selectedCompanyID)) {
                                                        $qry_route .= " AND company_id = '$selectedCompanyID'";
                                                    }
                                                    $qry_route .= " ORDER BY id ASC";

                                                    $route_rows = $ai_db->aiGetQueryObj($qry_route);

                                                    $is_route_disabled = ($_REQUEST['mode'] == "view") ? 'disabled' : '';
                                                    ?>

                                                    <select class="form-select" id="route_id" name="route_id" <?php echo $is_route_disabled; ?>>
                                                        <option value="">Select Route</option>
                                                        <?php foreach ($route_rows as $route_row) {
                                                            $selected = ($selectedRouteID == $route_row->id) ? 'selected' : '';
                                                        ?>
                                                            <option value="<?php echo $route_row->id; ?>" <?php echo $selected; ?>>
                                                                <?php echo $route_row->route_name; ?>
                                                            </option>
                                                        <?php } ?>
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
                                                        value="<?php echo isset($mc_row[0]->birth_date) ? htmlspecialchars($mc_row[0]->birth_date, ENT_QUOTES, 'UTF-8') : ''; ?>"
                                                        max="<?php echo date('Y-m-d'); ?>"
                                                        <?php if (isset($_REQUEST['mode']) && $_REQUEST['mode'] == "view") echo 'disabled'; ?>>
                                                    <div class="invalid-feedback">Please enter a valid Birth Date</div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="mb-2">
                                                    <label for="designation_id" class="form-label">Designation Name</label>

                                                    <select class="form-select" id="designation_id" name="designation_id"
                                                        <?php if ($_REQUEST['mode'] == "view") echo 'disabled'; ?>>
                                                        <option value="">Select Designation Name </option>

                                                        <?php
                                                        $parentOptions = $ai_db->aiGetQueryObj("SELECT * FROM designation ORDER BY id ASC");
                                                        foreach ($parentOptions as $parent) {
                                                            $selected = (isset($mc_row[0]->designation_id) && $mc_row[0]->designation_id == $parent->id) ? 'selected' : '';
                                                            echo "<option value='{$parent->id}' {$selected}>{$parent->designation_name}</option>";
                                                        }
                                                        ?>
                                                    </select>

                                                    <!-- Removed validation message since it's no longer required -->
                                                    <!-- <div class="invalid-feedback">Please select the Parent Type</div> -->
                                                </div>
                                            </div>



                                            <!-- Submit / Back Buttons -->
                                            <div class="col-12 d-flex justify-content-start">
                                                <?php if ($_REQUEST['mode'] == 'view') { ?>
                                                    <a href="<?php echo $pageUrl; ?>" class="btn btn-secondary me-2">Back</a>
                                                <?php } else { ?>
                                                    <button type="submit" name="btn_submit" class="btn btn-success me-2">Submit</button>
                                                    <a href="<?php echo $pageUrl; ?>" class="btn btn-secondary">Back</a>
                                                <?php } ?>
                                            </div>
                                        </form>

                                    </div>

                                </div>
                            </div>
                        <?php } ?>
                    <?php } else { ?>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="card-title mb-0"> <?php echo $page_nm; ?> Filter </h6>
                                    </div>
                                    <div class="card-body">
                                        <form method="POST" class="mb-2">
                                            <div class="row align-items-end g-2">
                                                <!-- Designation Filter -->
                                                <div class="col-md-3">
                                                    <label for="designation_id" class="form-label fw-bold">Select Designation</label>
                                                    <select name="designation_id" id="designation_id" class="form-select">
                                                        <option value="">Select Designation</option>
                                                        <?php
                                                        $designationQuery = "SELECT id, designation_name FROM designation";
                                                        $designationResult = $ai_db->aiGetQueryObj($designationQuery);
                                                        foreach ($designationResult as $designation) {
                                                            $selected = (isset($_POST["designation_id"]) && $_POST["designation_id"] == $designation->id) ? "selected" : "";
                                                            echo "<option value='{$designation->id}' {$selected}>{$designation->designation_name}</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>


                                                <div class="col-md-auto d-flex gap-2">
                                                    <button type="submit" name="filter" class="btn btn-primary">
                                                        <i class="fas fa-filter"></i> Filter
                                                    </button>
                                                    <a href="team_person" class="btn btn-secondary">
                                                        <i class="fa-solid fa-arrows-rotate"></i>
                                                    </a>
                                                    <!-- <button type="submit" name="export_excel" class="btn btn-success">
                                                    <i class="fas fa-file-excel"></i> Export to Excel
                                                </button> -->
                                                </div>

                                            </div>
                                        </form>
                                    </div>
                                    <div class="card-header">
                                        <h5 class="card-title mb-0"> <?php echo $page_nm; ?> </h5>
                                        <?php if (@$_REQUEST['mode'] != 'add') { ?>
                                            <div class="d-flex justify-content-end ">
                                                <a id="delete_all" class="btn btn-danger m-1 d-none">
                                                    <i class="mdi mdi-trash-can"></i>
                                                </a>
                                                <a href="<?php echo $pageurl . '?mode=add'; ?>" class="btn btn-success m-1" title="Add New">
                                                    <i class="mdi mdi-account-plus"></i> Add New
                                                </a>
                                            </div>
                                        <?php } ?>
                                    </div>

                                    <div class="card-body">

                                        <div id="example_wrapper" class="dataTables_wrapper dt-bootstrap5 no-footer">
                                            <div class="row">
                                                <div class="col-sm-12 col-md-6">
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-12 table-responsive">
                                                    <table id="example"
                                                        class="table table-bordered  nowrap table-striped align-middle dataTable no-footer dtr-inline"
                                                        style="width: 100%;" aria-describedby="example_info">
                                                        <thead>
                                                            <tr>

                                                                <th>Sr No.</th>
                                                                <th>Designation Name </th>
                                                                <th>Team Person Name</th>
                                                                <th>Employee Code</th>
                                                                <th>Username </th>
                                                                <th>Email ID</th>
                                                                <th>Mobile No.</th>
                                                                <th>Country</th>
                                                                <th>State</th>
                                                                <th>City</th>
                                                                <th>Route</th>
                                                                <th>Status</th>
                                                                <th>Action</th>

                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $counter = 1;
                                                            if (COUNT($result) > 0) {
                                                                foreach ($result as $row) {
                                                            ?>
                                                                    <tr>
                                                                        <td><?php echo $counter++; ?></td>
                                                                        <td><?php echo $ai_core->aiGetValue("designation", "designation_name", "id", $row->designation_id); ?>
                                                                        <td><?php echo ($row->team_person_type_name); ?></td>
                                                                        <td><?php echo ($row->employee_code); ?></td>
                                                                        <td><?php echo ($row->username); ?></td>
                                                                        <td><?php echo ($row->email); ?></td>
                                                                        <td><?php echo ($row->mobile_no); ?></td>
                                                                        <td><?php echo $ai_core->aiGetValue("country", "country_name", "id", $row->country_id); ?>
                                                                        <td><?php echo $ai_core->aiGetValue("State", "State_name", "id", $row->state_id); ?>
                                                                        <td><?php echo $ai_core->aiGetValue("city", "city_name", "id", $row->city_id); ?>
                                                                        <td><?php echo $ai_core->aiGetValue("route", "route_name", "id", $row->route_id); ?>
                                                                        <td>
                                                                            <?php if ($row->status == STATUS_ACTIVE) { ?>
                                                                                <a href="<?php echo $pageurl . "?mode=Deactive&id=" . $row->id; ?>"
                                                                                    class="badge bg-danger-subtle text-danger text-uppercase"
                                                                                    style="font-size: 13px; padding: 6px 12px; line-height: 1.4;">
                                                                                    <?php echo STATUS_DEACTIVE; ?>
                                                                                </a>
                                                                            <?php } else { ?>
                                                                                <a href="<?php echo $pageurl . "?mode=Active&id=" . $row->id; ?>"
                                                                                    class="badge bg-success-subtle text-success text-uppercase"
                                                                                    style="font-size: 13px; padding: 6px 12px; line-height: 1.4;">
                                                                                    <?php echo STATUS_ACTIVE; ?>
                                                                                </a>
                                                                            <?php } ?>
                                                                        </td>
                                                                        <td>
                                                                            <div class="dropdown d-inline-block">
                                                                                <button
                                                                                    class="btn btn-subtle-secondary btn-sm dropdown"
                                                                                    type="button" data-bs-toggle="dropdown"
                                                                                    aria-expanded="false"><i
                                                                                        class="ri-more-fill align-middle"></i></button>
                                                                                <ul class="dropdown-menu dropdown-menu-end">
                                                                                    <li><a href="<?php echo $pageurl . '?mode=view&id=' . $row->id; ?>"
                                                                                            class="dropdown-item text-warning"><i
                                                                                                class="ri-eye-fill align-bottom me-2 text-warning"></i>
                                                                                            View</a></li>
                                                                                    <li><a href="<?php echo $pageurl . '?mode=edit&id=' . $row->id; ?>"
                                                                                            class=" dropdown-item text-info edit-item-btn"><i
                                                                                                class="ri-pencil-fill align-bottom me-2 text-info"></i>
                                                                                            Edit</a></li>
                                                                                    <li><a href="<?php echo $pageurl . '?mode=team_person_rols&id=' . $row->id; ?>"
                                                                                            class=" dropdown-item text-primary edit-item-btn">
                                                                                            <i class="mdi mdi-account-plus align-bottom me-2 text-primary"></i>
                                                                                            Add Role Permission</a></li>
                                                                                </ul>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                            <?php }
                                                            } ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div><!--end col-->
                        </div><!--end row-->
                    <?php } ?>
                </div>
                <!-- container-fluid -->
            </div>
            <!-- main-content -->
            <!-- End Page-content -->
            <?php include("include/footer.php"); ?>
        </div>
        <!-- end main content-->
    </div>
    <!-- JAVASCRIPT -->
    <?php include("include/js.php"); ?>
    <script>
        document.querySelector("form").addEventListener("submit", function() {
            document.getElementById("company_id").disabled = false;
        });
    </script>

    <?php if (!empty($duplicateError)) { ?>
        <script type="text/javascript">
            $(document).ready(function() {
                toastr.options = {
                    "closeButton": true,
                    "progressBar": true,
                    "positionClass": "toast-top-right"
                };
                toastr.error('<?php echo $duplicateError; ?>', 'Error');
            });
        </script>
    <?php } ?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const form = document.getElementById('validationForm');
            const companySelect = document.getElementById('company_id');
            const nameInput = document.getElementById('team_person_type_name');

            form.addEventListener('submit', function(e) {
                let isValid = true;

                // Validate Company (if not disabled)
                if (!companySelect.disabled && companySelect.value.trim() === '') {
                    e.preventDefault();
                    toastr.error('Please select the Company', 'Validation');
                    companySelect.focus();
                    isValid = false;
                    return; // Stop further validation
                }

                // Validate Team Person Type Name (if not disabled)
                if (!nameInput.disabled && nameInput.value.trim() === '') {
                    e.preventDefault();
                    toastr.error('Please enter the Team Person Type Name', 'Validation');
                    nameInput.focus();
                    isValid = false;
                    return; // Stop further validation
                }

                // If validation passed (Optional for further handling)
                if (isValid) {
                    // Example: Disable submit button or show loader
                    // submitButton.disabled = true;
                }
            });
        });
    </script>

    <script>
        function generateLicenseKey() {
            const characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
            let key = '';
            for (let i = 0; i < 16; i++) {
                const randomIndex = Math.floor(Math.random() * characters.length);
                key += characters.charAt(randomIndex);
            }
            return key;
        }

        $(document).ready(function() {

            $('#license_key_date_modal').datepicker({
                datepicker: true,
                autoclose: true,
                dateFormat: 'dd-mm-yy',
                minDate: 0
            });

            // Checkbox functionality
            $(document).on('click', '.check_all_row', function() {
                var module_id = $(this).data('module-id');
                var isChecked = $(this).is(':checked');

                $('.check_row_' + module_id).prop('checked', isChecked);
            });

            $(document).on('click', '.check_all_table', function() {
                var isChecked = $(this).is(':checked');

                $('.check_all').prop('checked', isChecked);
            });

            // Generate License Key functionality
            $("#generatePanelKeyFormButton").on("click", function() {
                $('#generateLicenseKeyModal').modal('show');
            });


            $("#generateLicenseKeyModalbutton").on("click", function() {

                var date = $("#license_key_date_modal").val();

                if (!date) {
                    toastr.error("Please select a date", "Validation Error");
                    return;
                }

                $("#plan_expiry_date").val(date);

                var key = generateLicenseKey();
                $("#panel_license_key").val(key);

                $('#generateLicenseKeyModal').modal('hide');
            });



            $("#validationForm").on("submit", function(event) {
                // Prevent actual form submission

                let isValid = true;

                // Loop through required fields
                $("#validationForm").find("input[required]").each(function() {
                    if (!$(this).val()) {
                        isValid = false;
                        toastr.error($(this).attr("placeholder") + " is required", "Validation Error");

                    } else {
                        $(this).removeClass("error-border");
                    }


                });


                if (!isValid) {
                    event.preventDefault();
                    return;
                }

            });
        });
    </script>


</body>

</html>