<?php
session_start();

// Check if phone is in temp session
if (!isset($_SESSION["temp_phone"]) || !isset($_SESSION["temp_customer_id"])) {
    header("location: customer_login_otp.php");
    exit;
}

require_once "config.php";
require_once "n8n_config.php";

$verify_error = "";
$otp_input = "";

// Handle OTP verification
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["verify_otp"])) {
    $otp_input = trim($_POST["otp_code"]);
    $phone_number = $_SESSION["temp_phone"];

    if (empty($otp_input)) {
        $verify_error = "يرجى إدخال رمز التحقق";
    } elseif (strlen($otp_input) != 6) {
        $verify_error = "رمز التحقق يجب أن يكون 6 أرقام";
    } else {
        // Verify OTP
        if (verify_otp($link, $phone_number, $otp_input)) {
            // OTP is valid, login customer
            session_regenerate_id(true);

            $_SESSION["customer_logged_in"] = true;
            $_SESSION["customer_id"] = $_SESSION["temp_customer_id"];
            $_SESSION["customer_name"] = $_SESSION["temp_customer_name"];
            $_SESSION["customer_phone"] = $_SESSION["temp_phone"];

            // Clear temp session data
            unset($_SESSION["temp_phone"]);
            unset($_SESSION["temp_customer_id"]);
            unset($_SESSION["temp_customer_name"]);

            header("location: my_card.php");
            exit;
        } else {
            $verify_error = "رمز التحقق غير صحيح أو منتهي الصلاحية";
        }
    }
}

// Handle resend OTP
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["resend_otp"])) {
    $phone_number = $_SESSION["temp_phone"];
    $customer_name = $_SESSION["temp_customer_name"];

    // Generate new OTP
    $otp = generate_otp();

    // Store OTP in database
    if (store_otp($link, $phone_number, $otp)) {
        // Send OTP via WhatsApp through n8n
        if (send_otp_whatsapp($phone_number, $otp, $customer_name)) {
            $verify_error = "تم إرسال رمز جديد عبر WhatsApp";
        } else {
            $verify_error = "فشل إعادة إرسال الرمز. يرجى المحاولة مرة أخرى";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>التحقق من رمز OTP - Astro Loyalty</title>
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

            <h2 style="text-align: center; color: var(--primary-cyan); margin-bottom: 20px;">التحقق من الرمز</h2>

            <div class="info-box" style="background: rgba(0, 255, 255, 0.1); border: 2px solid var(--primary-cyan); border-radius: 10px; padding: 15px; margin-bottom: 25px; text-align: center;">
                <p style="margin: 0; color: var(--text-primary);">
                    📱 تم إرسال رمز التحقق إلى رقم:<br>
                    <strong style="color: var(--primary-cyan); font-size: 1.2em;">
                        <?php echo htmlspecialchars($_SESSION["temp_phone"]); ?>
                    </strong>
                </p>
                <p style="margin-top: 15px; font-size: 0.9em; color: var(--text-secondary);">
                    💡 يمكنك نسخ الرمز مباشرة من رسالة WhatsApp بالضغط المطول عليه
                </p>
            </div>

            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="login-form">
                <div class="form-group">
                    <label>رمز التحقق (OTP)</label>
                    <input type="text" name="otp_code" placeholder="أدخل الرمز المكون من 6 أرقام" required
                           maxlength="6" pattern="[0-9]{6}" title="يرجى إدخال 6 أرقام"
                           style="text-align: center; font-size: 1.5em; letter-spacing: 5px; font-family: 'Orbitron', sans-serif;"
                           value="<?php echo htmlspecialchars($otp_input); ?>"
                           autofocus>
                </div>

                <?php if ($verify_error): ?>
                    <div class="alert <?php echo strpos($verify_error, 'تم إرسال') !== false ? 'alert-success' : 'alert-error'; ?>">
                        <?php echo $verify_error; ?>
                    </div>
                <?php endif; ?>

                <button type="submit" name="verify_otp" class="btn-login">تحقق من الرمز</button>
            </form>

            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" style="margin-top: 20px;">
                <button type="submit" name="resend_otp" class="btn-register" style="border: 2px solid var(--text-secondary); color: var(--text-secondary);">
                    إعادة إرسال الرمز
                </button>
            </form>

            <div class="info-message" style="margin-top: 20px;">
                <p style="font-size: 0.85em; color: var(--text-secondary); text-align: center;">
                    ⏱️ الرمز صالح لمدة 5 دقائق فقط<br>
                    لم يصلك الرمز؟ تحقق من WhatsApp
                </p>
            </div>

            <a href="customer_login_otp.php" class="back-link" style="display: block; text-align: center; margin-top: 20px; color: var(--text-secondary); text-decoration: none;">
                ← العودة لتسجيل الدخول
            </a>
        </div>
    </div>

    <script>
        // Auto-submit when 6 digits are entered
        document.querySelector('input[name="otp_code"]').addEventListener('input', function(e) {
            if (this.value.length === 6) {
                // Optional: Auto-submit form
                // this.form.submit();
            }
        });
    </script>
</body>
</html>
