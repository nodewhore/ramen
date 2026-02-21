@extends('layouts.app')

@section('title', 'Ванми Рамэн — Меню')
@section('bodyClass', 'page-menu')

@section('content')
<main class="menu-page">
  <div class="container py-4">
    @php
      $first = $categories->first();
      $firstSlug = $first?->slug ?? '';
    @endphp

    <div class="menu-layout">
      <!-- LEFT: CATEGORIES -->
      <aside class="menu-cats">
        <div class="menu-cats-title">Категории</div>

        @foreach($categories->sortByDesc(fn($cat) => mb_strlen($cat->name)) as $cat)
          <button
            class="cat-btn {{ $cat->slug === $firstSlug ? 'is-active' : '' }}"
            type="button"
            data-cat="{{ $cat->slug }}"
            data-title="{{ e($cat->name) }}"
            data-cn="{{ e($cat->name_cn) }}"
          >
            {{ $cat->name }}
          </button>
        @endforeach
      </aside>

      <!-- RIGHT: CONTENT -->
      <section class="menu-content">
        <div class="menu-section-head mb-4">
          <div class="menu-section-name" id="sectionTitleWrap">
            <span class="menu-section-label">Меню</span>
            <span class="menu-section-slash">/</span>
            <span id="sectionTitle">{{ $first?->name }}</span>

            @if($first?->name_cn)
              <span class="menu-section-slash">/</span>
              <span id="sectionCN" class="menu-section-cn-inline">{{ $first?->name_cn }}</span>
            @else
              <span id="sectionCN" class="menu-section-cn-inline" style="display:none;"></span>
            @endif
          </div>
        </div>

        @foreach($categories as $cat)
          <div class="menu-grid {{ $cat->slug === $firstSlug ? '' : 'is-hidden' }}" data-panel="{{ $cat->slug }}">
            @foreach($cat->dishes as $dish)
              @php
                $img = $dish->image
                  ? (\Illuminate\Support\Str::startsWith($dish->image, ['http://', 'https://', '/'])
                      ? $dish->image
                      : asset($dish->image))
                  : asset('assets/image/menu/placeholder.png');
              @endphp

              <a href="#"
                 class="menu-item open-dish"
                 style="text-decoration:none;"
                 data-image="{{ $img }}"
                 data-title="{{ e($dish->name) }}"
                 data-cn="{{ e($dish->name_cn) }}"
                 data-description="{{ e($dish->description) }}"
                 data-price-small="{{ $dish->price_small }}"
                 data-size-small="{{ e($dish->size_small) }}"
                 data-price-big="{{ $dish->price_big }}"
                 data-size-big="{{ e($dish->size_big) }}"
              >
                <img src="{{ $img }}" alt="{{ $dish->name }}" class="menu-item-img" />

                <!-- ROW: left info + right prices (чтобы цены были на одной высоте) -->
                <div class="menu-row">
                  <div class="menu-left">
                    <div class="menu-item-name">{{ $dish->name }}</div>

                    @if($dish->name_cn)
                      <div class="menu-item-cn">{{ $dish->name_cn }}</div>
                    @endif

                    @if($dish->is_spicy || $dish->is_vegan)
                      <div class="menu-item-badges">
                        @if($dish->is_spicy)
                          <span class="badge spicy" title="Острое">🌶</span>
                        @endif
                        @if($dish->is_vegan)
                          <span class="badge vegan" title="Веганское">🥬</span>
                        @endif
                      </div>
                    @endif
                  </div>

                  <div class="menu-right">
                    <div class="menu-item-prices">
                      @if($dish->price_small)
                        <div class="menu-item-price">
                          {{ $dish->size_small ? $dish->size_small . ' / ' : '' }}{{ $dish->price_small }} &#8381;
                        </div>
                      @endif

                      @if($dish->price_big)
                        <div class="menu-item-price">
                          {{ $dish->size_big ? $dish->size_big . ' / ' : '' }}{{ $dish->price_big }} &#8381;
                        </div>
                      @endif

                      @if(!$dish->price_small && !$dish->price_big)
                        <div class="menu-item-price">—</div>
                      @endif
                    </div>
                  </div>
                </div>
              </a>
            @endforeach
          </div>
        @endforeach
      </section>
    </div>
  </div>

  <!-- POPUP -->
  <div id="dishModal" class="dish-modal" aria-hidden="true">
    <div class="dish-modal-overlay" data-close="1"></div>

    <div class="dish-modal-content" role="dialog" aria-modal="true">
      <div class="dish-modal-handle" aria-hidden="true"></div>

      <button class="dish-modal-close" type="button" data-close="1" aria-label="Закрыть">
        <i class="bi bi-x-lg"></i>
      </button>

      <img id="modalImage" class="dish-modal-image" src="" alt="" />

      <div class="dish-modal-body">
        <h2 id="modalTitle" class="dish-modal-title"></h2>
        <div id="modalCN" class="dish-modal-cn"></div>
        <p id="modalDescription" class="dish-modal-description"></p>
      </div>

      <div class="dish-modal-footer">
        <div id="modalPrices" class="dish-modal-prices"></div>
      </div>
    </div>
  </div>
