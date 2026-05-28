<?php

session_start();

// Ensure the user is an admin (uncomment the following lines if needed)
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: admin_login.php");
    exit;
}

include "config/db.php"; // Database connection

$admin_id = $_SESSION['admin_id'];

// Fetch total users
$total_users_query = "SELECT COUNT(*) as total_users FROM users";
$total_users_result = $conn->query($total_users_query);

// Error handling for total users query
if (!$total_users_result) {
    die("Error fetching total users: " . $conn->error);
}

$total_users = $total_users_result->fetch_assoc()['total_users'];

// Fetch total income across all users
$total_income_query = "SELECT SUM(i.income) as total_income FROM incomes i";
$total_income_result = $conn->query($total_income_query);

if (!$total_income_result) {
    die("Error fetching total income: " . $conn->error);
}

$total_income = $total_income_result->fetch_assoc()['total_income'] ?? 0; // Default to 0 if no income

// Fetch total expenses across all users
$total_expenses_query = "SELECT COUNT(*) as total_expenses FROM expenses";
$total_expenses_result = $conn->query($total_expenses_query);

if (!$total_expenses_result) {
    die("Error fetching total expenses: " . $conn->error);
}

$total_expenses = $total_expenses_result->fetch_assoc()['total_expenses'];

// Fetch all user details, including income from the incomes table
$users_query = "
    SELECT u.user_id, u.name, u.age, u.profession, u.gender, i.income 
    FROM users u 
    LEFT JOIN incomes i ON u.user_id = i.user_id
    ORDER BY u.name ASC
";
$users_result = $conn->query($users_query);

// Error handling for users query
if (!$users_result) {
    die("Error fetching user data: " . $conn->error);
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
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navbar with dropdown -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <a class="navbar-brand text-primary" href="#">Admin Dashboard</a>
            <div class="ms-auto dropdown">
                <button class="btn btn-secondary dropdown-toggle" type="button" id="adminMenu" data-bs-toggle="dropdown" aria-expanded="false">
                    Admin
                </button>
                <ul class="dropdown-menu dropdown-menu-right" aria-labelledby="adminMenu">
                    <li><a class="dropdown-item" href="setting.php">Settings</a></li>
                    <li><a class="dropdown-item" href="admin_logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h1 class="text-center text-primary">Admin Dashboard</h1>

        <!-- Total Users Card -->
        <div class="card shadow p-3 mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <h4>Total Users:</h4>
                <h4 class="text-success"><?php echo $total_users; ?></h4>
            </div>
        </div>

        <!-- Total Income Card -->
        <div class="card shadow p-3 mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <h4>Total Income:</h4>
                <h4 class="text-success"><?php echo number_format($total_income, 2); ?></h4>
            </div>
        </div>

        <!-- Total Expenses Card -->
        <div class="card shadow p-3 mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <h4>Total Expenses:</h4>
                <h4 class="text-danger"><?php echo $total_expenses; ?></h4>
            </div>
        </div>

        <!-- Users and Income Table -->
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">All Users and Income</h5>
            </div>
            <div class="card-body table-container">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Age</th>
                            <th>Profession</th>
                            <th>Gender</th>
                            <th>Income</th>
                            <th>View Expenses</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if ($users_result->num_rows > 0): ?>
                        <?php while ($row = $users_result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars(ucfirst($row['name'])); ?></td>
                                <td><?php echo htmlspecialchars($row['age']); ?></td>
                                <td><?php echo htmlspecialchars($row['profession']); ?></td>
                                <td><?php echo htmlspecialchars($row['gender']); ?></td>
                                <td><?php echo htmlspecialchars($row['income'] ?? 'N/A'); ?></td>
                                <td>
                                    <!-- Button to view expenses -->
                                    <a href="user_expense.php?user_id=<?php echo $row['user_id']; ?>" class="btn btn-info">View Expenses</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">No users found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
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
    .dropdown-menu-right {
        right: 0;
        left: auto;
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