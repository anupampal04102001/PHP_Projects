<?php
session_start();
include 'db.php';

// Redirect to login if user is not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user data from database
$sql = "SELECT name, email, join_date, photo FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($name, $email, $join_date, $photo);
$stmt->fetch();
$stmt->close();

// Determine profile photo URL
$defaultPhoto = 'https://via.placeholder.com/150';
$photoPath = 'uploads/' . $photo;
$photoURL = (!empty($photo) && file_exists($photoPath)) ? $photoPath : $defaultPhoto;

// Handle join date display
$displayJoinDate = ($join_date !== '0000-00-00') ? $join_date : date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .profile-photo {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
        }
    </style>
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header text-center">
            <h4>User Profile</h4>
        </div>
        <div class="card-body text-center">
            <img src="<?= $photoURL ?>" class="profile-photo mb-3" alt="Profile Photo">
            <h5><?= htmlspecialchars($name) ?></h5>
            <p>Email: <?= htmlspecialchars($email) ?></p>
            <p>Joined: <?= htmlspecialchars($displayJoinDate) ?></p>

            <form action="update_photo.php" method="POST" enctype="multipart/form-data" class="mt-4">
                <div class="mb-3">
                    <input type="file" name="profile_photo" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary">Update Photo</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
