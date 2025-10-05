<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

include("../config/db.php");


if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit;
}


if(isset($_GET['id'])){
    $noticeId = intval($_GET['id']);

    $stmt = $conn->prepare("DELETE FROM notices WHERE id = ?");
    if($stmt === false){
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("i", $noticeId);

    if($stmt->execute()){
        $_SESSION['success'] = "Notice deleted successfully!";
    } else {
        $_SESSION['error'] = "Failed to delete notice: " . $stmt->error;
    }

    $stmt->close();
} else {
    $_SESSION['error'] = "No notice ID provided!";
}

$conn->close();


header("Location: dashboard.php");
exit;
?>
