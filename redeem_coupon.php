<?php
session_start();

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

require_once "config.php";

$message = "";
$error = "";
$coupon_info = null;
$success = false;

// Handle coupon redemption
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["redeem"])) {
    $coupon_code = strtoupper(trim($_POST["coupon_code"]));
    $customer_id = !empty($_POST["customer_id"]) ? intval($_POST["customer_id"]) : null;

    // Check if coupon exists and is valid
    $sql = "SELECT * FROM platform_coupons WHERE coupon_code = ?";
    if ($stmt = $link->prepare($sql)) {
        $stmt->bind_param("s", $coupon_code);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $coupon = $result->fetch_assoc();

            if ($coupon['is_used'] == 0) {
                // Coupon is valid and not used
                $success = true;

                // Update coupon as used
                $update_sql = "UPDATE platform_coupons SET
                              is_used = 1,
                              date_used = NOW(),
                              staff_id_used = ?,
                              customer_id = ?
                              WHERE coupon_code = ?";

                if ($update_stmt = $link->prepare($update_sql)) {
                    $update_stmt->bind_param("iis", $_SESSION["id"], $customer_id, $coupon_code);
                    $update_stmt->execute();
                    $update_stmt->close();
                }

                // Log redemption
                $log_sql = "INSERT INTO coupon_redemption_log (coupon_code, action, staff_id, customer_id, notes)
                           VALUES (?, 'redeemed', ?, ?, ?)";
                $log_stmt = $link->prepare($log_sql);
                $log_notes = "Redeemed successfully";
                $log_stmt->bind_param("siis", $coupon_code, $_SESSION["id"], $customer_id, $log_notes);
                $log_stmt->execute();
                $log_stmt->close();

                $coupon_info = $coupon;
                $message = "✓ الكوبون صالح! تم منح الجائزة بنجاح";
            } else {
                // Coupon already used
                $error = "⚠️ الكوبون مستخدم مسبقاً";
                $error .= "<br>تاريخ الاستخدام: " . date('Y-m-d H:i', strtotime($coupon['date_used']));

                // Log attempt
                $log_sql = "INSERT INTO coupon_redemption_log (coupon_code, action, staff_id, notes)
                           VALUES (?, 'attempted', ?, 'Already used')";
                $log_stmt = $link->prepare($log_sql);
                $log_stmt->bind_param("si", $coupon_code, $_SESSION["id"]);
                $log_stmt->execute();
                $log_stmt->close();

                $coupon_info = $coupon;
            }
        } else {
            // Coupon not found
            $error = "⚠️ الكوبون غير موجود في النظام";

            // Log attempt
            $log_sql = "INSERT INTO coupon_redemption_log (coupon_code, action, staff_id, notes)
                       VALUES (?, 'attempted', ?, 'Code not found')";
            $log_stmt = $link->prepare($log_sql);
            $log_stmt->bind_param("si", $coupon_code, $_SESSION["id"]);
            $log_stmt->execute();
            $log_stmt->close();
        }
        $stmt->close();
    }
}

// Get today's statistics
$today_stats = [
    'redeemed' => 0,
    'my_redeemed' => 0
];

$sql = "SELECT COUNT(*) as count FROM platform_coupons WHERE DATE(date_used) = CURDATE()";
$result = $link->query($sql);
if ($result) {
    $row = $result->fetch_assoc();
    $today_stats['redeemed'] = $row['count'];
}

$sql = "SELECT COUNT(*) as count FROM platform_coupons WHERE DATE(date_used) = CURDATE() AND staff_id_used = ?";
$stmt = $link->prepare($sql);
$stmt->bind_param("i", $_SESSION["id"]);
$stmt->execute();
$result = $stmt->get_result();
if ($result) {
    $row = $result->fetch_assoc();
    $today_stats['my_redeemed'] = $row['count'];
}
$stmt->close();

// Get recent redemptions
$recent_redemptions = [];
$sql = "SELECT c.*, u.username, cust.name as customer_name
        FROM platform_coupons c
        LEFT JOIN users u ON c.staff_id_used = u.id
        LEFT JOIN customers cust ON c.customer_id = cust.id
        WHERE c.is_used = 1
        ORDER BY c.date_used DESC
        LIMIT 10";
