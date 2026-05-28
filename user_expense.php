<?php

session_start();
 

// Ensure the user is an admin (uncomment the following lines if needed)
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: login.php");
    exit;
}

include "config/db.php"; // Database connection

// Get the user_id from the URL
$user_id = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 0;

// If no user_id is provided, redirect to the dashboard
if ($user_id === 0) {
    header("Location: admin_dashboard.php");
    exit;
}

// Fetch the user's details
$user_query = "SELECT name FROM users WHERE user_id = $user_id";
$user_result = $conn->query($user_query);

if ($user_result->num_rows === 0) {
    die("User not found.");
}

$user = $user_result->fetch_assoc();

// Fetch the user's expenses, including the category
$expenses_query = "SELECT e.expense_id, e.amount, e.date, e.category
                   FROM expenses e
                   WHERE e.user_id = $user_id
                   ORDER BY e.date DESC";
$expenses_result = $conn->query($expenses_query);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expense Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="container mt-4">
        <h1 class="text-center text-primary">Expenses for <?php echo htmlspecialchars(ucfirst($user['name'])); ?></h1>

        <!-- Expenses Table -->
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">User Expenses</h5>
            </div>
            <div class="card-body table-container">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Amount</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($expenses_result->num_rows > 0): ?>
                            <?php while ($row = $expenses_result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['category']); ?></td>
                                    <td><?php echo htmlspecialchars(number_format($row['amount'], 2)); ?></td>
                                    <td><?php echo htmlspecialchars(date('F j, Y', strtotime($row['date']))); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="text-center">No expenses found for this user</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Button to go back to the dashboard -->
        <div class="mt-3 text-center">
            <a href="admin_dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>
<style>
    body {
        background-color: #f8f9fa;
    }
    .card {
        margin-top: 20px;
    }
    .table-container {
        max-height: 400px;
        overflow-y: auto;
    }
</style>