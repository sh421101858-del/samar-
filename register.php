<?php
include "config.php";
$كلمه = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $الاسم = $رابط->real_escape_string($_POST["اسم"]);
    $الايميل = $رابط->real_escape_string($_POST["ايميل"]);
    $رمز = password_hash($_POST["كلمه"], PASSWORD_DEFAULT);

    $تشيك = $رابط->query("SELECT رقم FROM طالبه WHERE ايميل='$الايميل'");
    if ($تشيك->num_rows > 0) {
        $كلمه = "الايميل مستخدم";
    } else {
        $رابط->query("INSE
