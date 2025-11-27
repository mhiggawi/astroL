<?php
session_start();

// Check if customer is logged in
if (!isset($_SESSION["customer_logged_in"]) || $_SESSION["customer_logged_in"] !== true) {
    header("location: customer_login.php");
    exit;
}

require_once "config.php";

// Security: Only allow customer to view their own data
$customer_id = $_SESSION["customer_id"];
$customer_data = null;
$visit_history = [];
$reward_history = [];

// Get customer data - IMPORTANT: Only their own data
$sql = "SELECT * FROM customers WHERE id = ?";
if ($stmt = $link->prepare($sql)) {
    $stmt->bind_param("i", $customer_id);
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        if ($result->num_rows == 1) {
            $customer_data = $result->fetch_assoc();
        } else {
            // Customer not found or session hijacking attempt
            session_destroy();
            header("location: customer_login.php");
            exit;
        }
    }
    $stmt->close();
}

// Get visit history - Only for this customer
$visit_sql = "SELECT v.*, u.full_name as registered_by_name FROM visits v
              LEFT JOIN users u ON v.registered_by = u.id
              WHERE v.customer_id = ?
              ORDER BY v.visit_date DESC LIMIT 20";
if ($visit_stmt = $link->prepare($visit_sql)) {
    $visit_stmt->bind_param("i", $customer_id);
    $visit_stmt->execute();
    $visit_result = $visit_stmt->get_result();
    while ($row = $visit_result->fetch_assoc()) {
        $visit_history[] = $row;
    }
    $visit_stmt->close();
}

// Get reward history - Only for this customer
$reward_sql = "SELECT r.*, u.full_name as redeemed_by_name FROM rewards r
               LEFT JOIN users u ON r.redeemed_by = u.id
               WHERE r.customer_id = ?
               ORDER BY r.redemption_date DESC";
if ($reward_stmt = $link->prepare($reward_sql)) {
    $reward_stmt->bind_param("i", $customer_id);
    $reward_stmt->execute();
    $reward_result = $reward_stmt->get_result();
    while ($row = $reward_result->fetch_assoc()) {
        $reward_history[] = $row;
    }
    $reward_stmt->close();
}

$welcome_message = isset($_GET['welcome']) ? true : false;
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بطاقتي - Astro Loyalty</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
    <style>
        body {
            background: url('astro_bg.jpg') no-repeat center center fixed;
            background-size: cover;
            background-color: #0a0a1f;
        }
    </style>
