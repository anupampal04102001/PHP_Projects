<?php

session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) exit;
$id = $_GET['id'];
$uid = $_SESSION['user_id'];
$stmt = $conn->prepare("UPDATE tasks SET is_completed = 1 WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $id, $uid);
$stmt->execute();
header("Location: dashboard.php");

?>