<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Hielo en cubos, triturado y premium para pedidos de FREEZY.">
    <title>@yield('title', 'FREEZY | Hielo de calidad')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="header container-fluid">
        <a class="brand" href="{{ route('home') }}" aria-label="FREEZY inicio">
            <span class="brand-mark">F</span><span>FREEZY<small>HIELO EN BOLSA</small></span>
        </a>
        <button class="menu-toggle navbar-toggler" id="menuToggle" aria-label="Abrir menú" aria-expanded="false">☰</button>
        <nav id="nav" aria-label="Navegación principal">
            <span id="systemStatus" class="system-status checking" role="status" aria-live="polite">
                <span class="system-status-dot"></span>
                <span class="system-status-text">Verificando sistema...</span>
            </span>
            <a href="{{ route('home') }}" @class(['nav-link', 'active' => request()->routeIs('home')]) @if(request()->routeIs('home')) aria-current="page" @endif>Inicio</a>
            <a href="{{ route('products') }}" @class(['nav-link', 'active' => request()->routeIs('products')]) @if(request()->routeIs('products')) aria-current="page" @endif>Productos</a>
            <a href="{{ route('about') }}" @class(['nav-link', 'active' => request()->routeIs('about')]) @if(request()->routeIs('about')) aria-current="page" @endif>Nosotros</a>
            <a href="{{ route('contact') }}" @class(['nav-link', 'active' => request()->routeIs('contact')]) @if(request()->routeIs('contact')) aria-current="page" @endif>Contacto</a>
            <a href="{{ route('order') }}" class="nav-cta">Mi pedido (<span data-cart-count>0</span>) <span>→</span></a>
        </nav>
    </header>

    @if (session('status'))
        <div class="notice" role="status">{{ session('status') }}</div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer>
        <a class="brand footer-brand" href="{{ route('home') }}"><span class="brand-mark">F</span><span>FREEZY<small>HIELO EN BOLSA</small></span></a>
        <p>© {{ date('Y') }} FREEZY. Todos los derechos reservados.</p>
        <a href="{{ route('home') }}">Volver al inicio ↑</a>
    </footer>

    <script>
        const menuToggle = document.getElementById('menuToggle');
        const nav = document.getElementById('nav');
        menuToggle.addEventListener('click', () => {
            const isOpen = nav.classList.toggle('open');
            menuToggle.setAttribute('aria-expanded', String(isOpen));
        });
        nav.querySelectorAll('a').forEach(link => link.addEventListener('click', () => {
            nav.classList.remove('open');
            menuToggle.setAttribute('aria-expanded', 'false');
        }));

        const systemStatus = document.getElementById('systemStatus');
        const systemStatusText = systemStatus?.querySelector('.system-status-text');

        async function checkSystemStatus() {
            if (!systemStatus || !systemStatusText) return;

            try {
                const response = await fetch('{{ route("home") }}', { cache: 'no-store' });
                if (!response.ok) throw new Error();
                systemStatus.className = 'system-status online';
                systemStatusText.textContent = 'Sistema iniciado';
            } catch {
                systemStatus.className = 'system-status offline';
                systemStatusText.textContent = 'Sistema detenido';
            }
        }

        checkSystemStatus();
        setInterval(checkSystemStatus, 10000);
    </script>
</body>
</html>
