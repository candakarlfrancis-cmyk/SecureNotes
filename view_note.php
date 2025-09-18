<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$note_id = $_GET['id'];

$stmt = $conn->prepare("SELECT title, content FROM notes WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $note_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$note = $result->fetch_assoc();

if (!$note) {
    die("Note not found or you don't have access.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Note - SecureNotes</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(120deg, #ffecd2, #fcb69f);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background: #fff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.2);
            width: 90%;
            max-width: 600px;
            animation: fadeIn 0.8s ease-in-out;
        }
        h1 {
            text-align: center;
            color: #e85d04;
            animation: slideDown 0.6s ease-in-out;
        }
        .note-box {
            margin-top: 20px;
            padding: 20px;
            background: #fff7f0;
            border-left: 6px solid #e85d04;
            border-radius: 10px;
            animation: fadeInUp 0.8s ease-in-out;
        }
        .note-box h2 {
            margin: 0 0 10px;
            color: #333;
        }
        .note-box p {
            color: #555;
            white-space: pre-line;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            background: #e85d04;
            padding: 10px 16px;
            color: white;
            border-radius: 8px;
            font-weight: bold;
            text-decoration: none;
            transition: 0.3s;
        }
        a:hover {
            background: #c94700;
        }
        @keyframes fadeIn {
            from {opacity:0;}
            to {opacity:1;}
        }
        @keyframes slideDown {
            from {transform: translateY(-20px); opacity:0;}
            to {transform: translateY(0); opacity:1;}
        }
        @keyframes fadeInUp {
            from {transform: translateY(20px); opacity:0;}
            to {transform: translateY(0); opacity:1;}
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📝 View Note</h1>
        <div class="note-box">
            <h2><?php echo htmlspecialchars($note['title']); ?></h2>
            <p><?php echo nl2br(htmlspecialchars($note['content'])); ?></p>
        </div>
        <a href="dashboard.php">⬅ Back to Dashboard</a>
    </div>
</body>
</html>
