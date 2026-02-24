    </main>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div>
                <h4>À propos</h4>
                <p>Biblio Manager est une plateforme de gestion de bibliothèque moderne et sécurisée pour faciliter la gestion du catalogue et les réservations de livres.</p>
            </div>
            <div>
                <h4>Liens Rapides</h4>
                <p><a href="<?php echo APP_URL; ?>/index.php?page=home">Accueil</a></p>
                <p><a href="<?php echo APP_URL; ?>/index.php?page=catalog">Catalogue</a></p>
                <p><a href="<?php echo APP_URL; ?>/index.php?page=contact">Contact</a></p>
                <?php if (isAdmin()): ?>
                    <p><a href="<?php echo APP_URL; ?>/index.php?page=admin-dashboard"> Admin Dashboard</a></p>
                <?php else: ?>
                    <p><a href="<?php echo APP_URL; ?>/index.php?page=login"> Accès Admin</a></p>
                <?php endif; ?>
            </div>
            <div>
                <h4>Supporté</h4>
                <p><a href="<?php echo APP_URL; ?>/index.php?page=about">À propos</a></p>
                <p><a href="<?php echo APP_URL; ?>/index.php?page=contact">Nous Contacter</a></p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. Tous droits réservés.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo APP_URL; ?>/public/js/app.js"></script>
</body>
</html>
