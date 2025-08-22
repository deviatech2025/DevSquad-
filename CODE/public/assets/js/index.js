// ====================================================================================
// ======================= INITIALISATION GÉNÉRALE ========================
// ====================================================================================

// La bibliothèque d'icônes 'Lucide' a besoin d'être initialisée pour transformer
// les balises <i data-lucide="..."> en véritables icônes SVG.
// C'est la première chose à faire pour que toutes les icônes de la page s'affichent.
lucide.createIcons();

// ====================================================================================
// ======================= GESTION DES ÉLÉMENTS DYNAMIQUES DE L'UI ========================
// ====================================================================================

// --- Effet de l'en-tête (header) au défilement ---
// On récupère l'élément <header> par son ID.
const header = document.getElementById("header");
// On ajoute un écouteur d'événement sur la fenêtre qui se déclenche à chaque fois que l'utilisateur fait défiler la page.
window.addEventListener("scroll", () => {
  // On vérifie si la position de défilement vertical (window.scrollY) est supérieure à 50 pixels.
  if (window.scrollY > 50) {
    // Si oui, on ajoute des classes CSS pour donner au header un fond blanc semi-transparent,
    // une ombre et un effet de flou. Cela le rend visible sur le contenu qui défile en dessous.
    header.classList.add("bg-white/80", "shadow-md", "backdrop-blur-sm");
  } else {
    // Sinon (si on est en haut de la page), on retire ces classes pour que le header redevienne transparent.
    header.classList.remove("bg-white/80", "shadow-md", "backdrop-blur-sm");
  }
});

// --- Animations de révélation au défilement (scroll reveal) ---
// On sélectionne tous les éléments qui ont la classe 'scroll-reveal'.
const revealElements = document.querySelectorAll(".scroll-reveal");
// On crée un 'IntersectionObserver'. C'est un outil moderne de JavaScript qui permet de savoir
// quand un élément devient visible à l'écran, sans avoir à calculer constamment sa position.
const revealObserver = new IntersectionObserver(
  (entries) => {
    // Cette fonction sera appelée chaque fois qu'un élément observé change de visibilité.
    entries.forEach((entry) => {
      // 'entry.isIntersecting' est vrai si l'élément est au moins partiellement visible.
      if (entry.isIntersecting) {
        // On ajoute la classe 'visible' qui déclenche l'animation CSS (opacité et translation).
        entry.target.classList.add("visible");
      }
    });
  },
  {
    // L'animation se déclenchera dès que 10% de l'élément est visible.
    threshold: 0.1,
  }
);
// On parcourt tous les éléments à animer et on dit à l'observer de les surveiller.
revealElements.forEach((el) => {
  revealObserver.observe(el);
});

// --- Gestion du menu mobile ---
// On récupère le bouton du menu et le menu lui-même.
const menuButton = document.getElementById('menu-button');
const mobileMenu = document.getElementById('mobile-menu');

// On vérifie que les deux éléments existent bien avant d'ajouter l'écouteur.
if (menuButton && mobileMenu) {
  // On ajoute un écouteur d'événement sur le clic du bouton.
  menuButton.addEventListener('click', () => {
    // On ajoute ou retire la classe 'menu-open' sur le menu pour le faire apparaître ou disparaître (via CSS).
    mobileMenu.classList.toggle('menu-open');
    // On ajoute ou retire la classe 'is-open' sur le bouton pour l'animation de rotation.
    menuButton.classList.toggle('is-open');

    // On change l'icône du bouton de 'menu' à 'x' et vice-versa.
    const menuIcon = menuButton.querySelector('i');
    if (mobileMenu.classList.contains('menu-open')) {
      menuIcon.setAttribute('data-lucide', 'x');
    } else {
      menuIcon.setAttribute('data-lucide', 'menu');
    }
    // Après avoir changé l'attribut 'data-lucide', il faut redemander à la bibliothèque de créer l'icône SVG.
    lucide.createIcons();
  });
}

// ====================================================================================
// ======================= GESTION DES MODALS (FENÊTRES POP-UP) =======================
// ====================================================================================

