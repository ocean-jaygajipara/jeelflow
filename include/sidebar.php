<div id="scrollbar">
    <div class="container-fluid">
        <div id="two-column-menu">
        </div>
        <ul class="navbar-nav" id="navbar-nav">
            <!-- Dashboard Link -->
            <?php
            $totalDashboard = 1;
            if (!empty($_SESSION['company_id']) && !empty($_SESSION['role_id'])) {
                $sqlDashboard = "SELECT COUNT(*) AS total FROM company_role_permission WHERE main_menu_id = " . MAIN_MENU_DASHBOARD . " AND company_id = " . $_SESSION['company_id'] . " AND company_role_id = " . $_SESSION['role_id'] . " AND view_flag = 1";
                $resultDashboard = $ai_db->aiGetQueryObj($sqlDashboard);
                $totalDashboard = $resultDashboard[0]->total;
            }
            if ($totalDashboard > 0) {
            ?>
                <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#Dashboard" data-bs-toggle="collapse" role="button"
                        aria-expanded="false" aria-controls="Dashboard">
                        <i class="bx bx-slideshow"></i> <span> Dashboard </span>
                    </a>
                    <div class="collapse menu-dropdown" id="Dashboard">
                        <ul class="nav nav-sm flex-column">
                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_DASHBOARD, DASHBOARD_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item">
                                    <a href="dashboard.php" class="nav-link">Dashboard</a>
                                </li>
                            <?php } ?>
                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_DASHBOARD, TRACKING_DASHBOARD_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item">
                                    <a href="tracking_dashboard" class="nav-link">Tracking Dashboard</a>
                                </li>
                            <?php } ?>
                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_DASHBOARD, GENERAL_REPORT_MANAGE_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item">
                                    <a href="general_report_manage" class="nav-link">Reports</a>
                                </li>
                            <?php } ?>
                        </ul>
                    </div>
                </li>
            <?php } ?>

            <!-- Marketing Menu Link -->
            <?php
            $totalMarketing = 1;
            if (!empty($_SESSION['company_id']) && !empty($_SESSION['role_id'])) {
                $sqlMarketing = "SELECT COUNT(*) AS total FROM company_role_permission WHERE main_menu_id = " . MAIN_MENU_MARKETING . " AND company_id = " . $_SESSION['company_id'] . " AND company_role_id = " . $_SESSION['role_id'] . " AND view_flag = 1";
                $resultMarketing = $ai_db->aiGetQueryObj($sqlMarketing);
                $totalMarketing = $resultMarketing[0]->total;
            }
            if ($totalMarketing > 0) {
            ?>
                <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#Marketing" data-bs-toggle="collapse" role="button"
                        aria-expanded="false" aria-controls="Marketing">
                        <i class="bx bx-user-voice"></i> <span> Marketing </span>
                    </a>
                    <div class="collapse menu-dropdown" id="Marketing">
                        <ul class="nav nav-sm flex-column">
                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_MARKETING, INQUIRY_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item">
                                    <a href="inquiry.php?type=Inquiry" class="nav-link">Inquiry</a>
                                </li>
                            <?php } ?>
                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_MARKETING, LEAD_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item">
                                    <a href="inquiry.php?type=Lead" class="nav-link">Lead</a>
                                </li>
                            <?php } ?>
                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_MARKETING, FOLLOW_UP_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item">
                                    <a href="follow_up.php" class="nav-link">Follow up</a>
                                </li>
                            <?php } ?>
                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_MARKETING, SOURCE_OF_INQUIRY_MST_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="source_of_inquiry.php" class="nav-link">Source Of Inquiry MST</a></li>
                            <?php } ?>
                        </ul>
                    </div>
                </li>
            <?php } ?>

            <!-- Customer Menu Links -->
            <?php
            $totalCustomer = 1;
            if (!empty($_SESSION['company_id']) && !empty($_SESSION['role_id'])) {
                $sqlCustomer = "SELECT COUNT(*) AS total FROM company_role_permission WHERE main_menu_id = " . MAIN_MENU_CUSTOMER . " AND company_id = " . $_SESSION['company_id'] . " AND company_role_id = " . $_SESSION['role_id'] . " AND view_flag = 1";
                $resultCustomer = $ai_db->aiGetQueryObj($sqlCustomer);
                $totalCustomer = $resultCustomer[0]->total;
            }
            if ($totalCustomer > 0) {
            ?>
                <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#Customer" data-bs-toggle="collapse" role="button"
                        aria-expanded="false" aria-controls="Customer">
                        <i class="bx bx-male"></i> <span> Customer </span>
                    </a>
                    <div class="collapse menu-dropdown" id="Customer">
                        <ul class="nav nav-sm flex-column">
                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_CUSTOMER, CUSTOMER_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="customer_crud.php?flag=customer" class="nav-link">Customer</a></li>
                            <?php } ?>
                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_CUSTOMER, VISIT_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="customer_visit_crud" class="nav-link">Visit</a></li>
                            <?php } ?>
                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_CUSTOMER, COMPLAIN_CATEGORY_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="complain_category_crud" class="nav-link">Complain Category MST</a></li>
                            <?php } ?>
                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_CUSTOMER, COMPLAIN_SUB_CATEGORY_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="complain_sub_category_crud" class="nav-link">Complain Sub Category MST</a></li>
                            <?php } ?>
                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_CUSTOMER, COMPLAIN_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="complain_crud" class="nav-link">Complain's</a></li>
                            <?php } ?>
                        </ul>
                    </div>
                </li>
            <?php } ?>

            <!-- Purchase Menu Link -->
            <!-- <?php
                    $totalPurchase = 1;
                    if (!empty($_SESSION['company_id']) && !empty($_SESSION['role_id'])) {
                        $sqlPurchase = "SELECT COUNT(*) AS total FROM company_role_permission WHERE main_menu_id = " . MAIN_MENU_PURCHASE . " AND company_id = " . $_SESSION['company_id'] . " AND company_role_id = " . $_SESSION['role_id'] . " AND view_flag = 1";
                        $resultPurchase = $ai_db->aiGetQueryObj($sqlPurchase);
                        $totalPurchase = $resultPurchase[0]->total;
                    }
                    if ($totalPurchase > 0) {
                    ?>
            <li class="nav-item">
                <a class="nav-link menu-link collapsed" href="#Purchase" data-bs-toggle="collapse" role="button"
                    aria-expanded="false" aria-controls="Purchase">
                    <i class="bx bx-user-circle"></i> <span>Purchase</span>
                </a>
                <div class="collapse menu-dropdown" id="Purchase">
                    <ul class="nav nav-sm flex-column">
                        <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_PURCHASE, VENDOR_SUB_MENU, 'view_flag')) { ?>
                        <li class="nav-item"> <a href="customer_crud.php?flag=vendor" class="nav-link">Vendor</a></li>
                        <?php } ?>
                        <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_PURCHASE, PURCHASE_ORDER_SUB_MENU, 'view_flag')) { ?>
                        <li class="nav-item"><a href="sales_management.php?type=Purchase Order" class="nav-link">Purchase Order</a></li>
                        <?php } ?>
                        <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_PURCHASE, INWARD_SUB_MENU, 'view_flag')) { ?>
                        <li class="nav-item"><a href="purchase_order_to_inward" class="nav-link">Inward</a></li>
                        <?php } ?>
                        <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_PURCHASE, VENDOR_OUTSTANDING_SUB_MENU, 'view_flag')) { ?>
                        <li class="nav-item"><a href="expense_sub_category" class="nav-link">Vendor Outstanding</a></li>
                        <?php } ?>
                    </ul>
                </div>
            </li>
            <?php } ?> -->

            <!-- Sales Management Link -->
            <?php
            $totalSales = 1;
            if (!empty($_SESSION['company_id']) && !empty($_SESSION['role_id'])) {
                $sqlSales = "SELECT COUNT(*) AS total FROM company_role_permission WHERE main_menu_id = " . MAIN_MENU_SALES_MANAGEMENT . " AND company_id = " . $_SESSION['company_id'] . " AND company_role_id = " . $_SESSION['role_id'] . " AND view_flag = 1";
                $resultSales = $ai_db->aiGetQueryObj($sqlSales);
                $totalSales = $resultSales[0]->total;
            }
            if ($totalSales > 0) {
            ?>
                <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#Sales" data-bs-toggle="collapse" role="button"
                        aria-expanded="false" aria-controls="Sales">
                        <i class="bx bx-cart"></i> <span>Sales Management </span>
                    </a>
                    <div class="collapse menu-dropdown" id="Sales">
                        <ul class="nav nav-sm flex-column">
                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_SALES_MANAGEMENT, QUOTATIONS_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="sales_management.php?type=Quotation" class="nav-link">Quotations</a></li>
                            <?php } ?>
                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_SALES_MANAGEMENT, ORDERS_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="sales_management.php?type=Order" class="nav-link">Orders</a></li>
                            <?php } ?>
                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_SALES_MANAGEMENT, DISPATCH_ORDERS_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="dispatch_order.php" class="nav-link">Dispatch Orders</a></li>
                            <?php } ?>
                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_SALES_MANAGEMENT, PRICE_LIST_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="price_list_crud" class="nav-link">Price List</a></li>
                            <?php } ?>
                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_SALES_MANAGEMENT, TERM_AND_CONDITION_MST_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="terms_condition_mst" class="nav-link">Term and Condition MST</a></li>
                            <?php } ?>
                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_SALES_MANAGEMENT, DISPATCH_ORDER_STATUS_MST_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="dispatch_order_status_mst" class="nav-link">Dispatch Order Status MST</a></li>
                            <?php } ?>
                        </ul>
                    </div>
                </li>
            <?php } ?>

            <!-- Inventory Menu Link -->
            <?php
            $totalInventory = 1;
            if (!empty($_SESSION['company_id']) && !empty($_SESSION['role_id'])) {
                $sqlInventory = "SELECT COUNT(*) AS total FROM company_role_permission WHERE main_menu_id = " . MAIN_MENU_INVENTORY . " AND company_id = " . $_SESSION['company_id'] . " AND company_role_id = " . $_SESSION['role_id'] . " AND view_flag = 1";
                $resultInventory = $ai_db->aiGetQueryObj($sqlInventory);
                $totalInventory = $resultInventory[0]->total;
            }
            if ($totalInventory > 0) {
            ?>
                <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#Inventory" data-bs-toggle="collapse" role="button"
                        aria-expanded="false" aria-controls="Inventory">
                        <i class="bx bx-cube"></i> <span>Inventory </span>
                    </a>
                    <div class="collapse menu-dropdown" id="Inventory">
                        <ul class="nav nav-sm flex-column">
                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_INVENTORY, VIEW_PRODUCT_STOCK_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="view_product_stock" class="nav-link">View Product Stock</a></li>
                            <?php } ?>
                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_INVENTORY, ADD_PRODUCT_STOCK_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="add_product_stock" class="nav-link">Add Product Stock</a></li>
                            <?php } ?>
                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_INVENTORY, IMPORT_PRODUCT_STOCK_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="import_stock_crud.php" class="nav-link">Import Product Stock</a></li>
                            <?php } ?>
                        </ul>
                    </div>
                </li>
            <?php } ?>

            <!-- Account Menu Link -->
            <?php
            $totalAccount = 1;
            if (!empty($_SESSION['company_id']) && !empty($_SESSION['role_id'])) {
                $sqlAccount = "SELECT COUNT(*) AS total FROM company_role_permission WHERE main_menu_id = " . MAIN_MENU_ACCOUNT . " AND company_id = " . $_SESSION['company_id'] . " AND company_role_id = " . $_SESSION['role_id'] . " AND view_flag = 1";
                $resultAccount = $ai_db->aiGetQueryObj($sqlAccount);
                $totalAccount = $resultAccount[0]->total;
            }
            if ($totalAccount > 0) {
            ?>
                <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#Account" data-bs-toggle="collapse" role="button"
                        aria-expanded="false" aria-controls="Account">
                        <i class="bx bxs-file"></i> <span>Account </span>
                    </a>
                    <div class="collapse menu-dropdown" id="Account">
                        <ul class="nav nav-sm flex-column">
                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_ACCOUNT, INVOICES_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="sales_management.php?type=Invoice" class="nav-link">Invoices</a></li>
                            <?php } ?>
                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_ACCOUNT, ACCOUNT_LEDGER_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="account_ledger_manage" class="nav-link">Account Ledger</a></li>
                            <?php } ?>
                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_ACCOUNT, PAYMENT_RECEIPT_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="account_receipt_crud" class="nav-link">Payment Receipt</a></li>
                            <?php } ?>
                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_ACCOUNT, OUTSTANDING_REPORT_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="outstanding_report" class="nav-link">Outstanding Report</a></li>
                            <?php } ?>
                        </ul>
                    </div>
                </li>
            <?php } ?>

            <!-- HR / Team Menu Link -->
            <?php
            $totalTeamMaster = 1;
            if (!empty($_SESSION['company_id']) && !empty($_SESSION['role_id'])) {
                $sqlTeamMaster = "SELECT COUNT(*) AS total FROM company_role_permission WHERE main_menu_id = " . MAIN_MENU_HR_TEAM . " AND company_id = " . $_SESSION['company_id'] . " AND company_role_id = " . $_SESSION['role_id'] . " AND view_flag = 1";
                $resultTeamMaster = $ai_db->aiGetQueryObj($sqlTeamMaster);
                $totalTeamMaster = $resultTeamMaster[0]->total;
            }
            if ($totalTeamMaster > 0) {
            ?>
                <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#HRTeam" data-bs-toggle="collapse" role="button"
                        aria-expanded="false" aria-controls="HRTeam">
                        <i class="bx bx-user-circle"></i> <span>HR / Team</span>
                    </a>
                    <div class="collapse menu-dropdown" id="HRTeam">
                        <ul class="nav nav-sm flex-column">
                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_HR_TEAM, TEAM_PERSON_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="team_person" class="nav-link">Team Person</a></li>
                            <?php } ?>

                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_HR_TEAM, TEAM_ATTENDANCE_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="team_attedance" class="nav-link">Team Attedance</a></li>
                            <?php } ?>

                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_HR_TEAM, EXPENSE_CATEGORY_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="expence_category" class="nav-link">Expence Category</a></li>
                            <?php } ?>

                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_HR_TEAM, EXPENSE_SUB_CATEGORY_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="expense_sub_category" class="nav-link">Expence Sub Category</a></li>
                            <?php } ?>

                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_HR_TEAM, TEAM_EXPENSE_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="team_expense" class="nav-link">Team Expence</a></li>
                            <?php } ?>

                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_HR_TEAM, LEAVE_TYPE_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="leave_type" class="nav-link">Leave Type</a></li>
                            <?php } ?>

                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_HR_TEAM, LEAVE_REQUEST_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="leave_request" class="nav-link">Leave Application</a></li>
                            <?php } ?>
                        </ul>
                    </div>
                </li>
            <?php } ?>

            <!-- Product Master Link -->
            <?php
            $totalProductMaster = 1;
            if (!empty($_SESSION['company_id']) && !empty($_SESSION['role_id'])) {
                $sqlProductMaster = "SELECT COUNT(*) AS total FROM company_role_permission WHERE main_menu_id = " . MAIN_MENU_PRODUCT_MASTER . " AND company_id = " . $_SESSION['company_id'] . " AND company_role_id = " . $_SESSION['role_id'] . " AND view_flag = 1";
                $resultProductMaster = $ai_db->aiGetQueryObj($sqlProductMaster);
                $totalProductMaster = $resultProductMaster[0]->total;
            }
            if ($totalProductMaster > 0) {
            ?>
                <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#ProductMaster" data-bs-toggle="collapse" role="button"
                        aria-expanded="false" aria-controls="ProductMaster">
                        <i class="bx bxl-product-hunt"></i> <span>Product Master</span>
                    </a>
                    <div class="collapse menu-dropdown" id="ProductMaster">
                        <ul class="nav nav-sm flex-column">
                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_PRODUCT_MASTER, PRODUCT_CATEGORY_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="product_category_crud.php" class="nav-link">Product Category</a></li>
                            <?php } ?>

                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_PRODUCT_MASTER, PRODUCT_SUB_CATEGORY_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="product_subcategory_crud.php" class="nav-link">Product Sub Category</a></li>
                            <?php } ?>

                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_PRODUCT_MASTER, PRODUCT_VARIANT_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="product_variant_crud.php" class="nav-link">Product Variant</a></li>
                            <?php } ?>

                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_PRODUCT_MASTER, PRODUCT_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="product_crud.php" class="nav-link">Product</a></li>
                            <?php } ?>

                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_PRODUCT_MASTER, TAX_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="tax_crud.php" class="nav-link">Tax</a></li>
                            <?php } ?>

                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_PRODUCT_MASTER, IMPORT_PRODUCT_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="import_product.php" class="nav-link">Import Product</a></li>
                            <?php } ?>
                        </ul>
                    </div>
                </li>
            <?php } ?>

            <!-- Masters Menu Links -->
            <?php
            $totalMaster = 1;
            if (!empty($_SESSION['company_id']) && !empty($_SESSION['role_id'])) {
                $sqlMaster = "SELECT COUNT(*) AS total FROM company_role_permission WHERE main_menu_id = " . MAIN_MENU_MASTERS . " AND company_id = " . $_SESSION['company_id'] . " AND company_role_id = " . $_SESSION['role_id'] . " AND view_flag = 1";
                $resultMaster = $ai_db->aiGetQueryObj($sqlMaster);
                $totalMaster = $resultMaster[0]->total;
            }
            if ($totalMaster > 0) {
            ?>
                <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#MST" data-bs-toggle="collapse" role="button"
                        aria-expanded="false" aria-controls="MST">
                        <i class="bx bx-collection"></i> <span>Masters</span>
                    </a>
                    <div class="collapse menu-dropdown" id="MST">
                        <ul class="nav nav-sm flex-column">
                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_MASTERS, COMPANY_MST_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="company.php" class="nav-link">Company MST</a></li>
                            <?php } ?>

                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_MASTERS, COMPANY_TYPE_MST_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="company_type_crud.php" class="nav-link">Company Type MST</a></li>
                            <?php } ?>

                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_MASTERS, DEPARTMENT_MST_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="department.php" class="nav-link">Department MST</a></li>
                            <?php } ?>

                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_MASTERS, DESIGNATION_MST_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="designation.php" class="nav-link">Designation MST</a></li>
                            <?php } ?>

                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_MASTERS, VISIT_PURPOSE_MST_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="visit_purpose_crud.php" class="nav-link">Visit Purpose MST</a></li>
                            <?php } ?>

                            <!-- <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_MASTERS, NEWS_MST_SUB_MENU, 'view_flag')) { ?>
                                    <li class="nav-item"><a href="news_crud.php" class="nav-link">News MST</a></li>
                                <?php } ?>

                                <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_MASTERS, BANNER_MST_SUB_MENU, 'view_flag')) { ?>
                                    <li class="nav-item"><a href="banner_crud.php" class="nav-link">Banner MST</a></li>
                                <?php } ?> -->

                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_MASTERS, DOCUMENT_TYPE_MST_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="document_type_crud.php" class="nav-link">Document Type MST</a></li>
                            <?php } ?>

                            <!-- <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_MASTERS, DOCUMENT_LIST_MST_SUB_MENU, 'view_flag')) { ?>
                                    <li class="nav-item"><a href="document_list_crud.php" class="nav-link">Document list MST</a></li>
                                <?php } ?> -->

                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_MASTERS, INDUSTRY_MST_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="industry_type_crud.php" class="nav-link">Industry Type MST</a></li>
                            <?php } ?>

                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_MASTERS, WAREHOUSE_MST_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item"><a href="warehouse_crud.php" class="nav-link">Warehouse MST</a></li>
                            <?php } ?>
                        </ul>
                    </div>
                </li>
            <?php } ?>

            <!-- Sub Master Links -->
            <?php
            $totalSubMaster = 1;
            if (!empty($_SESSION['company_id']) && !empty($_SESSION['role_id'])) {
                $sqlSubMaster = "SELECT COUNT(*) AS total FROM company_role_permission WHERE main_menu_id = " . MAIN_MENU_SUB_MASTER . " AND company_id = " . $_SESSION['company_id'] . " AND company_role_id = " . $_SESSION['role_id'] . " AND view_flag = 1";
                $resultSubMaster = $ai_db->aiGetQueryObj($sqlSubMaster);
                $totalSubMaster = $resultSubMaster[0]->total;
            }
            if ($totalSubMaster > 0) {
            ?>
                <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#sidebarsubmst" data-bs-toggle="collapse" role="button"
                        aria-expanded="false" aria-controls="sidebarsubmst">
                        <i class=" bx bx-dock-top"></i> <span>Sub Masters</span>
                    </a>
                    <div class="collapse menu-dropdown" id="sidebarsubmst">
                        <ul class="nav nav-sm flex-column">
                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_SUB_MASTER, COUNTRY_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item">
                                    <a href="country_crud.php" class="nav-link">Country</a>
                                </li>
                            <?php } ?>

                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_SUB_MASTER, STATE_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item">
                                    <a href="state_crud.php" class="nav-link">State</a>
                                </li>
                            <?php } ?>

                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_SUB_MASTER, CITY_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item">
                                    <a href="city_crud.php" class="nav-link">City</a>
                                </li>
                            <?php } ?>

                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_SUB_MASTER, ROUTE_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item">
                                    <a href="route_crud.php" class="nav-link">Route</a>
                                </li>
                            <?php } ?>

                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_SUB_MASTER, ZONE_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item">
                                    <a href="zone_crud.php" class="nav-link">Zone</a>
                                </li>
                            <?php } ?>

                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_SUB_MASTER, TRANSPORT_BY_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item">
                                    <a href="transport_by_crud.php" class="nav-link">Transport By</a>
                                </li>
                            <?php } ?>

                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_SUB_MASTER, TRANSPORTER_DETAIL_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item">
                                    <a href="transporter_crud.php" class="nav-link">Transporter Detail</a>
                                </li>
                            <?php } ?>

                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_SUB_MASTER, TEAM_PERSON_TYPE_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item">
                                    <a href="team_person_type_crud.php" class="nav-link">Team Person Type</a>
                                </li>
                            <?php } ?>

                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_SUB_MASTER, CUSTOMER_TYPE_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item">
                                    <a href="customer_type_crud.php" class="nav-link">Customer Type</a>
                                </li>
                            <?php } ?>

                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_SUB_MASTER, FOLLOW_UP_STATUS_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item">
                                    <a href="followup_status_crud.php" class="nav-link">Follow Up Status</a>
                                </li>
                            <?php } ?>

                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_SUB_MASTER, SALES_STATUS_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item">
                                    <a href="sales_order_status_crud.php" class="nav-link">Sales Status</a>
                                </li>
                            <?php } ?>

                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_SUB_MASTER, UNIT_SUB_MENU, 'view_flag')) { ?>
                                <li class="nav-item">
                                    <a href="unit_crud.php" class="nav-link">Unit</a>
                                </li>
                            <?php } ?>
                        </ul>
                    </div>
                </li>
            <?php } ?>


            <?php
            $totalSubGiftModule = 1;
            if (!empty($_SESSION['company_id']) && !empty($_SESSION['role_id'])) {
                $sqlSubMaster = "SELECT COUNT(*) AS total FROM company_role_permission WHERE main_menu_id = " . MAIN_MENU_JEEL_LOYALITY . " AND company_id = " . $_SESSION['company_id'] . " AND company_role_id = " . $_SESSION['role_id'] . " AND view_flag = 1";
                $resultSubMaster = $ai_db->aiGetQueryObj($sqlSubMaster);
                $totalSubGiftModule = $resultSubMaster[0]->total;
            }
            // Role Wise Pending 
            if ($totalSubGiftModule > 0 || (isset($_SESSION['login_type']) && $_SESSION['login_type'] == 'ADMIN')) {
            ?>
                <li class="nav-item">
                    <a class="nav-link menu-link collapsed" href="#jeelflow_partner" data-bs-toggle="collapse" role="button"
                        aria-expanded="false" aria-controls="jeelflow_partner">
                        <i class=" bx bx-dock-top"></i> <span>JeelFlow Partner</span>
                    </a>
                    <div class="collapse menu-dropdown" id="jeelflow_partner">
                        <ul class="nav nav-sm flex-column">
                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_JEEL_LOYALITY, SUB_MENU_REDEEM_APP_BANNER, 'view_flag')) { ?>
                                <li class="nav-item">
                                    <a href="redeem_app_banner" class="nav-link">Banner</a>
                                </li>
                            <?php } ?>
                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_JEEL_LOYALITY, SUB_MENU_REDEEM_GIFT_PRODUCT_MASTER, 'view_flag')) { ?>
                                <li class="nav-item">
                                    <a href="redeem_gift_product_master" class="nav-link">Product Master</a>
                                </li>
                            <?php } ?>

                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_JEEL_LOYALITY, SUB_MENU_REDEEM_APP_USER, 'view_flag')) { ?>
                                <li class="nav-item">
                                    <a href="redeem_app_user" class="nav-link">Users</a>
                                </li>
                            <?php } ?>

                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_JEEL_LOYALITY, SUB_MENU_REDEEM_REQUEST_FOR_GIFT, 'view_flag')) { ?>
                                <li class="nav-item">
                                    <a href="redeem_request_for_gift" class="nav-link">Request For Gift</a>
                                </li>
                            <?php } ?>
                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_JEEL_LOYALITY, SUB_MENU_REDEEM_SHARE_POINT, 'view_flag')) { ?>
                                <li class="nav-item">
                                    <a href="redeem_share_points" class="nav-link">Share Points</a>
                                </li>
                            <?php } ?>
                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_JEEL_LOYALITY, SUB_MENU_REDEEM_TRANSFER_POINTS_REPORT, 'view_flag')) { ?>
                                <li class="nav-item">
                                    <a href="redeem_transfer_points_report" class="nav-link">Transfer Points Report</a>
                                </li>
                            <?php } ?>
                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_JEEL_LOYALITY, SUB_MENU_REDEEM_FEEDBACK_REVIEW, 'view_flag')) { ?>
                                <li class="nav-item">
                                    <a href="redeem_feedback_review" class="nav-link">Feedback Review</a>
                                </li>
                            <?php } ?>
                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_JEEL_LOYALITY, SUB_MENU_REDEEM_ROLE, 'view_flag')) { ?>
                                <li class="nav-item">
                                    <a href="redeem_roles" class="nav-link">Redeem Roles</a>
                                </li>
                            <?php } ?>
                            <?php if ($ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], MAIN_MENU_JEEL_LOYALITY, SUB_MENU_REDEEM_SETTINGS, 'view_flag')) { ?>
                                <li class="nav-item">
                                    <a href="redeem_setting-form" class="nav-link">Settings</a>
                                </li>
                            <?php } ?>
                            <!-- <li class="nav-item">
                                <a href="jeelflow_partner.php" class="nav-link">Gift Master</a>
                            </li>
                            <li class="nav-item">
                                <a href="point_wise_gift_set_master.php " class="nav-link">Point Wise Gift Set Master </a>
                            </li> -->
                        </ul>
                    </div>
                </li>
            <?php
            }
            ?>
            
            <?php if (isset($_SESSION['login_type']) && $_SESSION['login_type'] == 'ADMIN') { ?>
                <li class="nav-item">
                    <a href="redeem_fcm_demo" class="nav-link">FCM Test (Mobile)</a>
                </li>
            <?php } ?>
        </ul>
    </div>
</div>