</main>
@endsection

@push('scripts')
<script>
(function () {
  // ===== CATEGORY SWITCHER =====
  const btns = Array.from(document.querySelectorAll(".cat-btn"));
  const panels = Array.from(document.querySelectorAll("[data-panel]"));

  const sectionTitle = document.getElementById("sectionTitle");
  const sectionCN = document.getElementById("sectionCN");
  const sectionSlashCn = document.querySelector(".menu-section-cn-inline")?.previousElementSibling; // slash перед CN

  function setActive(cat, title, cn) {
    btns.forEach((b) => b.classList.toggle("is-active", b.dataset.cat === cat));
    panels.forEach((p) => p.classList.toggle("is-hidden", p.dataset.panel !== cat));

    if (sectionTitle) sectionTitle.textContent = title || "";

    if (sectionCN) {
      if (cn && cn.trim().length) {
        sectionCN.style.display = "";
        sectionCN.textContent = cn;
        // если ты реально используешь slash перед CN — покажем
        if (sectionSlashCn && sectionSlashCn.classList.contains("menu-section-slash")) {
          sectionSlashCn.textContent = "/";
          sectionSlashCn.style.display = "";
        }
      } else {
        sectionCN.style.display = "none";
        sectionCN.textContent = "";
        if (sectionSlashCn && sectionSlashCn.classList.contains("menu-section-slash")) {
          sectionSlashCn.style.display = "none";
        }
      }
    }
  }

  btns.forEach((btn) => {
    btn.addEventListener("click", () => {
      setActive(btn.dataset.cat, btn.dataset.title, btn.dataset.cn);
    });
  });

  // ===== MODAL =====
  const modal = document.getElementById('dishModal');
  if (!modal) return;

  const sheet = modal.querySelector('.dish-modal-content');
  const img = document.getElementById('modalImage');
  const title = document.getElementById('modalTitle');
  const cn = document.getElementById('modalCN');
  const desc = document.getElementById('modalDescription');
  const prices = document.getElementById('modalPrices');

  function openModal(data) {
    img.src = data.image || '';
    img.alt = data.title || '';

    title.textContent = data.title || '';
    cn.textContent = data.cn || '';
    desc.textContent = data.description || '';

    prices.innerHTML = '';

    if (data.priceSmall) {
      prices.insertAdjacentHTML(
        'beforeend',
        `<div class="dish-modal-price">${data.sizeSmall ? data.sizeSmall + ' / ' : ''}${data.priceSmall} ₽</div>`
      );
    }

    if (data.priceBig) {
      prices.insertAdjacentHTML(
        'beforeend',
        `<div class="dish-modal-price">${data.sizeBig ? data.sizeBig + ' / ' : ''}${data.priceBig} ₽</div>`
      );
    }

    modal.classList.add('active');
    modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
    sheet.style.transform = '';
  }

  function closeModal() {
    modal.classList.remove('active');
    modal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
    sheet.style.transform = '';
  }

  // open / close
  document.addEventListener('click', (e) => {
    const card = e.target.closest('.open-dish');
    if (card) {
      e.preventDefault();

      openModal({
        image: card.dataset.image,
        title: card.dataset.title,
        cn: card.dataset.cn,
        description: card.dataset.description,
        priceSmall: card.dataset.priceSmall,
        sizeSmall: card.dataset.sizeSmall,
        priceBig: card.dataset.priceBig,
        sizeBig: card.dataset.sizeBig,
      });

      return;
    }

    if (e.target.closest('[data-close="1"]')) closeModal();
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && modal.classList.contains('active')) closeModal();
  });

  // ===== SWIPE DOWN TO CLOSE =====
  let startY = 0;
  let currentY = 0;
  let dragging = false;

  sheet.addEventListener('pointerdown', (e) => {
    const handle = e.target.closest('.dish-modal-handle');
    const onImage = e.target.closest('.dish-modal-image');
    if (!handle && !onImage) return;

    dragging = true;
    startY = e.clientY;
    currentY = 0;

    sheet.classList.add('is-dragging');
    sheet.setPointerCapture(e.pointerId);
  });

  sheet.addEventListener('pointermove', (e) => {
    if (!dragging) return;

    const diff = e.clientY - startY;
    currentY = Math.max(0, diff);
    sheet.style.transform = `translateY(${currentY}px)`;
  });

  sheet.addEventListener('pointerup', () => {
    if (!dragging) return;

    dragging = false;
    sheet.classList.remove('is-dragging');

    if (currentY > 120) {
      closeModal();
      return;
    }

    sheet.style.transition = 'transform .2s ease';
    sheet.style.transform = 'translateY(0)';
    setTimeout(() => (sheet.style.transition = ''), 200);
  });
})();
</script>
@endpush