/**
 * ============================================
 * Application JavaScript - app.js
 * ============================================
 * 
 * Fonctionnalités communes et utilitaires
 */

// Configuration globale
const APP = {
    baseUrl:(() => {
        const path = window.location.pathname;
        const parts = path.split('/');
        return '/' + parts[1]; // Assumes /biblio/index.php structure
    })(),
    
    MESSAGES: {
        confirmDelete: 'Êtes-vous sûr(e) de vouloir supprimer cet élément ?',
        error: 'Une erreur est survenue. Veuillez réessayer.',
        success: 'Opération réussie !',
        loading: 'Chargement...'
    }
};

/**
 * Afficher un message de confirmation
 */
function confirmAction(message = APP.MESSAGES.confirmDelete) {
    return confirm(message);
}

/**
 * Rediriger vers une page
 */
function goToPage(page, params = {}) {
    let url = APP.baseUrl + '/index.php?page=' + page;
    
    for (const [key, value] of Object.entries(params)) {
        if (value) {
            url += '&' + key + '=' + encodeURIComponent(value);
        }
    }
    
    window.location.href = url;
}

/**
 * Afficher/masquer les éléments du formulaire
 */
function toggleFormGroup(elementId, show) {
    const element = document.getElementById(elementId);
    if (element) {
        element.style.display = show ? 'block' : 'none';
    }
}

/**
 * Vérifier qu'un champ n'est pas vide
 */
function validateRequired(fieldId, message) {
    const field = document.getElementById(fieldId);
    if (!field || !field.value.trim()) {
        alert(message || 'Ce champ est obligatoire');
        return false;
    }
    return true;
}

/**
 * Vérifier un email
 */
function validateEmail(email) {
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return regex.test(email);
}

/**
 * Vérifier un mot de passe
 */
function validatePassword(password, minLength = 6) {
    return password && password.length >= minLength;
}

/**
 * Ajouter une classe à un élément
 */
function addClass(elementId, className) {
    const element = document.getElementById(elementId);
    if (element) {
        element.classList.add(className);
    }
}

/**
 * Supprimer une classe d'un élément
 */
function removeClass(elementId, className) {
    const element = document.getElementById(elementId);
    if (element) {
        element.classList.remove(className);
    }
}

/**
 * Basculer une classe
 */
function toggleClass(elementId, className) {
    const element = document.getElementById(elementId);
    if (element) {
        element.classList.toggle(className);
    }
}

/**
 * Ouvrir le sidebar mobile
 */
function toggleMobileSidebar() {
    const sidebar = document.querySelector('.admin-sidebar');
    if (sidebar) {
        sidebar.classList.toggle('open');
    }
}

/**
 * Fermer les messages d'alerte
 */
document.addEventListener('DOMContentLoaded', function() {
    // Fermer les alertes après 5 secondes
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            if (alert.querySelector('.alert-close')) {
                alert.remove();
            }
        }, 5000);
    });
    
    // Gestion des boutons de fermeture d'alerte
    document.querySelectorAll('.alert-close').forEach(btn => {
        btn.addEventListener('click', function() {
            this.closest('.alert').remove();
        });
    });
    
    // Validation des formulaires côté client
    const forms = document.querySelectorAll('form[data-validate="true"]');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const requiredFields = this.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('error');
                    isValid = false;
                } else {
                    field.classList.remove('error');
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Veuillez remplir tous les champs obligatoires');
            }
        });
    });
});

/**
 * Soumettre un formulaire de suppression
 */
function submitDeleteForm(formId) {
    const form = document.getElementById(formId);
    if (form && confirmAction(APP.MESSAGES.confirmDelete)) {
        form.submit();
    }
}

/**
 * Formatage d'une date
 */
function formatDate(dateString, format = 'DD/MM/YYYY') {
    const date = new Date(dateString);
    const day = String(date.getDate()).padStart(2, '0');
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const year = date.getFullYear();
    
    return format
        .replace('DD', day)
        .replace('MM', month)
        .replace('YYYY', year);
}

/**
 * Troncature de texte
 */
function truncateText(text, length = 100) {
    if (text && text.length > length) {
        return text.substring(0, length) + '...';
    }
    return text;
}

/**
 * Copier du texte dans le presse-papiers
 */
function copyToClipboard(text) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text)
            .then(() => alert('Copié dans le presse-papiers'))
            .catch(() => alert('Erreur lors de la copie'));
    }
}

/**
 * Exporter un tableau en CSV
 */
function exportTableToCSV(tableId, filename = 'export.csv') {
    const table = document.getElementById(tableId);
    if (!table) return;
    
    let csv = [];
    const rows = table.querySelectorAll('tr');
    
    rows.forEach(row => {
        let rowData = [];
        const cells = row.querySelectorAll('th, td');
        cells.forEach(cell => {
            rowData.push('"' + cell.textContent.trim() + '"');
        });
        csv.push(rowData.join(','));
    });
    
    // Créer et télécharger le fichier
    const csvContent = csv.join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    
    link.setAttribute('href', url);
    link.setAttribute('download', filename);
    link.style.visibility = 'hidden';
    
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

/**
 * Imprimer une page
 */
function printPage() {
    window.print();
}

/**
 * Dark mode toggle (optionnel)
 */
function toggleDarkMode() {
    document.body.classList.toggle('dark-mode');
    const isDark = document.body.classList.contains('dark-mode');
    localStorage.setItem('darkMode', isDark);
}

// Charger le paramètre dark mode au chargement
window.addEventListener('load', function() {
    const isDark = localStorage.getItem('darkMode') === 'true';
    if (isDark) {
        document.body.classList.add('dark-mode');
    }
});
