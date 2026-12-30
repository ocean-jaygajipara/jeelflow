<?php
include('root/config.php');
$page_nm = "Company";
$pageUrl = "company.php";
$imageUrl1 = "image/company_logo/";
$imageUrl_logo_dark = "image/company_logo/";
$imageUrl_logo_fav = "image/company_logo/";

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

$main_menu_id = MAIN_MENU_MASTERS;
$sub_menu_id = COMPANY_MST_SUB_MENU;
if (!$ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag')) {
    $ai_core->aiGoPage("404.php");
}

if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag') == false && $_REQUEST['mode'] == 'add') {
    $ai_core->aiGoPage("404.php");
}

if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag') == false && $_REQUEST['mode'] == 'edit') {
    $ai_core->aiGoPage("404.php");
}

if (isset($_POST['export_excel'])) {
    $_SESSION['company_filters'] = $_POST;
    header("Location: filter_company_export_excel.php");
    exit();
}

if ($_GET['mode'] != '') {
    $id = (int) $_REQUEST['id'];

    if (isset($_POST['btn_submit'])) {

        $company_name = $_POST['company_name'];
        //$image = $_POST['image'];
        $owner_name = $_POST['owner_name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $address = $_POST['address'];
        $password = md5($_POST['password']);
        $password_text = $_POST['password'];
        $status = "Active";
        $image_path = $ai_core->aiUpload($_FILES['cover_image'], $imageUrl1, 'image', $_POST['old_file_name']);
        $image_path2 = $ai_core->aiUpload($_FILES['cover_image2'], $imageUrl_logo_dark, 'logo_dark', $_POST['old_file_name2']);
        $image_path3 = $ai_core->aiUpload($_FILES['cover_image3'], $imageUrl_logo_fav, 'favicon', $_POST['old_file_name3']);

        if ($_POST['mode'] == 'add') {
            // Check if a company already exists
            $check_query = "SELECT * FROM company";
            $check_result = $ai_db->aiGetQueryObj($check_query);

            if (!empty($check_result)) {
                echo "<script>alert('Only one company can be added. A company already exists.');</script>";
                $ai_core->aiGoPage($pageUrl);
            } else {
                $check_query = "SELECT * FROM company WHERE email = '$email' OR phone = '$phone'";
                $check_result = $ai_db->aiGetQueryObj($check_query);

                if (!empty($check_result)) {
                    foreach ($check_result as $row1) {
                        if ($row1->email === $email) {
                            echo "<script>alert('The email already exists. Please use a different email.');</script>";
                            if ($row1->phone === $phone) {
                                echo "<script>alert('The phone number already exists. Please use a different phone number.');</script>";
                            }
                            $ai_core->aiGoPage($pageUrl);
                        } else {
                            if ($row1->phone === $phone) {
                                echo "<script>alert('The phone number already exists. Please use a different phone number.');</script>";
                                $ai_core->aiGoPage($pageUrl);
                            }
                        }
                    }
                } else {
                    // Add record
                    if ($_POST['id'] == '') {
                        $query = "INSERT INTO company SET 
                        company_name='" . $company_name . "',
                        image='" . $image_path . "',
                        logo_dark='" . $image_path2 . "',
					    favicon='" . $image_path3 . "',
                        owner_name='" . $owner_name . "',
                        email='" . $email . "',
                        phone='" . $phone . "',
                        address='" . $address . "',
                        password='" . $password . "',
                        password_text='" . $password_text . "',
                        status='" . $status . "'";

                        $ai_db->aiQuery($query);
                        $ai_core->aiGoPage($pageUrl . "?msg=1");
                    }
                }
            }
        }

        // Edit record
        if ($_POST['id'] != '' && $_POST['mode'] == 'edit') {
            $update = "UPDATE company SET 
                    company_name='" . $company_name . "',
                    image='" . $image_path . "',
                    logo_dark='" . $image_path2 . "',
					favicon='" . $image_path3 . "',
                    owner_name='" . $owner_name . "',
                    email='" . $email . "',
                    phone='" . $phone . "',
                    address='" . $address . "',
                    password='" . $password . "',
                    password_text='" . $password_text . "'
                    WHERE id=" . $id;
            $ai_db->aiQuery($update);
            $ai_core->aiGoPage($pageUrl . "?msg=2");
        }
    }

    if ($_GET['id'] != '' && $_GET['mode'] == 'Active') {
        $editqry2 = "UPDATE company SET 
        status='Active'
        WHERE id=" . $id;

        $ai_db->aiQuery($editqry2);
        $ai_core->aiGoPage($pageUrl . "?msg=2");
    }
    if ($_GET['id'] != '' && $_GET['mode'] == 'Deactive') {
        $editqry2 = "UPDATE company SET 
        status='Deactive'
        WHERE id=" . $id;

        $ai_db->aiQuery($editqry2);
        $ai_core->aiGoPage($pageUrl . "?msg=2");
    }
    if ($_GET['mode'] == 'delete' && $id != '') {

        $image_name = $ai_core->aiGetValue("company", 'image', 'id', $id);
        $ai_core->aiDelete($imageUrl1 . $image_name);

        $qry_del_su = "DELETE from company WHERE id=" . $id;
        $ai_db->aiQuery($qry_del_su);

        $ai_core->aiGoPage($pageUrl . "?msg=3");
    }

    if ($id != '') {
        $qry = "SELECT * FROM company WHERE id=" . $id;
        $row = $ai_db->aiGetQueryObj($qry);
    }
} else {
    $qry = "SELECT * FROM company WHERE 1=1"; // Base query
    $result = $ai_db->aiGetQueryObj($qry);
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
                                        <!-- <li class="breadcrumb-item active">Sales</li> -->
                                        <li class="breadcrumb-item active"><?php echo $page_nm; ?></li>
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

                                        <!-- Hidden Fields for Mode and ID -->
                                        <input type="hidden" name="mode" id="mode" value="<?php echo $_REQUEST['mode']; ?>" />
                                        <input type="hidden" name="id" id="id" value="<?php echo $_REQUEST['id']; ?>" />

                                        <!-- Company Name Field -->
                                        <div class="col-12 col-md-4">
                                            <label for="company_name" class="form-label">Company Name</label>
                                            <span style="color: red;">*</span>
                                            <input type="text" class="form-control" id="company_name" name="company_name"
                                                placeholder="Enter company name"
                                                value="<?php echo isset($row[0]->company_name) ? $row[0]->company_name : ''; ?>"
                                                <?php if ($_REQUEST['mode'] == "view") { ?> disabled <?php } ?> required>
                                            <div class="invalid-feedback">Please enter a company name.</div>
                                        </div>

                                        <!-- Owner Name Field -->
                                        <div class="col-12 col-md-4">
                                            <label for="owner_name" class="form-label">Owner Name</label>
                                            <span style="color: red;">*</span>
                                            <input type="text" class="form-control" id="owner_name" name="owner_name"
                                                placeholder="Enter owner name"
                                                value="<?php echo isset($row[0]->owner_name) ? $row[0]->owner_name : ''; ?>"
                                                <?php if ($_REQUEST['mode'] == "view") { ?> disabled <?php } ?> required>
                                            <div class="invalid-feedback">Please enter the owner's name.</div>
                                        </div>

                                        <!-- Email ID Field -->
                                        <div class="col-12 col-md-4">
                                            <label for="email" class="form-label">Email ID</label>
                                            <span style="color: red;">*</span>
                                            <input type="email" class="form-control" id="email" name="email"
                                                placeholder="Enter email address"
                                                value="<?php echo isset($row[0]->email) ? $row[0]->email : ''; ?>"
                                                <?php if ($_REQUEST['mode'] == "view") { ?> disabled <?php } ?> required>
                                            <div class="invalid-feedback">Please enter a valid email address.</div>
                                        </div>

                                        <!-- Address Field -->
                                        <div class="col-md-4">
                                            <label for="address" class="form-label">Address</label>
                                            <textarea class="form-control" id="address" name="address" placeholder="Enter address" rows="1"
                                                <?php if ($_REQUEST['mode'] == "view") { ?> disabled <?php } ?>><?php echo isset($row[0]->address) ? $row[0]->address : ''; ?></textarea>
                                            <div class="invalid-feedback">Please enter an address.</div>
                                        </div>

                                        <!-- Mobile Number Field -->
                                        <div class="col-md-4">
                                            <label for="phone" class="form-label">Mobile Number</label>
                                            <span style="color: red;">*</span>
                                            <input type="tel" class="form-control" id="phone" name="phone"
                                                placeholder="Enter mobile number" maxlength="10" pattern="[0-9]{10}"
                                                value="<?php echo isset($row[0]->phone) ? $row[0]->phone : ''; ?>"
                                                <?php if ($_REQUEST['mode'] == "view") { ?> disabled <?php } ?> required>
                                            <div class="invalid-feedback">Please enter a valid 10-digit mobile number.</div>
                                        </div>

                                        <!-- Password Field (Visible only if mode is not 'edit') -->
                                        <?php if ($_REQUEST['mode'] != "edit") { ?>
                                            <div class="col-md-4">
                                                <label class="form-label" for="password">Password <span class="text-danger">*</span></label>
                                                <div class="position-relative auth-pass-inputgroup mb-3">
                                                    <input type="password" class="form-control password-input" id="password" name="password"
                                                        placeholder="Enter password"
                                                        value="<?php echo isset($row[0]->password_text) ? $row[0]->password_text : ''; ?>"
                                                        <?php if ($_REQUEST['mode'] == "view") { ?> disabled <?php } ?> required>
                                                    <div class="invalid-feedback">Password must be at least 6 characters long.</div>
                                                    <button class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted password-addon"
                                                        type="button" id="password-addon"><i class="ri-eye-fill align-middle"></i></button>
                                                </div>
                                            </div>
                                        <?php } ?>

                                        <!-- Confirm Password Field (Visible only if mode is not 'edit') -->
                                        <?php if ($_REQUEST['mode'] != "edit") { ?>
                                            <div class="col-md-4">
                                                <label class="form-label" for="cm_password">Confirm Password <span class="text-danger">*</span></label>
                                                <div class="position-relative auth-pass-inputgroup mb-3">
                                                    <input type="password" class="form-control password-input" id="cm_password" name="cm_password"
                                                        placeholder="Enter Confirm password"
                                                        value="<?php echo isset($row[0]->password_text) ? $row[0]->password_text : ''; ?>"
                                                        <?php if ($_REQUEST['mode'] == "view") { ?> disabled <?php } ?> required>
                                                    <button class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted password-addon"
                                                        type="button" id="password-addon"><i class="ri-eye-fill align-middle"></i></button>
                                                </div>
                                            </div>
                                        <?php } ?>

                                        <!-- Light Company Logo Upload Field -->
                                        <div class="col-md-4">
                                            <label for="cover_image" class="form-label">Light Company Logo (Size: 3114 × 508 px)</label>
                                            <?php if ($_REQUEST['mode'] != "view") { ?>
                                                <input type="file" name="cover_image" id="cover_image" class="form-control" />
                                            <?php } ?>
                                            <?php if ($row[0]->image != '') { ?>
                                                <img src="<?php echo $imageUrl1 . $row[0]->image ?>" class="mt-2" width="200" />
                                                <p class="text-muted">Recommended size: 3114 × 508 px</p>
                                            <?php } ?>
                                            <div class="invalid-feedback">Image Not Selected.</div>
                                            <input type="hidden" name="old_file_name" id="old_file_name" value="<?php echo $row[0]->image ?>" />
                                        </div>

                                        <!-- User Icon Upload Field -->
                                        <div class="col-md-4">
                                            <label for="cover_image2" class="form-label">User Icon (Size: 528 × 472 px)</label>
                                            <?php if ($_REQUEST['mode'] != "view") { ?>
                                                <input type="file" name="cover_image2" id="cover_image2" class="form-control">
                                            <?php } ?>
                                            <?php if ($row[0]->logo_dark != '') { ?>
                                                <img src="<?php echo $imageUrl_logo_dark . $row[0]->logo_dark ?>" class="mt-2" width="200" />
                                                <p class="text-muted">Recommended size: 528 × 472 px</p>
                                            <?php } ?>
                                            <input type="hidden" name="old_file_name2" id="old_file_name2" value="<?php echo $row[0]->logo_dark ?>" />
                                        </div>

                                        <!-- Favicon Upload Field -->
                                        <div class="col-md-4">
                                            <label for="cover_image3" class="form-label">Favicon (Size: 528 × 472 px)</label>
                                            <?php if ($_REQUEST['mode'] != "view") { ?>
                                                <input type="file" name="cover_image3" id="cover_image3" class="form-control">
                                            <?php } ?>
                                            <?php if ($row[0]->favicon != '') { ?>
                                                <img src="<?php echo $imageUrl_logo_fav . $row[0]->favicon ?>" class="mt-2" width="200" />
                                            <?php } ?>
                                            <input type="hidden" name="old_file_name3" id="old_file_name3" value="<?php echo $row[0]->favicon ?>" />
                                        </div>

                                        <!-- Form Submit and Back Buttons -->
                                        <div class="col-12 d-flex justify-content-center gap-2">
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
                                        <h5 class="card-title mb-0">List Of <?php echo $page_nm; ?> </h5>
                                        <?php if (@$_REQUEST['mode'] != 'add') { ?>
                                            <div class="d-flex justify-content-end">
                                                <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) { ?>
                                                    <a id="delete_all" class="btn btn-danger m-1 d-none">
                                                        <i class="mdi mdi-trash-can"></i>
                                                    </a>
                                                <?php } ?>

                                                <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'insert_flag')) { ?>
                                                    <a href="<?php echo $pageurl . '?mode=add'; ?>" class="btn btn-success m-1"
                                                        title="Add New"><i class="mdi mdi-account-plus"></i> Add New
                                                    </a>
                                                <?php } ?>
                                            </div>
                                        <?php } ?>
                                    </div>
                                    <div class="card-body">
                                        <div id="example_wrapper" class="dataTables_wrapper dt-bootstrap5 no-footer">
                                            <div class="row">
                                                <div class="col-sm-12 col-md-4">
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-12 table-responsive">
                                                    <table id="example"
                                                        class="table table-bordered  nowrap table-striped align-middle dataTable no-footer dtr-inline"
                                                        style="width: 100%;" aria-describedby="example_info">
                                                        <thead>
                                                            <tr>
                                                                <th scope="col" style="width: 17.4px;"
                                                                    class="sorting sorting_asc" tabindex="0"
                                                                    aria-controls="example" rowspan="1" colspan="1"
                                                                    aria-sort="ascending" aria-label="
                                                                 : activate to sort column descending">
                                                                    <div class="form-check">
                                                                        <input class="form-check-input fs-base"
                                                                            type="checkbox" id="select_all" value="">
                                                                    </div>
                                                                </th>
                                                                <th>Sr no.</th>
                                                                <th>Company Logo</th>
                                                                <th>Company Name</th>
                                                                <th>Owner Name</th>
                                                                <th>Email Id</th>
                                                                <th>Mobile No.</th>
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


                                                                        <td><input class="form-check-input fs-base checkbox"
                                                                                type="checkbox" name="checked_id[]" id="checked_id"
                                                                                value="<?php echo $row->id; ?>"></td>

                                                                        <td><?php echo $counter++; ?></td>
                                                                        <td><img src="<?php echo $imageUrl1 . $row->image; ?>"
                                                                                style="width:200px;" />
                                                                            <!-- <td><?php // echo $row->image; 
                                                                                        ?></td> -->
                                                                        <td><?php echo $row->company_name; ?></td>
                                                                        <td><?php echo $row->owner_name; ?></td>
                                                                        <td><?php echo $row->email; ?></td>
                                                                        <td><?php echo $row->phone; ?></td>

                                                                        <td>
                                                                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag')) { ?>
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
                                                                                <button class="btn btn-subtle-secondary btn-sm dropdown" type="button"
                                                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                                                    <i class="ri-more-fill align-middle"></i>
                                                                                </button>
                                                                                <ul class="dropdown-menu dropdown-menu-end" style="z-index: 1050;">
                                                                                    <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'view_flag')) { ?>
                                                                                        <li>
                                                                                            <a href="<?php echo $pageurl . '?mode=view&id=' . $row->id; ?>" class="dropdown-item text-warning">
                                                                                                <i class="ri-eye-fill align-bottom me-2 text-warning"></i> View
                                                                                            </a>
                                                                                        </li>
                                                                                    <?php } ?>

                                                                                    <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag')) { ?>
                                                                                        <li>
                                                                                            <a href="<?php echo $pageurl . '?mode=edit&id=' . $row->id; ?>" class="dropdown-item text-info edit-item-btn">
                                                                                                <i class="ri-pencil-fill align-bottom me-2 text-info"></i> Edit
                                                                                            </a>
                                                                                        </li>
                                                                                    <?php } ?>

                                                                                    <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'delete_flag')) { ?>
                                                                                        <li>
                                                                                            <a href="#" data-url="<?php echo $pageurl . '?mode=delete&id=' . $row->id; ?>"
                                                                                                id="sa-warning" class="dropdown-item text-danger remove-item-btn">
                                                                                                <i class="ri-delete-bin-fill align-bottom me-2 text-danger"></i> Delete
                                                                                            </a>
                                                                                        </li>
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
                                    </div>
                                </div>
                            </div><!--end col-->
                        </div><!--end row-->
                    <?php } ?>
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

    <script>
        $('#example').on('draw.dt', function() {
            $('[data-bs-toggle="dropdown"]').dropdown();
        });
        $('#example').DataTable({
            responsive: true, // or scrollX: true
        });
    </script>
    <script>
        $(document).ready(function() {

            // Confirm password focus out validation
            $("#cm_password").focusout(function() {
                var password = $("#password").val();
                var cm_password = $("#cm_password").val();

                if (password != cm_password) {
                    toastr.error('Password and Confirm Password do not match. Please enter correctly!', 'Warning', {
                        closeButton: true,
                        progressBar: true,
                        timeOut: 2000,
                        positionClass: 'toast-top-right'
                    });
                    document.getElementById('cm_password').value = "";
                }
            });

            const form = document.getElementById("validationForm");
            const password = document.getElementById("password");
            const confirmPassword = document.getElementById("cm_password");

            form.addEventListener("submit", function(event) {
                let isValid = true;

                // Password Length Validation
                if (password.value.length < 6) {
                    isValid = false;
                    toastr.error('Password must be at least 6 characters long.', 'Error', {
                        closeButton: true,
                        progressBar: true,
                        timeOut: 2000,
                        positionClass: 'toast-top-right'
                    });
                }

                // Prevent form submission if validation fails
                if (!isValid) {
                    event.preventDefault();
                    event.stopPropagation();
                }
            });

            // Reset error messages on input change (optional for Toastr)
            password.addEventListener("input", function() {
                password.setCustomValidity("");
            });

            confirmPassword.addEventListener("input", function() {
                confirmPassword.setCustomValidity("");
            });
        });
    </script>



    <!-- multiple delete ajax code -->
    <!-- <script>
        $(document).ready(function() {
            $('#delete_all').click(function() {

                var checkbox = $('.checkbox:checked');

                if (checkbox.length > 0) {
                    Swal.fire({
                        title: "Are you sure?",
                        text: "You won't be able to revert this!",
                        icon: "warning",
                        showCancelButton: true,
                        customClass: {
                            confirmButton: 'btn btn-primary w-xs me-2 mt-2',
                            cancelButton: 'btn btn-danger w-xs mt-2',
                        },
                        confirmButtonText: "Yes, delete it!",
                        buttonsStyling: false,
                        showCloseButton: true
                    }).then(function(result) {

                        if (result.isConfirmed) {

                            var checkbox_value = [];
                            $(checkbox).each(function() {
                                checkbox_value.push($(this).val());
                            });

                            $.ajax({
                                url: "ajax_all_delete.php",
                                method: "POST",
                                data: {
                                    action_company: 'company_delete',
                                    checkbox_value: checkbox_value
                                },
                                success: function(response) {
                                    Swal.fire({
                                        title: "Deleted!",
                                        text: "Record Deleted Successfully!",
                                        icon: 'success',
                                        showCancelButton: false,
                                        customClass: {
                                            confirmButton: 'btn btn-success w-xs me-2 mt-2',
                                        },
                                        buttonsStyling: false,
                                        showCloseButton: false
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            window.location.href = "<?php echo $pageUrl; ?>";
                                        }
                                    });
                                }
                            });


                        } else {
                            window.location.href = "<?php echo $pageUrl; ?>";
                        }
                    });

                } else {
                    Swal.fire({
                        title: "Please!",
                        text: "Select Atleast One Records!",
                        icon: 'warning',
                        showCancelButton: false,
                        customClass: {
                            confirmButton: 'btn btn-danger w-xs me-2 mt-2',
                        },
                        buttonsStyling: false,
                        showCloseButton: false
                    })
                }
            });
        });
    </script> -->
    <!-- filter validation   -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelector("button[name='filter']").addEventListener("click", function(event) {
                var companyName = document.getElementById("company_name").value.trim();
                var ownerName = document.getElementById("owner_name").value.trim();
                var email = document.getElementById("email").value.trim();
                var phone = document.getElementById("phone").value.trim();

                if (companyName === "" && ownerName === "" && email === "" && phone === "") {
                    event.preventDefault(); // Prevent form submission
                    Swal.fire({
                        icon: "warning",
                        title: 'No Filter Selected!',
                        text: "Please enter at least one field to apply the filter.",
                        confirmButtonColor: "#3085d6",
                        confirmButtonText: "OK"
                    });
                }
            });
        });
    </script>
</body>

</html>