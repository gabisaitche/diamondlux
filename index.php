<?php
// Стартираме сесия за потребителя (за количка, логин и т.н.)
session_start();

// Ако няма количка в сесията, създаваме празна
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

// Брой артикули в количката
$cart_count = count($_SESSION['cart']);
?>
<!DOCTYPE html>
<html lang="bg">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DiamondLux - Луксозни Диамантени Бижута</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- HEADER С НАВИГАЦИЯ -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <!-- Лого -->
                <div class="logo">
                    <a href="index.php">
                        <i class="fas fa-gem"></i>
                        <span>DiamondLux</span>
                    </a>
                </div>
                
                <!-- Навигационно меню -->
                <nav class="nav">
                    <ul>
                        <li><a href="index.php" class="active">Начало</a></li>
                        <li><a href="collections.php">Колекции</a></li>
                        <li><a href="products.php">Продукти</a></li>
                        <li><a href="about.php">За Нас</a></li>
                        <li><a href="contact.php">Контакти</a></li>
                    </ul>
                </nav>
                
                <!-- Икони за потребител и количка -->
                <div class="header-icons">
                    <a href="profile.php" class="icon-link">
                        <i class="fas fa-user"></i>
                    </a>
                    <a href="cart.php" class="icon-link cart-icon">
                        <i class="fas fa-shopping-bag"></i>
                        <?php if($cart_count > 0): ?>
                            <span class="cart-badge"><?php echo $cart_count; ?></span>
                        <?php endif; ?>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- HERO СЕКЦИЯ (Главна банер секция) -->
    <section class="hero">
        <div class="hero-content">
            <h1>Открийте Вечния Блясък</h1>
            <p>Ексклузивни диамантени бижута, създадени за незабравими моменти</p>
            <a href="collections.php" class="btn btn-primary">Разгледайте Колекциите</a>
        </div>
    </section>

    <!-- СПЕЦИАЛНА ОФЕРТА (Икономически елемент) -->
    <section class="promo-banner">
        <div class="container">
            <div class="promo-content">
                <i class="fas fa-tags"></i>
                <div class="promo-text">
                    <h3>Специална Оферта</h3>
                    <p>Безлихвено изплащане до 12 месеца | Отстъпка 15% при покупка над 2000 лв</p>
                </div>
                <a href="products.php" class="btn btn-outline">Пазарувайте Сега</a>
            </div>
        </div>
    </section>

    <!-- КОЛЕКЦИИ -->
    <section class="collections">
        <div class="container">
            <h2 class="section-title">Нашите Колекции</h2>
            <p class="section-subtitle">Всяка колекция разказва своя уникална история</p>
            
            <div class="collections-grid">
                <!-- Годежни пръстени -->
                <div class="collection-card">
                    <div class="collection-image">
                        <img src="https://images.unsplash.com/photo-1605100804763-247f67b3557e?w=500" alt="Годежни пръстени">
                        <div class="collection-overlay">
                            <a href="collections.php?type=engagement" class="btn btn-light">Разгледай</a>
                        </div>
                    </div>
                    <h3>Engagement</h3>
                    <p>Годежни пръстени</p>
                    <span class="collection-count">от 1200 лв</span>
                </div>

                <!-- Огърлици -->
                <div class="collection-card">
                    <div class="collection-image">
                        <img src="https://images.unsplash.com/photo-1506630448388-4e683c67ddb0?w=500" alt="Огърлици">
                        <div class="collection-overlay">
                            <a href="collections.php?type=necklaces" class="btn btn-light">Разгледай</a>
                        </div>
                    </div>
                    <h3>Necklaces</h3>
                    <p>Диамантени огърлици</p>
                    <span class="collection-count">от 890 лв</span>
                </div>

                <!-- Обеци -->
                <div class="collection-card">
                    <div class="collection-image">
                        <img src="https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?w=500" alt="Обеци">
                        <div class="collection-overlay">
                            <a href="collections.php?type=earrings" class="btn btn-light">Разгледай</a>
                        </div>
                    </div>
                    <h3>Earrings</h3>
                    <p>Елегантни обеци</p>
                    <span class="collection-count">от 650 лв</span>
                </div>

                <!-- Гривни -->
                <div class="collection-card">
                    <div class="collection-image">
                        <img src="https://images.unsplash.com/photo-1611591437281-460bfbe1220a?w=500" alt="Гривни">
                        <div class="collection-overlay">
                            <a href="collections.php?type=bracelets" class="btn btn-light">Разгледай</a>
                        </div>
                    </div>
                    <h3>Bracelets</h3>
                    <p>Луксозни гривни</p>
                    <span class="collection-count">от 780 лв</span>
                </div>

                <!-- Пръстени -->
                <div class="collection-card">
                    <div class="collection-image">
                        <img src="https://images.unsplash.com/photo-1603561591411-07134e71a2a9?w=500" alt="Пръстени">
                        <div class="collection-overlay">
                            <a href="collections.php?type=rings" class="btn btn-light">Разгледай</a>
                        </div>
                    </div>
                    <h3>Rings</h3>
                    <p>Изящни пръстени</p>
                    <span class="collection-count">от 560 лв</span>
                </div>

                <!-- Комплекти -->
                <div class="collection-card">
                    <div class="collection-image">
                        <img src="https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=500" alt="Комплекти">
                        <div class="collection-overlay">
                            <a href="collections.php?type=sets" class="btn btn-light">Разгледай</a>
                        </div>
                    </div>
                    <h3>Sets</h3>
                    <p>Диамантени комплекти</p>
                    <span class="collection-count">от 1850 лв</span>
                </div>
            </div>
        </div>
    </section>

    <!-- ЗАЩО ДА ИЗБЕРЕТЕ НАС -->
    <section class="features">
        <div class="container">
            <div class="features-grid">
                <div class="feature-item">
                    <i class="fas fa-gem"></i>
                    <h3>Автентични Диаманти</h3>
                    <p>Всички бижута са с сертификат за качество</p>
                </div>
                <div class="feature-item">
                    <i class="fas fa-truck"></i>
                    <h3>Безплатна Доставка</h3>
                    <p>При поръчки над 500 лв</p>
                </div>
                <div class="feature-item">
                    <i class="fas fa-shield-alt"></i>
                    <h3>Гаранция 2 Години</h3>
                    <p>Пълна гаранция на всички продукти</p>
                </div>
                <div class="feature-item">
                    <i class="fas fa-credit-card"></i>
                    <h3>Изплащане на Вноски</h3>
                    <p>До 12 месеца без лихва</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4>DiamondLux</h4>
                    <p>Луксозни диамантени бижута за всеки специален момент</p>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-pinterest"></i></a>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h4>Навигация</h4>
                    <ul>
                        <li><a href="index.php">Начало</a></li>
                        <li><a href="collections.php">Колекции</a></li>
                        <li><a href="products.php">Продукти</a></li>
                        <li><a href="about.php">За Нас</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Помощ</h4>
                    <ul>
                        <li><a href="contact.php">Контакти</a></li>
                        <li><a href="#">Доставка</a></li>
                        <li><a href="#">Връщане</a></li>
                        <li><a href="#">Често задавани въпроси</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Контакти</h4>
                    <ul>
                        <li><i class="fas fa-phone"></i> +359 888 123 456</li>
                        <li><i class="fas fa-envelope"></i> info@diamondlux.bg</li>
                        <li><i class="fas fa-map-marker-alt"></i> София, бул. Витоша 100</li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2024 DiamondLux. Всички права запазени.</p>
            </div>
        </div>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>