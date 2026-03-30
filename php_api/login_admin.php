<?php
include "condb.php";

// รับค่าจาก Flutter (Body)
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// ตรวจสอบจากตาราง employees ตาม SQL ของคุณ
$sql = "SELECT * FROM employees WHERE username=:username AND password=:password";

$stmt = $conn->prepare($sql);
$stmt->bindParam(':username', $username);
$stmt->bindParam(':password', $password);
$stmt->execute();

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if($user){
    // แก้ไขตรงนี้: เปลี่ยนจาก fname/lname เป็น first_name/last_name ตามตารางใน SQL
    echo json_encode([
        "status" => "success",
        "username" => $user["username"],
        "name" => $user["first_name"] . " " . $user["last_name"]
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง"
    ]);
}
?>