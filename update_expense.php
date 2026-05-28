<?php

session_start();

include "partials/header.php";
include "config/db.php";

// Assuming user information is stored in session
if (!isset($_SESSION['user_id'])) {
    header("Location: portal.php");
    exit;
}

// Include the database connection


// Get the user ID from the session
$user_id = $_SESSION['user_id'];
var_dump($_SESSION['user_id']);
var_dump($_GET['id']);

// Check if the 'id' parameter exists in the URL
if (isset($_GET['id'])) {
    $expense_id = $_GET['id'];

    // Fetch the expense data for this user
    $sql = "SELECT amount, category FROM expenses WHERE user_id = '$user_id' AND expense_id = '$expense_id' LIMIT 1";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Fetch the expense data
        $row = $result->fetch_assoc();
        $amount = $row['amount'];
        $category = $row['category'];
    } else {
        // Redirect if the expense is not found
        header("Location: overview.php");
        exit;
    }
} else {
    // Redirect if the expense ID is not provided
    header("Location: overview.php");
    exit;
}

// Handle form submission to update the expense
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_amount = $_POST['amount'];
    $new_category = $_POST['category'];

    // Validate the input
    if (empty($new_amount) || !is_numeric($new_amount) || $new_amount <= 0) {
        $error = "Please enter a valid amount.";
    } elseif (empty($new_category)) {
        $error = "Please select a valid category.";
    } else {
        // Update the expense in the database
        $sql_update = "UPDATE expenses SET amount = '$new_amount', category = '$new_category' WHERE user_id = '$user_id' AND expense_id = '$expense_id'";
        
        if ($conn->query($sql_update) === TRUE) {
            // Redirect to the overview page after updating
            header("Location: overview.php");
            exit;
        } else {
            $error = "Error updating expense: " . $conn->error;
        }
    }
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
        <h1 class="text-center mb-4">Update Your Expense</h1>

        <!-- Display any error messages -->
        <?php if (isset($error)): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <!-- Expense Update Form -->
        <div class="card shadow rounded">
            <div class="card-body">
                <form action="update_expense.php?id=<?php echo $expense_id; ?>" method="POST">
                    <div class="mb-3">
                        <label for="amount" class="form-label">Amount</label>
                        <input type="number" name="amount" id="amount" class="form-control" value="<?php echo number_format($amount, 2); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="category" class="form-label">Category</label>
                        <select name="category" id="category" class="form-select" required>
                            <option value="Food" <?php echo ($category == 'Food') ? 'selected' : ''; ?>>Food</option>
                            <option value="Transport" <?php echo ($category == 'Transport') ? 'selected' : ''; ?>>Transport</option>
                            <option value="Entertainment" <?php echo ($category == 'Entertainment') ? 'selected' : ''; ?>>Entertainment</option>
                            <option value="Bills" <?php echo ($category == 'Bills') ? 'selected' : ''; ?>>Bills</option>
                            <!-- Add other categories as needed -->
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success">Update Expense</button>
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
</style>