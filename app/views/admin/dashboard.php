<?php
// This file is rendered inside the admin layout
?>

<h1 style="color: var(--text-primary); margin-bottom: 2rem; font-size: 2rem;"><i class="bi bi-bar-chart-line"></i> Dashboard Administrateur</h1>

<!-- Grille de statistiques -->
<div class="stats-grid">
    <!-- Total Livres -->
    <div class="stat-card primary">
        <h3>Total de Livres</h3>
        <div class="value"><?php echo $totalBooks ?? 0; ?></div>
        <p class="change">
            <a href="<?php echo APP_URL; ?>/index.php?page=admin-books" style="color: var(--accent-color); text-decoration: none;">Gérer Livres →</a>
        </p>
    </div>

    <!-- Total Utilisateurs -->
    <div class="stat-card success">
        <h3>Total Utilisateurs</h3>
        <div class="value"><?php echo $totalUsers ?? 0; ?></div>
        <p class="change">
            <a href="<?php echo APP_URL; ?>/index.php?page=admin-users" style="color: var(--success-color); text-decoration: none;">Gérer Utilisateurs →</a>
        </p>
    </div>

    <!-- Réservations Actives -->
    <div class="stat-card warning">
        <h3>Réservations Actives</h3>
        <div class="value"><?php echo $activeReservations ?? 0; ?></div>
        <p class="change">
            <a href="<?php echo APP_URL; ?>/index.php?page=admin-reservations" style="color: var(--warning-color); text-decoration: none;">Gérer Réservations →</a>
        </p>
    </div>

    <!-- Catégories -->
    <div class="stat-card" style="border-left-color: #8b5cf6;">
        <h3>Catégories Disponibles</h3>
        <div class="value" style="color: #8b5cf6;"><?php echo $totalCategories ?? 0; ?></div>
        <p class="change">
            <a href="<?php echo APP_URL; ?>/index.php?page=admin-categories" style="color: #8b5cf6; text-decoration: none;">Gérer Catégories →</a>
        </p>
    </div>
</div>

<!-- Sections de gestion rapide -->
<div class="grid-2">
    <!-- Livres Récents -->
    <div class="card">
        <div class="card-header">
            <i class="bi bi-book"></i> Livres Récents
        </div>
        <div class="card-body">
            <?php if (!empty($recentBooks)): ?>
                <ul style="display: flex; flex-direction: column; gap: 1rem; list-style: none;">
                    <?php foreach (array_slice($recentBooks, 0, 5) as $book): ?>
                        <li style="border-bottom: 1px solid var(--border-color); padding-bottom: 1rem;">
                            <div style="font-weight: 600; color: var(--text-primary);"><?php echo escape($book['title']); ?></div>
                            <div style="color: var(--text-secondary); font-size: 0.85rem;">by <?php echo escape($book['author']); ?></div>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <a href="<?php echo APP_URL; ?>/index.php?page=admin-books" class="btn btn-secondary" style="margin-top: 1rem; width: 100%; text-align: center;">Voir Tous les Livres</a>
            <?php else: ?>
                <p style="color: var(--text-secondary);">Aucun livre trouvé</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Réservations Récentes -->
    <div class="card">
        <div class="card-header">
            <i class="bi bi-calendar-event"></i> Réservations en Attente
        </div>
        <div class="card-body">
            <?php if (!empty($pendingReservations)): ?>
                <ul style="display: flex; flex-direction: column; gap: 1rem; list-style: none;">
                    <?php foreach (array_slice($pendingReservations, 0, 5) as $res): ?>
                        <li style="border-bottom: 1px solid var(--border-color); padding-bottom: 1rem;">
                            <div style="font-weight: 600; color: var(--text-primary);"><?php echo escape($res['book_title']); ?></div>
                            <div style="color: var(--text-secondary); font-size: 0.85rem;">
                                <?php echo escape($res['firstname'] . ' ' . $res['lastname']); ?> - 
                                <?php echo formatDate($res['start_date']); ?>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <a href="<?php echo APP_URL; ?>/index.php?page=admin-reservations" class="btn btn-secondary" style="margin-top: 1rem; width: 100%; text-align: center;">Gérer Réservations</a>
            <?php else: ?>
                <p style="color: var(--text-secondary);">Pas de réservations en attente</p>
            <?php endif; ?>
        </div>
    </div>
</div>