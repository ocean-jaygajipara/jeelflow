<?php
require_once("../../root/config.php");

// if($customer_id != ""){
// $country_id_value = $ai_core->aiGetValue("customer", "country_id", "id", $customer_id);
// $state_id_value = $ai_core->aiGetValue("customer", "state_id", "id", $customer_id);
// $city_id_value = $ai_core->aiGetValue("customer", "city_id", "id", $customer_id);
// $route_id_value = $ai_core->aiGetValue("customer", "route_id", "id", $customer_id);  
// }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $report_type = $_REQUEST['report_type'];
    $company_id = $_REQUEST['company_id'];
    $customer_type = $_REQUEST['customer_type'];
    $customer_id = $_REQUEST['customer_id'];
    $country_id = $_REQUEST['country_id'];
    $state_id = $_REQUEST['state_id'];
    $city_id = $_REQUEST['city_id'];
    $route_id = $_REQUEST['route_id'];
    $team_person = $_REQUEST['team_person'];
    $search_type = $_REQUEST['search_type'];
    $start_date = $_REQUEST['start_date'];
    $end_date = $_REQUEST['end_date'];
    $team_person_designation = $_REQUEST['team_person_designation'];
    $order_status = $_REQUEST['order_status'];
    $searchInput = $_REQUEST['searchInput'];


    $where = "sales_management.company_id = '" . $company_id . "' AND sales_management.is_deleted = '" . IS_DELETED_NO . "'";
    if ($customer_type != 'all' && $customer_type != '') {
        $where .= " AND customer.customer_type = '" . $customer_type . "'";


        if ($customer_id != "") {
            $where .= " AND sales_management.customer_id = '" . $customer_id . "'";
        }
    }

    if (!empty($search_type)) {
        $where .= " AND sales_management.sales_management_type = '" . $search_type . "'";
    }

    if (!empty($order_status)) {
        $where .= " AND sales_management.status = '" . $order_status . "'";
    }

    if (!empty($team_person)) {
        $where .= " AND sales_management.created_by_id = '" . $team_person . "'";
    }
    // Additional Filters for Country, State, City, Route
    if (!empty($country_id)) {
        $where .= " AND customer.country_id = '" . $country_id . "'";
    }
    if (!empty($state_id)) {
        $where .= " AND customer.state_id = '" . $state_id . "'";
    }
    if (!empty($city_id)) {
        $where .= " AND customer.city_id = '" . $city_id . "'";
    }
    if (!empty($route_id)) {
        $where .= " AND customer.route_id = '" . $route_id . "'";
    }

    if (!empty($team_person_designation)) {
        $where .= " AND team_person.designation_id = '" . $team_person_designation . "'";
    }

    if (!empty($start_date) && !empty($end_date)) {
        $startDate = $start_date;
        $endDate = $end_date;
        $where .= " AND DATE(sales_management.created_at) BETWEEN '" . $startDate . "' AND '" . $endDate . "'";
    }




    $order_qry = "
        SELECT 
            sales_management.*,
            status_master.status_name,
            customer.customer_name,
            customer.contact_person_name,
            customer.client_code,
            team_person.team_person_type_name,
            team_person.designation_id,
            customer_type.customer_type as customer_type_name
        FROM 
            sales_management 
            LEFT JOIN status_master ON status_master.id = sales_management.status
            INNER JOIN customer ON customer.id = sales_management.customer_id
            INNER JOIN customer_type ON customer_type.id = customer.customer_type
            LEFT JOIN team_person ON team_person.id = sales_management.created_by_id
            
        WHERE 
            " . $where . "
        ORDER BY 
            sales_management.id DESC";
    // echo $order_qry;
    // exit;
    $order_result = $ai_db->aiGetQueryObj($order_qry);


    $end_date_display_format = date("d-m-Y", strtotime($end_date));
    $login_type = $_SESSION['login_type'] ?? '';
}


?>
<!-- Attendance Section -->
<div class="card mt-3">
    <div class="card-header">
        <h6 class="text-center mb-3">Customer Wise Summary Report - <?php echo $end_date_display_format; ?> - By <?php echo $login_type; ?> </h6>
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width: 1%">Sr. No.</th>
                        <th style="width: 11%">No.</th>
                        <th>Status</th>
                        <th>Customer Detail</th>
                        <th>Team Person Name</th>
                        <th style="width: 7%">Date</th>
                        <th>Total Amount</th>
                        <th>Product</th>
                    </tr>
                </thead>
                <tbody>


                    <?php if (!empty($order_result)) {
                        foreach ($order_result as $index => $order) {
                    ?>
                            <tr>
                                <td><?php echo $index + 1; ?></td>
                                <td><?php echo $order->sales_management_no; ?></td>
                                <td class="gray-bg"><?php echo $order->status_name; ?></td>
                                <td><strong><?php echo $order->customer_type_name; ?></strong> - <?php echo $order->customer_name; ?> - <?php echo $order->contact_person_name; ?></td>
                                <td><?php echo $order->team_person_type_name; ?></td>
                                <td><?php echo date("d-m-Y", strtotime($order->created_at)); ?></td>
                                <td>₹<?php echo number_format($order->grand_total, 2); ?></td>
                                <td>
                                    <table class="table table-sm table-bordered nested-table mb-0">
                                        <thead>
                                            <tr>
                                                <th>Product Name</th>
                                                <th>Unit</th>
                                                <th>QTY</th>
                                                <th>Price</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $sale_pro_item = "SELECT * FROM `sales_management_items` WHERE `sales_management_id`= '" . $order->id . "' AND `is_deleted` = '" . IS_DELETED_NO . "'";
                                            $sale_pro_item_result = $ai_db->aiGetQueryObj($sale_pro_item);

                                            $master_taxable_amount = 0;
                                            if (!empty($sale_pro_item_result)) {
                                                foreach ($sale_pro_item_result as $index => $order_item) {
                                                    $master_taxable_amount += $order_item->amount;
                                            ?>
                                                    <tr>
                                                        <td class="product-title"><?php echo $order_item->product_name; ?></td>
                                                        <td><?php echo $order_item->unit; ?></td>
                                                        <td><?php echo $order_item->quantity; ?></td>
                                                        <td><?php echo $order_item->amount; ?></td>
                                                    </tr>
                                                <?php }
                                            } else { ?>
                                                <tr>
                                                    <td colspan="4" class="text-center">No Orders Products Found</td>
                                                </tr>
                                            <?php } ?>
                                            <tr>
                                                <td colspan="4" class="text-end"><strong>Total Taxable Amount : ₹<?php echo number_format($master_taxable_amount, 2); ?></strong></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        <?php }
                    } else { ?>
                        <tr>
                            <td colspan="10" class="text-center">No Orders Found</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div> <!-- table-responsive end -->


    </div> <!-- card-body end -->

</div>