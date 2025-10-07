<?php
include "config.php"; 

if (!isset($_SESSION['id_طالبه'])) {
    header("Location: login.php"); 
}

$كلام = ""; 


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $الاسم_المدخل = $_POST["العنوان"]; // نجيب العنوان من الفورم


    $الاسم_المدخل = $conn->real_escape_string($الاسم_المدخل);

    /
    $sql_جديد = "INSERT INTO categories (title) VALUES ('$الاسم_المدخل')";
    $conn->query($sql_جديد);

  
    $كلام = "تمت إضافة الفئة بنجاح 😊";
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>صفحة إضافة فئة</title>
</head>

<body>

    <h2>إضافة فئة جديدة</h2>

    <form method="post">
        <label>اكتبي اسم الفئة:</label>
        <input type="text" name="العنوان" required>
        <br><br>
        <button type="submit">احفظي</button>
    </form>

    <p><?php echo $كلام; ?></p>

    <a href="dashboard.php">ارجعي للوحة التحكم</a>

</body>

</html>
