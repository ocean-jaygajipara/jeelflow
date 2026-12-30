<?php
include('root/config.php');
$page_nmadd = " Add Route";
$page_nmupdate = "Edit Route";
$page_nmview = "View Route";

$page_nm = "Route";
$pageUrl = "route_crud.php";
$tableName = "route";

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$main_menu_id = MAIN_MENU_SUB_MASTER;
$sub_menu_id = ROUTE_SUB_MENU;

if (!$ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag')) {
    $ai_core->aiGoPage("404.php");
}

if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag') == false && $_REQUEST['mode'] == 'add') {
    $ai_core->aiGoPage("404.php");
}

if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag') == false && $_REQUEST['mode'] == 'edit') {
    $ai_core->aiGoPage("404.php");
}

if ($_GET['mode'] != '') {

    $id = (int) $_REQUEST['id'];

    if (isset($_POST['btn_submit'])) {

        $country_id = $_POST['country_id'];
        $state_id   = $_POST['state_id'];
        $city_id    = $_POST['city_id'];
        $route_name = trim($_POST['route_name']);
        $status     = "Active";

        // DUPLICATE CHECK
        $duplicateCheckQuery = "SELECT * FROM $tableName WHERE country_id = '$country_id' AND state_id = '$state_id' AND city_id = '$city_id' AND route_name = '$route_name'";

        if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {
            $duplicateCheckQuery .= " AND id != '$id'";
        }

        $duplicateResult = $ai_db->aiGetQueryObj($duplicateCheckQuery);

        if (count($duplicateResult) > 0) {

            $duplicateError = "Route already exists for this city, state, country";
        } else {

            // ADD
            if ($_POST['id'] == '' && $_POST['mode'] == 'add') {

                $query = "INSERT INTO $tableName SET 
                country_id = '$country_id',
                state_id   = '$state_id',
                city_id    = '$city_id',
                route_name = '$route_name',
                status     = '$status'";

                $ai_db->aiQuery($query);
                $ai_core->aiGoPage($pageUrl . "?msg=1");
            }

            // EDIT
            if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {

                $editqry = "UPDATE $tableName SET 
                state_id   = '$state_id',
                city_id    = '$city_id',
                route_name = '$route_name',
                status     = '$status'
                WHERE id   = $id";

                $ai_db->aiQuery($editqry);
                $ai_core->aiGoPage($pageUrl . "?msg=2");
            }
        }
    }

    // STATUS CHANGE (Active/Deactive)
    if ($_GET['id'] != '' && ($_GET['mode'] == 'Active' || $_GET['mode'] == 'Deactive')) {

        $ai_db->aiQuery("UPDATE $tableName SET status = '{$_GET['mode']}' WHERE id = $id");
        $ai_core->aiGoPage($pageUrl . "?msg=2");
    }

    // DELETE
    if ($_GET['mode'] == 'delete' && $id != '') {

        $ai_db->aiQuery("DELETE FROM $tableName WHERE id = $id");
        $ai_core->aiGoPage($pageUrl . "?msg=3");
    }

    // FETCH FOR EDIT/VIEW
    if ($id != '') {

        $qry = "SELECT * FROM $tableName WHERE id = $id";
        $row_edit = $ai_db->aiGetQueryObj($qry);
    }
} else {
    $qry = ""; // Start with an empty query
    $hasFilter = false;

    $isFilterApplied = !empty($_REQUEST['filter'])
        || !empty($_POST['country_id'])
        || !empty($_POST['state_id'])
        || !empty($_POST['city_id']);

    if (!empty($_POST['country_id'])) {
        $selectedCountry = $_POST['country_id'];
        $qry = "SELECT * FROM $tableName WHERE country_id = '$selectedCountry' AND status = 'Active'";
        $hasFilter = true;

        if (!empty($_POST['state_id'])) {
            $selectedState = $_POST['state_id'];
            $qry .= " AND state_id = '$selectedState'";

            if (!empty($_POST['city_id'])) {
                $selectedCity = $_POST['city_id'];
                $qry .= " AND city_id = '$selectedCity'";
            }
        }

        $all_data = $ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'all_data_flag');
        $personal_data = $ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'personal_data_flag');

        if ($all_data == 1) {
            $qry .= "";
        } else if ($personal_data == 1) {
            $qry .= " AND created_by_id='" . $_SESSION['aid'] . "'";
        }

        $qry .= " ORDER BY id ASC";
    }

    if ($hasFilter) {
        $result = $ai_db->aiGetQueryObj($qry);
    } else {
        $result = []; // No data initially
    }
}

// Load data for edit/view if no duplicate error exists
if ($id != '' && empty($duplicateError)) {

    $qry1 = "SELECT * FROM $tableName WHERE id = $id";
    $mc_row = $ai_db->aiGetQueryObj($qry1);
}

