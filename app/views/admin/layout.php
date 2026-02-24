<?php
/**
 * Admin Layout - Sidebar + Topbar
 * Used for all admin pages
 */

// Check if user is admin
if (!isAdmin()) {
    redirectWithMessage('/index.php?page=login', 'Accès refusé', 'danger');
}

// Get current page from URL for active state
$currentPage = $_GET['page'] ?? 'admin-dashboard';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo escape($pageTitle ?? "Admin Dashboard"); ?></title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/public/css/style.css">
</head>
<body>
    <div class="admin-layout">
        <!-- SIDEBAR -->
        <aside class="admin-sidebar" id="adminSidebar">
            <div class="logo">
                <i class="bi bi-book"></i> Biblio Admin
            </div>
            
            <nav>
                <ul>
                    <li>
                        <a href="<?php echo APP_URL; ?>/index.php?page=admin-dashboard" 
                           class="<?php echo $currentPage === 'admin-dashboard' ? 'active' : ''; ?>">
                            <i class="bi bi-bar-chart-line"></i> Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo APP_URL; ?>/index.php?page=admin-books" 
                           class="<?php echo strpos($currentPage, 'admin-books') !== false ? 'active' : ''; ?>">
                            <i class="bi bi-book"></i> Gestion Livres
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo APP_URL; ?>/index.php?page=admin-users" 
                           class="<?php echo $currentPage === 'admin-users' ? 'active' : ''; ?>">
                            <i class="bi bi-people"></i> Utilisateurs
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo APP_URL; ?>/index.php?page=admin-reservations" 
                           class="<?php echo $currentPage === 'admin-reservations' ? 'active' : ''; ?>">
                            <i class="bi bi-calendar-event"></i> Réservations
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo APP_URL; ?>/index.php?page=admin-categories" 
                           class="<?php echo $currentPage === 'admin-categories' ? 'active' : ''; ?>">
                            <i class="bi bi-tags"></i> Catégories
                        </a>
                    </li>
                </ul>
            </nav>

            <hr style="border: none; border-top: 1px solid rgba(255,255,255,0.1); margin: 2rem 0;">

            <nav style="padding: 0 0.75rem;">
                <ul style="flex-direction: column; gap: 0.5rem;">
                    <li>
                        <a href="<?php echo APP_URL; ?>/index.php" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1.5rem; color: #d1d5db; text-decoration: none; transition: all 0.3s; border-left: 3px solid transparent;">
                            <i class="bi bi-arrow-left"></i> Retour au site
                        </a>
                    </li>
                    <li>
                        <a href="#" onclick="toggleTheme()" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1.5rem; color: #d1d5db; text-decoration: none; transition: all 0.3s; border-left: 3px solid transparent;">
                            <i class="bi bi-moon"></i> Mode Sombre
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo APP_URL; ?>/index.php?page=logout" style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1.5rem; color: #fca5a5; text-decoration: none; transition: all 0.3s; border-left: 3px solid transparent;">
                            <i class="bi bi-box-arrow-right"></i> Déconnexion
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- MAIN CONTENT -->
        <div class="admin-content">
            <!-- TOPBAR -->
            <div class="admin-topbar">
                <div class="topbar-left">
                    <button id="sidebarToggle" style="background: none; border: none; font-size: 1.5rem; cursor: pointer; display: none; padding: 0.5rem;">
                        ☰
                    </button>
                    <h2 id="pageTitle"><?php echo escape($pageTitle ?? "Dashboard"); ?></h2>
                </div>
                <div class="topbar-right">
                    <span style="color: var(--text-secondary);">
                        👤 <?php echo escape($_SESSION['user']['name'] ?? 'Admin'); ?>
                    </span>
                </div>
            </div>

            <!-- ADMIN MAIN CONTENT -->
            <div class="admin-main">
                <div class="container">
                    <?php
                        // Display flash message if exists
                        $message = getFlashMessage();
                        $messageType = getFlashMessage('', 'type') ?? 'success';
                        if ($message): 
                    ?>
                        <div class="alert alert-<?php echo $messageType; ?> mb-4" role="alert">
                            <?php echo escape($message); ?>
                        </div>
                    <?php endif; ?>

                    <?php
                        // Include page content dynamically
                        if (isset($content)) {
                            echo $content;
                        }
                    ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Sidebar Overlay -->
    <div id="sidebarOverlay" style="display: none; position: fixed; top: 60px; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 899;" onclick="closeSidebar()"></div>

    <script>
        // Theme Toggle
        function toggleTheme() {
            const body = document.body;
            const isDark = body.classList.contains('dark-theme');
            
            if (isDark) {
                body.classList.remove('dark-theme');
                localStorage.setItem('theme', 'light');
                document.querySelector('[onclick="toggleTheme()"]').innerHTML = '🌙 Mode Sombre';
            } else {
                body.classList.add('dark-theme');
                localStorage.setItem('theme', 'dark');
                document.querySelector('[onclick="toggleTheme()"]').innerHTML = '☀️ Mode Clair';
            }
        }

        // Load theme from localStorage
        window.addEventListener('load', function() {
            const theme = localStorage.getItem('theme') || 'light';
            if (theme === 'dark') {
                document.body.classList.add('dark-theme');
                const toggleBtn = document.querySelector('[onclick="toggleTheme()"]');
                if (toggleBtn) toggleBtn.innerHTML = '☀️ Mode Clair';
            }
        });

        // Mobile sidebar toggle
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('adminSidebar');
        const overlay = document.getElementById('sidebarOverlay');

        function toggleSidebar() {
            sidebar.classList.toggle('open');
            overlay.style.display = sidebar.classList.contains('open') ? 'block' : 'none';
        }

        function closeSidebar() {
            sidebar.classList.remove('open');
            overlay.style.display = 'none';
        }

        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', toggleSidebar);
        }

        // Show/hide sidebar toggle on mobile
        function checkScreenSize() {
            const isMobile = window.innerWidth <= 768;
            if (sidebarToggle) {
                sidebarToggle.style.display = isMobile ? 'block' : 'none';
            }
            if (isMobile) {
                closeSidebar();
            }
        }

        window.addEventListener('resize', checkScreenSize);
        checkScreenSize();

        // Close sidebar on link click (mobile)
        document.querySelectorAll('.admin-sidebar a').forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 768) {
                    closeSidebar();
                }
            });
        });
    </script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
