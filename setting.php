<?php

session_start();

// Ensure the user is an admin
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: admin_login.php");
    exit;
}

include "config/db.php"; // Database connection

// Fetch admin details
$admin_id = $_SESSION['admin_id']; 
$admin_query = "SELECT username, email FROM admin WHERE admin_id = $admin_id";
$admin_result = $conn->query($admin_query);

if (!$admin_result || $admin_result->num_rows === 0) {
    die("Admin details not found.");
}

$admin = $admin_result->fetch_assoc();

// Handle form submission for updating admin details
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $conn->real_escape_string(trim($_POST['username'])); // Use 'username' instead of 'name'
    $email = $conn->real_escape_string(trim($_POST['email']));
    $password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : null;

    // Update query
    $update_query = "UPDATE admin SET username = '$username', email = '$email'"; // Use 'admin' instead of 'users'
    if ($password) {
        $update_query .= ", password = '$password'";
    }
    $update_query .= " WHERE admin_id = $admin_id";

    if ($conn->query($update_query)) {
        $_SESSION['msg'] = "Details updated successfully.";
    } else {
        $_SESSION['msg'] = "Error updating details: " . $conn->error;
    }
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
    <title>Admin Settings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h1 class="text-center text-primary">Admin Settings</h1>

        <div class="card shadow">

            <form method="POST" action="">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label> <!-- Changed from 'name' to 'username' -->
                    <input type="text" name="username" id="username" class="form-control" value="<?php echo htmlspecialchars($admin['username']); ?>" required> <!-- Updated 'name' to 'username' -->
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control" value="<?php echo htmlspecialchars($admin['email']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password (Leave blank to keep current password)</label>
                    <input type="password" name="password" id="password" class="form-control">
                </div>
                <button type="submit" class="btn btn-primary w-100">Update</button>
            </form>
        </div>
        <div class="mt-3 text-center">
            <a href="admin_dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<style>
    body {
        background-color: #f8f9fa;
    }
    .container {
        margin-top: 50px;
        max-width: 600px;
    }
    .card {
        padding: 20px;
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