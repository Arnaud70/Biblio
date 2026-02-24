<?php
// This file is rendered inside the admin layout
?>

<h1 style="color: var(--text-primary); margin-bottom: 2rem; font-size: 2rem;"> Gestion des Réservations</h1>

            <!-- Filtres -->
            <div style="background: white; padding: 1.5rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); margin-bottom: 2rem; display: flex; gap: 1rem; flex-wrap: wrap;">
                <a href="<?php echo APP_URL; ?>/index.php?page=admin-reservations" 
                    style="padding: 0.75rem 1.5rem; background: <?php echo !isset($_GET['status']) ? '#3b82f6' : '#e5e7eb'; ?>; color: <?php echo !isset($_GET['status']) ? 'white' : '#1a365d'; ?>; text-decoration: none; border-radius: 4px;">Toutes</a>
                <a href="<?php echo APP_URL; ?>/index.php?page=admin-reservations&status=pending" 
                    style="padding: 0.75rem 1.5rem; background: <?php echo (isset($_GET['status']) && $_GET['status'] === 'pending') ? '#f59e0b' : '#e5e7eb'; ?>; color: <?php echo (isset($_GET['status']) && $_GET['status'] === 'pending') ? 'white' : '#1a365d'; ?>; text-decoration: none; border-radius: 4px;">En Attente</a>
                <a href="<?php echo APP_URL; ?>/index.php?page=admin-reservations&status=confirmed" 
                    style="padding: 0.75rem 1.5rem; background: <?php echo (isset($_GET['status']) && $_GET['status'] === 'confirmed') ? '#10b981' : '#e5e7eb'; ?>; color: <?php echo (isset($_GET['status']) && $_GET['status'] === 'confirmed') ? 'white' : '#1a365d'; ?>; text-decoration: none; border-radius: 4px;">Confirmées</a>
                <a href="<?php echo APP_URL; ?>/index.php?page=admin-reservations&status=returned" 
                    style="padding: 0.75rem 1.5rem; background: <?php echo (isset($_GET['status']) && $_GET['status'] === 'returned') ? '#8b5cf6' : '#e5e7eb'; ?>; color: <?php echo (isset($_GET['status']) && $_GET['status'] === 'returned') ? 'white' : '#1a365d'; ?>; text-decoration: none; border-radius: 4px;">Retournées</a>
            </div>

            <!-- Tableau réservations -->
            <div style="background: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); overflow-x: auto;">
                <?php if (!empty($reservations)): ?>
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #f3f4f6; border-bottom: 1px solid #e5e7eb;">
                                <th style="padding: 1rem; text-align: left; color: #1a365d; font-weight: 600;">Livre</th>
                                <th style="padding: 1rem; text-align: left; color: #1a365d; font-weight: 600;">Utilisateur</th>
                                <th style="padding: 1rem; text-align: left; color: #1a365d; font-weight: 600;">Dates</th>
                                <th style="padding: 1rem; text-align: left; color: #1a365d; font-weight: 600;">Statut</th>
                                <th style="padding: 1rem; text-align: center; color: #1a365d; font-weight: 600;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reservations as $res): ?>
                                <tr style="border-bottom: 1px solid #e5e7eb;">
                                    <td style="padding: 1rem;">
                                        <a href="<?php echo APP_URL; ?>/index.php?page=book-detail&id=<?php echo $res['book_id']; ?>" 
                                            style="color: #3b82f6; text-decoration: none;">
                                            <?php echo escape($res['book_title'] ?? 'Sans titre'); ?>
                                        </a>
                                    </td>
                                    <td style="padding: 1rem;">
                                        <a href="<?php echo APP_URL; ?>/index.php?page=admin-user-detail&id=<?php echo $res['user_id']; ?>" 
                                            style="color: #3b82f6; text-decoration: none;">
                                            <?php echo escape($res['firstname'] . ' ' . $res['lastname']); ?>
                                        </a>
                                    </td>
                                    <td style="padding: 1rem; font-size: 0.875rem;">
                                        <div><?php echo formatDate($res['start_date']); ?></div>
                                        <div style="color: #9ca3af;">à <?php echo formatDate($res['end_date']); ?></div>
                                    </td>
                                    <td style="padding: 1rem;">
                                        <span style="padding: 0.25rem 0.75rem; background: 
                                            <?php 
                                            $statusBg = [
                                                'pending' => '#fef08a',
                                                'confirmed' => '#dcfce7',
                                                'returned' => '#dbeafe',
                                                'rejected' => '#fee2e2'
                                            ];
                                            echo $statusBg[$res['status']] ?? '#e5e7eb';
                                            ?>; 
                                            color: 
                                            <?php 
                                            $statusColor = [
                                                'pending' => '#854d0e',
                                                'confirmed' => '#166534',
                                                'returned' => '#1e40af',
                                                'rejected' => '#991b1b'
                                            ];
                                            echo $statusColor[$res['status']] ?? '#1a365d';
                                            ?>; 
                                            border-radius: 4px; font-size: 0.875rem;">
                                            <?php echo ucfirst(escape($res['status'])); ?>
                                        </span>
                                    </td>
                                    <td style="padding: 1rem; text-align: center;">
                                        <a href="<?php echo APP_URL; ?>/index.php?page=admin-reservation-detail&id=<?php echo $res['id']; ?>" 
                                            style="color: #3b82f6; text-decoration: none;">Détails</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div style="padding: 2rem; text-align: center; color: #9ca3af;">
                        Aucune réservation trouvée
                    </div>
                <?php endif; ?>
            </div>

