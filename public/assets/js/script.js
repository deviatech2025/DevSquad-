// Initialisation des icônes Lucide
lucide.createIcons();

// Éléments du DOM
const sidebar = document.getElementById('sidebar');
const sidebarToggle = document.getElementById('sidebar-toggle');
const menuToggle = document.getElementById('menu-toggle');
const overlay = document.getElementById('overlay');
const mainContent = document.querySelector('.main-content');

const analyzerForm = document.getElementById('dashboard-analyzer-form');
const urlInput = document.getElementById('url-input');
const urlError = document.getElementById('url-error');
const scanButton = document.getElementById('scan-button');
const scanResult = document.getElementById('scan-result');
const resultIcon = document.getElementById('result-icon');
const resultTitle = document.getElementById('result-title');
const resultDescription = document.getElementById('result-description');
const threatTypes = document.getElementById('threat-types');
const timestamp = document.getElementById('timestamp');

// --- Sidebar ---
function toggleSidebar() {
    sidebar.classList.toggle('collapsed');
    localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
}
function toggleMobileSidebar() {
    sidebar.classList.toggle('open');
    overlay.classList.toggle('active');
}
sidebarToggle.addEventListener('click', toggleSidebar);
menuToggle.addEventListener('click', toggleMobileSidebar);
overlay.addEventListener('click', toggleMobileSidebar);
if (localStorage.getItem('sidebarCollapsed') === 'true') sidebar.classList.add('collapsed');

// --- Formulaire d'analyse ---
analyzerForm.addEventListener('submit', async function (e) {
    e.preventDefault();

    // Validation URL
    if (!isValidUrl(urlInput.value)) {
        urlError.classList.remove('hidden');
        urlInput.classList.add('shake');
        setTimeout(() => urlInput.classList.remove('shake'), 500);
        return;
    }
    urlError.classList.add('hidden');

    // Bouton en mode chargement
    scanButton.disabled = true;
    scanButton.classList.add('scanning');
    scanButton.innerHTML = '<span class="loading-spinner"></span> Analyse en cours...';

    try {
        const response = await fetch('/analyze', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ url: urlInput.value })
        });

        if (!response.ok) throw new Error('Erreur réseau');
        const data = await response.json();

        // Mettre à jour l'UI selon verdict
        if (data.verdict === 'Sûr') {
            showSafeResult(urlInput.value);
            updateStats(true);
            updateRecentActivity(urlInput.value, true, false);
        } else if (data.verdict === 'Dangereux') {
            showUnsafeResult(urlInput.value);
            updateStats(false);
            updateRecentActivity(urlInput.value, false, false);
        } else {
            showWarningResult(urlInput.value);
            updateStats(false);
            updateRecentActivity(urlInput.value, false, true);
        }
    } catch (error) {
        console.error(error);
        alert('Une erreur est survenue lors de l\'analyse.');
    } finally {
        scanButton.disabled = false;
        scanButton.classList.remove('scanning');
        scanButton.innerHTML = '<i data-lucide="shield" class="w-5 h-5 mr-2"></i><span>Vérifier la sécurité</span>';
        lucide.createIcons();
    }
});

// --- Validation URL ---
function isValidUrl(url) {
    try { new URL(url); return true; }
    catch (e) { return false; }
}

// --- Affichage résultats ---
function showSafeResult(url) {
    scanResult.className = 'result-card safe-result';
    resultIcon.innerHTML = '<i data-lucide="check-circle" class="w-8 h-8" style="color: #10b981;"></i>'; // Vert
    resultTitle.textContent = 'Lien sécurisé';
    resultTitle.style.color = '#10b981'; // Vert
    resultDescription.textContent = 'Ce site a été analysé et ne présente aucune menace connue.';
    threatTypes.innerHTML = '';
    setTimestamp();
    scanResult.style.display = 'block';
    lucide.createIcons();
}

function showWarningResult(url) {
    scanResult.className = 'result-card warning-result';
    resultIcon.innerHTML = '<i data-lucide="alert-triangle" class="w-8 h-8" style="color: #f59e0b;"></i>'; // Orange
    resultTitle.textContent = 'Lien suspect';
    resultTitle.style.color = '#f59e0b'; // Orange
    resultDescription.textContent = 'Ce site présente certaines caractéristiques suspectes. Soyez prudent.';
    threatTypes.innerHTML = `<span class="threat-type warning-badge" style="background-color: #f59e0b; color: white;">Suspicion</span>`;
    setTimestamp();
    scanResult.style.display = 'block';
    lucide.createIcons();
}

