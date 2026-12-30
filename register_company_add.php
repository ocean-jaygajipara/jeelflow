<?php
include('root/config.php');
require_once('helpers/Helper.php');
$page_nm = "Register Company";
$page_action = "Add";
$pageUrl = "register_page.php";
$imageUrl1 = "image/plan_master/";

$logFile = 'register_company_errors_log.log';
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

if($_SERVER['REQUEST_METHOD'] == 'POST') {

    if($_POST['action'] == 'check_company') {
        
        $company_name = $_POST['company_name'];
        $check_exists_company = "SELECT * FROM register_company WHERE company_name = '".$company_name."' and `is_deleted` = '".IS_DELETED_NO."'";
        $exists_company = $ai_db->aiGetQueryObj($check_exists_company);

        if(count($exists_company) > 0) {
            http_response_code(500); // Send 500 Internal Server Error
            echo json_encode(array("status" => "error", "message" => "Company name already exists!"));
            die;
        }

        http_response_code(200); // Send 200 OK
        echo json_encode(array("status" => "success"));
        die;
    }

    if($_POST['action'] == 'add') { 
        
       
        //echo json_encode($_POST);die;

            $company_name = $_POST['company_name'];
            $person_name = $_POST['person_name'];
            $mobile_no = $_POST['mobile_no'];
            $email = $_POST['email'];
            $password = md5($_POST['password']);
            $country_id = $_POST['country_id'];
            $state_id = $_POST['state_id'];
            $city_id = $_POST['city_id'];
            $plan_master_id = $_POST['plan_master_id'];
            $otp = $_POST['otpNumberHidden'];
            $is_otp_verified = "Yes";

            $check_exists_company = "SELECT * FROM register_company WHERE company_name = '".$company_name."'";
            $exists_company = $ai_db->aiGetQueryObj($check_exists_company);

            if(count($exists_company) > 0) {
               // Helper::custom_log("Company already exists", $logFile);
                $error = "Company name already exists!";
                http_response_code(500); // Send 500 Internal Server Error
                echo json_encode(array("status" => "error", "message" => $error));
                die;
            }

            $insert_register_company_query = "INSERT INTO register_company (company_name, person_name, mobile_no, email, password, country_id, state_id, city_id, plan_master_id, otp, is_otp_verified) VALUES ('".$company_name."', '".$person_name."', '".$mobile_no."', '".$email."', '".$password."', '".$country_id."', '".$state_id."', '".$city_id."', '".$plan_master_id."', '".$otp."', '".$is_otp_verified."')";       

            try {
                if($ai_db->aiQuery($insert_register_company_query)) {
                    $register_company_id = $ai_db->aiLastInsert();
                    //Helper::custom_log("Register company inserted successfully", $logFile);

                    $get_plan_master = "SELECT * FROM plan_master WHERE id = '".$plan_master_id."'";
                    $plan_master = $ai_db->aiGetQueryObj($get_plan_master);

                    $encrypted_key_panel = $plan_master[0]->panel_licence_key;
                    $licence_key_app = $plan_master[0]->app_licence_key;
                    $app_main_url = $plan_master[0]->app_main_url;
                    $app_tracking_url = $plan_master[0]->app_tracking_url;
                    $sales_user_count = $plan_master[0]->max_team_user_count;
                    $customer_count = $plan_master[0]->max_customer_count;
                    

                    $insert_company_query = "INSERT INTO company (register_company_id,company_name, owner_name, mobile_no, email, password, country_id, state_id, city_id, plan_master_id,otp, is_otp_verified, encrypted_key_panel, licence_key_app, app_main_url, app_tracking_url, sales_user_count, customer_count) VALUES ('".$register_company_id."', '".$company_name."', '".$person_name."', '".$mobile_no."', '".$email."', '".$password."', '".$country_id."', '".$state_id."', '".$city_id."', '".$plan_master_id."', '".$otp."', '".$is_otp_verified."', '".$encrypted_key_panel."', '".$licence_key_app."', '".$app_main_url."', '".$app_tracking_url."', '".$sales_user_count."', '".$customer_count."')";

                    if($ai_db->aiQuery($insert_company_query)) {
                        $insert_company_id = $ai_db->aiLastInsert();

                        $insert_company_role_query = "INSERT INTO company_role (company_id,name) VALUES ('".$insert_company_id."', '".$company_name."')";
                        $ai_db->aiQuery($insert_company_role_query);


                       /// Helper::custom_log("Company inserted successfully", $logFile);
                        $min_working_start_time = "05:30:00";
                        $max_working_start_time = "05:30:00";
                        $working_end_time = "05:30:00"; 
                        
                        $insert_team_person_query = "INSERT INTO team_person (company_id, team_person_type_name, mobile_no,username,email, password, country_id, state_id, city_id, min_working_start_time, max_working_start_time, working_end_time) 
                        VALUES ('".$insert_company_id."', '".$person_name."', '".$mobile_no."', '".$mobile_no."', '".$email."', '".$password."', '".$country_id."', '".$state_id."', '".$city_id."', '".$min_working_start_time."', '".$max_working_start_time."', '".$working_end_time."')";

                        if( $ai_db->aiQuery($insert_team_person_query)) {
                            $insert_team_person_id = $ai_db->aiLastInsert();
                           // Helper::custom_log("Team person inserted successfully", $logFile);
                            echo json_encode(['status' => 'success', 'message' => 'Company registered successfully']);
                            die;
                        }
                        else {
                            Helper::custom_log("Failed to insert team person".$insert_team_person_query, $logFile);
                            echo json_encode(['status' => 'error', 'message' => 'Failed to register company']);
                            die;
                        }
                    }
                    else {
                        Helper::custom_log("Failed to insert company".$insert_company_query, $logFile);
                        echo json_encode(['status' => 'error', 'message' => 'Failed to register company']);
                        die;
                    }
            }  
            else {
                Helper::custom_log("Failed to insert register company".$insert_register_company_query, $logFile);
                echo json_encode(['status' => 'error', 'message' => 'Failed to register company']);
                die;
            }
        } catch (Exception $e) {
            Helper::custom_log("Exception: " . $e->getMessage(), $logFile);
            echo json_encode(['status' => 'error', 'message' => 'Failed to register company']);
            die;
        }   
    }
}

