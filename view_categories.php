<?php
include "config.php";
if (!isset($_SESSION["رقم_طالبه"])) {
    header("Location: login.php");
}
$كل_الفئات = $رابط->query("SELECT * FROM فئات");
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>قائمة الفئات</title>
</head>

<body>
    <h3>عرض الفئات</h3>
    <table border="1">
        <tr>
            <th>رقم</th>
            <th>العنوان</th>
        </tr>
        <?php while ($واحد = $كل_الفئات->fetch_assoc()): ?>
            <tr>
                <t
