<?php

session_start();

include "partials/header.php";

// Assuming user information is stored in session
// if (!isset($_SESSION['user_id'])) {
//     header("Location: portal.php");
//     exit;
// }

// Include the database connection
include "config/db.php";

// Get the user ID from the session
$user_id = $_SESSION['user_id'];

// Fetch the user's expenses
$sql_expenses = "SELECT category, SUM(amount) AS total_amount FROM expenses WHERE user_id = '$user_id' GROUP BY category";
$result_expenses = $conn->query($sql_expenses);

$categories = [];
$amounts = [];

if ($result_expenses->num_rows > 0) {
    while ($row = $result_expenses->fetch_assoc()) {
        $categories[] = $row['category'];
        $amounts[] = $row['total_amount'];
    }
}

$conn->close();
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
    <div class="container">
        <h1 class="text-center mb-4">Expense Chart</h1>

        <!-- Button to go back to the Dashboard -->
        <div class="text-start mb-3">
            <a href="expense.php" class="btn btn-primary">Go Back to Dashboard</a>
        </div>

        <!-- Chart Container -->
        <div class="chart-container">
            <canvas id="expenseChart"></canvas>
        </div>
    </div>

    <script>
        // Data from PHP (convert PHP arrays to JavaScript arrays)
        var categories = <?php echo json_encode($categories); ?>;
        var amounts = <?php echo json_encode($amounts); ?>;

        // Create a chart using Chart.js
        var ctx = document.getElementById('expenseChart').getContext('2d');
        var expenseChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: categories, // Categories of expenses
                datasets: [{
                    label: 'Expenses by Category',
                    data: amounts, // Total amount for each category
                    backgroundColor: '#4e73df', // Bar color
                    borderColor: '#4e73df', // Border color
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(tooltipItem) {
                                return '₦' + tooltipItem.raw.toFixed(2);
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '₦' + value;
                            }
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
<style>
    body {
        background-color: #f4f4f4;
    }
    .container {
        margin-top: 50px;
    }
    .chart-container {
        max-width: 800px;
        margin: 0 auto;
    }
</style>