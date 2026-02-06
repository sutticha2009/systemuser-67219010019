<?php
include 'db.php'; // เรียกใช้การเชื่อมต่อจากไฟล์ db.php 
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายชื่อผู้ใช้</title>
    <style>
        .form-box {
            text-align: center;
            padding: 20px;
        }
        table {
            margin-top: 20px;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
        }
    </style>
</head>
<body>
<div class="form-box">
    <h1>รายชื่อผู้ใช้</h1>
    <h2><a href="add_user.php">➕ เพิ่มผู้ใช้ใหม่</a></h2>

    <table border="1" style="width: 100%;">
        <tr bgcolor="#eee">
            <td>id</td>
            <td>ชื่อ - สกุล</td>
            <td>อีเมล</td>
            <td>สิทธิ์การใช้งาน (Role)</td>
            <td>วันที่สร้าง</td>
            <td>จัดการ</td>
        </tr>
        <?php
        $sql = "SELECT * FROM `users`";
        $qr = mysqli_query($conn, $sql); // ใช้ $conn ให้ตรงกับใน db.php
        while ($row = mysqli_fetch_assoc($qr)) {
        ?>
            <tr>
                <td><?php echo $row['id'] ?></td>
                <td><?php echo $row['name'] ?></td>
                <td><?php echo $row['email'] ?></td>
                <td><?php echo $row['role'] ?></td>
                <td><?php echo $row['created_at'] ?></td>
                <td>
                    <a href="edit_user.php?id=<?= $row['id']; ?>">แก้ไข</a> | 
                    <a href="delete_user.php?id=<?= $row['id']; ?>" 
                    onclick="return confirm('ยืนยันการลบ?')">ลบ</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>