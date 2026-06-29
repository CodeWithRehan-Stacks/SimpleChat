<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Simple Chat - AI Customer Support')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <style>
        * {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.70);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.05);
        }

        .dashboard-preview {
            background: linear-gradient(145deg, #ffffff 0%, #f8fafc 100%);
            box-shadow: 0 25px 50px -12px rgba(30, 64, 175, 0.15);
            border: 1px solid rgba(226, 232, 240, 0.8);
            transform: perspective(1000px) rotateY(-5deg) rotateX(5deg);
            transition: transform 0.5s ease;
        }
        
        .dashboard-preview:hover {
            transform: perspective(1000px) rotateY(0deg) rotateX(0deg);
        }

        .dashboard-preview-inner {
            background: #ffffff;
            border: 1px solid rgba(241, 245, 249, 1);
        }

        .feature-icon-bg {
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            box-shadow: inset 0 2px 4px 0 rgba(255, 255, 255, 0.5);
        }

        .cta-gradient {
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
        }

        .btn-primary {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0; left: -100%; width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: all 0.5s ease;
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px -5px rgba(37, 99, 235, 0.4);
        }

        .nav-link {
            position: relative;
            transition: color 0.2s ease;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: #3b82f6;
            transition: width 0.25s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .nav-link:hover {
            color: #1e40af;
        }

        @media (max-width: 768px) {
            .nav-link::after {
                display: none;
            }
        }
    </style>
</head>
<body class="bg-slate-50">

    <!-- ===== NAVBAR ===== -->
    <header class="sticky top-0 z-50 w-full bg-white/80 backdrop-blur-md border-b border-slate-200/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 md:h-20">

                <!-- Logo -->
                <div class="flex-shrink-0">
                    <a href="/" class="text-xl md:text-2xl font-extrabold tracking-tight text-slate-900">
                        <span class="text-blue-600">Simple</span> Chat
                    </a>
                </div>

                <!-- Center Nav Links (desktop) -->
                <nav class="hidden md:flex items-center space-x-8">
                    <a href="/#features" class="nav-link text-sm font-medium text-slate-600">Features</a>
                    <a href="/pricing" class="nav-link text-sm font-medium text-slate-600">Pricing</a>
                    <a href="/integration" class="nav-link text-sm font-medium text-slate-600">Integration</a>
                </nav>

                <!-- Right CTA (desktop) -->
                <div class="hidden md:flex items-center space-x-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn-primary inline-flex items-center justify-center px-5 py-2.5 text-sm font-semibold text-white rounded-lg shadow-sm">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900 transition">Log in</a>
                        <a href="{{ route('login') }}" class="btn-primary inline-flex items-center justify-center px-5 py-2.5 text-sm font-semibold text-white rounded-lg shadow-sm">
                            Get Started
                        </a>
                    @endauth
                </div>

                <!-- Mobile hamburger -->
                <div class="md:hidden flex items-center">
                    <button id="menuBtn" class="text-slate-600 hover:text-slate-900 focus:outline-none" aria-label="Toggle menu">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile menu (hidden by default) -->
            <div id="mobileMenu" class="md:hidden hidden pb-4 pt-2 border-t border-slate-100">
                <nav class="flex flex-col space-y-3">
                    <a href="/#features" class="text-sm font-medium text-slate-600 hover:text-blue-600 px-2 py-1.5 rounded-md hover:bg-slate-50 transition">Features</a>
                    <a href="/pricing" class="text-sm font-medium text-slate-600 hover:text-blue-600 px-2 py-1.5 rounded-md hover:bg-slate-50 transition">Pricing</a>
                    <a href="/integration" class="text-sm font-medium text-slate-600 hover:text-blue-600 px-2 py-1.5 rounded-md hover:bg-slate-50 transition">Integration</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="mt-2 inline-flex items-center justify-center px-4 py-2.5 text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-lg shadow-sm transition">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-slate-600 hover:text-blue-600 px-2 py-1.5 rounded-md hover:bg-slate-50 transition">Log in</a>
                        <a href="{{ route('login') }}" class="mt-2 inline-flex items-center justify-center px-4 py-2.5 text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-lg shadow-sm transition">Get Started</a>
                    @endauth
                </nav>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <!-- ===== FOOTER ===== -->
    <footer class="bg-white border-t border-slate-200 py-12 md:py-16 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8 md:gap-12">

                <!-- Brand -->
                <div class="col-span-1 sm:col-span-2 md:col-span-1">
                    <a href="/" class="text-xl font-extrabold tracking-tight text-slate-900">
                        <span class="text-blue-600">Simple</span> Chat
                    </a>
                    <p class="mt-3 text-sm text-slate-500 max-w-xs">
                        AI-powered customer support chatbots for non-technical business owners.
                    </p>
                </div>

                <!-- Product -->
                <div>
                    <h4 class="text-sm font-semibold text-slate-900 uppercase tracking-wider">Product</h4>
                    <ul class="mt-4 space-y-2.5">
                        <li><a href="/#features" class="text-sm text-slate-500 hover:text-blue-600 transition">Features</a></li>
                        <li><a href="/pricing" class="text-sm text-slate-500 hover:text-blue-600 transition">Pricing</a></li>
                        <li><a href="/integration" class="text-sm text-slate-500 hover:text-blue-600 transition">Integrations</a></li>
                    </ul>
                </div>

                <!-- Company -->
                <div>
                    <h4 class="text-sm font-semibold text-slate-900 uppercase tracking-wider">Company</h4>
                    <ul class="mt-4 space-y-2.5">
                        <li><a href="/about" class="text-sm text-slate-500 hover:text-blue-600 transition">About</a></li>
                        <li><a href="/contact" class="text-sm text-slate-500 hover:text-blue-600 transition">Contact</a></li>
                    </ul>
                </div>

                <!-- Legal -->
                <div>
                    <h4 class="text-sm font-semibold text-slate-900 uppercase tracking-wider">Legal</h4>
                    <ul class="mt-4 space-y-2.5">
                        <li><a href="/privacy-policy" class="text-sm text-slate-500 hover:text-blue-600 transition">Privacy Policy</a></li>
                        <li><a href="/terms-of-service" class="text-sm text-slate-500 hover:text-blue-600 transition">Terms of Service</a></li>
                    </ul>
                </div>
            </div>

            <!-- Bottom bar -->
            <div class="mt-10 pt-6 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="text-sm text-slate-500">
                    &copy; {{ date('Y') }} Simple Chat. All rights reserved.
                </p>
                <div class="flex items-center gap-4 text-sm text-slate-400">
                    <a href="#" target="_blank" class="text-sm text-slate-500 hover:text-blue-600 transition">Built with ❤️ by Rehan</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- ===== MOBILE MENU TOGGLE ===== -->
    <script>
        const menuBtn = document.getElementById('menuBtn');
        const mobileMenu = document.getElementById('mobileMenu');

        if(menuBtn && mobileMenu) {
            menuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
            document.querySelectorAll('#mobileMenu a').forEach(link => {
                link.addEventListener('click', () => {
                    mobileMenu.classList.add('hidden');
                });
            });
        }
    </script>
</body>
</html>
