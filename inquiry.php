<?php
include('root/config.php');
$pageUrl = "inquiry.php";
$imageUrl = "image/inquiry/";

// error_reporting(E_ALL);
$type = isset($_GET['type']) ? $_GET['type'] : 'Inquiry';


$page_nmadd = " Add " . $type;
$page_nmupdate = " Edit " . $type;
$page_nmview = " View " . $type;
$page_nm = $type;

$session_check = $_SESSION['aid'];

$main_menu_id = MAIN_MENU_MARKETING;



if ($_GET['mode'] == 'convert_to_lead') {
    $id = isset($_REQUEST['id']) ? (int) $_REQUEST['id'] : 0;

    if (!$ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, INQUIRY_SUB_MENU, 'update_flag')) {
        $ai_core->aiGoPage("404.php");
    }

    $query = "update inquiry set type = 'Lead' where id = '$id'";
    $convert_to_lead_in = $ai_db->aiQuery($query);

    $query = "update inquiry_products set type = 'Lead' where inquiry_id = '$id'";
    $convert_to_lead_product = $ai_db->aiQuery($query);

    if ($convert_to_lead_in && $convert_to_lead_product) {
        $_SESSION['toastr_success'] = "Inquiry converted to lead successfully";
    }

    $ai_core->aiGoPage("inquiry.php?type=Lead");
}


if ($type == 'Inquiry') {
    $sub_menu_id = INQUIRY_SUB_MENU;
}

if ($type == 'Lead') {
    $sub_menu_id = LEAD_SUB_MENU;
}

if (!$ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag')) {
    $ai_core->aiGoPage("404.php");
}

if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag') == false && $_REQUEST['mode'] == 'add') {
    $ai_core->aiGoPage("404.php");
}

if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag') == false && $_REQUEST['mode'] == 'edit') {
    $ai_core->aiGoPage("404.php");
}

if ($_GET['mode'] === 'delete' && !empty($_GET['id']) && $ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag') == 1) {
    $id = (int) $_GET['id'];
    $qry_del = "UPDATE inquiry SET is_deleted = 'Yes' WHERE id = $id";
    $ai_db->aiQuery($qry_del);
    $ai_core->aiGoPage($pageUrl . "?msg=3");
} else if ($_GET['mode'] === 'delete' && $ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag') == 0) {
    $ai_core->aiGoPage("404.php");
}

if ($_GET['mode'] != '') {
    $id = isset($_REQUEST['id']) ? (int) $_REQUEST['id'] : '';
    if ($id != '') {
        $qry = "SELECT * FROM inquiry WHERE id=" . $id;
        $row_edit = $ai_db->aiGetQueryObj($qry)[0];

        $qryProduct = "SELECT p.product_name, pc.category_name, ip.* FROM inquiry_products ip LEFT JOIN product p ON p.id = ip.product_id LEFT JOIN inquiry i ON i.id = ip.inquiry_id left join product_category pc ON pc.id = p.category_id WHERE i.id = " . $id;
        $rowProducts = $ai_db->aiGetQueryObj($qryProduct);
    }
} else {
    $isFilterApplied = !empty($_REQUEST['filter'])
        || !empty($_POST['followup_status_id'])
        || !empty($_POST['lead_source_id'])
        || !empty($_POST['team_person_id'])
        || !empty($_POST['inquiry_assigned_to'])
        || !empty($_POST['country_id'])
        || !empty($_POST['state_id'])
        || !empty($_POST['city_id'])
        || !empty($_POST['selected_date'])
        || !empty($_POST['filter_customer_name'])
        || !empty($_POST['filter_person_name'])
        || !empty($_POST['filter_mobile_no'])
        || !empty($_POST['filter_email']);
}
?>

<!doctype html>
<html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-image="img-1" data-sidebar-size="lg"
    data-preloader="disable" data-theme="default" data-topbar="light" data-bs-theme="light" data-theme-color="0">

<head>
    <meta charset="utf-8">
    <title>Ocean | <?php echo $page_nm; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content=" " name="description">
    <meta content="" name="author">
    <link rel="shortcut icon" href="image/ring.png">

    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link id="fontsLink"
        href="https://fonts.googleapis.com/css2?family=Carlito:ital,wght@0,400;0,700;1,400;1,700&amp;display=swap"
        rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script> -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- Daterangepicker CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css">

    <?php include("include/css.php"); ?>

    <style>
        .input-group {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .select2-container {
            flex: 1;
        }

        .select2-selection {
            border-radius: 4px;
        }

        #addRowBtn {
            height: 38px;
        }

        .select2-container .select2-selection--single {
            height: 38px;
            padding: 5px;
            border: 1px solid #ced4da;
            border-radius: 4px;
        }

        .select2-selection__rendered {
            line-height: 28px;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 38px;
            right: 5px;
        }

        #mobileSuggestion {
            max-height: 150px;
            overflow-y: auto;
            width: 96.5%;
        }

        .suggestion-item.highlight {
            background-color: #5897fb;
        }
    </style>
</head>

