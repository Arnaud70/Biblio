<?php
/**
 * ============================================
 * AuthController
 * ============================================
 * 
 * Gère l'authentification des utilisateurs
 * Inscription, connexion, déconnexion
 */

// Importer les modèles
require_once MODELS_PATH . '/User.php';
require_once MODELS_PATH . '/Reservation.php';

class AuthController {
    
    protected $userModel;
    
    public function __construct() {
        $this->userModel = new User();
    }
    
    /**
     * Afficher la page de connexion
     */
    public function login() {
        // Si déjà connecté, rediriger
        if (isLoggedIn()) {
            redirect(APP_URL . '/index.php?page=profile');
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleLogin();
        }
        
        require VIEWS_PATH . '/auth/login.php';
    }
    
    /**
     * Traiter la connexion
     */
    private function handleLogin() {
        ensure_csrf();
        
        $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $password = $_POST['password'] ?? '';
        
        if (!$email || empty($password)) {
            $_SESSION['message'] = 'Veuillez remplir tous les champs';
            $_SESSION['message_type'] = 'danger';
            return;
        }
        
        $user = $this->userModel->findByEmail($email);
        
        if (!$user) {
            logAction('login_failed', 'user', null, "Email: $email");
            $_SESSION['message'] = 'Identifiants invalides';
            $_SESSION['message_type'] = 'danger';
            return;
        }
        
        // Vérifier le statut
        if ($user['status'] !== USER_STATUS_ACTIVE) {
            logAction('login_failed', 'user', $user['id'], "Account suspended or deleted");
            $_SESSION['message'] = 'Votre compte est désactivé';
            $_SESSION['message_type'] = 'danger';
            return;
        }
        
        // Vérifier le mot de passe
        if (!$this->userModel->verifyPassword($password, $user['password'])) {
            logAction('login_failed', 'user', $user['id'], "Wrong password");
            $_SESSION['message'] = 'Identifiants invalides';
            $_SESSION['message_type'] = 'danger';
            return;
        }
        
        // Connexion réussie
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['firstname'] = $user['firstname'];
        $_SESSION['lastname'] = $user['lastname'];
        $_SESSION['role'] = $user['role'];
        
        logAction('login', 'user', $user['id'], "Successful login");
        
        // Rediriger selon le rôle
        if ($user['role'] === ROLE_ADMIN) {
            redirect(APP_URL . '/index.php?page=admin-dashboard');
        } else {
            redirect(APP_URL . '/index.php?page=profile');
        }
    }
    
    /**
     * Afficher la page d'inscription
     */
    public function register() {
        // Si déjà connecté
        if (isLoggedIn()) {
            redirect(APP_URL . '/index.php?page=profile');
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleRegister();
        }
        
        require VIEWS_PATH . '/auth/register.php';
    }
    
    /**
     * Traiter l'inscription
     */
    private function handleRegister() {
        ensure_csrf();
        
        $firstname = trim($_POST['firstname'] ?? '');
        $lastname = trim($_POST['lastname'] ?? '');
        $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $password = $_POST['password'] ?? '';
        $password_confirm = $_POST['password_confirm'] ?? '';
        
        // Validation
        if (!$firstname || !$lastname || !$email || !$password) {
            $_SESSION['message'] = 'Tous les champs sont obligatoires';
            $_SESSION['message_type'] = 'danger';
            return;
        }
        
        if (strlen($password) < 6) {
            $_SESSION['message'] = 'Le mot de passe doit contenir au moins 6 caractères';
            $_SESSION['message_type'] = 'danger';
            return;
        }
        
        if ($password !== $password_confirm) {
            $_SESSION['message'] = 'Les mots de passe ne correspondent pas';
            $_SESSION['message_type'] = 'danger';
            return;
        }
        
        // Vérifier si l'email existe déjà
        if ($this->userModel->findByEmail($email)) {
            $_SESSION['message'] = 'Cet email est déjà utilisé';
            $_SESSION['message_type'] = 'danger';
            return;
        }
        
        // Créer l'utilisateur
        try {
            $userId = $this->userModel->create([
                'firstname' => $firstname,
                'lastname' => $lastname,
                'email' => $email,
                'password' => $password,
                'role' => ROLE_USER
            ]);
            
            logAction('register', 'user', $userId, "New user registered");
            
            $_SESSION['message'] = 'Inscription réussie ! Vous pouvez maintenant vous connecter.';
            $_SESSION['message_type'] = 'success';
            redirect(APP_URL . '/index.php?page=login');
            
        } catch (Exception $e) {
            if (DEBUG_MODE) {
                $_SESSION['message'] = 'Erreur lors de l\'inscription: ' . $e->getMessage();
            } else {
                $_SESSION['message'] = 'Une erreur s\'est produite lors de l\'inscription';
            }
            $_SESSION['message_type'] = 'danger';
        }
    }
    
    /**
     * Déconnexion
     */
    public function logout() {
        if (isLoggedIn()) {
            logAction('logout', 'user', $_SESSION['user_id'], "User logged out");
        }
        
        session_destroy();
        $_SESSION = [];
        
        $_SESSION['message'] = 'Vous avez été déconnecté avec succès';
        $_SESSION['message_type'] = 'success';
        redirect(APP_URL . '/index.php?page=home');
    }
    
