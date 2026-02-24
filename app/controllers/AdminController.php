<?php
/**
 * ============================================
 * AdminController
 * ============================================
 * 
 * Gestion du tableau de bord administrateur
 * Statistiques, utilisateurs, réservations, actualités
 */

// Importer les modèles
require_once MODELS_PATH . '/User.php';
require_once MODELS_PATH . '/Book.php';
require_once MODELS_PATH . '/Reservation.php';
require_once MODELS_PATH . '/News.php';
require_once MODELS_PATH . '/Category.php';

class AdminController {
    
    protected $userModel;
    protected $bookModel;
    protected $reservationModel;
    protected $newsModel;
    protected $categoryModel;
    
    public function __construct() {
        // Vérifier l'accès admin
        if (!isAdmin()) {
            redirect(APP_URL . '/index.php?page=login');
        }
        
        $this->userModel = new User();
        $this->bookModel = new Book();
        $this->reservationModel = new Reservation();
        $this->newsModel = new News();
        $this->categoryModel = new Category();
    }
    
    /**
     * Afficher le dashboard principal
     */
    public function dashboard() {
        // Statistiques - utiliser les noms de variables attendus par la vue
        $totalBooks = $this->bookModel->countAll();
        $availableBooks = $this->bookModel->countAvailable();
        $totalUsers = $this->userModel->countAll();
        $activeUsers = $this->userModel->countActive();
        $countPendingReservations = $this->reservationModel->countPending();
        $activeReservations = $this->reservationModel->countActive();
        $publishedNews = $this->newsModel->countPublished();
        $totalCategories = count($this->categoryModel->getAll());
        
        // Livres récents (nom attendu par la vue)
        $recentBooks = $this->bookModel->getPopular(5);
        
        // Réservations récentes (en attente)
        $pendingReservations = $this->reservationModel->getByStatus('pending', 5) ?: [];
        
        // Actualités récentes
        $recentNews = $this->newsModel->getAll(5);
        
        // Set page title
        $pageTitle = "Dashboard";
        
        // Render admin layout with content
        $this->renderAdminPage('admin/dashboard.php', array(
            'pageTitle' => $pageTitle,
            'totalBooks' => $totalBooks,
            'totalUsers' => $totalUsers,
            'activeReservations' => $activeReservations,
            'totalCategories' => $totalCategories,
            'recentBooks' => $recentBooks,
            'pendingReservations' => $pendingReservations
        ));
    }
    
    /**
     * Gestion des utilisateurs
     */
    public function users() {
        // Utiliser 'p' pour le numéro de page afin d'éviter le conflit avec le paramètre de route 'page'
        $page = (int)($_GET['p'] ?? 1);
        $limit = 20;
        $offset = ($page - 1) * $limit;
        
        $users = $this->userModel->getAll($limit, $offset);
        $totalUsers = $this->userModel->countAll();
        $totalPages = ceil($totalUsers / $limit);
        
        $searchKeyword = $_GET['search'] ?? '';
        if ($searchKeyword) {
            $users = $this->userModel->search($searchKeyword);
            $totalPages = 1;
        }
        
        $pageTitle = "Gestion des Utilisateurs";
        
        $this->renderAdminPage('admin/users/list.php', array(
            'pageTitle' => $pageTitle,
            'users' => $users,
            'totalUsers' => $totalUsers,
            'totalPages' => $totalPages,
            'currentPage' => $page,
            'searchKeyword' => $searchKeyword
        ));
    }
    
    /**
     * Voir les détails d'un utilisateur
     */
    public function userDetail($id) {
        $user = $this->userModel->findById($id);
        
        if (!$user) {
            $_SESSION['message'] = 'Utilisateur non trouvé';
            $_SESSION['message_type'] = 'danger';
            redirect(APP_URL . '/index.php?page=admin-users');
        }
        
        // Historique des réservations
        $reservations = $this->reservationModel->getByUser($id);
        
        require VIEWS_PATH . '/admin/users/detail.php';
    }
    
    /**
     * Mettre à jour un utilisateur
     */
    public function updateUser($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(APP_URL . '/index.php?page=admin-users');
        }
        
        ensure_csrf();
        
        $user = $this->userModel->findById($id);
        if (!$user) {
            $_SESSION['message'] = 'Utilisateur non trouvé';
            $_SESSION['message_type'] = 'danger';
            redirect(APP_URL . '/index.php?page=admin-users');
        }
        