// If there's a duplicate error, repopulate POST values in mc_row
if (!empty($duplicateError)) {

    $mc_row[0] = (object)[
        'route_name' => $route_name,
        'city_id'    => $city_id,
        'state_id'   => $state_id,
        'country_id' => $country_id,

    ];
}

$selectedCountry = $_POST["country_id"] ?? '';
$selectedState = $_POST["state_id"] ?? '';
$selectedCity = $_POST["city_id"] ?? '';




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
    <link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.dataTables.css" />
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
                                            <a class="" href="#MST" data-bs-toggle="collapse" role="button"
                                                aria-expanded="false" aria-controls="MST">
                                                <span>Masters</span>
                                            </a>
                                        </li>
                                        <li class="breadcrumb-item active"><a href="Department"><?php echo $page_nm; ?></a></li>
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
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title mb-0">Add <?php echo $page_nm; ?> </h4>
                                </div><!-- end card header -->
                                <div class="card-body">
                                    <form id="validationForm" class="row g-3 needs-validation" novalidate method="POST" enctype="multipart/form-data">
                                        <input type="hidden" name="mode" id="mode" value="<?php echo $_REQUEST['mode']; ?>" />
                                        <input type="hidden" name="id" id="id" value="<?php echo $_REQUEST['id']; ?>" />

                                        <div class="col-md-4">
                                            <div class="mb-4">
                                                <label class="form-label">Country</label>
                                                <?php
                                                $qry_country = "SELECT * FROM country WHERE 1";
                                                if (!empty($selectedCompanyID)) {
                                                    $qry_country .= " AND company_id = '$selectedCompanyID'";
                                                }
                                                $qry_country .= " ORDER BY id ASC";
                                                $country_rows = $ai_db->aiGetQueryObj($qry_country);

                                                $selectedCountryID = isset($mc_row[0]->country_id) ? $mc_row[0]->country_id : '';
                                                ?>

                                                <div class="input-group">
                                                    <select class="form-select select2" id="country_id" name="country_id"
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
                                                </div>
                                            </div>
                                        </div>

                                        <!-- State Name -->
                                        <div class="col-md-4">
                                            <div class="mb-4">
                                                <label class="form-label">State</label>
                                                <?php
                                                $selectedStateID = isset($mc_row[0]->state_id) ? $mc_row[0]->state_id : '';
                                                $is_state_disabled = (empty($selectedCountryID) || $_REQUEST['mode'] == "view") ? 'disabled' : '';
                                                ?>

                                                <div class="input-group">
                                                    <select class="form-select select2" id="state_id" name="state_id" data-selected="<?php echo $selectedStateID; ?>" <?php echo $is_state_disabled; ?>>
                                                        <option value="">Select State</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="mb-4">
                                                <label class="form-label">City</label>
                                                <?php
                                                $selectedCityID = isset($row_edit[0]->city_id) ? $row_edit[0]->city_id : '';
                                                $is_city_disabled = (empty($selectedStateID) || $_REQUEST['mode'] == "view") ? 'disabled' : '';
                                                ?>

                                                <div class="input-group">
                                                    <select class="form-select select2" id="city_id" name="city_id" data-selected="<?php echo $selectedCityID; ?>" <?php echo $is_city_disabled; ?>>
                                                        <option value="">Select City</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>




                                        <!-- Route Name -->
                                        <div class="col-md-4">
                                            <label for="route_name" class="label">Route Name</label>
                                            <span class="text-danger">*</span>

                                            <input type="text" class="form-control" id="route_name" name="route_name"
                                                value="<?php echo isset($mc_row[0]->route_name) ? $mc_row[0]->route_name : ''; ?>"
                                                placeholder="Enter Route Name"
                                                <?php if ($_REQUEST['mode'] == "view") { ?> disabled <?php } ?> required>

                                            <div class="invalid-feedback">Please enter the Route Name</div>
                                        </div>

                                        <!-- Submit Buttons -->
                                        <div class="col-12">
                                            <?php if ($_REQUEST['mode'] == 'view') { ?>
                                                <a href="<?php echo $pageUrl; ?>" class="btn btn-danger">Back</a>
                                            <?php } else { ?>
                                                <button class="btn btn-primary" type="submit" name="btn_submit">Submit</button>
                                                <a href="<?php echo $pageUrl; ?>" class="btn btn-danger">Back</a>
                                            <?php } ?>
                                        </div>
                                    </form>
                                </div>


                            </div>
                        </div>
                    <?php } else { ?>
                        <div class="card">
                            <div class="card-header d-flex align-items-center justify-content-between" style="padding: 10px 15px;">
                                <h6 class="card-title mb-0"> <?php echo $page_nm; ?> Filter </h6>
                                <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-expanded="<?php echo $isFilterApplied ? 'true' : 'false'; ?>" aria-controls="filterCollapse">
                                    <i class="fa-solid fa-filter"></i>
                                </button>
                            </div>
                            <div class="collapse <?php echo $isFilterApplied ? 'show' : ''; ?>" id="filterCollapse">
                                <div class="card-body">
                                    <form method="POST" class="mb-3">
                                        <div class="row align-items-end g-2">
                                            <!-- Country Filter -->
                                            <div class="col-md-3">
                                                <label for="country_id" class="form-label fw-bold">Select Country</label>
                                                <select name="country_id" id="country_id" class="form-select select2">
                                                    <option value="">Select Country</option>
                                                    <?php

                                                    $countryQuery = "SELECT id, country_name FROM country";
                                                    $countryResult = $ai_db->aiGetQueryObj($countryQuery);
                                                    foreach ($countryResult as $country) {
                                                        $selected = ($selectedCountry == $country->id) ? "selected" : "";
                                                        echo "<option value='{$country->id}' {$selected}>{$country->country_name}</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>

                                            <!-- State Filter -->
                                            <div class="col-md-3">
                                                <label for="state_id" class="form-label fw-bold">Select State</label>
                                                <select name="state_id" id="state_id" class="form-select select2" data-selected="<?php echo $selectedState; ?>">
                                                    <option value="">Select State</option>
                                                </select>
                                            </div>

                                            <!-- City Filter -->
                                            <div class="col-md-3">
                                                <label for="city_id" class="form-label fw-bold">Select City</label>
                                                <select name="city_id" id="city_id" class="form-select select2" data-selected="<?php echo $selectedCity; ?>">
                                                    <option value="">Select City</option>

                                                </select>
                                            </div>

                                            <div class="col-md-auto d-flex gap-2">
                                                <button type="submit" name="filter" class="btn btn-primary">
                                                    <i class="fas fa-filter"></i> Filter
                                                </button>
                                                <a href="<?php echo SITE_URL . $pageUrl . '?filter=open'; ?>" class="btn btn-secondary">
                                                    <i class="fa-solid fa-arrows-rotate"></i>
                                                </a>
                                            </div>
                                        </div>



                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">

                                    <div class="card-header d-flex align-items-center justify-content-between">
                                        <h5 class="card-title mb-0"> <?php echo $page_nm; ?> </h5>
                                        <?php if (@$_REQUEST['mode'] != 'add') { ?>
                                            <div class="d-flex justify-content-end ">
                                                <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) { ?>
                                                    <a id="delete_all" class="btn btn-danger m-1 d-none">
                                                        <i class="mdi mdi-trash-can"></i>
                                                    </a>
                                                <?php } ?>

                                                <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag')) { ?>
                                                    <a href="<?php echo $pageurl . '?mode=add'; ?>" class="btn btn-success m-1" title="Add New">
                                                        <i class="mdi mdi-account-plus"></i> Add New
                                                    </a>
                                                <?php } ?>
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
                                                    <table id="example1"
                                                        class="table table-bordered  nowrap table-striped align-middle dataTable no-footer dtr-inline"
                                                        style="width: 100%;" aria-describedby="example_info">
                                                        <thead>
                                                            <tr>
                                                                <th scope="col" style="width: 17.4px;" class="sorting sorting_asc" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-sort="ascending" aria-label="
                                                                 : activate to sort column descending">
                                                                    <div class="form-check">
                                                                        <input class="form-check-input fs-base" type="checkbox" id="select_all" value="">
                                                                    </div>
                                                                </th>
                                                                <th>Sr No.</th>
                                                                <th>Country Name</th>
                                                                <th>State Name</th>
                                                                <th>City Name</th>
                                                                <th>Route Name</th>
                                                                <th>Status</th>
                                                                <!-- <th>Last Update</th> -->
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
                                                                        <td><input class="form-check-input fs-base checkbox" type="checkbox" name="checked_id[]" id="checked_id" value="<?php echo $row->id; ?>"></td>
                                                                        <td><?php echo $counter++; ?></td>
                                                                        <td><?php echo $ai_core->aiGetValue("country", "country_name", "id", $row->country_id); ?>
                                                                        </td>
                                                                        <td><?php echo $ai_core->aiGetValue("state", "state_name", "id", $row->state_id); ?>
                                                                        </td>
                                                                        <td><?php echo $ai_core->aiGetValue("city", "city_name", "id", $row->city_id); ?>
                                                                        </td>
                                                                        <td><?php echo ($row->route_name); ?></td>
                                                                        <td>
                                                                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag')) { ?>
                                                                                <?php if ($row->status == 'Active') { ?>
                                                                                    <a href="<?php echo $pageurl . "?mode=Deactive&id=" . $row->id; ?>"
                                                                                        class="badge bg-danger-subtle text-danger text-uppercase"
                                                                                        style="font-size: 13px; padding: 6px 12px; line-height: 1.4;">
                                                                                        Deactive
                                                                                    </a>
                                                                                <?php } else { ?>
                                                                                    <a href="<?php echo $pageurl . "?mode=Active&id=" . $row->id; ?>"
                                                                                        class="badge bg-success-subtle text-success text-uppercase"
                                                                                        style="font-size: 13px; padding: 6px 12px; line-height: 1.4;">
                                                                                        Active
                                                                                    </a>
                                                                                <?php } ?>
                                                                            <?php } else {
                                                                                echo $row->status;
                                                                            } ?>
                                                                        </td>
                                                                        <!-- <td><?php echo formatDateTime($row->last_update); ?></td> -->
                                                                        </td>
                                                                        <td>
                                                                            <div class="dropdown d-inline-block">
                                                                                <button
                                                                                    class="btn btn-subtle-secondary btn-sm dropdown"
                                                                                    type="button" data-bs-toggle="dropdown"
                                                                                    aria-expanded="false"><i
                                                                                        class="ri-more-fill align-middle"></i></button>
                                                                                <ul class="dropdown-menu dropdown-menu-end">
                                                                                    <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag')) { ?>
                                                                                        <li><a href="<?php echo $pageurl . '?mode=view&id=' . $row->id; ?>"
                                                                                                class="dropdown-item text-warning"><i
                                                                                                    class="ri-eye-fill align-bottom me-2 text-warning"></i>
                                                                                                View</a></li>
                                                                                    <?php } ?>

                                                                                    <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag')) { ?>
                                                                                        <li><a href="<?php echo $pageurl . '?mode=edit&id=' . $row->id; ?>"
                                                                                                class=" dropdown-item text-info edit-item-btn"><i
                                                                                                    class="ri-pencil-fill align-bottom me-2 text-info"></i>
                                                                                                Edit</a></li>
                                                                                    <?php } ?>

                                                                                    <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) { ?>
                                                                                        <li><a href="#"
                                                                                                data-url="<?php echo $pageurl . '?mode=delete&id=' . $row->id; ?>"
                                                                                                id="sa-warning"
                                                                                                class="dropdown-item text-danger remove-item-btn">
                                                                                                <i class="ri-delete-bin-fill align-bottom me-2 text-danger"></i> Delete
                                                                                            </a></li>
                                                                                    <?php } ?>
                                                                                </ul>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                            <?php }
                                                            }  ?>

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
    <script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>

    <script>
        $(document).ready(function() {
            $('#example1').DataTable({
                language: {
                    emptyTable: "<strong>Select First County, State And City Filter</strong>"
                },
                dom: '<"top"<"clear">>rt<"bottom"<"row"<"col-sm-6"l><"col-sm-6"p>><"clear">><"info-row"i>>',

            });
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
            const countrySelect = document.getElementById('country_id');
            const stateSelect = document.getElementById('state_id');
            const citySelect = document.getElementById('city_id');
            const routeNameInput = document.getElementById('route_name');

            form.addEventListener('submit', function(e) {
                let isValid = true;



                // Validate Country (if NOT disabled)
                if (!countrySelect.disabled && countrySelect.value.trim() === '') {
                    e.preventDefault();
                    toastr.error('Please select the Country Name', 'Validation');
                    countrySelect.focus();
                    isValid = false;
                    return;
                }

                // Validate State (if NOT disabled)
                if (!stateSelect.disabled && stateSelect.value.trim() === '') {
                    e.preventDefault();
                    toastr.error('Please select the State Name', 'Validation');
                    stateSelect.focus();
                    isValid = false;
                    return;
                }

                // Validate City (if NOT disabled)
                if (!citySelect.disabled && citySelect.value.trim() === '') {
                    e.preventDefault();
                    toastr.error('Please select the City Name', 'Validation');
                    citySelect.focus();
                    isValid = false;
                    return;
                }

                // Validate Route Name (if NOT disabled)
                if (!routeNameInput.disabled && routeNameInput.value.trim() === '') {
                    e.preventDefault();
                    toastr.error('Please enter the Route Name', 'Validation');
                    routeNameInput.focus();
                    isValid = false;
                    return;
                }

                // All validations pass
                if (isValid) {
                    // Optionally disable the submit button or show a loader here
                    // Example:
                    // const submitButton = form.querySelector("button[name='btn_submit']");
                    // submitButton.disabled = true;
                    // submitButton.innerText = 'Submitting...';
                }
            });
        });
    </script>


    <?php include("ajax/ajax_country_state_city.php"); ?>
</body>

</html>