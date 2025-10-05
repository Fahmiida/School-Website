<?php
include("../config/db.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $description = $_POST['description'];

    
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $targetDir = "uploadimage/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $fileName = time() . "_" . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
           
            $stmt = $conn->prepare("UPDATE pride SET title=?, description=?, image=? WHERE id=?");
            $stmt->bind_param("sssi", $title, $description, $fileName, $id);
        } else {
            die("Failed to upload image!");
        }
    } else {
       
        $stmt = $conn->prepare("UPDATE pride SET title=?, description=? WHERE id=?");
        $stmt->bind_param("ssi", $title, $description, $id);
    }

    if ($stmt->execute()) {
        $_SESSION['success'] = "Pride updated successfully!";
    } else {
        $_SESSION['error'] = "Error: " . $conn->error;
    }

    header("Location: dashboard.php");
    exit;
}
?>
