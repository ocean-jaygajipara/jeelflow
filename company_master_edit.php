<?php
include('root/config.php');
$page_nm = "Company Master";
$pageUrl = "company_master.php";
$imageUrl1 = "image/company_master/";

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$company_id = $_GET['id'];

if ($company_id == '') {

    $_SESSION['message'] = "Company id is required";
    $_SESSION['message_type'] = "error";

    header("Location: company_master.php");
    exit;
}

$get_company_query = "SELECT * FROM company WHERE id = '" . $company_id . "'";
$company_result = $ai_db->aiGetQueryObj($get_company_query);

if (count($company_result) == 0) {

    $_SESSION['message'] = "Company not found";
    $_SESSION['message_type'] = "error";

    header("Location: company_master.php");
    exit;
}

$company = $company_result[0];

$get_plan_query = "SELECT * FROM plan_master WHERE status = '" . STATUS_ACTIVE . "' AND is_deleted = '" . IS_DELETED_NO . "'";
$all_plans = $ai_db->aiGetQueryObj($get_plan_query);

$get_country_query = "SELECT * FROM country WHERE status = '" . STATUS_ACTIVE . "'";
$all_countries = $ai_db->aiGetQueryObj($get_country_query);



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

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CKEditor 5 Classic Build -->

    <!-- jsvectormap css -->
    <?php include("include/css.php"); ?>

    <style>
        .error-border {
            border-color: var(--tb-form-invalid-border-color);
        }

        .hidden-form {
            display: none;
        }
    </style>
</head>

