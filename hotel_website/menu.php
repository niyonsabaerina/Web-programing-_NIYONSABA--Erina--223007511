<?php
session_start();
$page_title = "Menu";
include "includes/header.php";
?>

<style>
    /* Menu Page Specific Styles */
    .menu-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 40px 20px;
    }

    .menu-header {
        text-align: center;
        margin-bottom: 50px;
    }

    .menu-header h2 {
        font-size: 2.5rem;
        color: #8b6f47;
        margin-bottom: 10px;
    }

    .menu-header p {
        color: #666;
        font-size: 1.1rem;
    }

    .menu-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        margin-top: 20px;
    }

    .menu-card {
        background: #ffffff;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s, box-shadow 0.3s;
        border: 1px solid #eee;
    }

    .menu-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }

    .menu-image {
        width: 100%;
        height: 220px;
        overflow: hidden;
        background: #f5f5f5;
    }

    .menu-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s;
    }

    .menu-card:hover .menu-image img {
        transform: scale(1.05);
    }

    .menu-info {
        padding: 20px;
        text-align: center;
    }

    .menu-info h3 {
        color: #8b6f47;
        font-size: 1.5rem;
        margin-bottom: 10px;
    }

    .menu-info p {
        color: #666;
        margin-bottom: 15px;
        line-height: 1.5;
    }

    .menu-price {
        font-size: 1.3rem;
        font-weight: bold;
        color: #8b6f47;
        margin-bottom: 15px;
    }

    .order-btn {
        display: inline-block;
        background: #8b6f47;
        color: white;
        padding: 10px 25px;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s;
    }

    .order-btn:hover {
        background: #6b5335;
        transform: translateY(-2px);
    }

    .category-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: #8b6f47;
        color: white;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: bold;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .menu-grid {
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }

        .menu-image {
            height: 180px;
        }

        .menu-header h2 {
            font-size: 2rem;
        }
    }
</style>

<div class="menu-container">
    <div class="menu-header">
        <h2>🍽️ Our Premium Menu</h2>
        <p>Discover our delicious selection of meals and beverages</p>
    </div>

    <div class="menu-grid">
        <!-- Breakfast Item -->
        <div class="menu-card">
            <div class="menu-image">
                <img src="images/menu/breakfast.jpg" alt="Breakfast" onerror="this.src='images/placeholder.jpg'">
            </div>
            <div class="menu-info">
                <h3>🍳 Breakfast</h3>
                <p>Fresh morning meals with coffee, juice, and pastries</p>
                <div class="menu-price">$15.99</div>
                <form method="POST" action="booking.php" style="display: inline;">
                    <input type="hidden" name="items[0]" value="Breakfast">
                    <input type="hidden" name="qty[0]" value="1">
                    <input type="hidden" name="price[0]" value="15.99">
                    <input type="hidden" name="add_to_cart" value="1">
                    <button type="submit" class="order-btn" style="border: none; cursor: pointer; font-family: inherit;">Order Now →</button>
                </form>
            </div>
        </div>

        <!-- Lunch Item -->
        <div class="menu-card">
            <div class="menu-image">
                <img src="images/menu/lunch.jpg" alt="Lunch" onerror="this.src='images/placeholder.jpg'">
            </div>
            <div class="menu-info">
                <h3>🍝 Lunch</h3>
                <p>Delicious lunch options with local and international cuisine</p>
                <div class="menu-price">$24.99</div>
                <form method="POST" action="booking.php" style="display: inline;">
                    <input type="hidden" name="items[0]" value="Lunch">
                    <input type="hidden" name="qty[0]" value="1">
                    <input type="hidden" name="price[0]" value="24.99">
                    <input type="hidden" name="add_to_cart" value="1">
                    <button type="submit" class="order-btn" style="border: none; cursor: pointer; font-family: inherit;">Order Now →</button>
                </form>
            </div>
        </div>

        <!-- Dinner Item -->
        <div class="menu-card">
            <div class="menu-image">
                <img src="images/menu/dinner.jpg" alt="Dinner" onerror="this.src='images/placeholder.jpg'">
            </div>
            <div class="menu-info">
                <h3>🌙 Dinner</h3>
                <p>Evening special meals with gourmet selections</p>
                <div class="menu-price">$32.99</div>
                <form method="POST" action="booking.php" style="display: inline;">
                    <input type="hidden" name="items[0]" value="Dinner">
                    <input type="hidden" name="qty[0]" value="1">
                    <input type="hidden" name="price[0]" value="32.99">
                    <input type="hidden" name="add_to_cart" value="1">
                    <button type="submit" class="order-btn" style="border: none; cursor: pointer; font-family: inherit;">Order Now →</button>
                </form>
            </div>
        </div>

        <!-- Special Dinner Item -->
        <div class="menu-card">
            <div class="menu-image">
                <img src="images/menu/dinner1.jpg" alt="Special Dinner" onerror="this.src='images/placeholder.jpg'">
            </div>
            <div class="menu-info">
                <h3>⭐ Special Dinner</h3>
                <p>Premium dishes with chef's special recipe</p>
                <div class="menu-price">$49.99</div>
                <form method="POST" action="booking.php" style="display: inline;">
                    <input type="hidden" name="items[0]" value="Special Dinner">
                    <input type="hidden" name="qty[0]" value="1">
                    <input type="hidden" name="price[0]" value="49.99">
                    <input type="hidden" name="add_to_cart" value="1">
                    <button type="submit" class="order-btn" style="border: none; cursor: pointer; font-family: inherit;">Order Now →</button>
                </form>
            </div>
        </div>

        <!-- Drinks Item 1 -->
        <div class="menu-card">
            <div class="menu-image">
                <img src="images/menu/drink1.jpg" alt="Fresh Drinks" onerror="this.src='images/placeholder.jpg'">
            </div>
            <div class="menu-info">
                <h3>🥤 Fresh Drinks</h3>
                <p>Cold refreshing beverages and smoothies</p>
                <div class="menu-price">$5.99</div>
                <form method="POST" action="booking.php" style="display: inline;">
                    <input type="hidden" name="items[0]" value="Fresh Drinks">
                    <input type="hidden" name="qty[0]" value="1">
                    <input type="hidden" name="price[0]" value="5.99">
                    <input type="hidden" name="add_to_cart" value="1">
                    <button type="submit" class="order-btn" style="border: none; cursor: pointer; font-family: inherit;">Order Now →</button>
                </form>
            </div>
        </div>

        <!-- Drinks Item 2 -->
        <div class="menu-card">
            <div class="menu-image">
                <img src="images/menu/drink3.jpg" alt="Mocktails" onerror="this.src='images/placeholder.jpg'">
            </div>
            <div class="menu-info">
                <h3>🍹 Mocktails</h3>
                <p>Delicious non-alcoholic cocktails</p>
                <div class="menu-price">$7.99</div>
                <form method="POST" action="booking.php" style="display: inline;">
                    <input type="hidden" name="items[0]" value="Mocktails">
                    <input type="hidden" name="qty[0]" value="1">
                    <input type="hidden" name="price[0]" value="7.99">
                    <input type="hidden" name="add_to_cart" value="1">
                    <button type="submit" class="order-btn" style="border: none; cursor: pointer; font-family: inherit;">Order Now →</button>
                </form>
            </div>
        </div>

        <!-- Drinks Item 3 -->
        <div class="menu-card">
            <div class="menu-image">
                <img src="images/menu/drink4.jpeg" alt="Soft Drinks" onerror="this.src='images/placeholder.jpg'">
            </div>
            <div class="menu-info">
                <h3>🥤 Soft Drinks</h3>
                <p>Cold refreshing carbonated beverages</p>
                <div class="menu-price">$3.99</div>
                <form method="POST" action="booking.php" style="display: inline;">
                    <input type="hidden" name="items[0]" value="Soft Drinks">
                    <input type="hidden" name="qty[0]" value="1">
                    <input type="hidden" name="price[0]" value="3.99">
                    <input type="hidden" name="add_to_cart" value="1">
                    <button type="submit" class="order-btn" style="border: none; cursor: pointer; font-family: inherit;">Order Now →</button>
                </form>
            </div>
        </div>

        <!-- Cafe Item -->
        <div class="menu-card">
            <div class="menu-image">
                <img src="images/menu/cafe.jpg" alt="Café" onerror="this.src='images/placeholder.jpg'">
            </div>
            <div class="menu-info">
                <h3>☕ Café</h3>
                <p>Hot coffee, tea, and snacks</p>
                <div class="menu-price">$4.99</div>
                <form method="POST" action="booking.php" style="display: inline;">
                    <input type="hidden" name="items[0]" value="Cafe">
                    <input type="hidden" name="qty[0]" value="1">
                    <input type="hidden" name="price[0]" value="4.99">
                    <input type="hidden" name="add_to_cart" value="1">
                    <button type="submit" class="order-btn" style="border: none; cursor: pointer; font-family: inherit;">Order Now →</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Optional: Add more menu items section -->
