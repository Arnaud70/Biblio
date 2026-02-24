<?php
// Inclure le header
require VIEWS_PATH . '/layouts/header.php';

// Récupérer les paramètres de recherche
$searchTerm = isset($_GET['search']) ? escape($_GET['search']) : '';
$category = isset($_GET['category']) ? escape($_GET['category']) : '';
$page = isset($_GET['p']) && is_numeric($_GET['p']) ? intval($_GET['p']) : 1;
$itemsPerPage = 12;
$offset = ($page - 1) * $itemsPerPage;
?>

<div class="container" style="padding: 2rem 0;">
    <!-- Titre de la page -->
    <h1 style="color: #1a365d; margin-bottom: 2rem;"><i class="bi bi-book"></i> Catalogue des Livres</h1>

    <!-- Formulaire de Recherche -->
    <section style="background: white; padding: 2rem; border-radius: 8px; margin-bottom: 2rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <form method="GET" action="<?php echo APP_URL; ?>/index.php" style="display: grid; gap: 1rem;">
            <input type="hidden" name="page" value="catalog">
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                <!-- Recherche par titre/auteur -->
                <div>
                    <label for="search" style="display: block; color: #1a365d; font-weight: 600; margin-bottom: 0.5rem;">Rechercher</label>
                    <input type="text" id="search" name="search" placeholder="Titre ou auteur..." value="<?php echo $searchTerm; ?>" style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px; font-size: 1rem;">
                </div>

                <!-- Filtre catégorie -->
                <div>
                    <label for="category" style="display: block; color: #1a365d; font-weight: 600; margin-bottom: 0.5rem;">Catégorie</label>
                    <select id="category" name="category" style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px; font-size: 1rem;">
                        <option value="">-- Toutes les catégories --</option>
                        <?php if (!empty($categories)): ?>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>" <?php echo ($category == $cat['id']) ? 'selected' : ''; ?>>
                                    <?php echo escape($cat['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <!-- Boutons -->
                <div style="display: flex; gap: 0.5rem; align-items: flex-end;">
                    <button type="submit" class="btn btn-secondary" style="flex: 1;"> Rechercher</button>
                    <a href="<?php echo APP_URL; ?>/index.php?page=catalog" class="btn btn-outline" style="flex: 1; text-align: center;">Réinitialiser</a>
                </div>
            </div>
        </form>
    </section>

    <!-- Résultats -->
    <div style="margin-bottom: 1rem;">
        <p style="color: #6b7280;">
            <?php echo !empty($books) ? count($books) : 0; ?> livre(s) trouvé(s)
            <?php if ($searchTerm): ?> pour "<strong><?php echo $searchTerm; ?></strong>"<?php endif; ?>
        </p>
    </div>

    <!-- Grille de Livres -->
    <?php if (!empty($books)): ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 2rem; margin-bottom: 3rem;">
            <?php foreach ($books as $book): ?>
                <div style="background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: transform 0.3s; transform: none;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                    <!-- Image du livre -->
                    <?php if ($book['cover_image']): ?>
                        <img src="<?php echo APP_URL; ?>/public/uploads/<?php echo escape($book['cover_image']); ?>" alt="<?php echo escape($book['title']); ?>" style="width: 100%; height: 280px; object-fit: cover;">
                    <?php else: ?>
                        <div style="width: 100%; height: 280px; background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%); display: flex; align-items: center; justify-content: center; color: #9ca3af; font-size: 3rem;">📘</div>
                    <?php endif; ?>

                    <!-- Contenu -->
                    <div style="padding: 1.5rem;">
                        <h3 style="font-size: 1rem; color: #1a365d; margin-bottom: 0.5rem; height: 2.5em; overflow: hidden;">
                            <?php echo escape($book['title']); ?>
                        </h3>
                        
                        <p style="color: #6b7280; font-size: 0.9rem; margin-bottom: 0.5rem;">
                            <strong><?php echo escape($book['author']); ?></strong>
                        </p>

                        <p style="color: #3b82f6; font-size: 0.85rem; margin-bottom: 1rem;">
                             <?php echo escape($book['category_name']); ?>
                        </p>

                        <!-- Disponibilité -->
                        <div style="background: <?php echo ($book['available_quantity'] > 0) ? '#d1fae5' : '#fee2e2'; ?>; color: <?php echo ($book['available_quantity'] > 0) ? '#065f46' : '#991b1b'; ?>; padding: 0.5rem; border-radius: 4px; font-size: 0.85rem; text-align: center; margin-bottom: 1rem;">
                            <?php if ($book['available_quantity'] > 0): ?>
                                ✓ <?php echo $book['available_quantity']; ?> exemplaire(s) disponible(s)
                            <?php else: ?>
                                ✗ Actuellement indisponible
                            <?php endif; ?>
                        </div>

                        <!-- Boutons -->
                        <div style="display: grid; gap: 0.5rem;">
                            <a href="<?php echo APP_URL; ?>/index.php?page=book-detail&id=<?php echo $book['id']; ?>" class="btn btn-sm btn-secondary" style="width: 100%; text-align: center; text-decoration: none;">Voir Détails</a>
                            <?php if (!empty($book['document'])): ?>
                                <a href="<?php echo APP_URL; ?>/public/uploads/<?php echo escape($book['document']); ?>" target="_blank" class="btn btn-sm btn-outline" style="width: 100%; text-align: center; text-decoration: none;"><i class="bi bi-file-pdf"></i> Lire</a>
                            <?php endif; ?>
                            <?php if ($book['available_quantity'] > 0 && isLoggedIn()): ?>
                                <a href="<?php echo APP_URL; ?>/index.php?page=book-detail&id=<?php echo $book['id']; ?>#reservation" class="btn btn-sm btn-success" style="width: 100%; text-align: center; text-decoration: none;">Réserver</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <div style="display: flex; justify-content: center; gap: 0.5rem; flex-wrap: wrap; margin-top: 3rem; padding-top: 2rem; border-top: 1px solid #e5e7eb;">
            <?php
            // Nombre total de pages (simplifié - dans un vrai système, il faudrait le total)
            $totalPages = ceil(count($books) / $itemsPerPage);
            
            // Bouton précédent
            if ($page > 1): ?>
                <a href="<?php echo APP_URL; ?>/index.php?page=catalog&search=<?php echo $searchTerm; ?>&category=<?php echo $category; ?>&p=<?php echo $page - 1; ?>" class="btn btn-sm btn-outline">← Précédent</a>
            <?php endif; ?>

            <!-- Numéros de pages -->
            <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                <?php if ($i == $page): ?>
                    <span style="padding: 0.5rem 0.75rem; background: #3b82f6; color: white; border-radius: 4px;"><?php echo $i; ?></span>
                <?php else: ?>
                    <a href="<?php echo APP_URL; ?>/index.php?page=catalog&search=<?php echo $searchTerm; ?>&category=<?php echo $category; ?>&p=<?php echo $i; ?>" class="btn btn-sm btn-outline"><?php echo $i; ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <!-- Bouton suivant -->
            <?php if ($page < $totalPages): ?>
                <a href="<?php echo APP_URL; ?>/index.php?page=catalog&search=<?php echo $searchTerm; ?>&category=<?php echo $category; ?>&p=<?php echo $page + 1; ?>" class="btn btn-sm btn-outline">Suivant →</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <!-- Aucun résultat -->
        <div style="background: #f3f4f6; padding: 3rem 2rem; border-radius: 8px; text-align: center;">
            <p style="color: #6b7280; font-size: 1.1rem;">📭 Aucun livre ne correspond à votre recherche.</p>
            <a href="<?php echo APP_URL; ?>/index.php?page=catalog" class="btn btn-secondary" style="margin-top: 1rem;">Réinitialiser la recherche</a>
        </div>
    <?php endif; ?>
</div>

<?php
// Inclure le footer
require VIEWS_PATH . '/layouts/footer.php';
?>
