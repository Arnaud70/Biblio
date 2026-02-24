<?php
// Inclure le header
require VIEWS_PATH . '/layouts/header.php';
?>

<div class="page-wrapper">
    <div class="container">
        <!-- Hero Section -->
        <section class="hero">
            <h1><i class="bi bi-book"></i> Bienvenue à Biblio Manager</h1>
            <p>Votre plateforme complète et moderne de gestion de bibliothèque en ligne. Découvrez, réservez et lisez vos livres préférés.</p>
            <a href="<?php echo APP_URL; ?>/index.php?page=catalog" class="btn btn-secondary btn-lg">Découvrir le Catalogue</a>
        </section>

        <!-- Statistiques -->
        <section class="page-section">
            <div class="grid-3">
                <div class="card">
                    <div class="card-body" style="text-align: center; padding: 2rem;">
                        <div style="font-size: 2.5rem; font-weight: 700; color: var(--success-color); margin-bottom: 0.5rem;">
                            <?php echo $availableBooks ?? 0; ?>
                        </div>
                        <h3 style="color: var(--primary-color); margin-bottom: 0.5rem;">Livres Disponibles</h3>
                        <p style="color: var(--gray); margin: 0;">Prêts à être réservés</p>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-body" style="text-align: center; padding: 2rem;">
                        <div style="font-size: 2.5rem; font-weight: 700; color: var(--accent-color); margin-bottom: 0.5rem;">
                            <?php echo $totalBooks ?? 0; ?>
                        </div>
                        <h3 style="color: var(--primary-color); margin-bottom: 0.5rem;">Livres en Total</h3>
                        <p style="color: var(--gray); margin: 0;">Dans notre catalogue</p>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-body" style="text-align: center; padding: 2rem;">
                        <div style="font-size: 2.5rem; font-weight: 700; color: var(--warning-color); margin-bottom: 0.5rem;">
                            ∞
                        </div>
                        <h3 style="color: var(--primary-color); margin-bottom: 0.5rem;">Communauté Active</h3>
                        <p style="color: var(--gray); margin: 0;">Lecteurs engagés</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Livres Populaires -->
        <?php if (!empty($popularBooks)): ?>
        <section class="page-section">
            <h2 class="section-title"><i class="bi bi-book"></i> Livres Populaires</h2>
            <div class="grid-4">
                <?php foreach ($popularBooks as $book): ?>
                    <div class="card">
                        <div style="position: relative; overflow: hidden; background: #f3f4f6; height: 280px;">
                            <?php if ($book['cover_image']): ?>
                                <img src="<?php echo APP_URL; ?>/public/uploads/<?php echo escape($book['cover_image']); ?>" alt="<?php echo escape($book['title']); ?>" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s;">
                            <?php else: ?>
                                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: #9ca3af; font-size: 3rem;">📘</div>
                            <?php endif; ?>
                        </div>
                        <div class="card-body">
                            <h3 style="font-size: 0.95rem; color: var(--primary-color); margin-bottom: 0.5rem; font-weight: 600;"><?php echo escape($book['title']); ?></h3>
                            <p style="color: var(--gray); font-size: 0.9rem; margin-bottom: 0.75rem;"><?php echo escape($book['author']); ?></p>
                            <span style="display: inline-block; color: var(--accent-color); font-weight: 500; font-size: 0.85rem;"><?php echo escape($book['category_name']); ?></span>
                            <div style="margin-top: 1rem;">
                                <a href="<?php echo APP_URL; ?>/index.php?page=book-detail&id=<?php echo $book['id']; ?>" class="btn btn-sm btn-secondary" style="width: 100%; text-align: center; text-decoration: none; display: block; margin-bottom: 0.5rem;">Voir Détails</a>
                                <?php if (!empty($book['document'])): ?>
                                    <a href="<?php echo APP_URL; ?>/public/uploads/<?php echo escape($book['document']); ?>" target="_blank" class="btn btn-sm btn-outline" style="width: 100%; text-align: center; text-decoration: none; display: block; margin-bottom: 0.5rem;"><i class="bi bi-file-pdf"></i> Lire</a>
                                <?php endif; ?>
                                <?php if ($book['available_quantity'] > 0 && isLoggedIn()): ?>
                                    <a href="<?php echo APP_URL; ?>/index.php?page=book-detail&id=<?php echo $book['id']; ?>#reservation" class="btn btn-sm btn-success" style="width: 100%; text-align: center; text-decoration: none; display: block;">Réserver</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <!-- Actualités Récentes -->
        <?php if (!empty($recentNews)): ?>
        <section class="page-section">
            <h2 class="section-title"><i class="bi bi-newspaper"></i> Actualités Récentes</h2>
            <div style="display: grid; gap: 1.5rem;">
                <?php foreach ($recentNews as $news): ?>
                    <div class="card">
                        <div class="card-body">
                            <h3 style="color: var(--primary-color); margin-bottom: 0.5rem; font-size: 1.1rem; font-weight: 600;"><?php echo escape($news['title']); ?></h3>
                            <p style="color: var(--gray); font-size: 0.9rem; margin-bottom: 1rem;">
                                Par <strong><?php echo escape($news['firstname'] . ' ' . $news['lastname']); ?></strong> — <?php echo formatDate($news['published_at']); ?>
                            </p>
                            <p style="color: var(--dark-gray); margin-bottom: 1rem; line-height: 1.6;">
                                <?php echo substr(escape($news['content']), 0, 200); ?>...
                            </p>
                            <a href="<?php echo APP_URL; ?>/index.php?page=news-detail&id=<?php echo $news['id']; ?>" class="btn btn-sm btn-outline">Lire la suite →</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <!-- Appel à l'Action -->
        <section style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%); padding: 3rem 2rem; border-radius: 12px; text-align: center; color: white;">
            <h2 style="font-size: 1.75rem; margin-bottom: 1rem;">Pas encore inscrit ?</h2>
            <p style="margin-bottom: 2rem; opacity: 0.95; font-size: 1.05rem;">Rejoignez notre communauté et explorez notre collection complète de livres</p>
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <?php if (!isLoggedIn()): ?>
                    <a href="<?php echo APP_URL; ?>/index.php?page=register" class="btn btn-secondary btn-lg">Créer un Compte</a>
                    <a href="<?php echo APP_URL; ?>/index.php?page=login" class="btn btn-outline btn-lg" style="border-color: white; color: white;">Se Connecter</a>
                <?php else: ?>
                    <a href="<?php echo APP_URL; ?>/index.php?page=catalog" class="btn btn-secondary btn-lg">Parcourir le Catalogue</a>
                    <a href="<?php echo APP_URL; ?>/index.php?page=profile" class="btn btn-outline btn-lg" style="border-color: white; color: white;">Mon Profil</a>
                <?php endif; ?>
            </div>
        </section>
    </div>
</div>

<?php
require VIEWS_PATH . '/layouts/footer.php';
?>

<?php
// Inclure le footer
require VIEWS_PATH . '/layouts/footer.php';
?>
