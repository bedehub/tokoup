<?= $this->extend('template') ?>
<?= $this->section('content') ?>

<?php
  // Map categories to icons
  $cat_name = strtolower($games['kategori'] ?? '');
  $game_name = strtolower($games['nama'] ?? '');
  $item_icon = 'fa-circle'; // Default
  
  if (strpos($cat_name, 'game') !== false || strpos($cat_name, 'top up') !== false) {
      $item_icon = 'fa-solid fa-gamepad';
      if (strpos($game_name, 'mobile legends') !== false || strpos($game_name, 'free fire') !== false || strpos($game_name, 'valorant') !== false || strpos($game_name, 'genshin') !== false) {
          $item_icon = 'fa-solid fa-gem'; // Diamond/Crystal/gem
      } elseif (strpos($game_name, 'pubg') !== false || strpos($game_name, 'cod') !== false) {
          $item_icon = 'fa-solid fa-coins'; // UC/CP
      }
  } elseif (strpos($cat_name, 'app') !== false || strpos($cat_name, 'premium') !== false || strpos($cat_name, 'stream') !== false) {
      $item_icon = 'fa-solid fa-crown'; 
  } elseif (strpos($cat_name, 'wallet') !== false || strpos($cat_name, 'e-money') !== false || strpos($cat_name, 'saldo') !== false) {
      $item_icon = 'fa-solid fa-wallet';
  } elseif (strpos($cat_name, 'voucher') !== false) {
      $item_icon = 'fa-solid fa-ticket';
  } elseif (strpos($cat_name, 'pulsa') !== false) {
      $item_icon = 'fa-solid fa-mobile-screen-button';
  }
?>

<style>
/* ===== TOKOLITE ORDER PAGE STYLES ===== */
:root {
  --tk-blue: #3B82F6;
  --tk-bg-dark: #0d0f11;
  --tk-bg-card: #1c1814;
  --tk-border: rgba(255,255,255,0.05);
}

.product-banner-wrap { width: 100%; position: relative; margin-bottom: 60px; }
.product-banner-img { width: 100%; height: 320px; overflow: hidden; }
.product-banner-img img { width: 100%; height: 100%; object-fit: cover; }

.product-header-bar {
    background: #2a2d30;
    padding: 0;
    position: relative;
    border-bottom: 2px solid rgba(255,255,255,0.05);
}
.product-header-bar::before {
    content: ''; position: absolute; inset: 0;
    background: linear-gradient(135deg, rgba(255,255,255,0.02) 25%, transparent 25%, transparent 50%, rgba(255,255,255,0.02) 50%, rgba(255,255,255,0.02) 75%, transparent 75%, transparent);
    background-size: 80px 80px; pointer-events: none;
}

.p-container { max-width: 1100px; margin: 0 auto; padding: 0 20px; position: relative; }
.p-header-content { display: flex; align-items: center; min-height: 100px; gap: 30px; }

.p-icon-float {
    width: 140px; height: 140px;
    border-radius: 26px;
    overflow: hidden;
    margin-top: -65px;
    border: 5px solid #141618;
    box-shadow: 0 15px 40px rgba(0,0,0,0.6);
    flex-shrink: 0;
    z-index: 10;
    position: relative;
}
.p-icon-float img { width: 100%; height: 100%; object-fit: cover; }

