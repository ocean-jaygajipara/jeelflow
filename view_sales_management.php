<?php
include('root/config.php');
$page_nm = "View Quotation";
$pageUrl = "view_sales_management.php";
$MainTableName = "sales_management";
$ItemTableName = "sales_management_items";
$CompanyTableName = "company";

$type = $_REQUEST['type'];
$mode = $_REQUEST['mode'];
$id = $_REQUEST['id'];

//  sales_management table qry
$MainQry = "SELECT * FROM $MainTableName WHERE id='" . $id . "'";
$MainResult = $ai_db->aiGetQueryObj($MainQry);

$company_id = $MainResult[0]->company_id;

//  company table qry
$CompanyQry = "SELECT * FROM $CompanyTableName WHERE id='" . $company_id . "'";
$CompanyResult = $ai_db->aiGetQueryObj($CompanyQry);

?>


<!doctype html>
<html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-image="img-1" data-sidebar-size="lg" data-preloader="disable" data-theme="default" data-topbar="light" data-bs-theme="light" data-theme-color="0">

<head>

    <meta charset="utf-8">
    <title>Ocean | View <?php echo $type; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="" name="description">
    <meta content="" name="author">
    <!-- App favicon -->
    <link rel="shortcut icon" href="assets/images/favicon.ico">

    <!-- Fonts css load -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link id="fontsLink" href="https://fonts.googleapis.com/css2?family=Carlito:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
    <!-- Layout config Js -->
    <?php include("include/css.php"); ?>
    <style>
        .logo {
            max-height: 30px;
        }

        .product_table {
            width: 100%;
            border-collapse: collapse;
            /* margin-top: 20px; */
        }

        .product_table,
        .product_table th {
            border: 1px solid black;
        }

        .product_table td {
            border-right: 1px solid black;
        }

        .product_table th,
        .product_table td {
            padding: 8px;
            text-align: center;
        }

        .product_table .right-align {
            text-align: right;
        }

        .product_table .bold {
            font-weight: bold;
        }

        .product_table .discount {
            text-align: left;
        }

        .product_table .text-left {
            text-align: left;
        }

        .product_table .text-right {
            text-align: right;
        }

        .product_table .border-top-2 {
            border-top: 2px solid black;
        }

        .product_table .border-top-1 {
            border-top: 1px solid black;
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

                                    <h4 class="mb-sm-0 header-item page-title lh-base">View <?php echo $type; ?></h4>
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

            <div class="page-content wrapper">
                <div class="container-fluid">

                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);"><?php echo "Sales Management"; ?></a></li>
                                        <li class="breadcrumb-item active">View <?php echo $type; ?> </li>
                                    </ol>
                                </div>

                            </div>
                        </div>
                    </div>
                    <!-- end page title -->
                    <div class="row justify-content-center">
                        <div class="col-xxl-9">
                            <div class="hstack gap-2 justify-content-end d-print-none mb-4">
                                <button type="button" id="print-button" class="btn btn-success"><i class="ri-printer-line align-bottom me-1"></i> Print</button>
                                <button type="button" id="download-button" class="btn btn-primary"><i class="ri-download-2-line align-bottom me-1"></i> Download</button>
                            </div>
                            <div class="card overflow-hidden" id="invoice">
                                <div class="card-body">
                                    <div class="row mb-3">
                                        <div class="col-12 text-center">
                                            <h2><?php echo ($type == "Quotation") ? $CompanyResult[0]->quotation_title : (($type == "Order") ? $CompanyResult[0]->order_title : ""); ?></h2>
                                        </div>

                                        <div class="col-6 d-flex p-0">
                                            <div class="row w-100 m-0">
                                                <div class="col-4 p-0" style="border:1px solid #000; border-right: none;">
                                                    <img src="image/company_master/<?php echo $CompanyResult[0]->company_logo_image; ?>" class="card-logo" alt="logo light" height="28">
                                                </div>
                                                <div class="col-8 p-0" style="border:1px solid #000; border-left: none;border-right: none;">
                                                    <p class="mb-0" style="padding: 5px;">
                                                        <?php echo $CompanyResult[0]->billing_address; ?>
                                                    </p>
                                                </div>
                                                <div class="col-12 p-0" style="border:1px solid #000; border-top: none;border-right: none;">
                                                    <p class="mb-0" style="padding: 5px;">
                                                        Buyer (Bill to)<br>
                                                        <b><?php echo $ai_core->aiGetValue("customer", "customer_name", "id", $MainResult[0]->customer_id) . " - " . $MainResult[0]->person_name; ?></b><br>
                                                        <?php echo $MainResult[0]->address; ?><br>
                                                        GSTIN/UIN <span style="margin-left: 45px;">: <?php echo $MainResult[0]->gst_no; ?></span><br>
                                                        State Name <span style="margin-left: 41px;">: <?php echo $MainResult[0]->state; ?></span><br>

                                                    </p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-6 p-0">
                                            <table class="table table-bordered border-dark text-start table-nowrap align-middle mb-0 h-100">
                                                <tr>
                                                    <td style="height: 41px;vertical-align: top;">
                                                        <span class="fw-medium"><?php echo $_GET['type']; ?> No.</span>
                                                        <p class="text-muted mb-0"><?php echo $MainResult[0]->sales_management_no; ?></p>
                                                    </td>
                                                    <td style="height: 41px;vertical-align: top;">
                                                        <span class="fw-medium">Dated</span>
                                                        <p class="text-muted mb-0"><?php echo date("d-m-Y", strtotime($MainResult[0]->sales_management_date)); ?></p>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="height: 41px;vertical-align: top;">
                                                        <span class="fw-medium">Transport By</span>
                                                        <p class="text-muted mb-0"><?php echo $ai_core->aiGetValue("transport", "transport_name", "id", $MainResult[0]->transport_by); ?></p>
                                                    </td>
                                                    <td style="height: 41px;vertical-align: top;">
                                                        <span class="fw-medium">Transport Details</span>
                                                        <p class="text-muted mb-0"><?php echo $ai_core->aiGetValue("transporter_detail", "transporter_name", "id", $MainResult[0]->transport_detail); ?></p>
                                                    </td>
                                                </tr>
                                                <!-- <tr>
                                                    <td style="height: 41px;vertical-align: top;">
                                                        <span class="fw-medium">Buyer’s Ref./Order No.</span>
                                                        <p class="text-muted mb-0"><?php echo $MainResult[0]->sales_management_no; ?></p>
                                                        </th>
                                                    <td style="height: 41px;vertical-align: top;">
                                                        <span class="fw-medium">Other References</span>
                                                        <p class="text-muted mb-0"></p>
                                                    </td>
                                                </tr> -->
                                                <tr>
                                                    <td rowspan="2" colspan="2" style="vertical-align: top;">
                                                        <span class="fw-medium">Terms of Conditions</span><br>
                                                        <?php echo $MainResult[0]->term_and_condition; ?>
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="col-12 p-0">
                                            <table class="product_table">
                                                <thead>
                                                    <tr>
                                                        <th>Sl No.</th>
                                                        <th>Description of Goods</th>
                                                        <th>HSN/SAC</th>
                                                        <th>Unit</th>
                                                        <th>Quantity</th>
                                                        <th>Price</th>
                                                        <th>Disc.</th>
                                                        <th>Rate</th>
                                                        <th>Amount</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $MainItemQry = "SELECT * FROM $ItemTableName WHERE sales_management_id='" . $id . "'";
                                                    $MainItemResult = $ai_db->aiGetQueryObj($MainItemQry);
                                                    $i = 1;
                                                    $total_quantity = 0;
                                                    foreach ($MainItemResult as $MainItemrow) {

                                                        $total_quantity += $MainItemrow->quantity;
                                                    ?>
                                                        <tr>
                                                            <td><?php echo $i; ?></td>
                                                            <?php
                                                            $product = "SELECT * FROM `product` WHERE id='" . $MainItemrow->product_id . "'";
                                                            $product_result = $ai_db->aiGetQueryObj($MainItemQry);
                                                            ?>
                                                            <td class="text-left bold"><?php echo $product_result[0]->product_name; ?></td>
                                                            <td><?php echo $MainItemrow->hsn_code; ?></td>
                                                            <td><?php echo $MainItemrow->unit; ?></td>
                                                            <td class="bold"><?php echo $MainItemrow->quantity; ?></td>
                                                            <td><?php echo $MainItemrow->price_in_amount; ?></td>
                                                            <?php
                                                            if ((int)$MainItemrow->discount_flat == "0.00") {
                                                                $dicount = $MainItemrow->discount_percentage;
                                                            } else {
                                                                $dicount = $MainItemrow->discount_flat;
                                                            }
                                                            ?>
                                                            <td><?php echo $dicount; ?></td>
                                                            <td><?php echo $MainItemrow->rate_in_amount; ?></td>
                                                            <td class="bold"><?php echo $MainItemrow->amount; ?></td>
                                                        </tr>
                                                    <?php
                                                        $i++;
                                                    }
                                                    ?>

                                                    <tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td class="border-top-2"><?php echo $MainResult[0]->master_amount; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td class="text-right"><span> Less: </span><span class="bold"> Cash Discount Invoice (<?php echo $MainResult[0]->cash_discount_percentage; ?>%)</span></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td class="bold">(-<?php echo $MainResult[0]->additional_discount_amount; ?>)</td>
                                                    </tr>
                                                    <?php
                                                    $gst_amount = $MainResult[0]->gst_amount / 2;
                                                    ?>
                                                    <tr>
                                                        <td></td>
                                                        <td class="text-right bold">C GST</td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td class="bold"><?php echo $gst_amount; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td class="text-right bold">S GST</td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td class="bold"><?php echo $gst_amount; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td class="text-right"><span>Less:</span><span class="bold"> Round Off</span></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td class="bold"><?php echo $MainResult[0]->round_off; ?></td>
                                                    </tr>

                                                    <tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr class="total-row">
                                                        <td class="border-top-1"></td>
                                                        <td class="border-top-1 text-right">Total</td>
                                                        <td class="border-top-1"></td>
                                                        <td class="border-top-1"></td>
                                                        <td class="border-top-1 bold"><?php echo $total_quantity; ?></td>
                                                        <td class="border-top-1"></td>
                                                        <td class="border-top-1"></td>
                                                        <td class="border-top-1"></td>
                                                        <td class="border-top-1 bold">₹ <?php echo $MainResult[0]->grand_total; ?></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                        <div class="col-6 p-0" style="border:1px solid #000; border-top: none;border-bottom: none;border-right: none;height: 141px;">
                                            <p style="padding: 5px;margin: 0px;">Amount Chargeable (in words)</p>
                                            <?php
                                            $number = $MainResult[0]->grand_total;
                                            $no = floor($number);
                                            $point = round($number - $no, 2) * 100;
                                            $hundred = null;
                                            $digits_1 = strlen($no);
                                            $i = 0;
                                            $str = array();
                                            $words = array(
                                                '0' => '',
                                                '1' => 'One',
                                                '2' => 'Two',
                                                '3' => 'Three',
                                                '4' => 'Four',
                                                '5' => 'Five',
                                                '6' => 'Six',
                                                '7' => 'Seven',
                                                '8' => 'Eight',
                                                '9' => 'Nine',
                                                '10' => 'Ten',
                                                '11' => 'Eleven',
                                                '12' => 'Twelve',
                                                '13' => 'Thirteen',
                                                '14' => 'Fourteen',
                                                '15' => 'Fifteen',
                                                '16' => 'Sixteen',
                                                '17' => 'Seventeen',
                                                '18' => 'Eighteen',
                                                '19' => 'Nineteen',
                                                '20' => 'Twenty',
                                                '30' => 'Thirty',
                                                '40' => 'Forty',
                                                '50' => 'Fifty',
                                                '60' => 'Sixty',
                                                '70' => 'Seventy',
                                                '80' => 'Eighty',
                                                '90' => 'Ninety'
                                            );
                                            $digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');
                                            while ($i < $digits_1) {
                                                $divider = ($i == 2) ? 10 : 100;
                                                $number = floor($no % $divider);
                                                $no = floor($no / $divider);
                                                $i += ($divider == 10) ? 1 : 2;
                                                if ($number) {
                                                    $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
                                                    $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
                                                    $str[] = ($number < 21) ? $words[$number] .
                                                        " " . $digits[$counter] . $plural . " " . $hundred
                                                        :
                                                        $words[floor($number / 10) * 10]
                                                        . " " . $words[$number % 10] . " "
                                                        . $digits[$counter] . $plural . " " . $hundred;
                                                } else $str[] = null;
                                            }
                                            $str = array_reverse($str);
                                            $result = implode('', $str);
                                            $points = ($point) ?
                                                "." . $words[$point / 10] . " " .
                                                $words[$point = $point % 10] : '';
                                            $totalfees_word =  "INR " . $result . "Only  ";
                                            ?>
                                            <p style="padding: 5px;margin-top: -8px;"><b><?php echo $totalfees_word; ?></b></p>
                                        </div>
                                        <div class="col-6 p-0" style="border:1px solid #000; border-top: none;border-bottom: none;border-left: none;height: 141px;">
                                            <p style="text-align: right;padding: 5px;padding-right: 35px;">E. & O.E</p>
                                        </div>

                                        <div class="col-6 p-0" style="border:1px solid #000; border-top: none;border-bottom: none;border-right: none;align-content: end;">
                                            <!-- <p style="padding: 5px;margin: 0px;">Company’s PAN <span style="margin-left: 40px;">: <b>AAICR1734K</b></span></p> -->
                                        </div>
                                        <div class="col-6 p-0" style="border:1px solid #000; border-top: none;border-bottom: none;border-left: none;">
                                            <!-- <p style="padding: 5px;margin: 0;">Company’s Bank Details</p>
                                            <p style="padding: 5px;margin: 0;margin-top:-11px;">Bank Name : ICICI OD A/c. No. 201105500644</p>
                                            <p style="padding: 5px;margin: 0;margin-top: -11px;">A/c No. : 201105500644</p>
                                            <p style="padding: 5px;margin: 0;margin-top: -11px;">Branch & IFS Code : G.I.D.C. Metoda & ICIC0002011</p> -->
                                            <?php echo $CompanyResult[0]->bank_details; ?>
                                        </div>

                                        <div class="col-6 p-0" style="border:1px solid #000; border-top: none;border-right: none;"></div>
                                        <div class="col-6 p-0" style="border:1px solid #000;">
                                            <p style="text-align: right;padding: 5px;padding-right: 45px;"><b> for R.K.Irrigation Systems Limited</b></p>
                                            <p style="text-align: right;padding: 5px;padding-right: 35px;margin: 0;">Authorised Signatory</p>
                                        </div>


                                    </div>


                                </div>
                            </div>
                            <!--end card-->
                        </div>
                        <!--end col-->
                    </div>

                </div>
                <!-- container-fluid -->
            </div>
            <!-- End Page-content -->
            <?php include("include/footer.php"); ?>
        </div>
        <!-- end main content-->

    </div>
    <!-- END layout-wrapper -->
    <!-- JAVASCRIPT -->
    <?php include("include/js.php"); ?>
    <!-- Include Libraries -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

    <script>
        $('#download-button').on('click', function() {
            html2canvas(document.querySelector("#invoice"), {
                scale: 2,
                useCORS: true,
                allowTaint: false
            }).then(canvas => {
                const imgData = canvas.toDataURL('image/png');
                const {
                    jsPDF
                } = window.jspdf;
                const pdf = new jsPDF('p', 'mm', 'a4');

                const pdfWidth = pdf.internal.pageSize.getWidth();
                const pdfHeight = (canvas.height * pdfWidth) / canvas.width;

                pdf.addImage(imgData, 'PNG', 0, 0, pdfWidth, pdfHeight);
                pdf.save('sales-order.pdf');
            });
        });

        // $('#print-button').on('click', function() {
        //     html2canvas(document.querySelector("#invoice"), {
        //         scale: 2,
        //         useCORS: true,
        //         allowTaint: false
        //     }).then(canvas => {
        //         const imgData = canvas.toDataURL('image/png');

        //         const img = new Image();
        //         img.src = imgData;

        //         const printArea = document.createElement('div');
        //         printArea.style.position = 'absolute';
        //         printArea.style.visibility = 'hidden';
        //         printArea.appendChild(img);
        //         document.body.appendChild(printArea);

        //         img.onload = function() {
        //             window.print();
        //         };
        //     });
        // });
        $('#print-button').on('click', function() {
            // Use html2canvas to take a snapshot of the content inside the #invoice element
            html2canvas(document.querySelector("#invoice"), {
                scale: 2, // Increase the scale for better resolution
                useCORS: true, // Enable CORS for external resources
                allowTaint: false // Prevent tainting the canvas with cross-origin content
            }).then(canvas => {
                // Convert the canvas to a PNG image
                const imgData = canvas.toDataURL('image/png');

                // Create an image element
                const img = new Image();
                img.src = imgData;

                // Create a hidden div to append the image for printing
                const printArea = document.createElement('div');
                printArea.style.position = 'absolute';
                printArea.style.visibility = 'hidden';
                printArea.appendChild(img);
                document.body.appendChild(printArea);

                // When the image is loaded, trigger the print dialog
                img.onload = function() {
                    window.print();

                    // Optionally, remove the printArea div after printing to clean up
                    setTimeout(() => {
                        document.body.removeChild(printArea);
                    }, 100);
                };
            });
        });
    </script>
</body>

</html>