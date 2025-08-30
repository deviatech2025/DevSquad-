<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Link-Shield | Sécurisez Chaque Clic</title>

    <!-- Scripts et polices externes -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="/public/assets/css/accueil.css">


</head>

<body class="antialiased">
    <!-- Notification Toast -->
    <div id="notification" class="notification-toast hidden">
        <i data-lucide="info" class="w-5 h-5 mr-2"></i>
        <span id="notification-message"></span>
    </div>

    <!-- En-tête -->
    <header id="header" class="header-glass fixed top-0 left-0 right-0 z-50">
        <div class="container mx-auto px-4 py-3 md:px-6 md:py-4 flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <i data-lucide="shield" class="text-[#00B4D8] w-8 h-8"></i>
                <span class="text-2xl font-black text-[#023E8A]">Link-Shield</span>
            </div>




























            <nav class="hidden md:flex items-center space-x-8">
                <a href="#features" class="text-gray-600 hover:text-[#0077B6] transition-colors duration-300 font-medium">Fonctionnalités</a>
                <a href="#how-it-works" class="text-gray-600 hover:text-[#0077B6] transition-colors duration-300 font-medium">Comment ça marche</a>
                <a href="#" id="open-login" class="btn-primary text-sm py-2 px-5">Commencer</a>
            </nav>

            <button aria-label="Menu" id="menu-button" class="md:hidden text-[#023E8A] p-2 rounded-lg hover:bg-gray-100 transition-colors">
                <i data-lucide="menu" class="w-6 h-6"></i>
            </button>
        </div>

        <nav id="mobile-menu" class="md:hidden bg-white/95 backdrop-blur-sm shadow-lg border-t border-gray-100">
            <div class="container mx-auto px-4 py-4 flex flex-col space-y-4">
                <a href="#features" class="text-gray-600 hover:text-[#0077B6] transition-colors py-2 font-medium">Fonctionnalités</a>
                <a href="#how-it-works" class="text-gray-600 hover:text-[#0077B6] transition-colors py-2 font-medium">Comment ça marche</a>
                <a href="#" id="open-login-mobile" class="btn-primary text-center py-3">Commencer</a>
            </div>
        </nav>
    </header>

    <main>
        <!-- Section Héro avec Analyseur Instantané -->
        <section class="hero-section pt-32 pb-20 md:pt-40 md:pb-28 overflow-hidden">
            <div class="container mx-auto px-4 md:px-6 text-center relative z-10">
                <h1 class="hero-title text-4xl md:text-5xl lg:text-6xl font-black text-[#023E8A] mb-6 leading-tight scroll-reveal">
                    Naviguez en toute <span class="gradient-text">sécurité</span><br>Vérifiez avant de cliquer
                </h1>

                <p class="max-w-3xl mx-auto text-lg md:text-xl text-gray-600 mb-10 scroll-reveal" style="transition-delay: 200ms">
                    Un doute sur un lien ? Analysez-le instantanément avec notre bouclier et protégez-vous contre le phishing, les arnaques et les malwares.
                </p>

                <!-- Module d'analyse instantanée -->
                <div id="analyzer-container" class="max-w-2xl mx-auto bg-white p-6 rounded-2xl shadow-xl shield-glow scroll-reveal" style="transition-delay: 400ms">
                    <!-- Formulaire d'analyse -->
                    <form id="instant-analyzer-form" class="space-y-4">
                        <div class="flex flex-col sm:flex-row items-center gap-3">
                            <div class="relative flex-grow">
                                <i data-lucide="link" class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 w-5 h-5"></i>
                                <input
                                    type="url"
                                    id="url-input"
                                    placeholder="https://exemple.com"
                                    required
                                    class="w-full pl-12 pr-4 py-4 text-gray-700 bg-gray-50 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00B4D8] focus:border-transparent transition" />
                            </div>
                            <button
                                type="submit"
                                id="analyze-button"
                                class="w-full sm:w-auto flex-shrink-0 bg-gradient-to-r from-[#0077B6] to-[#00B4D8] text-white font-semibold px-6 py-4 rounded-xl hover:scale-105 transition-transform shadow-lg hover:shadow-blue-300/50 flex items-center justify-center space-x-2">
                                <i data-lucide="scan" class="w-5 h-5"></i>
                                <span>Analyser</span>
                            </button>
                        </div>

                        <div id="trial-counter-container" class="text-sm text-gray-500">
                            Il vous reste <span id="trial-count" class="font-bold text-[#0077B6]">5</span> analyses gratuites.
                        </div>
                    </form>

                    <!-- Message lorsque la limite est atteinte -->
                    <div id="limit-reached-cta" class="hidden">
                        <div class="p-6 rounded-2xl bg-gradient-to-br from-blue-50 to-blue-100 text-center border border-blue-200">
                            <i data-lucide="unlock" class="w-12 h-12 text-[#0077B6] mx-auto mb-4"></i>
                            <h3 class="text-xl font-bold text-[#023E8A] mb-2">Vous avez utilisé vos 5 analyses gratuites !</h3>
                            <p class="text-gray-600 mb-6">
                                Pour continuer à sécuriser vos liens sans limite, sauvegarder votre historique et accéder à des rapports détaillés, créez votre compte gratuit.
                            </p>
                            <button id="cta-register-modal" class="btn-primary w-full sm:w-auto">
                                S'inscrire gratuitement
                            </button>
                            <p class="mt-4 text-sm">
                                <a href="#" id="cta-login-modal" class="text-gray-600 hover:text-[#0077B6] transition-colors underline">
                                    Déjà un compte ? Connectez-vous
                                </a>
                            </p>
                        </div>
                    </div>

                    <!-- Message d'erreur -->
                    <div id="analyzer-error" class="text-red-500 text-sm mt-2 hidden"></div>

                    <!-- Résultats d'analyse -->
                    <div id="result-container" class="mt-6 text-left hidden">
                        <!-- État de chargement -->
                        <div id="loading-state" class="hidden">
                            <p class="text-lg font-semibold text-[#023E8A] text-center mb-3">Analyse en cours...</p>
                            <div class="w-full bg-gray-200 rounded-full h-2 overflow-hidden">
                                <div id="scan-progress" class="h-full rounded-full w-0"></div>
                            </div>
                        </div>

                        <!-- Carte de résultat -->
                        <div id="result-card" class="p-6 rounded-2xl hidden">
                            <div class="flex items-start gap-4">
                                <div id="result-icon" class="flex-shrink-0"></div>
                                <div>
                                    <h3 id="result-title" class="text-xl font-bold text-gray-800"></h3>
                                    <p id="result-message" class="mt-1 text-gray-600"></p>
                                </div>
                            </div>

                            <!-- CTA après résultat -->
                            <div id="bridge-cta" class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg text-center">
                                <h4 class="font-bold text-[#023E8A]">Passez au niveau supérieur !</h4>
                                <p class="text-sm text-gray-700 mt-1 mb-3">
                                    Créez un compte gratuit pour sauvegarder cette analyse, accéder à votre historique complet et débloquer des statistiques de sécurité détaillées.
                                </p>
                                <button id="bridge-register-button" class="btn-primary text-sm py-2 px-4">
                                    Créer mon compte gratuit
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section Statistiques -->
        <section class="py-16 bg-white">
            <div class="container mx-auto px-4 md:px-6">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 md:gap-8 text-center">
                    <div class="scroll-reveal">
                        <div class="text-3xl md:text-4xl font-bold text-[#0077B6] mb-2">1.2M+</div>
                        <div class="text-gray-600">Liens analysés</div>
                    </div>
                    <div class="scroll-reveal" style="transition-delay: 100ms">
                        <div class="text-3xl md:text-4xl font-bold text-[#0077B6] mb-2">98.7%</div>
                        <div class="text-gray-600">Précision</div>
                    </div>
                    <div class="scroll-reveal" style="transition-delay: 200ms">
                        <div class="text-3xl md:text-4xl font-bold text-[#0077B6] mb-2">24/7</div>
                        <div class="text-gray-600">Surveillance</div>
                    </div>
                    <div class="scroll-reveal" style="transition-delay: 300ms">
                        <div class="text-3xl md:text-4xl font-bold text-[#0077B6] mb-2">50K+</div>
                        <div class="text-gray-600">Utilisateurs</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section Fonctionnement -->
        <section id="how-it-works" class="py-20 bg-gray-50">
            <div class="container mx-auto px-4 md:px-6">
                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold text-[#023E8A] scroll-reveal">La sécurité en 3 étapes simples</h2>
                    <p class="text-lg text-gray-600 mt-4 max-w-2xl mx-auto scroll-reveal" style="transition-delay: 200ms">
                        Protégez-vous sans effort. Notre processus est conçu pour être rapide, intuitif et transparent.
                    </p>
                </div>

                <div class="grid md:grid-cols-3 gap-8 md:gap-12 text-center relative">
                    <!-- Ligne de connexion (pour desktop) -->
                    <div class="hidden md:block absolute top-1/2 left-0 right-0 h-1 -mt-6">
                        <svg width="100%" height="100%" viewBox="0 0 100 1" preserveAspectRatio="none">
                            <path d="M 0,0.5 L 100,0.5" stroke="#CAF0F8" stroke-width="4" stroke-dasharray="8 8"></path>
                        </svg>
                    </div>

                    <!-- Étape 1 -->
                    <div class="scroll-reveal z-10">
                        <div class="bg-gradient-to-br from-[#CAF0F8] to-[#ADE8F4] p-6 rounded-full inline-block mb-6 border-4 border-white shadow-lg">
                            <i data-lucide="clipboard" class="w-8 h-8 text-[#0077B6]"></i>
                        </div>
                        <h3 class="text-xl font-bold text-[#023E8A] mb-2">1. Collez le lien</h3>
                        <p class="text-gray-600">
                            Copiez et collez simplement le lien suspect dans notre analyseur. Aucune installation requise.
                        </p>
                    </div>

                    <!-- Étape 2 -->
                    <div class="scroll-reveal z-10" style="transition-delay: 200ms">
                        <div class="bg-gradient-to-br from-[#CAF0F8] to-[#ADE8F4] p-6 rounded-full inline-block mb-6 border-4 border-white shadow-lg">
                            <i data-lucide="shield" class="w-8 h-8 text-[#0077B6]"></i>
                        </div>
                        <h3 class="text-xl font-bold text-[#023E8A] mb-2">2. Analyse intelligente</h3>
                        <p class="text-gray-600">
                            Notre technologie analyse l'URL en temps réel contre des millions de menaces connues.
                        </p>
                    </div>

                    <!-- Étape 3 -->
                    <div class="scroll-reveal z-10" style="transition-delay: 400ms">
                        <div class="bg-gradient-to-br from-[#CAF0F8] to-[#ADE8F4] p-6 rounded-full inline-block mb-6 border-4 border-white shadow-lg">
                            <i data-lucide="check-circle" class="w-8 h-8 text-[#0077B6]"></i>
                        </div>
                        <h3 class="text-xl font-bold text-[#023E8A] mb-2">3. Verdict instantané</h3>
                        <p class="text-gray-600">
                            Recevez un résultat clair et détaillé en quelques secondes seulement.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section Fonctionnalités -->
        <section id="features" class="py-20 bg-white">
            <div class="container mx-auto px-4 md:px-6">
                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold text-[#023E8A] scroll-reveal">Un bouclier intelligent à votre service</h2>
                    <p class="text-lg text-gray-600 mt-4 max-w-2xl mx-auto scroll-reveal" style="transition-delay: 200ms">
                        Link-Shield va au-delà de la simple détection. Nous vous donnons les moyens de comprendre et de maîtriser votre sécurité numérique.
                    </p>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Fonctionnalité 1 -->
                    <div class="bg-white p-6 rounded-2xl shadow-lg card-hover scroll-reveal border border-gray-100">
                        <i data-lucide="bar-chart-3" class="w-10 h-10 text-[#00B4D8] mb-4"></i>
                        <h3 class="text-xl font-bold text-[#023E8A] mb-2">Tableau de Bord Personnel</h3>
                        <p class="text-gray-600">
                            Visualisez votre historique d'analyses, suivez vos statistiques et voyez combien de menaces vous avez évitées.
                        </p>
                    </div>

                    <!-- Fonctionnalité 2 -->
                    <div class="bg-white p-6 rounded-2xl shadow-lg card-hover scroll-reveal border border-gray-100" style="transition-delay: 150ms">
                        <i data-lucide="book-open" class="w-10 h-10 text-[#00B4D8] mb-4"></i>
                        <h3 class="text-xl font-bold text-[#023E8A] mb-2">Explications Pédagogiques</h3>
                        <p class="text-gray-600">
                            Comprenez pourquoi un lien est dangereux grâce à des explications claires générées par notre technologie.
                        </p>
                    </div>

                    <!-- Fonctionnalité 3 -->
                    <div class="bg-white p-6 rounded-2xl shadow-lg card-hover scroll-reveal border border-gray-100" style="transition-delay: 300ms">
                        <i data-lucide="chrome" class="w-10 h-10 text-[#00B4D8] mb-4"></i>
                        <h3 class="text-xl font-bold text-[#023E8A] mb-2">Extension Navigateur</h3>
                        <p class="text-gray-600">
                            Intégrez Link-Shield directement à votre navigateur pour une protection en continu, sans même y penser.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section CTA Finale -->
        <section class="py-20 bg-gradient-to-r from-[#03045E] via-[#023E8A] to-[#0077B6]">
            <div class="container mx-auto px-4 md:px-6 text-center">
                <div class="max-w-3xl mx-auto scroll-reveal">
                    <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Prêt à reprendre le contrôle ?</h2>
                    <p class="text-blue-100 text-lg mb-8">
                        La sécurité numérique ne devrait pas être compliquée. Créez votre compte gratuit et rejoignez des milliers d'utilisateurs qui naviguent plus sereinement.
                    </p>
                    <button id="cta-register-bottom" class="bg-white text-[#0077B6] font-semibold px-8 py-4 rounded-xl hover:bg-blue-50 transition-colors transform hover:scale-105">
                        Créer mon bouclier gratuit
                    </button>
                </div>
            </div>
        </section>
    </main>

    <!-- Modals de Connexion/Inscription -->
    <div id="auth-overlay" class="fixed inset-0 bg-black bg-opacity-70 z-50 flex items-center justify-center p-4 hidden opacity-0 transition-opacity duration-300">
        <div class="relative w-full max-w-md">
            <button aria-label="Fermer" id="close-auth" class="absolute -top-12 right-0 text-white text-2xl hover:text-[#00B4D8] transition-colors">
                <i data-lucide="x" class="w-8 h-8"></i>
            </button>

            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden animate-fade-in-up">
                <div class="flex border-b">
                    <button id="login-tab" class="flex-1 py-4 font-semibold text-gray-700 tab-active border-b-2 border-[#0077B6]">Connexion</button>
                    <button id="register-tab" class="flex-1 py-4 font-semibold text-gray-700">Inscription</button>
                </div>

                <!-- Formulaire de connexion -->
                <form id="login-form" class="p-6 space-y-5" action="/login" method="POST">
                    <div class="text-center mb-4">
                        <h3 class="text-2xl font-bold text-[#023E8A]">Content de vous revoir</h3>
                        <p class="text-gray-500 mt-1">Entrez vos identifiants pour accéder à votre compte</p>
                    </div>

                    <div class="form-input-group">
                        <input type="email" id="login-email" class="form-input" placeholder=" " name="email" />
                        <label for="login-email" class="floating-label">Adresse e-mail</label>
                        <i data-lucide="mail" class="absolute right-3 top-3 text-gray-400 w-5 h-5"></i>
                        <div class="text-red-500 text-xs mt-1 hidden" id="login-email-error"></div>
                    </div>

                    <div class="form-input-group">
                        <input type="password" id="login-password" class="form-input" placeholder=" " name="password" />
                        <label for="login-password" class="floating-label">Mot de passe</label>
                        <i data-lucide="lock" class="absolute right-3 top-3 text-gray-400 w-5 h-5"></i>
                        <span class="absolute right-10 top-3 text-gray-400 cursor-pointer" id="toggle-login-password">
                            <i data-lucide="eye" class="w-5 h-5"></i>
                        </span>
                        <div class="text-red-500 text-xs mt-1 hidden" id="login-password-error"></div>
                    </div>

                    <div class="flex justify-between items-center">
                        <label class="flex items-center space-x-2 cursor-pointer">
                            <input type="checkbox" class="rounded text-[#00B4D8] focus:ring-[#00B4D8]" />
                            <span class="text-sm text-gray-600">Se souvenir de moi</span>
                        </label>
                        <a href="/forgotpassword" class="text-sm text-[#0077B6] hover:underline">Mot de passe oublié?</a>
                    </div>

                    <button type="submit" class="btn-primary w-full py-3">
                        Se connecter
                    </button>
                </form>

                <!-- Formulaire d'inscription -->
                <form id="register-form" class="p-6 space-y-5 hidden" action="/register" method="POST">
                    <div class="text-center mb-4">
                        <h3 class="text-2xl font-bold text-[#023E8A]">Rejoignez-nous</h3>
                        <p class="text-gray-500 mt-1">Créez votre compte pour commencer à sécuriser vos liens</p>
                        <p id='error' style='color:red'></p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="form-input-group">
                            <input type="text" id="register-firstname" class="form-input" name="firstname" placeholder=" " required minlength="2" />
                            <label for="register-firstname" class="floating-label">Prénom</label>
                            <i data-lucide="user" class="absolute right-3 top-3 text-gray-400 w-5 h-5"></i>
                            <div class="text-red-500 text-xs mt-1 hidden" id="register-firstname-error"></div>
                        </div>

                        <div class="form-input-group">
                            <input type="text" id="register-lastname" class="form-input" name="lastname" placeholder=" " required minlength="2" />
                            <label for="register-lastname" class="floating-label">Nom</label>
                            <i data-lucide="user" class="absolute right-3 top-3 text-gray-400 w-5 h-5"></i>
                            <div class="text-red-500 text-xs mt-1 hidden" id="register-lastname-error"></div>
                        </div>
                    </div>

                    <div class="form-input-group">
                        <input type="email" id="register-email" class="form-input" placeholder=" " name="email" required />
                        <label for="register-email" class="floating-label">Adresse e-mail</label>
                        <i data-lucide="mail" class="absolute right-3 top-3 text-gray-400 w-5 h-5"></i>
                        <div class="text-red-500 text-xs mt-1 hidden" id="register-email-error"></div>
                    </div>

                    <div class="form-input-group">
                        <input type="password" id="register-password" class="form-input" placeholder=" " name="password" required minlength="8" />
                        <label for="register-password" class="floating-label">Mot de passe</label>
                        <i data-lucide="lock" class="absolute right-3 top-3 text-gray-400 w-5 h-5"></i>
                        <span class="absolute right-10 top-3 text-gray-400 cursor-pointer" id="toggle-register-password">
                            <i data-lucide="eye" class="w-5 h-5"></i>
                        </span>
                        <div class="text-red-500 text-xs mt-1 hidden" id="register-password-error"></div>
                    </div>

                    <div class="form-input-group">
                        <input type="password" id="register-confirm-password" class="form-input" placeholder=" " required />
                        <label for="register-confirm-password" class="floating-label">Confirmer le mot de passe</label>
                        <i data-lucide="lock" class="absolute right-3 top-3 text-gray-400 w-5 h-5"></i>
                        <div class="text-red-500 text-xs mt-1 hidden" id="register-confirm-password-error"></div>
                    </div>

                    <label class="flex items-start space-x-2 cursor-pointer">
                        <input type="checkbox" id="register-terms" class="rounded text-[#00B4D8] focus:ring-[#00B4D8] mt-1" required />
                        <span class="text-sm text-gray-600">
                            J'accepte les <a href="#" class="text-[#0077B6] hover:underline">conditions d'utilisation</a>
                            et la <a href="#" class="text-[#0077B6] hover:underline">politique de confidentialité</a>
                        </span>
                    </label>
                    <div class="text-red-500 text-xs mt-1 hidden" id="register-terms-error"></div>

                    <button type="submit" class="btn-primary w-full py-3">
                        Créer un compte
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Pied de page -->
    <footer class="bg-white border-t border-gray-200">
        <div class="container mx-auto px-4 md:px-6 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center md:text-left">
                <!-- Colonne 1: Marque -->
                <div class="md:col-span-1">
                    <div class="flex items-center justify-center md:justify-start space-x-2 mb-4">
                        <i data-lucide="shield" class="text-[#00B4D8] w-8 h-8"></i>
                        <span class="text-2xl font-bold text-[#023E8A]">Link-Shield</span>
                    </div>
                    <p class="text-gray-500">
                        Sécuriser chaque clic pour un web plus sûr et plus confiant.
                    </p>
                </div>

                <!-- Colonne 2: Navigation -->
                <div>
                    <h3 class="font-bold text-lg text-[#023E8A] mb-4">Navigation</h3>
                    <ul class="space-y-2">
                        <li><a href="#features" class="text-gray-600 hover:text-[#0077B6] transition-colors">Fonctionnalités</a></li>
                        <li><a href="#how-it-works" class="text-gray-600 hover:text-[#0077B6] transition-colors">Comment ça marche</a></li>
                        <li><a href="#" class="text-gray-600 hover:text-[#0077B6] transition-colors">À propos</a></li>
                        <li><a href="#" class="text-gray-600 hover:text-[#0077B6] transition-colors">Contact</a></li>
                    </ul>
                </div>

                <!-- Colonne 3: Légal -->
                <div>
                    <h3 class="font-bold text-lg text-[#023E8A] mb-4">Légal</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-600 hover:text-[#0077B6] transition-colors">Conditions d'utilisation</a></li>
                        <li><a href="#" class="text-gray-600 hover:text-[#0077B6] transition-colors">Politique de confidentialité</a></li>
                        <li><a href="#" class="text-gray-600 hover:text-[#0077B6] transition-colors">Gestion des cookies</a></li>
                    </ul>
                </div>

                <!-- Colonne 4: Suivez-nous -->
                <div>
                    <h3 class="font-bold text-lg text-[#023E8A] mb-4">Suivez-nous</h3>
                    <div class="flex justify-center md:justify-start space-x-4">
                        <a href="#" aria-label="Twitter" class="text-gray-500 hover:text-[#00B4D8] transition-colors">
                            <i data-lucide="twitter" class="w-6 h-6"></i>
                        </a>
                        <a href="#" aria-label="Facebook" class="text-gray-500 hover:text-[#00B4D8] transition-colors">
                            <i data-lucide="facebook" class="w-6 h-6"></i>
                        </a>
                        <a href="#" aria-label="LinkedIn" class="text-gray-500 hover:text-[#00B4D8] transition-colors">
                            <i data-lucide="linkedin" class="w-6 h-6"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Ligne de séparation et copyright -->
            <div class="mt-12 pt-8 border-t border-gray-200 text-center text-gray-500 text-sm">
                <p>&copy; 2025 Link-Shield. Tous droits réservés.</p>
            </div>
        </div>
    </footer>
    <script src="public/assets/js/accueil.js"></script>
     <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <?php
    if ($messages??'') {
    ?>
       
        <script>
            document.getElementById('open-login').click();
            document.getElementById('register-tab').click();




            // Affichage automatique si PHP fournit un message
            <?php if (!empty($message)) : ?>
                alert("<?= addslashes($message) ?>");
            <?php endif; ?>
        </script>
    <?php
    }
    ?>
    <script>
        const params = new URLSearchParams(window.location.search);

        // 2. Vérifier si le paramètre "message" existe
        const message = params.get('message');
        // alert(message)
        if (message) {

            Swal.fire({
                icon: 'error', // 'success', 'warning', 'info', 'question'
                title: 'Oops...',
                text: message,
                confirmButtonText: 'Compris',
                customClass: {
                    popup: 'rounded-2xl shadow-xl', // coins arrondis et ombre
                    confirmButton: 'bg-[#0077B6] text-white hover:bg-[#00B4D8]' // style bouton
                }
            });

            document.getElementById('open-login').click();
            document.getElementById('register-tab').click();
            document.getElementById('error').textContent = message;

            // Facultatif : afficher le message dans la console
            console.log("Message trouvé dans l'URL :", decodeURIComponent(message));
            showErrorModal(decodeURIComponent(message));
        }
    </script>


</body>

</html>