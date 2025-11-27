<?php
session_start();
require_once "config.php";

// Check if user is logged in
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

$customer_data = null;
$visit_history = [];
$reward_history = [];
$message = "";
$phone_search = "";

// Handle customer search by phone or name
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["search_customer"])) {
    $phone_search = trim($_POST["phone_search"]);

    // Get customer data - search by phone or name
    $sql = "SELECT * FROM customers WHERE phone_number = ? OR name LIKE ?";
    if ($stmt = $link->prepare($sql)) {
        $search_like = "%" . $phone_search . "%";
        $stmt->bind_param("ss", $phone_search, $search_like);
        if ($stmt->execute()) {
            $result = $stmt->get_result();
            if ($result->num_rows == 1) {
                $customer_data = $result->fetch_assoc();

                // Get visit history
                $visit_sql = "SELECT v.*, u.username FROM visits v
                              JOIN users u ON v.registered_by = u.id
                              WHERE v.customer_id = ?
                              ORDER BY v.visit_date DESC LIMIT 20";
                if ($visit_stmt = $link->prepare($visit_sql)) {
                    $visit_stmt->bind_param("i", $customer_data['id']);
                    $visit_stmt->execute();
                    $visit_result = $visit_stmt->get_result();
                    while ($row = $visit_result->fetch_assoc()) {
                        $visit_history[] = $row;
                    }
                    $visit_stmt->close();
                }

                // Get reward history
                $reward_sql = "SELECT r.*, u.username FROM rewards r
                               JOIN users u ON r.redeemed_by = u.id
                               WHERE r.customer_id = ?
                               ORDER BY r.redemption_date DESC";
                if ($reward_stmt = $link->prepare($reward_sql)) {
                    $reward_stmt->bind_param("i", $customer_data['id']);
                    $reward_stmt->execute();
                    $reward_result = $reward_stmt->get_result();
                    while ($row = $reward_result->fetch_assoc()) {
                        $reward_history[] = $row;
                    }
                    $reward_stmt->close();
                }
            } elseif ($result->num_rows > 1) {
                $message = "تم العثور على عدة عملاء. يرجى تحديد رقم الهاتف بدقة أكبر.";
            } else {
                $message = "لم يتم العثور على عميل بهذا الرقم أو الاسم";
            }
        }
        $stmt->close();
    }
}

// Handle customer search by code
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["search_by_code"])) {
    $customer_code = trim($_POST["customer_code"]);

    // Convert code to customer ID (remove leading zeros)
    $customer_id_search = (int)$customer_code;

    // Get customer data by ID
    $sql = "SELECT * FROM customers WHERE id = ?";
    if ($stmt = $link->prepare($sql)) {
        $stmt->bind_param("i", $customer_id_search);
        if ($stmt->execute()) {
            $result = $stmt->get_result();
            if ($result->num_rows == 1) {
                $customer_data = $result->fetch_assoc();

                // Set phone_search to display in URL
                $phone_search = $customer_data['phone_number'];

                // Get visit history
                $visit_sql = "SELECT v.*, u.username FROM visits v
                              JOIN users u ON v.registered_by = u.id
                              WHERE v.customer_id = ?
                              ORDER BY v.visit_date DESC LIMIT 20";
                if ($visit_stmt = $link->prepare($visit_sql)) {
                    $visit_stmt->bind_param("i", $customer_data['id']);
                    $visit_stmt->execute();
                    $visit_result = $visit_stmt->get_result();
                    while ($row = $visit_result->fetch_assoc()) {
                        $visit_history[] = $row;
                    }
                    $visit_stmt->close();
                }

                // Get reward history
                $reward_sql = "SELECT r.*, u.username FROM rewards r
                               JOIN users u ON r.redeemed_by = u.id
                               WHERE r.customer_id = ?
                               ORDER BY r.redemption_date DESC";
                if ($reward_stmt = $link->prepare($reward_sql)) {
                    $reward_stmt->bind_param("i", $customer_data['id']);
                    $reward_stmt->execute();
                    $reward_result = $reward_stmt->get_result();
                    while ($row = $reward_result->fetch_assoc()) {
                        $reward_history[] = $row;
                    }
                    $reward_stmt->close();
                }
            } else {
                $message = "لم يتم العثور على عميل بهذا الرمز";
            }
        }
        $stmt->close();
    }
}

