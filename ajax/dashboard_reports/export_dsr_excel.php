<?php
require_once("../../root/config.php");

// Filter values
$teamPerson  = isset($_POST['team_person']) ? $_POST['team_person'] : '';
$reportMonth = isset($_POST['report_month']) ? $_POST['report_month'] : date('Y-m');
$parts       = explode('-', $reportMonth);
$year        = (int)$parts[0];
$month       = (int)$parts[1];
$daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
$today       = date("Y-m-d");

// Excel headers
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=DSR_Report_" . date("F_Y", strtotime("$year-$month-01")) . ".xls");

echo "<table border='1' cellspacing='0' cellpadding='5'>";

// Title row
// echo "<tr style='background:#f2f2f2; font-weight:bold; text-align:center;'>
//         <th colspan='100%'>Attendance & Daily Activity Report - " . date("F Y", strtotime("$year-$month-01")) . "</th>
//       </tr>";

// Column headers
echo "<tr>
        <th rowspan='2'>Date</th>";

// Team persons
$teamQuery = "SELECT id, team_person_type_name 
              FROM team_person 
              WHERE status = '" . STATUS_ACTIVE . "' 
              AND is_deleted = '" . IS_DELETED_NO . "'";
if (!empty($teamPerson)) {
    $teamQuery .= " AND id = '" . intval($teamPerson) . "'";
}
$teamResult = $ai_db->aiGetQueryObj($teamQuery);

$teamPersons = [];
foreach ($teamResult as $row) {
    $teamPersons[] = ['id' => $row->id, 'name' => $row->team_person_type_name];
    echo "<th colspan='5' style='text-align:center;'>" . strtoupper($row->team_person_type_name) . "</th>";
}
echo "</tr>";

echo "<tr>";
foreach ($teamPersons as $person) {
    echo "<th>Attendance</th>
          <th>Daily Visit</th>
          <th>New Visited Party</th>
          <th>No. of Orders</th>
          <th>Payment Collection</th>";
}
echo "</tr>";

// Data rows (each day)
for ($day = 1; $day <= $daysInMonth; $day++) {
    $dateDisplay = sprintf("%02d-%02d-%04d", $day, $month, $year);
    $dateDB      = sprintf("%04d-%02d-%02d", $year, $month, $day);
    $isFuture    = ($dateDB > $today);

    echo "<tr>";
    echo "<td style='text-align:center;'>$dateDisplay</td>";

    foreach ($teamPersons as $person) {
        $attendance = $dailyVisit = $newVisitedParty = $orderCount = $payment = "";

        if (!$isFuture) {
            $id = $person['id'];

            // Attendance
            $attendanceQuery = "
    SELECT 
        MIN(CASE WHEN inout_status = 'In' THEN time END) AS in_time,
        MAX(CASE WHEN inout_status = 'Out' THEN time END) AS out_time
    FROM attendance 
    WHERE team_id = '$id' AND date = '$dateDB'";
            $attendanceResult = $ai_db->aiGetQueryObj($attendanceQuery);
            $attendance = "-";
            if (!empty($attendanceResult)) {
                $inTime  = $attendanceResult[0]->in_time;
                $outTime = $attendanceResult[0]->out_time;
                if ($inTime || $outTime) {
                    $inFormatted  = $inTime ? date("h:i A", strtotime($inTime)) : "--:--";
                    $outFormatted = $outTime ? date("h:i A", strtotime($outTime)) : "";
                    $attendance   = $inFormatted . " - " . $outFormatted . "<br>Present";
                }
            }


            // Daily Visit
            $dailyVisitQuery = "SELECT COUNT(*) as visit_count 
                                FROM customer_visit 
                                WHERE team_id = '$id' 
                                AND DATE(date_of_visit) = '$dateDB'";
            $dailyVisitResult = $ai_db->aiGetQueryObj($dailyVisitQuery);
            $dailyVisit = !empty($dailyVisitResult) ? $dailyVisitResult[0]->visit_count : "-";

            // New Visited Party
            $newVisitedPartyQuery = "
                SELECT COUNT(DISTINCT cv.customer_id) AS new_party_count
                FROM customer_visit cv
                JOIN customer c ON cv.customer_id = c.id
                WHERE cv.team_id = '$id'
                AND DATE(cv.date_of_visit) = '$dateDB'
                AND DATE(c.created_at) = DATE(cv.date_of_visit)";
            $newVisitedPartyResult = $ai_db->aiGetQueryObj($newVisitedPartyQuery);
            $newVisitedParty = !empty($newVisitedPartyResult) ? $newVisitedPartyResult[0]->new_party_count : "-";

            // Orders
            $orderQuery = "SELECT COUNT(*) AS order_count 
                           FROM sales_management 
                           WHERE created_by_id = '$id' 
                           AND DATE(created_at) = '$dateDB' 
                           AND sales_management_type = 'Order' 
                           AND is_deleted = 'No'";
            $orderResult = $ai_db->aiGetQueryObj($orderQuery);
            $orderCount = !empty($orderResult) ? $orderResult[0]->order_count : "-";

            // Payment Collection (dummy here)
            $payment = "-";
        }

        echo "<td style='text-align:center;'>$attendance</td>
              <td style='text-align:center;'>$dailyVisit</td>
              <td style='text-align:center;'>$newVisitedParty</td>
              <td style='text-align:center;'>$orderCount</td>
              <td style='text-align:center;'>$payment</td>";
    }
    echo "</tr>";
}

echo "</table>";
