<?php
// แก้ชื่อตัวแปรให้ตรงกัน (ในไฟล์อื่นคุณใช้ $conn)
$conn = mysqli_connect("localhost", "root", "", "systemuserr");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>