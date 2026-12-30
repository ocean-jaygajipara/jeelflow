<?php

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);


require_once("../../root/config.php");



$getCompanyQuery = "SELECT * FROM company WHERE status = '" . STATUS_ACTIVE . "' AND is_deleted = '" . IS_DELETED_NO . "'";
$companyQueryResult = $ai_db->aiGetQueryObj($getCompanyQuery);

$getCustomerTypeQuery = "SELECT * FROM customer_type WHERE status = '" . STATUS_ACTIVE . "' AND is_deleted = '" . IS_DELETED_NO . "'";
$customerTypeQueryResult = $ai_db->aiGetQueryObj($getCustomerTypeQuery);

$countryQuery = "SELECT * FROM country WHERE status = '" . STATUS_ACTIVE . "'";
$countryQueryResult = $ai_db->aiGetQueryObj($countryQuery);

$teamPersonTypeQuery = "SELECT * FROM team_person_type WHERE status = '" . STATUS_ACTIVE . "' AND is_deleted = '" . IS_DELETED_NO . "'";
$teamPersonTypeQueryResult = $ai_db->aiGetQueryObj($teamPersonTypeQuery);

$orderDesignationQuery = "SELECT * FROM designation WHERE status = 'Active' AND is_deleted = '" . IS_DELETED_NO . "'";
$orderDesignationQueryResult = $ai_db->aiGetQueryObj($orderDesignationQuery);

?>

<!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script> -->
<?php include("include/css.php"); ?>

