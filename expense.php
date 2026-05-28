<?php

ob_start();

session_start();

// include "partials/header.php";
include "config/db.php";

// // Ensure the student's ID is provided in the URL
// if (isset($_GET['user_id'])) {
//     $user_id = htmlspecialchars($_GET['user_id']); // Sanitize input
// }
// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: portal.php");
    exit;
}
var_dump($_SESSION['user_id']);

$user_id = $_SESSION['user_id'];
$name = $_SESSION['name'];
$profession = $_SESSION['prof'];

// Initialize errors array for both forms
$income_errors = [];
$expense_errors = [];

// Handle Income Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['income'])) {
        $income = $_POST['income'];

        // Validate Income
        if (empty($income)) {
            $income_errors['income'] = "Income is required.";
        } elseif (!is_numeric($income) || $income <= 0) {
            $income_errors['income'] = "Income must be a positive number.";
        }

        // Process Income if valid
        if (empty($income_errors)) {
            $income_id = uniqid();
            $sql = "INSERT INTO incomes (income_id, user_id, income) VALUES ('$income_id', '$user_id', '$income')";

            if ($conn->query($sql) === TRUE) {
                $_SESSION['msg'] = "Income successfully added!";
                header("Location: expense.php");
                exit;
            } else {
                $income_errors['sql'] = "Error adding income: " . $conn->error;
            }
        }
    }

    // Handle Expense Form Submission
    if (isset($_POST['expense_amount'])) {
        $expense_amount = $_POST['expense_amount'];
        $expense_category = $_POST['expense_category'];

        // Validate Expense Amount
        if (empty($expense_amount)) {
            $expense_errors['expense_amount'] = "Expense amount is required.";
        } elseif (!is_numeric($expense_amount) || $expense_amount <= 0) {
            $expense_errors['expense_amount'] = "Expense amount must be a positive number.";
        }

        // Validate Expense Category
        if (empty($expense_category)) {
            $expense_errors['expense_category'] = "Expense category is required.";
        }

        // Process Expense if valid
        if (empty($expense_errors)) {
            $expense_id = uniqid();
            $sql = "INSERT INTO expenses (expense_id, user_id, amount, category) 
                    VALUES ('$expense_id', '$user_id', '$expense_amount', '$expense_category')";

            if ($conn->query($sql) === TRUE) {
                $_SESSION['msg'] = "Expense successfully added!";
                header("Location: expense.php");
                exit;
            } else {
                $expense_errors['sql'] = "Error adding expense: " . $conn->error;
            }
        }
    }
}

ob_end_flush(); 

// Function to display flying alert
function showFlyingAlert($message, $className) {
    echo <<<EOT
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var alertDiv = document.createElement("div");
            alertDiv.className = "$className";
            alertDiv.innerHTML = "$message";
            document.body.appendChild(alertDiv);

            // Trigger reflow for animation
            alertDiv.offsetWidth;
            alertDiv.style.left = "10px";

            // Fly out and remove after timeout
            setTimeout(() => alertDiv.style.left = "-300px", 4000);
            setTimeout(() => alertDiv.remove(), 6000);
        });
    </script>
EOT;
}

// Show success or error message if set
if (isset($_SESSION['msg'])) {
    $message = $_SESSION['msg'];
    $alertClass = (strpos($message, "successfully") !== false) ? "flying-success-alert" : "flying-danger-alert";
    showFlyingAlert($message, $alertClass);
    unset($_SESSION['msg']);
}
?>

<DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expense Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- JavaScript to handle auto logout -->
    <!-- <script>
        // JavaScript to send a request to the server when the user leaves the page
        window.onbeforeunload = function () {
            // Make a GET request to logout.php when the user leaves
            fetch('logout.php', { method: 'GET' })
                .then(response => response.text())
                .then(data => {
                    // You can log the response from the server if needed
                    console.log(data);
                });
        };
    </script> -->
</head>
<body>

    <div class="container d-flex justify-content-center">
        <div class="card shadow rounded w-100 income-card" style="max-width: 700px;">
            <div class="row g-0">
                <!-- Left Section -->
                <div class="col-md-5 left-section d-flex flex-column justify-content-center align-items-start">
                    <h2 class="text-primary mb-2">Welcome,</h2>
                    <h3 class="fw-bold"><?php echo htmlspecialchars(strtoupper($name)); ?></h3>
                    <p class="text-muted mb-1">Profession:</p>
                    <p class="fs-5"><?php echo htmlspecialchars($profession); ?></p>
                </div>
                <!-- Right Section -->
                <div class="col-md-7 right-section">
                    <h4 class="text-secondary mb-3">Enter Your Income</h4>
                    <form method="POST">
                    <div class="mb-3">
                        <label for="income" class="form-label">Income</label>
                        <input type="number" name="income" id="income" class="form-control" placeholder="Enter your income" value="<?php echo isset($income) ? htmlspecialchars($income) : ''; ?>">
                        <?php if (isset($income_errors['income'])): ?>
                            <div class="text-danger"><?php echo $income_errors['income']; ?></div>
                        <?php endif; ?>
                    </div>

                        <button type="submit" class="btn btn-primary w-100">Submit Income</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Expense Form Section -->
    <div class="container expense-form-container">
        <div class="expense-card">
            <h4 class="text-center mb-4">Add an Expense</h4>
            <form method="POST">
                <div class="mb-3">
                    <label for="expense_amount" class="form-label">Expense Amount</label>
                    <input type="number" name="expense_amount" id="expense_amount" class="form-control" placeholder="Enter expense amount" required>
                </div>
                <div class="mb-3">
                    <label for="expense_category" class="form-label">Expense Category</label>
                    <select name="expense_category" id="expense_category" class="form-select" required>
                        <option value="" disabled selected>Select a category</option>
                        <option value="Food">Food</option>
                        <option value="Transport">Transport</option>
                        <option value="Bills">Bills</option>
                        <option value="Entertainment">Entertainment</option>
                        <option value="Others">Others</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-custom w-100">Add Expense</button>
            </form>
        </div>
    </div>
    <!-- Button to go to the Overview page -->
    <div class="mt-4 text-center">
        <a href="overview.php" class="btn btn-primary">Go to Overview</a>
    </div>

</body>
</html>


<style>
    body {
        background-color: #f4f4f4;
    }
    .card {
        background-color: rgba(255, 255, 255, 0.9);
    }
    .income-card {
        margin-top: 20px;
    }
    .left-section {
        background-color: #f8f9fa;
        padding: 20px;
        border-radius: 0.5rem 0 0 0.5rem;
    }
    .right-section {
        padding: 20px;
    }
    .expense-form-container {
        margin-top: 40px;
    }
    .expense-card {
        background-color: #fff;
        padding: 20px;
        border-radius: 0.5rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    .expense-card h4 {
        color: #17a2b8;
    }
    .btn-custom {
        background-color: #17a2b8;
        color: #fff;
    }
    .btn-custom:hover {
        background-color: #138f99;
        color: #fff;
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

