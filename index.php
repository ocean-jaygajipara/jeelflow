<?php
include('root/config.php');
if ($_SESSION['aid'] != "" && $_SESSION['c_id'] != "" && $_SESSION['e_id'] != "" && $_SESSION['cus_id'] != "") {
    header("Location: dashboard.php");
    exit();
}
?>

<!doctype html>
<html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-image="img-1" data-sidebar-size="lg" data-preloader="disable" data-theme="default" data-topbar="light" data-bs-theme="light" data-theme-color="0">

<head>
    <meta charset="utf-8">
    <title><?php echo SITE_TITLE . ' | '; ?> Sign In</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="" name="description">
    <meta content="" name="author">
    <?php include  "include/css.php" ?>
</head>

<body>
    <section class="auth-page-wrapper p-2 p-lg-4 position-relative d-flex align-items-center justify-content-center min-vh-100">
        <div class="card mb-0 w-100 p-3 p-lg-2" style="background-image: url('image/bg4.webp');background-size: cover;background-position: center;">
            <div class="effect-one"></div>
            <div class="row g-0 align-items-center">
                <div class="col-xxl-8 order-last order-xl-first">
                    <div class="card auth-card border-0 shadow-none mb-0 bg-transparent">
                        <div class="card-body p-4 p-xl-5 d-flex justify-content-between flex-column h-100">
                            <div class="text-center mt-auto">
                                <p class="mb-0 mt-3 text-white">
                                    &copy;
                                    <script>
                                        document.write(new Date().getFullYear())
                                    </script> CRM with <i class="mdi mdi-heart text-danger"></i> by Ocean Infotech
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end col-->
                <div class="col-lg-8 col-xxl-4 mx-auto order-first order-xl-last ">
                    <div class="card shadow-lg border-none m-lg-5">
                        <div class="card-body ">
                            <div class="text-center mt-4">
                                <div class="mb-2 pb-2">
                                    <a href="index.php" class="auth-logo">
                                        <img src="image/logo-light.png" alt="" height="90" class="auth-logo-dark mx-auto">
                                        <img src="image/logo-light.png" alt="" height="90" class="auth-logo-light mx-auto">
                                    </a>
                                </div>

                                <h5 class="fs-3xl">Login To Your Account</h5>
                                <!-- <p class="text-muted">Login to your account</p> -->
                            </div>
                            <div class="p-2 mt-4">
                                <form name="frm" id="frm">
                                    <div class="mb-3">
                                        <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                                        <div class="position-relative ">
                                            <input type="text" class="form-control  password-input" id="inputUsername" name="inputUsername" placeholder="Enter username" required>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label" for="password-input">Password <span class="text-danger">*</span></label>
                                        <div class="position-relative auth-pass-inputgroup mb-3">
                                            <input type="password" class="form-control pe-5 password-input " placeholder="Enter password" id="inputPass" name="inputPass" required>
                                            <button class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted password-addon" type="button" id="password-addon"><i class="ri-eye-fill align-middle"></i></button>
                                        </div>
                                        <!-- <div class="float-end mb-3">
                                            <a href="#" class="text-muted">Forgot password?</a>
                                        </div> -->
                                    </div>

                                    <div class="mt-4">
                                        <button class="btn btn-primary w-100" type="submit" id="login-btn">Sign In</button>
                                    </div>
                                </form>

                                <!-- <div class="text-center mt-5">
                                    <p class="mb-0">Don't have an account ? <a href="#" class="fw-semibold text-secondary text-decoration-underline"> SignUp</a> </p>
                                </div> -->
                            </div>
                        </div><!-- end card body -->
                    </div><!-- end card -->
                </div>
                <!--end col-->
            </div>
            <!--end row-->
        </div>
    </section>

    <!-- JAVASCRIPT -->
    <?php include  "include/js.php" ?>
    <style>
        .auth-logo img {
            max-width: 100%;
            height: auto;
        }

        @media (max-width: 1200px) {
            .auth-logo img {
                height: 80px;
            }
        }

        @media (max-width: 992px) {
            .auth-logo img {
                height: 70px;
            }
        }

        @media (max-width: 768px) {
            .auth-logo img {
                height: 60px;
            }
        }

        @media (max-width: 576px) {
            .auth-logo img {
                height: 50px;
            }
        }
    </style>
    <script>
        $(document).ready(function() {
            $("#login-btn").click(function() {
                var lat, long = '';

                function getLocation() {
                    if (navigator.geolocation) {
                        navigator.geolocation.getCurrentPosition(showPosition, showError);
                    } else {
                        console.log("Geolocation is not supported by this browser.");
                    }
                }

                function showPosition(position) {
                    lat = position.coords.latitude;
                    long = position.coords.longitude;
                }

                function showError(error) {
                    console.log("Error fetching location: " + error.message);
                }

                const loginUname = $("#inputUsername").val().trim();
                const loginPassword = $("#inputPass").val().trim();

                if (!loginUname) {
                    alert("Please Enter Username!");
                    $("#inputUsername").focus();
                    return false;
                }
                if (!loginPassword) {
                    alert("Please Enter Password!");
                    $("#inputPass").focus();
                    return false;
                }

                // Wait for location before making AJAX call
                navigator.geolocation.getCurrentPosition(function(position) {
                    lat = position.coords.latitude;
                    long = position.coords.longitude;
                    makeLoginRequest(loginUname, loginPassword, lat, long);
                }, function(error) {
                    console.log("Error getting location: " + error.message);
                    makeLoginRequest(loginUname, loginPassword, '', '');
                });
                return false;
            });

            // Helper function for the AJAX request
            function makeLoginRequest(username, password, latitude, longitude) {
                $.ajax({
                    type: "POST",
                    url: "ajax.php",
                    async: false,
                    data: {
                        action: "login",
                        loginUname: username,
                        loginPassword: password,
                        latitude: latitude,
                        longitude: longitude
                    },
                    beforeSend: function() {
                        $("#login-btn").prop('disabled', true).text('Logging in...');
                    },
                    success: function(response) {
                        $("#login-btn").prop('disabled', false).text('Sign In');
                        if (response === "success") {
                            window.location.href = "dashboard.php";
                        } else if (response === "not active") {
                            alert("Your account is not active. Please contact the administrator.");
                        } else if (response === "not found") {
                            alert("User not found.");
                        } else if (response === "demo_version_expired") {
                            alert("Demo version expired. Please contact the administrator.");
                        } else if (response === "licence_expired") {
                            alert("Licence expired. Please contact the administrator.");
                        } else if (response === "licensekey") {
                            alert("The license key for the master client is missing or invalid. Please contact support");
                        } else if (response == 'no_master_clinet') {
                            alert('No client not found or your informaton not found in database');
                        } else {
                            alert("Wrong Username or Password!");
                        }
                    },
                    error: function() {
                        $("#login-btn").prop('disabled', false).text('Sign In');
                        alert("Error while contacting the server. Please try again.");
                    }
                });
            }
        });
    </script>
</body>
</html>