<body>

    <!-- Begin page -->
    <div id="layout-wrapper">

        <!-- ========== App Menu ========== -->
        <div class="app-menu navbar-menu">
            <!-- LOGO -->
            <div class="navbar-brand-box">
                <?php include("include/logo.php"); ?>
                <button type="button" class="btn btn-sm p-0 fs-3xl header-item float-end btn-vertical-sm-hover" id="vertical-hover">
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
                                        <button type="button" class="btn btn-sm px-0 fs-xl vertical-menu-btn topnav-hamburger border hamburger-icon" id="topnav-hamburger-icon">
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
                                        <li class="breadcrumb-item"><a href="company_master.php"><?php echo $page_nm; ?></a></li>
                                        <li class="breadcrumb-item active">Edit</li>
                                    </ol>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title mb-0"> <?php echo $page_nm; ?> </h4>
                            </div>
                            <div class="card-body">
                                <form action="company_master_save.php" method="post" id="company_form" enctype="multipart/form-data">
                                    <input type="hidden" name="company_id" value="<?php echo $company_id; ?>">
                                    <input type="hidden" name="action" value="edit">
                                    <!-- Nav tabs -->
                                    <ul class="nav nav-pills animation-nav nav-justified gap-2 mb-3" role="tablist">
                                        <li class="nav-item ">
                                            <a class="nav-link fw-medium active" data-bs-toggle="tab" href="#company-information" role="tab">
                                                Company Information
                                            </a>
                                        </li>
                                        <li class="nav-item ">
                                            <a class="nav-link fw-medium" data-bs-toggle="tab" href="#prefix-and-title-info" role="tab">
                                                Prefix and Title
                                            </a>
                                        </li>
                                        <li class="nav-item ">
                                            <a class="nav-link fw-medium" data-bs-toggle="tab" href="#product-related-settings" role="tab">
                                                Product Related Settings
                                            </a>
                                        </li>

                                        <li class="nav-item ">
                                            <a class="nav-link fw-medium" data-bs-toggle="tab" href="#integration-settings" role="tab">
                                                Thrid Party Integration
                                            </a>
                                        </li>

                                        <li class="nav-item ">
                                            <a class="nav-link fw-medium" data-bs-toggle="tab" href="#logo-upload-settings" role="tab">
                                                Image Setting
                                            </a>
                                        </li>
                                        <li class="nav-item ">
                                            <a class="nav-link fw-medium" data-bs-toggle="tab" href="#license-settings" role="tab">
                                                License Setting
                                            </a>
                                        </li>
                                        <li class="nav-item ">
                                            <a class="nav-link fw-medium" data-bs-toggle="tab" href="#general-settings" role="tab">
                                                General Setting
                                            </a>
                                        </li>
                                        <li class="nav-item ">
                                            <a class="nav-link fw-medium" data-bs-toggle="tab" href="#Inquiry-settings" role="tab">
                                                Inquiry,Visit,Attendance and Complain Settings
                                            </a>
                                        </li>
                                        <li class="nav-item ">
                                            <a class="nav-link fw-medium" data-bs-toggle="tab" href="#other-crud-settings" role="tab">
                                                Order Crud App Setting
                                            </a>
                                        </li>

                                    </ul>
                                    <div class="tab-content text-muted">
                                        <div class="tab-pane active" id="company-information" role="tabpanel">
                                            <div class="container-fluid">


                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label for="company_name" class="form-label">
                                                            Company Name <span style="color: red;">*</span>
                                                        </label>
                                                        <input type="text" class="form-control required" name="company_name" id="company_name" placeholder="Enter company name" value="<?php echo $company->company_name; ?>">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="gst" class="form-label">
                                                            GST
                                                        </label>
                                                        <input type="text" class="form-control" id="gst" placeholder="Enter GST number" name="gst_no" value="<?php echo $company->gst_no; ?>">
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label for="owner_name" class="form-label">
                                                            Contact Person <span style="color: red;">*</span>
                                                        </label>
                                                        <input type="text" class="form-control required" id="owner_name" placeholder="Enter contact person name" name="owner_name" value="<?php echo $company->owner_name; ?>">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="mobile_no" class="form-label">
                                                            Contact No <span style="color: red;">*</span>
                                                        </label>
                                                        <input type="text" class="form-control required" id="mobile_no" placeholder="Enter contact number" name="mobile_no" value="<?php echo $company->mobile_no; ?>">
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label for="pan_card_no" class="form-label">
                                                            Pan Card
                                                        </label>
                                                        <input type="text" class="form-control" id="pan_card_no" placeholder="Enter PAN card number" name="pan_card_no" value="<?php echo $company->pan_card_no; ?>">
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <div class="col-md-12">
                                                        <label for="bank_details" class="form-label">
                                                            Bank Details
                                                        </label>
                                                        <textarea name="bank_details" id="bank_details" class="form-control" rows="5"><?php echo $company->bank_details; ?></textarea>
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label for="billing_address" class="form-label">
                                                            Billing Address
                                                        </label>
                                                        <textarea name="billing_address" id="billing_address" class="form-control"><?php echo $company->billing_address; ?></textarea>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="shipping_address" class="form-label">
                                                            Shipping Address
                                                        </label>
                                                        <textarea name="shipping_address" id="shipping_address" class="form-control"><?php echo $company->shipping_address; ?></textarea>
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <div class="col-md-6 mb-3">
                                                        <label for="order_view_format" class="form-label">
                                                            Order View Format
                                                            <div class="form-text"></div>
                                                        </label>
                                                        <select id="order_view_format" class="form-select" name="order_view_format">
                                                            <!-- <option  disabled>Select View Format</option> -->
                                                            <option <?php if ($company->order_view_format == '1') echo 'selected'; ?> value="1">V1</option>
                                                            <option <?php if ($company->order_view_format == '2') echo 'selected'; ?> value="2">V2</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6 mb-3">
                                                        <label for="quotation_view_format" class="form-label">
                                                            Quotation View Format
                                                            <div class="form-text"></div>
                                                        </label>
                                                        <select id="quotation_view_format" class="form-select" name="quotation_view_format">
                                                            <!-- <option   disabled>Select View Format</option> -->
                                                            <option <?php if ($company->quotation_view_format == '1') echo 'selected'; ?> value="1">V1</option>
                                                            <option <?php if ($company->quotation_view_format == '2') echo 'selected'; ?> value="2">V2</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <div class="col-md-6 mb-3">
                                                        <label for="invoice_view_format" class="form-label">
                                                            Invoice View Format
                                                            <div class="form-text"></div>
                                                        </label>
                                                        <select id="invoice_view_format" class="form-select" name="invoice_view_format">
                                                            <!-- <option  disabled>Select View Format</option> -->
                                                            <option <?php if ($company->invoice_view_format == '1') echo 'selected'; ?> value="1">V1</option>
                                                            <option <?php if ($company->invoice_view_format == '2') echo 'selected'; ?> value="2">V2</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6 mb-3">
                                                        <label for="purchase_order_view_format" class="form-label">
                                                            Purchase Order View Format
                                                            <div class="form-text"></div>
                                                        </label>
                                                        <select id="purchase_order_view_format" class="form-select" name="purchase_order_view_format">
                                                            <!-- <option  disabled>Select View Format</option> -->
                                                            <option <?php if ($company->purchase_order_view_format == '1') echo 'selected'; ?> value="1">V1</option>
                                                            <option <?php if ($company->purchase_order_view_format == '2') echo 'selected'; ?> value="2">V2</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <div class="col-md-6 mb-3">
                                                        <label for="dispatch_view_format" class="form-label">
                                                            Dispatch View Format
                                                            <div class="form-text"></div>
                                                        </label>
                                                        <select id="dispatch_view_format" class="form-select" name="dispatch_view_format">
                                                            <!-- <option  disabled>Select View Format</option> -->
                                                            <option <?php if ($company->dispatch_view_format == '1') echo 'selected'; ?> value="1">V1</option>
                                                            <option <?php if ($company->dispatch_view_format == '2') echo 'selected'; ?> value="2">V2</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6 mb-3">
                                                        <label for="inward_view_format" class="form-label">
                                                            Inward View Format
                                                            <div class="form-text"></div>
                                                        </label>
                                                        <select id="inward_view_format" class="form-select" name="inward_view_format">
                                                            <!-- <option  disabled>Select View Format</option> -->
                                                            <option <?php if ($company->inward_view_format == '1') echo 'selected'; ?> value="1">V1</option>
                                                            <option <?php if ($company->inward_view_format == '2') echo 'selected'; ?> value="2">V2</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <div class="col-md-6 mb-3">
                                                        <label for="account_effect" class="form-label">
                                                            Account Effect
                                                            <div class="form-text"></div>
                                                        </label>
                                                        <select id="account_effect" class="form-select" name="account_effect">
                                                            <!-- <option  disabled>Select Account Effect</option> -->
                                                            <option <?php if ($company->account_effect == '1') echo 'selected'; ?> value="1">By Invoice</option>
                                                            <option <?php if ($company->account_effect == '2') echo 'selected'; ?> value="2">By Payment</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6 mb-3">
                                                        <label for="qty_allow_option" class="form-label">
                                                            Qty Allow Option
                                                        </label>
                                                        <select id="qty_allow_option" class="form-select" name="qty_allow_option">
                                                            <!-- <option  disabled>Select Qty Option</option> -->
                                                            <option <?php if ($company->qty_allow_option == '1') echo 'selected'; ?> value="1">With Digit</option>
                                                            <option <?php if ($company->qty_allow_option == '2') echo 'selected'; ?> value="2">Without Digit</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="d-flex justify-content-between mt-3">
                                                    <div></div>
                                                    <div>
                                                        <a href="company_master.php" class="btn btn-warning" id="cancelBtn">Cancel</a>
                                                        <button type="button" class="btn btn-success clickNext" data-href="#prefix-and-title-info" id="companyNextBtn">Next</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="tab-content text-muted">
                                        <div class="tab-pane" id="prefix-and-title-info" role="tabpanel">
                                            <div class="container-fluid">

                                                <!-- Order -->
                                                <div class="row mb-3">
                                                    <div class="col-md-4">
                                                        <label class="form-label" for="order_prefix">
                                                            Order Prefix
                                                        </label>
                                                        <input type="text" class="form-control" id="order_prefix" name="order_prefix" value="<?php echo $company->order_prefix; ?>">
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="form-label" for="order_title">
                                                            Order Title
                                                        </label>
                                                        <input type="text" class="form-control" id="order_title" name="order_title" value="<?php echo $company->order_title; ?>">
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="form-label" for="order_view_color">
                                                            Order View Color
                                                        </label>
                                                        <input type="color" class="form-control form-control-color" id="order_view_color" name="order_view_color" style="width: 200px; height: 38px;" value="<?php echo $company->order_view_color; ?>">
                                                    </div>
                                                </div>

                                                <!-- Quotation -->
                                                <div class="row mb-3">
                                                    <div class="col-md-4">
                                                        <label class="form-label" for="quotation_prefix">Quotation Prefix</label>
                                                        <input type="text" class="form-control" id="quotation_prefix" name="quotation_prefix" value="<?php echo $company->quotation_prefix; ?>">
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="form-label">
                                                            Quotation Title
                                                        </label>
                                                        <input type="text" class="form-control" id="quotation_title" name="quotation_title" value="<?php echo $company->quotation_title; ?>">
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="form-label" for="quotation_view_color">Quotation View Color</label>
                                                        <input type="color" class="form-control form-control-color" id="quotation_view_color" name="quotation_view_color" style="width: 200px; height: 38px;" value="<?php echo $company->quotation_view_color; ?>">
                                                    </div>
                                                </div>

                                                <!-- Invoice -->
                                                <div class="row mb-3">
                                                    <div class="col-md-4">
                                                        <label class="form-label" for="invoice_prefix">Invoice Prefix </label>
                                                        <input type="text" class="form-control" id="invoice_prefix" name="invoice_prefix" value="<?php echo $company->invoice_prefix; ?>">
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="form-label">
                                                            Invoice Title
                                                        </label>
                                                        <input type="text" class="form-control" id="invoice_title" name="invoice_title" value="<?php echo $company->invoice_title; ?>">
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="form-label" for="invoice_view_color">Invoice View Color</label>
                                                        <input type="color" class="form-control form-control-color" style="width: 200px; height: 38px;" id="invoice_view_color" name="invoice_view_color" value="<?php echo $company->invoice_view_color; ?>">
                                                    </div>
                                                </div>

                                                <!-- Dispatch -->
                                                <div class="row mb-3">
                                                    <div class="col-md-4">
                                                        <label class="form-label" for="dispatch_prefix">Dispatch Prefix</label>
                                                        <input type="text" class="form-control" id="dispatch_prefix" name="dispatch_prefix" value="<?php echo $company->dispatch_prefix; ?>">
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="form-label" for="dispatch_title">
                                                            Dispatch Title
                                                        </label>
                                                        <input type="text" class="form-control" id="dispatch_title" name="dispatch_title" value="<?php echo $company->dispatch_title; ?>">
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="form-label" for="dispatch_view_color">Dispatch View Color</label>
                                                        <input type="color" class="form-control form-control-color" style="width: 200px; height: 38px;" id="dispatch_view_color" name="dispatch_view_color" value="<?php echo $company->dispatch_view_color; ?>">
                                                    </div>
                                                </div>

                                                <!-- Inward -->
                                                <div class="row mb-3">
                                                    <div class="col-md-4">
                                                        <label class="form-label" for="inward_prefix">Inward Prefix</label>
                                                        <input type="text" class="form-control" id="inward_prefix" name="inward_prefix" value="<?php echo $company->inward_prefix; ?>">
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="form-label" for="inward_title">Inward Title</label>
                                                        <input type="text" class="form-control" id="inward_title" name="inward_title" value="<?php echo $company->inward_title; ?>">
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="form-label" for="inward_view_color">Inward View Color</label>
                                                        <input type="color" class="form-control form-control-color" style="width: 200px; height: 38px;" id="inward_view_color" name="inward_view_color" value="<?php echo $company->inward_view_color; ?>">
                                                    </div>
                                                </div>

                                                <div class="d-flex justify-content-between mt-3">
                                                    <div></div>
                                                    <div>
                                                        <a href="company_master.php" class="btn btn-warning" id="cancelBtn">Cancel</a>
                                                        <button type="button" class="btn btn-secondary clickPrevious" data-href="#company-information">Previous</button>
                                                        <button type="button" class="btn btn-success clickNext" data-href="#product-related-settings">Next</button>
                                                    </div>
                                                </div>

                                            </div>

                                        </div>
                                    </div>
                                    <div class="tab-content text-muted">
                                        <div class="tab-pane" id="product-related-settings" role="tabpanel">
                                            <div class="container-fluid">

                                                <!-- First Row -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label" for="order_unit">Order Unit</label>
                                                        <select class="form-select required" id="order_unit" name="order_unit" data-parsley-required="true" data-parsley-required-message="Please select order unit" required>
                                                            <!-- <option value="" disabled>Select Order Unit</option> -->
                                                            <option value="1" <?php if ($company->order_unit == 1) echo 'selected'; ?>>Qty</option>
                                                            <option value="2" <?php if ($company->order_unit == 2) echo 'selected'; ?>>Kg</option>
                                                            <option value="3" <?php if ($company->order_unit == 3) echo 'selected'; ?>>Piece</option>
                                                            <!-- Add more options as required -->
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label class="form-label">
                                                            GST Appl
                                                        </label>
                                                        <select class="form-select required" id="gst_apply" name="gst_apply" data-parsley-required="true" data-parsley-required-message="Please select gst apply" required>
                                                            <!-- <option value="" disabled>Select GST Apply</option> -->
                                                            <option value="1" <?php if ($company->gst_apply == 1) echo 'selected'; ?>>Yes/ No (Option)</option>
                                                            <option value="2" <?php if ($company->gst_apply == 2) echo 'selected'; ?>>Yes</option>
                                                            <option value="3" <?php if ($company->gst_apply == 3) echo 'selected'; ?>>No</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Second Row -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label" for="inner_display_name">
                                                            Inner Display Name
                                                        </label>
                                                        <input type="text" class="form-control" id="inner_display_name" name="inner_display_name" value="<?php echo $company->inner_display_name; ?>">
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label class="form-label" for="outer_display_name">
                                                            Outer Display Name
                                                        </label>
                                                        <input type="text" class="form-control" id="outer_display_name" name="outer_display_name" value="<?php echo $company->outer_display_name; ?>">
                                                    </div>
                                                </div>

                                                <!-- Third Row -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label" for="product_show_in_app">
                                                            Product Show In App
                                                            <span style="color: red;"></span>
                                                        </label>
                                                        <select class="form-select required" id="product_show_in_app" name="product_show_in_app">
                                                            <option value="1" <?php if ($company->product_show_in_app == 1) echo 'selected'; ?>>Product Master</option>
                                                            <option value="2" <?php if ($company->product_show_in_app == 2) echo 'selected'; ?>>Product Category</option>
                                                            <!-- Add more options as required -->
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label class="form-label" for="is_stock_check">
                                                            Is Stock Check
                                                            <span style="color: red;"></span>
                                                        </label>
                                                        <select class="form-select required" id="is_stock_check" name="is_stock_check">
                                                            <option value="1" <?php if ($company->is_stock_check == 1) echo 'selected'; ?>>Yes</option>
                                                            <option value="2" <?php if ($company->is_stock_check == 2) echo 'selected'; ?>>No</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Fourth Row -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label" for="stock_check_by">
                                                            Stock Check By
                                                            <span style="color: red;"></span>
                                                        </label>
                                                        <select class="form-select" id="stock_check_by" name="stock_check_by">
                                                            <option value="1" <?php if ($company->stock_check_by == 1) echo 'selected'; ?>>Warehouse Wise</option>
                                                            <option value="2" <?php if ($company->stock_check_by == 2) echo 'selected'; ?>>Chain Wise</option>
                                                            <!-- Add more options as required -->
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="d-flex justify-content-between mt-3">
                                                    <div></div>
                                                    <div>
                                                        <a href="company_master.php" class="btn btn-warning" id="cancelBtn">Cancel</a>
                                                        <button type="button" class="btn btn-secondary clickPrevious" data-href="#prefix-and-title-info">Previous</button>
                                                        <button type="button" class="btn btn-success clickNext" data-href="#customer-app-setting">Next</button>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="tab-content text-muted">
                                        <div class="tab-pane" id="integration-settings" role="tabpanel">
                                            <div class="container-fluid">

                                                <!-- India Mart Integration -->
                                                <h5 class="mb-3">India Mart Integration</h5>
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label" for="india_mart_place_type">India Mart Place Type</label>
                                                        <select class="form-select" id="india_mart_place_type" name="india_mart_place_type">
                                                            <option value="1" <?php echo $company->india_mart_place_type == '1' ? 'selected' : ''; ?>>Inquiry</option>
                                                            <option value="2" <?php echo $company->india_mart_place_type == '2' ? 'selected' : ''; ?>>Lead</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label" for="india_mart_api_key">Indiamart API Key</label>
                                                        <input type="text" class="form-control" placeholder="Enter Indiamart API Key" value="<?= $company->india_mart_api_key; ?>" name="india_mart_api_key">
                                                    </div>
                                                </div>

                                                <hr />

                                                <!-- Trade India Integration -->
                                                <h5 class="mb-3">Trade India Integration</h5>
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label" for="trade_india_place_type">Trade India Place Type</label>
                                                        <select class="form-select" id="trade_india_place_type" name="trade_india_place_type">
                                                            <option value="1" <?php echo $company->trade_india_place_type == '1' ? 'selected' : ''; ?>>Inquiry</option>
                                                            <option value="2" <?php echo $company->trade_india_place_type == '2' ? 'selected' : ''; ?>>Lead</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label" for="trade_india_user_id">Trade India User ID</label>
                                                        <textarea class="form-control" rows="1" placeholder="Trade India User ID" id="trade_india_user_id" name="trade_india_user_id"><?= $company->trade_india_user_id; ?></textarea>
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label" for="trade_india_profile_id">Trade India Profile ID</label>
                                                        <textarea class="form-control" rows="1" placeholder="Trade India Profile ID" id="trade_india_profile_id" name="trade_india_profile_id"><?= $company->trade_india_profile_id; ?></textarea>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label" for="trade_india_key">Trade India Key</label>
                                                        <textarea class="form-control" rows="1" placeholder="Trade India Key" id="trade_india_key" name="trade_india_key"><?= $company->trade_india_key; ?></textarea>
                                                    </div>
                                                </div>





                                                <div class="d-flex justify-content-between mt-3">
                                                    <div></div>
                                                    <div>
                                                        <a href="company_master.php" class="btn btn-warning" id="cancelBtn">Cancel</a>
                                                        <button type="button" class="btn btn-secondary clickPrevious" data-href="#customer-app-setting">Previous</button>
                                                        <button type="button" class="btn btn-success clickNext" data-href="#logo-upload-settings">Next</button>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-content text-muted">
                                        <div class="tab-pane" id="logo-upload-settings" role="tabpanel">
                                            <div class="container-fluid">

                                                <!-- First Row -->
                                                <div class="row mb-4">
                                                    <div class="col-md-6">
                                                        <label class="form-label">
                                                            Order / Quotation / Dispatch Header
                                                            <small class="text-muted">minimum image size 800 x 120</small>
                                                        </label>
                                                        <div class="border border-secondary rounded d-flex align-items-center justify-content-center" style="height: 150px; background-color: #f9f9f9;">
                                                            <input type="file" class="form-control" style="opacity: 0; position: absolute; height: 150px; width: 100%;" id="header_image" name="header_image" onchange="previewImage(event, 'headerImagePreview')" accept="image/*">
                                                            <p class="text-muted m-0">Drop in your image or click the box to add one!</p>
                                                        </div>
                                                        <!-- Image Preview Box -->
                                                        <div style="margin-top: 10px;">
                                                            <img id="headerImagePreview" src="<?php echo $company->header_image ? SITE_URL . 'image/company_master/' . $company->header_image : '#'; ?>" alt="Image Preview" style="display: <?php echo $company->header_image ? 'block' : 'none'; ?>; width: 300px;  object-fit: cover; border: 1px solid #ddd;" onerror="this.onerror=null; this.src=''; this.style.display='none';">
                                                            <input type="hidden" name="header_image_old" value="<?php echo $company->header_image; ?>">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label class="form-label">
                                                            Order / Quotation / Dispatch Footer
                                                            <small class="text-muted">minimum image size 800 x 100</small>
                                                        </label>
                                                        <div class="border border-secondary rounded d-flex align-items-center justify-content-center" style="height: 150px; background-color: #f9f9f9;">
                                                            <input type="file" class="form-control" style="opacity: 0; position: absolute; height: 150px; width: 100%;" id="footer_image" name="footer_image" onchange="previewImage(event, 'footerImagePreview')" accept="image/*">
                                                            <p class="text-muted m-0">Drop in your image or click the box to add one!</p>
                                                        </div>
                                                        <!-- Image Preview Box -->
                                                        <div style="margin-top: 10px;">
                                                            <img id="footerImagePreview" src="<?php echo $company->footer_image ? SITE_URL . 'image/company_master/' . $company->footer_image : '#'; ?>" alt="Image Preview" style="display: <?php echo $company->footer_image ? 'block' : 'none'; ?>; width: 300px;  object-fit: cover; border: 1px solid #ddd;" onerror="this.onerror=null; this.src=''; this.style.display='none';">
                                                            <input type="hidden" name="footer_image_old" value="<?php echo $company->footer_image; ?>">
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Second Row -->
                                                <div class="row mb-4">
                                                    <div class="col-md-6">
                                                        <label class="form-label">
                                                            Company Logo
                                                            <small class="text-muted">minimum image size 400 x 300</small>
                                                        </label>
                                                        <div class="border border-secondary rounded d-flex align-items-center justify-content-center" style="height: 150px; background-color: #f9f9f9;">
                                                            <input type="file" class="form-control" style="opacity: 0; position: absolute; height: 150px; width: 100%;" id="company_logo_image" name="company_logo_image" onchange="previewImage(event, 'companyLogoImagePreview')" accept="image/*">
                                                            <p class="text-muted m-0">Drop in your image or click the box to add one!</p>
                                                        </div>
                                                        <!-- Image Preview Box -->
                                                        <div style="margin-top: 10px;">
                                                            <img id="companyLogoImagePreview" src="<?php echo $company->company_logo_image ? SITE_URL . 'image/company_master/' . $company->company_logo_image : '#'; ?>" alt="Image Preview" style="display: <?php echo $company->company_logo_image ? 'block' : 'none'; ?>; width: 300px; object-fit: cover; border: 1px solid #ddd;" onerror="this.onerror=null; this.src=''; this.style.display='none';">
                                                            <input type="hidden" name="company_logo_image_old" value="<?php echo $company->company_logo_image; ?>">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label class="form-label">
                                                            App Logo
                                                            <small class="text-muted">minimum image size 512 x 512</small>
                                                        </label>
                                                        <div class="border border-secondary rounded d-flex align-items-center justify-content-center" style="height: 150px; background-color: #f9f9f9;">
                                                            <input type="file" class="form-control" style="opacity: 0; position: absolute; height: 150px; width: 100%;" id="app_logo_image" name="app_logo_image" onchange="previewImage(event, 'appLogoImagePreview')" accept="image/*">
                                                            <p class="text-muted m-0">Drop in your image or click the box to add one!</p>
                                                        </div>
                                                        <!-- Image Preview Box -->
                                                        <div style="margin-top: 10px;">
                                                            <img id="appLogoImagePreview" src="<?php echo $company->app_logo_image ? SITE_URL . 'image/company_master/' . $company->app_logo_image : '#'; ?>" alt="Image Preview" style="display: <?php echo $company->app_logo_image ? 'block' : 'none'; ?>; width: 300px; object-fit: cover; border: 1px solid #ddd;" onerror="this.onerror=null; this.src=''; this.style.display='none';">
                                                            <input type="hidden" name="app_logo_image_old" value="<?php echo $company->app_logo_image; ?>">
                                                        </div>
                                                    </div>

                                                </div>

                                                <div class="d-flex justify-content-between mt-3">
                                                    <div></div>
                                                    <div>
                                                        <a href="company_master.php" class="btn btn-warning" id="cancelBtn">Cancel</a>
                                                        <button type="button" class="btn btn-secondary clickPrevious" data-href="#integration-settings">Previous</button>
                                                        <button type="button" class="btn btn-success clickNext" data-href="#license-settings">Next</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-content text-muted">
                                        <div class="tab-pane" id="license-settings" role="tabpanel">
                                            <div class="container-fluid">
                                                <!-- First Row -->
                                                <div class="row mb-4">
                                                    <div class="col-md-6">
                                                        <label class="form-label" for="encrypted_key_panel">
                                                            Encrypted Key (Panel) <span style="color: red;">*</span>
                                                        </label>
                                                        <input type="text" class="form-control required" placeholder="Enter Encrypted Key" id="encrypted_key_panel" name="encrypted_key_panel" value="<?php echo $company->encrypted_key_panel; ?>">
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label class="form-label" for="licence_key_app">
                                                            Licence Key (App) <span style="color: red;" id="licence_key_app">*</span>
                                                        </label>
                                                        <input type="text" class="form-control required" placeholder="Enter Licence Key" id="licence_key_app" name="licence_key_app" value="<?php echo $company->licence_key_app; ?>">
                                                    </div>
                                                </div>

                                                <!-- Second Row -->
                                                <div class="row mb-4">
                                                    <div class="col-md-6">
                                                        <label class="form-label" for="app_main_url">
                                                            App Main URL <span style="color: red;">*</span>
                                                        </label>
                                                        <input type="url" class="form-control required" placeholder="Enter Main URL" id="app_main_url" name="app_main_url" value="<?php echo $company->app_main_url; ?>">
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label class="form-label" for="app_tracking_url">
                                                            App Tracking URL <span style="color: red;">*</span>
                                                        </label>
                                                        <input type="url" class="form-control required" placeholder="Enter Tracking URL" id="app_tracking_url" name="app_tracking_url" value="<?php echo $company->app_tracking_url; ?>">
                                                    </div>
                                                </div>

                                                <!-- Third Row -->
                                                <div class="row mb-4">
                                                    <div class="col-md-6">
                                                        <label class="form-label" for="sales_user_count">
                                                            Sales User Count
                                                        </label>
                                                        <input type="number" class="form-control" placeholder="Enter number of sales users" id="sales_user_count" name="sales_user_count" value="<?php echo $company->sales_user_count; ?>">
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label class="form-label">
                                                            Customer Count
                                                        </label>
                                                        <input type="number" class="form-control" placeholder="Enter number of customers" id="customer_count" name="customer_count" value="<?php echo $company->customer_count; ?>">
                                                    </div>
                                                </div>

                                                <!-- Fourth Row (Select Plan) -->
                                                <div class="row mb-4">
                                                    <div class="col-md-6">
                                                        <label class="form-label" for="plan_master_id">
                                                            Select Plan
                                                        </label>
                                                        <select class="form-select" id="plan_master_id" name="plan_master_id" disabled>
                                                            <option value="" disabled>Select Plan</option>
                                                            <?php foreach ($all_plans as $plan) { ?>
                                                                <option value="<?php echo $plan->id; ?>" <?php if ($company->plan_master_id == $plan->id) echo 'selected'; ?>>
                                                                    <?php echo $plan->name; ?>
                                                                </option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="d-flex justify-content-between mt-3">
                                                    <div></div>
                                                    <div>
                                                        <a href="company_master.php" class="btn btn-warning" id="cancelBtn">Cancel</a>
                                                        <button type="button" class="btn btn-secondary clickPrevious" data-href="#logo-upload-settings">Previous</button>
                                                        <button type="button" class="btn btn-success clickNext" data-href="#general-settings">Next</button>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="tab-content text-muted">
                                        <div class="tab-pane" id="general-settings" role="tabpanel">
                                            <div class="container-fluid">

                                                <!-- Row 1 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label for="company_sales_person">
                                                            How Many Company Select in Sales Person?
                                                        </label>
                                                        <select class="form-control" id="company_sales_person" name="company_sales_person">
                                                            <option value="1" <?php if ($company->company_sales_person == '1') echo 'selected'; ?>>Single</option>
                                                            <option value="2" <?php if ($company->company_sales_person == '2') echo 'selected'; ?>>Multiple</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label for="type_of_company_show">
                                                            Type Of Company Show Or Not
                                                            <span style="color: red;"></span>
                                                        </label>
                                                        <select class="form-control" id="type_of_company_show" name="type_of_company_show">
                                                            <option value="1" <?php if ($company->type_of_company_show == '1') echo 'selected'; ?>>Yes</option>
                                                            <option value="0" <?php if ($company->type_of_company_show == '0') echo 'selected'; ?>>No</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Row 2 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label>
                                                            Mobile Number Min/Max Length
                                                            <span style="color: red;"></span>
                                                        </label>
                                                        <div class="d-flex">
                                                            <input type="number" class="form-control mr-2" placeholder="Min Length" value="<?= $company->mobile_no_min_length ?>" id="mobile_no_min_length" name="mobile_no_min_length">
                                                            <input type="number" class="form-control ml-2" placeholder="Max Length" value="<?= $company->mobile_no_max_length ?>" id="mobile_no_max_length" name="mobile_no_max_length">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label>
                                                            Customer Color Show
                                                            <span style="color: red;"></span>
                                                        </label>
                                                        <select class="form-control" id="customer_color_show" name="customer_color_show">
                                                            <option value="0" <?php if ($company->customer_color_show == '0') echo 'selected'; ?>>No</option>
                                                            <option value="1" <?php if ($company->customer_color_show == '1') echo 'selected'; ?>>Yes</option>
                                                        </select>
                                                    </div>
                                                </div>


                                                <!-- Row 4 -->



                                                <!-- Row 6 -->


                                                <!-- Row 7 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label>Tax Type</label>
                                                        <select class="form-control" id="tax_type" name="tax_type">
                                                            <option value="1" <?php if ($company->tax_type == '1') echo 'selected'; ?>>Product Wise Tax</option>
                                                            <option value="2" <?php if ($company->tax_type == '2') echo 'selected'; ?>>Category Wise Tax</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label>
                                                            Service Form View Formate
                                                            <span style="color: red;"></span>
                                                        </label>
                                                        <select class="form-control" id="service_form_view_format" name="service_form_view_format">
                                                            <option value="2" <?php if ($company->service_form_view_format == '2') echo 'selected'; ?>>V2 (Steenolex)</option>
                                                            <option value="1" <?php if ($company->service_form_view_format == '1') echo 'selected'; ?>>V1 (Basic)</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Row 8 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label for="order_views_buttons_design_type">
                                                            Order Views Buttons Design Type
                                                            <span style="color: red;"></span>
                                                        </label>
                                                        <select class="form-control" id="order_views_buttons_design_type" name="order_views_buttons_design_type">
                                                            <option value="1" <?php if ($company->order_views_buttons_design_type == '1') echo 'selected'; ?>>Horizontally Buttons Design</option>
                                                            <option value="2" <?php if ($company->order_views_buttons_design_type == '2') echo 'selected'; ?>>Vertically Buttons Design</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label for="order_views_status_row_version">
                                                            Order Views Status Row Version
                                                            <span style="color: red;"></span>
                                                        </label>
                                                        <select class="form-control" id="order_views_status_row_version" name="order_views_status_row_version">
                                                            <option value="1" <?php if ($company->order_views_status_row_version == '1') echo 'selected'; ?>>Default</option>
                                                            <option value="2" <?php if ($company->order_views_status_row_version == '2') echo 'selected'; ?>>Custom Version 1</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Row 6 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label for="route_dialog_show">
                                                            Route Dialog Show Or Not
                                                            <span style="color: red;"></span>
                                                        </label>
                                                        <select class="form-control" id="route_dialog_show" name="route_dialog_show">
                                                            <option value="1" <?php if ($company->route_dialog_show == '1') echo 'selected'; ?>>Yes</option>
                                                            <option value="2" <?php if ($company->route_dialog_show == '2') echo 'selected'; ?>>No</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label>How to Assign Inquiry</label>
                                                        <select class="form-control" id="assign_inquiry" name="assign_inquiry">
                                                            <option value="1" <?php if ($company->assign_inquiry == '1') echo 'selected'; ?>>Manually Assign</option>
                                                            <option value="2" <?php if ($company->assign_inquiry == '2') echo 'selected'; ?>>Auto Assign</option>
                                                        </select>
                                                    </div>

                                                </div>
                                                <div class="row mb-3">


                                                    <div class="col-md-6">
                                                        <label>Default Country Selected</label>

                                                        <select class="form-control" id="country_id" name="country_id">
                                                            <?php
                                                            foreach ($all_countries as $country) {
                                                            ?>
                                                                <option value="<?php echo $country->id; ?>" <?php if ($company->country_id == $country->id) echo 'selected'; ?>>
                                                                    <?php echo $country->country_name; ?>
                                                                </option>
                                                            <?php
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>




                                                <div class="d-flex justify-content-between mt-3">
                                                    <div></div>
                                                    <div>
                                                        <a href="company_master.php" class="btn btn-warning" id="cancelBtn">Cancel</a>
                                                        <button type="button" class="btn btn-secondary clickPrevious" data-href="#license-settings">Previous</button>
                                                        <button type="button" class="btn btn-success clickNext" data-href="#Inquiry-settings">Next</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-content text-muted">
                                        <div class="tab-pane" id="Inquiry-settings" role="tabpanel">
                                            <div class="container-fluid">

                                                <!-- Row 1 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label for="app_to_do_list_image_attach_flag">
                                                            App To Do List Image Attach Flag
                                                            <span style="color: red;"></span>
                                                        </label>
                                                        <select class="form-control" id="app_to_do_list_image_attach_flag" name="app_to_do_list_image_attach_flag">
                                                            <option value="1" <?php if ($company->app_to_do_list_image_attach_flag == '1') echo 'selected'; ?>>Yes</option>
                                                            <option value="0" <?php if ($company->app_to_do_list_image_attach_flag == '0') echo 'selected'; ?>>No</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label for="attendance_image_mandatory_flag">
                                                            Attendance Image Mandatory Flag
                                                        </label>
                                                        <select class="form-control" id="attendance_image_mandatory_flag" name="attendance_image_mandatory_flag">
                                                            <option value="1" <?php if ($company->attendance_image_mandatory_flag == '1') echo 'selected'; ?>>Yes</option>
                                                            <option value="0" <?php if ($company->attendance_image_mandatory_flag == '0') echo 'selected'; ?>>No</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Row 2 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label for="visit_image_type">
                                                            Visit Image Type
                                                            <span style="color: red;"></span>
                                                        </label>
                                                        <select class="form-control" id="visit_image_type" name="visit_image_type">
                                                            <option <?php if ($company->visit_image_type == '1') echo 'selected'; ?> value="1">Single</option>
                                                            <option <?php if ($company->visit_image_type == '2') echo 'selected'; ?> value="2">Multiple</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label for="complain_image_type">
                                                            Complain Image Type
                                                            <span style="color: red;"></span>
                                                        </label>
                                                        <select class="form-control" id="complain_image_type" name="complain_image_type">
                                                            <option>Select Complain Image Type</option>
                                                            <option <?php if ($company->complain_image_type == '1') echo 'selected'; ?> value="1">Single</option>
                                                            <option <?php if ($company->complain_image_type == '2') echo 'selected'; ?> value="2">Multiple</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Row 3 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label for="visit_start_image_mandatory_flag">
                                                            Visit Start Image Mandatory Flag
                                                            <span style="color: red;"></span>
                                                        </label>
                                                        <select class="form-control" id="visit_start_image_mandatory_flag" name="visit_start_image_mandatory_flag">
                                                            <option <?php if ($company->visit_start_image_mandatory_flag == '1') echo 'selected'; ?> value="1">Yes</option>
                                                            <option <?php if ($company->visit_start_image_mandatory_flag == '0') echo 'selected'; ?> value="0">No</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label for="complain_start_image_mandatory_flag">
                                                            Complain Start Image Mandatory Flag
                                                            <span style="color: red;"></span>
                                                        </label>
                                                        <select class="form-control" id="complain_start_image_mandatory_flag" name="complain_start_image_mandatory_flag">
                                                            <option <?php if ($company->complain_start_image_mandatory_flag == '1') echo 'selected'; ?> value="1">Yes</option>
                                                            <option <?php if ($company->complain_start_image_mandatory_flag == '0') echo 'selected'; ?> value="0">No</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Row 4 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label for="visit_stop_image_mandatory_flag">
                                                            Visit Stop Image Mandatory Flag
                                                            <span style="color: red;"></span>
                                                        </label>
                                                        <select class="form-control" id="visit_stop_image_mandatory_flag" name="visit_stop_image_mandatory_flag">
                                                            <option <?php if ($company->visit_stop_image_mandatory_flag == '1') echo 'selected'; ?> value="1">Yes</option>
                                                            <option <?php if ($company->visit_stop_image_mandatory_flag == '0') echo 'selected'; ?> value="0">No</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label for="complain_stop_image_mandatory_flag">
                                                            Complain Stop Image Mandatory Flag
                                                            <span style="color: red;"></span>
                                                        </label>
                                                        <select class="form-control" id="complain_stop_image_mandatory_flag" name="complain_stop_image_mandatory_flag">
                                                            <option <?php if ($company->complain_stop_image_mandatory_flag == '1') echo 'selected'; ?> value="1">Yes</option>
                                                            <option <?php if ($company->complain_stop_image_mandatory_flag == '0') echo 'selected'; ?> value="0">No</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Row 5 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label for="inquiry_attachment_flag">
                                                            Inquiry Attachment Flag
                                                            <span style="color: red;"></span>
                                                        </label>
                                                        <select class="form-control" id="inquiry_attachment_flag" name="inquiry_attachment_flag">
                                                            <option <?php if ($company->inquiry_attachment_flag == '1') echo 'selected'; ?> value="1">Yes</option>
                                                            <option <?php if ($company->inquiry_attachment_flag == '0') echo 'selected'; ?> value="0">No</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label for="inquiry_attachment_mandatory_flag">
                                                            Inquiry Attachment Mandatory Flag
                                                            <span style="color: red;"></span>
                                                        </label>
                                                        <select class="form-control" id="inquiry_attachment_mandatory_flag" name="inquiry_attachment_mandatory_flag">
                                                            <option <?php if ($company->inquiry_attachment_mandatory_flag == '1') echo 'selected'; ?> value="1">Yes</option>
                                                            <option <?php if ($company->inquiry_attachment_mandatory_flag == '0') echo 'selected'; ?> value="0">No</option>
                                                        </select>
                                                    </div>
                                                </div>


                                                <!-- Row 6 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label for="visit_type">
                                                            Visit Type
                                                            <span style="color: red;"></span>
                                                        </label>
                                                        <select class="form-control" id="visit_type" name="visit_type">
                                                            <option <?php if ($company->visit_type == '1') echo 'selected'; ?> value="1">Quick Visit</option>
                                                            <option <?php if ($company->visit_type == '2') echo 'selected'; ?> value="2">Start/Stop Visit</option>
                                                        </select>
                                                    </div>


                                                </div>

                                                <div class="d-flex justify-content-between mt-3">
                                                    <div></div>
                                                    <div>
                                                        <a href="company_master.php" class="btn btn-warning" id="cancelBtn">Cancel</a>
                                                        <button type="button" class="btn btn-secondary clickPrevious" data-href="#general-settings">Previous</button>
                                                        <button type="button" class="btn btn-success clickNext" data-href="#other-crud-settings">Next</button>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="tab-content text-muted">
                                        <div class="tab-pane" id="other-crud-settings" role="tabpanel">
                                            <div class="container-fluid">

                                                <!-- Row 1 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label for="product_name_show">Product Name Show</label>
                                                        <select class="form-control" id="product_name_show" name="product_name_show">
                                                            <option <?php if ($company->product_name_show == '1') echo 'selected'; ?> value="1">Yes</option>
                                                            <option <?php if ($company->product_name_show == '0') echo 'selected'; ?> value="0">No</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="product_description_show">Product Description Show</label>
                                                        <select class="form-control" id="product_description_show" name="product_description_show">
                                                            <option <?php if ($company->product_description_show == '1') echo 'selected'; ?> value="1">Yes</option>
                                                            <option <?php if ($company->product_description_show == '0') echo 'selected'; ?> value="0">No</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Row 2 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label for="unit_show">Unit Show</label>
                                                        <select class="form-control" id="unit_show" name="unit_show">
                                                            <option <?php if ($company->unit_show == '1') echo 'selected'; ?> value="1">Yes</option>
                                                            <option <?php if ($company->unit_show == '0') echo 'selected'; ?> value="0">No</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="qty_show">Qty Show</label>
                                                        <select class="form-control" id="qty_show" name="qty_show">
                                                            <option <?php if ($company->qty_show == '1') echo 'selected'; ?> value="1">Yes</option>
                                                            <option <?php if ($company->qty_show == '0') echo 'selected'; ?> value="0">No</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Row 3 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label for="min_sell_price_show">Min Sell Price Show</label>
                                                        <select class="form-control" id="min_sell_price_show" name="min_sell_price_show">
                                                            <option <?php if ($company->min_sell_price_show == '1') echo 'selected'; ?> value="1">Yes</option>
                                                            <option <?php if ($company->min_sell_price_show == '0') echo 'selected'; ?> value="0">No</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="price_show">Price Show</label>
                                                        <select class="form-control" id="price_show" name="price_show">
                                                            <option <?php if ($company->price_show == '1') echo 'selected'; ?> value="1">Yes</option>
                                                            <option <?php if ($company->price_show == '0') echo 'selected'; ?> value="0">No</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Row 4 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label for="discount_flat_show">Discount Flat Show</label>
                                                        <select class="form-control" id="discount_flat_show" name="discount_flat_show">
                                                            <option <?php if ($company->discount_flat_show == '1') echo 'selected'; ?> value="1">Yes</option>
                                                            <option <?php if ($company->discount_flat_show == '0') echo 'selected'; ?> value="0">No</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="discount_show">Discount Show</label>
                                                        <select class="form-control" id="discount_show" name="discount_show">
                                                            <option <?php if ($company->discount_show == '1') echo 'selected'; ?> value="1">Yes</option>
                                                            <option <?php if ($company->discount_show == '0') echo 'selected'; ?> value="0">No</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Row 6 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label for="rate_show">Rate Show</label>
                                                        <select class="form-control" id="rate_show" name="rate_show">
                                                            <option <?php if ($company->rate_show == '1') echo 'selected'; ?> value="1">Yes</option>
                                                            <option <?php if ($company->rate_show == '0') echo 'selected'; ?> value="0">No</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="amount_show">Amount Show</label>
                                                        <select class="form-control" id="amount_show" name="amount_show">
                                                            <option <?php if ($company->amount_show == '1') echo 'selected'; ?> value="1">Yes</option>
                                                            <option <?php if ($company->amount_show == '0') echo 'selected'; ?> value="0">No</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Row 6 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label for="total_qty_show">Total Qty Show</label>
                                                        <select class="form-control" id="total_qty_show" name="total_qty_show">
                                                            <option <?php if ($company->total_qty_show == '1') echo 'selected'; ?> value="1">Yes</option>
                                                            <option <?php if ($company->total_qty_show == '0') echo 'selected'; ?> value="0">No</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="total_amount_show">Total Amount Show</label>
                                                        <select class="form-control" id="total_amount_show" name="total_amount_show">
                                                            <option <?php if ($company->total_amount_show == '1') echo 'selected'; ?> value="1">Yes</option>
                                                            <option <?php if ($company->total_amount_show == '0') echo 'selected'; ?> value="0">No</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Row 7 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label for="cash_discount_show">Cash Discount Show</label>
                                                        <select class="form-control" id="cash_discount_show" name="cash_discount_show">
                                                            <option <?php if ($company->cash_discount_show == '1') echo 'selected'; ?> value="1">Yes</option>
                                                            <option <?php if ($company->cash_discount_show == '0') echo 'selected'; ?> value="0">No</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="add_discount_show">Add Discount Show</label>
                                                        <select class="form-control" id="add_discount_show" name="add_discount_show">
                                                            <option <?php if ($company->add_discount_show == '1') echo 'selected'; ?> value="1">Yes</option>
                                                            <option <?php if ($company->add_discount_show == '0') echo 'selected'; ?> value="0">No</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Row 8 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label for="total_taxable_show">Total Taxable Show</label>
                                                        <select class="form-control" id="total_taxable_show" name="total_taxable_show">
                                                            <option <?php if ($company->total_taxable_show == '1') echo 'selected'; ?> value="1">Yes</option>
                                                            <option <?php if ($company->total_taxable_show == '0') echo 'selected'; ?> value="0">No</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="gst_show">GST Show</label>
                                                        <select class="form-control" id="gst_show" name="gst_show">
                                                            <option <?php if ($company->gst_show == '1') echo 'selected'; ?> value="1">Yes</option>
                                                            <option <?php if ($company->gst_show == '0') echo 'selected'; ?> value="0">No</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Row 9 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label for="tcs_show">TCS Show</label>
                                                        <select class="form-control" id="tcs_show" name="tcs_show">
                                                            <option <?php if ($company->tcs_show == '1') echo 'selected'; ?> value="1">Yes</option>
                                                            <option <?php if ($company->tcs_show == '0') echo 'selected'; ?> value="0">No</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="round_off_show">Round Off Show</label>
                                                        <select class="form-control" id="round_off_show" name="round_off_show">
                                                            <option <?php if ($company->round_off_show == '1') echo 'selected'; ?> value="1">Yes</option>
                                                            <option <?php if ($company->round_off_show == '0') echo 'selected'; ?> value="0">No</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Row 10 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label for="grand_total_show">Grand Total Show</label>
                                                        <select class="form-control" id="grand_total_show" name="grand_total_show">
                                                            <option <?php if ($company->grand_total_show == '1') echo 'selected'; ?> value="1">Yes</option>
                                                            <option <?php if ($company->grand_total_show == '0') echo 'selected'; ?> value="0">No</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="transport_charge_show">Transport Charge Show</label>
                                                        <select class="form-control" id="transport_charge_show" name="transport_charge_show">
                                                            <option <?php if ($company->transport_charge_show == '1') echo 'selected'; ?> value="1">Yes</option>
                                                            <option <?php if ($company->transport_charge_show == '0') echo 'selected'; ?> value="0">No</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Row 11 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label for="packing_charge_show">Packing Charge Show</label>
                                                        <select class="form-control" id="packing_charge_show" name="packing_charge_show">
                                                            <option <?php if ($company->packing_charge_show == '1') echo 'selected'; ?> value="1">Yes</option>
                                                            <option <?php if ($company->packing_charge_show == '0') echo 'selected'; ?> value="0">No</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="d-flex justify-content-between mt-3">
                                                    <div></div>
                                                    <div>
                                                        <button type="button" class="btn btn-secondary clickPrevious" data-href="#Inquiry-settings">Previous</button>
                                                        <button type="submit" class="btn btn-success">Submit</button>
                                                    </div>
                                                </div>

                                            </div>

                                        </div>
                                    </div>

                                    <!-- <div class="d-flex justify-content-between mt-3">
                                       
                                        <div>
                                            
                                            <button type="button" class="btn btn-primary">Submit</button>
                                        </div>

                                       
                                        <div>
                                        <button type="button" class="btn btn-warning">Cancel</button>
                                            <button type="button" class="btn btn-secondary" id="prevTab">Previous</button>
                                            <button type="button" class="btn btn-success" id="nextTab">Next</button>
                                        </div>
                                    </div> -->
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Page-content -->
                <?php include("include/footer.php"); ?>
            </div>
            <!-- end main content-->
        </div>
        <!-- JAVASCRIPT -->
        <?php include("include/js.php"); ?>
        <!-- <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script> -->



        <script>
            ClassicEditor
                .create(document.querySelector('#bank_details'))
                .catch(error => {
                    console.error(error);
                });

            ClassicEditor
                .create(document.querySelector('#billing_address'))
                .catch(error => {
                    console.error(error);
                });
            ClassicEditor
                .create(document.querySelector('#shipping_address'))
                .catch(error => {
                    console.error(error);
                });
            ClassicEditor
                .create(document.querySelector('#app_about_us_details'))
                .catch(error => {
                    console.error(error);
                });
        </script>



        <!-- Optional JS for Image Preview -->
        <script>
            function openTab(tabId) {
                $('.nav-link').removeClass('active'); // Remove active class from all tabs
                $('.tab-pane').removeClass('show active'); // Hide all tab content

                $('a[href="' + tabId + '"]').addClass('active'); // Activate the clicked tab
                $(tabId).addClass('show active'); // Show the corresponding tab content

                ///$("html, body").animate({ scrollTop: 0 }, "fast");

                $(window).scrollTop(0);
            }

            function previewImage(event, previewId) {
                const input = event.target;
                const preview = document.getElementById(previewId);
                const file = input.files[0];

                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                    }
                    reader.readAsDataURL(file);
                } else {
                    preview.src = '#';
                    preview.style.display = 'none';
                }
            }



            $(document).ready(function() {

                $(document).on("click", ".clickNext", function() {

                    var href = $(this).data('href');
                    openTab(href);
                });

                $(document).on("click", ".clickPrevious", function() {
                    var href = $(this).data('href');
                    openTab(href);
                });

                $(document).on("submit", "#company_form", function(e) {

                    let isValid = true;

                    //Loop through required fields
                    $(this).find("input.required").each(function() {
                        if (!$(this).val()) {
                            isValid = false;

                            let fieldName = $(this).attr("name").replace(/_/g, " "); // Replace underscores with spaces
                            toastr.error("the " + fieldName + " field is required!", "");
                            $(this).addClass("error-border");

                            e.preventDefault();
                        } else {
                            $(this).removeClass("error-border");
                        }
                    });

                    if (!isValid) {
                        // toastr.error("Form submission failed!", "Error");
                        return;
                    }

                    // Proceed with form submission
                    //this.submit();
                });
            });
        </script>


</body>

</html>c