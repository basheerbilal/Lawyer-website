<?php
session_start();
include 'db_connect.php';

// Check Admin Login
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Check karein ke URL mein ID ayi hai ya nahi
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Delete Query
    $sql = "DELETE FROM cases WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        // Delete hone ke baad wapas dashboard par bhej do
        header("Location: dashboard.php"); 
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    // Agar ID nahi mili to wapas bhej do
    header("Location: dashboard.php");
}
?>