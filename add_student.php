<?php
include "db_connect.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $student_code = $_POST['student_code'];
    $email = $_POST['email'];

    $sql = "INSERT INTO students (fullname, student_code, email)
            VALUES (:fullname, :student_code, :email)";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':fullname' => $fullname,
        ':student_code' => $student_code,
        ':email' => $email
    ]);

    $message = "Thêm sinh viên thành công!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Thêm sinh viên</title>
</head>
<body>

<h2>Thêm sinh viên</h2>

<form method="POST">
    <input type="text" name="fullname" placeholder="Họ tên" required><br><br>
    <input type="text" name="student_code" placeholder="Mã SV" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <button type="submit">Thêm mới</button>
</form>

<p style="color:green;"><?php echo $message; ?></p>

</body>
</html>
