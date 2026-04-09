<?= $this->extend('admin/template') ?>
<?= $this->section('content') ?>

<style>
    :root {
        --accent: #FF9B42;
        --surface: #0a0c0e;
        --card-bg: rgba(255, 255, 255, 0.02);
        --border: rgba(255, 255, 255, 0.04);
        --text-dim: #94a3b8;
    }

    .edit-grid {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 24px;
        margin-top: 20px;
    }
    
    .clean-card {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: 20px;
        padding: 30px;
    }
    .card-title {
        font-size: 18px;
        font-weight: 800;
        margin-bottom: 30px;
        color: #fff;
    }

    .form-group {
        margin-bottom: 24px;
    }
    .form-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        color: var(--text-dim);
        letter-spacing: 1px;
        margin-bottom: 10px;
        display: block;
    }
    .read-only-box {
        background: rgba(255, 255, 255, 0.01);
        border: 1px solid var(--border);
        padding: 14px 18px;
        border-radius: 12px;
        color: #fff;
        font-size: 14px;
        font-weight: 600;
    }
    .modern-input {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid var(--border);
        border-radius: 12px;
        color: #fff;
        padding: 14px 18px;
        width: 100%;
        outline: none;
        transition: all 0.3s;
        font-size: 14px;
    }
    .modern-input:focus {
        border-color: var(--accent);
        background: rgba(255, 255, 255, 0.05);
    }
    
    .btn-main {
        background: var(--accent);
        color: #000;
        border: none;
        padding: 14px 32px;
        border-radius: 12px;
        font-weight: 800;
        font-size: 14px;
        transition: all 0.3s;
        cursor: pointer;
    }
    .btn-main:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(255, 155, 66, 0.2);
    }
    .btn-cancel {
        color: var(--text-dim);
        text-decoration: none;
        padding: 14px 20px;
        font-size: 14px;
        font-weight: 600;
    }
    .btn-cancel:hover { color: #fff; }

    .preview-placeholder {
        text-align: center;
        padding: 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        height: 100%;
    }
    .preview-stars {
        display: flex;
        justify-content: center;
        gap: 8px;
        margin-bottom: 20px;
    }
    .preview-stars i { font-size: 24px; transition: all 0.3s; }
    
    .rating-bubble {
        padding: 40px;
        border-radius: 20px;
        background: rgba(255, 155, 66, 0.03);
        border: 1px solid rgba(255, 155, 66, 0.1);
        margin-bottom: 30px;
    }
</style>

<div class="mb-5">
    <a href="<?= base_url('admin/testimoni') ?>" class="text-muted small text-decoration-none"><i class="fa fa-arrow-left mr-2"></i> Kembali ke daftar</a>
    <h1 class="h3 font-weight-bold mt-2">Edit Testimoni</h1>
</div>

<div class="edit-grid">
    <div class="clean-card">
        <h4 class="card-title">Informasi Ulasan</h4>
        <form action="<?= base_url('admin/testimoni/update/' . $testimoni['id']) ?>" method="POST">
            <div class="row g-3">
                <div class="col-md-6 form-group">
                    <label class="form-label">Order ID</label>
                    <div class="read-only-box text-warning"><?= $testimoni['order_id'] ?></div>
                </div>
                <div class="col-md-6 form-group">
                    <label class="form-label">WhatsApp</label>
                    <div class="read-only-box"><?= $testimoni['whatsapp'] ?></div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Game &amp; Produk</label>
                <div class="read-only-box"><?= $testimoni['game'] ?> — <?= $testimoni['produk'] ?></div>
            </div>

            <div class="form-group">
                <label class="form-label">Rating Bintang</label>
                <select name="rating" class="modern-input" id="rating-sel">
                    <?php for($i=1; $i<=5; $i++): ?>
                        <option value="<?= $i ?>" <?= $testimoni['rating'] == $i ? 'selected' : '' ?>><?= $i ?> Bintang</option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Isi Ulasan</label>
                <textarea name="ulasan" class="modern-input" rows="6" required id="ulasan-box"><?= $testimoni['ulasan'] ?></textarea>
            </div>

            <div class="d-flex align-items-center mt-5">
                <button type="submit" class="btn-main">Update Ulasan</button>
                <a href="<?= base_url('admin/testimoni') ?>" class="btn-cancel">Batalkan</a>
            </div>
        </form>
    </div>

    <div class="clean-card">
        <h4 class="card-title">Live Preview</h4>
        <div class="preview-placeholder">
            <div class="rating-bubble">
                <div class="preview-stars" id="p-stars">
                    <?php for($i=1; $i<=5; $i++): ?>
                        <i class="fa fa-star <?= $i <= $testimoni['rating'] ? 'text-warning' : 'text-secondary opacity-10' ?>"></i>
                    <?php endfor; ?>
                </div>
                <div id="p-text" style="font-size: 16px; line-height: 1.8; font-style: italic; color: rgba(255,255,255,0.8); word-break: break-all;">
                    "<?= $testimoni['ulasan'] ?>"
                </div>
            </div>
            
            <div class="small text-muted font-weight-bold uppercase" style="font-size: 10px; opacity: 0.5;">
                Testimoni ID #<?= $testimoni['id'] ?> &bull; <?= date('d M Y', strtotime($testimoni['created_at'])) ?>
            </div>
        </div>
    </div>
</div>

<script>
    $('#rating-sel').on('change', function() {
        let val = $(this).val();
        let s = '';
        for(let i=1; i<=5; i++){
            s += `<i class="fa fa-star ${i <= val ? 'text-warning' : 'text-secondary opacity-10'}"></i> `;
        }
        $('#p-stars').html(s);
    });

    $('#ulasan-box').on('input', function() {
        $('#p-text').text('"' + $(this).val() + '"');
    });
</script>

<?= $this->endSection() ?>
