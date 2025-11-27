<?php
session_start();

// Check if user is logged in and is admin
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

// Only admin can manage customers
if ($_SESSION["role"] !== "admin") {
    header("location: dashboard.php");
    exit;
}

require_once "config.php";

$search_query = "";
$search_results = [];
$success_message = "";
$error_message = "";

// Handle Delete Customer
if (isset($_POST["delete_customer"]) && isset($_POST["customer_id"])) {
    $customer_id = $_POST["customer_id"];

    // Start transaction
    $link->begin_transaction();

    try {
        // Delete related records first (foreign key constraints)
        $delete_visits = "DELETE FROM visits WHERE customer_id = ?";
        $stmt = $link->prepare($delete_visits);
        $stmt->bind_param("i", $customer_id);
        $stmt->execute();
        $stmt->close();

        $delete_rewards = "DELETE FROM rewards WHERE customer_id = ?";
        $stmt = $link->prepare($delete_rewards);
        $stmt->bind_param("i", $customer_id);
        $stmt->execute();
        $stmt->close();

        $delete_otp = "DELETE FROM otp_codes WHERE phone_number = (SELECT phone_number FROM customers WHERE id = ?)";
        $stmt = $link->prepare($delete_otp);
        $stmt->bind_param("i", $customer_id);
        $stmt->execute();
        $stmt->close();

        // Delete customer
        $delete_customer = "DELETE FROM customers WHERE id = ?";
        $stmt = $link->prepare($delete_customer);
        $stmt->bind_param("i", $customer_id);
        $stmt->execute();
        $stmt->close();

        // Commit transaction
        $link->commit();
        $success_message = "تم حذف العميل بنجاح";
    } catch (Exception $e) {
        // Rollback on error
        $link->rollback();
        $error_message = "فشل حذف العميل: " . $e->getMessage();
    }
}

// Handle Search
if (isset($_POST["search"]) || isset($_POST["search_query"])) {
    $search_query = trim($_POST["search_query"]);

    if (!empty($search_query)) {
        // Search by phone number or name
        $sql = "SELECT * FROM customers
                WHERE phone_number LIKE ? OR name LIKE ?
                ORDER BY id DESC";

        if ($stmt = $link->prepare($sql)) {
            $search_param = "%" . $search_query . "%";
            $stmt->bind_param("ss", $search_param, $search_param);
            $stmt->execute();
            $result = $stmt->get_result();

            while ($row = $result->fetch_assoc()) {
                $search_results[] = $row;
            }
            $stmt->close();
        }
    }
}

