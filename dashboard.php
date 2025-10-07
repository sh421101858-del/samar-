<?php
include "config.php";
if (!isset($_SESSION["رقم_طالبه"])) {
    header("Location: login.php");
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>صفحة التحكم</title>
</head>

<body>
    <h2>اهلا يا <?php echo htmlspecialchars($_SESSION["اسم_الطالبه"]); ?></h2>
    <ul>
        <li><a href="add_category.php">اضافة فئه</a></li>
        <li><a href="view_categories.php">عرض الفئات</a></li>
        <li><a href="add_news.php">اضافة خبر</a></li>
        <li><a href="view_news.php">عرض الاخبار</a></li>
        <li><a href="deleted_news.php">الاخبار المحذوفه</a></li>
        <li><a href="logout.php">خروج</a></li>
    </ul>
</body>

</html>
