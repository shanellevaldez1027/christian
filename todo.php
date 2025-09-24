<?php
session_start();
require 'db.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
$user_id = $_SESSION['user_id'];

// Add task
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['task'])) {
    $task = trim($_POST['task']);
    if ($task) {
        $stmt = $conn->prepare("INSERT INTO todos (user_id, task) VALUES (?, ?)");
        $stmt->bind_param("is", $user_id, $task);
        $stmt->execute();
        $stmt->close();
    }
}

// Fetch tasks
$stmt = $conn->prepare("SELECT id, task, is_done, created_at FROM todos WHERE user_id = ? ORDER BY id DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$tasks = $stmt->get_result();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>To-Do</title></head>
<body>
  <h2><?=htmlspecialchars($_SESSION['username'])?>'s To-Do List</h2>
  <?php if(isset($_SESSION['msg'])) { echo "<p>".$_SESSION['msg']."</p>"; unset($_SESSION['msg']); } ?>
  <form method="post">
    <input name="task" placeholder="New task"><button type="submit">Add</button>
  </form>
  <ul>
    <?php while ($row = $tasks->fetch_assoc()): ?>
      <li>
        <?=htmlspecialchars($row['task'])?> 
        <form method="post" action="sendmail.php" style="display:inline">
          <input type="hidden" name="task_id" value="<?= $row['id'] ?>">
          <button type="submit">Notify</button>
        </form>
      </li>
    <?php endwhile; ?>
  </ul>
  <p><a href="logout.php">Logout</a></p>
</body>
</html>