// Afficher un résultat dangereux - MODIFIÉ POUR AVOIR DES INDICATEURS ROUGES
function showUnsafeResult(url) {
    scanResult.className = 'result-card unsafe-result';
    resultIcon.innerHTML = '<i data-lucide="x-circle" class="w-8 h-8" style="color: #dc2626;"></i>'; // Rouge
    resultTitle.textContent = 'Lien dangereux';
    resultTitle.style.color = '#dc2626'; // Rouge
    resultDescription.textContent = 'Ce site est dangereux. Il peut tenter de voler vos informations personnelles.';
    threatTypes.innerHTML = `<span class="threat-type unsafe-badge" style="background-color: #dc2626; color: white;">Hameçonnage</span>
                             <span class="threat-type unsafe-badge" style="background-color: #dc2626; color: white;">Logiciel malveillant</span>`;
    setTimestamp();
    scanResult.style.display = 'block';
    lucide.createIcons();
}

// --- Timestamp ---
function setTimestamp() {
    const now = new Date();
    timestamp.textContent = now.toLocaleTimeString('fr-FR') + ' ' + now.toLocaleDateString('fr-FR');
}

// --- Historique ---
function updateRecentActivity(url, isSafe, isWarning) {
    const historyList = document.querySelector('.history-card ul');
    const now = new Date();
    const newItem = document.createElement('li');
    newItem.className = 'history-item';

    let iconName, badgeClass, badgeText, iconColor;
    if (isSafe) {
        iconName = 'check-circle';
        badgeClass = 'safe-badge';
        badgeText = 'Sûr';
        iconColor = '#10b981'; // Vert
    }
    else if (isWarning) {
        iconName = 'alert-triangle';
        badgeClass = 'warning-badge';
        badgeText = 'Suspect';
        iconColor = '#f59e0b'; // Orange
    }
    else {
        iconName = 'x-circle';
        badgeClass = 'unsafe-badge';
        badgeText = 'Dangereux';
        iconColor = '#dc2626'; // Rouge
        // Ajouter un style rouge pour les éléments dangereux dans l'historique
        newItem.style.borderLeft = '4px solid #dc2626';
    }

    newItem.innerHTML = `
        <div class="history-icon"><i data-lucide="${iconName}" class="w-5 h-5" style="color: ${iconColor};"></i></div>
        <div class="flex-grow">
            <p class="font-semibold truncate">${url}</p>
            <p class="text-xs text-gray-500">Aujourd'hui, ${now.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' })}</p>
        </div>
        <span class="verdict-badge ${badgeClass}">${badgeText}</span>
    `;
    historyList.insertBefore(newItem, historyList.firstChild);
    if (historyList.children.length > 5) historyList.removeChild(historyList.lastChild);
    lucide.createIcons();
}

// --- Statistiques ---
function updateStats(isSafe) {
    const totalScansEl = document.querySelector('.stat-card:first-child .stat-value');
    totalScansEl.textContent = (parseInt(totalScansEl.textContent.replace(',', '')) + 1).toLocaleString('fr-FR');

    if (!isSafe) {
        const threatEl = document.querySelector('.stat-card:nth-child(2) .stat-value');
        threatEl.textContent = parseInt(threatEl.textContent) + 1;
        // Ajouter un effet visuel rouge pour la mise à jour des menaces
        threatEl.style.color = '#dc2626';
        setTimeout(() => { threatEl.style.color = ''; }, 1000);

        const rateEl = document.querySelector('.stat-card:nth-child(3) .stat-value');
        rateEl.textContent = (parseFloat(rateEl.textContent) - 0.1).toFixed(1) + '%';
        // Ajouter un effet visuel rouge pour la mise à jour du taux de sécurité
        rateEl.style.color = '#dc2626';
        setTimeout(() => { rateEl.style.color = ''; }, 1000);
    }

    const lastScanEl = document.querySelector('.stat-card:last-child .stat-value');
    lastScanEl.textContent = 'à l\'instant';
}

// --- Animation au chargement ---
document.addEventListener('DOMContentLoaded', () => {
    const statCards = document.querySelectorAll('.stat-card, .analyzer-card, .security-card, .history-card');
    statCards.forEach((card, index) => {
        card.style.setProperty('--delay', `${index * 100}ms`);
        card.classList.add('animate-fade-in');
    });

    if (window.innerWidth < 1024) {
        sidebar.classList.remove('collapsed');
    }
});

// --- Redimensionnement fenêtre ---
window.addEventListener('resize', () => {
    if (window.innerWidth < 1024) {
        sidebar.classList.remove('collapsed');
        sidebar.classList.remove('open');
        overlay.classList.remove('active');
    }
});