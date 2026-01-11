/**
 * Script principal de l'application
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // Gestion des formulaires
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Traitement...';
                submitBtn.disabled = true;
            }
        });
    });
    
    // Confirmation pour les actions importantes
    const confirmButtons = document.querySelectorAll('[data-confirm]');
    confirmButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            const message = this.getAttribute('data-confirm');
            if (!confirm(message)) {
                e.preventDefault();
            }
        });
    });
    
    // Gestion des dates
    const dateInputs = document.querySelectorAll('input[type="date"]');
    dateInputs.forEach(input => {
        if (!input.value) {
            input.valueAsDate = new Date();
        }
    });
    
    // Calcul des frais d'inscription
    const niveauSelect = document.getElementById('niveau');
    const filiereSelect = document.getElementById('filiere');
    const montantSpan = document.getElementById('montantFrais');
    
    if (niveauSelect && montantSpan) {
        function calculerFrais() {
            const niveau = niveauSelect.value;
            let montant = 1500.00; // Par défaut pour CP
            
            if (niveau.includes('CS')) {
                montant = 1200.00;
            }
            
            // Pour les réinscriptions
            const type = document.querySelector('input[name="type"]') ? 
                         document.querySelector('input[name="type"]').value : '';
            if (type === 'reinscription') {
                montant = 800.00;
            }
            
            montantSpan.textContent = montant.toFixed(2);
        }
        
        niveauSelect.addEventListener('change', calculerFrais);
        if (filiereSelect) {
            filiereSelect.addEventListener('change', calculerFrais);
        }
        
        calculerFrais(); // Initialiser
    }
    
    // Affichage des mots de passe
    const togglePasswordButtons = document.querySelectorAll('.toggle-password');
    togglePasswordButtons.forEach(button => {
        button.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const targetInput = document.getElementById(targetId);
            
            if (targetInput.type === 'password') {
                targetInput.type = 'text';
                this.innerHTML = '<i class="fas fa-eye-slash"></i>';
            } else {
                targetInput.type = 'password';
                this.innerHTML = '<i class="fas fa-eye"></i>';
            }
        });
    });
    
    // Auto-dismiss des alertes après 5 secondes
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
        alerts.forEach(alert => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
    
    // Gestion des onglets dans les formulaires
    const tabButtons = document.querySelectorAll('[data-bs-toggle="tab"]');
    tabButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const target = this.getAttribute('data-bs-target');
            const tabPane = document.querySelector(target);
            
            // Cacher tous les onglets
            document.querySelectorAll('.tab-pane').forEach(pane => {
                pane.classList.remove('show', 'active');
            });
            
            // Désactiver tous les boutons d'onglets
            document.querySelectorAll('[data-bs-toggle="tab"]').forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Activer l'onglet courant
            this.classList.add('active');
            tabPane.classList.add('show', 'active');
        });
    });
    
    // Validation des fichiers uploadés
    const fileInputs = document.querySelectorAll('input[type="file"]');
    fileInputs.forEach(input => {
        input.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                // Vérification de la taille (5MB max)
                const maxSize = 5 * 1024 * 1024; // 5MB en bytes
                if (file.size > maxSize) {
                    alert('Le fichier est trop volumineux (max 5MB)');
                    this.value = '';
                }
                
                // Vérification du type
                const allowedTypes = ['application/pdf', 'image/jpeg', 'image/png', 'image/gif'];
                if (!allowedTypes.includes(file.type)) {
                    alert('Type de fichier non autorisé. Seuls PDF, JPG, PNG et GIF sont acceptés.');
                    this.value = '';
                }
            }
        });
    });
});

// Fonction pour afficher une notification
function showNotification(message, type = 'success') {
    const alertClass = type === 'success' ? 'alert-success' : 
                      type === 'error' ? 'alert-danger' : 
                      type === 'warning' ? 'alert-warning' : 'alert-info';
    
    const notification = document.createElement('div');
    notification.className = `alert ${alertClass} alert-dismissible fade show`;
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    const container = document.querySelector('.container') || document.body;
    container.insertBefore(notification, container.firstChild);
    
    setTimeout(() => {
        notification.remove();
    }, 5000);
}

// Fonction pour formater les dates
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('fr-FR', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric'
    });
}

// Fonction pour formater les montants
function formatCurrency(amount) {
    return new Intl.NumberFormat('fr-FR', {
        style: 'currency',
        currency: 'MAD',
        minimumFractionDigits: 2
    }).format(amount);
}