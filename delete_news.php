<?php
include "config.php";
if (!isset($_SESSION["رقم_طالبه"])) {
    header("Location: login.php");
}
$رقم = (int)($_GET["رقم"] ?? 0);
if ($رقم) {
    $رابط->query("UPDATE news SET is_deleted=1 WHERE id=$رقم");
}
header("Location: view_news.php");
