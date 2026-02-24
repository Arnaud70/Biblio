<?php
// This file is rendered inside the admin layout

// Déterminer s'il s'agit d'une création ou d'une édition
$isEdit = !empty($book);
$pageTitle = $isEdit ? 'Éditer le Livre' : 'Ajouter un Livre';
?>

<div class="container">
            <!-- Titre et navigation -->
            <div style="margin-bottom: 2rem;">
                <a href="<?php echo APP_URL; ?>/index.php?page=admin-books" style="color: #3b82f6; text-decoration: none;">← Retour aux Livres</a>
                <h1 style="color: #1a365d; margin-top: 1rem;"><?php echo $pageTitle; ?></h1>
            </div>

            <!-- Messages -->
            <?php if (!empty($error)): ?>
                <div style="background: #fee2e2; border-left: 4px solid #dc2626; color: #991b1b; padding: 1rem; border-radius: 4px; margin-bottom: 1.5rem;">
                    ❌ <?php echo escape($error); ?>
                </div>
            <?php endif; ?>

            <!-- Formulaire -->
            <div style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); max-width: 800px;">
                <?php 
                    $formAction = $isEdit 
                        ? APP_URL . '/index.php?page=admin-books-update&id=' . $book['id']
                        : APP_URL . '/index.php?page=admin-books-store';
                ?>
                <form method="POST" action="<?php echo $formAction; ?>" enctype="multipart/form-data" style="display: grid; gap: 1.5rem;">
                    <?php generate_csrf_field(); ?>

                    <!-- Titre -->
                    <div>
                        <label for="title" style="display: block; color: #1a365d; font-weight: 600; margin-bottom: 0.5rem;">Titre *</label>
                        <input type="text" id="title" name="title" required value="<?php echo $isEdit ? escape($book['title']) : ''; ?>" style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px; font-size: 1rem; box-sizing: border-box;">
                    </div>

                    <!-- Auteur -->
                    <div>
                        <label for="author" style="display: block; color: #1a365d; font-weight: 600; margin-bottom: 0.5rem;">Auteur *</label>
                        <input type="text" id="author" name="author" required value="<?php echo $isEdit ? escape($book['author']) : ''; ?>" style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px; font-size: 1rem; box-sizing: border-box;">
                    </div>

                    <!-- ISBN -->
                    <div>
                        <label for="isbn" style="display: block; color: #1a365d; font-weight: 600; margin-bottom: 0.5rem;">ISBN *</label>
                        <input type="text" id="isbn" name="isbn" required value="<?php echo $isEdit ? escape($book['isbn']) : ''; ?>" style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px; font-size: 1rem; box-sizing: border-box;">
                    </div>

                    <!-- Catégorie -->
                    <div>
                        <label for="category_id" style="display: block; color: #1a365d; font-weight: 600; margin-bottom: 0.5rem;">Catégorie *</label>
                        <select id="category_id" name="category_id" required style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px; font-size: 1rem; box-sizing: border-box;">
                            <option value="">-- Sélectionner --</option>
                            <?php if (!empty($categories)): ?>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>" <?php echo ($isEdit && $book['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                        <?php echo escape($cat['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" style="display: block; color: #1a365d; font-weight: 600; margin-bottom: 0.5rem;">Description</label>
                        <textarea id="description" name="description" rows="5" style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px; font-size: 1rem; font-family: inherit; box-sizing: border-box;"><?php echo $isEdit ? escape($book['description']) : ''; ?></textarea>
                    </div>

                    <!-- Quantité Totale -->
                    <div>
                        <label for="quantity" style="display: block; color: #1a365d; font-weight: 600; margin-bottom: 0.5rem;">Quantité Totale *</label>
                        <input type="number" id="quantity" name="quantity" required min="1" value="<?php echo $isEdit ? $book['quantity'] : '1'; ?>" style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px; font-size: 1rem; box-sizing: border-box;">
                    </div>

                    <!-- Quantité Disponible (seulement en édition) -->
                    <?php if ($isEdit): ?>
                    <div>
                        <label for="available_quantity" style="display: block; color: #1a365d; font-weight: 600; margin-bottom: 0.5rem;">Quantité Disponible *</label>
                        <input type="number" id="available_quantity" name="available_quantity" required min="0" value="<?php echo $book['available_quantity']; ?>" style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px; font-size: 1rem; box-sizing: border-box;">
                    </div>
                    <?php endif; ?>

                    <!-- Statut -->
                    <div>
                        <label for="status" style="display: block; color: #1a365d; font-weight: 600; margin-bottom: 0.5rem;">Statut *</label>
                        <select id="status" name="status" required style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px; font-size: 1rem; box-sizing: border-box;">
                            <option value="available" <?php echo (!$isEdit || $book['status'] === 'available') ? 'selected' : ''; ?>>Disponible</option>
                            <option value="archived" <?php echo ($isEdit && $book['status'] === 'archived') ? 'selected' : ''; ?>>Archivé</option>
                        </select>
                    </div>

                    <!-- Image de couverture -->
                    <div>
                        <label for="cover_image" style="display: block; color: #1a365d; font-weight: 600; margin-bottom: 0.5rem;">Image de Couverture</label>
                        <input type="file" id="cover_image" name="cover_image" accept="image/*" style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px; font-size: 1rem; box-sizing: border-box;">
                        <p style="color: #9ca3af; font-size: 0.85rem; margin-top: 0.25rem;">Formats acceptés: JPG, PNG, WebP (max 5MB)</p>
                        <?php if ($isEdit && $book['cover_image']): ?>
                            <img src="<?php echo APP_URL; ?>/public/uploads/<?php echo escape($book['cover_image']); ?>" alt="Couverture actuelle" style="margin-top: 1rem; max-width: 200px; border-radius: 4px;">
                        <?php endif; ?>
                    </div>

                    <!-- Document (PDF) -->
                    <div>
                        <label for="document" style="display: block; color: #1a365d; font-weight: 600; margin-bottom: 0.5rem;">Document (PDF)</label>
                        <input type="file" id="document" name="document" accept="application/pdf" style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px; font-size: 1rem; box-sizing: border-box;">
                        <p style="color: #9ca3af; font-size: 0.85rem; margin-top: 0.25rem;">Format PDF (max 10MB)</p>
                        <?php if ($isEdit && !empty($book['document'])): ?>
                            <div style="margin-top: 1rem;">
                                <a href="<?php echo APP_URL; ?>/public/uploads/<?php echo escape($book['document']); ?>" target="_blank" class="btn btn-outline">Voir le document</a>
                                <a href="<?php echo APP_URL; ?>/public/uploads/<?php echo escape($book['document']); ?>" download class="btn btn-outline" style="margin-left:0.5rem;">Télécharger</a>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Boutons -->
                    <div style="display: flex; gap: 1rem;">
                        <button type="submit" class="btn btn-secondary">
                            <?php echo $isEdit ? '💾 Enregistrer les modifications' : '➕ Ajouter le Livre'; ?>
                        </button>
                        <a href="<?php echo APP_URL; ?>/index.php?page=admin-books" class="btn btn-outline">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