    /**
     * Afficher le profil utilisateur
     */
    public function profile() {
        if (!isLoggedIn()) {
            redirect(APP_URL . '/index.php?page=login');
        }
        
        $user = $this->userModel->findById($_SESSION['user_id']);
        
        if (!$user || $user['status'] !== USER_STATUS_ACTIVE) {
            $this->logout();
            redirect(APP_URL . '/index.php?page=login');
        }
        
        // Charger les réservations de l'utilisateur
        $reservationModel = new Reservation();
        $reservations = $reservationModel->getByUser($user['id']);
        
        require VIEWS_PATH . '/user/profile.php';
    }
    
    /**
     * Mettre à jour le profil
     */
    public function updateProfile() {
        if (!isLoggedIn() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(APP_URL . '/index.php?page=profile');
        }
        
        ensure_csrf();
        
        $firstname = trim($_POST['firstname'] ?? '');
        $lastname = trim($_POST['lastname'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $postal_code = trim($_POST['postal_code'] ?? '');
        
        if (!$firstname || !$lastname) {
            $_SESSION['message'] = 'Le prénom et nom sont obligatoires';
            $_SESSION['message_type'] = 'danger';
        } else {
            $updated = $this->userModel->update($_SESSION['user_id'], [
                'firstname' => $firstname,
                'lastname' => $lastname,
                'phone' => $phone,
                'address' => $address,
                'city' => $city,
                'postal_code' => $postal_code
            ]);
            
            if ($updated) {
                $_SESSION['firstname'] = $firstname;
                $_SESSION['lastname'] = $lastname;
                
                logAction('profile_updated', 'user', $_SESSION['user_id'], "Profile updated");
                
                $_SESSION['message'] = 'Profil mis à jour avec succès';
                $_SESSION['message_type'] = 'success';
            } else {
                $_SESSION['message'] = 'Erreur lors de la mise à jour';
                $_SESSION['message_type'] = 'danger';
            }
        }
        
        redirect(APP_URL . '/index.php?page=profile');
    }
    
    /**
     * Changer le mot de passe
     */
    public function changePassword() {
        if (!isLoggedIn()) {
            redirect(APP_URL . '/index.php?page=login');
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            ensure_csrf();
            
            $current_password = $_POST['current_password'] ?? '';
            $new_password = $_POST['new_password'] ?? '';
            $new_password_confirm = $_POST['new_password_confirm'] ?? '';
            
            $user = $this->userModel->findById($_SESSION['user_id']);
            
            if (!$this->userModel->verifyPassword($current_password, $user['password'])) {
                $_SESSION['message'] = 'Le mot de passe actuel est incorrect';
                $_SESSION['message_type'] = 'danger';
            } elseif (strlen($new_password) < 6) {
                $_SESSION['message'] = 'Le nouveau mot de passe doit contenir au moins 6 caractères';
                $_SESSION['message_type'] = 'danger';
            } elseif ($new_password !== $new_password_confirm) {
                $_SESSION['message'] = 'Les mots de passe ne correspondent pas';
                $_SESSION['message_type'] = 'danger';
            } else {
                if ($this->userModel->updatePassword($_SESSION['user_id'], $new_password)) {
                    logAction('password_changed', 'user', $_SESSION['user_id'], "Password changed");
                    
                    $_SESSION['message'] = 'Mot de passe changé avec succès';
                    $_SESSION['message_type'] = 'success';
                    redirect(APP_URL . '/index.php?page=profile');
                }
            }
        }
        
        require VIEWS_PATH . '/user/change-password.php';
    }
    
    /**
     * Retourner un livre (marquer une réservation comme retournée)
     */
    public function returnBook() {
        if (!isLoggedIn()) {
            redirect(APP_URL . '/index.php?page=login');
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            ensure_csrf();
            
            $reservation_id = filter_var($_POST['reservation_id'] ?? '', FILTER_VALIDATE_INT);
            
            if (!$reservation_id) {
                $_SESSION['message'] = 'Réservation invalide';
                $_SESSION['message_type'] = 'danger';
                redirect(APP_URL . '/index.php?page=profile');
                return;
            }
            
            $reservationModel = new Reservation();
            $reservation = $reservationModel->findById($reservation_id);
            
            if (!$reservation) {
                $_SESSION['message'] = 'Réservation introuvable';
                $_SESSION['message_type'] = 'danger';
                redirect(APP_URL . '/index.php?page=profile');
                return;
            }
            
            // Vérifier que c'est bien la réservation de l'utilisateur
            if ($reservation['user_id'] != $_SESSION['user_id']) {
                $_SESSION['message'] = 'Vous n\'avez pas accès à cette réservation';
                $_SESSION['message_type'] = 'danger';
                redirect(APP_URL . '/index.php?page=profile');
                return;
            }
            
            // Vérifier que la réservation n'est pas déjà retournée
            if ($reservation['status'] === 'returned') {
                $_SESSION['message'] = 'Ce livre a déjà été retourné';
                $_SESSION['message_type'] = 'warning';
                redirect(APP_URL . '/index.php?page=profile');
                return;
            }
            
            // Marquer comme retournée
            if ($reservationModel->markAsReturned($reservation_id)) {
                logAction('book_returned', 'reservation', $reservation_id, "Book '{$reservation['book_title']}' returned");
                
                $_SESSION['message'] = 'Livre retourné avec succès';
                $_SESSION['message_type'] = 'success';
            } else {
                $_SESSION['message'] = 'Erreur lors du retour du livre';
                $_SESSION['message_type'] = 'danger';
            }
        }
        
        redirect(APP_URL . '/index.php?page=profile');
    }
}
