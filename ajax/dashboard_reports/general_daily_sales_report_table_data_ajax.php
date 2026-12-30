<?php

require_once("../../root/config.php");

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $company_id = $_POST['company_id'];
    $team_person = $_POST['team_person'];
    $report_type = $_POST['report_type'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    $get_team_person_qry = "SELECT * FROM team_person WHERE id = '" . $team_person . "' AND status = '" . STATUS_ACTIVE . "' AND is_deleted = '" . IS_DELETED_NO . "'";
    $team_person_result = $ai_db->aiGetQueryObj($get_team_person_qry);

    // Get Attendance start
    $attendance_qry = "SELECT * FROM attendance WHERE date >= '" . $start_date . "' and date <= '" . $end_date . "' and team_id = '" . $team_person . "' and is_deleted = '" . IS_DELETED_NO . "'";

    $attendance_result = $ai_db->aiGetQueryObj($attendance_qry);

    $get_first_in_qry = "SELECT * FROM attendance WHERE inout_status = 'In' and date = '" . $start_date . "' and team_id = '" . $team_person . "' and is_deleted = '" . IS_DELETED_NO . "'";
    $first_in_result = $ai_db->aiGetQueryObj($get_first_in_qry);
    $first_in = $first_in_result[0]->time;
    $formattedFirstIn = "-";
    if (!empty($first_in)) {
        $formattedFirstIn = date("h:i:s A", strtotime($first_in));
    }

    $get_last_out_qry = "SELECT * FROM attendance WHERE inout_status = 'Out' and date = '" . $start_date . "' and team_id = '" . $team_person . "' and is_deleted = '" . IS_DELETED_NO . "'";
    $last_out_result = $ai_db->aiGetQueryObj($get_last_out_qry);
    $last_out = $last_out_result[0]->time;
    $formattedLastOut = "-";
    if (!empty($last_out)) {
        $formattedLastOut = date("h:i:s A", strtotime($last_out));
    }

    $get_total_in_out_qry = "
        SELECT 
            inout_status, 
            COUNT(*) AS total 
        FROM 
            attendance 
        WHERE 
        date >= '" . $start_date . "' 
        AND date <= '" . $end_date . "' 
        AND team_id = '" . $team_person . "' 
        AND is_deleted = '" . IS_DELETED_NO . "' 
    GROUP BY 
        inout_status";

    $total_in_out_result = $ai_db->aiGetQueryObj($get_total_in_out_qry);
    $total_in = $total_in_out_result[0]->total ? $total_in_out_result[0]->total : 0;
    $total_out = $total_in_out_result[1]->total ? $total_in_out_result[1]->total : 0;

    $total_working_time_query = "
    SELECT 
       TIME_FORMAT(SEC_TO_TIME(GREATEST(SUM(TIME_TO_SEC(working_time)), 0)), '%H:%i:%s') AS total_working_time
    FROM  
        attendance
    WHERE 
        working_time IS NOT NULL
        AND date >= '" . $start_date . "'
        AND date <= '" . $end_date . "'
        AND team_id = '" . $team_person . "'
        AND is_deleted = '" . IS_DELETED_NO . "'";
    $total_working_time_result = $ai_db->aiGetQueryObj($total_working_time_query);
    $total_working_time = $total_working_time_result[0]->total_working_time ? $total_working_time_result[0]->total_working_time : "00:00:00";

    //    echo $total_working_time_query; exit;
    // Get Attendance End

    // Inquiry start
    $inquiry_qry = "
    SELECT 
        inquiry.*, 
        country.country_name as country_name, 
        state.state_name as state_name, 
        city.city_name as city_name, 
        followup_status.followup_status_name as followup_status_name
    FROM 
        inquiry
    LEFT JOIN country ON country.id = inquiry.country_id
    LEFT JOIN state ON state.id = inquiry.state_id
    LEFT JOIN city ON city.id = inquiry.city_id
    LEFT JOIN followup_status ON followup_status.id = inquiry.first_followup_status_id
    WHERE 
        DATE(inquiry.created_at) >= '" . $start_date . "' 
        AND DATE(inquiry.created_at) <= '" . $end_date . "'
        AND inquiry.created_by_id = '" . $team_person . "'
        AND inquiry.is_deleted = '" . IS_DELETED_NO . "'
        AND inquiry.type = 'Inquiry'
    ORDER BY 
        inquiry.created_at DESC";

    $inquiry_result = $ai_db->aiGetQueryObj($inquiry_qry);

    // Inquiry end

    // Leads start
    $lead_qry = "
    SELECT 
        inquiry.*, 
        country.country_name as country_name, 
        state.state_name as state_name, 
        city.city_name as city_name, 
        followup_status.followup_status_name as followup_status_name
    FROM 
        inquiry
    LEFT JOIN country ON country.id = inquiry.country_id
    LEFT JOIN state ON state.id = inquiry.state_id
    LEFT JOIN city ON city.id = inquiry.city_id
    LEFT JOIN followup_status ON followup_status.id = inquiry.first_followup_status_id
    WHERE 
        DATE(inquiry.created_at) >= '" . $start_date . "' 
        AND DATE(inquiry.created_at) <= '" . $end_date . "'
        AND inquiry.created_by_id = '" . $team_person . "'
        AND inquiry.is_deleted = '" . IS_DELETED_NO . "'
        AND inquiry.type = 'Lead'
    ORDER BY 
        inquiry.created_at DESC";

    $lead_result = $ai_db->aiGetQueryObj($lead_qry);

    // Leads end

    // Followup start
    $follow_up_qry = "
    SELECT 
        followup.*, 
        inquiry.customer_name as customer_name, 
        inquiry.person_name as `person_name`,
        inquiry.mobile as customer_mobile,
        team_person.team_person_type_name as team_person_name,
        followup_status.followup_status_name as status_name
    FROM 
        followup 
    LEFT JOIN inquiry ON inquiry.id = followup.inquiry_id
    LEFT JOIN team_person ON team_person.id = followup.created_by_id
    LEFT JOIN followup_status ON followup_status.id = followup.status
    WHERE 
        followup.created_by_id = '" . $team_person . "' 
        and DATE(followup.created_at) >= '" . $start_date . "' 
        and DATE(followup.created_at) <= '" . $end_date . "' 
        and followup.is_deleted = '" . IS_DELETED_NO . "'";

    // echo $follow_up_qry; exit;   
    $follow_up_result = $ai_db->aiGetQueryObj($follow_up_qry);

    // Followup end

    // Order start
    $order_qry = "
    SELECT 
        sales_management.*, 
        company.company_name as company_name,
        team_person.team_person_type_name as team_person_name,
        status_master.status_name as status_name
    FROM 
        sales_management 
    LEFT JOIN company ON company.id = sales_management.company_id
    LEFT JOIN team_person ON team_person.id = sales_management.created_by_id
    LEFT JOIN status_master ON status_master.id = sales_management.status
    WHERE 
        sales_management.created_by_id = '" . $team_person . "' 
        and DATE(sales_management.sales_management_date) >= '" . $start_date . "' 
        and DATE(sales_management.sales_management_date) <= '" . $end_date . "' 
        and sales_management.is_deleted = '" . IS_DELETED_NO . "'
        and sales_management_type = 'Order'
    ";

    //echo $order_qry; exit;
    //echo $order_qry; exit;   
    $order_result = $ai_db->aiGetQueryObj($order_qry);

    $total_order_amount_query = "SELECT SUM(grand_total) as total_amount FROM sales_management WHERE created_by_id = '" . $team_person . "' and DATE(sales_management_date) >= '" . $start_date . "' and DATE(sales_management_date) <= '" . $end_date . "' and sales_management_type = 'Order' and is_deleted = '" . IS_DELETED_NO . "'";
    $total_order_amount_result = $ai_db->aiGetQueryObj($total_order_amount_query);

    $total_order_amount = "0.00";
    if (!empty($total_order_amount_result)) {
        $total_order_amount = $total_order_amount_result[0]->total_amount;
    }

    // Order end

    // Quotation start

    $quotation_qry = "
    SELECT 
        sales_management.*, 
        company.company_name as company_name,
        team_person.team_person_type_name as team_person_name,
        status_master.status_name as status_name
    FROM 
        sales_management 
    LEFT JOIN company ON company.id = sales_management.company_id
    LEFT JOIN team_person ON team_person.id = sales_management.created_by_id
    LEFT JOIN status_master ON status_master.id = sales_management.status
    WHERE 
        sales_management.created_by_id = '" . $team_person . "' 
        and DATE(sales_management.sales_management_date) >= '" . $start_date . "' 
        and DATE(sales_management.sales_management_date) <= '" . $end_date . "' 
        and sales_management.is_deleted = '" . IS_DELETED_NO . "'
        and sales_management_type = 'Quotation'
    ";

    //echo $quotation_qry; exit;

    //echo $quotation_qry; exit;
    $quotation_result = $ai_db->aiGetQueryObj($quotation_qry);

    $total_quotation_amount_query = "SELECT SUM(grand_total) as total_amount FROM sales_management WHERE created_by_id = '" . $team_person . "' and DATE(sales_management_date) >= '" . $start_date . "' and DATE(sales_management_date) <= '" . $end_date . "' and sales_management_type = 'Quotation' and is_deleted = '" . IS_DELETED_NO . "'";
    $total_quotation_amount_result = $ai_db->aiGetQueryObj($total_quotation_amount_query);

    $total_quotation_amount = "0.00";
    if (!empty($total_quotation_amount_result)) {
        $total_quotation_amount = $total_quotation_amount_result[0]->total_amount;
    }

    // Quotation end

    // Invoices start

    $invoice_qry = "
    SELECT 
        sales_management.*, 
        company.company_name as company_name,
        team_person.team_person_type_name as team_person_name,
        status_master.status_name as status_name
    FROM 
        sales_management 
    LEFT JOIN company ON company.id = sales_management.company_id
    LEFT JOIN team_person ON team_person.id = sales_management.created_by_id
    LEFT JOIN status_master ON status_master.id = sales_management.status
    WHERE 
        sales_management.created_by_id = '" . $team_person . "' 
        and DATE(sales_management.sales_management_date) >= '" . $start_date . "' 
        and DATE(sales_management.sales_management_date) <= '" . $end_date . "' 
        and sales_management.is_deleted = '" . IS_DELETED_NO . "'
        and sales_management_type = 'Invoice'
    ";

    //echo $invoice_qry; exit;
    $invoice_result = $ai_db->aiGetQueryObj($invoice_qry);

    $total_invoice_amount_query = "SELECT SUM(grand_total) as total_amount FROM sales_management WHERE created_by_id = '" . $team_person . "' and DATE(sales_management_date) >= '" . $start_date . "' and DATE(sales_management_date) <= '" . $end_date . "' and sales_management_type = 'Invoice' and is_deleted = '" . IS_DELETED_NO . "'";
    $total_invoice_amount_result = $ai_db->aiGetQueryObj($total_invoice_amount_query);

    $total_invoice_amount = "0.00";
    if (!empty($total_invoice_amount_result)) {
        $total_invoice_amount = $total_invoice_amount_result[0]->total_amount;

        if ($total_invoice_amount == null) {
            $total_invoice_amount = "0.00";
        }
    }

    // Invoices end

    // Visit start
    $visit_qry = "
        SELECT 
            customer_visit.*, 
            company.company_name as company_name,
            team_person.team_person_type_name as team_person_name
        FROM 
            customer_visit
        LEFT JOIN company ON company.id = customer_visit.company_id
        LEFT JOIN team_person ON team_person.id = customer_visit.team_id
        WHERE 
            DATE(customer_visit.created_at) >= '" . $start_date . "' 
            and DATE(customer_visit.created_at) <= '" . $end_date . "' 
            and customer_visit.team_id = '" . $team_person . "'";
    $visit_result = $ai_db->aiGetQueryObj($visit_qry);

    $total_visit = count($visit_result);
    // Visit end


    // Expenses start

    $expenses_qry = "
    SELECT 
        team_expense.*, 
        team_person.team_person_type_name as team_person_name,
        expence_category.expense_category_name as exp_category_name,
        expense_sub_category.expense_sub_category_name as exp_sub_category_name
    FROM team_expense 
    LEFT JOIN team_person ON team_person.id = team_expense.sales_person
    LEFT JOIN expence_category ON expence_category.id = team_expense.exp_category
    LEFT JOIN expense_sub_category ON expense_sub_category.id = team_expense.exp_sub_category
    WHERE 
        team_expense.status = 'Active' AND sales_person = '" . $team_person . "' 
        and DATE(team_expense.exp_date) >= '" . $start_date . "' 
        and DATE(team_expense.exp_date) <= '" . $end_date . "'";
    $expenses_result = $ai_db->aiGetQueryObj($expenses_qry);

    $total_expense = count($expenses_result);

    // Expenses end

    // New customer 
    $new_customer_qry = "
    SELECT 
        customer.*, 
        team_person.team_person_type_name as team_person_name,
        state.state_name as state_name,
        city.city_name as city_name,
        customer_type.customer_type as customer_type_name
    FROM 
        customer
    LEFT JOIN team_person ON team_person.id = customer.created_by
    LEFT JOIN state ON state.id = customer.state_id
    LEFT JOIN city ON city.id = customer.city_id
    LEFT JOIN customer_type ON customer_type.id = customer.customer_type
    WHERE 
        DATE(customer.created_at) >= '" . $start_date . "' 
        and DATE(customer.created_at) <= '" . $end_date . "' 
        and customer.created_by = '" . $team_person . "'
        and customer.created_by_type = 'TEAM'
        and customer.is_deleted = '" . IS_DELETED_NO . "'
    ORDER BY customer.id DESC
    ";
    $new_customer_result = $ai_db->aiGetQueryObj($new_customer_qry);

    $total_new_customer = count($new_customer_result);
    // New customer end

}

