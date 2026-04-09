<!doctype html>
<html lang="en" class="dark">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="rgba(20, 22, 24, 1)">
    <base href="<?= base_url() ?>">
    
    <title><?= $web['web_title'] ?> - <?= $web['web_description'] ?></title>
    <meta name="description" content="<?= $web['web_description'] ?>">
    <meta name="keywords" content="<?= $web['web_keywords'] ?>">
    <meta name="author" content="<?= $web['web_author'] ?>">
    <link rel="icon" href="<?= base_url('img/web/' . $web['web_icon']) ?>">
    
    <!-- CSS -->
    <link rel="stylesheet" href="<?= base_url('css/main.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/sweetalert2.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/toastify.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('new/assets/css/swiper.min.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <link rel="stylesheet" href="<?= base_url('css/datatable.css') ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- JS -->
    <script src="<?= base_url('js/swiper-bundle.min.js') ?>"></script>
    <script src="<?= base_url('js/main.min.js') ?>"></script>
    <script src="<?= base_url('js/sweetalert2.all.min.js') ?>"></script>
    <script src="<?= base_url('new/assets/libs/jquery/dist/jquery.min.js') ?>"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script src="<?= base_url('js/jquery.dataTables.min.js') ?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>
        
    <style>
    :root {
      --accent: #d4af37; /* Champagne Gold */
      --accent-dim: rgba(212, 175, 55, 0.1);
      --accent2: #f3cf8b;
      --text-color: #ffffff;
      --nav-bg: rgba(13, 15, 17, 0.95);
      --sub-nav-bg: #141618;
      --body-bg: #070809;
      --card-bg: #1a1c1e;
      --card-bg2: #141618;
      --border-color: rgba(255, 255, 255, 0.06);
    }

    * { box-sizing: border-box; }

    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      color: #fff;
      background-color: var(--body-bg);
      margin: 0;
    }

    /* ===== NAVBAR ===== */
    .navbar-top {
      background-color: var(--nav-bg);
      border: 1px solid var(--border-color);
      position: fixed;
      top: 12px; left: 16px; right: 16px;
      margin: 0 auto;
      max-width: 1280px;
      z-index: 1000;
      height: 64px;
      display: flex;
      border-radius: 18px;
      align-items: center;
      transition: all 0.3s ease;
      box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    }
    .navbar-top-inner {
      width: 100%;
      height: 100%;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0 20px;
    }
    .navbar-top.scrolled {
      top: 0; left: 0; right: 0;
      border-radius: 0; border-width: 0 0 1px 0;
      background: rgba(7, 8, 9, 0.98);
    }
    @media (max-width: 768px) {
      .navbar-top { 
        top: 0; left: 0; right: 0; 
        border-radius: 0; 
        border-width: 0 0 1px 0; 
        height: 64px; 
        background: #111111;
        box-shadow: 0 4px 20px rgba(0,0,0,0.5);
      }
      .navbar-top-inner {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        padding: 0 16px;
        gap: 0;
      }
      #sidebar-toggle {
        display: flex !important;
        align-items: center;
        justify-content: center;
        width: 44px; height: 44px;
        background: #1e2022 !important;
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 12px;
        padding: 0 !important;
        color: #fff;
        font-size: 18px;
        cursor: pointer;
        transition: all 0.2s;
      }
      #sidebar-toggle:active { transform: scale(0.95); background: #2a2d30 !important; }
      
      .navbar-logo {
        margin-left: 14px;
        display: flex;
        align-items: center;
      }
      .navbar-logo img { height: 26px; }
      
      .navbar-search { display: none !important; }
      
      .mobile-search-btn {
        display: flex !important;
        align-items: center;
        justify-content: center;
        width: 44px; height: 44px;
        background: transparent;
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 12px;
        color: rgba(255,255,255,0.8);
        font-size: 17px;
        margin-left: auto;
        cursor: pointer;
        transition: all 0.2s;
      }
      .mobile-search-btn:active { transform: scale(0.95); border-color: var(--accent); color: var(--accent); }
      
      .navbar-search.mobile-active {
        display: flex !important;
        position: absolute;
        top: 0; left: 0; right: 0;
        width: 100%; height: 64px;
        background: #111111;
        z-index: 1100;
        padding: 0 16px;
        align-items: center;
        margin: 0;
        max-width: none;
        animation: fadeInDown 0.2s ease;
      }
      .navbar-search.mobile-active input {
        border-radius: 12px;
        background: #1e2022;
        padding: 10px 45px 10px 42px;
        border-color: rgba(255,255,255,0.1);
      }
      .navbar-search.mobile-active .navbar-search-icon i {
        left: 30px !important;
      }
      .navbar-search.mobile-active #searchResults {
        position: absolute;
        top: 64px;
        left: 0; right: 0;
        width: 100%;
        max-width: none;
        border-radius: 0 0 12px 12px;
        border-width: 1px 0 0 0;
      }
      @keyframes fadeInDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
      }
    }
    .navbar-logo img, 
    .footer-brand-logo img,
    .sidebar-header img,
    .footer-col a img {
      image-rendering: -webkit-optimize-contrast;
      image-rendering: crisp-edges;
    }
    .navbar-logo img {
      height: 48px;
      display: block;
    }
    .navbar-search {
      position: relative;
      flex: 1;
      max-width: 440px;
      margin: 0 40px;
    }
    .navbar-search input {
      width: 100%;
      background: rgba(255,255,255,0.03);
      border: 1px solid rgba(255,255,255,0.06);
      border-radius: 12px;
      color: #fff;
      font-size: 13px;
      padding: 10px 14px 10px 42px;
      outline: none;
      font-family: inherit;
      transition: all 0.2s;
    }
    .navbar-search input:focus {
      background: rgba(255,255,255,0.05);
      border-color: var(--accent);
      box-shadow: 0 0 15px rgba(212, 175, 55, 0.1);
    }
    .navbar-links {
      display: flex;
      align-items: center;
      gap: 24px;
    }
    @media (max-width: 1024px) { .navbar-links { display: none; } }
    .nav-text-link {
      color: rgba(255,255,255,0.6);
      font-size: 13px;
      font-weight: 600;
      text-decoration: none;
      transition: color 0.2s, transform 0.2s;
      display: flex;
      align-items: center;
      gap: 6px;
    }
    .nav-text-link:hover { color: var(--accent); transform: translateY(-1px); }
    
    .nav-dropdown {
      position: relative;
      display: inline-block;
    }
    .nav-dropdown-menu {
      display: none;
      position: absolute;
      left: -20px;
      top: 100%;
      margin-top: 14px;
      background: #1a1c1e;
      border: 1px solid rgba(255,255,255,0.08);
      border-radius: 12px;
      min-width: 220px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.4);
      z-index: 200;
      overflow: hidden;
      padding: 8px;
    }
    .nav-dropdown:hover .nav-dropdown-menu { display: block; }
    .nav-dropdown-menu::before {
      content: '';
      position: absolute;
      top: -20px;
      left: 0;
      width: 100%;
      height: 20px;
      background: transparent;
    }
    .nav-dropdown-menu a {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 10px 14px;
      font-size: 13px;
      color: rgba(255,255,255,0.7);
      text-decoration: none;
      transition: all 0.2s;
      border-radius: 8px;
    }
    .nav-dropdown-menu a i { width: 16px; text-align: center; opacity: 0.8; }
    .nav-dropdown-menu a:hover { background: rgba(255,255,255,0.04); color: #fff; }
    .btn-masuk {
      background: transparent;
      border: 1px solid var(--border-color);
      color: #fff;
      border-radius: 8px;
      padding: 8px 16px;
      font-size: 13px;
      font-family: 'Plus Jakarta Sans', sans-serif;
      cursor: pointer;
      white-space: nowrap;
      text-decoration: none;
      transition: all 0.2s ease;
    }
    .btn-masuk:hover {
      background: rgba(255,255,255,0.05);
      border-color: rgba(255,255,255,0.2);
    }
    .btn-daftar {
      background: var(--accent);
      border: none;
      color: #fff;
      border-radius: 8px;
      padding: 8px 16px;
      font-size: 13px;
      font-family: 'Plus Jakarta Sans', sans-serif;
      cursor: pointer;
      white-space: nowrap;
      text-decoration: none;
      transition: all 0.2s ease;
    }
    .btn-daftar:hover { 
      transform: translateY(-1px);
      box-shadow: 0 4px 12px var(--accent-dim);
    }
    .btn-user {
      background: #1a1c1e;
      border: 1px solid var(--border-color);
      color: #fff;
      border-radius: 8px;
      padding: 8px 12px;
      font-size: 13px;
      font-family: 'Plus Jakarta Sans', sans-serif;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 6px;
      text-decoration: none;
    }

    /* ===== SECTION HEADERS ===== */
    .section-title {
      display: flex;
      align-items: center;
      gap: 10px;
      margin: 24px 0 16px;
      padding: 0 16px;
    }
    .section-title i {
      font-size: 18px;
      color: var(--accent);
      filter: drop-shadow(0 0 8px var(--accent-dim));
    }
    .section-title span {
      font-size: 15px;
      font-weight: 800;
      color: #fff;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    /* ===== CATEGORY TABS ===== */
    .tabs-wrap {
      display: flex;
      gap: 10px;
      overflow-x: auto;
      padding: 4px 16px 16px;
      scrollbar-width: none;
    }
    .tabs-wrap::-webkit-scrollbar { display: none; }
    .tab-item {
      flex-shrink: 0;
      padding: 10px 20px;
      background: #141618;
      border: 1px solid var(--border-color);
      border-radius: 50px;
      color: rgba(255,255,255,0.6);
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s ease;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .tab-item:hover {
      border-color: rgba(255,255,255,0.2);
      color: #fff;
    }
    .tab-item.active {
      background: var(--accent);
      border-color: var(--accent);
      color: #fff;
      box-shadow: 0 4px 15px var(--accent-dim);
    }

    /* ===== CONTENT ===== */
    .content {
      margin-top: 90px;
      width: 100%;
      padding-bottom: 80px;
    }
    .main-container {
      max-width: 1280px;
      margin: 0 auto;
      padding: 0 16px;
    }

    /* ===== UTILITIES ===== */
    .x-bg-g { background: linear-gradient(to right, #FF3131, #FF914D); }
    .x-btn-g { background-image: linear-gradient(to right, #FF3131, #FF914D); }
    .x-color-g {
      background: linear-gradient(to right, #FF3131, #FF914D);
      -webkit-background-clip: text;
      background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    .x-border { border-color: var(--accent); }

    .bg-murky-300 { background-color: rgb(157 165 171); }
    .bg-murky-600 { background-color: rgb(74 81 87); }
    .bg-murky-700 { background-color: rgb(61 67 72); }
    .bg-murky-800 { background-color: rgb(52 55 59); }
    .bg-murky-900 { background-color: rgba(20, 22, 24, 1); }
    .bg-transparent { background-color: transparent; }
    .border-murky-600 { border-color: rgb(74 81 87); }
    .border-murky-800 { border-color: rgb(52 55 59); }
    .border-murky-800\/75 { border-color: rgba(52,55,59,.75); }

    /* Progress steps */
    .progress-container { width:300px; background:#2d2d2d; padding:20px; border-radius:10px; color:#fff; }
    .progress-step { display:flex; align-items:center; margin-bottom:20px; }
    .progress-step:last-child { margin-bottom:0; }
    .step-icon { width:20px; height:20px; border-radius:50%; display:flex; justify-content:center; align-items:center; margin-right:10px; }
    .step-icon.completed { background-color:#4CAF50; }
    .step-icon.in-progress { background-color:#FF9800; }
    .step-icon.pending { background-color:#333; }
    .step-icon.expired { background-color:#cf2020; }
    .step-text { font-size:16px; }
    .step-text .subtext { font-size:12px; color:#bbb; }

    .bg-title-product {
      background-color: rgb(52 55 59);
      color: #fff;
      background-image: url('public/img/card/bg-title-product.svg');
      background-repeat: repeat-x;
      background-position: top;
      background-size: clamp(60em,100rem,100em) auto,cover;
    }
    .lazy-image { filter:blur(10px); transition:filter 0.5s ease-in-out; }
    .lazy-image.loaded { filter:blur(0); }

    /* Search Results */
    #searchResults {
      display:none;
      position:fixed;
      top: 50px;
      left: 0; right: 0;
      max-width: 700px;
      margin: 0 auto;
      z-index:999;
      overflow:auto;
      background:rgba(20,22,24,0.98);
      border: 1px solid rgba(255,255,255,0.1);
      border-radius: 8px;
      box-shadow:0 8px 30px rgba(0,0,0,0.4);
      max-height: 400px;
    }
    .search-result a { display:flex; align-items:center; padding:10px; border-bottom:1px solid rgba(255,255,255,0.07); text-decoration:none; }
    .search-result a:hover { background: rgba(255,255,255,0.05); }
    .result-image { max-width:60px; height:44px; margin-right:10px; border-radius:6px; object-fit:cover; }
    .result-name { margin:0; margin-left:5px; }

    /* Modal */
    #backdrop { backdrop-filter:blur(8px); }
    #static-modal { position:fixed; top:50%; left:50%; transform:translate(-50%,-50%); align-items:center; justify-content:center; }

    /* Invoice */
    .img-games-invoice img { height:80%; width:80%; border-radius:12px; }
    .select-check { border-top-left-radius:12px; border-bottom-right-radius:6px; }
    .custom-input {
      background-color:#2a2d30;
      color:#fff;
      font-size:14px;
      border-radius:8px;
      padding:8px 12px;
      border:1px solid rgba(255,255,255,0.08)!important;
      outline:none!important;
    }
    .custom-input:focus {
      background-color:#2a2d30;
      border-color: var(--accent)!important;
      outline:none!important;
      box-shadow:none;
    }
    .text-ellipsis { max-width:30px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }

    /* Waves */
    .waves { position:relative; width:100%; height:15vh; margin-bottom:-7px; min-height:100px; max-height:150px; }
    .parallax>use { animation:move-forever 25s cubic-bezier(.55,.5,.45,.5) infinite; }
    .parallax>use:nth-child(1) { animation-delay:-2s; animation-duration:7s; }
    .parallax>use:nth-child(2) { animation-delay:-3s; animation-duration:10s; }
    .parallax>use:nth-child(3) { animation-delay:-4s; animation-duration:13s; }
    .parallax>use:nth-child(4) { animation-delay:-5s; animation-duration:20s; }
    @keyframes move-forever {
      0%  { transform:translate3d(-90px,0,0); }
      100%{ transform:translate3d(85px,0,0); }
    }
    @media (max-width:768px) {
      .waves { height:40px; min-height:40px; }
    }

    /* ===== FOOTER ===== */
    .footer-brand {
      background-image: url('<?= base_url('img/web/' . (!empty($web['footer_banner']) ? $web['footer_banner'] : 'footer_banner_gold.png')) ?>');
      background-size: cover;
      background-position: center;
      position: relative;
      overflow: hidden;
      padding: 100px 20px;
      text-align: center;
      border-top: 1px solid rgba(200, 169, 110, 0.3);
      border-bottom: 1px solid rgba(200, 169, 110, 0.3);
    }
    .footer-brand::before {
      content: '';
      position: absolute;
      inset: 0;
      background: radial-gradient(circle at center, transparent 0%, rgba(0,0,0,0.6) 100%);
    }
    .footer-brand-logo {
      position: relative;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 15px;
      transition: transform 0.3s ease;
    }
    .footer-brand-logo:hover {
      transform: scale(1.05);
    }
    .footer-brand-logo img {
      height: 60px;
      filter: drop-shadow(0 0 10px rgba(200, 169, 110, 0.5));
      image-rendering: -webkit-optimize-contrast;
      image-rendering: crisp-edges;
    }
    .footer-brand-logo .brand-name {
      font-size: 2.2rem;
      font-weight: 800;
      color: var(--accent);
      text-transform: uppercase;
      letter-spacing: 2px;
      text-shadow: 0 0 20px rgba(212, 175, 55, 0.3);
      font-family: inherit;
    }
    /* ===== FOOTER ===== */
    .footer-main {
      background-color: #070809;
      border-top: 1px solid var(--border-color);
      padding: 80px 0 0;
      position: relative;
      z-index: 2;
    }
    .footer-main-inner {
      max-width: 1280px;
      margin: 0 auto;
      padding: 0 24px;
      display: grid;
      grid-template-columns: 2fr 1fr 1fr 1fr;
      gap: 40px;
    }
    @media (max-width: 991px) {
      .footer-main-inner { grid-template-columns: 1.5fr 1fr 1fr; gap: 30px; }
    }
    @media (max-width: 767px) {
      .footer-main-inner { grid-template-columns: 1fr; gap: 40px; }
    }
    .footer-col h4 {
      font-size: 14px;
      font-weight: 700;
      color: #fff;
      margin-bottom: 20px;
      text-transform: uppercase;
      letter-spacing: 1px;
    }
    .footer-col p {
      font-size: 13px;
      color: rgba(255,255,255,0.5);
      line-height: 1.8;
      margin-bottom: 20px;
    }
    .footer-col ul { list-style: none; padding: 0; margin: 0; }
    .footer-col ul li { margin-bottom: 12px; }
    .footer-col ul li a {
      font-size: 13px;
      color: rgba(255,255,255,0.6);
      text-decoration: none;
      transition: all 0.2s ease;
    }
    .footer-col ul li a:hover { color: var(--accent); padding-left: 5px; }

    .footer-payment {
      margin-top: 60px;
      padding: 40px 0;
      border-top: 1px solid var(--border-color);
      text-align: center;
    }
    .footer-payment h5 {
      font-size: 13px;
      font-weight: 700;
      color: rgba(255,255,255,0.4);
      text-transform: uppercase;
      margin-bottom: 30px;
      letter-spacing: 2px;
    }
    .payment-grid {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 15px; /* Tighter gap for many icons */
      max-width: 1100px;
      margin: 0 auto;
      padding: 0 20px;
    }
    .payment-icon-box {
      background: rgba(255,255,255,0.03);
      border-radius: 8px;
      padding: 8px 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.3s ease;
      filter: grayscale(1);
      opacity: 0.5;
    }
    .payment-icon-box:hover {
      background: rgba(255,255,255,0.08);
      filter: grayscale(0);
      opacity: 1;
      transform: translateY(-2px);
    }
    .payment-icon-box img { 
      height: 20px; /* Smaller height for large volume of icons */
      max-width: 60px;
      object-fit: contain; 
    }


    .footer-bottom {
      background: #050607;
      padding: 30px;
      text-align: center;
      border-top: 1px solid var(--border-color);
    }
    .footer-bottom p {
      font-size: 12px;
      color: rgba(255,255,255,0.4);
      margin: 0;
    }

    /* ===== MOBILE BOTTOM NAV ===== */
    .mobile-nav {
      display: none;
      position: fixed;
      bottom: 0; left: 0; right: 0;
      background: #141618;
      border-top: 1px solid rgba(255,255,255,0.07);
      z-index: 100;
      padding: 6px 0;
    }
    @media (max-width: 768px) {
      .btn-masuk, .btn-daftar, .btn-user { display: none !important; }
    }
    @media (max-width: 767px) {
      .mobile-nav { display: flex; }
    }
    .mobile-nav a {
      flex: 1;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 2px;
      color: rgba(255,255,255,0.5);
      text-decoration: none;
      font-size: 10px;
      padding: 4px 0;
      transition: color 0.2s;
    }
    .mobile-nav a.active, .mobile-nav a:hover { color: var(--accent); }
    .mobile-nav a i { font-size: 18px; }

    /* Dropdown user */
    .user-dropdown {
      position: relative;
      display: inline-block;
    }
    .user-dropdown-menu {
      display: none;
      position: absolute;
      right: 0;
      top: 100%;
      margin-top: 8px;
      background: #1e2022;
      border: 1px solid rgba(255,255,255,0.08);
      border-radius: 10px;
      min-width: 200px;
      box-shadow: 0 8px 30px rgba(0,0,0,0.4);
      z-index: 200;
      overflow: hidden;
    }
    .user-dropdown:hover .user-dropdown-menu,
    .user-dropdown.open .user-dropdown-menu {
      display: block;
    }
    .user-dropdown-menu a {
      display: block;
      padding: 10px 16px;
      font-size: 13px;
      color: rgba(255,255,255,0.7);
      text-decoration: none;
      transition: background 0.15s, color 0.15s;
    }
    .user-dropdown-menu a:hover { background: rgba(255,255,255,0.06); color: #fff; }
    .user-dropdown-menu .divider { border-top: 1px solid rgba(255,255,255,0.07); }

    /* Mobile sidebar */
    #mobile-sidebar {
      position: fixed;
      top: 0; left: 0;
      width: 260px; height: 100vh;
      background: #141618;
      z-index: 300;
      transform: translateX(-100%);
      transition: transform 0.3s ease;
      overflow-y: auto;
      border-right: 1px solid rgba(255,255,255,0.07);
    }
    #mobile-sidebar.open { transform: translateX(0); }
    #sidebar-overlay {
      display: none;
      position: fixed; inset: 0;
      background: rgba(0,0,0,0.6);
      z-index: 299;
    }
    #sidebar-overlay.open { display: block; }
    .sidebar-header {
      padding: 16px;
      border-bottom: 1px solid rgba(255,255,255,0.07);
      display: flex; align-items: center; justify-content: space-between;
    }
    .sidebar-nav a {
      display: flex; align-items: center; gap: 10px;
      padding: 12px 16px;
      font-size: 14px;
      color: rgba(255,255,255,0.65);
      text-decoration: none;
      transition: background 0.15s, color 0.15s;
      border-left: 3px solid transparent;
    }
    .sidebar-nav a:hover, .sidebar-nav a.active {
      background: rgba(255,255,255,0.04);
      color: #fff;
      border-left-color: var(--accent);
    }
    .sidebar-section { padding: 10px 16px 4px; font-size: 11px; font-weight: 700; color: rgba(255,255,255,0.3); text-transform: uppercase; letter-spacing: 0.8px; }

    /* ===== 3D BACKGROUND DESIGN ===== */
    /* ===== PREMIUM 3D AURA BACKGROUND ===== */
    .bg-3d-scene {
      position: fixed;
      top: 0; left: 0; width: 100%; height: 100%;
      background: #0d0f11;
      overflow: hidden;
      z-index: -2;
      perspective: 2000px; /* Increased perspective for better depth */
    }

    /* Ultra-Smooth Mesh Gradient */
    /* Lightweight Static Background with Premium Glows */
    .bg-main-static {
      position: fixed;
      inset: 0;
      background: #070809;
      z-index: -2;
      overflow: hidden;
    }
    .bg-main-static::before,
    .bg-main-static::after {
      content: '';
      position: absolute;
      width: 100vw;
      height: 100vh;
      border-radius: 50%;
      filter: blur(150px);
      opacity: 0.2;
      z-index: -1;
      pointer-events: none;
    }
    .bg-main-static::before {
      top: -30%;
      left: -20%;
      background: radial-gradient(circle, rgba(67, 97, 238, 0.4) 0%, transparent 70%);
      animation: ambient-glow-1 25s infinite alternate ease-in-out;
    }
    .bg-main-static::after {
      bottom: -30%;
      right: -20%;
      background: radial-gradient(circle, rgba(114, 9, 183, 0.35) 0%, transparent 70%);
      animation: ambient-glow-2 30s infinite alternate ease-in-out;
    }

    @keyframes ambient-glow-1 {
      0% { transform: translate(0, 0) scale(1); }
      100% { transform: translate(10%, 15%) scale(1.2); }
    }
    @keyframes ambient-glow-2 {
      0% { transform: translate(0, 0) scale(1.2); }
      100% { transform: translate(-15%, -10%) scale(1); }
    }
    
    /* ===== ANIMATIONS ===== */
    .reveal { opacity: 0; transform: translateY(30px); transition: all 0.8s cubic-bezier(0.2, 0.8, 0.2, 1); }
    .reveal.active { opacity: 1; transform: translateY(0); }
    
    .stagger-reveal > * { opacity: 0; transform: translateY(20px); transition: all 0.6s cubic-bezier(0.2, 0.8, 0.2, 1); }
    .stagger-reveal.active > * { opacity: 1; transform: translateY(0); }
    /* Delay children */
    .stagger-reveal.active > *:nth-child(1) { transition-delay: 0.1s; }
    .stagger-reveal.active > *:nth-child(2) { transition-delay: 0.2s; }
    .stagger-reveal.active > *:nth-child(3) { transition-delay: 0.3s; }
    .stagger-reveal.active > *:nth-child(4) { transition-delay: 0.4s; }
    .stagger-reveal.active > *:nth-child(5) { transition-delay: 0.5s; }
    .stagger-reveal.active > *:nth-child(6) { transition-delay: 0.6s; }
    </style>
    
  </head>
  <body style="background-color: transparent;">

    <!-- Lightweight Static Background -->
    <div class="bg-main-static"></div>

    <!-- ===== TOP NAVBAR ===== -->
    <nav class="navbar-top">
      <div class="navbar-top-inner">
        <!-- Hamburger (mobile) -->
        <button id="sidebar-toggle" class="btn-masuk" style="padding:6px 10px; display:none;" aria-label="Menu">
          <i class="fa fa-bars"></i>
        </button>
        
        <!-- Logo -->
        <a href="<?= base_url() ?>" class="navbar-logo">
          <img src="<?= base_url('img/web/' . $web['web_logo']) ?>" alt="<?= $web['web_title'] ?>">
        </a>

        <!-- Search -->
        <div class="navbar-search" id="searchBox">
          <span class="navbar-search-icon"><i class="fa fa-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: rgba(255,255,255,0.3);"></i></span>
          <input type="text" id="searchInput" placeholder="Cari game...">
          <div id="searchResults"></div>
        </div>

        <button class="mobile-search-btn" id="mobileSearchOpen" style="display:none;">
          <i class="ti ti-search"></i>
        </button>

        <!-- Links (right) -->
        <div class="navbar-links">
          <a href="<?= base_url() ?>" class="nav-text-link" style="gap:6px;">
            <i class="ti ti-device-gamepad-2" style="font-size:18px; opacity:0.8;"></i> Produk
          </a>
          <div class="nav-dropdown">
            <a href="<?= base_url('kalkulator') ?>" class="nav-text-link" style="gap:6px;">
              <i class="ti ti-calculator" style="font-size:18px; opacity:0.8;"></i> <?= !empty($web['menu_kalkulator_title']) ? $web['menu_kalkulator_title'] : 'Kalkulator' ?> <i class="ti ti-chevron-down" style="font-size:12px; margin-left:2px; opacity:0.7;"></i>
            </a>
            <div class="nav-dropdown-menu">
              <a href="<?= base_url('kalkulator/winrate') ?>">
                <i class="ti ti-percentage"></i> Kalkulator Winrate
              </a>
              <a href="<?= base_url('kalkulator/magic-wheel') ?>">
                <i class="ti ti-wand"></i> Kalkulator Magic Wheel
              </a>
              <a href="<?= base_url('kalkulator/zodiac') ?>">
                <i class="ti ti-stars"></i> Kalkulator Zodiac
              </a>
            </div>
          </div>
          <a href="<?= base_url('bantuan') ?>" class="nav-text-link" style="gap:6px;">
            <i class="ti ti-help-circle" style="font-size:18px; opacity:0.8;"></i> <?= !empty($web['menu_bantuan_title']) ? $web['menu_bantuan_title'] : 'Bantuan' ?>
          </a>
          <a href="<?= base_url('news') ?>" class="nav-text-link" style="gap:6px;">
            <i class="ti ti-news" style="font-size:18px; opacity:0.8;"></i> <?= !empty($web['menu_berita_title']) ? $web['menu_berita_title'] : 'Berita' ?>
          </a>
          <a href="<?= base_url('cari-pesanan') ?>" class="nav-text-link" style="gap:6px;">
            <i class="ti ti-receipt" style="font-size:18px; opacity:0.8;"></i> Cek Transaksi
          </a>
          
          <?php if ($userLogin): ?>
            <div class="user-dropdown">
              <button class="btn-user" id="userMenuBtn">
                <i class="fa fa-user-circle"></i>
                <span style="font-size:12px;max-width:100px;overflow:hidden;white-space:nowrap;text-overflow:ellipsis;"><?= $user['username'] ?></span>
              </button>
              <div class="user-dropdown-menu" id="userDropdown">
                <div style="padding:12px 16px; border-bottom:1px solid rgba(255,255,255,0.07);">
                  <div style="font-size:12px;color:rgba(255,255,255,0.4);">Masuk sebagai</div>
                  <div style="font-size:14px;font-weight:600;"><?= $user['username'] ?></div>
                  <div style="font-size:13px;color:#FF914D;margin-top:4px;"><?= 'Rp ' . number_format($user['balance'], 0, ',', '.') ?></div>
                </div>
                <a href="<?= base_url('dashboard') ?>"><i class="fa fa-th-large" style="width:16px;"></i> Dashboard</a>
                <?php if ($user['role'] === 'admin' || $user['role'] === 'Admin'): ?>
                <a href="<?= base_url('admin/dashboard') ?>"><i class="fa-solid fa-lock" style="width:16px;"></i> Admin Panel</a>
                <?php endif; ?>
                <a href="<?= base_url('logout') ?>" style="color:#FF3131;"><i class="fa fa-sign-out-alt" style="width:16px;"></i> Keluar</a>
              </div>
            </div>
          <?php else: ?>
            <a href="<?= base_url('masuk') ?>" class="btn-masuk">Masuk</a>
          <?php endif; ?>
        </div>
      </div>

    </nav>



    <!-- ===== MOBILE SIDEBAR ===== -->
    <div id="sidebar-overlay"></div>
    <aside id="mobile-sidebar">
      <div class="sidebar-header">
        <img src="<?= base_url('img/web/' . $web['web_logo']) ?>" alt="<?= $web['web_title'] ?>" style="height:36px;">
        <button id="sidebar-close" style="background:none;border:none;color:rgba(255,255,255,0.5);font-size:18px;cursor:pointer;">
          <i class="fa fa-times"></i>
        </button>
      </div>
      <nav class="sidebar-nav">
        <div class="sidebar-section">Menu</div>
        <a href="<?= base_url() ?>"><i class="ti ti-smart-home"></i> Beranda</a>
        <a href="<?= base_url('cari-pesanan') ?>"><i class="ti ti-search"></i> Cari Transaksi</a>
        <a href="#"><i class="ti ti-trophy"></i> Leaderboard</a>
        <a href="<?= base_url('news') ?>"><i class="ti ti-news"></i> Artikel & Berita</a>
        <a href="<?= base_url('kalkulator') ?>"><i class="ti ti-calculator"></i> Kalkulator</a>
        <a href="<?= base_url('service') ?>"><i class="ti ti-list-details"></i> Daftar Layanan</a>
        <a href="<?= base_url('reseller') ?>"><i class="ti ti-users"></i> Program Reseller</a>
        <a href="<?= base_url('kontak') ?>"><i class="ti ti-headset"></i> Hubungi Kami</a>
        <?php if ($userLogin): ?>
          <div class="sidebar-section">Akun</div>
          <a href="<?= base_url('dashboard') ?>"><i class="fa fa-th-large"></i> Dashboard</a>
          <?php if ($user['role'] === 'admin' || $user['role'] === 'Admin'): ?>
          <a href="<?= base_url('admin/dashboard') ?>"><i class="fa-solid fa-lock"></i> Admin Panel</a>
          <?php endif; ?>
          <a href="<?= base_url('dashboard/history') ?>"><i class="fa fa-history"></i> Transaksi</a>
          <a href="<?= base_url('dashboard/topup') ?>"><i class="fa fa-wallet"></i> Topup Saldo</a>
          <a href="<?= base_url('dashboard/akun') ?>"><i class="fa fa-cog"></i> Pengaturan</a>
          <a href="<?= base_url('logout') ?>" style="color:#FF6B6B;"><i class="fa fa-sign-out-alt"></i> Keluar</a>
        <?php else: ?>
          <div class="sidebar-section">Akun</div>
          <a href="<?= base_url('masuk') ?>"><i class="fa fa-sign-in-alt"></i> Masuk</a>
          <a href="<?= base_url('daftar') ?>"><i class="fa fa-user-plus"></i> Daftar</a>
        <?php endif; ?>
      </nav>
    </aside>

    <!-- ===== CONTENT ===== -->
    <div class="content">
      <?= $this->renderSection('content') ?>
    </div>

    <!-- ===== FOOTER BRAND SECTION ===== -->
    <div class="footer-brand">
      <a href="<?= base_url() ?>" class="footer-brand-logo">
        <?php if (!empty($web['footer_logo'])) : ?>
            <img src="<?= base_url('img/web/' . $web['footer_logo']) ?>" alt="<?= $web['web_title'] ?>" style="height:100px;">
        <?php else: ?>
            <img src="<?= base_url('img/web/' . $web['web_logo']) ?>" alt="<?= $web['web_title'] ?>" style="height: 60px;">
            <span class="brand-name"><?= $web['web_title'] ?></span>
        <?php endif; ?>
      </a>
    </div>

    <!-- ===== FOOTER ===== -->
    <footer class="footer-main">
      <div class="footer-main-inner">
        <!-- Brand col -->
        <div class="footer-col">
          <a href="<?= base_url() ?>">
            <img src="<?= base_url('img/web/' . $web['web_logo']) ?>" alt="<?= $web['web_title'] ?>" style="height:40px; margin-bottom: 20px;">
          </a>
          <p><?= !empty($web['footer_description']) ? $web['footer_description'] : 'No #1 supplier top up game & voucher terlaris, murah, aman legal 100% buka 24 Jam dengan payment terlengkap Indonesia' ?></p>
          <div class="footer-socials" style="display:flex; gap:10px; margin-top:15px;">
            <a href="https://www.instagram.com/<?= $web['instagram'] ?>" style="color:rgba(255,255,255,0.5); font-size:18px;" target="_blank"><i class="fab fa-instagram"></i></a>
            <a href="https://www.tiktok.com/@<?= $web['tiktok'] ?>" style="color:rgba(255,255,255,0.5); font-size:18px;" target="_blank"><i class="fab fa-tiktok"></i></a>
          </div>
        </div>

        <!-- Peta situs -->
        <div class="footer-col">
          <h4>Peta Situs</h4>
          <ul>
            <li><a href="<?= base_url() ?>">Beranda</a></li>
            <li><a href="<?= base_url('cari-pesanan') ?>">Cari Transaksi</a></li>
            <li><a href="<?= base_url('kontak') ?>">Hubungi Kami</a></li>
          </ul>
        </div>

        <!-- Dukungan -->
        <div class="footer-col">
          <h4>Dukungan</h4>
          <ul>
            <li><a href="<?= base_url('reseller') ?>">Program Reseller</a></li>
            <li><a href="https://wa.me/<?= $web['whatsapp_cs'] ?>">Bantuan WhatsApp</a></li>
          </ul>
        </div>

        <!-- Legalitas -->
        <div class="footer-col" style="margin-right:0;">
          <h4>Legalitas</h4>
          <ul>
            <li><a href="<?= base_url('privacy-policy') ?>">Kebijakan Privasi</a></li>
            <li><a href="<?= base_url('terms-conditions') ?>">Syarat &amp; Ketentuan</a></li>
          </ul>
        </div>
      </div>

      <div class="footer-payment">
        <h5>Metode Pembayaran Terlengkap</h5>
        <div class="payment-grid">
          <?php 
          $metodeModel = new \App\Models\MetodePembayaranModel();
          $allMetode = $metodeModel->findAll();
          foreach($allMetode as $m): ?>
            <div class="payment-icon-box" title="<?= $m['nama'] ?>">
              <img src="<?= base_url('img/metode/' . $m['gambar']) ?>" alt="<?= $m['nama'] ?>">
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="footer-bottom">
        <p>&copy; <?= date('Y') ?> <?= $web['web_title'] ?>. All rights reserved. Managed by <?= $web['web_author'] ?> - Top Up Games Termurah #1 Indonesia.</p>
      </div>
    </footer>
    
    <!-- Modal popup -->
    <div id="backdrop" class="hidden fixed inset-0 bg-black bg-opacity-50 z-[60]"></div>
    <div id="static-modal" tabindex="-1" aria-hidden="true" class="hidden flex items-center z-[70] w-full max-h-full">
        <div class="relative p-4 w-full max-w-lg mx-auto">
            <div class="relative rounded-xl shadow-2xl" style="background:#1e2022;border:1px solid rgba(255,255,255,0.1);">
                <div class="flex items-center justify-between p-4 border-b" style="border-color:rgba(255,255,255,0.07);">
                    <h3 class="text-base font-semibold text-white">Pengumuman</h3>
                    <button type="button" id="close-static-modal" style="background:rgba(255,255,255,0.08);border:none;color:#fff;border-radius:6px;width:28px;height:28px;cursor:pointer;display:flex;align-items:center;justify-content:center;">
                        <i class="fa fa-times" style="font-size:12px;"></i>
                    </button>
                </div>
                <div>
                  <?php if (isset($popUp) && $popUp && isset($popUp['gambar'])) : ?>
                      <img src="<?= base_url('img/banner/' . $popUp['gambar']); ?>" alt="<?= $web['web_title'] ?>" style="width:100%;border-radius:0 0 4px 4px;" loading="lazy">
                      <?php if($popUp['tipe'] === 'popup') : ?>
                      <div class="p-4 text-sm text-white"><?= $popUp['pesan'] ?></div>
                      <?php endif; ?>
                  <?php endif; ?>
                </div>
                <div class="flex items-center p-4" style="border-top:1px solid rgba(255,255,255,0.07);">
                    <input id="remember" type="checkbox" value="" style="width:14px;height:14px;accent-color:#FF3131;cursor:pointer;">
                    <label for="remember" style="margin-left:8px;font-size:12px;color:rgba(255,255,255,0.6);cursor:pointer;">Jangan Tampilkan Lagi</label>
                </div>
            </div>
        </div>
    </div>


    <!-- Mobile Bottom Nav -->
    <nav class="mobile-nav">
      <a href="<?= base_url() ?>" class="active"><i class="ti ti-smart-home"></i><span>Beranda</span></a>
      <a href="<?= base_url('cari-pesanan') ?>"><i class="ti ti-search"></i><span>Cari Transaksi</span></a>
      <?php if ($userLogin): ?>
        <a href="<?= base_url('dashboard') ?>"><i class="ti ti-layout-dashboard"></i><span>Dashboard</span></a>
        <a href="<?= base_url('dashboard/topup') ?>"><i class="ti ti-wallet"></i><span>Topup</span></a>
        <a href="<?= base_url('logout') ?>"><i class="ti ti-logout"></i><span>Keluar</span></a>
      <?php else: ?>
        <a href="<?= base_url('masuk') ?>"><i class="ti ti-login"></i><span>Masuk</span></a>
        <a href="<?= base_url('daftar') ?>"><i class="ti ti-user-plus"></i><span>Daftar</span></a>
      <?php endif; ?>
    </nav>

<script>
  // Navbar scroll behavior
  window.addEventListener('scroll', function() {
    var nav = document.querySelector('.navbar-top');
    if (nav) {
      if (window.scrollY > 30) {
        nav.classList.add('scrolled');
      } else {
        nav.classList.remove('scrolled');
      }
    }
  });

  // Sidebar mobile
  var sidebarToggle = document.getElementById('sidebar-toggle');
  var sidebarClose = document.getElementById('sidebar-close');
  var sidebar = document.getElementById('mobile-sidebar');
  var overlay = document.getElementById('sidebar-overlay');

  function openSidebar() { sidebar.classList.add('open'); overlay.classList.add('open'); }
  function closeSidebar() { sidebar.classList.remove('open'); overlay.classList.remove('open'); }

  if (sidebarToggle) sidebarToggle.addEventListener('click', openSidebar);
  if (sidebarClose) sidebarClose.addEventListener('click', closeSidebar);
  if (overlay) overlay.addEventListener('click', closeSidebar);

  // Show sidebar toggle on mobile
  (function() {
    function checkWidth() {
      if (window.innerWidth < 768 && sidebarToggle) {
        sidebarToggle.style.display = 'flex';
        var mSearch = document.getElementById('mobileSearchOpen');
        if (mSearch) mSearch.style.display = 'flex';
      } else if (sidebarToggle) {
        sidebarToggle.style.display = 'none';
        var mSearch = document.getElementById('mobileSearchOpen');
        if (mSearch) mSearch.style.display = 'none';
      }
    }
    checkWidth();
    window.addEventListener('resize', checkWidth);
  })();

  // Mobile Search Logic
  var searchBox = document.getElementById('searchBox');
  var mSearchOpen = document.getElementById('mobileSearchOpen');
  var mSearchClose = document.getElementById('mobileSearchClose');
  var sInput = document.getElementById('searchInput');

  if (mSearchOpen && searchBox) {
    mSearchOpen.addEventListener('click', function() {
      searchBox.classList.toggle('mobile-active');
      if (searchBox.classList.contains('mobile-active')) {
        setTimeout(() => sInput.focus(), 200);
      } else {
        sInput.value = '';
        $('#searchResults').hide();
      }
    });

    // Close on click outside
    document.addEventListener('click', function(e) {
      if (!searchBox.contains(e.target) && !mSearchOpen.contains(e.target)) {
        searchBox.classList.remove('mobile-active');
        sInput.value = '';
        $('#searchResults').hide();
      }
    });
  }

  // User dropdown toggle
  var userMenuBtn = document.getElementById('userMenuBtn');
  var userDropdown = document.getElementById('userDropdown');
  if (userMenuBtn && userDropdown) {
    userMenuBtn.addEventListener('click', function(e) {
      e.stopPropagation();
      userDropdown.parentElement.classList.toggle('open');
    });
    document.addEventListener('click', function() {
      if (userDropdown) userDropdown.parentElement.classList.remove('open');
    });
  }

  // Initialization on DOM Load
  document.addEventListener("DOMContentLoaded", function() {
    // Reveal animations
    function initReveals() {
      const revealElements = document.querySelectorAll('.reveal, .stagger-reveal');
      const revealFunc = entries => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('active');
          }
        });
      };
      const observer = new IntersectionObserver(revealFunc, { threshold: 0.15 });
      revealElements.forEach(el => observer.observe(el));
    }
    
    // Call reveal init
    initReveals();

    // Lazy images
    const lazyImages = document.querySelectorAll('.lazy-image');
    const lazyLoad = target => {
      const io = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            const img = entry.target;
            const src = img.getAttribute('data-src');
            if (src) {
              img.setAttribute('src', src);
              img.classList.add('loaded');
            }
            observer.disconnect();
          }
        });
      });
      io.observe(target);
    };
    lazyImages.forEach(lazyLoad);
  });

  // Modal
  document.addEventListener("DOMContentLoaded", function() {
    var modal = document.getElementById("static-modal");
    if (!modal) return; // Exit if modal doesn't exist on page
    
    var backdrop = document.getElementById("backdrop");
    var closeButton = document.getElementById("close-static-modal");
    var rememberCheckbox = document.getElementById("remember");
    var bodyElement = document.body;

    function showModal() { 
      if(modal) {
        modal.classList.remove("hidden");
        modal.style.display = 'flex';
      }
      if(backdrop) {
        backdrop.classList.remove("hidden");
        backdrop.style.display = 'block';
      }
      bodyElement.style.overflow = "hidden"; 
    }
    
    function hideModal() { 
      if(modal) {
        modal.classList.add("hidden");
        modal.style.display = 'none';
      }
      if(backdrop) {
        backdrop.classList.add("hidden");
        backdrop.style.display = 'none';
      }
      bodyElement.style.overflow = "auto"; 
    }
    
    function getLocalStorage(key) { return localStorage.getItem(key); }
    function setLocalStorage(key, value) { localStorage.setItem(key, value); }

    var popUpData = <?= json_encode($popUp ?? null); ?>;
    if (popUpData) {
      if (!getLocalStorage("hideModal") || getLocalStorage("hideModal") === "false") { 
        showModal(); 
      }
      if (closeButton) {
        closeButton.addEventListener("click", function() {
          if (rememberCheckbox && rememberCheckbox.checked) { 
            setLocalStorage("hideModal", "true"); 
          }
          hideModal();
        });
      }
      if (rememberCheckbox) {
        rememberCheckbox.addEventListener("change", function() {
          setLocalStorage("hideModal", rememberCheckbox.checked ? "true" : "false");
        });
      }
    } else { 
      hideModal(); 
    }
  });

  // Search
  $(document).ready(function () {
    var searchResults = $('#searchResults');
    $('#searchInput').on('keyup', function () {
      var keyword = $(this).val().trim();
      $.ajax({
        type: 'POST',
        url: '<?= base_url('search-games') ?>',
        data: { keyword: keyword },
        success: function (data) {
          searchResults.html('');
          if (keyword === '') {
            searchResults.hide();
          } else if (data.results && data.results.length > 0) {
            data.results.forEach(function (result) {
              var imagePath = '<?= base_url('img/games/') ?>' + result.gambar;
              var url = '<?= base_url('order/') ?>' + result.slug;
              var html = '<div class="search-result">';
              html += '<a href="' + url + '">';
              html += '<img src="' + imagePath + '" alt="' + result.nama + '" class="result-image">';
              html += '<div><p class="result-name" style="color:#fff;font-size:13px;font-weight:600;">' + result.nama + '</p>';
              html += '<p class="result-name" style="color:rgba(255,255,255,0.5);font-size:11px;">' + result.sub_nama + '</p></div>';
              html += '</a></div>';
              searchResults.append(html);
            });
            searchResults.show();
          } else {
            searchResults.html('<div style="padding:16px;text-align:center;color:rgba(255,255,255,0.4);font-size:13px;">Tidak ditemukan</div>').show();
          }
        }
      });
    });
    $(document).on('click', function(e) {
      if (!$(e.target).closest('#searchBox').length) { searchResults.hide(); }
    });
  });
</script>
  </body>
</html>