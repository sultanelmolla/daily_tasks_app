<?php
session_start();
require 'db.php';

$message = '';

if (isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action == 'register') {
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        if ($stmt->execute([$username, $email, $password])) {
            $message = "تم تسجيل الحساب بنجاح! يمكنك تسجيل الدخول.";
        } else {
            $message = "حدث خطأ أثناء التسجيل.";
        }
    } elseif ($action == 'login') {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header('Location: dashboard.php');
            exit();
        } else {
            $message = "خطأ في البريد الإلكتروني أو كلمة المرور.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول أو إنشاء حساب</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <h1>نظام إدارة المهام</h1>

        <?php if (!empty($message)) : ?>
            <p class="message"><?php echo $message; ?></p>
        <?php endif; ?>

        <div class="forms">
            <form method="POST" class="form">
                <h2>تسجيل حساب جديد</h2>
                <input type="hidden" name="action" value="register">
                <input type="text" name="username" placeholder="اسم المستخدم" required>
                <input type="email" name="email" placeholder="البريد الإلكتروني" required>
                <input type="password" name="password" placeholder="كلمة المرور" required>
                <button type="submit">تسجيل</button>
            </form>

            <form method="POST" class="form">
                <h2>تسجيل الدخول</h2>
                <input type="hidden" name="action" value="login">
                <input type="email" name="email" placeholder="البريد الإلكتروني" required>
                <input type="password" name="password" placeholder="كلمة المرور" required>
                <button type="submit">دخول</button>
            </form>
        </div>
    </div>
</body>
</html>
