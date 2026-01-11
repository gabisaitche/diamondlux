<?php
session_start();

// Временни продукти (по-късно ще са в база данни)
$products = [
    // ГОДЕЖНИ ПРЪСТЕНИ (Engagement)
    [
        'id' => 1,
        'name' => 'Eternal Love Ring',
        'price' => 1299,
        'category' => 'engagement',
        'image' => 'https://images.unsplash.com/photo-1605100804763-247f67b3557e?w=400&h=400&fit=crop',
        'description' => 'Класичен годежен пръстен с централен диамант 0.5 карата',
        'installment' => 108
    ],
    [
        'id' => 2,
        'name' => 'Diamond Solitaire',
        'price' => 1850,
        'category' => 'engagement',
        'image' => 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=400&h=400&fit=crop',
        'description' => 'Луксозен солитер с диамант 0.75 карата',
        'installment' => 154
    ],
    [
        'id' => 3,
        'name' => 'Halo Diamond Ring',
        'price' => 1680,
        'category' => 'engagement',
        'image' => 'https://images.unsplash.com/photo-1612810436541-a23810d5fc4d?w=400&h=400&fit=crop',
        'description' => 'Годежен пръстен с halo дизайн и малки диаманти',
        'installment' => 140
    ],
    
    // ОГЪРЛИЦИ (Necklaces)
    [
        'id' => 4,
        'name' => 'Elegant Pearl Necklace',
        'price' => 920,
        'category' => 'necklaces',
        'image' => 'https://images.unsplash.com/photo-1506630448388-4e683c67ddb0?w=400&h=400&fit=crop',
        'description' => 'Изящна огърлица с диамантени елементи',
        'installment' => 77
    ],
    [
        'id' => 5,
        'name' => 'Diamond Pendant',
        'price' => 1150,
        'category' => 'necklaces',
        'image' => 'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?w=400&h=400&fit=crop',
        'description' => 'Луксозен диамантен медальон',
        'installment' => 96
    ],
    [
        'id' => 6,
        'name' => 'Classic Chain Necklace',
        'price' => 780,
        'category' => 'necklaces',
        'image' => 'https://images.unsplash.com/photo-1611591437281-460bfbe1220a?w=400&h=400&fit=crop',
        'description' => 'Класическа верижка със сребърен блясък',
        'installment' => 65
    ],
    
    // ОБЕЦИ (Earrings)
    [
        'id' => 7,
        'name' => 'Crystal Drop Earrings',
        'price' => 680,
        'category' => 'earrings',
        'image' => 'https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?w=400&h=400&fit=crop',
        'description' => 'Висящи обеци с кристали и диаманти',
        'installment' => 57
    ],
    [
        'id' => 8,
        'name' => 'Stud Diamond Earrings',
        'price' => 750,
        'category' => 'earrings',
        'image' => 'https://images.unsplash.com/photo-1596944924616-7b38e7cfac36?w=400&h=400&fit=crop',
        'description' => 'Класически обици с диаманти 0.50 карата',
        'installment' => 63
    ],
    [
        'id' => 9,
        'name' => 'Hoop Diamond Earrings',
        'price' => 890,
        'category' => 'earrings',
        'image' => 'https://images.unsplash.com/photo-1595961682192-5d14f0b44d09?w=400&h=400&fit=crop',
        'description' => 'Елегантни обеци-халки с диамантени акценти',
        'installment' => 74
    ],
    
    // ГРИВНИ (Bracelets)
    [
        'id' => 10,
        'name' => 'Luxury Tennis Bracelet',
        'price' => 1450,
        'category' => 'bracelets',
        'image' => 'https://images.unsplash.com/photo-1611591437281-460bfbe1220a?w=400&h=400&fit=crop',
        'description' => 'Класическа теннис гривна с диаманти',
        'installment' => 121
    ],
    [
        'id' => 11,
        'name' => 'Diamond Bangle',
        'price' => 1120,
        'category' => 'bracelets',
        'image' => 'https://images.unsplash.com/photo-1573408301185-9146fe634ad0?w=400&h=400&fit=crop',
        'description' => 'Модерна твърда гривна със скъпоценни камъни',
        'installment' => 93
    ],
    [
        'id' => 12,
        'name' => 'Chain Link Bracelet',
        'price' => 820,
        'category' => 'bracelets',
        'image' => 'https://images.unsplash.com/photo-1611652022419-a9419f74343d?w=400&h=400&fit=crop',
        'description' => 'Верижна гривна с изящни звена',
        'installment' => 68
    ],
    
    // ПРЪСТЕНИ (Rings)
    [
        'id' => 13,
        'name' => 'Infinity Ring',
        'price' => 590,
        'category' => 'rings',
        'image' => 'https://images.unsplash.com/photo-1603561591411-07134e71a2a9?w=400&h=400&fit=crop',
        'description' => 'Модерен пръстен със символ на безкрайността',
        'installment' => 49
    ],
    [
        'id' => 14,
        'name' => 'Eternity Band',
        'price' => 720,
        'category' => 'rings',
        'image' => 'https://images.unsplash.com/photo-1588444650700-c5ba9ea520ae?w=400&h=400&fit=crop',
        'description' => 'Пръстен с диаманти по цялата обиколка',
        'installment' => 60
    ],
    [
        'id' => 15,
        'name' => 'Statement Ring',
        'price' => 950,
        'category' => 'rings',
        'image' => 'https://images.unsplash.com/photo-1605100804763-247f67b3557e?w=400&h=400&fit=crop',
        'description' => 'Ефектен пръстен с голям централен камък',
        'installment' => 79
    ],
    
    // КОМПЛЕКТИ (Sets)
    [
        'id' => 16,
        'name' => 'Bridal Set Collection',
        'price' => 2200,
        'category' => 'sets',
        'image' => 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=400&h=400&fit=crop',
        'description' => 'Комплект от годежен пръстен и обеци',
        'installment' => 183
    ],
    [
        'id' => 17,
        'name' => 'Diamond Set Deluxe',
        'price' => 2850,
        'category' => 'sets',
        'image' => 'https://images.unsplash.com/photo-1611591437281-460bfbe1220a?w=400&h=400&fit=crop',
        'description' => 'Луксозен комплект: огърлица, обеци и гривна',
        'installment' => 238
    ],
    [
        'id' => 18,
        'name' => 'Classic Jewelry Set',
        'price' => 1990,
        'category' => 'sets',
        'image' => 'https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?w=400&h=400&fit=crop',
        'description' => 'Елегантен комплект за специални поводи',
        'installment' => 166
    ]
];

