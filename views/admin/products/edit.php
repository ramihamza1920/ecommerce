<?php include BASE_PATH . 'views/templates/header.php'; ?>
<section class="admin-section">
    <h1>Modifier le produit</h1>
    <form action="/ecommerce/public/admin/products/edit?id=<?php echo $product['id']; ?>" method="POST" enctype="multipart/form-data" class="admin-form">
        <div class="form-group">
            <label for="name">Nom</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" required><?php echo htmlspecialchars($product['description']); ?></textarea>
        </div>
        <div class="form-group">
            <label for="price">Prix (€)</label>
            <input type="number" id="price" name="price" step="0.01" value="<?php echo $product['price']; ?>" required>
        </div>
        <div class="form-group">
            <label for="image">Image</label>
            <input type="file" id="image" name="image" accept="image/*">
            <p>Image actuelle : <?php echo htmlspecialchars($product['image']); ?></p>
        </div>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer</button>
    </form>
</section>
<?php include BASE_PATH . 'views/templates/footer.php'; ?>