$get_country_query = "SELECT * FROM country  where `status` = 'Active' ORDER BY id ASC";
$all_countries = $ai_db->aiGetQueryObj($get_country_query);

$get_plan_query = "SELECT * FROM plan_master where `is_deleted` = '".IS_DELETED_NO."' ORDER BY id ASC";
$all_plans = $ai_db->aiGetQueryObj($get_plan_query);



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

    <style>
        .valid-feedback { display: none; }
        .invalid-feedback { display: none; }
        .valid-icon { 
            position: absolute; 
            right: 10px; 
            top: 50%; 
            transform: translateY(-50%);
            color: green; 
            font-size: 18px; 
            display: none; 
        }
    </style>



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
                                        <li class="breadcrumb-item"><a href="<?php echo $pageUrl; ?>"><?php echo $page_nm; ?></a></li>
                                        <li class="breadcrumb-item active"><?php echo $page_action; ?></li>
                                    </ol>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card">
                                <!-- <div class="card-header">
                                    <h4 class="card-title mb-0"> <?php echo $page_nm; ?> </h4>
                                </div> -->
                                <div class="container-fluid">
                                    <div class="row justify-content-center">
                                        <div class="col-12">
                                            <div class="card shadow-lg border-none m-3"> <!-- reduced margin -->
                                                <div class="card-body p-3"> <!-- reduced padding -->
                                                    <div class="text-center mt-2 mb-4">
                                                        <h5 class="fw-bold">Register Company</h5>
                                                    </div>

                                                    <form class="needs-validation mt-3" id="validationForm">
                                                        <input type="hidden" id="otpNumberHidden" name="otpNumberHidden">
                                                        <!-- Row: Company Name & Person Name -->
                                                        <div class="row">

                                                            <!-- Company Name Field -->
                                                            <div class="col-md-6 mb-3">
                                                                <label for="company_name" class="form-label">Company Name <span style="color:red;">*</span></label>
                                                                <input type="text" class="form-control" id="company_name" name="company_name" required>
                                                            </div>

                                                            <!-- Person Name Field -->
                                                            <div class="col-md-6 mb-3">
                                                                <label for="person_name" class="form-label">Person Name <span style="color:red;">*</span></label>
                                                                <input type="text" class="form-control" id="person_name" name="person_name" required>
                                                            </div>

                                                        </div>

                                                        <!-- Row: WhatsApp & Email -->
                                                        <div class="row">

                                                            <!-- WhatsApp Number Field -->
                                                            <div class="col-md-6 mb-3">
                                                                <label for="whatsapp" class="form-label">WhatsApp (Use At Login) <span style="color:red;">*</span></label>
                                                                <input type="number" class="form-control" id="mobile_no" name="mobile_no" required>
                                                            </div>

                                                            <!-- Email Field -->
                                                            <div class="col-md-6 mb-3">
                                                                <label for="email" class="form-label">Email <span style="color:red;">*</span></label>
                                                                <input type="email" class="form-control" id="email" name="email" required>
                                                            </div>

                                                        </div>

                                                        <!-- Row: Password & Country -->
                                                        <div class="row">

                                                            <!-- Password Field -->
                                                            <div class="col-md-6 mb-3">
                                                                <label for="password" class="form-label">Password <span style="color:red;">*</span></label>
                                                                <input type="password" class="form-control" id="password" name="password" required>
                                                            </div>

                                                            <!-- Country Dropdown -->
                                                            <div class="col-md-6 mb-3">
                                                                <label for="country_id" class="form-label">Select Country <span style="color:red;">*</span></label>
                                                                <select class="form-select" id="country_id" name="country_id" required>
                                                                    <option value="">Select Country</option>
                                                                    <?php foreach ($all_countries as $country) { ?>
                                                                        <option value="<?php echo $country->id; ?>"><?php echo $country->country_name; ?></option>
                                                                    <?php } ?>
                                                                </select>
                                                            </div>

                                                        </div>

                                                        <!-- Row: State & City -->
                                                        <div class="row">

                                                            <!-- State Dropdown -->
                                                            <div class="col-md-6 mb-3">
                                                                <label for="state_id" class="form-label">Select State <span style="color:red;">*</span></label>
                                                                <select class="form-select" id="state_id" name="state_id" required>
                                                                    <option value="">Select State</option>
                                                                    <option value="1">Gujarat</option>
                                                                </select>
                                                            </div>

                                                            <!-- City Dropdown -->
                                                            <div class="col-md-6 mb-3">
                                                                <label for="city_id" class="form-label">Select City <span style="color:red;">*</span></label>
                                                                <select class="form-select" id="city_id" name="city_id" required>
                                                                    <option value="">Select City</option>
                                                                    <option value="1">Rajkot</option>
                                                                </select>
                                                            </div>

                                                        </div>

                                                        <!-- Plan Selection Dropdown -->
                                                        <div class="col-md-6 mb-3">
                                                            <label for="plan_master_id" class="form-label">Select Plan <span style="color:red;">*</span></label>
                                                            <select class="form-select" id="plan_master_id" name="plan_master_id" required>
                                                                <option value="">Select Plan</option>
                                                                <?php foreach ($all_plans as $plan) { ?>
                                                                    <option value="<?php echo $plan->id; ?>"><?php echo $plan->name; ?></option>
                                                                <?php } ?>
                                                            </select>
                                                        </div>

                                                        <!-- Password Requirement Info Section -->
                                                        <div class="mb-3 bg-light p-3 rounded">
                                                            <h6>Password must contain:</h6>
                                                            <ul class="small mb-0">
                                                                <li>Minimum <strong>8 characters</strong></li>
                                                                <li>At least <strong>one lowercase</strong> letter (a-z)</li>
                                                                <li>At least <strong>one uppercase</strong> letter (A-Z)</li>
                                                                <li>At least <strong>one number</strong> (0-9)</li>
                                                            </ul>
                                                        </div>

                                                        <!-- Button Section (Cancel & Register) -->
                                                        <div class="d-flex justify-content-center gap-2">
                                                            <button class="btn btn-danger" type="button" onclick="window.history.back();">Cancel</button>
                                                            <button class="btn btn-success" type="submit">Register Now</button>
                                                        </div>

                                                        <!-- Login Link Section -->
                                                        <div class="text-center mt-3">
                                                            <p class="mb-0">Already have an account?
                                                                <a href="#" class="text-primary">Sign in</a>
                                                            </p>
                                                        </div>

                                                    </form>



                                                </div><!-- end card-body -->
                                            </div><!-- end card -->
                                        </div><!-- end col -->
                                    </div><!-- end row -->
                                </div><!-- end container -->

                            </div>

                        </div>
                    </div>
                </div>
                <!-- End Page-content -->
                <?php include("include/footer.php"); ?>
            </div>
            <!-- end main content-->
        </div>
        <!-- JAVASCRIPT -->
        <?php include("include/js.php"); ?>


        <!-- OTP Modal -->
        <div class="modal fade" id="otpModal" tabindex="-1" aria-labelledby="otpModalLabel" aria-hidden="true" data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content shadow-lg">
                    <div class="modal-header border-0">
                        <h5 class="modal-title fw-bold" id="otpModalLabel">Enter OTP - <span id="otpNumberDisplay"></span></h5>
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
                            <p class="small">Didn't receive the code? <a href="javascript:void(0)" class="text-primary" onclick="resendOTP()">Resend OTP</a></p>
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
                    //alert('OTP Verified: ' + otp);
                    // Close the modal and proceed further, maybe redirect or show success message
                    //const otpModal = bootstrap.Modal.getInstance(document.getElementById('otpModal'));
                    //otpModal.hide();

                     var otpNumberHidden = $("#otpNumberHidden").val();

                     if (otpNumberHidden === otp) {
                        
                        var formData = new FormData($('#validationForm')[0]);
                      
                        formData.append('action', 'add');
                        $.ajax({
                            url: "register_company_add.php",
                            type: "POST",
                            data: formData,
                            processData: false,
                            contentType: false,
                            dataType: 'json',
                            success: function(response) {
                               // console.log(response);
                                toastr.success("Company registered successfully", "Success");
                                setTimeout(function() {
                                    window.location.href = "<?php echo $pageUrl; ?>";
                                }, 1000);
                            },
                            error: function(xhr, status, error) {
                                let response = JSON.parse(xhr.responseText); // Convert JSON string to an object
                                toastr.error(response.message, "Error");
                            }
                        });
                        
                    } else {
                        toastr.error('Invalid OTP', 'Error');
                    }
                } else {
                    toastr.error('Please enter all 4 digits of OTP.', "Error");
                }
            }

            function resendOTP() {
                // Implement OTP resend logic here
                var otp = generateOTP();

                $("#otpNumberHidden").val(otp);
                $("#otpNumberDisplay").text(otp);

                toastr.success('OTP resent successfully', 'Success');
            }


            function validatePassword() {
                const password = document.getElementById("password").value;
                let isValid = true;

                if (password.length < 8) {
                    isValid = false;
                } 

                if (!/[a-z]/.test(password)) {
                    isValid = false;
                }

                if (!/[A-Z]/.test(password)) {
                    isValid = false;
                }

                if (!/[0-9]/.test(password)) {
                    isValid = false;
                }

                return isValid;
        }

        function generateOTP() {
            return Math.floor(1000 + Math.random() * 9000); // Generates a 4-digit number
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

                    if (!validatePassword()) {
                        isValid = false;
                        $("#password").val("");
                        toastr.error("Password must be at least 8 characters long and contain at least one lowercase letter, one uppercase letter, and one number", "Validation Error");
                    }
                    var mobile_no = $("#mobile_no").val();
                    if(mobile_no.length != 10) {
                        isValid = false;
                        $("#mobile_no").val("");
                        toastr.error("WhatsApp number must be 10 digits long", "Validation Error");
                    }

                    
                    
                    if (isValid) {
                        var company_name = $("#company_name").val();
                        
                        $.ajax({
                            url: 'register_company_add.php',
                            type: 'POST',
                            data: {action: 'check_company', company_name: company_name},
                            dataType: 'json',
                            success: function(response) {
                                if (response.status === 'success') {
                                    var otp = generateOTP();

                                    $("#otpNumberHidden").val(otp);
                                    $("#otpNumberDisplay").text(otp);

                                    openOTPModal();
                                }
                                else
                                {
                                    toastr.error('Company name already exists');
                                }
                            },
                            error: function() {
                                toastr.error('Company name already exists');
                            }
                        });
                    }
                });




                 // Initially disable state and city if no selection
                if ($('#country_id').val() == '') {
                    $('#state_id').prop('disabled', true);
                    $('#city_id').prop('disabled', true);
                }

                // On change of country dropdown
                $('#country_id').change(function() {
                    var country_id = $(this).val();


                    // Reset state and city dropdowns
                    $('#state_id').html('<option value="">Select State</option>').prop('disabled', true);
                    $('#city_id').html('<option value="">Select City</option>').prop('disabled', true);

                    if (country_id != '') {
                        $.ajax({
                            url: 'fetch_state.php',
                            type: 'POST',
                            data: {
                                country_id: country_id,

                            },
                            success: function(response) {
                                $('#state_id').html(response);
                                $('#state_id').prop('disabled', false); // Enable state dropdown after loading
                            }
                        });
                    }
                });

                // On change of state dropdown
                $('#state_id').change(function() {
                    var state_id = $(this).val();
                    var country_id = $('#country_id').val();


                    // Reset city dropdown
                    $('#city_id').html('<option value="">Select City</option>').prop('disabled', true);

                    if (state_id != '') {
                        $.ajax({
                            url: 'fetch_city.php',
                            type: 'POST',
                            data: {
                                state_id: state_id,
                                country_id: country_id,

                            },
                            success: function(response) {
                                $('#city_id').html(response);
                                $('#city_id').prop('disabled', false); // Enable city dropdown after loading
                            }
                        });
                    }
                });
            });
        </script>


</body>

</html>