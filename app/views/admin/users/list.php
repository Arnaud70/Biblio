<?php
// This file is rendered inside the admin layout
?>

<!-- Barre de recherche -->
<form method="GET" style="margin-bottom: 2rem;">
    <input type="hidden" name="page" value="admin-users">
    <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
        <input type="text" name="search" placeholder="Rechercher un utilisateur..." 
            style="flex: 1; min-width: 200px; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: 4px; background: var(--bg-primary); color: var(--text-primary);">
        <button type="submit" class="btn btn-secondary" style="white-space: nowrap;">
             Rechercher
        </button>
        <a href="?page=admin-users" class="btn btn-outline" style="white-space: nowrap;">
            Réinitialiser
        </a>
    </div>
</form>

<!-- Tableau utilisateurs -->
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Email</th>
                <th>Nom</th>
                <th>Rôle</th>
                <th>Date d'inscription</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($users && count($users) > 0): ?>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?php echo escape($user['id']); ?></td>
                    <td><?php echo escape($user['email']); ?></td>
                    <td><?php echo escape($user['firstname'] . ' ' . $user['lastname']); ?></td>
                    <td><span class="badge badge-<?php echo $user['role'] === 'admin' ? 'primary' : 'success'; ?>">
                        <?php echo ucfirst(escape($user['role'])); ?>
                    </span></td>
                    <td><?php echo formatDate($user['created_at']); ?></td>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="?page=admin-users-detail&id=<?php echo $user['id']; ?>" class="btn btn-sm btn-outline">
                                 Voir
                            </a>
                            <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                <form method="POST" action="?page=admin-users&action=delete&id=<?php echo $user['id']; ?>" 
                                    style="display: inline;" onsubmit="return confirm('Êtes-vous sûr?');">
                                    <?php echo generate_csrf_field(); ?>
                                    <button type="submit" class="btn btn-sm btn-danger">
                                         Supprimer
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
            <tr>
                <td colspan="6" style="text-align: center; padding: 2rem; color: var(--text-secondary);">
                    Aucun utilisateur trouvé
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>