// On récupère tous les éléments nécessaires pour gérer les modals de connexion/inscription.
const authOverlay = document.getElementById('auth-overlay'); // Le fond noir semi-transparent
const closeAuthBtn = document.getElementById('close-auth'); // Le bouton 'x' pour fermer
const openLoginBtn = document.getElementById('open-login'); // Bouton "Commencer" dans le header
const openLoginMobileBtn = document.getElementById('open-login-mobile'); // Bouton "Commencer" dans le menu mobile
const ctaRegisterBottomBtn = document.getElementById('cta-register-bottom'); // Bouton "Créer mon bouclier" en bas
const loginTab = document.getElementById('login-tab'); // Onglet "Connexion"
const registerTab = document.getElementById('register-tab'); // Onglet "Inscription"
const loginForm = document.getElementById('login-form'); // Le formulaire de connexion
const registerForm = document.getElementById('register-form'); // Le formulaire d'inscription
const bridgeRegisterButton = document.getElementById('bridge-register-button'); // Le bouton "Créer mon compte" après une analyse

/**
 * Ouvre la fenêtre modale d'authentification.
 * @param {boolean} showRegister - Si vrai, affiche directement l'onglet d'inscription.
 */
function openAuthOverlay(showRegister = false) {
  authOverlay.classList.remove('hidden'); // On rend l'overlay visible
  setTimeout(() => authOverlay.classList.add('opacity-100'), 10); // On ajoute l'opacité pour une transition douce
  if (showRegister) switchToRegister(); else switchToLogin(); // On choisit quel onglet afficher
  document.body.style.overflow = 'hidden'; // On bloque le défilement de la page en arrière-plan
}

/**
 * Ferme la fenêtre modale d'authentification.
 */
