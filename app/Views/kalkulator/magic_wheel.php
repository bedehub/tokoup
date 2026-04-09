<?= $this->extend('template') ?>
<?= $this->section('content') ?>

<style>
/* CSS is identically structured to zodiac for consistency */
.kal-detail-container { max-width: 800px; margin: 0 auto; padding: 40px 20px; }
.kal-breadcrumb { font-size: 13px; color: rgba(255, 255, 255, 0.5); margin-bottom: 24px; }
.kal-breadcrumb a { color: rgba(255, 255, 255, 0.5); text-decoration: none; }
.kal-breadcrumb a:hover { color: #fff; }
.kal-badge { display: inline-block; background: rgba(255, 255, 255, 0.05); padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; color: rgba(255, 255, 255, 0.8); margin-bottom: 12px; }
.kal-title { font-size: 32px; font-weight: 800; color: #fff; margin-bottom: 12px; }
.kal-title span { color: #3B82F6; }
.kal-subtitle { font-size: 14px; color: rgba(255, 255, 255, 0.7); line-height: 1.6; margin-bottom: 30px; }
.kal-price-box { background: #141618; border: 1px solid rgba(255, 255, 255, 0.05); border-radius: 12px; padding: 24px; display: grid; grid-template-columns: 1fr 1fr; text-align: center; margin-bottom: 24px; }
.price-col:first-child { border-right: 1px solid rgba(255, 255, 255, 0.05); }
.price-label { font-size: 12px; color: rgba(255, 255, 255, 0.4); margin-bottom: 4px; }
.price-val { font-size: 16px; font-weight: 700; color: #3B82F6; }
.kal-main-box { background: #141618; border: 1px solid rgba(255, 255, 255, 0.05); border-radius: 12px; padding: 24px; margin-bottom: 24px; }
.kal-box-title { font-size: 16px; font-weight: 700; color: #fff; margin-bottom: 20px; display: flex; align-items: center; gap: 8px; }
.kal-box-title i { color: #3B82F6; }
.kal-form-group { margin-bottom: 16px; }
.kal-label { font-size: 13px; font-weight: 600; color: #fff; margin-bottom: 8px; display: block; }
.kal-input { width: 100%; background: #0d0f11; border: 1px solid rgba(255, 255, 255, 0.1); padding: 12px 16px; border-radius: 8px; color: #fff; font-size: 14px; font-family: inherit; outline: none; }
.kal-input:focus { border-color: #3B82F6; }
.kal-hint { font-size: 11px; color: rgba(255, 255, 255, 0.4); margin-top: 6px; }
.kal-actions { display: flex; gap: 12px; margin-top: 24px; }
.btn-hitung { flex: 1; background: #3B82F6; color: #fff; border: none; border-radius: 8px; padding: 12px; font-size: 14px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; transition: all 0.2s; }
.btn-hitung:hover { background: #2563EB; }
.btn-reset { background: transparent; border: 1px solid rgba(255, 255, 255, 0.1); color: #fff; width: 44px; border-radius: 8px; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s; }
.btn-reset:hover { background: rgba(255, 255, 255, 0.05); }
.kal-result { display: none; background: rgba(59, 130, 246, 0.1); border: 1px solid rgba(59, 130, 246, 0.3); padding: 16px; border-radius: 8px; margin-top: 20px; }
.result-text { font-size: 14px; color: #fff; line-height: 1.6; }
.result-highlight { font-weight: 800; color: #3B82F6; }
.kal-info-box { background: #141618; border: 1px solid rgba(255, 255, 255, 0.05); border-radius: 12px; padding: 24px; }
.kal-info-title { font-size: 14px; font-weight: 700; color: #fff; margin-bottom: 16px; display: flex; align-items: center; gap: 8px; }
.kal-info-title i { color: #3B82F6; }
.kal-info-list { list-style: none; padding: 0; margin: 0; }
.kal-info-list li { font-size: 13px; color: rgba(255, 255, 255, 0.5); margin-bottom: 8px; padding-left: 16px; position: relative; }
.kal-info-list li::before { content: ''; position: absolute; left: 0; top: 7px; width: 4px; height: 4px; background: rgba(255, 255, 255, 0.3); border-radius: 50%; }
</style>

<div class="kal-detail-container">
  <div class="kal-breadcrumb">
    <a href="<?= base_url('kalkulator') ?>">Kalkulator</a> <i class="fa fa-chevron-right" style="font-size:8px; margin:0 8px;"></i> <span style="color:#fff;">Magic Wheel</span>
  </div>
  
  <div class="kal-badge"><i class="fa fa-gamepad"></i> Mobile Legends</div>
  <h1 class="kal-title">Kalkulator <span>Magic Wheel</span></h1>
  <p class="kal-subtitle">
    Hitung estimasi diamond yang dibutuhkan untuk mendapatkan grand prize Magic Wheel. Grand prize dijamin di spin ke-200.
  </p>

  <div class="kal-price-box">
    <div class="price-col">
      <div class="price-label">1x Spin</div>
      <div class="price-val">60 Diamond</div>
    </div>
    <div class="price-col">
      <div class="price-label">5x Spin</div>
      <div class="price-val">270 Diamond</div>
    </div>
  </div>

  <div class="kal-main-box">
    <div class="kal-box-title"><i class="fa-solid fa-wand-magic-sparkles"></i> Hitung Biaya Magic Wheel</div>
    
    <div class="kal-form-group">
      <label class="kal-label">Jumlah Spin Saat Ini</label>
      <input type="number" id="spin_saat_ini" class="kal-input" placeholder="Contoh: 50" min="0" max="199">
      <div class="kal-hint">Cek di bagian kiri bawah Magic Wheel (0-199)</div>
    </div>

    <div class="kal-actions">
      <button class="btn-hitung" onclick="calculateMagicWheel()">
        <i class="fa-solid fa-wand-magic-sparkles"></i> Hitung
      </button>
      <button class="btn-reset" onclick="resetMagicWheel()">
        <i class="fa-solid fa-arrows-rotate"></i>
      </button>
    </div>
    
    <div class="kal-result" id="result-magic"></div>
  </div>

  <div class="kal-info-box">
    <div class="kal-info-title"><i class="fa-solid fa-circle-info"></i> Tentang Magic Wheel</div>
    <ul class="kal-info-list">
      <li>Magic Wheel memberikan grand prize yang dijamin di spin ke-200</li>
      <li>Harga 1x spin adalah 60 diamond, 5x spin adalah 270 diamond</li>
      <li>Gunakan 5x spin untuk menghemat diamond</li>
      <li>Potion (gratis spin) bisa didapat dari event tertentu</li>
      <li>Progress spin akan di-reset setelah mendapat grand prize</li>
    </ul>
  </div>
</div>

<script>
function calculateMagicWheel() {
  const spinInput = document.getElementById('spin_saat_ini').value;
  const resultBox = document.getElementById('result-magic');
  
  if (spinInput === '' || isNaN(spinInput) || spinInput < 0 || spinInput > 199) {
    resultBox.innerHTML = '<div class="result-text" style="color:#ef4444;">Input tidak valid. Masukkan angka antara 0 hingga 199.</div>';
    resultBox.style.display = 'block';
    return;
  }
  
  const currentSpin = parseInt(spinInput);
  const remainingSpin = 200 - currentSpin;
  const num5x = Math.floor(remainingSpin / 5);
  const num1x = remainingSpin % 5;
  const totalDiamond = (num5x * 270) + (num1x * 60);
  
  let resultHtml = '<div class="result-text">';
  resultHtml += 'Sisa spin yang dibutuhkan: <span class="result-highlight">' + remainingSpin + ' Spin</span><br>';
  resultHtml += 'Kombinasi terbaik: <span class="result-highlight">' + num5x + 'x (5x Spin) + ' + num1x + 'x (1x Spin)</span><br>';
  resultHtml += 'Estimasi Diamond dibutuhkan: <span class="result-highlight">' + totalDiamond + ' Diamond</span>';
  resultHtml += '</div>';
  
  resultBox.innerHTML = resultHtml;
  resultBox.style.display = 'block';
}

function resetMagicWheel() {
  document.getElementById('spin_saat_ini').value = '';
  document.getElementById('result-magic').style.display = 'none';
}
</script>

<?= $this->endSection() ?>
