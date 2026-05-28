<?php

session_start();


// // Assuming user information is stored in session
// if (!isset($_SESSION['user_id'])) {
//     header("Location: portal.php");
//     exit;
// }

// Include the database connection
include "config/db.php";

// Get the user ID from the session
$user_id = $_SESSION['user_id'];
var_dump($_SESSION['user_id']);


// Fetch the user's income
$sql_income = "SELECT income, income_id FROM incomes WHERE user_id = '$user_id' ORDER BY income_id DESC LIMIT 1;";
$result_income = $conn->query($sql_income);
$income = 0;
$income_id = 0;

if ($result_income->num_rows > 0) {
    $row_income = $result_income->fetch_assoc();
    $income = $row_income['income'];
    $income_id = $row_income['income_id'];
}

// Fetch the user's expenses without 'description'
$sql_expenses = "SELECT amount, category, expense_id FROM expenses WHERE user_id = '$user_id'";
$result_expenses = $conn->query($sql_expenses);

$_SESSION['msg'] = 'Income has been updated successfully!';

$expenses = [];
$total_expenses = 0;

if ($result_expenses->num_rows > 0) {
    while ($row = $result_expenses->fetch_assoc()) {
        $expenses[] = $row;
        $total_expenses += $row['amount'];
    }
}

// Determine if the expenses are within the budget
$budget_status = ($total_expenses <= $income) ? 'Good' : 'Bad';


// Flying Alert Function
function showFlyingAlert($message, $className) {    
    echo <<<EOT
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var alertDiv = document.createElement("div");
            alertDiv.className = "$className";
            alertDiv.innerHTML = "$message";
            document.body.appendChild(alertDiv);

            // Triggering reflow to enable animation
            alertDiv.offsetWidth;

            // Add a class to trigger the fly-in animation
            alertDiv.style.left = "10px";

            // Remove the fly-in style after 3 seconds
            setTimeout(function () {
                alertDiv.style.left = "10px";
            }, 2000);

            // Add a class to trigger the fly-out animation after 3 seconds
            setTimeout(function () {
                alertDiv.style.left = "-300px";
            }, 4000);

            // Remove the element after the total duration of the animation (6 seconds) 
            setTimeout(function () {
                alertDiv.remove();
            }, 6000);
        });
    </script>
EOT;
}

// Display success or error messages if set
if (isset($_SESSION['msg'])) {
    $message = $_SESSION['msg'];
    $alertClass = (stripos($message, "successfully") !== false || stripos($message, "SUCCESSFUL") !== false) 
        ? "flying-success-alert" 
        : "flying-danger-alert";

    echo "<script>
        document.addEventListener('DOMContentLoaded', function() {
            showFlyingAlert('$message', '$alertClass');
        });
    </script>";
    unset($_SESSION['msg']);
}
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
    <div class="container mt-5">
        <!-- Button to go back to the Dashboard (aligned to the left) -->
        <div class="mt-4 text-start">
            <a href="expense.php" class="btn btn-primary">Go Back to Dashboard</a>  
        </div>

        <h1 class="text-center mb-4">Income and Expense Overview</h1>

        <!-- Display Income -->
        <div class="card shadow rounded">
            <div class="card-body">
                <h4 class="card-title">Your Income</h4>
                <p class="card-text">Income: &#8358;<?php echo number_format($income, 2); ?></p>
                <!-- Button to Update Income -->
                <a href="update_income.php?id=<?php echo $income_id; ?>" class="btn btn-warning">Update Income</a>
            </div>
        </div>

        <!-- Display Expenses -->
        <div class="card shadow rounded mt-4">
            <div class="card-body">
                <h4 class="card-title">Your Expenses</h4>
                <?php if (count($expenses) > 0): ?>
                    <ul class="list-group">
                        <?php foreach ($expenses as $expense): ?>
                            <li class="list-group-item">
                                <strong><?php echo htmlspecialchars($expense['category']); ?>:</strong> 
                                &#8358;<?php echo number_format($expense['amount'], 2); ?>
                                <!-- Buttons for Update and Delete -->
                                <a href="update_expense.php?id=<?php echo $expense['expense_id']; ?>" class="btn btn-warning btn-sm float-end ml-2">Update</a>
                                <a href="delete_expense.php?id=<?php echo $expense['expense_id']; ?>" class="btn btn-danger btn-sm float-end">Delete</a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p>No expenses entered yet.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Display Total Expenses and Budget Status -->
        <div class="total-expenses mt-4">
            <h5>Total Expenses: &#8358;<?php echo number_format($total_expenses, 2); ?></h5>
            <h5 class="<?php echo ($budget_status == 'Good') ? 'good' : 'bad'; ?>">
                Expenses Status: <?php echo $budget_status; ?>
            </h5>
        </div>

        <!-- Button to view the chart (aligned to the left) -->
        <div class="mt-4 text-center">
            <a href="charts.php" class="btn btn-success">View Expense Chart</a>
        </div>

    </div>
</body>
</html>

<?php
$conn->close();
?>

<style>
        body {
            background-color: #f4f4f4;
        }
        .card {
            background-color: rgba(255, 255, 255, 0.9);
            margin-top: 20px;
        }
        .total-expenses {
            font-size: 1.2rem;
            margin-top: 20px;
        }
        .good {
            color: green;
        }
        .bad {
            color: red;
        }
        .flying-success-alert{
        position: fixed;
        z-index: 11111111111111;
        top: 15px;
        left: -300px;
        background-color: #4caf50;
        color: #fff;
        padding: 10px;
        border-radius: 5px;
        transition: left 1.5s ease-in-out;
    }
    .flying-danger-alert {
        position: fixed;
        z-index: 11111111111111;
        top: 15px;
        left: -300px;
        background-color: #FF5252;
        color: #fff;
        padding: 10px;
        border-radius: 5px;
        transition: left 1.5s ease-in-out;
    }
    </style>
