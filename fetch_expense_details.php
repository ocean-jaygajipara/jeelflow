<?php
include('root/config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $salesPersonId = $_POST['sales_person_id'];
    $expenseDate = $_POST['expense_date'];
    $expenseId = $_POST['expense_id'];; // Fetch Expense ID

    $data = [];

    if (!empty($salesPersonId) && !empty($expenseDate) && !empty($expenseId)) {
        // Ensure all three parameters are present
        $qry = "SELECT 
            team_expense.id AS expense_id, 
            team_expense.remark,
            team_expense.exp_date,
            team_expense.amount AS requested_amount, 
            team_expense.image AS attachment,
            team_expense.last_update,
            team_expense.expense_status,
            team_expense.pass_amount,
            team_expense.exp_status_remark,
            ec.expense_category_name AS expense_category_name,  -- Fixed missing comma
            esc.expense_sub_category_name AS expense_sub_category_name
        FROM team_expense 
        LEFT JOIN expence_category ec ON team_expense.exp_category = ec.id  -- Fixed table name
        LEFT JOIN expense_sub_category esc ON team_expense.exp_sub_category = esc.id
        WHERE team_expense.sales_person = '$salesPersonId' 
        AND team_expense.exp_date = '$expenseDate'";
        // Now strictly comparing with Expense ID

        $result = $ai_db->aiGetQueryObj($qry);

        foreach ($result as $row) {
            $formattedDate = date("d-m-Y", strtotime($row->expense_date)); // Format Date as DD-MM-YYYY
            $attachment = "N/A";

            if (!empty($row->attachment)) {
                $fileExtension = pathinfo($row->attachment, PATHINFO_EXTENSION);
                if (in_array(strtolower($fileExtension), ['jpg', 'jpeg', 'png', 'gif'])) {
                    // Show button to view image in modal
                    $attachment = "<button class='btn btn-sm btn-info view-attachment' data-image='{$row->attachment}'>View</button>";
                } else {
                    // Link to download file
                    $attachment = "<a href='{$row->attachment}' target='_blank' class='btn btn-sm btn-primary'>Download</a>";
                }
            }

            $data[] = [
                'expense_id' => $row->expense_id,
                'remark' => $row->remark,
                'expense_date' => $row->exp_date,
                'requested_amount' => $row->requested_amount,
                'expense_status' => $row->expense_status,
                'pass_amount' => $row->pass_amount,
                'exp_status_remark' => $row->exp_status_remark,
                'last_update' => $row->last_update,
                'expense_category_name' => $row->expense_category_name,
                'expense_sub_category_name' => $row->expense_sub_category_name,
                'attachment' => $row->attachment,
            ];
        }
    }

    echo json_encode($data);
}
