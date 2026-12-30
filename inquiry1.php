<?php
include('root/config.php');
$page_nmadd = " Add Inquiry";
$page_nmupdate = " Edit Inquiry";
$page_nmview = " View Inquiry";

$page_nm = "Inquiry";
$pageUrl = "inquiry.php";

if ($_GET['mode'] != '') {
    $id = (int) $_REQUEST['id'];

    if (isset($_POST['btn_submit'])) {
        $company_id = $_POST['company_id'];
        $department_name = trim($_POST['department_name']);
        $status = "Active";

        // DUPLICATE CHECK CONDITION
        $duplicateCheckQuery = "SELECT * FROM department WHERE department_name = '$department_name' AND company_id = '$company_id'";

        // Exclude current record in edit mode
        if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {
            $duplicateCheckQuery .= " AND id != '$id'";
        }

        $duplicateResult = $ai_db->aiGetQueryObj($duplicateCheckQuery);

        if (count($duplicateResult) > 0) {
            // Duplicate found - Show toastr error (handled later in JS)
            $duplicateError = "Department Name already exists!";
        } else {

            // ADD RECORD
            if ($_POST['id'] == '' && $_POST['mode'] == 'add') {

                $query = "INSERT INTO department SET 
                    department_name = '$department_name',
                    company_id = '$company_id',
                    status = '$status'";

                $ai_db->aiQuery($query);

                $ai_core->aiGoPage($pageUrl . "?msg=1");
            }


            if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {
                $editqry = "UPDATE department SET 
                        company_id='" . $company_id . "',	   
                        department_name ='" . $department_name . "',
                        status ='" . $status . "' WHERE id=" . $id;

                $ai_db->aiQuery($editqry);

                $ai_core->aiGoPage($pageUrl . "?msg=2");
            }
        }
    }

    if ($_GET['id'] != '' && $_GET['mode'] == 'Active') {
        $editqry2 = "UPDATE department SET 
        status='Active'
        WHERE id=" . $id;

        $ai_db->aiQuery($editqry2);
        $ai_core->aiGoPage($pageUrl . "?msg=2");
    }
    if ($_GET['id'] != '' && $_GET['mode'] == 'Deactive') {
        $editqry2 = "UPDATE department SET 
        status='Deactive'
        WHERE id=" . $id;

        $ai_db->aiQuery($editqry2);
        $ai_core->aiGoPage($pageUrl . "?msg=2");
    }


    if ($_GET['mode'] == 'delete' && $id != '') {
        $qry_del_su = "Delete from department WHERE id=" . $id;
        $ai_db->aiQuery($qry_del_su);

        $ai_core->aiGoPage($pageUrl . "?msg=3");
    }


    if ($id != '') {
        $qry = "SELECT * FROM department WHERE id=" . $id;
        $row_edit = $ai_db->aiGetQueryObj($qry);
    }
} else {

    $qry = "SELECT * FROM department ORDER BY id ASC";
    $result = $ai_db->aiGetQueryObj($qry);
}

if ($id != '' && empty($duplicateError)) {
    // Only load from DB when there’s NO error in submission
    $qry1 = "SELECT * FROM department WHERE id = $id";
    $mc_row = $ai_db->aiGetQueryObj($qry1);
}

// If there's an error (duplicate), repopulate with POST values
if (!empty($duplicateError)) {
    $mc_row[0] = (object)[
        'department_name' => $department_name,
        'company_id' => $company_id
    ];
}

