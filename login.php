<?php
session_start();

// If already logged in, redirect to dashboard
if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    header("location: dashboard.php");
    exit;
}

require_once "config.php";

$username = $password = "";
$login_error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    if (empty($username) || empty($password)) {
        $login_error = "يرجى إدخال اسم المستخدم وكلمة المرور";
    } else {
        $sql = "SELECT id, username, password_hash, full_name, role FROM users WHERE username = ?";

        if ($stmt = $link->prepare($sql)) {
            $stmt->bind_param("s", $username);

            if ($stmt->execute()) {
                $stmt->store_result();

                if ($stmt->num_rows == 1) {
                    $stmt->bind_result($id, $username, $hashed_password, $full_name, $role);
                    if ($stmt->fetch()) {
                        if (password_verify($password, $hashed_password)) {
                            // Password is correct, start a new session
                            session_regenerate_id(true);

                            $_SESSION["loggedin"] = true;
                            $_SESSION["id"] = $id;
                            $_SESSION["username"] = $username;
                            $_SESSION["full_name"] = $full_name;
                            $_SESSION["role"] = $role;

                            // Update last login
                            $update_sql = "UPDATE users SET last_login = NOW() WHERE id = ?";
                            if ($update_stmt = $link->prepare($update_sql)) {
                                $update_stmt->bind_param("i", $id);
                                $update_stmt->execute();
                                $update_stmt->close();
                            }

                            // Redirect based on role
                            if ($role == "admin") {
                                header("location: dashboard.php");
                            } else {
                                header("location: customer_profile.php");
                            }
                            exit;
                        } else {
                            $login_error = "اسم المستخدم أو كلمة المرور غير صحيحة";
                        }
                    }
                } else {
                    $login_error = "اسم المستخدم أو كلمة المرور غير صحيحة";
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
    <title>تسجيل الدخول - Astro Loyalty</title>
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

            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="login-form">
                <div class="form-group">
                    <input type="text" name="username" placeholder="Username" required
                           value="<?php echo htmlspecialchars($username); ?>">
                </div>
                <div class="form-group">
                    <input type="password" name="password" placeholder="Password" required>
                </div>

                <?php if ($login_error): ?>
                    <div class="alert alert-error"><?php echo $login_error; ?></div>
                <?php endif; ?>

                <button type="submit" class="btn-login">Login</button>
            </form>

            <div class="login-footer">
                <p>نظام إدارة بطاقات الولاء الرقمية</p>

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