// Handle visit registration
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["register_visit"])) {
    $customer_id = $_POST["customer_id"];
    $user_id = $_SESSION["id"];

    // Start transaction
    $link->begin_transaction();
    try {
        // Insert visit record
        $visit_sql = "INSERT INTO visits (customer_id, registered_by) VALUES (?, ?)";
        $stmt = $link->prepare($visit_sql);
        $stmt->bind_param("ii", $customer_id, $user_id);
        $stmt->execute();
        $stmt->close();

        // Get customer data for notification
        $customer_sql = "SELECT name, phone_number, current_card_visits FROM customers WHERE id = ?";
        $cust_stmt = $link->prepare($customer_sql);
        $cust_stmt->bind_param("i", $customer_id);
        $cust_stmt->execute();
        $cust_result = $cust_stmt->get_result();
        $customer_info = $cust_result->fetch_assoc();
        $cust_stmt->close();

        $old_visits = $customer_info['current_card_visits'];

        // Update customer visit counts
        $update_sql = "UPDATE customers SET total_visits = total_visits + 1,
                       current_card_visits = current_card_visits + 1
                       WHERE id = ?";
        $stmt = $link->prepare($update_sql);
        $stmt->bind_param("i", $customer_id);
        $stmt->execute();
        $stmt->close();

        $link->commit();

        // Send notification via n8n webhook
        require_once "n8n_config.php";
        $new_visits = $old_visits + 1;
        $remaining = 5 - $new_visits;
        if ($remaining > 0) {
            send_visit_notification(
                $customer_info['phone_number'],
                $customer_info['name'],
                $new_visits,
                $remaining
            );
        }

        $message = "تم تسجيل الزيارة بنجاح!";

        // Refresh customer data
        header("Location: " . $_SERVER['PHP_SELF'] . "?phone=" . urlencode($_POST['phone_number']));
        exit;
    } catch (Exception $e) {
        $link->rollback();
        $message = "حدث خطأ أثناء تسجيل الزيارة";
    }
}

// Handle reward redemption
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["redeem_reward"])) {
    $customer_id = $_POST["customer_id"];
    $user_id = $_SESSION["id"];

    $link->begin_transaction();
    try {
        // Get customer data for notification
        $customer_sql = "SELECT name, phone_number FROM customers WHERE id = ?";
        $cust_stmt = $link->prepare($customer_sql);
        $cust_stmt->bind_param("i", $customer_id);
        $cust_stmt->execute();
        $cust_result = $cust_stmt->get_result();
        $customer_info = $cust_result->fetch_assoc();
        $cust_stmt->close();

        // Insert reward record
        $reward_sql = "INSERT INTO rewards (customer_id, redeemed_by) VALUES (?, ?)";
        $stmt = $link->prepare($reward_sql);
        $stmt->bind_param("ii", $customer_id, $user_id);
        $stmt->execute();
        $stmt->close();

        // Reset card visits and increment rewards count
        $update_sql = "UPDATE customers SET current_card_visits = 0,
                       total_rewards_redeemed = total_rewards_redeemed + 1
                       WHERE id = ?";
        $stmt = $link->prepare($update_sql);
        $stmt->bind_param("i", $customer_id);
        $stmt->execute();
        $stmt->close();

        $link->commit();

        // Send reset notification via n8n webhook
        require_once "n8n_config.php";
        send_reset_notification(
            $customer_info['phone_number'],
            $customer_info['name']
        );

        $message = "تم منح الجائزة وإعادة تعيين البطاقة بنجاح!";

        header("Location: " . $_SERVER['PHP_SELF'] . "?phone=" . urlencode($_POST['phone_number']));
        exit;
    } catch (Exception $e) {
        $link->rollback();
        $message = "حدث خطأ أثناء منح الجائزة";
    }
}

