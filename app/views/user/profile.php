<?php
// Inclure le header
require VIEWS_PATH . '/layouts/header.php';

// Si l'utilisateur n'est pas connecté, le rediriger
if (!isLoggedIn()) {
    redirectWithMessage('/index.php?page=login', 'Vous devez être connecté pour accéder à cette page', 'warning');
}

// Vérifier que la variable $user existe et contient les données
if (!isset($user) || !is_array($user)) {
    redirectWithMessage('/index.php?page=login', 'Erreur d\'accès au profil', 'danger');
}
?>


<div class="container" style="padding: 2rem 0;">
    <!-- Titre -->
    <div style="margin-bottom: 2rem;">
        <h1 style="color: #1a365d; margin-bottom: 1rem;"><i class="bi bi-person-circle"></i> Mon Profil</h1>
        <div style="display: flex; gap: 1rem;">
            <a href="#profile-info" style="padding: 0.5rem 1rem; border-radius: 4px; background: #3b82f6; color: white; text-decoration: none;">Mon Compte</a>
            <a href="#security" style="padding: 0.5rem 1rem; border-radius: 4px; background: #e5e7eb; color: #1a365d; text-decoration: none;">Sécurité</a>
            <a href="#reservations" style="padding: 0.5rem 1rem; border-radius: 4px; background: #e5e7eb; color: #1a365d; text-decoration: none;">Mes Réservations</a>
        </div>
    </div>

    <!-- Messages -->
    <?php if ($message = getFlashMessage('success')): ?>
        <div style="background: #d1fae5; border-left: 4px solid #059669; color: #065f46; padding: 1rem; border-radius: 4px; margin-bottom: 1.5rem;">
            <i class="bi bi-check-circle-fill"></i> <?php echo escape($message); ?>
        </div>
    <?php endif; ?>

    <?php if ($message = getFlashMessage('error')): ?>
        <div style="background: #fee2e2; border-left: 4px solid #dc2626; color: #991b1b; padding: 1rem; border-radius: 4px; margin-bottom: 1.5rem;">
            <i class="bi bi-exclamation-circle-fill"></i> <?php echo escape($message); ?>
        </div>
    <?php endif; ?>

    <!-- Grille de contenu -->
    <div style="display: grid; grid-template-columns: 300px 1fr; gap: 2rem; margin-bottom: 3rem;">
        <!-- Sidebar -->
        <div style="background: white; padding: 1.5rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); height: fit-content;">
            <!-- Avatar -->
            <div style="text-align: center; margin-bottom: 1.5rem;">
                <div style="width: 100px; height: 100px; background: linear-gradient(135deg, #3b82f6 0%, #1a365d 100%); border-radius: 50%; margin: 0 auto 1rem; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem;"><i class="bi bi-person-fill"></i></div>
                <h2 style="color: #1a365d; font-size: 1.1rem; margin-bottom: 0.5rem;"><?php echo escape($user['firstname'] . ' ' . $user['lastname']); ?></h2>
                <p style="color: #6b7280; font-size: 0.9rem;"><?php echo escape($user['email']); ?></p>
            </div>

            <!-- Statut -->
            <div style="background: #f9fafb; padding: 1rem; border-radius: 4px; margin-bottom: 1rem;">
                <p style="color: #6b7280; font-size: 0.85rem; margin-bottom: 0.25rem;">Statut</p>
                <p style="color: #1a365d; font-weight: 600;">
                    <?php 
                    $statut = $user['status'] ?? 'active';
                    $statut_icon = $statut === 'active' ? '<i class="bi bi-check-circle-fill"></i>' : '<i class="bi bi-exclamation-triangle-fill"></i>';
                    echo $statut_icon . ' ' . ($statut === 'active' ? 'Actif' : ucfirst($statut));
                    ?>
                </p>
            </div>

            <!-- Rôle -->
            <div style="background: #f9fafb; padding: 1rem; border-radius: 4px; margin-bottom: 1rem;">
                <p style="color: #6b7280; font-size: 0.85rem; margin-bottom: 0.25rem;">Rôle</p>
                <p style="color: #1a365d; font-weight: 600;">
                    <?php echo ucfirst($user['role'] ?? 'user'); ?>
                    <?php if (($user['role'] ?? 'user') === 'admin'): ?>
                        <a href="<?php echo APP_URL; ?>/index.php?page=admin-dashboard" style="margin-left: 0.5rem; color: #3b82f6;">Dashboard →</a>
                    <?php endif; ?>
                </p>
            </div>

            <!-- Bouton déconnexion -->
            <a href="<?php echo APP_URL; ?>/index.php?page=logout" class="btn btn-outline" style="width: 100%; text-align: center;">Se Déconnecter</a>
        </div>

        <!-- Contenu principal -->
        <div>
            <!-- Section Informations personnelles -->
            <section id="profile-info" style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 2rem;">
                <h2 style="color: #1a365d; margin-bottom: 1.5rem;"> Informations Personnelles</h2>

                <form method="POST" action="<?php echo APP_URL; ?>/index.php?page=profile" style="display: grid; gap: 1rem;">
                    <?php echo generate_csrf_field(); ?>
                    <input type="hidden" name="action" value="update_profile">

                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem;">
                        <!-- Prénom -->
                        <div>
                            <label for="firstname" style="display: block; color: #1a365d; font-weight: 600; margin-bottom: 0.5rem;">Prénom</label>
                            <input type="text" id="firstname" name="firstname" value="<?php echo escape($user['firstname']); ?>" style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px; font-size: 1rem; box-sizing: border-box;">
                        </div>

                        <!-- Nom -->
                        <div>
                            <label for="lastname" style="display: block; color: #1a365d; font-weight: 600; margin-bottom: 0.5rem;">Nom</label>
                            <input type="text" id="lastname" name="lastname" value="<?php echo escape($user['lastname']); ?>" style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px; font-size: 1rem; box-sizing: border-box;">
                        </div>
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" style="display: block; color: #1a365d; font-weight: 600; margin-bottom: 0.5rem;">Email</label>
                        <input type="email" id="email" name="email" value="<?php echo escape($user['email']); ?>" style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px; font-size: 1rem; box-sizing: border-box;">
                    </div>

                    <!-- Bouton -->
                    <button type="submit" class="btn btn-secondary" style="width: fit-content;"> Enregistrer les modifications</button>
                </form>
            </section>

            <!-- Section Sécurité -->
            <section id="security" style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 2rem;">
                <h2 style="color: #1a365d; margin-bottom: 1.5rem;">Sécurité</h2>

                <form method="POST" action="<?php echo APP_URL; ?>/index.php?page=profile" style="display: grid; gap: 1rem;">
                    <?php echo generate_csrf_field(); ?>
                    <input type="hidden" name="action" value="change_password">

                    <!-- Mot de passe actuel -->
                    <div>
                        <label for="current_password" style="display: block; color: #1a365d; font-weight: 600; margin-bottom: 0.5rem;">Mot de passe actuel *</label>
                        <input type="password" id="current_password" name="current_password" required placeholder="••••••••••" style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px; font-size: 1rem; box-sizing: border-box;">
                    </div>

                    <!-- Nouveau mot de passe -->
                    <div>
                        <label for="new_password" style="display: block; color: #1a365d; font-weight: 600; margin-bottom: 0.5rem;">Nouveau mot de passe *</label>
                        <input type="password" id="new_password" name="new_password" required placeholder="••••••••••" minlength="6" style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px; font-size: 1rem; box-sizing: border-box;">
                        <p style="color: #9ca3af; font-size: 0.85rem; margin-top: 0.25rem;">Minimum 6 caractères</p>
                    </div>

                    <!-- Confirmation -->
                    <div>
                        <label for="new_password_confirm" style="display: block; color: #1a365d; font-weight: 600; margin-bottom: 0.5rem;">Confirmer le nouveau mot de passe *</label>
                        <input type="password" id="new_password_confirm" name="new_password_confirm" required placeholder="••••••••••" minlength="6" style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px; font-size: 1rem; box-sizing: border-box;">
                    </div>

                    <!-- Bouton -->
                    <button type="submit" class="btn btn-secondary" style="width: fit-content;"> Changer le mot de passe</button>
                </form>
            </section>

            <!-- Section Mes Réservations -->
            <section id="reservations" style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                <h2 style="color: #1a365d; margin-bottom: 1.5rem;"> Mes Réservations</h2>

                <?php if (!empty($reservations)): ?>
                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr style="border-bottom: 2px solid #e5e7eb;">
                                    <th style="text-align: left; padding: 1rem; color: #1a365d; font-weight: 600;">Livre</th>
                                    <th style="text-align: left; padding: 1rem; color: #1a365d; font-weight: 600;">Auteur</th>
                                    <th style="text-align: left; padding: 1rem; color: #1a365d; font-weight: 600;">Dates</th>
                                    <th style="text-align: left; padding: 1rem; color: #1a365d; font-weight: 600;">Statut</th>
                                    <th style="text-align: left; padding: 1rem; color: #1a365d; font-weight: 600;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($reservations as $res): 
                                    $endDate = strtotime($res['end_date']);
                                    $today = strtotime(date('Y-m-d'));
                                    $isOverdue = $endDate < $today && $res['status'] !== 'returned';
                                    $daysLeft = ceil(($endDate - $today) / 86400);
                                ?>
                                    <tr style="border-bottom: 1px solid #e5e7eb; background: <?php echo $isOverdue ? '#fee2e2;' : 'transparent;'; ?>">
                                        <td style="padding: 1rem; color: #4b5563;"><?php echo escape($res['book_title']); ?></td>
                                        <td style="padding: 1rem; color: #4b5563;"><?php echo escape($res['author']); ?></td>
                                        <td style="padding: 1rem; color: #4b5563;">
                                            <?php echo formatDate($res['start_date']); ?> → <?php echo formatDate($res['end_date']); ?>
                                            <?php if ($isOverdue): ?>
                                                <div style="color: #dc2626; font-size: 0.85rem; font-weight: 600;">
                                                    <i class="bi bi-exclamation-triangle"></i> En retard de <?php echo abs($daysLeft); ?> jour(s)
                                                </div>
                                            <?php elseif ($res['status'] !== 'returned' && $daysLeft <= 3): ?>
                                                <div style="color: #f59e0b; font-size: 0.85rem; font-weight: 600;">
                                                    <i class="bi bi-info-circle"></i> <?php echo $daysLeft; ?> jour(s) restant(s)
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td style="padding: 1rem;">
                                            <span style="padding: 0.25rem 0.75rem; border-radius: 4px; font-size: 0.85rem; background: <?php 
                                                $status = strtolower($res['status']);
                                                echo ($status === 'pending') ? '#fef3c7; color: #92400e;' : 
                                                     (($status === 'confirmed') ? '#d1fae5; color: #065f46;' :
                                                      (($status === 'returned') ? '#e0e7ff; color: #3730a3;' : '#fee2e2; color: #991b1b;'));
                                            ?>">
                                                <?php echo ucfirst($status); ?>
                                            </span>
                                        </td>
                                        <td style="padding: 1rem;">
                                            <div style="display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap;">
                                                <a href="<?php echo APP_URL; ?>/index.php?page=book-detail&id=<?php echo $res['book_id']; ?>" style="color: #3b82f6; text-decoration: none; font-size: 0.9rem;"><i class="bi bi-book"></i> Livre</a>
                                                
                                                <?php if (in_array(strtolower($res['status']), ['confirmed', 'in_progress'])): ?>
                                                    <form method="POST" action="<?php echo APP_URL; ?>/index.php?page=return-book" style="display: inline;">
                                                        <?php echo generate_csrf_field(); ?>
                                                        <input type="hidden" name="reservation_id" value="<?php echo $res['id']; ?>">
                                                        <button type="submit" style="background: #ef4444; color: white; border: none; padding: 0.25rem 0.75rem; border-radius: 4px; cursor: pointer; font-size: 0.9rem; transition: background 0.3s;">
                                                            <i class="bi bi-box-arrow-left"></i> Retourner
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div style="background: #f3f4f6; padding: 2rem; border-radius: 4px; text-align: center;">
                        <p style="color: #6b7280;">Vous n'avez aucune réservation en cours</p>
                        <a href="<?php echo APP_URL; ?>/index.php?page=catalog" class="btn btn-secondary" style="margin-top: 1rem;">Parcourir le Catalogue</a>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </div>
</div>

<?php
// Inclure le footer
require VIEWS_PATH . '/layouts/footer.php';
?>
