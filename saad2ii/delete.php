<?php
$conn = mysqli_connect("localhost", "root", "", "student_portal");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM students WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        // العودة لصفحة العرض بعد الحذف بنجاح
        header("Location: view.php");
    } else {
        echo "خطأ أثناء الحذف: " . mysqli_error($conn);
    }
}
?>