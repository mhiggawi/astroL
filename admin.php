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
$search_query = "";

// Handle Search
if (isset($_POST["search_employee"]) || isset($_POST["search_query"])) {
    $search_query = trim($_POST["search_query"]);
}

// Handle user creation
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["create_user"])) {
    $new_username = trim($_POST["new_username"]);
    $new_password = trim($_POST["new_password"]);
    $new_full_name = trim($_POST["new_full_name"]);
    $new_role = $_POST["new_role"];

    if (!empty($new_username) && !empty($new_password) && !empty($new_full_name)) {
        $password_hash = password_hash($new_password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (username, password_hash, full_name, role) VALUES (?, ?, ?, ?)";
        if ($stmt = $link->prepare($sql)) {
            $stmt->bind_param("ssss", $new_username, $password_hash, $new_full_name, $new_role);
            if ($stmt->execute()) {
                $message = "تم إنشاء المستخدم بنجاح!";
            } else {
                $error = "اسم المستخدم موجود مسبقاً";
            }
            $stmt->close();
        }
    } else {
        $error = "يرجى ملء جميع الحقول";
    }
}

// Handle user deletion
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete_user"])) {
    $user_id = $_POST["user_id"];
    if ($user_id != $_SESSION["id"]) {
        $sql = "DELETE FROM users WHERE id = ?";
        if ($stmt = $link->prepare($sql)) {
            $stmt->bind_param("i", $user_id);
            if ($stmt->execute()) {
                $message = "تم حذف المستخدم بنجاح!";
            }
            $stmt->close();
        }
    } else {
        $error = "لا يمكنك حذف حسابك الخاص";
    }
}

// Get all users with search
$users = [];
if (!empty($search_query)) {
    // Search by username, full_name, or id
    $sql = "SELECT id, username, full_name, role, created_at, last_login FROM users
            WHERE username LIKE ? OR full_name LIKE ? OR id = ?
            ORDER BY created_at DESC";
    if ($stmt = $link->prepare($sql)) {
        $search_param = "%" . $search_query . "%";
        $search_id = is_numeric($search_query) ? (int)$search_query : 0;
        $stmt->bind_param("ssi", $search_param, $search_param, $search_id);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
        $stmt->close();
    }
} else {
    // Get all users
    $sql = "SELECT id, username, full_name, role, created_at, last_login FROM users ORDER BY created_at DESC";
    $result = $link->query($sql);
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
    }
}

