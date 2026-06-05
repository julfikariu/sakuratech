<!-- Navigation -->
<nav id="mainNav" class="fixed w-full top-0 z-50 transition-all duration-300 bg-transparent py-4 border-b border-transparent">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex justify-between items-center">

            <!-- Logo -->
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-500/20">
                    <i class="fas fa-code text-white"></i>
                </div>
                <a href="{{ url('/') }}" class="text-2xl font-bold text-slate-900 dark:text-white">
                    Sakura<span class="font-light text-slate-600 dark:text-slate-400">SoftTech</span>
                </a>
            </div>

            <!-- Desktop Nav Links -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ url('/#home') }}" class="nav-link text-slate-600 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400 font-semibold text-sm transition-colors duration-300" data-i18n="nav.home">Home</a>
                <a href="{{ route('about') }}" class="nav-link text-slate-600 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400 font-semibold text-sm transition-colors duration-300" data-i18n="nav.about">About</a>
                <a href="{{ route('service') }}" class="nav-link text-slate-600 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400 font-semibold text-sm transition-colors duration-300" data-i18n="nav.services">Services</a>
                <a href="{{ route('portfolio') }}" class="nav-link text-slate-600 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400 font-semibold text-sm transition-colors duration-300" data-i18n="nav.projects">Portfolio</a>
                <a href="{{ route('contact') }}" class="nav-link text-slate-600 dark:text-slate-300 hover:text-indigo-600 dark:hover:text-indigo-400 font-semibold text-sm transition-colors duration-300" data-i18n="nav.contact">Contact</a>
            </div>

            <!-- Right side: Theme toggle + CTA -->
            <div class="hidden md:flex items-center space-x-4">
                <!-- Dark mode toggle -->
                <button id="themeToggle" class="w-10 h-10 rounded-full border border-slate-200 dark:border-slate-800 flex items-center justify-center text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors" aria-label="Toggle dark mode">
                    <svg class="dark:hidden w-4 h-4 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="5"></circle>
                        <path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"></path>
                    </svg>
                    <svg class="hidden dark:block w-4 h-4 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"></path>
                    </svg>
                </button>

                <a href="/login" class="px-5 py-2.5 rounded-full bg-slate-900 dark:bg-white text-white dark:text-slate-900 font-semibold text-sm hover:-translate-y-0.5 transition-transform shadow-md">
                    <span>Get Started</span>
                    <i class="fas fa-arrow-right ml-1 text-xs"></i>
                </a>
            </div>

            <!-- Mobile: theme toggle + hamburger -->
            <div class="flex md:hidden items-center space-x-3">
                <button id="themeToggleMobile" class="w-10 h-10 rounded-full border border-slate-200 dark:border-slate-800 flex items-center justify-center text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors" aria-label="Toggle dark mode">
                    <svg class="dark:hidden w-4 h-4 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="5"></circle>
                        <path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"></path>
                    </svg>
                    <svg class="hidden dark:block w-4 h-4 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"></path>
                    </svg>
                </button>

                <button id="menuToggle" class="text-slate-600 dark:text-slate-300" aria-expanded="false" aria-controls="mobileMenu">
                    <svg id="menuIconOpen" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                    <svg id="menuIconClose" class="w-6 h-6 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="max-h-0 overflow-hidden md:hidden transition-all duration-300">
            <div class="flex flex-col space-y-1 pt-4 pb-4 border-t border-slate-200 dark:border-slate-800 mt-4">
                <a href="{{ route('home') }}" class="nav-link text-slate-600 dark:text-slate-300 hover:text-indigo-600 font-semibold py-2 px-3 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-all text-sm">Home</a>
                <a href="{{ route('about') }}" class="nav-link text-slate-600 dark:text-slate-300 hover:text-indigo-600 font-semibold py-2 px-3 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-all text-sm">About</a>
                <a href="{{ route('service') }}" class="nav-link text-slate-600 dark:text-slate-300 hover:text-indigo-600 font-semibold py-2 px-3 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-all text-sm">Services</a>
                <a href="{{ route('portfolio') }}" class="nav-link text-slate-600 dark:text-slate-300 hover:text-indigo-600 font-semibold py-2 px-3 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-all text-sm">Portfolio</a>
                <a href="{{ route('contact') }}" class="nav-link text-slate-600 dark:text-slate-300 hover:text-indigo-600 font-semibold py-2 px-3 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-all text-sm">Contact</a>
                <div class="pt-4">
                    <a href="/login" class="flex justify-center items-center px-5 py-2.5 rounded-full bg-slate-900 dark:bg-white text-white dark:text-slate-900 font-semibold text-sm w-full">
                        <span>Get Started</span>
                        <i class="fas fa-arrow-right ml-2 text-xs"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</nav>
