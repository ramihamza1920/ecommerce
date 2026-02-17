<?php include BASE_PATH . 'views/templates/header.php'; ?>
<section class="products-section">
    <h1>Nos Produits</h1>
    <div class="products-grid">
        <?php if (empty($products)): ?>
            <p>Aucun produit disponible pour le moment.</p>
        <?php else: ?>
            <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <div class="product-image">
                        <img src="/ecommerce/public/images/<?php echo htmlspecialchars($product['image'] ?? 'placeholder.jpg'); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                    </div>
                    <div class="product-info">
                        <h2><?php echo htmlspecialchars($product['name']); ?></h2>
                        <p class="description"><?php echo htmlspecialchars(substr($product['description'], 0, 100)); ?>...</p>
                        <p class="price"><?php echo number_format($product['price'], 2); ?> €</p>
                        <div class="product-actions">
                            <a href="/ecommerce/public/products/show?id=<?php echo $product['id']; ?>" class="btn btn-secondary"><i class="fas fa-eye"></i> Voir</a>
                            <form action="/ecommerce/public/cart/add" method="POST" class="add-to-cart-form">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <input type="number" name="quantity" value="1" min="1" class="quantity-input">
                                <button type="submit" class="btn btn-primary"><i class="fas fa-cart-plus"></i> Ajouter</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>
<?php include BASE_PATH . 'views/templates/footer.php'; ?>