<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

include("../config/db.php");

if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['notice_text'])) {

    $noticeText = trim($_POST['notice_text']);

    if (empty($noticeText)) {
        $_SESSION['error'] = "Notice text cannot be empty.";
        header("Location: dashboard.php");
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO notices (notice_text) VALUES (?)");
    if ($stmt === false) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("s", $noticeText);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Notice added successfully!";
    } else {
        $_SESSION['error'] = "Failed to add notice: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

    header("Location: dashboard.php");
    exit;
}
?>
