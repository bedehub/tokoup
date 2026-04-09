<?= $this->extend('template') ?>
<?= $this->section('content') ?>

<style>
  /* ===== BANNER SWIPER ===== */
  .banner-section {
    position: relative;
    width: 100%;
    background: transparent;
    padding: 20px 0 0;
  }
  .banner-swiper-wrap {
    position: relative;
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 16px;
  }
  .swiper-banner {
    width: 100%;
    border-radius: 14px;
    overflow: hidden;
  }
  .swiper-banner .swiper-slide img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    display: block;
    border-radius: 14px;
  }
  @media (min-width: 640px) {
    .swiper-banner .swiper-slide img { height: 280px; }
  }
  @media (min-width: 1024px) {
    .swiper-banner .swiper-slide img { height: 360px; }
  }
  .swiper-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 36px; height: 36px;
    background: rgba(0,0,0,0.55);
    border: 1px solid rgba(255,255,255,0.15);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    color: #fff;
    z-index: 10;
    cursor: pointer;
    transition: background 0.2s;
    font-size: 14px;
  }
  .swiper-btn:hover { background: rgba(0,0,0,0.8); }
  .swiper-btn-prev { left: 24px; }
  .swiper-btn-next { right: 24px; }
  .swiper-pagination-banner { text-align: center; margin-top: 10px; }
  .swiper-pagination-banner .swiper-pagination-bullet { background: rgba(255,255,255,0.3); }
  .swiper-pagination-banner .swiper-pagination-bullet-active { background: #FF3131; }

  /* Skeleton */
  .skeleton {
    background: linear-gradient(90deg, #2a2d30 25%, #34373b 50%, #2a2d30 75%);
    background-size: 200% 100%;
    animation: shimmer 1.5s infinite;
    border-radius: 12px;
  }
  @keyframes shimmer {
    0% { background-position: 200% 0; }
    100% { background-position: -200% 0; }
  }
  .skeleton-banner { width:100%; height:200px; }
  @media (min-width:640px) { .skeleton-banner { height:280px; } }
  @media (min-width:1024px) { .skeleton-banner { height:360px; } }
  .skeleton-card { width:100%; aspect-ratio: 3/4; }
  .skeleton-popular { width:100%; height:80px; border-radius:12px; }



  /* ===== BENTO POPULAR SECTION ===== */
  .section-title {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 24px;
    padding: 0 16px;
  }
  .section-title span {
    font-size: 1.2rem;
    font-weight: 800;
    letter-spacing: -0.5px;
    color: #fff;
  }
  .section-title i { font-size: 1.4rem; }

  .bento-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    grid-auto-rows: 180px;
    gap: 16px;
    padding: 0 16px 40px;
  }
  @media (max-width: 1024px) { 
    .bento-grid { grid-template-columns: repeat(3, 1fr); }
  }
  @media (max-width: 640px) { 
    .bento-grid { grid-template-columns: repeat(2, 1fr); grid-auto-rows: 150px; gap: 12px; }
  }

  .bento-item {
    position: relative;
    border-radius: 20px;
    overflow: hidden;
    background: #1a1c1e;
    border: 1px solid rgba(255, 255, 255, 0.1);
    cursor: pointer;
    transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275); /* Special elastic cubic-bezier */
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
  }
  .bento-item:hover {
    transform: translateY(-8px) scale(1.03);
    border-color: var(--accent);
    box-shadow: 0 25px 50px rgba(0,0,0,0.5), 0 0 20px rgba(212, 175, 55, 0.2);
  }
  .bento-item img {
    width: 100%; height: 100%; object-fit: cover;
    transition: transform 0.8s cubic-bezier(0.15, 0, 0.15, 1);
  }
  .bento-item:hover img { transform: scale(1.1); filter: brightness(1.1); }
  
  .bento-item.large { grid-column: span 2; grid-row: span 2; }
  @media (max-width: 640px) { .bento-item.large { grid-column: span 2; grid-row: span 1; } }

  .bento-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(7, 8, 9, 0.9) 0%, transparent 60%);
    padding: 20px;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
  }
  .bento-name { font-size: 14px; font-weight: 800; color: #fff; }
  .bento-sub { font-size: 11px; color: rgba(255,255,255,0.5); margin-top: 2px; }

  /* ===== NEW TRENDING GRID ===== */
  .trending-header { margin-bottom: 24px; padding: 0 16px; }
  .trending-title {
    display: flex; align-items: center; gap: 12px;
    font-size: 1.3rem; font-weight: 800; color: #fff; text-transform: uppercase; letter-spacing: 1px;
  }
  .trending-subtitle { font-size: 13px; color: rgba(255,255,255,0.4); margin-top: 4px; }

  .trending-grid-new {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    padding: 0 16px 40px;
  }
  @media (max-width: 768px) { .trending-grid-new { grid-template-columns: repeat(2, 1fr); gap: 10px; padding: 0 12px 30px; } }
  @media (max-width: 480px) { 
    .trending-card-new { padding: 8px; gap: 8px; border-radius: 14px; }
    .trending-img-box { width: 48px; height: 48px; border-radius: 12px; }
    .trending-name-new { font-size: 11px; margin-bottom: 0; }
    .trending-dev-new { font-size: 9px; }
  }

  .trending-card-new {
    background: #2a2d30; /* Dark grey backdrop as in image */
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    padding: 12px;
    display: flex;
    align-items: center;
    gap: 15px;
    text-decoration: none;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    cursor: pointer;
    position: relative;
    overflow: hidden;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
  }
  /* Diagonal Pattern Background */
  .trending-card-new::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(255,255,255,0.03) 25%, transparent 25%, transparent 50%, rgba(255,255,255,0.03) 50%, rgba(255,255,255,0.03) 75%, transparent 75%, transparent);
    background-size: 80px 80px;
    opacity: 0.5;
    pointer-events: none;
    z-index: 1;
  }
  /* Glossy diagonal overlay */
  .trending-card-new::after {
    content: '';
    position: absolute;
    top: -50%; left: -50%; width: 200%; height: 200%;
    background: linear-gradient(rgba(255,255,255,0) 0%, rgba(255,255,255,0.02) 40%, rgba(255,255,255,0) 100%);
    transform: rotate(45deg);
    pointer-events: none;
    z-index: 1;
  }
  .trending-card-new:hover {
    background: #34373b;
    border-color: #ff3131; /* Bright red border as in image */
    transform: translateY(-5px) scale(1.02);
    box-shadow: 0 15px 35px rgba(0,0,0,0.5), 0 0 15px rgba(255, 49, 49, 0.2);
  }
  .trending-img-box {
    width: 75px; height: 75px;
    border-radius: 18px; /* Rounded icon as in image */
    overflow: hidden;
    flex-shrink: 0;
    position: relative;
    z-index: 2;
    box-shadow: 0 4px 8px rgba(0,0,0,0.3);
  }
  .trending-img-box img { width: 100%; height: 100%; object-fit: cover; }
  .trending-info-box { flex: 1; min-width: 0; z-index: 2; padding-right: 10px; }
  .trending-name-new { 
    font-size: 16px; 
    font-weight: 800; 
    color: #fff; 
    white-space: nowrap; 
    overflow: hidden; 
    text-overflow: ellipsis;
    margin-bottom: 2px;
  }
  .trending-dev-new { font-size: 12px; color: rgba(255,255,255,0.5); font-weight: 600; }

  .bento-badge {
    position: absolute;
    top: 12px; left: 12px;
    background: var(--accent);
    color: #000;
    font-size: 10px;
    font-weight: 900;
    padding: 4px 10px;
    border-radius: 8px;
    text-transform: uppercase;
  }

  .trending-card {
    background: #141618;
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 10px;
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
    transition: all 0.2s;
  }
  .trending-card:hover {
    background: #1a1c1e;
    border-color: var(--accent);
    transform: translateX(3px);
  }
  .trending-card img {
    width: 44px; height: 44px;
    border-radius: 8px;
    object-fit: cover;
  }
  .trending-info { flex: 1; min-width: 0; }
  .trending-name {
    font-size: 13px;
    font-weight: 700;
    color: #fff;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .trending-sub {
    font-size: 11px;
    color: rgba(255,255,255,0.4);
    margin-top: 1px;
  }

  /* ===== GAMES GRID ===== */
  .games-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px;
    padding-bottom: 20px;
  }
  @media (min-width: 480px) { .games-grid { grid-template-columns: repeat(4, 1fr); gap: 12px; } }
  @media (min-width: 640px) { .games-grid { grid-template-columns: repeat(4, 1fr); gap: 14px; } }
  @media (min-width: 768px) { .games-grid { grid-template-columns: repeat(5, 1fr); gap: 16px; } }
  @media (min-width: 1024px) { .games-grid { grid-template-columns: repeat(6, 1fr); gap: 18px; } }

  .game-card {
    position: relative;
    border-radius: 12px;
    overflow: hidden;
    background: #2a2d30;
    cursor: pointer;
    aspect-ratio: 3/4;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    display: flex;
    flex-direction: column;
    border: 1px solid rgba(255, 255, 255, 0.1);
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
  }
  .game-card:hover {
    transform: translateY(-8px) scale(1.05);
    box-shadow: 0 15px 40px rgba(0,0,0,0.6);
    border-color: rgba(255,255,255,0.3);
  }
  .game-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.6s cubic-bezier(0.15, 0, 0.15, 1);
  }
  .game-card:hover img { transform: scale(1.1); filter: brightness(1.1); }
  .game-card-overlay {
    position: absolute;
    bottom: 0; left: 0; right: 0;
    padding: 22px 8px 8px;
    background: linear-gradient(to top, rgba(0,0,0,0.88) 0%, transparent 100%);
  }
  .game-card-name {
    font-size: 12px;
    font-weight: 700;
    color: #fff;
    text-align: center;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .game-card-sub {
    font-size: 10px;
    color: rgba(255,255,255,0.55);
    text-align: center;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    margin-top: 1px;
  }

  /* Ribbon */
  .ribbon {
    position: absolute;
    right: -5px; top: -5px;
    z-index: 1;
    overflow: hidden;
    width: 68px; height: 68px;
    text-align: right;
  }
  .ribbon span {
    font-size: 9px;
    font-weight: 700;
    color: #FFF;
    text-transform: uppercase;
    text-align: center;
    line-height: 18px;
    transform: rotate(45deg);
    -webkit-transform: rotate(45deg);
    width: 90px;
    display: block;
    background: linear-gradient(#F70505 0%, #c90000 100%);
    box-shadow: 0 3px 10px -5px rgba(0,0,0,1);
    position: absolute;
    top: 17px; right: -19px;
  }

  /* Show more btn */
  .show-more-btn {
    display: block;
    width: fit-content;
    margin: 8px auto 28px;
    padding: 10px 28px;
    background: #2a2d30;
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 8px;
    color: rgba(255,255,255,0.7);
    font-size: 13px;
    cursor: pointer;
    font-family: 'Plus Jakarta Sans', sans-serif;
    transition: background 0.2s, color 0.2s;
    text-decoration: none;
  }
  .show-more-btn:hover { background: #34373b; color: #fff; }



  /* ===== PRODUCT RANKING ===== */
  .rank-badge {
    position: absolute;
    bottom: 10px;
    left: 10px;
    width: 24px;
    height: 24px;
    background: #3B82F6; /* Blue for 'Tokolite' style rank numbers */
    color: #fff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    font-weight: 800;
    z-index: 5;
    box-shadow: 0 4px 8px rgba(0,0,0,0.3);
  }
  .game-card.pop-card { aspect-ratio: 1/1; }

  /* BANNERS TRIO STYLE (LATEST REF) */
  .banner-section {
    padding: 20px 0;
    overflow: hidden;
    width: 100%;
  }
  .banner-swiper-wrap {
    max-width: 100%;
    margin: 0;
    padding: 0;
  }
  .swiper-banner {
    width: 100%;
    overflow: visible; /* CRITICAL: To see side slides */
  }
  .swiper-slide-banner {
    width: 60% !important; 
    transition: transform 0.4s ease, opacity 0.4s ease;
    opacity: 0.4;
    transform: scale(0.95);
  }
  @media (max-width: 640px) {
    .swiper-slide-banner { width: 85% !important; }
  }

  .swiper-slide-active {
    opacity: 1 !important;
    transform: scale(1) !important;
    z-index: 10;
  }
  .swiper-slide-banner img {
    width: 100%;
    height: 380px;
    object-fit: cover;
    border-radius: 16px; /* Rounded corners as seen in image */
    box-shadow: 0 10px 30px rgba(0,0,0,0.5);
  }
  @media (max-width: 768px) { .swiper-slide-banner img { height: 220px; } }

  /* Divider line between sections */
  .section-sep {
    height: 1px;
    background: rgba(255,255,255,0.05);
    margin: 0 16px;
  }

  /* Modal */
  #backdrop { background-color: rgba(0, 0, 0, 0.75); }
  #static-modal { position:fixed; top:50%; left:50%; transform:translate(-50%,-50%); align-items:center; justify-content:center; }

  .popular-card.big .popular-card-name { font-size: 16px; }
  .popular-card.big .popular-card-sub { font-size: 12px; }

  .banner-swiper-wrap { position: relative; z-index: 2; }
  /* ===== TRUST BANNER ===== */
  .trust-banner {
    padding: 60px 16px;
    margin-bottom: 20px;
    background: radial-gradient(circle at center, rgba(212, 175, 55, 0.05) 0%, transparent 70%);
  }
  .trust-content-wide {
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: space-around;
    gap: 40px;
    background: rgba(20, 22, 24, 0.4);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255, 255, 255, 0.05);
    border-radius: 24px;
    padding: 40px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.3);
  }
  @media (max-width: 900px) {
    .trust-content-wide { flex-direction: column; gap: 40px; text-align: center; }
    .trust-divider-new { display: none; }
  }
  .trust-item-new {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    transition: transform 0.3s;
  }
  .trust-item-new:hover { transform: translateY(-5px); }
  .trust-val-new { font-size: 38px; font-weight: 900; color: #fff; letter-spacing: -1px; margin-bottom: 8px; }
  .trust-stars-new { color: #FACC15; font-size: 16px; margin-bottom: 12px; display: flex; gap: 4px; }
  .trust-desc-new { font-size: 14px; font-weight: 700; color: rgba(255,255,255,0.8); text-transform: uppercase; letter-spacing: 1.5px; }
  .trust-sub-new { font-size: 12px; color: rgba(255,255,255,0.4); margin-top: 4px; font-weight: 500; }
  .trust-divider-new { width: 1px; height: 80px; background: linear-gradient(to bottom, transparent, rgba(255,255,255,0.1), transparent); }
</style>

<div style="background:transparent;">
  <!-- ===== BANNER SECTION ===== -->
  <div class="banner-section reveal">
    <div class="banner-swiper-wrap">
      <div class="swiper swiper-banner" id="banner-swiper">
        <div class="swiper-wrapper" id="swiper-inner">
          <!-- Ajax Content -->
          <div class="swiper-slide"><div class="skeleton-banner"></div></div>
        </div>
        <div class="swiper-btn swiper-btn-prev" id="bannerPrev"><i class="fa fa-chevron-left"></i></div>
        <div class="swiper-btn swiper-btn-next" id="bannerNext"><i class="fa fa-chevron-right"></i></div>
        <div class="swiper-pagination swiper-pagination-banner" id="bannerPagination"></div>
      </div>
    </div>
  </div>

</div> <!-- End Banner -->

<div class="main-container">




  <!-- ===== NEW TRENDING SECTION ===== -->
  <div class="trending-header reveal">
    <div class="trending-title">
        <i class="fa-solid fa-fire" style="color: #ff4d00;"></i> TRENDING
    </div>
    <div class="trending-subtitle">Berikut adalah beberapa produk yang paling populer saat ini.</div>
  </div>
  <div class="trending-grid-new stagger-reveal" id="popular-cards-container">
    <!-- Ajax Content -->
  </div>

  <div class="section-sep"></div>

  <!-- ===== ALL GAMES (NEW LAYOUT) ===== -->
  <style>
  /* Category Pills Sticky */
  .category-pills-wrap {
    display: flex;
    flex-wrap: nowrap;
    overflow-x: auto;
    gap: 12px;
    margin-bottom: 30px;
    padding: 12px 16px;
    position: sticky;
    top: 80px;
    background: #070809;
    z-index: 100;
    scrollbar-width: none;
    transition: all 0.3s ease;
  }
  .category-pills-wrap::-webkit-scrollbar { display: none; }
  .category-pills-wrap.stuck {
    padding: 10px 24px;
    background: rgba(13, 15, 17, 0.95);
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    margin: 0 -16px 30px;
  }

  .category-pill {
    padding: 10px 20px;
    background: rgba(255,255,255,0.03);
    border: 1px solid rgba(255,255,255,0.06);
    border-radius: 14px;
    color: rgba(255,255,255,0.6);
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
    transition: all 0.2s;
    white-space: nowrap;
  }
  .category-pill i { font-size: 15px; }
  .category-pill:hover, .category-pill.active {
    background: var(--accent);
    color: #000;
    border-color: var(--accent);
    transform: translateY(-2px);
  }

  /* Search Bar */
  .search-bar-wrap {
    position: relative;
    margin-bottom: 40px;
    padding: 0 16px;
  }
  .search-bar-wrap i {
    position: absolute;
    left: 34px;
    top: 50%;
    transform: translateY(-50%);
    color: rgba(255,255,255,0.4);
    font-size: 16px;
  }
  .search-bar-wrap input {
    width: 100%;
    padding: 14px 18px 14px 46px;
    background: #141618;
    border: 1px solid rgba(255,255,255,0.05);
    border-radius: 12px;
    color: #fff;
    font-size: 14px;
    outline: none;
    transition: border-color 0.2s;
    font-family: inherit;
  }
  .search-bar-wrap input:focus { border-color: #3b82f6; }

  /* Group Section */
  .group-section {
    margin-bottom: 40px;
  }
  .group-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
    font-size: 18px;
    font-weight: 800;
    color: #fff;
    padding: 0 16px;
  }
  .group-header i { color: #3b82f6; font-size: 18px; }

  /* Games Grid */
  .games-grid-multi {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    margin-bottom: 20px;
    padding: 0 16px;
  }
  @media (min-width: 640px) { .games-grid-multi { grid-template-columns: repeat(4, 1fr); gap: 14px; } }
  @media (min-width: 768px) { .games-grid-multi { grid-template-columns: repeat(5, 1fr); gap: 16px; } }
  @media (min-width: 1024px) { .games-grid-multi { grid-template-columns: repeat(6, 1fr); gap: 18px; } }

  /* New Game Card */
  .new-game-card {
    background: #141618;
    border-radius: 16px;
    overflow: hidden;
    cursor: pointer;
    border: 1px solid rgba(255, 255, 255, 0.1);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex;
    flex-direction: column;
    box-shadow: 0 8px 24px rgba(0,0,0,0.2);
  }
  .new-game-card:hover {
    transform: translateY(-8px) scale(1.03);
    border-color: var(--accent);
    box-shadow: 0 20px 45px rgba(0,0,0,0.5), 0 0 20px rgba(212, 175, 55, 0.2);
  }
  .new-game-card-img {
    width: 100%;
    aspect-ratio: 1/1; 
    overflow: hidden;
    background: #1a1c1e;
  }
  .new-game-card-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
  }
  .new-game-card:hover .new-game-card-img img { transform: scale(1.1); }
  .new-game-card-body {
    padding: 12px;
    background: #141618;
  }
  .new-game-name {
    font-size: 13px;
    font-weight: 700;
    color: #fff;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .new-game-sub {
    font-size: 11px;
    color: rgba(255,255,255,0.4);
    margin-top: 2px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  /* Tampilkan Semua Button */
  .tampilkan-semua-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    margin: 10px auto 0;
    background: transparent;
    border: 1px solid rgba(255,255,255,0.1);
    color: rgba(255,255,255,0.6);
    padding: 10px 24px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
  }
  .tampilkan-semua-btn:hover {
    background: rgba(255,255,255,0.05);
    color: #fff;
    border-color: rgba(255,255,255,0.2);
  }
  </style>

  <!-- Category Pills -->
  <div class="category-pills-wrap stagger-reveal" id="category-tabs">
    <?php foreach ($kategori as $k) : ?>
      <?php 
        $n = strtolower($k['nama']);
        $icon = 'fa-solid fa-tag';
        if(strpos($n, 'top up') !== false || strpos($n, 'game') !== false) $icon = 'fa-solid fa-gamepad';
        elseif(strpos($n, 'voucher') !== false) $icon = 'fa-solid fa-ticket';
        elseif(strpos($n, 'pulsa') !== false) $icon = 'fa-solid fa-mobile-screen-button';
        elseif(strpos($n, 'token') !== false || strpos($n, 'listrik') !== false) $icon = 'fa-solid fa-bolt';
      ?>
      <a href="javascript:void(0)" class="category-pill" onclick="scrollToCat('<?= md5($k['nama']) ?>')">
        <i class="<?= $icon ?>"></i>
        <span><?= $k['nama'] ?></span>
      </a>
    <?php endforeach; ?>
  </div>

  <!-- Search Input -->
  <div class="search-bar-wrap">
    <i class="fa fa-search"></i>
    <input type="text" id="game-search-input" placeholder="Cari game atau produk...">
  </div>

  <!-- Container for grouped games -->
  <div id="grouped-games-container" class="reveal">
    <div style="padding:0 16px;">
      <div class="skeleton" style="width:100%;height:300px;border-radius:12px;"></div>
    </div>
  </div>

  <!-- ===== TRUST SECTION ===== -->
  <section class="trust-banner reveal">
    <div class="trust-content-wide">
        <div class="trust-item-new">
            <div class="trust-val-new"><?= $total_reviews_global > 0 ? $rating_global : '0' ?> / 5.0</div>
            <div class="trust-stars-new">
                <?php 
                $stars = $total_reviews_global > 0 ? round($rating_global) : 0;
                for($i=1; $i<=5; $i++): 
                ?>
                <i class="fa fa-star <?= $i <= $stars ? 'text-warning' : 'text-secondary' ?>"></i>
                <?php endfor; ?>
            </div>
            <div class="trust-desc-new">Rating Rata-rata</div>
            <div class="trust-sub-new">Berdasarkan kepuasan pelanggan</div>
        </div>
        
        <div class="trust-divider-new"></div>
        
        <div class="trust-item-new">
            <div class="trust-val-new"><?= $satisfied_global ?>%</div>
            <div class="trust-desc-new">Pembeli Merasa Puas</div>
            <div class="trust-sub-new">Tingkat kepuasan komunitas</div>
        </div>
        
        <div class="trust-divider-new"></div>
        
        <div class="trust-item-new">
            <div class="trust-val-new"><?= number_format($total_reviews_global, 0, ',', '.') ?></div>
            <div class="trust-desc-new">Ulasan Terverifikasi</div>
            <div class="trust-sub-new">Masukan jujur dari pembeli</div>
        </div>
    </div>
  </section>

  <!-- ===== BERITA & PROMO ===== -->
  <?php if (!empty($berita)) : ?>
  <div class="section-sep" style="margin-top:60px;"></div>
  
  <div class="section-title" style="justify-content: space-between; margin-bottom: 20px;">
    <div style="display: flex; align-items: center; gap: 12px;">
      <i class="fa fa-newspaper" style="color: var(--accent);"></i>
      <span>Berita & Promo Terbaru</span>
    </div>
    <a href="<?= base_url('news') ?>" style="font-size: 13px; color: var(--accent); text-decoration: none; font-weight: 700; display: flex; align-items: center; gap: 6px;">
      Lihat Semua <i class="fa fa-arrow-right" style="font-size: 10px;"></i>
    </a>
  </div>

  <div class="news-grid stagger-reveal">
    <?php foreach ($berita as $b) : ?>
      <div class="news-card" onclick="location.href='<?= base_url('news/' . $b['slug']) ?>'">
        <div class="news-img">
          <img src="<?= base_url('img/berita/' . $b['gambar']) ?>" alt="<?= $b['judul'] ?>" loading="lazy">
        </div>
        <div class="news-body">
          <div class="news-date">
             <?= date('d M Y', strtotime($b['created_at'])) ?>
          </div>
          <h3 class="news-title"><?= $b['judul'] ?></h3>
          <p class="news-desc"><?= substr(strip_tags($b['deskripsi']), 0, 100) ?>...</p>
          <div class="news-footer">
            Baca Selengkapnya <i class="fa fa-arrow-right"></i>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

</div> <!-- End Main Container -->

</div>

<!-- Modal popup logic moved to template.php -->

<style>
@keyframes flash-f {
  0%,19.999%,22%,62.999%,64%,64.999%,70%,100% { opacity:.99; filter:drop-shadow(0 0 4px #FACC15); }
  20%,21.999%,63%,63.999%,65%,69.999% { opacity:.4; filter:none; }
}

/* Category Tab Enhancement */
.tab-item i { font-size: 14px; opacity: 0.7; }
.tab-item.active i { opacity: 1; }

/* News Grid Styling */
.news-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 24px;
  padding: 0 16px 60px;
  margin-top: 24px;
}
@media (max-width: 991px) { .news-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 640px) { .news-grid { grid-template-columns: 1fr; gap: 20px; } }

.news-card {
  background: rgba(20, 22, 24, 0.6);
  backdrop-filter: blur(10px);
  -webkit-backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 20px;
  overflow: hidden;
  cursor: pointer;
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
  display: flex;
  flex-direction: column;
  position: relative;
  box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

.news-card::before {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(180deg, transparent 50%, rgba(0,0,0,0.8) 100%);
  opacity: 0;
  transition: opacity 0.4s;
  z-index: 1;
}

.news-card:hover {
  background: rgba(30, 32, 35, 0.8);
  border-color: rgba(255, 255, 255, 0.25);
  transform: translateY(-8px);
  box-shadow: 0 25px 50px rgba(0,0,0,0.5);
}

.news-card:hover::before { opacity: 1; }

.news-img {
  width: 100%;
  aspect-ratio: 16/10;
  overflow: hidden;
  position: relative;
}

.news-img img {
  width: 100%; height: 100%; object-fit: cover;
  transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
}

.news-card:hover .news-img img { transform: scale(1.1); }

.news-body { 
  padding: 24px; 
  flex: 1; 
  display: flex; 
  flex-direction: column; 
  position: relative;
  z-index: 2;
}

.news-date { 
  font-size: 11px; 
  color: var(--accent); 
  font-weight: 800; 
  text-transform: uppercase; 
  margin-bottom: 12px; 
  letter-spacing: 1.5px;
  display: flex;
  align-items: center;
  gap: 6px;
}
.news-date::before {
  content: '';
  width: 12px;
  height: 2px;
  background: var(--accent);
  border-radius: 2px;
}

.news-title { 
  font-size: 18px; 
  font-weight: 800; 
  color: #fff; 
  margin-bottom: 12px; 
  line-height: 1.4; 
  display: -webkit-box; 
  -webkit-line-clamp: 2; 
  -webkit-box-orient: vertical; 
  overflow: hidden;
  transition: color 0.3s;
}

.news-card:hover .news-title { color: var(--accent); }

.news-desc { 
  font-size: 13.5px; 
  color: rgba(255,255,255,0.5); 
  line-height: 1.7; 
  display: -webkit-box; 
  -webkit-line-clamp: 3; 
  -webkit-box-orient: vertical; 
  overflow: hidden; 
  margin-bottom: 20px;
}

.news-footer {
  margin-top: auto;
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 13px;
  font-weight: 700;
  color: #fff;
  opacity: 0.8;
  transition: all 0.3s;
}

.news-card:hover .news-footer {
  opacity: 1;
  gap: 12px;
  color: var(--accent);
}

</style>

<script>
// ===== BANNER SWIPER =====
var bannerSwiper;
function loadBanners() {
  $.ajax({
    url: '<?= base_url('BannersGet') ?>',
    type: 'POST',
    dataType: 'json',
    success: function(response) {
      $('#swiper-inner').empty();
      if (!response || response.length === 0) {
        $('#swiper-inner').html('<div class="swiper-slide"><div class="skeleton skeleton-banner"></div></div>');
        return;
      }
      response.forEach(function(banner) {
        $('#swiper-inner').append(
          '<div class="swiper-slide swiper-slide-banner">' +
          '<img src="<?= base_url('img/banner/') ?>' + banner.gambar + '" alt="<?= $web['web_title'] ?>" loading="lazy">' +
          '</div>'
        );
      });
      if (bannerSwiper) { bannerSwiper.destroy(true,true); }
      bannerSwiper = new Swiper('#banner-swiper', {
        slidesPerView: 'auto',
        spaceBetween: 20,
        centeredSlides: true,
        loop: response.length > 2,
        autoplay: { delay: 4000, disableOnInteraction: false },
        pagination: { el: '#bannerPagination', clickable: true },
        navigation: { prevEl: '#bannerPrev', nextEl: '#bannerNext' },
      });
    },
    error: function() {}
  });
}



// ===== POPULAR GAMES (BENTO) =====
function loadPopularGames() {
  $.ajax({
    url: '<?= base_url('PopularGamesGet') ?>',
    type: 'POST',
    dataType: 'json',
    success: function(response) {
      $('#popular-cards-container').empty();
      if (!response || response.length === 0) return;

      response.forEach(function(game) {
        var dev = game.sub_nama || 'Top Up Sekarang';
        
        $('#popular-cards-container').append(
          '<div onclick="location.href=\'<?= base_url('order/') ?>' + game.slug + '\'" class="trending-card-new">' +
          '<div class="trending-img-box">' +
          '<img src="<?= base_url('img/games/') ?>' + game.gambar + '" alt="' + game.nama + '" loading="lazy">' +
          '</div>' +
          '<div class="trending-info-box">' +
          '<div class="trending-name-new">' + game.nama + '</div>' +
          '<div class="trending-dev-new">' + dev + '</div>' +
          '</div></div>'
        );
      });
      if (typeof initReveals === 'function') initReveals();
    },
    error: function() {}
  });
}

// ===== GAMES GRID =====
var allGames = [];
var groupedGames = {};
var categoriesOrdered = [];
var catHashMap = {};
var expandedGroups = {};

function loadGames() {
  $.ajax({
    url: '<?= base_url('GamesGet') ?>',
    type: 'POST',
    dataType: 'json',
    success: function(response) {
      allGames = response || [];
      groupGames();
      renderGroups('');
    },
    error: function() {}
  });
}

function groupGames() {
  groupedGames = {};
  categoriesOrdered = [];
  <?php foreach ($kategori as $k): ?>
    categoriesOrdered.push("<?= $k['nama'] ?>");
    catHashMap["<?= $k['nama'] ?>"] = "<?= md5($k['nama']) ?>";
  <?php endforeach; ?>

  allGames.forEach(function(game) {
    var cat = game.kategori || 'Lainnya';
    if (!groupedGames[cat]) groupedGames[cat] = [];
    groupedGames[cat].push(game);
  });
}

function renderGroups(searchTerm) {
  $('#grouped-games-container').empty();
  
  if (allGames.length === 0) return;
  
  categoriesOrdered.forEach(function(catName) {
    var games = groupedGames[catName] || [];
    
    if (searchTerm) {
      var st = searchTerm.toLowerCase();
      games = games.filter(g => g.nama.toLowerCase().includes(st) || (g.sub_nama && g.sub_nama.toLowerCase().includes(st)));
    }
    
    if (games.length === 0) return;
    
    var sectionId = 'cat-' + catHashMap[catName];
    
    var icon = 'fa-solid fa-tag';
    var lowerCat = catName.toLowerCase();
    if(lowerCat.includes('top up') || lowerCat.includes('game')) icon = 'fa-solid fa-gamepad';
    else if(lowerCat.includes('voucher')) icon = 'fa-solid fa-ticket';
    else if(lowerCat.includes('pulsa')) icon = 'fa-solid fa-mobile-screen-button';
    else if(lowerCat.includes('token') || lowerCat.includes('listrik')) icon = 'fa-solid fa-bolt';
    
    var html = '<div class="group-section" id="' + sectionId + '">';
    html += '<div class="group-header"><i class="' + icon + '"></i><span>' + catName + '</span></div>';
    
    html += '<div class="games-grid-multi stagger-reveal">';
    
    var limit = searchTerm ? games.length : 12; // Use 12 initially, show all on search
    var expanded = expandedGroups[catName] || false;
    if (expanded) limit = games.length;
    
    var toShow = games.slice(0, limit);
    
    toShow.forEach(function(game) {
      var lName = game.nama.toLowerCase();
      var flag = (lName.endsWith(' id') || lName.includes('indonesia')) ? ' 🇮🇩' : '';
      
      html += '<div onclick="location.href=\'<?= base_url('order/') ?>' + game.slug + '\'" class="new-game-card">';
      html +=   '<div class="new-game-card-img">';
      html +=     '<img src="<?= base_url('img/games/') ?>' + game.gambar + '" alt="'+game.nama+'" loading="lazy">';
      html +=   '</div>';
      html +=   '<div class="new-game-card-body">';
      html +=     '<div class="new-game-name">' + game.nama + flag + '</div>';
      if (game.sub_nama) {
        html +=   '<div class="new-game-sub">' + game.sub_nama + '</div>';
      }
      html +=   '</div>';
      html += '</div>';
    });
    
    html += '</div>'; // games-grid-multi closed
    
    if (!searchTerm && !expanded && games.length > limit) {
      html += '<button class="tampilkan-semua-btn" onclick="expandGroup(\''+catName+'\')">Tampilkan Semua ('+games.length+') <i class="fa fa-chevron-down"></i></button>';
    }
    
    html += '</div>'; // group-section closed
    
    $('#grouped-games-container').append(html);
  });
  if (typeof initReveals === 'function') initReveals();
}

function expandGroup(catName) {
  expandedGroups[catName] = true;
  var term = $('#game-search-input').val();
  renderGroups(term);
}

function scrollToCat(divId) {
  var target = $('#cat-' + divId);
  if (target.length) {
    $('html, body').animate({
      scrollTop: target.offset().top - 80
    }, 500);
  }
}

$(document).ready(function() {
  $('#game-search-input').on('keyup', function() {
    renderGroups($(this).val());
  });
});



// Revealed animations (IntersectionObserver)
function initReveals() {
  const revealElements = document.querySelectorAll('.reveal, .stagger-reveal');
  const revealFunc = entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('active');
      }
    });
  };
  const observer = new IntersectionObserver(revealFunc, { threshold: 0.1 });
  revealElements.forEach(el => observer.observe(el));
}

$(document).ready(function() {
  $('#game-search-input').on('keyup', function() {
    renderGroups($(this).val());
  });
});

// Init on ready
$(document).ready(function() {
    $(document).on('scroll', function() {
      var catNav = $('#category-tabs');
      if (catNav.length) {
        var stickyPos = 120; 
        if ($(window).scrollTop() > stickyPos) {
          catNav.addClass('stuck');
        } else {
          catNav.removeClass('stuck');
        }
      }
    });

    // Initial load
    loadBanners();
    loadPopularGames();
    loadGames();

    // Run reveals after a slight delay to catch initial elements
    setTimeout(initReveals, 100);
});
</script>

<?= $this->endSection() ?>