.p-text-content { padding: 15px 0; z-index: 5; flex: 1; }
.p-title { font-size: clamp(20px, 4vw, 26px); font-weight: 900; color: #fff; margin: 0; text-transform: uppercase; letter-spacing: -0.5px; }
.p-dev { font-size: 14px; color: rgba(255,255,255,0.4); font-weight: 600; margin-bottom: 6px; }

.p-badges { display: flex; flex-wrap: wrap; gap: 18px; margin-top: 10px; }
.p-badge { display: flex; align-items: center; gap: 8px; font-size: 11px; font-weight: 700; color: rgba(255,255,255,0.7); }
.p-badge i { color: #facc15; font-size: 10px; }

@media (max-width: 768px) {
    .p-header-content { flex-direction: column; text-align: center; padding-bottom: 30px; gap: 15px; }
    .p-icon-float { margin-top: -50px; width: 110px; height: 110px; }
    .p-dev { margin-bottom: 12px; }
    .p-badges { justify-content: center; }
    .p-container { padding: 0 20px; }
    .product-banner-img { height: 200px; }
}

/* ===== STEP CARDS - MATCHING REFERENCE IMAGE ===== */
.order-layout {
  display: grid;
  grid-template-columns: 30% 70%;
  gap: 24px;
  align-items: start;
}
@media (max-width: 991px) {
  .order-layout { grid-template-columns: 1fr; }
}

.game-description-wrap {
  color: rgba(255,255,255,0.7);
  font-size: 14px;
  line-height: 1.6;
}
.game-description-wrap h3 { color: #fff; font-size: 18px; font-weight: 800; margin-bottom: 15px; }

.step-card {
  background: #1e2124;
  border-radius: 12px;
  border: 1px solid rgba(255, 255, 255, 0.1);
  margin-bottom: 24px;
  overflow: hidden;
  box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}
.step-card-header {
  background: #2a2d30;
  display: flex;
  align-items: center;
  padding: 0;
  border-bottom: 2px solid rgba(255,255,255,0.03);
}
.step-card-num {
  width: 45px; height: 45px;
  background: #ff3131;
  color: #fff;
  display: flex; align-items: center; justify-content: center;
  font-size: 18px; font-weight: 900;
  border-radius: 0;
  flex-shrink: 0;
}
.step-card-title {
  font-size: 16px; font-weight: 800; color: #fff; padding: 0 20px;
}
.step-content {
  padding: 25px;
}

/* ===== MODERN PRODUCT CARDS - MATCHING REFERENCE ===== */
.nominal-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 12px;
}
@media (min-width: 1200px) { .nominal-grid { grid-template-columns: repeat(3, 1fr); } }

.nominal-card {
  background: #2a2d30;
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 12px;
  padding: 12px;
  cursor: pointer;
  transition: all 0.2s;
  display: flex;
  align-items: center;
  gap: 12px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}
.nominal-card:hover { border-color: #ff3131; transform: translateY(-2px); box-shadow: 0 8px 25px rgba(0,0,0,0.2); }
.nominal-card.selected { 
  background: #fff; 
  border-color: #fff;
  box-shadow: 0 5px 15px rgba(255,255,255,0.2);
}
.nominal-card.selected .nominal-name { color: #141618 !important; }
.nominal-card.selected .nominal-price { color: #ff3131 !important; }
.nominal-card.selected::before { display: none; }

.nominal-card img {
  width: 38px; height: 38px;
  border-radius: 8px;
  object-fit: cover;
}
.nominal-info { flex: 1; min-width: 0; }
.nominal-name { 
  font-size: 12px; font-weight: 800; color: #fff; 
  line-height: 1.2; margin-bottom: 2px;
  white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.nominal-price { font-size: 12px; font-weight: 700; color: rgba(255,255,255,0.4); }

.tk-input, .custom-input, select.custom-input {
  background: #d1d5db !important;
  border: none !important;
  border-radius: 8px !important;
  padding: 12px 18px !important;
  color: #1f2937 !important;
  font-size: 14px !important;
  font-weight: 600 !important;
}
.tk-input::placeholder { color: #9ca3af !important; }
.tk-input:focus { background: #fff !important; box-shadow: 0 0 0 3px rgba(255, 49, 49, 0.2) !important; }


/* ===== STICKY SUMMARY CARD ===== */
.summary-card {
  background: var(--bg-card);
  border-radius: 24px;
  padding: 30px;
  border: 1px solid rgba(255, 255, 255, 0.1);
  position: sticky;
  top: 100px;
  box-shadow: 0 15px 45px rgba(0,0,0,0.3);
}
.summary-title {
  font-size: 18px; font-weight: 800; color: #fff;
  display: flex; align-items: center; gap: 10px;
  margin-bottom: 24px;
}
.summary-title i { font-size: 16px; color: var(--accent); }

.summary-row {
  display: flex;
  justify-content: space-between;
  padding: 14px 0;
  border-bottom: 1px solid rgba(255,255,255,0.03);
}
.summary-label { font-size: 13px; color: var(--text-dim); font-weight: 600; }
.summary-value { font-size: 14px; color: #fff; font-weight: 700; text-align: right; }

/* ===== STICKY BOTTOM BAR ===== */
.order-container {
  display: flex;
  flex-direction: column;
  gap: 32px;
  max-width: 1100px;
  margin: 0 auto;
  padding: 0 16px 120px; /* Space for bottom bar */
}

.sticky-bottom-bar {
  position: fixed;
  bottom: 0; left: 0; right: 0;
  background: rgba(13, 15, 17, 0.95);
  backdrop-filter: blur(20px);
  border-top: 1px solid var(--border);
  padding: 20px 0;
  z-index: 1000;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 -20px 50px rgba(0,0,0,0.5);
}
.bottom-bar-inner {
  max-width: 1100px;
  width: 100%;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 24px;
}
.bottom-info { display: flex; flex-direction: column; gap: 4px; }
.bottom-item-name { font-size: 12px; color: var(--text-dim); font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
.bottom-price { font-size: 22px; font-weight: 900; color: #fff; letter-spacing: -0.5px; }

.btn-tk-pay {
  background: var(--accent);
  color: #fff;
  padding: 16px 48px;
  border-radius: 16px;
  font-size: 16px;
  font-weight: 800;
  border: none;
  cursor: pointer;
  transition: all 0.3s;
  box-shadow: 0 10px 25px rgba(59, 130, 246, 0.4);
}
.btn-tk-pay:hover { 
  transform: translateY(-3px); 
  box-shadow: 0 15px 35px rgba(59, 130, 246, 0.5);
}

/* Custom input / target inputs */
.tk-input, .custom-input, select.custom-input {
  background: var(--bg-input) !important;
  border: 1.5px solid var(--border) !important;
  border-radius: 14px !important;
  padding: 14px 18px !important;
  color: #fff !important;
  font-size: 15px !important;
  width: 100% !important;
  transition: all 0.3s !important;
}
.tk-input:focus, .custom-input:focus { 
  border-color: var(--accent) !important; 
  background: rgba(59, 130, 246, 0.05) !important;
  outline: none !important; 
}

label { font-size: 12px !important; color: var(--text-dim) !important; font-weight: 800 !important; margin-bottom: 10px !important; text-transform: uppercase; letter-spacing: 1px; display: block; }

.btn-tk-cek {
  background: var(--accent);
  color: #fff;
  border: none;
  border-radius: 10px;
  padding: 10px 20px;
  font-size: 14px;
  font-weight: 800;
  cursor: pointer;
  transition: all 0.3s;
  display: flex;
  align-items: center;
  gap: 8px;
}
.btn-tk-cek:hover { transform: translateY(-2px); }

.nickname-box {
  margin-top: 20px;
  padding: 16px 20px;
  border-radius: 14px;
  display: none;
  align-items: center;
  gap: 15px;
  font-size: 15px;
  background: rgba(255,255,255,0.02);
  border: 1px solid var(--border);
}
.nickname-box.valid { border-color: #10b981; background: rgba(16, 185, 129, 0.05); color: #fff; }
.nickname-box.valid i { color: #10b981; }

/* Accordion Payment Section */
.payment-accordion {
  margin-top: 20px;
  display: flex;
  flex-direction: column;
  gap: 12px;
}
.payment-group {
  background: rgba(255, 255, 255, 0.02);
  border: 1px solid rgba(255, 255, 255, 0.05);
  border-radius: 12px;
  overflow: hidden;
}
.payment-group summary {
  padding: 16px 20px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  cursor: pointer;
  list-style: none;
  font-weight: 700;
  font-size: 14px;
}
.payment-group summary::-webkit-details-marker { display: none; }
.payment-group summary .cat-info { display: flex; align-items: center; gap: 12px; }
.payment-group summary i.chevron { font-size: 12px; transition: transform 0.3s; opacity: 0.5; }
.payment-group[open] summary i.chevron { transform: rotate(180deg); }

.payment-group-content {
  padding: 0 16px 16px;
  display: flex;
  flex-direction: column;
  gap: 10px;
  border-top: 1px solid rgba(255, 255, 255, 0.05);
  padding-top: 16px;
}

.order-container {
  display: flex;
  flex-direction: column;
  gap: 32px;
  max-width: 900px;
  margin: 0 auto;
  padding: 0 16px 120px; /* Space for bottom bar */
}

.payment-card-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  background: rgba(255, 255, 255, 0.03);
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 12px;
  padding: 12px 16px;
  cursor: pointer;
  transition: all 0.2s;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
.payment-card-row:hover { background: rgba(255, 255, 255, 0.05); border-color: rgba(255, 255, 255, 0.2); transform: translateX(3px); }
.payment-card-row.selected { border-color: var(--tk-blue); background: rgba(59, 130, 246, 0.08); box-shadow: 0 0 15px rgba(59, 130, 246, 0.2); }

.pay-card-left { display: flex; align-items: center; gap: 15px; }
.pay-card-logo { width: 45px; height: 30px; object-fit: contain; }
.pay-card-name { font-size: 14px; font-weight: 700; color: #fff; }
.pay-card-sub { font-size: 11px; color: rgba(255, 255, 255, 0.4); margin-top: 2px; }
.pay-card-price { font-size: 13px; font-weight: 700; color: var(--tk-blue); }

.promo-grid { display: flex; gap: 10px; margin-top: 10px; }
.btn-tk-promo { background: var(--tk-blue); color: #fff; border: none; border-radius: 10px; padding: 0 20px; font-size: 13px; font-weight: 700; cursor: pointer; }
</style>

<!-- ===== NEW IMMERSIVE HEADER ===== -->
<div class="product-banner-wrap">
    <div class="product-banner-img">
        <img src="<?= base_url('img/games/' . $games['banner']) ?>" alt="<?= $games['nama'] ?>">
    </div>
    <div class="product-header-bar">
        <div class="p-container">
            <div class="p-header-content">
                <div class="p-icon-float">
                    <img src="<?= base_url('img/games/' . $games['gambar']) ?>" alt="<?= $games['nama'] ?>">
                </div>
                <div class="p-text-content">
                    <h1 class="p-title"><?= $games['nama'] ?></h1>
                    <div class="p-dev"><?= $games['sub_nama'] ?></div>
                    <div class="p-badges">
                        <div class="p-badge"><i class="fa fa-bolt"></i> Proses Cepat</div>
                        <div class="p-badge"><i class="fa fa-comments"></i> Layanan Chat 24/7</div>
                        <div class="p-badge"><i class="fa fa-globe"></i> Global</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="order-container pt-0" style="margin-top: 40px;">

  <!-- ===== MAIN LAYOUT ===== -->
  <div class="order-layout">
    
    <!-- LEFT COLUMN: DESCRIPTION -->
    <div class="game-description-wrap">
       <div class="step-card">
          <div class="step-card-header">
            <div class="step-card-title" style="padding: 15px 25px;">Informasi Layanan</div>
          </div>
          <div class="step-content">
             <?= $games['informasi'] ?>
          </div>
       </div>
    </div>
    
    <!-- RIGHT COLUMN: STEPS -->
    <div class="steps-column">
      
      <!-- STEP 1: DATA AKUN -->
      <div class="step-card" id="dataAkun">
        <div class="step-card-header">
          <div class="step-card-num">1</div>
          <div class="step-card-title">Masukkan Data Akun</div>
        </div>
        <div class="step-content">
          <?= $this->include('target/' . $games['tipe_target']); ?>
          <input type="hidden" name="target" id="target" value="<?= $games['validasi_kode'] ?>">
          <div style="margin-top:15px; font-size:12px; color:rgba(255,255,255,0.4); font-style: italic; border-top: 1px solid rgba(255,255,255,0.05); padding-top: 15px;">
             <?= $games['panduan'] ?>
          </div>
        </div>
      </div>

      <!-- STEP 2: PILIH NOMINAL -->
      <div class="step-card" id="dataNominal">
        <div class="step-card-header">
          <div class="step-card-num">2</div>
          <div class="step-card-title">Pilih Item Top Up</div>
        </div>
        <div class="step-content">
          <?php if (!empty($produk)) : ?>
              <?php 
                $discount_label = '';
                if ($userLogin && isset($user['role'])) {
                    switch ($user['role']) {
                        case 'Basic': $discount_label = '1%'; break;
                        case 'Silver': $discount_label = '2%'; break;
                        case 'Gold': $discount_label = '4%'; break;
                        case 'Platinum': case 'admin': case 'Admin': $discount_label = '14%'; break;
                    }
                }
              ?>
              <div class="nominal-grid">
                  <?php foreach ($produk as $p) : 
                        $p_name = strtolower($p['nama']);
                        $p_img = ($p['logo']) ? base_url('img/produk/' . $p['logo']) : "";
                        
                        // Fallback logic if no custom logo is uploaded
                        if (!$p_img && strpos($p_name, 'diamond') !== false) {
                            $p_img = base_url('img/produk/file-1699172481-tcu3j70f-file-1696039504-ojuf3uq6-diamond-3-1-1.png');
                        }
                        
                        $p_icon = $item_icon;
                        if (!$p_img) {
                          if (strpos($p_name, 'starlight') !== false || strpos($p_name, 'premium') !== false || strpos($p_name, 'weekly') !== false) $p_icon = 'fa-solid fa-crown';
                          elseif (strpos($p_name, 'uc') !== false || strpos($p_name, 'point') !== false || strpos($p_name, 'coin') !== false) $p_icon = 'fa-solid fa-coins';
                        }
                    ?>
                    <div class="nominal-card" id="productBtn<?= $p['kode_produk'] ?>" onclick="selectProduct('<?= $p['kode_produk'] ?>', '<?= $p['harga'] ?>', '<?= $p['nama'] ?>', '<?= $p['harga_jual'] ?>', '<?= $p['sts_flash_sale'] ?>')">
                        <?php if ($p_img) : ?>
                            <img src="<?= $p_img ?>" alt="<?= $p['nama'] ?>">
                        <?php else : ?>
                            <div style="width:38px; height:38px; background:rgba(255,255,255,0.05); border-radius:8px; display:flex; align-items:center; justify-content:center;">
                                <i class="<?= $p_icon ?>" style="font-size:16px; color:#ff3131;"></i>
                            </div>
                        <?php endif; ?>
                        
                        <div class="nominal-info">
                            <div class="nominal-name"><?= $p['nama'] ?></div>
                            <div class="nominal-price">
                                <?php if ($p['sts_flash_sale'] === 'Ya' || ($userLogin && $p['harga'] < $p['harga_jual'])) : ?>
                                    <span style="text-decoration:line-through; opacity:0.5; margin-right:4px;">Rp <?= number_format($p['harga_jual']) ?></span>
                                <?php endif; ?>
                                Rp <?= number_format($p['harga']) ?>
                            </div>
                        </div>
                    </div>
                  <?php endforeach; ?>
              </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- STEP 3: PILIH PEMBAYARAN -->
      <div class="step-card" id="dataMetode">
        <div class="step-card-header">
          <div class="step-card-num">3</div>
          <div class="step-card-title">Pilih Pembayaran</div>
        </div>
        <div class="step-content">
          
          <?php
          // Group methods
          $grouped_methods = [];
          foreach ($metode as $m) {
              $cat = $m['kategori'] ?? 'Lainnya';
              $grouped_methods[$cat][] = $m;
          }
          
          $cat_labels = [
              'ewallet' => ['label' => 'E-Wallet', 'icon' => 'fa-solid fa-wallet'],
              'virtual-account' => ['label' => 'Virtual Account', 'icon' => 'fa-solid fa-building-columns'],
              'retail' => ['label' => 'Convenience Store', 'icon' => 'fa-solid fa-store'],
              'pulsa' => ['label' => 'Pulsa', 'icon' => 'fa-solid fa-mobile-screen-button'],
              'Lainnya' => ['label' => 'Lainnya', 'icon' => 'fa-solid fa-credit-card'],
          ];
          ?>

          <div class="payment-accordion">
            
            <?php 
            // Featured: QRIS if available
            foreach($metode as $m): 
                if($m['kode'] === 'QRIS'): ?>
                <div class="payment-card-row" id="metodeBtn<?= $m['kode'] ?>" onclick="handleMetodeSelection('<?= $m['kode'] ?>', '<?= $m['nama'] ?>')">
                  <div class="pay-card-left">
                    <img src="<?= base_url('img/metode/' . $m['gambar']) ?>" class="pay-card-logo">
                    <div>
                      <div class="pay-card-name"><?= $m['nama'] ?></div>
                      <div class="pay-card-sub">Pengecekan Otomatis</div>
                    </div>
                  </div>
                  <div class="pay-card-price" id="selectedMetodeHarga<?= $m['kode'] ?>">Rp 0</div>
                </div>
            <?php endif; endforeach; ?>

            <?php foreach ($cat_labels as $key => $info) : 
                if (!isset($grouped_methods[$key])) continue;
                if ($key === 'ewallet' && count($grouped_methods[$key]) === 1 && $grouped_methods[$key][0]['kode'] === 'QRIS') continue;
            ?>
              <details class="payment-group">
                <summary>
                  <div class="cat-info">
                    <i class="<?= $info['icon'] ?>" style="width:16px; opacity:0.8;"></i>
                    <span><?= $info['label'] ?></span>
                  </div>
                  <i class="fa fa-chevron-down chevron"></i>
                </summary>
                <div class="payment-group-content">
                  <?php foreach ($grouped_methods[$key] as $m) : 
                    if($m['kode'] === 'QRIS' && $key === 'ewallet') continue;
                  ?>
                    <div class="payment-card-row" id="metodeBtn<?= $m['kode'] ?>" onclick="handleMetodeSelection('<?= $m['kode'] ?>', '<?= $m['nama'] ?>')">
                      <div class="pay-card-left">
                        <img src="<?= base_url('img/metode/' . $m['gambar']) ?>" class="pay-card-logo">
                        <div>
                          <div class="pay-card-name"><?= $m['nama'] ?></div>
                          <div class="pay-card-sub">Pengecekan Otomatis</div>
                        </div>
                      </div>
                      <div class="pay-card-price" id="selectedMetodeHarga<?= $m['kode'] ?>">Rp 0</div>
                    </div>
                  <?php endforeach; ?>
                </div>
              </details>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <!-- STEP 4: KODE PROMO -->
      <div class="step-card" id="dataPromo">
        <div class="step-card-header">
           <div class="step-card-num">4</div>
           <div class="step-card-title">Kode Promo / Voucher</div>
        </div>
        <div class="step-content">
          <div class="promo-grid">
            <input type="text" id="voucher-code-input" class="tk-input" placeholder="Masukkan kode promo">
            <button type="button" id="btn-apply-voucher" class="btn-tk-promo" onclick="applyVoucher()">Gunakan</button>
          </div>
          <div id="voucher-message" style="margin-top:8px; font-size:12px; display:none;"></div>
        </div>
      </div>

      <!-- STEP 5: DETAIL KONTAK -->
      <div class="step-card" id="dataKontak">
        <div class="step-card-header">
          <div class="step-card-num">5</div>
          <div class="step-card-title">Nomor WhatsApp</div>
        </div>
        <div class="step-content">
          <label style="font-size:13px; color:rgba(255,255,255,0.6); display:block; margin-bottom:8px;">No. WhatsApp</label>
          <input type="number" name="whatsapp" id="whatsapp" class="tk-input" placeholder="Masukkan Nomor WhatsApp Anda">
          <div style="margin-top:10px; font-size:11px; color:rgba(255,255,255,0.4);">
            Nomor ini akan dihubungi jika ada masalah.
          </div>
        </div>
      </div>

    </div>

  </div>

  <!-- TESTIMONI SECTION AT BOTTOM -->
  <div class="testimoni-bottom-wrap" style="margin-top: 20px;">
      <div class="step-card">
        <div class="step-card-header">
           <div class="step-card-num"><i class="fa fa-star" style="font-size:14px;"></i></div>
           <div class="step-card-title">Testimoni Pelanggan</div>
        </div>
        <div class="step-content">
           <div class="rating-summary-grid" style="display:grid; grid-template-columns: 250px 1fr; gap:40px; align-items:center;">
              <div class="rating-big-box" style="text-align:center; padding-right:40px; border-right:1px solid rgba(255,255,255,0.05);">
                <div class="rating-num" style="font-size: 48px; font-weight:900; color:#fff;"><?= $total_reviews_game > 0 ? $rating_game : '0' ?> <span style="font-size: 18px; color:rgba(255,255,255,0.3);">/ 5.0</span></div>
                <div class="rating-stars" style="color:#facc15; font-size:24px; margin: 10px 0;">
                    <?php 
                    $stars = $total_reviews_game > 0 ? round($rating_game) : 0;
                    for($i=1; $i<=5; $i++): 
                    ?>
                    <i class="fa fa-star <?= $i <= $stars ? '' : 'text-secondary opacity-20' ?>"></i>
                    <?php endfor; ?>
                </div>
                <div style="font-size:14px; font-weight:700; color:#fff;"><?= $satisfied_game ?>% Puas</div>
                <div style="font-size:12px; color:rgba(255,255,255,0.4);"><?= number_format($total_reviews_game, 0, ',', '.') ?> Ulasan</div>
              </div>

              <div class="review-scroll-x" style="display:flex; gap:20px; overflow-x:auto; padding-bottom:15px;">
                  <?php if (!empty($testimoni)): ?>
                      <?php foreach ($testimoni as $t): ?>
                      <div class="review-box-item" style="min-width:280px; background:rgba(255,255,255,0.03); padding:20px; border-radius:12px; border:1px solid rgba(255,255,255,0.1); box-shadow: 0 8px 20px rgba(0,0,0,0.15);">
                         <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                            <span style="font-size:12px; font-weight:800; color:#fff;"><?= substr($t['whatsapp'], 0, 4) . '***' . substr($t['whatsapp'], -4) ?></span>
                            <div style="color:#facc15; font-size:10px;">
                               <?php for($i=1; $i<=5; $i++): ?>
                                  <i class="fa fa-star <?= $i <= $t['rating'] ? '' : 'opacity-20' ?>"></i>
                               <?php endfor; ?>
                            </div>
                         </div>
                         <div style="font-size:12px; color:rgba(255,255,255,0.6); line-height:1.4; height: 3.4em; overflow:hidden; text-overflow:ellipsis; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical;">"<?= $t['ulasan'] ?>"</div>
                         <div style="margin-top:10px; font-size:10px; color:rgba(255,255,255,0.3);"><?= date('d M Y', strtotime($t['created_at'])) ?></div>
                      </div>
                      <?php endforeach; ?>
                  <?php else: ?>
                      <div style="color:rgba(255,255,255,0.2); font-size:13px;">Belum ada ulasan untuk produk ini.</div>
                  <?php endif; ?>
              </div>
           </div>
        </div>
      </div>
  </div>

</div>

<!-- ===== STICKY BOTTOM BAR ===== -->
<div class="sticky-bottom-bar">
  <div class="bottom-bar-inner">
    <div class="bottom-info">
      <div id="bottom-item-name" class="bottom-item-name">Pilih item terlebih dahulu</div>
      <div id="bottom-price" class="bottom-price">Rp 0</div>
    </div>
    <button class="btn-tk-pay" onclick="placeOrder()">
      Bayar Sekarang
    </button>
  </div>
</div>

<script>
    var selectedProductCode = "";
    var selectedMetodeCode = "";
    var selectedMetodeName = "";
    var appliedVoucherCode = "";
    var appliedVoucherDiscount = 0;
    
    var borderColor = getComputedStyle(document.documentElement).getPropertyValue('--border-color');

    function selectProduct(kodeProduk, finalPrice, namaProduk, originalPrice, isFlashSale) {
        // Reset all nominal cards
        document.querySelectorAll('.nominal-card').forEach(function(card) {
          card.classList.remove('selected');
        });
        
        // Mark selected
        var selectedBtn = document.getElementById('productBtn' + kodeProduk);
        if (selectedBtn) {
          selectedBtn.classList.add('selected');
        }
 
        selectedProductCode = kodeProduk;
        var currentPrice = Number(finalPrice);
        var basePrice = Number(originalPrice);
        var resellerDiscount = basePrice - currentPrice;
 
        // Update Summary Card
        document.getElementById('summary-item').innerText = namaProduk;
        
        // Handle Reseller Discount Summary Row
        if (resellerDiscount > 0 && isFlashSale !== 'Ya') {
            document.getElementById('row-reseller-discount').style.display = 'flex';
            document.getElementById('summary-reseller-discount').innerText = '- Rp ' + resellerDiscount.toLocaleString('id-ID');
        } else {
            document.getElementById('row-reseller-discount').style.display = 'none';
        }
        
        // Recalculate discount if voucher is applied
        if (appliedVoucherCode) {
            // Re-validate voucher for the new product
            applyVoucher(true); // silent re-check
        } else {
            var finalOrderPrice = currentPrice;
            document.getElementById('summary-harga-asli').innerText = 'Rp ' + basePrice.toLocaleString('id-ID');
            document.getElementById('row-harga-asli').style.display = (resellerDiscount > 0 && isFlashSale !== 'Ya') ? 'flex' : 'none';
            
            document.getElementById('summary-price').innerText = 'Rp ' + finalOrderPrice.toLocaleString('id-ID');
            document.getElementById('bottom-price').innerText = 'Rp ' + finalOrderPrice.toLocaleString('id-ID');
        }
        
        // Update Bottom Bar
        document.getElementById('bottom-item-name').innerText = namaProduk;

        // Update Step Bar
        document.getElementById('step-nav-2').classList.add('active');

        // Update all method prices
        <?php foreach ($metode as $m) : ?>
            var metPrice = document.getElementById('selectedMetodeHarga<?= $m['kode'] ?>');
            if (metPrice) metPrice.innerText = 'Rp ' + currentPrice.toLocaleString('id-ID');
        <?php endforeach; ?>
    }

    <?php foreach ($metode as $m) : ?>
        if (document.getElementById('metodeBtn<?= $m['kode'] ?>')) {
          document.getElementById('metodeBtn<?= $m['kode'] ?>').addEventListener('click', function () {
              handleMetodeSelection('<?= $m['kode'] ?>', '<?= $m['nama'] ?>');
          });
        }
    <?php endforeach; ?>

    function handleMetodeSelection(kodeMetode, namaMetode) {
        // Reset all method cards
        document.querySelectorAll('.payment-card-row').forEach(function(card) {
          card.classList.remove('selected');
        });
        
        var selectedMetBtn = document.getElementById('metodeBtn' + kodeMetode);
        if (selectedMetBtn) {
          selectedMetBtn.classList.add('selected');
        }

        selectedMetodeCode = kodeMetode;
        selectedMetodeName = namaMetode;

        // Update Summary Card
        document.getElementById('summary-metode').innerText = namaMetode;

        // Update Step Bar
        document.getElementById('step-nav-3').classList.add('active');
        document.getElementById('step-nav-4').classList.add('active');
    }

    // Activate Step 5 on WhatsApp input
    $(document).ready(function() {
      $('#whatsapp').on('input', function() {
        if ($(this).val().length > 5) {
          $('#step-nav-5').addClass('active');
        }
      });
      $('#voucher-code-input').on('focus', function() {
        $('#step-nav-4').addClass('active');
      });
    });

    function applyVoucher(isSilent = false) {
        var voucherCode = document.getElementById('voucher-code-input').value.toUpperCase();
        var msgEl = document.getElementById('voucher-message');
        var notyf = new Notyf({ duration: 3000, position: { x: 'right', y: 'top' } });

        if (!voucherCode) {
            if (!isSilent) notyf.error('Harap masukkan kode voucher');
            return;
        }

        if (!selectedProductCode) {
            if (!isSilent) notyf.error('Harap pilih item terlebih dahulu');
            return;
        }

        // Get current base price
        var rawPrice = document.getElementById('productBtn' + selectedProductCode).onclick.toString();
        var priceMatch = rawPrice.match(/selectProduct\('.+?',\s*'(.+?)'/);
        var basePrice = priceMatch ? Number(priceMatch[1]) : 0;

        fetch('<?= base_url('order/cekvoucher') ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ kode: voucherCode, nominal: basePrice }),
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                appliedVoucherCode = data.kode;
                appliedVoucherDiscount = data.potongan;
                
                var finalPrice = basePrice - appliedVoucherDiscount;
                
                // UI Updates
                msgEl.innerText = data.message;
                msgEl.style.color = '#10b981';
                msgEl.style.display = 'block';
                
                document.getElementById('row-discount').style.display = 'flex';
                document.getElementById('summary-discount').innerText = '- Rp ' + Number(appliedVoucherDiscount).toLocaleString('id-ID');
                document.getElementById('summary-price').innerText = 'Rp ' + Number(finalPrice).toLocaleString('id-ID');
                document.getElementById('bottom-price').innerText = 'Rp ' + Number(finalPrice).toLocaleString('id-ID');
                
                // Ensure original price row is also shown if reseller
                var rawPriceSelect = document.getElementById('productBtn' + selectedProductCode).onclick.toString();
                var origMatch = rawPriceSelect.match(/selectProduct\('.+?',\s*'.+?',\s*'.+?',\s*'(.+?)'/);
                if (origMatch && Number(origMatch[1]) > basePrice) {
                    document.getElementById('row-harga-asli').style.display = 'flex';
                    document.getElementById('summary-harga-asli').innerText = 'Rp ' + Number(origMatch[1]).toLocaleString('id-ID');
                }

                if (!isSilent) notyf.success(data.message);
            } else {
                appliedVoucherCode = "";
                appliedVoucherDiscount = 0;
                
                msgEl.innerText = data.message;
                msgEl.style.color = '#ef4444';
                msgEl.style.display = 'block';
                
                document.getElementById('row-discount').style.display = 'none';
                document.getElementById('summary-price').innerText = 'Rp ' + Number(basePrice).toLocaleString('id-ID');
                document.getElementById('bottom-price').innerText = 'Rp ' + Number(basePrice).toLocaleString('id-ID');

                if (!isSilent) notyf.error(data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            if (!isSilent) notyf.error('Gagal menerapkan voucher');
        });
    }

    var checkTimeout;
    function checkGameID(isAuto = false) {
        var uidEl = document.getElementById("uid");
        var serverEl = document.getElementById("server");
        var targetEl = document.getElementById("target");
        
        if (!uidEl) return; // Not on a page with UID
        
        var uid = uidEl.value;
        var server = serverEl ? serverEl.value : '';
        var target = targetEl ? targetEl.value : '';
        var btn = document.getElementById("btn-cek-id");
        var resultBox = document.getElementById("nickname-result");
        var nicknameText = document.getElementById("nickname-text");

        var notyf = new Notyf({ duration: 3000, position: { x: 'right', y: 'top' } });

        // Criteria for auto-check
        if (isAuto) {
            if (uid.length < 5) return; // Don't check too-short IDs automatically
            if (serverEl && !server) return; // Don't check if server is needed but empty
        }

        if (!uid) {
            if (!isAuto) notyf.error('Harap masukkan Player ID terlebih dahulu');
            return;
        }

        // Show loading state
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i>';
        }
        
        fetch('<?= base_url('order/cekid') ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ uid: uid, server: server, target: target }),
        })
        .then(response => response.json())
        .then(data => {
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa fa-search"></i> ' + (serverEl ? 'Cek ID' : 'Cek');
            }

            if (data.error) {
                // Invalid state
                nicknameText.innerText = "ID game tidak valid.";
                resultBox.className = 'nickname-box invalid';
                resultBox.querySelector('i').className = 'fa fa-times-circle';
                resultBox.style.display = 'flex';
                document.getElementById('step-nav-1').classList.remove('active');
            } else if (data.responseData) {
                // Valid state
                nicknameText.innerText = data.responseData;
                resultBox.className = 'nickname-box valid';
                resultBox.querySelector('i').className = 'fa fa-user-check';
                resultBox.style.display = 'flex';
                
                if (!isAuto) notyf.success('ID Berhasil Divalidasi!');
                document.getElementById('step-nav-1').classList.add('active');
            } else {
                // Not found or error
                nicknameText.innerText = "ID game tidak ditemukan.";
                resultBox.className = 'nickname-box invalid';
                resultBox.querySelector('i').className = 'fa fa-times-circle';
                resultBox.style.display = 'flex';
                document.getElementById('step-nav-1').classList.remove('active');
            }
        })
        .catch(error => {
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = '<i class="fa fa-search"></i> ' + (serverEl ? 'Cek ID' : 'Cek');
            }
            console.error('Error:', error);
        });
    }

    // Auto-check setup
    $(document).on('input', '#uid, #server', function() {
        clearTimeout(checkTimeout);
        checkTimeout = setTimeout(function() {
            checkGameID(true);
        }, 1000); // 1-second debounce
    });


    function placeOrder() {
        var uid = document.getElementById("uid").value;
        var server = document.getElementById("server").value;
        var target = document.getElementById("target").value;
        var selectedProductPrice = document.getElementById('summary-price').innerText.replace('Rp ', '').replace(/,/g, '').replace(/\./g, '');
        var selectedProductName = document.getElementById('summary-item').innerText;
        var whatsappNumber = document.getElementById("whatsapp").value;
        
        // Joki
        const formJoki = "<?php echo $games['tipe_target']; ?>";
        if (formJoki === 'joki') {
          var emailJoki = document.getElementById("email_joki").value;
          var passwordJoki = document.getElementById("password_joki").value;
          var loginJoki = document.getElementById("login_joki").value;
          var requestJoki = document.getElementById("request_joki").value;
        }
    
        var errorMessages = [];
        
        var notyf = new Notyf({
          duration: 4000,
          position: {
            x: 'right',
            y: 'top',
          },
        });
            
        if (!uid) {
          notyf.error('Harap masukkan semua informasi akun yang diperlukan');
            document.getElementById('dataAkun').scrollIntoView({ behavior: 'smooth' });
            return;
        }
        const tipeTarget = "<?php echo $games['tipe_target']; ?>";
        if (tipeTarget === 'Id-Server' || tipeTarget === 'Id_number-server' || tipeTarget === 'joki') {
            const server = document.getElementById('server').value;
            if (!server) {
              notyf.error('Harap masukkan Server ID');
                document.getElementById('dataAkun').scrollIntoView({ behavior: 'smooth' });
                return;
            }
        }
        if (!selectedProductCode) {
            notyf.error('Harap pilih nominal item terlebih dahulu');
            document.getElementById('dataNominal').scrollIntoView({ behavior: 'smooth' });
            return;
        }
        if (!selectedMetodeCode) {
            notyf.error('Harap pilih Metode Pembayaran terlebih dahulu');
            document.getElementById('dataMetode').scrollIntoView({ behavior: 'smooth' });
            return;
        }
        if (!whatsappNumber) {
            notyf.error('Harap masukkan nomor WhatsApp terlebih dahulu');
            document.getElementById('dataKontak').scrollIntoView({ behavior: 'smooth' });
            return;
        }
        // Joki
        const tipeJoki = "<?php echo $games['tipe_target']; ?>";
        if (tipeJoki === 'joki') {
            const emailJoki = document.getElementById('email_joki').value;
            if (!emailJoki) {
              notyf.error('Harap masukkan email akun');
                document.getElementById('dataAkun').scrollIntoView({ behavior: 'smooth' });
                return;
            }
            const passwordJoki = document.getElementById('password_joki').value;
            if (!passwordJoki) {
              notyf.error('Harap masukkan password akun');
                document.getElementById('dataAkun').scrollIntoView({ behavior: 'smooth' });
                return;
            }
            const loginJoki = document.getElementById('login_joki').value;
            if (!loginJoki) {
              notyf.error('Harap pilih metode login');
                document.getElementById('dataAkun').scrollIntoView({ behavior: 'smooth' });
                return;
            }
            const requestJoki = document.getElementById('request_joki').value;
            if (!requestJoki) {
              notyf.error('Harap masukkan request ke penjoki');
                document.getElementById('dataAkun').scrollIntoView({ behavior: 'smooth' });
                return;
            }
        }
        
        
    <?php if ($games['validasi_status'] == 'YA'): ?>
      Swal.fire({
        customClass: "my-custom-alert",
        showCancelButton: false,
        showConfirmButton: false,
        allowOutsideClick: false,
        didOpen: () => {
          Swal.showLoading();
          const timer = Swal.getPopup().querySelector("b");
          timerInterval = setInterval(() => {
            timer.textContent = `${Swal.getTimerLeft()}`;
          }, 1000);
        },
        willClose: () => {
          clearInterval(timerInterval);
        }
      });
      fetch('<?= base_url('order/cekid') ?>', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({
          uid: uid,
          server: server,
          target: target,
        }),
      })
      .then(response => {
        if (!response.ok) {
          return response.json().then(data => {
            Swal.fire({
              customClass: "my-custom-alert",
              title: "Error",
              text: `Network response was not ok (HTTP status: ${response.status}): ${data.message || data.error || 'Unknown error'}`,
              icon: "error",
              
            });
          });
        }
        return response.json();
      })
      .then(data => {
        Swal.close();
        if (data.error) {
          Swal.fire({
            title: "Kesalahan",
            text: data.error,
            icon: "warning",
            customClass: "my-custom-alert",
            
          });
        } else if (data.responseData) {
          handleSuccessfulResponse(data.responseData);
        } else {
          throw new Error('Invalid server response structure');
        }
      })
      .catch(error => {
        console.error('Error:', error);
      });
    <?php else: ?>
      Swal.fire({
        title: "Buat Pesanan",
        customClass: "my-custom-alert",
        html: `
          <div class="text-left mb-4" style="font-size: 13px; color: rgba(255,255,255,0.7); line-height: 1.5; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 12px; margin-bottom: 15px;">
            Pastikan data akun Anda dan produk yang Anda pilih valid dan sesuai.
          </div>
          <table class="w-full text-left text-base" style="font-size: 14px; border-collapse: separate; border-spacing: 0 8px;">
            <tr>
              <th class="whitespace-nowrap pr-4" style="color: rgba(255,255,255,0.5);">Target / ID</th>
              <td style="font-weight: 700;">: ${uid} ${server !== 'NoServer' ? '('+server+')' : ''}</td>
            </tr>
            <tr>
              <th class="whitespace-nowrap pr-4" style="color: rgba(255,255,255,0.5);">Item</th>
              <td style="font-weight: 700;">: ${selectedProductName}</td>
            </tr>
            <tr>
              <th class="whitespace-nowrap pr-4" style="color: rgba(255,255,255,0.5);">Bayar</th>
              <td style="font-weight: 800; color: #ff3131;">: Rp ${Number(selectedProductPrice).toLocaleString('id-ID')}</td>
            </tr>
            <tr>
              <th class="whitespace-nowrap pr-4" style="color: rgba(255,255,255,0.5);">Payment</th>
              <td style="font-weight: 700;">: ${selectedMetodeName}</td>
            </tr>
          </table>
        `,
        showCancelButton: true,
        cancelButtonColor: "#334155",
        confirmButtonColor: "#ff3131",
        confirmButtonText: "Bayar Sekarang",
        cancelButtonText: "Batal"
      })
      .then((result) => {
        if (result.isConfirmed) {
          handlePayment();
        }
      })
      .catch(error => {
        handleOrderCreationError(error);
      });
    <?php endif; ?>
    
    function handleSuccessfulResponse(responseData) {
      Swal.fire({
        title: "Buat Pesanan",
        customClass: "my-custom-alert",
        html: `
          <div class="text-left mb-4" style="font-size: 13px; color: rgba(255,255,255,0.7); line-height: 1.5; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 12px; margin-bottom: 15px;">
            Pastikan data akun Anda dan produk yang Anda pilih valid dan sesuai.
          </div>
          <table class="w-full text-left text-base" style="font-size: 14px; border-collapse: separate; border-spacing: 0 8px;">
            <tr>
              <th class="whitespace-nowrap pr-4" style="color: rgba(255,255,255,0.5);">Username</th>
              <td style="font-weight: 700;">: ${responseData}</td>
            </tr>
            <tr>
              <th class="whitespace-nowrap pr-4" style="color: rgba(255,255,255,0.5);">ID</th>
              <td style="font-weight: 700;">: ${uid}</td>
            </tr>
            ${server !== 'NoServer' ? `
            <tr>
                <th class="whitespace-nowrap pr-4" style="color: rgba(255,255,255,0.5);">Server</th>
                <td style="font-weight: 700;">: ${server}</td>
            </tr>` : ''}
            <tr>
              <th class="whitespace-nowrap pr-4" style="color: rgba(255,255,255,0.5);">Item</th>
              <td style="font-weight: 700;">: ${selectedProductName}</td>
            </tr>
            <tr>
              <th class="whitespace-nowrap pr-4" style="color: rgba(255,255,255,0.5);">Bayar</th>
              <td style="font-weight: 800; color: #ff3131;">: Rp ${Number(selectedProductPrice).toLocaleString('id-ID')}</td>
            </tr>
            <tr>
              <th class="whitespace-nowrap pr-4" style="color: rgba(255,255,255,0.5);">Payment</th>
              <td style="font-weight: 700;">: ${selectedMetodeName}</td>
            </tr>
          </table>
        `,
        showCancelButton: true,
        cancelButtonColor: "#334155",
        confirmButtonColor: "#ff3131",
        confirmButtonText: "Bayar Sekarang",
        cancelButtonText: "Batal"
      })
      .then((result) => {
        if (result.isConfirmed) {
          handlePaymentProcess(responseData);
        }
      })
      .catch(error => {
        handleOrderCreationError(error);
      });
    }
    
    function handlePaymentProcess(responseData) {
      Swal.fire({
        customClass: "my-custom-alert",
        showCancelButton: false,
        showConfirmButton: false,
        allowOutsideClick: false,
        didOpen: () => {
          Swal.showLoading();
          const timer = Swal.getPopup().querySelector("b");
          timerInterval = setInterval(() => {
            timer.textContent = `${Swal.getTimerLeft()}`;
          }, 1000);
        },
        willClose: () => {
          clearInterval(timerInterval);
        }
      });
    
      fetch('<?= base_url('order/prosesPayment') ?>', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({
          uid: uid,
          server: server,
          username: responseData,
          productCode: selectedProductCode,
          productPrice: selectedProductPrice,
          productName: selectedProductName,
          metodeName: selectedMetodeName,
          metodeCode: selectedMetodeCode,
          whatsapp: whatsappNumber,
          voucherCode: appliedVoucherCode,
        }),
      })
      .then(paymentResponse => {
        if (!paymentResponse.ok) {
          throw new Error(`Network response was not ok (HTTP status: ${paymentResponse.status})`);
        }
        return paymentResponse.json();
      })
      .then(responseData => {
        handlePaymentResponse(responseData);
      })
      .catch(error => {
        handlePaymentError(error);
      });
    }
    
    function handlePayment() {
      Swal.fire({
        customClass: "my-custom-alert",
        showCancelButton: false,
        showConfirmButton: false,
        allowOutsideClick: false,
        didOpen: () => {
          Swal.showLoading();
          const timer = Swal.getPopup().querySelector("b");
          timerInterval = setInterval(() => {
            timer.textContent = `${Swal.getTimerLeft()}`;
          }, 1000);
        },
        willClose: () => {
          clearInterval(timerInterval);
        }
      });
    
      fetch('<?= base_url('order/prosesPayment') ?>', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({
          uid: uid,
          server: server,
          username: 'Off',
          productCode: selectedProductCode,
          productPrice: selectedProductPrice,
          productName: selectedProductName,
          metodeName: selectedMetodeName,
          metodeCode: selectedMetodeCode,
          whatsapp: whatsappNumber,
          voucherCode: appliedVoucherCode,
        }),
      })
      .then(paymentResponse => {
        if (!paymentResponse.ok) {
          throw new Error(`Network response was not ok (HTTP status: ${paymentResponse.status})`);
        }
        return paymentResponse.json();
      })
      .then(responseData => {
        handlePaymentResponse(responseData);
      })
      .catch(error => {
        handlePaymentError(error);
      });
    }
    
    function handlePaymentResponse(responseData) {
      if (responseData.success && responseData.orderID) {
        const orderID = responseData.orderID;
        window.location.href = `<?= base_url('invoice/') ?>${orderID}`;
      } else {
        const errorMessage = responseData.message || "Terjadi kesalahan saat memproses pembayaran. Silakan coba lagi nanti.";
        Swal.fire({
          customClass: "my-custom-alert",
          title: "Error",
          text: `${errorMessage}`,
          icon: "error",
          
        });
      }
    }
    
    function handlePaymentError(error) {
      const errorMessage = error.message || "Terjadi kesalahan saat memproses pembayaran. Silakan coba lagi nanti.";
      Swal.fire({
        customClass: "my-custom-alert",
        title: "Error",
        text: `${errorMessage}`,
        icon: "error",
        
      });
    }
    
    function handleOrderCreationError(error) {
      const errorMessage = error.message || "Terjadi kesalahan saat membuat pesanan. Silakan coba lagi nanti.";
      Swal.fire({
        customClass: "my-custom-alert",
        title: "Error",
        text: `Order Creation Error: ${errorMessage}`,
        icon: "error",
        
      });
    }
    
    }
</script>

<?= $this->endSection() ?>