        $firstname = trim($_POST['firstname'] ?? '');
        $lastname = trim($_POST['lastname'] ?? '');
        $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $role = $_POST['role'] ?? ROLE_USER;
        $status = $_POST['status'] ?? USER_STATUS_ACTIVE;
        
        if (!$firstname || !$lastname || !$email) {
            $_SESSION['message'] = 'Tous les champs obligatoires doivent être remplis';
            $_SESSION['message_type'] = 'danger';
        } else {
            $this->userModel->update($id, [
                'firstname' => $firstname,
                'lastname' => $lastname,
                'email' => $email,
                'role' => $role,
                'status' => $status
            ]);
            
            logAction('user_updated', 'user', $id, "Email: $email, Role: $role");
            
            $_SESSION['message'] = 'Utilisateur mis à jour avec succès';
            $_SESSION['message_type'] = 'success';
        }
        
        redirect(APP_URL . '/index.php?page=admin-user-detail&id=' . $id);
    }
    
    /**
     * Supprimer un utilisateur
     */
    public function deleteUser($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(APP_URL . '/index.php?page=admin-users');
        }
        
        ensure_csrf();
        
        if ($id == $_SESSION['user_id']) {
            $_SESSION['message'] = 'Vous ne pouvez pas supprimer votre propre compte';
            $_SESSION['message_type'] = 'danger';
        } else {
            $this->userModel->delete($id);
            logAction('user_deleted', 'user', $id, "User deleted");
            
            $_SESSION['message'] = 'Utilisateur supprimé avec succès';
            $_SESSION['message_type'] = 'success';
        }
        
        redirect(APP_URL . '/index.php?page=admin-users');
    }
    
    /**
     * Gestion des réservations
     */
    public function reservations() {
        $status = $_GET['status'] ?? '';
        // Utiliser 'p' pour la pagination
        $page = (int)($_GET['p'] ?? 1);
        $limit = 20;
        $offset = ($page - 1) * $limit;
        
        if ($status) {
            $reservations = $this->reservationModel->getByStatus($status, 100);
        } else {
            $reservations = $this->reservationModel->getAll($limit, $offset);
        }
        
        $pageTitle = "Gestion des Réservations";
        
        $this->renderAdminPage('admin/reservations/list.php', array(
            'pageTitle' => $pageTitle,
            'reservations' => $reservations,
            'status' => $status,
            'currentPage' => $page
        ));
    }
    
    /**
     * Voir les détails d'une réservation
     */
    public function reservationDetail($id) {
        $reservation = $this->reservationModel->findById($id);
        
        if (!$reservation) {
            $_SESSION['message'] = 'Réservation non trouvée';
            $_SESSION['message_type'] = 'danger';
            redirect(APP_URL . '/index.php?page=admin-reservations');
        }
        
        $pageTitle = "Détail de la Réservation";
        
        $this->renderAdminPage('admin/reservations/detail.php', array(
            'pageTitle' => $pageTitle,
            'reservation' => $reservation
        ));
    }
    
    /**
     * Confirmez une réservation
     */
    public function confirmReservation($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(APP_URL . '/index.php?page=admin-reservations');
        }
        
        ensure_csrf();
        
        $reservation = $this->reservationModel->findById($id);
        if (!$reservation) {
            $_SESSION['message'] = 'Réservation non trouvée';
            $_SESSION['message_type'] = 'danger';
            redirect(APP_URL . '/index.php?page=admin-reservations');
        }
        
        $this->reservationModel->confirm($id);
        $this->bookModel->decreaseAvailableQuantity($reservation['book_id']);
        
        logAction('reservation_confirmed', 'reservation', $id, "Book ID: " . $reservation['book_id']);
        
        $_SESSION['message'] = 'Réservation confirmée';
        $_SESSION['message_type'] = 'success';
        redirect(APP_URL . '/index.php?page=admin-reservations');
    }
    
    /**
     * Refuser une réservation
     */
    public function rejectReservation($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(APP_URL . '/index.php?page=admin-reservations');
        }
        
        ensure_csrf();
        
        $reservation = $this->reservationModel->findById($id);
        if (!$reservation) {
            $_SESSION['message'] = 'Réservation non trouvée';
            $_SESSION['message_type'] = 'danger';
            redirect(APP_URL . '/index.php?page=admin-reservations');
        }
        
        $this->reservationModel->reject($id);
        
        logAction('reservation_rejected', 'reservation', $id, "Book ID: " . $reservation['book_id']);
        
        $_SESSION['message'] = 'Réservation refusée';
        $_SESSION['message_type'] = 'success';
        redirect(APP_URL . '/index.php?page=admin-reservations');
    }
    
    /**
     * Marquer comme retourné
     */
    public function markAsReturned($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(APP_URL . '/index.php?page=admin-reservations');
        }
        
        ensure_csrf();
        
        $reservation = $this->reservationModel->findById($id);
        if (!$reservation) {
            $_SESSION['message'] = 'Réservation non trouvée';
            $_SESSION['message_type'] = 'danger';
            redirect(APP_URL . '/index.php?page=admin-reservations');
        }
        
        $this->reservationModel->markAsReturned($id);
        $this->bookModel->increaseAvailableQuantity($reservation['book_id']);
        
        logAction('book_returned', 'reservation', $id, "Book ID: " . $reservation['book_id']);
        
        $_SESSION['message'] = 'Livre marqué comme retourné';
        $_SESSION['message_type'] = 'success';
        redirect(APP_URL . '/index.php?page=admin-reservations');
    }
    
    /**
     * Gestion des catégories
     */
    public function categories() {
        $categories = $this->categoryModel->getAll();
        
        $pageTitle = "Gestion des Catégories";
        
        $this->renderAdminPage('admin/categories/list.php', array(
            'pageTitle' => $pageTitle,
            'categories' => $categories
        ));
    }
    
    /**
     * Créer une catégorie
     */
    public function createCategory() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            ensure_csrf();
            
            $name = trim($_POST['name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            
            if (!$name) {
                $_SESSION['message'] = 'Le nom de la catégorie est obligatoire';
                $_SESSION['message_type'] = 'danger';
            } else {
                $id = $this->categoryModel->create(['name' => $name, 'description' => $description]);
                logAction('category_created', 'category', $id, "Name: $name");
                
                $_SESSION['message'] = 'Catégorie créée avec succès';
                $_SESSION['message_type'] = 'success';
            }
            
            redirect(APP_URL . '/index.php?page=admin-categories');
        }
        
        $pageTitle = "Ajouter une Catégorie";
        $category = null;
        
        $this->renderAdminPage('admin/categories/form.php', array(
            'pageTitle' => $pageTitle,
            'category' => $category
        ));
    }
    
    /**
     * Éditer une catégorie
     */
    public function editCategory($id) {
        $category = $this->categoryModel->findById($id);
        
        if (!$category) {
            $_SESSION['message'] = 'Catégorie non trouvée';
            $_SESSION['message_type'] = 'danger';
            redirect(APP_URL . '/index.php?page=admin-categories');
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            ensure_csrf();
            
            $name = trim($_POST['name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            
            if (!$name) {
                $_SESSION['message'] = 'Le nom est obligatoire';
                $_SESSION['message_type'] = 'danger';
            } else {
                $this->categoryModel->update($id, ['name' => $name, 'description' => $description]);
                logAction('category_updated', 'category', $id, "Name: $name");
                
                $_SESSION['message'] = 'Catégorie mise à jour';
                $_SESSION['message_type'] = 'success';
                redirect(APP_URL . '/index.php?page=admin-categories');
            }
        }
        
        $pageTitle = "Éditer: " . $category['name'];
        
        $this->renderAdminPage('admin/categories/form.php', array(
            'pageTitle' => $pageTitle,
            'category' => $category
        ));
    }
    
    /**
     * Supprimer une catégorie
     */
    public function deleteCategory($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(APP_URL . '/index.php?page=admin-categories');
        }
        
        ensure_csrf();
        
        $category = $this->categoryModel->findById($id);
        if (!$category) {
            $_SESSION['message'] = 'Catégorie non trouvée';
            $_SESSION['message_type'] = 'danger';
        } else {
            $this->categoryModel->delete($id);
            logAction('category_deleted', 'category', $id, "Name: " . $category['name']);
            
            $_SESSION['message'] = 'Catégorie supprimée';
            $_SESSION['message_type'] = 'success';
        }
        
        redirect(APP_URL . '/index.php?page=admin-categories');
    }
    
    /**
     * Render admin page with layout wrapper
     */
    protected function renderAdminPage($viewPath, $data = []) {
        // Extract data to variables
        extract($data);
        
        // Set page title
        if (!isset($pageTitle)) {
            $pageTitle = 'Admin';
        }
        
        // Start output buffering to capture the content
        ob_start();
        require VIEWS_PATH . '/' . $viewPath;
        $content = ob_get_clean();
        
        // Now render within admin layout
        require VIEWS_PATH . '/admin/layout.php';
    }}