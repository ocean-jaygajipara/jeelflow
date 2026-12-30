<?php
include('root/config.php');


$page_nm = "Area Assign";
$pageUrl = "area_crud.php";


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
                                            <a class="" href="#Customer" data-bs-toggle="collapse" role="button"
                                                aria-expanded="false" aria-controls="MST">
                                                <span>Customer</span>
                                            </a>
                                        </li>
                                        <li class="breadcrumb-item active"><a href="area_crud"><?php echo $page_nm; ?></a></li>


                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="row">
                        <div class="col-lg-12">
                            <!-- Main Card -->
                            <!-- <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="card-title mb-0"><?php echo $page_nm; ?></h5>
                                    <?php if (@$_REQUEST['mode'] != 'add') { ?>
                                        <a id="delete_all" class="btn btn-danger m-1 d-none">
                                            <i class="mdi mdi-trash-can"></i> Delete All
                                        </a>
                                    <?php } ?>
                                </div>
                            </div> -->

                            <!-- Form Card -->
                            <div class="card mt-3" id="assignAreaForm" style="display: none;">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="card-title">Assign Area</h5>
                                    <button class="btn btn-danger btn-sm" id="closeAreaForm"><i class="ri-close-line"></i> Close</button>
                                </div>
                                <div class="card-body">
                                    <form id="validationForm" class="row g-3 needs-validation" novalidate method="POST" enctype="multipart/form-data">
                                        <input type="hidden" name="mode" id="mode" value="<?php echo isset($_REQUEST['mode']) ? $_REQUEST['mode'] : 'add'; ?>" />
                                        <input type="hidden" name="id" id="id" value="<?php echo $_REQUEST['id']; ?>" />

                                        <!-- Country Selection -->
                                        <div class="col-md-3">
                                            <label class="form-label">Country</label>
                                            <?php
                                            $qry_country = "SELECT * FROM country WHERE 1";
                                            if (!empty($selectedCompanyID)) {
                                                $qry_country .= " AND company_id = '$selectedCompanyID'";
                                            }
                                            $qry_country .= " ORDER BY id ASC";
                                            $country_rows = $ai_db->aiGetQueryObj($qry_country);
                                            $selectedCountryID = isset($mc_row[0]->country_id) ? $mc_row[0]->country_id : '';
                                            ?>
                                            <select class="form-select select2" id="country_id" name="country_id"
                                                <?php echo ($_REQUEST['mode'] == "view") ? 'disabled' : ''; ?>>
                                                <option value="">Select Country</option>
                                                <?php foreach ($country_rows as $c_row) {
                                                    $selected = ($selectedCountryID == $c_row->id) ? 'selected' : ''; ?>
                                                    <option value="<?php echo $c_row->id; ?>" <?php echo $selected; ?>>
                                                        <?php echo $c_row->country_name; ?>
                                                    </option>
                                                <?php } ?>
                                            </select>
                                        </div>

                                        <!-- State Selection -->
                                        <div class="col-md-3">
                                            <label class="form-label">State</label>
                                            <?php
                                            $selectedStateIDs = isset($mc_row[0]->state_id) ? explode(',', $mc_row[0]->state_id) : [];
                                            $is_state_disabled = (empty($selectedCountryID) || $_REQUEST['mode'] == "view") ? 'disabled' : '';
                                            ?>
                                            <select class="form-select select2" id="state_id" name="state_id[]" multiple
                                                data-selected="<?php echo implode(',', $selectedStateIDs); ?>" <?php echo $is_state_disabled; ?>>
                                                <option value="">Select State</option>
                                            </select>
                                        </div>

                                        <!-- City Selection -->
                                        <div class="col-md-3">
                                            <label class="form-label">City</label>
                                            <?php
                                            $selectedCityIDs = isset($row_edit[0]->city_id) ? explode(',', $row_edit[0]->city_id) : [];
                                            $is_city_disabled = (empty($selectedStateIDs) || $_REQUEST['mode'] == "view") ? 'disabled' : '';
                                            ?>
                                            <select class="form-select select2" id="city_id" name="city_id[]" multiple
                                                data-selected="<?php echo implode(',', $selectedCityIDs); ?>" <?php echo $is_city_disabled; ?>>
                                                <option value="">Select City</option>
                                            </select>
                                        </div>

                                        <!-- Route Selection -->
                                        <div class="col-md-3">
                                            <label class="form-label">Route</label>
                                            <?php
                                            $selectedRouteIDs = isset($row_edit[0]->route_id) ? explode(',', $row_edit[0]->route_id) : [];
                                            $is_route_disabled = (empty($selectedCityIDs) || $_REQUEST['mode'] == "view") ? 'disabled' : '';
                                            ?>
                                            <select class="form-select select2" id="route_id" name="route_id[]" multiple
                                                data-selected="<?php echo implode(',', $selectedRouteIDs); ?>" <?php echo $is_route_disabled; ?>>
                                                <option value="">Select Route</option>
                                            </select>
                                        </div>

                                        <!-- Buttons -->
                                        <div class="col-12 text-end mt-3">
                                            <button class="btn btn-primary" type="submit" name="btn_submit">
                                                <i class="ri-add-box-line"></i> Add
                                            </button>
                                            <button class="btn btn-danger" type="button">
                                                <i class="ri-delete-bin-line"></i> Delete
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <!-- Table Card -->
                            <div class="card mt-3">
                                <div class="card-header d-flex justify-content-between align-items-center">

                                    <h5 class="card-title">Assigned Areas for : <?php echo $ai_core->aiGetValue("customer", "customer_name", "id",  $_REQUEST['id']); ?> </h5>
                                    <button class="btn btn-primary" id="addAreaBtn"><i class="ri-add-box-line"></i> Add Area</button>
                                </div>
                                <div class="card-body">
                                    <table id="example"
                                        class="table table-bordered nowrap table-striped align-middle dataTable no-footer dtr-inline"
                                        style="width: 100%;" aria-describedby="example_info">
                                        <thead>
                                            <tr>
                                                <th scope="col" style="width: 17.4px;">
                                                    <div class="form-check">
                                                        <input class="form-check-input fs-base" type="checkbox" id="select_all" value="">
                                                    </div>
                                                </th>
                                                <th>Sr No.</th>
                                                <th>Country</th>
                                                <th>State</th>
                                                <th>City</th>
                                                <th>Route</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Data will be populated here dynamically -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <script>
                                document.getElementById("addAreaBtn").addEventListener("click", function() {
                                    document.getElementById("assignAreaForm").style.display = "block";
                                });

                                document.getElementById("closeAreaForm").addEventListener("click", function() {
                                    document.getElementById("assignAreaForm").style.display = "none";
                                });
                            </script>
                        </div>
                    </div>
                    <!--end col-->
                </div><!--end row-->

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

    <?php include("ajax/ajax_country_state_city_area_assign.php"); ?>

    <script type="text/javascript">
        $(document).ready(function() {
            $('.select2').select2({
                width: '100%', // Ensures consistency with text input
                dropdownAutoWidth: true,
                allowClear: true,
                closeOnSelect: true, // Keep dropdown open for multiple selections
                templateResult: formatOption, // Add checkboxes to options
                templateSelection: formatSelection // Show selected options correctly
            });

            $(document).ready(function() {
                // Function to get query parameters from the URL
                function getQueryParam(param) {
                    let urlParams = new URLSearchParams(window.location.search);
                    return urlParams.get(param);
                }

                // Get 'id' from URL
                let emp_id = getQueryParam('id');

                if (emp_id) {
                    fetchAreaAssign(emp_id); // Call function with extracted ID
                } else {
                    console.warn("No emp_id found in URL.");
                }
            });

            function fetchAreaAssign(emp_id) {
                $.ajax({
                    url: 'fetch_area_assign.php',
                    type: 'GET',
                    data: {
                        emp_id: emp_id
                    }, // Send emp_id to the PHP file
                    dataType: 'json',
                    success: function(response) {
                        if (response.status) {
                            let table = $("#example").DataTable();
                            table.clear(); // Clear existing data

                            $.each(response.data, function(index, item) {
                                table.row.add([
                                    `<div class="form-check">
                            <input class="form-check-input row-checkbox" type="checkbox" value="${item.id}">
                        </div>`,
                                    item.sr_no,
                                    item.country ? item.country : 'N/A',
                                    item.state ? item.state : 'All State Assign',
                                    item.city ? item.city : 'All City Assign',
                                    item.route ? item.route : 'All Route Assign',
                                    `<button class="btn btn-danger btn-sm delete-btn" data-id="${item.id}">
                            <i class="ri-close-line"></i>
                        </button>`
                                ]).draw(false);
                            });
                        }
                    },
                    error: function() {
                        console.error("Failed to fetch data.");
                    }
                });
            }
            fetchAreaAssign();

            $(document).ready(function() {
                $("#validationForm").submit(function(e) {
                    e.preventDefault(); // Prevent default form submission

                    // Basic form validation (Ensure required fields are not empty)
                    let isValid = true;
                    $("#validationForm select").each(function() {
                        if ($(this).val() === "" || $(this).val() === null) {
                            $(this).addClass("is-invalid"); // Highlight invalid field
                            isValid = false;
                        } else {
                            $(this).removeClass("is-invalid"); // Remove invalid highlight
                        }
                    });

                    if (!isValid) {
                        toastr.error("Please fill all required fields!");
                        return;
                    }

                    let formData = $(this).serialize();

                    $.ajax({
                        url: 'save_area_assign.php?mode=add', // Your PHP script
                        type: 'POST',
                        data: formData,
                        dataType: 'json', // Ensuring response is treated as JSON
                        success: function(result) {
                            if (result?.status) {
                                toastr.success("Data Added Successfully!"); // Toaster Success Message
                                fetchAreaAssign(); // Refresh table data
                                $("#validationForm")[0].reset(); // Reset form fields
                                $(".select2").val(null).trigger("change"); // Reset select2 dropdowns
                                $("#assignAreaForm").hide(); // Hide the Assign Area form
                            } else {
                                toastr.error("Error: " + result.message);
                            }
                        },
                        error: function(xhr, status, error) {
                            console.log("error", xhr, status, error);
                            toastr.error("AJAX Error: " + error);
                        }
                    });
                });

                // Remove validation highlight on change
                $("#validationForm select").change(function() {
                    if ($(this).val() !== "") {
                        $(this).removeClass("is-invalid");
                    }
                });
            });



            $(document).on("click", ".delete-btn", function() {
                let id = $(this).data("id");

                Swal.fire({
                    title: "Are you sure?",
                    text: "You won't be able to revert this!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#d33",
                    cancelButtonColor: "#3085d6",
                    confirmButtonText: "Yes, delete it!"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "delete_area_assign.php",
                            type: "POST",
                            data: {
                                id: id
                            },
                            dataType: "json",
                            success: function(response) {
                                if (response.status) {
                                    toastr.success("Record Deleted Successfully!").on('hidden.bs.toast', function() {
                                        location.reload(); // Refresh page after toaster disappears
                                    });
                                    fetchAreaAssign(); // Refresh table
                                } else {
                                    toastr.error("Error: " + response.message);
                                }
                            },
                            error: function(xhr, status, error) {
                                toastr.error("AJAX Error: " + error);
                            }
                        });
                    }
                });
            });


            // Select All Checkbox Functionality
            $("#select_all").click(function() {
                $(".row-checkbox").prop("checked", this.checked);
            });

            $(document).on("change", ".row-checkbox", function() {
                if ($(".row-checkbox:checked").length === $(".row-checkbox").length) {
                    $("#select_all").prop("checked", true);
                } else {
                    $("#select_all").prop("checked", false);
                }
            });

            function formatOption(state) {
                if (!state.id) return state.text; // Handle search input

                var $state = $(
                    '<span><input type="checkbox" class="state-checkbox" style="margin-right: 5px;" /> ' + state.text + '</span>'
                );
                return $state;
            }

            function formatSelection(state) {
                return state.text; // Show selected items without checkboxes
            }

            // Pre-check selected options
            $('.select2').on('select2:select', function(e) {
                var selectedId = e.params.data.id;
                $(".state-checkbox").each(function() {
                    if ($(this).parent().text().trim() === selectedId) {
                        $(this).prop("checked", true);
                    }
                });
            });

            $('.select2').on('select2:unselect', function(e) {
                var unselectedId = e.params.data.id;
                $(".state-checkbox").each(function() {
                    if ($(this).parent().text().trim() === unselectedId) {
                        $(this).prop("checked", false);
                    }
                });
            });
        });
    </script>


</body>

</html>