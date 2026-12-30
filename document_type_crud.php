<?php
include('root/config.php');
$page_nmadd = "Add Document Type";
$page_nmupdate = "Edit Document Type";
$page_nmview = "View Document Type";

$page_nm = "Document Type Master";
$pageUrl = "document_type_crud.php";
$imageUrl1 = "image/document_type/";

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$main_menu_id = MAIN_MENU_MASTERS;
$sub_menu_id = DOCUMENT_TYPE_MST_SUB_MENU;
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
        $document_show_type = $_POST['document_show_type'];
        $document_type = $_POST['document_type'];
        $status = "Active";


        $duplicateCheckQuery = "SELECT * FROM document_type WHERE     document_type = '$document_type' AND company_id = '$company_id' 
          AND document_show_type = '$document_show_type'";

        // If edit, exclude the current ID from duplicate check
        if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {
            $duplicateCheckQuery .= " AND id != '$id'";
        }

        $duplicateResult = $ai_db->aiGetQueryObj($duplicateCheckQuery);

        if (count($duplicateResult) > 0) {
            // Duplicate Found
            $duplicateError = "Document Type is already exist!";
        } else {
            // ADD RECORD
            if ($_POST['id'] == '' && $_POST['mode'] == 'add') {
                $query = "INSERT INTO document_type SET 
                    company_id = '$company_id',
                    document_show_type = '$document_show_type',
                    document_type = '$document_type',
                    status = '$status'";

                $ai_db->aiQuery($query);

                $ai_core->aiGoPage($pageUrl . "?msg=1");
            }

            // UPDATE RECORD
            if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {
                $editqry = "UPDATE document_type SET 
                    company_id = '$company_id',
                    document_show_type = '$document_show_type',
                    document_type = '$document_type',
                    status = '$status'
                    WHERE id = $id";

                $ai_db->aiQuery($editqry);

                $ai_core->aiGoPage($pageUrl . "?msg=2");
            }
        }
    }

    // STATUS CHANGE HANDLING
    if ($_GET['id'] != '' && $_GET['mode'] == 'Active') {
        $ai_db->aiQuery("UPDATE document_type SET status = 'Active' WHERE id = $id");
        $ai_core->aiGoPage($pageUrl . "?msg=2");
    }

    if ($_GET['id'] != '' && $_GET['mode'] == 'Deactive') {
        $ai_db->aiQuery("UPDATE document_type SET status = 'Deactive' WHERE id = $id");
        $ai_core->aiGoPage($pageUrl . "?msg=2");
    }

    // DELETE HANDLING
    if ($_GET['mode'] == 'delete' && $id != '') {

        // Optional: Delete image file from folder
        $deleteRow = $ai_db->aiGetQueryObj("SELECT * FROM document_type WHERE id = $id");
        if (!empty($deleteRow[0]->image)) {
            @unlink($imageUrl1 . $deleteRow[0]->image);
        }

        $ai_db->aiQuery("DELETE FROM document_type WHERE id = $id");
        $ai_core->aiGoPage($pageUrl . "?msg=3");
    }

    // GET ROW FOR EDIT OR VIEW
    if ($id != '') {
        $qry = "SELECT * FROM document_type WHERE id = $id";
        $row_edit = $ai_db->aiGetQueryObj($qry);
    }
} else {
    // LOAD LISTING
    $qry = "SELECT * FROM document_type WHERE is_deleted != 'Yes' ORDER BY id ASC";
    $result = $ai_db->aiGetQueryObj($qry);
}

// If duplicate error exists, populate form with previous POST values
if (!empty($duplicateError)) {
    $row_edit[0] = (object)[
        'company_id' => $company_id,
        'document_type' => $document_type,

    ];
}

