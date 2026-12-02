<?php
session_start();

if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include 'database.php';
if (isset($_POST['delete'])) {

    $matric = $_POST['matric'];

    $sql = "DELETE FROM users WHERE matric = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $matric);

    if ($stmt->execute()) {
        header("Location: users.php");
        exit();
    } else {
        echo "Error deleting record: " . $stmt->error;
    }
}
?>