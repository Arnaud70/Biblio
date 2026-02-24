<?php
/**
 * ============================================
 * BookController
 * ============================================
 * 
 * CRUD complet pour les livres
 * Admin uniquement
 */

// Importer les modèles
require_once MODELS_PATH . '/Book.php';
require_once MODELS_PATH . '/Category.php';

class BookController {
    
    protected $bookModel;
    protected $categoryModel;
    
    public function __construct() {
        if (!isAdmin()) {
            redirect(APP_URL . '/index.php?page=login');
        }
        
        $this->bookModel = new Book();
        $this->categoryModel = new Category();
    }
    
    /**
     * Afficher la liste des livres (admin)
     */
    public function list() {
        // Utiliser 'p' pour le numéro de page afin d'éviter le conflit avec le paramètre de route 'page'
        $page = (int)($_GET['p'] ?? 1);
        $limit = 20;
        $offset = ($page - 1) * $limit;
        
        $books = $this->bookModel->getAll($limit, $offset);
        $totalBooks = $this->bookModel->countAll();
        $totalPages = ceil($totalBooks / $limit);
        
        $pageTitle = "Gestion des Livres";
        
        $this->renderAdminPage('admin/books/list.php', array(
            'pageTitle' => $pageTitle,
            'books' => $books,
            'totalBooks' => $totalBooks,
            'totalPages' => $totalPages,
            'currentPage' => $page
        ));
    }
    
    /**
     * Afficher le formulaire de création
     */
    public function create() {
        $categories = $this->categoryModel->getAll();
        $book = null;
        
        $pageTitle = "Ajouter un Livre";
        
        $this->renderAdminPage('admin/books/form.php', array(
            'pageTitle' => $pageTitle,
            'categories' => $categories,
            'book' => $book,
            'isEdit' => false
        ));
    }
    
