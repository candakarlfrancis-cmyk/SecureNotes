<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $note = $_POST['note'];  // still reading from form textarea
    $user_id = $_SESSION['user_id'];

    // use 'content' instead of 'note'
    $stmt = $conn->prepare("INSERT INTO notes (user_id, title, content) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $title, $note);

    if ($stmt->execute()) {
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Note - SecureNotes</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(120deg, #fbc2eb, #a6c1ee);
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
            max-width: 500px;
            animation: fadeIn 0.8s ease-in-out;
        }
        h1 {
            text-align: center;
            color: #6a0572;
            margin-bottom: 20px;
            animation: slideDown 0.6s ease-in-out;
        }
        label {
            font-weight: bold;
            display: block;
            margin: 10px 0 5px;
            color: #333;
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 2px solid #ddd;
            border-radius: 10px;
            transition: border 0.3s;
        }
        input:focus, textarea:focus {
            border: 2px solid #6a0572;
            outline: none;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #6a0572;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background: #4a034f;
        }
        a {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #6a0572;
            text-decoration: none;
            font-weight: bold;
        }
        a:hover {
            color: #4a034f;
        }
        @keyframes fadeIn {
            from {opacity:0;}
            to {opacity:1;}
        }
        @keyframes slideDown {
            from {transform: translateY(-20px); opacity:0;}
            to {transform: translateY(0); opacity:1;}
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>➕ Add a New Note</h1>
        <form method="POST">
            <label for="title">Title</label>
            <input type="text" name="title" required>
            <label for="note">Note</label>
            <textarea name="note" rows="5" required></textarea>
            <button type="submit">Save Note</button>
        </form>
        <a href="dashboard.php">⬅ Back to Dashboard</a>
    </div>
</body>
</html>
