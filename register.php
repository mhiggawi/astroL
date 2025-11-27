<?php
session_start();

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

require_once "config.php";

$name = $phone_number = "";
$message = $register_error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $phone_number = trim($_POST["phone_number"]);
    $email = trim($_POST["email"]);

    if (empty($name) || empty($phone_number)) {
        $register_error = "يرجى إدخال الاسم ورقم الهاتف";
    } else {
        $sql = "INSERT INTO customers (name, phone_number, email) VALUES (?, ?, ?)";
        if ($stmt = $link->prepare($sql)) {
            $stmt->bind_param("sss", $name, $phone_number, $email);
            if ($stmt->execute()) {
                $message = "تم تسجيل العميل بنجاح!";
                $name = $phone_number = $email = "";
            } else {
                $register_error = "رقم الهاتف مسجل مسبقاً";
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل عميل جديد - Astro Loyalty</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="top-nav">
        <div class="nav-content">
            <img src="astro_logo.png" alt="Astro Logo" class="nav-logo">
            <h1>Astro Loyalty Card</h1>
            <div class="nav-links">
                <?php if ($_SESSION["role"] == "admin"): ?>
                    <a href="dashboard.php">لوحة التحكم</a>
                    <a href="manage_customers.php">إدارة العملاء</a>
                <?php endif; ?>
                <a href="customer_profile.php">البحث عن عميل</a>
                <a href="register.php" class="active">عميل جديد</a>
                <a href="redeem_coupon.php">استخدام الكوبون</a>
                <?php if ($_SESSION["role"] == "admin"): ?>
                    <a href="admin.php">إدارة النظام</a>
                <?php endif; ?>
                <a href="logout.php" class="logout-link">تسجيل الخروج</a>
            </div>
        </div>
    </nav>

    <div class="main-container">
        <div class="form-section">
            <h2>New Customer</h2>
            <form method="POST" class="modern-form">
                <div class="form-group">
                    <label>Customer Name</label>
                    <input type="text" name="name" placeholder="اسم العميل" required
                           value="<?php echo htmlspecialchars($name); ?>">
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="text" name="phone_number" placeholder="رقم الهاتف" required
                           value="<?php echo htmlspecialchars($phone_number); ?>">
                </div>
                <div class="form-group">
                    <label>Email (Optional)</label>
                    <input type="email" name="email" placeholder="البريد الإلكتروني (اختياري)">
                </div>

                <?php if ($message): ?>
                    <div class="alert alert-success"><?php echo $message; ?></div>
                <?php endif; ?>
                <?php if ($register_error): ?>
                    <div class="alert alert-error"><?php echo $register_error; ?></div>
                <?php endif; ?>

                <button type="submit" class="btn-primary">Register Customer</button>
            </form>

            <a href="dashboard.php" class="back-link">← العودة إلى لوحة التحكم</a>
        </div>
    </div>
</body>
</html>
