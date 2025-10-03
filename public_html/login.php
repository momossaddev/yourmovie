<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $conn->real_escape_string($_POST["username"]);
    $password = $conn->real_escape_string($_POST["password"]);

    $sql = "SELECT * FROM admins WHERE username='$username'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $admin = $result->fetch_assoc();
        if (hash("sha256", $password) == $admin["password"]) {
            $_SESSION["admin"] = $admin["username"];
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $error = "كلمة المرور غير صحيحة!";
        }
    } else {
        $error = "اسم المستخدم غير موجود!";
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; direction: rtl; background: #121212; color: white; }
        form { background: #222; padding: 20px; width: 300px; margin: auto; border-radius: 10px; }
        input { width: 100%; padding: 10px; margin: 10px 0; }
        button { background: green; color: white; padding: 10px; border: none; cursor: pointer; }
        .error { color: red; }
    </style>
</head>
<body>

<h2>🔑 تسجيل الدخول</h2>

<form method="post">
    <input type="text" name="username" placeholder="اسم المستخدم" required>
    <input type="password" name="password" placeholder="كلمة المرور" required>
    <button type="submit">تسجيل الدخول</button>
</form>

<?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

</body>
</html>
