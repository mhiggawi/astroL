<?php
require_once "config.php";

// Fetch landing page content
$content = null;
$sql = "SELECT * FROM landing_page_content WHERE is_active = 1 ORDER BY last_updated DESC LIMIT 1";
$result = $link->query($sql);
if ($result && $result->num_rows > 0) {
    $content = $result->fetch_assoc();
} else {
    // Default content if database is not set up yet
    $content = [
        'main_title' => 'Welcome to Astro Playroom',
        'body_text' => 'Join our exclusive loyalty program and earn amazing rewards! Every visit brings you closer to fantastic prizes. Sign up today and start your journey to the stars!',
        'cta_button_text' => 'Get Started',
        'cta_button_link' => 'customer_register.php',
        'hero_image_1' => 'astro_bg.jpg',
        'hero_image_2' => null,
        'hero_image_3' => null,
        'theme_color' => '#00FFFF'
    ];
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($content['main_title']); ?> - Astro Loyalty</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --landing-theme: <?php echo htmlspecialchars($content['theme_color']); ?>;
        }

        body {
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        .landing-hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            background: linear-gradient(135deg, var(--dark-bg) 0%, #1a1a3f 100%);
        }

        .hero-background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
        }

        .hero-background img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.3;
            animation: slowZoom 20s infinite alternate;
        }

        @keyframes slowZoom {
            0% { transform: scale(1); }
            100% { transform: scale(1.1); }
        }

        .hero-slides {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .hero-slide {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 1.5s ease-in-out;
        }

        .hero-slide.active {
            opacity: 0.3;
        }

        .hero-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .landing-content {
            position: relative;
            z-index: 1;
            text-align: center;
            max-width: 900px;
            padding: 40px 20px;
            animation: fadeInUp 1s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .landing-logo {
            width: 150px;
            height: 150px;
            margin-bottom: 30px;
            filter: drop-shadow(0 0 30px var(--landing-theme));
            animation: float 3s ease-in-out infinite;
        }

        .landing-title {
            font-family: 'Orbitron', sans-serif;
            font-size: 3.5em;
            font-weight: 900;
            color: white;
            margin-bottom: 30px;
            text-shadow: 0 0 40px var(--landing-theme),
                         0 0 80px var(--landing-theme);
            line-height: 1.2;
        }

        .landing-subtitle {
            font-size: 1.5em;
            color: var(--text-primary);
            margin-bottom: 50px;
            line-height: 1.8;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }

        .landing-cta {
            display: inline-block;
            padding: 20px 60px;
            background: linear-gradient(135deg, var(--landing-theme), var(--primary-blue));
            color: var(--dark-bg);
            font-family: 'Orbitron', sans-serif;
            font-size: 1.5em;
            font-weight: 900;
            text-decoration: none;
            border-radius: 50px;
            box-shadow: 0 0 40px var(--landing-theme);
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .landing-cta:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 10px 60px var(--landing-theme);
        }

        .features-section {
            background: rgba(10, 10, 31, 0.9);
            padding: 80px 20px;
            position: relative;
            z-index: 1;
        }

        .features-grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 40px;
        }

        .feature-card {
            background: var(--card-bg);
            border: 3px solid var(--landing-theme);
            border-radius: 20px;
            padding: 40px 30px;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 0 30px rgba(0, 255, 255, 0.2);
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 50px var(--landing-theme);
        }

        .feature-icon {
            font-size: 4em;
            margin-bottom: 20px;
            display: block;
        }

        .feature-title {
            font-family: 'Orbitron', sans-serif;
            font-size: 1.5em;
            color: var(--landing-theme);
            margin-bottom: 15px;
        }

        .feature-description {
            color: var(--text-secondary);
            line-height: 1.6;
        }

        .landing-footer {
            background: var(--dark-bg);
            padding: 40px 20px;
            text-align: center;
            border-top: 2px solid var(--landing-theme);
        }

        .footer-social {
            display: flex;
            gap: 30px;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        .footer-social a {
            color: var(--landing-theme);
            text-decoration: none;
            font-size: 1.1em;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .footer-social a:hover {
            transform: scale(1.1);
            text-shadow: 0 0 20px var(--landing-theme);
        }

        @media (max-width: 768px) {
            .landing-title {
                font-size: 2.2em;
            }

            .landing-subtitle {
                font-size: 1.2em;
            }

            .landing-cta {
                padding: 15px 40px;
                font-size: 1.2em;
            }

            .landing-logo {
                width: 100px;
                height: 100px;
            }

            .features-section {
                padding: 50px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="landing-hero">
        <div class="hero-background">
            <?php if (!empty($content['hero_image_1']) || !empty($content['hero_image_2']) || !empty($content['hero_image_3'])): ?>
                <div class="hero-slides">
                    <?php if (!empty($content['hero_image_1'])): ?>
                        <div class="hero-slide active">
                            <img src="<?php echo htmlspecialchars($content['hero_image_1']); ?>" alt="Hero 1">
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($content['hero_image_2'])): ?>
                        <div class="hero-slide">
                            <img src="<?php echo htmlspecialchars($content['hero_image_2']); ?>" alt="Hero 2">
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($content['hero_image_3'])): ?>
                        <div class="hero-slide">
                            <img src="<?php echo htmlspecialchars($content['hero_image_3']); ?>" alt="Hero 3">
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="landing-content">
            <img src="astro_logo.png" alt="Astro Logo" class="landing-logo">
            <h1 class="landing-title"><?php echo htmlspecialchars($content['main_title']); ?></h1>
            <p class="landing-subtitle"><?php echo nl2br(htmlspecialchars($content['body_text'])); ?></p>
            <a href="<?php echo htmlspecialchars($content['cta_button_link']); ?>" class="landing-cta">
                <?php echo htmlspecialchars($content['cta_button_text']); ?>
            </a>
        </div>
    </div>

    <div class="features-section">
        <div class="features-grid">
            <div class="feature-card">
                <span class="feature-icon">🎯</span>
                <h3 class="feature-title">Earn Rewards</h3>
                <p class="feature-description">Collect stamps with every visit and unlock amazing prizes!</p>
            </div>
            <div class="feature-card">
                <span class="feature-icon">📱</span>
                <h3 class="feature-title">Digital Card</h3>
                <p class="feature-description">Your loyalty card is always with you on your phone.</p>
            </div>
            <div class="feature-card">
                <span class="feature-icon">🎁</span>
                <h3 class="feature-title">Exclusive Offers</h3>
                <p class="feature-description">Get access to special promotions and member-only deals.</p>
            </div>
        </div>
    </div>

    <footer class="landing-footer">
        <p style="color: var(--text-primary); font-size: 1.2em; margin-bottom: 10px;">تواصل معنا</p>
        <div class="footer-social">
            <a href="tel:0778663394">
                <i class="fas fa-phone-alt"></i> 0778663394
            </a>
            <a href="https://www.facebook.com/astros.playroom" target="_blank">
                <i class="fab fa-facebook"></i> astros.playroom
            </a>
            <a href="https://www.instagram.com/astro.playroom" target="_blank">
                <i class="fab fa-instagram"></i> @astro.playroom
            </a>
        </div>
        <p style="color: var(--text-secondary); margin-top: 30px; font-size: 0.9em;">
            &copy; <?php echo date('Y'); ?> Astro Playroom. All rights reserved.
        </p>
        <p style="margin-top: 10px;">
            <a href="customer_login.php" style="color: var(--landing-theme); text-decoration: none;">Already a member? Login</a>
            <span style="color: var(--text-secondary); margin: 0 10px;">|</span>
            <a href="login.php" style="color: var(--landing-theme); text-decoration: none;">Staff Login</a>
        </p>
    </footer>

    <script>
        // Hero image slider
        <?php if (!empty($content['hero_image_2']) || !empty($content['hero_image_3'])): ?>
        const slides = document.querySelectorAll('.hero-slide');
        let currentSlide = 0;

        function nextSlide() {
            if (slides.length > 1) {
                slides[currentSlide].classList.remove('active');
                currentSlide = (currentSlide + 1) % slides.length;
                slides[currentSlide].classList.add('active');
            }
        }

        // Change slide every 5 seconds
        setInterval(nextSlide, 5000);
        <?php endif; ?>
    </script>
</body>
</html>
