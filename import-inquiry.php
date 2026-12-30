<?php
    include('root/config.php');
    $pageUrl = "inquiry.php";
    $imageUrl = "image/inquiry/";
    
    // error_reporting(E_ALL);
    
    $page_nm = "Import Inquiry";
    $main_menu_id = MAIN_MENU_MARKETING;
    $sub_menu_id = INQUIRY_SUB_MENU;
    
    if($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag') == false) { 
        $ai_core->aiGoPage("404.php");
    } 
?>
    
    <!doctype html>
    <html lang="en" data-layout="vertical" data-sidebar="dark" data-sidebar-image="img-1" data-sidebar-size="lg"
        data-preloader="disable" data-theme="default" data-topbar="light" data-bs-theme="light" data-theme-color="0">
    
    <head>
        <meta charset="utf-8">
        <title>Ocean | <?php echo $page_nm; ?></title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content=" " name="description">
        <meta content="" name="author">
        <link rel="shortcut icon" href="image/ring.png">
    
        <link rel="preconnect" href="https://fonts.googleapis.com/">
        <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
        <link id="fontsLink"
            href="https://fonts.googleapis.com/css2?family=Carlito:ital,wght@0,400;0,700;1,400;1,700&amp;display=swap"
            rel="stylesheet">
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
        <?php include("include/css.php"); ?>
    
        <style>
            #addRowBtn {
                height: 38px;
            }
        </style>
    </head>
    
    <body>
        <div id="layout-wrapper">
            <div class="app-menu navbar-menu">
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
                            <i class="bx bx-chevrons-right"></i>
                            <i class="bx bx-chevrons-left"></i>
                        </button>
                    </div>
                </div>
    
                <?php include("include/sidebar.php"); ?>
            </div>
        </div>
    
        <div class="vertical-overlay"></div>
    
        <div class="topbar-wrapper shadow">
            <div class="topbar-wrapper shadow">
                <header id="page-topbar">
                    <div class="layout-width">
                        <div class="navbar-header">
                            <div class="d-flex">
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
        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                                        <li class="breadcrumb-item">
                                            <a class="" href="#MST" data-bs-toggle="collapse" role="button"
                                                aria-expanded="false" aria-controls="MST">
                                                <span>Marketing</span>
                                            </a>
                                        </li>
                                        <li class="breadcrumb-item active"><a href="inquiry.php">Inquiry</a></li>
                                        <li class="breadcrumb-item active">import inquiry</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title mb-0">Import Inquiry</h4>
                            </div>
                            <div class="card-body">
                                <form id="validationForm" class="row g-3 needs-validation" novalidate method="POST" enctype="multipart/form-data">
                                    <div class="col-md-4">
                                        <label for="file" class="label">Select File</label>
                                        <input type="file" class="form-control" id="excelFile" name="excelFile" accept=".xls, .xlsx, .csv" required>
                                        <div class="invalid-feedback">Please upload the Excel file.</div>
                                    </div>
                                    
                                    <div class="col-12" id="sampleFile" >
                                        <a href="assets/files/sample-import-inquiry.xlsx" download>Download Sample File</a>
                                    </div>

                                    <?php if($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag')) { ?>
                                        <div class="col-12">
                                            <button class="btn btn-primary" type="button" id="importButton" name="importButton">Submit</button>
                                        </div>
                                    <?php } ?>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>
    
        <!-- Footer Start -->
        <?php include("include/footer.php"); ?>
        <!-- end Footer -->
        </div>
        <!-- end main content-->
    
        <!-- Right Sidebar -->
        <div class="rightbar-overlay"></div>
        <!-- Vendor js -->
        <?php include("include/js.php"); ?>
    
        <script src="assets/js/custom.js"></script>
        <script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>

        <script>
            $('#importButton').click(function(e) {
                e.preventDefault();

                var fileInput = document.getElementById('excelFile');
                var file = fileInput.files[0];

                if (!file) {
                    toastr.error('Please select an Excel file.');
                    return;
                }

                var formData = new FormData();
                formData.append('excelFile', file);

                $.ajax({
                    url: 'ajax/import_inquiry_ajax.php',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    success: function(response) {
                        console.log(response);
                        if (response.statusCode === '200') {
                            toastr.success('Inquiry imported successfully!');
                            setTimeout(function() {
                                window.location.reload();
                            }, 1000);
                        } else {
                            toastr.error(response.message);
                        }
                    },
                });
            });
        </script>
    </body>
</html>