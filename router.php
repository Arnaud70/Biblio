<?php
/**
 * ============================================
 * Router - Routage des requêtes
 * ============================================
 * 
 * Système simple de routage basé sur les paramètres GET
 * Gère les requêtes vers les contrôleurs appropriés
 */

// ============================================
// Importer les contrôleurs
// ============================================
require_once CONTROLLERS_PATH . '/HomeController.php';
require_once CONTROLLERS_PATH . '/AuthController.php';
require_once CONTROLLERS_PATH . '/BookController.php';
require_once CONTROLLERS_PATH . '/AdminController.php';

class Router {
    
    /**
     * Résoudre et dispatcher une requête
     */
    public function dispatch() {
        $page = $_GET['page'] ?? 'home';
        $action = $_GET['action'] ?? null;
        $id = $_GET['id'] ?? null;
        
        // Nettoyer les paramètres
        $page = preg_replace('/[^a-z0-9\-_]/i', '', $page);
        
        // Pages publiques
        switch ($page) {
            case 'home':
                $this->handleHomeController('index');
                break;
                
            case 'catalog':
                $this->handleHomeController('catalog');
                break;
                
            case 'book-detail':
                $this->handleHomeController('bookDetail', $id);
                break;

            case 'book':
                // Endpoint POST pour les actions liées au livre (réservation)
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'reserve') {
                    $this->require_login();
                    $this->handleHomeController('reserveBook');
                } else {
                    $this->redirect('catalog');
                }
                break;
                
            case 'news':
                $this->handleHomeController('news');
                break;
                
            case 'news-detail':
                $this->handleHomeController('newsDetail', $id);
                break;
                
            case 'about':
                $this->handleHomeController('about');
                break;
                
            case 'contact':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $this->handleHomeController('submitContact');
                } else {
                    $this->handleHomeController('contact');
                }
                break;
            
            // Authentification
            case 'register':
                $this->handleAuthController('register');
                break;
                
            case 'login':
                $this->handleAuthController('login');
                break;
                
            case 'logout':
                $this->handleAuthController('logout');
                break;
                
