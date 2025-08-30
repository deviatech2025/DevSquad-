<style>
    /* --- Styles Généraux --- */
    body {
        font-family: "Inter", sans-serif;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        min-height: 100vh;
    }

    /* --- Barre Latérale --- */
    .sidebar {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-right: 1px solid rgba(226, 232, 240, 0.8);
        width: 280px;
        padding: 1.5rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        flex-direction: column;
        box-shadow: 0 0 25px rgba(0, 119, 182, 0.08);
        position: fixed;
        height: 100vh;
        z-index: 50;
        overflow-y: auto;
        left: 0;
        top: 0;
    }

    .sidebar.collapsed {
        width: 80px;
        padding: 1rem 0.5rem;
    }

    .sidebar-header {
        display: flex;
        align-items: center;
        height: 80px;
        padding: 0 0.5rem;
        margin-bottom: 1rem;
        justify-content: center;
    }

    .sidebar.collapsed .sidebar-header {
        justify-content: center;
    }

    .sidebar-text {
        transition: all 0.2s ease-in-out;
        white-space: nowrap;
        overflow: hidden;
    }

    .sidebar.collapsed .sidebar-text {
        opacity: 0;
        pointer-events: none;
        width: 0;
        display: none;
    }

    .logo-text {
        font-size: 1.75rem;
        font-weight: 900;
        background: linear-gradient(135deg, #0077B6 0%, #00B4D8 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-left: 0.75rem;
    }

    .sidebar.collapsed .logo-text {
        display: none;
    }

    .nav-link {
        display: flex;
        align-items: center;
        padding: 0.875rem 1rem;
        border-radius: 0.75rem;
        color: #64748b;
        font-weight: 500;
        transition: all 0.2s ease;
        position: relative;
        margin-bottom: 0.5rem;
        justify-content: flex-start;
    }

    .sidebar.collapsed .nav-link {
        justify-content: center;
        padding: 0.875rem;
    }

    .nav-link:hover {
        background: rgba(0, 119, 182, 0.08);
        color: #0077B6;
        transform: translateX(5px);
    }

    .nav-link.active {
        background: linear-gradient(135deg, #0077B6 0%, #00B4D8 100%);
        color: white;
        box-shadow: 0 10px 15px -3px rgba(0, 119, 182, 0.2);
    }

    .nav-link.active::before {
        content: '';
        position: absolute;
        left: -1rem;
        height: 60%;
        width: 4px;
        background: linear-gradient(135deg, #0077B6 0%, #00B4D8 100%);
        border-radius: 0 4px 4px 0;
    }

    .sidebar.collapsed .nav-link.active::before {
        left: -0.5rem;
    }

    .nav-link i {
        width: 24px;
        height: 24px;
        flex-shrink: 0;
        transition: transform 0.2s ease;
    }

    .nav-link:hover i {
        transform: scale(1.1);
    }

    .sidebar-footer {
        display: flex;
        align-items: center;
        margin-top: auto;
        padding: 1rem 0.5rem;
        border-top: 1px solid rgba(226, 232, 240, 0.8);
    }

    .sidebar.collapsed .sidebar-footer {
        justify-content: center;
        flex-direction: column;
    }

    .user-avatar {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #e2e8f0;
        transition: all 0.3s ease;
    }

    .user-avatar:hover {
        border-color: #00B4D8;
        transform: scale(1.05);
    }

    .sidebar.collapsed .user-info {
        display: none;
    }

    .sidebar.collapsed .logout-btn {
        margin-left: 0;
        margin-top: 1rem;
    }

    /* --- Contenu Principal --- */
    .main-content {
        margin-left: 280px;
        transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        width: calc(100% - 280px);
    }

    .sidebar.collapsed~.main-content {
        margin-left: 80px;
        width: calc(100% - 80px);
    }

    .main-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem 1.5rem;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-bottom: 1px solid rgba(226, 232, 240, 0.8);
        position: sticky;
        top: 0;
        z-index: 40;
        transition: all 0.3s ease;
    }

    .menu-toggle {
        display: none;
    }

    .search-input {
        width: 320px;
        padding-left: 3rem;
        padding-right: 1rem;
        padding-top: 0.75rem;
        padding-bottom: 0.75rem;
        border-radius: 0.75rem;
        background: #f1f5f9;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .search-input:focus {
        background: white;
        border-color: #0077B6;
        box-shadow: 0 0 0 3px rgba(0, 119, 182, 0.1);
    }

    .header-actions {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    /* --- Styles spécifiques à la page Historique --- */
    .history-container {
        padding: 1.5rem;
    }

    .filter-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .filter-group {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    .filter-btn {
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        background: white;
        border: 1px solid #e2e8f0;
        font-weight: 500;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .filter-btn:hover {
        border-color: #0077B6;
        color: #0077B6;
    }

    .filter-btn.active {
        background: #0077B6;
        color: white;
        border-color: #0077B6;
    }

    .search-history {
        position: relative;
        width: 300px;
    }

    .history-card {
        background: white;
        border-radius: 1rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        margin-bottom: 1.5rem;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .history-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }

    .history-header {
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .history-url {
        font-weight: 600;
        color: #1e293b;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        max-width: 70%;
    }

    .history-date {
        color: #64748b;
        font-size: 0.875rem;
    }

    .history-body {
        padding: 1rem 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .history-icon {
        width: 48px;
        height: 48px;
        border-radius: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .history-icon.safe {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
    }

    .history-icon.dangerous {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
    }

    .history-icon.warning {
        background: rgba(245, 158, 11, 0.1);
        color: #f59e0b;
    }

    .history-details {
        flex-grow: 1;
    }

    .history-title {
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 0.25rem;
    }

    .history-description {
        color: #64748b;
        font-size: 0.875rem;
    }

    .history-threats {
        display: flex;
        gap: 0.5rem;
        margin-top: 0.5rem;
        flex-wrap: wrap;
    }

    .threat-tag {
        padding: 0.25rem 0.5rem;
        border-radius: 1rem;
        font-size: 0.75rem;
        font-weight: 500;
    }

    .threat-tag.safe {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
    }

    .threat-tag.dangerous {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
    }

    .threat-tag.warning {
        background: rgba(245, 158, 11, 0.1);
        color: #f59e0b;
    }

    .history-actions {
        display: flex;
        gap: 0.5rem;
    }

    .action-btn {
        padding: 0.5rem;
        border-radius: 0.5rem;
        background: #f8fafc;
        color: #64748b;
        transition: all 0.2s ease;
    }

    .action-btn:hover {
        background: #e2e8f0;
        color: #1e293b;
    }

    .pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 0.5rem;
        margin-top: 2rem;
    }

    .pagination-btn {
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        background: white;
        border: 1px solid #e2e8f0;
        color: #64748b;
        transition: all 0.2s ease;
    }

    .pagination-btn:hover {
        border-color: #0077B6;
        color: #0077B6;
    }

    .pagination-btn.active {
        background: #0077B6;
        color: white;
        border-color: #0077B6;
    }

    .empty-state {
        text-align: center;
        padding: 3rem;
        background: white;
        border-radius: 1rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    }

    .empty-icon {
        margin-bottom: 1rem;
        color: #cbd5e1;
    }

    /* --- Responsive Design --- */
    @media (max-width: 1024px) {
        .sidebar {
            transform: translateX(-100%);
            width: 280px;
        }

        .sidebar.open {
            transform: translateX(0);
        }

        .sidebar.collapsed {
            transform: translateX(-100%);
            width: 280px;
        }

        .sidebar.collapsed.open {
            transform: translateX(0);
        }

        .main-content {
            margin-left: 0 !important;
            width: 100%;
        }

        .menu-toggle {
            display: block;
        }

        .search-input {
            width: 240px;
        }

        .search-history {
            width: 100%;
        }
    }

    @media (max-width: 768px) {
        .main-header {
            padding: 1rem;
        }

        .search-input {
            width: 180px;
        }

        .filter-bar {
            flex-direction: column;
            align-items: flex-start;
        }

        .filter-group {
            width: 100%;
            justify-content: space-between;
        }

        .history-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
        }

        .history-url {
            max-width: 100%;
        }

        .history-body {
            flex-direction: column;
            align-items: flex-start;
        }

        .history-actions {
            align-self: flex-end;
        }
    }

    @media (max-width: 640px) {
        .search-input {
            display: none;
        }

        .main-header {
            flex-wrap: wrap;
        }

        .header-title {
            width: 100%;
            margin-bottom: 0.5rem;
        }

        .header-actions {
            width: 100%;
            justify-content: space-between;
        }
    }

    /* --- Utilitaires --- */
    .loading-spinner {
        width: 20px;
        height: 20px;
        border: 2px solid #f3f3f3;
        border-top: 2px solid #0077B6;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin-right: 8px;
        display: inline-block;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    .notification-dot {
        position: absolute;
        top: 4px;
        right: 4px;
        width: 8px;
        height: 8px;
        background: #ef4444;
        border-radius: 50%;
    }

    .overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0, 0, 0, 0.5);
        z-index: 40;
    }

    .overlay.active {
        display: block;
    }
</style>
</head>

<body class="bg-slate-100 text-gray-800">
    <!-- Overlay pour mobile -->
    <div id="overlay" class="overlay"></div>

    <!-- Barre Latérale -->


    <!-- Contenu Principal -->
    <!-- <div class="main-content"> -->


    <!-- Contenu de la page Historique -->
    <div class="history-container">
        <!-- Barre de filtres -->
        <div class="filter-bar">
            <div class="filter-group">
                <button class="filter-btn active">
                    <i data-lucide="filter" class="w-4 h-4"></i>
                    <span>Tous</span>
                </button>
                <button class="filter-btn">
                    <i data-lucide="shield-check" class="w-4 h-4"></i>
                    <span>Sûrs</span>
                </button>
                <button class="filter-btn">
                    <i data-lucide="shield-alert" class="w-4 h-4"></i>
                    <span>Dangereux</span>
                </button>
                <button class="filter-btn">
                    <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                    <span>Avertissements</span>
                </button>
            </div>

            <div class="search-history">
                <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 w-5 h-5"></i>
                <input type="text" placeholder="Rechercher dans l'historique..." class="w-full pl-10 pr-4 py-2 bg-white border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0077B6]">
            </div>
        </div>

        <!-- Liste d'historique -->
        <div id="history-list">
            <?php if (!empty($analyses)): ?>
                <?php foreach ($analyses as $analyse): ?>
                    <?php
                    $url       = htmlspecialchars($analyse['url_soumise'] ?? '');
                    $verdict   = strtolower($analyse['verdict'] ?? 'Inconnu');
                    $date      = $analyse['date_analyse'] ?? '';

                    // Déterminer la classe et l’icône selon le verdict
                    switch ($verdict) {
                        case 'sûr':
                        case 'safe':
                            $iconClass = 'check-circle';
                            $statusClass = 'safe';
                            $title = 'Lien sécurisé';
                            $desc  = 'Aucune menace détectée';
                            break;
                        case 'dangereux':
                        case 'dangerous':
                            $iconClass = 'shield-off';
                            $statusClass = 'dangerous';
                            $title = 'Lien dangereux';
                            $desc  = 'Menace détectée';
                            break;
                        case 'avertissement':
                        case 'warning':
                            $iconClass = 'alert-triangle';
                            $statusClass = 'warning';
                            $title = 'Lien suspect';
                            $desc  = 'Potentiellement indésirable';
                            break;
                        default:
                            $iconClass = 'help-circle';
                            $statusClass = 'unknown';
                            $title = 'Analyse inconnue';
                            $desc  = 'Verdict non disponible';
                    }
                    ?>

                    <div class="history-card">
                        <div class="history-header">
                            <div class="history-url"><?= $url ?></div>
                            <div class="history-date"><?= $date ?></div>
                        </div>
                        <div class="history-body">
                            <div class="history-icon <?= $statusClass ?>">
                                <i data-lucide="<?= $iconClass ?>" class="w-6 h-6"></i>
                            </div>
                            <div class="history-details">
                                <div class="history-title"><?= $title ?></div>
                                <div class="history-description"><?= $desc ?></div>
                                <div class="history-threats">
                                    <span class="threat-tag <?= $statusClass ?>"><?= ucfirst($verdict) ?></span>
                                </div>
                            </div>
                            <div class="history-actions">
                                <button class="action-btn" title="Réanalyser">
                                    <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                                </button>
                                <button data-id="<?= $analyse['id_analyse'] ?>" class="action-btn">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Aucune analyse trouvée pour cet utilisateur.</p>
            <?php endif; ?>
        </div>

        <!-- Pagination -->
        <div class="pagination">
            <button aria-label="btn" class="pagination-btn">
                <i data-lucide="chevron-left" class="w-4 h-4"></i>
            </button>
            <button class="pagination-btn active">1</button>
            <button class="pagination-btn">2</button>
            <button class="pagination-btn">3</button>
            <button aria-label="btn" class="pagination-btn">
                <i data-lucide="chevron-right" class="w-4 h-4"></i>
            </button>
        </div>
    </div>
    </div>

    <script>
        // Initialisation des icônes Lucide
        lucide.createIcons();

        // Éléments du DOM
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebar-toggle');
        const menuToggle = document.getElementById('menu-toggle');
        const overlay = document.getElementById('overlay');

        // Gestion de la barre latérale
        function toggleSidebar() {
            sidebar.classList.toggle('collapsed');
            localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
        }

        // Gestion de l'overlay et de la version mobile
        function toggleMobileSidebar() {
            sidebar.classList.toggle('open');
            overlay.classList.toggle('active');
        }

        // Événements
        sidebarToggle.addEventListener('click', toggleSidebar);
        menuToggle.addEventListener('click', toggleMobileSidebar);
        overlay.addEventListener('click', toggleMobileSidebar);

        // Vérifier l'état sauvegardé de la sidebar
        if (localStorage.getItem('sidebarCollapsed') === 'true') {
            sidebar.classList.add('collapsed');
        }

        // Gestion des filtres
        const filterButtons = document.querySelectorAll('.filter-btn');
        filterButtons.forEach(button => {
            button.addEventListener('click', () => {
                filterButtons.forEach(btn => btn.classList.remove('active'));
                button.classList.add('active');
                // Ici, vous ajouteriez la logique pour filtrer l'historique
            });
        });

        // Gestion des actions sur les éléments d'historique
        const actionButtons = document.querySelectorAll('.action-btn');

        // Fonction pour afficher l'état vide
        function showEmptyState() {
            const historyList = document.getElementById('history-list');
            const pagination = document.querySelector('.pagination');

            historyList.innerHTML = `
                <div class="empty-state">
                    <div class="empty-icon">
                        <i data-lucide="inbox" class="w-16 h-16"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Aucune analyse trouvée</h3>
                    <p class="text-gray-600 mb-4">Votre historique d'analyses apparaîtra ici.</p>
                    <a href="dashboard.html" class="inline-flex items-center justify-center px-4 py-2 bg-[#0077B6] text-white font-semibold rounded-lg hover:bg-[#0066A1] transition-colors">
                        <i data-lucide="plus" class="w-4 h-4 mr-2"></i>
                        Effectuer une analyse
                    </a>
                </div>
            `;
            lucide.createIcons();

            if (pagination) {
                pagination.style.display = 'none';
            }
        }

        // Gestion de la recherche
        const searchInput = document.querySelector('.search-history input');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const historyCards = document.querySelectorAll('.history-card');

                historyCards.forEach(card => {
                    const url = card.querySelector('.history-url').textContent.toLowerCase();
                    const title = card.querySelector('.history-title').textContent.toLowerCase();
                    const description = card.querySelector('.history-description').textContent.toLowerCase();

                    if (url.includes(searchTerm) || title.includes(searchTerm) || description.includes(searchTerm)) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        }

        // Adapter la sidebar sur mobile au chargement
        if (window.innerWidth < 1024) {
            sidebar.classList.remove('collapsed');
        }

        // Gestion du redimensionnement de la fenêtre
        window.addEventListener('resize', () => {
            if (window.innerWidth < 1024) {
                sidebar.classList.remove('collapsed');
                sidebar.classList.remove('open');
                overlay.classList.remove('active');
            }
        });


        // Gestion de la suppression d'une analyse
        // On attend que tout le HTML soit chargé
        // Remplacez votre section "Gestion de la suppression d'une analyse" par ceci.
        // Il est préférable de mettre tout le code manipulant le DOM dans un seul écouteur 'DOMContentLoaded'.

        document.addEventListener('DOMContentLoaded', function() {

            // --- Gardez votre code existant pour la sidebar, les filtres, etc. ici ---
            // ...
            // --- Fin de votre code existant ---


            // GESTION DE LA SUPPRESSION D'UNE ANALYSE
            // 1. On sélectionne TOUS les boutons qui servent à supprimer.
            // On utilise un sélecteur plus précis pour ne cibler que les boutons de suppression.
            const boutonsSupprimer = document.querySelectorAll('.action-btn');

            // 2. On boucle sur chacun de ces boutons
            boutonsSupprimer.forEach(bouton => {

                // 3. On ajoute un écouteur de clic
                bouton.addEventListener('click', function(event) {
                    event.preventDefault(); // Empêche le comportement par défaut du bouton

                    // 'this' est le bouton qui a été cliqué
                    const idAnalyse = this.dataset.id;
                    console.log("Tentative de suppression de l'analyse ID :", idAnalyse);

                    // On demande confirmation à l'utilisateur (bonne pratique)
                    if (!confirm("Voulez-vous vraiment supprimer cet élément de l'historique ?")) {
                        return; // L'utilisateur a annulé, on arrête tout.
                    }

                    // On récupère la "carte" parente pour la supprimer de l'affichage plus tard
                    const historyCard = this.closest('.history-card');

                    // 4. On exécute la requête fetch vers votre script PHP de suppression
                    // REMPLACEZ 'api/supprimer_analyse.php' par le chemin réel de votre script.
                    fetch('/supprimer_analyse', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({
                                id: idAnalyse
                            }) // On envoie l'ID au serveur
                        })
                        .then(response => {
                            // On vérifie si le serveur a bien répondu (HTTP 200-299)
                            if (!response.ok) {
                                throw new Error('La suppression a échoué sur le serveur.');
                            }
                            return response.json(); // On attend une réponse JSON du serveur
                        })
                        .then(data => {
                            console.log('Réponse du serveur :', data);
                            if (data.success) {
                                // Si la suppression a réussi côté serveur, on supprime l'élément du DOM
                                historyCard.style.transition = 'opacity 0.5s ease';
                                historyCard.style.opacity = '0';

                                // On attend la fin de la transition avant de le retirer complètement
                                setTimeout(() => {
                                    historyCard.remove();
                                }, 500);

                            } else {
                                // Le serveur a renvoyé une erreur (ex: id non trouvé)
                                alert("Erreur : " + data.message);
                            }
                        })
                        .catch(error => {
                            console.error('Erreur lors de la requête fetch :', error);
                            alert("Une erreur technique est survenue. Impossible de supprimer l'élément.");
                        });
                });
            });
        });
    </script>