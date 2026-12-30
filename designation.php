<?php
include('root/config.php');
$page_nmadd = " Add Designation";
$page_nmupdate = " Edit Designation";
$page_nmview = " View Designation";

$page_nm = "Designation";
$pageUrl = "designation.php";

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$main_menu_id = MAIN_MENU_MASTERS;
$sub_menu_id = DESIGNATION_MST_SUB_MENU;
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

        $company_id = $_POST['company_id'];
        $designation_name = trim($_POST['designation_name']);
        $status = "Active";

        // DUPLICATE CHECK CONDITION
        $duplicateCheckQuery = "SELECT * FROM designation WHERE designation_name = '$designation_name' AND company_id = '$company_id'";

        // Exclude current record in edit mode
        if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {
            $duplicateCheckQuery .= " AND id != '$id'";
        }

        $duplicateResult = $ai_db->aiGetQueryObj($duplicateCheckQuery);

        if (count($duplicateResult) > 0) {
            // Duplicate found - Show toastr error (handled later in JS)
            $duplicateError = "Designation Name already exists for this company!";
        } else {

            // ADD RECORD
            if ($_POST['id'] == '' && $_POST['mode'] == 'add') {

                $query = "INSERT INTO designation SET 
                    designation_name = '$designation_name',
                    company_id = '$company_id',
                    created_by_id='" . $_SESSION['aid'] . "',
                    status = '$status'";

                $ai_db->aiQuery($query);

                $ai_core->aiGoPage($pageUrl . "?msg=1");
            }

            // EDIT RECORD
            if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {

                $update = "UPDATE designation SET 
                    company_id = '$company_id',
                    designation_name = '$designation_name',
                    status = '$status' 
                    WHERE id = $id";

                $ai_db->aiQuery($update);

                $ai_core->aiGoPage("$pageUrl?msg=2");
            }
        } // End Duplicate Check
    }

    // STATUS ACTIVE
    if ($_GET['id'] != '' && $_GET['mode'] == 'Active') {

        $editqry2 = "UPDATE designation SET
            status = 'Active'
            WHERE id = $id";

        $ai_db->aiQuery($editqry2);

        $ai_core->aiGoPage("$pageUrl?msg=2");
    }

    // STATUS DEACTIVE
    if ($_GET['id'] != '' && $_GET['mode'] == 'Deactive') {

        $editqry2 = "UPDATE designation SET
            status = 'Deactive'
            WHERE id = $id";

        $ai_db->aiQuery($editqry2);

        $ai_core->aiGoPage("$pageUrl?msg=2");
    }

    // DELETE RECORD
    if ($_GET['mode'] == 'delete' && $id != '') {

        $qry_del_su = "DELETE FROM designation WHERE id = $id";

        $ai_db->aiQuery($qry_del_su);

        $ai_core->aiGoPage("$pageUrl?msg=3");
    }

    // GET SINGLE RECORD FOR EDIT OR VIEW
    if ($id != '') {

        $qry1 = "SELECT * FROM designation WHERE id = $id";

        $mc_row = $ai_db->aiGetQueryObj($qry1);
    }
} else {

    // GET ALL RECORDS
    $all_data = $ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'all_data_flag');
    $personal_data = $ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'personal_data_flag');

    if ($all_data == 1) {
        $qry = "SELECT * FROM designation WHERE is_deleted != 'Yes' ORDER BY id DESC";
    } else if ($personal_data == 1) {
        $qry = "SELECT * FROM designation WHERE is_deleted != 'Yes' AND created_by_id='" . $_SESSION['aid'] . "' ORDER BY id DESC";
    }
    $result = $ai_db->aiGetQueryObj($qry);
}

if ($id != '' && empty($duplicateError)) {
    // Only load from DB when there’s NO error in submission
    $qry1 = "SELECT * FROM designation WHERE id = $id";
    $mc_row = $ai_db->aiGetQueryObj($qry1);
}

