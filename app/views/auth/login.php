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
        <h1 style="color: #1a365d; text-align: center; margin-bottom: 0.5rem;">Se Connecter</h1>
        <p style="color: #6b7280; text-align: center; margin-bottom: 2rem;">Accédez à votre compte</p>

        <!-- Afficher messages flash (erreur / succès) -->
        <?php if (!empty($error)): ?>
            <div style="background: #fee2e2; border-left: 4px solid #dc2626; color: #991b1b; padding: 1rem; border-radius: 4px; margin-bottom: 1.5rem;">
                ❌ <?php echo escape($error); ?>
            </div>
        <?php endif; ?>

        <?php if ($message = getFlashMessage('danger')): ?>
            <div style="background: #fee2e2; border-left: 4px solid #dc2626; color: #991b1b; padding: 1rem; border-radius: 4px; margin-bottom: 1.5rem;">
                ❌ <?php echo escape($message); ?>
            </div>
        <?php endif; ?>

        <?php if ($message = getFlashMessage('success')): ?>
            <div style="background: #d1fae5; border-left: 4px solid #059669; color: #065f46; padding: 1rem; border-radius: 4px; margin-bottom: 1.5rem;">
                ✓ <?php echo escape($message); ?>
            </div>
        <?php endif; ?>

        <!-- Formulaire -->
        <form method="POST" action="<?php echo APP_URL; ?>/index.php?page=login" style="display: grid; gap: 1rem;">
            <?php generate_csrf_field(); ?>

            <!-- Email -->
            <div>
                <label for="email" style="display: block; color: #1a365d; font-weight: 600; margin-bottom: 0.5rem;">Email *</label>
                <input type="email" id="email" name="email" required placeholder="votre@email.com" value="<?php echo isset($_POST['email']) ? escape($_POST['email']) : ''; ?>" style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px; font-size: 1rem; box-sizing: border-box;">
            </div>

            <!-- Mot de passe -->
            <div>
                <label for="password" style="display: block; color: #1a365d; font-weight: 600; margin-bottom: 0.5rem;">Mot de passe *</label>
                <input type="password" id="password" name="password" required placeholder="••••••••••" style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 4px; font-size: 1rem; box-sizing: border-box;">
            </div>

            <!-- Remember me -->
            <label style="display: flex; align-items: center; gap: 0.5rem; color: #4b5563; cursor: pointer;">
                <input type="checkbox" name="remember" style="cursor: pointer;">
                Se souvenir de moi
            </label>

            <!-- Bouton -->
            <button type="submit" class="btn btn-secondary" style="width: 100%;">Connexion</button>
        </form>

        <!-- Lien inscription -->
        <div style="text-align: center; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #e5e7eb;">
            <p style="color: #6b7280; margin-bottom: 0.5rem;">Vous n'avez pas de compte ?</p>
            <a href="<?php echo APP_URL; ?>/index.php?page=register" style="color: #3b82f6; text-decoration: none; font-weight: 600;">Créer un compte →</a>
        </div>
    </div>
</div>

<?php
// Inclure le footer
require VIEWS_PATH . '/layouts/footer.php';
?>
