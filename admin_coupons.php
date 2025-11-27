<?php
session_start();

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

// Check if user is admin
if ($_SESSION["role"] != "admin") {
    header("location: dashboard.php");
    exit;
}

require_once "config.php";

$message = "";
$error = "";
$edit_coupon = null;

// Handle coupon update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update_coupon"])) {
    $old_code = trim($_POST["old_coupon_code"]);
    $new_code = strtoupper(trim($_POST["new_coupon_code"]));
    $source_location = trim($_POST["edit_source_location"]);

    // If Custom is selected, use custom source input
    if ($source_location === 'Custom' && !empty($_POST["edit_custom_source"])) {
        $source_location = trim($_POST["edit_custom_source"]);
    }

    $notes = trim($_POST["edit_notes"]);

    $sql = "UPDATE platform_coupons SET
            coupon_code = ?,
            source_location = ?,
            notes = ?
            WHERE coupon_code = ? AND is_used = 0";

    if ($stmt = $link->prepare($sql)) {
        $stmt->bind_param("ssss", $new_code, $source_location, $notes, $old_code);
        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                $message = "تم تحديث الكوبون بنجاح!";

                // Log update
                $log_sql = "INSERT INTO coupon_redemption_log (coupon_code, action, staff_id, notes)
                            VALUES (?, 'updated', ?, ?)";
                $log_stmt = $link->prepare($log_sql);
                $log_notes = "Updated from {$old_code} to {$new_code}";
                $log_stmt->bind_param("sis", $new_code, $_SESSION["id"], $log_notes);
                $log_stmt->execute();
                $log_stmt->close();
            } else {
                $error = "لا يمكن تحديث كوبون مستخدم أو غير موجود";
            }
        } else {
            $error = "الكوبون الجديد موجود مسبقاً";
        }
        $stmt->close();
    }
}

// Handle edit request
if (isset($_GET['edit'])) {
    $edit_code = trim($_GET['edit']);
    $sql = "SELECT * FROM platform_coupons WHERE coupon_code = ? AND is_used = 0";
    if ($stmt = $link->prepare($sql)) {
        $stmt->bind_param("s", $edit_code);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $edit_coupon = $result->fetch_assoc();
        }
        $stmt->close();
    }
}

// Handle single coupon creation
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add_coupon"])) {
    $coupon_code = strtoupper(trim($_POST["coupon_code"]));
    $source_location = trim($_POST["source_location"]);

    // If Custom is selected, use custom source input
    if ($source_location === 'Custom' && !empty($_POST["custom_source"])) {
        $source_location = trim($_POST["custom_source"]);
    }

    $notes = trim($_POST["notes"]);

    $sql = "INSERT INTO platform_coupons (coupon_code, source_location, notes, created_by)
            VALUES (?, ?, ?, ?)";

    if ($stmt = $link->prepare($sql)) {
        $stmt->bind_param("sssi", $coupon_code, $source_location, $notes, $_SESSION["id"]);
        if ($stmt->execute()) {
            $message = "تم إضافة الكوبون بنجاح!";

            // Log creation
            $log_sql = "INSERT INTO coupon_redemption_log (coupon_code, action, staff_id, notes)
                        VALUES (?, 'created', ?, ?)";
            $log_stmt = $link->prepare($log_sql);
            $log_notes = "Created by " . $_SESSION["username"];
            $log_stmt->bind_param("sis", $coupon_code, $_SESSION["id"], $log_notes);
            $log_stmt->execute();
            $log_stmt->close();
        } else {
            $error = "الكوبون موجود مسبقاً أو حدث خطأ";
        }
        $stmt->close();
    }
}

