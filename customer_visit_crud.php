<?php
include('root/config.php');
$page_nmadd = " Add Customer Visit";
$page_nmupdate = " Edit Customer Visit";
$page_nmview = " View Customer Visit";

$page_nm = "Customer Visit";
$pageUrl = "customer_visit_crud.php";

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$main_menu_id = MAIN_MENU_CUSTOMER;
$sub_menu_id = VISIT_SUB_MENU;

if (!$ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag')) {
    $ai_core->aiGoPage("404.php");
}

if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag') == false && $_REQUEST['mode'] == 'add') {
    $ai_core->aiGoPage("404.php");
}

if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag') == false && $_REQUEST['mode'] == 'edit') {
    $ai_core->aiGoPage("404.php");
}

if ($_GET['mode'] != '') {
    $id = (int) $_REQUEST['id'];

    if (isset($_POST['btn_submit'])) {
        $company_id = trim($_POST['company_id']);
        $country_id = trim($_POST['country_id']);
        $state_id = trim($_POST['state_id']);
        $tax_name = trim($_POST['tax_name']);
        $tax_value = trim($_POST['value']);
        $status = "Active";

        // DUPLICATE CHECK CONDITION
        $duplicateCheckQuery = "SELECT * FROM product_tax 
                                WHERE tax_name = '$tax_name' 
                                AND company_id = '$company_id'
                                AND country_id = '$country_id'
                                AND state_id = '$state_id'
                                AND is_deleted != '1'"; // ignore deleted records

        // Exclude current record in edit mode
        if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {
            $duplicateCheckQuery .= " AND id != '$id'";
        }
        $duplicateResult = $ai_db->aiGetQueryObj($duplicateCheckQuery);

        if (count($duplicateResult) > 0) {
            // Duplicate found
            $duplicateError = "Tax Name already exists for the selected company, country, and state!";
        } else {
            // ADD RECORD
            if ($_POST['id'] == '' && $_POST['mode'] == 'add') {
                $query = "INSERT INTO product_tax SET 
                    company_id = '$company_id',
                    country_id = '$country_id',
                    state_id = '$state_id',
                    tax_name = '$tax_name',
                    tax_value = '$tax_value',
                    status = '$status',
                    is_deleted = '0'";
                $ai_db->aiQuery($query);
                $ai_core->aiGoPage($pageUrl . "?msg=1");
            }

            // EDIT RECORD
            if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {
                $editqry = "UPDATE product_tax SET 
                        company_id = '$company_id',
                        country_id = '$country_id',
                        state_id = '$state_id',
                        tax_name = '$tax_name',
                        tax_value = '$tax_value',
                        status = '$status'
                        WHERE id = $id";
                $ai_db->aiQuery($editqry);
                $ai_core->aiGoPage($pageUrl . "?msg=2");
            }
        }
    }

    // DELETE RECORD (SOFT DELETE)
    if ($_GET['mode'] == 'delete' && $id != '') {
        $qry_del = "UPDATE customer_visit SET is_deleted = 'Yes' WHERE id=" . $id;
        $ai_db->aiQuery($qry_del);
        $ai_core->aiGoPage($pageUrl . "?msg=3");
    }

    // FETCH RECORD FOR EDIT/VIEW
    if ($id != '') {
        $qry = "SELECT * FROM customer_visit WHERE id=" . $id;
        $row_edit = $ai_db->aiGetQueryObj($qry);
    }
} else {

    // FETCH ALL RECORDS FOR LISTING (EXCLUDE SOFT DELETED)
    $isFilterApplied = !empty($_REQUEST['filter']) || !empty($_POST['selected_date']) || !empty($_POST['team_person_type_id']);
    $qryCustomerVisit = "SELECT * FROM customer_visit WHERE 1"; // Ensure 'WHERE' is present

    if (!empty($_POST['team_person_type_id'])) {

        $team_person_type_id = trim($_POST["team_person_type_id"]);
        $qryCustomerVisit .= " AND team_id='$team_person_type_id'";
    }


    if (!empty($_POST["selected_date"])) {
        $selectedDate = trim($_POST["selected_date"]);
        $dateParts = explode(' - ', $selectedDate);

        if (count($dateParts) == 2) {
            // Date range (start_date - end_date)
            $startDate = date('Y-m-d', strtotime($dateParts[0]));
            $endDate = date('Y-m-d', strtotime($dateParts[1]));
            $qryCustomerVisit .= " AND DATE(date_of_visit) BETWEEN '$startDate' AND '$endDate'";
        } else {
            // Single date
            $qryCustomerVisit .= " AND DATE(date_of_visit) = '" . date('Y-m-d', strtotime($selectedDate)) . "'";
        }
    }

    $qryCustomerVisit .= " AND is_deleted='No' ORDER BY id DESC";
    $customerVisitRow = $ai_db->aiGetQueryObj($qryCustomerVisit);
}

