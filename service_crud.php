<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
include('root/config.php');
$page_nmadd = " Edit/Add Service ";
$page_nmupdate = " Edit Service ";
$page_nmview = " View Service ";

$page_nm = "Service";
$pageUrl = "service_crud.php";
$tableName = "complain";

$main_menu_id = MAIN_MENU_CUSTOMER;
$sub_menu_id = COMPLAIN_SUB_MENU;

if(!$ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag')) {
    $ai_core->aiGoPage("404.php");
}

if($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag') == false && $_REQUEST['mode'] == 'add') { 
    $ai_core->aiGoPage("404.php");
} 

if($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag') == false && $_REQUEST['mode'] == 'edit') { 
    $ai_core->aiGoPage("404.php");
}


$id = (int) $_REQUEST['id'];

if (isset($_POST['btn_submit'])) {

    $company_id = $_POST['company_id'];
    $warehouse_id = $_POST['warehouse_id'];
    $product_catalogue_id = $_POST['product_catalogue_id'];
    $product_sub_catalogue_id = $_POST['product_sub_catalogue_id'];

    $product_id = $_POST['product_id'];
    $product_varian_id = $_POST['product_varian_id'];
    $qty = $_POST['qty'];
    $date = $_POST['date'];
    $remark = $_POST['remark'];
    // $min_working_start_time = $_POST['min_working_start_time'];
    // $max_working_start_time = $_POST['max_working_start_time'];
    // $working_end_time = $_POST['working_end_time'];
    // $address = $_POST['address'];
    // $country_id = $_POST['country_id'];
    // $state_id = $_POST['state_id'];
    // $city_id = $_POST['city_id'];
    // $route_id = $_POST['route_id'];
    // $email = $_POST['email'];
    // $birth_date = $_POST['birth_date'];
    // $status = "Active";




    // ADD
    if ($_POST['id'] == '' && $_POST['mode'] == 'add') {

        $query = "INSERT INTO $tableName SET 
                    company_id = '$company_id',
                    warehouse_id = '$warehouse_id',
                    catalogue_id = '$product_catalogue_id',
                    subcatalogue_id = '$product_sub_catalogue_id',
                    product_id = '$product_id',
                    product_varian_id = '$product_varian_id',
                    qty = '$qty',
                    date = '$date',
                    remark = '$remark',
                    is_deleted = 'No'";

        $ai_db->aiQuery($query);
        $ai_core->aiGoPage($pageUrl . "?msg=1");
    }

    // EDIT
    if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {

        $editqry = "UPDATE $tableName SET 
                    company_id = '$company_id',
                    warehouse_id = '$warehouse_id',
                    catalogue_id = '$product_catalogue_id',
                    subcatalogue_id = '$product_sub_catalogue_id',
                    product_id = '$product_id',
                    product_varian_id = '$product_varian_id',
                    qty = '$qty',
                    date = '$date',
                    remark = '$remark'
                    WHERE id = $id";

        $ai_db->aiQuery($editqry);
        $ai_core->aiGoPage($pageUrl . "?msg=2");
    }
}




