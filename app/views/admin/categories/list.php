<?php // This file is rendered inside the admin layout ?>

<div class="container">
            <!-- Titre -->
            <h1 style="color: #1a365d; margin-bottom: 2rem;"> Gestion des Catégories</h1>

            <!-- Bouton ajouter -->
            <div style="margin-bottom: 2rem;">
                <a href="<?php echo APP_URL; ?>/index.php?page=admin-category-create" 
                    style="display: inline-block; padding: 0.75rem 1.5rem; background: #3b82f6; color: white; text-decoration: none; border-radius: 4px; font-weight: 600;">
                     Nouvelle Catégorie
                </a>
            </div>

            <!-- Tableau catégories -->
            <div style="background: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); overflow-x: auto;">
                <?php if (!empty($categories)): ?>
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #f3f4f6; border-bottom: 1px solid #e5e7eb;">
                                <th style="padding: 1rem; text-align: left; color: #1a365d; font-weight: 600;">Nom</th>
                                <th style="padding: 1rem; text-align: left; color: #1a365d; font-weight: 600;">Description</th>
                                <th style="padding: 1rem; text-align: center; color: #1a365d; font-weight: 600;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categories as $category): ?>
                                <tr style="border-bottom: 1px solid #e5e7eb;">
                                    <td style="padding: 1rem; font-weight: 600; color: #1a365d;">
                                        <?php echo escape($category['name']); ?>
                                    </td>
                                    <td style="padding: 1rem; color: #4b5563;">
                                        <?php echo escape(substr($category['description'] ?? '', 0, 100)); ?>
                                    </td>
                                    <td style="padding: 1rem; text-align: center;">
                                        <a href="<?php echo APP_URL; ?>/index.php?page=admin-category-edit&id=<?php echo $category['id']; ?>" 
                                            style="color: #3b82f6; text-decoration: none; margin-right: 1rem;"> Modifier</a>
                                        <form method="POST" action="<?php echo APP_URL; ?>/index.php?page=admin-category-delete&id=<?php echo $category['id']; ?>" 
                                            style="display: inline;" onsubmit="return confirm('Êtes-vous sûr ?');">
                                            <?php generate_csrf_field(); ?>
                                            <button type="submit" style="color: #dc2626; text-decoration: none; background: none; border: none; cursor: pointer;"> Supprimer</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div style="padding: 2rem; text-align: center; color: #9ca3af;">
                        Aucune catégorie trouvée
                    </div>
                <?php endif; ?>
            </div>
        </div>
