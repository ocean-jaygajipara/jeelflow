<?php
include('root/config.php');
$page_nmadd = "Add Complain Sub Catergory";
$page_nmupdate = "Edit Complain Sub Catergory";
$page_nmview = "View Complain Sub Catergory";



$page_nm = "Complain Sub Category MST";
$pageUrl = "complain_sub_category_crud.php";

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$main_menu_id = MAIN_MENU_CUSTOMER;
$sub_menu_id = COMPLAIN_SUB_CATEGORY_SUB_MENU;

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

        $company_id = trim($_POST['company_id']);
        $complain_category_id = trim($_POST['complain_category_id']);
        $complain_sub_category_name = trim($_POST['complain_sub_category']);

        $status = "Active";

        // DUPLICATE CHECK CONDITION
        $duplicateCheckQuery = "SELECT * FROM complain_sub_category 
                                WHERE complain_sub_category_name = '$complain_sub_category_name' 
                                AND company_id = '$company_id' 
                                AND complain_category_id = '$complain_category_id'
                                AND is_deleted != '1'"; // ignore deleted records

        // Exclude current record in edit mode
        if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {
            $duplicateCheckQuery .= " AND id != '$id'";
        }

        $duplicateResult = $ai_db->aiGetQueryObj($duplicateCheckQuery);

        if (count($duplicateResult) > 0) {
            // Duplicate found
            $duplicateError = "Complain Sub Category already exists for the selected company & category!";
        } else {

            // ADD RECORD
            if ($_POST['id'] == '' && $_POST['mode'] == 'add') {

                $query = "INSERT INTO complain_sub_category SET 
                    company_id = '$company_id',
                    complain_category_id = '$complain_category_id',
                    complain_sub_category_name = '$complain_sub_category_name',
                    status = '$status',
                    is_deleted = '0'";

                $ai_db->aiQuery($query);

                $ai_core->aiGoPage($pageUrl . "?msg=1");
            }

            // EDIT RECORD
            if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {
                $editqry = "UPDATE complain_sub_category SET 
                        company_id = '$company_id',
                        complain_category_id = '$complain_category_id',
                        complain_sub_category_name = '$complain_sub_category_name',
                        status = '$status'
                        WHERE id = $id";

                $ai_db->aiQuery($editqry);

                $ai_core->aiGoPage($pageUrl . "?msg=2");
            }
        }
    }

    // STATUS ACTIVE
    if ($_GET['id'] != '' && $_GET['mode'] == 'Active') {
        $editqry2 = "UPDATE complain_sub_category SET 
        status='Active'
        WHERE id=" . $id;

        $ai_db->aiQuery($editqry2);
        $ai_core->aiGoPage($pageUrl . "?msg=2");
    }

    // STATUS DEACTIVE
    if ($_GET['id'] != '' && $_GET['mode'] == 'Deactive') {
        $editqry2 = "UPDATE complain_sub_category SET 
        status='Inactive'
        WHERE id=" . $id;

        $ai_db->aiQuery($editqry2);
        $ai_core->aiGoPage($pageUrl . "?msg=2");
    }

    // DELETE RECORD (SOFT DELETE)
    if ($_GET['mode'] == 'delete' && $id != '') {
        $qry_del = "UPDATE complain_sub_category SET is_deleted = '1' WHERE id=" . $id;
        $ai_db->aiQuery($qry_del);

        $ai_core->aiGoPage($pageUrl . "?msg=3");
    }

    // FETCH RECORD FOR EDIT/VIEW
    if ($id != '') {
        $qry = "SELECT * FROM complain_sub_category WHERE id=" . $id;
        $row_edit = $ai_db->aiGetQueryObj($qry);
    }
} else {
    // FETCH ALL RECORDS FOR LISTING (EXCLUDE SOFT DELETED)
    $selectedCompany = $_POST["company_id"];
    $selectedComplainSubCategory = $_POST["complain_sub_category_id"];

    $isFilterApplied = !empty($_REQUEST['filter'])
        ||   !empty($_POST['company_id'])
        || !empty($_POST['complain_sub_category_id']);

    $qry = "SELECT * FROM complain_sub_category WHERE is_deleted != '1'";

    if (!empty($selectedCompany)) {
        $qry .= " AND company_id = '" . intval($selectedCompany) . "'";
    }
    if (!empty($selectedComplainSubCategory)) {
        $qry .= " AND id = '" . intval($selectedComplainSubCategory) . "'";
    }

    $qry .= " ORDER BY id ASC"; // Ensure ORDER BY is added at the end

    $result = $ai_db->aiGetQueryObj($qry);
}