// Handle batch coupon creation
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["batch_add"])) {
    $batch_codes = trim($_POST["batch_codes"]);
    $source_location = trim($_POST["batch_source"]);

    // If Custom is selected, use custom source input
    if ($source_location === 'Custom' && !empty($_POST["custom_batch_source"])) {
        $source_location = trim($_POST["custom_batch_source"]);
    }

    $batch_notes = trim($_POST["batch_notes"]);

    $codes_array = array_filter(array_map('trim', explode("\n", $batch_codes)));
    $success_count = 0;
    $fail_count = 0;

    foreach ($codes_array as $code) {
        $code = strtoupper($code);
        if (!empty($code)) {
            $sql = "INSERT INTO platform_coupons (coupon_code, source_location, notes, created_by)
                    VALUES (?, ?, ?, ?)";

            if ($stmt = $link->prepare($sql)) {
                $stmt->bind_param("sssi", $code, $source_location, $batch_notes, $_SESSION["id"]);
                if ($stmt->execute()) {
                    $success_count++;

                    // Log creation
                    $log_sql = "INSERT INTO coupon_redemption_log (coupon_code, action, staff_id, notes)
                                VALUES (?, 'created', ?, 'Batch import')";
                    $log_stmt = $link->prepare($log_sql);
                    $log_stmt->bind_param("si", $code, $_SESSION["id"]);
                    $log_stmt->execute();
                    $log_stmt->close();
                } else {
                    $fail_count++;
                }
                $stmt->close();
            }
        }
    }

    $message = "تم إضافة {$success_count} كوبون بنجاح!";
    if ($fail_count > 0) {
        $message .= " ({$fail_count} كوبون فشل - ربما مكرر)";
    }
}

// Handle coupon deletion
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete_coupon"])) {
    $coupon_code = $_POST["coupon_code"];

    // Log deletion
    $log_sql = "INSERT INTO coupon_redemption_log (coupon_code, action, staff_id, notes)
                VALUES (?, 'deleted', ?, 'Deleted by admin')";
    $log_stmt = $link->prepare($log_sql);
    $log_stmt->bind_param("si", $coupon_code, $_SESSION["id"]);
    $log_stmt->execute();
    $log_stmt->close();

    $sql = "DELETE FROM platform_coupons WHERE coupon_code = ?";
    if ($stmt = $link->prepare($sql)) {
        $stmt->bind_param("s", $coupon_code);
        if ($stmt->execute()) {
            $message = "تم حذف الكوبون بنجاح!";
        }
        $stmt->close();
    }
}

// Get statistics
$stats = [
    'total' => 0,
    'used' => 0,
    'available' => 0,
    'sources' => []
];

$sql = "SELECT COUNT(*) as total, SUM(is_used) as used FROM platform_coupons";
$result = $link->query($sql);
if ($result) {
    $row = $result->fetch_assoc();
    $stats['total'] = $row['total'];
    $stats['used'] = $row['used'];
    $stats['available'] = $row['total'] - $row['used'];
}

// Get source breakdown
$sql = "SELECT source_location, COUNT(*) as count, SUM(is_used) as used_count
        FROM platform_coupons
        GROUP BY source_location
        ORDER BY count DESC";
$result = $link->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $stats['sources'][] = $row;
    }
}

// Get marketing sources
$marketing_sources = [];
$sql = "SELECT * FROM marketing_sources WHERE is_active = 1 ORDER BY source_name";
$result = $link->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $marketing_sources[] = $row;
    }
}

// Get recent coupons
$search_filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$search_source = isset($_GET['source']) ? $_GET['source'] : '';
$search_code = isset($_GET['code']) ? trim($_GET['code']) : '';

$sql = "SELECT c.*, u.username as created_by_name, u2.username as used_by_name
        FROM platform_coupons c
        LEFT JOIN users u ON c.created_by = u.id
        LEFT JOIN users u2 ON c.staff_id_used = u2.id
        WHERE 1=1";

if ($search_filter == 'used') {
    $sql .= " AND c.is_used = 1";
} elseif ($search_filter == 'available') {
    $sql .= " AND c.is_used = 0";
}

if (!empty($search_source)) {
    $sql .= " AND c.source_location LIKE '%" . $link->real_escape_string($search_source) . "%'";
}

if (!empty($search_code)) {
    $sql .= " AND c.coupon_code LIKE '%" . $link->real_escape_string($search_code) . "%'";
}

