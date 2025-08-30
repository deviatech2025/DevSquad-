// ====================================================================================
// ======================= INITIALISATION GÉNÉRALE ========================
// ====================================================================================

// Initialisation des icônes Lucide
lucide.createIcons();

// ====================================================================================
// ======================= GESTION DES ÉLÉMENTS DYNAMIQUES DE L'UI ========================
// ====================================================================================

// --- Effet de l'en-tête (header) au défilement ---
const header = document.getElementById("header");
window.addEventListener("scroll", () => {
  if (window.scrollY > 50) {
    header.classList.add("scrolled");
  } else {
    header.classList.remove("scrolled");
  }
});

// --- Animations de révélation au défilement (scroll reveal) ---
const revealElements = document.querySelectorAll(".scroll-reveal");
const revealObserver = new IntersectionObserver(
  (entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add("visible");
      }
    });
  },
  { threshold: 0.1 }
);

revealElements.forEach((el) => {
  revealObserver.observe(el);
});

// --- Gestion du menu mobile ---
const menuButton = document.getElementById('menu-button');
const mobileMenu = document.getElementById('mobile-menu');

if (menuButton && mobileMenu) {
  menuButton.addEventListener('click', () => {
    mobileMenu.classList.toggle('menu-open');
    menuButton.classList.toggle('is-open');

    const menuIcon = menuButton.querySelector('i');
    if (mobileMenu.classList.contains('menu-open')) {
      menuIcon.setAttribute('data-lucide', 'x');
    } else {
      menuIcon.setAttribute('data-lucide', 'menu');
    }
    lucide.createIcons();
  });
}

// ====================================================================================
// ======================= GESTION DES MODALS (FENÊTRES POP-UP) ========================
// ====================================================================================

const authOverlay = document.getElementById('auth-overlay');
const closeAuthBtn = document.getElementById('close-auth');
const openLoginBtn = document.getElementById('open-login');
const openLoginMobileBtn = document.getElementById('open-login-mobile');
const ctaRegisterBottomBtn = document.getElementById('cta-register-bottom');
const loginTab = document.getElementById('login-tab');
const registerTab = document.getElementById('register-tab');
const loginForm = document.getElementById('login-form');
const registerForm = document.getElementById('register-form');
const bridgeRegisterButton = document.getElementById('bridge-register-button');
const ctaRegisterModalBtn = document.getElementById('cta-register-modal');
const ctaLoginModalBtn = document.getElementById('cta-login-modal');

/**
 * Ouvre la fenêtre modale d'authentification.
 * @param {boolean} showRegister - Si vrai, affiche directement l'onglet d'inscription.
 */
function openAuthOverlay(showRegister = false) {
  authOverlay.classList.remove('hidden');
  setTimeout(() => authOverlay.classList.add('opacity-100'), 10);
  if (showRegister) switchToRegister(); else switchToLogin();
  document.body.style.overflow = 'hidden';
}

/**
 * Ferme la fenêtre modale d'authentification.
 */
function closeAuthOverlay() {
  authOverlay.classList.remove('opacity-100');
  setTimeout(() => authOverlay.classList.add('hidden'), 300);
  document.body.style.overflow = 'auto';
}

/**
 * Affiche le formulaire de connexion et met en surbrillance l'onglet correspondant.
 */
function switchToLogin() {
  loginTab.classList.add('tab-active');
  registerTab.classList.remove('tab-active');
  loginForm.classList.remove('hidden');
  registerForm.classList.add('hidden');
}

/**
 * Affiche le formulaire d'inscription et met en surbrillance l'onglet correspondant.
 */
function switchToRegister() {
  registerTab.classList.add('tab-active');
  loginTab.classList.remove('tab-active');
  registerForm.classList.remove('hidden');
  loginForm.classList.add('hidden');
}

