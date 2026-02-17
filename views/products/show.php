<?php include BASE_PATH . 'views/templates/header.php'; ?>
<section class="product-detail">
    <h1><?php echo htmlspecialchars($product['name']); ?></h1>
    <div class="product-detail-content">
        <div class="product-image">
            <img src="/ecommerce/public/images/<?php echo htmlspecialchars($product['image'] ?? 'placeholder.jpg'); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
        </div>
        <div class="product-info">
            <p class="description"><?php echo htmlspecialchars($product['description']); ?></p>
            <p class="price"><?php echo number_format($product['price'], 2); ?> €</p>
            <form action="/ecommerce/public/cart/add" method="POST" class="add-to-cart-form">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                <input type="number" name="quantity" value="1" min="1" class="quantity-input">
                <button type="submit" class="btn btn-primary"><i class="fas fa-cart-plus"></i> Ajouter au panier</button>
            </form>
        </div>
    </div>
</section>
<?php include BASE_PATH . 'views/templates/footer.php'; ?>