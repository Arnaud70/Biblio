<?php
// Inclure le header
require VIEWS_PATH . '/layouts/header.php';
?>

<div class="container" style="padding: 2rem 0;">
    <!-- Titre -->
    <h1 style="color: #1a365d; margin-bottom: 2rem;">À Propos de Biblio Manager</h1>

    <!-- Section Présentation -->
    <section style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); margin-bottom: 3rem;">
        <h2 style="color: #1a365d; margin-bottom: 1rem;">Notre Mission</h2>
        <p style="color: #4b5563; line-height: 1.8; margin-bottom: 1rem;">
            Biblio Manager est une plateforme moderne de gestion de bibliothèque en ligne. Notre mission est de faciliter l'accès aux livres et de permettre aux utilisateurs de réserver leurs lectures préférées de manière simple et conviviale.
        </p>
        <p style="color: #4b5563; line-height: 1.8;">
            Nous croyons que la lecture est un plaisir universel et nous nous efforçons de rendre l'expérience de recherche et de réservation de livres aussi agréable que possible.
        </p>
    </section>

    <!-- Grille de services -->
    <section style="margin-bottom: 3rem;">
        <h2 style="color: #1a365d; margin-bottom: 2rem;">Nos Services</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
            <!-- Service 1 -->
            <div style="background: white; padding: 1.5rem; border-radius: 8px; border-left: 4px solid #3b82f6;">
                <h3 style="color: #1a365d; margin-bottom: 0.5rem;">📚 Catalogue Complet</h3>
                <p style="color: #6b7280;">Accédez à un large catalogue de livres dans différentes catégories</p>
            </div>

            <!-- Service 2 -->
            <div style="background: white; padding: 1.5rem; border-radius: 8px; border-left: 4px solid #10b981;">
                <h3 style="color: #1a365d; margin-bottom: 0.5rem;">🔍 Recherche Avancée</h3>
                <p style="color: #6b7280;">Trouvez facilement le livre que vous cherchez grâce à nos outils de filtrage</p>
            </div>

            <!-- Service 3 -->
            <div style="background: white; padding: 1.5rem; border-radius: 8px; border-left: 4px solid #f59e0b;">
                <h3 style="color: #1a365d; margin-bottom: 0.5rem;">📅 Réservation Facile</h3>
                <p style="color: #6b7280;">Réservez vos livres en quelques clics avec dates de prêt flexibles</p>
            </div>

            <!-- Service 4 -->
            <div style="background: white; padding: 1.5rem; border-radius: 8px; border-left: 4px solid #8b5cf6;">
                <h3 style="color: #1a365d; margin-bottom: 0.5rem;">👤 Gestion des Abonnés</h3>
                <p style="color: #6b7280;">Gérez votre profil et consultez l'historique de vos réservations</p>
            </div>
        </div>
    </section>

    <!-- Équipe -->
    <section style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
        <h2 style="color: #1a365d; margin-bottom: 2rem;">Notre Équipe</h2>
        <p style="color: #4b5563; line-height: 1.8; margin-bottom: 1.5rem;">
            Biblio Manager a été créée par une équipe passionnée de développeurs et de professionnels du secteur culturel. Nous travaillons constamment pour améliorer votre expérience.
        </p>
        <p style="color: #4b5563; line-height: 1.8;">
            <strong>Contact:</strong> Vous avez des questions ou des suggestions ? N'hésitez pas à nous contacter via notre <a href="<?php echo APP_URL; ?>/index.php?page=contact" style="color: #3b82f6; text-decoration: none;">formulaire de contact</a>.
        </p>
    </section>
</div>

<?php
// Inclure le footer
require VIEWS_PATH . '/layouts/footer.php';
?>