<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">Filters</h5>
    </div>

    <div class="card-body">
        <div class="row">
            <div class="col-md-3">
                <label class="form-label">Select Type Of Company</label>
                <select class="form-select select2" id="type_of_company" name="type_of_company">
                    <option value="">Select Type Of Company</option>
                    <?php foreach ($companyQueryResult as $company) { ?>
                        <option value="<?php echo $company->id; ?>"><?php echo $company->company_name; ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Search by Customer Type</label>
                <select class="form-select select2" id="customer_type" name="customer_type">
                    <option value="">Select Customer Type</option>
                    <option value="all">ALL</option>
                    <?php foreach ($customerTypeQueryResult as $customerType) { ?>
                        <option value="<?php echo $customerType->id; ?>"><?php echo $customerType->customer_type; ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Search by Customer</label>
                <select class="form-select select2" id="customer_id" name="customer_id">
                    <option value="">Select Customer</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Select Country</label>
                <select class="form-select select2" id="country_id" name="country_id">
                    <option value="">Select Country</option>
                    <?php foreach ($countryQueryResult as $country) { ?>
                        <option value="<?php echo $country->id; ?>"><?php echo $country->country_name; ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-3">
                <label class="form-label">Search by State</label>
                <select class="form-select select2" id="state_id" name="state_id">
                    <option value="">Select State</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Search by City</label>
                <select class="form-select select2" id="city_id" name="city_id">
                    <option value="">Select City</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Search by Route</label>
                <select class="form-select select2" id="route_id" name="route_id">
                    <option value="">Select Route</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Select Team Person</label>
                <select class="form-select select2" id="team_person" name="team_person">
                    <option value="">Select Team Person</option>
                </select>
            </div>
            <!-- <div class="col-md-3">
                <label class="form-label">Search By Team Exe. Type</label>
                <select class="form-select select2" id="team_person_type" name="team_person_type">
                    <option value="">Select Team Person Type</option>
                    <?php //foreach ($teamPersonTypeQueryResult as $teamPersonType) { 
                    ?>
                        <option value="<?php //echo $teamPersonType->id; 
                                        ?>"><?php //echo $teamPersonType->team_person_type_name; 
                                            ?></option>
                    <?php // } 
                    ?>
                </select>
            </div> -->
        </div>

        <div class="row mt-3">


            <div class="col-md-3">
                <label class="form-label">Search By Type</label>
                <select class="form-select select2" id="search_type" name="search_type">
                    <option value="">Select Type</option>
                    <option value="Order">Order</option>
                    <option value="Quotation">Quotation</option>
                    <option value="Invoice">Invoice</option>
                    <!-- <option value="purchase">Purchase Order</option> -->
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Filter By Date</label>
                <input type="text" class="form-control" id="reportDateRange" name="reportDateRange">
                <input type="hidden" id="reportStartDate" name="reportStartDate">
                <input type="hidden" id="reportEndDate" name="reportEndDate">
            </div>

            <div class="col-md-3">
                <label class="form-label">Search by Team Person Designation</label>
                <select class="form-select select2" id="team_person_designation" name="team_person_designation">
                    <option value="">Select Team Person Designation</option>
                    <!-- <option value="">General Manager</option>
                    <option value="">HR</option>
                    <option value="">Sales Head</option> -->
                    <?php foreach ($orderDesignationQueryResult as $designation_name) { ?>
                        <option value="<?php echo $designation_name->id; ?>"><?php echo $designation_name->designation_name; ?></option>
                    <?php }
                    ?>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select class="form-select select2" id="order_status" name="order_status">
                    <option value="">Select Status</option>

                </select>
            </div>

        </div>

        <!-- Search and Export -->
        <div class="row mt-3">
            <div class="col-md-10"></div>

            <div class="col-md-2">
                <div class="d-flex gap-2 justify-content-end">
                    <!-- <input type="text" class="form-control me-2" placeholder="Search" id="searchInput" name="searchInput"> -->
                    <button type="button" class="btn btn-warning" id="searchBtn">Search</button>
                    <a class="btn btn-success" id="clearBtn">Clear</a>
                    <!-- Dropdown Button -->
                    <!-- <div class="dropdown">
                        <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-cog"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-print"></i> Print</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-file-excel"></i> Excel</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-envelope"></i> Send</a></li>
                        </ul>
                    </div> -->
                </div>
            </div>
            <!-- Search and Export End -->
        </div>

    </div>
</div>

<script>
    $(document).ready(function() {
        // Initialize all select2 dropdowns
        $('.select2').select2({
            dropdownAutoWidth: true,
            allowClear: true,
            width: '100%'
        });

        // Auto-focus search box when dropdown opens
        $('.select2').on('select2:open', function() {
            let selectId = $(this).attr('id');
            setTimeout(() => {
                let searchField = document.querySelector(`.select2-container--open input.select2-search__field`);
                if (searchField) {
                    searchField.focus();
                }
            }, 100); // Delay ensures dropdown is fully rendered
        });

        $("#search_type").change(function() {
            var search_type = $('#search_type').val();
            // console.log("496", search_type);
            $.ajax({
                url: "ajax/dashboard_reports/status_master.php",
                type: "POST",
                data: {
                    search_type: search_type,
                },
                success: function(response) {
                    // console.log(response);
                    $("#order_status").html(response);


                }
            });
        });
    });

    $(document).ready(function() {
        $('#clearBtn').on('click', function(e) {
            e.preventDefault(); // prevent default anchor navigation

            // Reset all select fields
            $('.form-select').val('').trigger('change'); // works with Select2 too

            // Reset all input fields
            $('input[type="hidden"]').val('');

            $('#report_filter_table').html("");
        });
    });
    $(function() {
        //var start = moment().subtract(29, 'days');
        //var end = moment();

        var start = moment(); // Today
        var end = moment(); // Today

        $('#reportDateRange').daterangepicker({
            startDate: start,
            endDate: end,
            autoUpdateInput: true, // Automatically fills the input field
            locale: {
                format: 'DD-MM-YYYY'
            },
            ranges: {
                'Today': [moment(), moment()],
                'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                'This Month': [moment().startOf('month'), moment().endOf('month')],
                'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
            }
        }, function(start, end) {
            $('#reportDateRange').val(start.format('DD-MM-YYYY') + ' - ' + end.format('DD-MM-YYYY'));
            $('#reportStartDate').val(start.format('YYYY-MM-DD'));
            $('#reportEndDate').val(end.format('YYYY-MM-DD'));
        });

        // Set default value in input
        $('#reportDateRange').val(start.format('DD-MM-YYYY') + ' - ' + end.format('DD-MM-YYYY'));
        $('#reportStartDate').val(start.format('YYYY-MM-DD'));
        $('#reportEndDate').val(end.format('YYYY-MM-DD'));
    });
</script>