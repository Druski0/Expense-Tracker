<?php
session_start(); 

ob_start(); 

include "partials/header.php"; 
include "config/db.php"; 


// Initialize variables
$name = $age = $gender = $prof = "";
$err = []; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validate Name
    if (empty(trim($_POST['name']))) {
        $err['name'] = "Student name is required.";
    } elseif (!preg_match("/^[a-zA-Z\s'-]+$/", $_POST['name'])) {
        $err['name'] = "Student name can only contain letters, spaces, apostrophes, and hyphens.";
    } else {
        $name = htmlspecialchars(trim($_POST['name']));
    }

    // Validate Age
    if (empty($_POST['age'])) {
        $err['age'] = 'Age is required';
    } elseif (!is_numeric($_POST['age']) || $_POST['age'] <= 0 || $_POST['age'] > 120) {
        $err['age'] = 'Please enter a valid age between 1 and 120';
    } else {
        $age = htmlspecialchars(trim($_POST['age']));
    }

    // Validate Gender
    if (empty($_POST['gender'])) {
        $err['gender'] = "Gender is required.";
    } elseif (!in_array($_POST['gender'], ['Male', 'Female', 'Other'])) {
        $err['gender'] = "Invalid gender selection.";
    } else {
        $gender = htmlspecialchars($_POST['gender']);
    }

    // Validate Profession
    if (empty(trim($_POST['prof']))) {
        $err['prof'] = "Profession is required.";
    } elseif (!preg_match("/^[a-zA-Z\s'-]+$/", $_POST['prof'])) {
        $err['prof'] = "Profession can only contain letters, spaces, apostrophes, and hyphens.";
    } else {
        $prof = htmlspecialchars(trim($_POST['prof']));
    }

    // Generate unique user ID
    $user_id = uniqid();

    // If no errors, process form (save to the database and redirect)
    if (empty($err)) {
        // SQL query to insert data into the database
        $sql = "INSERT INTO users (user_id, name, age, gender, profession) 
                VALUES ('$user_id','$name', '$age', '$gender', '$prof')";

        if ($conn->query($sql) === TRUE) {
            $_SESSION['user_id'] = $user_id;
            $_SESSION['name'] = $name;
            $_SESSION['prof'] = $prof;
         
            
            // Store the success message in session
            $_SESSION['msg'] = "Data has been successfully added!";
            
            // Redirect after successful insertion
            header("Location: expense.php");
            exit;
        } else {
            // Debugging: Log the error if SQL fails
            error_log('SQL Error: ' . $conn->error);
            echo "Error: " . $sql . "<br>" . $conn->error;
        }

        // Close the database connection
        $conn->close();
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

// Show message if available
if (isset($_SESSION['msg'])) {
    $message = $_SESSION['msg'];
    $alertClass = (stripos($message, "successfully") !== false || stripos($message, "SUCCESSFUL") !== false) 
        ? "flying-success-alert" 
        : "flying-danger-alert";

    showFlyingAlert($message, $alertClass);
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
    <div class="container-fluid min-vh-100" style="background: url('img/b9df7c1222d290e3cd602038592efea1.jpg') no-repeat center center; background-size: cover;">
        <div class="d-flex justify-content-center align-items-center min-vh-100">
            <div class="card p-4 shadow rounded" style="max-width: 400px; width: 100%; background-color: rgba(255, 255, 255, 0.8);">
                <h2 class="text-center text-primary">Expense Tracker</h2>
                <form method="POST" action="" class="py-3 rounded">
                    <div class="form-group mb-2">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" value="<?php echo $_POST['name'] ?? ''; ?>" placeholder="Enter name">
                        <small class="text-danger"><?php echo $err['name'] ?? ''; ?></small>
                    </div>
                    <div class="row mb-2">
                        <div class="col-md-6">
                            <label for="age" class="form-label">Age</label>
                            <input type="number" name="age" class="form-control" value="<?php echo $_POST['age'] ?? ''; ?>" placeholder="Enter age">
                            <small class="text-danger"><?php echo $err['age'] ?? ''; ?></small>
                        </div>
                        <div class="col-md-6">
                            <label for="gender" class="form-label">Gender</label>
                            <select name="gender" class="form-select">
                                <option value="" disabled <?php echo !isset($_POST['gender']) ? 'selected' : ''; ?>>Select gender</option>
                                <option value="Male" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                                <option value="Female" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                                <option value="Other" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                            </select>
                            <small class="text-danger"><?php echo $err['gender'] ?? ''; ?></small>
                        </div>
                    </div>
                    <div class="form-group mb-2">
                        <label for="prof" class="form-label">Profession</label>
                        <input type="text" name="prof" class="form-control" value="<?php echo $_POST['prof'] ?? ''; ?>" placeholder="Enter profession">
                        <small class="text-danger"><?php echo $err['prof'] ?? ''; ?></small>
                    </div>
                    <button type="submit" name="add_expense" class="btn btn-primary w-100 mt-3">Continue</button>
                </form>
            </div>
        </div>
    </div>


</body>
</html>

<style>
    input.form-control, select.form-select {
        font-size: 0.85rem; 
        padding: 10px 10px; 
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
