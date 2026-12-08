<?php include 'includes/header.php'; ?>

<!-- MAIN CONTENT -->
<main style="max-width: 1200px; margin: 20px auto; padding: 0 15px;">
    
    <!-- Hero Banner -->
    <div style="background: linear-gradient(135deg, var(--naivas-orange), #ff9800); color: white; padding: 40px 20px; border-radius: 10px; text-align: center; margin-bottom: 30px;">
        <h1 style="font-size: 32px; margin-bottom: 10px;">Welcome to Naivas Online</h1>
        <p style="font-size: 16px;">Shop fresh groceries and get them delivered to your door.</p>
    </div>

    <h2 style="margin-bottom: 20px; color: var(--naivas-dark);">Featured Products</h2>

    <!-- Product Grid -->
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px;">
        <?php
        $stmt = $pdo->query("SELECT * FROM products LIMIT 8");
        while($prod = $stmt->fetch()):
        ?>
        <div style="background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.05); transition: transform 0.2s;">
            <!-- Placeholder image since we have no real images yet -->
            <div style="height: 150px; background: #eee; display: flex; align-items: center; justify-content: center; color: #aaa;">
                <i class="fas fa-image" style="font-size: 40px;"></i>
            </div>
            <div style="padding: 15px;">
                <h3 style="font-size: 15px; margin-bottom: 5px; height: 40px; overflow: hidden;"><?= htmlspecialchars($prod['name']) ?></h3>
                <p style="color: var(--naivas-orange); font-weight: bold; font-size: 18px; margin-bottom: 15px;">Ksh <?= number_format($prod['price'], 2) ?></p>
                <button onclick="addToCart(<?= $prod['id'] ?>)" style="width: 100%; background: #fff; border: 1px solid var(--naivas-orange); color: var(--naivas-orange); padding: 8px; border-radius: 5px; font-weight: bold; cursor: pointer; transition: all 0.2s;">
                    Add to Cart
                </button>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</main>

<!-- Shared footer -->
<?php include 'includes/footer.php'; ?>

<!-- Link to Cart JS -->
<script src="/supermarket_project/assets/js/main.js"></script>
<script src="/supermarket_project/assets/js/cart.js"></script>
</body>
</html>
