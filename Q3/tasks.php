<?php

session_start();
include 'db.php'; 

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_task'])) {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $due = $_POST['due_date'];
    $stmt = $pdo->prepare("INSERT INTO tasks (user_id, title, description, due_date) VALUES (?, ?, ?, ?)");
    $stmt->execute([$user_id, $title, $desc, $due]);
}

if (isset($_GET['complete'])) {
    $task_id = $_GET['complete'];
    $stmt = $pdo->prepare("UPDATE tasks SET is_completed = 1 WHERE id = ? AND user_id = ?");
    $stmt->execute([$task_id, $user_id]);
}

if (isset($_GET['delete'])) {
    $task_id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ? AND user_id = ?");
    $stmt->execute([$task_id, $user_id]);
}

$stmt = $pdo->prepare("SELECT * FROM tasks WHERE user_id = ? ORDER BY due_date ASC");
$stmt->execute([$user_id]);
$tasks = $stmt->fetchAll();

?>

<h2>Your Tasks</h2>
<table border="1">
    <tr>
        <th>Title</th><th>Description</th><th>Due Date</th><th>Status</th><th>Actions</th>
    </tr>
    <?php foreach ($tasks as $row): ?>
    <tr>
        <td><?= htmlspecialchars($row['title']) ?></td>
        <td><?= htmlspecialchars($row['description']) ?></td>
        <td><?= $row['due_date'] ?></td>
        <td><?= $row['is_completed'] ? 'Completed' : 'Pending' ?></td>
        <td>
            <?php if (!$row['is_completed']): ?>
                <a href="?complete=<?= $row['id'] ?>">Mark Complete</a>
            <?php endif; ?>
            <a href="edit_task.php?id=<?= $row['id'] ?>">Edit</a>
            <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete task?')">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<h3>Add New Task</h3>
<form method="post">
    <input type="text" name="title" placeholder="Title" required><br>
    <textarea name="description" placeholder="Description" required></textarea><br>
    <input type="date" name="due_date" required><br>
    <button type="submit" name="add_task">Add Task</button>
</form>