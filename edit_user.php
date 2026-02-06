<?php
include 'db.php';
$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM users WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];

    $sql = "UPDATE users SET name='$name', email='$email' WHERE id=$id";
    mysqli_query($conn, $sql);

    header("Location: account.php");
}
?>

<!DOCTYPE html>
<html>
<head><meta charset="UTF-8">
<style>
    body {
    display: flex;
    justify-content: center;   /* แนวนอน */
    align-items: center;       /* แนวตั้ง */
    height: 100vh;
    font-family: Arial;
    background: #6e9fd8;
}

/* กล่องฟอร์ม */
.form-box {
    width: 350px;
    padding: 100px;
    border: 3px solid #333;
    border-radius: 10px;
    background: #fff;
    text-align: center;  /* ตัวหนังสืออยู่กลาง */
}

/* ช่องกรอกข้อความ */
input[type="text"],
input[type="email"],
input[type="password"] {
    width: 100%;
    padding: 8px;
    margin-top: 10px;
    margin-bottom: 15px;
    border: 2px solid #555;
    border-radius: 6px;
    font-size: 14px;
}

/* ปุ่ม */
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

<h2>แก้ไขข้อมูลผู้ใช้</h2>

<form method="post">
ชื่อ: <input type="text" name="name" value="<?= $row['name']; ?>"><br><br>
Email: <input type="email" name="email" value="<?= $row['email']; ?>"><br><br>
<button name="update">แก้ไข</button>
</form>
</div>
</body>
</html>
