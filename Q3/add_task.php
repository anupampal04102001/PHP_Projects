<?php

session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $due = $_POST['due_date'];
    $uid = $_SESSION['user_id'];
    $stmt = $conn->prepare("INSERT INTO tasks (user_id, title, description, due_date) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $uid, $title, $desc, $due);
    $stmt->execute();
    header("Location: dashboard.php");
    exit;
}

?>

<form method="POST">
    Title: <input name="title" required><br>
    Description: <textarea name="description" required></textarea><br>
    Due Date: <input type="date" name="due_date" required><br>
    <button type="submit">Add Task</button>
</form>