    /**
     * Enregistrer un nouveau livre
     */
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(APP_URL . '/index.php?page=admin-books');
        }
        
        ensure_csrf();
        
        $title = trim($_POST['title'] ?? '');
        $author = trim($_POST['author'] ?? '');
        $isbn = trim($_POST['isbn'] ?? '');
        $category_id = $_POST['category_id'] ?? null;
        $description = trim($_POST['description'] ?? '');
        $publisher = trim($_POST['publisher'] ?? '');
        $publication_year = $_POST['publication_year'] ?? null;
        $pages = $_POST['pages'] ?? null;
        $quantity = $_POST['quantity'] ?? 1;
        
        // Validation
        if (!$title || !$author || !$category_id) {
            $_SESSION['message'] = 'Titre, auteur et catégorie sont obligatoires';
            $_SESSION['message_type'] = 'danger';
            redirect(APP_URL . '/index.php?page=admin-books-create');
        }
        
        // Vérifier ISBN unique
        if ($isbn && $this->bookModel->isbnExists($isbn)) {
            $_SESSION['message'] = 'Un livre avec cet ISBN existe déjà';
            $_SESSION['message_type'] = 'danger';
            redirect(APP_URL . '/index.php?page=admin-books-create');
        }
        
        // Traiter l'upload d'image
        $cover_image = null;
        if (!empty($_FILES['cover_image']['name'])) {
            $cover_image = $this->handleImageUpload($_FILES['cover_image']);
            if (!$cover_image) {
                $_SESSION['message'] = 'Erreur lors de l\'upload de l\'image';
                $_SESSION['message_type'] = 'danger';
                redirect(APP_URL . '/index.php?page=admin-books-create');
            }
        }
        // Traiter l'upload du document (PDF)
        $document = null;
        if (!empty($_FILES['document']['name'])) {
            $document = $this->handleDocumentUpload($_FILES['document']);
            if (!$document) {
                $_SESSION['message'] = 'Erreur lors de l\'upload du document (PDF)';
                $_SESSION['message_type'] = 'danger';
                redirect(APP_URL . '/index.php?page=admin-books-create');
            }
        }
        
        try {
            $id = $this->bookModel->create([
                'title' => $title,
                'author' => $author,
                'isbn' => $isbn,
                'category_id' => $category_id,
                'description' => $description,
                'publisher' => $publisher,
                'publication_year' => $publication_year,
                'pages' => $pages,
                'quantity' => $quantity,
                'cover_image' => $cover_image,
                'document' => $document
            ]);
            
            logAction('book_created', 'book', $id, "Title: $title");
            
            $_SESSION['message'] = 'Livre ajouté avec succès';
            $_SESSION['message_type'] = 'success';
            redirect(APP_URL . '/index.php?page=admin-books');
            
        } catch (Exception $e) {
            $_SESSION['message'] = 'Erreur lors de l\'ajout du livre';
            $_SESSION['message_type'] = 'danger';
            if (DEBUG_MODE) {
                $_SESSION['message'] .= ': ' . $e->getMessage();
            }
            redirect(APP_URL . '/index.php?page=admin-books-create');
        }
    }
    
    /**
     * Afficher le formulaire d'édition
     */
    public function edit($id) {
        $book = $this->bookModel->findById($id);
        
        if (!$book) {
            $_SESSION['message'] = 'Livre non trouvé';
            $_SESSION['message_type'] = 'danger';
            redirect(APP_URL . '/index.php?page=admin-books');
        }
        
        $categories = $this->categoryModel->getAll();
        
        $pageTitle = "Éditer: " . $book['title'];
        
        $this->renderAdminPage('admin/books/form.php', array(
            'pageTitle' => $pageTitle,
            'book' => $book,
            'categories' => $categories,
            'isEdit' => true
        ));
    }
    
    /**
     * Mettre à jour un livre
     */
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(APP_URL . '/index.php?page=admin-books');
        }
        
        ensure_csrf();
        
        $book = $this->bookModel->findById($id);
        if (!$book) {
            $_SESSION['message'] = 'Livre non trouvé';
            $_SESSION['message_type'] = 'danger';
            redirect(APP_URL . '/index.php?page=admin-books');
        }
        
        $title = trim($_POST['title'] ?? '');
        $author = trim($_POST['author'] ?? '');
        $isbn = trim($_POST['isbn'] ?? '');
        $category_id = $_POST['category_id'] ?? null;
        $description = trim($_POST['description'] ?? '');
        $publisher = trim($_POST['publisher'] ?? '');
        $publication_year = $_POST['publication_year'] ?? null;
        $pages = $_POST['pages'] ?? null;
        $quantity = $_POST['quantity'] ?? 1;
        
        // Validation
        if (!$title || !$author || !$category_id) {
            $_SESSION['message'] = 'Titre, auteur et catégorie sont obligatoires';
            $_SESSION['message_type'] = 'danger';
            redirect(APP_URL . '/index.php?page=admin-books-edit&id=' . $id);
        }
        
        // Vérifier ISBN unique (sauf pour le livre actuel)
        if ($isbn && $isbn !== $book['isbn'] && $this->bookModel->isbnExists($isbn, $id)) {
            $_SESSION['message'] = 'Un autre livre avec cet ISBN existe déjà';
            $_SESSION['message_type'] = 'danger';
            redirect(APP_URL . '/index.php?page=admin-books-edit&id=' . $id);
        }
        
        // Traiter l'upload d'image
        $cover_image = $book['cover_image'];
        if (!empty($_FILES['cover_image']['name'])) {
            $newImage = $this->handleImageUpload($_FILES['cover_image']);
            if ($newImage) {
                // Supprimer l'ancienne image
                if ($cover_image && file_exists(UPLOADS_PATH . '/' . $cover_image)) {
                    unlink(UPLOADS_PATH . '/' . $cover_image);
                }
                $cover_image = $newImage;
            }
        }
        // Traiter l'upload du document (PDF)
        $document = $book['document'] ?? null;
        if (!empty($_FILES['document']['name'])) {
            $newDoc = $this->handleDocumentUpload($_FILES['document']);
            if ($newDoc) {
                // Supprimer l'ancien document
                if ($document && file_exists(UPLOADS_PATH . '/' . $document)) {
                    unlink(UPLOADS_PATH . '/' . $document);
                }
                $document = $newDoc;
            } else {
                $_SESSION['message'] = 'Erreur lors de l\'upload du document (PDF)';
                $_SESSION['message_type'] = 'danger';
                redirect(APP_URL . '/index.php?page=admin-books-edit&id=' . $id);
            }
        }
        
        try {
            $this->bookModel->update($id, [
                'title' => $title,
                'author' => $author,
                'isbn' => $isbn,
                'category_id' => $category_id,
                'description' => $description,
                'publisher' => $publisher,
                'publication_year' => $publication_year,
                'pages' => $pages,
                'quantity' => $quantity,
                'cover_image' => $cover_image,
                'document' => $document
            ]);
            
            logAction('book_updated', 'book', $id, "Title: $title");
            
            $_SESSION['message'] = 'Livre mis à jour avec succès';
            $_SESSION['message_type'] = 'success';
            redirect(APP_URL . '/index.php?page=admin-books');
            
        } catch (Exception $e) {
            $_SESSION['message'] = 'Erreur lors de la mise à jour';
            $_SESSION['message_type'] = 'danger';
            redirect(APP_URL . '/index.php?page=admin-books-edit&id=' . $id);
        }
    }
    
    /**
     * Supprimer un livre
     */
    public function delete($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(APP_URL . '/index.php?page=admin-books');
        }
        
        ensure_csrf();
        
        $book = $this->bookModel->findById($id);
        if (!$book) {
            $_SESSION['message'] = 'Livre non trouvé';
            $_SESSION['message_type'] = 'danger';
            redirect(APP_URL . '/index.php?page=admin-books');
        }
        
        try {
            // Soft delete
            $this->bookModel->delete($id);
            
            logAction('book_deleted', 'book', $id, "Title: " . $book['title']);
            
            $_SESSION['message'] = 'Livre supprimé avec succès';
            $_SESSION['message_type'] = 'success';
            
        } catch (Exception $e) {
            $_SESSION['message'] = 'Erreur lors de la suppression';
            $_SESSION['message_type'] = 'danger';
        }
        
        redirect(APP_URL . '/index.php?page=admin-books');
    }
    
    /**
     * Traiter l'upload d'image
     */
    private function handleImageUpload($file) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }
        
        // Vérifier le type
        if (!in_array($file['type'], ALLOWED_IMAGE_TYPES)) {
            return null;
        }
        
        // Vérifier la taille
        if ($file['size'] > MAX_UPLOAD_SIZE) {
            return null;
        }
        
        // Générer un nom unique
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid('book_') . '.' . $ext;
        
        $destination = UPLOADS_PATH . '/' . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $destination)) {
            return $filename;
        }
        
        return null;
    }

    /**
     * Traiter l'upload d'un document (PDF)
     */
    private function handleDocumentUpload($file) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        // Vérifier le type
        if (!in_array($file['type'], ALLOWED_DOC_TYPES)) {
            return null;
        }

        // Vérifier la taille
        if ($file['size'] > MAX_DOC_UPLOAD_SIZE) {
            return null;
        }

        // Créer le dossier docs s'il n'existe pas
        $docsDir = UPLOADS_PATH . '/docs';
        if (!is_dir($docsDir)) {
            @mkdir($docsDir, 0755, true);
        }

        // Générer un nom unique
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid('doc_') . '.' . $ext;

        $destination = $docsDir . '/' . $filename;

        if (move_uploaded_file($file['tmp_name'], $destination)) {
            return 'docs/' . $filename;
        }

        return null;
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