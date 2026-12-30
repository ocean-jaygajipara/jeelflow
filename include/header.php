<?php
if (empty($_SESSION['aid']) && empty($_SESSION['c_id']) && empty($_SESSION['e_id']) && empty($_SESSION['cus_id']) && empty($_SESSION['licence_key'])) {
    echo "<script type='text/javascript'>document.location.href = 'index';</script>";
    exit;
}

?>

<div class="d-flex align-items-center">
    <div class="ms-1 header-item d-none d-sm-flex">
        <button type="button" class="btn btn-icon btn-topbar btn-ghost-dark rounded-circle" data-toggle="fullscreen">
            <i class='bx bx-fullscreen fs-3xl'></i>
        </button>
    </div>

    <div class="dropdown d-inline-block">
        <?php
        $qry_header = "SELECT * FROM company";
        $row_header = $ai_db->aiGetQueryObj($qry_header);
        $login_user_profile_img = SITE_URL . "image/ring.png";
        if (isset($row_header) && isset($row_header[0]) && isset($row_header[0]->logo_dark)) {
            $checkFile = SITE_URL . "image/company_master/" . $row_header[0]->logo_dark;
            if (file_exists($checkFile)) {
                $login_user_profile_img = $checkFile;
            }
        }
        $headerLoginName = trim((string) ($_SESSION['login_name'] ?? ''));
        if ($headerLoginName === '') {
            $headerLoginName = trim((string) ($_SESSION['username'] ?? ''));
        }
        if ($headerLoginName === '') {
            $headerLoginName = 'User';
        }
        ?>
        <button type="button" class="btn header-item waves-effect d-flex align-items-center gap-2" id="page-header-user-dropdown"
            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <img class="rounded-circle header-profile-user" src="<?php echo $login_user_profile_img; ?>" alt="Header Avatar">
            <span class="d-none d-md-inline-block fw-medium text-dark"><?php echo htmlspecialchars(ucfirst($headerLoginName), ENT_QUOTES, 'UTF-8'); ?></span>
        </button>
        <div class="dropdown-menu dropdown-menu-end">
            <a class="dropdown-item text-center custom_bg">
                <span class="text-white"><?php echo htmlspecialchars(ucfirst($headerLoginName), ENT_QUOTES, 'UTF-8'); ?></span>
            </a>
            <?php
            $totalSetting = 1;
            if (!empty($_SESSION['company_id']) && !empty($_SESSION['role_id'])) {
                $sqlSetting = "SELECT COUNT(*) AS total FROM company_role_permission WHERE main_menu_id = " . MAIN_MENU_SETTINGS . " AND company_id = " . $_SESSION['company_id'] . " AND company_role_id = " . $_SESSION['role_id'] . " AND view_flag = 1";
                $resultSetting = $ai_db->aiGetQueryObj($sqlSetting);
                $totalSetting = $resultSetting[0]->total;
            }
            if ($totalSetting > 0) {
            ?>
                <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_SETTINGS, SYSTEM_USERS_SUB_MENU, 'view_flag')) { ?>
                    <a class="dropdown-item" href="company_role.php"><i class="bx bx-user-circle" data-feather="user"></i>Special Permissions</a>
                <?php } ?>

                <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_SETTINGS, WEB_API_SUB_MENU, 'view_flag')) { ?>
                    <a class="dropdown-item" href="#"><i class="bx bx-globe" data-feather="globe"></i> Web API</a>
                <?php } ?>

                <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_SETTINGS, APPLICATION_DOWNLOAD_SUB_MENU, 'view_flag')) { ?>
                    <a class="dropdown-item" href="applicationversion.php"><i class="bx bx-download"></i> Application Version</a>
                <?php } ?>

                <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_SETTINGS, BLACK_IP_SUB_MENU, 'view_flag')) { ?>
                    <a class=" dropdown-item" href="#"><i class="bx bx-shield-alt-2" data-feather="shield"></i> Black IP</a>
                <?php } ?>

                <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_SETTINGS, REGISTER_COMPANY_SUB_MENU, 'view_flag')) { ?>
                    <a class="dropdown-item" href="register_page.php"><i class="bx bx-building" data-feather="building"></i> Register Company</a>
                <?php } ?>

                <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_SETTINGS, COMPANY_MASTER_SUB_MENU, 'view_flag')) { ?>
                    <a class="dropdown-item" href="company_master.php"><i class="bx bx-briefcase" data-feather="briefcase"></i> Company Master</a>
                <?php } ?>

                <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_SETTINGS, PLAN_MASTER_SUB_MENU, 'view_flag')) { ?>
                    <a class="dropdown-item" href="plan_master_manage.php"><i class="bx bx-spreadsheet" data-feather="file-text"></i> Plan Master</a>
                <?php } ?>

                <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_SETTINGS, SYSTEM_LOG_SUB_MENU, 'view_flag')) { ?>
                    <a class="dropdown-item" href="#"><i class="bx bx-file" data-feather="clipboard"></i> System Log</a>
                <?php } ?>

                <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_SETTINGS, PROFILE_SUB_MENU, 'view_flag')) { ?>
                    <a class="dropdown-item" href="profile.php"><i class="bx bx-user-circle" data-feather="user"> Profile</i>
                    </a>
                <?php } ?>
            <?php } ?>
            <a class="dropdown-item" href="logout.php"><i class="bx bx-power-off"> Log out</i>
            </a>
        </div>
    </div>
</div>