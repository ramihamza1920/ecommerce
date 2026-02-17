<?php include BASE_PATH . 'views/templates/header.php'; ?>
<section class="checkout-section">
    <h1>Finaliser votre commande</h1>
    <form action="/ecommerce/public/checkout" method="POST" class="checkout-form">
        <div class="form-group">
            <label for="name">Nom complet</label>
            <input type="text" id="name" name="name" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
            <label for="address">Adresse de livraison</label>
            <textarea id="address" name="address" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary btn-large"><i class="fas fa-check"></i> Confirmer la commande</button>
    </form>
</section>
<?php include BASE_PATH . 'views/templates/footer.php'; ?>