// FETCH SINGLE RECORD FOR EDIT OR VIEW
if ($id != '' && empty($duplicateError)) {
    $qry1 = "SELECT * FROM complain_sub_category WHERE id = $id";
    $mc_row = $ai_db->aiGetQueryObj($qry1);
}

if (!empty($duplicateError)) {
    $mc_row[0] = (object)[
        'company_id' => $company_id,
        'complain_category_id' => $complain_category_id,
        'complain_sub_category_name' => $complain_sub_category_name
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
                                            <a class="" href="#Customer" data-bs-toggle="collapse" role="button"
                                                aria-expanded="false" aria-controls="MST">
                                                <span>Customer</span>
                                            </a>
                                        </li>
                                        <li class="breadcrumb-item active"><a href="complain_category_crud.php"><?php echo $page_nm; ?></a></li>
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

                                        <!-- Select Type Of Company -->
                                        <div class="col-md-4">
                                            <div class="mb-4">
                                                <label for="company_id" class="form-label">Select Type Of Company <span class="text-danger">*</span></label>
                                                <?php
                                                // Fetch companies
                                                $qrys = "SELECT * FROM company ORDER BY id ASC";
                                                $rows = $ai_db->aiGetQueryObj($qrys);

                                                // Check if only one company exists
                                                $singleCompany = (count($rows) === 1) ? $rows[0] : null;

                                                // Get selected company ID (if editing)
                                                $selectedCompanyID = isset($mc_row[0]->company_id) ? $mc_row[0]->company_id : '';
                                                ?>
                                                <select class="form-select" id="company_id" name="company_id" data-parsley-required="true" required
                                                    <?php if ($_REQUEST['mode'] == "view" || $singleCompany) {
                                                        echo 'disabled';
                                                    } ?>>
                                                    <option value="">Select Company</option>
                                                    <?php foreach ($rows as $mcrow) {
                                                        $selected = ($selectedCompanyID == $mcrow->id || ($singleCompany && $singleCompany->id == $mcrow->id)) ? 'selected' : '';
                                                    ?>
                                                        <option value="<?php echo $mcrow->id; ?>" <?php echo $selected; ?>>
                                                            <?php echo $mcrow->company_name; ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                                <div class="invalid-feedback">Please select the Company</div>
                                            </div>
                                        </div>

                                        <!-- Complain Category -->
                                        <div class="col-md-4">
                                            <div class="mb-4">
                                                <label for="complain_category_id" class="form-label">Complain Category <span class="text-danger">*</span></label>
                                                <?php
                                                // Fetch Complain Categories (Based on Company selection if applicable)
                                                $categoryQuery = "SELECT * FROM complain_category ORDER BY id ASC";
                                                $categoryRows = $ai_db->aiGetQueryObj($categoryQuery);

                                                $selectedCategoryID = isset($mc_row[0]->complain_category_id) ? $mc_row[0]->complain_category_id : '';
                                                ?>
                                                <select class="form-select" id="complain_category_id" name="complain_category_id" required
                                                    <?php if ($_REQUEST['mode'] == "view") {
                                                        echo 'disabled';
                                                    } ?>>
                                                    <option value="">Select Category</option>
                                                    <?php foreach ($categoryRows as $catRow) {
                                                        $selected = ($selectedCategoryID == $catRow->id) ? 'selected' : '';
                                                    ?>
                                                        <option value="<?php echo $catRow->id; ?>" <?php echo $selected; ?>>
                                                            <?php echo $catRow->complain_category_name; ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                                <div class="invalid-feedback">Please select the Complain Category</div>
                                            </div>
                                        </div>

                                        <!-- Complain Sub Category -->
                                        <div class="col-md-4">
                                            <div class="mb-4">
                                                <label for="complain_sub_category" class="form-label">Complain Sub Category <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" id="complain_sub_category" name="complain_sub_category"
                                                    value="<?php echo @$mc_row[0]->complain_sub_category_name; ?>"
                                                    placeholder="Enter Complain Sub Category" required
                                                    <?php if ($_REQUEST['mode'] == "view") {
                                                        echo 'disabled';
                                                    } ?>>
                                                <div class="invalid-feedback">Please enter the Complain Sub Category</div>
                                            </div>
                                        </div>

                                        <!-- Buttons -->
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
                                            <!-- Company Filter -->
                                            <div class="col-md-3">
                                                <label for="company_id" class="form-label fw-bold">Select Company</label>
                                                <select name="company_id" id="company_id" class="form-select">
                                                    <option value="">Select Company</option>
                                                    <?php
                                                    $selectedCompany = $_POST["company_id"] ?? '';
                                                    $companyQuery = "SELECT id, company_name FROM company";
                                                    $companyResult = $ai_db->aiGetQueryObj($companyQuery);
                                                    foreach ($companyResult as $company) {
                                                        $selected = ($selectedCompany == $company->id) ? "selected" : "";
                                                        echo "<option value='{$company->id}' {$selected}>{$company->company_name}</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>

                                            <!-- Follow-up Status Filter -->
                                            <div class="col-md-3">
                                                <label for="complain_sub_category_id" class="form-label fw-bold">Select Complain Sub-Category</label>
                                                <select name="complain_sub_category_id" id="complain_sub_category_id" class="form-select">
                                                    <option value="">Select Complain Sub-Category</option>
                                                    <?php
                                                    $selectedComplainSubCategory = $_POST["complain_sub_category_id"] ?? '';
                                                    $complainSubCategoryQuery = "SELECT id, complain_sub_category_name FROM complain_sub_category";
                                                    $complainSubCategoryResult = $ai_db->aiGetQueryObj($complainSubCategoryQuery);

                                                    foreach ($complainSubCategoryResult as $subCategory) {
                                                        $selected = ($selectedComplainSubCategory == $subCategory->id) ? "selected" : "";
                                                        echo "<option value='{$subCategory->id}' {$selected}>{$subCategory->complain_sub_category_name}</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>






                                            <!-- Filter and Reset Buttons -->
                                            <div class="col-md-auto d-flex gap-2">
                                                <button type="submit" name="filter" class="btn btn-primary">
                                                    <i class="fas fa-filter"></i> Filter
                                                </button>
                                                <a href="<?php echo SITE_URL . $pageUrl . '?filter=open'; ?>" class="btn btn-secondary" id="resetButton">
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
                                                <div class="col-sm-12 col-md-4">
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-12 table-responsive">
                                                    <table id="example"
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
                                                                <th>Complain Category Name</th>
                                                                <th>Complain Sub Category Name</th>
                                                                <th>Company Name</th>
                                                                <th>Status</th>
                                                                <th>Last Update</th>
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
                                                                        <td><?php echo ($row->complain_sub_category_name); ?></td>
                                                                        <td><?php echo $ai_core->aiGetValue("complain_category", "complain_category_name", "id", $row->complain_category_id); ?>
                                                                        <td><?php echo $ai_core->aiGetValue("company", "company_name", "id", $row->company_id); ?>
                                                                        </td>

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
                                                                        <td><?php echo formatDateTime($row->last_update); ?></td>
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

            // Input fields
            const companyInput = document.getElementById('company_id');
            const complainCategoryInput = document.getElementById('complain_category_id');
            const complainSubCategoryInput = document.getElementById('complain_sub_category');

            form.addEventListener('submit', function(e) {

                // Trim and validate values
                const companyValue = companyInput.value.trim();
                const complainCategoryValue = complainCategoryInput.value.trim();
                const complainSubCategoryValue = complainSubCategoryInput.value.trim();

                // Validate Company
                if (companyValue === '') {
                    e.preventDefault();
                    toastr.error('Please select the Company', 'Validation');
                    companyInput.focus();
                    return;
                }

                // Validate Complain Category
                if (complainCategoryValue === '') {
                    e.preventDefault();
                    toastr.error('Please select the Complain Category', 'Validation');
                    complainCategoryInput.focus();
                    return;
                }

                // Validate Complain Sub Category
                if (complainSubCategoryValue === '') {
                    e.preventDefault();
                    toastr.error('Please enter the Complain Sub Category', 'Validation');
                    complainSubCategoryInput.focus();
                    return;
                }

            });

        });
    </script>


    <script type="text/javascript">
        $(document).ready(function() {

            // Initially disable state and city if no selection
            if ($('#country_id').val() == '') {
                $('#state_id').prop('disabled', true);

            }

            // On change of country dropdown
            $('#country_id').change(function() {
                var country_id = $(this).val();
                var company_id = $('#company_id').val(); // Assuming company dropdown is already selected

                // Reset state and city dropdowns
                $('#state_id').html('<option value="">Select State</option>').prop('disabled', true);
                $('#city_id').html('<option value="">Select City</option>').prop('disabled', true);

                if (country_id != '') {
                    $.ajax({
                        url: 'fetch_state.php', // New file for state fetching
                        type: 'POST',
                        data: {
                            country_id: country_id,
                            company_id: company_id
                        },
                        success: function(response) {
                            $('#state_id').html(response);
                            $('#state_id').prop('disabled', false); // Enable state dropdown after loading
                        }
                    });
                }
            });



        });
    </script>


</body>

</html>