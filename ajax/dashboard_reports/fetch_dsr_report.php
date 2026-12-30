<?php
require_once("../../root/config.php");

// Team person filter
$filterTeamPerson = isset($_POST['team_person']) && $_POST['team_person'] !== ''
    ? intval($_POST['team_person'])
    : '';

// Month-Year filter (default = current month)
if (!empty($_POST['report_month'])) {
    $parts = explode('-', $_POST['report_month']); // format YYYY-MM
    $year  = (int)$parts[0];
    $month = (int)$parts[1];
} else {
    $month = date("n");
    $year  = date("Y");
}

$daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
$today = date("Y-m-d");

// Team person list
$teamPersonQuery = "SELECT id, team_person_type_name 
                    FROM team_person 
                    WHERE status = '" . STATUS_ACTIVE . "' 
                      AND is_deleted = '" . IS_DELETED_NO . "'";
if ($filterTeamPerson !== '') {
    $teamPersonQuery .= " AND id = '" . $filterTeamPerson . "'";
}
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
?>

    <h2 style="text-align:center;">
        Attendance & Daily Activity Report - <?php echo date("F Y", strtotime("$year-$month-01")); ?>
    </h2>

  <div class="table-responsive">
    <table class="table table-bordered table-hover align-middle text-center">
        <thead class="table-dark">
            <tr>
                <th rowspan="2" class="align-middle">Date</th>
                <?php foreach ($teamPersons as $person): ?>
                    <th colspan="5" class="text-uppercase bg-primary text-white">
                        <?php echo $person['name']; ?>
                    </th>
                <?php endforeach; ?>
            </tr>
            <tr class="table-secondary">
                <?php foreach ($teamPersons as $person): ?>
                    <th>Attendance</th>
                    <th>Daily Visit</th>
                    <th>New Visited Party</th>
                    <th>No. of Per Day Order</th>
                    <th>Payment Collection</th>
                <?php endforeach; ?>
            </tr>
        </thead>

        <tbody>
            <?php 
            for ($day = 1; $day <= $daysInMonth; $day++): 
                $dateDisplay = sprintf("%02d-%02d-%04d", $day, $month, $year);
                $dateDB = sprintf("%04d-%02d-%02d", $year, $month, $day);
                $isFutureDate = ($dateDB > $today);
            ?>
                <tr>
                    <td><?php echo $dateDisplay; ?></td>
                    <?php foreach ($teamPersons as $person): ?>
                        <?php
                        if (!$isFutureDate) {
                            // Attendance query (In/Out times)
                            $attendanceQuery = "
                                SELECT 
                                    MIN(CASE WHEN inout_status = 'In' THEN time END) AS in_time,
                                    MAX(CASE WHEN inout_status = 'Out' THEN time END) AS out_time
                                FROM attendance 
                                WHERE team_id = '" . $person['id'] . "' 
                                AND date = '" . $dateDB . "'";
                            $attendanceResult = $ai_db->aiGetQueryObj($attendanceQuery);

                            $attendance = "-";
                            if (!empty($attendanceResult)) {
                                $inTime = $attendanceResult[0]->in_time;
                                $outTime = $attendanceResult[0]->out_time;

                                if ($inTime || $outTime) {
                                    $inFormatted = $inTime ? date("h:i A", strtotime($inTime)) : "--:--";
                                    $outFormatted = $outTime ? date("h:i A", strtotime($outTime)) : "";
                                    $attendance = $inFormatted . " - " . $outFormatted . "<br>Present";
                                }
                            }

                            // Daily visit count
                            $dailyVisitQuery = "
                                SELECT COUNT(*) as visit_count 
                                FROM customer_visit 
                                WHERE team_id = '" . $person['id'] . "' 
                                AND DATE(date_of_visit) = '" . $dateDB . "'";
                            $dailyVisitResult = $ai_db->aiGetQueryObj($dailyVisitQuery);
                            $dailyVisit = !empty($dailyVisitResult) ? $dailyVisitResult[0]->visit_count : "-";

                            // New visited party
                            $newVisitedPartyQuery = "
                                SELECT COUNT(DISTINCT cv.customer_id) AS new_party_count
                                FROM customer_visit cv
                                JOIN customer c ON cv.customer_id = c.id
                                WHERE cv.team_id = '" . $person['id'] . "'
                                AND DATE(cv.date_of_visit) = '" . $dateDB . "'
                                AND DATE(c.created_at) = DATE(cv.date_of_visit)";
                            $newVisitedPartyResult = $ai_db->aiGetQueryObj($newVisitedPartyQuery);
                            $newVisitedParty = !empty($newVisitedPartyResult) ? $newVisitedPartyResult[0]->new_party_count : "-";

                            // Orders count
                            // Orders per day = 1 based on customer_visit table only
$orderQuery = "
    SELECT COUNT(*) AS order_count 
    FROM customer_visit 
    WHERE team_id = '" . $person['id'] . "'
    AND DATE(date_of_visit) = '" . $dateDB . "'
    AND no_of_per_day_order = 1";
$orderResult = $ai_db->aiGetQueryObj($orderQuery);
$noOfPerDayOrder = !empty($orderResult) ? $orderResult[0]->order_count : "-";


                            // Payment collection (not defined yet → placeholder)
                            $paymentQuery = "
    SELECT COUNT(*) AS payment_count 
    FROM customer_visit 
    WHERE team_id = '" . $person['id'] . "'
    AND DATE(date_of_visit) = '" . $dateDB . "'
    AND payment_collection = 1";
$paymentResult = $ai_db->aiGetQueryObj($paymentQuery);
$paymentCollection = !empty($paymentResult) ? $paymentResult[0]->payment_count : "-";

                        } else {
                            $attendance = $dailyVisit = $newVisitedParty = $noOfPerDayOrder = $paymentCollection = "";
                        }
                        ?>
                        <td><?php echo $attendance; ?></td>
                        <td><?php echo $dailyVisit; ?></td>
                        <td><?php echo $newVisitedParty; ?></td>
                        <td><?php echo $noOfPerDayOrder; ?></td>
                        <td><?php echo $paymentCollection; ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endfor; ?>
        </tbody>
    </table>
  </div>