<?php
// Inclure le header
require VIEWS_PATH . '/layouts/header.php';
?>

<div class="container" style="padding: 2rem 0;">
    <!-- Titre -->
    <h1 style="color: #1a365d; margin-bottom: 2rem;">Nous Contacter</h1>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; margin-bottom: 3rem;">
        <!-- Formulaire de contact -->
        <div>
            <h2 style="color: #1a365d; margin-bottom: 1.5rem;">Envoyez-nous un Message</h2>
            
            <!-- Messages -->
            <?php if ($message = getFlashMessage('success')): ?>
                <div style="background: #d1fae5; border-left: 4px solid #059669; color: #065f46; padding: 1rem; border-radius: 4px; margin-bottom: 1.5rem;">
                    ✓ <?php echo escape($message); ?>
                </div>
            <?php endif; ?>

            <?php if ($message = getFlashMessage('error')): ?>
                <div style="background: #fee2e2; border-left: 4px solid #dc2626; color: #991b1b; padding: 1rem; border-radius: 4px; margin-bottom: 1.5rem;">
                    ❌ <?php echo escape($message); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo APP_URL; ?>/index.php?page=contact" style="display: grid; gap: 1rem;">
                <?php echo generate_csrf_field(); ?>

                <!-- Nom -->
                <div>
                    <label for="name" style="display: block; color: #1a365d; font-weight: 600; margin-bottom: 0.5rem;">Nom *</label>
                    <input type="text" id="name" name="name" required placeholder="Votre nom" style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px; font-size: 1rem; box-sizing: border-box;">
                </div>

                <!-- Email -->
                <div>
                    <label for="email" style="display: block; color: #1a365d; font-weight: 600; margin-bottom: 0.5rem;">Email *</label>
                    <input type="email" id="email" name="email" required placeholder="votre@email.com" style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px; font-size: 1rem; box-sizing: border-box;">
                </div>

                <!-- Sujet -->
                <div>
                    <label for="subject" style="display: block; color: #1a365d; font-weight: 600; margin-bottom: 0.5rem;">Sujet *</label>
                    <input type="text" id="subject" name="subject" required placeholder="Sujet de votre message" style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px; font-size: 1rem; box-sizing: border-box;">
                </div>

                <!-- Message -->
                <div>
                    <label for="message" style="display: block; color: #1a365d; font-weight: 600; margin-bottom: 0.5rem;">Message *</label>
                    <textarea id="message" name="message" required rows="6" placeholder="Votre message..." style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px; font-size: 1rem; font-family: inherit; box-sizing: border-box;"></textarea>
                </div>

                <!-- Bouton -->
                <button type="submit" class="btn btn-secondary">📧 Envoyer le Message</button>
            </form>
        </div>

        <!-- Informations de contact -->
        <div>
            <h2 style="color: #1a365d; margin-bottom: 1.5rem;">Informations de Contact</h2>

            <!-- Adresse -->
            <div style="background: white; padding: 1.5rem; border-radius: 8px; border-left: 4px solid #3b82f6; margin-bottom: 1rem;">
                <h3 style="color: #1a365d; margin-bottom: 0.5rem;">📍 Adresse</h3>
                <p style="color: #4b5563;">
                    Biblio Manager<br>
                    123 Rue des Livres<br>
                    75000 Paris<br>
                    France
                </p>
            </div>

            <!-- Téléphone -->
            <div style="background: white; padding: 1.5rem; border-radius: 8px; border-left: 4px solid #10b981; margin-bottom: 1rem;">
                <h3 style="color: #1a365d; margin-bottom: 0.5rem;">📞 Téléphone</h3>
                <p style="color: #4b5563;">
                    <a href="tel:+33123456789" style="color: #3b82f6; text-decoration: none;">+33 1 23 45 67 89</a>
                </p>
            </div>

            <!-- Email -->
            <div style="background: white; padding: 1.5rem; border-radius: 8px; border-left: 4px solid #f59e0b; margin-bottom: 1rem;">
                <h3 style="color: #1a365d; margin-bottom: 0.5rem;">📧 Email</h3>
                <p style="color: #4b5563;">
                    <a href="mailto:contact@biblio-manager.local" style="color: #3b82f6; text-decoration: none;">contact@biblio-manager.local</a>
                </p>
            </div>

            <!-- Horaires -->
            <div style="background: white; padding: 1.5rem; border-radius: 8px; border-left: 4px solid #8b5cf6;">
                <h3 style="color: #1a365d; margin-bottom: 0.5rem;">🕐 Horaires</h3>
                <p style="color: #4b5563;">
                    Lundi - Vendredi : 9h - 18h<br>
                    Samedi : 10h - 14h<br>
                    Dimanche : Fermé
                </p>
            </div>
        </div>
    </div>

    <!-- FAQ Section -->
    <section style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
        <h2 style="color: #1a365d; margin-bottom: 2rem;">Questions Fréquemment Posées</h2>
        
        <div style="display: grid; gap: 1.5rem;">
            <!-- FAQ 1 -->
            <div>
                <h3 style="color: #1a365d; margin-bottom: 0.5rem;">Comment réserver un livre ?</h3>
                <p style="color: #6b7280;">Connectez-vous à votre compte, parcourez le catalogue, et cliquez sur "Réserver" pour confirmer votre réservation.</p>
            </div>

            <!-- FAQ 2 -->
            <div>
                <h3 style="color: #1a365d; margin-bottom: 0.5rem;">Combien de livres puis-je réserver ?</h3>
                <p style="color: #6b7280;">Vous pouvez avoir jusqu'à 5 réservations actives simultanément.</p>
            </div>

            <!-- FAQ 3 -->
            <div>
                <h3 style="color: #1a365d; margin-bottom: 0.5rem;">Quelle est la durée de la réservation ?</h3>
                <p style="color: #6b7280;">La durée standard est de 14 jours, mais vous pouvez la modifier lors de votre réservation.</p>
            </div>

            <!-- FAQ 4 -->
            <div>
                <h3 style="color: #1a365d; margin-bottom: 0.5rem;">Puis-je prolonger ma réservation ?</h3>
                <p style="color: #6b7280;">Oui, vous pouvez prolonger votre réservation de 7 jours additionnels depuis votre profil.</p>
            </div>
        </div>
    </section>
</div>

<?php
// Inclure le footer
require VIEWS_PATH . '/layouts/footer.php';
?>