// Auto-load customer if phone in URL
if (isset($_GET['phone'])) {
    $_POST['phone_search'] = $_GET['phone'];
    $_POST['search_customer'] = true;
    $phone_search = $_GET['phone'];

    $sql = "SELECT * FROM customers WHERE phone_number = ?";
    if ($stmt = $link->prepare($sql)) {
        $stmt->bind_param("s", $phone_search);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows == 1) {
            $customer_data = $result->fetch_assoc();

            $visit_sql = "SELECT v.*, u.username FROM visits v
                          JOIN users u ON v.registered_by = u.id
                          WHERE v.customer_id = ?
                          ORDER BY v.visit_date DESC LIMIT 20";
            if ($visit_stmt = $link->prepare($visit_sql)) {
                $visit_stmt->bind_param("i", $customer_data['id']);
                $visit_stmt->execute();
                $visit_result = $visit_stmt->get_result();
                while ($row = $visit_result->fetch_assoc()) {
                    $visit_history[] = $row;
                }
                $visit_stmt->close();
            }

            $reward_sql = "SELECT r.*, u.username FROM rewards r
                           JOIN users u ON r.redeemed_by = u.id
                           WHERE r.customer_id = ?
                           ORDER BY r.redemption_date DESC";
            if ($reward_stmt = $link->prepare($reward_sql)) {
                $reward_stmt->bind_param("i", $customer_data['id']);
                $reward_stmt->execute();
                $reward_result = $reward_stmt->get_result();
                while ($row = $reward_result->fetch_assoc()) {
                    $reward_history[] = $row;
                }
                $reward_stmt->close();
            }
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ملف العميل - Astro Loyalty</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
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
                <a href="customer_profile.php" class="active">البحث عن عميل</a>
                <a href="register.php">عميل جديد</a>
                <a href="redeem_coupon.php">استخدام الكوبون</a>
                <?php if ($_SESSION["role"] == "admin"): ?>
                    <a href="admin.php">إدارة النظام</a>
                <?php endif; ?>
                <a href="logout.php" class="logout-link">تسجيل الخروج</a>
            </div>
        </div>
    </nav>

    <div class="main-container">
        <div class="search-section">
            <h2>Customer Visit</h2>

            <!-- QR Code Scanner -->
            <div style="margin-bottom: 30px;">
                <button id="startScanBtn" class="btn-search" style="background: linear-gradient(135deg, #00FF88, #00CC66);">
                    📷 Scan QR Code
                </button>
                <div id="qr-reader" style="display: none; width: 100%; max-width: 500px; margin: 20px auto; border: 3px solid var(--primary-cyan); border-radius: 15px; overflow: hidden;"></div>
                <p id="scan-result" style="text-align: center; color: var(--success-green); margin-top: 10px; font-weight: 600;"></p>
            </div>

            <div class="divider" style="margin: 20px 0;">
                <span>أو</span>
            </div>

            <!-- Search by Phone or Name -->
            <form method="POST" class="search-form">
                <div class="input-group">
                    <input type="text" name="phone_search" placeholder="Enter Phone Number or Name"
                           value="<?php echo htmlspecialchars($phone_search); ?>">
                    <button type="submit" name="search_customer" class="btn-search">Search</button>
                </div>
            </form>

            <div class="divider" style="margin: 20px 0;">
                <span>أو</span>
            </div>

            <!-- Search by Customer Code -->
            <form method="POST" class="search-form">
                <div class="input-group">
                    <input type="text" name="customer_code" placeholder="Enter Customer Code (e.g., 000123)"
                           pattern="[0-9]{6}" maxlength="6" title="أدخل 6 أرقام">
                    <button type="submit" name="search_by_code" class="btn-search" style="background: linear-gradient(135deg, #FFD700, #FFA500);">Search by Code</button>
                </div>
            </form>
        </div>

        <?php if ($message && !$customer_data): ?>
            <div class="alert alert-error"><?php echo $message; ?></div>
        <?php endif; ?>

        <?php if ($customer_data): ?>
            <div class="profile-container">
                <div class="profile-header">
                    <div class="customer-info">
                        <h2><?php echo htmlspecialchars($customer_data['name']); ?></h2>
                        <p class="phone-number"><?php echo htmlspecialchars($customer_data['phone_number']); ?></p>
                        <div class="stats">
                            <div class="stat-item">
                                <span class="stat-value"><?php echo $customer_data['total_visits']; ?></span>
                                <span class="stat-label">إجمالي الزيارات</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value"><?php echo $customer_data['total_rewards_redeemed']; ?></span>
                                <span class="stat-label">الجوائز المستلمة</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-progress">
                    <h3>Current Visits: <?php echo $customer_data['current_card_visits']; ?>/5</h3>
                    <div class="visits-display">
                        <?php for ($i = 1; $i <= 7; $i++): ?>
                            <?php if ($i <= 5): ?>
                                <div class="visit-circle <?php echo ($i <= $customer_data['current_card_visits']) ? 'filled' : ''; ?>">
                                    <?php echo $i; ?>
                                </div>
                            <?php elseif ($i == 6): ?>
                                <div class="arrow-icon">→</div>
                            <?php else: ?>
                                <div class="visit-circle reward-circle <?php echo ($customer_data['current_card_visits'] >= 5) ? 'ready' : ''; ?>">
                                    <span class="reward-icon">🎁</span>
                                </div>
                            <?php endif; ?>
                        <?php endfor; ?>
                    </div>

                    <?php if ($customer_data['current_card_visits'] < 5): ?>
                        <form method="POST" class="action-form">
                            <input type="hidden" name="customer_id" value="<?php echo $customer_data['id']; ?>">
                            <input type="hidden" name="phone_number" value="<?php echo $customer_data['phone_number']; ?>">
                            <button type="submit" name="register_visit" class="btn-primary">Register Visit</button>
                        </form>
                    <?php else: ?>
                        <div class="reward-ready">
                            <p class="reward-message">العميل مؤهل للحصول على الجائزة!</p>
                            <p class="reward-details">ساعة لعب مجانية + مشروب</p>
                            <form method="POST" class="action-form">
                                <input type="hidden" name="customer_id" value="<?php echo $customer_data['id']; ?>">
                                <input type="hidden" name="phone_number" value="<?php echo $customer_data['phone_number']; ?>">
                                <button type="submit" name="redeem_reward" class="btn-reward">منح الجائزة وإعادة التعيين</button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if (!empty($visit_history)): ?>
                    <div class="history-section">
                        <h3>سجل الزيارات</h3>
                        <div class="history-table">
                            <table>
                                <thead>
                                    <tr>
                                        <th>التاريخ</th>
                                        <th>الوقت</th>
                                        <th>المسجل بواسطة</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($visit_history as $visit): ?>
                                        <tr>
                                            <td><?php echo date('Y-m-d', strtotime($visit['visit_date'])); ?></td>
                                            <td><?php echo date('H:i', strtotime($visit['visit_date'])); ?></td>
                                            <td><?php echo htmlspecialchars($visit['username']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($reward_history)): ?>
                    <div class="history-section">
                        <h3>سجل الجوائز</h3>
                        <div class="history-table">
                            <table>
                                <thead>
                                    <tr>
                                        <th>التاريخ</th>
                                        <th>الجائزة</th>
                                        <th>المسجل بواسطة</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($reward_history as $reward): ?>
                                        <tr class="reward-row">
                                            <td><?php echo date('Y-m-d H:i', strtotime($reward['redemption_date'])); ?></td>
                                            <td><?php echo htmlspecialchars($reward['reward_type']); ?></td>
                                            <td><?php echo htmlspecialchars($reward['username']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <script>
        let html5QrcodeScanner = null;
        let isScanning = false;

        document.getElementById('startScanBtn').addEventListener('click', function() {
            const qrReader = document.getElementById('qr-reader');
            const scanBtn = document.getElementById('startScanBtn');
            const scanResult = document.getElementById('scan-result');

            if (!isScanning) {
                // Start scanning
                qrReader.style.display = 'block';
                scanBtn.textContent = '⏹️ Stop Scanning';
                scanBtn.style.background = 'linear-gradient(135deg, #FF3366, #CC0033)';
                isScanning = true;

                html5QrcodeScanner = new Html5Qrcode("qr-reader");

                html5QrcodeScanner.start(
                    { facingMode: "environment" },
                    {
                        fps: 10,
                        qrbox: { width: 250, height: 250 }
                    },
                    (decodedText, decodedResult) => {
                        // QR code successfully scanned
                        console.log(`Code scanned: ${decodedText}`);
                        scanResult.textContent = `✓ Scanned: ${decodedText}`;

                        // Extract customer code from QR
                        // Format: ASTRO-000123
                        const match = decodedText.match(/ASTRO-(\d{6})/);
                        if (match) {
                            const customerCode = match[1];

                            // Stop scanner
                            html5QrcodeScanner.stop().then(() => {
                                isScanning = false;
                                qrReader.style.display = 'none';
                                scanBtn.textContent = '📷 Scan QR Code';
                                scanBtn.style.background = 'linear-gradient(135deg, #00FF88, #00CC66)';

                                // Redirect to customer profile with code
                                const form = document.createElement('form');
                                form.method = 'POST';
                                form.action = '';

                                const codeInput = document.createElement('input');
                                codeInput.type = 'hidden';
                                codeInput.name = 'customer_code';
                                codeInput.value = customerCode;
                                form.appendChild(codeInput);

                                const submitInput = document.createElement('input');
                                submitInput.type = 'hidden';
                                submitInput.name = 'search_by_code';
                                submitInput.value = '1';
                                form.appendChild(submitInput);

                                document.body.appendChild(form);
                                form.submit();
                            }).catch(err => {
                                console.error('Error stopping scanner:', err);
                            });
                        } else {
                            scanResult.textContent = '⚠️ Invalid QR code format';
                            scanResult.style.color = 'var(--error-red)';
                        }
                    },
                    (errorMessage) => {
                        // Scanning error (can be ignored for continuous scanning)
                    }
                ).catch(err => {
                    console.error('Error starting scanner:', err);
                    scanResult.textContent = '⚠️ Camera access denied or not available';
                    scanResult.style.color = 'var(--error-red)';
                    isScanning = false;
                    qrReader.style.display = 'none';
                    scanBtn.textContent = '📷 Scan QR Code';
                    scanBtn.style.background = 'linear-gradient(135deg, #00FF88, #00CC66)';
                });
            } else {
                // Stop scanning
                if (html5QrcodeScanner) {
                    html5QrcodeScanner.stop().then(() => {
                        isScanning = false;
                        qrReader.style.display = 'none';
                        scanBtn.textContent = '📷 Scan QR Code';
                        scanBtn.style.background = 'linear-gradient(135deg, #00FF88, #00CC66)';
                        scanResult.textContent = '';
                    }).catch(err => {
                        console.error('Error stopping scanner:', err);
                    });
                }
            }
        });
    </script>
</body>
</html>
