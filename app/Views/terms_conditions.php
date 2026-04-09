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
        border-right: 4px solid var(--accent);
        padding-right: 20px;
        text-align: right;
        justify-content: flex-end;
    }
    .tos-content {
        position: relative;
        z-index: 1;
    }
    .tos-paragraph {
        color: rgba(255, 255, 255, 0.6);
        font-size: 16px;
        line-height: 1.8;
        margin-bottom: 40px;
    }
    .agreement-box {
        background: linear-gradient(to right, rgba(255,255,255,0.03), transparent);
        border-radius: 24px;
        padding: 40px;
        border-left: 2px solid var(--accent);
        margin-top: 60px;
    }
    .page-title-gradient {
        background: linear-gradient(to bottom, #fff, rgba(255,255,255,0.5));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-weight: 900;
        letter-spacing: -2px;
    }
    @media (max-width: 768px) {
        .glass-container { padding: 40px 20px; }
    }
</style>

<div class="max-w-4xl mx-auto px-4 py-20">
    <div class="text-center mb-16 animate__animated animate__fadeIn">
        <h1 class="text-5xl md:text-7xl page-title-gradient mb-6">Terms of Service</h1>
        <p class="text-gray-500 uppercase tracking-widest text-xs font-bold">User Agreement & Guidelines</p>
    </div>

    <div class="glass-container animate__animated animate__fadeInUp">
        <div class="glow-dot dot-top"></div>
        <div class="glow-dot dot-bottom"></div>
        
        <div class="tos-content">
            <?php if (!empty($web['terms_conditions'])): ?>
                <div class="prose prose-invert max-w-none tos-paragraph">
                    <?= nl2br($web['terms_conditions']) ?>
                </div>
            <?php else: ?>
                <div class="tos-item">
                    <h2 class="section-title">General Agreement</h2>
                    <p class="tos-paragraph text-right">By accessing and using <?= $web['web_title'] ?>, you acknowledge that you have read, understood, and agreed to be bound by these Terms and Conditions in their entirety.</p>
                </div>

                <div class="tos-item mt-12">
                    <h2 class="section-title">Purchases</h2>
                    <p class="tos-paragraph text-right">All transactions processed are final. Refunds are only issued in cases of documented system failure on our part. Please verify all target identifiers before confirming payment.</p>
                </div>

                <div class="tos-item mt-12">
                    <h2 class="section-title">Liability</h2>
                    <p class="tos-paragraph text-right"><?= $web['web_title'] ?> is not responsible for incorrect user inputs. While we provide 24/7 automated processing, we are not liable for delays caused by third-party provider maintenance.</p>
                </div>
            <?php endif; ?>

            <div class="agreement-box">
                <h4 class="text-white font-bold mb-3 flex items-center gap-3">
                    <i class="fas fa-check-circle text-[var(--accent)]"></i> 
                    Acknowledgement
                </h4>
                <p class="text-gray-400 text-sm leading-relaxed">By continuing your transaction on this platform, you legally consent to all policies outlined above. We reserve the right to modify these terms at any time without prior notice.</p>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