// If successful submission or no errors
if ($id != '' && empty($duplicateError)) {
    $qry1 = "SELECT * FROM document_type WHERE id = $id";
    $row_edit = $ai_db->aiGetQueryObj($qry1);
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
                    <?php if ($_REQUEST['mode'] != '') { ?>
                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title mb-0">Add <?php echo $page_nm; ?> </h4>
                                </div><!-- end card header -->
                                <div class="card-body">
                                    <form id="validationForm" class="row g-3 needs-validation" novalidate method="POST" enctype="multipart/form-data">
                                        <input type="hidden" name="mode" id="mode" value="<?php echo $_REQUEST['mode']; ?>" />
                                        <input type="hidden" name="id" id="id" value="<?php echo $_REQUEST['id']; ?>" />

                                        <!-- Select Type Of Company -->
                                        <div class="col-md-4">
                                            <div class="mb-4">
                                                <label class="form-label">Company</label>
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
                                                    } ?>>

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
                                        <!-- Select Document Show Type -->
                                        <div class="col-md-4">
                                            <div class="mb-4">
                                                <label for="document_show_type" class="form-label">Select Document Show Type</label>
                                                <span class="text-danger">*</span>

                                                <?php
                                                // Get selected document show type if in edit mode
                                                $selectedDocShowType = isset($row_edit[0]->document_show_type) ? $row_edit[0]->document_show_type : '';
                                                ?>

                                                <select class="form-select" id="document_show_type" name="document_show_type" required data-parsley-required="true"
                                                    <?php if ($_REQUEST['mode'] == "view") {
                                                        echo 'disabled';
                                                    } ?>>

                                                    <option value="">Select options</option>
                                                    <option value="Public" <?php echo ($selectedDocShowType == 'Public') ? 'selected' : ''; ?>>Public</option>
                                                    <option value="Private" <?php echo ($selectedDocShowType == 'Private') ? 'selected' : ''; ?>>Private</option>
                                                </select>

                                                <div class="invalid-feedback">Please select document show type.</div>
                                            </div>
                                        </div>


                                        <!-- Document Type -->
                                        <div class="col-md-4">
                                            <div class="mb-4">
                                                <label for="document_type" class="form-label">Document Type</label>
                                                <span class="text-danger">*</span>
                                                <input type="text" class="form-control" id="document_type" name="document_type" placeholder="Enter Document Type" required data-parsley-required="true"
                                                    <?php if ($_REQUEST['mode'] == "view") {
                                                        echo 'disabled';
                                                    } ?> value="<?php echo isset($row_edit[0]->document_type) ? $row_edit[0]->document_type : ''; ?>">
                                                <div class="invalid-feedback">Please enter the document type.</div>
                                            </div>
                                        </div>

                                        <!-- Buttons -->
                                        <div class="col-12">
                                            <?php if ($_REQUEST['mode'] == 'view') { ?>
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
                                        <h5 class="card-title mb-0"> <?php echo $page_nm; ?> </h5>
                                        <?php if (@$_REQUEST['mode'] != 'add') { ?>
                                            <div class="d-flex justify-content-end ">
                                                <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) { ?>
                                                    <a id="delete_all" class="btn btn-danger m-1 d-none">
                                                        <i class="mdi mdi-trash-can"></i>
                                                    </a>
                                                <?php } ?>

                                                <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag')) { ?>
                                                    <a href="<?php echo $pageurl . '?mode=add'; ?>" class="btn btn-success m-1" title="Add New">
                                                        <i class="mdi mdi-account-plus"></i> Add New
                                                    </a>
                                                <?php } ?>
                                            </div>
                                        <?php } ?>
                                    </div>

                                    <div class="card-body">
                                        <div class="table-responsive"> <!-- Bootstrap responsive wrapper -->
                                            <table id="example"
                                                class="table table-bordered table-striped table-hover align-middle nowrap w-100"
                                                style="width:100%">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th style="width: 40px;">
                                                            <div class="form-check">
                                                                <input class="form-check-input fs-base" type="checkbox" id="select_all">
                                                            </div>
                                                        </th>
                                                        <th>Sr No.</th>
                                                        <th>Company Name</th>
                                                        <th>Document Show Type</th>
                                                        <th>Document Type</th>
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
                                                                <td>
                                                                    <input class="form-check-input fs-base checkbox" type="checkbox" name="checked_id[]" value="<?php echo $row->id; ?>">
                                                                </td>
                                                                <td><?php echo $counter++; ?></td>
                                                                <td><?php echo $ai_core->aiGetValue("company", "company_name", "id", $row->company_id); ?></td>
                                                                <td><?php echo $row->document_show_type; ?></td>
                                                                <td><?php echo $row->document_type; ?></td>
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
                                                                <td>
                                                                    <div class="dropdown d-inline-block">
                                                                        <button class="btn btn-subtle-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                                            <i class="ri-more-fill align-middle"></i>
                                                                        </button>
                                                                        <ul class="dropdown-menu dropdown-menu-end">
                                                                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag')) { ?>
                                                                                <li><a href="<?php echo $pageurl . '?mode=view&id=' . $row->id; ?>" class="dropdown-item text-warning">
                                                                                        <i class="ri-eye-fill align-bottom me-2 text-warning"></i> View
                                                                                    </a></li>
                                                                            <?php } ?>
                                                                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag')) { ?>
                                                                                <li><a href="<?php echo $pageurl . '?mode=edit&id=' . $row->id; ?>" class="dropdown-item text-info">
                                                                                        <i class="ri-pencil-fill align-bottom me-2 text-info"></i> Edit
                                                                                    </a></li>
                                                                            <?php } ?>
                                                                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) { ?>
                                                                                <li><a href="#" data-url="<?php echo $pageurl . '?mode=delete&id=' . $row->id; ?>" id="sa-warning" class="dropdown-item text-danger remove-item-btn">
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

            const companySelect = document.getElementById('company_id');
            const documentShowTypeSelect = document.getElementById('document_show_type');
            const documentTypeInput = document.getElementById('document_type');

            form.addEventListener('submit', function(e) {
                let error = false;

                // View Mode - stop validations, no need to check
                const isViewMode = document.getElementById('mode').value === 'view';
                if (isViewMode) {
                    return; // Exit validation, allow submit (or handle differently if needed)
                }

                // Validate Company
                if (companySelect && companySelect.value === '') {
                    error = true;
                    toastr.error('Please select a Company', 'Validation');
                    companySelect.focus();
                }

                // Validate Document Show Type
                else if (documentShowTypeSelect && documentShowTypeSelect.value === '') {
                    error = true;
                    toastr.error('Please select Document Show Type', 'Validation');
                    documentShowTypeSelect.focus();
                }

                // Validate Document Type
                else if (documentTypeInput && documentTypeInput.value.trim() === '') {
                    error = true;
                    toastr.error('Please enter Document Type', 'Validation');
                    documentTypeInput.focus();
                }

                // Stop form submission if there's an error
                if (error) {
                    e.preventDefault();
                }
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            // Initialize DataTable
            var table = $('#example').DataTable({
                responsive: true,
                columnDefs: [{
                        orderable: false,
                        targets: [0, 7]
                    } // Disable sorting on checkbox & Action column
                ],
                order: [
                    [1, 'asc']
                ], // Default sort on Sr No.
                lengthMenu: [
                    [10, 25, 50, -1],
                    [10, 25, 50, "All"]
                ],
                language: {
                    search: "Search:",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries",
                    paginate: {
                        next: "Next",
                        previous: "Previous"
                    }
                }
            });

            // Select/Deselect All Checkboxes
            $('#select_all').on('click', function() {
                var rows = table.rows({
                    'search': 'applied'
                }).nodes();
                $('input[type="checkbox"].checkbox', rows).prop('checked', this.checked);
                toggleDeleteButton();
            });

            $('#example tbody').on('change', 'input[type="checkbox"].checkbox', function() {
                if (!this.checked) {
                    var el = $('#select_all').get(0);
                    if (el && el.checked && ('indeterminate' in el)) {
                        el.indeterminate = true;
                    }
                }
                toggleDeleteButton();
            });

            // Show/hide delete button based on selection
            function toggleDeleteButton() {
                var selected = $('input[type="checkbox"].checkbox:checked').length;
                if (selected > 0) {
                    $('#delete_all').removeClass('d-none');
                } else {
                    $('#delete_all').addClass('d-none');
                }
            }

            // Delete selected rows
            $('#delete_all').on('click', function() {
                var ids = [];
                $('input[type="checkbox"].checkbox:checked').each(function() {
                    ids.push($(this).val());
                });

                if (ids.length > 0 && confirm('Are you sure you want to delete selected items?')) {
                    // Make AJAX request to delete selected ids
                    $.ajax({
                        url: '<?= $pageurl ?>?mode=delete_all',
                        type: 'POST',
                        data: {
                            ids: ids
                        },
                        success: function(response) {
                            // Reload or remove deleted rows
                            location.reload(); // simple way
                        },
                        error: function() {
                            alert('Error deleting items.');
                        }
                    });
                }
            });
        });
    </script>

</body>


</html>