<?php
$isEdit = isset($category) && $category;
$pageTitle = $isEdit ? 'Modifier la Catégorie' : 'Nouvelle Catégorie';
// This file is rendered inside the admin layout
?>

<div class="container">
            <!-- Titre -->
            <h1 style="color: #1a365d; margin-bottom: 2rem;">
                ← <a href="<?php echo APP_URL; ?>/index.php?page=admin-categories" style="color: #3b82f6; text-decoration: none;">Retour</a> | 
                <?php echo $pageTitle; ?>
            </h1>

            <!-- Formulaire -->
            <div style="max-width: 600px; background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                <?php 
                    $formAction = $isEdit 
                        ? APP_URL . '/index.php?page=admin-category-edit&id=' . $category['id']
                        : APP_URL . '/index.php?page=admin-category-create';
                ?>
                <form method="POST" action="<?php echo $formAction; ?>">
                    <?php generate_csrf_field(); ?>
                    
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; color: #4b5563; font-weight: 600; margin-bottom: 0.5rem;">
                            Nom de la Catégorie *
                        </label>
                        <input type="text" name="name" required 
                            value="<?php echo isset($category) ? escape($category['name']) : ''; ?>"
                            style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px; box-sizing: border-box;">
                    </div>

                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; color: #4b5563; font-weight: 600; margin-bottom: 0.5rem;">
                            Description
                        </label>
                        <textarea name="description" rows="5"
                            style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px; box-sizing: border-box; font-family: inherit;"><?php echo isset($category) ? escape($category['description'] ?? '') : ''; ?></textarea>
                    </div>

                    <div style="display: flex; gap: 1rem;">
                        <button type="submit" style="flex: 1; padding: 0.75rem; background: #3b82f6; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: 600;">
                            ✓ <?php echo $isEdit ? 'Enregistrer les modifications' : 'Créer la catégorie'; ?>
                        </button>
                        <a href="<?php echo APP_URL; ?>/index.php?page=admin-categories" 
                            style="flex: 1; padding: 0.75rem; background: #e5e7eb; color: #1a365d; text-decoration: none; border-radius: 4px; cursor: pointer; font-weight: 600; text-align: center;">
                            Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
