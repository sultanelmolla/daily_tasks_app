<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM tasks WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم - مهامي</title>
    <link rel="stylesheet" href="assets/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="container">
        <h1>مرحباً <?php echo $_SESSION['username']; ?> 👋</h1>

        <a href="logout.php" class="logout-btn">تسجيل الخروج</a>

        <h2>إضافة مهمة جديدة</h2>
        <form action="add_task.php" method="POST">
            <input type="text" name="title" placeholder="عنوان المهمة" required>
            <button type="submit">إضافة</button>
        </form>

        <h2>قائمة المهام</h2>
        <?php if (count($tasks) > 0): ?>
            <ul class="task-list">
                <?php foreach ($tasks as $task): ?>
                    <li class="<?php echo $task['status'] == 'completed' ? 'completed' : ''; ?>">
                    <span class="task-title">
    <?php if ($task['status'] == 'completed'): ?>
        <i class="bi bi-check-circle-fill" style="color: gray;"></i>
    <?php else: ?>
        <i class="bi bi-clock-history" style="color: #4CAF50;"></i>
    <?php endif; ?>
    <?php echo htmlspecialchars($task['title']); ?>
</span>


                        <div>
                            <a href="edit_task.php?id=<?php echo $task['id']; ?>" title="تعديل">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <a href="#" onclick="confirmDelete(<?php echo $task['id']; ?>)" title="حذف">
                                <i class="bi bi-trash-fill" style="color:red;"></i>
                            </a>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>لا توجد مهام حالياً.</p>
        <?php endif; ?>
    </div>

    <script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'هل أنت متأكد؟',
            text: "لن تستطيع التراجع بعد الحذف!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'نعم، احذفها!'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'delete_task.php?id=' + id;
            }
        });
    }
    </script>
</body>
</html>
