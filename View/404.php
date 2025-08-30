
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Non Trouvée | Link-Shield</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../public/assets/css/404.css">
</head>


<body class="flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 grid-pattern">
    <div class="max-w-3xl w-full space-y-8 text-center">
        <!-- En-tête -->
        <div>
            <a href="/" class="inline-flex items-center space-x-2 text-[#023E8A] hover:text-[#0077B6] transition-colors mb-8">
                <i data-lucide="shield" class="w-8 h-8"></i>
                <span class="text-2xl font-black">Link-Shield</span>
            </a>
        </div>

        <!-- Contenu principal -->
        <div class="bg-white/90 backdrop-blur-lg rounded-3xl shadow-2xl shield-glow overflow-hidden border border-white/20">
            <div class="p-8 md:p-12 relative">
                <!-- Élément d'animation de balayage -->
                <div class="scan-beam"></div>

                <!-- Illustration et message d'erreur -->
                <div class="relative mb-8">
                    <div class="orbit absolute inset-0 flex items-center justify-center">
                        <div class="w-64 h-64 rounded-full border-2 border-dashed border-[#00B4D8]/20"></div>
                    </div>

                    <div class="floating relative z-10">
                        <div class="inline-flex items-center justify-center bg-gradient-to-br from-[#CAF0F8] to-[#ADE8F4] p-8 rounded-2xl shadow-lg border-4 border-white">
                            <i data-lucide="shield-off" class="w-20 h-20 text-[#0077B6]"></i>
                        </div>
                    </div>

                    <!-- Icônes flottantes -->
                    <div class="absolute top-0 left-1/4 floating" style="animation-delay: 0.5s;">
                        <i data-lucide="link" class="w-8 h-8 text-[#00B4D8]"></i>
                    </div>
                    <div class="absolute top-10 right-1/4 floating" style="animation-delay: 1s;">
                        <i data-lucide="alert-circle" class="w-6 h-6 text-[#ef4444]"></i>
                    </div>
                    <div class="absolute bottom-5 left-1/3 floating" style="animation-delay: 1.5s;">
                        <i data-lucide="search" class="w-5 h-5 text-[#0077B6]"></i>
                    </div>
                </div>

                <h1 class="text-6xl md:text-8xl font-black mb-4 glitch" data-text="404">404</h1>

                <h2 class="text-2xl md:text-3xl font-bold text-[#023E8A] mb-6">
                    Page <span class="broken-link text-[#ef4444]">non trouvée</span>
                </h2>

                <p class="text-gray-600 max-w-xl mx-auto mb-8">
                    Oups ! Il semble que le lien que vous avez suivi soit cassé ou que la page ait été déplacée.
                    Notre bouclier de sécurité n'a pas détecté de menace, mais cette page n'existe pas.
                </p>

                <!-- Actions -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="/" class="inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-[#0077B6] to-[#00B4D8] text-white font-semibold rounded-xl hover:shadow-lg transition-all transform hover:-translate-y-1">
                        <i data-lucide="home" class="w-5 h-5 mr-2"></i>
                        Retour à l'accueil
                    </a>

                    <a href="#" id="goBack" class="inline-flex items-center justify-center px-6 py-3 bg-white text-[#0077B6] font-semibold rounded-xl border border-[#0077B6] hover:bg-[#0077B6] hover:text-white transition-all">
                        <i data-lucide="arrow-left" class="w-5 h-5 mr-2"></i>
                        Page précédente
                    </a>
                </div>

                <!-- Section de sécurité -->
                <div class="mt-10 pt-8 border-t border-gray-200">
                    <div class="flex items-center justify-center space-x-2 text-gray-500 mb-4">
                        <i data-lucide="shield-check" class="w-5 h-5 text-green-500"></i>
                        <span class="text-sm">Aucune menace de sécurité détectée</span>
                    </div>
                    <p class="text-sm text-gray-500">
                        Même sur une page 404, votre sécurité reste notre priorité.
                    </p>
                </div>
            </div>
        </div>

        <!-- Recherche -->
        <div class="bg-white/90 backdrop-blur-lg rounded-2xl shadow-lg p-6">
            <h3 class="text-lg font-semibold text-[#023E8A] mb-4">Rechercher sur le site</h3>
            <div class="relative max-w-xl mx-auto">
                <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 w-5 h-5"></i>
                <input type="text" placeholder="Que cherchez-vous ?" class="w-full pl-12 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#00B4D8] focus:border-transparent">
            </div>
        </div>

        <!-- Pied de page -->
        <div class="text-center text-gray-500 text-sm">
            <p>© 2025 Link-Shield. Tous droits réservés.</p>
        </div>
    </div>

    <script src="../public/assets/js/404.js"></script>

