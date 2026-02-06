<?php
// 1. เรียกใช้งานการเชื่อมต่อจากไฟล์กลางตามโจทย์ 
include 'db.php'; 

if (isset($_POST['save'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    // ใช้ password_hash เพื่อความปลอดภัยตามเกณฑ์การพัฒนาระบบ [cite: 50]
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // 2. คำสั่ง SQL เพิ่มข้อมูล พร้อมบันทึกเวลาปัจจุบัน (NOW()) [cite: 18]
    // หมายเหตุ: ตัวแปรการเชื่อมต่อต้องชื่อ $conn ให้ตรงกับใน db.php
    $sql = "INSERT INTO users (name, email, password, created_at) 
            VALUES ('$name', '$email', '$password', NOW())";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: account.php");
        exit();
    } else {
        // การจัดการข้อผิดพลาดตามเกณฑ์ประเมิน [cite: 50]
        echo "เกิดข้อผิดพลาด: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เพิ่มผู้ใช้</title>
    <style>
        /* CSS ของคุณจัดวางได้ดีแล้วครับ (UI/UX ใช้งานง่ายตามเกณฑ์) [cite: 50] */
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            font-family: Arial;
            background: #6e9fd8;
            margin: 0;
        }
        .form-box {
            width: 350px;
            padding: 40px; /* ปรับ padding ให้สมดุล */
            border: 3px solid #333;
            border-radius: 10px;
            background: #fff;
            text-align: center;
        }
        input {
            width: 100%;
            padding: 8px;
            margin-top: 10px;
            margin-bottom: 15px;
            border: 2px solid #555;
            border-radius: 6px;
            box-sizing: border-box; /* ป้องกันกล่องทะลุ */
        }
        button {
            width: 100%;
            padding: 15px;
            background: #3a23a1;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background: #3c22bb;
        }
    </style>
</head>
<body>
<div class="form-box">
    <h1>เพิ่มผู้ใช้ใหม่</h1><br>
    <form method="post">
        <label>ชื่อผู้ใช้</label>
        <input type="text" name="name" placeholder="กรอกชื่อผู้ใช้" required>

        <label>Email</label>
        <input type="email" name="email" placeholder="example@email.com" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="กรอกรหัสผ่าน" required>

        <button name="save">บันทึกข้อมูล</button>
    </form>
    <p><a href="account.php">กลับหน้าหลัก</a></p>
</div>
</body>
</html>