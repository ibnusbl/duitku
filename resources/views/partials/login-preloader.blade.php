<style>
    .duitku-splash {
        position: fixed;
        inset: 0;
        z-index: 9999;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 0.9rem;
        background: rgba(248, 250, 252, 0.94);
        backdrop-filter: blur(4px);
        opacity: 1;
        visibility: visible;
        transition: opacity 0.2s ease, visibility 0.2s ease;
    }
    .duitku-splash.is-hidden {
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
    }
    .duitku-splash-ring {
        position: relative;
        width: 4.5rem;
        height: 4.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .duitku-splash-ring::before {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: 9999px;
        border: 3px solid #e2e8f0;
        border-top-color: #2563eb;
        animation: duitkuSpin 0.85s linear infinite;
    }
    .duitku-splash-logo {
        width: 3rem;
        height: 3rem;
        border-radius: 0.85rem;
        background: #2563eb;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 1.25rem;
        overflow: hidden;
        animation: duitkuPulse 1.3s ease-in-out infinite;
    }
    .duitku-splash-logo img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 0.35rem;
        box-sizing: border-box;
    }
    .duitku-splash-text {
        font-size: 0.8125rem;
        font-weight: 600;
        color: #334155;
        letter-spacing: 0.02em;
    }
    @keyframes duitkuSpin {
        to { transform: rotate(360deg); }
    }
    @keyframes duitkuPulse {
        0%, 100% { transform: scale(0.96); }
        50% { transform: scale(1.04); }
    }
    @media (prefers-reduced-motion: reduce) {
        .duitku-splash-ring::before,
        .duitku-splash-logo {
            animation: none;
        }
    }
</style>

<div id="duitku-login-splash" class="duitku-splash is-hidden" aria-hidden="true">
    <div class="duitku-splash-ring">
        <div class="duitku-splash-logo">
            <svg viewBox="0 0 48 48" width="34" height="34" fill="none" aria-label="DuitKu">
                <rect x="6" y="12" width="36" height="24" rx="6" fill="#ffffff" fill-opacity="0.18"/>
                <path d="M15 31V17h6.5c4.3 0 7.5 2.9 7.5 7s-3.2 7-7.5 7H15zm4.4-3.7h2c2.2 0 3.6-1.3 3.6-3.3s-1.4-3.3-3.6-3.3h-2v6.6z" fill="#ffffff"/>
                <path d="M31 20l3-3 3 3M34 17v13" stroke="#a7f3d0" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
    </div>
    <div id="duitku-splash-text" class="duitku-splash-text">Menyiapkan DuitKu...</div>
</div>

<script>
    (function () {
        const splash = document.getElementById('duitku-login-splash');
        const label = document.getElementById('duitku-splash-text');
        if (!splash) return;

        const NAV_KEY = 'duitku_nav_loading';
        const MSG_KEY = 'duitku_nav_msg';
        let safetyTimer = null;

        function showSplash(message, persistForNextPage) {
            const text = message || 'Memuat halaman...';
            if (label) label.textContent = text;
            splash.classList.remove('is-hidden');

            if (persistForNextPage) {
                try {
                    sessionStorage.setItem(NAV_KEY, '1');
                    sessionStorage.setItem(MSG_KEY, text);
                } catch (_) {}
            }

            clearTimeout(safetyTimer);
            safetyTimer = setTimeout(hideSplash, 5000);
        }

        function hideSplash() {
            clearTimeout(safetyTimer);
            splash.classList.add('is-hidden');
            try {
                sessionStorage.removeItem(NAV_KEY);
                sessionStorage.removeItem(MSG_KEY);
            } catch (_) {}
        }

        window.DuitKuPreloader = { show: showSplash, hide: hideSplash };

        // Kalau halaman baru dibuka dari navigasi sebelumnya, tampilkan sebentar lalu langsung tutup
        try {
            if (sessionStorage.getItem(NAV_KEY) === '1') {
                const msg = sessionStorage.getItem(MSG_KEY) || 'Memuat halaman...';
                showSplash(msg, false);
                requestAnimationFrame(function () {
                    setTimeout(hideSplash, 140);
                });
            }
        } catch (_) {}

        window.addEventListener('pageshow', function () {
            hideSplash();
        });

        document.addEventListener('click', function (e) {
            const link = e.target.closest('a[href]');
            if (!link) return;
            if (link.hasAttribute('download') || link.dataset.noPreloader === '1') return;
            if (link.target && link.target !== '_self') return;
            if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;

            const href = link.getAttribute('href') || '';
            if (href.startsWith('#') || href.startsWith('javascript:') || href.startsWith('mailto:') || href.startsWith('tel:')) return;

            try {
                const url = new URL(link.href, window.location.origin);
                if (url.origin !== window.location.origin) return;
                if (url.pathname === window.location.pathname && url.search === window.location.search && url.hash) return;
            } catch (_) {
                return;
            }

            showSplash('Memuat halaman...', true);
        });

        document.addEventListener('submit', function (e) {
            const form = e.target;
            if (!(form instanceof HTMLFormElement)) return;
            if (form.dataset.noPreloader === '1') return;
            if (e.defaultPrevented) return;
            if (typeof form.checkValidity === 'function' && !form.checkValidity()) return;

            const method = (form.getAttribute('method') || 'GET').toLowerCase();
            const action = form.getAttribute('action') || '';
            let text = 'Memproses...';
            if (action.includes('register')) text = 'Mendaftarkan akun...';
            else if (action.includes('login')) text = 'Masuk ke DuitKu...';
            else if (action.includes('logout')) text = 'Keluar dari akun...';
            else if (method === 'get') text = 'Memuat halaman...';

            showSplash(text, true);
        });
    })();
</script>