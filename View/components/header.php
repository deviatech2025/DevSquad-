  <header class="main-header">
        <div class="flex items-center">
          <button
            aria-label="Toggle sidebar"
            id="menu-toggle"
            class="menu-toggle p-2 rounded-full hover:bg-slate-200 mr-2"
          >
            <i data-lucide="menu" class="w-6 h-6"></i>
          </button>
          <h1 class="header-title text-xl font-bold text-gray-800">
            Tableau de Bord
          </h1>
        </div>
        <div class="header-actions">
          <div class="relative hidden md:block">
            <i
              data-lucide="search"
              class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 w-5 h-5"
            ></i>
            <input
              type="text"
              placeholder="Rechercher..."
              class="search-input"
            />
          </div>
          <button
            aria-label="Notifications"
            class="p-2 rounded-full hover:bg-slate-200 relative"
          >
            <i data-lucide="bell" class="w-6 h-6"></i>
            <span class="notification-dot"></span>
          </button>
          <button 
            aria-label="Paramètres utilisateur"
            class="p-2 rounded-full hover:bg-slate-200"
          ><a href="/">
            <i data-lucide="user" class="w-6 h-6"></i></a>
          </button>
          <button
            aria-label="Toggle sidebar"
            id="sidebar-toggle"
            class="p-2 rounded-full hover:bg-slate-200 hidden md:block"
          >
            <i data-lucide="sidebar" class="w-6 h-6"></i>
          </button>
        </div>
      </header>