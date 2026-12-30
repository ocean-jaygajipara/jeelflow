<?php
include('root/config.php');

$main_menu_id = MAIN_MENU_DASHBOARD;
$sub_menu_id = TRACKING_DASHBOARD_SUB_MENU;

if (!$ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag')) {
    $ai_core->aiGoPage("404.php");
}

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);





//echo json_encode($locations);
//exit;

if (isset($_REQUEST) && $_REQUEST['mode'] == 'get_team_person_details') {
    $team_person_id = $_REQUEST['team_person_id'];
    $date = date('Y-m-d', strtotime($_REQUEST['date']));
    // Get Team Person Details start
    $team_details = [];
    $route_result = [];

    $app_version = "1.0.0";
    $total_orders = 0;
    $total_quotations = 0;
    $total_visits = 0;
    $total_expense_pass_amount = 0;
    $total_expense_report_amount = 0;
    $total_followups = 0;

    $team_person_qry = "SELECT * FROM team_person WHERE id = '" . $team_person_id . "' and is_deleted = '" . IS_DELETED_NO . "'";
    $team_person_result = $ai_db->aiGetQueryObj($team_person_qry);

    if (!empty($team_person_result)) {
        $team_details['team_person_name'] = $team_person_result[0]->team_person_type_name;
        $team_details['team_person_contact'] = $team_person_result[0]->mobile_no;
        $app_version = $team_person_result[0]->app_version ?? "1.0.0";


        $qryOrder = "SELECT count(*) as order_total FROM sales_management WHERE created_by_id = '" . $team_person_id . "' and DATE(created_at) = '" . $date . "'and created_by_type= 'TEAM'  and sales_management_type = 'Order' and is_deleted = '" . IS_DELETED_NO . "'";
        $rowOrder = $ai_db->aiGetQueryObj($qryOrder);

        if (!empty($rowOrder)) {
            $total_orders = $rowOrder[0]->order_total;
        }

        $qryQuotation = "SELECT count(*) as quotation_total FROM sales_management WHERE created_by_id = '" . $team_person_id . "' and DATE(created_at) = '" . $date . "' and created_by_type= 'TEAM' and sales_management_type = 'Quotation' and is_deleted = '" . IS_DELETED_NO . "'";
        $rowQuotation = $ai_db->aiGetQueryObj($qryQuotation);

        //echo $qryQuotation;

        if (!empty($rowQuotation)) {
            $total_quotations = $rowQuotation[0]->quotation_total;
        }

        $qryExpense = "SELECT 
            SUM(amount) AS total_amount, 
            SUM(CASE WHEN expense_status = 'Pass' THEN pass_amount ELSE 0 END) AS total_pass_amount 
        FROM team_expense WHERE status = 'Active' AND sales_person = '" . $team_person_id . "' and DATE(exp_date) = '" . $date . "'";

        $rowExpense = $ai_db->aiGetQueryObj($qryExpense);

        if (!empty($rowExpense)) {
            $total_expense_pass_amount = $rowExpense[0]->total_pass_amount ?? 0;
            $total_expense_report_amount = $rowExpense[0]->total_amount ?? 0;
        }

        $qryVisit = "SELECT count(*) as visit_total FROM customer_visit WHERE team_id = '" . $team_person_id . "' and DATE(date_of_visit) = '" . $date . "'";
        $rowVisit = $ai_db->aiGetQueryObj($qryVisit);

        if (!empty($rowVisit)) {
            $total_visits = $rowVisit[0]->visit_total;
        }

        $qryFollowup = "SELECT count(*) as followup_total FROM followup WHERE created_by_id = '" . $team_person_id . "' and DATE(created_at) = '" . $date . "' and is_deleted = '" . IS_DELETED_NO . "'";
        $rowFollowup = $ai_db->aiGetQueryObj($qryFollowup);

        if (!empty($rowFollowup)) {
            $total_followups = $rowFollowup[0]->followup_total;
        }

        $team_details['app_version'] = $app_version;
        $team_details['total_orders'] = $total_orders;
        $team_details['total_quotation'] = $total_quotations;
        $team_details['total_visits'] = $total_visits;
        $team_details['total_expense_pass_amount'] = $total_expense_pass_amount;
        $team_details['total_expense_report_amount'] = $total_expense_report_amount;
        $team_details['total_followups'] = $total_followups;

        // Get Team Person Details end

        $pin_array = [];

        // Get sale executive tracking start
        $sale_executive_qry = "SELECT * FROM sale_executive_tracking WHERE DATE(created_at) = '" . $date . "' and created_by_id = '" . $team_person_id . "' and created_by_type = 'TEAM'";

        $sale_executive_result = $ai_db->aiGetQueryObj($sale_executive_qry);

        //echo $sale_executive_qry;die();
        $type = ['', 'Login', 'Logout', 'Attendance In', 'Attendance Out', 'Tracking Sync', 'Create Order', 'Create Customer', 'Add Expense', 'Visit', 'Add Inquiry', 'Edit Inquiry', 'Delete Inquiry', 'Add Follow-Up', 'Add Leave', 'Attendance AutoOut', 'Add Quotation'];
        if (!empty($sale_executive_result)) {
            foreach ($sale_executive_result as &$sale_executive) {
                $sale_executive_date = new DateTime($sale_executive->created_at);

                $google_map_array['date'] = $sale_executive_date->format('d M Y h:i:s A');
                $google_map_array['address'] = $sale_executive->app_address;
                $google_map_array['title'] = '<b>' . $type[$sale_executive->type] . '</b>';
                $google_map_array['type_id'] = $sale_executive->type;
                $google_map_array['latitude'] = $sale_executive->latitude;
                $google_map_array['longitude'] = $sale_executive->longitude;

                $text_color = 'text-primary';

                if ($type[$sale_executive->type] == 'Attendance In' || $type[$sale_executive->type] == 'Login') {
                    $text_color = 'text-success';
                }

                if ($type[$sale_executive->type] == 'Attendance Out' || $type[$sale_executive->type] == 'Logout') {
                    $text_color = 'text-danger';
                }
                $google_map_array['text_color'] = $text_color;

                if ($sale_executive->type == 9) {
                    $customer_visit_qry = "SELECT * FROM customer_visit WHERE id = '" . $sale_executive->type_reference_id . "'";

                    //echo $customer_visit_qry;die();
                    $customer_visit_result = $ai_db->aiGetQueryObj($customer_visit_qry);

                    if (!empty($customer_visit_result)) {
                        $customer_name = $ai_core->aiGetValue("customer", "customer_name", "id", $customer_visit_result[0]->customer_id);
                        $google_map_array['title'] = '<b>' . $type[$sale_executive->type] . '</b><br><b>Customer Name:</b> ' . $customer_name;
                    }
                }
                $pin_array[] = $google_map_array;
            }
        }
        // Get sale executive tracking end




        $response_result = array('status' => true, 'message' => 'Routes found', 'data' => $pin_array, 'team_details' => $team_details);
        echo json_encode($response_result);
        exit;
    }

    $response_result = array('status' => false, 'message' => 'No team person found');
    echo json_encode($response_result);
    exit;

    // Get Routes end

}

