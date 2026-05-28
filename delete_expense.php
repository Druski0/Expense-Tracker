<?php

ob_start();

session_start();

include "partials/header.php";
include "config/db.php"; 

// Assuming user information is stored in session
if (!isset($_SESSION['user_id'])) {
    header("Location: portal.php");
    exit;
}


// Get the user ID from the session
$user_id = $_SESSION['user_id'];
var_dump($_SESSION['user_id']);

// Check if the 'id' parameter exists in the URL
if (isset($_GET['id'])) {
    $expense_id = $_GET['id'];

    // Fetch the expense details to show before deleting (optional)
    $sql_expense = "SELECT * FROM expenses WHERE user_id = '$user_id' AND expense_id = '$expense_id'";
    $result_expense = $conn->query($sql_expense);

    if ($result_expense->num_rows > 0) {
        $expense = $result_expense->fetch_assoc();
    } else {
        // Redirect if the expense doesn't exist
        header("Location: overview.php");
        exit;
    }
} else {
    // Redirect if the expense ID is not provided
    header("Location: overview.php");
    exit;
}

// Handle form submission for deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Delete the expense for this user
    $sql_delete = "DELETE FROM expenses WHERE user_id = '$user_id' AND expense_id = '$expense_id'";

    if ($conn->query($sql_delete) === TRUE) {
        // Redirect back to the overview page after deletion
        $_SESSION['msg'] = "Expense deleted successfully!";
        header("Location: overview.php");
        exit;
    } else {
        // Handle error if the deletion fails
        $error = "Error deleting expense: " . $conn->error;
    }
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

ob_end_flush();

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
        <h1 class="text-center mb-4">Delete Expense</h1>

        <!-- Display any error messages -->
        <?php if (isset($error)): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <!-- Confirmation message -->
        <div class="card shadow rounded">
            <div class="card-body">
                <h4 class="card-title">Are you sure you want to delete this expense?</h4>
                <p><strong>Category:</strong> <?php echo htmlspecialchars($expense['category']); ?></p>
                <p><strong>Amount:</strong> &#8358;<?php echo number_format($expense['amount'], 2); ?></p>

                <form action="delete_expense.php?id=<?php echo $expense_id; ?>" method="POST">
                    <button type="submit" class="btn btn-danger">Yes, Delete</button>
                    <a href="overview.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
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