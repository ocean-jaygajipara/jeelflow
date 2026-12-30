<?php
include('root/config.php');

$page_nm = "Reports";
$pageUrl = "general_report_manage.php";

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$main_menu_id = MAIN_MENU_DASHBOARD;
$sub_menu_id = GENERAL_REPORT_MANAGE_SUB_MENU;

if(!$ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag')) { 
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
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0"> <?php echo $page_nm; ?> </h5>
                                </div>
                                <div style="padding: 20px;">
                                    <div style="display: flex; flex-wrap: wrap; gap: 16px;">
                                        <!-- Report Format Dropdown -->
                                        <div style="flex: 1; min-width: 250px;">
                                            <label for="reportFormat" style="font-weight: 600; margin-bottom: 6px; display: block;">Report Format</label>
                                            <select id="reportFormat" name="reportFormat" onchange="showFilters()" style="width: 100%; padding: 8px 12px; border: 1px solid #ced4da; border-radius: 4px;">
                                                    <option value="">Select Report Format</option>
                                                    <option value="SalesReport">Sales Report Based On Type</option>
                                                    <option value="CustomerPerformance">Customer Performance Report</option>
                                                    <option value="ActiveInactiveCustomer">Active/Deactivate Customer Report</option>
                                                    <option value="ExpenseReport">Expense Report</option>
                                                    <option value="VisitReport">Visit Report</option>
                                                    <option value="SalesPersonPerformance">Sales Person Performance Report</option>
                                                    <option value="SalesPersonPerformance">Daily Sales Report</option>
                                                    <option value="SalesPersonPerformance">Sales Person Target Report</option>
                                                    <option value="SalesPersonPerformance">Product Summary Report</option>
                                                    <option value="SalesPersonPerformance">Chain wise Customer Report </option>
                                                    <option value="SalesPersonPerformance">Attendance Report</option>

                                                </select>
                                            </div>
                                        </div>

                                        <!-- Sales Report Filters -->
                                        <div id="salesReportFilters" class="filter-section" style="margin-top: 20px; display: none;">
                                            <h4>Sales Report Filters</h4>
                                            <!-- Add your sales report filter fields here -->
                                            <p>Sales report filters go here...</p>
                                        </div>


                                        <div id="customerPerformanceFilters" class="filter-section" style="margin-top: 20px; display: none;">
                                            <div style="display: flex; flex-wrap: wrap; gap: 16px;">
                                                <div style="flex: 1; min-width: 220px;">
                                                    <label for="companyType">Select Type Of Company</label>
                                                    <select id="companyType" name="companyType" style="width: 100%; padding: 8px 12px;">
                                                        <option value="">Select Company Type</option>
                                                        <!-- Dynamic options -->
                                                    </select>
                                                </div>

                                                <div style="flex: 1; min-width: 220px;">
                                                    <label for="customerType">Search by Customer Type</label>
                                                    <select id="customerType" name="customerType" style="width: 100%; padding: 8px 12px;">
                                                        <option value="">Select Customer Type</option>
                                                        <!-- Dynamic options -->
                                                    </select>
                                                </div>

                                                <!-- Repeat for Country, State, City, etc. -->
                                            </div>

                                            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 16px;">
                                                <button type="button" id="searchBtn" style="background-color: #dc3545; color: #fff; border: none; padding: 10px 16px; border-radius: 4px; font-weight: 500;">
                                                    <i class="ri-search-line"></i> SEARCH
                                                </button>
                                                <button type="button" id="clearBtn" style="background-color: #28a745; color: #fff; border: none; padding: 10px 16px; border-radius: 4px; font-weight: 500;">
                                                    <i class="ri-refresh-line"></i> CLEAR
                                                </button>
                                            </div>
                                        </div>



                                        <!-- Active/Inactive Customer Filters -->
                                        <div id="activeInactiveCustomerFilters" class="filter-section" style="margin-top: 20px; display: none;">
                                            <h4>Active/Deactivate Customer Report Filters</h4>
                                            <!-- Add your active/inactive filters here -->
                                            <p>Active/Deactivate customer filters go here...</p>
                                        </div>

                                        <!-- Expense Report Filters -->
                                        <div id="expenseReportFilters" class="filter-section" style="margin-top: 20px; display: none;">
                                            <h4>Expense Report Filters</h4>
                                            <!-- Add your expense report filters here -->
                                            <p>Expense report filters go here...</p>
                                        </div>

                                        <!-- Add more sections for VisitReport, SalesPersonPerformance, etc. -->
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
                                                                <th>Tax Name</th>
                                                                <th>Company Name</th>
                                                                <th>Tax Value</th>
                                                                <th>Country</th>
                                                                <th>State</th>
                                                                <th>Status</th>
                                                                <th>Last Update</th>
                                                                <th>Action</th>

                                                            </tr>
                                                        </thead>

                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div><!--end col-->
                        </div><!--end row-->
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
        document.querySelector("form").addEventListener("submit", function() {
            document.getElementById("company_id").disabled = false;
        });
    </script>

    <script>
        function showFilters() {
            // Hide all filter sections first
            const filterSections = document.querySelectorAll('.filter-section');
            filterSections.forEach(section => section.style.display = 'none');

            // Get the selected report format
            const selectedReport = document.getElementById('reportFormat').value;

            // Show specific filters based on selected report
            if (selectedReport === 'SalesReport') {
                document.getElementById('salesReportFilters').style.display = 'block';
            } else if (selectedReport === 'CustomerPerformance') {
                document.getElementById('customerPerformanceFilters').style.display = 'block';
            } else if (selectedReport === 'ActiveInactiveCustomer') {
                document.getElementById('activeInactiveCustomerFilters').style.display = 'block';
            } else if (selectedReport === 'ExpenseReport') {
                document.getElementById('expenseReportFilters').style.display = 'block';
            } else if (selectedReport === 'VisitReport') {
                // Add your filter div ID for Visit Report
                alert('Show Visit Report filters');
            } else if (selectedReport === 'SalesPersonPerformance') {
                // Add your filter div ID for Sales Person Performance
                alert('Show Sales Person Performance filters');
            }

            // If no option is selected, no filters are shown (this is default behavior)
        }

        document.getElementById('clearBtn').addEventListener('click', function() {
            // Clear all fields
            document.querySelectorAll('#salesReportFilters select, #salesReportFilters input').forEach(el => el.value = '');
        });
    </script>





</body>

</html>