<!doctype html>
<html lang="ru">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>@yield('title', 'Ванми Рамэн')</title>

    <link rel="icon" type="image/png" href="{{ asset('assets/image/logo/favicon.ico') }}" />
    <link rel="shortcut icon" href="{{ asset('assets/image/logo/favicon.ico') }}" />

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
      rel="stylesheet"
    />

<link rel="stylesheet" href="{{ asset('assets/css/main.css') }}" />    @stack('styles')
  </head>
<script>
(function () {
  const header = document.querySelector('.site-header');
  if (!header) return;

  let lastY = window.scrollY || 0;
  let ticking = false;

  // тонкая настройка “как iOS”
  const TOP_SHOW_Y = 10;      // у самого верха всегда показываем
  const COLLAPSE_Y = 40;      // после этого хедер “схлопывается”
  const HIDE_DELTA = 10;      // насколько надо проскроллить вниз, чтобы спрятать
  const SHOW_DELTA = 6;       // насколько вверх, чтобы показать

  function onScroll() {
    const y = window.scrollY || 0;
    const dy = y - lastY;

    // collapsed state
    if (y > COLLAPSE_Y) header.classList.add('is-collapsed');
    else header.classList.remove('is-collapsed');

    // always show on top
    if (y <= TOP_SHOW_Y) {
      header.classList.remove('is-hidden');
      lastY = y;
      return;
    }

    // hide/show like iOS
    if (dy > HIDE_DELTA) {
      header.classList.add('is-hidden');   // скролл вниз
    } else if (dy < -SHOW_DELTA) {
      header.classList.remove('is-hidden'); // скролл вверх
    }

    lastY = y;
  }

  window.addEventListener('scroll', () => {
    if (ticking) return;
    ticking = true;
    requestAnimationFrame(() => {
      onScroll();
      ticking = false;
    });
  }, { passive: true });

  // init
  onScroll();
})();
</script>
  <body class="@yield('bodyClass')">
    <!-- PRELOADER -->
    <div id="preloader">
      <div class="preloader-inner">
        <img
          src="{{ asset('assets/image/logo/logo.png') }}"
          alt="OneMeRamen"
          class="preloader-logo"
        />
        <div class="preloader-text">Загружаем...</div>
      </div>
    </div>

<header class="site-header">
  {{-- КНОПКА НАЗАД --}}
  @if(!request()->routeIs('home'))
    <a href="javascript:history.back()" class="back-btn" aria-label="Назад">
      <i class="bi bi-arrow-left"></i>
    </a>
  @endif

  {{-- ЛОГО --}}
  <img
    src="{{ asset('assets/image/logo/logo.png') }}"
    alt="OneMeRamen"
    class="site-logo"
  />
  
  </div>

  {{-- ФОНАРИ --}}
  <div class="header-lanterns">
    <span class="lantern"></span>
    <span class="lantern"></span>
    <span class="lantern"></span>
    <span class="lantern"></span>
    <span class="lantern"></span>
    <span class="lantern"></span>
  </div>
</header>

    @yield('content')

<footer class="border-top footer-glass mt-5">
  <div class="container py-3 text-center">
    <div class="footer-title">Ванми Рамэн</div>
    <div class="footer-info">График работы: 11:00 – 23:00</div>

    <a class="footer-phone d-block mb-2" href="tel:+79507771763">
      +7 950 777-17-63
    </a>

    <!-- СОЦСЕТИ -->
    <div class="footer-socials">
      <a href="https://www.instagram.com/onemeramen?igsh=MXM0Z3ZvZHU0dGN1&utm_source=qr" class="social-link" aria-label="Instagram">
        <i class="bi bi-instagram"></i>
      </a>

      <a href="https://t.me/chilai_ramen" class="social-link" aria-label="Telegram">
        <i class="bi bi-telegram"></i>
      </a>

      <a href="#" class="social-link" aria-label="WhatsApp">
        <i class="bi bi-whatsapp"></i>
      </a>
    </div>
  </div>
</footer>

    <script>
      window.addEventListener("load", () => {
        const preloader = document.getElementById("preloader");
        preloader.classList.add("hidden");
        setTimeout(() => preloader.remove(), 600);
      });
      // ===== SEARCH =====
const searchBtn = document.getElementById('openSearch');

searchBtn?.addEventListener('click', () => {
  const query = prompt('Поиск блюда:');
  if (!query) return;

  document.querySelectorAll('.menu-item').forEach(item => {
    const title = item.dataset.title?.toLowerCase() || '';
    item.style.display = title.includes(query.toLowerCase()) ? '' : 'none';
  });
});
// ===== SORT =====
document.querySelectorAll('.sort-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    const type = btn.dataset.sort;

    document.querySelectorAll('.menu-grid').forEach(grid => {
      const items = Array.from(grid.querySelectorAll('.menu-item'));

      items.sort((a, b) => {
        const aPrice = parseInt(a.dataset.priceSmall || 0);
        const bPrice = parseInt(b.dataset.priceSmall || 0);

        if (type === 'asc') return aPrice - bPrice;
        if (type === 'desc') return bPrice - aPrice;
        if (type === 'name') return a.dataset.title.localeCompare(b.dataset.title);

        return 0;
      });

      items.forEach(el => grid.appendChild(el));
    });
  });
});
    </script>

    @stack('scripts')


    <script src="{{ asset('assets/js/main.js') }}"></script>
  </body>
</html>