$sql .= " ORDER BY c.date_issued DESC LIMIT 100";

$coupons = [];
$result = $link->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $coupons[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة الكوبونات - Astro Loyalty</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .tab-btn {
            padding: 12px 25px;
            background: var(--card-bg);
            border: 2px solid var(--primary-cyan);
            border-radius: 10px;
            color: var(--text-primary);
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1.1em;
            font-weight: 600;
        }

        .tab-btn:hover {
            background: rgba(0, 255, 255, 0.1);
        }

        .tab-btn.active {
            background: var(--primary-cyan);
            color: var(--dark-bg);
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--card-bg);
            border: 3px solid var(--primary-cyan);
            border-radius: 15px;
            padding: 25px;
            text-align: center;
        }

        .stat-card.used {
            border-color: var(--error-red);
        }

        .stat-card.available {
            border-color: var(--success-green);
        }

        .stat-number {
            font-family: 'Orbitron', sans-serif;
            font-size: 3em;
            color: var(--primary-cyan);
            font-weight: 900;
        }

        .stat-card.used .stat-number {
            color: var(--error-red);
        }

        .stat-card.available .stat-number {
            color: var(--success-green);
        }

        .coupon-table {
            width: 100%;
            background: var(--card-bg);
            border-radius: 15px;
            overflow: hidden;
            border: 2px solid var(--primary-cyan);
        }

        .coupon-table table {
            width: 100%;
            border-collapse: collapse;
        }

        .coupon-table th {
            background: linear-gradient(135deg, rgba(0, 255, 255, 0.2), rgba(0, 128, 255, 0.2));
            padding: 15px;
            text-align: center;
            color: var(--primary-cyan);
            font-weight: 700;
            border-bottom: 2px solid var(--primary-cyan);
        }

        .coupon-table td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid rgba(0, 255, 255, 0.1);
        }

        .coupon-table tr:hover {
            background: rgba(0, 255, 255, 0.05);
        }

        .coupon-code {
            font-family: 'Orbitron', sans-serif;
            font-weight: 700;
            color: var(--primary-cyan);
            font-size: 1.1em;
            letter-spacing: 1px;
        }

        .status-badge {
            padding: 6px 15px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 0.9em;
        }

        .status-badge.used {
            background: var(--error-red);
            color: white;
        }

        .status-badge.available {
            background: var(--success-green);
            color: var(--dark-bg);
        }

        .source-badge {
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 0.85em;
            font-weight: 600;
            display: inline-block;
        }

        .filter-section {
            background: var(--card-bg);
            border: 2px solid var(--primary-cyan);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .filter-row {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: end;
        }

        .filter-group {
            flex: 1;
            min-width: 200px;
        }

        textarea.batch-input {
            width: 100%;
            min-height: 200px;
            padding: 15px;
            background: rgba(0, 0, 0, 0.5);
            border: 2px solid var(--primary-cyan);
            border-radius: 10px;
            color: white;
            font-family: 'Courier New', monospace;
            font-size: 1em;
        }
    </style>
</head>
<body>
    <nav class="top-nav">
        <div class="nav-content">
            <img src="astro_logo.png" alt="Astro Logo" class="nav-logo">
            <h1>Astro Loyalty Card</h1>
            <div class="nav-links">
                <a href="dashboard.php">لوحة التحكم</a>
                <a href="admin.php">إدارة النظام</a>
                <a href="admin_landing.php">صفحة الهبوط</a>
                <a href="admin_coupons.php" class="active">إدارة الكوبونات</a>
                <a href="redeem_coupon.php">صفحة الاستخدام</a>
                <a href="logout.php" class="logout-link">تسجيل الخروج</a>
            </div>
        </div>
    </nav>

    <div class="main-container">
        <h2 style="text-align: center; color: var(--primary-cyan); margin-bottom: 30px;">
            🎟️ إدارة الكوبونات
        </h2>

        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <!-- Statistics -->
        <div class="stats-row">
            <div class="stat-card">
                <span class="stat-number"><?php echo $stats['total']; ?></span>
                <p style="color: var(--text-secondary); margin-top: 10px;">إجمالي الكوبونات</p>
            </div>
            <div class="stat-card available">
                <span class="stat-number"><?php echo $stats['available']; ?></span>
                <p style="color: var(--text-secondary); margin-top: 10px;">متاح للاستخدام</p>
            </div>
            <div class="stat-card used">
                <span class="stat-number"><?php echo $stats['used']; ?></span>
                <p style="color: var(--text-secondary); margin-top: 10px;">تم استخدامه</p>
            </div>
        </div>

        <!-- Tabs -->
        <div class="tabs">
            <button class="tab-btn <?php echo !$edit_coupon ? 'active' : ''; ?>" onclick="showTab('list')">📋 قائمة الكوبونات</button>
            <button class="tab-btn" onclick="showTab('add')">➕ إضافة كوبون</button>
            <button class="tab-btn" onclick="showTab('batch')">📦 إضافة دفعة</button>
            <button class="tab-btn" onclick="showTab('analytics')">📊 التحليلات</button>
            <?php if ($edit_coupon): ?>
            <button class="tab-btn active" onclick="showTab('edit')">✏️ تعديل كوبون</button>
            <?php endif; ?>
        </div>

        <!-- Tab: Edit -->
        <?php if ($edit_coupon): ?>
        <div id="tab-edit" class="tab-content active">
            <div class="form-section" style="max-width: 700px;">
                <h3 style="color: var(--accent-gold); margin-bottom: 25px;">✏️ تعديل الكوبون</h3>
                <form method="POST" class="modern-form">
                    <input type="hidden" name="old_coupon_code" value="<?php echo htmlspecialchars($edit_coupon['coupon_code']); ?>">

                    <div class="form-group">
                        <label>رمز الكوبون</label>
                        <input type="text" name="new_coupon_code" required
                               value="<?php echo htmlspecialchars($edit_coupon['coupon_code']); ?>"
                               style="text-transform: uppercase;">
                    </div>

                    <div class="form-group">
                        <label>مصدر الكوبون</label>
                        <select name="edit_source_location" id="editSource" required onchange="toggleCustomSource('edit')">
                            <option value="">اختر المصدر...</option>
                            <?php foreach ($marketing_sources as $source): ?>
                                <option value="<?php echo htmlspecialchars($source['source_name']); ?>"
                                        <?php echo $edit_coupon['source_location'] == $source['source_name'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($source['source_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group" id="editCustomSource" style="display: none;">
                        <label>مصدر مخصص</label>
                        <input type="text" name="edit_custom_source" id="editCustomSourceInput" placeholder="أدخل المصدر المخصص...">
                    </div>

                    <div class="form-group">
                        <label>ملاحظات</label>
                        <textarea name="edit_notes" rows="3" style="width: 100%; padding: 15px; background: rgba(0, 0, 0, 0.5); border: 2px solid var(--primary-cyan); border-radius: 10px; color: white;"><?php echo htmlspecialchars($edit_coupon['notes']); ?></textarea>
                    </div>

                    <div style="display: flex; gap: 15px;">
                        <button type="submit" name="update_coupon" class="btn-primary">💾 حفظ التغييرات</button>
                        <a href="admin_coupons.php" class="btn-primary" style="background: #666; text-decoration: none; padding: 15px 30px; display: inline-block;">إلغاء</a>
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?>

        <!-- Tab: List -->
        <div id="tab-list" class="tab-content <?php echo !$edit_coupon ? 'active' : ''; ?>">
            <div class="filter-section">
                <h3 style="color: var(--primary-cyan); margin-bottom: 15px;">تصفية النتائج</h3>
                <form method="GET" class="filter-row">
                    <div class="filter-group">
                        <label style="color: var(--text-secondary); margin-bottom: 5px; display: block;">الحالة</label>
                        <select name="filter" style="width: 100%; padding: 10px; background: rgba(0,0,0,0.5); border: 2px solid var(--primary-cyan); border-radius: 8px; color: white;">
                            <option value="all" <?php echo $search_filter == 'all' ? 'selected' : ''; ?>>الكل</option>
                            <option value="available" <?php echo $search_filter == 'available' ? 'selected' : ''; ?>>متاح</option>
                            <option value="used" <?php echo $search_filter == 'used' ? 'selected' : ''; ?>>مستخدم</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label style="color: var(--text-secondary); margin-bottom: 5px; display: block;">المصدر</label>
                        <input type="text" name="source" value="<?php echo htmlspecialchars($search_source); ?>"
                               placeholder="ابحث بالمصدر..."
                               style="width: 100%; padding: 10px; background: rgba(0,0,0,0.5); border: 2px solid var(--primary-cyan); border-radius: 8px; color: white;">
                    </div>
                    <div class="filter-group">
                        <label style="color: var(--text-secondary); margin-bottom: 5px; display: block;">رمز الكوبون</label>
                        <input type="text" name="code" value="<?php echo htmlspecialchars($search_code); ?>"
                               placeholder="ابحث بالكود..."
                               style="width: 100%; padding: 10px; background: rgba(0,0,0,0.5); border: 2px solid var(--primary-cyan); border-radius: 8px; color: white;">
                    </div>
                    <div class="filter-group">
                        <button type="submit" class="btn-primary" style="width: 100%;">🔍 بحث</button>
                    </div>
                    <?php if (!empty($search_filter) || !empty($search_source) || !empty($search_code)): ?>
                    <div class="filter-group">
                        <a href="admin_coupons.php" class="btn-primary" style="width: 100%; background: #666; text-decoration: none; display: block; text-align: center;">مسح الفلاتر</a>
                    </div>
                    <?php endif; ?>
                </form>
            </div>

            <div class="coupon-table">
                <table>
                    <thead>
                        <tr>
                            <th>رمز الكوبون</th>
                            <th>المصدر</th>
                            <th>الحالة</th>
                            <th>تاريخ الإنشاء</th>
                            <th>تاريخ الاستخدام</th>
                            <th>استخدم بواسطة</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($coupons)): ?>
                            <tr>
                                <td colspan="7" style="padding: 40px; color: var(--text-secondary);">
                                    لا توجد كوبونات
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($coupons as $coupon): ?>
                                <tr>
                                    <td><span class="coupon-code"><?php echo htmlspecialchars($coupon['coupon_code']); ?></span></td>
                                    <td>
                                        <span class="source-badge" style="background: rgba(0, 255, 255, 0.2); color: var(--primary-cyan);">
                                            <?php echo htmlspecialchars($coupon['source_location']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="status-badge <?php echo $coupon['is_used'] ? 'used' : 'available'; ?>">
                                            <?php echo $coupon['is_used'] ? '✓ مستخدم' : '○ متاح'; ?>
                                        </span>
                                    </td>
                                    <td style="color: var(--text-secondary); font-size: 0.9em;">
                                        <?php echo date('Y-m-d H:i', strtotime($coupon['date_issued'])); ?>
                                    </td>
                                    <td style="color: var(--text-secondary); font-size: 0.9em;">
                                        <?php echo $coupon['date_used'] ? date('Y-m-d H:i', strtotime($coupon['date_used'])) : '-'; ?>
                                    </td>
                                    <td style="color: var(--text-secondary);">
                                        <?php echo $coupon['used_by_name'] ?? '-'; ?>
                                    </td>
                                    <td>
                                        <?php if (!$coupon['is_used']): ?>
                                            <div style="display: flex; gap: 8px; justify-content: center;">
                                                <a href="admin_coupons.php?edit=<?php echo urlencode($coupon['coupon_code']); ?>"
                                                   class="btn-primary btn-small"
                                                   style="background: var(--accent-gold); color: var(--dark-bg); text-decoration: none; padding: 8px 15px; border-radius: 8px; font-size: 0.9em;">
                                                    ✏️ تعديل
                                                </a>
                                                <form method="POST" style="display: inline;" onsubmit="return confirm('هل أنت متأكد من حذف هذا الكوبون؟');">
                                                    <input type="hidden" name="coupon_code" value="<?php echo htmlspecialchars($coupon['coupon_code']); ?>">
                                                    <button type="submit" name="delete_coupon" class="btn-danger btn-small" style="padding: 8px 15px; font-size: 0.9em;">🗑️ حذف</button>
                                                </form>
                                            </div>
                                        <?php else: ?>
                                            <span style="color: var(--text-secondary); font-size: 0.9em;">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Tab: Add Single -->
        <div id="tab-add" class="tab-content">
            <div class="form-section" style="max-width: 700px;">
                <h3 style="color: var(--primary-cyan); margin-bottom: 25px;">➕ إضافة كوبون فردي</h3>
                <form method="POST" class="modern-form">
                    <div class="form-group">
                        <label>رمز الكوبون (مثال: A1-873-501)</label>
                        <input type="text" name="coupon_code" required placeholder="A1-873-501" style="text-transform: uppercase;">
                    </div>

                    <div class="form-group">
                        <label>مصدر الكوبون</label>
                        <select name="source_location" id="singleSource" required onchange="toggleCustomSource('single')">
                            <option value="">اختر المصدر...</option>
                            <?php foreach ($marketing_sources as $source): ?>
                                <option value="<?php echo htmlspecialchars($source['source_name']); ?>">
                                    <?php echo htmlspecialchars($source['source_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group" id="singleCustomSource" style="display: none;">
                        <label>مصدر مخصص</label>
                        <input type="text" name="custom_source" id="customSourceInput" placeholder="أدخل المصدر المخصص...">
                    </div>

                    <div class="form-group">
                        <label>ملاحظات (اختياري)</label>
                        <textarea name="notes" rows="3" style="width: 100%; padding: 15px; background: rgba(0, 0, 0, 0.5); border: 2px solid var(--primary-cyan); border-radius: 10px; color: white;"></textarea>
                    </div>

                    <button type="submit" name="add_coupon" class="btn-primary">💾 إضافة الكوبون</button>
                </form>
            </div>
        </div>

        <!-- Tab: Batch Add -->
        <div id="tab-batch" class="tab-content">
            <div class="form-section" style="max-width: 900px;">
                <h3 style="color: var(--primary-cyan); margin-bottom: 25px;">📦 إضافة دفعة كوبونات</h3>
                <form method="POST" class="modern-form">
                    <div class="form-group">
                        <label>أكواد الكوبونات (كود واحد في كل سطر)</label>
                        <textarea name="batch_codes" class="batch-input" required
                                  placeholder="A1-873-501&#10;A1-873-502&#10;A1-873-503"></textarea>
                        <p style="color: var(--text-secondary); margin-top: 10px; font-size: 0.9em;">
                            💡 اكتب كل كود في سطر منفصل. يمكنك لصق قائمة كاملة من الأكواد.
                        </p>
                    </div>

                    <div class="form-group">
                        <label>مصدر الدفعة</label>
                        <select name="batch_source" id="batchSource" required onchange="toggleCustomSource('batch')">
                            <option value="">اختر المصدر...</option>
                            <?php foreach ($marketing_sources as $source): ?>
                                <option value="<?php echo htmlspecialchars($source['source_name']); ?>">
                                    <?php echo htmlspecialchars($source['source_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group" id="batchCustomSource" style="display: none;">
                        <label>مصدر مخصص</label>
                        <input type="text" name="custom_batch_source" id="customBatchSourceInput" placeholder="أدخل المصدر المخصص...">
                    </div>

                    <div class="form-group">
                        <label>ملاحظات الدفعة (اختياري)</label>
                        <textarea name="batch_notes" rows="2" style="width: 100%; padding: 15px; background: rgba(0, 0, 0, 0.5); border: 2px solid var(--primary-cyan); border-radius: 10px; color: white;"></textarea>
                    </div>

                    <button type="submit" name="batch_add" class="btn-primary">📦 إضافة الدفعة</button>
                </form>
            </div>
        </div>

        <!-- Tab: Analytics -->
        <div id="tab-analytics" class="tab-content">
            <div class="dashboard-section">
                <h3 style="color: var(--primary-cyan); margin-bottom: 25px;">📊 تحليلات المصادر التسويقية</h3>
                <div class="coupon-table">
                    <table>
                        <thead>
                            <tr>
                                <th>المصدر</th>
                                <th>إجمالي الكوبونات</th>
                                <th>تم استخدامه</th>
                                <th>متبقي</th>
                                <th>نسبة الاستخدام</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($stats['sources'] as $source): ?>
                                <?php
                                $remaining = $source['count'] - $source['used_count'];
                                $usage_rate = $source['count'] > 0 ? round(($source['used_count'] / $source['count']) * 100, 1) : 0;
                                ?>
                                <tr>
                                    <td>
                                        <strong style="color: var(--primary-cyan);">
                                            <?php echo htmlspecialchars($source['source_location']); ?>
                                        </strong>
                                    </td>
                                    <td><?php echo $source['count']; ?></td>
                                    <td style="color: var(--error-red);"><?php echo $source['used_count']; ?></td>
                                    <td style="color: var(--success-green);"><?php echo $remaining; ?></td>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 10px; justify-content: center;">
                                            <div style="flex: 1; max-width: 200px; height: 20px; background: rgba(0,0,0,0.5); border-radius: 10px; overflow: hidden; border: 1px solid var(--primary-cyan);">
                                                <div style="height: 100%; background: linear-gradient(90deg, var(--primary-cyan), var(--primary-blue)); width: <?php echo $usage_rate; ?>%;"></div>
                                            </div>
                                            <span style="color: var(--primary-cyan); font-weight: 700;"><?php echo $usage_rate; ?>%</span>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showTab(tabName) {
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });

            // Show selected tab
            document.getElementById('tab-' + tabName).classList.add('active');
            event.target.classList.add('active');
        }

        function toggleCustomSource(type) {
            if (type === 'single') {
                const select = document.getElementById('singleSource');
                const customDiv = document.getElementById('singleCustomSource');
                const customInput = document.getElementById('customSourceInput');

                if (select.value === 'Custom') {
                    customDiv.style.display = 'block';
                    customInput.required = true;
                } else {
                    customDiv.style.display = 'none';
                    customInput.required = false;
                    customInput.value = '';
                }
            } else if (type === 'batch') {
                const select = document.getElementById('batchSource');
                const customDiv = document.getElementById('batchCustomSource');
                const customInput = document.getElementById('customBatchSourceInput');

                if (select.value === 'Custom') {
                    customDiv.style.display = 'block';
                    customInput.required = true;
                } else {
                    customDiv.style.display = 'none';
                    customInput.required = false;
                    customInput.value = '';
                }
            } else if (type === 'edit') {
                const select = document.getElementById('editSource');
                const customDiv = document.getElementById('editCustomSource');
                const customInput = document.getElementById('editCustomSourceInput');

                if (select.value === 'Custom') {
                    customDiv.style.display = 'block';
                    customInput.required = true;
                } else {
                    customDiv.style.display = 'none';
                    customInput.required = false;
                    customInput.value = '';
                }
            }
        }

        // Check if editing and source is custom on page load
        <?php if ($edit_coupon): ?>
        window.addEventListener('DOMContentLoaded', function() {
            const editSelect = document.getElementById('editSource');
            const isCustomSource = <?php
                $is_custom = true;
                foreach ($marketing_sources as $ms) {
                    if ($ms['source_name'] == $edit_coupon['source_location']) {
                        $is_custom = false;
                        break;
                    }
                }
                echo $is_custom ? 'true' : 'false';
            ?>;

            if (isCustomSource) {
                editSelect.value = 'Custom';
                document.getElementById('editCustomSource').style.display = 'block';
                document.getElementById('editCustomSourceInput').value = '<?php echo htmlspecialchars($edit_coupon['source_location']); ?>';
                document.getElementById('editCustomSourceInput').required = true;
            }
        });
        <?php endif; ?>
    </script>
</body>
</html>
