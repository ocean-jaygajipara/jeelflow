<?php
include('root/config.php'); // your db connection

$main_menu_id = MAIN_MENU_MARKETING;
$sub_menu_id = FOLLOW_UP_SUB_MENU;
$inquiry_id = $_POST['inquiry_id'] ?? 0;
$history_only = isset($_POST['history_only']) && $_POST['history_only'] == '1';

if ($inquiry_id) {
    // Fetch follow-up list with team person, customer name, and response data
    $qry = "SELECT 
        f.id, 
        f.followup_reminder_date, 
        f.remark, 
        fs.followup_status_name, 
        f.created_at, 
        f.inquiry_id,
        f.customer_id,
        f.status,
        f.response,
        f.response_datetime,
        i.person_name AS team_person_name,
        CASE 
            WHEN f.customer_id IS NULL OR f.customer_id = '' THEN i.customer_name 
            ELSE c.customer_name 
        END AS customer_name
    FROM followup f 
    LEFT JOIN followup_status fs ON fs.id = f.status 
    LEFT JOIN inquiry i ON i.id = f.inquiry_id 
    LEFT JOIN customer c ON c.id = f.customer_id 
    WHERE f.is_deleted = 'No' AND f.inquiry_id = '$inquiry_id' 
    ORDER BY f.id DESC";

    $result = $ai_db->aiGetQueryObj($qry);

    echo "<h6>Total Follow-ups: <strong>" . count($result) . "</strong></h6>";

    if (count($result)) {
        echo "<table class='table table-bordered'><thead><tr>
                <th>#</th>
                <th>Reminder Date</th>
                <th>Response</th>
                <th>Status</th>
                <th>Description</th>
                <th>Created At</th>
                <th>Team Person</th>
                <th>Customer Name</th>
              </tr></thead><tbody>";
        $i = 1;
        foreach ($result as $followup) {
            $reminderDate = !empty($followup->followup_reminder_date) ? date('d-m-Y h:i A', strtotime($followup->followup_reminder_date)) : '';
            $createdDate = !empty($followup->created_at) ? date('d-m-Y h:i A', strtotime($followup->created_at)) : '';
            $responseDatetime = !empty($followup->response_datetime) ? date('d-m-Y h:i A', strtotime($followup->response_datetime)) : '';

            echo "<tr>
                    <td>{$i}</td>
                    <td>{$reminderDate}</td>
                    <td>";
            if (empty($followup->response)) {
                if (!$history_only && $ai_core->hasPermission($_SESSION['company_id'], $_SESSION['role_id'], $main_menu_id, $sub_menu_id, 'update_flag')) {
                    echo "<button type='button' class='btn rounded-pill btn-dark btn-sm' onclick=\"showResponseModal('{$followup->id}', '{$followup->customer_id}', '{$followup->inquiry_id}', '{$followup->status}')\">Response</button>";
                } else {
                    echo "<span class='text-muted'>-</span>";
                }
            } else {
                echo htmlspecialchars($followup->response) . "<br />";
                echo "<small class='text-muted'>{$responseDatetime}</small>";
            }
            echo "</td>
                    <td>{$followup->followup_status_name}</td>
                    <td>{$followup->remark}</td>
                    <td>{$createdDate}</td>
                    <td>{$followup->team_person_name}</td>
                    <td>{$followup->customer_name}</td>
                  </tr>";
            $i++;
        }

        echo "</tbody></table>";
    } else {
        echo "<p>No follow-up records found.</p>";
    }
} else {
    echo "<p>Invalid inquiry ID.</p>";
}
