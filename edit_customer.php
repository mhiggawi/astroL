<?php
session_start();

// Check if user is logged in and is admin
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

// Only admin can edit customers
if ($_SESSION["role"] !== "admin") {
    header("location: dashboard.php");
    exit;
}

require_once "config.php";

$customer_id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$customer_data = null;
$success_message = "";
$error_message = "";

// Fetch customer data
if ($customer_id > 0) {
    $sql = "SELECT * FROM customers WHERE id = ?";
    if ($stmt = $link->prepare($sql)) {
        $stmt->bind_param("i", $customer_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $customer_data = $result->fetch_assoc();
        } else {
            header("location: manage_customers.php");
            exit;
        }
        $stmt->close();
    }
} else {
    header("location: manage_customers.php");
    exit;
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update_customer"])) {
    $name = trim($_POST["name"]);
    $phone_number = trim($_POST["phone_number"]);
    $email = trim($_POST["email"]);
    $current_card_visits = (int)$_POST["current_card_visits"];
    $total_visits = (int)$_POST["total_visits"];
    $total_rewards_redeemed = (int)$_POST["total_rewards_redeemed"];

    // Validation
    if (empty($name) || empty($phone_number)) {
        $error_message = "الاسم ورقم الهاتف مطلوبان";
    } else {
        // Check if phone number is already used by another customer
        $check_sql = "SELECT id FROM customers WHERE phone_number = ? AND id != ?";
        if ($check_stmt = $link->prepare($check_sql)) {
            $check_stmt->bind_param("si", $phone_number, $customer_id);
            $check_stmt->execute();
            $check_stmt->store_result();

            if ($check_stmt->num_rows > 0) {
                $error_message = "رقم الهاتف مستخدم بالفعل من قبل عميل آخر";
            } else {
                // Update customer
                $update_sql = "UPDATE customers SET
                               name = ?,
                               phone_number = ?,
                               email = ?,
                               current_card_visits = ?,
                               total_visits = ?,
                               total_rewards_redeemed = ?
                               WHERE id = ?";

                if ($update_stmt = $link->prepare($update_sql)) {
                    $update_stmt->bind_param("sssiiii",
                        $name,
                        $phone_number,
                        $email,
                        $current_card_visits,
                        $total_visits,
                        $total_rewards_redeemed,
                        $customer_id
                    );

                    if ($update_stmt->execute()) {
                        $success_message = "تم تحديث بيانات العميل بنجاح";
                        // Refresh customer data
                        $customer_data['name'] = $name;
                        $customer_data['phone_number'] = $phone_number;
                        $customer_data['email'] = $email;
                        $customer_data['current_card_visits'] = $current_card_visits;
                        $customer_data['total_visits'] = $total_visits;
                        $customer_data['total_rewards_redeemed'] = $total_rewards_redeemed;
                    } else {
                        $error_message = "حدث خطأ أثناء تحديث البيانات";
                    }
                    $update_stmt->close();
                }
            }
            $check_stmt->close();
        }
    }
}

// Get visit history
$visit_history = [];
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

// Get reward history
$reward_history = [];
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
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل بيانات العميل - Astro Loyalty</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .edit-customer-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
        }

        .edit-form-section {
            background: var(--card-bg);
            padding: 40px;
            border-radius: 15px;
            border: 2px solid var(--primary-cyan);
            box-shadow: 0 0 30px rgba(0, 255, 255, 0.2);
            margin-bottom: 30px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .form-field {
            display: flex;
            flex-direction: column;
        }

        .form-field label {
            color: var(--primary-cyan);
            font-family: 'Orbitron', sans-serif;
            margin-bottom: 10px;
            font-size: 1.1em;
        }

        .form-field input {
            padding: 15px;
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid var(--primary-cyan);
            border-radius: 10px;
            color: white;
            font-size: 1.1em;
            font-family: 'Rajdhani', sans-serif;
        }

        .form-field input:focus {
            outline: none;
            border-color: var(--accent-gold);
            box-shadow: 0 0 15px rgba(255, 215, 0, 0.3);
        }

        .customer-code-display {
            background: linear-gradient(135deg, rgba(0, 255, 255, 0.1), rgba(0, 128, 255, 0.1));
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 30px;
            border: 2px solid var(--primary-cyan);
        }

        .customer-code-display .code {
            font-family: 'Orbitron', sans-serif;
            font-size: 3em;
            color: var(--primary-cyan);
            font-weight: 900;
            letter-spacing: 5px;
            text-shadow: 0 0 20px rgba(0, 255, 255, 0.6);
        }

        .button-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }

        .btn-update {
            padding: 15px 50px;
            background: linear-gradient(135deg, var(--primary-cyan), var(--primary-blue));
            border: none;
            border-radius: 10px;
            color: var(--dark-bg);
            font-size: 1.2em;
            font-weight: 700;
            cursor: pointer;
            font-family: 'Orbitron', sans-serif;
            transition: all 0.3s ease;
        }

        .btn-update:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(0, 255, 255, 0.5);
        }

        .btn-cancel {
            padding: 15px 50px;
            background: #666;
            border: none;
            border-radius: 10px;
            color: white;
            font-size: 1.2em;
            font-weight: 700;
            cursor: pointer;
            font-family: 'Orbitron', sans-serif;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }

        .btn-cancel:hover {
            background: #777;
            transform: translateY(-2px);
        }

        .history-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }

        .history-card {
            background: var(--card-bg);
            padding: 30px;
            border-radius: 15px;
            border: 2px solid var(--primary-cyan);
            box-shadow: 0 0 20px rgba(0, 255, 255, 0.2);
        }

        .history-card h3 {
            color: var(--primary-cyan);
            font-family: 'Orbitron', sans-serif;
            margin-bottom: 20px;
            font-size: 1.5em;
        }

        .history-item {
            padding: 15px;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 10px;
            margin-bottom: 10px;
            border-left: 4px solid var(--primary-cyan);
        }

        .history-item p {
            margin: 5px 0;
            color: var(--text-primary);
        }

        .warning-note {
            background: rgba(255, 215, 0, 0.1);
            border: 2px solid var(--accent-gold);
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            color: var(--accent-gold);
            font-family: 'Rajdhani', sans-serif;
        }
    </style>
