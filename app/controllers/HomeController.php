<?php
/**
 * ============================================
 * HomeController
 * ============================================
 * 
 * Contrôle la page d'accueil
 */

// Importer les modèles
require_once MODELS_PATH . '/News.php';
require_once MODELS_PATH . '/Book.php';
require_once MODELS_PATH . '/Category.php';
require_once MODELS_PATH . '/Reservation.php';

class HomeController {
    
    /**
     * Afficher la page d'accueil
     */
    public function index() {
        $newsModel = new News();
        $bookModel = new Book();
        
        // Récupérer les actualités récentes
        $recentNews = $newsModel->getRecent(3);
        
        // Récupérer les livres populaires
        $popularBooks = $bookModel->getPopular(6);
        
        // Statistiques
        $totalBooks = $bookModel->countAll();
        $availableBooks = $bookModel->countAvailable();
        
        require VIEWS_PATH . '/home.php';
    }
    
    /**
     * Afficher le catalogue
     */
    public function catalog() {
        $bookModel = new Book();
        $categoryModel = new Category();
        
        $categories = $categoryModel->getAll();
        
        // Récupérer les critères de recherche
        $searchCriteria = [];
        if (!empty($_GET['search'])) {
            $searchCriteria['title'] = $_GET['search'];
            $searchCriteria['author'] = $_GET['author'] ?? '';
            $searchCriteria['category_id'] = $_GET['category'] ?? '';
            $books = $bookModel->search($searchCriteria);
        } elseif (!empty($_GET['category'])) {
            $books = $bookModel->getByCategory($_GET['category']);
        } else {
            $books = $bookModel->getAll(50);
        }
        
        require VIEWS_PATH . '/catalog.php';
    }
    
    /**
     * Afficher les détails d'un livre
     */
    public function bookDetail($id) {
        $bookModel = new Book();
        $book = $bookModel->findById($id);
        
        if (!$book) {
            $_SESSION['message'] = 'Livre non trouvé';
            $_SESSION['message_type'] = 'danger';
            redirect(APP_URL . '/index.php?page=catalog');
        }
        
        // Livres similaires
        $similarBooks = [];
        if (!empty($book['category_id'])) {
            $similarBooks = $bookModel->getByCategory($book['category_id'], 6);
        }

        require VIEWS_PATH . '/book-detail.php';
    }

    /**
     * Créer une réservation (côté utilisateur)
     */
    public function reserveBook() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(APP_URL . '/index.php?page=catalog');
        }

        if (!isLoggedIn()) {
            $_SESSION['message'] = 'Veuillez vous connecter pour réserver';
            $_SESSION['message_type'] = 'danger';
            redirect(APP_URL . '/index.php?page=login');
        }

        ensure_csrf();

        $userId = $_SESSION['user_id'];
        $bookId = (int)($_POST['book_id'] ?? 0);
        $startDate = $_POST['start_date'] ?? '';
        $endDate = $_POST['end_date'] ?? '';
        $notes = trim($_POST['notes'] ?? '');

        // Validation basique
        if (!$bookId || !$startDate || !$endDate) {
            $_SESSION['message'] = 'Dates et livre requis pour la réservation';
            $_SESSION['message_type'] = 'danger';
            redirect(APP_URL . '/index.php?page=book-detail&id=' . $bookId);
        }

        if (strtotime($startDate) > strtotime($endDate)) {
            $_SESSION['message'] = 'La date de début doit être antérieure à la date de fin';
            $_SESSION['message_type'] = 'danger';
            redirect(APP_URL . '/index.php?page=book-detail&id=' . $bookId);
        }

        $bookModel = new Book();
        $reservationModel = new Reservation();

        $book = $bookModel->findById($bookId);
        if (!$book) {
            $_SESSION['message'] = 'Livre introuvable';
            $_SESSION['message_type'] = 'danger';
            redirect(APP_URL . '/index.php?page=catalog');
        }

        if ($book['available_quantity'] <= 0) {
            $_SESSION['message'] = 'Le livre n\'est pas disponible pour le moment';
            $_SESSION['message_type'] = 'danger';
            redirect(APP_URL . '/index.php?page=book-detail&id=' . $bookId);
        }

        // Vérifier si l'utilisateur peut réserver
        if (!$reservationModel->canUserReserve($userId)) {
            $_SESSION['message'] = 'Vous avez atteint le nombre maximum de réservations actives';
            $_SESSION['message_type'] = 'danger';
            redirect(APP_URL . '/index.php?page=book-detail&id=' . $bookId);
        }

        try {
            $reservationId = $reservationModel->create([
                'user_id' => $userId,
                'book_id' => $bookId,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'notes' => $notes
            ]);

            logAction('reservation_created', 'reservation', $reservationId, "User: $userId, Book: $bookId");

            $_SESSION['message'] = 'Réservation enregistrée, en attente de confirmation';
            $_SESSION['message_type'] = 'success';
            redirect(APP_URL . '/index.php?page=book-detail&id=' . $bookId);

        } catch (Exception $e) {
            $_SESSION['message'] = 'Erreur lors de la création de la réservation';
            $_SESSION['message_type'] = 'danger';
            if (DEBUG_MODE) {
                $_SESSION['message'] .= ': ' . $e->getMessage();
            }
            redirect(APP_URL . '/index.php?page=book-detail&id=' . $bookId);
        }
    }
    
    /**
     * Afficher les actualités
     */
    public function news() {
        $newsModel = new News();
        
        // Utiliser 'p' pour la pagination afin d'éviter conflit avec le paramètre route 'page'
        $page = (int)($_GET['p'] ?? 1);
        $limit = 10;
        $offset = ($page - 1) * $limit;
        
        $news = $newsModel->getPublished($limit, $offset);
        
        require VIEWS_PATH . '/news.php';
    }
    
    /**
     * Afficher un article d'actualité
     */
    public function newsDetail($id) {
        $newsModel = new News();
        $news = $newsModel->findById($id);
        
        if (!$news || $news['status'] != 'published') {
            $_SESSION['message'] = 'Actualité non trouvée';
            $_SESSION['message_type'] = 'danger';
            redirect(APP_URL . '/index.php?page=news');
        }
        
        require VIEWS_PATH . '/news-detail.php';
    }
    
    /**
     * Afficher la page À propos
     */
    public function about() {
        require VIEWS_PATH . '/about.php';
    }
    
    /**
     * Afficher la page Contact
     */
    public function contact() {
        require VIEWS_PATH . '/contact.php';
    }
    
    /**
     * Traiter le formulaire de contact
     */
    public function submitContact() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(APP_URL . '/index.php?page=contact');
        }
        
        ensure_csrf();
        
        $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
        $name = trim($_POST['name'] ?? '');
        $subject = trim($_POST['subject'] ?? '');
        $message = trim($_POST['message'] ?? '');
        
        if (!$email || !$name || !$subject || !$message) {
            $_SESSION['message'] = 'Tous les champs sont obligatoires';
            $_SESSION['message_type'] = 'danger';
            redirect(APP_URL . '/index.php?page=contact');
        }
        
        // À implémenter : envoyer l'email
        logAction('contact_submitted', 'contact', null, "From: $name ($email)");
        
        $_SESSION['message'] = 'Votre message a été envoyé avec succès';
        $_SESSION['message_type'] = 'success';
        redirect(APP_URL . '/index.php?page=home');
    }
}