// If there's an error (duplicate), repopulate with POST values
if (!empty($duplicateError)) {
    $mc_row[0] = (object)[
        'designation_name' => $designation_name,
        'company_id' => $company_id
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
                                        <li class="breadcrumb-item active"><a href="<?= $pageUrl ?>"><?php echo $page_nm; ?></a></li>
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
                                    <form id="validationForm" class="row g-3 needs-validation" novalidate method="POST"
                                        enctype="multipart/form-data">
                                        <input type="hidden" name="mode" id="mode"
                                            value="<?php echo $_REQUEST['mode']; ?>" />
                                        <input type="hidden" name="id" id="id" value="<?php echo $_REQUEST['id']; ?>" />

                                        <!-- Company Name -->
                                        <div class="col-md-4">
                                            <div class="mb-4">
                                                <label class="label">Company</label>
                                                <span class="text-danger">*</span>

                                                <?php
                                                // Fetch companies
                                                $qrys = "SELECT * FROM company ORDER BY id ASC";
                                                $rows = $ai_db->aiGetQueryObj($qrys);

                                                // Check if only one company exists
                                                $singleCompany = (count($rows) === 1) ? $rows[0] : null;

                                                // Get selected company ID (if editing)
                                                $selectedCompanyID = isset($row_edit[0]->company_id) ? $row_edit[0]->company_id : '';
                                                ?>

                                                <select class="form-select" id="company_id" name="company_id"
                                                    data-parsley-required="true" required
                                                    <?php if ($_REQUEST['mode'] == "view" || $singleCompany) {
                                                        echo 'disabled';
                                                    } ?> required>

                                                    <option value="">Select Company</option>

                                                    <?php foreach ($rows as $mcrow) {
                                                        $selected = ($selectedCompanyID == $mcrow->id || ($singleCompany && $singleCompany->id == $mcrow->id)) ? 'selected' : '';
                                                    ?>
                                                        <option value="<?php echo $mcrow->id; ?>" <?php echo $selected; ?>>
                                                            <?php echo $mcrow->company_name; ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                                <div class="invalid-feedback">Please Select The Company Name</div>
                                            </div>
                                        </div>

                                        <!-- Designation Name -->
                                        <div class="col-md-4">
                                            <label for="designation_name" class="label">Designation Name</label>
                                            <span class="text-danger">*</span>
                                            <input type="text" class="form-control" id="designation_name" name="designation_name"
                                                value="<?php echo isset($mc_row[0]->designation_name) ? $mc_row[0]->designation_name : ''; ?>"
                                                placeholder="Enter Designation Name" <?php echo ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>
                                                required>
                                            <div class="invalid-feedback">Please enter the Designation Name</div>
                                        </div>



                                        <!-- Submit Button -->
                                        <div class="col-12">
                                            <?php
                                            if ($_REQUEST['mode'] == 'view') { ?>

                                                <a href="<?php echo $pageUrl; ?>" class="btn btn-danger">Back</a>
                                            <?php } else { ?>
                                                <button class="btn btn-primary" type="submit" name="btn_submit">Submit</button>
                                                <a href="<?php echo $pageUrl; ?>" class="btn btn-danger">Back</a>
                                            <?php } ?>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php } else { ?>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-header d-flex align-items-center justify-content-between">
                                        <h5 class="card-title mb-0"><?php echo $page_nm; ?> </h5>
                                        <?php if (@$_REQUEST['mode'] != 'add') { ?>
                                            <div class="d-flex justify-content-end ">
                                                <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) { ?>
                                                    <a id="delete_all" class="btn btn-danger m-1 d-none">
                                                        <i class="mdi mdi-trash-can"></i>
                                                    </a>
                                                <?php }  ?>
                                                <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag')) { ?>
                                                    <a href="<?php echo $pageurl . '?mode=add'; ?>" class="btn btn-success m-1" title="Add New">
                                                        <i class="mdi mdi-account-plus"></i> Add New
                                                    </a>
                                                <?php } ?>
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
                                                                <th scope="col" style="width: 17.4px;" class="sorting sorting_asc" tabindex="0" aria-controls="example" rowspan="1" colspan="1" aria-sort="ascending" aria-label="
                                                                 : activate to sort column descending">
                                                                    <div class="form-check">
                                                                        <input class="form-check-input fs-base" type="checkbox" id="select_all" value="">
                                                                    </div>
                                                                </th>
                                                                <th>Sr No.</th>
                                                                <th>Company Name</th>
                                                                <th>Designation Name</th>
                                                                <th>Status</th>
                                                                <th>Last Update</th>
                                                                <th>Action</th>

                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $counter = 1;
                                                            if (COUNT($result) > 0) {
                                                                foreach ($result as $row) {
                                                            ?>
                                                                    <tr>
                                                                        <td><input class="form-check-input fs-base checkbox" type="checkbox" name="checked_id[]" id="checked_id" value="<?php echo $row->id; ?>"></td>
                                                                        <td><?php echo $counter++; ?></td>
                                                                        <td><?php echo $ai_core->aiGetValue("company", "company_name", "id", $row->company_id); ?>
                                                                        </td>
                                                                        <td><?php echo ($row->designation_name); ?></td>
                                                                        </td>
                                                                        <td>
                                                                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag')) { ?>
                                                                                <?php if ($row->status == 'Active') { ?>
                                                                                    <a href="<?php echo $pageurl . "?mode=Deactive&id=" . $row->id; ?>"
                                                                                        class="badge bg-danger-subtle text-danger text-uppercase"
                                                                                        style="font-size: 13px; padding: 6px 12px; line-height: 1.4;">
                                                                                        Deactive
                                                                                    </a>
                                                                                <?php } else { ?>
                                                                                    <a href="<?php echo $pageurl . "?mode=Active&id=" . $row->id; ?>"
                                                                                        class="badge bg-success-subtle text-success text-uppercase"
                                                                                        style="font-size: 13px; padding: 6px 12px; line-height: 1.4;">
                                                                                        Active
                                                                                    </a>
                                                                                <?php } ?>
                                                                            <?php } else {
                                                                                echo $row->status;
                                                                            } ?>
                                                                        </td>
                                                                        <td><?php echo formatDateTime($row->last_update); ?></td>
                                                                        </td>
                                                                        <td>
                                                                            <div class="dropdown d-inline-block">
                                                                                <button
                                                                                    class="btn btn-subtle-secondary btn-sm dropdown"
                                                                                    type="button" data-bs-toggle="dropdown"
                                                                                    aria-expanded="false"><i
                                                                                        class="ri-more-fill align-middle"></i></button>
                                                                                <ul class="dropdown-menu dropdown-menu-end">
                                                                                    <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag')) { ?>
                                                                                        <li><a href="<?php echo $pageurl . '?mode=view&id=' . $row->id; ?>"
                                                                                                class="dropdown-item text-warning"><i
                                                                                                    class="ri-eye-fill align-bottom me-2 text-warning"></i>
                                                                                                View</a></li>
                                                                                    <?php } ?>

                                                                                    <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag')) { ?>
                                                                                        <li><a href="<?php echo $pageurl . '?mode=edit&id=' . $row->id; ?>"
                                                                                                class=" dropdown-item text-info edit-item-btn"><i
                                                                                                    class="ri-pencil-fill align-bottom me-2 text-info"></i>
                                                                                                Edit</a></li>
                                                                                    <?php } ?>

                                                                                    <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) { ?>
                                                                                        <li><a href="#"
                                                                                                data-url="<?php echo $pageurl . '?mode=delete&id=' . $row->id; ?>"
                                                                                                id="sa-warning"
                                                                                                class="dropdown-item text-danger remove-item-btn">
                                                                                                <i class="ri-delete-bin-fill align-bottom me-2 text-danger"></i> Delete
                                                                                            </a></li>
                                                                                    <?php } ?>
                                                                                </ul>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                            <?php }
                                                            } ?>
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
            <!-- main-content -->
            <!-- End Page-content -->
            <?php include("include/footer.php"); ?>
        </div>
        <!-- end main content-->
    </div>
    <!-- JAVASCRIPT -->
    <?php include("include/js.php"); ?>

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
            const form = document.getElementById('validationForm'); // Replace with your form's ID
            const designationInput = document.getElementById('designation_name');

            form.addEventListener('submit', function(e) {
                if (designationInput.value.trim() === '') {
                    e.preventDefault(); // Stop form submission
                    toastr.error('Please enter the Designation Name', 'Validation');
                    designationInput.focus();
                }
            });
        });
    </script>

    <script>
        document.querySelector("form").addEventListener("submit", function() {
            document.getElementById("company_id").disabled = false;
        });
    </script>

    <script>
        $(document).ready(function() {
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
                                    action_designation: 'designation_delete',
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
        });
    </script>
    <script>
        $(document).ready(function() {
            var table = $('#example').DataTable({
                responsive: true,
                autoWidth: false,
                columnDefs: [{
                        orderable: false,
                        targets: [0, 6]
                    } // Disable sorting on checkbox & Action column
                ],
                order: [
                    [1, 'asc']
                ], // Default sort by Sr No.
                lengthMenu: [10, 25, 50, 100],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search..."
                }
            });

            // Select/Deselect All Checkboxes
            $('#select_all').on('click', function() {
                var rows = table.rows({
                    'search': 'applied'
                }).nodes();
                $('input[type="checkbox"]', rows).prop('checked', this.checked);
            });

            $('#example tbody').on('change', 'input[type="checkbox"]', function() {
                if (!this.checked) {
                    var el = $('#select_all').get(0);
                    if (el && el.checked && ('indeterminate' in el)) {
                        el.indeterminate = true;
                    }
                }
            });
        });
    </script>





</body>

</html>