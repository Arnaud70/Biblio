<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo escape($pageTitle ?? APP_TITLE); ?></title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/public/css/style.css">
    <meta name="description" content="Biblio Manager - Votre plateforme de gestion de bibliothèque en ligne">
</head>
<body>
    <!-- Header/Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top" style="background: linear-gradient(135deg, #1a365d 0%, #2d5a8c 100%); box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); z-index: 1030;">
        <div class="container-fluid px-3">
            <a class="navbar-brand" href="<?php echo APP_URL; ?>/index.php" style="font-size: 1.3rem; font-weight: 700;">
                <i class="bi bi-book" style="margin-right: 0.5rem;"></i> Biblio Manager
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo APP_URL; ?>/index.php?page=home" data-bs-dismiss="collapse">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo APP_URL; ?>/index.php?page=catalog" data-bs-dismiss="collapse">Catalogue</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo APP_URL; ?>/index.php?page=news" data-bs-dismiss="collapse">Actualités</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo APP_URL; ?>/index.php?page=about" data-bs-dismiss="collapse">À propos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo APP_URL; ?>/index.php?page=contact" data-bs-dismiss="collapse">Contact</a>
                    </li>
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo APP_URL; ?>/index.php?page=profile" data-bs-dismiss="collapse"><i class="bi bi-person"></i> Profil</a>
                        </li>
                        <?php if (isAdmin()): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo APP_URL; ?>/index.php?page=admin-dashboard" data-bs-dismiss="collapse"><i class="bi bi-gear"></i> Admin</a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="nav-link btn btn-danger btn-sm ms-2 text-white" href="<?php echo APP_URL; ?>/index.php?page=logout" data-bs-dismiss="collapse"><i class="bi bi-box-arrow-right"></i> Déconnexion</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo APP_URL; ?>/index.php?page=login" data-bs-dismiss="collapse">Connexion</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-success btn-sm ms-2 text-white" href="<?php echo APP_URL; ?>/index.php?page=register" data-bs-dismiss="collapse"><i class="bi bi-person-plus"></i> Inscription</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Flash Message -->
    <?php 
        $message = getFlashMessage();
        $messageType = getFlashMessage('', 'type') ?? 'success';
        if ($message): 
    ?>
        <div style="width: 100%; padding: 1rem 0;">
            <div class="container">
                <div style="background: <?php echo ($messageType === 'danger') ? '#fee2e2' : '#d1fae5'; ?>; border-left: 4px solid <?php echo ($messageType === 'danger') ? '#dc2626' : '#059669'; ?>; color: <?php echo ($messageType === 'danger') ? '#991b1b' : '#065f46'; ?>; padding: 1rem; border-radius: 4px;" role="alert">
                    <?php echo escape($message); ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Contenu Principal -->
    <main>
