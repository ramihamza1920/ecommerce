<?php include BASE_PATH . 'views/templates/header.php'; ?>
<section class="auth-section">
    <h1 class="auth-title"><i class="fas fa-sign-in-alt me-2 text-primary"></i> Connexion</h1>
    <?php if (isset($error)): ?>
        <p class="error-message"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>
    <form action="/ecommerce/public/auth/login" method="POST" class="auth-form">
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="Entrez votre email" required>
        </div>
        <div class="form-group">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" placeholder="Entrez votre mot de passe" required>
        </div>
        <button type="submit" class="btn btn-primary btn-large"><i class="fas fa-sign-in-alt me-2"></i> Se connecter</button>
    </form>
    <p class="auth-link">Pas de compte ? <a href="/ecommerce/public/auth/register" class="text-primary hover-effect">Inscrivez-vous</a>.</p>
</section>
<?php include BASE_PATH . 'views/templates/footer.php'; ?>