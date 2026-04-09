<?= $this->extend('template') ?>
<?= $this->section('content') ?>

<style>
.news-detail-container {
    max-width: 900px;
    margin: 60px auto;
    padding: 0 16px;
}
.news-detail-header {
    margin-bottom: 40px;
}
.news-detail-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--accent);
    text-decoration: none;
    font-size: 14px;
    font-weight: 700;
    margin-bottom: 24px;
    transition: transform 0.2s;
}
.news-detail-back:hover {
    transform: translateX(-5px);
}
.news-detail-date {
    font-size: 12px;
    color: rgba(255,255,255,0.4);
    text-transform: uppercase;
    letter-spacing: 2px;
    font-weight: 700;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.news-detail-date::before {
    content: '';
    width: 20px;
    height: 2px;
    background: var(--accent);
}
.news-detail-title {
    font-size: 36px;
    line-height: 1.2;
    font-weight: 900;
    color: #fff;
    margin-bottom: 30px;
    letter-spacing: -1px;
}
@media (max-width: 640px) {
    .news-detail-title { font-size: 28px; }
}

.news-detail-banner {
    width: 100%;
    border-radius: 24px;
    overflow: hidden;
    margin-bottom: 40px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.5);
    border: 1px solid rgba(255,255,255,0.1);
}
.news-detail-banner img {
    width: 100%;
    height: auto;
    display: block;
}

.news-detail-content {
    font-size: 17px;
    line-height: 1.8;
    color: rgba(255,255,255,0.8);
    font-family: 'Inter', sans-serif;
}
.news-detail-content p {
    margin-bottom: 24px;
}
.news-detail-content h2, .news-detail-content h3 {
    color: #fff;
    margin: 40px 0 20px;
    font-weight: 800;
}
</style>

<div class="news-detail-container reveal">
    <div class="news-detail-header text-center sm:text-left">
        <a href="<?= base_url('news') ?>" class="news-detail-back">
            <i class="fa fa-arrow-left"></i> Kembali ke Berita
        </a>
        <div class="news-detail-date">
            <?= date('d F Y', strtotime($berita['created_at'])) ?>
        </div>
        <h1 class="news-detail-title">
            <?= $berita['judul'] ?>
        </h1>
    </div>

    <div class="news-detail-banner">
        <img src="<?= base_url('img/berita/' . $berita['gambar']) ?>" alt="<?= $berita['judul'] ?>">
    </div>

    <div class="news-detail-content">
        <?= $berita['deskripsi'] ?>
    </div>
</div>

<?= $this->endSection() ?>