<?php
$conn = mysqli_connect("localhost", "root", "", "student_portal");

mysqli_set_charset($conn, "utf8mb4");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>قائمة الطلاب المسجلين</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; }
        table { width: 85%; margin: 30px auto; border-collapse: collapse; background: white; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: center; }
        th { background-color: #007bff; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .delete-btn { color: #dc3545; text-decoration: none; font-weight: bold; }
        .back-link { display: block; text-align: center; margin-top: 20px; text-decoration: none; color: #007bff; }
    </style>
</head>
<body>

<h2 style="text-align:center; margin-top:30px;">قائمة الطلاب المسجلين في الأكاديمية</h2>

<table>
    <thead>
        <tr>
            <th>الاسم الكامل</th>
            <th>البريد الإلكتروني</th>
            <th>المستوى الدراسي</th>
            <th>الإجراءات </th>
        </tr>
    </thead>
    <tbody>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM students");
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>".$row['name']."</td>";
            echo "<td>".$row['email']."</td>";
            echo "<td>".$row['level']."</td>";
            echo "<td><a class='delete-btn' href='delete.php?id=".$row['id']."' onclick='return confirm(\"هل أنت متأكد من حذف هذا السجل؟\")'>حذف</a></td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>

<a href="contact.html" class="back-link">العودة لصفحة التسجيل</a>

</body>
</html>