// Филтриране по категория
$selected_category = isset($_GET['category']) ? $_GET['category'] : 'all';
if ($selected_category != 'all') {
    $products = array_filter($products, function($p) use ($selected_category) {
        return $p['category'] == $selected_category;
    });
}

// Брой артикули в количката
$cart_count = count($_SESSION['cart']);
?>
<!DOCTYPE html>
<html lang="bg">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Продукти - DiamondLux</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- HEADER -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <a href="index.php">
                        <i class="fas fa-gem"></i>
                        <span>DiamondLux</span>
                    </a>
                </div>
                
                <nav class="nav">
                    <ul>
                        <li><a href="index.php">Начало</a></li>
                        <li><a href="collections.php">Колекции</a></li>
                        <li><a href="products.php" class="active">Продукти</a></li>
                        <li><a href="about.php">За Нас</a></li>
                        <li><a href="contact.php">Контакти</a></li>
                    </ul>
                </nav>
                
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

    <!-- PAGE HEADER -->
    <section class="page-header">
        <div class="container">
            <h1>Нашите Продукти</h1>
            <p>Открийте перфектното бижу за вас</p>
        </div>
    </section>

    <!-- FILTERS & PRODUCTS -->
    <section class="products-section">
        <div class="container">
            <div class="products-layout">
                <!-- SIDEBAR С ФИЛТРИ -->
                <aside class="filters-sidebar">
                    <h3>Филтри</h3>
                    
                    <!-- Категории -->
                    <div class="filter-group">
                        <h4>Категория</h4>
                        <ul class="filter-list">
                            <li><a href="products.php?category=all" class="<?php echo $selected_category == 'all' ? 'active' : ''; ?>">Всички</a></li>
                            <li><a href="products.php?category=engagement" class="<?php echo $selected_category == 'engagement' ? 'active' : ''; ?>">Годежни</a></li>
                            <li><a href="products.php?category=necklaces" class="<?php echo $selected_category == 'necklaces' ? 'active' : ''; ?>">Огърлици</a></li>
                            <li><a href="products.php?category=earrings" class="<?php echo $selected_category == 'earrings' ? 'active' : ''; ?>">Обеци</a></li>
                            <li><a href="products.php?category=bracelets" class="<?php echo $selected_category == 'bracelets' ? 'active' : ''; ?>">Гривни</a></li>
                            <li><a href="products.php?category=rings" class="<?php echo $selected_category == 'rings' ? 'active' : ''; ?>">Пръстени</a></li>
                            <li><a href="products.php?category=sets" class="<?php echo $selected_category == 'sets' ? 'active' : ''; ?>">Комплекти</a></li>
                        </ul>
                    </div>

                    <!-- Ценови диапазон -->
                    <div class="filter-group">
                        <h4>Ценови диапазон</h4>
                        <ul class="filter-list">
                            <li><a href="#">До 500 лв</a></li>
                            <li><a href="#">500 - 1000 лв</a></li>
                            <li><a href="#">1000 - 1500 лв</a></li>
                            <li><a href="#">Над 1500 лв</a></li>
                        </ul>
                    </div>

                    <!-- Специални оферти -->
                    <div class="filter-group promo-box">
                        <i class="fas fa-percent"></i>
                        <h4>Специални Оферти</h4>
                        <p>Безлихвено изплащане до 12 месеца</p>
                        <p>15% отстъпка над 2000 лв</p>
                    </div>
                </aside>

                <!-- ПРОДУКТИ -->
                <div class="products-content">
                    <div class="products-header">
                        <p class="products-count">Показани <?php echo count($products); ?> продукта</p>
                        <div class="products-sort">
                            <label>Сортирай по:</label>
                            <select>
                                <option>Най-нови</option>
                                <option>Цена: Ниска към Висока</option>
                                <option>Цена: Висока към Ниска</option>
                                <option>Популярност</option>
                            </select>
                        </div>
                    </div>

                    <div class="products-grid">
                        <?php foreach($products as $product): ?>
                        <div class="product-card">
                            <div class="product-image">
                                <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                                <div class="product-badge">Нов</div>
                            </div>
                            <div class="product-info">
                                <h3><?php echo $product['name']; ?></h3>
                                <p class="product-description"><?php echo $product['description']; ?></p>
                                <div class="product-price">
                                    <span class="price"><?php echo number_format($product['price'], 0, ',', ' '); ?> лв</span>
                                    <span class="installment">или <?php echo $product['installment']; ?> лв x 12 месеца</span>
                                </div>
                                <form method="POST" action="add_to_cart.php" class="add-to-cart-form">
                                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                    <button type="submit" class="btn btn-primary btn-block">
                                        <i class="fas fa-shopping-cart"></i> Добави в количката
                                    </button>
                                </form>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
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