// Get all customers for management
$all_customers = [];
$sql = "SELECT * FROM customers ORDER BY created_at DESC LIMIT 50";
$result = $link->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $all_customers[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة النظام - Astro Loyalty</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="top-nav">
        <div class="nav-content">
            <img src="astro_logo.png" alt="Astro Logo" class="nav-logo">
            <h1>Astro Loyalty Card</h1>
            <div class="nav-links">
                <a href="dashboard.php">لوحة التحكم</a>
                <a href="customer_profile.php">البحث عن عميل</a>
                <a href="manage_customers.php">إدارة العملاء</a>
                <a href="register.php">عميل جديد</a>
                <a href="admin.php" class="active">إدارة النظام</a>
                <a href="logout.php" class="logout-link">تسجيل الخروج</a>
            </div>
        </div>
    </nav>

    <div class="main-container">
        <h2>إدارة النظام</h2>

        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="admin-sections">
            <div class="admin-section">
                <h3>إضافة مستخدم جديد</h3>
                <form method="POST" class="admin-form">
                    <div class="form-group">
                        <label>اسم المستخدم</label>
                        <input type="text" name="new_username" required>
                    </div>
                    <div class="form-group">
                        <label>كلمة المرور</label>
                        <input type="password" name="new_password" required>
                    </div>
                    <div class="form-group">
                        <label>الاسم الكامل</label>
                        <input type="text" name="new_full_name" required>
                    </div>
                    <div class="form-group">
                        <label>الدور</label>
                        <select name="new_role" required>
                            <option value="employee">موظف</option>
                            <option value="admin">مدير</option>
                        </select>
                    </div>
                    <button type="submit" name="create_user" class="btn-primary">إضافة مستخدم</button>
                </form>
            </div>

            <div class="admin-section">
                <h3>المستخدمون الحاليون</h3>

                <!-- Search Form -->
                <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" style="margin-bottom: 20px;">
                    <div style="display: flex; gap: 10px; align-items: center;">
                        <input
                            type="text"
                            name="search_query"
                            placeholder="ابحث باسم المستخدم أو الاسم الكامل أو الرقم..."
                            value="<?php echo htmlspecialchars($search_query); ?>"
                            style="flex: 1; padding: 12px; border: 2px solid var(--primary-cyan); border-radius: 8px; background: rgba(255,255,255,0.05); color: white; font-size: 1.05em;"
                        >
                        <button type="submit" name="search_employee" class="btn-primary" style="padding: 12px 30px; white-space: nowrap;">
                            🔍 بحث
                        </button>
                        <?php if (!empty($search_query)): ?>
                            <a href="admin.php" class="btn-secondary" style="padding: 12px 20px; text-decoration: none; display: inline-block;">
                                مسح
                            </a>
                        <?php endif; ?>
                    </div>
                    <p style="color: var(--text-secondary); margin-top: 10px; font-size: 0.9em;">
                        💡 يمكنك البحث باسم المستخدم أو الاسم الكامل أو رقم الموظف
                    </p>
                </form>

                <?php if (!empty($search_query)): ?>
                    <p style="color: var(--primary-cyan); margin-bottom: 15px;">
                        نتائج البحث عن: "<strong><?php echo htmlspecialchars($search_query); ?></strong>" -
                        <?php echo count($users); ?> نتيجة
                    </p>
                <?php endif; ?>

                <div class="users-table">
                    <table>
                        <thead>
                            <tr>
                                <th>اسم المستخدم</th>
                                <th>الاسم الكامل</th>
                                <th>الدور</th>
                                <th>آخر تسجيل دخول</th>
                                <th>إجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                                    <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                                    <td>
                                        <span class="role-badge <?php echo $user['role']; ?>">
                                            <?php echo $user['role'] == 'admin' ? 'مدير' : 'موظف'; ?>
                                        </span>
                                    </td>
                                    <td><?php echo $user['last_login'] ? date('Y-m-d H:i', strtotime($user['last_login'])) : 'لم يسجل دخول'; ?></td>
                                    <td>
                                        <?php if ($user['id'] != $_SESSION["id"]): ?>
                                            <form method="POST" style="display: inline;" onsubmit="return confirm('هل أنت متأكد من حذف هذا المستخدم؟');">
                                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                <button type="submit" name="delete_user" class="btn-danger btn-small">حذف</button>
                                            </form>
                                        <?php else: ?>
                                            <span class="current-user">أنت</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="admin-section">
                <h3>إدارة العملاء</h3>
                <div class="customers-table">
                    <table>
                        <thead>
                            <tr>
                                <th>الاسم</th>
                                <th>رقم الهاتف</th>
                                <th>الزيارات الحالية</th>
                                <th>إجمالي الزيارات</th>
                                <th>الجوائز المستلمة</th>
                                <th>تاريخ التسجيل</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($all_customers as $customer): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($customer['name']); ?></td>
                                    <td><?php echo htmlspecialchars($customer['phone_number']); ?></td>
                                    <td>
                                        <span class="visits-badge <?php echo $customer['current_card_visits'] >= 5 ? 'ready' : ''; ?>">
                                            <?php echo $customer['current_card_visits']; ?>/5
                                        </span>
                                    </td>
                                    <td><?php echo $customer['total_visits']; ?></td>
                                    <td><?php echo $customer['total_rewards_redeemed']; ?></td>
                                    <td><?php echo date('Y-m-d', strtotime($customer['created_at'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