</head>
<body>
    <nav class="top-nav">
        <div class="nav-content">
            <img src="astro_logo.png" alt="Astro Logo" class="nav-logo">
            <h1>Astro Loyalty Card</h1>
            <div class="nav-links">
                <span style="color: var(--primary-cyan); font-weight: 600;">
                    مرحباً، <?php echo htmlspecialchars($_SESSION["customer_name"]); ?>
                </span>
                <a href="customer_logout.php" class="logout-link">تسجيل الخروج</a>
            </div>
        </div>
    </nav>

    <div class="main-container">
        <?php if ($welcome_message): ?>
            <div class="alert alert-success">
                مرحباً بك في نظام Astro Loyalty! تم إنشاء حسابك بنجاح.
            </div>
        <?php endif; ?>

        <div class="customer-card-container">
            <div class="card-header-section">
                <div class="customer-avatar">
                    <span class="avatar-text">👤</span>
                </div>
                <div class="customer-main-info">
                    <h1><?php echo htmlspecialchars($customer_data['name']); ?></h1>
                    <p class="customer-phone"><?php echo htmlspecialchars($customer_data['phone_number']); ?></p>
                    <?php if ($customer_data['email']): ?>
                        <p class="customer-email"><?php echo htmlspecialchars($customer_data['email']); ?></p>
                    <?php endif; ?>

                    <!-- Customer Unique Code -->
                    <div class="customer-code-section" style="margin-top: 20px; padding: 15px; background: rgba(0, 255, 255, 0.1); border: 2px solid var(--primary-cyan); border-radius: 10px;">
                        <p style="font-size: 0.9em; color: var(--text-secondary); margin-bottom: 5px;">رمزك الخاص:</p>
                        <p style="font-family: 'Orbitron', sans-serif; font-size: 2em; color: var(--primary-cyan); font-weight: 900; letter-spacing: 3px; text-shadow: 0 0 15px rgba(0, 255, 255, 0.6);">
                            <?php echo str_pad($customer_data['id'], 6, '0', STR_PAD_LEFT); ?>
                        </p>
                        <p style="font-size: 0.85em; color: var(--text-secondary); margin-top: 5px;">أعطِ هذا الرمز للموظف لتسجيل زيارتك</p>
                    </div>
                </div>
            </div>

            <!-- QR Code Section -->
            <div class="qr-code-section" style="background: var(--card-bg); border: 3px solid var(--primary-cyan); border-radius: 20px; padding: 30px; margin-bottom: 30px; text-align: center; box-shadow: 0 0 40px rgba(0, 255, 255, 0.3);">
                <h3 style="font-family: 'Orbitron', sans-serif; font-size: 1.8em; color: var(--primary-cyan); margin-bottom: 20px; text-shadow: 0 0 20px rgba(0, 255, 255, 0.6);">
                    رمز QR الخاص بك
                </h3>
                <p style="color: var(--text-secondary); margin-bottom: 20px;">اعرض هذا الرمز للموظف لتسجيل زيارتك</p>

                <div id="qrcode" style="display: inline-block; padding: 20px; background: white; border-radius: 15px; box-shadow: 0 0 30px rgba(0, 255, 255, 0.5);"></div>

                <p style="margin-top: 20px; font-size: 1.2em; color: var(--primary-cyan); font-family: 'Orbitron', sans-serif; font-weight: 700;">
                    رمز: <?php echo str_pad($customer_data['id'], 6, '0', STR_PAD_LEFT); ?>
                </p>
            </div>

            <div class="card-stats-section">
                <div class="stat-box">
                    <div class="stat-icon">📊</div>
                    <div class="stat-details">
                        <span class="stat-number"><?php echo $customer_data['total_visits']; ?></span>
                        <span class="stat-text">إجمالي الزيارات</span>
                    </div>
                </div>
                <div class="stat-box">
                    <div class="stat-icon">🎁</div>
                    <div class="stat-details">
                        <span class="stat-number"><?php echo $customer_data['total_rewards_redeemed']; ?></span>
                        <span class="stat-text">الجوائز المستلمة</span>
                    </div>
                </div>
            </div>

            <div class="loyalty-card-visual">
                <h2>بطاقة الولاء الخاصة بك</h2>
                <div class="card-progress-section">
                    <p class="progress-text">
                        Current Visits:
                        <span class="progress-number"><?php echo $customer_data['current_card_visits']; ?>/5</span>
                    </p>

                    <div class="visits-display-large">
                        <?php for ($i = 1; $i <= 7; $i++): ?>
                            <?php if ($i <= 5): ?>
                                <div class="visit-circle-large <?php echo ($i <= $customer_data['current_card_visits']) ? 'filled' : ''; ?>">
                                    <?php echo $i; ?>
                                </div>
                            <?php elseif ($i == 6): ?>
                                <div class="arrow-icon-large">→</div>
                            <?php else: ?>
                                <div class="visit-circle-large reward-circle <?php echo ($customer_data['current_card_visits'] >= 5) ? 'ready' : ''; ?>">
                                    <span class="reward-icon-large">🎁</span>
                                </div>
                            <?php endif; ?>
                        <?php endfor; ?>
                    </div>

                    <?php if ($customer_data['current_card_visits'] >= 5): ?>
                        <div class="customer-reward-ready">
                            <div class="reward-glow-effect"></div>
                            <h3>مبروك! 🎉</h3>
                            <p class="reward-ready-text">أنت مؤهل للحصول على الجائزة!</p>
                            <p class="reward-details-text">ساعة لعب مجانية + مشروب</p>
                            <p class="reward-instruction">قم بزيارتنا واطلب من الموظف منحك الجائزة</p>
                        </div>
                    <?php else: ?>
                        <div class="progress-message">
                            <p>ما زلت بحاجة إلى <strong><?php echo 5 - $customer_data['current_card_visits']; ?></strong>
                            <?php echo (5 - $customer_data['current_card_visits']) == 1 ? 'زيارة' : 'زيارات'; ?>
                            للحصول على الجائزة!</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <?php if (!empty($visit_history)): ?>
                <div class="history-card">
                    <h3>📅 سجل زياراتي</h3>
                    <div class="history-list">
                        <?php foreach ($visit_history as $visit): ?>
                            <div class="history-item">
                                <div class="history-date">
                                    <span class="date-day"><?php echo date('d', strtotime($visit['visit_date'])); ?></span>
                                    <span class="date-month"><?php echo date('M Y', strtotime($visit['visit_date'])); ?></span>
                                </div>
                                <div class="history-details">
                                    <p class="history-time">⏰ <?php echo date('H:i', strtotime($visit['visit_date'])); ?></p>
                                    <?php if ($visit['registered_by_name']): ?>
                                        <p class="history-staff">مسجل بواسطة: <?php echo htmlspecialchars($visit['registered_by_name']); ?></p>
                                    <?php endif; ?>
                                </div>
                                <div class="history-icon">✓</div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($reward_history)): ?>
                <div class="history-card rewards-card">
                    <h3>🎁 جوائزي المستلمة</h3>
                    <div class="history-list">
                        <?php foreach ($reward_history as $reward): ?>
                            <div class="history-item reward-item">
                                <div class="history-date">
                                    <span class="date-day"><?php echo date('d', strtotime($reward['redemption_date'])); ?></span>
                                    <span class="date-month"><?php echo date('M Y', strtotime($reward['redemption_date'])); ?></span>
                                </div>
                                <div class="history-details">
                                    <p class="reward-type"><?php echo htmlspecialchars($reward['reward_type']); ?></p>
                                    <p class="history-time"><?php echo date('H:i', strtotime($reward['redemption_date'])); ?></p>
                                </div>
                                <div class="history-icon reward-icon-small">🎁</div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (empty($visit_history) && empty($reward_history)): ?>
                <div class="empty-state">
                    <div class="empty-icon">🚀</div>
                    <h3>ابدأ رحلتك معنا!</h3>
                    <p>قم بزيارتنا واطلب من الموظف تسجيل زيارتك الأولى</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <footer class="customer-footer">
        <p>شكراً لاختيارك Astro Loyalty</p>
        <div style="margin: 20px 0; display: flex; gap: 30px; justify-content: center; align-items: center; flex-wrap: wrap;">
            <a href="tel:0778663394" style="color: var(--primary-cyan); text-decoration: none; font-size: 1.1em; display: flex; align-items: center; gap: 8px; transition: all 0.3s ease;">
                <i class="fas fa-phone-alt"></i> 0778663394
            </a>
            <a href="https://www.facebook.com/astros.playroom" target="_blank" style="color: var(--primary-cyan); text-decoration: none; font-size: 1.1em; display: flex; align-items: center; gap: 8px; transition: all 0.3s ease;">
                <i class="fab fa-facebook"></i> astros.playroom
            </a>
            <a href="https://www.instagram.com/astro.playroom" target="_blank" style="color: var(--primary-cyan); text-decoration: none; font-size: 1.1em; display: flex; align-items: center; gap: 8px; transition: all 0.3s ease;">
                <i class="fab fa-instagram"></i> @astro.playroom
            </a>
        </div>
        <p class="footer-small">نحن هنا لخدمتك في أي وقت</p>
    </footer>

    <script>
        // Generate QR Code
        var qrcode = new QRCode(document.getElementById("qrcode"), {
            text: "ASTRO-<?php echo str_pad($customer_data['id'], 6, '0', STR_PAD_LEFT); ?>",
            width: 200,
            height: 200,
            colorDark: "#0a0a1f",
            colorLight: "#ffffff",
            correctLevel: QRCode.CorrectLevel.H
        });
    </script>
</body>
</html>