?>


<!-- Report Section -->
<div class="card mt-3">
    <div class="card-body">
        <h5 class="text-center mb-3">Daily Report</h5>
        <div class="row text-center">
            <div class="col-md-6">
                <table class="table table-bordered">
                    <tr>
                        <th>Team Person Name</th>
                        <td><?php echo $team_person_result[0]->team_person_type_name; ?> </td>
                    </tr>
                    <tr>
                        <th>Mobile No.</th>
                        <td><?php echo $team_person_result[0]->mobile_no; ?></td>
                    </tr>
                    <tr>
                        <th>Total Visit</th>
                        <td><?php echo $total_visit; ?></td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-bordered">
                    <tr>
                        <th>First In</th>
                        <td><?php echo $formattedFirstIn ?? '-'; ?></td>
                    </tr>
                    <tr>
                        <th>Last Out</th>
                        <td><?php echo $formattedLastOut ?? '-'; ?></td>
                    </tr>
                    <tr>
                        <th>Total In & Out</th>
                        <td><?php echo $total_in . ' : ' . $total_out; ?></td>
                    </tr>
                    <tr>
                        <th>Total Working Time</th>
                        <td><?php echo $total_working_time; ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
<!-- Report Section End -->

<!-- Attendance Section -->
<div class="card mt-3">
    <div class="card-header">
        <h5 class="text-center mb-3">Attendance</h5>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>In/Out</th>
                    <th>Date and Time</th>
                    <th>Address</th>
                    <th>Image</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($attendance_result)) {
                    foreach ($attendance_result as $index => $attendance) {
                        $attendance_fullDateTime = $attendance->date . " " . $attendance->time;
                        $attendance_date = new DateTime($attendance_fullDateTime);

                ?>
                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td><?php echo $attendance->inout_status; ?></td>
                            <td><?php echo $attendance_date->format('d M Y h:i:s A'); ?></td>
                            <td><?php echo $attendance->address; ?></td>
                            <td>
                                <?php if (!empty($attendance->image_path)) { ?>
                                    <img src="<?php echo SITE_URL . '/uploads/attendance/' . $attendance->image_path; ?>" alt="Image" width="100" height="100" onerror="this.onerror=null; this.src='assets/images/users/user-dummy-img.jpg';">
                                <?php } else { ?>
                                    -
                                <?php } ?>
                            </td>
                        </tr>
                    <?php }
                } else { ?>
                    <tr>
                        <td colspan="5" class="text-center">No Attendance Found</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<!-- Attendance Section End -->

<!-- Inquiry Section -->
<div class="card mt-3">
    <div class="card-header">
        <h5 class="text-center mb-3">Inquiry (<?php echo count($inquiry_result); ?>) </h5>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Inquiry No.</th>
                    <th>Customer Name</th>
                    <th>Person Name</th>
                    <th>Phone</th>
                    <th>Country</th>
                    <th>State</th>
                    <th>City</th>
                    <th>Inquiry Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($inquiry_result)) {
                    foreach ($inquiry_result as $index => $inquiry) {

                ?>
                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td><?php echo $inquiry->inquiry_number; ?></td>
                            <td><?php echo $inquiry->customer_name; ?></td>
                            <td><?php echo $inquiry->person_name; ?></td>
                            <td><?php echo $inquiry->mobile; ?></td>
                            <td><?php echo $inquiry->country_name; ?></td>
                            <td><?php echo $inquiry->state_name; ?></td>
                            <td><?php echo $inquiry->city_name; ?></td>
                            <td><?php echo date('d-m-Y', strtotime($inquiry->created_at)); ?></td>
                            <td><?php echo $inquiry->followup_status_name; ?></td>
                        </tr>
                    <?php }
                } else { ?>
                    <tr>
                        <td colspan="10" class="text-center">No Inquiry Found</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<!-- Inquiry Section End -->


<!-- Leads  Section -->
<div class="card mt-3">
    <div class="card-header">
        <h5 class="text-center mb-3">Leads (<?php echo count($lead_result); ?>) </h5>
    </div>

    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Inquiry No.</th>
                    <th>Customer Name</th>
                    <th>Person Name</th>
                    <th>Phone</th>
                    <th>Country</th>
                    <th>State</th>
                    <th>City</th>
                    <th>Inquiry Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($lead_result)) {
                    foreach ($lead_result as $index => $lead) {

                ?>
                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td><?php echo $lead->inquiry_number; ?></td>
                            <td><?php echo $lead->customer_name; ?></td>
                            <td><?php echo $lead->person_name; ?></td>
                            <td><?php echo $lead->mobile; ?></td>
                            <td><?php echo $lead->country_name; ?></td>
                            <td><?php echo $lead->state_name; ?></td>
                            <td><?php echo $lead->city_name; ?></td>
                            <td><?php echo date('d-m-Y', strtotime($lead->created_at)); ?></td>
                            <td><?php echo $lead->followup_status_name; ?></td>
                        </tr>
                    <?php }
                } else { ?>
                    <tr>
                        <td colspan="10" class="text-center">No Leads Found</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<!-- Leads Section End -->


<!-- Follow Up  Section -->
<div class="card mt-3">
    <div class="card-header">
        <h5 class="text-center mb-3">Followup (<?php echo count($follow_up_result); ?>) </h5>
    </div>

    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Customer Name</th>
                    <th>Mobile No</th>
                    <th>Team Person Name</th>
                    <th>Description</th>
                    <th>Through</th>
                    <th>Followup Status</th>
                    <th>Date and Time</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($follow_up_result)) {
                    foreach ($follow_up_result as $index => $follow_up) {

                ?>
                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td><?php echo $follow_up->customer_name; ?></td>
                            <td><?php echo $follow_up->customer_mobile; ?></td>
                            <td><?php echo $follow_up->team_person_name; ?></td>
                            <td><?php echo $follow_up->remark; ?></td>
                            <td><?php echo $follow_up->followup_through; ?></td>
                            <td><?php echo $follow_up->status_name; ?></td>
                            <td><?php echo date('d-m-Y h:i A', strtotime($follow_up->created_at)); ?></td>
                        </tr>
                    <?php }
                } else { ?>
                    <tr>
                        <td colspan="10" class="text-center">No Followups Found</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<!-- Followup Section End -->


<!-- Order  Section -->
<div class="card mt-3">
    <div class="card-header">
        <h5 class="text-center mb-3">Order (<?php echo count($order_result); ?>) --- Total Order Amount (₹<?php echo $total_order_amount; ?>) </h5>
    </div>

    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Order No.</th>
                    <th>Order Date</th>
                    <th>Company Name</th>
                    <th>Person Name</th>
                    <th>Team Person Name</th>
                    <th>Order Amount</th>
                    <th>Total Order Qty/KG</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($order_result)) {
                    foreach ($order_result as $index => $order) {

                ?>
                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td><?php echo $order->sales_management_no; ?></td>
                            <td><?php echo date('d-m-Y', strtotime($order->sales_management_date)); ?></td>
                            <td><?php echo $order->company_name; ?></td>
                            <td><?php echo $order->person_name; ?></td>
                            <td><?php echo $order->team_person_name; ?></td>
                            <td><?php echo $order->grand_total; ?></td>
                            <td><?php echo $order->master_quantity; ?></td>
                            <td><?php echo $order->status_name; ?></td>
                        </tr>
                    <?php }
                } else { ?>
                    <tr>
                        <td colspan="10" class="text-center">No Orders Found</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<!-- Order Section End -->




<!-- Quotation Section -->
<div class="card mt-3">
    <div class="card-header">
        <h5 class="text-center mb-3">Quotation (<?php echo count($quotation_result); ?>) --- Total Quotation Amount (₹<?php echo $total_quotation_amount; ?>) </h5>
    </div>

    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Quotation No.</th>
                    <th>Quotation Date</th>
                    <th>Company Name</th>
                    <th>Person Name</th>
                    <th>Team Person Name</th>
                    <th>Quotation Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($quotation_result)) {
                    foreach ($quotation_result as $index => $quotation) {

                ?>
                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td><?php echo $quotation->sales_management_no; ?></td>
                            <td><?php echo date('d-m-Y', strtotime($quotation->sales_management_date)); ?></td>
                            <td><?php echo $quotation->company_name; ?></td>
                            <td><?php echo $quotation->person_name; ?></td>
                            <td><?php echo $quotation->team_person_name; ?></td>
                            <td><?php echo $quotation->grand_total; ?></td>
                            <td><?php echo $quotation->status_name; ?></td>
                        </tr>
                    <?php }
                } else { ?>
                    <tr>
                        <td colspan="10" class="text-center">No Quotations Found</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<!-- Quotation Section End -->

<!-- Invoices Section -->
<div class="card mt-3">
    <div class="card-header">
        <h5 class="text-center mb-3">Invoice (<?php echo count($invoice_result); ?>) --- Total Invoice Amount (₹<?php echo $total_invoice_amount; ?>) </h5>
    </div>

    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Invoice No.</th>
                    <th>Dispatch No.</th>
                    <th>Invoice Date</th>
                    <th>Company Name</th>
                    <th>Person Name</th>
                    <th>Team Person Name</th>
                    <th>Invoice Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($invoice_result)) {
                    foreach ($invoice_result as $index => $invoice) {

                ?>
                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td><?php echo $invoice->sales_management_no; ?></td>
                            <td>-</td>
                            <td><?php echo date('d-m-Y', strtotime($invoice->sales_management_date)); ?></td>
                            <td><?php echo $invoice->company_name; ?></td>
                            <td><?php echo $invoice->person_name; ?></td>
                            <td><?php echo $invoice->team_person_name; ?></td>
                            <td><?php echo $invoice->grand_total; ?></td>
                            <td><?php echo $invoice->status_name; ?></td>
                        </tr>
                    <?php }
                } else { ?>
                    <tr>
                        <td colspan="10" class="text-center">No Invoices Found</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<!-- Invoices Section End -->

<!-- Visit Section -->
<div class="card mt-3">
    <div class="card-header">
        <h5 class="text-center mb-3">Visit (<?php echo $total_visit; ?>) </h5>
    </div>

    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Visit Date</th>
                    <th>Company Name</th>
                    <th>Team Person Name</th>
                    <th>Address</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($visit_result)) {
                    foreach ($visit_result as $index => $visit) {

                ?>
                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td><?php echo date('d-m-Y', strtotime($visit->created_at)); ?></td>
                            <td><?php echo $visit->company_name; ?></td>
                            <td><?php echo $visit->team_person_name; ?></td>
                            <td><?php echo $visit->visit_location; ?></td>
                        </tr>
                    <?php }
                } else { ?>
                    <tr>
                        <td colspan="5" class="text-center">No Visits Found</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<!-- Visit Section End -->

<!-- Expense Section -->
<div class="card mt-3">
    <div class="card-header">
        <h5 class="text-center mb-3">Expense (<?php echo $total_expense; ?>) </h5>
    </div>

    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Expense Date</th>
                    <th>Team Person Name</th>
                    <th>Category Name</th>
                    <th>Sub Category Name</th>
                    <th>Request Amount</th>
                    <th>Passed Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($expenses_result)) {
                    foreach ($expenses_result as $index => $expense) {

                ?>
                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td><?php echo date('d-m-Y', strtotime($expense->exp_date)); ?></td>
                            <td><?php echo $expense->team_person_name; ?></td>
                            <td><?php echo $expense->exp_category_name; ?></td>
                            <td><?php echo $expense->exp_sub_category_name; ?></td>
                            <td><?php echo $expense->amount; ?></td>
                            <td><?php echo $expense->pass_amount; ?></td>
                            <td><?php echo $expense->expense_status; ?></td>
                        </tr>
                    <?php }
                } else { ?>
                    <tr>
                        <td colspan="8" class="text-center">No Expense Found</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<!-- Expense Section End -->

<!-- New Customer Section -->
<div class="card mt-3">
    <div class="card-header">
        <h5 class="text-center mb-3">New Customer (<?php echo $total_new_customer; ?>) </h5>
    </div>

    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Customer Create Date</th>
                    <th>Customer Type</th>
                    <th>Company Name</th>
                    <th>Person Name</th>
                    <th>Team Person Name</th>
                    <th>Phone</th>
                    <th>State</th>
                    <th>City</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($new_customer_result)) {
                    foreach ($new_customer_result as $index => $new_customer) {

                ?>
                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td><?php echo date('d-m-Y', strtotime($new_customer->created_at)); ?></td>
                            <td><?php echo $new_customer->customer_type_name; ?></td>
                            <td><?php echo $new_customer->customer_name; ?></td>
                            <td><?php echo $new_customer->contact_person_name; ?></td>
                            <td><?php echo $new_customer->team_person_name; ?></td>
                            <td><?php echo $new_customer->mobile_no; ?></td>
                            <td><?php echo $new_customer->state_name; ?></td>
                            <td><?php echo $new_customer->city_name; ?></td>
                            <td><?php echo $new_customer->status ? 'Active' : 'Inactive'; ?></td>
                        </tr>
                    <?php }
                } else { ?>
                    <tr>
                        <td colspan="10" class="text-center">No New Customer Found</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
<!-- New Customer Section End -->