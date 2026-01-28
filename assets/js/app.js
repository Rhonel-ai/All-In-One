// Gestion des formulaires
document.addEventListener('DOMContentLoaded', function() {
    
    // Formulaire de connexion
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(loginForm);
            
            try {
                const response = await fetch('../actions/login-action.php', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Connexion réussie',
                        text: 'Bienvenue !',
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        window.location.href = data.redirect;
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur',
                        text: data.message
                    });
                }
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur',
                    text: 'Une erreur est survenue'
                });
            }
        });
    }
    
    // Formulaire d'inscription client
    const registerClientForm = document.getElementById('registerClientForm');
    if (registerClientForm) {
        registerClientForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            
            if (password !== confirmPassword) {
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur',
                    text: 'Les mots de passe ne correspondent pas'
                });
                return;
            }
            
            const formData = new FormData(registerClientForm);
            
            try {
                const response = await fetch('../actions/register-client-action.php', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Inscription réussie',
                        text: 'Votre compte a été créé avec succès !',
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        window.location.href = data.redirect;
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur',
                        text: data.message
                    });
                }
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur',
                    text: 'Une erreur est survenue'
                });
            }
        });
    }
    
    // Formulaire d'inscription entreprise
    const registerCompanyForm = document.getElementById('registerCompanyForm');
    if (registerCompanyForm) {
        registerCompanyForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            
            if (password !== confirmPassword) {
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur',
                    text: 'Les mots de passe ne correspondent pas'
                });
                return;
            }
            
            const formData = new FormData(registerCompanyForm);
            
            try {
                const response = await fetch('../actions/register-company-action.php', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Inscription réussie',
                        text: 'Votre compte a été créé avec succès !',
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        window.location.href = data.redirect;
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur',
                        text: data.message
                    });
                }
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur',
                    text: 'Une erreur est survenue'
                });
            }
        });
    }
    
    // Recherche avec filtrage à partir de 3 caractères
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            const searchValue = e.target.value;
            
            // Auto-submit si au moins 3 caractères ou vide
            if (searchValue.length >= 3 || searchValue.length === 0) {
                // Attendre un peu avant de soumettre (debounce)
                clearTimeout(searchInput.timeout);
                searchInput.timeout = setTimeout(() => {
                    document.getElementById('searchForm').submit();
                }, 500);
            }
        });
    }
});

// Fonction pour supprimer un client avec confirmation SweetAlert
function deleteClient(clientId, clientName) {
    Swal.fire({
        title: 'Êtes-vous sûr ?',
        html: `Voulez-vous vraiment supprimer <strong>${clientName}</strong> ?<br><small>Cette action est irréversible.</small>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Oui, supprimer',
        cancelButtonText: 'Annuler',
        reverseButtons: true
    }).then(async (result) => {
        if (result.isConfirmed) {
            try {
                const formData = new FormData();
                formData.append('client_id', clientId);
                
                const response = await fetch('../actions/delete-client.php', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();
                
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Supprimé !',
                        text: 'Le client a été supprimé avec succès.',
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur',
                        text: data.message
                    });
                }
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur',
                    text: 'Une erreur est survenue lors de la suppression'
                });
            }
        }
    });
}

// Validation en temps réel des mots de passe
document.addEventListener('DOMContentLoaded', function() {
    const passwordInputs = document.querySelectorAll('input[type="password"]');
    
    passwordInputs.forEach(input => {
        input.addEventListener('input', function() {
            const confirmInput = document.getElementById('confirm_password');
            const passwordInput = document.getElementById('password');
            
            if (confirmInput && passwordInput && confirmInput.value) {
                if (confirmInput.value !== passwordInput.value) {
                    confirmInput.setCustomValidity('Les mots de passe ne correspondent pas');
                } else {
                    confirmInput.setCustomValidity('');
                }
            }
        });
    });
});