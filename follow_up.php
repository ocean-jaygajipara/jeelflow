<?php
include('root/config.php');
$pageUrl = "follow_up.php";
$imageUrl = "image/follow_up/";

// error_reporting(E_ALL);

$main_menu_id = MAIN_MENU_MARKETING;
$sub_menu_id = FOLLOW_UP_SUB_MENU;
$session_id = $_SESSION['aid'];
// echo $session_id;
// exit;

if (!$ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag')) {
    $ai_core->aiGoPage("404.php");
}

if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag') == false && $_REQUEST['mode'] == 'add') {
    $ai_core->aiGoPage("404.php");
}

if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag') == false && $_REQUEST['mode'] == 'edit') {
    $ai_core->aiGoPage("404.php");
}

$page_nmadd = " Add Followup";
$page_nmupdate = " Edit Followup";
$page_nmview = " View Followup";
$page_nm = "Followup";

if ($_GET['mode'] != '') {
    $id = (int) $_REQUEST['id'];

    if ($_GET['mode'] == 'delete' && $id != '') {
        $ai_db->aiQuery("UPDATE followup SET is_deleted = 'Yes' WHERE id = $id");
        $ai_core->aiGoPage($pageUrl . "?msg=3");
    }

    $qry = "SELECT * FROM followup";
    $result = $ai_db->aiGetQueryObj($qry);
}


$qryFollowup = "SELECT 
    fs.followup_status_name, 
    CASE 
        WHEN f.customer_id IS NULL OR f.customer_id = '' THEN i.customer_name 
        ELSE c.customer_name 
    END AS customer_name, 
    i.inquiry_number, 
    CASE 
        WHEN f.customer_id IS NULL OR f.customer_id = '' THEN i.person_name 
        ELSE c.contact_person_name 
    END AS person_name, 
    f.* 
FROM followup f 
LEFT JOIN inquiry i ON i.id = f.inquiry_id 
LEFT JOIN customer c ON c.id = f.customer_id 
LEFT JOIN followup_status fs ON fs.id = f.status 
WHERE f.is_deleted = 'No'";

// Filters
$isFilterApplied = !empty($_REQUEST['filter'])
    || !empty($_POST['person_name_id'])
    || !empty($_POST['followup_type'])
    || !empty($_POST['selected_date']);

$selectedPersonId = $_POST["person_name_id"] ?? '';
$selectedType = $_POST["followup_type"] ?? '';
$selectedDate = $_POST["selected_date"] ?? '';
$today = date('Y-m-d');

// Team Person Filter
// if (!empty($selectedPersonId)) {
//     $qryFollowup .= " AND i.id = '" . intval($selectedPersonId) . "'";
// }

// // FollowUp Type Filter
// switch ($selectedType) {
//     case 'today_pending':
//         $qryFollowup .= " AND DATE(f.followup_reminder_date) = '$today' AND f.status NOT IN (1)"; // Assuming 1 = Completed
//         break;
//     case 'today_all':
//         $qryFollowup .= " AND DATE(f.followup_reminder_date) = '$today'";
//         break;
//     case 'future_pending':
//         $qryFollowup .= " AND DATE(f.followup_reminder_date) > '$today' AND f.status NOT IN (1)";
//         break;
//     case 'pending_all':
//         $qryFollowup .= " AND f.status NOT IN (1)";
//         break;
//     case 'all':
//     default:
//         // No extra filter for 'all'
//         break;
// }

// // Date Filter
// if (!empty($selectedDate)) {
//     $dateParts = explode(' - ', $selectedDate);
//     if (count($dateParts) == 2) {
//         $startDate = date('Y-m-d', strtotime(trim($dateParts[0])));
//         $endDate = date('Y-m-d', strtotime(trim($dateParts[1])));
//         $qryFollowup .= " AND DATE(f.created_at) BETWEEN '$startDate' AND '$endDate'";
//     } else {
//         $singleDate = date('Y-m-d', strtotime($selectedDate));
//         $qryFollowup .= " AND DATE(f.created_at) = '$singleDate'";
//     }
// }

$qryFollowup .= " ORDER BY f.id DESC";

