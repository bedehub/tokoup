<?= $this->extend('template') ?>
<?= $this->section('content') ?>

<style>
.help-container {
  max-width: 1000px;
  margin: 0 auto;
  padding: 60px 20px;
}
.help-header {
  text-align: center;
  margin-bottom: 40px;
}
.help-title {
  font-size: 36px;
  font-weight: 800;
  color: #fff;
  margin-bottom: 12px;
}
.help-title span { color: #3B82F6; }
.help-subtitle {
  font-size: 14px;
  color: rgba(255,255,255,0.5);
  max-width: 600px;
  margin: 0 auto;
  line-height: 1.6;
}

.help-search-container {
  max-width: 600px;
  margin: 0 auto 40px;
  position: relative;
}
.help-search-container i {
  position: absolute;
  left: 20px;
  top: 50%;
  transform: translateY(-50%);
  color: rgba(255,255,255,0.4);
  font-size: 16px;
}
.help-search-input {
  width: 100%;
  background: rgba(255,255,255,0.05);
  border: 1px solid rgba(255,255,255,0.1);
  padding: 16px 20px 16px 48px;
  border-radius: 12px;
  color: #fff;
  font-family: inherit;
  font-size: 15px;
  outline: none;
  transition: all 0.3s ease;
}
.help-search-input:focus {
  border-color: #3B82F6;
  background: rgba(59,130,246,0.05);
  box-shadow: 0 0 0 4px rgba(59,130,246,0.1);
}

.help-layout {
  display: flex;
  gap: 30px;
  align-items: flex-start;
}
.help-sidebar {
  width: 260px;
  flex-shrink: 0;
  display: flex;
  flex-direction: column;
  gap: 8px;
}
.help-content {
  flex: 1;
}

.cat-btn {
  background: rgba(255,255,255,0.03);
  border: 1px solid rgba(255,255,255,0.05);
  padding: 16px 20px;
  border-radius: 12px;
  color: #fff;
  font-size: 14px;
  font-weight: 600;
  display: flex;
  align-items: center;
  justify-content: space-between;
  cursor: pointer;
  transition: all 0.2s;
  text-align: left;
}
.cat-btn-left {
  display: flex;
  align-items: center;
  gap: 12px;
  color: rgba(255,255,255,0.8);
}
.cat-btn:hover {
  background: rgba(255,255,255,0.06);
}
.cat-btn.active {
  background: #3B82F6;
  border-color: #3B82F6;
}
.cat-btn.active .cat-btn-left { color: #fff; }
.cat-badge {
  background: rgba(0,0,0,0.2);
  color: #fff;
  font-size: 11px;
  width: 24px; height: 24px;
  display: flex; align-items: center; justify-content: center;
  border-radius: 50%;
}
.cat-btn.active .cat-badge { background: rgba(255,255,255,0.2); }

.faq-box {
  background: #141618;
  border: 1px solid rgba(255,255,255,0.05);
  border-radius: 12px;
  overflow: hidden;
}
.faq-box-header {
  padding: 20px 24px;
  border-bottom: 1px solid rgba(255,255,255,0.05);
  font-size: 16px;
  font-weight: 700;
  color: #fff;
  display: flex;
  align-items: center;
  gap: 10px;
}
.faq-box-header i { color: #3B82F6; }

.faq-item {
  border-bottom: 1px solid rgba(255,255,255,0.05);
}
.faq-item:last-child { border-bottom: none; }
.faq-question {
  width: 100%;
  text-align: left;
  background: transparent;
  border: none;
  padding: 20px 24px;
  font-size: 14px;
  font-weight: 600;
  color: rgba(255,255,255,0.8);
  cursor: pointer;
  display: flex;
  justify-content: space-between;
  align-items: center;
  transition: all 0.2s;
  font-family: inherit;
}
.faq-question:hover { color: #fff; background: rgba(255,255,255,0.02); }
.faq-question i {
  font-size: 12px;
  color: rgba(255,255,255,0.4);
  transition: transform 0.3s;
}
.faq-answer {
  display: none;
  padding: 0 24px 20px;
  font-size: 14px;
  color: rgba(255,255,255,0.5);
  line-height: 1.6;
}
.faq-item.open .faq-answer { display: block; }
.faq-item.open .faq-question { color: #3B82F6; }
.faq-item.open .faq-question i { transform: rotate(180deg); color: #3B82F6; }

@media (max-width: 768px) {
  .help-layout { flex-direction: column; }
  .help-sidebar { width: 100%; }
}

.help-footer {
  margin-top: 40px;
  background: #141618;
  border: 1px solid rgba(255,255,255,0.05);
  border-radius: 12px;
  padding: 40px 20px;
  text-align: center;
}
.help-footer-icon {
  width: 48px; height: 48px;
  background: rgba(59,130,246,0.1);
  color: #3B82F6;
  font-size: 20px;
  border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  margin: 0 auto 16px;
}
.help-footer-title {
  font-size: 18px;
  font-weight: 700;
  color: #fff;
  margin-bottom: 12px;
}
.help-footer-desc {
  font-size: 14px;
  color: rgba(255,255,255,0.5);
  margin-bottom: 24px;
  max-width: 400px;
  margin-inline: auto;
  line-height: 1.5;
}
.btn-contact {
  display: inline-block;
  background: transparent;
  color: #3B82F6;
  border: 1px solid #3B82F6;
  padding: 10px 24px;
  border-radius: 24px;
  font-size: 14px;
  font-weight: 600;
  text-decoration: none;
  transition: all 0.2s;
}
.btn-contact:hover {
  background: #3B82F6;
  color: #fff;
}
</style>

<div class="help-container">
  <div class="help-header">
    <h1 class="help-title">Pusat <span>Bantuan</span></h1>
    <p class="help-subtitle">Temukan jawaban untuk pertanyaan yang sering ditanyakan. Jika tidak menemukan jawaban yang Anda cari, jangan ragu untuk menghubungi kami.</p>
  </div>
  
  <div class="help-search-container">
    <i class="fa fa-search"></i>
    <input type="text" class="help-search-input" id="faqSearch" placeholder="Cari pertanyaan...">
  </div>

  <div class="help-layout">
    <div class="help-sidebar" id="catList">
      <!-- Categories rendered via JS -->
    </div>
    
    <div class="help-content">
      <div class="faq-box">
        <div class="faq-box-header" id="faqTitle">
          <!-- Title rendered via JS -->
        </div>
        <div id="faqList">
          <!-- FAQs rendered via JS -->
        </div>
      </div>
    </div>
  </div>

    <div class="help-footer">
    <div class="help-footer-icon"><i class="fa-solid fa-message"></i></div>
    <h3 class="help-footer-title"><?= !empty($web['help_footer_title']) ? $web['help_footer_title'] : 'Masih butuh bantuan?' ?></h3>
    <p class="help-footer-desc"><?= !empty($web['help_footer_desc']) ? $web['help_footer_desc'] : 'Tim customer service kami siap membantu Anda 24/7. Jangan ragu untuk menghubungi kami!' ?></p>
    <a href="<?= base_url('kontak') ?>" class="btn-contact"><?= !empty($web['help_footer_btn']) ? $web['help_footer_btn'] : 'Hubungi Kami' ?></a>
  </div>
</div>

<script>
const faqsData = <?= json_encode($bantuan) ?>;
const catIcons = {
  'Umum': 'fa-circle-info',
  'Top Up': 'fa-gamepad',
  'Pembayaran': 'fa-wallet',
  'Pengembalian Dana': 'fa-money-bill-transfer',
  'Akun': 'fa-user',
  'Promo': 'fa-gift'
};

const faqs = [];
const grouped = {};

faqsData.forEach(item => {
  if (!grouped[item.kategori]) {
    grouped[item.kategori] = [];
  }
  grouped[item.kategori].push({ q: item.pertanyaan, a: item.jawaban });
});

// Urutan kategori default jika ada
const defaultCatOrder = ['Umum', 'Top Up', 'Pembayaran', 'Pengembalian Dana', 'Akun', 'Promo'];

defaultCatOrder.forEach(cat => {
  if (grouped[cat]) {
    faqs.push({
      category: cat,
      icon: catIcons[cat],
      items: grouped[cat]
    });
    delete grouped[cat];
  }
});

// Masukkan kategori sisa jika admin menambahkan kategori baru yang tidak ada di list default
for (const [category, items] of Object.entries(grouped)) {
  faqs.push({
    category: category,
    icon: 'fa-circle-question',
    items: items
  });
}

let currentCat = faqs.length > 0 ? faqs[0].category : '';

function renderCategories() {
  const container = document.getElementById('catList');
  container.innerHTML = '';
  faqs.forEach(cat => {
    const btn = document.createElement('button');
    btn.className = `cat-btn ${cat.category === currentCat ? 'active' : ''}`;
    btn.onclick = () => {
      document.getElementById('faqSearch').value = '';
      currentCat = cat.category;
      renderCategories();
      renderFAQs();
    };
    btn.innerHTML = `
      <div class="cat-btn-left">
        <i class="fa-solid ${cat.icon}"></i> ${cat.category}
      </div>
      <div class="cat-badge">${cat.items.length}</div>
    `;
    container.appendChild(btn);
  });
}

function renderFAQs(filterQuery = '') {
  const titleBox = document.getElementById('faqTitle');
  const listContainer = document.getElementById('faqList');
  listContainer.innerHTML = '';

  let itemsToRender = [];
  let headerHTML = '';

  if (filterQuery) {
    headerHTML = `<i class="fa-solid fa-search"></i> Hasil Pencarian`;
    faqs.forEach(cat => {
      cat.items.forEach(item => {
        if (item.q.toLowerCase().includes(filterQuery.toLowerCase()) || 
            item.a.toLowerCase().includes(filterQuery.toLowerCase())) {
          itemsToRender.push(item);
        }
      });
    });
    
    // Deactivate all sidebar buttons when searching
    document.querySelectorAll('.cat-btn').forEach(b => b.classList.remove('active'));
  } else {
    const selectedCat = faqs.find(c => c.category === currentCat);
    headerHTML = `<i class="fa-solid ${selectedCat.icon}"></i> ${selectedCat.category}`;
    itemsToRender = selectedCat.items;
  }

  titleBox.innerHTML = headerHTML;

  if (itemsToRender.length === 0) {
    listContainer.innerHTML = '<div style="padding: 30px; text-align: center; color: rgba(255,255,255,0.4); font-size: 14px;">Tidak menemukan pertanyaan terkait.</div>';
    return;
  }

  itemsToRender.forEach((item, index) => {
    const el = document.createElement('div');
    el.className = 'faq-item';
    el.innerHTML = `
      <button class="faq-question">
        ${item.q}
        <i class="fa-solid fa-chevron-down"></i>
      </button>
      <div class="faq-answer">${item.a}</div>
    `;
    
    const btn = el.querySelector('.faq-question');
    btn.onclick = () => {
      el.classList.toggle('open');
    };
    
    listContainer.appendChild(el);
  });
}

document.getElementById('faqSearch').addEventListener('input', (e) => {
  renderFAQs(e.target.value);
});

// Init
renderCategories();
renderFAQs();

</script>

<?= $this->endSection() ?>
