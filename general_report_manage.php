<?php
include('root/config.php');

$page_nm = "Reports";
$pageUrl = "general_report_manage.php";

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$main_menu_id = MAIN_MENU_DASHBOARD;
$sub_menu_id = GENERAL_REPORT_MANAGE_SUB_MENU;

if (!$ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag')) {
    $ai_core->aiGoPage("404.php");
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

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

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
                                        <li class="breadcrumb-item active"><a href="general_report_manage.php"><?php echo $page_nm; ?></a></li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div style="padding: 20px;">
                                    <div style="display: flex; flex-wrap: wrap; gap: 16px;">
                                        <!-- Report Format Dropdown -->
                                        <div style="flex: 1; min-width: 250px;">
                                            <label for="report_type" style="font-weight: 600; margin-bottom: 6px; display: block;">Report Format</label>
                                            <select class="form-=select select2" id="report_type" name="report_type" style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
                                                <option value="">Select Report Format</option>
                                                <option value="sale_report_based_on_type">Sales Report Based On Type</option>

                                                <!-- <option value="customer_performance_report">Customer Performance Report</option> -->
                                                <!-- <option value="active_deactivate_customer_report">Active/Deactivate Customer Report</option> -->
                                                <!-- <option value="expense_report">Expense Report</option> -->
                                                <!-- <option value="visit_report">Visit Report</option> -->
                                                <!-- <option value="sales_person_performance_report">Sales Person Performance Report</option> -->
                                                <option value="daily_sales_report">Daily Sales Report</option>
                                                <!-- <option value="sales_person_target_report">Sales Person Target Report</option> -->
                                                <!-- <option value="product_summary_report">Product Summary Report</option> -->
                                                <!-- <option value="chain_wise_customer_report">Chain wise Customer Report </option> -->
                                                <!-- <option value="attendance_report">Attendance Report</option> -->
                                                <option value="dsr_report">DSR</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div><!--end col-->
                </div><!--end row-->


                <div class="row">
                    <!-- Report Filters Card -->
                    <div class="col-lg-12" id="report_filter">

                    </div>
                    <!-- Report Filters Card End -->
                </div>

                <div class="row">
                    <div class="col-lg-12" id="report_filter_table">

                    </div>
                </div>




            </div> <!-- container-fluid -->
        </div>
        <!-- End Page-content -->
        <?php include("include/footer.php"); ?>
    </div>
    <!-- end main content-->
    </div>
    <!-- JAVASCRIPT -->
    <?php include("include/js.php"); ?>


    <!-- Moment.js -->
    <script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>

    <!-- Daterangepicker -->

    <script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>



    <script>
        $(document).ready(function() {

            $(document).on('change', '#report_type', function() {
                var report_type = $(this).val();

                if (report_type == '') {
                    toastr('Please select a report type', 'error');
                    return;
                }

                var ajax_url = '';
                $('#report_filter').html('');
                $('#report_filter_table').html('');

                if (report_type == 'daily_sales_report') {
                    ajax_url = 'ajax/dashboard_reports/general_daily_sales_report_filter_ajax.php';
                }

                if (report_type == 'sale_report_based_on_type') {
                    ajax_url = 'ajax/dashboard_reports/general_sale_report_based_on_type_filter_ajax.php';
                }
                if (report_type == 'dsr_report') {
                    ajax_url = 'ajax/dashboard_reports/dsr_ajax.php';
                }


                if (ajax_url != '') {
                    $.ajax({
                        url: ajax_url,
                        type: 'POST',
                        data: {
                            report_type: report_type
                        },
                        dataType: 'html',
                        success: function(response) {
                            $('#report_filter').html(response);
                        }
                    });
                }


            });

            $(document).on('click', '#searchBtn', function() {
                var report_type = $('#report_type').val();

                if (report_type == '') {
                    toastr.error('Please select a report type', 'error');
                    return;
                }

                var ajax_url = '';
                $('#report_filter_table').html('');

                if (report_type == 'daily_sales_report') {

                    var company_id = $('#type_of_company').val();
                    var team_person = $('#team_person').val();

                    var start_date = $('#reportStartDate').val();
                    var end_date = $('#reportEndDate').val();
                    var searchInput = $('#searchInput').val();

                    if (company_id == '') {
                        toastr.error('Please select a company', 'error');
                        return;
                    }
                    if (team_person == '') {
                        toastr.error('Please select a team person', 'error');
                        return;
                    }
                    ajax_url = 'ajax/dashboard_reports/pgeneral_daily_sales_report_table_data_ajax.php';
                    var formData = new FormData();
                    formData.append('report_type', report_type);
                    formData.append('company_id', company_id);
                    formData.append('team_person', team_person);
                    formData.append('start_date', start_date);
                    formData.append('end_date', end_date);
                    formData.append('searchInput', searchInput);
                }

                if (report_type == 'dsr_ajax') {
                    ajax_url = 'ajax/dashboard_reports/dsr_ajax.php';

                    var company_id = $("#type_of_company").val();
                    var customer_type = $("#customer_type").val();
                    var customer_id = $("#customer_id").val();
                    var country_id = $("#country_id").val();
                    var state_id = $("#state_id").val();
                    var city_id = $("#city_id").val();
                    var route_id = $("#route_id").val();
                    console.log(route_id);
                    var team_person_type = $("#team_person_type").val();
                    var team_person = $("#team_person").val();
                    var search_type = $("#search_type").val();
                    var start_date = $("#reportStartDate").val();
                    var end_date = $("#reportEndDate").val();
                    var team_person_designation = $("#team_person_designation").val();
                    var order_status = $("#order_status").val();
                    var searchInput = $("#searchInput").val();

                    if (company_id == '') {
                        toastr.error('Please select a company.', 'error');
                        return;
                    }
                    if (customer_type == '') {
                        toastr.error('Please select a customer type.', 'error');
                        return;
                    }
                    if (customer_id == '' && customer_type != "all") {
                        toastr.error('Please select a customer.', 'error');
                        return;
                    }
                    var formData = new FormData();
                    formData.append('report_type', report_type);
                    formData.append('company_id', company_id);
                    formData.append('customer_type', customer_type);
                    formData.append('customer_id', customer_id);
                    formData.append('country_id', country_id);
                    formData.append('state_id', state_id);
                    formData.append('city_id', city_id);
                    formData.append('route_id', route_id);
                    formData.append('team_person_type', team_person_type);
                    formData.append('team_person', team_person);
                    formData.append('search_type', search_type);
                    formData.append('start_date', start_date);
                    formData.append('end_date', end_date);
                    formData.append('team_person_designation', team_person_designation);
                    formData.append('order_status', order_status);
                    formData.append('searchInput', searchInput);

                }

                if (report_type == 'sale_report_based_on_type') {
                    ajax_url = 'ajax/dashboard_reports/general_sale_report_based_on_type_table_data_ajax.php';

                    var company_id = $("#type_of_company").val();
                    var customer_type = $("#customer_type").val();
                    var customer_id = $("#customer_id").val();
                    var country_id = $("#country_id").val();
                    var state_id = $("#state_id").val();
                    var city_id = $("#city_id").val();
                    var route_id = $("#route_id").val();
                    console.log(route_id);
                    var team_person_type = $("#team_person_type").val();
                    var team_person = $("#team_person").val();
                    var search_type = $("#search_type").val();
                    var start_date = $("#reportStartDate").val();
                    var end_date = $("#reportEndDate").val();
                    var team_person_designation = $("#team_person_designation").val();
                    var order_status = $("#order_status").val();
                    var searchInput = $("#searchInput").val();

                    if (company_id == '') {
                        toastr.error('Please select a company.', 'error');
                        return;
                    }
                    if (customer_type == '') {
                        toastr.error('Please select a customer type.', 'error');
                        return;
                    }
                    if (customer_id == '' && customer_type != "all") {
                        toastr.error('Please select a customer.', 'error');
                        return;
                    }
                    var formData = new FormData();
                    formData.append('report_type', report_type);
                    formData.append('company_id', company_id);
                    formData.append('customer_type', customer_type);
                    formData.append('customer_id', customer_id);
                    formData.append('country_id', country_id);
                    formData.append('state_id', state_id);
                    formData.append('city_id', city_id);
                    formData.append('route_id', route_id);
                    formData.append('team_person_type', team_person_type);
                    formData.append('team_person', team_person);
                    formData.append('search_type', search_type);
                    formData.append('start_date', start_date);
                    formData.append('end_date', end_date);
                    formData.append('team_person_designation', team_person_designation);
                    formData.append('order_status', order_status);
                    formData.append('searchInput', searchInput);

                }

                if (ajax_url != '') {
                    $.ajax({
                        url: ajax_url,
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            $('#report_filter_table').html(response);
                        }
                    });
                }
            });


            $(document).on('change', '#type_of_company', function() {
                var company_id = $(this).val();

                $('#team_person').html('<option value="">Select Team Person</option>');

                $('#customer_id').html('<option value="">Select Customer</option>');
                if (company_id == '') {
                    toastr.error('Select Company To Show A Company And Customer Type Wise Customer Data', 'error');
                    return;
                }


                $.ajax({
                    url: 'api/get_team_person_list_by_company_id.php',
                    type: 'POST',
                    data: {
                        company_id: company_id
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.statusCode == '200') {
                            $.each(response.data, function(index, item) {
                                $('#team_person').append('<option value="' + item.id + '">' + item.name + '</option>');
                            });
                        }
                    }
                });
            });

            $(document).on('change', '#customer_type', function() {
                var customer_type = $(this).val();
                var company_id = $('#type_of_company').val();
                $('#customer_id').html('<option value="">Select Customer</option>');

                if (company_id == '') {
                    toastr.error('Select Company To Show A Company And Customer Type Wise Customer Data', 'error');
                    return;
                }

                if (customer_type == '') {
                    return;
                }

                $.ajax({
                    url: 'api/master-customer.php',
                    type: 'POST',
                    data: {
                        company_id: company_id,
                        customer_type: customer_type,
                        action: 'get_customer_by_company_and_customer_type'
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.statusCode == '200') {
                            $.each(response.data, function(index, item) {
                                $('#customer_id').append('<option value="' + item.id + '">' + item.customer_full_name + '</option>');
                            });
                        }
                    }
                });
            });

            $(document).on('change', '#country_id', function() {
                var country_id = $(this).val();

                $('#state_id').html('<option value="">Select State</option>');
                $('#city_id').html('<option value="">Select City</option>');
                $('#route_id').html('<option value="">Select Route</option>');
                if (country_id == '') {
                    return;
                }

                $.ajax({
                    url: 'api/master-state.php',
                    type: 'POST',
                    data: {
                        country_id: country_id
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.statusCode == '200') {
                            $.each(response.data, function(index, item) {
                                $('#state_id').append('<option value="' + item.id + '">' + item.state_name + '</option>');
                            });
                        }
                    }
                });
            });

            $(document).on('change', '#state_id', function() {
                var country_id = $('#country_id').val();
                var state_id = $(this).val();

                $('#city_id').html('<option value="">Select City</option>');
                $('#route_id').html('<option value="">Select Route</option>');
                if (state_id == '') {
                    return;
                }

                $.ajax({
                    url: 'api/master-city.php',
                    type: 'POST',
                    data: {
                        state_id: state_id,
                        country_id: country_id
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.statusCode == '200') {
                            $.each(response.data, function(index, item) {
                                $('#city_id').append('<option value="' + item.id + '">' + item.city_name + '</option>');
                            });
                        }
                    }
                });
            });

            $(document).on('change', '#city_id', function() {
                var country_id = $('#country_id').val();
                var state_id = $('#state_id').val();
                var city_id = $(this).val();

                $('#route_id').html('<option value="">Select Route</option>');
                if (city_id == '') {
                    return;
                }



                $.ajax({
                    url: 'api/master-route.php',
                    type: 'POST',
                    data: {
                        city_id: city_id
                    },
                    dataType: 'json',
                    success: function(response) {
                        console.log(response);
                        if (response.statusCode == '200') {
                            $.each(response.data, function(index, item) {
                                $('#route_id').append('<option value="' + item.route_id + '">' + item.route_name + '</option>');
                            });
                        }
                    }
                });
            });
        });
    </script>







</body>

</html>