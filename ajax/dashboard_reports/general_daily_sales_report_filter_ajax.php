<?php

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);


require_once("../../root/config.php");



$getCompanyQuery = "SELECT * FROM company WHERE status = '" . STATUS_ACTIVE . "' AND is_deleted = '" . IS_DELETED_NO . "'";
$companyQueryResult = $ai_db->aiGetQueryObj($getCompanyQuery);

?>


<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">Filters</h5>
    </div>

    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                <label class="form-label">Select Type Of Company</label>
                <select class="form-select select2" id="type_of_company" name="type_of_company">
                    <option value="">Select Type Of Company</option>
                    <?php foreach ($companyQueryResult as $company) { ?>
                        <option value="<?php echo $company->id; ?>"><?php echo $company->company_name; ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Select Team Person</label>
                <select class="form-select select2" id="team_person" name="team_person">
                    <option value="">Select Team Person</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Filter By Date</label>
                <input type="text" class="form-control" id="reportDateRange" name="reportDateRange">
                <input type="hidden" id="reportStartDate" name="reportStartDate">
                <input type="hidden" id="reportEndDate" name="reportEndDate">
            </div>
        </div>

        <!-- Search and Export -->
        <div class="row mt-3">
            <div class="col-md-8"></div>

            <div class="col-md-4">
                <div class="d-flex gap-2 justify-content-end">
                    <!-- <input type="text" class="form-control me-2" placeholder="Search" id="searchInput" name="searchInput"> -->
                    <button type="button" class="btn btn-warning" id="searchBtn">Search</button>
                    <button type="button" class="btn btn-success" id="clearBtn">Clear</button>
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