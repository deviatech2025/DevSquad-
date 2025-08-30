


<div class="p-4 md:p-6 flex-grow grid grid-cols-1 lg:grid-cols-3 gap-6">
  <!-- Colonne principale (gauche) -->
  <div class="lg:col-span-2 flex flex-col gap-6">
    <!-- Cartes de statistiques -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
      <div
        class="stat-card"
        style="
                --delay: 100ms;
                --card-accent: #0077b6;
                --card-bg: rgba(0, 119, 182, 0.1);
              ">
        <div class="stat-icon">
          <i data-lucide="scan"></i>
        </div>
        <div>
          <p class="stat-label">Analyses Total</p>
          <p class="stat-value"><?php echo $totalAnalyses;?></p>
          <div class="stat-trend trend-up">
            <i data-lucide="trending-up" class="w-4 h-4 mr-1"></i>
            <span>12% ce mois</span>
          </div>
        </div>
      </div>

      <div
        class="stat-card"
        style="
                --delay: 200ms;
                --card-accent: #ef4444;
                --card-bg: rgba(239, 68, 68, 0.1);
              ">
        <div class="stat-icon">
          <i data-lucide="shield-off"></i>
        </div>
        <div>
          <p class="stat-label">Menaces Bloquées</p>
          <p class="stat-value"><?php echo $analysesnegatives;?></p>
          <div class="stat-trend trend-down">
            <i data-lucide="trending-down" class="w-4 h-4 mr-1"></i>
            <span>3% ce mois</span>
          </div>
        </div>
      </div>

      <div
        class="stat-card"
        style="
                --delay: 300ms;
                --card-accent: #10b981;
                --card-bg: rgba(16, 185, 129, 0.1);
              ">
        <div class="stat-icon">
          <i data-lucide="shield-check"></i>
        </div>
        <div>
          <p class="stat-label">analyse securiser</p>
          <p class="stat-value"><?php echo $analysesPositives;?>  </p>
          <div class="stat-trend trend-up">
            <i data-lucide="trending-up" class="w-4 h-4 mr-1"></i>
            <span>2.5% ce mois</span>
          </div>
        </div>
      </div>

      <div
        class="stat-card"
        style="
                --delay: 400ms;
                --card-accent: #8b5cf6;
                --card-bg: rgba(139, 92, 246, 0.1);
              ">
        <div class="stat-icon">
          <i data-lucide="clock"></i>
        </div>
        <div>
          <p class="stat-label">Dernière Analyse</p>
          <p class="stat-value" style='font-size: 14px;'><?php echo $derniere_analyse['date_analyse'] ?? 'date inconnue';?> </p>
          <div class="stat-trend">
            <i data-lucide="clock" class="w-4 h-4 mr-1 text-gray-500"></i>
            <span class="text-gray-500">En temps réel</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Analyse Rapide -->
    <div class="analyzer-card" style="--delay: 500ms">
      <h2 class="text-xl font-bold text-gray-800 mb-6">
        Analyse de Sécurité
      </h2>
      <form id="dashboard-analyzer-form" class="space-y-4">
        <div class="relative">
          <i
            data-lucide="link"
            class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 w-5 h-5"></i>
          <input
            type="url"
            id="url-input"
            placeholder="Collez un lien à vérifier..."
            class="url-input" />
          <div id="url-error" class="text-red-500 text-sm mt-1 hidden">
            Veuillez entrer une URL valide
          </div>
        </div>
        <button
          type="submit"
          id="scan-button"
          class="scan-btn w-full flex items-center justify-center">
          <i data-lucide="shield" class="w-5 h-5 mr-2"></i>
          <span>Vérifier la sécurité</span>
        </button>
      </form>

      <!-- Résultats d'analyse -->
      <div id="scan-result" class="result-card">
        <div class="flex items-start">
          <div id="result-icon" class="result-icon">
            <i data-lucide="check-circle" class="w-8 h-8"></i>
          </div>
          <div class="flex-1">
            <h3 id="result-title" class="text-lg font-bold text-gray-800">
              Résultats de l'analyse
            </h3>
            <p id="result-description" class="text-gray-600 mt-1">
              Ce lien a été analysé et est considéré comme sûr.
            </p>
            <div id="threat-types" class="mt-2"></div>
            <p id="scan-time" class="text-xs text-gray-500 mt-3">
              Analyse effectuée à <span id="timestamp"></span>
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- Niveau de sécurité -->
    <div class="security-card" style="--delay: 600ms">
      <h2 class="text-xl font-bold text-gray-800 mb-2">
        Niveau de Sécurité
      </h2>
      <p class="text-gray-600">
        Votre protection actuelle contre les menaces en ligne
      </p>

      <div class="security-meter">
        <div class="meter-fill"></div>
      </div>

      <div class="flex justify-between items-center">
        <span class="text-sm text-gray-500">Niveau de sécurité: Élevé</span>
        <span class="text-sm font-bold text-[#0077B6]">98.8%</span>
      </div>

      <div class="grid grid-cols-3 gap-4 mt-6">
        <div class="text-center p-3 bg-slate-50 rounded-lg">
          <i
            data-lucide="refresh-cw"
            class="w-6 h-6 text-[#0077B6] mx-auto mb-2"></i>
          <p class="text-xs font-medium">Mises à jour automatiques</p>
          <span class="text-xs text-green-500">Activé</span>
        </div>
        <div class="text-center p-3 bg-slate-50 rounded-lg">
          <i
            data-lucide="eye-off"
            class="w-6 h-6 text-[#0077B6] mx-auto mb-2"></i>
          <p class="text-xs font-medium">Protection de la vie privée</p>
          <span class="text-xs text-green-500">Activé</span>
        </div>
        <div class="text-center p-3 bg-slate-50 rounded-lg">
          <i
            data-lucide="lock"
            class="w-6 h-6 text-[#0077B6] mx-auto mb-2"></i>
          <p class="text-xs font-medium">Navigation sécurisée</p>
          <span class="text-xs text-green-500">Activé</span>
        </div>
      </div>
    </div>
  </div>

  <!-- Colonne latérale (droite) -->
  <div class="lg:col-span-1 flex flex-col gap-6">
    <!-- Historique Récent -->
    <div class="history-card" style="--delay: 700ms">
      <h2 class="text-xl font-bold text-gray-800 mb-6">
        Activité Récente
      </h2>
      <div class="flex-grow overflow-y-auto -mr-4 pr-4">
      <?php if (!empty($analyses)): ?>
        <ul class="space-y-3">
        <?php foreach ($analyses as $analyse): ?>


          <li class="history-item">
            <div class="history-icon history-safe">
              <i data-lucide="check-circle" class="w-5 h-5"></i>
            </div>
            <div class="flex-grow">
              <p class="font-semibold truncate"><?= htmlspecialchars($analyse['url_soumise'] ?? '') ?></p>
              <p class="text-xs text-gray-500"><?= $analyse['date_analyse'] ?? '' ?></p>
            </div>
            <span class="verdict-badge safe-badge"><?= $analyse['verdict'] ?? '' ?> </span>
          </li>
         
          
        
      <?php endforeach; ?>
      </ul>
      <?php else: ?>
 
              <p>Aucune analyse trouvée pour cet utilisateur.</p>
      <?php endif; ?>
      </div>
      <a
        href="#"
        class="mt-4 text-sm font-medium text-[#0077B6] hover:text-[#00B4D8] transition-colors flex items-center">
        <a href="/analyses"><span>Voir tout l'historique</span></a>
        <i data-lucide="arrow-right" class="w-4 h-4 ml-1"></i>
      </a>
    </div>

    <!-- Conseils de sécurité -->
    <div class="security-card" style="--delay: 800ms">
      <h2 class="text-xl font-bold text-gray-800 mb-6">
        Conseils de Sécurité
      </h2>
      <ul class="space-y-4">
        <li class="flex items-start">
          <i
            data-lucide="check-circle"
            class="w-5 h-5 text-green-500 mr-3 mt-0.5"></i>
          <p class="text-sm text-gray-700">
            Vérifiez toujours l'URL avant de saisir des informations
            personnelles
          </p>
        </li>
        <li class="flex items-start">
          <i
            data-lucide="check-circle"
            class="w-5 h-5 text-green-500 mr-3 mt-0.5"></i>
          <p class="text-sm text-gray-700">
            Méfiez-vous des offres trop belles pour être vraies
          </p>
        </li>
        <li class="flex items-start">
          <i
            data-lucide="check-circle"
            class="w-5 h-5 text-green-500 mr-3 mt-0.5"></i>
          <p class="text-sm text-gray-700">
            Ne téléchargez pas de pièces jointes provenant d'expéditeurs
            inconnus
          </p>
        </li>
        <li class="flex items-start">
          <i
            data-lucide="check-circle"
            class="w-5 h-5 text-green-500 mr-3 mt-0.5"></i>
          <p class="text-sm text-gray-700">
            Utilisez des mots de passe forts et uniques pour chaque compte
          </p>
        </li>
      </ul>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const items = document.querySelectorAll('.history-item');

  items.forEach(item => {
    const badge = item.querySelector('.verdict-badge');
    const iconWrap = item.querySelector('.history-icon');
    const iconEl = iconWrap?.querySelector('i');

    if (!badge || !iconWrap || !iconEl) return;

    const verdict = (badge.textContent || '').trim().toLowerCase();

    // Nettoyage des classes existantes
    iconWrap.classList.remove('history-safe','history-unsafe','history-warning');
    badge.classList.remove('safe-badge','unsafe-badge','warning-badge');

    // Par défaut
    let iconName = 'check-circle';
    let wrapClass = 'history-safe';
    let badgeClass = 'safe-badge';

    if (verdict === 'dangereux') {
      iconName = 'x-circle';
      wrapClass = 'history-unsafe';
      badgeClass = 'unsafe-badge';
    } else if (verdict === 'suspect') {
      iconName = 'alert-triangle';
      wrapClass = 'history-unsafe';     // ou 'history-warning' si tu as une classe dédiée
      badgeClass = 'warning-badge';
    } // sinon 'sûr' par défaut

    iconWrap.classList.add(wrapClass);
    badge.classList.add(badgeClass);

    // Mettre à jour l’icône Lucide
    iconEl.setAttribute('data-lucide', iconName);
    iconEl.className = 'w-5 h-5';
  });

  // Re-rendre les icônes Lucide après modifications
  if (window.lucide?.createIcons) lucide.createIcons();
});
</script>
