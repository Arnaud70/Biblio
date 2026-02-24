<?php
// Incluir le header
require VIEWS_PATH . '/layouts/header.php';
?>

<!-- Titre de la page -->
<div style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%); color: white; padding: 3rem 2rem; text-align: center; margin-bottom: 2rem;">
    <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem;">📰 Actualités</h1>
    <p style="font-size: 1.1rem; opacity: 0.9;">Découvrez les dernières actualités de notre bibliothèque</p>
</div>

<!-- Grille des actualités -->
<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 2rem; margin-bottom: 3rem;">
    <?php if (!empty($news)): ?>
        <?php foreach ($news as $article): ?>
            <article style="background: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); overflow: hidden; transition: var(--transition); cursor: pointer;" onmouseover="this.style.boxShadow='0 8px 16px rgba(0,0,0,0.15)'; this.style.transform='translateY(-2px)'" onmouseout="this.style.boxShadow='0 2px 8px rgba(0,0,0,0.1)'; this.style.transform='translateY(0)'">
                <!-- En-tête article -->
                <div style="padding: 1.5rem; border-bottom: 1px solid var(--border-color);">
                    <h2 style="color: var(--primary-color); margin-bottom: 0.5rem; font-size: 1.3rem;">
                        <a href="<?php echo APP_URL; ?>/index.php?page=news-detail&id=<?php echo $article['id']; ?>" style="color: inherit; text-decoration: none; transition: var(--transition);">
                            <?php echo escape($article['title']); ?>
                        </a>
                    </h2>
                    <div style="display: flex; gap: 1rem; font-size: 0.9rem; color: var(--gray);">
                        <span>📅 <?php echo date('d/m/Y', strtotime($article['published_at'])); ?></span>
                        <span>✍️ Biblio Manager</span>
                    </div>
                </div>

                <!-- Contenu article -->
                <div style="padding: 1.5rem;">
                    <p style="color: #555; margin-bottom: 1.5rem; line-height: 1.6;">
                        <?php 
                        $content = strip_tags($article['content']);
                        echo escape(strlen($content) > 150 ? substr($content, 0, 150) . '...' : $content);
                        ?>
                    </p>
                    <a href="<?php echo APP_URL; ?>/index.php?page=news-detail&id=<?php echo $article['id']; ?>" style="display: inline-block; padding: 0.75rem 1.5rem; background: var(--accent-color); color: white; text-decoration: none; border-radius: 4px; transition: var(--transition); font-weight: 500;">
                        Lire la suite →
                    </a>
                </div>
            </article>
        <?php endforeach; ?>
    <?php else: ?>
        <!-- Aucune actualité -->
        <div style="grid-column: 1 / -1; text-align: center; padding: 3rem;">
            <p style="color: var(--gray); font-size: 1.1rem; margin-bottom: 1rem;">📭 Aucune actualité pour le moment</p>
            <p style="color: #999;">Les dernières actualités de notre bibliothèque apparaîtront ici.</p>
        </div>
    <?php endif; ?>
</div>

<!-- Bouton retour au catalogue -->
<div style="text-align: center; margin-bottom: 3rem;">
    <a href="<?php echo APP_URL; ?>/index.php?page=home" style="display: inline-block; padding: 0.75rem 2rem; background: var(--primary-color); color: white; text-decoration: none; border-radius: 4px; transition: var(--transition); font-weight: 500;">
        ← Retour à l'accueil
    </a>
</div>

<?php
// Inclure le footer
require VIEWS_PATH . '/layouts/footer.php';
?>