if ($_SESSION['login_type'] == "ADMIN") {
    $add_status = "1";
    $edit_status = "1";
    $delete_status = "1";
} else {
    $ManageStudentqry2 = "SELECT * FROM tbl_role_permissions WHERE role_id='" . $_SESSION['role_id'] . "' AND module_key='industry_type'";
    $menuresultreu2 = $ai_db->aiGetQueryObj($ManageStudentqry2);
    if ($menuresultreu2) {

        $add_status = $menuresultreu2[0]->can_create;
        $edit_status = $menuresultreu2[0]->can_update;
        $delete_status = $menuresultreu2[0]->can_delete;
    } else {
        $add_status = "0";
        $edit_status = "0";
        $delete_status = "0";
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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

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
                                <div class="card-body form-steps">
                                    <form id="validationForm" class="validation-wizard row g-3 needs-validation" novalidate method="POST" enctype="multipart/form-data">
                                        <input type="hidden" name="mode" id="mode" value="<?php echo $_REQUEST['mode']; ?>" />
                                        <input type="hidden" name="id" id="id" value="<?php echo $_REQUEST['id']; ?>" />

                                        <div class="step-arrow-nav mb-4">
                                            <ul class="nav nav-pills custom-nav nav-justified" role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link active" id="steparrow-inquiry-info-tab"
                                                        data-bs-toggle="pill" data-bs-target="#steparrow-inquiry-info"
                                                        type="button" role="tab" aria-controls="steparrow-inquiry-info"
                                                        aria-selected="true">Inquiry Details</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link" id="steparrow-product-info-tab"
                                                        data-bs-toggle="pill" data-bs-target="#steparrow-product-info"
                                                        type="button" role="tab" aria-controls="steparrow-product-info"
                                                        aria-selected="false">Product Details</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link" id="steparrow-extra-info-tab"
                                                        data-bs-toggle="pill" data-bs-target="#steparrow-extra-info"
                                                        type="button" role="tab" aria-controls="steparrow-extra-info"
                                                        aria-selected="false">Extra Details</button>
                                                </li>
                                            </ul>
                                        </div>

                                        <div class="tab-content">
                                            <div class="tab-pane fade show active" id="steparrow-inquiry-info" role="tabpanel" aria-labelledby="steparrow-inquiry-info-tab">
                                                <div class="card-body">
                                                    <div class="row g-3 needs-validation">
                                                        <div class="col-md-3">
                                                            <label class="form-label" for="customer_type_id">Customer Type <span style="color: red;">*</span></label>
                                                            <?php
                                                                $qryCustomerType = "SELECT * FROM customer_type_mst where is_deleted = 'No' ORDER BY id DESC";
                                                                $rowCustomerType = $ai_db->aiGetQueryObj($qryCustomerType);
                                                            ?>
                                                            <select class="form-select" id="customer_type_id" name="customer_type_id" required <?= $isDisabled; ?>>
                                                                <option value="">Select customer type</option>
                                                                <?php foreach ($rowCustomerType as $customer_type) {
                                                                    $selected = ($customer_type->id == $row_edit->customer_type_id) ? 'selected' : '';
                                                                ?>
                                                                    <option value="<?= $customer_type->id; ?>" <?= $selected; ?>><?= $customer_type->name; ?></option>
                                                                <?php } ?>
                                                            </select>
                                                            <div class="invalid-feedback">Please select a customer type</div>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <label class="form-label">Company <span style="color: red;">*</span></label>
                                                            <?php
                                                                $qryCompany = "SELECT * FROM company ORDER BY id ASC";
                                                                $rowCompany = $ai_db->aiGetQueryObj($qryCompany);
                                                                $singleCompany = (count($rowCompany) === 1) ? $rowCompany[0] : null;
                                                                $selectedCompanyID = isset($row_edit->company_id) ? $row_edit->company_id : '';
                                                                $isDisabled = ($_REQUEST['mode'] == "view" || $singleCompany) ? 'disabled' : '';
                                                            ?>
                                                            <select class="form-select" id="company_id" name="company_id" required <?= $isDisabled; ?>>
                                                                <option value="">Select Company</option>
                                                                <?php foreach ($rowCompany as $company) {
                                                                    $selected = ($selectedCompanyID == $company->id || ($singleCompany && $singleCompany->id == $company->id)) ? 'selected' : '';
                                                                ?>
                                                                    <option value="<?= $company->id; ?>" <?= $selected; ?>><?= $company->company_name; ?></option>
                                                                <?php } ?>
                                                            </select>
                                                            <div class="invalid-feedback">Please select a company</div>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <label for="customer_name" class="form-label">Select Customer <span style="color: red;">*</span></label>
                                                            <input required type="text" class="form-control" id="customer_name" name="customer_name" placeholder="Enter customer name"
                                                                value="<?= isset($row_edit->customer_name) ? $row_edit->customer_name : ''; ?>" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                            <div class="invalid-feedback">Please enter customer name</div>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <label for="person_name" class="form-label">Contact Person Name </label>
                                                            <input type="text" class="form-control" id="person_name" name="person_name" placeholder="Enter person name"
                                                                value="<?= isset($row_edit->person_name) ? $row_edit->person_name : ''; ?>" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                        </div>
                                                        
                                                        <div class="col-md-3">
                                                            <label for="mobile" class="form-label">Mobile <span style="color: red;">*</span></label>
                                                            <input required type="number" maxlength="10" class="form-control" id="mobile" name="mobile" placeholder="Enter Mobile Number"
                                                                value="<?= isset($row_edit->mobile) ? $row_edit->mobile : ''; ?>" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <label for="whatsapp_no" class="form-label">Whatsapp No.</label>
                                                            <input type="text" class="form-control" id="whatsapp_no" name="whatsapp_no" placeholder="Enter whatsapp no"
                                                                value="<?= isset($row_edit->whatsapp_no) ? $row_edit->whatsapp_no : ''; ?>" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <label for="source_of_inquiry_id" class="form-label">Source of Inquiry</label>
                                                            <?php
                                                                $qrySource = "SELECT * FROM lead_source where is_deleted = 'No' ORDER BY id DESC";
                                                                $rowSource = $ai_db->aiGetQueryObj($qrySource);
                                                            ?>
                                                            <select class="form-select" id="source_of_inquiry_id" name="source_of_inquiry_id" required>
                                                                <option value="">Select source of inquiry</option>
                                                                <?php foreach ($rowSource as $source) {
                                                                    $selected = ($source->id == $row_edit->source_of_inquiry_id) ? 'selected' : '';
                                                                ?>
                                                                    <option value="<?= $source->id; ?>" <?= $selected; ?>><?= $source->name; ?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <label for="first_followup_status_id" class="form-label">First Follow-up Status <span style="color: red;">*</span></label>
                                                            <?php
                                                                $qryFollowupStatus = "SELECT * FROM followup_status where is_deleted = 'No' and status = 'Active' ORDER BY id DESC";
                                                                $rowFollowupStatus = $ai_db->aiGetQueryObj($qryFollowupStatus);
                                                            ?>
                                                            <select class="form-select" id="first_followup_status_id" name="first_followup_status_id" required>
                                                                <option value="">Select followup status</option>
                                                                <?php foreach ($rowFollowupStatus as $status) {
                                                                    $selected = ($status->id == $row_edit->first_followup_status_id) ? 'selected' : '';
                                                                ?>
                                                                    <option value="<?= $status->id; ?>" <?= $selected; ?>><?= $status->followup_status_name; ?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <label for="first_followup_date" class="form-label">First Follow-up Date</label>
                                                            <input type="date" class="form-control" id="first_followup_date" name="first_followup_date" placeholder="Enter first followup date" value="<?=date('Y-m-d')?>"
                                                                value="<?= isset($row_edit->first_followup_date) ? $row_edit->first_followup_date : ''; ?>" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <label for="first_followup_details" class="form-label">First Followup Details</label>
                                                            <textarea class="form-control" id="first_followup_details" name="first_followup_details" placeholder="First Followup Details" rows="2" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>><?= isset($row_edit->first_followup_details) ? $row_edit->first_followup_details : ''; ?></textarea>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <label for="requirement_details" class="form-label">Requirement details</label>
                                                            <textarea class="form-control" id="requirement_details" name="requirement_details" placeholder="Requirement Details" rows="2" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>><?= isset($row_edit->requirement_details) ? $row_edit->requirement_details : ''; ?></textarea>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <label for="image" class="form-label">Select Image</label>
                                                            <input type="file" class="form-control" id="image" name="image" placeholder="Select image" accept="image/*" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-start gap-3 mt-4">
                                                    <button type="button" onclick="gotoproducttab()"
                                                        class="btn btn-success btn-label right ms-auto"
                                                        data-nexttab="steparrow-product-info-tab"><i class="ri-arrow-right-line label-icon align-middle fs-lg ms-2"></i>Go to Product Details
                                                    </button>
                                                </div>
                                            </div>

                                            <div class="tab-pane fade" id="steparrow-product-info-tab" role="tabpanel" aria-labelledby="steparrow-product-info-tab">
                                                sjdfhsdkj
                                                <!-- <div class="card-body">
                                                    <div class="row g-3 needs-validation">
                                                        <div class="col-md-3">
                                                            <label class="form-label" for="customer_type_id">Customer Type <span style="color: red;">*</span></label>
                                                            <?php
                                                                $qryCustomerType = "SELECT * FROM customer_type_mst where is_deleted = 'No' ORDER BY id DESC";
                                                                $rowCustomerType = $ai_db->aiGetQueryObj($qryCustomerType);
                                                            ?>
                                                            <select class="form-select" id="customer_type_id" name="customer_type_id" required <?= $isDisabled; ?>>
                                                                <option value="">Select customer type</option>
                                                                <?php foreach ($rowCustomerType as $customer_type) {
                                                                    $selected = ($customer_type->id == $row_edit->customer_type_id) ? 'selected' : '';
                                                                ?>
                                                                    <option value="<?= $customer_type->id; ?>" <?= $selected; ?>><?= $customer_type->name; ?></option>
                                                                <?php } ?>
                                                            </select>
                                                            <div class="invalid-feedback">Please select a customer type</div>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <label class="form-label">Company <span style="color: red;">*</span></label>
                                                            <?php
                                                                $qryCompany = "SELECT * FROM company ORDER BY id ASC";
                                                                $rowCompany = $ai_db->aiGetQueryObj($qryCompany);
                                                                $singleCompany = (count($rowCompany) === 1) ? $rowCompany[0] : null;
                                                                $selectedCompanyID = isset($row_edit->company_id) ? $row_edit->company_id : '';
                                                                $isDisabled = ($_REQUEST['mode'] == "view" || $singleCompany) ? 'disabled' : '';
                                                            ?>
                                                            <select class="form-select" id="company_id" name="company_id" required <?= $isDisabled; ?>>
                                                                <option value="">Select Company</option>
                                                                <?php foreach ($rowCompany as $company) {
                                                                    $selected = ($selectedCompanyID == $company->id || ($singleCompany && $singleCompany->id == $company->id)) ? 'selected' : '';
                                                                ?>
                                                                    <option value="<?= $company->id; ?>" <?= $selected; ?>><?= $company->company_name; ?></option>
                                                                <?php } ?>
                                                            </select>
                                                            <div class="invalid-feedback">Please select a company</div>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <label for="customer_name" class="form-label">Select Customer <span style="color: red;">*</span></label>
                                                            <input required type="text" class="form-control" id="customer_name" name="customer_name" placeholder="Enter customer name"
                                                                value="<?= isset($row_edit->customer_name) ? $row_edit->customer_name : ''; ?>" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                            <div class="invalid-feedback">Please enter customer name</div>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <label for="person_name" class="form-label">Contact Person Name </label>
                                                            <input type="text" class="form-control" id="person_name" name="person_name" placeholder="Enter person name"
                                                                value="<?= isset($row_edit->person_name) ? $row_edit->person_name : ''; ?>" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                        </div>
                                                        
                                                        <div class="col-md-3">
                                                            <label for="mobile" class="form-label">Mobile <span style="color: red;">*</span></label>
                                                            <input required type="number" maxlength="10" class="form-control" id="mobile" name="mobile" placeholder="Enter Mobile Number"
                                                                value="<?= isset($row_edit->mobile) ? $row_edit->mobile : ''; ?>" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <label for="whatsapp_no" class="form-label">Whatsapp No.</label>
                                                            <input type="text" class="form-control" id="whatsapp_no" name="whatsapp_no" placeholder="Enter whatsapp no"
                                                                value="<?= isset($row_edit->whatsapp_no) ? $row_edit->whatsapp_no : ''; ?>" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <label for="source_of_inquiry_id" class="form-label">Source of Inquiry</label>
                                                            <?php
                                                                $qrySource = "SELECT * FROM lead_source where is_deleted = 'No' ORDER BY id DESC";
                                                                $rowSource = $ai_db->aiGetQueryObj($qrySource);
                                                            ?>
                                                            <select class="form-select" id="source_of_inquiry_id" name="source_of_inquiry_id" required>
                                                                <option value="">Select source of inquiry</option>
                                                                <?php foreach ($rowSource as $source) {
                                                                    $selected = ($source->id == $row_edit->source_of_inquiry_id) ? 'selected' : '';
                                                                ?>
                                                                    <option value="<?= $source->id; ?>" <?= $selected; ?>><?= $source->name; ?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <label for="first_followup_status_id" class="form-label">First Follow-up Status <span style="color: red;">*</span></label>
                                                            <?php
                                                                $qryFollowupStatus = "SELECT * FROM followup_status where is_deleted = 'No' and status = 'Active' ORDER BY id DESC";
                                                                $rowFollowupStatus = $ai_db->aiGetQueryObj($qryFollowupStatus);
                                                            ?>
                                                            <select class="form-select" id="first_followup_status_id" name="first_followup_status_id" required>
                                                                <option value="">Select followup status</option>
                                                                <?php foreach ($rowFollowupStatus as $status) {
                                                                    $selected = ($status->id == $row_edit->first_followup_status_id) ? 'selected' : '';
                                                                ?>
                                                                    <option value="<?= $status->id; ?>" <?= $selected; ?>><?= $status->followup_status_name; ?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <label for="first_followup_date" class="form-label">First Follow-up Date</label>
                                                            <input type="date" class="form-control" id="first_followup_date" name="first_followup_date" placeholder="Enter first followup date" value="<?=date('Y-m-d')?>"
                                                                value="<?= isset($row_edit->first_followup_date) ? $row_edit->first_followup_date : ''; ?>" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <label for="first_followup_details" class="form-label">First Followup Details</label>
                                                            <textarea class="form-control" id="first_followup_details" name="first_followup_details" placeholder="First Followup Details" rows="2" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>><?= isset($row_edit->first_followup_details) ? $row_edit->first_followup_details : ''; ?></textarea>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <label for="requirement_details" class="form-label">Requirement details</label>
                                                            <textarea class="form-control" id="requirement_details" name="requirement_details" placeholder="Requirement Details" rows="2" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>><?= isset($row_edit->requirement_details) ? $row_edit->requirement_details : ''; ?></textarea>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <label for="image" class="form-label">Select Image</label>
                                                            <input type="file" class="form-control" id="image" name="image" placeholder="Select image" accept="image/*" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-start gap-3 mt-4">
                                                    <button type="button" id="gotoproducttab"
                                                        class="btn btn-success btn-label right ms-auto"
                                                        data-nexttab="steparrow-product-info-tab"><i class="ri-arrow-right-line label-icon align-middle fs-lg ms-2"></i>Go to Product Details
                                                    </button>
                                                </div> -->
                                            </div>
                                            
                                            <div class="tab-pane fade" id="steparrow-Quot-item-info" role="tabpanel"
                                                aria-labelledby="steparrow-Quot-item-info">
                                            </div>

                                            <div class="tab-pane fade" id="steparrow-extra-info" role="tabpanel"
                                                aria-labelledby="steparrow-extra-info">
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php } else { ?>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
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
                                                                <th scope="col" style="width: 17.4px;" class="sorting sorting_asc" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-sort="ascending" aria-label="
                                                                 : activate to sort column descending">
                                                                    <div class="form-check">
                                                                        <input class="form-check-input fs-base" type="checkbox" id="select_all" value="">
                                                                    </div>
                                                                </th>
                                                                <th>Sr No.</th>
                                                                <th>Company Name</th>
                                                                <th>Department Name</th>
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
                                                                        <td><?php echo $ai_core->aiGetValue("company", "company_name", "id", $row->company_id); ?>
                                                                        </td>
                                                                        <td><?php echo ($row->department_name); ?></td>
                                                                        <td>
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
                                                                                    <li><a href="<?php echo $pageurl . '?mode=view&id=' . $row->id; ?>"
                                                                                            class="dropdown-item text-warning"><i
                                                                                                class="ri-eye-fill align-bottom me-2 text-warning"></i>
                                                                                            View</a></li>
                                                                                    <li><a href="<?php echo $pageurl . '?mode=edit&id=' . $row->id; ?>"
                                                                                            class=" dropdown-item text-info edit-item-btn"><i
                                                                                                class="ri-pencil-fill align-bottom me-2 text-info"></i>
                                                                                            Edit</a></li>
                                                                                    <li><a href="#"
                                                                                            data-url="<?php echo $pageurl . '?mode=delete&id=' . $row->id; ?>"
                                                                                            id="sa-warning"
                                                                                            class="dropdown-item text-danger remove-item-btn">
                                                                                            <i class="ri-delete-bin-fill align-bottom me-2 text-danger"></i> Delete
                                                                                        </a></li>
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
    <script src="assets/js/pages/form-wizard.init.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/jquery.validation/1.19.5/jquery.validate.min.js"></script>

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
            const form = document.getElementById('validationForm'); // Replace with your form's ID
            const departmentInput = document.getElementById('department_name');

            form.addEventListener('submit', function(e) {
                if (departmentInput.value.trim() === '') {
                    e.preventDefault(); // Stop form submission
                    toastr.error('Please enter the Department Name', 'Validation');
                    departmentInput.focus();
                }
            });
        });
    </script>

    <script>
        function gotoproducttab() {
            // e.preventDefault();
            var currentStepValid = true;

            var customer_type_id = $('#customer_type_id').val().trim();
            var company_id = $('#company_id').val().trim();
            var customer_name = $('#customer_name').val().trim();
            var mobile = $('#mobile').val().trim();
            var first_followup_status_id = $('#first_followup_status_id').val().trim();

            if (customer_type_id == '') {
                currentStepValid = false;
                toastr.error("Please select customer type!");
            }

            if (company_id == '') {
                currentStepValid = false;
                toastr.error("Please select company name!");
            }

            if (customer_name == '') {
                currentStepValid = false;
                toastr.error("Please fill customer name!");
            }

            if (mobile == '') {
                currentStepValid = false;
                toastr.error("Please fill mobile number!");
            }

            if (first_followup_status_id == '') {
                currentStepValid = false;
                toastr.error("Please select first followup status!");
            }

            if (currentStepValid) {
                var nextTab = $('#gotoproducttab').data("nexttab");
                
                // Remove 'active' and 'show' classes from all tab panes
                $('.tab-pane').removeClass('active show');
                
                // Add 'active' and 'show' classes to the targeted tab pane
                $("#" + nextTab).addClass('active show');

                // Activate the tab link
                $('a[href="#' + nextTab + '"]').tab('show');
            }
        }

    </script>
</body>
</html>