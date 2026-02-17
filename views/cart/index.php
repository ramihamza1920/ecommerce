<?php include BASE_PATH . 'views/templates/header.php'; ?>
<section class="cart-section">
    <h1>Votre Panier</h1>
    <?php if (empty($products)): ?>
        <div class="empty-cart">
            <i class="fas fa-shopping-cart empty-cart-icon"></i>
            <p>Votre panier est vide.</p>
            <a href="/ecommerce/public/products" class="btn btn-primary">Découvrir nos produits</a>
        </div>
    <?php else: ?>
        <div class="cart-table">
            <table>
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Quantité</th>
                        <th>Prix Unitaire</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $total = 0; ?>
                    <?php foreach ($products as $item): ?>
                        <tr>
                            <td data-label="Produit"><?php echo htmlspecialchars($item['product']['name']); ?></td>
                            <td data-label="Quantité">
                                <form action="/ecommerce/public/cart/update" method="POST">
                                    <input type="hidden" name="product_id" value="<?php echo $item['product']['id']; ?>">
                                    <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" class="quantity-input">
                                    <button type="submit" class="btn btn-sm btn-secondary"><i class="fas fa-sync"></i></button>
                                </form>
                            </td>
                            <td data-label="Prix Unitaire"><?php echo number_format($item['product']['price'], 2); ?> €</td>
                            <td data-label="Total"><?php echo number_format($item['product']['price'] * $item['quantity'], 2); ?> €</td>
                            <td data-label="Action">
                                <form action="/ecommerce/public/cart/remove" method="POST">
                                    <input type="hidden" name="product_id" value="<?php echo $item['product']['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        <?php $total += $item['product']['price'] * $item['quantity']; ?>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3"><strong>Total</strong></td>
                        <td colspan="2"><?php echo number_format($total, 2); ?> €</td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <div class="cart-actions">
            <a href="/ecommerce/public/checkout" class="btn btn-primary btn-large"><i class="fas fa-check"></i> Passer la commande</a>
        </div>
    <?php endif; ?>
</section>
<?php include BASE_PATH . 'views/templates/footer.php'; ?>