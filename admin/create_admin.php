<?php
include("../config/db.php"); 

$admin_username = "admin";
$admin_email = "admin@example.com";
$admin_password = password_hash("admin123", PASSWORD_DEFAULT); 

$sql = "INSERT INTO admin (username, email, password) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $admin_username, $admin_email, $admin_password);
$stmt->execute();

echo "Admin created successfully!";

$stmt->close();
$conn->close();
?>
