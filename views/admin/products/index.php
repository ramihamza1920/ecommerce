<?php include BASE_PATH . 'views/templates/header.php'; ?>
<section class="admin-section">
    <h1>Gestion des produits</h1>
    <a href="/ecommerce/public/admin/products/create" class="btn btn-primary"><i class="fas fa-plus"></i> Ajouter un produit</a>
    <div class="admin-table">
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Prix</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($product['name']); ?></td>
                        <td><?php echo number_format($product['price'], 2); ?> €</td>
                        <td>
                            <a href="/ecommerce/public/admin/products/edit?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-secondary"><i class="fas fa-edit"></i></a>
                            <form action="/ecommerce/public/admin/products/delete" method="POST" style="display:inline;">
                                <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php include BASE_PATH . 'views/templates/footer.php'; ?>