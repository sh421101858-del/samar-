<?php
$خادم = "localhost";
$مستخدم = "root";
$رمز = "";
$قاعده = "news";

$رابط = new mysqli($خادم, $مستخدم, $رمز, $قاعده);

if ($رابط->connect_error) {
    die("ما اشتغل الاتصال: " . $رابط->connect_error);
}

$رابط->set_charset("utf8mb4");

session_start();
