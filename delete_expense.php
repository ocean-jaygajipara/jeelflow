<?php
include('root/config.php');

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['expense_id'])) {
    $expenseId = $_POST['expense_id'];

    $deleteQuery = "DELETE FROM team_expense WHERE id = '$expenseId'";
    $result = $ai_db->aiQuery($deleteQuery);

    if ($result) {
        echo json_encode(['status' => 'success', 'message' => 'Expense deleted successfully.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to delete expense.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request.']);
}
?>
