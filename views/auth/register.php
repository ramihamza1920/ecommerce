<?php include BASE_PATH . 'views/templates/header.php'; ?>
<div class="auth-container">
    <div class="auth-card auth-section">
        <h2 class="auth-title"><i class="fas fa-user-plus me-2 text-primary"></i> Inscription</h2>
        <?php if (isset($error)): ?>
            <p class="error-message"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
        <form action="/ecommerce/public/auth/register" method="POST" class="auth-form">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Entrez votre email" required>
            </div>
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" placeholder="Entrez votre mot de passe" required>
            </div>
            <div class="form-group">
                <label for="role">Rôle</label>
                <select id="role" name="role">
                    <option value="user">Utilisateur</option>
                    <option value="admin">Administrateur</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary btn-large"><i class="fas fa-user-plus me-2"></i> S'inscrire</button>
        </form>
    </div>
</div>
<?php include BASE_PATH . 'views/templates/footer.php'; ?>