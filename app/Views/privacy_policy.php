<?= $this->extend('template') ?>
<?= $this->section('content') ?>

<style>
    .glass-container {
        position: relative;
        overflow: hidden;
        border-radius: 30px;
        background: rgba(26, 28, 30, 0.9);
        border: 1px solid rgba(255, 255, 255, 0.05);
        padding: 60px 40px;
    }
    .glow-dot {
        position: absolute;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, var(--accent) 0%, transparent 70%);
        opacity: 0.1;
        filter: blur(60px);
        z-index: 0;
    }
    .dot-top { top: -100px; right: -100px; }
    .dot-bottom { bottom: -100px; left: -100px; }
    
    .section-title {
        color: #fff;
        font-size: 1.5rem;
        font-weight: 800;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 12px;
        border-left: 4px solid var(--accent);
        padding-left: 20px;
    }
    .policy-content {
        position: relative;
        z-index: 1;
    }
    .policy-paragraph {
        color: rgba(255, 255, 255, 0.6);
        font-size: 16px;
        line-height: 1.8;
        margin-bottom: 40px;
    }
    .highlight-card {
        background: rgba(255, 255, 255, 0.02);
        border-radius: 20px;
        padding: 30px;
        margin: 30px 0;
        border-right: 1px solid rgba(255, 255, 255, 0.03);
    }
    .page-title-gradient {
        background: linear-gradient(to right, #fff, rgba(255,255,255,0.4));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-weight: 900;
        letter-spacing: -1px;
    }
    @media (max-width: 768px) {
        .glass-container { padding: 40px 20px; }
    }
</style>

<div class="max-w-4xl mx-auto px-4 py-20">
    <div class="text-center mb-16 animate__animated animate__fadeIn">
        <h1 class="text-5xl md:text-7xl page-title-gradient mb-6">Privacy Policy</h1>
        <div class="h-1 w-24 bg-[var(--accent)] mx-auto rounded-full"></div>
    </div>

    <div class="glass-container animate__animated animate__fadeInUp">
        <div class="glow-dot dot-top"></div>
        <div class="glow-dot dot-bottom"></div>
        
        <div class="policy-content">
            <?php if (!empty($web['privacy_policy'])): ?>
                <div class="prose prose-invert max-w-none policy-paragraph">
                    <?= nl2br($web['privacy_policy']) ?>
                </div>
            <?php else: ?>
                <div class="policy-item">
                    <h2 class="section-title">Introduction</h2>
                    <p class="policy-paragraph">Privacy of our users is paramount at <?= $web['web_title'] ?>. We are dedicated to maintaining the highest security protocols to safeguard your personal data while providing a seamless gaming top-up experience.</p>
                </div>

                <div class="highlight-card">
                    <h2 class="section-title">Data Collection</h2>
                    <p class="policy-paragraph">We collect necessary information to process your orders efficiently, including game identifiers (ID/Server), contact details (WhatsApp/Email), and transaction historical data.</p>
                </div>

                <div class="policy-item">
                    <h2 class="section-title">Data Usage Policy</h2>
                    <p class="policy-paragraph">Your information is used strictly for transactional processing, customer assistance, and critical security updates. <?= $web['web_title'] ?> operates under a strict anti-selling policy; your data will never be traded to third parties.</p>
                </div>
            <?php endif; ?>

            <div class="mt-16 pt-8 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-6">
                <p class="text-gray-500 text-sm">Last update: <?= date('F j, Y') ?></p>
                <div class="flex gap-4">
                    <a href="https://instagram.com/<?= $web['instagram'] ?>" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-white hover:bg-[var(--accent)] transition-all"><i class="fab fa-instagram"></i></a>
                    <a href="https://wa.me/<?= $web['whatsapp_cs'] ?>" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-white hover:bg-[var(--accent)] transition-all"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
