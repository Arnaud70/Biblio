<?php
// Inclure le header
require VIEWS_PATH . '/layouts/header.php';

// Vérifier si le livre existe
if (empty($book)): ?>
    <div class="container" style="padding: 3rem 2rem; text-align: center;">
        <h2 style="color: #1a365d; margin-bottom: 1rem;">Livre non trouvé</h2>
        <p style="color: #6b7280; margin-bottom: 2rem;">Le livre que vous recherchez n'existe pas.</p>
        <a href="<?php echo APP_URL; ?>/index.php?page=catalog" class="btn btn-secondary">Retour au Catalogue</a>
    </div>
    <?php require VIEWS_PATH . '/layouts/footer.php';
    exit;
endif;
?>

<div class="container" style="padding: 2rem 0;">
    <!-- Navigation breadcrumb -->
    <div style="margin-bottom: 2rem;">
        <a href="<?php echo APP_URL; ?>/index.php?page=catalog" style="color: #3b82f6; text-decoration: none;"> Catalogue</a>
        <span style="color: #d1d5db;"> / </span>
        <span style="color: #6b7280;"><?php echo escape($book['title']); ?></span>
    </div>

    <!-- Contenu principal -->
    <div style="display: grid; grid-template-columns: 300px 1fr; gap: 3rem; margin-bottom: 3rem;">
        <!-- Image et infos rapides -->
        <div>
            <!-- Couverture -->
            <?php if ($book['cover_image']): ?>
                <img src="<?php echo APP_URL; ?>/public/uploads/<?php echo escape($book['cover_image']); ?>" alt="<?php echo escape($book['title']); ?>" style="width: 100%; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); margin-bottom: 1.5rem;">
            <?php else: ?>
                <div style="width: 100%; aspect-ratio: 3/4; background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #9ca3af; font-size: 4rem; margin-bottom: 1.5rem;">📘</div>
            <?php endif; ?>

            <!-- Document (PDF) -->
            <?php if (!empty($book['document'])): ?>
                <div style="margin-top: 1rem;">
                    <p style="font-weight:600; margin-bottom:0.5rem;"> Document disponible</p>
                    <div style="border:1px solid #e5e7eb; border-radius:6px; overflow:hidden;">
                        <iframe src="<?php echo APP_URL; ?>/public/uploads/<?php echo escape($book['document']); ?>" style="width:100%; height:420px; border:0;"></iframe>
                    </div>
                    <div style="display: flex; gap: 0.75rem; margin-top:0.75rem;">
                        <a href="<?php echo APP_URL; ?>/public/uploads/<?php echo escape($book['document']); ?>" target="_blank" class="btn btn-outline"> Lire dans un nouvel onglet</a>
                        <a href="<?php echo APP_URL; ?>/public/uploads/<?php echo escape($book['document']); ?>" download class="btn btn-outline">⬇ Télécharger le document</a>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Disponibilité -->
            <div style="background: <?php echo ($book['available_quantity'] > 0) ? '#d1fae5' : '#fee2e2'; ?>; color: <?php echo ($book['available_quantity'] > 0) ? '#065f46' : '#991b1b'; ?>; padding: 1rem; border-radius: 8px; text-align: center; margin-bottom: 1.5rem;">
                <p style="font-weight: 600; margin-bottom: 0.25rem;">
                    <?php if ($book['available_quantity'] > 0): ?>
                        ✓ En Stock
                    <?php else: ?>
                        ✗ Indisponible
                    <?php endif; ?>
                </p>
                <p style="font-size: 0.9rem;">
                    <?php echo $book['available_quantity']; ?>/<?php echo $book['quantity']; ?> exemplaire(s)
                </p>
            </div>

            <!-- ISBN -->
            <?php if ($book['isbn']): ?>
                <div style="background: #f3f4f6; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
                    <p style="color: #6b7280; font-size: 0.85rem; margin-bottom: 0.25rem;">ISBN</p>
                    <p style="color: #1a365d; font-weight: 600; font-family: monospace;"><?php echo escape($book['isbn']); ?></p>
                </div>
            <?php endif; ?>

            <!-- Catégorie -->
            <a href="<?php echo APP_URL; ?>/index.php?page=catalog&category=<?php echo $book['category_id']; ?>" style="display: block; background: #3b82f6; color: white; padding: 0.75rem; border-radius: 8px; text-align: center; text-decoration: none; margin-bottom: 1.5rem;">
                 <?php echo escape($book['category_name']); ?>
            </a>

            <!-- Bouton Lire -->
            <?php if (!empty($book['document'])): ?>
                <a href="<?php echo APP_URL; ?>/public/uploads/<?php echo escape($book['document']); ?>" target="_blank" class="btn btn-outline" style="width: 100%; text-align: center; margin-bottom: 0.5rem;">📖 Lire le Livre</a>
            <?php endif; ?>

            <!-- Bouton de réservation -->
            <?php if ($book['available_quantity'] > 0): ?>
                <?php if (isLoggedIn()): ?>
                    <a href="#reservation" class="btn btn-secondary" style="width: 100%; text-align: center;">Réserver Maintenant</a>
                <?php else: ?>
                    <a href="<?php echo APP_URL; ?>/index.php?page=login" class="btn btn-secondary" style="width: 100%; text-align: center;">Se Connecter pour Réserver</a>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <!-- Détails du livre -->
        <div>
            <!-- Titre -->
            <h1 style="color: #1a365d; margin-bottom: 0.5rem;"><?php echo escape($book['title']); ?></h1>

            <!-- Auteur -->
            <h2 style="color: #6b7280; font-size: 1.3rem; font-weight: normal; margin-bottom: 2rem;">by <?php echo escape($book['author']); ?></h2>

            <!-- Description -->
            <section style="margin-bottom: 2rem;">
                <h3 style="color: #1a365d; font-size: 1.1rem; margin-bottom: 1rem;"> Description</h3>
                <div style="color: #4b5563; line-height: 1.6;">
                    <?php if ($book['description']): ?>
                        <?php echo nl2br(escape($book['description'])); ?>
                    <?php else: ?>
                        <p style="color: #9ca3af; font-style: italic;">Aucune description disponible.</p>
                    <?php endif; ?>
                </div>
            </section>

            <!-- Informations supplémentaires -->
            <section style="background: #f9fafb; padding: 1.5rem; border-radius: 8px;">
                <h3 style="color: #1a365d; font-size: 1.1rem; margin-bottom: 1rem;"> Informations</h3>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem;">
                    <div>
                        <p style="color: #6b7280; font-size: 0.9rem; margin-bottom: 0.25rem;">Titre</p>
                        <p style="color: #1a365d; font-weight: 600;"><?php echo escape($book['title']); ?></p>
                    </div>
                    <div>
                        <p style="color: #6b7280; font-size: 0.9rem; margin-bottom: 0.25rem;">Auteur</p>
                        <p style="color: #1a365d; font-weight: 600;"><?php echo escape($book['author']); ?></p>
                    </div>
                    <div>
                        <p style="color: #6b7280; font-size: 0.9rem; margin-bottom: 0.25rem;">Catégorie</p>
                        <p style="color: #1a365d; font-weight: 600;"><?php echo escape($book['category_name']); ?></p>
                    </div>
                    <div>
                        <p style="color: #6b7280; font-size: 0.9rem; margin-bottom: 0.25rem;">Statut</p>
                        <p style="color: #1a365d; font-weight: 600;">
                            <?php echo ucfirst($book['status']); ?>
                        </p>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <!-- Formulaire de réservation -->
    <?php if ($book['available_quantity'] > 0 && isLoggedIn()): ?>
    <section id="reservation" style="background: white; padding: 2rem; border-radius: 8px; border: 2px solid #3b82f6; margin-bottom: 3rem;">
        <h2 style="color: #1a365d; margin-bottom: 1.5rem;"> Réserver ce livre</h2>

        <form method="POST" action="<?php echo APP_URL; ?>/index.php?page=book" style="display: grid; gap: 1rem;">
            <input type="hidden" name="action" value="reserve">
            <input type="hidden" name="book_id" value="<?php echo $book['id']; ?>">
            <?php generate_csrf_field(); ?>

            <!-- Dates -->
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
                <div>
                    <label for="start_date" style="display: block; color: #1a365d; font-weight: 600; margin-bottom: 0.5rem;">Date de début *</label>
                    <input type="date" id="start_date" name="start_date" required style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px; font-size: 1rem;" value="<?php echo date('Y-m-d'); ?>">
                </div>
                <div>
                    <label for="end_date" style="display: block; color: #1a365d; font-weight: 600; margin-bottom: 0.5rem;">Date de fin *</label>
                    <input type="date" id="end_date" name="end_date" required style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px; font-size: 1rem;" value="<?php echo date('Y-m-d', strtotime('+14 days')); ?>">
                </div>
            </div>

            <!-- Remarques -->
            <div>
                <label for="notes" style="display: block; color: #1a365d; font-weight: 600; margin-bottom: 0.5rem;">Remarques (optionnel)</label>
                <textarea id="notes" name="notes" rows="3" placeholder="Ajouter des remarques sur votre réservation..." style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px; font-size: 1rem; font-family: inherit;"></textarea>
            </div>

            <!-- Boutons -->
            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-success" style="flex: 1;">✓ Confirmer la Réservation</button>
                <a href="<?php echo APP_URL; ?>/index.php?page=catalog" class="btn btn-outline" style="flex: 1; text-align: center;">Annuler</a>
            </div>
        </form>
    </section>
    <?php endif; ?>

    <!-- Livres similaires -->
    <?php if (!empty($similarBooks)): ?>
    <section>
        <h2 style="color: #1a365d; margin-bottom: 2rem;"> Livres de la même catégorie</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 2rem;">
            <?php foreach ($similarBooks as $similar): ?>
                <div style="background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: transform 0.3s; transform: none;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                    <a href="<?php echo APP_URL; ?>/index.php?page=book-detail&id=<?php echo $similar['id']; ?>" style="text-decoration: none;">
                        <?php if ($similar['cover_image']): ?>
                            <img src="<?php echo APP_URL; ?>/public/uploads/<?php echo escape($similar['cover_image']); ?>" alt="<?php echo escape($similar['title']); ?>" style="width: 100%; height: 280px; object-fit: cover;">
                        <?php else: ?>
                            <div style="width: 100%; height: 280px; background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%); display: flex; align-items: center; justify-content: center; color: #9ca3af; font-size: 3rem;">📘</div>
                        <?php endif; ?>
                    </a>
                    <div style="padding: 1rem;">
                        <h3 style="font-size: 0.9rem; color: #1a365d; margin-bottom: 0.5rem;"><a href="<?php echo APP_URL; ?>/index.php?page=book-detail&id=<?php echo $similar['id']; ?>" style="text-decoration: none; color: inherit;"><?php echo escape($similar['title']); ?></a></h3>
                        <p style="color: #6b7280; font-size: 0.85rem; margin-bottom: 0.75rem;"><?php echo escape($similar['author']); ?></p>
                        <div style="display: grid; gap: 0.5rem;">
                            <a href="<?php echo APP_URL; ?>/index.php?page=book-detail&id=<?php echo $similar['id']; ?>" class="btn btn-sm btn-secondary" style="text-align: center; text-decoration: none;">Voir Détails</a>
                            <?php if (!empty($similar['document'])): ?>
                                <a href="<?php echo APP_URL; ?>/public/uploads/<?php echo escape($similar['document']); ?>" target="_blank" class="btn btn-sm btn-outline" style="text-align: center; text-decoration: none;">📖 Lire</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>
</div>

<?php
// Inclure le footer
require VIEWS_PATH . '/layouts/footer.php';
?>
