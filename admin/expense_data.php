<?php 

include'config/db.php';

session_start();

header('Content-Type: application/json');

$user_id = $_SESSION['user_id'];
$sql = "SELECT category, SUM(amount) AS total FROM expenses WHERE user_id = '$user_id' GROUP BY category";
$result = $conn->query($sql);

$categories = [];
$amounts = [];
while ($row = $result->fetch_assoc()) {
$categories[] = $row['category'];
$amounts[] = $row['total'];
}

echo json_encode(['categories' => $categories, 'amounts' => $amounts]);

?>