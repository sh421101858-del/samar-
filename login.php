<?php
include "config.php";
$كلمه = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $الايميل = $رابط->real_escape_string($_POST["ايميل"]);
    $الرمز = $_POST["رمز"];

    $بحث = $رابط->query("SELECT * FROM users WHERE email='$الايميل'");
    if ($بحث->num_rows == 1) {
        $واحد = $بحث->fetch_assoc();
        if (password_verify($الرمز, $واحد["password"])) {
            $_SESSION["رقم_طالبه"] = $واحد["id"];
            $_SESSION["اسم_الطالبه"] = $واحد["name"];
            header("Location: dashboard.php");
            exit;
        } else {
            $كلمه = "كلمة السر غلط";
        }
    } else {
        $كلمه = "ما في مستخدم بهالايميل";
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>تسجيل دخول</title>
</head>

<body>
    <h3>تسجيل دخول</h3>
    <form method="post">
        الايميل: <input type="email" name="ايميل" required><br>
        كلمة المرور: <input type="password" name="رمز" required><br>
        <button type="submit">دخول</button>
    </form>
    <p><?php echo $كلمه; ?></p>
    <a href="register.php">تسجيل جديد</a>
</body>

</html>