$result = $link->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $recent_redemptions[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>استخدام الكوبونات - Astro Loyalty</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://unpkg.com/@ericblade/quagga2/dist/quagga.js"></script>
    <style>
        .scanner-section {
            background: var(--card-bg);
            border: 3px solid var(--primary-cyan);
            border-radius: 20px;
            padding: 40px;
            margin-bottom: 30px;
            box-shadow: 0 0 40px rgba(0, 255, 255, 0.3);
            text-align: center;
        }

        .scanner-input {
            width: 100%;
            max-width: 500px;
            padding: 20px;
            font-size: 1.8em;
            text-align: center;
            background: rgba(0, 0, 0, 0.5);
            border: 3px solid var(--primary-cyan);
            border-radius: 15px;
            color: var(--primary-cyan);
            font-family: 'Orbitron', sans-serif;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin: 20px auto;
            display: block;
        }

        .scanner-input:focus {
            outline: none;
            border-color: var(--accent-gold);
            box-shadow: 0 0 30px rgba(255, 215, 0, 0.5);
        }

        .result-box {
            margin-top: 30px;
            padding: 30px;
            border-radius: 15px;
            font-size: 1.3em;
            font-weight: 700;
        }

        .result-box.success {
            background: linear-gradient(135deg, rgba(0, 255, 136, 0.2), rgba(0, 255, 136, 0.1));
            border: 3px solid var(--success-green);
            color: var(--success-green);
        }

        .result-box.error {
            background: linear-gradient(135deg, rgba(255, 51, 102, 0.2), rgba(255, 51, 102, 0.1));
            border: 3px solid var(--error-red);
            color: var(--error-red);
        }

        .coupon-details {
            margin-top: 20px;
            padding: 20px;
            background: rgba(0, 0, 0, 0.3);
            border-radius: 10px;
            text-align: right;
        }

        .coupon-detail-item {
            padding: 10px 0;
            border-bottom: 1px solid rgba(0, 255, 255, 0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .coupon-detail-item:last-child {
            border-bottom: none;
        }

        .source-highlight {
            display: inline-block;
            padding: 10px 20px;
            background: var(--accent-gold);
            color: var(--dark-bg);
            border-radius: 10px;
            font-weight: 900;
            font-size: 1.2em;
        }

        .quick-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .quick-stat-card {
            background: var(--card-bg);
            border: 2px solid var(--primary-cyan);
            border-radius: 15px;
            padding: 20px;
            text-align: center;
        }

        .quick-stat-number {
            font-family: 'Orbitron', sans-serif;
            font-size: 2.5em;
            color: var(--primary-cyan);
            font-weight: 900;
        }

        .camera-btn {
            margin-top: 20px;
            padding: 15px 40px;
            background: linear-gradient(135deg, #00FF88, #00CC66);
            color: var(--dark-bg);
            border: none;
            border-radius: 10px;
            font-size: 1.2em;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .camera-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(0, 255, 136, 0.5);
        }

        .camera-btn.stop {
            background: linear-gradient(135deg, #FF3366, #CC0033);
        }
    </style>
</head>
<body>
    <nav class="top-nav">
        <div class="nav-content">
            <img src="astro_logo.png" alt="Astro Logo" class="nav-logo">
            <h1>Astro Loyalty Card</h1>
            <div class="nav-links">
                <?php if ($_SESSION["role"] == "admin"): ?>
                    <a href="dashboard.php">لوحة التحكم</a>
                    <a href="admin_coupons.php">إدارة الكوبونات</a>
                <?php endif; ?>
                <a href="redeem_coupon.php" class="active">استخدام الكوبون</a>
                <a href="customer_profile.php">البحث عن عميل</a>
                <a href="logout.php" class="logout-link">تسجيل الخروج</a>
            </div>
        </div>
    </nav>

    <div class="main-container">
        <h2 style="text-align: center; color: var(--primary-cyan); margin-bottom: 30px;">
            🎟️ استخدام الكوبون
        </h2>

        <!-- Quick Stats -->
        <div class="quick-stats">
            <div class="quick-stat-card">
                <div class="quick-stat-number"><?php echo $today_stats['redeemed']; ?></div>
                <p style="color: var(--text-secondary); margin-top: 10px;">تم استخدامه اليوم</p>
            </div>
            <div class="quick-stat-card">
                <div class="quick-stat-number"><?php echo $today_stats['my_redeemed']; ?></div>
                <p style="color: var(--text-secondary); margin-top: 10px;">قمت باستخدامه اليوم</p>
            </div>
        </div>

        <!-- Scanner Section -->
        <div class="scanner-section">
            <h3 style="color: var(--primary-cyan); margin-bottom: 20px; font-size: 1.8em;">
                <i class="fas fa-qrcode"></i> امسح أو أدخل الكوبون
            </h3>
            <p style="color: var(--text-secondary); margin-bottom: 10px;">
                استخدم ماسح الباركود أو أدخل الكود يدوياً
            </p>
            <p style="color: var(--success-green); margin-bottom: 20px; font-size: 0.95em;">
                <i class="fas fa-check-circle"></i> يدعم جميع أنواع الباركود: Code 128, Code 39, EAN-13, QR Code, وغيرها
            </p>

            <form method="POST" id="redeemForm">
                <input type="text" name="coupon_code" id="couponInput" class="scanner-input"
                       placeholder="A1-873-501" autofocus required
                       pattern="[A-Za-z0-9\-]+" title="أدخل كود الكوبون">

                <div id="scanner-container" style="display: none; width: 100%; max-width: 600px; margin: 20px auto; position: relative;">
                    <div id="interactive" class="viewport" style="width: 100%; height: 400px; border: 3px solid var(--primary-cyan); border-radius: 15px; overflow: hidden; position: relative;">
                        <video style="width: 100%; height: 100%; object-fit: cover;"></video>
                        <canvas class="drawingBuffer" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;"></canvas>
                    </div>
                    <div id="scanner-status" style="margin-top: 15px; padding: 12px; background: rgba(0, 255, 255, 0.1); border-radius: 8px; color: var(--text-secondary); font-size: 0.95em;">
                        <i class="fas fa-info-circle"></i> قم بتوجيه الكاميرا نحو الباركود بثبات...
                    </div>
                </div>

                <button type="button" id="cameraBtn" class="camera-btn">
                    <i class="fas fa-camera"></i> فتح الكاميرا
                </button>

                <div style="margin-top: 20px;">
                    <label style="color: var(--text-secondary); display: block; margin-bottom: 10px;">ربط بعميل (اختياري)</label>
                    <input type="number" name="customer_id" placeholder="رقم العميل"
                           style="width: 200px; padding: 12px; background: rgba(0,0,0,0.5); border: 2px solid var(--primary-cyan); border-radius: 8px; color: white; text-align: center;">
                </div>

                <button type="submit" name="redeem" class="btn-primary" style="margin-top: 30px; font-size: 1.3em; padding: 18px 50px;">
                    <i class="fas fa-check-circle"></i> استخدام الكوبون
                </button>
            </form>

            <?php if ($message): ?>
                <div class="result-box success">
                    <div style="font-size: 2em; margin-bottom: 15px;">✓</div>
                    <?php echo $message; ?>

                    <?php if ($coupon_info): ?>
                        <div class="coupon-details">
                            <div class="coupon-detail-item">
                                <span style="color: var(--text-secondary);">رمز الكوبون:</span>
                                <strong style="color: var(--primary-cyan); font-family: 'Orbitron', sans-serif; font-size: 1.2em;">
                                    <?php echo htmlspecialchars($coupon_info['coupon_code']); ?>
                                </strong>
                            </div>
                            <div class="coupon-detail-item">
                                <span style="color: var(--text-secondary);">المصدر:</span>
                                <span class="source-highlight">
                                    <i class="fas fa-bullhorn"></i>
                                    <?php echo htmlspecialchars($coupon_info['source_location']); ?>
                                </span>
                            </div>
                            <div class="coupon-detail-item">
                                <span style="color: var(--text-secondary);">تاريخ الإنشاء:</span>
                                <span style="color: var(--text-primary);">
                                    <?php echo date('Y-m-d', strtotime($coupon_info['date_issued'])); ?>
                                </span>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="result-box error">
                    <div style="font-size: 2em; margin-bottom: 15px;">⚠️</div>
                    <?php echo $error; ?>

                    <?php if ($coupon_info): ?>
                        <div class="coupon-details">
                            <div class="coupon-detail-item">
                                <span style="color: var(--text-secondary);">رمز الكوبون:</span>
                                <strong style="color: var(--error-red); font-family: 'Orbitron', sans-serif;">
                                    <?php echo htmlspecialchars($coupon_info['coupon_code']); ?>
                                </strong>
                            </div>
                            <div class="coupon-detail-item">
                                <span style="color: var(--text-secondary);">المصدر:</span>
                                <span><?php echo htmlspecialchars($coupon_info['source_location']); ?></span>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Recent Redemptions -->
        <?php if (!empty($recent_redemptions)): ?>
        <div class="dashboard-section">
            <h3 style="color: var(--primary-cyan); margin-bottom: 20px;">
                <i class="fas fa-history"></i> آخر الاستخدامات
            </h3>
            <div class="history-table">
                <table>
                    <thead>
                        <tr>
                            <th>الكوبون</th>
                            <th>المصدر</th>
                            <th>التاريخ</th>
                            <th>الموظف</th>
                            <th>العميل</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_redemptions as $redemption): ?>
                            <tr>
                                <td style="font-family: 'Orbitron', sans-serif; color: var(--primary-cyan);">
                                    <?php echo htmlspecialchars($redemption['coupon_code']); ?>
                                </td>
                                <td><?php echo htmlspecialchars($redemption['source_location']); ?></td>
                                <td style="color: var(--text-secondary); font-size: 0.9em;">
                                    <?php echo date('Y-m-d H:i', strtotime($redemption['date_used'])); ?>
                                </td>
                                <td><?php echo htmlspecialchars($redemption['username']); ?></td>
                                <td><?php echo htmlspecialchars($redemption['customer_name'] ?? '-'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <script>
        let isScanning = false;
        const couponInput = document.getElementById('couponInput');
        const cameraBtn = document.getElementById('cameraBtn');
        const scannerContainer = document.getElementById('scanner-container');
        const scannerStatus = document.getElementById('scanner-status');

        // Auto-focus on input
        couponInput.focus();

        // Camera button handler
        cameraBtn.addEventListener('click', function() {
            if (!isScanning) {
                startScanning();
            } else {
                stopScanning();
            }
        });

        function startScanning() {
            scannerContainer.style.display = 'block';
            cameraBtn.innerHTML = '<i class="fas fa-stop"></i> إيقاف الكاميرا';
            cameraBtn.classList.add('stop');
            isScanning = true;

            scannerStatus.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري تشغيل الكاميرا...';

            // Initialize Quagga barcode scanner
            Quagga.init({
                inputStream: {
                    name: "Live",
                    type: "LiveStream",
                    target: document.querySelector('#interactive'),
                    constraints: {
                        width: { ideal: 1280 },
                        height: { ideal: 720 },
                        facingMode: "environment" // Prefer back camera
                    }
                },
                decoder: {
                    readers: [
                        "code_128_reader",
                        "code_39_reader",
                        "code_39_vin_reader",
                        "ean_reader",
                        "ean_8_reader",
                        "code_93_reader",
                        "upc_reader",
                        "upc_e_reader",
                        "codabar_reader",
                        "i2of5_reader"
                    ],
                    debug: {
                        drawBoundingBox: true,
                        showFrequency: false,
                        drawScanline: true,
                        showPattern: false
                    },
                    multiple: false
                },
                locator: {
                    patchSize: "medium",
                    halfSample: true
                },
                numOfWorkers: 4,
                frequency: 10,
                locate: true
            }, function(err) {
                if (err) {
                    console.error('Quagga init error:', err);
                    alert('خطأ في تشغيل الماسح:\n\n' +
                          'تأكد من:\n' +
                          '1. منح إذن الكاميرا للمتصفح\n' +
                          '2. استخدام HTTPS أو localhost\n' +
                          '3. الكاميرا غير مستخدمة من تطبيق آخر\n\n' +
                          'Error: ' + err.message);
                    stopScanning();
                    return;
                }

                console.log("Quagga initialized successfully");
                scannerStatus.innerHTML = '<i class="fas fa-camera"></i> جاري البحث عن الباركود... قرب الكاميرا من الباركود';
                Quagga.start();
            });

            // Handle detected barcodes
            Quagga.onDetected(function(result) {
                if (result && result.codeResult && result.codeResult.code) {
                    const code = result.codeResult.code;

                    console.log("Barcode detected:", code);

                    scannerStatus.innerHTML = '<i class="fas fa-check-circle"></i> تم العثور على الباركود: ' + code;
                    scannerStatus.style.background = 'rgba(0, 255, 136, 0.2)';
                    scannerStatus.style.color = 'var(--success-green)';

                    // Fill input with detected code
                    couponInput.value = code.toUpperCase();

                    // Stop scanning first
                    Quagga.stop();
                    isScanning = false;

                    // Wait a moment then submit the form
                    setTimeout(() => {
                        // Create hidden input for redeem button
                        const redeemInput = document.createElement('input');
                        redeemInput.type = 'hidden';
                        redeemInput.name = 'redeem';
                        redeemInput.value = '1';
                        document.getElementById('redeemForm').appendChild(redeemInput);

                        // Submit the form
                        document.getElementById('redeemForm').submit();
                    }, 800);
                }
            });
        }

        function stopScanning() {
            if (isScanning) {
                Quagga.stop();
            }

            scannerContainer.style.display = 'none';
            cameraBtn.innerHTML = '<i class="fas fa-camera"></i> فتح الكاميرا';
            cameraBtn.classList.remove('stop');
            isScanning = false;

            // Reset status
            scannerStatus.innerHTML = '<i class="fas fa-info-circle"></i> قم بتوجيه الكاميرا نحو الباركود بثبات...';
            scannerStatus.style.background = 'rgba(0, 255, 255, 0.1)';
            scannerStatus.style.color = 'var(--text-secondary)';

            couponInput.focus();
        }

        // Auto uppercase input
        couponInput.addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });
    </script>
</body>
</html>
