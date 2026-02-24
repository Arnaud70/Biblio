<?php // This file is rendered inside the admin layout ?>

<div class="container">
            <!-- Titre -->
            <h1 style="color: #1a365d; margin-bottom: 2rem;">
                ← <a href="<?php echo APP_URL; ?>/index.php?page=admin-reservations" style="color: #3b82f6; text-decoration: none;">Retour</a> | 
                Détails de la Réservation
            </h1>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 2rem;">
                <!-- Informations réservation -->
                <div style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                    <h2 style="color: #1a365d; margin-bottom: 1.5rem;"><i class="bi bi-book"></i> Livre</h2>
                    
                    <div style="margin-bottom: 1.5rem;">
                        <p style="color: #6b7280; font-size: 0.9rem; margin-bottom: 0.5rem;">Titre</p>
                        <h3 style="color: #1a365d; font-size: 1.25rem;">
                            <a href="<?php echo APP_URL; ?>/index.php?page=book-detail&id=<?php echo $reservation['book_id']; ?>" 
                                style="color: #3b82f6; text-decoration: none;">
                                <?php echo escape($reservation['book_title'] ?? 'Sans titre'); ?>
                            </a>
                        </h3>
                    </div>

                    <div style="margin-bottom: 1.5rem;">
                        <p style="color: #6b7280; font-size: 0.9rem; margin-bottom: 0.5rem;">Auteur</p>
                        <p style="color: #1a365d;"><?php echo escape($reservation['author'] ?? 'Inconnu'); ?></p>
                    </div>
                </div>

                <!-- Informations utilisateur -->
                <div style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                    <h2 style="color: #1a365d; margin-bottom: 1.5rem;"><i class="bi bi-person"></i> Utilisateur</h2>
                    
                    <div style="margin-bottom: 1.5rem;">
                        <p style="color: #6b7280; font-size: 0.9rem; margin-bottom: 0.5rem;">Nom</p>
                        <h3 style="color: #1a365d; font-size: 1.25rem;">
                            <a href="<?php echo APP_URL; ?>/index.php?page=admin-user-detail&id=<?php echo $reservation['user_id']; ?>" 
                                style="color: #3b82f6; text-decoration: none;">
                                <?php echo escape($reservation['firstname'] . ' ' . $reservation['lastname']); ?>
                            </a>
                        </h3>
                    </div>

                    <div style="margin-bottom: 1.5rem;">
                        <p style="color: #6b7280; font-size: 0.9rem; margin-bottom: 0.5rem;">Email</p>
                        <p style="color: #1a365d;">
                            <a href="mailto:<?php echo escape($reservation['email']); ?>" style="color: #3b82f6; text-decoration: none;">
                                <?php echo escape($reservation['email']); ?>
                            </a>
                        </p>
                    </div>
                </div>

                <!-- Dates et statut -->
                <div style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                    <h2 style="color: #1a365d; margin-bottom: 1.5rem;"><i class="bi bi-calendar-event"></i> Dates et Statut</h2>
                    
                    <div style="margin-bottom: 1.5rem;">
                        <p style="color: #6b7280; font-size: 0.9rem; margin-bottom: 0.5rem;">Date de début</p>
                        <p style="color: #1a365d; font-weight: 600;"><?php echo formatDate($reservation['start_date']); ?></p>
                    </div>

                    <div style="margin-bottom: 1.5rem;">
                        <p style="color: #6b7280; font-size: 0.9rem; margin-bottom: 0.5rem;">Date de fin</p>
                        <p style="color: #1a365d; font-weight: 600;"><?php echo formatDate($reservation['end_date']); ?></p>
                    </div>

                    <div style="margin-bottom: 1.5rem;">
                        <p style="color: #6b7280; font-size: 0.9rem; margin-bottom: 0.5rem;">Statut</p>
                        <span style="padding: 0.5rem 1rem; background: <?php 
                            $statusBg = [
                                'pending' => '#fef08a',
                                'confirmed' => '#dcfce7',
                                'returned' => '#dbeafe',
                                'rejected' => '#fee2e2'
                            ];
                            echo $statusBg[$reservation['status']] ?? '#e5e7eb';
                        ?>; color: <?php 
                            $statusColor = [
                                'pending' => '#854d0e',
                                'confirmed' => '#166534',
                                'returned' => '#1e40af',
                                'rejected' => '#991b1b'
                            ];
                            echo $statusColor[$reservation['status']] ?? '#1a365d';
                        ?>; border-radius: 4px; font-weight: 600;">
                            <?php echo ucfirst(escape($reservation['status'])); ?>
                        </span>
                    </div>
                </div>

                <!-- Actions -->
                <div style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                    <h2 style="color: #1a365d; margin-bottom: 1.5rem;"><i class="bi bi-gear"></i> Actions</h2>
                    
                    <?php if ($reservation['status'] === 'pending'): ?>
                        <form method="POST" action="<?php echo APP_URL; ?>/index.php?page=admin-reservation-confirm&id=<?php echo $reservation['id']; ?>" style="margin-bottom: 1rem;">
                            <?php generate_csrf_field(); ?>
                            <button type="submit" style="width: 100%; padding: 0.75rem; background: #10b981; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: 600;">
                                <i class="bi bi-check-circle"></i> Confirmer la Réservation
                            </button>
                        </form>

                        <form method="POST" action="<?php echo APP_URL; ?>/index.php?page=admin-reservation-reject&id=<?php echo $reservation['id']; ?>" 
                            onsubmit="return confirm('Êtes-vous sûr de vouloir refuser cette réservation ?');">
                            <?php generate_csrf_field(); ?>
                            <button type="submit" style="width: 100%; padding: 0.75rem; background: #dc2626; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: 600;">
                                <i class="bi bi-x-circle"></i> Refuser la Réservation
                            </button>
                        </form>
                    <?php elseif ($reservation['status'] === 'confirmed'): ?>
                        <form method="POST" action="<?php echo APP_URL; ?>/index.php?page=admin-reservation-return&id=<?php echo $reservation['id']; ?>">
                            <?php generate_csrf_field(); ?>
                            <button type="submit" style="width: 100%; padding: 0.75rem; background: #8b5cf6; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: 600;">
                                <i class="bi bi-box-arrow-in-down"></i> Marquer comme Retourné
                            </button>
                        </form>
                    <?php else: ?>
                        <p style="color: #9ca3af;">Aucune action disponible pour ce statut</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require VIEWS_PATH . '/layouts/footer.php'; ?>
