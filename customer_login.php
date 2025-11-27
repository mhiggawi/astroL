<?php
session_start();

// If customer already logged in, redirect to their card
if (isset($_SESSION["customer_logged_in"]) && $_SESSION["customer_logged_in"] === true) {
    header("location: my_card.php");
    exit;
}

require_once "config.php";

$phone_number = "";
$login_error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $phone_number = trim($_POST["phone_number"]);

    if (empty($phone_number)) {
        $login_error = "يرجى إدخال رقم الهاتف";
    } else {
        // Check if customer exists
        $sql = "SELECT id, name, phone_number FROM customers WHERE phone_number = ?";

        if ($stmt = $link->prepare($sql)) {
            $stmt->bind_param("s", $phone_number);

            if ($stmt->execute()) {
                $stmt->store_result();

                if ($stmt->num_rows == 1) {
                    $stmt->bind_result($id, $name, $phone);
                    if ($stmt->fetch()) {
                        // Customer found, create session
                        session_regenerate_id(true);

                        $_SESSION["customer_logged_in"] = true;
                        $_SESSION["customer_id"] = $id;
                        $_SESSION["customer_name"] = $name;
                        $_SESSION["customer_phone"] = $phone;

                        header("location: my_card.php");
                        exit;
                    }
                } else {
                    // Customer not found
                    $login_error = "رقم الهاتف غير مسجل. يرجى التسجيل أولاً";
                }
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
    <title>تسجيل دخول العميل - Astro Loyalty</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="login-body">
    <div class="login-container">
        <div class="login-card">
            <div class="logo-section">
                <img src="astro_logo.png" alt="Astro Logo" class="login-logo">
                <h1 class="system-title">Astro<br><span class="highlight">LOYALTY CARD</span></h1>
            </div>

            <h2 style="text-align: center; color: var(--primary-cyan); margin-bottom: 30px;">دخول العميل</h2>

            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="login-form">
                <div class="form-group">
                    <label>رقم الهاتف</label>
                    <input type="text" name="phone_number" placeholder="أدخل رقم هاتفك" required
                           value="<?php echo htmlspecialchars($phone_number); ?>">
                </div>

                <?php if ($login_error): ?>
                    <div class="alert alert-error"><?php echo $login_error; ?></div>
                <?php endif; ?>

                <button type="submit" class="btn-login">تسجيل الدخول</button>
            </form>

            <div class="divider">
                <span>أو</span>
            </div>

            <a href="customer_register.php" class="btn-login" style="background: linear-gradient(135deg, #2E8B57, #228B22); text-decoration: none; display: block; text-align: center;">
                إنشاء حساب جديد
            </a>

            <div class="login-footer">
                <p>نظام بطاقات الولاء الرقمية</p>
                <a href="login.php" class="staff-link">دخول الموظفين</a>

                <div style="margin-top: 25px; padding-top: 20px; border-top: 1px solid rgba(0, 255, 255, 0.3);">
                    <p style="color: var(--text-secondary); margin-bottom: 15px; font-size: 0.95em;">تواصل معنا</p>
                    <div style="display: flex; gap: 20px; justify-content: center; flex-wrap: wrap; font-size: 0.9em;">
                        <a href="tel:0778663394" style="color: var(--primary-cyan); text-decoration: none; display: flex; align-items: center; gap: 6px; transition: all 0.3s ease;">
                            <i class="fas fa-phone-alt"></i> 0778663394
                        </a>
                        <a href="https://www.facebook.com/astros.playroom" target="_blank" style="color: var(--primary-cyan); text-decoration: none; display: flex; align-items: center; gap: 6px; transition: all 0.3s ease;">
                            <i class="fab fa-facebook"></i> astros.playroom
                        </a>
                        <a href="https://www.instagram.com/astro.playroom" target="_blank" style="color: var(--primary-cyan); text-decoration: none; display: flex; align-items: center; gap: 6px; transition: all 0.3s ease;">
                            <i class="fab fa-instagram"></i> @astro.playroom
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