<body>
    <div id="layout-wrapper">
        <div class="app-menu navbar-menu">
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
                        <i class="bx bx-chevrons-right"></i>
                        <i class="bx bx-chevrons-left"></i>
                    </button>
                </div>
            </div>

            <?php include("include/sidebar.php"); ?>
        </div>
    </div>

    <div class="vertical-overlay"></div>

    <div class="topbar-wrapper shadow">
        <div class="topbar-wrapper shadow">
            <header id="page-topbar">
                <div class="layout-width">
                    <div class="navbar-header">
                        <div class="d-flex">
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
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                                    <li class="breadcrumb-item">
                                        <a class="" href="#MST" data-bs-toggle="collapse" role="button"
                                            aria-expanded="false" aria-controls="MST">
                                            <span>Marketing</span>
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item active"><a href="inquiry.php"><?php echo $page_nm; ?></a></li>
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
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-body form-steps">
                                    <form id="validationForm" class="validation-wizard row g-3 needs-validation" novalidate method="POST" enctype="multipart/form-data">
                                        <input type="hidden" name="mode" id="mode" value="<?php echo $_REQUEST['mode']; ?>" />
                                        <input type="hidden" name="id" id="id" value="<?php echo $_REQUEST['id']; ?>" />
                                        <input type="hidden" name="type" id="type" value="<?php echo $type; ?>" />

                                        <div class="step-arrow-nav mb-4">
                                            <ul class="nav nav-pills custom-nav nav-justified" role="tablist">
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link active" id="steparrow-inquiry-info-tab"
                                                        data-bs-toggle="pill" data-bs-target="#steparrow-inquiry-info"
                                                        type="button" role="tab" aria-controls="steparrow-inquiry-info"
                                                        aria-selected="true"><?php echo $type; ?> Details</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link" id="steparrow-contact-info-tab"
                                                        data-bs-toggle="pill" data-bs-target="#steparrow-contact-info"
                                                        type="button" role="tab" aria-controls="steparrow-contact-info"
                                                        aria-selected="false">Contact Details</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link" id="steparrow-product-info-tab"
                                                        data-bs-toggle="pill" data-bs-target="#steparrow-product-info"
                                                        type="button" role="tab" aria-controls="steparrow-product-info"
                                                        aria-selected="false">Product Details</button>
                                                </li>
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link" id="steparrow-remark-info-tab"
                                                        data-bs-toggle="pill" data-bs-target="#steparrow-remark-info"
                                                        type="button" role="tab" aria-controls="steparrow-remark-info"
                                                        aria-selected="false">Remarks</button>
                                                </li>
                                            </ul>
                                        </div>

                                        <div class="tab-content">
                                            <div class="tab-pane fade show active" id="steparrow-inquiry-info" role="tabpanel" aria-labelledby="steparrow-inquiry-info-tab">
                                                <div class="card-body">
                                                    <div class="row g-3 needs-validation">
                                                        <?php
                                                        // Check if company_id is available in session
                                                        $session_company_id = isset($_SESSION['company_id']) && !empty($_SESSION['company_id']) ? $_SESSION['company_id'] : null;
                                                        $selectedCompanyID = isset($row_edit->company_id) ? $row_edit->company_id : ($session_company_id ? $session_company_id : '');
                                                        
                                                        if ($session_company_id) {
                                                            // Hide company dropdown and use hidden field
                                                        ?>
                                                            <input type="hidden" id="company_id" name="company_id" value="<?= $session_company_id; ?>">
                                                        <?php
                                                        } else {
                                                            // Show company dropdown
                                                        ?>
                                                        <div class="col-md-3">
                                                            <label class="form-label">Company <span style="color: red;">*</span></label>
                                                            <?php
                                                            $qryCompany = "SELECT * FROM company ORDER BY id ASC";
                                                            $rowCompany = $ai_db->aiGetQueryObj($qryCompany);
                                                            $singleCompany = (count($rowCompany) === 1) ? $rowCompany[0] : null;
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
                                                        <?php
                                                        }
                                                        ?>

                                                        <div class="col-md-3">
                                                            <label for="customer_type_id" class="form-label">Customer Type <span style="color: red;">*</span></label>
                                                            <?php
                                                            $qryCustomerType = "SELECT * FROM customer_type WHERE is_deleted = 'No' AND status = 'Active' ORDER BY id DESC";
                                                            $rowCustomerType = $ai_db->aiGetQueryObj($qryCustomerType);
                                                            ?>
                                                            <select <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?> class="form-select select2" id="customer_type_id" name="customer_type_id" required>
                                                                <?php if ($_REQUEST['mode'] == "add") { ?>
                                                                    <option value="">Select customer type</option>
                                                                <?php } ?>
                                                                <?php foreach ($rowCustomerType as $customer_type) {
                                                                    $selected = ($customer_type->id == $row_edit->customer_type_id) ? 'selected' : '';
                                                                ?>
                                                                    <option value="<?= $customer_type->id; ?>" <?= $selected; ?>><?= $customer_type->customer_type; ?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>


                                                        <div class="col-md-3">
                                                            <label for="customer_id" class="form-label">Customer Name<span style="color: red;">*</span></label>
                                                            <input required type="text" class="form-control" id="customer_id" name="customer_id" placeholder="Enter customer name"
                                                                value="<?= isset($row_edit->customer_name) ? $row_edit->customer_name : ''; ?>" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                            <div class="invalid-feedback">Please enter customer name</div>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <label for="person_name" class="form-label">Contact Person Name </label>
                                                            <input type="text" class="form-control" id="person_name" name="person_name" placeholder="Enter person name"
                                                                value="<?= isset($row_edit->person_name) ? $row_edit->person_name : ''; ?>" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                        </div>

                                                        <?php
                                                        // Fetch the min and max mobile number length from the company table
                                                        $qry = "SELECT mobile_no_min_length, mobile_no_max_length FROM company WHERE id = 1"; // Change company ID logic if needed
                                                        $companyDetails = $ai_db->aiGetQueryObj($qry);

                                                        // Fetch min and max values with default fallback
                                                        $minMobileLength = isset($companyDetails[0]->mobile_no_min_length) ? $companyDetails[0]->mobile_no_min_length : 10;
                                                        $maxMobileLength = isset($companyDetails[0]->mobile_no_max_length) ? $companyDetails[0]->mobile_no_max_length : 10;
                                                        ?>

                                                        <div class="col-md-3">
                                                            <div class="mb-2">
                                                                <label for="mobile" class="form-label">Mobile <span class="text-danger">*</span></label>
                                                                <input type="tel"
                                                                    class="form-control"
                                                                    id="mobile"
                                                                    name="mobile"
                                                                    placeholder="Enter Mobile Number"
                                                                    value="<?= isset($row_edit->mobile) ? htmlspecialchars($row_edit->mobile, ENT_QUOTES, 'UTF-8') : ''; ?>"
                                                                    pattern="^\d{<?= $minMobileLength; ?>,<?= $maxMobileLength; ?>}$"
                                                                    minlength="<?= $minMobileLength; ?>"
                                                                    maxlength="<?= $maxMobileLength; ?>"
                                                                    autocomplete="off"
                                                                    autocomplete="new-password"
                                                                    <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>
                                                                    required>
                                                                <div id="mobileSuggestion" class="list-group position-absolute" style="z-index: 1000;"></div>
                                                                <div class="invalid-feedback">Please enter a valid mobile number with <?= $minMobileLength; ?> to <?= $maxMobileLength; ?> digits.</div>
                                                            </div>
                                                        </div>


                                                        <div class="col-md-3">
                                                            <label for="whatsapp_no" class="form-label">Whatsapp No.</label>
                                                            <input type="text" class="form-control" id="whatsapp_no" name="whatsapp_no" placeholder="Enter whatsapp no"
                                                                pattern="^\d{<?= $minMobileLength; ?>,<?= $maxMobileLength; ?>}$"
                                                                minlength="<?= $minMobileLength; ?>"
                                                                maxlength="<?= $maxMobileLength; ?>"
                                                                value="<?= isset($row_edit->whatsapp_no) ? $row_edit->whatsapp_no : ''; ?>" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                            <div class="invalid-feedback">Please enter a valid Whatsapp number with <?= $minMobileLength; ?> to <?= $maxMobileLength; ?> digits.</div>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <label for="source_of_inquiry_id" class="form-label">Source of Inquiry</label>
                                                            <?php

                                                            ?>
                                                            <select class="form-select select2" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?> id="source_of_inquiry_id" name="source_of_inquiry_id" required>
                                                                <option value="">Select source of inquiry</option>
                                                            </select>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <label for="first_followup_status_id" class="form-label">First Follow-up Status <span style="color: red;">*</span></label>
                                                            <?php
                                                            $qryFollowupStatus = "SELECT * FROM followup_status where is_deleted = 'No' and status = 'Active'";
                                                            $rowFollowupStatus = $ai_db->aiGetQueryObj($qryFollowupStatus);
                                                            ?>
                                                            <select <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?> class="form-select select2" id="first_followup_status_id" name="first_followup_status_id" required>
                                                                <?php foreach ($rowFollowupStatus as $status) {
                                                                    $selected = ($status->id == $row_edit->first_followup_status_id) ? 'selected' : '';
                                                                ?>
                                                                    <option value="<?= $status->id; ?>" <?= $selected; ?>><?= $status->followup_status_name; ?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>

                                                        <?php if ($_REQUEST['mode'] == "add") { ?>
                                                            <div class="col-md-3">
                                                                <label for="first_followup_date" class="form-label">First Follow-up Date</label>
                                                                <input type="date" class="form-control" id="first_followup_date" name="first_followup_date" placeholder="Enter first followup date" value="<?= date('Y-m-d') ?>"
                                                                    value="<?= isset($row_edit->first_followup_date) ? $row_edit->first_followup_date : ''; ?>" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                            </div>

                                                            <div class="col-md-3">
                                                                <label for="first_followup_details" class="form-label">First Followup Details</label>
                                                                <textarea class="form-control" id="first_followup_details" name="first_followup_details" placeholder="First Followup Details" rows="2" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>><?= isset($row_edit->first_followup_details) ? $row_edit->first_followup_details : ''; ?></textarea>
                                                            </div>
                                                        <?php } ?>

                                                        <div class="col-md-3">
                                                            <label for="requirement_details" class="form-label">Requirement details</label>
                                                            <textarea class="form-control" id="requirement_details" name="requirement_details" placeholder="Requirement Details" rows="2" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>><?= isset($row_edit->requirement_details) ? $row_edit->requirement_details : ''; ?></textarea>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <label for="image" class="form-label">Select Image</label>
                                                            <?php if ($_REQUEST['mode'] == "view") { ?>
                                                                <img src="uploads/inquiry/<?php echo $row_edit->image; ?>" alt="" style="width: 100px;">
                                                            <?php } else { ?>
                                                                <?php if (!empty($row_edit->image)) { ?>
                                                                    <img src="uploads/inquiry/<?php echo $row_edit->image; ?>" alt="" style="width: 100px; margin-bottom:10px;">
                                                                <?php } ?>
                                                                <input type="file" class="form-control" id="image" name="image" accept="image/*">
                                                            <?php } ?>
                                                        </div>

                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-start gap-3 mt-4">
                                                    <button type="button"
                                                        class="btn btn-success btn-label right ms-auto nexttab1 nexttab2"
                                                        data-nexttab="steparrow-contact-info-tab"><i class="ri-arrow-right-line label-icon align-middle fs-lg ms-2"></i>Go to Contact Details
                                                    </button>
                                                </div>
                                            </div>

                                            <div class="tab-pane fade" id="steparrow-contact-info" role="tabpanel"
                                                aria-labelledby="steparrow-contact-info-tab">
                                                <div class="row">
                                                    <div class="col-lg-12">
                                                        <div class="card-body">
                                                            <div class="row g-3 needs-validation">
                                                                <div class="col-md-3">
                                                                    <label class="form-label" for="customer_address">Customer Address</label>
                                                                    <textarea class="form-control" id="customer_address" name="customer_address" placeholder="Enter customer address" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>><?= isset($row_edit->customer_address) ? $row_edit->customer_address : ''; ?></textarea>
                                                                </div>

                                                                <div class="col-md-3">
                                                                    <div class="mb-4">
                                                                        <label class="form-label">Country</label>
                                                                        <?php
                                                                        $qry_country = "SELECT * FROM country WHERE 1";
                                                                        if (!empty($selectedCompanyID)) {
                                                                            // $qry_country .= " AND company_id = '$selectedCompanyID'";
                                                                        }
                                                                        $qry_country .= " ORDER BY id ASC";
                                                                        $country_rows = $ai_db->aiGetQueryObj($qry_country);

                                                                        $selectedCountryID = isset($row_edit->country_id) ? $row_edit->country_id : '';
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
                                                                <div class="col-md-3">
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

                                                                <div class="col-md-3">
                                                                    <div class="mb-4">
                                                                        <label class="form-label">City</label>
                                                                        <?php
                                                                        $selectedCityID = isset($mc_row[0]->city_id) ? $mc_row[0]->city_id : '';
                                                                        $is_city_disabled = (empty($selectedStateID) || $_REQUEST['mode'] == "view") ? 'disabled' : '';
                                                                        ?>

                                                                        <div class="input-group">
                                                                            <select class="form-select select2" id="city_id" name="city_id" data-selected="<?php echo $selectedCityID; ?>" <?php echo $is_city_disabled; ?>>
                                                                                <option value="">Select City</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="col-md-3">
                                                                    <div class="mb-4">
                                                                        <label class="form-label">Route</label>
                                                                        <?php
                                                                        $selectedRouteID = isset($mc_row[0]->route_id) ? $mc_row[0]->route_id : '';
                                                                        $route_rows = $ai_db->aiGetQueryObj($qry_route);
                                                                        $is_route_disabled = ($_REQUEST['mode'] == "view") ? 'disabled' : '';
                                                                        ?>

                                                                        <div class="input-group">
                                                                            <select class="form-select select2" id="route_id" name="route_id" <?php echo $is_route_disabled; ?>>
                                                                                <option value="">Select Route</option>
                                                                                <?php foreach ($route_rows as $route_row) {
                                                                                    $selected = ($selectedRouteID == $route_row->id) ? 'selected' : '';
                                                                                ?>
                                                                                    <option value="<?php echo $route_row->id; ?>" <?php echo $selected; ?>>
                                                                                        <?php echo $route_row->route_name; ?>
                                                                                    </option>
                                                                                <?php } ?>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <label class="form-label">Zone</label>
                                                                    <select class="form-select select2" id="zone_id" name="zone_id" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                                        <option value="">Select Zone</option>
                                                                        <?php
                                                                        $qryZone = "SELECT * FROM zone where status = 'Active' ORDER BY id DESC";
                                                                        $rowZone = $ai_db->aiGetQueryObj($qryZone);
                                                                        ?>
                                                                        <?php foreach ($rowZone as $zone) {
                                                                            $selected = (isset($row_edit->zone_id) ? $row_edit->zone_id : '' == $zone->id) ? 'selected' : '';
                                                                        ?>
                                                                            <option value="<?= $zone->id; ?>" <?= $selected; ?>><?= $zone->zone_name; ?></option>
                                                                        <?php } ?>
                                                                    </select>
                                                                </div>

                                                                <div class="col-md-3">
                                                                    <label class="form-label" for="shipping_address">Shipping Address</label>
                                                                    <textarea class="form-control" id="shipping_address" name="shipping_address" placeholder="Enter shipping address" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>><?= isset($row_edit->shipping_address) ? $row_edit->shipping_address : ''; ?></textarea>
                                                                </div>

                                                                <div class="col-md-3">
                                                                    <label class="form-label" for="billing_address">Billing Address</label>
                                                                    <textarea class="form-control" id="billing_address" name="billing_address" placeholder="Enter billing address" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>><?= isset($row_edit->billing_address) ? $row_edit->billing_address : ''; ?></textarea>
                                                                </div>

                                                                <div class="col-md-3">
                                                                    <label for="pincode" class="form-label">Pincode </label>
                                                                    <input type="text" class="form-control" id="pincode" maxlength="6" name="pincode" placeholder="Enter pincode"
                                                                        oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                                                                        value="<?= isset($row_edit->pincode) ? $row_edit->pincode : ''; ?>" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                                </div>

                                                                <div class="col-md-3">
                                                                    <label for="email" class="form-label">Email </label>
                                                                    <input type="text" class="form-control" id="email" name="email" placeholder="Enter email"
                                                                        value="<?= isset($row_edit->email) ? $row_edit->email : ''; ?>" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                                </div>
                                                            </div>

                                                            <div class="d-flex align-items-start gap-3 mt-4">
                                                                <button type="button" class="btn btn-light btn-label previestab"
                                                                    data-previous="steparrow-inquiry-info-tab">
                                                                    <i class="ri-arrow-left-line label-icon align-middle fs-lg me-2"></i>
                                                                    Back to <?php echo $type; ?> Detail</button>
                                                                <button type="button"
                                                                    class="btn btn-success btn-label right ms-auto nexttab3 nexttab4"
                                                                    data-nexttab="steparrow-product-info-tab">
                                                                    <i class="ri-arrow-right-line label-icon align-middle fs-lg ms-2"></i>Go to Product Details</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="tab-pane fade" id="steparrow-product-info" role="tabpanel"
                                                aria-labelledby="steparrow-product-info">
                                                <div class="row">
                                                    <div class="col-lg-12">
                                                        <div class="card-body">
                                                            <div class="row g-3 needs-validation">
                                                                <div class="col-md-3">
                                                                    <label class="form-label">Product Category</label>
                                                                    <select class="form-select select2" id="product_category_id" name="product_category_id" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                                        <option value="">Select product category</option>
                                                                    </select>
                                                                </div>

                                                                <div class="col-md-3">
                                                                    <label class="form-label">Select Products Name</label>
                                                                    <?php
                                                                    $qryProduct = "SELECT pp.id as product_pricing_id, pp.*, p.* FROM product p left join product_pricing pp on p.id = pp.product_id where status = 'Active' ORDER BY p.id ASC";
                                                                    $rowProduct = $ai_db->aiGetQueryObj($qryProduct);
                                                                    ?>
                                                                    <select class="form-select select2" id="product_id" name="product_id" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                                        <option value="">Select Products Name</option>
                                                                    </select>
                                                                </div>

                                                                <div class="col-md-3">
                                                                    <label for="quantity" class="form-label">Quantity </label>
                                                                    <input type="text" class="form-control" id="quantity" name="quantity" placeholder="Enter quantity"
                                                                        value="<?= isset($row_edit->quantity) ? $row_edit->quantity : ''; ?>" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                                </div>

                                                                <div class="col-md-3">
                                                                    <label for="remark" class="form-label">Remark </label>
                                                                    <textarea class="form-control" id="remark" name="remark" placeholder="Enter remark" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>><?= isset($row_edit->remark) ? $row_edit->remark : ''; ?></textarea>
                                                                </div>

                                                                <div class="col-md-3">
                                                                    <button <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?> type="button" class="btn btn-primary nexttab5" id="add_product">Add</button>
                                                                </div>

                                                                <div class="col-md-12">
                                                                    <table class="table" id="product_table">
                                                                        <thead>
                                                                            <tr>
                                                                                <th>Product Category - Name </th>
                                                                                <th>Quantity </th>
                                                                                <th>Remark </th>
                                                                                <th>Action</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <?php foreach ($rowProducts as $product) { ?>
                                                                                <tr>
                                                                                    <input type="hidden" name="product_id[]" value="<?= $product->product_id ?>">
                                                                                    <input type="hidden" name="product_price_id[]" value="<?= $product->product_price_id ?>">
                                                                                    <input type="hidden" name="product_category_id[]" value="<?= $product->product_category_id ?>">
                                                                                    <input type="hidden" name="quantity[]" value="<?= $product->product_quantity ?>">
                                                                                    <input type="hidden" name="remark[]" value="<?= $product->remark ?>">

                                                                                    <td><?= $product->category_name ?> - <?= $product->product_name ?></td>
                                                                                    <td><?= $product->product_quantity ?></td>
                                                                                    <td><?= $product->remark ?></td>
                                                                                    <td>
                                                                                        <button type="button" class="btn btn-danger" onclick="removeProduct(this)">Remove</button>
                                                                                    </td>
                                                                                </tr>
                                                                            <?php } ?>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>

                                                            <div class="d-flex align-items-start gap-3 mt-4">
                                                                <button type="button" class="btn btn-light btn-label previestab"
                                                                    data-previous="steparrow-contact-info-tab">
                                                                    <i class="ri-arrow-left-line label-icon align-middle fs-lg me-2"></i>
                                                                    Back to Contact Detail</button>
                                                                <button type="button"
                                                                    class="btn btn-success btn-label right ms-auto nexttab5 nexttab6"
                                                                    data-nexttab="steparrow-remark-info-tab">
                                                                    <i class="ri-arrow-right-line label-icon align-middle fs-lg ms-2"></i>Go to Remark</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="tab-pane fade" id="steparrow-remark-info" role="tabpanel"
                                                aria-labelledby="steparrow-remark-info">
                                                <div class="card-body">
                                                    <div class="row g-3 needs-validation">
                                                        <div class="col-md-3">
                                                            <label class="form-label"><?php echo $type; ?> Created By <span style="color: red;">*</span></label>
                                                            <select class="form-select select2" id="inquiry_created_by_id" name="inquiry_created_by_id" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                                <option value="">Select Inquiry Created By</option>
                                                            </select>
                                                        </div>

                                                        <!-- <div class="col-md-3">
                                                            <label class="form-label"><?php echo $type; ?> Asssigned To <span style="color: red;">*</span></label>
                                                            <select class="form-select" id="inquiry_assigned_to_id" name="inquiry_assigned_to_id" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                            </select>
                                                        </div> -->

                                                        <div class="col-md-3">
                                                            <label class="form-label"><?php echo $type; ?> Assigned To <span style="color: red;">*</span></label>
                                                            <select class="form-select select2" id="inquiry_assigned_to_id" name="inquiry_assigned_to_id" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                                <option value="">Select Inquiry Assigned To</option>
                                                            </select>
                                                        </div>



                                                        <div class="col-md-3">
                                                            <label class="form-label">Type of Industry <span style="color: red;">*</span></label>
                                                            <select class="form-select select2" id="industry_type_id" name="industry_type_id" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                            </select>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <label class="form-label">GST No</label>
                                                            <input value="<?php echo $row_edit->gst_no; ?>" type="text" maxlength="15" class="form-control" id="gst_no" name="gst_no" placeholder="Enter GST No" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <label class="form-label">Customer Birthdate</label>
                                                            <input value="<?= isset($row_edit->customer_birthdate) ? $row_edit->customer_birthdate : ''; ?>" type="date" class="form-control" id="customer_birthdate" name="customer_birthdate" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <label class="form-label">Date of Call</label>
                                                            <input value="<?= isset($row_edit->date_of_call) ? $row_edit->date_of_call : date('Y-m-d'); ?>" type="date" class="form-control" id="date_of_call" name="date_of_call" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <label class="form-label"><?php echo $type; ?> Assigned Date</label>
                                                            <input value="<?= isset($row_edit->inquiry_assigned_date) ? $row_edit->inquiry_assigned_date : date('Y-m-d'); ?>" type="date" class="form-control" id="inquiry_assigned_date" name="inquiry_assigned_date" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <label class="form-label">Others</label>
                                                            <input value="<?= $row_edit->others; ?>" type="text" class="form-control" id="others" name="others" <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                        </div>

                                                        <div class="col-md-12">
                                                            <label class="form-label">Past Inquiry(s)</label>
                                                            <table class="table">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Inquiry No.</th>
                                                                        <th>Inquiry Date</th>
                                                                        <th>Customer Name</th>
                                                                        <th>Contact Person Name</th>
                                                                        <th>Mobile No</th>
                                                                        <th>Whatsapp No</th>
                                                                        <th>Email Address</th>
                                                                        <th>Inquiry Status</th>
                                                                        <th>Inquiry Created By</th>
                                                                        <th>Inquiry Assign By</th>
                                                                    </tr>
                                                                </thead>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="d-flex align-items-start gap-3 mt-4">
                                                        <button type="button" class="btn btn-light btn-label previestab"
                                                            data-previous="steparrow-product-info-tab"><i
                                                                class="ri-arrow-left-line label-icon align-middle fs-lg me-2"></i> Back to product detail</button>
                                                        <button <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?> type="button" class="btn btn-success btn-label right ms-auto"
                                                            name="btn_submit" id="form_submit">
                                                            <i class="ri-arrow-right-line label-icon align-middle fs-lg ms-2"></i>Submit</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } else { ?>

                    <div class="col-lg-12">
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
                                            <!-- Follow-up Status Filter -->
                                            <div class="col-md-3">
                                                <label for="followup_status_id" class="form-label fw-bold">Select Follow-up Status</label>
                                                <select name="followup_status_id" id="followup_status_id" class="form-select select2 table_filter">
                                                    <option value="">Select Follow-up Status</option>
                                                    <?php
                                                    $selectedFollowupStatus = $_POST["followup_status_id"] ?? '';
                                                    $followupStatusQuery = "SELECT id, followup_status_name FROM followup_status";
                                                    $followupStatusResult = $ai_db->aiGetQueryObj($followupStatusQuery);
                                                    foreach ($followupStatusResult as $status) {
                                                        $selected = ($selectedFollowupStatus == $status->id) ? "selected" : "";
                                                        echo "<option value='{$status->id}' {$selected}>{$status->followup_status_name}</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>

                                            <!-- Source of Inquiry Filter -->
                                            <div class="col-md-3">
                                                <label for="lead_source_id" class="form-label fw-bold">Select Source Of Inquiry</label>
                                                <select name="lead_source_id" id="lead_source_id" class="form-select select2 table_filter">
                                                    <option value="">Select Source Of Inquiry</option>
                                                    <?php
                                                    $selectedLeadSource = $_POST["lead_source_id"] ?? '';
                                                    $leadSourceQuery = "SELECT id, name FROM lead_source";
                                                    $leadSourceResult = $ai_db->aiGetQueryObj($leadSourceQuery);
                                                    foreach ($leadSourceResult as $source) {
                                                        $selected = ($selectedLeadSource == $source->id) ? "selected" : "";
                                                        echo "<option value='{$source->id}' {$selected}>{$source->name}</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>

                                            <!-- Inquiry Created By -->
                                            <div class="col-md-3">
                                                <label for="team_person_id" class="form-label fw-bold">Select Inquiry Created By</label>
                                                <select name="team_person_id" id="team_person_id" class="form-select table_filter select2">
                                                    <option value="">Select Inquiry Created By</option>
                                                    <?php
                                                    $selectedTeamPerson = $_POST["team_person_id"] ?? '';
                                                    $teamPersonQuery = "SELECT id, team_person_type_name FROM team_person";
                                                    $teamPersonResult = $ai_db->aiGetQueryObj($teamPersonQuery);
                                                    foreach ($teamPersonResult as $person) {
                                                        $selected = ($selectedTeamPerson == $person->id) ? "selected" : "";
                                                        echo "<option value='{$person->id}' {$selected}>{$person->team_person_type_name}</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>

                                            <!-- Inquiry Assigned To -->
                                            <div class="col-md-3">
                                                <label for="inquiry_assigned_to" class="form-label fw-bold">Select Inquiry Assigned To</label>
                                                <select name="inquiry_assigned_to" id="inquiry_assigned_to" class="form-select table_filter select2">
                                                    <option value="">Select Inquiry Assigned To</option>
                                                    <?php
                                                    $selectedInquiryPerson = $_POST["inquiry_assigned_to"] ?? '';
                                                    $teamPersonQuery = "SELECT id, team_person_type_name FROM team_person";
                                                    $teamPersonResult = $ai_db->aiGetQueryObj($teamPersonQuery);
                                                    foreach ($teamPersonResult as $person) {
                                                        $selected = ($selectedInquiryPerson == $person->id) ? "selected" : "";
                                                        echo "<option value='{$person->id}' {$selected}>{$person->team_person_type_name}</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>

                                            <!-- Country Filter -->
                                            <div class="col-md-3">
                                                <label for="country_id" class="form-label fw-bold">Select Country</label>
                                                <select name="country_id" id="country_id" class="form-select select2 table_filter">
                                                    <option value="">Select Country</option>
                                                    <?php
                                                    $selectedCountry = $_POST["country_id"] ?? '';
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
                                                <select name="state_id" id="state_id" class="form-select select2 table_filter">
                                                    <option value="">Select State</option>
                                                    <?php
                                                    $selectedState = $_POST["state_id"] ?? '';
                                                    if ($selectedCountry) {
                                                        $stateQuery = "SELECT id, state_name FROM state WHERE country_id = '" . (int) $selectedCountry . "'";
                                                        $stateResult = $ai_db->aiGetQueryObj($stateQuery);
                                                        foreach ($stateResult as $state) {
                                                            $selected = ($selectedState == $state->id) ? "selected" : "";
                                                            echo "<option value='{$state->id}' {$selected}>{$state->state_name}</option>";
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>

                                            <!-- City Filter -->
                                            <div class="col-md-3">
                                                <label for="city_id" class="form-label fw-bold">Select City</label>
                                                <select name="city_id" id="city_id" class="form-select select2 table_filter">
                                                    <option value="">Select City</option>
                                                    <?php
                                                    $selectedCity = $_POST["city_id"] ?? '';
                                                    if ($selectedState) {
                                                        $cityQuery = "SELECT id, city_name FROM city WHERE state_id = '" . (int) $selectedState . "'";
                                                        $cityResult = $ai_db->aiGetQueryObj($cityQuery);
                                                        foreach ($cityResult as $city) {
                                                            $selected = ($selectedCity == $city->id) ? "selected" : "";
                                                            echo "<option value='{$city->id}' {$selected}>{$city->city_name}</option>";
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                            </div>

                                            <!-- Inquiry Date -->
                                            <div class="col-md-3">
                                                <label for="selected_date_new" class="form-label fw-bold">Select Inquiry Date</label>
                                                <input type="text" name="selected_date" id="selected_date" class="form-control table_filter"
                                                    value="" placeholder="Select Inquiry Date">
                                                <input type="hidden" id="selectedStartDate" name="selectedStartDate">
                                                <input type="hidden" id="selectedEndDate" name="selectedEndDate">
                                            </div>

                                            <!-- Inquiry No Filter - Hidden -->
                                            <input type="hidden" name="filter_inquiry_no" id="filter_inquiry_no" value="">

                                            <!-- Customer Name Filter -->
                                            <div class="col-md-3">
                                                <label for="filter_customer_name" class="form-label fw-bold">Customer Name</label>
                                                <input type="text" name="filter_customer_name" id="filter_customer_name" class="form-control table_filter"
                                                    value="<?php echo isset($_POST['filter_customer_name']) ? $_POST['filter_customer_name'] : ''; ?>" placeholder="Enter Customer Name">
                                            </div>

                                            <!-- Person Name Filter -->
                                            <div class="col-md-3">
                                                <label for="filter_person_name" class="form-label fw-bold">Person Name</label>
                                                <input type="text" name="filter_person_name" id="filter_person_name" class="form-control table_filter"
                                                    value="<?php echo isset($_POST['filter_person_name']) ? $_POST['filter_person_name'] : ''; ?>" placeholder="Enter Person Name">
                                            </div>

                                            <!-- Mobile No Filter -->
                                            <div class="col-md-3">
                                                <label for="filter_mobile_no" class="form-label fw-bold">Mobile No</label>
                                                <input type="text" name="filter_mobile_no" id="filter_mobile_no" class="form-control table_filter"
                                                    value="<?php echo isset($_POST['filter_mobile_no']) ? $_POST['filter_mobile_no'] : ''; ?>" placeholder="Enter Mobile No">
                                            </div>

                                            <!-- Email Filter -->
                                            <div class="col-md-3">
                                                <label for="filter_email" class="form-label fw-bold">Email</label>
                                                <input type="text" name="filter_email" id="filter_email" class="form-control table_filter"
                                                    value="<?php echo isset($_POST['filter_email']) ? $_POST['filter_email'] : ''; ?>" placeholder="Enter Email">
                                            </div>

                                            <!-- Filter and Reset Buttons -->
                                            <div class="col-md-auto d-flex gap-2">
                                                <a href="<?php echo SITE_URL . $pageUrl . '?type=' . $type . '&filter=open'; ?>" class="btn btn-secondary">
                                                    <i class="fa-solid fa-arrows-rotate"></i>
                                                </a>

                                            </div>
                                        </div>
                                    </form>

                                    <!-- <div class="mt-1 ">
                                        <h1 class="card-title mb-6 fw-bold" style="font-size: 25px;"><?php echo $type; ?> Details</h1>
                                        <?php if (@$_REQUEST['mode'] != 'add') { ?>
                                            <div class="d-flex justify-content-end">
                                                <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) { ?>
                                                    <a id="delete_all" class="btn btn-danger m-1 d-none">
                                                        <i class="mdi mdi-trash-can"></i>
                                                    </a>
                                                <?php } ?>
                                                <?php if ($type == 'Inquiry') { ?>
                                                    <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag')) { ?>
                                                        <a href="<?php echo $pageurl . '?mode=add'; ?>" class="btn btn-success m-1" title="Add New">
                                                            <i class="mdi mdi-account-plus"></i> Add New
                                                        </a>
                                                    <?php } ?>
                                                <?php } ?>
                                            </div>
                                        <?php } ?>
                                    </div> -->
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
                                    <h5 class="card-title mb-0 fw-bold" style="font-size: 25px;">
                                        <?php echo isset($type) ? "$type Details" : $page_nm; ?>
                                    </h5>

                                    <?php if (@$_REQUEST['mode'] != 'add') { ?>
                                        <div class="d-flex justify-content-end align-items-center flex-wrap gap-1">
                                            <div class="btn-group m-1" role="group" aria-label="View switch">
                                                <button type="button" class="btn btn-primary" id="btnGridView" title="Grid View">
                                                    <i class="ri-grid-fill"></i> Grid
                                                </button>
                                                <button type="button" class="btn btn-outline-primary" id="btnKanbanView" title="Kanban View">
                                                    <i class="ri-layout-column-line"></i> Kanban
                                                </button>
                                            </div>
                                            <?php if (!isset($type) || $type == 'Inquiry' || $type == 'Lead') { ?>
                                                <button type="button" class="btn btn-success m-1 dropdown-toggle" id="dropdownActions" data-bs-toggle="dropdown" aria-expanded="false" style="display: none;"> <i class="mdi mdi-cog"></i> Action's </button>
                                                <div class="dropdown-menu" data-popper-placement="bottom-start" style="position: absolute; inset: 0px auto auto 0px; margin: 0px; transform: translate3d(0px, 41.6px, 0px);" aria-labelledby="dropdownActions">
                                                    <a class="dropdown-item" href="#" onclick="return assignToModal();">Assign to Team</a>
                                                    <?php if (!isset($type) || $type == 'Inquiry') { ?>
                                                        <a id="convert_to_lead_all" class="dropdown-item" href="#">Convert to Lead</a>
                                                    <?php } ?>
                                                    <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) { ?>
                                                        <a id="delete_all" class="dropdown-item" href="#">Delete All</a>
                                                    <?php } ?>
                                                </div>
                                            <?php } ?>

                                            <?php if (!isset($type) || $type == 'Inquiry') {

                                                if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag') == true) {
                                            ?>
                                                    <a href="<?php echo $pageUrl . '?type=' . urlencode($type) . '&mode=add'; ?>" class="btn btn-success m-1" title="Add New">
                                                        <i class="mdi mdi-account-plus"></i> Add New
                                                    </a>
                                                <?php }

                                                if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'excel_flag') == true) { ?>
                                                    <a href="import-inquiry.php" class="btn btn-success m-1" title="Add New">
                                                        <i class="mdi mdi-download"></i> Import Inquiry
                                                    </a>
                                                <?php } ?>
                                            <?php } ?>
                                        </div>
                                    <?php } ?>
                                </div>

                                <div class="card-body" style="overflow: auto;">
                                    <div id="inquiryGridWrap">
                                        <table id="inquiry_table" class="table table-bordered nowrap align-middle mdl-data-table w-100">
                                            <thead>
                                                <tr>
                                                    <th style="font-weight: bold; min-width: 70px;">Action</th>
                                                    <th style="width: 20px; text-align: center;">
                                                        <div class="form-check" style="margin: 0; display: flex; justify-content: center;">
                                                            <input class="form-check-input fs-base" type="checkbox" id="select_all" value="" style="cursor: pointer;">
                                                        </div>
                                                    </th>
                                                    <th style=" font-weight: bold;">Sr. No.</th>
                                                    <th style=" font-weight: bold;">Inquiry No.</th>
                                                    <th style=" font-weight: bold;">Follow Up Status</th>
                                                    <th style=" font-weight: bold;">Source Of Inquiry</th>
                                                    <th style=" font-weight: bold;">Inquiry Date</th>
                                                    <th style=" font-weight: bold;">Inquiry Assign To</th>
                                                    <th style=" font-weight: bold;">Customer Name</th>
                                                    <th style=" font-weight: bold;">Person Name</th>
                                                    <th style=" font-weight: bold;">Mobile No.</th>
                                                    <th style=" font-weight: bold;">Requirements Description</th>
                                                    <th style=" font-weight: bold;">Email ID</th>
                                                    <th style=" font-weight: bold;">Inquiry Created By</th>
                                                    <th style=" font-weight: bold;">Country</th>
                                                    <th style=" font-weight: bold;">State</th>
                                                    <th style=" font-weight: bold;">City</th>
                                                    <th style=" font-weight: bold;">Route</th>
                                                </tr>
                                            </thead>
                                        </table>
                                    </div>
                                    <div id="inquiryKanbanWrap" class="d-none">
                                        <div id="inquiryKanbanBoard" class="inquiry-kanban-board"></div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                        </div>
                    </div>
            </div>
        </div>
    </div>
    <?php  ?>
    </div>
    </div>
    </div>

    <div class="modal fade" id="followupHistoryModal" tabindex="-1" aria-labelledby="followupHistoryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="followupHistoryModalLabel">Follow-up History</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="followupHistoryModalBody">
                    <div class="text-center py-4 text-muted">Loading...</div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="assignToModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Assign To Team</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <form id="assignToForm">
                        <input type="hidden" name="inquiry_ids" id="inquiry_ids">
                        <div class="row">
                            <!-- Company Name -->
                            <div class="mb-3 col-6">
                                <label class="form-label">Select Team Person</label>
                                <select class="form-select" id="assign_inquiry_assigned_to_id" name="inquiry_assigned_to_id" required <?= $isDisabled; ?>>
                                    <option value="">Select Team Person</option>
                                    <?php
                                    $teamPersonTypeQuery = "SELECT id, team_person_type_name FROM team_person";
                                    $teamPersonTypeResult = $ai_db->aiGetQueryObj($teamPersonTypeQuery);
                                    foreach ($teamPersonTypeResult as $teamPerson) {
                                    ?>
                                        <option value="<?= $teamPerson->id; ?>"><?= $teamPerson->team_person_type_name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="add_assign">Assign to</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addFollowupModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Add Followup</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-5">
                    <form id="followupForm">
                        <input type="hidden" name="inquiry_id" id="inquiry_id" value="<?php echo $row_edit->id; ?>">

                        <div class="row">
                            <!-- Company Name -->
                            <input type="hidden" name="follow_up_type" id="follow_up_type" value="<?php echo $_GET['type']; ?>" />
                            <!-- <div class="mb-3 col-6">
                                <label class="form-label">Select Company Name <span class="text-danger">*</span></label>
                                <?php
                                $qryCompany = "SELECT * FROM company ORDER BY id ASC";
                                $rowCompany = $ai_db->aiGetQueryObj($qryCompany);
                                $singleCompany = (count($rowCompany) === 1) ? $rowCompany[0] : null;
                                $selectedCompanyID = isset($row_edit->company_id) ? $row_edit->company_id : '';
                                $isDisabled = ($_REQUEST['mode'] == "view" || $singleCompany) ? 'disabled' : '';
                                ?>
                                <select class="form-select" id="company_id" name="company_id" required <?= $isDisabled; ?>>
                                    <option value="">Select Company</option>
                                    <?php // foreach ($rowCompany as $company) {
                                    //$selected = ($selectedCompanyID == $company->id || ($singleCompany && $singleCompany->id == $company->id)) ? 'selected' : '';
                                    ?>
                                        <option value="<? // $company->id; 
                                                        ?>" <? // $selected; 
                                                            ?>><? // $company->company_name; 
                                                                ?></option>
                                    <?php //} 
                                    ?>
                                </select>
                            </div> -->

                            <?php
                            // Use session company_id if available, otherwise use edit company_id, or fallback to first company
                            $followupCompanyId = '';
                            if (isset($_SESSION['company_id']) && !empty($_SESSION['company_id'])) {
                                $followupCompanyId = $_SESSION['company_id'];
                            } elseif (isset($row_edit->company_id) && !empty($row_edit->company_id)) {
                                $followupCompanyId = $row_edit->company_id;
                            } elseif (isset($rowCompany) && !empty($rowCompany) && isset($rowCompany[0]->id)) {
                                $followupCompanyId = $rowCompany[0]->id;
                            }
                            ?>
                            <input type="hidden" name="company_id" id="company_id" value="<?php echo $followupCompanyId; ?>">

                            <!-- Follow-up Reminder Date -->
                            <div class="mb-3 col-6">
                                <label class="form-label">Follow-up Reminder Date <span class="text-danger">*</span></label>
                                <input value="<?= date('Y-m-d H:i'); ?>" type="datetime-local" class="form-control" name="followup_reminder_date" id="followup_reminder_date" min="<?= date('Y-m-d'); ?>">
                            </div>

                            <!-- Follow-up Remark -->
                            <div class="mb-3 col-6">
                                <label class="form-label">Follow-up Remark <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="followup_remark" id="followup_remark"></textarea>
                            </div>

                            <!-- Follow-up Through -->
                            <div class="mb-3 col-6">
                                <label class="form-label">Follow-up Through <span class="text-danger">*</span></label>
                                <select class="form-select select2" name="followup_through" id="followup_through">
                                    <option value="">Select Follow-up Through</option>
                                    <option value="Call">Call</option>
                                    <option value="SMS">SMS</option>
                                    <option value="Email">Email</option>
                                </select>
                            </div>

                            <!-- Follow-up Status -->
                            <div class="mb-3 col-6">
                                <label class="form-label">Follow-up Status <span class="text-danger">*</span></label>
                                <select class="form-select followup_status_id" name="followup_status_id" id="followup_status_id">
                                    <option value="">Select Follow-up Status</option>
                                    <?php
                                    $qryFollowupStatus = "SELECT * FROM followup_status WHERE is_deleted = 'No' and status = 'Active'";
                                    $rowFollowupStatus = $ai_db->aiGetQueryObj($qryFollowupStatus);
                                    foreach ($rowFollowupStatus as $followupStatus) {
                                    ?>
                                        <option value="<?php echo $followupStatus->id; ?>"><?php echo $followupStatus->followup_status_name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="mb-3 col-6">
                                <label class="form-label">Select Team Person</label>
                                <select class="form-select select2" id="followup_inquiry_assigned_to_id" name="followup_inquiry_assigned_to_id">
                                    <option value="">Select Team Person</option>
                                    <?php
                                    $teamPersonTypeQuery = "SELECT id, team_person_type_name FROM team_person";
                                    $teamPersonTypeResult = $ai_db->aiGetQueryObj($teamPersonTypeQuery);
                                    foreach ($teamPersonTypeResult as $teamPerson) {
                                    ?>
                                        <option value="<?= $teamPerson->id; ?>"><?= $teamPerson->team_person_type_name; ?></option>
                                    <?php } ?>
                                </select>
                                <div class="mt-3">
                                    <input class="form-check-input fs-base" type="checkbox" id="checkbox_inquiry_assigned_to_id" name="checkbox_inquiry_assigned_to_id" value="1" style="cursor: pointer;">
                                    <label for="checkbox_inquiry_assigned_to_id" class="form-label">follow up with inquiry assign for team person</label>
                                </div>

                            </div>

                        </div>
                    </form>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="add_followup">Add Followup</button>
                </div>
            </div>
        </div>
    </div>


    <!-- Footer Start -->
    <?php include("include/footer.php"); ?>
    <!-- end Footer -->
    </div>
    <!-- end main content-->

    <!-- Right Sidebar -->
    <div class="rightbar-overlay"></div>
    <!-- Vendor js -->
    <?php include("include/js.php"); ?>
    <script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>

    <script src="assets/js/pages/form-wizard.init.js"></script>
    <!-- <script src="assets/js/pages/invoice-create.init.js"></script> -->
    <script src="assets/js/custom.js"></script>

    <!-- <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script> -->

    <script>
        $(document).ready(function() {
            let selectedIndex = -1;

            $('#mobile').on('keyup', function(e) {
                const key = e.which || e.keyCode;
                const suggestions = $('#mobileSuggestion').children('.suggestion-item');

                if (key === 38 || key === 40 || key === 13) {
                    // Prevent default scroll
                    e.preventDefault();

                    if (key === 40 && selectedIndex < suggestions.length - 1) {
                        selectedIndex++;
                    } else if (key === 38 && selectedIndex > 0) {
                        selectedIndex--;
                    } else if (key === 13 && selectedIndex > -1) {
                        $('#mobile').val($(suggestions[selectedIndex]).text());
                        $('#mobileSuggestion').fadeOut();
                        selectedIndex = -1;
                        return;
                    }

                    // Highlight the focused suggestion
                    suggestions.removeClass('highlight');
                    if (selectedIndex > -1) {
                        $(suggestions[selectedIndex]).addClass('highlight');
                    }

                } else {
                    selectedIndex = -1; // Reset selection
                    var query = $(this).val();
                    if (query.length >= 3) {
                        $.ajax({
                            url: 'ajax/inquiry_ajax.php',
                            method: 'POST',
                            data: {
                                action: 'mobileSuggestion',
                                query: query
                            },
                            success: function(data) {
                                $('#mobileSuggestion').fadeIn().html(data);
                            }
                        });
                    } else {
                        $('#mobileSuggestion').fadeOut();
                    }
                }
            });

            // Click on suggestion
            $(document).on('click', '.suggestion-item', function() {
                $('#mobile').val($(this).text());
                $('#mobileSuggestion').fadeOut();
            });

            // Hide suggestions when clicking outside
            $(document).click(function(e) {
                if (!$(e.target).closest('#mobile, #mobileSuggestion').length) {
                    $('#mobileSuggestion').fadeOut();
                }
            });

            $(document).on('click', '.suggestion-item', function(e) {
                e.preventDefault();
                var mobile = $(this).data('mobile');
                mobileToData(mobile);
            });

            function mobileToData(mobile) {
                $.ajax({
                    url: 'ajax/inquiry_ajax.php',
                    type: 'POST',
                    data: {
                        action: 'mobileToData',
                        mobile: mobile
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response && response[0]) {
                            const data = response[0];

                            console.log(data);

                            $('#customer_type_id').val(data.customer_type_id).trigger('change');
                            $('#customer_id').val(data.customer_name);
                            $('#person_name').val(data.person_name);
                            $('#whatsapp_no').val(data.whatsapp_no);
                            $('#source_of_inquiry_id').val(data.source_of_inquiry_id).trigger('change');
                            $('#first_followup_status_id').val(data.first_followup_status_id);
                            $('#first_followup_details').val(data.first_followup_details);
                            $('#requirement_details').val(data.requirement_details);
                            $('#customer_address').val(data.customer_address);
                            $('#shipping_address').val(data.shipping_address);
                            $('#billing_address').val(data.billing_address);
                            $('#pincode').val(data.pincode);
                            $('#email').val(data.email);

                            $('#country_id').val(data.country_id).trigger('change');
                            $('#state_id').val(data.state_id).trigger('change');
                            $('#city_id').val(data.city_id).trigger('change');
                            $('#route_id').val(data.route_id).trigger('change');


                            // Start loading dropdowns sequentially
                            $('#country_id').val(data.country_id).trigger('change');

                            // Step 1: Wait for state options to load
                            loadStates(data.country_id, function() {
                                $('#state_id').val(data.state_id).trigger('change');

                                // Step 2: Wait for city options to load
                                loadCities(data.state_id, data.country_id, function() {
                                    $('#city_id').val(data.city_id).trigger('change');

                                    // Step 3: Load route after city
                                    loadRoutes(data.city_id, data.state_id, data.country_id, function() {
                                        $('#route_id').val(data.route_id).trigger('change');
                                    });
                                });
                            });

                            $('#zone_id').val(data.zone_id).trigger('change');

                            $('#inquiry_created_by_id').val(data.inquiry_created_by_id).trigger('change');
                            $('#inquiry_assigned_to_id').val(data.inquiry_assigned_to_id).trigger('change');
                            $('#industry_type_id').val(data.industry_type_id).trigger('change');
                            $('#gst_no').val(data.gst_no);
                            $('#others').val(data.others);
                        } else {
                            alert("No data found.");
                        }
                    },
                    error: function(xhr, status, error) {
                        console.log(error);
                    }
                });
            }
        });
    </script>

    <script>
        $(document).ready(function() {
            // Initialize all select2 dropdowns
            $('.select2').select2({
                dropdownAutoWidth: true,
                allowClear: true,
                width: '100%'
            });

            // Auto-focus search box when dropdown opens
            $('.select2').on('select2:open', function() {
                let selectId = $(this).attr('id');
                setTimeout(() => {
                    let searchField = document.querySelector(`.select2-container--open input.select2-search__field`);
                    if (searchField) {
                        searchField.focus();
                    }
                }, 100); // Delay ensures dropdown is fully rendered
            });

            $('#addFollowupModal').on('shown.bs.modal', function() {
                $('#followup_through').select2({
                    dropdownParent: $('#addFollowupModal'),
                    width: '100%'
                });

                $('#followup_inquiry_assigned_to_id').select2({
                    dropdownParent: $('#addFollowupModal'),
                    width: '100%'
                });

                $('.followup_status_id').select2({
                    dropdownParent: $('#addFollowupModal'),
                    width: '100%'
                });
            });

            $('#assignToModal').on('shown.bs.modal', function() {
                $('#assign_inquiry_assigned_to_id').select2({
                    dropdownParent: $('#assignToModal'),
                    width: '100%'
                });
            });


        });
    </script>


    <script>
        $(document).ready(function() {
            function getCurrentDateTimeLocal() {
                const now = new Date();
                const year = now.getFullYear();
                const month = String(now.getMonth() + 1).padStart(2, '0');
                const day = String(now.getDate()).padStart(2, '0');
                const hours = String(now.getHours()).padStart(2, '0');
                const minutes = String(now.getMinutes()).padStart(2, '0');
                return `${year}-${month}-${day}T${hours}:${minutes}`;
            }

            const currentDateTime = getCurrentDateTimeLocal();
            $('#followup_reminder_date').attr('min', currentDateTime);
            $('#followup_reminder_date').val(currentDateTime);

            function getCurrentDate() {
                const now = new Date();
                const year = now.getFullYear();
                const month = String(now.getMonth() + 1).padStart(2, '0');
                const day = String(now.getDate()).padStart(2, '0');
                return `${year}-${month}-${day}`;
            }

            const currentDate = getCurrentDate();
            $('#date_of_call').attr('max', currentDate);
            $('#date_of_call').val(currentDate);

            $('#customer_birthdate').attr('max', currentDate);
            $('#customer_birthdate').val(currentDate);


        });
    </script>

    <script>
        $(document).ready(function() {

            let company_id = "<?php echo COMPANY_ID; ?>";
            $.fn.dataTable.ext.errMode = 'none';
            var table = $('#inquiry_table').DataTable({
                "serverSide": true,
                "processing": true,
                "searching": false,
                "destroy": true,
                ajax: {
                    url: site_url + 'ajax/inquiry_ajax.php',
                    type: 'POST',
                    data: function(d) {
                        d.callFrom = 'web';
                        d.action = 'paginate';
                        d.company_id = company_id;
                        d.type = "<?php echo $type; ?>";
                        d.session_check = "<?php echo $session_check; ?>";

                        d.followup_status_id = $("#followup_status_id").val();
                        d.lead_source_id = $("#lead_source_id").val();
                        d.team_person_id = $("#team_person_id").val();
                        d.inquiry_assigned_to = $("#inquiry_assigned_to").val();
                        d.country_id = $("#country_id").val();
                        d.state_id = $("#state_id").val();
                        d.mobile = $("#mobile").val();
                        d.city_id = $("#city_id").val();
                        d.selectedStartDate = $('#selectedStartDate').val();
                        d.selectedEndDate = $('#selectedEndDate').val();
                        d.custom_search = $('#search-box').val();
                        d.filter_inquiry_no = $("#filter_inquiry_no").val();
                        d.filter_customer_name = $("#filter_customer_name").val();
                        d.filter_person_name = $("#filter_person_name").val();
                        d.filter_mobile_no = $("#filter_mobile_no").val();
                        d.filter_email = $("#filter_email").val();
                    },
                },
                columns: [{
                        data: 'action'
                    },
                    {
                        data: 'checkbox'
                    },
                    {
                        data: 'id'
                    },
                    {
                        data: 'inquiry_no'
                    },
                    {
                        data: 'followup_status_name'
                    },
                    {
                        data: 'source_of_inquiry_name'
                    },
                    {
                        data: 'inquiry_date'
                    },
                    {
                        data: 'inquiry_assigned_to__name'
                    },
                    {
                        data: 'customer_name'
                    },
                    {
                        data: 'team_person'
                    },
                    {
                        data: 'mobile'
                    },
                    {
                        data: 'requirement_details'
                    },
                    {
                        data: 'email'
                    },
                    {
                        data: 'inquiry_created_by_id'
                    },
                    {
                        data: 'country'
                    },
                    {
                        data: 'state'
                    },
                    {
                        data: 'city'
                    },
                    {
                        data: 'route'
                    },
                ],
                "pageLength": 10,
                "lengthMenu": [
                    [10, 25, 50, 100, 500, 1000],
                    [10, 25, 50, 100, 500, 1000]
                ],
                "ordering": false,
                "dom": '<"top"rt<"bottom"<"row"<"col-sm-6"l><"col-sm-6"p>><"clear">><"info-row"i>>',
            });
            table.on('error.dt', function(e, settings, techNote, message) {
                console.error(message);
                toastr.error('Unable to load data. Please refresh the page.');
                $('#inquiry_table tbody').html('<tr><td colspan="' + table.columns().count() + '" class="text-center text-danger">Unable to load data</td></tr>');
            });
            table.on('xhr.dt', function(e, settings, json) {
                if (json && json.statusCode == '500') {
                    toastr.error(json.message);
                }
            });
            $('#search-box').on('keyup', function() {
                table.search(this.value).draw();
            });

            // Add keyup handlers for new text filters (with debounce)
            let filterTimeout;
            $('#filter_customer_name, #filter_person_name, #filter_mobile_no, #filter_email').on('keyup', function() {
                clearTimeout(filterTimeout);
                filterTimeout = setTimeout(function() {
                    table.draw();
                    if (!$('#inquiryKanbanWrap').hasClass('d-none') && typeof loadInquiryKanban === 'function') {
                        loadInquiryKanban();
                    }
                }, 500); // Wait 500ms after user stops typing
            });

            // $("#selectedStartDate,#selectedEndDate").each(function() {
            //     var selectedStartDate = $('#selectedStartDate').val();
            //     var selectedEndDate = $('#selectedEndDate').val();
            //     console.log("l-1373", selectedStartDate);
            //     console.log("l-1374", selectedEndDate);
            // });


            jQuery(document).on('change', '.table_filter', function(e) {
                e.preventDefault();
                console.log("Filter changed");

                // Make sure your DataTable instance is properly referenced
                if (typeof table !== 'undefined') {
                    table.draw();
                } else {
                    console.warn('DataTable instance "table" not found.');
                }
                if (!$('#inquiryKanbanWrap').hasClass('d-none') && typeof loadInquiryKanban === 'function') {
                    loadInquiryKanban();
                }
            });
            $(document).on('change', '#select_all, input[name="checked_id[]"]', function() {
                let checkedValues = $('input[name="checked_id[]"]:checked').map(function() {
                    return $(this).val();
                }).get(); // Get array of values

                // Check if any checkbox is checked
                if (checkedValues.length > 0) {
                    $('#dropdownActions').show(); // or use .removeClass('d-none') if it's hidden with Bootstrap
                } else {
                    $('#dropdownActions').hide(); // or use .addClass('d-none')
                }

                // Set the values into the modal's hidden input
                $('#checked_ids').val(checkedValues.join(',')); // comma-separated
            });

            /** Assign Team Person to Customer - Start */
            $('#add_assign').click(function() {
                let formData = $('#assignToForm').serialize();

                $.ajax({
                    url: '<?php echo SITE_URL; ?>api/inquiry_assign_team_person.php',
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        console.log("response 1831", response);
                        if (response && response?.message) {
                            // alert(response?.message);
                            if (response?.statusCode == "200") {
                                toastr.success(response?.message, "Update");
                            } else {
                                toastr.error(response?.message, "Error");
                            }
                        }
                        // Full reset version
                        $('#assignToForm')[0].reset();
                        $('#assignToModal').modal('hide');
                        // Optionally reload or update your table/list
                        table.draw();
                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', error);
                        // alert('Something went wrong. Please try again.');
                        table.draw();
                    }
                });
            });
            /** Assign Team Person to Customer - End*/

            $('#delete_all').click(function() {
                var checkbox = $('.checkbox:checked');
                if (checkbox.length > 0) {
                    Swal.fire({
                        title: "Are you sure?",
                        text: "You won't be able to revert this!",
                        icon: "warning",
                        showCancelButton: true,
                        customClass: {
                            confirmButton: 'btn btn-primary w-xs me-2 mt-2',
                            cancelButton: 'btn btn-danger w-xs mt-2',
                        },
                        confirmButtonText: "Yes, delete it!",
                        buttonsStyling: false,
                        showCloseButton: true
                    }).then(function(result) {

                        if (result.isConfirmed) {

                            var checkbox_value = [];
                            $(checkbox).each(function() {
                                checkbox_value.push($(this).val());
                            });

                            $.ajax({
                                url: "ajax_all_delete.php",
                                method: "POST",
                                data: {
                                    inquiry_multiple_delete: 'inquiry_multiple_delete',
                                    checkbox_value: checkbox_value
                                },
                                success: function(response) {
                                    Swal.fire({
                                        title: "Deleted!",
                                        text: "Record Deleted Successfully!",
                                        icon: 'success',
                                        showCancelButton: false,
                                        customClass: {
                                            confirmButton: 'btn btn-success w-xs me-2 mt-2',
                                        },
                                        buttonsStyling: false,
                                        showCloseButton: false
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            window.location.href = "<?php echo $pageUrl; ?>";
                                        }
                                    });
                                }
                            });

                        } else {
                            window.location.href = "<?php echo $pageUrl; ?>";
                        }
                    });
                } else {
                    Swal.fire({
                        title: "Please!",
                        text: "Select at least one record!",
                        icon: "warning",
                        showCancelButton: false,
                        customClass: {
                            confirmButton: 'btn btn-primary w-xs me-2 mt-2',
                        },
                        buttonsStyling: false,
                        showCloseButton: true
                    });
                }
            });

            /*
            $('#convert_to_lead_all1').click(function() {
                var checkbox = $('.checkbox:checked');
                if (checkbox.length > 0) {
                    Swal.fire({
                        title: "Convert to Lead?",
                        text: "Are you sure you want to convert " + checkbox.length + " selected inquiry(ies) to lead(s)?",
                        icon: "question",
                        showCancelButton: true,
                        customClass: {
                            confirmButton: 'btn btn-primary w-xs me-2 mt-2',
                            cancelButton: 'btn btn-danger w-xs mt-2',
                        },
                        confirmButtonText: "Yes, convert it!",
                        cancelButtonText: "Cancel",
                        buttonsStyling: false,
                        showCloseButton: true
                    }).then(function(result) {

                        if (result.isConfirmed) {

                            var checkbox_value = [];
                            $(checkbox).each(function() {
                                checkbox_value.push($(this).val());
                            });

                            $.ajax({
                                url: "ajax/inquiry_ajax.php",
                                method: "POST",
                                data: {
                                    action: 'convert_multiple_to_lead',
                                    checkbox_value: checkbox_value
                                },
                                success: function(response) {
                                    var result = typeof response === 'string' ? JSON.parse(response) : response;
                                    if (result.statusCode == 200) {
                                        Swal.fire({
                                            title: "Converted!",
                                            text: result.message || "Inquiry(ies) converted to lead(s) successfully!",
                                            icon: 'success',
                                            showCancelButton: false,
                                            customClass: {
                                                confirmButton: 'btn btn-success w-xs me-2 mt-2',
                                            },
                                            buttonsStyling: false,
                                            showCloseButton: false
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                                window.location.href = "<?php echo $pageUrl; ?>?type=Lead";
                                            }
                                        });
                                    } else {
                                        Swal.fire({
                                            title: "Error!",
                                            text: result.message || "Failed to convert inquiry(ies) to lead(s).",
                                            icon: 'error',
                                            showCancelButton: false,
                                            customClass: {
                                                confirmButton: 'btn btn-danger w-xs me-2 mt-2',
                                            },
                                            buttonsStyling: false,
                                            showCloseButton: true
                                        });
                                    }
                                },
                                error: function(xhr, status, error) {
                                    Swal.fire({
                                        title: "Error!",
                                        text: "An error occurred while converting inquiry(ies) to lead(s).",
                                        icon: 'error',
                                        showCancelButton: false,
                                        customClass: {
                                            confirmButton: 'btn btn-danger w-xs me-2 mt-2',
                                        },
                                        buttonsStyling: false,
                                        showCloseButton: true
                                    });
                                }
                            });

                        }
                    });
                } else {
                    Swal.fire({
                        title: "Please!",
                        text: "Select Atleast One Records!",
                        icon: 'warning',
                        showCancelButton: false,
                        customClass: {
                            confirmButton: 'btn btn-danger w-xs me-2 mt-2',
                        },
                        buttonsStyling: false,
                        showCloseButton: false
                    })
                }
            });
            */
            
            $('#convert_to_lead_all').click(function() {
                var checkbox = $('.checkbox:checked');
                if (checkbox.length > 0) {
                    Swal.fire({
                        title: "Convert to Lead?",
                        text: "Are you sure you want to convert " + checkbox.length + " selected inquiry(ies) to lead(s)?",
                        icon: "question",
                        showCancelButton: true,
                        customClass: {
                            confirmButton: 'btn btn-primary w-xs me-2 mt-2',
                            cancelButton: 'btn btn-danger w-xs mt-2',
                        },
                        confirmButtonText: "Yes, convert it!",
                        cancelButtonText: "Cancel",
                        buttonsStyling: false,
                        showCloseButton: true
                    }).then(function(result) {

                        if (result.isConfirmed) {

                            var checkbox_value = [];
                            $(checkbox).each(function() {
                                checkbox_value.push($(this).val());
                            });

                            $.ajax({
                                url: "ajax/inquiry_ajax.php",
                                method: "POST",
                                data: {
                                    action: 'convert_multiple_to_lead',
                                    checkbox_value: checkbox_value
                                },
                                success: function(response) {
                                    var result = typeof response === 'string' ? JSON.parse(response) : response;
                                    if (result.statusCode == 200) {
                                        Swal.fire({
                                            title: "Converted!",
                                            text: result.message || "Inquiry(ies) converted to lead(s) successfully!",
                                            icon: 'success',
                                            showCancelButton: false,
                                            customClass: {
                                                confirmButton: 'btn btn-success w-xs me-2 mt-2',
                                            },
                                            buttonsStyling: false,
                                            showCloseButton: false
                                        }).then((result) => {
                                            if (result.isConfirmed) {
                                                window.location.href = "<?php echo $pageUrl; ?>?type=Lead";
                                            }
                                        });
                                    } else {
                                        Swal.fire({
                                            title: "Error!",
                                            text: result.message || "Failed to convert inquiry(ies) to lead(s).",
                                            icon: 'error',
                                            showCancelButton: false,
                                            customClass: {
                                                confirmButton: 'btn btn-danger w-xs me-2 mt-2',
                                            },
                                            buttonsStyling: false,
                                            showCloseButton: true
                                        });
                                    }
                                },
                                error: function(xhr, status, error) {
                                    Swal.fire({
                                        title: "Error!",
                                        text: "An error occurred while converting inquiry(ies) to lead(s).",
                                        icon: 'error',
                                        showCancelButton: false,
                                        customClass: {
                                            confirmButton: 'btn btn-danger w-xs me-2 mt-2',
                                        },
                                        buttonsStyling: false,
                                        showCloseButton: true
                                    });
                                }
                            });

                        }
                    });
                } else {
                    Swal.fire({
                        title: "Please!",
                        text: "Select at least one record!",
                        icon: 'warning',
                        showCancelButton: false,
                        customClass: {
                            confirmButton: 'btn btn-danger w-xs me-2 mt-2',
                        },
                        buttonsStyling: false,
                        showCloseButton: false
                    })
                }
            });


            $(document).on('change', '#company_id', function() {
                var company_id = $('#company_id').val();

                if (company_id == '') {
                    // toastr.error('Company is required!');
                    return;
                }

                $.ajax({
                    url: 'ajax/inquiry_ajax.php',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        action: 'get_company_wise_data',
                        company_id: company_id
                    },
                    success: function(response) {
                        $('#source_of_inquiry_id').html('');
                        $('#industry_type_id').html('');

                        $('#source_of_inquiry_id').append('<option value="">Select source of inquiry</option>');
                        $('#industry_type_id').append('<option value="">Select industry type</option>');

                        var source_of_inquiry_val = "<?= isset($row_edit->source_of_inquiry_id) ? $row_edit->source_of_inquiry_id : ''; ?>";
                        var industry_type_id_val = "<?= isset($row_edit->industry_type_id) ? $row_edit->industry_type_id : ''; ?>";
                        var inquiry_created_by_id_val = "<?= isset($row_edit->inquiry_created_by_id) ? $row_edit->inquiry_created_by_id : ''; ?>";

                        $.each(response.industry_type, function(index, value) {
                            $('#industry_type_id').append('<option value="' + value.id + '">' + value.industry_name + '</option>');
                        });
                        $('#industry_type_id').val(industry_type_id_val);

                        $.each(response.lead_source, function(index, value) {
                            $('#source_of_inquiry_id').append('<option value="' + value.id + '">' + value.name + '</option>');
                        });
                        $('#source_of_inquiry_id').val(source_of_inquiry_val);

                        $('#inquiry_created_by_id').html('');
                        $('#inquiry_created_by_id').append('<option value="">Select inquiry created by</option>');
                        $.each(response.team, function(index, value) {
                            $('#inquiry_created_by_id').append('<option value="' + value.id + '">' + value.team_person_type_name + '</option>');
                        });
                        $('#inquiry_created_by_id').val(inquiry_created_by_id_val);

                        $('#inquiry_assigned_to_id').html('');
                        $('#inquiry_assigned_to_id').append('<option value="">Select inquiry assigned to</option>');
                        var inquiry_assigned_to_id_val = "<?= isset($row_edit->inquiry_assigned_to_id) ? $row_edit->inquiry_assigned_to_id : ''; ?>";
                        $.each(response.team, function(index, value) {
                            $('#inquiry_assigned_to_id').append('<option value="' + value.id + '">' + value.team_person_type_name + '</option>');
                        });
                        $('#inquiry_assigned_to_id').val(inquiry_assigned_to_id_val);

                        $('#product_category_id').html('');
                        $('#product_category_id').append('<option value="">Select product category</option>');
                        $.each(response.product_category, function(index, value) {
                            $('#product_category_id').append('<option value="' + value.id + '">' + value.category_name + '</option>');
                        });

                        $('#product_id').html('');
                        $('#product_id').append('<option value="">Select Products Name</option>');
                    }
                });
            });
            $('#company_id').trigger('change');

            $(function() {
                var start = moment(); // Today
                var end = moment(); // Today

                $('#selected_date').daterangepicker({
                    autoUpdateInput: false, // Do NOT auto-fill on page load
                    locale: {
                        format: 'DD-MM-YYYY',
                        cancelLabel: 'Clear'
                    },
                    ranges: {
                        'Today': [moment(), moment()],
                        'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                        'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                        'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                        'This Month': [moment().startOf('month'), moment().endOf('month')],
                        'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                    }
                }, function(start, end) {
                    // When user selects a date
                    $('#selected_date').val(start.format('DD-MM-YYYY') + ' - ' + end.format('DD-MM-YYYY'));
                    $('#selectedStartDate').val(start.format('YYYY-MM-DD'));
                    $('#selectedEndDate').val(end.format('YYYY-MM-DD'));

                    if (typeof table !== 'undefined') {
                        table.draw(); // Refresh DataTable with new date filter     
                    }
                });

                // Clear filter when user clicks "Clear"
                $('#selected_date').on('cancel.daterangepicker', function(ev, picker) {
                    $(this).val('');
                    $('#selectedStartDate').val('');
                    $('#selectedEndDate').val('');
                    if (typeof table !== 'undefined') {
                        table.draw();
                    }
                });

                // 🔥 DO NOT set default values on page load
                $('#selected_date').val('');
                $('#selectedStartDate').val('');
                $('#selectedEndDate').val('');
            });


            // const selectedDate = "<?php // echo isset($_POST['selected_date']) ? $_POST['selected_date'] : ''; 
                                        ?>";

            // $('#selected_date').daterangepicker({
            // locale: {
            // format: 'DD-MM-YYYY'
            // },
            // autoApply: true,
            // showDropdowns: true,
            // minDate: moment().subtract(1, 'years'),
            // maxDate: moment().add(1, 'years'),
            // alwaysShowCalendars: true,
            // autoUpdateInput: false,
            // ranges: {
            // 'Today': [moment(), moment()],
            // 'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
            // 'Last 7 Days': [moment().subtract(6, 'days'), moment()],
            // 'Last 30 Days': [moment().subtract(29, 'days'), moment()],
            // 'This Month': [moment().startOf('month'), moment().endOf('month')],
            // 'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
            // }
            // });

            // if (selectedDate !== '') {
            // $('#selected_date').val(selectedDate);

            // const dates = selectedDate.split(' - ');
            // if (dates.length === 2) {
            // $('#selected_date').data('daterangepicker').setStartDate(dates[0]);
            // $('#selected_date').data('daterangepicker').setEndDate(dates[1]);
            // }
            // }

            // $('#selected_date').on('apply.daterangepicker', function(ev, picker) {
            // const value = picker.startDate.format('DD-MM-YYYY') + ' - ' + picker.endDate.format('DD-MM-YYYY');
            // $('#selected_date').val(value);
            // $('#selected_date_new').val(value);
            // });



        });
    </script>
    <!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/jquery.validation/1.19.5/jquery.validate.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script> -->

    <script>
        $(document).ready(function() {
            $('#customer_id').change(function() {
                var customer_id = $(this).val().trim();

                $.ajax({
                    url: "ajax/quotation.php",
                    type: "POST",
                    dataType: "json",
                    data: {
                        action: 'get_customer',
                        customer_id: customer_id
                    },
                    success: function(data) {
                        $('#person_name').val(data.name);
                        $('#phone').val(data.phone);
                        $('#state').val(data.state_name);
                        $('#state_id').val(data.state);
                        $('#address').val(data.address);
                        $('#gst_no').val(data.gst);
                        $('#ship_address').val(data.shippingAddress);
                        $('#bill_address').val(data.billingaddress);
                    }
                });
            });

            $(".nexttab1").click(function(e) {
                e.preventDefault();
                var currentStepValid = true;

                var customer_type_id = $('#customer_type_id').val().trim();
                var company_id = $('#company_id').val().trim();
                var customer_name = $('#customer_id').val().trim();
                var mobile = $('#mobile').val().trim();
                var whatsapp = $('#whatsapp_no').val().trim();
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

                if (whatsapp == '') {
                    currentStepValid = false;
                    toastr.error("Please fill whatsapp number!");
                }

                if (first_followup_status_id == '') {
                    currentStepValid = false;
                    toastr.error("Please select first followup status!");
                }

                if (currentStepValid) {
                    var nextTab = $(this).data("nexttab");
                    $("#" + nextTab).tab("show");
                }
            });

            $(".nexttab3").click(function(e) {
                e.preventDefault();
                var currentStepValid = true;

                var pincode = $('#pincode').val().trim();
                var email = $('#email').val().trim();
                var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                // if (email === '') {
                //     currentStepValid = false;
                //     toastr.error("Please fill email!");
                // } else

                if (!emailRegex.test(email)) {
                    currentStepValid = false;
                    toastr.error("Please enter a valid email address!");
                }

                // if (pincode === "") {
                //     currentStepValid = false;
                //     toastr.error("Please fill Pincode!");
                // }

                if (currentStepValid) {
                    var nextTab = $(this).data("nexttab");
                    $("#" + nextTab).tab("show");
                }
            });

            $(".nexttab5").click(function(e) {
                e.preventDefault();
                var currentStepValid = true;


                if (currentStepValid) {
                    var nextTab = $(this).data("nexttab");
                    $("#" + nextTab).tab("show");
                }
            });
        });
    </script>

    <?php // include("ajax/ajax_country_state_city.php"); 
    ?>

    <script>
        function loadStates(countryID, callback) {
            $.ajax({
                url: 'fetch_state.php',
                type: 'POST',
                data: {
                    country_id: countryID
                },
                success: function(res) {
                    $('#state_id').html(res).prop('disabled', false);
                    if (typeof callback === 'function') callback();
                }
            });
        }

        function loadCities(stateID, countryId, callback) {
            $.ajax({
                url: 'fetch_city.php',
                type: 'POST',
                data: {
                    state_id: stateID,
                    country_id: countryId,
                },
                success: function(res) {

                    $('#city_id').html(res).prop('disabled', false);
                    if (typeof callback === 'function') callback();
                }
            });
        }

        function loadRoutes(cityID, stateID, countryID, callback) {
            $.ajax({
                url: 'ajax/get_route.php',
                type: 'POST',
                data: {
                    city_id: cityID,
                    state_id: stateID,
                    country_id: countryID,
                },
                success: function(res) {
                    console.log('2033', res);
                    $('#route_id').html(res).prop('disabled', false);
                    if (typeof callback === 'function') callback();
                }
            });
        }
    </script>
    <script>
        $(document).ready(function() {
            $('#country_id').change(function() {
                var country_id = $(this).val();
                var company_id = $('#company_id').val();
                var db_state_id = "<?php echo isset($row_edit->state_id) ? $row_edit->state_id : ''; ?>";
                // console.log("L-1745", db_state_id);
                var state_id = $("#state_id").attr('data-default');


                // Reset state and city dropdowns
                $('#state_id').html('<option value="">Select State</option>').prop('disabled', true);
                $('#city_id').html('<option value="">Select City</option>').prop('disabled', true);

                if (country_id != '') {
                    $.ajax({
                        url: 'fetch_state.php',
                        type: 'POST',
                        data: {
                            country_id: country_id,
                            company_id: company_id
                        },
                        success: function(response) {
                            $('#state_id').html(response);
                            $('#state_id').val(db_state_id);
                            $('#state_id').prop('disabled', false); // Enable state dropdown after loading
                            if (db_state_id != '') {
                                $('#state_id').trigger('change');
                            }
                        }
                    });
                }
            });
            $('#country_id').trigger('change');


            $('#state_id').change(function() {
                var state_id = $(this).val();
                var country_id = $('#country_id').val();
                var company_id = $('#company_id').val();
                var db_city_id = "<?php echo isset($row_edit->city_id) ? $row_edit->city_id : ''; ?>";

                // Reset city dropdown
                $('#city_id').html('<option value="">Select City</option>').prop('disabled', true);

                if (state_id != '') {
                    $.ajax({
                        url: 'fetch_city.php',
                        type: 'POST',
                        data: {
                            state_id: state_id,
                            country_id: country_id,
                            company_id: company_id
                        },
                        success: function(response) {
                            $('#city_id').html(response);
                            $('#city_id').prop('disabled', false);
                            $('#city_id').val(db_city_id);
                            if (db_city_id != '') {
                                $('#city_id').trigger('change');
                            }
                        }
                    });
                }
            });

            $('#city_id').change(function() {
                var state_id = $('#state_id').val();
                var country_id = $('#country_id').val();
                var company_id = $('#company_id').val();
                var city_id = $('#city_id').val();
                var db_route_id = "<?php echo isset($row_edit->route_id) ? $row_edit->route_id : ''; ?>";

                // Reset route dropdown
                $('#route_id').html('<option value="">Select Route</option>').prop('disabled', true);

                if (state_id != '') {
                    $.ajax({
                        url: 'ajax/get_route.php',
                        type: 'POST',
                        data: {
                            city_id: city_id,
                            state_id: state_id,
                            country_id: country_id,
                            company_id: company_id
                        },
                        success: function(response) {
                            $('#route_id').html(response);
                            $('#route_id').prop('disabled', false);
                            if (db_route_id != '') {
                                $('#route_id').val(db_route_id);
                            }
                        }
                    });
                }
            });
        });

        $('#form_submit').click(function(e) {
            e.preventDefault();
            var isValid = true;
            // Loop through all required fields
            $('label:has(span[style*="color: red;"])').each(function() {
                var inputField = $(this).closest('.col-md-3').find('input, select, textarea');

                inputField.each(function() {
                    var value = $(this).val().trim();
                    var fieldName = $(this).closest('.col-md-3').find('label').text().replace('*', '').trim();

                    if (value === '') {
                        toastr.error(fieldName + ' is required!');
                        $(this).addClass('is-invalid');
                        isValid = false;
                    }
                });
            });

            // GST validation — run only once
            var gst_no = $("#gst_no").val().trim();
            if (gst_no !== "") {
                var gstRegex = /^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/;
                if (!gstRegex.test(gst_no)) {
                    toastr.error('Invalid GST No format!');
                    $('#gst_no').addClass('is-invalid');
                    isValid = false;
                }
            }


            if (isValid == true) {
                var formdata = new FormData($('#validationForm')[0]);
                var edit_id = $('#id').val();
                var mode = $('#mode').val();

                if (mode == 'convert_to_lead') {
                    formdata.append('action', 'convert_to_lead');
                } else if (edit_id != '') {
                    formdata.append('action', 'edit_inquiry');
                } else {
                    formdata.append('action', 'add_inquiry');

                }

                $('#validationForm').find(':disabled').each(function() {
                    $(this).prop('disabled', false);
                    formdata.append($(this).attr('name'), $(this).val());
                    $(this).prop('disabled', true);
                });

                $('#form_submit').prop('disabled', true);
                $.ajax({
                    url: 'ajax/inquiry_ajax.php',
                    type: 'POST',
                    data: formdata,
                    dataType: 'json',
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.statusCode == 200) {
                            toastr.success(response.message);
                            var type = response.type || "<?php echo $type; ?>";
                            setTimeout(function() {
                                window.location.href = "<?php echo $pageUrl; ?>?type=" + type;
                            }, 1000);
                        } else {
                            toastr.error(response.message || 'Something went wrong, please try again.');
                            $('#form_submit').prop('disabled', false);
                        }
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                        toastr.error('Server error while saving. Please try again.');
                        $('#form_submit').prop('disabled', false);
                    }
                });
            }
        });

        function deleteInquiry(inquiryId) {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                customClass: {
                    confirmButton: 'btn btn-primary w-xs me-2 mt-2',
                    cancelButton: 'btn btn-danger w-xs mt-2',
                },
                confirmButtonText: "Yes, delete it!",
                buttonsStyling: false,
                showCloseButton: true
            }).then(function(result) {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "ajax/inquiry_ajax.php",
                        method: "POST",
                        data: {
                            action: 'delete_inquiry',
                            inquiry_id: inquiryId
                        },
                        dataType: "json",
                        success: function(response) {
                            toastr.success(response.message);
                            setTimeout(function() {
                                window.location.href = "<?php echo $pageUrl; ?>";
                            }, 1000);
                        }
                    });
                }
            });
        }

        $('#product_category_id').change(function() {
            var productCategoryId = $(this).val();
            if (productCategoryId != '') {
                $.ajax({
                    url: 'ajax/inquiry_ajax.php',
                    type: 'POST',
                    data: {
                        action: 'get_products',
                        product_category_id: productCategoryId
                    },
                    dataType: 'text',
                    success: function(response) {
                        $('#product_id').html(response);
                    }
                });
            } else {
                $('#product_id').html('<option value="">Select Product</option>');
            }
        });

        $('#add_product').click(function() {
            var product_category_id = $('#product_category_id').val();
            var product_price_id = $('#product_id').val();
            var product_id = $('#product_id option:selected').data('product_id');
            var quantity = $('#quantity').val();
            var remark = $('#remark').val();

            if (product_category_id != '' && product_id != '') {
                var product_name = $('#product_id option:selected').text();
                var product_category_name = $('#product_category_id option:selected').text();
                var tr = `
                <tr>
                    <input type="hidden" name="product_id[]" value="` + product_id + `">
                    <input type="hidden" name="product_price_id[]" value="` + product_price_id + `">
                    <input type="hidden" name="product_category_id[]" value="` + product_category_id + `">
                    <input type="hidden" name="quantity[]" value="` + quantity + `">
                    <input type="hidden" name="remark[]" value="` + remark + `">
                    
                    <td>` + product_category_name + '-' + product_name + `</td>
                    <td>` + quantity + `</td>
                    <td>` + remark + `</td>
                    <td>
                        <button type="button" class="btn btn-danger btn-sm" onclick="removeProduct(this)">Remove</button>
                    </td>
                </tr>
            `;
                $('#product_table tbody').append(tr);
                $('#product_category_id').val('');
                $('#product_id').val('');
                $('#quantity').val('');
                $('#remark').val('');
            }
        });

        function removeProduct(button) {
            const row = button.closest("tr");
            row.remove();
        }

        $('#add_followup').click(function() {
            var company_id = $('#company_id').val();
            var followup_reminder_date = $('#followup_reminder_date').val();
            var followup_remark = $('#followup_remark').val();
            var followup_through = $('#followup_through').val();
            var followup_status_id = $('#followup_status_id').val();
            var isValid = true;

            if (company_id == '') {
                toastr.error('Company is required!');
                isValid = false;
            }

            if (followup_reminder_date == '') {
                toastr.error('Follow-up Reminder Date is required!');
                isValid = false;
            }

            if (followup_remark == '') {
                toastr.error('Follow-up Remark is required!');
                isValid = false;
            }

            if (followup_through == '') {
                toastr.error('Follow-up Through is required!');
                isValid = false;
            }

            // if (followup_status_id == '') {
            //     toastr.error('Follow-up Status is required!');
            //     isValid = false;
            // }

            if (isValid == true) {
                $('#add_followup').prop('disabled', true);
                var formdata = new FormData($('#followupForm')[0]);
                var mode = $('#mode').val();
                var follow_up_type = $('#follow_up_type').val()
                formdata.append('action', 'add_followup');

                $('#followupForm').find(':disabled').each(function() {
                    $(this).prop('disabled', false);
                    formdata.append($(this).attr('name'), $(this).val());
                    $(this).prop('disabled', true);
                });

                $.ajax({
                    url: 'ajax/followup_ajax.php',
                    type: 'POST',
                    data: formdata,
                    dataType: 'json',
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.statusCode == 200) {
                            toastr.success(response.message);
                        } else {
                            toastr.error(response.message);
                        }
                        setTimeout(function() {
                            if (follow_up_type == "Inquiry") {
                                window.location.href = "<?php echo $pageUrl . "?type=Inquiry"; ?>";
                            } else if (follow_up_type == "Lead") {
                                window.location.href = "<?php echo $pageUrl . "?type=Lead"; ?>";
                            }
                        }, 1000);
                    }
                });
            }
        });

        function addFollowup(inquiryId) {
            $('#inquiry_id').val(inquiryId);
            $('#addFollowupModal').modal('show');
        }

        function openFollowupHistory(inquiryId) {
            $('#followupHistoryModalBody').html('<div class="text-center py-4 text-muted">Loading...</div>');
            $('#followupHistoryModal').modal('show');
            $.ajax({
                url: 'fetch_followup_by_inquiry.php',
                type: 'POST',
                data: {
                    inquiry_id: inquiryId,
                    history_only: 1
                },
                success: function(response) {
                    $('#followupHistoryModalBody').html(response);
                },
                error: function() {
                    $('#followupHistoryModalBody').html('<p class="text-danger mb-0">Unable to load follow-up history.</p>');
                }
            });
        }

        $(document).on('click', '.open-followup-modal', function(e) {
            e.preventDefault();
            var inquiryId = $(this).data('inquiry-id');
            if (inquiryId) {
                openFollowupHistory(inquiryId);
            }
        });

        function getInquiryFilterData() {
            return {
                callFrom: 'web',
                action: 'kanban',
                company_id: "<?php echo COMPANY_ID; ?>",
                type: "<?php echo $type; ?>",
                followup_status_id: $("#followup_status_id").val(),
                lead_source_id: $("#lead_source_id").val(),
                team_person_id: $("#team_person_id").val(),
                inquiry_assigned_to: $("#inquiry_assigned_to").val(),
                country_id: $("#country_id").val(),
                state_id: $("#state_id").val(),
                city_id: $("#city_id").val(),
                selectedStartDate: $('#selectedStartDate').val(),
                selectedEndDate: $('#selectedEndDate').val(),
                filter_inquiry_no: $("#filter_inquiry_no").val(),
                filter_customer_name: $("#filter_customer_name").val(),
                filter_person_name: $("#filter_person_name").val(),
                filter_mobile_no: $("#filter_mobile_no").val(),
                filter_email: $("#filter_email").val()
            };
        }

        function renderInquiryKanban(payload) {
            var columns = payload.columns || [];
            var cards = payload.data || [];
            var board = $('#inquiryKanbanBoard');
            board.empty();

            if (!columns.length) {
                board.html('<div class="text-center text-muted py-5">No follow-up statuses found.</div>');
                return;
            }

            columns.forEach(function(col) {
                var colCards = cards.filter(function(card) {
                    return Number(card.status_id) === Number(col.id);
                });
                var cardsHtml = '';
                if (!colCards.length) {
                    cardsHtml = '<div class="inquiry-kanban-empty">No records</div>';
                } else {
                    colCards.forEach(function(card) {
                        cardsHtml += `
                            <div class="inquiry-kanban-card" data-inquiry-id="${card.id}">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                    <a href="<?php echo $pageUrl; ?>?type=<?php echo urlencode($type); ?>&mode=view&id=${card.id}" class="fw-semibold text-decoration-none">${card.inquiry_no || '-'}</a>
                                    <button type="button" class="btn btn-sm btn-soft-primary open-followup-modal" data-inquiry-id="${card.id}" title="Follow-up History">
                                        <i class="ri-history-line"></i>
                                    </button>
                                </div>
                                <div class="small mb-1"><strong>${card.customer_name || '-'}</strong></div>
                                <div class="small text-muted mb-1">${card.person_name || '-'} | ${card.mobile || '-'}</div>
                                <div class="small text-muted mb-1">Assign: ${card.assigned_to || '-'}</div>
                                <div class="small text-muted">${card.inquiry_date || ''}</div>
                                ${card.requirement ? `<div class="small mt-2 text-secondary">${card.requirement}</div>` : ''}
                            </div>
                        `;
                    });
                }

                board.append(`
                    <div class="inquiry-kanban-column">
                        <div class="inquiry-kanban-column-header" style="border-top-color:${col.color};">
                            <span>${col.name}</span>
                            <span class="badge bg-secondary-subtle text-secondary">${colCards.length}</span>
                        </div>
                        <div class="inquiry-kanban-column-body">${cardsHtml}</div>
                    </div>
                `);
            });
        }

        function loadInquiryKanban() {
            $('#inquiryKanbanBoard').html('<div class="text-center text-muted py-5 w-100">Loading kanban...</div>');
            $.ajax({
                url: site_url + 'ajax/inquiry_ajax.php',
                type: 'POST',
                dataType: 'json',
                data: getInquiryFilterData(),
                success: function(response) {
                    if (response && response.statusCode == '200') {
                        renderInquiryKanban(response);
                    } else {
                        $('#inquiryKanbanBoard').html('<div class="text-center text-muted py-5 w-100">' + ((response && response.message) ? response.message : 'No records found') + '</div>');
                    }
                },
                error: function() {
                    $('#inquiryKanbanBoard').html('<div class="text-center text-danger py-5 w-100">Unable to load kanban view.</div>');
                }
            });
        }

        function setInquiryViewMode(mode) {
            if (mode === 'kanban') {
                $('#inquiryGridWrap').addClass('d-none');
                $('#inquiryKanbanWrap').removeClass('d-none');
                $('#btnKanbanView').removeClass('btn-outline-primary').addClass('btn-primary');
                $('#btnGridView').removeClass('btn-primary').addClass('btn-outline-primary');
                loadInquiryKanban();
                localStorage.setItem('inquiry_view_mode_<?php echo $type; ?>', 'kanban');
            } else {
                $('#inquiryKanbanWrap').addClass('d-none');
                $('#inquiryGridWrap').removeClass('d-none');
                $('#btnGridView').removeClass('btn-outline-primary').addClass('btn-primary');
                $('#btnKanbanView').removeClass('btn-primary').addClass('btn-outline-primary');
                localStorage.setItem('inquiry_view_mode_<?php echo $type; ?>', 'grid');
                if ($.fn.DataTable.isDataTable('#inquiry_table')) {
                    $('#inquiry_table').DataTable().columns.adjust();
                }
            }
        }

        $('#btnGridView').on('click', function() {
            setInquiryViewMode('grid');
        });
        $('#btnKanbanView').on('click', function() {
            setInquiryViewMode('kanban');
        });

        var savedInquiryView = localStorage.getItem('inquiry_view_mode_<?php echo $type; ?>') || 'grid';
        if (savedInquiryView === 'kanban') {
            setInquiryViewMode('kanban');
        }
    </script>

    <style>
        .inquiry-kanban-board {
            display: flex;
            gap: 14px;
            overflow-x: auto;
            padding-bottom: 8px;
            min-height: 420px;
            align-items: flex-start;
        }
        .inquiry-kanban-column {
            min-width: 280px;
            max-width: 300px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            display: flex;
            flex-direction: column;
            max-height: 70vh;
        }
        .inquiry-kanban-column-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            padding: 12px 14px;
            font-weight: 600;
            border-top: 4px solid #6366f1;
            border-bottom: 1px solid #e2e8f0;
            background: #fff;
            border-radius: 12px 12px 0 0;
            position: sticky;
            top: 0;
            z-index: 1;
        }
        .inquiry-kanban-column-body {
            padding: 10px;
            overflow-y: auto;
        }
        .inquiry-kanban-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px;
            margin-bottom: 10px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }
        .inquiry-kanban-card:hover {
            border-color: #cbd5e1;
        }
        .inquiry-kanban-empty {
            color: #94a3b8;
            font-size: 13px;
            text-align: center;
            padding: 18px 8px;
        }
        .btn-soft-primary {
            background: #eef2ff;
            color: #4338ca;
            border: none;
        }
    </style>

    <?php if (!empty($_SESSION['toastr_success'])) { ?>
        <script>
            toastr.success('Inquiry converted to lead successfully');
            setTimeout(function() {}, 1000);
        </script>
    <?php
        unset($_SESSION['toastr_success']);
    } ?>

    <script>
        document.getElementById('country_id').addEventListener('change', function() {
            var countryId = this.value;
            var stateSelect = document.getElementById('state_id');
            var citySelect = document.getElementById('city_id');

            // Clear existing options
            stateSelect.innerHTML = '<option value="">Select State</option>';
            citySelect.innerHTML = '<option value="">Select City</option>';

            if (countryId) {
                fetch('get_states.php?country_id=' + countryId)
                    .then(response => response.json())
                    .then(states => {
                        states.forEach(state => {
                            var option = document.createElement('option');
                            option.value = state.id;
                            option.textContent = state.state_name;
                            stateSelect.appendChild(option);
                        });
                    })
                    .catch(error => console.error('Error fetching states:', error));
            }
        });

        document.getElementById('state_id').addEventListener('change', function() {
            var stateId = this.value;
            var citySelect = document.getElementById('city_id');

            // Clear existing options
            citySelect.innerHTML = '<option value="">Select City</option>';

            if (stateId) {
                fetch('get_cities.php?state_id=' + stateId)
                    .then(response => response.json())
                    .then(cities => {
                        cities.forEach(city => {
                            var option = document.createElement('option');
                            option.value = city.id;
                            option.textContent = city.city_name;
                            citySelect.appendChild(option);
                        });
                    })
                    .catch(error => console.error('Error fetching cities:', error));
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>

    <!-- Daterangepicker JS -->
    <script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

    <script>
        function whatsapp_click(whatsapp_number) {
            var phoneNumber = '91' + whatsapp_number; // add country code, no + or spaces
            var message = 'Thank you for contact us.';
            var encodedMessage = encodeURIComponent(message);
            var whatsappURL = 'https://web.whatsapp.com/send?phone=' + phoneNumber + '&text=' + encodedMessage;

            window.open(whatsappURL, '_blank'); // opens in new tab 
        }

        function assignToModal() {
            let checkedValues = $('input[name="checked_id[]"]:checked').map(function() {
                return $(this).val();
            }).get(); // Get array of values
            if (checkedValues.length <= 0) {
                // alert("Customer Not Selected");
                toastr.error('Customer Not Selected');
                setTimeout(function() {}, 1000);
                return;
            }
            $('#inquiry_ids').val(checkedValues);
            $('#assignToModal').modal('show');
        }
    </script>

    <script>
        $(document).on('click', '.delete-single', function(e) {
            e.preventDefault(); // prevent link from navigating

            var deleteUrl = $(this).data('url');

            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete it!",
                cancelButtonText: "Cancel",
                customClass: {
                    confirmButton: 'btn btn-primary w-xs me-2 mt-2',
                    cancelButton: 'btn btn-danger w-xs mt-2',
                },
                buttonsStyling: false,
                showCloseButton: true
            }).then(function(result) {
                if (result.isConfirmed) {
                    window.location.href = deleteUrl;
                }
            });
        });
    </script>


</body>

</html>