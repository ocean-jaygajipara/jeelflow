<?php
include('root/config.php');
$page_nm = "Outstanding Report";
$pageUrl = "outstanding_report.php";

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$main_menu_id = MAIN_MENU_ACCOUNT;
$sub_menu_id = OUTSTANDING_REPORT_SUB_MENU;

if (!$ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag')) {
    $ai_core->aiGoPage("404.php");
}

if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag') == false && $_REQUEST['mode'] == 'add') {
    $ai_core->aiGoPage("404.php");
}

if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag') == false && $_REQUEST['mode'] == 'edit') {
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
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- jsvectormap css -->
    <?php include("include/css.php"); ?>

    <style>
        .select2-container {
            flex: 1;
        }

        .select2-selection {
            border-radius: 4px;
        }

        .container {
            min-width: 100%;
            background: white;
            padding: 10px;
            border-radius: 5px;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.2);
        }

        .filters {
            /* display: flex; */
            gap: 10px;
            margin-bottom: 10px;
        }

        input,
        select,
        button {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .btn-view,
        .btn-print {
            background-color: #ff6600;
            color: white;
            border: none;
            cursor: pointer;
        }

        .btn-view {
            background-color: #28a745;
        }

        .report-header {
            padding: 10px;
            border-bottom: 2px solid #ddd;
        }

        .bold {
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table,
        th,
        td {
            border: 1px solid #ddd;
        }

        th,
        td {
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .right-align {
            text-align: right;
        }

        .total-row {
            font-weight: bold;
            background-color: #e0e0e0;
        }
    </style>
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
                                                <span>Account</span>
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
                                    </form>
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
                                                <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) { ?>
                                                    <a id="delete_all" class="btn btn-danger m-1 d-none">
                                                        <i class="mdi mdi-trash-can"></i>
                                                    </a>
                                                <?php } ?>
                                            </div>
                                        <?php } ?>
                                    </div>

                                    <div class="card-body">
                                        <div id="receivables_wrapper" class="dataTables_wrapper dt-bootstrap5 no-footer">
                                            <div class="container">
                                                <div class="filters">

                                                    <div class="row">
                                                        <div class="col-md-2">
                                                            <input type="date" placeholder="Date" class="form-control" id="outstanding_date" value="<?php echo date('Y-m-d'); ?>">
                                                        </div>
                                                        <div class="col-md-3">
                                                            <?php
                                                            $qrys = "SELECT * FROM company ORDER BY id ASC";
                                                            $rows = $ai_db->aiGetQueryObj($qrys);
                                                            $singleCompany = (count($rows) === 1) ? $rows[0] : null;
                                                            $selectedCompanyID = isset($row_edit[0]->company_id) ? $row_edit[0]->company_id : '';
                                                            $isDisabled = ($_REQUEST['mode'] == "view" || $singleCompany) ? 'disabled' : '';
                                                            ?>
                                                            <select class="form-select" id="company_id" name="company_id" required <?= $isDisabled; ?>>
                                                                <option value="">Select Company</option>
                                                                <?php foreach ($rows as $mcrow) {
                                                                    $selected = ($selectedCompanyID == $mcrow->id || ($singleCompany && $singleCompany->id == $mcrow->id)) ? 'selected' : '';
                                                                ?>
                                                                    <option value="<?= $mcrow->id; ?>" <?= $selected; ?>><?= $mcrow->company_name; ?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <?php
                                                            $sqlCustomerType = "SELECT * FROM customer_type WHERE is_deleted = 'No' AND status = 'Active' ORDER BY id ASC";
                                                            $rowsCustomerType = $ai_db->aiGetQueryObj($sqlCustomerType);
                                                            ?>
                                                            <select class="form-select select2" id="customer_type_id" name="customer_type_id">
                                                                <option value="">Select Customer Type</option>
                                                                <?php foreach ($rowsCustomerType as $crow) { ?>
                                                                    <option value="<?= $crow->id; ?>"><?= $crow->customer_type; ?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <select class="form-select select2" id="customer_id" name="customer_id">
                                                                <option value="">Select Customer</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-1">
                                                            <button class="btn-view" id="outstanding_view">VIEW</button>
                                                        </div>
                                                    </div>



                                                </div>

                                                <div class="report-header">
                                                    <div class="bold">Ocean Infotech (U-2)</div>
                                                    <div>XXXXXXXXXXXX</div>
                                                    <div class="bold" style="font-size: 18px;">Receivables : All Party</div>
                                                    <div>All Bills As On <strong>25 March 2025</strong></div>
                                                </div>

                                                <table>
                                                    <thead>
                                                        <tr>
                                                            <th>Customer</th>
                                                            <th>Phone number</th>
                                                            <th>Outstanding</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="outstanding_table">
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div><!--end col-->
                        </div><!--end row-->
                    <?php } ?>
                </div>
            </div>
            <?php include("include/footer.php"); ?>
        </div>
    </div>

    <?php include("include/js.php"); ?>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>



    <script>
        $(document).ready(function() {
            var today = new Date();

            var day = String(today.getDate()).padStart(2, '0');
            var month = String(today.getMonth() + 1).padStart(2, '0');
            var year = today.getFullYear();
            var formattedToday = year + '-' + month + '-' + day;

            $('#outstanding_date').attr('max', formattedToday);
        });

        $('#customer_type_id').change(function() {
            var customer_type_id = $(this).val();
            var company_id = $('#company_id').val();
            $.ajax({
                url: 'ajax/account_ledger_ajax.php',
                type: 'POST',
                data: {
                    action: 'get_customer_type',
                    customer_type_id: customer_type_id,
                    company_id: company_id
                },
                success: function(response) {
                    $('#customer_id').html(response);
                }
            });
        });

        $('#outstanding_view').click(function() {
            var company_id = $('#company_id').val();
            var customer_type_id = $('#customer_type_id').val();
            var customer_id = $('#customer_id').val();
            var outstanding_date = $('#outstanding_date').val();

            if (!company_id) {
                $('.report-header').hide();
            } else {
                $('.report-header').show();
            }

            if (company_id == '') {
                toastr.error("Company is required!");
                return;
            }

            if (customer_type_id == '') {
                toastr.error("Customer Type is required!");
                return;
            }

            if (customer_id == '') {
                toastr.error("Customer is required!");
                return;
            }

            if (outstanding_date == '') {
                toastr.error("Outstanding Date is required!");
                return;
            }

            $('#outstanding_table').html('<tr><td colspan="3" style="text-align:center;">Loading...</td></tr>');

            setTimeout(function() {
                $.ajax({
                    url: 'ajax/outstanding_report_ajax.php',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        action: 'get_outstanding',
                        company_id: company_id,
                        customer_type_id: customer_type_id,
                        customer_id: customer_id,
                        outstanding_date: outstanding_date
                    },
                    success: function(response) {
                        $('#outstanding_table').html(response.html);
                        $('.report-header').html(response.header);
                    }
                });
            }, 1000); // 1000 milliseconds = 1 seconds
        });
    </script>
</body>

</html>