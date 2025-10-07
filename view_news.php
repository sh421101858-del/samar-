<?php
include "config.php";
if (!isset($_SESSION["رقم_طالبه"])) {
    header("Location: login.php");
}
$كل_الاخبار = $رابط->query("SELECT n.*, c.اسم_الفئه as الفئه FROM اخبار n LEFT JOIN فئات c ON n.رقم_الفئه=c.رقم WHERE n.محذوف=0 ORDER BY n.انشئت DESC");
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>عرض الاخبار</title>
</head>

<body>
    <h3>عرض الاخبار</h3>
    <table border="1">
        <tr>
            <th>رقم</th>
            <th>عنوان</th>
