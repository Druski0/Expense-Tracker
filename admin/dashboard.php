<?php

ob_start();

session_start();

include "partials/header.php"; 

$amount = $category = $date =  "";
$err = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Validate amount
    if (empty(trim($_POST['amount']))) {
        $err['amount'] = "Amount is required.";
    } elseif (!preg_match("/^\d+(\.\d{1,2})?$/", $_POST['amount'])) {
        $err['amount'] = "Amount must be a valid number with up to two decimal places.";
    } else {
        $amount = htmlspecialchars(trim($_POST['amount']));
    }
    
    // Validate category
    if (empty(trim($_POST['category']))) {
        $err['category'] = "Category is required.";
    } elseif (!preg_match("/^[a-zA-Z\s'-]+$/", $_POST['category'])) {
        $err['category'] = "Category can only contain letters, spaces, apostrophes, and hyphens.";
    } else {
        $category = htmlspecialchars(trim($_POST['category']));
    }

    // Validate date
    if (empty($_POST['date'])) {
        $err['date'] = "Date is required.";
    } else {
        $date = $_POST['date'];
        $dateFormatted = date_create($date);

        if (!$dateFormatted) {
            $err['date'] = "Invalid date format.";
        } else {
            $date = htmlspecialchars($date);
        }
    }


    $user_id = $_SESSION['user_id'];
    $expense_id = uniqid();

    // If no errors, insert data into the database
    if (empty($err)) {
        $sql = "INSERT INTO expenses (expense_id, user_id, amount, category, date) 
                VALUES ('$expense_id', '$user_id', '$amount', '$category', '$date')";

        if (mysqli_query($conn, $sql)) {
            $_SESSION['msg'] = "Expense added successfully!";
        } else {
            $err['sql'] = "Error: " . mysqli_error($conn);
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

<div class="container mt-5 ">
    <h2 class="text-teal">Expense Tracker Dashboard</h2>
    <form method="POST" action="" class="p-4 bg-light shadow rounded">
        <div class="form-group mb-3">
            <label for="amount" class="form-label">Amount</label>
            <input type="number" step="0.01" name="amount" class="form-control" placeholder="Enter amount" >
            <small class="text-danger"><?php echo $err['amount'] ?? ''; ?></small>
        </div>
        <div class="form-group mb-3">
            <label for="category" class="form-label">Category</label>
            <input type="text" name="category" class="form-control" value="<?php echo $category; ?>" >
            <small class="text-danger"><?php echo $err['category'] ?? ''; ?></small>
        </div>

        <div class="form-group mb-3">
            <label for="date" class="form-label">Date</label>
            <input type="date" name="date" class="form-control" value="<?php echo $date ?? ''; ?>">
            <small class="text-danger"><?php echo $err['date'] ?? ''; ?></small>
        </div>
        <button type="submit" name="add_expense" class="btn btn-teal w-100">Add Expense</button>
    </form>

    <?php if (isset($_SESSION['msg'])): ?>
        <div class="alert alert-success mt-3">
            <?php echo $_SESSION['msg']; unset($_SESSION['msg']); ?>
        </div>
    <?php endif; ?>

    <div class="form-group mb-3">
        <canvas id="expenseChart" class="p-3 bg-white shadow rounded"></canvas>
    </div>
</div>

<?php include "partials/footer.php"; ?>

<script>
    fetch('expense_data.php')
        .then(response => response.json())
        .then(data => {
            const ctx = document.getElementById('expenseChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: data.categories,
                    datasets: [{
                        label: 'Expenses',
                        data: data.amounts,
                        backgroundColor: 'rgba(255, 159, 64, 0.7)', 
                        borderColor: 'rgba(255, 99, 132, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        });
</script>

<style>
    body {
        background-color: #f8f9fa;
    }
    .text-teal {
        color: #20c997; 
    }
    .btn-teal {
        background-color: #20c997;
        color: white;
    }
    .btn-teal:hover {
        background-color: #17a589;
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
