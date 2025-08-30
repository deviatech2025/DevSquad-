    <!-- Barre Latérale -->
    <aside id="sidebar" class="sidebar">
      <div class="flex flex-col h-full">
        <!-- Logo -->
        <div class="sidebar-header">
          <i data-lucide="shield-check" class="text-[#00B4D8] w-8 h-8"></i>
          <span class="sidebar-text logo-text">Link-Shield</span>
        </div>

        <!-- Navigation -->
        <nav class="flex-grow mt-4">
          <ul class="space-y-1">
            <li>
              <a href="/" class="nav-link active"
                ><i data-lucide="layout-dashboard"></i
                ><span class="sidebar-text">Tableau de bord</span></a
              >
            </li>
            <li>
              <a href="/analyses" class="nav-link"
                ><i data-lucide="history"></i
                ><span class="sidebar-text">Historique</span></a
              >
            </li>
            <li>
              <a href="#" class="nav-link"
                ><i data-lucide="shield-plus"></i
                ><span class="sidebar-text">Protection</span></a
              >
            </li>
            <li>
              <a href="#" class="nav-link"
                ><i data-lucide="settings"></i
                ><span class="sidebar-text">Paramètres</span></a
              >
            </li>
            <li>
              <a href="#" class="nav-link"
                ><i data-lucide="help-circle"></i
                ><span class="sidebar-text">Aide & Support</span></a
              >
            </li>
          </ul>
        </nav>

        <!-- Profil Utilisateur -->
        <div class="sidebar-footer">
          <img
            src="https://placehold.co/44x44/E0F7FA/023E8A?text=HJ"
            alt="Avatar de l'utilisateur"
            class="user-avatar"
          />
          <div class="user-info sidebar-text ml-3">
            <p class="font-semibold text-sm text-gray-800"><?=htmlspecialchars($user_info['firstName'].' '.$user_info['lastName'])??'aucun utilisateur connecter';?></p>
            <p class="text-xs text-gray-500">Administrateur</p>
          </div>
          <a href="#" class="logout-btn sidebar-text ml-auto"
            ><i
              data-lucide="log-out"
              class="w-5 h-5 text-gray-500 hover:text-red-500 transition-colors"
            ></i
          ></a>
        </div>
      </div>
    </aside>