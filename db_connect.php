<?php
$host = "localhost";
$dbname = "buoi2_php";
$username = "root";      // sửa nếu khác
$password = "";          // cố tình nhập sai để test

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $username,
        $password
    );
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Hệ thống đang bảo trì, vui lòng quay lại sau");
}