// --- Attribution des événements aux boutons ---
if (openLoginBtn) openLoginBtn.addEventListener('click', (e) => { e.preventDefault(); openAuthOverlay(); });
if (openLoginMobileBtn) openLoginMobileBtn.addEventListener('click', (e) => { e.preventDefault(); openAuthOverlay(); });
if (ctaRegisterBottomBtn) ctaRegisterBottomBtn.addEventListener('click', (e) => { e.preventDefault(); openAuthOverlay(true); });
if (bridgeRegisterButton) bridgeRegisterButton.addEventListener('click', (e) => { e.preventDefault(); openAuthOverlay(true); });
if (ctaRegisterModalBtn) ctaRegisterModalBtn.addEventListener('click', (e) => { e.preventDefault(); openAuthOverlay(true); });
if (ctaLoginModalBtn) ctaLoginModalBtn.addEventListener('click', (e) => { e.preventDefault(); openAuthOverlay(); });

// Événements pour fermer la modal
if (closeAuthBtn) closeAuthBtn.addEventListener('click', closeAuthOverlay);
if (authOverlay) authOverlay.addEventListener('click', (e) => {
  if (e.target === authOverlay) closeAuthOverlay();
});

// Événements pour changer d'onglet
if (loginTab) loginTab.addEventListener('click', switchToLogin);
if (registerTab) registerTab.addEventListener('click', switchToRegister);

// ====================================================================================
// ======================= GESTION DE L'ANALYSEUR AVEC ESSAIS LIMITÉS ========================
// ====================================================================================

// --- Récupération des éléments du DOM ---
const analyzerForm = document.getElementById('instant-analyzer-form');
const urlInput = document.getElementById('url-input');
const analyzeButton = document.getElementById('analyze-button');
const resultContainer = document.getElementById('result-container');
const loadingState = document.getElementById('loading-state');
const resultCard = document.getElementById('result-card');
const analyzerError = document.getElementById('analyzer-error');
const resultIcon = document.getElementById('result-icon');
const resultTitle = document.getElementById('result-title');
const resultMessage = document.getElementById('result-message');
const trialCountSpan = document.getElementById('trial-count');
const limitReachedCTA = document.getElementById('limit-reached-cta');
const scanProgress = document.getElementById('scan-progress');

// --- Configuration ---
const GOOGLE_API_KEY = 'AIzaSyC4qhYDklJ2JZQTm5adaWk6r3-02LbsSYw'; //clé API Google Safe Browsing
const MAX_TRIALS = 5; // Nombre maximum d'essais gratuits.

// --- Initialisation du compteur d'essais ---
let currentTrials = localStorage.getItem('analysisTrials');
if (currentTrials === null) {
  currentTrials = MAX_TRIALS;
  localStorage.setItem('analysisTrials', currentTrials);
} else {
  currentTrials = parseInt(currentTrials, 10);
}

/**
 * Met à jour l'interface utilisateur en fonction du nombre d'essais restants.
 */
function updateTrialUI() {
  if (currentTrials > 0) {
    trialCountSpan.textContent = currentTrials;
    analyzerForm.classList.remove('hidden');
    limitReachedCTA.classList.add('hidden');
  } else {
    analyzerForm.classList.add('hidden');
    limitReachedCTA.classList.remove('hidden');
  }
}

// Mise à jour initiale de l'UI
updateTrialUI();

// Configuration des messages et styles pour chaque type de verdict.
const resultTypes = {
  safe: {
    title: "Ce lien est sûr",
    message: "Aucune menace n'a été détectée pour cette URL. Vous pouvez y accéder en toute confiance.",
    icon: '<i data-lucide="shield-check" class="w-12 h-12 text-green-500"></i>',
    cardClass: 'bg-green-50 border-green-200'
  },
  dangerous: {
    title: "Danger ! Lien malveillant détecté",
    message: "Cette URL a été identifiée comme potentiellement dangereuse (phishing, malware...). N'ouvrez surtout pas ce lien.",
    icon: '<i data-lucide="shield-alert" class="w-12 h-12 text-red-500"></i>',
    cardClass: 'bg-red-50 border-red-200'
  }
};

