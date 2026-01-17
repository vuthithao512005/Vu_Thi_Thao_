<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Form POST</title>
</head>
<body>

<h2>Đăng ký</h2>

<form method="POST" action="">
    <input type="text" name="name" placeholder="Tên">
    <br><br>
    <input type="password" name="password" placeholder="Mật khẩu">
    <br><br>
    <button type="submit">Gửi</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<p>Đã nhận thông tin của <b>" . htmlspecialchars($_POST['name']) . "</b></p>";
}
?>

</body>
</html>
