<?php // This file is rendered inside the admin layout ?>

<div class="container">
            <!-- Titre -->
            <h1 style="color: #1a365d; margin-bottom: 2rem;">
                ← <a href="<?php echo APP_URL; ?>/index.php?page=admin-users" style="color: #3b82f6; text-decoration: none;">Retour</a> | 
                <?php echo escape($user['firstname'] . ' ' . $user['lastname']); ?>
            </h1>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 2rem;">
                <!-- Informations utilisateur -->
                <div style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                    <h2 style="color: #1a365d; margin-bottom: 1.5rem;">Informations</h2>
                    
                    <form method="POST" action="<?php echo APP_URL; ?>/index.php?page=admin-user-update&id=<?php echo $user['id']; ?>">
                        <?php generate_csrf_field(); ?>
                        
                        <div style="margin-bottom: 1rem;">
                            <label style="display: block; color: #4b5563; font-weight: 600; margin-bottom: 0.5rem;">Prénom</label>
                            <input type="text" name="firstname" value="<?php echo escape($user['firstname']); ?>" 
                                style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px;">
                        </div>

                        <div style="margin-bottom: 1rem;">
                            <label style="display: block; color: #4b5563; font-weight: 600; margin-bottom: 0.5rem;">Nom</label>
                            <input type="text" name="lastname" value="<?php echo escape($user['lastname']); ?>" 
                                style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px;">
                        </div>

                        <div style="margin-bottom: 1rem;">
                            <label style="display: block; color: #4b5563; font-weight: 600; margin-bottom: 0.5rem;">Email</label>
                            <input type="email" name="email" value="<?php echo escape($user['email']); ?>" 
                                style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px;">
                        </div>

                        <div style="margin-bottom: 1rem;">
                            <label style="display: block; color: #4b5563; font-weight: 600; margin-bottom: 0.5rem;">Rôle</label>
                            <select name="role" style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px;">
                                <option value="user" <?php echo $user['role'] === 'user' ? 'selected' : ''; ?>>Utilisateur</option>
                                <option value="admin" <?php echo $user['role'] === 'admin' ? 'selected' : ''; ?>>Administrateur</option>
                            </select>
                        </div>

                        <div style="margin-bottom: 1rem;">
                            <label style="display: block; color: #4b5563; font-weight: 600; margin-bottom: 0.5rem;">Statut</label>
                            <select name="status" style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px;">
                                <option value="active" <?php echo $user['status'] === 'active' ? 'selected' : ''; ?>>Actif</option>
                                <option value="inactive" <?php echo $user['status'] === 'inactive' ? 'selected' : ''; ?>>Inactif</option>
                                <option value="banned" <?php echo $user['status'] === 'banned' ? 'selected' : ''; ?>>Banni</option>
                            </select>
                        </div>

                        <button type="submit" style="width: 100%; padding: 0.75rem; background: #3b82f6; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: 600;">
                            ✓ Enregistrer les modifications
                        </button>
                    </form>
                </div>

                <!-- Historique réservations -->
                <div style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                    <h2 style="color: #1a365d; margin-bottom: 1.5rem;"><i class="bi bi-history"></i> Historique des Réservations</h2>
                    
                    <?php if (!empty($reservations)): ?>
                        <ul style="display: flex; flex-direction: column; gap: 1rem;">
                            <?php foreach ($reservations as $res): ?>
                                <li style="border-bottom: 1px solid #e5e7eb; padding-bottom: 1rem;">
                                    <div style="color: #4b5563; font-weight: 600;"><?php echo escape($res['book_title']); ?></div>
                                    <div style="color: #9ca3af; font-size: 0.875rem;">
                                        <?php echo formatDate($res['start_date']); ?> - 
                                        <?php echo formatDate($res['end_date']); ?>
                                    </div>
                                    <div style="color: #9ca3af; font-size: 0.875rem;">
                                        Statut: <?php echo ucfirst(escape($res['status'])); ?>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p style="color: #9ca3af;">Aucune réservation</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Danger Zone -->
            <div style="margin-top: 2rem; background: #fee2e2; border: 2px solid #fecaca; padding: 2rem; border-radius: 8px;">
                <h2 style="color: #991b1b; margin-bottom: 1rem;"><i class="bi bi-exclamation-triangle"></i> Zone Dangereuse</h2>
                
                <form method="POST" action="<?php echo APP_URL; ?>/index.php?page=admin-user-delete&id=<?php echo $user['id']; ?>" 
                    onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?');">
                    <?php generate_csrf_field(); ?>
                    
                    <button type="submit" style="padding: 0.75rem 1.5rem; background: #dc2626; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: 600;">
                        <i class="bi bi-trash"></i> Supprimer cet utilisateur
                    </button>
                </form>
            </div>
        </div>
