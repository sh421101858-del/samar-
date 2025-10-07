<?php
include "config.php";
if (!isset($_SESSION["رقم_طالبه"])) {
    header("Location: login.php");
}
$رقم = (int)($_GET["رقم"] ?? 0);
if (!$رقم) {
    header("Location: view_news.php");
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $عنوان = $رابط->real_escape_string($_POST["العنوان"]);
    $فئة = (int)$_POST["فئة"];
    $تفاصيل = $رابط->real_escape_
