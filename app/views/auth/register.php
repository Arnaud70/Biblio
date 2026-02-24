<?php
// Inclure le header
require VIEWS_PATH . '/layouts/header.php';

// Si l'utilisateur est déjà connecté, le rediriger
if (isLoggedIn()) {
    redirect('/index.php?page=profile');
}
?>

<div class="container" style="padding: 2rem 0; display: flex; justify-content: center; align-items: center; min-height: 70vh;">
    <div style="width: 100%; max-width: 400px; background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
        <!-- Titre -->
        <h1 style="color: #1a365d; text-align: center; margin-bottom: 0.5rem;">Créer un Compte</h1>
        <p style="color: #6b7280; text-align: center; margin-bottom: 2rem;">Rejoignez notre communauté</p>

        <!-- Message d'erreur -->
        <?php if (!empty($error)): ?>
            <div style="background: #fee2e2; border-left: 4px solid #dc2626; color: #991b1b; padding: 1rem; border-radius: 4px; margin-bottom: 1.5rem;">
                ❌ <?php echo escape($error); ?>
            </div>
        <?php endif; ?>

        <!-- Message de succès -->
        <?php if ($message = getFlashMessage('success')): ?>
            <div style="background: #d1fae5; border-left: 4px solid #059669; color: #065f46; padding: 1rem; border-radius: 4px; margin-bottom: 1.5rem;">
                ✓ <?php echo escape($message); ?>
            </div>
        <?php endif; ?>

        <!-- Formulaire -->
        <form method="POST" action="<?php echo APP_URL; ?>/index.php?page=register" style="display: grid; gap: 1rem;">
            <?php echo generate_csrf_field(); ?>

            <!-- Prénom -->
            <div>
                <label for="firstname" style="display: block; color: #1a365d; font-weight: 600; margin-bottom: 0.5rem;">Prénom *</label>
                <input type="text" id="firstname" name="firstname" required placeholder="Jean" value="<?php echo isset($_POST['firstname']) ? escape($_POST['firstname']) : ''; ?>" style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px; font-size: 1rem; box-sizing: border-box;">
            </div>

            <!-- Nom -->
            <div>
                <label for="lastname" style="display: block; color: #1a365d; font-weight: 600; margin-bottom: 0.5rem;">Nom *</label>
                <input type="text" id="lastname" name="lastname" required placeholder="Dupont" value="<?php echo isset($_POST['lastname']) ? escape($_POST['lastname']) : ''; ?>" style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px; font-size: 1rem; box-sizing: border-box;">
            </div>

            <!-- Email -->
            <div>
                <label for="email" style="display: block; color: #1a365d; font-weight: 600; margin-bottom: 0.5rem;">Email *</label>
                <input type="email" id="email" name="email" required placeholder="votre@email.com" value="<?php echo isset($_POST['email']) ? escape($_POST['email']) : ''; ?>" style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px; font-size: 1rem; box-sizing: border-box;">
            </div>

            <!-- Mot de passe -->
            <div>
                <label for="password" style="display: block; color: #1a365d; font-weight: 600; margin-bottom: 0.5rem;">Mot de passe *</label>
                <input type="password" id="password" name="password" required placeholder="••••••••••" minlength="6" style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px; font-size: 1rem; box-sizing: border-box;">
                <p style="color: #9ca3af; font-size: 0.85rem; margin-top: 0.25rem;">Minimum 6 caractères</p>
            </div>

            <!-- Confirmation mot de passe -->
            <div>
                <label for="password_confirm" style="display: block; color: #1a365d; font-weight: 600; margin-bottom: 0.5rem;">Confirmer le mot de passe *</label>
                <input type="password" id="password_confirm" name="password_confirm" required placeholder="••••••••••" minlength="6" style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px; font-size: 1rem; box-sizing: border-box;">
            </div>

            <!-- Conditions -->
            <label style="display: flex; align-items: flex-start; gap: 0.5rem; color: #4b5563; cursor: pointer;">
                <input type="checkbox" name="agree_terms" required style="cursor: pointer; margin-top: 0.3rem;">
                <span>J'accepte les <a href="#" style="color: #3b82f6; text-decoration: none;">conditions d'utilisation</a> *</span>
            </label>

            <!-- Bouton -->
            <button type="submit" class="btn btn-secondary" style="width: 100%;">S'Inscrire</button>
        </form>

        <!-- Lien connexion -->
        <div style="text-align: center; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #e5e7eb;">
            <p style="color: #6b7280; margin-bottom: 0.5rem;">Vous avez déjà un compte ?</p>
            <a href="<?php echo APP_URL; ?>/index.php?page=login" style="color: #3b82f6; text-decoration: none; font-weight: 600;">Se connecter →</a>
        </div>
    </div>
</div>

<?php
// Inclure le footer
require VIEWS_PATH . '/layouts/footer.php';
?>
