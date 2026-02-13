<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Debug Cafe</title>
</head>
<body>
<div class="outer">
    <div class="inner-1">
        <div class="innerimage">
            <img src="logo.png" class="imagecafe">
            <p class="nav-header">PRODUCTS</p>
            <div class="prod">
                <p>Hot drinks</p>
                <p>Cold drinks</p>
            </div>
        </div>
    </div>

    <div class="inner-2">
        <div class="product-grid">
            <div class="product-card">
                <img src="h1.jpg">
                <p class="product-name">Cappuccino</p>
                <p class="product-price">₱145.00</p>
                <div class="quantity-controls">
                    <button class="qty-btn">-</button>
                    <span class="qty-number">0</span>
                    <button class="qty-btn">+</button>
                </div>
            </div>
            <div class="product-card">
                <img src="h2.jpg">
                <p class="product-name">Matcha</p>
                <p class="product-price">₱160.00</p>
                <div class="quantity-controls">
                    <button class="qty-btn">-</button>
                    <span class="qty-number">0</span>
                    <button class="qty-btn">+</button>
                </div>
            </div>
            <div class="product-card">
                <img src="h3.jpg">
                <p class="product-name">Cinnamon</p>
                <p class="product-price">₱135.00</p>
                <div class="quantity-controls">
                    <button class="qty-btn">-</button>
                    <span class="qty-number">0</span>
                    <button class="qty-btn">+</button>
                </div>
            </div>
            <div class="product-card">
                <img src="h4.jpg">
                <p class="product-name">Chocolate</p>
                <p class="product-price">₱120.00</p>
                <div class="quantity-controls">
                    <button class="qty-btn">-</button>
                    <span class="qty-number">0</span>
                    <button class="qty-btn">+</button>
                </div>
            </div>
            <div class="product-card">
                <img src="h5.jpg">
                <p class="product-name">Melted Mallows</p>
                <p class="product-price">₱150.00</p>
                <div class="quantity-controls">
                    <button class="qty-btn">-</button>
                    <span class="qty-number">0</span>
                    <button class="qty-btn">+</button>
                </div>
            </div>
            <div class="product-card">
                <img src="h6.jpg">
                <p class="product-name">Gingerbread</p>
                <p class="product-price">₱155.00</p>
                <div class="quantity-controls">
                    <button class="qty-btn">-</button>
                    <span class="qty-number">0</span>
                    <button class="qty-btn">+</button>
                </div>
            </div>
            <div class="product-card">
                <img src="h7.jpg">
                <p class="product-name">Ginger tea</p>
                <p class="product-price">₱95.00</p>
                <div class="quantity-controls">
                    <button class="qty-btn">-</button>
                    <span class="qty-number">0</span>
                    <button class="qty-btn">+</button>
                </div>
            </div>
            <div class="product-card">
                <img src="h8.jpg">
                <p class="product-name">Choc-Milk Latte</p>
                <p class="product-price">₱140.00</p>
                <div class="quantity-controls">
                    <button class="qty-btn">-</button>
                    <span class="qty-number">0</span>
                    <button class="qty-btn">+</button>
                </div>
            </div>
            <div class="product-card">
                <img src="h9.jpg">
                <p class="product-name">Dreamy Night</p>
                <p class="product-price">₱130.00</p>
                <div class="quantity-controls">
                    <button class="qty-btn">-</button>
                    <span class="qty-number">0</span>
                    <button class="qty-btn">+</button>
                </div>
            </div>
        </div>
    </div>

    <div class="inner-3">
        <p class="cart-text">CURRENT ORDER</p>
        <p class="total-text">TOTAL: $0.00</p>
    </div>
</div>
</body>
</html>