// LISTING (Only active records excluding deleted ones)
$qry = "SELECT * FROM $tableName WHERE is_deleted = 'No' ORDER BY id ASC";
$result = $ai_db->aiGetQueryObj($qry);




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
                                                aria-expanded="false" aria-controls="Customer">
                                                <span>Customer</span>
                                            </a>
                                        </li>
                                        <li class="breadcrumb-item active">
                                            <a class="" href="#Customer" data-bs-toggle="collapse" role="button"
                                                aria-expanded="false" aria-controls="Customer">
                                                <span>Complain</span>
                                            </a>
                                        </li>

                                        <li class="breadcrumb-item active"><?php echo $page_nmadd; ?></li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="card">
                            <!--<div class="card-header">
                                <h4 class="card-title mb-0">Edit/Add <?php echo $page_nm; ?> </h4>
                            </div>--> <!-- end card header -->
                            <!-- <div class="card-body"> -->
                            <form id="validationForm" class="needs-validation" novalidate method="POST" enctype="multipart/form-data">
                                <!-- Hidden Fields -->
                                <input type="hidden" name="mode" id="mode" value="<?php echo $_REQUEST['mode']; ?>" />
                                <input type="hidden" name="id" id="id" value="<?php echo $_REQUEST['id']; ?>" />
                                
                                <!-- Outlet DETAIL -->
                                <div class="card-header d-flex align-items-center"
                                    style="background-color: #d1d5da; padding: 10px 15px; border-bottom: 1px solid #ccc;">
                                    <h6 class="mb-0" style="margin: 0; font-size: 16px;">
                                        Outlet DETAIL</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">

                                        <!-- Outlet Name -->
                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">Outlet Name<span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="outlet_name"
                                                    placeholder="Enter Outlet Name" required value="<?php echo @$row_edit[0]->customer_name; ?>" readonly>

                                            </div>
                                        </div>

                                        <!-- Contact Person -->
                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">Contact Person<span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="contact_person"
                                                    placeholder="Enter Contact Person" required value="<?php echo @$row_edit[0]->customer_name; ?>" readonly>

                                            </div>
                                        </div>

                                        <!-- Contact No. -->
                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">Contact No.<span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="contact_no"
                                                    placeholder="Enter Contact No." required value="<?php echo @$row_edit[0]->customer_name; ?>" readonly>

                                            </div>
                                        </div>

                                        <!-- Address -->
                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">Address <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control"
                                                    name="address" value="<?php echo @$row_edit[0]->contact_person_name; ?>"
                                                    placeholder="Enter Address" required  readonly>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <!-- end Outlet DETAIL -->

                                <!-- Equipment DETAIL -->
                                <div class="card-header d-flex align-items-center"
                                    style="background-color: #d1d5da; padding: 10px 15px; border-bottom: 1px solid #ccc;">
                                    <h6 class="mb-0" style="margin: 0; font-size: 16px;">
                                    Equipment DETAIL</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">

                                        <!-- Complain No. -->
                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">Complain No.<span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="complain_no"
                                                    placeholder="Enter Complain No." required value="<?php echo @$row_edit[0]->customer_name; ?>" readonly>

                                            </div>
                                        </div>

                                        <!-- Service Generate Date -->
                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">Service Generate Date<span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="service_generate_date"
                                                    placeholder="Enter Service Generate Date" required value="<?php echo @$row_edit[0]->customer_name; ?>"  readonly>

                                            </div>
                                        </div>

                                        <!--Chargeable -->
                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">Chargeable<span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="chargeable"
                                                    placeholder="Enter Chargeable" required value="<?php echo @$row_edit[0]->customer_name; ?>" readonly>

                                            </div>
                                        </div>

                                        <!-- In Warranty -->
                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">In Warranty <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control"
                                                    name="in_warranty" value="<?php echo @$row_edit[0]->contact_person_name; ?>"
                                                    placeholder="Enter In Warranty" required readonly>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <!-- end Equipment DETAIL -->

                                <!-- Other DETAIL -->
                                <div class="card-header d-flex align-items-center"
                                    style="background-color: #d1d5da; padding: 10px 15px; border-bottom: 1px solid #ccc;">
                                    <h6 class="mb-0" style="margin: 0; font-size: 16px;">
                                    Other DETAIL</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">

                                        <!-- Complain Details By Customer. -->
                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">Complain Details By Customer<span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="complain_details_by_customer"
                                                    placeholder="Enter Complain Details By Customer" required value="<?php echo @$row_edit[0]->customer_name; ?>"
                                                    <?php if ($_REQUEST['mode'] == "view") echo 'readonly'; ?>>

                                            </div>
                                        </div>
                                        
                                        <!-- Fault Observed By Technician -->
                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">Fault Observed By Technician<span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="fault_observed_by_technician"
                                                    placeholder="Enter Fault Observed By Technician" required value="<?php echo @$row_edit[0]->customer_name; ?>"
                                                    <?php if ($_REQUEST['mode'] == "view") echo 'readonly'; ?>>

                                            </div>
                                        </div>

                                        <!-- Tech. Visit Date -->
                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">Tech. Visit Date<span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="tech_visit_date"
                                                    placeholder="Enter Tech. Visit Date" required value="<?php echo @$row_edit[0]->customer_name; ?>"
                                                    <?php if ($_REQUEST['mode'] == "view") echo 'readonly'; ?>>

                                            </div>
                                        </div>

                                        <!--Tech. Visit In Time -->
                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">Tech. Visit In Time<span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="tech_visit_in_time"
                                                    placeholder="Enter Tech. Visit In Time" required value="<?php echo @$row_edit[0]->customer_name; ?>"
                                                    <?php if ($_REQUEST['mode'] == "view") echo 'readonly'; ?>>

                                            </div>
                                        </div>

                                        <!-- Tech. Visit Out Time -->
                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">Tech. Visit Out Time <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control"
                                                    name="tech_visit_out_time" value="<?php echo @$row_edit[0]->contact_person_name; ?>"
                                                    placeholder="Enter Tech. Visit Out Time" required
                                                    <?php if ($_REQUEST['mode'] == "view") echo 'readonly'; ?>>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <!-- end Other DETAIL -->


                                 <!-- Spare Parts Used/Required -->
                                 <div class="card-header d-flex align-items-center"
                                    style="background-color: #d1d5da; padding: 10px 15px; border-bottom: 1px solid #ccc;">
                                    <h6 class="mb-0" style="margin: 0; font-size: 16px;">
                                    Spare Parts Used/Required</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">

                                        <!-- Parts Description -->
                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">Parts Description<span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control" id="parts_description" name="parts_description"
                                                    placeholder="Enter Parts Description" value="trest">

                                            </div>
                                        </div>
                                        
                                        <!-- Quantity -->
                                        <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">Quantity<span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control num_only" id="quantity" name="quantity"
                                                    placeholder="Enter Quantity" value="5">

                                            </div>
                                        </div>

                                         <!-- Price -->
                                         <div class="col-md-3">
                                            <div class="mb-3">
                                                <label class="form-label">Price<span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control num_only" id="price" name="price"
                                                    placeholder="Enter Price" value="5">

                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label" style="margin-bottom: 53px;"></label>
                                            <button class="btn btn-success" type="button" id="addnewtr">ADD</button>
                                        </div> 
                                        
                                        <div class="col-md-12">
                                            <table id="part_detail_tabel" class="table table-striped table-bordered table-hover">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 7%">Sr No.</th>
                                                        <th style="width: 50%">Part Description</th>
                                                        <th style="width: 15%">Qty</th>
                                                        <th style="width: 15%">Price</th>
                                                        <th style="width: 13%">Total</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="getnewtr">
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <th colspan="4" style="text-align: right">Service /Visit Charge</th>
                                                        <th style="width: 150px"><input type="text" name="visit_charge" id="visit_charge" class="form-control visit_charge positive" style="width: 150px" onchange="recalculateFinalValues()" value="0" autocomplete="chrome-off"></th>
                                                    </tr>
                                                    <tr>
                                                        <th colspan="4" style="text-align: right">Grand Total</th>
                                                        <th style="width: 150px"><input type="text" name="grand_total" id="grand_total" class="form-control grand_total" value="0" readonly="" style="cursor: not-allowed; background-color: #e5e5e5; width: 150px" autocomplete="chrome-off"></th>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>

                                    </div>
                                    
                                </div>
                                <div class="card-body" style="border-top: 2px solid;">
                                    <div class="row">

                                        <!-- Payment Details -->
                                        <div class="col-md-3">
                                            <label class="form-label">Payment Details</label>
                                            
                                            <div class="mt-4 mt-lg-0">
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="payment_details" id="CashRadio1" value="1">
                                                    <label class="form-check-label" for="CashRadio1">Cash</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="payment_details" id="BankRadio2" value="2">
                                                    <label class="form-check-label" for="BankRadio2">Bank</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="payment_details" id="PendingRadio3" value="3">
                                                    <label class="form-check-label" for="PendingRadio3">Pending</label>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Technician Name -->
                                        <div class="col-md-3">
                                            <div class="form-group"> 
                                                <label class="form-label">Technician Name</label>
                                                <input type="text" class="form-control" name="technician_name" id="technician_name" value="Super Admin" readonly="" autocomplete="chrome-off"> 
                                            </div>
                                        </div>

                                        <!-- Customer Remark -->
                                        <div class="col-md-6">
                                            <div class="form-group"> 
                                                <label class="form-label">Customer Remark (if any)</label>
                                                <textarea rows="4" class="form-control" name="customer_remark" id="customer_remark"></textarea> 
                                            </div>
                                        </div>

                                        <!-- Customer Remark -->
                                        <div class="col-md-3">
                                            <div class="form-group"> 
                                                <label class="form-label">Customer Name</label>
                                                <input type="text" class="form-control" name="customer_name" id="customer_name" value="Neel" readonly="" autocomplete="chrome-off"> 
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <!-- end Spare Parts Used/Required -->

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

                            <!-- </div> -->

                        </div>
                    </div>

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
        $(document).ready(function() {
            // Load initial data (e.g., options for Item Code, UOM, Item Name)
            // loadDropdownData();
            var SrNo = 0;
            $(document).on('click', '#addnewtr', function() {
                
                var parts_description = $('#parts_description').val();
                var quantity = $('#quantity').val();
                var price = $('#price').val();
                
                if(parts_description!=''){
                    if(quantity!=''){
                        if(price!=''){
                            //alert("Error submitting data.");

                            var total_amount = price * quantity;
                            // $(this).parent().parent().find('.total').val(total_amount);

                            ++SrNo;
                            var rowHtml = '<tr>';
                            rowHtml += '<td>'+SrNo+'</td>';
                            rowHtml += '<td class="col-md-3">';
                            rowHtml += '    <textarea rows="1" class="form-control parts_description" id="parts_description" name="parts_description[]" required placeholder="Enter Parts Description" autocomplete="off">'+parts_description+'</textarea>';
                            rowHtml += '</td>';
                            rowHtml += '<td class="col-md-1">';
                            rowHtml += '    <input class="form-control num_only quantity" id="quantity" name="quantity[]" type="text" required value="'+quantity+'" placeholder="Enter Rate" autocomplete="off">';
                            rowHtml += '</td>';
                            rowHtml += '<td class="col-md-2">';
                            rowHtml += '    <input class="form-control num_only price" id="price" name="price[]" type="text" required value="'+price+'" placeholder="Enter Rate" autocomplete="off">';
                            rowHtml += '</td>';
                            rowHtml += '<td class="col-md-1">';
                            rowHtml += '    <input class="form-control total_amount" id="total_amount" name="total_amount[]" readonly style="cursor: not-allowed; background-color: #e5e5e5;" type="text" required value="'+total_amount+'" placeholder="Total Amount" autocomplete="off">';
                            rowHtml += '</td>';
                            
                            rowHtml += '</tr> ';

                            $("#getnewtr").append(rowHtml);


                            var sum = 0;
                            $(".total_amount").each(function() {
                                sum += +$(this).val();
                            });

                            var visit_charge = $('.visit_charge').val();
                            //var grand_total = sum + + visit_charge;
                            var grand_total = parseFloat(sum) + parseFloat(visit_charge);
                            $(".grand_total").val(grand_total);
                        }else
                        {
                            toastr.options = {
                                "closeButton": true,
                                "progressBar": true,
                                "positionClass": "toast-top-right",
                                "timeOut": "3000", // 3 seconds before it disappears
                            };

                            toastr.error("Please Enter Price!!");
                        }
                    }else
                    {
                        toastr.options = {
                            "closeButton": true,
                            "progressBar": true,
                            "positionClass": "toast-top-right",
                            "timeOut": "3000", // 3 seconds before it disappears
                        };

                        toastr.error("Please Enter At least one Quantity!!");
                    }    
                }
                else
                {
                    toastr.options = {
                        "closeButton": true,
                        "progressBar": true,
                        "positionClass": "toast-top-right",
                        "timeOut": "3000", // 3 seconds before it disappears
                    };

                    toastr.error("Please Enter Part Description!!");
                }
            });
            


            $(document).on('keyup', '.visit_charge', function() {
                var visit_charge = $(this).val();
                
                var sum = 0;
                $(".total_amount").each(function() {
                    sum += +$(this).val();
                });

                //var grand_total = sum + + visit_charge;
                var grand_total = parseFloat(sum) + parseFloat(visit_charge);
                $(".grand_total").val(grand_total);
            });

            // Remove row functionality 
            // $(document).on("click", ".remove-row", function() {

            //     var total = $(this).parent().parent().find('.total').val();
            //     var total_amount = $('.total_amount').val();

            //     var misval = total_amount - total;

            //     $(".total_amount").val(misval);

            //     var total_percentage = $('.total_percentage').val();
            //     var final_amount = misval * (1 + (total_percentage / 100));
            //     $('.final_amount').val(final_amount);

            //     $(this).parent().parent("div").remove();
            // });

        });




        $(document).ready(function () {    
    
            $('.num_only').keypress(function (e) {    

                var charCode = (e.which) ? e.which : event.keyCode    

                if (String.fromCharCode(charCode).match(/[^0-9]/g))    

                    return false;                        

            });    

        });
    </script>





</body>

</html>