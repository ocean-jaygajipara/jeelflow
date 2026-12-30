<?php
include('root/config.php');
$page_nmadd = "Add Account Ledger";
$page_nmupdate = "Edit Account Ledger";
$page_nmview = "View Account Ledger";

$page_nm = "Account Ledger";
$pageUrl = "account_ledger_manage";

function getFinancialYearStart()
{
    $currentMonth = date('m');
    $currentYear = date('Y');

    if ($currentMonth < 4) {
        $financialYearStart = ($currentYear - 1) . "-04-01";
    } else {
        $financialYearStart = $currentYear . "-04-01";
    }
    return $financialYearStart;
}

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$main_menu_id = MAIN_MENU_ACCOUNT;
$sub_menu_id = ACCOUNT_LEDGER_SUB_MENU;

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
        $company_id               = $_POST['company_id'];
        $complain_date            = $_POST['complain_date'];
        $source_of_complain       = $_POST['source_of_complain'];
        $complain_category_id     = $_POST['complain_category_id'];
        $complain_sub_category_id = $_POST['complain_sub_category_id'];
        $customer_type_id         = $_POST['customer_type_id'];
        $customer_id              = $_POST['customer_id'];
        $remark                   = $_POST['remark'];
        $complain_created_by      = $_POST['complain_created_by'];
        $complain_assigned_to     = $_POST['complain_assigned_to'];
        $image_path = $ai_core->aiUpload($_FILES['cover_image'], $imageUrl1, 'image', $_POST['old_file_name']);
        $status = "Active";

        // ADD RECORD
        if ($_POST['id'] == '' && $_POST['mode'] == 'add') {
            $query = "INSERT INTO $tbl_name SET 
                company_id = '$company_id',
                date_of_complain = '$complain_date',
                source_of_complain = '$source_of_complain',
                complain_category_id = '$complain_category_id',
                complain_sub_category_id = '$complain_sub_category_id',
                customer_type_id = '$customer_type_id',
                customer_id = '$customer_id',
                remark = '$remark',
                complain_create_by_id = '$complain_created_by',
                complain_assign_to_id = '$complain_assigned_to',
                image = '$image_path',
                status = '$status'";
            $ai_db->aiQuery($query);
            $ai_core->aiGoPage($pageUrl . "?msg=1");
        }

        // EDIT RECORD
        if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {
            $editqry = "UPDATE $tbl_name SET 
                company_id = '$company_id',
                date_of_complain = '$complain_date',
                source_of_complain = '$source_of_complain',
                complain_category_id = '$complain_category_id',
                complain_sub_category_id = '$complain_sub_category_id',
                customer_type_id = '$customer_type_id',
                customer_id = '$customer_id',
                remark = '$remark',
                complain_create_by_id = '$complain_created_by',
                complain_assign_to_id = '$complain_assigned_to',
                image = '$image_path',
                status = '$status'
                WHERE id = $id";
            $ai_db->aiQuery($editqry);
            $ai_core->aiGoPage($pageUrl . "?msg=2");
        }
    }

    // FETCH RECORD FOR EDIT/VIEW
    if ($id != '') {
        $qry = "SELECT * FROM $tbl_name WHERE id=" . $id;
        $row_edit = $ai_db->aiGetQueryObj($qry);
    }
} else {
    // FETCH ALL RECORDS FOR LISTING (EXCLUDE SOFT DELETED)
    // $qry = "SELECT * FROM $tbl_name WHERE is_deleted != 'Yes' ORDER BY id ASC";
    // $result = $ai_db->aiGetQueryObj($qry);
}

// FETCH RECORD AFTER SUBMIT
if ($id != '') {
    $qry1 = "SELECT * FROM $tbl_name WHERE id = $id";
    $mc_row = $ai_db->aiGetQueryObj($qry1);
}

