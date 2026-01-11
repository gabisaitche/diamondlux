<?php
session_start();

// Инициализираме количката ако не съществува
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

// Проверка дали е изпратена заявка
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['product_id'])) {
    $product_id = intval($_POST['product_id']);
    
    // Проверка дали продуктът вече е в количката
    $found = false;
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['id'] == $product_id) {
            $_SESSION['cart'][$key]['quantity']++;
            $found = true;
            break;
        }
    }
    
    // Ако не е намерен, добави го
    if (!$found) {
        $_SESSION['cart'][] = [
            'id' => $product_id,
            'quantity' => 1
        ];
    }
    
    // Пренасочи обратно към продуктите с успешно съобщение
    header('Location: products.php?added=success');
    exit;
} else {
    // Ако няма POST заявка, върни към продуктите
    header('Location: products.php');
    exit;
}
?>