// --- Écouteur d'événement principal pour le formulaire d'analyse ---
analyzerForm.addEventListener('submit', (e) => {
  e.preventDefault();

  if (currentTrials <= 0) {
    updateTrialUI();
    return;
  }

  if (GOOGLE_API_KEY === 'VOTRE_CLE_API_GOOGLE_ICI') {
    analyzerError.textContent = "Erreur de configuration : La clé API n'a pas été ajoutée dans le script.";
    analyzerError.classList.remove('hidden');
    return;
  }

  if (!urlInput.checkValidity()) {
    analyzerError.textContent = "Veuillez entrer une URL valide (ex: https://exemple.com).";
    analyzerError.classList.remove('hidden');
    urlInput.classList.add('border-red-500', 'animate-shake');
    setTimeout(() => urlInput.classList.remove('animate-shake'), 500);
    return;
  }

  analyzerError.classList.add('hidden');
  urlInput.classList.remove('border-red-500');

  // Préparation de l'UI pour le chargement.
  resultContainer.classList.remove('hidden');
  loadingState.classList.remove('hidden');
  resultCard.classList.add('hidden');
  resultCard.classList.remove('visible');
  analyzeButton.disabled = true;
  analyzeButton.innerHTML = '<i data-lucide="loader" class="w-5 h-5 animate-spin"></i><span>Analyse...</span>';
  lucide.createIcons();

  // Animation de progression
  let progress = 0;
  const progressInterval = setInterval(() => {
    progress += 5;
    scanProgress.style.width = `${progress}%`;
    if (progress >= 90) clearInterval(progressInterval);
  }, 100);

  // Construction de la requête pour l'API Google.
  const apiUrl = `https://safebrowsing.googleapis.com/v4/threatMatches:find?key=${GOOGLE_API_KEY}`;
  const payload = {
    client: { clientId: "Link-Shield", clientVersion: "1.0.0" },
    threatInfo: {
      threatTypes: ["MALWARE", "SOCIAL_ENGINEERING", "UNWANTED_SOFTWARE", "POTENTIALLY_HARMFUL_APPLICATION"],
      platformTypes: ["ANY_PLATFORM"],
      threatEntryTypes: ["URL"],
      threatEntries: [{ url: urlInput.value }]
    }
  };

  // Appel à l'API.
  fetch(apiUrl, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(payload)
  })
    .then(response => {
      if (!response.ok) throw new Error(`Erreur de l'API Google: ${response.status}`);
      return response.json();
    })
    .then(data => {
      clearInterval(progressInterval);
      scanProgress.style.width = '100%';

      // Interprétation de la réponse et affichage du résultat.
      let verdict = (Object.keys(data).length > 0 && data.matches) ? 'dangerous' : 'safe';
      const resultData = resultTypes[verdict];

      setTimeout(() => {
        loadingState.classList.add('hidden');
        resultIcon.innerHTML = resultData.icon;
        resultTitle.textContent = resultData.title;
        resultMessage.textContent = resultData.message;
        resultCard.className = `p-6 rounded-2xl border ${resultData.cardClass}`;
        lucide.createIcons();

        resultCard.classList.remove('hidden');
        setTimeout(() => resultCard.classList.add('visible'), 50);
      }, 300);
    })
    .catch(error => {
      console.error("Erreur lors de l'appel à l'API:", error);
      loadingState.classList.add('hidden');
      analyzerError.textContent = "Une erreur est survenue lors de l'analyse. Veuillez réessayer.";
      analyzerError.classList.remove('hidden');
    })
    .finally(() => {
      // Mise à jour du compteur d'essais
      currentTrials--;
      localStorage.setItem('analysisTrials', currentTrials);
      updateTrialUI();

      analyzeButton.disabled = false;
      analyzeButton.innerHTML = '<i data-lucide="scan" class="w-5 h-5"></i><span>Analyser</span>';
      lucide.createIcons();
    });
});

// Réinitialisation des erreurs lors de la saisie
urlInput.addEventListener('input', () => {
  if (!analyzerError.classList.contains('hidden')) {
    analyzerError.classList.add('hidden');
    urlInput.classList.remove('border-red-500');
  }
});

// ====================================================================================
// ======================= GESTION DES FORMULAIRES (AUTH) ========================
// ====================================================================================

// Fonctions utilitaires de validation
function validateEmail(email) {
  const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return re.test(email);
}

function validatePassword(password) {
  const re = /^(?=.*[a-zA-Z])(?=.*\d).{6,}$/;
  return re.test(password);
}


