<?php
include('root/config.php');
$page_nmadd = " Add Team attendance ";
$page_nmupdate = " Edit Team attendance ";
$page_nmview = " View Team attendance ";

$page_nm = "Team Attendance ";
$pageUrl = "team_attedance.php";
$tableName = "attendance";

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$main_menu_id = MAIN_MENU_HR_TEAM;
$sub_menu_id = TEAM_ATTENDANCE_SUB_MENU;

if (!$ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag')) {
    $ai_core->aiGoPage("404.php");
}

if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag') == false && $_REQUEST['mode'] == 'add') {
    $ai_core->aiGoPage("404.php");
}

if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag') == false && $_REQUEST['mode'] == 'edit') {
    $ai_core->aiGoPage("404.php");
}

// LISTING (Only active records excluding deleted ones)
$team_person_type_id = isset($_POST['team_person_type_id']) ? trim($_POST['team_person_type_id']) : '';
$date = isset($_POST['date']) ? trim($_POST['date']) : '';
$inout_status = isset($_POST['inout_status']) ? trim($_POST['inout_status']) : '';

$qryAttendance = "SELECT a.*, tp.*, a.address AS address FROM $tableName a left join team_person tp on tp.id = a.team_id WHERE a.is_deleted = 'No'";
$isFilterApplied = !empty($_REQUEST['filter'])
    || !empty($_POST['team_person_type_id'])
    || !empty($_POST['date'])
    || !empty($_POST['inout_status']);

// if (!empty($team_person_type_id)) {
//     $qryAttendance .= " AND a.team_id = '$team_person_type_id'";
// }


// if (!empty($date)) {
//     $qryAttendance .= " AND a.date = '$date'";
// }
// if (!empty($inout_status)) {
//     $qryAttendance .= " AND a.inout_status = '$inout_status'";
// }