<div class="menu-container" style="margin-top: 20px;">
    <div class="menu-header">
        <h2>🍰 Desserts & Sweets</h2>
        <p>Complete your meal with our delicious desserts</p>
    </div>

    <div class="menu-grid">
        <div class="menu-card">
            <div class="menu-image">
                <img src="images/menu/cake.jpg" alt="Cake" onerror="this.src='images/placeholder.jpg'">
            </div>
            <div class="menu-info">
                <h3>🎂 Chocolate Cake</h3>
                <p>Rich chocolate layered cake</p>
                <div class="menu-price">$6.99</div>
                <form method="POST" action="booking.php" style="display: inline;">
                    <input type="hidden" name="items[0]" value="Chocolate Cake">
                    <input type="hidden" name="qty[0]" value="1">
                    <input type="hidden" name="price[0]" value="6.99">
                    <input type="hidden" name="add_to_cart" value="1">
                    <button type="submit" class="order-btn" style="border: none; cursor: pointer; font-family: inherit;">Order Now →</button>
                </form>
            </div>
        </div>

        <div class="menu-card">
            <div class="menu-image">
                <img src="images/menu/icecream.jpg" alt="Ice Cream" onerror="this.src='images/placeholder.jpg'">
            </div>
            <div class="menu-info">
                <h3>🍨 Ice Cream</h3>
                <p>Premium ice cream with various flavors</p>
                <div class="menu-price">$4.99</div>
                <form method="POST" action="booking.php" style="display: inline;">
                    <input type="hidden" name="items[0]" value="Ice Cream">
                    <input type="hidden" name="qty[0]" value="1">
                    <input type="hidden" name="price[0]" value="4.99">
                    <input type="hidden" name="add_to_cart" value="1">
                    <button type="submit" class="order-btn" style="border: none; cursor: pointer; font-family: inherit;">Order Now →</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Simple JavaScript to handle image loading errors -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Handle any broken images
        const images = document.querySelectorAll('.menu-image img');
        images.forEach(img => {
            img.addEventListener('error', function() {
                this.src = 'images/placeholder.jpg';
                this.alt = 'Image not available';
            });
        });
    });
</script>

<?php include "includes/footer.php"; ?>