function showError(elementId, message) {
  const errorElement = document.getElementById(elementId);
  if (errorElement) {
    errorElement.textContent = message;
    errorElement.classList.remove('hidden');

    // Animation de shake
    const inputElement = document.getElementById(elementId.replace('-error', ''));
    if (inputElement) {
      inputElement.classList.add('animate-shake');
      setTimeout(() => {
        inputElement.classList.remove('animate-shake');
      }, 500);
    }
  }
}

function hideError(elementId) {
  const errorElement = document.getElementById(elementId);
  if (errorElement) {
    errorElement.classList.add('hidden');
  }
}

function showNotification(message, type = 'info') {
  const notification = document.getElementById('notification');
  const notificationMessage = document.getElementById('notification-message');

  notificationMessage.textContent = message;
  notification.className = `notification-toast ${type} visible`;

  // Ajouter l'icône appropriée
  const iconName = type === 'success' ? 'check-circle' : type === 'error' ? 'alert-circle' : 'info';
  notification.innerHTML = `<i data-lucide="${iconName}" class="w-5 h-5 mr-2"></i><span id="notification-message">${message}</span>`;
  lucide.createIcons();

  // Cacher la notification après 5 secondes
  setTimeout(() => {
    notification.classList.remove('visible');
  }, 5000);
}

// Basculer la visibilité des mots de passe
document.querySelectorAll('.password-toggle').forEach(toggle => {
  toggle.addEventListener('click', function () {
    const inputId = this.id.replace('toggle-', '');
    const passwordInput = document.getElementById(inputId);
    const icon = this.querySelector('i');

    if (passwordInput.type === 'password') {
      passwordInput.type = 'text';
      icon.setAttribute('data-lucide', 'eye-off');
    } else {
      passwordInput.type = 'password';
      icon.setAttribute('data-lucide', 'eye');
    }
    lucide.createIcons();
  });
});

// Validation du formulaire de connexion
if (loginForm) {
  loginForm.addEventListener('submit', async function (e) {
    e.preventDefault();

    let isValid = true;
    const email = document.getElementById('login-email').value;
    const password = document.getElementById('login-password').value;

    // Validation de l'email
    if (!validateEmail(email)) {
      showError('login-email-error', 'Veuillez entrer une adresse email valide');
      isValid = false;
    } else {
      hideError('login-email-error');
    }

    // Validation du mot de passe
    if (password.length < 6) {
      showError('login-password-error', 'Le mot de passe doit contenir au moins 6 caractères');
      isValid = false;
    } else {
      hideError('login-password-error');
    }

    if (!isValid) return;

    // Simulation de chargement
    const submitBtn = loginForm.querySelector('button[type="submit"]');
    const originalText = submitBtn.textContent;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i data-lucide="loader" class="w-5 h-5 animate-spin mr-2"></i> Connexion...';
    lucide.createIcons();

    try {
      // Envoi des données au backend
      const response = await fetch('/login', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({ email, password })
      });

      const data = await response.json();

      if (data.success) {
        showNotification('Connexion réussie! Redirection...', 'success');

        // Stocker le token si fourni
        // if (data.token) {
        //   localStorage.setItem('authToken', data.token);
        // }

        // Redirection après un court délai
        setTimeout(() => {
          window.location.href = '/index'; // Rediriger vers le tableau de bord
        }, 1500);
      }else if(data.false){
        showNotification(data.message)
      }
      
      else {
        showError('login-password-error', data.message || 'Erreur de connexion');
        showNotification(data.message || 'Erreur de connexion', 'error');
      }
    } catch (error) {
      console.error('Erreur:', error);
      showNotification('Une erreur est survenue', 'error');
    } finally {
      submitBtn.disabled = false;
      submitBtn.textContent = originalText;
    }
  });
}

