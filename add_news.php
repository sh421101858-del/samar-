<?php
include "config.php"; // 


if (!isset($_SESSION["رقم_الطالبه"])) {
    header("Location: login.php");
}

$كلام = "";


$كل_الفئات = $conn->query("SELECT * FROM categories");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $عنوان_الخبر = $_POST["العنوان"];
    $الفئة_المختارة = $_POST["الفئة"];
    $تفاصيل_الخبر = $_POST["تفاصيل"];
    $الصورة_المدخله = $_POST["الصورة"] ?? ""; // اذا ما كتبت اسم الصورة نخليها فاضية
    $رقم_المستخدمة = $_SESSION["رقم_الطالبه"];

