<?php
// Incluir le header
require VIEWS_PATH . '/layouts/header.php';
?>

<!-- Article détail -->
<?php if ($news): ?>
    <!-- Titre et rétro-action -->
    <div style="margin-bottom: 2rem;">
        <a href="<?php echo APP_URL; ?>/index.php?page=news" style="display: inline-flex; align-items: center; color: var(--accent-color); text-decoration: none; font-weight: 500; transition: var(--transition);">
            ← Retour aux actualités
        </a>
    </div>

    <!-- Article -->
    <article style="background: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); overflow: hidden; margin-bottom: 3rem;">
        <!-- En-tête -->
        <div style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%); color: white; padding: 3rem 2rem; text-align: center;">
            <h1 style="font-size: 2rem; margin-bottom: 1rem;">
                <?php echo escape($news['title']); ?>
            </h1>
            <div style="display: flex; justify-content: center; gap: 2rem; font-size: 0.95rem; opacity: 0.9;">
                <span>📅 <?php echo date('d/m/Y à H:i', strtotime($news['published_at'])); ?></span>
                <span>✍️ Biblio Manager</span>
                <span class="badge" style="background: rgba(255,255,255,0.2); padding: 0.25rem 0.75rem; border-radius: 20px;">
                    <?php echo ucfirst($news['status']); ?>
                </span>
            </div>
        </div>

        <!-- Contenu -->
        <div style="padding: 3rem 2rem; line-height: 1.8; color: #333;">
            <div style="max-width: 800px; margin: 0 auto;">
                <?php 
                // Afficher le contenu HTML (il peut contenir des balises)
                echo nl2br(escape($news['content']));
                ?>
            </div>
        </div>

        <!-- Pied de page article -->
        <div style="background: var(--light-gray); padding: 1.5rem 2rem; border-top: 1px solid var(--border-color); color: var(--gray); font-size: 0.9rem;">
            <div style="max-width: 800px; margin: 0 auto;">
                <strong>Dernière mise à jour :</strong> <?php echo date('d/m/Y à H:i', strtotime($news['updated_at'])); ?>
            </div>
        </div>
    </article>

    <!-- Actions -->
    <div style="text-align: center; margin-bottom: 3rem;">
        <a href="<?php echo APP_URL; ?>/index.php?page=news" style="display: inline-block; padding: 0.75rem 2rem; background: var(--primary-color); color: white; text-decoration: none; border-radius: 4px; transition: var(--transition); font-weight: 500; margin-right: 1rem;">
            ← Retour aux actualités
        </a>
        <a href="<?php echo APP_URL; ?>/index.php?page=home" style="display: inline-block; padding: 0.75rem 2rem; background: var(--accent-color); color: white; text-decoration: none; border-radius: 4px; transition: var(--transition); font-weight: 500;">
            Accueil →
        </a>
    </div>

<?php else: ?>
    <!-- Article non trouvé -->
    <div style="background: #fee2e2; border: 1px solid #fca5a5; border-radius: 8px; padding: 2rem; text-align: center; margin-bottom: 2rem;">
        <h2 style="color: #991b1b; margin-bottom: 0.5rem;">❌ Actualité non trouvée</h2>
        <p style="color: #7f1d1d; margin-bottom: 1rem;">L'article demandé n'existe pas ou a été supprimé.</p>
        <a href="<?php echo APP_URL; ?>/index.php?page=news" style="display: inline-block; padding: 0.75rem 1.5rem; background: #991b1b; color: white; text-decoration: none; border-radius: 4px; transition: var(--transition);">
            Retour aux actualités
        </a>
    </div>
<?php endif; ?>

<?php
// Inclure le footer
require VIEWS_PATH . '/layouts/footer.php';
?>
