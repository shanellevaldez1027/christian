<?php
session_start();
include "config.php";

// if not logged in, redirect to login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_email = $_SESSION['email'];

// ✅ Add new todo
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['task'])) {
    $task = trim($_POST['task']);
    if (!empty($task)) {
        $stmt = $conn->prepare("INSERT INTO todos (user_id, task, status) VALUES (?, ?, 'pending')");
        $stmt->bind_param("is", $user_id, $task);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: index.php");
    exit();
}

// ✅ Mark as done (set completed_at)
if (isset($_GET['done'])) {
    $todo_id = intval($_GET['done']);
    $stmt = $conn->prepare("UPDATE todos SET status='done', completed_at=NOW() WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $todo_id, $user_id);
    $stmt->execute();
    $stmt->close();
    header("Location: index.php");
    exit();
}

// ✅ Delete todo
if (isset($_GET['delete'])) {
    $todo_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM todos WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $todo_id, $user_id);
    $stmt->execute();
    $stmt->close();
    header("Location: index.php");
    exit();
}

// ✅ Fetch todos
$stmt = $conn->prepare("SELECT id, task, status, created_at, completed_at FROM todos WHERE user_id=? ORDER BY id DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$todos = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My To-Do List</title>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
        }
        .container {
            width: 650px;
            background: white;
            padding: 40px;
            margin: 40px 0;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            animation: fadeIn 1s ease-in-out;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        h2 {
            margin: 0;
            color: #333;
            font-size: 24px;
        }
        .logout {
            background: #ff4b5c;
            color: white;
            padding: 10px 16px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
        }
        .logout:hover {
            background: #d63c4a;
        }
        form {
            margin-top: 25px;
            display: flex;
            gap: 10px;
        }
        form input[type="text"] {
            flex: 1;
            padding: 14px;
            border: 1px solid #ccc;
            border-radius: 12px;
            font-size: 16px;
            outline: none;
        }
        form input[type="text"]:focus {
            border-color: #667eea;
        }
        form button {
            padding: 14px 24px;
            border: none;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border-radius: 12px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: 0.3s;
        }
        form button:hover {
            background: linear-gradient(135deg, #5563c1, #5c3c8a);
        }
        ul {
            list-style: none;
            padding: 0;
            margin-top: 25px;
        }
        li {
            padding: 16px;
            margin-top: 12px;
            background: #f9f9f9;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            transition: 0.3s;
            box-shadow: 0 3px 6px rgba(0,0,0,0.08);
        }
        li:hover {
            background: #f1f1f1;
        }
        li.done {
            text-decoration: line-through;
            color: gray;
            background: #e6e6e6;
        }
        .task-info {
            flex: 1;
        }
        .task-info strong {
            font-size: 16px;
            color: #333;
        }
        .date {
            font-size: 13px;
            color: #666;
            margin-top: 5px;
        }
        .actions a {
            margin-left: 8px;
            text-decoration: none;
            font-size: 13px;
            padding: 8px 12px;
            border-radius: 8px;
            font-weight: bold;
        }
        .done-btn {
            background: #4caf50;
            color: white;
        }
        .done-btn:hover {
            background: #3d8b41;
        }
        .delete-btn {
            background: #ff4b5c;
            color: white;
        }
        .delete-btn:hover {
            background: #d63c4a;
        }
        .empty {
            margin-top: 20px;
            color: gray;
            text-align: center;
            font-size: 14px;
        }
        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(-20px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Welcome, <?php echo htmlspecialchars($user_email); ?> 👋</h2>
            <a href="logout.php" class="logout">Logout</a>
        </div>

        <form method="POST" action="">
            <input type="text" name="task" placeholder="✍️ Add new task..." required>
            <button type="submit">➕ Add</button>
        </form>

        <ul>
            <?php if (count($todos) > 0): ?>
                <?php foreach ($todos as $todo): ?>
                    <li class="<?php echo $todo['status'] == 'done' ? 'done' : ''; ?>">
                        <div class="task-info">
                            <strong><?php echo htmlspecialchars($todo['task']); ?></strong>
                            <div class="date">
                                📅 Added: <?php echo date("M d, Y h:i A", strtotime($todo['created_at'])); ?>
                                <?php if (!empty($todo['completed_at'])): ?>
                                    <br>✅ Completed: <?php echo date("M d, Y h:i A", strtotime($todo['completed_at'])); ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <span class="actions">
                            <?php if ($todo['status'] == 'pending'): ?>
                                <a href="?done=<?php echo $todo['id']; ?>" class="done-btn">Done</a>
                            <?php endif; ?>
                            <a href="?delete=<?php echo $todo['id']; ?>" class="delete-btn">Delete</a>
                        </span>
                    </li>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="empty">✨ No tasks yet. Start by adding one above!</p>
            <?php endif; ?>
        </ul>
    </div>
</body>
</html>
