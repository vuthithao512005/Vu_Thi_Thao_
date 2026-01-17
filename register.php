<?php
require 'db_connect.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Mã hóa mật khẩu
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO students (email, password) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt->execute([$email, $hash])) {
        $message = "Đăng ký thành công!";
    } else {
        $message = "Có lỗi xảy ra!";
    }
}
?>

<form method="post">
    <h2>Đăng ký</h2>
    Email: <input type="email" name="email" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit">Đăng ký</button>
</form>

<p><?= $message ?></p>
