<?= $this->extend('template') ?>
<?= $this->section('content') ?>

<style>
.kalkulator-container {
  max-width: 1000px;
  margin: 0 auto;
  padding: 60px 20px;
  text-align: center;
}
.kalkulator-badge-top {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(255, 255, 255, 0.1);
  padding: 6px 14px;
  border-radius: 50px;
  font-size: 11px;
  font-weight: 700;
  color: rgba(255, 255, 255, 0.8);
  margin-bottom: 24px;
  text-transform: uppercase;
  letter-spacing: 1px;
}
.kalkulator-title {
  font-size: 36px;
  font-weight: 800;
  color: #fff;
  margin-bottom: 12px;
}
.kalkulator-title span {
  color: #3B82F6; /* Blue as seen in image */
}
.kalkulator-subtitle {
  font-size: 14px;
  color: rgba(255, 255, 255, 0.5);
  max-width: 600px;
  margin: 0 auto 50px;
  line-height: 1.6;
}

.kalkulator-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 24px;
  text-align: left;
}
@media (max-width: 768px) {
  .kalkulator-grid {
    grid-template-columns: repeat(2, 1fr);
  }
}
@media (max-width: 480px) {
  .kalkulator-grid {
    grid-template-columns: 1fr;
  }
}

.kalkulator-card {
  background: #141618;
  border: 1px solid rgba(255, 255, 255, 0.05);
  border-radius: 16px;
  padding: 24px;
  display: flex;
  flex-direction: column;
  gap: 16px;
  transition: all 0.3s ease;
  text-decoration: none;
}
.kalkulator-card:hover {
  transform: translateY(-5px);
  border-color: rgba(59, 130, 246, 0.4);
  box-shadow: 0 10px 40px rgba(0, 0, 0, 0.4);
  background: #1a1c1e;
}

.kal-icon-box {
  width: 44px;
  height: 44px;
  background: rgba(59, 130, 246, 0.1);
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #3B82F6;
  font-size: 20px;
}

.kal-badge {
  display: inline-block;
  background: rgba(255, 255, 255, 0.05);
  padding: 4px 10px;
  border-radius: 6px;
  font-size: 10px;
  font-weight: 700;
  color: rgba(255, 255, 255, 0.8);
  width: fit-content;
}

.kal-title {
  font-size: 16px;
  font-weight: 800;
  color: #fff;
}
.kal-desc {
  font-size: 13px;
  color: rgba(255, 255, 255, 0.5);
  line-height: 1.6;
  flex: 1; /* Pushes the link to bottom */
}
.kal-link {
  font-size: 13px;
  font-weight: 700;
  color: #3B82F6;
  display: flex;
  align-items: center;
  gap: 6px;
  margin-top: 8px;
}
.kalkulator-card:hover .kal-link {
  color: #60A5FA;
}
</style>

<div class="kalkulator-container">
  <div class="kalkulator-badge-top">
    <i class="fa fa-wrench"></i> Tools
  </div>
  
  <h1 class="kalkulator-title">Kalkulator <span>Gaming</span></h1>
  <p class="kalkulator-subtitle">
    Kumpulan tools dan kalkulator untuk membantu kamu menghitung kebutuhan gaming. Gratis dan mudah digunakan!
  </p>

  <div class="kalkulator-grid">
    <!-- Card 1: Winrate -->
    <a href="<?= base_url('kalkulator/winrate') ?>" class="kalkulator-card">
      <div class="kal-icon-box">
        <i class="fa-solid fa-circle-dot"></i>
      </div>
      <div class="kal-badge"><i class="fa fa-gamepad"></i> Mobile Legends</div>
      <div class="kal-title">Kalkulator Winrate</div>
      <div class="kal-desc">
        Hitung win rate Mobile Legends kamu. Masukkan jumlah match dan menang untuk mengetahui persentase kemenangan.
      </div>
      <div class="kal-link">Gunakan <i class="fa fa-chevron-right" style="font-size:10px;"></i></div>
    </a>

    <!-- Card 2: Magic Wheel -->
    <a href="<?= base_url('kalkulator/magic-wheel') ?>" class="kalkulator-card">
      <div class="kal-icon-box">
        <i class="fa-solid fa-wand-magic-sparkles"></i>
      </div>
      <div class="kal-badge"><i class="fa fa-gamepad"></i> Mobile Legends</div>
      <div class="kal-title">Kalkulator Magic Wheel</div>
      <div class="kal-desc">
        Hitung estimasi biaya spin Magic Wheel untuk mendapatkan skin yang kamu inginkan di Mobile Legends.
      </div>
      <div class="kal-link">Gunakan <i class="fa fa-chevron-right" style="font-size:10px;"></i></div>
    </a>

    <!-- Card 3: Zodiac -->
    <a href="<?= base_url('kalkulator/zodiac') ?>" class="kalkulator-card">
      <div class="kal-icon-box">
        <i class="fa-regular fa-star"></i>
      </div>
      <div class="kal-badge"><i class="fa fa-gamepad"></i> Mobile Legends</div>
      <div class="kal-title">Kalkulator Zodiac</div>
      <div class="kal-desc">
        Hitung estimasi biaya untuk mendapatkan skin Zodiac impianmu di Mobile Legends.
      </div>
      <div class="kal-link">Gunakan <i class="fa fa-chevron-right" style="font-size:10px;"></i></div>
    </a>
  </div>
</div>

<?= $this->endSection() ?>
