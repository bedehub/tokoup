<?= $this->extend('template') ?>
<?= $this->section('content') ?>

<style>
/* News Page Styling */
.news-page-container {
  max-width: 1280px;
  margin: 0 auto;
  padding: 60px 16px;
}
.news-page-header {
  margin-bottom: 40px;
  text-align: center;
}
.news-page-title {
  font-size: 32px;
  font-weight: 900;
  color: #fff;
  margin-bottom: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 16px;
  letter-spacing: -0.5px;
}
.news-page-title i {
  color: var(--accent);
}
.news-page-subtitle {
  font-size: 16px;
  color: rgba(255,255,255,0.4);
  max-width: 600px;
  margin: 0 auto;
}

.news-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 30px;
}
@media (max-width: 1024px) { .news-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 640px) { .news-grid { grid-template-columns: 1fr; gap: 24px; } }

.news-card {
  background: rgba(20, 22, 24, 0.4);
  backdrop-filter: blur(10px);
  -webkit-backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 24px;
  overflow: hidden;
  cursor: pointer;
  transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
  display: flex;
  flex-direction: column;
  position: relative;
  text-decoration: none;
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
  background: rgba(30, 32, 35, 0.7);
  border-color: rgba(255, 255, 255, 0.2);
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
  padding: 28px; 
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
  margin-bottom: 14px; 
  letter-spacing: 1.5px;
  display: flex;
  align-items: center;
  gap: 8px;
}
.news-date::before {
  content: '';
  width: 12px;
  height: 2px;
  background: var(--accent);
  border-radius: 2px;
}

.news-title { 
  font-size: 20px; 
  font-weight: 800; 
  color: #fff; 
  margin-bottom: 14px; 
  line-height: 1.4; 
  display: -webkit-box; 
  -webkit-line-clamp: 2; 
  -webkit-box-orient: vertical; 
  overflow: hidden;
  transition: color 0.3s;
}
.news-card:hover .news-title { color: var(--accent); }

.news-desc { 
  font-size: 14px; 
  color: rgba(255,255,255,0.5); 
  line-height: 1.7; 
  display: -webkit-box; 
  -webkit-line-clamp: 3; 
  -webkit-box-orient: vertical; 
  overflow: hidden; 
  margin-bottom: 24px;
}

.news-footer {
  margin-top: auto;
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 14px;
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

.empty-state {
  text-align: center;
  padding: 80px 20px;
  background: rgba(255,255,255,0.02);
  border: 1px dashed rgba(255,255,255,0.1);
  border-radius: 30px;
}
.empty-state i {
  font-size: 56px;
  margin-bottom: 24px;
  color: rgba(255,255,255,0.2);
}
.empty-state p {
  font-size: 18px;
  color: rgba(255,255,255,0.4);
}
</style>

<div class="news-page-container">
  <div class="news-page-header">
    <div class="news-page-title">
      <i class="fa fa-newspaper"></i> Blog & Artikel Terbaru
    </div>
    <p class="news-page-subtitle">Temukan tips and trik, promo menarik, dan berita terbaru seputar dunia game hanya disini.</p>
  </div>

  <?php if (empty($berita)): ?>
    <div class="empty-state stagger-reveal">
      <i class="fa fa-folder-open"></i>
      <p>Belum ada artikel yang diterbitkan saat ini.</p>
    </div>
  <?php else: ?>
    <div class="news-grid stagger-reveal">
      <?php foreach ($berita as $b) : ?>
        <a href="<?= base_url('news/' . $b['slug']) ?>" class="news-card">
          <div class="news-img">
            <img src="<?= base_url('img/berita/' . $b['gambar']) ?>" alt="<?= $b['judul'] ?>" loading="lazy">
          </div>
          <div class="news-body">
            <div class="news-date"><?= date('d M Y', strtotime($b['created_at'])) ?></div>
            <h3 class="news-title"><?= $b['judul'] ?></h3>
            <p class="news-desc"><?= substr(strip_tags($b['deskripsi']), 0, 150) ?>...</p>
            <div class="news-footer">
              Baca Selengkapnya <i class="fa fa-arrow-right"></i>
            </div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<?= $this->endSection() ?>