// Get all customers if no search
if (empty($search_query)) {
    $sql = "SELECT * FROM customers ORDER BY id DESC LIMIT 50";
    $result = $link->query($sql);

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $search_results[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة العملاء - Astro Loyalty</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .manage-customers-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
        }

        .search-section {
            background: var(--card-bg);
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            border: 2px solid var(--primary-cyan);
            box-shadow: 0 0 30px rgba(0, 255, 255, 0.2);
        }

        .search-form {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .search-input {
            flex: 1;
            padding: 15px;
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid var(--primary-cyan);
            border-radius: 10px;
            color: white;
            font-size: 1.1em;
            font-family: 'Rajdhani', sans-serif;
        }

        .search-input::placeholder {
            color: var(--text-secondary);
        }

        .search-btn {
            padding: 15px 40px;
            background: linear-gradient(135deg, var(--primary-cyan), var(--primary-blue));
            border: none;
            border-radius: 10px;
            color: var(--dark-bg);
            font-size: 1.1em;
            font-weight: 700;
            cursor: pointer;
            font-family: 'Orbitron', sans-serif;
            transition: all 0.3s ease;
        }

        .search-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(0, 255, 255, 0.5);
        }

        .customers-table {
            width: 100%;
            background: var(--card-bg);
            border-radius: 15px;
            overflow: hidden;
            border: 2px solid var(--primary-cyan);
            box-shadow: 0 0 30px rgba(0, 255, 255, 0.2);
        }

        .customers-table table {
            width: 100%;
            border-collapse: collapse;
        }

        .customers-table th {
            background: linear-gradient(135deg, rgba(0, 255, 255, 0.2), rgba(0, 128, 255, 0.2));
            padding: 20px;
            text-align: center;
            color: var(--primary-cyan);
            font-family: 'Orbitron', sans-serif;
            font-size: 1.1em;
            border-bottom: 2px solid var(--primary-cyan);
        }

        .customers-table td {
            padding: 20px;
            text-align: center;
            color: var(--text-primary);
            border-bottom: 1px solid rgba(0, 255, 255, 0.1);
            font-family: 'Rajdhani', sans-serif;
            font-size: 1.05em;
        }

        .customers-table tr:hover {
            background: rgba(0, 255, 255, 0.05);
        }

        .customer-code {
            font-family: 'Orbitron', sans-serif;
            font-weight: 700;
            color: var(--primary-cyan);
            font-size: 1.2em;
            letter-spacing: 2px;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .btn-edit {
            padding: 10px 20px;
            background: linear-gradient(135deg, #FFD700, #FFA500);
            border: none;
            border-radius: 8px;
            color: var(--dark-bg);
            font-weight: 700;
            cursor: pointer;
            font-family: 'Rajdhani', sans-serif;
            font-size: 1em;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 215, 0, 0.5);
        }

        .btn-delete {
            padding: 10px 20px;
            background: linear-gradient(135deg, #ff4444, #cc0000);
            border: none;
            border-radius: 8px;
            color: white;
            font-weight: 700;
            cursor: pointer;
            font-family: 'Rajdhani', sans-serif;
            font-size: 1em;
            transition: all 0.3s ease;
        }

        .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 68, 68, 0.5);
        }

        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--card-bg);
            padding: 25px;
            border-radius: 15px;
            border: 2px solid var(--primary-cyan);
            text-align: center;
            box-shadow: 0 0 20px rgba(0, 255, 255, 0.2);
        }

        .stat-card .stat-number {
            font-size: 2.5em;
            font-family: 'Orbitron', sans-serif;
            color: var(--primary-cyan);
            font-weight: 900;
            display: block;
            text-shadow: 0 0 20px rgba(0, 255, 255, 0.6);
        }

        .stat-card .stat-label {
            font-size: 1.1em;
            color: var(--text-secondary);
            margin-top: 10px;
            font-family: 'Rajdhani', sans-serif;
        }

        .no-results {
            text-align: center;
            padding: 50px;
            color: var(--text-secondary);
            font-size: 1.2em;
        }

        .delete-confirm {
            background: rgba(255, 0, 0, 0.1);
            border: 2px solid #ff4444;
            padding: 10px;
            border-radius: 10px;
            margin-top: 5px;
        }

        .delete-confirm p {
            color: #ff4444;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .confirm-buttons {
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .btn-confirm-yes {
            padding: 8px 20px;
            background: #ff4444;
            border: none;
            border-radius: 5px;
            color: white;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-confirm-no {
            padding: 8px 20px;
            background: #666;
            border: none;
            border-radius: 5px;
            color: white;
            font-weight: 700;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <nav class="top-nav">
        <div class="nav-content">
            <img src="astro_logo.png" alt="Astro Logo" class="nav-logo">
            <h1>Astro Loyalty Card - إدارة العملاء</h1>
            <div class="nav-links">
                <a href="dashboard.php">لوحة التحكم</a>
                <a href="admin.php">إدارة الموظفين</a>
                <span style="color: var(--primary-cyan);">مرحباً، <?php echo htmlspecialchars($_SESSION["full_name"]); ?></span>
                <a href="logout.php" class="logout-link">تسجيل الخروج</a>
            </div>
        </div>
    </nav>

    <div class="manage-customers-container">
        <?php if ($success_message): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="alert alert-error"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <div class="stats-row">
            <div class="stat-card">
                <span class="stat-number"><?php echo count($search_results); ?></span>
                <span class="stat-label">
                    <?php echo empty($search_query) ? "إجمالي العملاء (آخر 50)" : "نتائج البحث"; ?>
                </span>
            </div>
        </div>

        <div class="search-section">
            <h2 style="color: var(--primary-cyan); margin-bottom: 20px; font-family: 'Orbitron', sans-serif;">
                🔍 البحث عن عميل
            </h2>
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="search-form">
                <input
                    type="text"
                    name="search_query"
                    class="search-input"
                    placeholder="ابحث برقم الهاتف أو الاسم..."
                    value="<?php echo htmlspecialchars($search_query); ?>"
                >
                <button type="submit" name="search" class="search-btn">بحث</button>
                <?php if (!empty($search_query)): ?>
                    <a href="manage_customers.php" class="search-btn" style="background: #666; text-decoration: none;">مسح</a>
                <?php endif; ?>
            </form>
            <p style="color: var(--text-secondary); margin-top: 15px; font-size: 0.95em;">
                💡 يمكنك البحث برقم الهاتف الكامل أو جزء منه، أو باسم العميل
            </p>
        </div>

        <?php if (!empty($search_results)): ?>
            <div class="customers-table">
                <table>
                    <thead>
                        <tr>
                            <th>الرمز</th>
                            <th>الاسم</th>
                            <th>رقم الهاتف</th>
                            <th>البريد الإلكتروني</th>
                            <th>الزيارات</th>
                            <th>الزيارات الحالية</th>
                            <th>الجوائز</th>
                            <th>تاريخ التسجيل</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($search_results as $customer): ?>
                            <tr>
                                <td>
                                    <span class="customer-code">
                                        <?php echo str_pad($customer['id'], 6, '0', STR_PAD_LEFT); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($customer['name']); ?></td>
                                <td style="direction: ltr;"><?php echo htmlspecialchars($customer['phone_number']); ?></td>
                                <td><?php echo htmlspecialchars($customer['email'] ?: '-'); ?></td>
                                <td><?php echo $customer['total_visits']; ?></td>
                                <td>
                                    <span style="color: <?php echo $customer['current_card_visits'] >= 5 ? 'var(--accent-gold)' : 'white'; ?>;">
                                        <?php echo $customer['current_card_visits']; ?>/5
                                    </span>
                                </td>
                                <td><?php echo $customer['total_rewards_redeemed']; ?></td>
                                <td><?php echo date('Y-m-d', strtotime($customer['registration_date'])); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="edit_customer.php?id=<?php echo $customer['id']; ?>" class="btn-edit">
                                            ✏️ تعديل
                                        </a>
                                        <button
                                            type="button"
                                            class="btn-delete"
                                            onclick="confirmDelete(<?php echo $customer['id']; ?>, '<?php echo htmlspecialchars($customer['name']); ?>')"
                                        >
                                            🗑️ حذف
                                        </button>
                                    </div>
                                    <div id="delete-confirm-<?php echo $customer['id']; ?>" class="delete-confirm" style="display: none;">
                                        <p>⚠️ هل أنت متأكد من حذف هذا العميل؟</p>
                                        <p style="font-size: 0.9em;">سيتم حذف جميع الزيارات والجوائز المرتبطة</p>
                                        <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" style="display: inline;">
                                            <input type="hidden" name="customer_id" value="<?php echo $customer['id']; ?>">
                                            <input type="hidden" name="search_query" value="<?php echo htmlspecialchars($search_query); ?>">
                                            <div class="confirm-buttons">
                                                <button type="submit" name="delete_customer" class="btn-confirm-yes">
                                                    نعم، احذف
                                                </button>
                                                <button type="button" class="btn-confirm-no" onclick="cancelDelete(<?php echo $customer['id']; ?>)">
                                                    إلغاء
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="no-results">
                <div style="font-size: 3em; margin-bottom: 20px;">🔍</div>
                <p>
                    <?php if (empty($search_query)): ?>
                        لا يوجد عملاء في النظام
                    <?php else: ?>
                        لم يتم العثور على نتائج للبحث: "<?php echo htmlspecialchars($search_query); ?>"
                    <?php endif; ?>
                </p>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function confirmDelete(customerId, customerName) {
            document.getElementById('delete-confirm-' + customerId).style.display = 'block';
        }

        function cancelDelete(customerId) {
            document.getElementById('delete-confirm-' + customerId).style.display = 'none';
        }
    </script>
</body>
</html>
