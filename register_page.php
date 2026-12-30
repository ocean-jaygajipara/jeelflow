<?php
include('root/config.php');
$page_nm = "Register Company";
$pageUrl = "register_page.php";
$imageUrl1 = "image/plan_master/";

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);


$get_register_company_data = "
    SELECT rc.*, pm.name as plan_name
    FROM company rc
    LEFT JOIN plan_master pm ON rc.plan_master_id = pm.id
    WHERE rc.is_deleted = '".IS_DELETED_NO."'
    ORDER BY rc.id DESC";

$all_register_companies = $ai_db->aiGetQueryObj($get_register_company_data);

//echo "<pre>";print_r($all_register_companies);die;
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

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">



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
                <button type="button" class="btn btn-sm p-0 fs-3xl header-item float-end btn-vertical-sm-hover" id="vertical-hover">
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
                                        <button type="button" class="btn btn-sm px-0 fs-xl vertical-menu-btn topnav-hamburger border hamburger-icon" id="topnav-hamburger-icon">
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
                                        <li class="breadcrumb-item active"><?php echo $page_nm; ?></li>
                                    </ol>
                                </div>

                            </div>
                        </div>
                    </div>
                    
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5 class="card-title mb-0"><?php echo $page_nm; ?> </h5>
                                            <div class="d-flex justify-content-end ">
                                                <div class="btn-group">
                                                    <a id="delete_all" class="btn btn-danger m-1 d-none">
                                                        <i class="mdi mdi-trash-can"></i>
                                                    </a>
                                                </div>
                                                <div class="btn-group">
                                                    <a href="register_company_add.php" class="btn btn-success m-1"
                                                        title="Add New">
                                                        <i class="mdi mdi-account-plus"></i> Add New
                                                    </a>
                                                </div>
                                            </div>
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
                                                                    <!-- <th scope="col" style="width: 17.4px;"
                                                                        class="sorting sorting_asc" tabindex="0"
                                                                        aria-controls="example" rowspan="1" colspan="1"
                                                                        aria-sort="ascending" aria-label="
                                                                 : activate to sort column descending">
                                                                        <div class="form-check">
                                                                            <input class="form-check-input fs-base"
                                                                                type="checkbox" id="select_all" value="">
                                                                        </div>
                                                                    </th> -->

                                                                    <th>Sr No.</th>
                                                                    <th>Company Name</th>
                                                                    <th>Person Name</th>
                                                                    <th>Mobile Number</th>
                                                                    <th>Email Id</th>
                                                                    <th>OTP</th>
                                                                    <th>Plan Name</th>
                                                                    <th>Created Date</th>
                                                                    <th>Status</th>
                                                                    <th>Action</th>

                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php
                                                                    foreach($all_register_companies as $key => $value) {
                                                                ?>
                                                                <tr>
                                                                    <!-- <td>
                                                                        <div class="form-check">
                                                                            <input class="form-check-input fs-base" type="checkbox" id="select_all" value="">
                                                                        </div>
                                                                    </td> -->
                                                                    <td><?php echo $key+1; ?></td>
                                                                    <td><?php echo $value->company_name; ?></td>
                                                                    <td><?php echo $value->owner_name; ?></td>
                                                                    <td><?php echo $value->mobile_no; ?></td>
                                                                    <td><?php echo $value->email; ?></td>
                                                                    <td><?php echo $value->otp; ?></td>
                                                                    <td><?php echo $value->plan_name; ?></td>
                                                                    <td><?php echo date('d-m-Y', strtotime($value->created_at)); ?></td>
                                                                    <td>
                                                                        <?php if ($value->status == STATUS_ACTIVE) { ?>
                                                                            <span class="badge bg-success-subtle text-success text-uppercase"><?= $value->status ?></span>
                                                                        <?php } else { ?>
                                                                            <span class="badge bg-danger-subtle text-danger text-uppercase"><?= $value->status ?></span>
                                                                        <?php } ?>
                                                                    </td>
                                                                    <td>
                                                                        <div class="dropdown d-inline-block">
                                                                                <button
                                                                                    class="btn btn-subtle-secondary btn-sm dropdown"
                                                                                    type="button" data-bs-toggle="dropdown"
                                                                                    aria-expanded="false"><i
                                                                                        class="ri-more-fill align-middle"></i></button>
                                                                                <ul class="dropdown-menu dropdown-menu-end">
                                                                                    
                                                                                    <li><a href="company_master_edit.php?id=<?php echo $value->id; ?>"
                                                                                            class=" dropdown-item text-info edit-item-btn"><i
                                                                                                class="ri-pencil-fill align-bottom me-2 text-info"></i>
                                                                                            Company Master</a></li>
                                                                                </ul>
                                                                            </div>
                                                                    </td>
                                                                </tr>
                                                                <?php
                                                                    }
                                                                ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div><!--end col-->
                            </div><!--end row-->
                       
                        </div>
                        <!-- container-fluid -->
                </div>
                <!-- End Page-content -->
                <?php include("include/footer.php"); ?>
            </div>
            <!-- end main content-->
        </div>
        <!-- JAVASCRIPT -->
        <?php include("include/js.php"); ?>


        <!-- OTP Modal -->
        <div class="modal fade" id="otpModal" tabindex="-1" aria-labelledby="otpModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content shadow-lg">
                    <div class="modal-header border-0">
                        <h5 class="modal-title fw-bold" id="otpModalLabel">Enter OTP</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body text-center">
                        <p class="mb-3">We've sent a 4-digit OTP to your registered number.</p>
                        <div class="d-flex justify-content-center gap-2 mb-3">
                            <input type="text" class="form-control text-center" maxlength="1" style="width: 50px; font-size: 1.5rem;" oninput="moveToNext(this, 'otp2')"
                                id="otp1">
                            <input type="text" class="form-control text-center" maxlength="1" style="width: 50px; font-size: 1.5rem;" oninput="moveToNext(this, 'otp3')"
                                id="otp2">
                            <input type="text" class="form-control text-center" maxlength="1" style="width: 50px; font-size: 1.5rem;" oninput="moveToNext(this, 'otp4')"
                                id="otp3">
                            <input type="text" class="form-control text-center" maxlength="1" style="width: 50px; font-size: 1.5rem;" id="otp4">
                        </div>

                        <button class="btn btn-success w-100" onclick="submitOTP()">Verify OTP</button>

                        <div class="mt-3">
                            <p class="small">Didn't receive the code? <a href="#" class="text-primary">Resend OTP</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <script>
            // Function to open OTP modal on form submit
            function openOTPModal() {
                const otpModal = new bootstrap.Modal(document.getElementById('otpModal'));
                otpModal.show();
            }

            // Function to move focus to the next input box
            function moveToNext(current, nextFieldId) {
                if (current.value.length === 1) {
                    document.getElementById(nextFieldId).focus();
                }
            }

            // Dummy OTP submission
            function submitOTP() {
                const otp1 = document.getElementById('otp1').value;
                const otp2 = document.getElementById('otp2').value;
                const otp3 = document.getElementById('otp3').value;
                const otp4 = document.getElementById('otp4').value;

                const otp = otp1 + otp2 + otp3 + otp4;

                if (otp.length === 4) {
                    alert('OTP Verified: ' + otp);
                    // Close the modal and proceed further, maybe redirect or show success message
                    const otpModal = bootstrap.Modal.getInstance(document.getElementById('otpModal'));
                    otpModal.hide();
                } else {
                    alert('Please enter all 4 digits of OTP.');
                }
            }
        </script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

        <script>
            $(document).ready(function() {
                $("#validationForm").on("submit", function(event) {
                    event.preventDefault(); // Prevent actual form submission

                    let isValid = true;

                    // Loop through required fields
                    $(this).find("input[required]").each(function() {
                        if (!$(this).val()) {
                            isValid = false;
                            toastr.error($(this).attr("placeholder") + " is required", "Validation Error");
                        } else {
                            $(this).removeClass("error-border");
                        }
                    });

                    if (isValid) {
                        toastr.success("Form submitted successfully!", "Success");
                        // You can submit the form via AJAX or proceed with form submission
                        // this.submit();
                    }
                });
            });
        </script>


</body>

</html>