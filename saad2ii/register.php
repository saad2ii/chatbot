<?php
// 1. الاتصال بقاعدة البيانات
$conn = mysqli_connect("localhost", "root", "", "student_portal");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

// 3. استلام البيانات من النموذج
$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
$gender = $_POST['gender'];
$level = $_POST['level'];
$comments = $_POST['comments'];

// 4. استعلام الإدخال
$sql = "INSERT INTO students (name, email, password, gender, level, comments)
        VALUES ('$name', '$email', '$password', '$gender', '$level', '$comments')";

if (mysqli_query($conn, $sql)) {
    echo "<div style='text-align:center; margin-top:50px; font-family:Arial;'>";
    echo "<h2>✅ تم التسجيل بنجاح!</h2>";
    echo "<a href='view.php' style='padding:10px; background:#28a745; color:white; text-decoration:none; border-radius:5px;'>عرض قائمة الطلاب المسجلين</a>";
    echo "</div>";
} else {
    echo "خطأ في الإدخال: " . mysqli_error($conn);
}
?>