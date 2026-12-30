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

$teamPersonQuery = "SELECT id, team_person_type_name FROM team_person WHERE status = '" . STATUS_ACTIVE . "' AND is_deleted = '" . IS_DELETED_NO . "'";
$teamPersonResult = $ai_db->aiGetQueryObj($teamPersonQuery);

$teamPersons = [];
if (!empty($teamPersonResult)) {
    foreach ($teamPersonResult as $row) {
        $teamPersons[] = [
            'id' => $row->id,
            'name' => $row->team_person_type_name
        ];
    }
}

$month = 9;   // September
$year  = 2025;
$daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
?>

<?php include("include/css.php"); ?>
<style>
    table {
        width: 100%;
        border-collapse: collapse;
        font-family: Arial, sans-serif;
        font-size: 12px;
    }

    th,
    td {
        border: 1px solid #000;
        text-align: center;
        padding: 4px;
    }

    th {
        background-color: #f2f2f2;
    }


    .name-header {
        background-color: #d9e1f2;
        font-weight: bold;
    }

    table td:first-child,
    table th:first-child {
        white-space: nowrap;
        min-width: 100px;
    }

    .table-scroll {
        overflow-x: auto;
        white-space: nowrap;
    }

    .table-scroll table {
        width: auto;
        display: inline-block;
    }
</style>

<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">DSR REPORT</h5>
    </div>

    <div class="card-body">
        <form method="GET" id="filterForm">
            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="team_person">Select Team Person</label>
                    <select name="team_person" id="team_person" class="form-select select2">
                        <option value="">All</option>
                        <?php foreach ($teamPersons as $person): ?>
                            <option value="<?php echo $person['id']; ?>">
                                <?php echo $person['name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="report_month">Select Month</label>
                    <input type="month" id="report_month" name="report_month" class="form-control"
                        value="<?php echo date('Y-m'); ?>">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="button" id="resetBtn" class="btn btn-secondary me-3">Reset</button>
                    <button type="submit" class="btn btn-success" name="export_excel" formaction="ajax/dashboard_reports/export_dsr_excel.php" formmethod="POST">
                        Export to Excel
                    </button>
                </div>
            </div>

        </form>
        <div class="row">
            <!-- <h2 style="text-align:center;">Attendance & Daily Activity Report - September 2025</h2> -->
            <div class="table-scroll">
                <div id="reportContainer">
                </div>

            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('.select2').select2({
            dropdownAutoWidth: true,
            allowClear: true,
            width: '100%'
        });

        $('.select2').on('select2:open', function() {
            setTimeout(() => {
                let searchField = document.querySelector(`.select2-container--open input.select2-search__field`);
                if (searchField) searchField.focus();
            }, 100);
        });

        $("#search_type").change(function() {
            var search_type = $('#search_type').val();
            $.ajax({
                url: "ajax/dashboard_reports/status_master.php",
                type: "POST",
                data: {
                    search_type: search_type
                },
                success: function(response) {
                    $("#order_status").html(response);
                }
            });
        });

        $('#clearBtn').on('click', function(e) {
            e.preventDefault();
            $('.form-select').val('').trigger('change');
            $('input[type="hidden"]').val('');
            $('#report_filter_table').html("");
        });

        var start = moment();
        var end = moment();

        $('#reportDateRange').daterangepicker({
            startDate: start,
            endDate: end,
            autoUpdateInput: true,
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

        $('#reportDateRange').val(start.format('DD-MM-YYYY') + ' - ' + end.format('DD-MM-YYYY'));
        $('#reportStartDate').val(start.format('YYYY-MM-DD'));
        $('#reportEndDate').val(end.format('YYYY-MM-DD'));
    });
    $(document).ready(function() {
        // Select2 init
        $('.select2').select2({
            dropdownAutoWidth: true,
            allowClear: true,
            width: '100%'
        });
        $('#resetBtn').click(function() {
            // Reset Team Person
            $('#team_person').val('').trigger('change');

            // Reset Month to current month
            var currentMonth = new Date().toISOString().slice(0, 7);
            $('#report_month').val(currentMonth);

            // Reload default report
            loadReport("", currentMonth);
        });

        // Load report on page load (default all)
        loadReport("");
        loadReport($("#team_person").val(), $("#report_month").val());


        // On change team person -> reload report
        $('#team_person').change(function() {
            var team_person = $(this).val();
            var report_month = $('#report_month').val(); // ✅ Get selected month
            loadReport(team_person, report_month); // ✅ Pass month
        });

        $('#report_month').change(function() {
            loadReport($("#team_person").val(), $(this).val());
        });

        function loadReport(team_person, report_month) {
            $.ajax({
                url: "ajax/dashboard_reports/fetch_dsr_report.php",
                type: "POST",
                data: {
                    team_person: team_person,
                    report_month: report_month
                },
                success: function(response) {
                    $("#reportContainer").html(response);
                }
            });
        }

    });
</script>