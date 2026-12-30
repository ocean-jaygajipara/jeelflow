<?php
include('root/config.php');
// include 'root/confignew.php'; 


// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

// session_start();

$main_menu_id = MAIN_MENU_DASHBOARD;
$sub_menu_id = DASHBOARD_SUB_MENU;

if (!$ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag')) {
    $ai_core->aiGoPage("404.php");
}

?>
<!doctype html>
<html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-image="img-1" data-sidebar-size="lg" data-preloader="disable" data-theme="default" data-topbar="light" data-bs-theme="light" data-theme-color="0">

<head>
    <meta charset="utf-8">
    <title><?= SITE_TITLE ?> | Dashboard </title>
    <meta name="" content="width=device-width, initial-scale=1.0">
    <meta content="  " name="">
    <meta content="" name="">
    <!-- Fonts css load -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link id="fontsLink" href="https://fonts.googleapis.com/css2?family=Carlito:ital,wght@0,400;0,700;1,400;1,700&amp;display=swap" rel="stylesheet">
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
                    <button type="button" class="btn btn-sm px-0 fs-xl vertical-menu-btn topnav-hamburger shadow hamburger-icon" id="topnav-hamburger-icon">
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

                                    <h4 class="mb-sm-0 header-item page-title lh-base">Dashboard</h4>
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

            <div class="page-content wrapper">
                <div class="container-fluid">

                    <div class="card">
                        <div class="card-body">
                            <div class="row g-4">
                                <div class="col-md-6 col-xl-3 ">
                                    <p class="text-uppercase fw-medium text-muted text-truncate fs-sm d-flex align-items-center gap-2 "><i class="ph-wallet fs-xl"></i> <b style="font-size:18px">Customer </b></p>
                                    <div class="p-3 border border-dashed rounded-2 " style="background-color: #514ff1 ;">
                                        <?php

                                        if (isset($_SESSION['c_id'])) {
                                            $app_qry1 = "SELECT COUNT(id) AS total_customers, COUNT(CASE WHEN status = 1 THEN 1 END) AS Active
                                            FROM customer WHERE id='" . $_SESSION['c_id'] . "'";
                                        } elseif (isset($_SESSION['e_id'])) {
                                            $app_qry1 = "SELECT COUNT(id) AS total_customers, COUNT(CASE WHEN status = 1 THEN 1 END) AS Active
                                            FROM customer WHERE id='" . $_SESSION['e_id'] . "'";
                                        } elseif (isset($_SESSION['cus_id'])) {
                                            $app_qry1 = "SELECT COUNT(id) AS total_customers, COUNT(CASE WHEN status = 1 THEN 1 END) AS Active
                                            FROM customer WHERE id='" . $_SESSION['cus_id'] . "'";
                                        } else {
                                            $app_qry1 = "SELECT COUNT(id) AS total_customers, COUNT(CASE WHEN status = 1 THEN 1 END) AS Active
                                            FROM customer ";
                                        }
                                        $app_row1 = $ai_db->aiGetQuery($app_qry1);

                                        $total_count = isset($app_row1[0]['total_customers']) ? $app_row1[0]['total_customers'] : 0;
                                        ?>
                                        <h4>
                                            <span class="counter-value text-white" data-target="<?php echo $total_count; ?>">0</span>
                                        </h4>
                                        <div class="d-flex flex-wrap align-items-center gap-2">
                                            <h5 class="text-success fs-xs mb-0">
                                                <!-- <i class="ri-arrow-right-up-line fs-sm align-middle"></i> +19.07 % -->
                                            </h5>
                                            <!-- <p class="text-muted mb-0">than last week</p> -->
                                        </div>
                                    </div>
                                </div><!--end col-->
                                <div class="col-md-6 col-xl-3">
                                    <p class="text-uppercase fw-medium text-muted text-truncate fs-sm d-flex align-items-center gap-2"><i class="ph-coins fs-xl"></i> <b style="font-size:18px">Inquiry</b></p>
                                    <div class="p-3 border border-dashed rounded-2" style="background-color: #f6b749 ;">

                                        <?php
                                        if (isset($_SESSION['c_id'])) {
                                            $app_qry2 = "SELECT COUNT(id) AS total_customers FROM inquiry WHERE id='" . $_SESSION['c_id'] . "'";
                                        } elseif (isset($_SESSION['e_id'])) {
                                            $app_qry2 = "SELECT COUNT(id) AS total_customers FROM inquiry WHERE id='" . $_SESSION['e_id'] . "'";
                                        } elseif (isset($_SESSION['cus_id'])) {
                                            $app_qry2 = "SELECT COUNT(id) AS total_customers FROM inquiry WHERE id='" . $_SESSION['cus_id'] . "'";
                                        } else {
                                            $app_qry2 = "SELECT COUNT(id) AS total_customers FROM inquiry";
                                        }

                                        $app_row2 = $ai_db->aiGetQuery($app_qry2);

                                        // Get the count value
                                        $total_count = isset($app_row2[0]['total_customers']) ? $app_row2[0]['total_customers'] : 0;
                                        ?>
                                        <h4>
                                            <span class="counter-value text-white" data-target="<?php echo $total_count; ?>">0</span>
                                        </h4>

                                        <div class="d-flex flex-wrap align-items-center gap-2">
                                            <h5 class="text-success fs-xs mb-0 ">

                                            </h5>
                                            <!-- <p class="text-muted mb-0">than last week</p> -->
                                        </div>
                                    </div>
                                </div><!--end col-->
                                <div class="col-md-6 col-xl-3">
                                    <p class="text-uppercase fw-medium text-muted text-truncate fs-sm d-flex align-items-center gap-2"><i class="ph-bag fs-xl"></i> <b style="font-size:18px"> Followup </b></p>
                                    <div class="p-3 border border-dashed rounded-2 " style="background-color: #0bb383 ;">
                                        <?php


                                        if (isset($_SESSION['c_id'])) {
                                            $app_qry3 = "SELECT 
                                        COUNT(id) AS total_customers,
                                        COUNT(CASE WHEN status = 1 THEN 1 END) AS active_customers
                                        FROM followup WHERE id='" . $_SESSION['c_id'] . "'";
                                        } elseif (isset($_SESSION['e_id'])) {
                                            $app_qry3 = "SELECT 
                                        COUNT(id) AS total_customers,
                                        COUNT(CASE WHEN status = 1 THEN 1 END) AS active_customers
                                        FROM followup WHERE id='" . $_SESSION['e_id'] . "'";
                                        } elseif (isset($_SESSION['cus_id'])) {
                                            $app_qry3 = "SELECT 
                                        COUNT(id) AS total_customers,
                                        COUNT(CASE WHEN status = 1 THEN 1 END) AS active_customers
                                        FROM followup WHERE id='" . $_SESSION['cus_id'] . "'";
                                        } else {
                                            $app_qry3 = "SELECT 
                                        COUNT(id) AS total_customers,
                                        COUNT(CASE WHEN status = 1 THEN 1 END) AS active_customers
                                        FROM followup";
                                        }
                                        $app_row3 = $ai_db->aiGetQuery($app_qry3);
                                        // Get the count value
                                        $total_count = isset($app_row3[0]['total_customers']) ? $app_row3[0]['total_customers'] : 0;
                                        ?>
                                        <h4>
                                            <span class="counter-value text-white" data-target="<?php echo $total_count; ?>">0</span>
                                        </h4>
                                        <div class="d-flex flex-wrap align-items-center gap-2">
                                            <h5 class="text-success fs-xs mb-0">
                                                <!-- <i class="ri-arrow-right-up-line fs-sm align-middle"></i> +8.13 % -->
                                            </h5>
                                            <!-- <p class="text-muted mb-0">than last week</p> -->
                                        </div>
                                    </div>
                                </div><!--end col-->
                                <div class="col-md-6 col-xl-3">
                                    <p class="text-uppercase fw-medium text-muted text-truncate fs-sm d-flex align-items-center gap-2"><i class="ph-users-three fs-xl"></i> <b style="font-size:18px"> Product </b></p>
                                    <div class="p-3 border border-dashed rounded-2" style="background-color: #7A4DF2 ;">

                                        <?php
                                        $app_qry4 = "SELECT 
                                        COUNT(id) AS total_customers,
                                        COUNT(CASE WHEN status = 1 THEN 1 END) AS active_customers
                                        FROM product";


                                        $app_row4 = $ai_db->aiGetQuery($app_qry4);

                                        // Get the count value
                                        $total_count = isset($app_row4[0]['total_customers']) ? $app_row4[0]['total_customers'] : 0;
                                        ?>
                                        <h4>
                                            <span class="counter-value text-white" data-target="<?php echo $total_count; ?>">0</span>
                                        </h4>
                                        <div class="d-flex flex-wrap align-items-center gap-2">
                                            <h5 class="text-success fs-xs mb-0">
                                                <!-- <i class="ri-arrow-right-up-line fs-sm align-middle"></i> +10.42 % -->
                                            </h5>
                                            <!-- <p class="text-muted mb-0">than last week</p> -->
                                        </div>
                                    </div>
                                </div><!--end col-->
                            </div><!--end row-->

                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="card" id="contactList">
                                <div class="card-header align-items-center d-flex">
                                    <h4 class="card-title mb-0 flex-grow-1">Recent Inquiry</h4>
                                    <div class="flex-shrink-0">
                                        <div class="dropdown card-header-dropdown sortble-dropdown">
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive table-card">
                                        <table id="inquiryTable" class="display table table-centered align-middle table-nowrap mb-0">
                                            <thead class="text-muted">
                                                <tr>
                                                    <th>Inquiry Date</th>
                                                    <th>Customer Name</th>
                                                    <th>Mobile No.</th>
                                                    <th>Inquiry Created By</th>
                                                    <th>Inquiry Assigned To</th>
                                                    <th>Source of Inquiry</th>
                                                    <th>Created At</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                if (isset($_SESSION['c_id'])) {
                                                    $qry = "SELECT * FROM `inquiry` WHERE company_id = '" . $_SESSION['c_id'] . "' ORDER BY id DESC LIMIT 10";
                                                } elseif (isset($_SESSION['e_id'])) {
                                                    $qry = "SELECT * FROM `inquiry` WHERE inquiry_assigned_to_id = '" . $_SESSION['e_id'] . "' ORDER BY id DESC LIMIT 10";
                                                } else {
                                                    $qry = "SELECT * FROM `inquiry` ORDER BY id DESC LIMIT 10";
                                                }

                                                $resultdashbord = $ai_db->aiGetQueryObj($qry);
                                                if (count($resultdashbord) > 0) {
                                                    foreach ($resultdashbord as $rowdd) {
                                                        $customerName = $ai_core->aiGetValue("inquiry", "customer_name", "id", $rowdd->customer_name);
                                                        $createdBy = $ai_core->aiGetValue("team_person", "team_person_type_name", "id", $rowdd->inquiry_created_by_id);
                                                        $assignedTo = $ai_core->aiGetValue("team_person", "team_person_type_name", "id", $rowdd->inquiry_assigned_to_id);
                                                        $source = $ai_core->aiGetValue("lead_source", "name", "id", $rowdd->source_of_inquiry_id);
                                                ?>
                                                        <tr>
                                                            <td><?php echo !empty($rowdd->created_at) ? date('d-m-Y g:i A', strtotime($rowdd->created_at)) : '-'; ?></td>
                                                            <td><?php echo !empty($rowdd->customer_name) ? htmlspecialchars($rowdd->customer_name) : '-'; ?></td>
                                                            <td><?php echo !empty($rowdd->mobile) ? htmlspecialchars($rowdd->mobile) : '-'; ?></td>
                                                            <td><?php echo !empty($createdBy) ? htmlspecialchars($createdBy) : '-'; ?></td>
                                                            <td><?php echo !empty($assignedTo) ? htmlspecialchars($assignedTo) : '-'; ?></td>
                                                            <td><?php echo !empty($source) ? htmlspecialchars($source) : '-'; ?></td>
                                                            <td><?php echo !empty($rowdd->created_at) ? date('d-m-Y g:i A', strtotime($rowdd->created_at)) : '-'; ?></td>
                                                        </tr>
                                                <?php
                                                    }
                                                } else {
                                                    echo "<tr><td colspan='7' class='text-center'>No inquiries found.</td></tr>";
                                                }
                                                ?>
                                            </tbody>
                                        </table>

                                    </div>
                                </div>

                            </div>
                        </div><!--end col-->

                        <div class="col-12 ">
                            <div class="card" id="contactList">
                                <div class="card-header align-items-center d-flex">
                                    <h4 class="card-title mb-0 flex-grow-1">Most Recent Customer</h4>

                                </div>
                                <div class="card-body">
                                    <div class="table-responsive table-card">
                                        <table id="inquiryTable" class="table table-centered align-middle table-nowrap mb-0">
                                            <thead class="text-muted">
                                                <tr>
                                                    <th>Customer Name</th>
                                                    <th>Contact Person name</th>
                                                    <th>Mobile Number</th>
                                                    <th>Price List</th>
                                                    <th>GST Number</th>
                                                    <th>Last Update</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                if (isset($_SESSION['c_id'])) {
                                                    $app_qry2 = " SELECT * FROM customer WHERE company_id ='" . $_SESSION['c_id'] . "' ORDER BY id DESC limit 10";
                                                } else {
                                                    $app_qry2 = "SELECT * FROM customer ORDER BY id DESC limit 10";
                                                }

                                                $resultdashbordcou = $ai_db->aiGetQueryObj($app_qry2);

                                                if (count($resultdashbordcou) > 0) {
                                                    foreach ($resultdashbordcou as $row_cou_das) {
                                                        $pricelist = $ai_core->aiGetValue("pricelist", "price_list_name", "id", $row_cou_das->pricelist_id);
                                                ?>
                                                        <tr>
                                                            <td><?php echo !empty($row_cou_das->customer_name) ? $row_cou_das->customer_name : '-'; ?></td>
                                                            <td><?php echo !empty($row_cou_das->contact_person_name) ? $row_cou_das->contact_person_name : '-'; ?></td>
                                                            <td><?php echo !empty($row_cou_das->mobile_no) ? $row_cou_das->mobile_no : '-'; ?></td>
                                                            <td><?php echo !empty($pricelist) ? $pricelist : '-'; ?></td>
                                                            <td><?php echo !empty($row_cou_das->gst_number) ? $row_cou_das->gst_number : '-'; ?></td>
                                                            <td><?php echo !empty($row_cou_das->updated_at) ? date("d-m-Y g:i A", strtotime($row_cou_das->updated_at)) : '-'; ?></td>
                                                        </tr>
                                                    <?php
                                                    }
                                                } else {
                                                    ?>
                                                    <tr>
                                                        <td colspan="6">No follow-up records found.</td>
                                                    </tr>
                                                <?php
                                                }
                                                ?>
                                            </tbody><!-- end tbody -->
                                        </table><!-- end table -->

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>



                </div>
                <!-- container-fluid -->
            </div>
            <!-- End Page-content -->

            <?php include("include/footer.php"); ?>
        </div>
        <!-- end main content-->

    </div>
    <!-- END layout-wrapper -->

    <!-- Modal -->



    <!--start back-to-top-->
    <button class="btn btn-dark btn-icon" id="back-to-top">
        <i class="bi bi-caret-up fs-3xl"></i>
    </button>
    <!--end back-to-top-->





    <!-- JAVASCRIPT -->
    <?php include("include/js.php"); ?>

    <!-- apexcharts init -->

    <?php include("demo.php"); ?>

</body>



</html>