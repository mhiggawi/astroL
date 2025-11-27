<?php
session_start();

// If customer already logged in, redirect to their card
if (isset($_SESSION["customer_logged_in"]) && $_SESSION["customer_logged_in"] === true) {
    header("location: my_card.php");
    exit;
}

require_once "config.php";
require_once "n8n_config.php";

$name = $phone_number = $email = "";
$register_error = "";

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

                        // Generate OTP
                        $otp = generate_otp();

                        // Store OTP in database
                        if (store_otp($link, $phone_number, $otp)) {
                            // Send OTP via WhatsApp through n8n
                            if (send_otp_whatsapp($phone_number, $otp, $name)) {
                                // Store info in session temporarily
                                $_SESSION["temp_phone"] = $phone_number;
                                $_SESSION["temp_customer_id"] = $customer_id;
                                $_SESSION["temp_customer_name"] = $name;

                                // Redirect to OTP verification page
                                header("location: verify_otp.php?new=1");
                                exit;
                            } else {
                                // If SMS failed, still create account but show error
                                $register_error = "تم إنشاء الحساب ولكن فشل إرسال رمز التحقق";
                            }
                        } else {
                            $register_error = "حدث خطأ أثناء التسجيل";
                        }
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
    <style>
        body.login-body {
            background: url('astro_bg.jpg') no-repeat center center fixed;
            background-size: cover;
            background-color: #0a0a1f;
        }
    </style>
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
                           pattern="[0-9+]{10,}" title="يرجى إدخال 10 أرقام على الأقل">
                </div>

                <div class="form-group">
                    <label>البريد الإلكتروني (اختياري)</label>
                    <input type="email" name="email" placeholder="example@email.com"
                           value="<?php echo htmlspecialchars($email); ?>">
                </div>

                <?php if ($register_error): ?>
                    <div class="alert alert-error"><?php echo $register_error; ?></div>
                <?php endif; ?>

                <div class="info-message" style="background: rgba(0, 255, 255, 0.1); border: 2px solid var(--primary-cyan); border-radius: 8px; padding: 12px; margin-bottom: 20px;">
                    <p style="font-size: 0.9em; color: var(--text-primary); text-align: center; margin: 0;">
                        📱 سيتم إرسال رمز التحقق عبر WhatsApp
                    </p>
                </div>

                <button type="submit" class="btn-login">إنشاء الحساب</button>
            </form>

            <div class="divider">
                <span>أو</span>
            </div>

            <a href="customer_login_otp.php" class="btn-register">
                لديك حساب؟ تسجيل الدخول
            </a>

            <div class="login-footer">
                <p>نظام بطاقات الولاء الرقمية</p>
            </div>
        </div>
    </div>
</body>
</html>