</head>
<body>
    <nav class="top-nav">
        <div class="nav-content">
            <img src="astro_logo.png" alt="Astro Logo" class="nav-logo">
            <h1>Astro Loyalty Card - تعديل بيانات العميل</h1>
            <div class="nav-links">
                <a href="manage_customers.php">إدارة العملاء</a>
                <a href="dashboard.php">لوحة التحكم</a>
                <span style="color: var(--primary-cyan);">مرحباً، <?php echo htmlspecialchars($_SESSION["full_name"]); ?></span>
                <a href="logout.php" class="logout-link">تسجيل الخروج</a>
            </div>
        </div>
    </nav>

    <div class="edit-customer-container">
        <?php if ($success_message): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="alert alert-error"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <div class="customer-code-display">
            <p style="color: var(--text-secondary); margin-bottom: 10px; font-size: 1.1em;">رمز العميل:</p>
            <div class="code"><?php echo str_pad($customer_data['id'], 6, '0', STR_PAD_LEFT); ?></div>
        </div>

        <div class="edit-form-section">
            <h2 style="color: var(--primary-cyan); font-family: 'Orbitron', sans-serif; margin-bottom: 30px; font-size: 2em; text-align: center;">
                ✏️ تعديل بيانات العميل
            </h2>

            <div class="warning-note">
                ⚠️ <strong>تنبيه:</strong> تعديل الزيارات والجوائز يؤثر على حساب العميل. تأكد من الأرقام قبل الحفظ.
            </div>

            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . "?id=" . $customer_id; ?>">
                <div class="form-grid">
                    <div class="form-field">
                        <label>الاسم *</label>
                        <input
                            type="text"
                            name="name"
                            value="<?php echo htmlspecialchars($customer_data['name']); ?>"
                            required
                        >
                    </div>

                    <div class="form-field">
                        <label>رقم الهاتف *</label>
                        <input
                            type="text"
                            name="phone_number"
                            value="<?php echo htmlspecialchars($customer_data['phone_number']); ?>"
                            required
                        >
                    </div>

                    <div class="form-field">
                        <label>البريد الإلكتروني</label>
                        <input
                            type="email"
                            name="email"
                            value="<?php echo htmlspecialchars($customer_data['email']); ?>"
                        >
                    </div>

                    <div class="form-field">
                        <label>الزيارات الحالية (0-5)</label>
                        <input
                            type="number"
                            name="current_card_visits"
                            value="<?php echo $customer_data['current_card_visits']; ?>"
                            min="0"
                            max="5"
                            required
                        >
                    </div>

                    <div class="form-field">
                        <label>إجمالي الزيارات</label>
                        <input
                            type="number"
                            name="total_visits"
                            value="<?php echo $customer_data['total_visits']; ?>"
                            min="0"
                            required
                        >
                    </div>

                    <div class="form-field">
                        <label>إجمالي الجوائز المستلمة</label>
                        <input
                            type="number"
                            name="total_rewards_redeemed"
                            value="<?php echo $customer_data['total_rewards_redeemed']; ?>"
                            min="0"
                            required
                        >
                    </div>
                </div>

                <div class="button-group">
                    <button type="submit" name="update_customer" class="btn-update">
                        💾 حفظ التغييرات
                    </button>
                    <a href="manage_customers.php" class="btn-cancel">
                        ❌ إلغاء
                    </a>
                </div>
            </form>
        </div>

        <div class="history-section">
            <?php if (!empty($visit_history)): ?>
                <div class="history-card">
                    <h3>📅 سجل الزيارات (آخر 20)</h3>
                    <?php foreach ($visit_history as $visit): ?>
                        <div class="history-item">
                            <p><strong>التاريخ:</strong> <?php echo date('Y-m-d H:i', strtotime($visit['visit_date'])); ?></p>
                            <?php if ($visit['registered_by_name']): ?>
                                <p><strong>مسجل بواسطة:</strong> <?php echo htmlspecialchars($visit['registered_by_name']); ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($reward_history)): ?>
                <div class="history-card">
                    <h3>🎁 سجل الجوائز</h3>
                    <?php foreach ($reward_history as $reward): ?>
                        <div class="history-item">
                            <p><strong>نوع الجائزة:</strong> <?php echo htmlspecialchars($reward['reward_type']); ?></p>
                            <p><strong>التاريخ:</strong> <?php echo date('Y-m-d H:i', strtotime($reward['redemption_date'])); ?></p>
                            <?php if ($reward['redeemed_by_name']): ?>
                                <p><strong>منحت بواسطة:</strong> <?php echo htmlspecialchars($reward['redeemed_by_name']); ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
