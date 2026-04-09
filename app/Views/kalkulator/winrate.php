<?= $this->extend('template') ?>
<?= $this->section('content') ?>

<style>
/* CSS is identically structured */
.kal-detail-container { max-width: 800px; margin: 0 auto; padding: 40px 20px; }
.kal-breadcrumb { font-size: 13px; color: rgba(255, 255, 255, 0.5); margin-bottom: 24px; }
.kal-breadcrumb a { color: rgba(255, 255, 255, 0.5); text-decoration: none; }
.kal-breadcrumb a:hover { color: #fff; }
.kal-badge { display: inline-block; background: rgba(255, 255, 255, 0.05); padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; color: rgba(255, 255, 255, 0.8); margin-bottom: 12px; }
.kal-title { font-size: 32px; font-weight: 800; color: #fff; margin-bottom: 12px; }
.kal-title span { color: #3B82F6; }
.kal-subtitle { font-size: 14px; color: rgba(255, 255, 255, 0.7); line-height: 1.6; margin-bottom: 30px; }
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
    <a href="<?= base_url('kalkulator') ?>">Kalkulator</a> <i class="fa fa-chevron-right" style="font-size:8px; margin:0 8px;"></i> <span style="color:#fff;">Winrate</span>
  </div>
  
  <div class="kal-badge"><i class="fa fa-gamepad"></i> Mobile Legends</div>
  <h1 class="kal-title">Kalkulator <span>Winrate</span></h1>
  <p class="kal-subtitle">
    Hitung win rate kamu saat ini dan berapa match yang dibutuhkan untuk mencapai target winrate yang diinginkan.
  </p>

  <div class="kal-main-box">
    <div class="kal-box-title"><i class="fa-solid fa-circle-dot"></i> Hitung Winrate</div>
    
    <div class="kal-form-group">
      <label class="kal-label">Total Match</label>
      <input type="number" id="t_match" class="kal-input" placeholder="Contoh: 1000" min="1">
    </div>
    
    <div class="kal-form-group">
      <label class="kal-label">Total Menang (Win)</label>
      <input type="number" id="t_win" class="kal-input" placeholder="Contoh: 550" min="0">
    </div>

    <div class="kal-form-group">
      <label class="kal-label">Target Winrate (%)</label>
      <input type="number" id="t_wr" class="kal-input" placeholder="Contoh: 60" min="0" max="100" step="0.1">
    </div>

    <div class="kal-actions">
      <button class="btn-hitung" onclick="calculateWR()">
        <i class="fa-solid fa-circle-dot"></i> Hitung
      </button>
      <button class="btn-reset" onclick="resetWR()">
        <i class="fa-solid fa-arrows-rotate"></i>
      </button>
    </div>
    
    <div class="kal-result" id="result-wr"></div>
  </div>

  <div class="kal-info-box">
    <div class="kal-info-title"><i class="fa-solid fa-circle-info"></i> Cara Menggunakan</div>
    <ul class="kal-info-list">
      <li>Buka profil Mobile Legends kamu</li>
      <li>Lihat total match dan total win di statistik</li>
      <li>Masukkan angka tersebut di kolom yang tersedia</li>
      <li>Masukkan target winrate yang kamu inginkan</li>
      <li>Klik "Hitung" untuk melihat hasilnya</li>
    </ul>
  </div>
</div>

<script>
function calculateWR() {
  const matchInput = document.getElementById('t_match').value;
  const winInput = document.getElementById('t_win').value;
  const targetInput = document.getElementById('t_wr').value;
  const resultBox = document.getElementById('result-wr');
  
  if (!matchInput || !winInput || !targetInput) {
    showError('Semua kolom harus diisi.');
    return;
  }
  
  const totalMatch = parseFloat(matchInput);
  const totalWin = parseFloat(winInput);
  const targetWR = parseFloat(targetInput);
  
  if (totalMatch < totalWin) {
    showError('Total Win tidak boleh lebih dari Total Match.');
    return;
  }
  if (targetWR < 0 || targetWR > 100) {
    showError('Target Winrate harus antara 0 dan 100.');
    return;
  }
  
  const currentWR = (totalWin / totalMatch) * 100;
  
  let resultHtml = '<div class="result-text">';
  resultHtml += 'Winrate Anda saat ini: <span class="result-highlight">' + currentWR.toFixed(2) + '%</span><br><br>';
  
  if (targetWR === 100 && currentWR < 100) {
    resultHtml += '<span style="color:#ef4444;">Anda tidak bisa mencapai target 100% winrate karena sudah pernah mengalami kekalahan.</span>';
  } else if (targetWR > currentWR) {
    // calculate wins needed
    const requiredWins = Math.ceil((100 * totalWin - targetWR * totalMatch) / (targetWR - 100));
    if (requiredWins <= 0 && currentWR < targetWR) {
      resultHtml += '<span style="color:#ef4444;">Angka tidak realistis atau terdapat kesalahaan perhitungan matematis.</span>';
    } else {
      resultHtml += 'Kamu memerlukan <span class="result-highlight">' + requiredWins + ' match</span> kemenangan secara beruntun (tanpa kalah) agar winrate menjadi <span class="result-highlight">' + targetWR + '%</span>';
    }
  } else if (targetWR < currentWR) {
    // calculate loses needed
    // (w) / (t + lose) * 100 = tw
    // 100w = tw(t + lose) => lose = (100w - tw*t) / tw
    if (targetWR === 0) {
       resultHtml += '<span style="color:#ef4444;">Kamu tidak bisa mendapat Winrate 0% karena kamu sudah pernah menang.</span>';
    } else {
      const requiredLoses = Math.ceil(((100 * totalWin) - (targetWR * totalMatch)) / targetWR);
      resultHtml += 'Kamu memerlukan <span class="result-highlight">' + requiredLoses + ' match</span> kekalahan berturut-turut agar winrate turun menjadi <span class="result-highlight">' + targetWR + '%</span>';
    }
  } else {
    resultHtml += 'Selamat! Winrate Anda sudah sesuai dengan target.';
  }
  
  resultHtml += '</div>';
  resultBox.innerHTML = resultHtml;
  resultBox.style.display = 'block';
}

function showError(msg) {
  const resultBox = document.getElementById('result-wr');
  resultBox.innerHTML = '<div class="result-text" style="color:#ef4444;">' + msg + '</div>';
  resultBox.style.display = 'block';
}

function resetWR() {
  document.getElementById('t_match').value = '';
  document.getElementById('t_win').value = '';
  document.getElementById('t_wr').value = '';
  document.getElementById('result-wr').style.display = 'none';
}
</script>

<?= $this->endSection() ?>
