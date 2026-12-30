<?php
include('root/config.php');
$page_nmadd = " Add Price List";
$page_nmupdate = " Edit Price List";
$page_nmview = " View Price List";


// error_reporting(E_ALL);
// ini_set('display_errors', 1);

$page_nm = "Price List";
$pageUrl = "price_list_crud.php";

$main_menu_id = MAIN_MENU_SALES_MANAGEMENT;
$sub_menu_id = PRICE_LIST_SUB_MENU;

if (!$ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag')) {
    $ai_core->aiGoPage("404.php");
}

if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag') == false && $_REQUEST['mode'] == 'add') {
    $ai_core->aiGoPage("404.php");
}

if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag') == false && $_REQUEST['mode'] == 'edit') {
    $ai_core->aiGoPage("404.php");
}

if ($_REQUEST['mode'] == 'edit') {
    $id = $_REQUEST['id'];
    $qryEdit = "SELECT * FROM pricelist WHERE id = " . $id;
    $rowEdit = $ai_db->aiGetQueryObj($qryEdit)[0];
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
                                                <span>Sales Management</span>
                                            </a>
                                        </li>
                                        <li class="breadcrumb-item active"><a href="price_list_crud"><?php echo $page_nm; ?></a></li>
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

                                        <!-- Select Type of Company -->
                                        <div class="col-md-4">
                                            <label class="label">Select Company</label> <span class="text-danger">*</span>
                                            <?php
                                            $qryCompany = "SELECT * FROM company ORDER BY id ASC";
                                            $rowCompany = $ai_db->aiGetQueryObj($qryCompany);
                                            $singleCompany = (count($rowCompany) === 1) ? $rowCompany[0] : null;
                                            $selectedCompanyID = isset($rowEdit->company_id) ? $rowEdit->company_id : '';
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

                                        <!-- Price List Name -->
                                        <div class="col-md-4">
                                            <label class="label">Price List Name</label> <span class="text-danger">*</span>
                                            <input type="text" class="form-control" id="price_list_name" name="price_list_name" required value="<?= isset($rowEdit->price_list_name) ? $rowEdit->price_list_name : ''; ?>">
                                            <div class="invalid-feedback">Please enter the price list name</div>
                                        </div>

                                        <!-- Submit Button -->
                                        <div class="col-12">
                                            <?php if ($_REQUEST['mode'] == 'view') { ?>
                                                <a href="<?php echo $pageUrl; ?>" class="btn btn-danger">Back</a>
                                            <?php } else { ?>
                                                <button class="btn btn-success" type="button" name="btn_submit" id="btn_submit">Submit</button>
                                                <a href="<?php echo $pageUrl; ?>" class="btn btn-secondary">Back</a>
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
                                                                <th>Name</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $all_data = $ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'all_data_flag');
                                                            $personal_data = $ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'personal_data_flag');

                                                            if ($all_data == 1) {
                                                                $qry = "SELECT * FROM pricelist where is_active = 'Active' and is_deleted = 'No' order by id desc";
                                                            } else if ($personal_data == 1) {
                                                                $qry = "SELECT * FROM pricelist where is_active = 'Active' and is_deleted = 'No' AND created_by='" . $_SESSION['aid'] . "' order by id desc";
                                                            }
                                                            $rows = $ai_db->aiGetQueryObj($qry);
                                                            $sr_no = 1;
                                                            foreach ($rows as $row) {
                                                            ?>
                                                                <tr>
                                                                    <td>
                                                                        <div class="form-check">
                                                                            <input class="form-check-input fs-base" type="checkbox" id="select_all" value="">
                                                                        </div>
                                                                    </td>
                                                                    <td><?php echo $sr_no++; ?></td>
                                                                    <td><?php echo $ai_core->aiGetValue("company", "company_name", "id", $row->company_id); ?></td>
                                                                    <td><?php echo $row->price_list_name; ?></td>
                                                                    <td>
                                                                        <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag')) { ?>
                                                                            <a href="price_list_crud.php?mode=edit&id=<?php echo $row->id; ?>" class="btn btn-primary btn-sm" title="Edit">
                                                                                <i class="mdi mdi-pencil"></i>
                                                                            </a>
                                                                        <?php } ?>

                                                                        <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag')) { ?>
                                                                            <a href="price-list-products.php?id=<?php echo $row->id; ?>" class="btn btn-primary btn-sm" title="Edit">
                                                                                Manage Products
                                                                            </a>
                                                                        <?php } ?>

                                                                        <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) { ?>
                                                                            <?php /* <a href="javascript:void(0);" onclick="deleteRow(<?php echo $row->id; ?>)" class="btn btn-danger btn-sm" title="Delete">
                                                                            <i class="mdi mdi-trash-can"></i>
                                                                        </a> */ ?>
                                                                        <?php } ?>
                                                                    </td>
                                                                </tr>
                                                            <?php } ?>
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

    <script>
        $('#btn_submit').click(function() {
            var company_id = $("#company_id").val();
            var price_list_name = $("#price_list_name").val();
            var id = $("#id").val();
            var isValid = true;

            if (company_id == '') {
                toastr.error('Company is required!');
                isValid = false;
            }

            if (price_list_name == '') {
                toastr.error('Price List Name is required!');
                isValid = false;
            }

            if (isValid) {
                var action = id ? 'update_price_list' : 'insert_price_list';
                $.ajax({
                    url: "ajax/price_list_ajax.php",
                    type: "POST",
                    dataType: 'json',
                    data: {
                        company_id: company_id,
                        price_list_name: price_list_name,
                        id: id,
                        action: action
                    },
                    success: function(response) {
                        if (response.statusCode == 200) {
                            toastr.success(response.message);
                            setTimeout(function() {
                                window.location.href = "price_list_crud.php";
                            }, 1000);
                        } else {
                            toastr.error(response.message);
                        }
                    }
                });
            }
        });

        function deleteRow(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "ajax/price_list_ajax.php",
                        type: "POST",
                        dataType: "json",
                        data: {
                            action: 'delete_price_list',
                            id: id
                        },
                        success: function(data) {
                            toastr.success(data.message);
                            setTimeout(function() {
                                window.location.href = "<?php echo $pageUrl; ?>";
                            }, 1000);
                        }
                    });
                }
            });
        }
    </script>
</body>

</html>