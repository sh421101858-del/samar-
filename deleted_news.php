<?php
include "config.php";
if (!isset($_SESSION["رقم_طالبه"])) {
    header("Location: login.php");
}
$نتيجه = $رابط->query("SELECT n.*, c.title as اسم_الفئة FROM news n LEFT JOIN categories c ON n.category_id=c.id WHERE n.is_deleted=1");
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>الاخبار المحذوفه</title>
