<?php

session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['user_id'];
$task_id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = ? AND user_id = ?");
$stmt->execute([$task_id, $user_id]);
$task = $stmt->fetch();

if (!$task) {
    echo "Task not found.";
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $due = $_POST['due_date'];
    $stmt = $pdo->prepare("UPDATE tasks SET title = ?, description = ?, due_date = ? WHERE id = ? AND user_id = ?");
    $stmt->execute([$title, $desc, $due, $task_id, $user_id]);
    header("Location: tasks.php");
    exit();
}

?>
<h2>Edit Task</h2>
<form method="post">
    <input type="text" name="title" value="<?= htmlspecialchars($task['title']) ?>" required><br>
    <textarea name="description" required><?= htmlspecialchars($task['description']) ?></textarea><br>
    <input type="date" name="due_date" value="<?= $task['due_date'] ?>" required><br>
    <button type="submit">Update Task</button>
</form>