$qryAttendance .= " ORDER BY a.id DESC";
$attendanceRow = $ai_db->aiGetQueryObj($qryAttendance);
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
    <div id="layout-wrapper">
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
                    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Image Preview</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body text-center">
                                    <img id="modalImg" src="" class="img-fluid">
                                </div>

                            </div>
                        </div>
                    </div>
                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                                        <li class="breadcrumb-item">
                                            <a class="" href="#HRTeam" data-bs-toggle="collapse" role="button"
                                                aria-expanded="false" aria-controls="HRTeam">
                                                <span>HR / Team</span>
                                            </a>
                                        </li>
                                        <li class="breadcrumb-item active"><a href="<?php echo $pageUrl; ?>"><?php echo $page_nm; ?></a></li>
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

                    <div class="card">
                        <div class="card-header d-flex align-items-center justify-content-between" style="padding: 10px 15px;">
                            <h6 class="card-title mb-0"> <?php echo $page_nm; ?> Filter </h6>
                            <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-expanded="<?php echo $isFilterApplied ? 'true' : 'false'; ?>" aria-controls="filterCollapse">
                                <i class="fa-solid fa-filter"></i>
                            </button>
                        </div>
                        <div class="collapse <?php echo $isFilterApplied ? 'show' : ''; ?>" id="filterCollapse">
                            <div class="card-body">
                                <form method="POST" action="" class="row g-2">
                                    <div class="row g-3" style="margin-bottom: 40px">
                                        <!-- Person Name -->
                                        <?php
                                        $teamPersonTypeQuery = "SELECT id, team_person_type_name FROM team_person";
                                        $teamPersonTypeResult = $ai_db->aiGetQueryObj($teamPersonTypeQuery);
                                        $selectedTeamPersonTypeId = $_POST["team_person_type_id"] ?? '';
                                        ?>

                                        <div class="col-md-3">
                                            <label for="team_person_type_id" class="form-label fw-bold">Select Team Person Name</label>
                                            <select name="team_person_type_id" id="team_person_type_id" class="form-select select2 table_filter">
                                                <option value="">Select Team Person Name</option>
                                                <?php foreach ($teamPersonTypeResult as $type): ?>
                                                    <option value="<?= $type->id ?>" <?= ($selectedTeamPersonTypeId == $type->id) ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($type->team_person_type_name) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>


                                        <!-- From Date -->
                                        <div class="col-md-3">
                                            <label for="from_date" class="form-label">From Date</label>
                                            <input type="date" name="from_date" id="from_date" class="form-control table_filter" value="<?= $from_date ?? '' ?>">
                                        </div>

                                        <!-- To Date -->
                                        <div class="col-md-3">
                                            <label for="to_date" class="form-label">To Date</label>
                                            <input type="date" name="to_date" id="to_date" class="form-control table_filter" value="<?= $to_date ?? '' ?>">
                                        </div>


                                        <!-- In / Out Status -->
                                        <div class="col-md-3">
                                            <label for="inout_status" class="form-label">In / Out Status</label>
                                            <select name="inout_status" id="inout_status" class="form-select select2 table_filter" placeholder="Enter In / Out Status">
                                                <option value="">Select In / Out Status</option>
                                                <option value="In" <?= ($inout_status == 'In' ? 'selected' : ''); ?>>In</option>
                                                <option value="Out" <?= ($inout_status == 'Out' ? 'selected' : ''); ?>>Out</option>

                                            </select>
                                        </div>

                                        <!-- Buttons -->
                                        <div class="col-md-3 d-flex align-items-end">
                                            <a href="<?php echo SITE_URL . $pageUrl . '?filter=open'; ?>" class="btn btn-secondary me-2">Reset</a>
                                        </div>
                                        <br />
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0"> <?php echo $page_nm; ?> </h5>
                                    <!-- <?php if (@$_REQUEST['mode'] != 'add') { ?>
                                            <div class="d-flex justify-content-end ">
                                                <a id="delete_all" class="btn btn-danger m-1 d-none">
                                                    <i class="mdi mdi-trash-can"></i>
                                                </a>
                                                <a href="<?php echo $pageurl . '?mode=add'; ?>" class="btn btn-success m-1" title="Add New">
                                                    <i class="mdi mdi-account-plus"></i> Add New
                                                </a>
                                            </div>
                                        <?php } ?> -->
                                </div>

                                <div class="card-body">

                                    <div id="example_wrapper" class="dataTables_wrapper dt-bootstrap5 no-footer">
                                        <div class="row">
                                            <div class="col-sm-12 col-md-6">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-12 table-responsive">
                                                <table id="team_attendance"
                                                    class="table table-bordered  nowrap table-striped align-middle dataTable no-footer dtr-inline"
                                                    style="width: 100%;" aria-describedby="example_info">
                                                    <thead>
                                                        <tr>
                                                            <th style="text-align: center; font-weight: bold;">Sr No.</th>
                                                            <th style="text-align: center; font-weight: bold;">Company Name</th>
                                                            <th style="text-align: center; font-weight: bold;">Team Person Name </th>
                                                            <th style="text-align: center; font-weight: bold;">Mobile No.</th>
                                                            <th style="text-align: center; font-weight: bold;">Date and Time</th>
                                                            <th style="text-align: center; font-weight: bold;">In/Out</th>
                                                            <th style="text-align: center; font-weight: bold;">Image</th>
                                                            <th style="width: 20px;">Address</th>
                                                        </tr>
                                                    </thead>
                                                    <!-- <tbody>
                                                        <?php
                                                        $counter = 1;
                                                        if (COUNT($attendanceRow) > 0) {
                                                            foreach ($attendanceRow as $row) {
                                                        ?>
                                                                <tr>
                                                                    <td><?php echo $counter++; ?></td>
                                                                    <td><?php echo $ai_core->aiGetValue("company", "company_name", "id", $row->company_id); ?></td>
                                                                    <td><?php echo $ai_core->aiGetValue("team_person", "team_person_type_name", "id", $row->team_id); ?></td>
                                                                    <td><?php echo $ai_core->aiGetValue("team_person", "mobile_no", "id", $row->team_id); ?></td>
                                                                    <td><?php echo formatDateTime($row->date . ' ' . $row->time, 'd-m-Y h:i A'); ?></td>
                                                                    <td><?php echo $row->inout_status; ?></td>
                                                                    <td>
                                                                        <img src="uploads/attendance/<?php echo $row->image_path; ?>"
                                                                            alt="Thumbnail"
                                                                            class="img-thumbnail attendance-img"
                                                                            style="height:50px; cursor:pointer;"
                                                                            data-bs-toggle="modal"
                                                                            data-bs-target="#imageModal"
                                                                            data-src="uploads/attendance/<?php echo $row->image_path; ?>">
                                                                    </td>

                                                                    <td><?php echo $row->address; ?></td>
                                                                </tr>
                                                        <?php }
                                                        } ?>
                                                    </tbody> -->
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
            <?php include("include/footer.php"); ?>
        </div>
    </div>
    <?php include("include/js.php"); ?>
    <script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>

    <script>
        $(document).ready(function() {
            let company_id = "<?php echo COMPANY_ID; ?>";


            var table = $('#team_attendance').DataTable({
                "serverSide": true,
                "processing": true,
                "searching": false,
                ajax: {
                    url: site_url + 'ajax/get_attendance.php',
                    type: 'POST',
                    data: function(d) {
                        d.callFrom = 'web';
                        d.company_id = company_id;
                        d.team_person_type_id = $("#team_person_type_id").val();
                        d.inout_status = $("#inout_status").val();
                        d.action = 'paginate';
                        d.custom_search = $('#search-box').val();
                        let fromDate = $("#from_date").val();
                        let toDate = $("#to_date").val();

                        if (fromDate && toDate) {
                            d.from_date = fromDate;
                            d.to_date = toDate;
                        }
                    },

                },
                columns: [{
                        data: 'sr no'
                    },
                    {
                        data: 'company name'
                    },
                    {
                        data: 'team person name'
                    },
                    {
                        data: 'mobile no'
                    },
                    {
                        data: 'date'
                    },
                    {
                        data: 'In Out'
                    },
                    {
                        data: 'image_path'
                    },
                    {
                        data: 'address'
                    },
                ],
                "pageLength": 10,
                "ordering": false,
                "dom": '<"top"rt<"bottom"<"row"<"col-sm-6"l><"col-sm-6"p>><"clear">><"info-row"i>>',
            });


            jQuery(document).on('change', '.table_filter', function(e) {
                e.preventDefault();
                console.log("Filter changed");

                // Make sure your DataTable instance is properly referenced
                if (typeof table !== 'undefined') {
                    table.draw();
                } else {
                    console.warn('DataTable instance "table" not found.');
                }
            });
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const modalImg = document.getElementById("modalImg");

            document.addEventListener("click", function(e) {
                if (e.target && e.target.classList.contains("attendance-img")) {
                    const src = e.target.getAttribute("data-src");
                    modalImg.setAttribute("src", src);
                }
            });
        });
    </script>


</body>

</html>