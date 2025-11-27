<?php
session_start();

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

require_once "config.php";

// Get statistics
$total_customers = 0;
$total_visits = 0;
$total_rewards = 0;
$pending_rewards = 0;

// Total customers
$sql = "SELECT COUNT(*) as count FROM customers";
$result = $link->query($sql);
if ($result) {
    $row = $result->fetch_assoc();
    $total_customers = $row['count'];
}

// Total visits
$sql = "SELECT COUNT(*) as count FROM visits";
$result = $link->query($sql);
if ($result) {
    $row = $result->fetch_assoc();
    $total_visits = $row['count'];
}

// Total rewards redeemed
$sql = "SELECT COUNT(*) as count FROM rewards";
$result = $link->query($sql);
if ($result) {
    $row = $result->fetch_assoc();
    $total_rewards = $row['count'];
}

// Pending rewards (customers with 5+ visits)
$sql = "SELECT COUNT(*) as count FROM customers WHERE current_card_visits >= 5";
$result = $link->query($sql);
if ($result) {
    $row = $result->fetch_assoc();
    $pending_rewards = $row['count'];
}

// Recent activity
$recent_visits = [];
$sql = "SELECT v.visit_date, c.name, c.phone_number, u.username
        FROM visits v
        JOIN customers c ON v.customer_id = c.id
        JOIN users u ON v.registered_by = u.id
        ORDER BY v.visit_date DESC
        LIMIT 10";
$result = $link->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $recent_visits[] = $row;
    }
}

// Top customers
$top_customers = [];
$sql = "SELECT name, phone_number, total_visits, total_rewards_redeemed
        FROM customers
        ORDER BY total_visits DESC
        LIMIT 10";
$result = $link->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $top_customers[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - Astro Loyalty</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="top-nav">
        <div class="nav-content">
            <img src="astro_logo.png" alt="Astro Logo" class="nav-logo">
            <h1>Astro Loyalty Card</h1>
            <div class="nav-links">
                <a href="dashboard.php" class="active">لوحة التحكم</a>
                <a href="customer_profile.php">البحث عن عميل</a>
                <?php if ($_SESSION["role"] == "admin"): ?>
                    <a href="manage_customers.php">إدارة العملاء</a>
                <?php endif; ?>
                <a href="register.php">عميل جديد</a>
                <?php if ($_SESSION["role"] == "admin"): ?>
                    <a href="admin.php">إدارة النظام</a>
                <?php endif; ?>
                <a href="logout.php" class="logout-link">تسجيل الخروج</a>
            </div>
        </div>
    </nav>

    <div class="main-container">
        <div class="welcome-section">
            <h2>مرحباً، <?php echo htmlspecialchars($_SESSION["full_name"]); ?></h2>
            <p class="user-role"><?php echo $_SESSION["role"] == "admin" ? "مدير النظام" : "موظف"; ?></p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">👥</div>
                <div class="stat-info">
                    <h3><?php echo $total_customers; ?></h3>
                    <p>إجمالي العملاء</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">📊</div>
                <div class="stat-info">
                    <h3><?php echo $total_visits; ?></h3>
                    <p>إجمالي الزيارات</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">🎁</div>
                <div class="stat-info">
                    <h3><?php echo $total_rewards; ?></h3>
                    <p>الجوائز الممنوحة</p>
                </div>
            </div>

            <div class="stat-card highlight">
                <div class="stat-icon">⭐</div>
                <div class="stat-info">
                    <h3><?php echo $pending_rewards; ?></h3>
                    <p>جوائز قيد الانتظار</p>
                </div>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="dashboard-section">
                <h3>النشاط الأخير</h3>
                <div class="activity-list">
                    <?php if (empty($recent_visits)): ?>
                        <p class="no-data">لا توجد زيارات مسجلة</p>
                    <?php else: ?>
                        <?php foreach ($recent_visits as $visit): ?>
                            <div class="activity-item">
                                <div class="activity-info">
                                    <strong><?php echo htmlspecialchars($visit['name']); ?></strong>
                                    <span class="phone"><?php echo htmlspecialchars($visit['phone_number']); ?></span>
                                </div>
                                <div class="activity-meta">
                                    <span class="time"><?php echo date('H:i', strtotime($visit['visit_date'])); ?></span>
                                    <span class="date"><?php echo date('Y-m-d', strtotime($visit['visit_date'])); ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="dashboard-section">
                <h3>أفضل العملاء</h3>
                <div class="top-customers-list">
                    <?php if (empty($top_customers)): ?>
                        <p class="no-data">لا توجد بيانات</p>
                    <?php else: ?>
                        <?php foreach ($top_customers as $index => $customer): ?>
                            <div class="customer-item">
                                <span class="rank">#<?php echo $index + 1; ?></span>
                                <div class="customer-details">
                                    <strong><?php echo htmlspecialchars($customer['name']); ?></strong>
                                    <span class="visits"><?php echo $customer['total_visits']; ?> زيارة</span>
                                </div>
                                <div class="rewards-badge"><?php echo $customer['total_rewards_redeemed']; ?> 🎁</div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="quick-actions">
            <a href="customer_profile.php" class="action-button">
                <span class="action-icon">🔍</span>
                البحث عن عميل
            </a>
            <a href="register.php" class="action-button">
                <span class="action-icon">➕</span>
                تسجيل عميل جديد
            </a>
            <a href="redeem_coupon.php" class="action-button">
                <span class="action-icon">🎟️</span>
                استخدام الكوبونات
            </a>
            <a href="admin_coupons.php" class="action-button">
                <span class="action-icon">📊</span>
                إدارة الكوبونات
            </a>
            <a href="admin_landing.php" class="action-button">
                <span class="action-icon">🌐</span>
                إدارة صفحة الهبوط
            </a>
        </div>
    </div>
</body>
</html>
