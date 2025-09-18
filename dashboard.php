<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch notes for this user
$stmt = $conn->prepare("SELECT id, title FROM notes WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SecureNotes</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(120deg, #84fab0, #8fd3f4);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            background: #fff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.2);
            width: 90%;
            max-width: 700px;
            animation: fadeIn 0.8s ease-in-out;
        }
        h1 {
            margin: 0;
            text-align: center;
            color: #0077b6;
            animation: slideDown 0.6s ease-in-out;
        }
        .notes {
            margin-top: 20px;
            list-style: none;
            padding: 0;
        }
        .notes li {
            background: #f1faff;
            margin-bottom: 12px;
            padding: 15px;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
            transition: transform 0.2s ease;
            animation: fadeIn 1s ease-in-out;
        }
        .notes li:hover {
            transform: scale(1.03);
        }
        a {
            text-decoration: none;
            color: #0077b6;
            font-weight: bold;
            transition: 0.3s;
        }
        a:hover {
            color: #023e8a;
        }
        .actions a {
            margin-left: 15px;
            background: #ff477e;
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 14px;
        }
        .actions a:hover {
            background: #e63973;
        }
        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 18px;
            background: #0077b6;
            color: white;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn:hover {
            background: #023e8a;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes slideDown {
            from { transform: translateY(-20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📒 My Notes</h1>
        <ul class="notes">
            <?php while ($row = $result->fetch_assoc()) { ?>
                <li>
                    <a href="view_note.php?id=<?php echo $row['id']; ?>">
                        <?php echo htmlspecialchars($row['title']); ?>
                    </a>
                    <div class="actions">
                        <a href="delete_note.php?id=<?php echo $row['id']; ?>">Delete</a>
                    </div>
                </li>
            <?php } ?>
        </ul>
        <a class="btn" href="add_note.php">➕ Add Note</a>
        <a class="btn" href="logout.php" style="background:#ff6b6b;">🚪 Logout</a>
    </div>
</body>
</html>
