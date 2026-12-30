<?php
include('root/config.php');
$page_nm = "Company Master";
$pageUrl = "company_master.php";
$imageUrl1 = "image/company_master/";

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$get_company_query = "SELECT * FROM company WHERE status = '" . STATUS_ACTIVE . "' AND is_deleted = '" . IS_DELETED_NO . "'";
$all_companies = $ai_db->aiGetQueryObj($get_company_query);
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
                                        <li class="breadcrumb-item active"><a href="company_master.php"><?php echo $page_nm; ?></a></li>
                                    </ol>
                                </div>

                            </div>
                        </div>
                    </div>
                    <?php if ($_REQUEST['mode'] != '') { ?>
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title mb-0"> <?php echo $page_nm; ?> </h4>
                                </div>
                                <div class="card-body">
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
                                                        <label for="companyName" class="form-label">
                                                            Company Name <span style="color: red;">*</span>
                                                        </label>
                                                        <input type="text" class="form-control" id="companyName" placeholder="Enter company name">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="gst" class="form-label">
                                                            GST
                                                        </label>
                                                        <input type="text" class="form-control" id="gst" placeholder="Enter GST number">
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label for="contactPerson" class="form-label">
                                                            Contact Person <span style="color: red;">*</span>
                                                        </label>
                                                        <input type="text" class="form-control" id="contactPerson" placeholder="Enter contact person name">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="contactNo" class="form-label">
                                                            Contact No <span style="color: red;">*</span>
                                                        </label>
                                                        <input type="text" class="form-control" id="contactNo" placeholder="Enter contact number">
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label for="panCard" class="form-label">
                                                            Pan Card
                                                        </label>
                                                        <input type="text" class="form-control" id="panCard" placeholder="Enter PAN card number">
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <div class="col-md-12">
                                                        <label for="bankDetails" class="form-label">
                                                            Bank Details
                                                        </label>
                                                        <textarea name="bankDetails" id="bankDetails" class="form-control"></textarea>
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label for="billingAddress" class="form-label">
                                                            Billing Address
                                                        </label>
                                                        <textarea name="billingAddress" id="billingAddress" class="form-control"></textarea>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label for="shippingAddress" class="form-label">
                                                            Shipping Address
                                                        </label>
                                                        <textarea name="shippingAddress" id="shippingAddress" class="form-control"></textarea>
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <div class="col-md-6 mb-3">
                                                        <label for="orderViewFormat" class="form-label">
                                                            Order View Format <span style="color: red;">*</span>
                                                            <div class="form-text"></div>
                                                        </label>
                                                        <select id="orderViewFormat" class="form-select">
                                                            <option selected disabled>Select View Format</option>
                                                            <option>V1</option>
                                                            <option>V2</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6 mb-3">
                                                        <label for="quotationViewFormat" class="form-label">
                                                            Quotation View Format <span style="color: red;">*</span>
                                                            <div class="form-text"></div>
                                                        </label>
                                                        <select id="quotationViewFormat" class="form-select">
                                                            <option selected disabled>Select View Format</option>
                                                            <option>V1</option>
                                                            <option>V2</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <div class="col-md-6 mb-3">
                                                        <label for="invoiceViewFormat" class="form-label">
                                                            Invoice View Format <span style="color: red;">*</span>
                                                            <div class="form-text"></div>
                                                        </label>
                                                        <select id="invoiceViewFormat" class="form-select">
                                                            <option selected disabled>Select View Format</option>
                                                            <option>V1</option>
                                                            <option>V2</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6 mb-3">
                                                        <label for="purchaseOrderViewFormat" class="form-label">
                                                            Purchase Order View Format <span style="color: red;">*</span>
                                                            <div class="form-text"></div>
                                                        </label>
                                                        <select id="purchaseOrderViewFormat" class="form-select">
                                                            <option selected disabled>Select View Format</option>
                                                            <option>V1</option>
                                                            <option>V2</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <div class="col-md-6 mb-3">
                                                        <label for="dispatchViewFormat" class="form-label">
                                                            Dispatch View Format
                                                            <div class="form-text"></div>
                                                        </label>
                                                        <select id="dispatchViewFormat" class="form-select">
                                                            <option selected disabled>Select View Format</option>
                                                            <option>V1</option>
                                                            <option>V2</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6 mb-3">
                                                        <label for="inwardViewFormat" class="form-label">
                                                            Inward View Format
                                                            <div class="form-text"></div>
                                                        </label>
                                                        <select id="inwardViewFormat" class="form-select">
                                                            <option selected disabled>Select View Format</option>
                                                            <option>V1</option>
                                                            <option>V2</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <div class="col-md-6 mb-3">
                                                        <label for="accountEffect" class="form-label">
                                                            Account Effect <span style="color: red;">*</span>
                                                            <div class="form-text"></div>
                                                        </label>
                                                        <select id="accountEffect" class="form-select">
                                                            <option selected disabled>Select Account Effect</option>
                                                            <option>By Invoice</option>
                                                            <option>By Payment</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6 mb-3">
                                                        <label for="qtyAllowOption" class="form-label">
                                                            Qty Allow Option <span style="color: red;">*</span>
                                                        </label>
                                                        <select id="qtyAllowOption" class="form-select">
                                                            <option selected disabled>Select Qty Option</option>
                                                            <option>Without Digit</option>
                                                            <option>With Digit</option>
                                                        </select>
                                                    </div>
                                                </div>



                                                <button type="submit" class="btn btn-primary">Submit</button>


                                            </div>
                                        </div>

                                    </div>
                                    <div class="tab-content text-muted">
                                        <div class="tab-pane" id="prefix-and-title-info" role="tabpanel">
                                            <div class="container-fluid">


                                                <!-- Order -->
                                                <div class="row mb-3">
                                                    <div class="col-md-4">
                                                        <label class="form-label">
                                                            Order Prefix <span style="color: red;">*</span>
                                                        </label>
                                                        <input type="text" class="form-control" value="ORD">
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="form-label">
                                                            Order Title <span style="color: red;">*</span>
                                                        </label>
                                                        <input type="text" class="form-control" value="Sales Order">
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="form-label">Order View Color</label>
                                                        <input type="color" class="form-control form-control-color" style="width: 200px; height: 38px;">
                                                    </div>
                                                </div>

                                                <!-- Quotation -->
                                                <div class="row mb-3">
                                                    <div class="col-md-4">
                                                        <label class="form-label">Quotation Prefix</label>
                                                        <input type="text" class="form-control" value="QUT">
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="form-label">
                                                            Quotation Title <span style="color: red;">*</span>
                                                        </label>
                                                        <input type="text" class="form-control" value="Quotation">
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="form-label">Quotation View Color</label>
                                                        <input type="color" class="form-control form-control-color" style="width: 200px; height: 38px;">
                                                    </div>
                                                </div>

                                                <!-- Invoice -->
                                                <div class="row mb-3">
                                                    <div class="col-md-4">
                                                        <label class="form-label">Invoice Prefix</label>
                                                        <input type="text" class="form-control" value="INV">
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="form-label">
                                                            Invoice Title <span style="color: red;">*</span>
                                                        </label>
                                                        <input type="text" class="form-control" value="Tax Invoice">
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="form-label">Invoice View Color</label>
                                                        <input type="color" class="form-control form-control-color" style="width: 200px; height: 38px;">
                                                    </div>
                                                </div>

                                                <!-- Dispatch -->
                                                <div class="row mb-3">
                                                    <div class="col-md-4">
                                                        <label class="form-label">Dispatch Prefix</label>
                                                        <input type="text" class="form-control" value="DIS">
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="form-label">
                                                            Dispatch Title <span style="color: red;">*</span>
                                                        </label>
                                                        <input type="text" class="form-control" value="Dispatch">
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="form-label">Dispatch View Color</label>
                                                        <input type="color" class="form-control form-control-color" style="width: 200px; height: 38px;">
                                                    </div>
                                                </div>

                                                <!-- Inward -->
                                                <div class="row mb-3">
                                                    <div class="col-md-4">
                                                        <label class="form-label">Inward Prefix</label>
                                                        <input type="text" class="form-control" value="IN">
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="form-label">Inward Title</label>
                                                        <input type="text" class="form-control" value="Inward">
                                                    </div>

                                                    <div class="col-md-4">
                                                        <label class="form-label">Inward View Color</label>
                                                        <input type="color" class="form-control form-control-color" style="width: 200px; height: 38px;">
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
                                                        <label class="form-label">
                                                            Order Unit <span style="color: red;">*</span>
                                                        </label>
                                                        <select class="form-select">
                                                            <option selected>Qty</option>
                                                            <option>Kg</option>
                                                            <option>Piece</option>
                                                            <!-- Add more options as required -->
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label class="form-label">
                                                            GST Apply <span style="color: red;">*</span>
                                                        </label>
                                                        <select class="form-select">
                                                            <option selected>Yes / No (Optional)</option>
                                                            <option>Yes</option>
                                                            <option>No</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Second Row -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label">
                                                            Inner Display Name
                                                        </label>
                                                        <input type="text" class="form-control" value="Bag">
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label class="form-label">
                                                            Outer Display Name
                                                        </label>
                                                        <input type="text" class="form-control" value="Box">
                                                    </div>
                                                </div>

                                                <!-- Third Row -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label">
                                                            Product Show In App
                                                            <span style="color: red;"></span>
                                                        </label>
                                                        <select class="form-select">
                                                            <option selected>Product Master</option>
                                                            <option>Product Category</option>
                                                            <!-- Add more options as required -->
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label class="form-label">
                                                            Is Stock Check
                                                            <span style="color: red;"></span>
                                                        </label>
                                                        <select class="form-select">
                                                            <option selected>Yes</option>
                                                            <option>No</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Fourth Row -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label">
                                                            Stock Check By
                                                            <span style="color: red;"></span>
                                                        </label>
                                                        <select class="form-select">
                                                            <option selected>Warehouse Wise</option>
                                                            <option>Chain Wise</option>
                                                            <!-- Add more options as required -->
                                                        </select>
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
                                                        <label class="form-label">India Mart Place Type</label>
                                                        <select class="form-select">
                                                            <option selected>Select India Mart Type</option>
                                                            <!-- Add more options here -->
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label">Indiamart API Key</label>
                                                        <input type="text" class="form-control" placeholder="Enter Indiamart API Key">
                                                    </div>
                                                </div>

                                                <hr />

                                                <!-- Trade India Integration -->
                                                <h5 class="mb-3">Trade India Integration</h5>
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label">Trade India Place Type</label>
                                                        <select class="form-select">
                                                            <option selected>Select Trade India Type</option>
                                                            <!-- Add more options here -->
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label">Trade India User ID</label>
                                                        <textarea class="form-control" rows="1" placeholder="Trade India User ID"></textarea>
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label">Trade India Profile ID</label>
                                                        <textarea class="form-control" rows="1" placeholder="Trade India Profile ID"></textarea>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label">Trade India Key</label>
                                                        <textarea class="form-control" rows="1" placeholder="Trade India Key"></textarea>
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
                                                            Order / Quotation / Dispatch Header <span style="color: red;">*</span>
                                                            <small class="text-muted">minimum image size 800 x 120</small>
                                                        </label>
                                                        <div class="border border-secondary rounded d-flex align-items-center justify-content-center" style="height: 150px; background-color: #f9f9f9;">
                                                            <input type="file" class="form-control" style="opacity: 0; position: absolute; height: 150px; width: 100%;">
                                                            <p class="text-muted m-0">Drop in your image or click the box to add one!</p>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label class="form-label">
                                                            Order / Quotation / Dispatch Footer <span style="color: red;">*</span>
                                                            <small class="text-muted">minimum image size 800 x 100</small>
                                                        </label>
                                                        <div class="border border-secondary rounded d-flex align-items-center justify-content-center" style="height: 150px; background-color: #f9f9f9;">
                                                            <input type="file" class="form-control" style="opacity: 0; position: absolute; height: 150px; width: 100%;">
                                                            <p class="text-muted m-0">Drop in your image or click the box to add one!</p>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Second Row -->
                                                <div class="row mb-4">
                                                    <div class="col-md-6">
                                                        <label class="form-label">
                                                            Company Logo <span style="color: red;">*</span>
                                                            <small class="text-muted">minimum image size 400 x 300</small>
                                                        </label>
                                                        <div class="border border-secondary rounded d-flex align-items-center justify-content-center" style="height: 150px; background-color: #f9f9f9;">
                                                            <input type="file" class="form-control" style="opacity: 0; position: absolute; height: 150px; width: 100%;">
                                                            <p class="text-muted m-0">Drop in your image or click the box to add one!</p>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label class="form-label">
                                                            App Logo <span style="color: red;">*</span>
                                                            <small class="text-muted">minimum image size 512 x 512</small>
                                                        </label>
                                                        <div class="border border-secondary rounded d-flex align-items-center justify-content-center" style="height: 150px; background-color: #f9f9f9;">
                                                            <input type="file" class="form-control" style="opacity: 0; position: absolute; height: 150px; width: 100%;">
                                                            <p class="text-muted m-0">Drop in your image or click the box to add one!</p>
                                                        </div>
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
                                                        <label class="form-label">
                                                            Encrypted Key (Panel) <span style="color: red;">*</span>
                                                        </label>
                                                        <input type="text" class="form-control" placeholder="Enter Encrypted Key">
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label class="form-label">
                                                            Licence Key (App) <span style="color: red;">*</span>
                                                        </label>
                                                        <input type="text" class="form-control" placeholder="Enter Licence Key">
                                                    </div>
                                                </div>

                                                <!-- Second Row -->
                                                <div class="row mb-4">
                                                    <div class="col-md-6">
                                                        <label class="form-label">
                                                            App Main URL <span style="color: red;">*</span>
                                                        </label>
                                                        <input type="url" class="form-control" placeholder="Enter Main URL">
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label class="form-label">
                                                            App Tracking URL <span style="color: red;">*</span>
                                                        </label>
                                                        <input type="url" class="form-control" placeholder="Enter Tracking URL">
                                                    </div>
                                                </div>

                                                <!-- Third Row -->
                                                <div class="row mb-4">
                                                    <div class="col-md-6">
                                                        <label class="form-label">
                                                            Sales User Count
                                                        </label>
                                                        <input type="number" class="form-control" placeholder="Enter number of sales users">
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label class="form-label">
                                                            Customer Count
                                                        </label>
                                                        <input type="number" class="form-control" placeholder="Enter number of customers">
                                                    </div>
                                                </div>

                                                <!-- Fourth Row (Select Plan) -->
                                                <div class="row mb-4">
                                                    <div class="col-md-6">
                                                        <label class="form-label">
                                                            Select Plan
                                                        </label>
                                                        <select class="form-select">
                                                            <option selected disabled>Select Plan</option>
                                                            <option>Basic Plan</option>
                                                            <option>Pro Plan</option>
                                                            <option>Enterprise Plan</option>
                                                        </select>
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
                                                        <label>
                                                            How Many Company Select in Sales Person?
                                                            <span style="color: red;">*</span>
                                                        </label>
                                                        <select class="form-control">
                                                            <option>Single</option>
                                                            <option>Multiple</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label>
                                                            Type Of Company Show Or Not
                                                            <span style="color: red;"></span>
                                                        </label>
                                                        <select class="form-control">
                                                            <option>Yes</option>
                                                            <option>No</option>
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
                                                            <input type="number" class="form-control mr-2" placeholder="Min Length" value="10">
                                                            <input type="number" class="form-control ml-2" placeholder="Max Length" value="10">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label>
                                                            Customer Color Show
                                                            <span style="color: red;"></span>
                                                        </label>
                                                        <select class="form-control">
                                                            <option>No</option>
                                                            <option>Yes</option>
                                                        </select>
                                                    </div>
                                                </div>


                                                <!-- Row 4 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label>How to Assign Inquiry</label>
                                                        <select class="form-control">
                                                            <option>Manually Assign</option>
                                                            <option>Auto Assign</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Row 5 -->

                                                <!-- Row 6 -->
                                                <div class="row mb-3">


                                                    <div class="col-md-6">
                                                        <label>Default Country Selected</label>
                                                        <input type="text" class="form-control" value="India">
                                                    </div>
                                                </div>

                                                <!-- Row 7 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label>Tax Type</label>
                                                        <select class="form-control">
                                                            <option>Product Wise Tax</option>
                                                            <option>Category Wise Tax</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label>
                                                            Service Form View Formate
                                                            <span style="color: red;"></span>
                                                        </label>
                                                        <select class="form-control">
                                                            <option>V2 (Steenolex)</option>
                                                            <option>V1 (Basic)</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Row 8 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label>
                                                            Order Views Buttons Design Type
                                                            <span style="color: red;"></span>
                                                        </label>
                                                        <select class="form-control">
                                                            <option>Horizontally Buttons Design</option>
                                                            <option>Vertically Buttons Design</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label>
                                                            Order Views Status Row Version
                                                            <span style="color: red;"></span>
                                                        </label>
                                                        <select class="form-control">
                                                            <option>Default</option>
                                                            <option>Custom Version 1</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Row 6 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label>
                                                            Route Dialog Show Or Not
                                                            <span style="color: red;"></span>
                                                        </label>
                                                        <select class="form-control">
                                                            <option>Yes</option>
                                                            <option>No</option>
                                                        </select>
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
                                                        <label>
                                                            App To Do List Image Attach Flag
                                                            <span style="color: red;"></span>
                                                        </label>
                                                        <select class="form-control">
                                                            <option>No</option>
                                                            <option>Yes</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label>
                                                            Attendance Image Mandatory Flag
                                                        </label>
                                                        <select class="form-control">
                                                            <option>Yes</option>
                                                            <option>No</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Row 2 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label>
                                                            Visit Image Type
                                                            <span style="color: red;"></span>
                                                        </label>
                                                        <select class="form-control">
                                                            <option>Select Visit Image Type</option>
                                                            <option>Single</option>
                                                            <option>Multiple</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label>
                                                            Complain Image Type
                                                            <span style="color: red;"></span>
                                                        </label>
                                                        <select class="form-control">
                                                            <option>Select Complain Image Type</option>
                                                            <option>Single</option>
                                                            <option>Multiple</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Row 3 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label>
                                                            Visit Start Image Mandatory Flag
                                                            <span style="color: red;"></span>
                                                        </label>
                                                        <select class="form-control">
                                                            <option>Yes</option>
                                                            <option>No</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label>
                                                            Complain Start Image Mandatory Flag
                                                            <span style="color: red;"></span>
                                                        </label>
                                                        <select class="form-control">
                                                            <option></option>
                                                            <option>Yes</option>
                                                            <option>No</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Row 4 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label>
                                                            Visit Stop Image Mandatory Flag
                                                            <span style="color: red;"></span>
                                                        </label>
                                                        <select class="form-control">
                                                            <option>No</option>
                                                            <option>Yes</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label>
                                                            Complain Stop Image Mandatory Flag
                                                            <span style="color: red;"></span>
                                                        </label>
                                                        <select class="form-control">
                                                            <option>Select Complain Stop Image Mandatory Flag</option>
                                                            <option>Yes</option>
                                                            <option>No</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Row 5 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label>
                                                            Inquiry Attachment Flag
                                                            <span style="color: red;"></span>
                                                        </label>
                                                        <select class="form-control">
                                                            <option>Yes</option>
                                                            <option>No</option>
                                                        </select>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label>
                                                            Inquiry Attachment Mandatory Flag
                                                            <span style="color: red;"></span>
                                                        </label>
                                                        <select class="form-control">
                                                            <option>No</option>
                                                            <option>Yes</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Row 6 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label>
                                                            Visit Type
                                                            <span style="color: red;"></span>
                                                        </label>
                                                        <select class="form-control">
                                                            <option>Quick Visit</option>
                                                            <option>Start/Stop Visit</option>
                                                        </select>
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
                                                        <label>Product Name Show</label>
                                                        <select class="form-control">
                                                            <option>Yes</option>
                                                            <option>No</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label>Product Description Show</label>
                                                        <select class="form-control">
                                                            <option>Yes</option>
                                                            <option>No</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Row 2 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label>Unit Show</label>
                                                        <select class="form-control">
                                                            <option>Yes</option>
                                                            <option>No</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label>Qty Show</label>
                                                        <select class="form-control">
                                                            <option>Yes</option>
                                                            <option>No</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Row 3 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label>Min Sell Price Show</label>
                                                        <select class="form-control">
                                                            <option>Yes</option>
                                                            <option>No</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label>Price Show</label>
                                                        <select class="form-control">
                                                            <option>Yes</option>
                                                            <option>No</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Row 4 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label>Discount Flat Show</label>
                                                        <select class="form-control">
                                                            <option>Yes</option>
                                                            <option>No</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label>Discount Show</label>
                                                        <select class="form-control">
                                                            <option>Yes</option>
                                                            <option>No</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Row 5 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label>Rate Show</label>
                                                        <select class="form-control">
                                                            <option>Yes</option>
                                                            <option>No</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label>Amount Show</label>
                                                        <select class="form-control">
                                                            <option>Yes</option>
                                                            <option>No</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Row 6 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label>Total Qty Show</label>
                                                        <select class="form-control">
                                                            <option>Yes</option>
                                                            <option>No</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label>Total Amount Show</label>
                                                        <select class="form-control">
                                                            <option>Yes</option>
                                                            <option>No</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Row 7 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label>Cash Discount Show</label>
                                                        <select class="form-control">
                                                            <option>Yes</option>
                                                            <option>No</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label>Add Discount Show</label>
                                                        <select class="form-control">
                                                            <option>Yes</option>
                                                            <option>No</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Row 8 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label>Total Taxable Show</label>
                                                        <select class="form-control">
                                                            <option>Yes</option>
                                                            <option>No</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label>GST Show</label>
                                                        <select class="form-control">
                                                            <option>Yes</option>
                                                            <option>No</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Row 9 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label>TCS Show</label>
                                                        <select class="form-control">
                                                            <option>Yes</option>
                                                            <option>No</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label>Round Off Show</label>
                                                        <select class="form-control">
                                                            <option>Yes</option>
                                                            <option>No</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Row 10 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label>Grand Total Show</label>
                                                        <select class="form-control">
                                                            <option>Yes</option>
                                                            <option>No</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label>Transport Charge Show</label>
                                                        <select class="form-control">
                                                            <option>Yes</option>
                                                            <option>No</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Row 11 -->
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label>Packing Charge Show</label>
                                                        <select class="form-control">
                                                            <option>Yes</option>
                                                            <option>No</option>
                                                        </select>
                                                    </div>
                                                </div>

                                            </div>

                                        </div>
                                    </div>
                                </div>


                            </div>
                        <?php } else { ?>
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5 class="card-title mb-0"><?php echo $page_nm; ?> </h5>
                                            <div class="d-flex justify-content-end ">
                                                <div class="btn-group">
                                                    <a id="delete_all" class="btn btn-danger m-1 d-none">
                                                        <i class="mdi mdi-trash-can"></i>
                                                    </a>
                                                </div>
                                                <div class="btn-group">
                                                    <!-- <a href="company_master.php<?php echo '?mode=add' ?>" class="btn btn-success m-1"
                                                        title="Add New">
                                                        <i class="mdi mdi-account-plus"></i> Add New
                                                    </a> -->
                                                </div>
                                            </div>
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
                                                                    <!-- <th scope="col" style="width: 17.4px;"
                                                                        class="sorting sorting_asc" tabindex="0"
                                                                        aria-controls="example" rowspan="1" colspan="1"
                                                                        aria-sort="ascending" aria-label="
                                                                 : activate to sort column descending">
                                                                        <div class="form-check">
                                                                            <input class="form-check-input fs-base"
                                                                                type="checkbox" id="select_all" value="">
                                                                        </div>
                                                                    </th> -->
                                                                    <th>Sr No.</th>
                                                                    <th>Company Name</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>

                                                            <tbody>
                                                                <?php foreach ($all_companies as $key => $company) { ?>
                                                                    <tr>
                                                                        <!-- <td>
                                                                            <div class="form-check">
                                                                                <input class="form-check-input fs-base" type="checkbox" id="select_all" value="">
                                                                            </div>
                                                                        </td> -->
                                                                        <td><?php echo $key + 1; ?></td>
                                                                        <td><?php echo $company->company_name; ?></td>
                                                                        <td>
                                                                            <div class="dropdown d-inline-block">
                                                                                <button
                                                                                    class="btn btn-subtle-secondary btn-sm dropdown"
                                                                                    type="button" data-bs-toggle="dropdown"
                                                                                    aria-expanded="false"><i
                                                                                        class="ri-more-fill align-middle"></i></button>
                                                                                <ul class="dropdown-menu dropdown-menu-end">
                                                                                    <li><a href="company_master_edit.php?id=<?php echo $company->id; ?>"
                                                                                            class=" dropdown-item text-info edit-item-btn"><i
                                                                                                class="ri-pencil-fill align-bottom me-2 text-info"></i>
                                                                                            Company Master</a></li>
                                                                                </ul>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                <?php } ?>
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
                <!-- End Page-content -->
                <?php include("include/footer.php"); ?>
            </div>
            <!-- end main content-->
        </div>
        <!-- JAVASCRIPT -->
        <?php include("include/js.php"); ?>

        <?php include('toastr_message.php'); ?>
        <script>
            ClassicEditor
                .create(document.querySelector('#bankDetails'))
                .catch(error => {
                    console.error(error);
                });

            ClassicEditor
                .create(document.querySelector('#billingAddress'))
                .catch(error => {
                    console.error(error);
                });
            ClassicEditor
                .create(document.querySelector('#shippingAddress'))
                .catch(error => {
                    console.error(error);
                });
            ClassicEditor
                .create(document.querySelector('#aboutUs'))
                .catch(error => {
                    console.error(error);
                });
        </script>

        <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

        <!-- Optional JS for Image Preview -->
        <script>
            function previewImage(event) {
                const input = event.target;
                const preview = document.getElementById('aboutUsImagePreview');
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
        </script>


</body>

</html>c