if ($id != '' && empty($duplicateError)) {
    $qryCustomerVisit = "SELECT * FROM customer_visit WHERE id = $id";
    $customerVisitRow = $ai_db->aiGetQueryObj($qryCustomerVisit);
}

if (!empty($duplicateError)) {
    $mc_row[0] = (object)[
        'company_id' => $company_id,
        'tax_name' => $tax_name,
        'tax_value' => $tax_value
    ];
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
    <!-- Daterangepicker CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css">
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
                                        <li class="breadcrumb-item active"><a href="customer_visit_crud.php"><?php echo $page_nm; ?></a></li>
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
                                    <!-- Form Fields -->
                                </div>

                            </div>
                        </div>
                    <?php } else { ?>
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
                                                <label for="team_person_type_id" class="form-label fw-bold">Select Team Person Name</label>
                                                <select name="team_person_type_id" id="team_person_type_id" class="form-select select2 table_filter">
                                                    <option value="">Select Team Person Name</option>
                                                    <?php
                                                    $selectedTeamPersonTypeId = $_POST["team_person_type_id"] ?? '';
                                                    $teamPersonTypeQuery = "SELECT id, team_person_type_name FROM team_person";
                                                    $teamPersonTypeResult = $ai_db->aiGetQueryObj($teamPersonTypeQuery);

                                                    foreach ($teamPersonTypeResult as $type) {
                                                        $selected = ($selectedTeamPersonTypeId == $type->id) ? "selected" : "";
                                                        echo "<option value='{$type->id}' {$selected}>{$type->team_person_type_name}</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>

                                            <div class="col-md-3">
                                                <label for="selected_date" class="form-label fw-bold">Date</label>
                                                <input type="text" name="selected_date" id="selected_date" class="form-control table_filter" autocomplete="off"
                                                    value="<?php echo isset($_POST['selected_date']) ? $_POST['selected_date'] : ''; ?>" placeholder="Select Inquiry Date">

                                            </div>


                                            <!-- Filter and Reset Buttons -->
                                            <div class="col-md-auto d-flex gap-2">
                                                <button type="submit" name="filter" class="btn btn-primary">
                                                    <i class="fas fa-filter"></i> Filter
                                                </button>
                                                <a href="customer_visit_crud?filter=open" class="btn btn-secondary">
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
                                    <div class="card-header">
                                        <h5 class="card-title mb-0"> <?php echo $page_nm; ?> </h5>
                                        <?php if (@$_REQUEST['mode'] != 'add') { ?>
                                            <div class="d-flex justify-content-end ">
                                                <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) { ?>
                                                    <a id="delete_all" class="btn btn-danger m-1 d-none">
                                                        <i class="mdi mdi-trash-can"></i>
                                                    </a>
                                                <?php } ?>
                                                <div class="mb-0 m-1">
                                                    <input type="text" id="search-box" class="form-control" placeholder="Search...">
                                                </div>
                                                <!-- <a href="<?php echo $pageurl . '?mode=add'; ?>" class="btn btn-success m-1" title="Add New">
                                                    <i class="mdi mdi-account-plus"></i> Add New
                                                </a> -->
                                            </div>
                                        <?php } ?>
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
                                                                <th>Action</th>
                                                                <th>Sr No.</th>
                                                                <th>Company Name</th>
                                                                <th>Sales Executive</th>
                                                                <th>Person Name</th>
                                                                <th>Customer Name</th>
                                                                <th>Mobile No.</th>
                                                                <th>Visit Date and Time</th>
                                                                <th>Visit Address</th>
                                                                <th>Visit Purpose</th>

                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach ($customerVisitRow as $count => $rowVisit) { ?>
                                                                <tr>
                                                                    <td>

                                                                        <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) { ?>
                                                                            <a href="<?php echo $pageUrl . '?mode=delete&id=' . $rowVisit->id; ?>" class="btn btn-danger m-1" title="Delete">
                                                                                <i class="mdi mdi-trash-can"></i>
                                                                            </a>
                                                                        <?php } ?>
                                                                    </td>
                                                                    <td><?php echo ++$count; ?></td>
                                                                    <td><?php echo $ai_core->aiGetValue("company", "company_name", "id", $rowVisit->company_id); ?></td>
                                                                    <td><?php echo $ai_core->aiGetValue("team_person", "team_person_type_name", "id", $rowVisit->team_id); ?></td>
                                                                    <td><?php echo $rowVisit->person_name; ?></td>
                                                                    <td><?php echo $ai_core->aiGetValue("customer", "customer_name", "id", $rowVisit->customer_id); ?></td>
                                                                    <td><?php echo $ai_core->aiGetValue("customer", "mobile_no", "id", $rowVisit->customer_id); ?></td>
                                                                    <td><?php echo date("d-m-Y g:i A", strtotime($rowVisit->date_of_visit)); ?></td>
                                                                    <td><?php echo $rowVisit->visit_location; ?></td>
                                                                    <td><?php echo $rowVisit->remark; ?></td>

                                                                </tr>
                                                            <?php } ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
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

    <?php if (!empty($duplicateError)) { ?>
        <script type="text/javascript">
            $(document).ready(function() {
                toastr.options = {
                    "closeButton": true,
                    "progressBar": true,
                    "positionClass": "toast-top-right"
                };
                toastr.error('<?php echo $duplicateError; ?>', 'Error');
            });
        </script>
    <?php } ?>

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const form = document.getElementById('validationForm');

            const companyInput = document.getElementById('company_id');
            const taxNameInput = document.getElementById('tax_name');
            const taxValueInput = document.getElementById('value');

            form.addEventListener('submit', function(e) {

                // Trim and validate values
                const companyValue = companyInput.value.trim();
                const taxNameValue = taxNameInput.value.trim();
                const taxValue = taxValueInput.value.trim();

                // Validate Company
                if (companyValue === '') {
                    e.preventDefault();
                    toastr.error('Please select the Company', 'Validation');
                    companyInput.focus();
                    return;
                }



                // Validate Tax Name
                if (taxNameValue === '') {
                    e.preventDefault();
                    toastr.error('Please enter the Tax Name', 'Validation');
                    taxNameInput.focus();
                    return;
                }

                // Validate Tax Value
                if (taxValue === '') {
                    e.preventDefault();
                    toastr.error('Please enter the Tax Value', 'Validation');
                    taxValueInput.focus();
                    return;
                }

                // Optional: Validate numeric tax value
                if (isNaN(taxValue) || Number(taxValue) < 0) {
                    e.preventDefault();
                    toastr.error('Please enter a valid numeric Tax Value', 'Validation');
                    taxValueInput.focus();
                    return;
                }

            });

        });
    </script>


    <script type="text/javascript">
        $(document).ready(function() {

            // Initially disable state and city if no selection
            if ($('#country_id').val() == '') {
                $('#state_id').prop('disabled', true);

            }

            // On change of country dropdown
            $('#country_id').change(function() {
                var country_id = $(this).val();
                var company_id = $('#company_id').val(); // Assuming company dropdown is already selected

                // Reset state and city dropdowns
                $('#state_id').html('<option value="">Select State</option>').prop('disabled', true);
                $('#city_id').html('<option value="">Select City</option>').prop('disabled', true);

                if (country_id != '') {
                    $.ajax({
                        url: 'fetch_state.php', // New file for state fetching
                        type: 'POST',
                        data: {
                            country_id: country_id,
                            company_id: company_id
                        },
                        success: function(response) {
                            $('#state_id').html(response);
                            $('#state_id').prop('disabled', false); // Enable state dropdown after loading
                        }
                    });
                }
            });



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
    <script>
        $(document).ready(function() {
            $('#example').DataTable({
                "processing": true,
                "serverSide": false, // Set to false because we're not using AJAX
                "searching": true, // Required for custom search box
                "pageLength": 10,
                "ordering": false,
                "dom": '<"top"rt<"bottom"<"row"<"col-sm-6"l><"col-sm-6"p>><"clear">><"info-row"i>>'
            });

            // Link custom search box to DataTable
            $('#search-box').on('keyup', function() {
                $('#example').DataTable().search(this.value).draw();
            });
        });
    </script>


</body>

</html>