            case 'profile':
                $this->require_login();
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $this->handleAuthController('updateProfile');
                } else {
                    $this->handleAuthController('profile');
                }
                break;
                
            case 'change-password':
                $this->require_login();
                $this->handleAuthController('changePassword');
                break;
                
            case 'return-book':
                $this->require_login();
                $this->handleAuthController('returnBook');
                break;
            
            // Admin - Dashboard
            case 'admin-dashboard':
                $this->require_admin();
                $this->handleAdminController('dashboard');
                break;
            
            // Admin - Livres
            case 'admin-books':
                $this->require_admin();
                $this->handleBookController('list');
                break;
                
            case 'admin-books-create':
                $this->require_admin();
                $this->handleBookController('create');
                break;
                
            case 'admin-books-store':
                $this->require_admin();
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $this->handleBookController('store');
                } else {
                    $this->redirect('admin-books');
                }
                break;
                
            case 'admin-books-edit':
                $this->require_admin();
                $this->handleBookController('edit', $id);
                break;
                
            case 'admin-books-update':
                $this->require_admin();
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id) {
                    $this->handleBookController('update', $id);
                } else {
                    $this->redirect('admin-books');
                }
                break;
                
            case 'admin-books-delete':
                $this->require_admin();
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id) {
                    $this->handleBookController('delete', $id);
                } else {
                    $this->redirect('admin-books');
                }
                break;
            
            // Admin - Utilisateurs
            case 'admin-users':
                $this->require_admin();
                $this->handleAdminController('users');
                break;
                
            case 'admin-user-detail':
                $this->require_admin();
                $this->handleAdminController('userDetail', $id);
                break;
                
            case 'admin-user-update':
                $this->require_admin();
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id) {
                    $this->handleAdminController('updateUser', $id);
                } else {
                    $this->redirect('admin-users');
                }
                break;
                
            case 'admin-user-delete':
                $this->require_admin();
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id) {
                    $this->handleAdminController('deleteUser', $id);
                } else {
                    $this->redirect('admin-users');
                }
                break;
            
            // Admin - Réservations
            case 'admin-reservations':
                $this->require_admin();
                $this->handleAdminController('reservations');
                break;
                
            case 'admin-reservation-detail':
                $this->require_admin();
                $this->handleAdminController('reservationDetail', $id);
                break;
                
            case 'admin-reservation-confirm':
                $this->require_admin();
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id) {
                    $this->handleAdminController('confirmReservation', $id);
                } else {
                    $this->redirect('admin-reservations');
                }
                break;
                
            case 'admin-reservation-reject':
                $this->require_admin();
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id) {
                    $this->handleAdminController('rejectReservation', $id);
                } else {
                    $this->redirect('admin-reservations');
                }
                break;
                
            case 'admin-reservation-return':
                $this->require_admin();
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id) {
                    $this->handleAdminController('markAsReturned', $id);
                } else {
                    $this->redirect('admin-reservations');
                }
                break;
            
            // Admin - Catégories
            case 'admin-categories':
                $this->require_admin();
                $this->handleAdminController('categories');
                break;
                
            case 'admin-category-create':
                $this->require_admin();
                $this->handleAdminController('createCategory');
                break;
                
            case 'admin-category-edit':
                $this->require_admin();
                $this->handleAdminController('editCategory', $id);
                break;
                
            case 'admin-category-delete':
                $this->require_admin();
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id) {
                    $this->handleAdminController('deleteCategory', $id);
                } else {
                    $this->redirect('admin-categories');
                }
                break;
            
            default:
                // Rediriger vers la page d'accueil
                $this->redirect('home');
        }
    }
    
    /**
     * Exécuter une action du HomeController
     */
    private function handleHomeController($method, $id = null) {
        try {
            $controller = new HomeController();
            if ($id) {
                $controller->$method($id);
            } else {
                $controller->$method();
            }
        } catch (Exception $e) {
            if (DEBUG_MODE) {
                die("Error: " . $e->getMessage());
            }
            $this->redirect('home');
        }
    }
    
    /**
     * Exécuter une action du AuthController
     */
    private function handleAuthController($method) {
        try {
            $controller = new AuthController();
            $controller->$method();
        } catch (Exception $e) {
            if (DEBUG_MODE) {
                die("Error: " . $e->getMessage());
            }
            $this->redirect('login');
        }
    }
    
    /**
     * Exécuter une action du BookController
     */
    private function handleBookController($method, $id = null) {
        try {
            $controller = new BookController();
            if ($id) {
                $controller->$method($id);
            } else {
                $controller->$method();
            }
        } catch (Exception $e) {
            if (DEBUG_MODE) {
                die("Error: " . $e->getMessage());
            }
            $_SESSION['message'] = 'Une erreur s\'est produite';
            $_SESSION['message_type'] = 'danger';
            $this->redirect('admin-books');
        }
    }
    
    /**
     * Exécuter une action du AdminController
     */
    private function handleAdminController($method, $id = null) {
        try {
            $controller = new AdminController();
            if ($id) {
                $controller->$method($id);
            } else {
                $controller->$method();
            }
        } catch (Exception $e) {
            if (DEBUG_MODE) {
                die("Error: " . $e->getMessage());
            }
            $_SESSION['message'] = 'Une erreur s\'est produite';
            $_SESSION['message_type'] = 'danger';
            $this->redirect('admin-dashboard');
        }
    }
    
    /**
     * Vérifier que l'utilisateur est connecté
     */
    private function require_login() {
        if (!isLoggedIn()) {
            redirect(APP_URL . '/index.php?page=login');
        }
    }
    
    /**
     * Vérifier que l'utilisateur est admin
     */
    private function require_admin() {
        if (!isAdmin()) {
            redirect(APP_URL . '/index.php?page=login');
        }
    }
    
    /**
     * Redirection simple
     */
    private function redirect($page) {
        redirect(APP_URL . '/index.php?page=' . $page);
    }
}
