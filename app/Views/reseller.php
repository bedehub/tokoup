<?= $this->extend('template') ?>
<?= $this->section('content') ?>
<style>
:root {
    --primary: #4F46E5;
    --primary-glow: rgba(79, 70, 229, 0.15);
    --card-bg: rgba(255, 255, 255, 0.03);
}

.reseller-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 100px 20px;
}
.reseller-header {
    text-align: center;
    margin-bottom: 80px;
}
.reseller-title {
    font-size: 42px;
    font-weight: 800;
    color: #fff;
    margin-bottom: 20px;
    letter-spacing: -1px;
}
.reseller-subtitle {
    font-size: 16px;
    color: rgba(255,255,255,0.5);
    max-width: 600px;
    margin: 0 auto;
}

.pricing-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 30px;
    align-items: stretch;
}

.pricing-card {
    background: var(--card-bg);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 32px;
    padding: 50px 35px;
    position: relative;
    display: flex;
    flex-direction: column;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}

.pricing-card:hover {
    transform: translateY(-10px);
    background: rgba(255,255,255,0.06);
    border-color: rgba(255,255,255,0.2);
    box-shadow: 0 30px 60px -12px rgba(0,0,0,0.5);
}

.pricing-card.featured {
    background: #fff;
    border: none;
}

.pricing-card.featured .card-level-name,
.pricing-card.featured .current-price,
.pricing-card.featured .feature-item span {
    color: #000;
}
.pricing-card.featured .old-price,
.pricing-card.featured .duration-label {
    color: rgba(0,0,0,0.4);
}

.pricing-card.featured .feature-item i {
    color: var(--primary);
}

.pricing-card.featured .btn-register {
    background: #000;
    color: #fff;
    border: none;
}

.card-icon {
    width: 48px;
    height: 48px;
    margin-bottom: 30px;
}

.card-level-name {
    font-size: 20px;
    font-weight: 700;
    color: #fff;
    margin-bottom: 40px;
}

.price-container {
    margin-bottom: 40px;
}
.old-price {
    font-size: 14px;
    color: rgba(255,255,255,0.3);
    text-decoration: line-through;
    margin-bottom: 8px;
    font-weight: 500;
}
.current-price {
    font-size: 34px;
    font-weight: 800;
    color: #fff;
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.duration-label {
    font-size: 14px;
    color: rgba(255,255,255,0.4);
    font-weight: 500;
    margin-top: 4px;
}

.feature-list {
    list-style: none;
    padding: 0;
    margin: 0 0 50px 0;
    flex-grow: 1;
}
.feature-item {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    margin-bottom: 20px;
    font-size: 14px;
    color: rgba(255,255,255,0.6);
}
.feature-item i {
    color: #fff;
    font-size: 14px;
    margin-top: 3px;
}

.btn-register {
    width: 100%;
    padding: 18px;
    border-radius: 20px;
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.1);
    color: #fff;
    font-size: 13px;
    font-weight: 700;
    text-align: center;
    text-decoration: none;
    transition: all 0.3s;
}
.btn-register:hover {
    background: #fff;
    color: #000;
}

.badge-popular {
    position: absolute;
    top: 25px;
    right: 25px;
    background: var(--primary);
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    padding: 6px 14px;
    border-radius: 100px;
}

@media (max-width: 1100px) {
    .pricing-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 700px) {
    .pricing-grid { grid-template-columns: 1fr; }
    .reseller-container { padding: 60px 20px; }
    .reseller-title { font-size: 32px; }
}

/* Animations */
.reveal { opacity: 0; transform: translateY(20px); transition: 0.8s all ease; }
.reveal.active { opacity: 1; transform: translateY(0); }
.stagger-reveal > * { opacity: 0; transform: translateY(20px); transition: 0.6s all ease; }
.stagger-reveal.active > * { opacity: 1; transform: translateY(0); }
<?php for($i=1; $i<=10; $i++): ?>
.stagger-reveal.active > *:nth-child(<?= $i ?>) { transition-delay: <?= $i*0.1 ?>s; }
<?php endfor; ?>
</style>

<div class="reseller-container">
    <div class="reseller-header reveal">
        <h1 class="reseller-title">Program Reseller</h1>
        <p class="reseller-subtitle">Satu akun untuk semua kebutuhan top up Anda dengan harga jauh lebih kompetitif.</p>
    </div>

    <div class="pricing-grid stagger-reveal">
        <?php foreach ($levels as $l) : ?>
            <div class="pricing-card <?= $l['is_featured'] ? 'featured' : '' ?>">
                <?php if ($l['is_featured']) : ?>
                    <div class="badge-popular">FAVORIT</div>
                <?php endif; ?>
                
                <img src="<?= $l['icon_url'] ?>" class="card-icon" alt="<?= $l['name'] ?>">
                
                <h3 class="card-level-name"><?= $l['name'] ?></h3>
                
                <div class="price-container">
                    <?php if ($l['old_price'] > 0) : ?>
                        <div class="old-price">Rp <?= number_format($l['old_price'], 0, ',', '.') ?></div>
                    <?php else : ?>
                        <div class="old-price" style="opacity: 0;">&nbsp;</div>
                    <?php endif; ?>
                    <div class="current-price">
                        <span>Rp <?= number_format($l['price'], 0, ',', '.') ?></span>
                        <?php if($l['duration']): ?>
                            <span class="duration-label">/ <?= $l['duration'] ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <ul class="feature-list">
                    <?php 
                    $features = explode("\n", $l['description']);
                    foreach ($features as $f) : 
                        if (trim($f) == "") continue;
                    ?>
                        <li class="feature-item">
                            <i class="fa-solid fa-check"></i>
                            <span><?= trim($f) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
                
                <a href="https://wa.me/<?= $web['whatsapp_cs'] ?>" class="btn-register">DAFTAR SEKARANG</a>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?= $this->endSection() ?>
