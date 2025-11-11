<?php
$servername = "localhost:9000";   // Tên máy chủ (mặc định localhost)
$username   = "root";        // Tên đăng nhập MySQL
$password   = "thuy2005.";            // Mật khẩu (mặc định trống nếu dùng XAMPP)
$database   = "quanlythuocankhang"; // Tên cơ sở dữ liệu bạn đã tạo

// Tạo kết nối MySQLi
$conn = new mysqli($host, $user, $pass, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);

// Thiết lập mã hóa UTF-8 để đọc tiếng Việt
$conn->set_charset("utf8");
?>
