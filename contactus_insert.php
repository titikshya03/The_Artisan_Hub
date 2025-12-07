<?php
require_once 'dbcon.php';

$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

$qry = "INSERT INTO contactus_data (name, email, message) VALUES (?, ?, ?)";
$stmt = $conn->prepare($qry);
$stmt->bind_param("sss", $name, $email, $message);

if ($stmt->execute()) {
    echo "<script>alert('Thank You for Your Time! Message sent Successfully!'); window.location.href='index.php';</script>";
} else { 
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>