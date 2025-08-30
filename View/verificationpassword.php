<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérification de Sécurité | Link-Shield</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-dark: #023E8A;
            --primary: #0077B6;
            --primary-light: #00B4D8;
            --accent: #CAF0F8;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        
        .verification-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 1.5rem;
            box-shadow: 0 20px 40px rgba(0, 119, 182, 0.15);
            overflow: hidden;
            transform: translateY(20px);
            opacity: 0;
            animation: slideUp 0.6s ease forwards;
        }
        
        @keyframes slideUp {
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        .shield-glow {
            box-shadow: 0 0 30px rgba(0, 180, 216, 0.4);
        }
        
        .code-input {
            width: 3.5rem;
            height: 3.5rem;
            text-align: center;
            font-size: 1.5rem;
            font-weight: 700;
            border: 2px solid #e2e8f0;
            border-radius: 0.75rem;
            background: #f8fafc;
            transition: all 0.3s ease;
            color: var(--primary-dark);
            caret-color: transparent; /* Cache le curseur de texte */
        }
        
        .code-input:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 4px rgba(0, 180, 216, 0.2);
            background: white;
            outline: none;
            transform: scale(1.05);
        }
        
        .code-input.filled {
            border-color: var(--primary);
            background: white;
            animation: pulse 0.5s ease;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: white;
            font-weight: 600;
            padding: 1rem 2rem;
            border-radius: 0.75rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 6px -1px rgba(0, 119, 182, 0.2), 
                        0 2px 4px -1px rgba(0, 119, 182, 0.06);
            position: relative;
            overflow: hidden;
        }
        
        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: all 0.6s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 119, 182, 0.3), 
                        0 4px 6px -2px rgba(0, 119, 182, 0.1);
        }
        
        .btn-primary:hover::before {
            left: 100%;
        }
        
        .btn-primary:active {
            transform: translateY(0);
        }
        
        .countdown {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2rem;
            height: 2rem;
            border-radius: 50%;
            background: var(--accent);
            color: var(--primary);
            font-weight: 600;
            animation: countdownPulse 1s infinite;
        }
        
        @keyframes countdownPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        
        .floating {
            animation: floating 3s ease-in-out infinite;
        }
        
        @keyframes floating {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        .success-checkmark {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: block;
            stroke-width: 5;
            stroke: #fff;
            stroke-miterlimit: 10;
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.4);
            animation: fill .4s ease-in-out .4s forwards, scale .3s ease-in-out .9s both;
            margin: 0 auto;
            background: linear-gradient(135deg, #10B981 0%, #059669 100%);
        }
        
        .success-checkmark-circle {
            stroke-dasharray: 166;
            stroke-dashoffset: 166;
            stroke-width: 5;
            stroke-miterlimit: 10;
            stroke: #fff;
            fill: none;
            animation: stroke 0.6s cubic-bezier(0.65, 0, 0.45, 1) forwards;
        }
        
        .success-checkmark-check {
            transform-origin: 50% 50%;
            stroke-dasharray: 48;
            stroke-dashoffset: 48;
            animation: stroke 0.3s cubic-bezier(0.65, 0, 0.45, 1) 0.8s forwards;
        }
        
        @keyframes stroke {
            100% {
                stroke-dashoffset: 0;
            }
        }
        
        @keyframes scale {
            0%, 100% {
                transform: none;
            }
            50% {
                transform: scale3d(1.1, 1.1, 1);
            }
        }
        
        @keyframes fill {
            100% {
                box-shadow: 0 0 20px rgba(16, 185, 129, 0.4);
            }
        }
        
        .notification-toast {
            position: fixed;
            top: 1.5rem;
            right: 1.5rem;
            z-index: 100;
            padding: 1rem 1.5rem;
            border-radius: 0.75rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            transform: translateX(100%);
            opacity: 0;
            transition: all 0.5s cubic-bezier(0.68, -0.55, 0.27, 1.55);
            display: flex;
            align-items: center;
            max-width: 400px;
        }
        
        .notification-toast.visible {
            transform: translateX(0);
            opacity: 1;
        }
        
        .notification-toast.success {
            background-color: #10B981;
            color: white;
        }
        
        .notification-toast.error {
            background-color: #EF4444;
            color: white;
        }
        
        .input-shake {
            animation: shake 0.5s cubic-bezier(.36,.07,.19,.97) both;
        }
        
        @keyframes shake {
            10%, 90% { transform: translateX(-1px); }
            20%, 80% { transform: translateX(2px); }
            30%, 50%, 70% { transform: translateX(-4px); }
            40%, 60% { transform: translateX(4px); }
        }

        .digit-input-container {
            position: relative;
            display: inline-block;
        }

        .digit-input-container::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 50%;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .code-input:focus ~ .digit-input-container::after {
            width: 80%;
        }
    </style>
</head>
<body>
    <div class="verification-card w-full max-w-md p-8">
        <!-- En-tête -->
        <div class="text-center mb-8">
            <a href="/" class="inline-flex items-center space-x-2 text-[#023E8A] mb-6">
                <i data-lucide="shield" class="w-8 h-8"></i>
                <span class="text-2xl font-black">Link-Shield</span>
            </a>
            
            <div class="floating inline-flex items-center justify-center bg-gradient-to-br from-[#CAF0F8] to-[#ADE8F4] p-6 rounded-2xl shadow-lg border-4 border-white mb-6 shield-glow">
                <i data-lucide="shield-question" class="w-12 h-12 text-[#0077B6]"></i>
            </div>
            
            <h1 class="text-2xl font-bold text-[#023E8A] mb-2">Vérification de sécurité</h1>
            <p class="text-gray-600">Entrez le code de vérification à 6 chiffres envoyé à votre adresse email</p>
        </div>
        
        <!-- Formulaire de code -->
        <form id="verification-form" class="space-y-6" action="/resetpassword" method="post">
            <div class="flex justify-between space-x-2 mb-2">
                <!-- Champs de saisie pour les 6 chiffres -->
                <div class="digit-input-container">
                    <input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="1" name="digit-1" class="code-input" autocomplete="one-time-code" id="digit-1" autofocus>
                </div>
                <div class="digit-input-container">
                    <input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="1" name="digit-2" class="code-input" id="digit-2">
                </div>
                <div class="digit-input-container">
                    <input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="1" name="digit-3" class="code-input" id="digit-3">
                </div>
                <div class="digit-input-container">
                    <input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="1" name="digit-4" class="code-input" id="digit-4">
                </div>
                <div class="digit-input-container">
                    <input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="1" name="digit-5" class="code-input" id="digit-5">
                </div>
                <div class="digit-input-container">
                    <input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="1" name="digit-6" class="code-input" id="digit-6">
                </div>
                <input type="hidden" name="code" id="code-hidden">
            </div>
            
            <div id="code-error" class="text-red-500 text-sm text-center hidden">
                <i data-lucide="alert-circle" class="w-4 h-4 inline-block mr-1"></i>
                <span id="error-message"></span>
            </div>
            
            <button type="submit" class="btn-primary w-full flex items-center justify-center">
                <i data-lucide="shield" class="w-5 h-5 mr-2"></i>
                Vérifier le code
            </button>
        </form>
        
        <!-- Compte à rebours pour renvoyer le code -->
        <div class="text-center mt-6">
            <p class="text-gray-500 text-sm">Vous n'avez pas reçu le code?</p>
            <div class="mt-2">
                <span id="countdown-text" class="text-gray-500 text-sm">Renvoyer le code dans </span>
                <span id="countdown" class="countdown">60</span>
                <span class="text-gray-500 text-sm">s</span>
            </div>
            <button id="resend-btn" class="text-[#0077B6] text-sm font-medium mt-2 hidden hover:underline">
                Renvoyer le code
            </button>
        </div>
        
        <!-- État de succès (caché initialement) -->
        <div id="success-state" class="hidden text-center mt-8">
            <div class="success-checkmark">
                <svg class="success-checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
                    <circle class="success-checkmark-circle" cx="26" cy="26" r="25" fill="none"/>
                    <path class="success-checkmark-check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"/>
                </svg>
            </div>
            <h2 class="text-xl font-bold text-gray-800 mt-4">Vérification réussie!</h2>
            <a href="/forgotpassword" class="text-gray-600 mt-2">Votre compte a été sécurisé avec succès.</a>
          
            <button id="continue-btn" class="btn-primary mt-6">
                Continuer
            </button>
        </div>
    </div>

    <!-- Notification Toast -->
    <div id="notification" class="notification-toast hidden">
        <i data-lucide="info" class="w-5 h-5 mr-2"></i>
        <span id="notification-message"></span>
    </div>

    <script>

        // Récupérer l'URL complète
const urlParams = new URLSearchParams(window.location.search);

// Obtenir la valeur du paramètre 'email'
const email = urlParams.get('email');

console.log(email); // Affiche : test@example.com

        // Initialisation des icônes Lucide
        lucide.createIcons();
        
        // Références aux éléments du DOM
        const digitInputs = document.querySelectorAll('.code-input');
        const form = document.getElementById('verification-form');
        const codeError = document.getElementById('code-error');
        const errorMessage = document.getElementById('error-message');
        const countdownElement = document.getElementById('countdown');
        const countdownText = document.getElementById('countdown-text');
        const resendBtn = document.getElementById('resend-btn');
        const successState = document.getElementById('success-state');
        const continueBtn = document.getElementById('continue-btn');
        
        // Variables pour le compte à rebours
        let countdown = 60;
        let countdownInterval;
        
        // Fonction pour démarrer le compte à rebours
        function startCountdown() {
            countdown = 60;
            countdownElement.textContent = countdown;
            countdownText.classList.remove('hidden');
            countdownElement.classList.remove('hidden');
            resendBtn.classList.add('hidden');
            
            clearInterval(countdownInterval);
            countdownInterval = setInterval(() => {
                countdown--;
                countdownElement.textContent = countdown;
                
                if (countdown <= 0) {
                    clearInterval(countdownInterval);
                    countdownText.classList.add('hidden');
                    countdownElement.classList.add('hidden');
                    resendBtn.classList.remove('hidden');
                }
            }, 1000);
        }
        
        // Fonction pour n'autoriser que les chiffres
        function allowOnlyNumbers(event) {
            // Empêcher la saisie par défaut
            const key = event.key;
            
            // Autoriser les touches de contrôle (retour, tab, etc.)
            if (event.ctrlKey || event.altKey || event.metaKey) {
                return;
            }
            
            // Autoriser les touches de navigation
            if ([
                'ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown',
                'Backspace', 'Delete', 'Tab', 'Home', 'End'
            ].includes(key)) {
                return;
            }
            
            // Empêcher tout ce qui n'est pas un chiffre
            if (!/^\d$/.test(key)) {
                event.preventDefault();
                
                // Animation d'erreur pour indiquer que la saisie est invalide
                event.target.classList.add('input-shake');
                setTimeout(() => {
                    event.target.classList.remove('input-shake');
                }, 500);
                
                return false;
            }
        }
        
        // Gestion de la navigation entre les champs
        digitInputs.forEach((input, index) => {
            // Événement pour empêcher la saisie de caractères non numériques
            input.addEventListener('keydown', allowOnlyNumbers);
            
            // Aller au champ suivant quand un chiffre est saisi
            input.addEventListener('input', (e) => {
                const value = e.target.value;
                
                // Nettoyer la valeur pour ne garder que les chiffres
                const cleanedValue = value.replace(/\D/g, '');
                
                // Si la valeur nettoyée est différente de la valeur originale
                if (cleanedValue !== value) {
                    e.target.value = cleanedValue;
                }
                
                if (cleanedValue.length === 1) {
                    input.classList.add('filled');
                    
                    if (index < digitInputs.length - 1) {
                        digitInputs[index + 1].focus();
                    }
                } else if (cleanedValue.length === 0) {
                    input.classList.remove('filled');
                }
            });
            
            // Gérer les collages de code (par exemple, depuis un SMS)
            input.addEventListener('paste', (e) => {
                e.preventDefault();
                const pastedData = e.clipboardData.getData('text');
                const cleanedData = pastedData.replace(/\D/g, '');
                
                if (cleanedData.length >= 6) {
                    for (let i = 0; i < digitInputs.length; i++) {
                        if (i < cleanedData.length) {
                            digitInputs[i].value = cleanedData[i];
                            digitInputs[i].classList.add('filled');
                        }
                    }
                    
                    // Soumettre automatiquement le formulaire
                    // setTimeout(() => {
                    //     form.dispatchEvent(new Event('submit'));
                    // }, 100);
                }
            });
            
            // Permettre la navigation avec les flèches et la suppression
            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace') {
                    if (input.value === '' && index > 0) {
                        digitInputs[index - 1].focus();
                    }
                    input.classList.remove('filled');
                } else if (e.key === 'ArrowLeft' && index > 0) {
                    digitInputs[index - 1].focus();
                } else if (e.key === 'ArrowRight' && index < digitInputs.length - 1) {
                    digitInputs[index + 1].focus();
                }
            });
            
            // Empêcher le glisser-déposer de texte
            input.addEventListener('drop', (e) => {
                e.preventDefault();
                return false;
            });
        });
        
        // Fonction pour afficher une notification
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
        
        // Fonction pour afficher une erreur
        function showError(message) {
            codeError.classList.remove('hidden');
            errorMessage.textContent = message;
            
            // Animation de secousse
            digitInputs.forEach(input => {
                input.classList.add('input-shake');
                setTimeout(() => {
                    input.classList.remove('input-shake');
                }, 500);
            });
        }
        
        // Fonction pour cacher l'erreur
        function hideError() {
            codeError.classList.add('hidden');
        }
        
        // Soumission du formulaire
        form.addEventListener('submit', async (e) => {
    e.preventDefault();
    
    let code = '';
    digitInputs.forEach(input => code += input.value);

    if(code.length !== 6 || !/^\d+$/.test(code)) {
        showError('Veuillez entrer un code valide à 6 chiffres');
        return;
    }

    hideError();

    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i data-lucide="loader" class="w-5 h-5 animate-spin"></i> Vérification...';
    submitBtn.disabled = true;


    try {
        // Envoi du code en POST vers le backend
        const response = await fetch('/verify_reset_code', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ code,email })
        });

        const data = await response.json();

        if(data.success) {
            // Afficher l'état de succès
            successState.classList.remove('hidden');
            form.classList.add('hidden');
            showNotification('Code vérifié avec succès!', 'success');
        } else {
            showError(data.message || 'Code invalide');
        }

    } catch (error) {
        console.error(error);
        showError('Une erreur est survenue');
    } finally {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }
});

        
        // Renvoyer le code
        resendBtn.addEventListener('click', async () => {
            resendBtn.innerHTML = '<i data-lucide="loader" class="w-4 h-4 animate-spin"></i> Envoi...';
            resendBtn.disabled = true;
            // tout en haut de ton <script>
            // const email = new URLSearchParams(window.location.search).get("email");

            try {
                const response = await fetch("sendresetcode", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({ email })
                
            });

            const data = await response.json();

                if (data.success) {
                    showNotification('Code envoyé avec succès!', 'success');
                    startCountdown();
                } else {
                    showNotification(data.message || 'Erreur lors de l\'envoi du code', 'error');
                }


                
                

            } catch (error) {
                console.error('Erreur:', error);
                showNotification('Une erreur est survenue', 'error');
            } finally {
                resendBtn.innerHTML = 'Renvoyer le code';
                resendBtn.disabled = false;
            }

        });
        
        // Bouton continuer 

        continueBtn.addEventListener('click', () => {
            // window.location.href = '/resetpassword';

            alert('click resuuit')
        });
        

        document.addEventListener('DOMContentLoaded', () => {
            startCountdown();
            
           
            setTimeout(() => {
                digitInputs[0].focus();
            }, 300);
        });

        // Empêcher le contexte menu (clic droit) sur les champs de saisie
        digitInputs.forEach(input => {
            input.addEventListener('contextmenu', (e) => {
                e.preventDefault();
                return false;
            });
        });
    </script>
</body>
</html>