function closeAuthOverlay() {
  authOverlay.classList.remove('opacity-100'); // On retire l'opacité
  setTimeout(() => authOverlay.classList.add('hidden'), 300); // On cache l'élément après la transition
  document.body.style.overflow = 'auto'; // On réactive le défilement de la page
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
// On vérifie que chaque bouton existe avant de lui attacher un écouteur d'événement.
// e.preventDefault() empêche le lien de recharger la page.
if (openLoginBtn) openLoginBtn.addEventListener('click', (e) => { e.preventDefault(); openAuthOverlay(); });
if (openLoginMobileBtn) openLoginMobileBtn.addEventListener('click', (e) => { e.preventDefault(); openAuthOverlay(); });
if (ctaRegisterBottomBtn) ctaRegisterBottomBtn.addEventListener('click', (e) => { e.preventDefault(); openAuthOverlay(true); });
if (bridgeRegisterButton) bridgeRegisterButton.addEventListener('click', (e) => { e.preventDefault(); openAuthOverlay(true); });

// Événements pour fermer la modal
if (closeAuthBtn) closeAuthBtn.addEventListener('click', closeAuthOverlay);
if (authOverlay) authOverlay.addEventListener('click', (e) => {
  // On ferme la modal seulement si on clique sur le fond noir (l'overlay lui-même) et non sur ses enfants (le formulaire).
  if (e.target === authOverlay) closeAuthOverlay();
});

// Événements pour changer d'onglet
if (loginTab) loginTab.addEventListener('click', switchToLogin);
if (registerTab) registerTab.addEventListener('click', switchToRegister);

// Note: Le code de validation des formulaires de connexion/inscription n'est pas inclus ici
// car la demande se concentrait sur l'analyseur, mais il se situerait normalement ici.

// ====================================================================================
// ======================= GESTION DE L'ANALYSEUR INSTANTANÉ (AVEC API) =======================
// ====================================================================================

// --- Récupération des éléments du DOM pour l'analyseur ---
const analyzerForm = document.getElementById('instant-analyzer-form'); // Le formulaire de l'analyseur
const urlInput = document.getElementById('url-input'); // Le champ de saisie de l'URL
const analyzeButton = document.getElementById('analyze-button'); // Le bouton "Analyser"
const resultContainer = document.getElementById('result-container'); // Le conteneur global des résultats
const loadingState = document.getElementById('loading-state'); // L'indicateur de chargement (barre de progression)
const resultCard = document.getElementById('result-card'); // La carte qui affiche le verdict final
const analyzerError = document.getElementById('analyzer-error'); // Le message d'erreur pour l'URL invalide

// Éléments à l'intérieur de la carte de résultat
const resultIcon = document.getElementById('result-icon');
const resultTitle = document.getElementById('result-title');
const resultMessage = document.getElementById('result-message');

// --- Configuration des différents types de résultats ---
// Cet objet permet de mapper facilement un verdict reçu du serveur (ex: "safe")
// avec le contenu à afficher sur l'interface.
const resultTypes = {
  safe: {
    title: "Ce lien semble sûr",
    message: "Nos scanners n'ont détecté aucune menace immédiate. Vous pouvez probablement y accéder en toute sécurité, mais restez toujours vigilant.",
    icon: '<i data-lucide="shield-check" class="w-12 h-12 text-green-500"></i>',
    cardClass: 'bg-green-50 border-green-200 border'
  },
  suspicious: {
    title: "Prudence, lien suspect",
    message: "Ce lien présente des caractéristiques inhabituelles. Il pourrait s'agir d'une tentative de phishing ou contenir un contenu non sollicité. N'entrez aucune information personnelle.",
    icon: '<i data-lucide="alert-triangle" class="w-12 h-12 text-yellow-500"></i>',
    cardClass: 'bg-yellow-50 border-yellow-200 border'
  },
  dangerous: {
    title: "Danger ! Lien malveillant",
    message: "Ce lien est identifié comme dangereux. Il est fortement associé à des activités de phishing, de malware ou d'arnaque. N'ouvrez surtout pas ce lien.",
    icon: '<i data-lucide="shield-alert" class="w-12 h-12 text-red-500"></i>',
    cardClass: 'bg-red-50 border-red-200 border'
  }
};

// --- Écouteur d'événement pour la soumission du formulaire d'analyse ---
analyzerForm.addEventListener('submit', (e) => {
  // On empêche le rechargement de la page, qui est le comportement par défaut d'un formulaire.
  e.preventDefault();

  // --- Validation de l'URL côté client ---
  if (!urlInput.checkValidity()) {
    analyzerError.textContent = "Veuillez entrer une URL valide (ex: https://exemple.com).";
    analyzerError.classList.remove('hidden');
    urlInput.classList.add('border-red-500', 'animate-shake');
    setTimeout(() => urlInput.classList.remove('animate-shake'), 500);
    return; // On arrête l'exécution ici si l'URL n'est pas valide.
  }

  // Si l'URL est valide, on s'assure que le message d'erreur est caché.
  analyzerError.classList.add('hidden');
  urlInput.classList.remove('border-red-500');

  // --- 1. Préparation de l'interface pour l'état de chargement ---
  resultContainer.classList.remove('hidden');
  loadingState.classList.remove('hidden');
  resultCard.classList.add('hidden');
  resultCard.classList.remove('visible');
  analyzeButton.disabled = true;
  analyzeButton.innerHTML = '<i data-lucide="loader-2" class="w-6 h-6 animate-spin"></i><span>Analyse...</span>';
  lucide.createIcons();

  // --- 2. Appel à votre backend avec l'API Fetch ---
  // C'est ici que la simulation est remplacée par un véritable appel réseau.
  fetch('../../../api/analyse.php', { // L'URL de VOTRE propre serveur backend qui fera le pont.
    method: 'POST', // On utilise la méthode POST car on envoie des données (l'URL).
    headers: {
      // On précise que le corps de la requête est au format JSON.
      'Content-Type': 'application/json',
    },
    // On convertit un objet JavaScript en chaîne de caractères JSON pour l'envoyer.
    body: JSON.stringify({ url: urlInput.value })
  })
    .then(response => {
      // La première étape après l'appel est de vérifier si la réponse HTTP est un succès.
      if (!response.ok) {
        // Si le statut est une erreur (ex: 404, 500), on crée une erreur
        // qui sera attrapée par le bloc .catch() plus bas.
        throw new Error(`Erreur du serveur: ${response.status}`);
      }
      // Si la réponse est OK, on la convertit de JSON en objet JavaScript.
      return response.json();
    })
    .then(data => {
      // --- 3. Traitement de la réponse JSON reçue du serveur ---
      // 'data' est maintenant un objet, par exemple : { verdict: 'dangerous' }
      const resultKey = data.verdict; // On récupère la valeur du verdict.
      const resultData = resultTypes[resultKey]; // On trouve les infos correspondantes dans notre objet de configuration.

      if (resultData) {
        // 4. Mise à jour de l'interface avec les données réelles de l'API.
        loadingState.classList.add('hidden'); // On cache le loader.
        resultIcon.innerHTML = resultData.icon;
        resultTitle.textContent = resultData.title;
        resultMessage.textContent = resultData.message;
        resultCard.className = `p-6 rounded-2xl ${resultData.cardClass}`;
        lucide.createIcons(); // On rafraîchit les icônes.

        // 5. Affichage de la carte de résultat avec l'animation.
        resultCard.classList.remove('hidden');
        setTimeout(() => {
          resultCard.classList.add('visible');
        }, 50);
      } else {
        // Si le serveur renvoie un verdict qu'on ne connaît pas.
        throw new Error('Verdict non reconnu reçu du serveur.');
      }
    })
    .catch(error => {
      // --- Gestion centralisée des erreurs (réseau, serveur, JSON invalide, etc.) ---
      console.error('Erreur lors de l\'analyse:', error); // Pour le débogage.
      loadingState.classList.add('hidden'); // On s'assure de cacher le loader.
      // On affiche un message d'erreur générique à l'utilisateur.
      analyzerError.textContent = "Une erreur est survenue durant l'analyse. Veuillez réessayer.";
      analyzerError.classList.remove('hidden');
    })
    .finally(() => {
      // --- 6. Nettoyage final ---
      // Ce bloc s'exécute TOUJOURS, que l'appel ait réussi ou échoué.
      // C'est l'endroit parfait pour réactiver le bouton.
      analyzeButton.disabled = false;
      analyzeButton.innerHTML = '<i data-lucide="scan-line" class="w-6 h-6"></i><span>Analyser</span>';
      lucide.createIcons();
    });
});

// --- Amélioration de l'expérience utilisateur ---
// On cache le message d'erreur dès que l'utilisateur commence à corriger son URL.
urlInput.addEventListener('input', () => {
  if (!analyzerError.classList.contains('hidden')) {
    analyzerError.classList.add('hidden');
    urlInput.classList.remove('border-red-500');
  }
});




// ====================================================================================

// ------------------- FORMULAIRE -------------------------

// ====================================================================================

// Validation des formulaires
function setupFormValidation() {
  // Validation du formulaire de connexion
  const loginForm = document.getElementById('login-form');
  const loginEmail = document.getElementById('login-email');
  const loginPassword = document.getElementById('login-password');

  if (loginForm) {
    loginForm.addEventListener('submit', function (e) {
      e.preventDefault();

      let isValid = true;

      // Validation de l'email
      if (!validateEmail(loginEmail.value)) {
        showError('login-email-error', 'Veuillez entrer une adresse email valide');
        isValid = false;
      } else {
        hideError('login-email-error');
      }

      // Validation du mot de passe
      if (loginPassword.value.length < 6) {
        showError('login-password-error', 'Le mot de passe doit contenir au moins 6 caractères');
        isValid = false;
      } else {
        hideError('login-password-error');
      }

      if (isValid) {
        // Simulation de connexion réussie
        const submitBtn = loginForm.querySelector('button[type="submit"]');
        const originalText = submitBtn.textContent;

        submitBtn.textContent = 'Connexion...';
        submitBtn.disabled = true;

        setTimeout(() => {
          submitBtn.textContent = originalText;
          submitBtn.disabled = false;
          closeAuthOverlay();

          // Afficher une notification de succès
          showNotification('Connexion réussie! Bienvenue sur Link-Shield.', 'success');
        }, 1500);
      }
    });
  }

  // Validation du formulaire d'inscription
  const registerForm = document.getElementById('register-form');

  if (registerForm) {
    registerForm.addEventListener('submit', function (e) {
      e.preventDefault();

      let isValid = true;
      const firstName = document.getElementById('register-firstname');
      const lastName = document.getElementById('register-lastname');
      const email = document.getElementById('register-email');
      const password = document.getElementById('register-password');
      const confirmPassword = document.getElementById('register-confirm-password');
      const terms = document.getElementById('register-terms');

      // Validation du prénom
      if (firstName.value.length < 2) {
        showError('register-firstname-error', 'Le prénom doit contenir au moins 2 caractères');
        isValid = false;
      } else {
        hideError('register-firstname-error');
      }

      // Validation du nom
      if (lastName.value.length < 2) {
        showError('register-lastname-error', 'Le nom doit contenir au moins 2 caractères');
        isValid = false;
      } else {
        hideError('register-lastname-error');
      }

      // Validation de l'email
      if (!validateEmail(email.value)) {
        showError('register-email-error', 'Veuillez entrer une adresse email valide');
        isValid = false;
      } else {
        hideError('register-email-error');
      }

      // Validation du mot de passe
      if (password.value.length < 8) {
        showError('register-password-error', 'Le mot de passe doit contenir au moins 8 caractères');
        isValid = false;
      } else if (!validatePassword(password.value)) {
        showError('register-password-error', 'Le mot de passe doit contenir au moins une majuscule, une minuscule, un chiffre et un caractère spécial');
        isValid = false;
      } else {
        hideError('register-password-error');
      }

      // Validation de la confirmation du mot de passe
      if (password.value !== confirmPassword.value) {
        showError('register-confirm-password-error', 'Les mots de passe ne correspondent pas');
        isValid = false;
      } else {
        hideError('register-confirm-password-error');
      }

      // Validation des conditions d'utilisation
      if (!terms.checked) {
        showError('register-terms-error', 'Vous devez accepter les conditions d\'utilisation');
        isValid = false;
      } else {
        hideError('register-terms-error');
      }

      if (isValid) {
        // Simulation d'inscription réussie
        const submitBtn = registerForm.querySelector('button[type="submit"]');
        const originalText = submitBtn.textContent;

        submitBtn.textContent = 'Création...';
        submitBtn.disabled = true;

        setTimeout(() => {
          submitBtn.textContent = originalText;
          submitBtn.disabled = false;
          closeAuthOverlay();

          // Afficher une notification de succès
          showNotification('Inscription réussie! Bienvenue sur Link-Shield.', 'success');

          // Basculer vers le formulaire de connexion
          switchToLogin();
        }, 1500);
      }
    });
  }

  // Validation en temps réel
  setupRealTimeValidation();
}

// Fonctions utilitaires de validation
function validateEmail(email) {
  const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return re.test(email);
}

function validatePassword(password) {
  // Au moins 8 caractères, une majuscule, une minuscule, un chiffre et un caractère spécial
  const re = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;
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

// Validation en temps réel
function setupRealTimeValidation() {
  // Écouteurs pour la validation en temps réel
  const inputs = document.querySelectorAll('input[required]');
  inputs.forEach(input => {
    input.addEventListener('blur', function () {
      validateField(this);
    });

    // Pour les champs de mot de passe, validation lors de la frappe
    if (input.type === 'password' || input.id.includes('password')) {
      input.addEventListener('input', function () {
        validatePasswordField(this);
      });
    }
  });
}

function validateField(field) {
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

  hideError(`${field.id}-error`);
}

function validatePasswordField(field) {
  const errorElement = document.getElementById(`${field.id}-error`);
  const confirmPasswordField = document.getElementById('register-confirm-password');
  const confirmPasswordError = document.getElementById('register-confirm-password-error');

  if (!errorElement) return;

  if (field.id === 'register-password') {
    if (field.value.length < 8) {
      showError(`${field.id}-error`, 'Le mot de passe doit contenir au moins 8 caractères');
    } else if (!validatePassword(field.value)) {
      showError(`${field.id}-error`, 'Le mot de passe doit contenir au moins une majuscule, une minuscule, un chiffre et un caractère spécial');
    } else {
      hideError(`${field.id}-error`);

      // Valider aussi la confirmation si le champ existe
      if (confirmPasswordField && confirmPasswordField.value !== '') {
        if (field.value !== confirmPasswordField.value) {
          showError('register-confirm-password-error', 'Les mots de passe ne correspondent pas');
        } else {
          hideError('register-confirm-password-error');
        }
      }
    }
  }

  if (field.id === 'register-confirm-password') {
    const passwordField = document.getElementById('register-password');
    if (field.value !== passwordField.value) {
      showError(`${field.id}-error`, 'Les mots de passe ne correspondent pas');
    } else {
      hideError(`${field.id}-error`);
    }
  }
}

// Fonction pour afficher les notifications
function showNotification(message, type = 'info') {
  // Créer l'élément de notification
  const notification = document.createElement('div');
  notification.className = `fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg transform transition-transform duration-300 translate-x-full ${type === 'success' ? 'bg-green-500 text-white' : 'bg-blue-500 text-white'}`;
  notification.innerHTML = `
    <div class="flex items-center">
      <i data-lucide="${type === 'success' ? 'check-circle' : 'info'}" class="w-5 h-5 mr-2"></i>
      <span>${message}</span>
    </div>
  `;

  document.body.appendChild(notification);
  lucide.createIcons();

  // Afficher la notification
  setTimeout(() => {
    notification.classList.remove('translate-x-full');
  }, 10);

  // Cacher la notification après 5 secondes
  setTimeout(() => {
    notification.classList.add('translate-x-full');
    setTimeout(() => {
      document.body.removeChild(notification);
    }, 300);
  }, 5000);
}

// Initialiser la validation des formulaires au chargement du document
document.addEventListener('DOMContentLoaded', function () {
  setupFormValidation();
});