<?php
include('root/config.php');


// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);





//echo json_encode($locations);
//exit;

if(isset($_REQUEST) && $_REQUEST['mode'] == 'get_team_person_details')
{
    $team_person_id = $_REQUEST['team_person_id'];
    $date = date('Y-m-d',strtotime($_REQUEST['date']));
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

    $team_person_qry = "SELECT * FROM team_person WHERE id = '".$team_person_id."' and is_deleted = '".IS_DELETED_NO."'";
    $team_person_result = $ai_db->aiGetQueryObj($team_person_qry);

    if(!empty($team_person_result))
    {
        $team_details['team_person_name'] = $team_person_result[0]->team_person_type_name;
        $team_details['team_person_contact'] = $team_person_result[0]->mobile_no;
        $app_version = $team_person_result[0]->app_version ?? "1.0.0";
        
        
        $qryOrder = "SELECT count(*) as order_total FROM sales_management WHERE created_by_id = '".$team_person_id."' and DATE(created_at) = '".$date."'and created_by_type= 'TEAM'  and sales_management_type = 'Order' and is_deleted = '".IS_DELETED_NO."'";
        $rowOrder = $ai_db->aiGetQueryObj($qryOrder);

        if(!empty($rowOrder))
        {
            $total_orders = $rowOrder[0]->order_total;
        }

        $qryQuotation = "SELECT count(*) as quotation_total FROM sales_management WHERE created_by_id = '".$team_person_id."' and DATE(created_at) = '".$date."' and created_by_type= 'TEAM' and sales_management_type = 'Quotation' and is_deleted = '".IS_DELETED_NO."'";
        $rowQuotation = $ai_db->aiGetQueryObj($qryQuotation);

        //echo $qryQuotation;
    
        if(!empty($rowQuotation))
        {
            $total_quotations = $rowQuotation[0]->quotation_total;
        }

        $qryExpense = "SELECT 
            SUM(amount) AS total_amount, 
            SUM(CASE WHEN expense_status = 'Pass' THEN pass_amount ELSE 0 END) AS total_pass_amount 
        FROM team_expense WHERE status = 'Active' AND sales_person = '".$team_person_id."' and DATE(exp_date) = '".$date."'";

        $rowExpense = $ai_db->aiGetQueryObj($qryExpense);

        if(!empty($rowExpense))
        {
            $total_expense_pass_amount = $rowExpense[0]->total_pass_amount ?? 0;
            $total_expense_report_amount = $rowExpense[0]->total_amount ?? 0;
        }

        $qryVisit = "SELECT count(*) as visit_total FROM customer_visit WHERE team_id = '".$team_person_id."' and DATE(created_at) = '".$date."'";
        $rowVisit = $ai_db->aiGetQueryObj($qryVisit);

        if(!empty($rowVisit))
        {
            $total_visits = $rowVisit[0]->visit_total;
        }

        $qryFollowup = "SELECT count(*) as followup_total FROM followup WHERE created_by_id = '".$team_person_id."' and DATE(created_at) = '".$date."' and is_deleted = '".IS_DELETED_NO."'";
        $rowFollowup = $ai_db->aiGetQueryObj($qryFollowup);

        if(!empty($rowFollowup))
        {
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

        // Get Attendance start
        $attendance_qry = "SELECT * FROM attendance WHERE DATE(created_date) = '".$date."' and team_id = '".$team_person_id."' and is_deleted = '".IS_DELETED_NO."'";

        $attendance_result = $ai_db->aiGetQueryObj($attendance_qry);

        if(!empty($attendance_result))
        {
            foreach($attendance_result as &$attendance)
            {
                
                $attendance_dateString = $attendance->date;
                $attendance_timeString  = $attendance->time;
    
                $attendance_fullDateTime = $attendance_dateString . " " . $attendance_timeString;
                $attendance_date = new DateTime($attendance_fullDateTime);
        
                $attendance_array['date'] = $attendance_date->format('d M Y h:i:s A');
                $attendance_array['address'] = $attendance->address;
                $attendance_array['title'] = '<b>Attendance '.$attendance->inout_status.'</b>';
                $attendance_array['latitude'] = $attendance->latitude;
                $attendance_array['longitude'] = $attendance->longitude;
                $attendance_array['text_color'] = $attendance->inout_status == 'In' ? 'text-success' : 'text-danger';
                $pin_array[] = $attendance_array;
            }
        }
        // Get Attendance end

        // Get Inquiries start
        $inquiry_qry = "SELECT * FROM inquiry WHERE DATE(created_at) = '".$date."' and created_by_id = '".$team_person_id."' and created_by_type = 'TEAM' and type = 'Inquiry' and is_deleted = '".IS_DELETED_NO."'";
        $inquiry_result = $ai_db->aiGetQueryObj($inquiry_qry);

        if(!empty($inquiry_result))
        {
            foreach($inquiry_result as $inquiry)
            {
                $inquiry_date = new DateTime($inquiry->created_at);
                $inquiry_array['date'] = $inquiry_date->format('d M Y h:i:s A');
                $inquiry_array['address'] = $inquiry->customer_address;
                $inquiry_array['title'] = '<b>Added Inquiry</b>';
                $inquiry_array['latitude'] = $inquiry->latitude;
                $inquiry_array['longitude'] = $inquiry->longitude;
                $inquiry_array['text_color'] = 'text-primary';
                $pin_array[] = $inquiry_array;
            }
        }

        // Get Inquiries end


        // Get Customer start
        $customer_qry = "SELECT * FROM customer WHERE DATE(created_at) = '".$date."' and created_by = '".$team_person_id."' and created_by_type = 'TEAM' and is_deleted = '".IS_DELETED_NO."'";
        $customer_result = $ai_db->aiGetQueryObj($customer_qry);

        if(!empty($customer_result))
        {
            foreach($customer_result as $customer)
            {
                $customer_date = new DateTime($customer->created_at);
                $customer_array['date'] = $customer_date->format('d M Y h:i:s A');
                $customer_array['address'] = $customer->address_line1;
                $customer_array['title'] = '<b>Added Customer</b>';
                $customer_array['latitude'] = $customer->latitude;
                $customer_array['longitude'] = $customer->longitude;
                $customer_array['text_color'] = 'text-primary';
                $pin_array[] = $customer_array;
            }
        }

        // Get Customer end

        // Get Customer Visit start
        $customer_visit_qry = "SELECT * FROM customer_visit WHERE DATE(created_at) = '".$date."' and team_id = '".$team_person_id."'";
        $customer_visit_result = $ai_db->aiGetQueryObj($customer_visit_qry);

        if(!empty($customer_visit_result))
        {
            foreach($customer_visit_result as $customer_visit)
            {
                $customer_visit_date = new DateTime($customer_visit->created_at);
                $customer_visit_array['date'] = $customer_visit_date->format('d M Y h:i:s A');
                $customer_visit_array['address'] = $customer_visit->visit_location;
                $customer_visit_array['title'] = '<b>Added Visit</b>';
                $customer_visit_array['latitude'] = $customer_visit->latitude;
                $customer_visit_array['longitude'] = $customer_visit->longitude;
                $customer_visit_array['text_color'] = 'text-primary';
                $pin_array[] = $customer_visit_array;
            }
        }

        // Get Customer Visit end

        // Get Quotation start
        $qryQuotationPin = "SELECT * FROM sales_management WHERE created_by_id = '".$team_person_id."' and DATE(created_at) = '".$date."' and created_by_type= 'TEAM' and sales_management_type = 'Quotation' and is_deleted = '".IS_DELETED_NO."'";
        $quotation_pin_result = $ai_db->aiGetQueryObj($qryQuotationPin);

        if(!empty($quotation_pin_result))
        {
            foreach($quotation_pin_result as $quotation_pin)
            {
                $quotation_pin_date = new DateTime($quotation_pin->created_at);
                $quotation_pin_array['date'] = $quotation_pin_date->format('d M Y h:i:s A');
                $quotation_pin_array['address'] = $quotation_pin->address;
                $quotation_pin_array['title'] = '<b>Added Quotation</b>';
                $quotation_pin_array['latitude'] = $quotation_pin->latitude;
                $quotation_pin_array['longitude'] = $quotation_pin->longitude;
                $quotation_pin_array['text_color'] = 'text-primary';
                $pin_array[] = $quotation_pin_array;
            }
        }

        // Get Quotation end

        // Get Sales Order start
        $qrySalesOrderPin = "SELECT * FROM sales_management WHERE created_by_id = '".$team_person_id."' and DATE(created_at) = '".$date."' and created_by_type= 'TEAM' and sales_management_type = 'Order' and is_deleted = '".IS_DELETED_NO."'";
        $sales_order_pin_result = $ai_db->aiGetQueryObj($qrySalesOrderPin);

        if(!empty($sales_order_pin_result))
        {
            foreach($sales_order_pin_result as $sales_order_pin)
            {
                $sales_order_pin_date = new DateTime($sales_order_pin->created_at);
                $sales_order_pin_array['date'] = $sales_order_pin_date->format('d M Y h:i:s A');
                $sales_order_pin_array['address'] = $sales_order_pin->address;
                $sales_order_pin_array['title'] = '<b>Added Order</b>';
                $sales_order_pin_array['latitude'] = $sales_order_pin->latitude;
                $sales_order_pin_array['longitude'] = $sales_order_pin->longitude;
                $sales_order_pin_array['text_color'] = 'text-primary';
                $pin_array[] = $sales_order_pin_array;
            }
        }

        // Get Sales Order end

        // Get Expense start
        $qryExpensePin = "SELECT * FROM team_expense WHERE status = 'Active' AND sales_person = '".$team_person_id."' and DATE(exp_date) = '".$date."'";

        $expense_pin_result = $ai_db->aiGetQueryObj($qryExpensePin);

        if(!empty($expense_pin_result))
        {
            foreach($expense_pin_result as $expense_pin)
            {
                $expense_pin_date = new DateTime($expense_pin->exp_date);
                $expense_pin_array['date'] = $expense_pin_date->format('d M Y');
                $expense_pin_array['address'] = $expense_pin->location;
                $expense_pin_array['title'] = '<b>Added Expense</b>';
                $expense_pin_array['latitude'] = $expense_pin->latitude;
                $expense_pin_array['longitude'] = $expense_pin->longitude;
                $expense_pin_array['text_color'] = 'text-primary';
                $pin_array[] = $expense_pin_array;
            }
        }

        // Get Expense end

        // Get Leave start
        $qryLeavePin = "SELECT * FROM leave_application WHERE is_deleted = '".IS_DELETED_NO."' and hr_id = '".$team_person_id."' and DATE(create_date) = '".$date."'";

        $leave_pin_result = $ai_db->aiGetQueryObj($qryLeavePin);

        if(!empty($leave_pin_result))
        {
            foreach($leave_pin_result as $leave_pin)
            {
                $leave_pin_date = new DateTime($leave_pin->create_date);
                $leave_pin_array['date'] = $leave_pin_date->format('d M Y h:i:s A');
                $leave_pin_array['address'] = $leave_pin->location;
                $leave_pin_array['title'] = '<b>Added Leave</b>';
                $leave_pin_array['latitude'] = $leave_pin->latitude;
                $leave_pin_array['longitude'] = $leave_pin->longitude;
                $leave_pin_array['text_color'] = 'text-primary';
                $pin_array[] = $leave_pin_array;
            }
        }
        // Get Leave end
        
        $response_result = array('status'=>true,'message'=>'Routes found','data'=>$pin_array,'team_details'=>$team_details);
        echo json_encode($response_result);
        exit;
    }

    $response_result = array('status'=>false,'message'=>'No team person found');
    echo json_encode($response_result);
    exit;
   
    // Get Routes end

}

$team_person_qry = "SELECT * FROM team_person WHERE status = '".STATUS_ACTIVE."' and is_deleted = '".IS_DELETED_NO."'";
$team_person_result = $ai_db->aiGetQueryObj($team_person_qry);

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

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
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
                                                            <select id="team_person" class="form-select">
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
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <!-- <script>
        var map = L.map('map').setView([20.5937, 78.9629], 5);
        L.tileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
            attribution: '© Google Maps'
        }).addTo(map);

        var customIcon = L.icon({
            iconUrl: 'https://cdn-icons-png.flaticon.com/64/684/684908.png',
            iconSize: [32, 32],
            iconAnchor: [16, 32],
            popupAnchor: [0, -32]
        });

        var locations = <?php echo json_encode($locations); ?>;
        var pathCoordinates = []; 
        var bounds = [];

        locations.forEach(function(location) {
            var popupContent = "<b>Attendance - </b> " + location.type + "<br>" +"<b>Location:</b> " + location.location + "<br>" +
                "<span class='popup-date'>" + location.created_at + "</span>";

            var marker = L.marker([location.latitude, location.longitude], {
                    icon: customIcon
                }).addTo(map)
                .bindPopup(popupContent);

            pathCoordinates.push([location.latitude, location.longitude]);
            bounds.push([location.latitude, location.longitude]);
        });

        if (pathCoordinates.length > 1) {
            var polyline = L.polyline(pathCoordinates, {
                color: 'blue',
                weight: 4, 
                opacity: 0.7,
                dashArray: '5, 10'
            }).addTo(map);
        }

        if (bounds.length > 0) {
            map.fitBounds(bounds);
        }
    </script> -->
    <script>
         var map = L.map('map').setView([20.5937, 78.9629], 5); // Initial Map Setup
        L.tileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
            attribution: '© Google Maps'
        }).addTo(map);

        var customIcon = L.icon({
            iconUrl: 'https://cdn-icons-png.flaticon.com/64/684/684908.png',
            iconSize: [32, 32],
            iconAnchor: [16, 32],
            popupAnchor: [0, -32]
        });

        var markers = []; 
        var polyline; 
    </script>

    <script>

        $(document).ready(function () {

            $('#date').datepicker({
                datepicker: true,
                autoclose: true,
                dateFormat: 'dd-mm-yy',
                maxDate: 0,
		    });
           
            $(document).on('click', '#search_route_button', function () {

                var team_person_id = $('#team_person').val();
                var date = $('#date').val();

                if(team_person_id == '') {
                    toastr.error("Please select a team person", "Validation Error");
                    return;
                }

                if(date == '') {
                    toastr.error("Please select a date", "Validation Error");
                    return;
                }

                $('#routes').html('');
                
                $('#team_person_details').hide();
                $('#app_version').html('');
                $('#team_person_name').html('');
                $('#team_person_contact').html('');
                $('#app_version').html('');
                $('#total_orders').html('');
                $('#total_quotation').html('');
                $('#total_visits').html('');
                $('#total_expense_pass_amount').html('');
                $('#total_expense_report_amount').html('');
                $('#total_followups').html('');

                $.ajax({
                    url: 'tracking_dashboard.php',
                    type: 'POST',
                    data: {mode: 'get_team_person_details', team_person_id: team_person_id, date: date},
                    dataType: 'json',
                    success: function (response) {
                        if(response.status == true) {

                            $('#team_person_details').show();

                            $('#team_person_name').html(response.team_details.team_person_name);
                            $('#team_person_contact').html(response.team_details.team_person_contact);
                            $('#app_version').html(response.team_details.app_version);
                            $('#total_orders').html(response.team_details.total_orders);
                            $('#total_quotation').html(response.team_details.total_quotation);
                            $('#total_visits').html(response.team_details.total_visits);
                            $('#total_expense_pass_amount').html(response.team_details.total_expense_pass_amount);
                            $('#total_expense_report_amount').html(response.team_details.total_expense_report_amount);
                            $('#total_followups').html(response.team_details.total_followups);
                            
                            if(response.data.length > 0) {

                                $.each(response.data, function (index, item) {
                                
                                    var route = `<div class="list-group-item">
                                                <span class="${item.text_color}">&#9679; ${item.title}</span>
                                                <p class="mb-1 text-muted">${item.date}</p>
                                                <p>${item.address}</p>
                                            </div>`;
                                    $('#routes').append(route);
                                });
                                

                                // Google Map Start 
                                markers.forEach(marker => map.removeLayer(marker)); // Remove previous markers and polyline

                                if(polyline) {
                                    map.removeLayer(polyline);
                                }

                                var pathCoordinates = [];
                                var bounds = [];

                                $.each(response.data, function (index, item) {

                                    if(item.latitude && item.longitude)
                                    {
                                        console.log(item);
                                        var popupContent = "<b>" + item.title + "</b><br>" +"<b>Location:</b> " + item.address + "<br>" +
                                        "<span class='popup-date'>" + item.date + "</span>";


                                        var marker = L.marker([item.latitude, item.longitude], {
                                            icon: customIcon
                                        }).addTo(map)
                                        .bindPopup(popupContent);

                                        markers.push(marker);

                                        pathCoordinates.push([item.latitude, item.longitude]);
                                        bounds.push([item.latitude, item.longitude]);
                                    }
                                });


                                    // Draw polyline if more than one coordinate exists
                                    if (pathCoordinates.length > 1) {
                                        polyline = L.polyline(pathCoordinates, {
                                            color: 'blue',
                                            weight: 4, 
                                            opacity: 0.7,
                                            dashArray: '5, 10'
                                        }).addTo(map);
                                    }

                                    // Fit map to markers
                                    if (bounds.length > 0) {
                                        map.fitBounds(bounds);
                                    }

                            }
                            else
                            {
                                // Remove previous markers and polyline
                                markers.forEach(marker => map.removeLayer(marker));

                                if(polyline) {
                                    map.removeLayer(polyline);
                                }
                                $('#routes').html('Attendance data not found');
                                
                            }
                        }
                        else 
                        {
                            // Remove previous markers and polyline
                            markers.forEach(marker => map.removeLayer(marker));

                            if(polyline) {
                                map.removeLayer(polyline);
                            }
                            $('#routes').html('');
                            $('#team_person_details').hide();
                        }
                    }
                });
            });
        });


        
    </script>


</body>

</html>