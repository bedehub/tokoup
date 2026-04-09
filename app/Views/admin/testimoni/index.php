<?= $this->extend('admin/template') ?>
<?= $this->section('content') ?>

<?php
$total_testi = count($testimoni);
$sum_rating = 0;
$puas_count = 0;
foreach($testimoni as $t) {
    $sum_rating += $t['rating'];
    if($t['rating'] >= 4) $puas_count++;
}
$avg_rating = ($total_testi > 0) ? round($sum_rating / $total_testi, 1) : 0;
$puas_percent = ($total_testi > 0) ? round(($puas_count / $total_testi) * 100, 1) : 0;
?>

<style>
    :root {
        --accent: #FF9B42;
        --surface: #0a0c0e;
        --card-bg: rgba(255, 255, 255, 0.02);
        --border: rgba(255, 255, 255, 0.04);
        --text-dim: #94a3b8;
    }
    
    .page-header {
        margin-bottom: 40px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .page-title {
        font-size: 28px;
        font-weight: 800;
        letter-spacing: -0.5px;
    }
    .page-subtitle {
        color: var(--text-dim);
        font-size: 14px;
        margin-top: 4px;
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 40px;
    }
    .clean-stat {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .clean-stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: rgba(255, 155, 66, 0.08);
        color: var(--accent);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }
    .clean-stat-label {
        font-size: 12px;
        font-weight: 700;
        color: var(--text-dim);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .clean-stat-val {
        font-size: 20px;
        font-weight: 800;
        color: #fff;
    }

    .main-table-card {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: 20px;
        padding: 8px;
    }
    .modern-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 4px;
    }
    .modern-table thead th {
        padding: 16px 20px;
        font-size: 11px;
        font-weight: 700;
        color: var(--text-dim);
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .modern-table tbody tr {
        transition: all 0.2s;
    }
    .modern-table tbody tr:hover {
        background: rgba(255, 255, 255, 0.03);
        transform: scale(1.002);
    }
    .modern-table td {
        padding: 16px 20px;
        font-size: 14px;
        vertical-align: middle;
        border-top: 1px solid rgba(255, 255, 255, 0.01);
    }
    .modern-table tr:first-child td { border-top: none; }
    
    .rating-pill {
        background: rgba(255, 155, 66, 0.1);
        color: var(--accent);
        padding: 4px 10px;
        border-radius: 100px;
        font-size: 12px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .sentiment-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        display: inline-block;
    }
    .dot-success { background: #10b981; box-shadow: 0 0 10px #10b981; }
    .dot-warning { background: #f59e0b; box-shadow: 0 0 10px #f59e0b; }
    .dot-danger { background: #ef4444; box-shadow: 0 0 10px #ef4444; }

    .action-btn-new {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: transparent;
        color: var(--text-dim);
        border: 1px solid transparent;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .action-btn-new:hover {
        background: rgba(255, 255, 255, 0.05);
        color: #fff;
        border-color: rgba(255, 255, 255, 0.1);
    }
    .btn-edit-new:hover { color: #f59e0b; }
    .btn-delete-new:hover { color: #ef4444; }
    
    .dataTables_wrapper .dataTables_filter input {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 10px 16px;
        color: #fff;
        font-size: 13px;
        width: 250px!important;
        margin-bottom: 20px;
        outline: none;
    }
    .dataTables_wrapper .dataTables_filter input:focus {
        border-color: var(--accent);
    }
    .dataTables_length select {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: 8px;
        color: #fff;
        padding: 5px;
        margin-bottom: 20px;
    }
    .dataTables_info, .dataTables_paginate {
        padding: 20px;
        font-size: 12px;
        color: var(--text-dim);
    }
</style>

<header class="page-header">
    <div>
        <h1 class="page-title">Rating Customer</h1>
        <p class="page-subtitle">Kelola dan pantau ulasan dari seluruh pelanggan Anda.</p>
    </div>
</header>

<div class="stats-grid">
    <div class="clean-stat">
        <div class="clean-stat-icon"><i class="fa fa-comment-dots"></i></div>
        <div>
            <div class="clean-stat-label">Total Ulasan</div>
            <div class="clean-stat-val"><?= $total_testi ?></div>
        </div>
    </div>
    <div class="clean-stat">
        <div class="clean-stat-icon" style="background: rgba(245, 158, 11, 0.08); color: #f59e0b;"><i class="fa fa-star"></i></div>
        <div>
            <div class="clean-stat-label">Rata-rata</div>
            <div class="clean-stat-val"><?= $avg_rating ?> <span style="font-size: 14px; opacity: 0.4;">/ 5.0</span></div>
        </div>
    </div>
    <div class="clean-stat">
        <div class="clean-stat-icon" style="background: rgba(16, 185, 129, 0.08); color: #10b981;"><i class="fa fa-heart"></i></div>
        <div>
            <div class="clean-stat-label">Satisfaction</div>
            <div class="clean-stat-val"><?= $puas_percent ?>%</div>
        </div>
    </div>
</div>

<div class="main-table-card">
    <div class="table-responsive">
        <table class="modern-table" id="table-testimoni">
            <thead>
                <tr>
                    <th>Info Pelanggan</th>
                    <th>Produk</th>
                    <th>Rating</th>
                    <th>Ulasan</th>
                    <th>Tanggal</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($testimoni as $t): ?>
                <tr>
                    <td>
                        <div class="font-weight-bold" style="font-size: 13px; color: var(--accent);"><?= $t['order_id'] ?></div>
                        <div class="text-muted small" style="margin-top: 4px;"><i class="fa fa-phone-alt mr-1"></i> <?= $t['whatsapp'] ?></div>
                    </td>
                    <td>
                        <div style="font-weight: 600;"><?= $t['game'] ?></div>
                        <div style="font-size: 12px; color: var(--text-dim);"><?= $t['produk'] ?></div>
                    </td>
                    <td>
                        <div class="rating-pill">
                            <span class="sentiment-dot <?= $t['rating'] >= 4 ? 'dot-success' : ($t['rating'] == 3 ? 'dot-warning' : 'dot-danger') ?>"></span>
                            <?= $t['rating'] ?> <i class="fa fa-star" style="font-size: 10px;"></i>
                        </div>
                    </td>
                    <td>
                        <div class="text-wrap" style="max-width: 280px; color: rgba(255,255,255,0.7); font-size: 13px; line-height: 1.6;">
                            "<?= strlen($t['ulasan']) > 65 ? substr($t['ulasan'], 0, 65) . '...' : $t['ulasan'] ?>"
                        </div>
                    </td>
                    <td class="text-muted small">
                        <?= date('d M Y', strtotime($t['created_at'])) ?>
                        <div style="margin-top: 2px;"><?= date('H:i', strtotime($t['created_at'])) ?></div>
                    </td>
                    <td class="text-end">
                        <div class="d-inline-flex gap-1" style="margin-right: -10px;">
                            <button onclick='viewTestimoni(<?= json_encode($t) ?>)' class="action-btn-new" title="View">
                                <i class="fa fa-eye"></i>
                            </button>
                            <a href="<?= base_url('admin/testimoni/edit/' . $t['id']) ?>" class="action-btn-new btn-edit-new" title="Edit">
                                <i class="fa fa-edit"></i>
                            </a>
                            <button onclick="deleteTestimoni(<?= $t['id'] ?>)" class="action-btn-new btn-delete-new" title="Delete">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Simple Modern View Modal -->
<div class="modal fade" id="modalView" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background: #0f1113; border: 1px solid var(--border); border-radius: 24px;">
            <div class="modal-header border-0 px-4 pt-4">
                <h5 class="modal-title font-weight-bold" style="font-size: 18px;">Ulasan Detail</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4 pt-2">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div id="view-stars" class="text-warning h4 mb-0"></div>
                    <div style="width: 1px; height: 20px; background: var(--border);"></div>
                    <div id="view-order" class="font-weight-bold text-white small"></div>
                </div>
                
                <div class="p-4 mb-4" style="background: rgba(255,255,255,0.02); border-radius: 16px; border: 1px solid var(--border);">
                    <p id="view-ulasan" style="font-size: 15px; color: rgba(255,255,255,0.9); line-height: 1.7; font-style: italic;"></p>
                </div>

                <div class="row g-2">
                    <div class="col-6">
                        <div class="p-3" style="background: rgba(255,255,255,0.01); border-radius: 12px;">
                            <div class="small text-muted font-weight-bold mb-1 uppercase" style="font-size: 10px;">Produk</div>
                            <div id="view-product" class="text-white small truncate font-weight-bold"></div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3" style="background: rgba(255,255,255,0.01); border-radius: 12px;">
                            <div class="small text-muted font-weight-bold mb-1 uppercase" style="font-size: 10px;">Tanggal</div>
                            <div id="view-date" class="text-white small font-weight-bold"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#table-testimoni').DataTable({
        "pageLength": 15,
        "ordering": false,
        "language": {
            "search": "",
            "searchPlaceholder": "Search experience...",
            "lengthMenu": "_MENU_",
        }
    });

    // Clean up DataTable inputs
    $('.dataTables_filter input').addClass('custom-input');
});

function viewTestimoni(data) {
    let stars = '';
    for(let i=1; i<=5; i++){
        stars += `<i class="fa fa-star ${i <= data.rating ? 'text-warning' : 'text-secondary opacity-10'}"></i>`;
    }
    $('#view-stars').html(stars);
    $('#view-order').text(data.order_id);
    $('#view-product').text(data.game + ' — ' + data.produk);
    $('#view-ulasan').text('"' + data.ulasan + '"');
    $('#view-date').text(data.created_at);
    $('#modalView').modal('show');
}

function deleteTestimoni(id) {
    Swal.fire({
        title: 'Remove ulasan?',
        text: "This action cannot be undone.",
        icon: 'warning',
        background: '#0a0c0e',
        color: '#fff',
        confirmButtonColor: '#ef4444',
        cancelButtonColor: 'transparent',
        showCancelButton: true,
        confirmButtonText: 'Yes, remove'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "<?= base_url('admin/testimoni/hapus/') ?>" + id;
        }
    });
}
</script>

<?= $this->endSection() ?>
