<?php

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

// Check if the 'id' parameter exists in the URL
if (isset($_GET['id'])) {
    $income_id = $_GET['id'];

    // Fetch the income data for this user
    $sql = "SELECT income FROM incomes WHERE user_id = '$user_id' AND income_id = '$income_id' LIMIT 1";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Fetch the income data
        $row = $result->fetch_assoc();
        $income = $row['income'];
    } else {
        // Redirect if the income is not found
        header("Location: overview.php");
        exit;
    }
} else {
    // Redirect if the income ID is not provided
    header("Location: overview.php");
    exit;
}

// Handle form submission to update the income
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_income = $_POST['income'];

    // Validate the income input
    if (empty($new_income) || !is_numeric($new_income) || $new_income <= 0) {
        $error = "Please enter a valid income.";
    } else {
        // Update the income in the database
        $sql_update = "UPDATE incomes SET income = '$new_income' WHERE user_id = '$user_id' AND income_id = '$income_id'";
        
        if ($conn->query($sql_update) === TRUE) {
            // Redirect to the overview page after updating
            header("Location: overview.php");
            exit;
        } else {
            $error = "Error updating income: " . $conn->error;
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
        <h1 class="text-center mb-4">Update Your Income</h1>

        <!-- Display any error messages -->
        <?php if (isset($error)): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <!-- Income Update Form -->
        <div class="card shadow rounded">
            <div class="card-body">
                <form action="update_income.php?id=<?php echo $income_id; ?>" method="POST">
                    <div class="mb-3">
                        <label for="income" class="form-label">New Income</label>
                        <input type="number" name="income" id="income" class="form-control" value="<?php echo number_format($income, 2); ?>" required>
                    </div>
                    <button type="submit" class="btn btn-success">Update Income</button>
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