// Validation du formulaire d'inscription
if (registerForm) {
  registerForm.addEventListener('submit', async function (e) {
    e.preventDefault();

    let isValid = true;
    const firstName = document.getElementById('register-firstname').value;
    const lastName = document.getElementById('register-lastname').value;
    const email = document.getElementById('register-email').value;
    const password = document.getElementById('register-password').value;
    const confirmPassword = document.getElementById('register-confirm-password').value;
    const terms = document.getElementById('register-terms').checked;

    // Validation du prénom
    if (firstName.length < 2) {
      showError('register-firstname-error', 'Le prénom doit contenir au moins 2 caractères');
      isValid = false;
    } else {
      hideError('register-firstname-error');
    }

    // Validation du nom
    if (lastName.length < 2) {
      showError('register-lastname-error', 'Le nom doit contenir au moins 2 caractères');
      isValid = false;
    } else {
      hideError('register-lastname-error');
    }

    // Validation de l'email
    if (!validateEmail(email)) {
      showError('register-email-error', 'Veuillez entrer une adresse email valide');
      isValid = false;
    } else {
      hideError('register-email-error');
    }

    // Validation du mot de passe
    if (password.length < 8) {
      showError('register-password-error', 'Le mot de passe doit contenir au moins 8 caractères');
      isValid = false;
    } else if (!validatePassword(password)) {
      showError('register-password-error', 'Le mot de passe doit contenir au moins une majuscule, une minuscule, un chiffre et un caractère spécial');
      isValid = false;
    } else {
      hideError('register-password-error');
    }

    // Validation de la confirmation du mot de passe
    if (password !== confirmPassword) {
      showError('register-confirm-password-error', 'Les mots de passe ne correspondent pas');
      isValid = false;
    } else {
      hideError('register-confirm-password-error');
    }

    // Validation des conditions d'utilisation
    if (!terms) {
      showError('register-terms-error', 'Vous devez accepter les conditions d\'utilisation');
      isValid = false;
    } else {
      hideError('register-terms-error');
    }

    if (!isValid) return;

    // Simulation de chargement
    const submitBtn = registerForm.querySelector('button[type="submit"]');
    const originalText = submitBtn.textContent;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i data-lucide="loader" class="w-5 h-5 animate-spin mr-2"></i> Création...';
    lucide.createIcons();

    try {
        registerForm.submit();
          

      // Envoi des données au backend
      // const response = await fetch('api/register.php', {
      //   method: 'POST',
      //   headers: {
      //     'Content-Type': 'application/json',
      //   },
      //   body: JSON.stringify({ firstName, lastName, email, password })
      // });

      // const data = await response.json();

      // if (data.success) {
      //   showNotification('Inscription réussie! Vous pouvez maintenant vous connecter.', 'success');

        // Basculer vers le formulaire de connexion
      //   setTimeout(() => {
      //     switchToLogin();
      //     registerForm.reset();
      //   }, 2000);
      // } else {
      //   showError('register-email-error', data.message || 'Erreur d\'inscription');
      //   showNotification(data.message || 'Erreur d\'inscription', 'error');
      // }
    } catch (error) {
      console.error('Erreur:', error);
      showNotification('Une erreur est survenue', 'error');
    } finally {
      submitBtn.disabled = false;
      submitBtn.textContent = originalText;
    }
  });
}

// Validation en temps réel
document.querySelectorAll('input[required]').forEach(input => {
  input.addEventListener('blur', function () {
    if (this.id.includes('login')) {
      validateField(this, 'login');
    } else if (this.id.includes('register')) {
      validateField(this, 'register');
    }
  });
});

function validateField(field, formType) {
  const errorElement = document.getElementById(`${field.id}-error`);

  if (!errorElement) return;

  if (field.value.trim() === '') {
    showError(`${field.id}-error`, 'Ce champ est requis');
    return;
  }

  if (field.type === 'email' && !validateEmail(field.value)) {
    showError(`${field.id}-error`, 'Veuillez entrer une adresse email valide');
    return;
  }

  if (field.minLength > 0 && field.value.length < field.minLength) {
    showError(`${field.id}-error`, `Ce champ doit contenir au moins ${field.minLength} caractères`);
    return;
  }

  // Validation spécifique pour les mots de passe
  if (field.id === 'register-password' && field.value.length >= 8 && !validatePassword(field.value)) {
    showError(`${field.id}-error`, 'Le mot de passe doit contenir au moins une majuscule, une minuscule, un chiffre et un caractère spécial');
    return;
  }

  // Validation de la confirmation de mot de passe
  if (field.id === 'register-confirm-password') {
    const passwordField = document.getElementById('register-password');
    if (field.value !== passwordField.value) {
      showError(`${field.id}-error`, 'Les mots de passe ne correspondent pas');
      return;
    }
  }

  hideError(`${field.id}-error`);
}