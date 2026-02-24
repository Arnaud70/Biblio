<?php // This file is rendered inside the admin layout ?>

<div class="container">
            <!-- Titre et bouton -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h1 style="color: #1a365d;">Gestion des Livres</h1>
                <a href="<?php echo APP_URL; ?>/index.php?page=admin-books-create" class="btn btn-secondary">+ Ajouter un Livre</a>
            </div>

            <!-- Messages -->
            <?php if ($message = getFlashMessage('success')): ?>
                <div style="background: #d1fae5; border-left: 4px solid #059669; color: #065f46; padding: 1rem; border-radius: 4px; margin-bottom: 1.5rem;">
                    ✓ <?php echo escape($message); ?>
                </div>
            <?php endif; ?>

            <?php if ($message = getFlashMessage('error')): ?>
                <div style="background: #fee2e2; border-left: 4px solid #dc2626; color: #991b1b; padding: 1rem; border-radius: 4px; margin-bottom: 1.5rem;">
                     <?php echo escape($message); ?>
                </div>
            <?php endif; ?>

            <!-- Tableau des livres -->
            <?php if (!empty($books)): ?>
                <div style="background: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); overflow: hidden;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="border-bottom: 2px solid #e5e7eb; background: #f9fafb;">
                                <th style="text-align: left; padding: 1rem; color: #1a365d; font-weight: 600;">Titre</th>
                                <th style="text-align: left; padding: 1rem; color: #1a365d; font-weight: 600;">Auteur</th>
                                <th style="text-align: left; padding: 1rem; color: #1a365d; font-weight: 600;">Catégorie</th>
                                <th style="text-align: left; padding: 1rem; color: #1a365d; font-weight: 600;">ISBN</th>
                                <th style="text-align: center; padding: 1rem; color: #1a365d; font-weight: 600;">Quantité</th>
                                <th style="text-align: center; padding: 1rem; color: #1a365d; font-weight: 600;">Dispo</th>
                                <th style="text-align: center; padding: 1rem; color: #1a365d; font-weight: 600;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($books as $book): ?>
                                <tr style="border-bottom: 1px solid #e5e7eb; transition: background 0.3s;" onmouseover="this.style.background='#f9fafb'" onmouseout="this.style.background='transparent'">
                                    <td style="padding: 1rem; color: #4b5563;">
                                        <a href="<?php echo APP_URL; ?>/index.php?page=book-detail&id=<?php echo $book['id']; ?>" style="color: #3b82f6; text-decoration: none; font-weight: 500;">
                                            <?php echo escape($book['title']); ?>
                                        </a>
                                    </td>
                                    <td style="padding: 1rem; color: #4b5563;"><?php echo escape($book['author']); ?></td>
                                    <td style="padding: 1rem; color: #4b5563;"><?php echo escape($book['category_name']); ?></td>
                                    <td style="padding: 1rem; color: #4b5563; font-family: monospace; font-size: 0.85rem;"><?php echo escape($book['isbn']); ?></td>
                                    <td style="padding: 1rem; text-align: center; color: #4b5563;"><?php echo $book['quantity']; ?></td>
                                    <td style="padding: 1rem; text-align: center;">
                                        <span style="padding: 0.25rem 0.75rem; border-radius: 4px; background: <?php echo ($book['available_quantity'] > 0) ? '#d1fae5; color: #065f46;' : '#fee2e2; color: #991b1b;'; ?>">
                                            <?php echo $book['available_quantity']; ?>
                                        </span>
                                    </td>
                                    <td style="padding: 1rem; text-align: center;">
                                        <div style="display: flex; gap: 0.5rem; justify-content: center; flex-wrap: wrap;">
                                            <?php if (!empty($book['document'])): ?>
                                                <a href="<?php echo APP_URL; ?>/public/uploads/<?php echo escape($book['document']); ?>" target="_blank" class="btn btn-sm btn-outline"> Lire</a>
                                            <?php endif; ?>
                                            <a href="<?php echo APP_URL; ?>/index.php?page=admin-books-edit&id=<?php echo $book['id']; ?>" class="btn btn-sm btn-outline">Éditer</a>
                                            <a href="<?php echo APP_URL; ?>/index.php?page=admin-books-delete&id=<?php echo $book['id']; ?>" class="btn btn-sm btn-outline" onclick="return confirm('Êtes-vous sûr ?');">Supprimer</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div style="background: white; padding: 3rem 2rem; border-radius: 8px; text-align: center;">
                    <p style="color: #6b7280; margin-bottom: 1rem;">Aucun livre trouvé</p>
                    <a href="<?php echo APP_URL; ?>/index.php?page=admin-books-create" class="btn btn-secondary">Ajouter le premier livre</a>
                </div>
            <?php endif; ?>
        </div>
