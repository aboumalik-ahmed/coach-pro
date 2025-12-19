// ============================================
// MENU MOBILE
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const navLinks = document.getElementById('navLinks');
    
    if (mobileMenuBtn) {
        mobileMenuBtn.addEventListener('click', function() {
            navLinks.classList.toggle('active');
        });
    }
});

// ============================================
// VALIDATION DES FORMULAIRES
// ============================================

// Regex patterns
const patterns = {
    email: /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/,
    phone: /^0[5-7][0-9]{8}$/,
    password: /^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/,
    name: /^[a-zA-ZÀ-ÿ\s'-]{2,}$/
};

// Valider email
function validateEmail(email) {
    return patterns.email.test(email);
}

// Valider téléphone
function validatePhone(phone) {
    return patterns.phone.test(phone);
}

// Valider mot de passe
function validatePassword(password) {
    return patterns.password.test(password);
}

// Valider nom
function validateName(name) {
    return patterns.name.test(name);
}

// Afficher erreur
function showError(input, message) {
    const formGroup = input.parentElement;
    const errorElement = formGroup.querySelector('.form-error');
    
    input.classList.add('error');
    if (errorElement) {
        errorElement.textContent = message;
        errorElement.style.display = 'block';
    }
}

// Supprimer erreur
function removeError(input) {
    const formGroup = input.parentElement;
    const errorElement = formGroup.querySelector('.form-error');
    
    input.classList.remove('error');
    if (errorElement) {
        errorElement.style.display = 'none';
    }
}

// Validation du formulaire d'inscription
const registerForm = document.getElementById('registerForm');
if (registerForm) {
    registerForm.addEventListener('submit', function(e) {
        let isValid = true;
        
        // Nom
        const nom = document.getElementById('nom');
        if (nom && !validateName(nom.value)) {
            showError(nom, 'Nom invalide');
            isValid = false;
        } else if (nom) {
            removeError(nom);
        }
        
        // Prénom
        const prenom = document.getElementById('prenom');
        if (prenom && !validateName(prenom.value)) {
            showError(prenom, 'Prénom invalide');
            isValid = false;
        } else if (prenom) {
            removeError(prenom);
        }
        
        // Email
        const email = document.getElementById('email');
        if (email && !validateEmail(email.value)) {
            showError(email, 'Email invalide');
            isValid = false;
        } else if (email) {
            removeError(email);
        }
        
        // Téléphone
        const phone = document.getElementById('phone');
        if (phone && !validatePhone(phone.value)) {
            showError(phone, 'Téléphone invalide (ex: 0612345678)');
            isValid = false;
        } else if (phone) {
            removeError(phone);
        }
        
        // Mot de passe
        const password = document.getElementById('password');
        if (password && !validatePassword(password.value)) {
            showError(password, 'Mot de passe faible (min 8 caractères, 1 maj, 1 min, 1 chiffre, 1 caractère spécial)');
            isValid = false;
        } else if (password) {
            removeError(password);
        }
        
        // Âge
        const age = document.getElementById('age');
        if (age && (age.value < 10 || age.value > 99)) {
            showError(age, 'Âge invalide');
            isValid = false;
        } else if (age) {
            removeError(age);
        }
        
        if (!isValid) {
            e.preventDefault();
        }
    });
}

// Validation du formulaire de connexion
const loginForm = document.getElementById('loginForm');
if (loginForm) {
    loginForm.addEventListener('submit', function(e) {
        let isValid = true;
        
        const email = document.getElementById('email');
        if (email && !validateEmail(email.value)) {
            showError(email, 'Email invalide');
            isValid = false;
        } else if (email) {
            removeError(email);
        }
        
        const password = document.getElementById('password');
        if (password && password.value.length < 6) {
            showError(password, 'Mot de passe trop court');
            isValid = false;
        } else if (password) {
            removeError(password);
        }
        
        if (!isValid) {
            e.preventDefault();
        }
    });
}

// ============================================
// MODAL
// ============================================
function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('active');
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('active');
    }
}

// Fermer modal en cliquant en dehors
window.addEventListener('click', function(e) {
    if (e.target.classList.contains('modal')) {
        e.target.classList.remove('active');
    }
});

// ============================================
// SWEETALERT CONFIRMATIONS
// ============================================
function confirmAction(message, callback) {
    Swal.fire({
        title: 'Êtes-vous sûr?',
        text: message,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#2563eb',
        cancelButtonColor: '#ef4444',
        confirmButtonText: 'Oui, confirmer',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if (result.isConfirmed && callback) {
            callback();
        }
    });
}

// Confirmation d'annulation de réservation
const cancelButtons = document.querySelectorAll('.cancel-reservation');
cancelButtons.forEach(button => {
    button.addEventListener('click', function(e) {
        e.preventDefault();
        const url = this.href;
        
        confirmAction('Voulez-vous vraiment annuler cette réservation?', function() {
            window.location.href = url;
        });
    });
});

// ============================================
// AUTO-HIDE ALERTS
// ============================================
const alerts = document.querySelectorAll('.alert');
alerts.forEach(alert => {
    setTimeout(() => {
        alert.style.opacity = '0';
        setTimeout(() => {
            alert.style.display = 'none';
        }, 300);
    }, 5000);
});