// if ($_SESSION['login_type'] == "ADMIN") {
//     $add_status = "1";
//     $edit_status = "1";
//     $delete_status = "1";
// } else {
// }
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

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: bold;
            padding: 10px;
            border-bottom: 2px solid #ddd;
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
    </style>
    <style>
        @media print {
            body * {
                visibility: hidden;
            }

            #customerTableContainer,
            #customerTableContainer * {
                visibility: visible;
            }

            #customerTableContainer {
                position: absolute;
                left: 0;
                top: 0;
            }

            table {
                width: 100%;
                border-collapse: collapse;
            }

            th,
            td {
                border: 1px solid #ccc;
                padding: 8px;
                text-align: left;
            }

            th[colspan="5"] {
                text-align: center !important;
                font-size: 20px;
            }

            .right-align {
                text-align: right;
            }
        }
    </style>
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
                                                aria-expanded="false" aria-controls="MST">
                                                <span>Account</span>
                                            </a>
                                        </li>
                                        <li class="breadcrumb-item active"><a href="account_ledger_manage.php"><?php echo $page_nm; ?></a></li>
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
                                </div>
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
                                                <a id="delete_all" class="btn btn-danger m-1 d-none">
                                                    <i class="mdi mdi-trash-can"></i>
                                                </a>
                                            </div>
                                        <?php } ?>
                                    </div>

                                    <div class="card-body">
                                        <!-- Filters & Action Buttons Row -->
                                        <div class="row mb-4 align-items-end">

                                            <!-- Company Name -->
                                            <div class="col-md-2">
                                                <label for="company_id" class="form-label">Select Company Name <span class="text-danger">*</span></label>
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

                                            <!-- Customer Type -->
                                            <div class="col-md-2">
                                                <label for="customer_type_id" class="form-label">Select Customer Type</label>
                                                <?php
                                                $sqlCustomerType = "SELECT * FROM customer_type WHERE is_deleted = 'No' AND status = 'Active' ORDER BY id DESC";
                                                $rowsCustomerType = $ai_db->aiGetQueryObj($sqlCustomerType);
                                                ?>
                                                <select class="form-select select2" id="customer_type_id" name="customer_type_id">
                                                    <option value="">Select Customer Type</option>
                                                    <?php foreach ($rowsCustomerType as $crow) { ?>
                                                        <option value="<?= $crow->id; ?>"><?= $crow->customer_type; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>

                                            <!-- Customer -->
                                            <div class="col-md-2">
                                                <label for="customer_id" class="form-label">Select Customer</label>
                                                <select class="form-select select2" id="customer_id" name="customer_id">
                                                    <option value="">Select Customer</option>
                                                </select>
                                            </div>

                                            <!-- From Date -->
                                            <div class="col-md-2">
                                                <label for="from_date" class="form-label">From Date</label>
                                                <input type="date" class="form-control" id="from_date" name="from_date" onchange="updateFromDate()" value="<?php echo getFinancialYearStart(); ?>">
                                            </div>

                                            <!-- To Date -->
                                            <div class="col-md-2">
                                                <label for="to_date" class="form-label">To Date</label>
                                                <input type="date" class="form-control" id="to_date" name="to_date" onchange="updateEndDate()" value="<?php echo date('Y-m-d'); ?>">
                                            </div>

                                            <!-- Action Buttons -->
                                            <div class="col-md-2 d-flex gap-2 justify-content-end">
                                                <button type="button" class="btn btn-primary" id="view_ledger">
                                                    <i class="ri-eye-line me-1"></i> View Ledger
                                                </button>

                                                <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'print_flag')) { ?>
                                                    <button type="button" id="AccountLedgerPrint" class="btn btn-outline-secondary d-flex align-items-center">
                                                        <i class="ri-printer-line me-1"></i> Print
                                                    </button>
                                                <?php } ?>
                                            </div>
                                        </div>

                                        <div class="container" id="customerTableContainer">
                                            <table>
                                                <thead>
                                                    <tr>
                                                        <td colspan="4" class="main-header" style="text-align: center; border-right: 0px none #FFF; font-weight: bold;"><span>Account Report</span></td>
                                                        <td class="no-print" style="text-align: right;"><button class="btn btn-primary">View Outstanding</button></td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="3" style="text-align: left; font-weight: bold;"><span>Customer Name - : <span id="customer_info"></span></td>
                                                        <td style="text-align: left;"><span style="font-weight: bold;">From:</span> <span id="from_date_value"><?php echo getFinancialYearStart(); ?></span></td>
                                                        <td style="text-align: right;"><span style="font-weight: bold;">To: </span><span id="to_date_value"><?php echo date('Y-m-d'); ?></span></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Sr No.</th>
                                                        <th>Transaction Date</th>
                                                        <th>Description</th>
                                                        <th class="right-align">Debit</th>
                                                        <th class="right-align">Credit</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="customerTableBody">
                                                </tbody>
                                            </table>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script>
        $(document).ready(function() {
            var today = new Date();

            var to_date = $("#to_date").val();

            var day = String(today.getDate()).padStart(2, '0');
            var month = String(today.getMonth() + 1).padStart(2, '0');
            var year = today.getFullYear();
            var formattedToday = year + '-' + month + '-' + day;

            // $('#from_date').attr('max', to_date);
            $('#to_date').attr('max', formattedToday);

            var to_date = $("#to_date").val();
            if (to_date) {
                $('#from_date').attr('max', to_date);
                $('#to_date').trigger('change');
            }

            $('#to_date').change(function() {
                var to_date = $("#to_date").val();
                $('#from_date').attr('max', to_date);
            });

        });

        $(document).ready(function() {
            $('#AccountLedgerPrint').click(function() {

                $(".main-header").removeAttr("colspan");

                $(".main-header").attr("colspan", "5");

                $(".no-print").hide();

                var originalContent = $('body').html();

                var printContent = $('#customerTableContainer').clone();

                $('body').html(printContent);

                window.print();

                $('body').html(originalContent);
                // location.reload();
            });
        });
    </script>

    <script>
        // $('#AccountLedgerPrint').on('click', function() {
        // html2canvas(document.querySelector("#customerTableContainer"), {
        // scale: 2,
        // useCORS: true,
        // allowTaint: false
        // }).then(canvas => {
        // const imgData = canvas.toDataURL('image/png');
        // const {
        // jsPDF
        // } = window.jspdf;
        // const pdf = new jsPDF('p', 'mm', 'a4');

        // const pdfWidth = pdf.internal.pageSize.getWidth();
        // const pdfHeight = (canvas.height * pdfWidth) / canvas.width;

        // pdf.addImage(imgData, 'PNG', 0, 0, pdfWidth, pdfHeight);
        // pdf.save('sales-order.pdf');
        // });
        // });
        // $('#AccountLedgerPrint').on('click', function() {
        // // Use html2canvas to take a snapshot of the content inside the #invoice element
        // html2canvas(document.querySelector("#customerTableContainer"), {
        // scale: 2, // Increase the scale for better resolution
        // useCORS: true, // Enable CORS for external resources
        // allowTaint: false // Prevent tainting the canvas with cross-origin content
        // }).then(canvas => {
        // // Convert the canvas to a PNG image
        // const imgData = canvas.toDataURL('image/png');

        // // Create an image element
        // const img = new Image();
        // img.src = imgData;

        // // Create a hidden div to append the image for printing
        // const printArea = document.createElement('div');
        // printArea.style.position = 'absolute';
        // printArea.style.visibility = 'hidden';
        // printArea.appendChild(img);
        // document.body.appendChild(printArea);

        // // When the image is loaded, trigger the print dialog
        // img.onload = function() {
        // window.print();

        // // Optionally, remove the printArea div after printing to clean up
        // setTimeout(() => {
        // document.body.removeChild(printArea);
        // }, 100);
        // };
        // });
        // });
    </script>
    <script>
        $(document).ready(function() {
            updateFromDate();
            updateEndDate();
        });

        document.addEventListener('DOMContentLoaded', function() {
            var customerDropdown = document.getElementById('customer');
            var tableContainer = document.getElementById('customerTableContainer');

            customerDropdown.addEventListener('change', function() {
                var selectedValue = this.value;
                if (selectedValue !== '') {
                    tableContainer.style.display = 'block'; // Show the table
                } else {
                    tableContainer.style.display = 'none'; // Hide the table
                }
            });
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

        // $('#view_ledger').click(function() {
        //     var company_id = $('#company_id').val();
        //     var customer_type_id = $('#customer_type_id').val();
        //     var customer_id = $('#customer_id').val();
        //     var from_date = $('#from_date').val();
        //     var to_date = $('#to_date').val();

        //     if (company_id == '') {
        //         toastr.error("Company is required!");
        //         return;
        //     }

        //     if (customer_type_id == '') {
        //         toastr.error("Customer Type is required!");
        //         return;
        //     }

        //     if (customer_id == '') {
        //         toastr.error("Customer is required!");
        //         return;
        //     }

        //     if (from_date == '') {
        //         toastr.error("From Date is required!");
        //         return;
        //     }

        //     if (to_date == '') {
        //         toastr.error("To Date is required!");
        //         return;
        //     }

        //     $.ajax({
        //         url: 'ajax/account_ledger_ajax.php',
        //         type: 'POST',
        //         data: {
        //             action: 'view_ledger',
        //             company_id: company_id,
        //             customer_type_id: customer_type_id,
        //             customer_id: customer_id,
        //             from_date: from_date,
        //             to_date: to_date
        //         },
        //         success: function(response) {
        //             $('#customerTableBody').html(response);
        //         }
        //     });
        // });

        $('#view_ledger').click(function() {
            var company_id = $('#company_id').val();
            var customer_type_id = $('#customer_type_id').val();
            var customer_id = $('#customer_id').val();
            var from_date = $('#from_date').val();
            var to_date = $('#to_date').val();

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

            if (from_date == '') {
                toastr.error("From Date is required!");
                return;
            }

            if (to_date == '') {
                toastr.error("To Date is required!");
                return;
            }

            // Show loader (you can replace this with your own loader HTML/CSS)
            $('#customerTableBody').html('<tr><td colspan="5" style="text-align:center;">Loading...</td></tr>');

            // Add 2-second delay before making the AJAX call
            setTimeout(function() {
                $.ajax({
                    url: 'ajax/account_ledger_ajax.php',
                    type: 'POST',
                    data: {
                        action: 'view_ledger',
                        company_id: company_id,
                        customer_type_id: customer_type_id,
                        customer_id: customer_id,
                        from_date: from_date,
                        to_date: to_date
                    },
                    success: function(response) {
                        $('#customerTableBody').html(response);
                    }
                });
            }, 1000); // 2000 milliseconds = 2 seconds
        });


        function updateFromDate() {
            let fromDateInput = document.getElementById("from_date").value;
            if (fromDateInput) {
                let dateParts = fromDateInput.split("-");
                let formattedDate = dateParts[2] + "-" + dateParts[1] + "-" + dateParts[0];
                document.getElementById("from_date_value").innerText = formattedDate;
            }
        }

        function updateEndDate() {
            let toDateInput = document.getElementById("to_date").value;
            if (toDateInput) {
                let dateParts = toDateInput.split("-");
                let formattedDate = dateParts[2] + "-" + dateParts[1] + "-" + dateParts[0];
                document.getElementById("to_date_value").innerText = formattedDate;
            }
        }

        $('#view_ledger').click(function() {
            var customer_id = $('#customer_id').val();
            $.ajax({
                url: 'ajax/account_ledger_ajax.php',
                type: 'POST',
                dataType: 'json',
                data: {
                    action: 'get_customer',
                    customer_id: customer_id
                },
                success: function(response) {
                    var company_name = $("#company_id option:selected").text();
                    var customer_name = response.customer.customer_name;
                    var client_code = response.customer.client_code;

                    $('#customer_info').html(`${company_name} - ${customer_name} - (${client_code})`);
                }
            });
        });
    </script>
</body>

</html>