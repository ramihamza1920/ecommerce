<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Shop</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Google Fonts Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/ecommerce/public/css/style.css">
</head>
<body>
    <header class="sidebar bg-white shadow-lg">
        <nav class="navbar navbar-expand-lg navbar-light">
            <div class="container-fluid">
                <a class="navbar-brand logo fw-bold text-primary" href="/ecommerce/public/products">E-Shop</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav flex-column w-100">
                        <li class="nav-item">
                            <a class="nav-link" href="/ecommerce/public/products" data-bs-toggle="tooltip" data-bs-placement="right" title="Voir tous les produits"><i class="fas fa-store me-2 text-primary"></i> Produits</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/ecommerce/public/cart" data-bs-toggle="tooltip" data-bs-placement="right" title="Votre panier">
                                <i class="fas fa-shopping-cart me-2 text-primary"></i> Panier 
                                <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
                                    <span class="badge bg-primary rounded-pill animate__animated animate__pulse"><?php echo array_sum($_SESSION['cart']); ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="/ecommerce/public/admin/products" data-bs-toggle="tooltip" data-bs-placement="right" title="Panneau d'administration"><i class="fas fa-user-shield me-2 text-primary"></i> Admin</a>
                            </li>
                        <?php endif; ?>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="/ecommerce/public/auth/logout" data-bs-toggle="tooltip" data-bs-placement="right" title="Se déconnecter"><i class="fas fa-sign-out-alt me-2 text-primary"></i> Déconnexion</a>
                            </li>
                        <?php else: ?>
                            <li class="nav-item">
                                <a class="nav-link" href="/ecommerce/public/auth/login" data-bs-toggle="tooltip" data-bs-placement="right" title="Se connecter"><i class="fas fa-sign-in-alt me-2 text-primary"></i> Connexion</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/ecommerce/public/auth/register" data-bs-toggle="tooltip" data-bs-placement="right" title="Créer un compte"><i class="fas fa-user-plus me-2 text-primary"></i> Inscription</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    
    <main class="main-content">