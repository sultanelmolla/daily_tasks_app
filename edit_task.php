<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

if (!isset($_GET['id'])) {
    header('Location: dashboard.php');
    exit();
}

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM tasks WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
$task = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$task) {
    header('Location: dashboard.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE tasks SET title = ?, status = ? WHERE id = ? AND user_id = ?");
    $stmt->execute([$title, $status, $id, $_SESSION['user_id']]);
    
    header('Location: dashboard.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تعديل المهمة</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <h1>تعديل المهمة</h1>

        <form method="POST">
            <input type="text" name="title" value="<?php echo htmlspecialchars($task['title']); ?>" required>
            <select name="status">
                <option value="pending" <?php if ($task['status'] == 'pending') echo 'selected'; ?>>قيد التنفيذ</option>
                <option value="completed" <?php if ($task['status'] == 'completed') echo 'selected'; ?>>مكتملة</option>
            </select>
            <button type="submit">تحديث</button>
        </form>

        <a href="dashboard.php">العودة</a>
    </div>
</body>
</html>
