<?php
session_start();

// If customer already logged in, redirect to their card
if (isset($_SESSION["customer_logged_in"]) && $_SESSION["customer_logged_in"] === true) {
    header("location: my_card.php");
    exit;
}

require_once "config.php";

$name = $phone_number = $email = "";
$register_error = $success_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $phone_number = trim($_POST["phone_number"]);
    $email = trim($_POST["email"]);

    // Validation
    if (empty($name)) {
        $register_error = "يرجى إدخال الاسم";
    } elseif (empty($phone_number)) {
        $register_error = "يرجى إدخال رقم الهاتف";
    } elseif (strlen($phone_number) < 10) {
        $register_error = "رقم الهاتف يجب أن يكون 10 أرقام على الأقل";
    } else {
        // Check if phone number already exists
        $check_sql = "SELECT id FROM customers WHERE phone_number = ?";
        if ($check_stmt = $link->prepare($check_sql)) {
            $check_stmt->bind_param("s", $phone_number);
            $check_stmt->execute();
            $check_stmt->store_result();

            if ($check_stmt->num_rows > 0) {
                $register_error = "رقم الهاتف مسجل مسبقاً. يرجى تسجيل الدخول";
            } else {
                // Insert new customer
                $sql = "INSERT INTO customers (name, phone_number, email) VALUES (?, ?, ?)";
                if ($stmt = $link->prepare($sql)) {
                    $stmt->bind_param("sss", $name, $phone_number, $email);
                    if ($stmt->execute()) {
                        $customer_id = $stmt->insert_id;

                        // Auto login after registration
                        session_regenerate_id(true);
                        $_SESSION["customer_logged_in"] = true;
                        $_SESSION["customer_id"] = $customer_id;
                        $_SESSION["customer_name"] = $name;
                        $_SESSION["customer_phone"] = $phone_number;

                        // Redirect to their card
                        header("location: my_card.php?welcome=1");
                        exit;
                    } else {
                        $register_error = "حدث خطأ أثناء التسجيل. يرجى المحاولة مرة أخرى";
                    }
                    $stmt->close();
                }
            }
            $check_stmt->close();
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="login-body">
    <div class="login-container">
        <div class="login-card">
            <div class="logo-section">
                <img src="astro_logo.png" alt="Astro Logo" class="login-logo">
                <h1 class="system-title">Astro<br><span class="highlight">LOYALTY CARD</span></h1>
            </div>

            <h2 style="text-align: center; color: var(--primary-cyan); margin-bottom: 30px;">إنشاء حساب جديد</h2>

            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="login-form">
                <div class="form-group">
                    <label>الاسم الكامل</label>
                    <input type="text" name="name" placeholder="أدخل اسمك الكامل" required
                           value="<?php echo htmlspecialchars($name); ?>">
                </div>

                <div class="form-group">
                    <label>رقم الهاتف</label>
                    <input type="text" name="phone_number" placeholder="مثال: 0599123456" required
                           value="<?php echo htmlspecialchars($phone_number); ?>"
                           pattern="[0-9]{10,}" title="يرجى إدخال 10 أرقام على الأقل">
                </div>

                <div class="form-group">
                    <label>البريد الإلكتروني (اختياري)</label>
                    <input type="email" name="email" placeholder="example@email.com"
                           value="<?php echo htmlspecialchars($email); ?>">
                </div>

                <?php if ($register_error): ?>
                    <div class="alert alert-error"><?php echo $register_error; ?></div>
                <?php endif; ?>

                <button type="submit" class="btn-login">إنشاء الحساب</button>
            </form>

            <div class="divider">
                <span>أو</span>
            </div>

            <a href="customer_login.php" class="btn-register">
                لديك حساب؟ تسجيل الدخول
            </a>

            <div class="login-footer">
                <p>نظام بطاقات الولاء الرقمية</p>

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
