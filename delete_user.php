<?php
include 'db.php'; // เชื่อมต่อฐานข้อมูล

// ตรวจสอบว่ามี id ส่งมาหรือไม่ (การจัดการข้อผิดพลาด)
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // คำสั่งลบข้อมูล
    $sql = "DELETE FROM users WHERE id = $id";
    
    if (mysqli_query($conn, $sql)) {
        // ลบสำเร็จ กลับหน้าหลัก
        header("Location: account.php");
        exit();
    } else {
        // หากลบไม่สำเร็จ ให้แจ้งเตือน (ตรงตามเกณฑ์จัดการข้อผิดพลาด)
        echo "เกิดข้อผิดพลาด: " . mysqli_error($conn);
    }
} else {
    // ถ้าไม่มี id ให้เด้งกลับหน้าหลัก
    header("Location: account.php");
    exit();
}
?>