$rowFollowups = $ai_db->aiGetQueryObj($qryFollowup);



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
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <!-- Daterangepicker CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css">

    <?php include("include/css.php"); ?>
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

                                    <div class="col-md-3">
                                        <label for="person_name_id" class="form-label fw-bold">Select Team Person</label>
                                        <select name="person_name_id" id="person_name_id" class="form-select table_filter">
                                            <option value="">Select Team Person</option>
                                            <?php
                                            $selectedPersonName = $_POST["person_name_id"] ?? ''; // Preserve selected value
                                            $personQuery = "SELECT id, team_person_type_name FROM team_person";
                                            $personResult = $ai_db->aiGetQueryObj($personQuery);
                                            foreach ($personResult as $person) {
                                                $selected = ($selectedPersonName == $person->id) ? "selected" : "";
                                                echo "<option value='{$person->id}' {$selected}>{$person->team_person_type_name}</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>


                                    <div class="col-md-3">
                                        <label for="followup_type" class="form-label fw-bold">FollowUp Type</label>
                                        <select name="followup_type" id="followup_type" class="form-select table_filter">
                                            <option value="">Select FollowUp Type</option>
                                            <option value="all" selected>All</option>
                                            <option value="today_pending">Today Pending Followup</option>
                                            <option value="today_all">Today All Followup</option>
                                            <option value="future_pending">Future Pending Followup</option>
                                            <option value="pending_all">Pending All Followup</option>
                                        </select>
                                    </div>


                                    <div class="col-md-3">
                                        <label for="from_date" class="form-label fw-bold">From Date</label>
                                        <input type="date" name="from_date" id="from_date" class="form-control table_filter"
                                            value="<?= $_POST['from_date'] ?? '' ?>" required>
                                    </div>

                                    <div class="col-md-3">
                                        <label for="to_date" class="form-label fw-bold">To Date</label>
                                        <input type="date" name="to_date" id="to_date" class="form-control table_filter"
                                            value="<?= $_POST['to_date'] ?? '' ?>" required>
                                    </div>

                                    <script>
                                        const fromDate = document.getElementById('from_date');
                                        const toDate = document.getElementById('to_date');

                                        fromDate.addEventListener('change', () => {
                                            toDate.min = fromDate.value;
                                        });

                                        toDate.addEventListener('change', () => {
                                            if (fromDate.value && toDate.value && toDate.value < fromDate.value) {
                                                alert("To Date cannot be earlier than From Date.");
                                                toDate.value = '';
                                            }
                                        });
                                    </script>



                                    <!-- Filter and Reset Buttons -->
                                    <div class="col-md-auto d-flex gap-2">

                                        <a href="<?php echo SITE_URL . $pageUrl . '?filter=open'; ?>" class="btn btn-secondary" id="resetButton">
                                            <i class="fa-solid fa-arrows-rotate"></i>
                                        </a>



                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">

                            <div class="card-header d-flex justify-content-between align-items-center">
                                <div class="mt-1">
                                    <h1 class="card-title mb-6 fw-bold" style="font-size: 25px;">Follow Up Details</h1>
                                </div>
                                <button type="button" id="delete_all" class="btn btn-danger" style="display: none;">
                                    <i class="fas fa-trash-alt me-1"></i> Delete Selected
                                </button>

                            </div>

                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="followup_table" class="table table-bordered table-hover align-middle nowrap w-100">
                                        <thead class="text-center">
                                            <tr>
                                                <th style="width: 20px; text-align: center;">
                                                    <div class="form-check" style="margin: 0; display: flex; justify-content: center;">
                                                        <input class="form-check-input fs-base" type="checkbox" id="select_all" value="" style="cursor: pointer;">
                                                    </div>
                                                </th>
                                                <th>Action</th>
                                                <th>Sr No.</th>
                                                <th>Description</th>
                                                <th>Team Person Name</th>
                                                <th>Response</th>
                                                <th>Reference No</th>
                                                <th>Customer Detail</th>
                                                <th>Person Name</th>
                                                <th>Created Date and Time</th>
                                                <th>Followup Date and Time</th>
                                                <th>Followup Status</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php  ?>
    </div>
    </div>
    </div>


    <div class="modal fade" id="followupModal" tabindex="-1" aria-labelledby="followupModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Follow-up History</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="followupModalBody">
                    <!-- Data will be loaded here -->
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="responseModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true" style="display: none;">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <form id="followupForm">
                    <div class="modal-header">
                        <h5 class="modal-title" id="varyingcontentModalLabel">Add Followup Response</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body p-5">
                        <input type="hidden" name="followup_id" id="followup_id">
                        <input type="hidden" name="inquiry_id" id="inquiry_id">
                        <input type="hidden" name="customer_id" id="customer_id">

                        <div class="row">
                            <!-- Follow-up Remark -->
                            <div class="mb-3 col-6">
                                <label class="form-label">Response <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="response" id="response"></textarea>
                            </div>

                            <!-- Follow-up Through -->
                            <div class="mb-3 col-6">
                                <label class="form-label">Follow-up Action <span class="text-danger">*</span></label>
                                <select class="form-select" name="followup_action" id="followup_action" required>
                                    <option value="">Select Follow-up Action</option>
                                    <option value="Next Follow-up">Next Follow-up</option>
                                    <option value="End Follow-up">End Follow-up</option>
                                </select>
                            </div>

                            <div class="mb-3 col-6" id="followup_status" style="display: none;">
                                <label class="form-label">Follow-up Status <span class="text-danger">*</span></label>
                                <?php
                                $qryFollowupStatus = "SELECT * FROM followup_status where is_deleted = 'No' and status = 'Active'";
                                $rowFollowupStatus = $ai_db->aiGetQueryObj($qryFollowupStatus);
                                ?>
                                <select <?= ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?> class="form-select" id="followup_status_id" name="followup_status_id" required>
                                    <?php foreach ($rowFollowupStatus as $status) { ?>
                                        <option value="<?= $status->id; ?>"><?= $status->followup_status_name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" id="add_followup_response">Add Followup Response</button>
                    </div>
                </form>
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
                    <form id="addFollowupForm">
                        <input type="hidden" name="inquiry_id" id="inquiry_id" />
                        <input type="hidden" name="customer_id" id="customer_id" />
                        <input type="hidden" name="followup_inquiry_assigned_to_id" id="followup_inquiry_assigned_to_id" value="<?php echo $_SESSION['aid']; ?>" />

                        <div class="row">
                            <!-- Company Name -->
                            <div class="mb-3 col-6">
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
                                    <?php foreach ($rowCompany as $company) {
                                        $selected = ($selectedCompanyID == $company->id || ($singleCompany && $singleCompany->id == $company->id)) ? 'selected' : '';
                                    ?>
                                        <option value="<?= $company->id; ?>" <?= $selected; ?>><?= $company->company_name; ?></option>
                                    <?php } ?>
                                </select>
                            </div>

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
                                <select class="form-select" name="followup_through" id="followup_through">
                                    <option value="">Select Follow-up Through</option>
                                    <option value="Call">Call</option>
                                    <option value="SMS">SMS</option>
                                    <option value="Email">Email</option>
                                </select>
                            </div>

                            <!-- Follow-up Status -->
                            <div class="mb-3 col-6">
                                <label class="form-label">Follow-up Status <span class="text-danger">*</span></label>
                                <select class="form-select class_followup_status_id" name="followup_status_id" id="followup_status_id">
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

    <?php include("include/footer.php"); ?>
    </div>

    <div class="rightbar-overlay"></div>
    <?php include("include/js.php"); ?>
    <script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>


    <script src="assets/js/pages/form-wizard.init.js"></script>
    <!-- <script src="assets/js/pages/invoice-create.init.js"></script> -->
    <script src="assets/js/custom.js"></script>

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

            $('#responseModal').on('shown.bs.modal', function() {
                $('#followup_status_id').select2({
                    dropdownParent: $('#responseModal'),
                    width: '100%'
                });

                $('#followup_action').select2({
                    dropdownParent: $('#responseModal'),
                    width: '100%'
                });
            });

            $('#addFollowupModal').on('shown.bs.modal', function() {
                $('#followup_through').select2({
                    dropdownParent: $('#addFollowupModal'),
                    width: '100%'
                });

                $('.class_followup_status_id').select2({
                    dropdownParent: $('#addFollowupModal'),
                    width: '100%'
                });
            });


        });
    </script>

    <script>
        $(document).ready(function() {

            let company_id = "<?php echo COMPANY_ID; ?>";

            console.log("company_id 511", company_id);
            var table = $('#followup_table').DataTable({
                serverSide: true,
                processing: true,
                searching: false,
                ajax: {
                    url: site_url + 'ajax/followup_ajax.php',
                    type: 'POST',
                    data: function(d) {
                        d.callFrom = 'web';
                        d.company_id = company_id;
                        d.action = 'paginate';
                        d.session_id = "<?php echo $session_id; ?>";
                        d.person_name_id = $('#person_name_id').val();
                        d.followup_type = $('#followup_type').val();
                        d.from_date = $('#from_date').val();
                        d.to_date = $('#to_date').val();



                    }

                },
                columns: [{
                        data: 'checkbox'
                    },
                    {
                        data: 'action'
                    },
                    {
                        data: 'sr no'
                    },
                    {
                        data: 'description'
                    },
                    {
                        data: 'team person name'
                    },
                    {
                        data: 'response'
                    },
                    {
                        data: 'reference no'
                    },
                    {
                        data: 'customer detail'
                    },
                    {
                        data: 'person name'
                    },
                    {
                        data: 'created date'
                    },
                    {
                        data: 'followup date'
                    },
                    {
                        data: 'followup status'
                    },
                ],
                pageLength: 10,
                ordering: false,
                dom: '<"top"rt<"bottom"<"row"<"col-sm-6"l><"col-sm-6"p>><"clear">><"info-row"i>>'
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
                            url: "ajax_all_delete.php", // Your PHP file
                            method: "POST",
                            data: {
                                followup_delete: 'followup_delete',
                                checkbox_value: checkbox_value
                            },
                            success: function(response) {
                                Swal.fire({
                                    title: "Deleted!",
                                    text: "Follow-up(s) deleted successfully!",
                                    icon: 'success',
                                    showCancelButton: false,
                                    customClass: {
                                        confirmButton: 'btn btn-success w-xs me-2 mt-2',
                                    },
                                    buttonsStyling: false,
                                    showCloseButton: false
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        location.reload(); // or reload DataTable if using AJAX
                                    }
                                });
                            }
                        });

                    } else {
                        // Do nothing or refresh if needed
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
                });
            }
        });

        // mutliple followup
        $(document).on('change', '#select_all, input[name="checked_id[]"]', function() {
            let checkedValues = $('input[name="checked_id[]"]:checked').map(function() {
                return $(this).val();
            }).get(); // Get array of selected values

            // Show/hide the Delete Selected button
            if (checkedValues.length > 0) {
                $('#delete_all').show(); // Or removeClass('d-none')
            } else {
                $('#delete_all').hide(); // Or addClass('d-none')
            }

            // Optional: Pass selected IDs to hidden input
            $('#checked_ids').val(checkedValues.join(',')); // comma-separated string
        });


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
                                followup_delete: 'followup_delete',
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

        $(document).on('click', '.open-followup-modal', function() {
            var inquiryId = $(this).data('inquiry-id');

            $.ajax({
                url: 'fetch_followup_by_inquiry.php',
                type: 'POST',
                data: {
                    inquiry_id: inquiryId
                },
                success: function(response) {
                    $('#followupModalBody').html(response);
                    $('#followupModal').modal('show');
                }
            });
        });
    </script>
    <script>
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

        $(document).ready(function() {


            var addFollowup = localStorage.getItem('add_followup');
            if (addFollowup === 'Yes') {
                var followupId = localStorage.getItem('followup_id');
                var inquiryId = localStorage.getItem('inquiry_id');
                var customerId = localStorage.getItem('customer_id');

                $('#addFollowupModal').modal('show');
                $('#addFollowupForm #inquiry_id').val(inquiryId);
                $('#addFollowupForm #customer_id').val(customerId);
                $('#addFollowupForm #followup_status_id').val(localStorage.getItem('status_id'));

                localStorage.setItem('add_followup', 'No');
                localStorage.setItem('followup_id', '');
                localStorage.setItem('inquiry_id', '');
                localStorage.setItem('customer_id', '');
            }
        });

        $('#add_followup').click(function(e) {
            e.preventDefault();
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

            if (followup_status_id == '') {
                toastr.error('Follow-up Status is required!');
                isValid = false;
            }

            if (isValid == true) {
                var formdata = new FormData($('#addFollowupForm')[0]);
                var mode = $('#mode').val();
                var customer_id = $('#addFollowupForm #customer_id').val();
                var inquiry_id = $('#addFollowupForm #inquiry_id').val();

                if (inquiry_id != '') {
                    formdata.append('action', 'add_followup');
                } else {
                    formdata.append('action', 'add_customer_followup');
                }

                $('#addFollowupForm').find(':disabled').each(function() {
                    $(this).prop('disabled', false);
                    formdata.append($(this).attr('name'), $(this).val());
                    $(this).prop('disabled', true);
                });

                $('#add_followup').prop('disabled', true);
                $('#add_followup').attr('disabled', 'disabled');
                $('#add_followup').css({
                    'background': '#514ff1',
                    'opacity': '0.65',
                    'cursor': 'none'
                });

                $.ajax({
                    url: 'ajax/followup_ajax.php',
                    type: 'POST',
                    data: formdata,
                    dataType: 'json',
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        $('#add_followup').removeAttr('disabled');
                        if (response.statusCode == 200) {
                            toastr.success(response.message);
                        } else {
                            toastr.error(response.message);
                        }
                        setTimeout(function() {
                            window.location.href = "<?php echo $pageUrl; ?>";
                        }, 1000);
                    }
                });
            }
        });

        $(document).on('click', '#add_followup_response', function(e) {
            e.preventDefault();
            var response = $('#response').val();
            var followup_action = $('#followup_action').val();
            var isValid = true;

            if (response == '') {
                toastr.error('Follow-up response is required!');
                isValid = false;
            }

            if (followup_action == '') {
                toastr.error('Follow-up Action is required!');
                isValid = false;
            }

            if (isValid == true) {
                var formdata = new FormData($('#followupForm')[0]);
                var mode = $('#mode').val();
                formdata.append('action', 'add_followup_response');

                $('#followupForm').find(':disabled').each(function() {
                    $(this).prop('disabled', false);
                    formdata.append($(this).attr('name'), $(this).val());
                    $(this).prop('disabled', true);
                });

                $('#add_followup_response').prop('disabled', true);
                $('#add_followup_response').attr('disabled', 'disabled');
                $('#add_followup_response').css({
                    'background': '#514ff1',
                    'opacity': '0.65',
                    'cursor': 'none'
                });

                localStorage.setItem('add_followup', 'No');
                if (followup_action == 'Next Follow-up') {
                    var followup_id = localStorage.getItem('followup_id');
                    var inquiry_id = localStorage.getItem('inquiry_id');
                    var customer_id = localStorage.getItem('customer_id');

                    localStorage.setItem('followup_id', followup_id);
                    localStorage.setItem('add_followup', 'Yes');
                }

                var inquiry_id = localStorage.getItem('inquiry_id');
                var customer_id = localStorage.getItem('customer_id');
                var followup_inquiry_assigned_to_id = localStorage.getItem('followup_inquiry_assigned_to_id');
                formdata.append('inquiry_id', inquiry_id);
                formdata.append('customer_id', customer_id);
                formdata.append('followup_inquiry_assigned_to_id', followup_inquiry_assigned_to_id);

                $.ajax({
                    url: 'ajax/followup_ajax.php',
                    type: 'POST',
                    data: formdata,
                    dataType: 'json',
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        $('#add_followup_response').removeAttr('disabled');
                        if (response.statusCode == 200) {
                            toastr.success(response.message);
                        } else {
                            toastr.error(response.message);
                        }
                        setTimeout(function() {
                            window.location.href = "<?php echo $pageUrl; ?>";
                        }, 1000);
                    }
                });
            }
        });

        function showResponseModal(followup_id, customer_id, inquiry_id, status_id) {
            $('#responseModal').modal('show');
            $('#followup_id').val(followup_id);
            $('#followup_status_id').val(status_id);

            localStorage.setItem('status_id', status_id);
            localStorage.setItem('inquiry_id', inquiry_id);
            localStorage.setItem('customer_id', customer_id);
        }

        $('#followup_action').on('change', function() {
            if ($(this).val() == 'Next Follow-up') {
                $('#followup_status').hide();
            } else {
                $('#followup_status').show();
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>

    <!-- Daterangepicker JS -->
    <script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

    <script>
        $(document).ready(function() {
            let selectedDate = "<?php echo $_POST['selected_date'] ?? ''; ?>"; // Get selected date from PHP

            $('#selected_date').daterangepicker({
                locale: {
                    format: 'DD-MM-YYYY'
                },
                autoApply: true,
                showDropdowns: true,
                minDate: moment().subtract(1, 'years'),
                maxDate: moment().add(1, 'years'),
                alwaysShowCalendars: true,
                autoUpdateInput: false, // Prevent auto-filling unless a date is selected
                ranges: {
                    'Today': [moment(), moment()],
                    'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                    'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                    'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                    'This Month': [moment().startOf('month'), moment().endOf('month')],
                    'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                }
            });

            // If a date is already selected, set it in the input field
            if (selectedDate !== '') {
                $('#selected_date').val(selectedDate);
            }

            // Update the input field when a date is selected
            $('#selected_date').on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('DD-MM-YYYY') + ' - ' + picker.endDate.format('DD-MM-YYYY'));
            });
        });
    </script>
</body>

</html>