<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT id, title, created_at FROM notes WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - SecureNotes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="gradient-bg">
    <div class="card fade-in">
        <h2>📂 My Notes</h2>
        <div class="notes-grid">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="note-card slide-up">
                    <a href="view_note.php?id=<?= $row['id'] ?>" class="note-link">
                        <h3><?= htmlspecialchars($row['title']) ?></h3>
                        <p class="note-date"><?= $row['created_at'] ?></p>
                    </a>
                </div>
            <?php endwhile; ?>
        </div>
        <div class="actions">
            <a href="add_note.php" class="btn">➕ Add Note</a>
            <a href="logout.php" class="btn danger">🚪 Logout</a>
        </div>
    </div>
</body>
</html>
