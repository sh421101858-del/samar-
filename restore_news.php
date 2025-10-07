<?php
include "config.php";
if (!isset($_SESSION["رقم_طالبه"])) {
    header("Location: login.php");
}
$رقم = (int)($_GET["رقم"] ?? 0);
if ($رقم) {
    $رابط->query("UPDATE اخبار SET محذوف=0 WHERE رقم=$رقم");
}
header("Location: deleted_news.php");