$login_type = $_SESSION['login_type'];
$parent_type = $_SESSION['parent_type'];

if ($login_type == 'ADMIN') {
    $team_person_qry = "SELECT * FROM team_person WHERE status = '" . STATUS_ACTIVE . "' and is_deleted = '" . IS_DELETED_NO . "'";
    $team_person_result = $ai_db->aiGetQueryObj($team_person_qry);
} else if ($parent_type == 0) {
    $team_person_qry = "SELECT * FROM team_person WHERE parent_type != '" . $parent_type . "' AND status = '" . STATUS_ACTIVE . "' AND is_deleted = '" . IS_DELETED_NO . "'";
    $team_person_result = $ai_db->aiGetQueryObj($team_person_qry);
} else {
    $team_person_qry = "SELECT * FROM team_person WHERE id = '" . $_SESSION['login_id'] . "' and is_deleted = '" . IS_DELETED_NO . "'";
    $team_person_result = $ai_db->aiGetQueryObj($team_person_qry);
}

$locations = [];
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
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.css" />


    <!-- <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" /> -->
    <!-- jsvectormap css -->
    <?php include("include/css.php"); ?>

    <link href="assets/css/bootstrap-datepicker3.min.css" rel="stylesheet" type="text/css">

    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">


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
                                                <span>Tracking Dashboard</span>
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
                                                <a href="<?php echo $pageurl . '?mode=add'; ?>" class="btn btn-success m-1 d-none" title="Add New">
                                                    <i class="mdi mdi-account-plus"></i> Add New
                                                </a>
                                            </div>
                                        <?php } ?>
                                    </div>

                                    <div class="card-body">
                                        <div id="tracking_wrapper" class="dataTables_wrapper dt-bootstrap5 no-footer">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="card shadow-sm p-3">

                                                        <div class="mb-3">
                                                            <h6 class="text-primary">Team Person</h6>
                                                            <select id="team_person" class="form-select select2">
                                                                <option value="">Select Person</option>
                                                                <?php foreach ($team_person_result as $team_row) { ?>
                                                                    <option value="<?php echo $team_row->id; ?>"><?php echo $team_row->team_person_type_name; ?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>

                                                        <div class="mb-3">
                                                            <h6 class="text-primary">Date</h6>
                                                            <input type="text" class="form-control" id="date" name="date" value="<?php echo date('d-m-Y'); ?>">
                                                        </div>
                                                        <div class="mb-3">
                                                            <button type="button" id="search_route_button" class="btn btn-danger">Route</button>
                                                        </div>
                                                        <div class="mt-3" id="team_person_details" style="display: none;">
                                                            <p class="mb-1"><strong><span id="team_person_name"></span></strong></p>
                                                            <p class="mb-1 text-muted" id="team_person_contact"></p>
                                                            <p class="mb-1">App Version: <span id="app_version"></span></p>
                                                            <p class="mb-1">Total Orders: <span id="total_orders"></span></p>
                                                            <p class="mb-1">Total Quotation: <span id="total_quotation"></span></p>
                                                            <p class="mb-1">Total Visits: <span id="total_visits"></span></p>
                                                            <p class="mb-1">Total Expense: <span id="total_expense_pass_amount"></span> / <span id="total_expense_report_amount"></span></p>
                                                            <p class="mb-1">Total Followups: <span id="total_followups"></span></p>
                                                        </div>
                                                        <div id="pin_details" style="display: none;">
                                                            <p class="mt-3"><strong><span>Pin Details</span></strong></p>
                                                            <div class="d-flex align-items-center" id="">
                                                                <img src="assets/images/map_pin/red-pin.png" width="30" alt="red-pin" style="margin-right: 8px;">
                                                                <p class="mb-0">Attendance In</p>
                                                            </div>
                                                            <div class="mt-3 d-flex align-items-center" id="">
                                                                <img src="assets/images/map_pin/black-pin.png" width="30" alt="black-pin" style="margin-right: 8px;">
                                                                <p class="mb-0">Attendance Out</p>
                                                            </div>
                                                            <div class="mt-3 d-flex align-items-center" id="">
                                                                <img src="assets/images/map_pin/blue-pin.png" width="30" alt="blue-pin" style="margin-right: 8px;">
                                                                <p class="mb-0">Customer Visit</p>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                                <div class="col-md-8">
                                                    <div class="card shadow-sm p-3">
                                                        <div id="map" style="height: 500px;"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mt-3">
                                                <div class="col-md-12">
                                                    <div class="btn-group" role="group">
                                                        <!-- <button type="button" class="btn btn-success m-1 btn-sm">
                                                            DEVICE INFO <i class="bi bi-info-circle"></i>
                                                        </button>

                                                        <button type="button" class="btn btn-light border m-1 btn-sm">PIN LISTS</button>

                                                        <button type="button" class="btn btn-dark text-white m-1 btn-sm">
                                                            CALL HISTORY <i class="bi bi-telephone"></i>
                                                        </button> -->

                                                        <button type="button" class="btn btn-danger text-white m-1 btn-sm" id="tracking_sync_show_btn">
                                                            <input type="checkbox" value="1" id="tracking_sync">
                                                            SYNC PIN
                                                        </button>

                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row mt-3">
                                                <div class="col-md-12">
                                                    <div class="card shadow-sm p-3">
                                                        <h6 class="text-primary">Attendance Details</h6>
                                                        <div id="routes" class="list-group">
                                                            Please Select Team Person To View Tracking History
                                                            <!-- <div class="list-group-item">
                                                                <span class="text-success">&#9679; Attendance IN</span>
                                                                <p class="mb-1 text-muted">11 Mar 2025 12:16:40 PM</p>
                                                                <p>252/11, Vijay Nagar, Kanpur, Uttar Pradesh</p>
                                                            </div>
                                                            <div class="list-group-item">
                                                                <span class="text-danger">&#9679; Attendance OUT</span>
                                                                <p class="mb-1 text-muted">11 Mar 2025 12:16:31 PM</p>
                                                                <p>259/7, Vijay Nagar, Kanpur, Uttar Pradesh</p>
                                                            </div>
                                                            <div class="list-group-item">
                                                                <span class="text-warning">&#9679; Inquiry Added</span>
                                                                <p class="mb-1 text-muted">11 Mar 2025 12:20:23 PM</p>
                                                                <p>Alpha One, Rajkot, Gujarat</p>
                                                            </div> -->
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- </div>

                                    <script>
                                        function initMap() {
                                            var map = new google.maps.Map(document.getElementById("map"), {
                                                zoom: 5,
                                                center: {
                                                    lat: 23.0225,
                                                    lng: 72.5714
                                                }
                                            });
                                            var flightPlanCoordinates = [{
                                                    lat: 22.3039,
                                                    lng: 70.8022
                                                }, // Rajkot
                                                {
                                                    lat: 26.4499,
                                                    lng: 80.3319
                                                } // Kanpur
                                            ];
                                            var flightPath = new google.maps.Polyline({
                                                path: flightPlanCoordinates,
                                                geodesic: true,
                                                strokeColor: "#0000FF",
                                                strokeOpacity: 1.0,
                                                strokeWeight: 2
                                            });
                                            flightPath.setMap(map);
                                        }
                                    </script>
                                    <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&callback=initMap" async defer></script> -->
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

        <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
        <script src="assets/js/bootstrap-datepicker3.min.js"></script>
        <!-- <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script src="https://unpkg.com/leaflet.motion/dist/leaflet.motion.min.js"></script> -->
        <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
        <script src="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.js"></script>
        <!-- <script>
            var map = L.map('map').setView([20.5937, 78.9629], 5); // Center over India

            L.tileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
                attribution: '© Google Maps'
            }).addTo(map);

            var customIcon = L.icon({
                iconUrl: 'assets/images/map_pin/red-pin.png',
                iconSize: [32, 32],
                iconAnchor: [16, 32],
                popupAnchor: [0, -32]
            });

            var customIconstop = L.icon({
                iconUrl: 'assets/images/map_pin/black-pin.png',
                iconSize: [32, 32],
                iconAnchor: [16, 32],
                popupAnchor: [0, -32]
            });

            var customIconTrakingSync = L.icon({
                iconUrl: 'assets/images/map_pin/mapbikeicon.png',
                iconSize: [32, 32],
                iconAnchor: [16, 32],
                popupAnchor: [0, -32]
            });

            var customIconVisit = L.icon({
                iconUrl: 'assets/images/map_pin/blue-pin.png',
                iconSize: [32, 32],
                iconAnchor: [16, 32],
                popupAnchor: [0, -32]
            });

            var markers = [];
            var polyline = null;
            var animationTimeout = null;
            var routingControl = null;
            var animatedMarker = null; // 🆕 New global marker for animation

            function animateMarkerAlongRoute(routeCoordinates, stopTypes) {
                let index = 0;
                animatedMarker = L.marker(routeCoordinates[0], {
                    icon: customIconTrakingSync
                }).addTo(map);

                function moveMarker() {
                    if (index >= routeCoordinates.length) return;

                    animatedMarker.setLatLng(routeCoordinates[index]);

                    const isVisit = stopTypes[index] === "visits";
                    const delay = isVisit ? 7000 : 100;

                    index++;
                    animationTimeout = setTimeout(moveMarker, delay);
                }

                moveMarker();
            }

            function stopMarkerAnimation() {
                clearTimeout(animationTimeout);
                if (animatedMarker) {
                    map.removeLayer(animatedMarker); // 🆕 Remove bike marker
                    animatedMarker = null;
                }
            }

            $(document).ready(function() {
                $('#date').datepicker({
                    datepicker: true,
                    autoclose: true,
                    dateFormat: 'dd-mm-yy',
                    maxDate: 0,
                });

                $(document).on('click', '#search_route_button', function() {
                    var team_person_id = $('#team_person').val();
                    var date = $('#date').val();

                    if (team_person_id === '') {
                        toastr.error("Please select a team person", "Validation Error");
                        return;
                    }

                    if (date === '') {
                        toastr.error("Please select a date", "Validation Error");
                        return;
                    }

                    // Clear previous data
                    stopMarkerAnimation();
                    markers.forEach(marker => map.removeLayer(marker));
                    markers = [];

                    if (routingControl) {
                        map.removeControl(routingControl);
                        routingControl = null;
                    }

                    if (polyline) {
                        map.removeLayer(polyline);
                        polyline = null;
                    }

                    $('#routes').html('');
                    $('#team_person_details').hide();
                    $('#pin_details').hide();
                    $('#team_person_name, #team_person_contact, #app_version, #total_orders, #total_quotation, #total_visits, #total_expense_pass_amount, #total_expense_report_amount, #total_followups').html('');

                    $.ajax({
                        url: 'tracking_dashboard.php',
                        type: 'POST',
                        data: {
                            mode: 'get_team_person_details',
                            team_person_id: team_person_id,
                            date: date
                        },
                        dataType: 'json',
                        success: function(response) {
                            if (response.status === true) {
                                $('#team_person_details').show();
                                $('#pin_details').show();
                                const td = response.team_details;
                                $('#team_person_name').html(td.team_person_name);
                                $('#team_person_contact').html(td.team_person_contact);
                                $('#app_version').html(td.app_version);
                                $('#total_orders').html(td.total_orders);
                                $('#total_quotation').html(td.total_quotation);
                                $('#total_visits').html(td.total_visits);
                                $('#total_expense_pass_amount').html(td.total_expense_pass_amount);
                                $('#total_expense_report_amount').html(td.total_expense_report_amount);
                                $('#total_followups').html(td.total_followups);

                                markers.forEach(marker => map.removeLayer(marker));
                                if (polyline) map.removeLayer(polyline);

                                const data = response.data;

                                if (data != "") {
                                    const attendanceIn = data.find(d => d.type_id == "3");
                                    const attendanceOut = data.find(d => d.type_id == "4");
                                    const visits = data.filter(d => d.type_id == "9");

                                    if (attendanceIn && attendanceOut && visits) {
                                        const fullRoute = [attendanceIn, ...visits, attendanceOut];

                                        const pathCoordinates = [];
                                        const bounds = [];
                                        const stopTypes = [];

                                        fullRoute.forEach(item => {
                                            if (item.latitude && item.longitude) {
                                                const popupContent = `<b>${item.title}</b><br><b>Location:</b> ${item.address}<br><span class='popup-date'>${item.date}</span>`;

                                                let markerIcon;
                                                if (item.type_id === "3") {
                                                    markerIcon = customIcon;
                                                } else if (item.type_id === "4") {
                                                    markerIcon = customIconstop;
                                                } else if (item.type_id === "9") {
                                                    markerIcon = customIconVisit;
                                                } else {
                                                    markerIcon = customIcon;
                                                }

                                                const marker = L.marker([item.latitude, item.longitude], {
                                                    icon: markerIcon
                                                }).addTo(map).bindPopup(popupContent);

                                                markers.push(marker);
                                                pathCoordinates.push([item.latitude, item.longitude]);
                                                bounds.push([item.latitude, item.longitude]);

                                                if (item.type_id == "3") {
                                                    stopTypes.push("start");
                                                } else if (item.type_id == "4") {
                                                    stopTypes.push("end");
                                                } else {
                                                    stopTypes.push("visit");
                                                }

                                                $('#routes').append(`
                                            <div class="list-group-item">
                                                <span class="${item.text_color}">&#9679; ${item.title}</span>
                                                <p class="mb-1 text-muted">${item.date}</p>
                                                <p>${item.address}</p>
                                            </div>
                                        `);
                                            }
                                        });

                                        if (pathCoordinates.length > 1) {
                                            routingControl = L.Routing.control({
                                                waypoints: pathCoordinates.map(coord => L.latLng(coord[0], coord[1])),
                                                createMarker: () => null,
                                                routeWhileDragging: false,
                                                addWaypoints: false,
                                                draggableWaypoints: false,
                                                fitSelectedRoutes: true,
                                                show: false
                                            }).addTo(map);

                                            routingControl.on('routesfound', function(e) {
                                                const route = e.routes[0];
                                                const coordinates = route.coordinates.map(c => [c.lat, c.lng]);
                                                animateMarkerAlongRoute(coordinates, stopTypes);
                                            });
                                        }

                                        if (bounds.length > 0) {
                                            map.fitBounds(bounds);
                                        }

                                    } else {
                                        $('#routes').html('Attendance In or Out data missing.');
                                    }

                                } else {
                                    stopMarkerAnimation();
                                    markers.forEach(marker => map.removeLayer(marker));
                                    markers = [];

                                    if (routingControl) {
                                        map.removeControl(routingControl);
                                        routingControl = null;
                                    }

                                    if (polyline) {
                                        map.removeLayer(polyline);
                                        polyline = null;
                                    }

                                    $('#routes').html('');
                                    $('#team_person_details').hide();
                                    $('#pin_details').hide();

                                    map.setView([20.5937, 78.9629], 5);
                                    toastr.warning("No route data found for this user on the selected date.");
                                }
                            } else {
                                $('#routes').html('No data found.');
                                $('#team_person_details').hide();
                                $('#pin_details').hide();
                                stopMarkerAnimation();
                            }
                        }
                    });
                });

                $(document).on('change', '#tracking_sync', function() {
                    $("#search_route_button").trigger("click");
                });
            });
        </script> -->

        <script>
            var map = L.map('map').setView([20.5937, 78.9629], 5); // Center over India

            L.tileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
                attribution: '© Google Maps'
            }).addTo(map);

            var customIcon = L.icon({
                iconUrl: 'assets/images/map_pin/red-pin.png',
                iconSize: [32, 32],
                iconAnchor: [16, 32],
                popupAnchor: [0, -32]
            });

            var customIconstop = L.icon({
                iconUrl: 'assets/images/map_pin/black-pin.png',
                iconSize: [32, 32],
                iconAnchor: [16, 32],
                popupAnchor: [0, -32]
            });

            var customIconTrakingSync = L.icon({
                iconUrl: 'assets/images/map_pin/mapbikeicon.png',
                iconSize: [32, 32],
                iconAnchor: [16, 32],
                popupAnchor: [0, -32]
            });

            var customIconVisit = L.icon({
                iconUrl: 'assets/images/map_pin/blue-pin.png',
                iconSize: [32, 32],
                iconAnchor: [16, 32],
                popupAnchor: [0, -32]
            });

            var markers = [];
            var polyline = null;
            var animationTimeout = null;
            var routingControl = null;
            var animatedMarker = null;

            function animateMarkerAlongRoute(routeCoordinates, stopTypes) {
                let index = 0;
                animatedMarker = L.marker(routeCoordinates[0], {
                    icon: customIconTrakingSync
                }).addTo(map);

                function moveMarker() {
                    if (index >= routeCoordinates.length) return;

                    animatedMarker.setLatLng(routeCoordinates[index]);

                    const isVisit = stopTypes[index] === "visits";
                    const delay = isVisit ? 7000 : 100;

                    index++;
                    animationTimeout = setTimeout(moveMarker, delay);
                }

                moveMarker();
            }

            function stopMarkerAnimation() {
                clearTimeout(animationTimeout);
                if (animatedMarker) {
                    map.removeLayer(animatedMarker);
                    animatedMarker = null;
                }
            }

            $(document).ready(function() {
                $('#date').datepicker({
                    datepicker: true,
                    autoclose: true,
                    dateFormat: 'dd-mm-yy',
                    maxDate: 0,
                });

                $(document).on('click', '#search_route_button', function() {
                    var team_person_id = $('#team_person').val();
                    var date = $('#date').val();

                    if (team_person_id === '') {
                        toastr.error("Please select a team person", "Validation Error");
                        return;
                    }

                    if (date === '') {
                        toastr.error("Please select a date", "Validation Error");
                        return;
                    }

                    // Clear previous data
                    stopMarkerAnimation();
                    markers.forEach(marker => map.removeLayer(marker));
                    markers = [];

                    if (routingControl) {
                        map.removeControl(routingControl);
                        routingControl = null;
                    }

                    if (polyline) {
                        map.removeLayer(polyline);
                        polyline = null;
                    }

                    $('#routes').html('');
                    $('#team_person_details').hide();
                    $('#pin_details').hide();
                    $('#team_person_name, #team_person_contact, #app_version, #total_orders, #total_quotation, #total_visits, #total_expense_pass_amount, #total_expense_report_amount, #total_followups').html('');

                    $.ajax({
                        url: 'tracking_dashboard.php',
                        type: 'POST',
                        data: {
                            mode: 'get_team_person_details',
                            team_person_id: team_person_id,
                            date: date
                        },
                        dataType: 'json',
                        success: function(response) {
                            if (response.status === true) {
                                $('#team_person_details').show();
                                $('#pin_details').show();
                                const td = response.team_details;
                                $('#team_person_name').html(td.team_person_name);
                                $('#team_person_contact').html(td.team_person_contact);
                                $('#app_version').html(td.app_version);
                                $('#total_orders').html(td.total_orders);
                                $('#total_quotation').html(td.total_quotation);
                                $('#total_visits').html(td.total_visits);
                                $('#total_expense_pass_amount').html(td.total_expense_pass_amount);
                                $('#total_expense_report_amount').html(td.total_expense_report_amount);
                                $('#total_followups').html(td.total_followups);

                                markers.forEach(marker => map.removeLayer(marker));
                                if (polyline) map.removeLayer(polyline);

                                const data = response.data;

                                if (data && data.length > 0) {
                                    const attendanceIn = data.find(d => d.type_id == "3");
                                    const attendanceOut = data.find(d => d.type_id == "4");
                                    const visits = data.filter(d => d.type_id == "9");

                                    if (attendanceIn || attendanceOut || visits.length > 0) {
                                        const fullRoute = [];

                                        if (attendanceIn) fullRoute.push(attendanceIn);
                                        if (visits.length > 0) fullRoute.push(...visits);
                                        if (attendanceOut) fullRoute.push(attendanceOut);

                                        const pathCoordinates = [];
                                        const bounds = [];
                                        const stopTypes = [];

                                        fullRoute.forEach(item => {
                                            if (item.latitude && item.longitude) {
                                                const popupContent = `<b>${item.title}</b><br><b>Location:</b> ${item.address}<br><span class='popup-date'>${item.date}</span>`;

                                                let markerIcon;
                                                if (item.type_id === "3") {
                                                    markerIcon = customIcon;
                                                } else if (item.type_id === "4") {
                                                    markerIcon = customIconstop;
                                                } else if (item.type_id === "9") {
                                                    markerIcon = customIconVisit;
                                                } else {
                                                    markerIcon = customIcon;
                                                }

                                                const marker = L.marker([item.latitude, item.longitude], {
                                                    icon: markerIcon
                                                }).addTo(map).bindPopup(popupContent);

                                                markers.push(marker);
                                                pathCoordinates.push([item.latitude, item.longitude]);
                                                bounds.push([item.latitude, item.longitude]);

                                                if (item.type_id == "3") {
                                                    stopTypes.push("start");
                                                } else if (item.type_id == "4") {
                                                    stopTypes.push("end");
                                                } else {
                                                    stopTypes.push("visit");
                                                }

                                                $('#routes').append(`
                                            <div class="list-group-item">
                                                <span class="${item.text_color}">&#9679; ${item.title}</span>
                                                <p class="mb-1 text-muted">${item.date}</p>
                                                <p>${item.address}</p>
                                            </div>
                                        `);
                                            }
                                        });

                                        if (pathCoordinates.length > 1) {
                                            routingControl = L.Routing.control({
                                                waypoints: pathCoordinates.map(coord => L.latLng(coord[0], coord[1])),
                                                createMarker: () => null,
                                                routeWhileDragging: false,
                                                addWaypoints: false,
                                                draggableWaypoints: false,
                                                fitSelectedRoutes: true,
                                                show: false
                                            }).addTo(map);

                                            routingControl.on('routesfound', function(e) {
                                                const route = e.routes[0];
                                                const coordinates = route.coordinates.map(c => [c.lat, c.lng]);
                                                animateMarkerAlongRoute(coordinates, stopTypes);
                                            });
                                        } else if (bounds.length > 0) {
                                            map.fitBounds(bounds);
                                        }

                                    } else {
                                        $('#routes').html('Attendance In or Out data missing.');
                                    }

                                } else {
                                    stopMarkerAnimation();
                                    markers.forEach(marker => map.removeLayer(marker));
                                    markers = [];

                                    if (routingControl) {
                                        map.removeControl(routingControl);
                                        routingControl = null;
                                    }

                                    if (polyline) {
                                        map.removeLayer(polyline);
                                        polyline = null;
                                    }

                                    $('#routes').html('');
                                    $('#team_person_details').hide();
                                    $('#pin_details').hide();

                                    map.setView([20.5937, 78.9629], 5);
                                    toastr.warning("No route data found for this user on the selected date.");
                                }
                            } else {
                                $('#routes').html('No data found.');
                                $('#team_person_details').hide();
                                $('#pin_details').hide();
                                stopMarkerAnimation();
                            }
                        }
                    });
                });

                $(document).on('change', '#tracking_sync', function() {
                    $("#search_route_button").trigger("click");
                });
            });
        </script>

</body>

</html>