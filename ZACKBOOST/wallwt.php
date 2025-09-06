<?php
include 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized");
}

$user_id = $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $amount = $_POST['amount'];

    $stmt = $conn->prepare("UPDATE users SET balance = balance + ? WHERE id=?");
    $stmt->bind_param("di", $amount, $user_id);

    if ($stmt->execute()) {
        $conn->query("INSERT INTO transactions (user_id, amount, type) VALUES ($user_id, $amount, 'add_funds')");
        echo "Funds added!";
    } else {
        echo "Error: " . $stmt->error;
    }
}

// Get balance
if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $result = $conn->query("SELECT balance FROM users WHERE id=$user_id");
    $row = $result->fetch_assoc();
    echo json_encode($row);
}
?>
