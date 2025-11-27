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

// Fetch current landing page content
$content = null;
$sql = "SELECT * FROM landing_page_content WHERE is_active = 1 ORDER BY last_updated DESC LIMIT 1";
$result = $link->query($sql);
if ($result && $result->num_rows > 0) {
    $content = $result->fetch_assoc();
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update_landing"])) {
    $main_title = trim($_POST["main_title"]);
    $body_text = trim($_POST["body_text"]);
    $cta_button_text = trim($_POST["cta_button_text"]);
    $cta_button_link = trim($_POST["cta_button_link"]);
    $theme_color = trim($_POST["theme_color"]);

    // Handle image uploads
    $hero_image_1 = $content['hero_image_1'] ?? '';
    $hero_image_2 = $content['hero_image_2'] ?? '';
    $hero_image_3 = $content['hero_image_3'] ?? '';

    $upload_dir = "uploads/landing/";
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // Process image 1
    if (isset($_FILES['hero_image_1']) && $_FILES['hero_image_1']['error'] == 0) {
        $file_ext = strtolower(pathinfo($_FILES['hero_image_1']['name'], PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (in_array($file_ext, $allowed_ext)) {
            $new_filename = 'hero1_' . time() . '.' . $file_ext;
            if (move_uploaded_file($_FILES['hero_image_1']['tmp_name'], $upload_dir . $new_filename)) {
                $hero_image_1 = $upload_dir . $new_filename;
            }
        }
    }

    // Process image 2
    if (isset($_FILES['hero_image_2']) && $_FILES['hero_image_2']['error'] == 0) {
        $file_ext = strtolower(pathinfo($_FILES['hero_image_2']['name'], PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (in_array($file_ext, $allowed_ext)) {
            $new_filename = 'hero2_' . time() . '.' . $file_ext;
            if (move_uploaded_file($_FILES['hero_image_2']['tmp_name'], $upload_dir . $new_filename)) {
                $hero_image_2 = $upload_dir . $new_filename;
            }
        }
    }

    // Process image 3
    if (isset($_FILES['hero_image_3']) && $_FILES['hero_image_3']['error'] == 0) {
        $file_ext = strtolower(pathinfo($_FILES['hero_image_3']['name'], PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (in_array($file_ext, $allowed_ext)) {
            $new_filename = 'hero3_' . time() . '.' . $file_ext;
            if (move_uploaded_file($_FILES['hero_image_3']['tmp_name'], $upload_dir . $new_filename)) {
                $hero_image_3 = $upload_dir . $new_filename;
            }
        }
    }

    if ($content) {
        // Update existing content
        $sql = "UPDATE landing_page_content SET
                main_title = ?, body_text = ?, cta_button_text = ?, cta_button_link = ?,
                hero_image_1 = ?, hero_image_2 = ?, hero_image_3 = ?, theme_color = ?, updated_by = ?
                WHERE id = ?";

        if ($stmt = $link->prepare($sql)) {
            $stmt->bind_param("ssssssssii", $main_title, $body_text, $cta_button_text, $cta_button_link,
                            $hero_image_1, $hero_image_2, $hero_image_3, $theme_color, $_SESSION["id"], $content['id']);
            if ($stmt->execute()) {
                $message = "تم تحديث صفحة الهبوط بنجاح!";
                // Refresh content
                header("Location: " . $_SERVER['PHP_SELF']);
                exit;
            } else {
                $error = "حدث خطأ أثناء التحديث";
            }
            $stmt->close();
        }
    } else {
        // Insert new content
        $sql = "INSERT INTO landing_page_content (main_title, body_text, cta_button_text, cta_button_link,
                hero_image_1, hero_image_2, hero_image_3, theme_color, updated_by)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

        if ($stmt = $link->prepare($sql)) {
            $stmt->bind_param("ssssssssi", $main_title, $body_text, $cta_button_text, $cta_button_link,
                            $hero_image_1, $hero_image_2, $hero_image_3, $theme_color, $_SESSION["id"]);
            if ($stmt->execute()) {
                $message = "تم إنشاء صفحة الهبوط بنجاح!";
                header("Location: " . $_SERVER['PHP_SELF']);
                exit;
            } else {
                $error = "حدث خطأ أثناء الإنشاء";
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
    <title>إدارة صفحة الهبوط - Astro Loyalty</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .preview-section {
            background: var(--card-bg);
            border: 3px solid var(--primary-cyan);
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 0 30px rgba(0, 255, 255, 0.3);
        }

        .preview-link {
            display: inline-block;
            padding: 12px 30px;
            background: linear-gradient(135deg, var(--accent-gold), #FFA500);
            color: var(--dark-bg);
            text-decoration: none;
            border-radius: 10px;
            font-weight: 700;
            margin-top: 15px;
            transition: all 0.3s ease;
        }

        .preview-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(255, 215, 0, 0.5);
        }

        .image-preview {
            max-width: 200px;
            max-height: 150px;
            margin-top: 10px;
            border-radius: 10px;
            border: 2px solid var(--primary-cyan);
        }

        .color-picker-wrapper {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .color-preview {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            border: 2px solid var(--primary-cyan);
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
                <a href="admin_landing.php" class="active">صفحة الهبوط</a>
                <a href="admin_coupons.php">إدارة الكوبونات</a>
                <a href="logout.php" class="logout-link">تسجيل الخروج</a>
            </div>
        </div>
    </nav>

    <div class="main-container">
        <h2 style="text-align: center; color: var(--primary-cyan); margin-bottom: 30px;">
            🌐 إدارة صفحة الهبوط (Landing Page)
        </h2>

        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="preview-section">
            <h3 style="color: var(--primary-cyan); margin-bottom: 15px;">معاينة الصفحة</h3>
            <p style="color: var(--text-secondary);">رابط الصفحة العامة: <strong style="color: var(--primary-cyan);"><?php echo htmlspecialchars($_SERVER['HTTP_HOST']); ?>/landing.php</strong></p>
            <a href="landing.php" target="_blank" class="preview-link">
                👁️ معاينة الصفحة
            </a>
        </div>

        <div class="form-section" style="max-width: 1000px;">
            <form method="POST" enctype="multipart/form-data" class="modern-form">
                <div class="form-group">
                    <label>العنوان الرئيسي</label>
                    <input type="text" name="main_title" required
                           value="<?php echo htmlspecialchars($content['main_title'] ?? 'Welcome to Astro Playroom'); ?>">
                </div>

                <div class="form-group">
                    <label>النص التوضيحي</label>
                    <textarea name="body_text" rows="5" required style="width: 100%; padding: 15px; background: rgba(0, 0, 0, 0.5); border: 2px solid var(--primary-cyan); border-radius: 10px; color: white; font-family: 'Rajdhani', sans-serif; font-size: 1.1em;"><?php echo htmlspecialchars($content['body_text'] ?? 'Join our exclusive loyalty program and earn amazing rewards!'); ?></textarea>
                </div>

                <div class="form-group">
                    <label>نص زر الدعوة لاتخاذ إجراء (CTA)</label>
                    <input type="text" name="cta_button_text" required
                           value="<?php echo htmlspecialchars($content['cta_button_text'] ?? 'Get Started'); ?>">
                </div>

                <div class="form-group">
                    <label>رابط زر الدعوة لاتخاذ إجراء</label>
                    <input type="text" name="cta_button_link" required
                           value="<?php echo htmlspecialchars($content['cta_button_link'] ?? 'customer_register.php'); ?>"
                           placeholder="customer_register.php">
                </div>

                <div class="form-group">
                    <label>لون الثيم (Theme Color)</label>
                    <div class="color-picker-wrapper">
                        <input type="color" name="theme_color"
                               value="<?php echo htmlspecialchars($content['theme_color'] ?? '#00FFFF'); ?>"
                               onchange="document.getElementById('colorPreview').style.backgroundColor = this.value">
                        <div id="colorPreview" class="color-preview" style="background-color: <?php echo htmlspecialchars($content['theme_color'] ?? '#00FFFF'); ?>;"></div>
                    </div>
                </div>

                <div class="form-group">
                    <label>صورة البطل 1 (Hero Image 1)</label>
                    <?php if (!empty($content['hero_image_1'])): ?>
                        <img src="<?php echo htmlspecialchars($content['hero_image_1']); ?>" class="image-preview">
                    <?php endif; ?>
                    <input type="file" name="hero_image_1" accept="image/*" style="margin-top: 10px;">
                </div>

                <div class="form-group">
                    <label>صورة البطل 2 (Hero Image 2 - اختياري)</label>
                    <?php if (!empty($content['hero_image_2'])): ?>
                        <img src="<?php echo htmlspecialchars($content['hero_image_2']); ?>" class="image-preview">
                    <?php endif; ?>
                    <input type="file" name="hero_image_2" accept="image/*" style="margin-top: 10px;">
                </div>

                <div class="form-group">
                    <label>صورة البطل 3 (Hero Image 3 - اختياري)</label>
                    <?php if (!empty($content['hero_image_3'])): ?>
                        <img src="<?php echo htmlspecialchars($content['hero_image_3']); ?>" class="image-preview">
                    <?php endif; ?>
                    <input type="file" name="hero_image_3" accept="image/*" style="margin-top: 10px;">
                </div>

                <button type="submit" name="update_landing" class="btn-primary">
                    💾 حفظ التغييرات
                </button>
            </form>

            <a href="admin.php" class="back-link">← العودة إلى لوحة التحكم</a>
        </div>
    </div>
</body>
</html>
