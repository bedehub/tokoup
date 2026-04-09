<?= $this->extend('template') ?>
<?= $this->section('content') ?>

<style>
.topup-page {
    padding: 2rem 1.5rem;
    max-width: 1400px;
    margin: 0 auto;
    font-family: 'Plus Jakarta Sans', sans-serif;
}

/* Glassmorphism System */
.glass-panel {
    background: rgba(18, 20, 23, 0.7);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.05);
    border-radius: 20px;
}

/* Grid Layout */
.topup-grid {
    display: grid;
    grid-template-columns: 450px 1fr;
    gap: 2rem;
}

/* Form Styles */
.form-label {
    font-size: 10px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 2px;
    color: rgba(255, 255, 255, 0.3);
    margin-bottom: 0.75rem;
    display: block;
}

.custom-input-lg {
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 16px;
    padding: 1.25rem;
    width: 100%;
    color: #fff;
    font-size: 1.5rem;
    font-weight: 900;
    transition: all 0.3s;
}
.custom-input-lg:focus {
    outline: none;
    border-color: #3b82f6;
    background: rgba(59, 130, 246, 0.05);
}

/* Payment Method Selection */
.payment-group-btn {
    width: 100%;
    padding: 1rem;
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(255, 255, 255, 0.05);
    border-radius: 12px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #fff;
    font-weight: 700;
    font-size: 0.875rem;
    margin-bottom: 0.5rem;
}

.method-card {
    background: #fff;
    padding: 1rem;
    border-radius: 12px;
    border: 2px solid transparent;
    transition: all 0.2s;
    cursor: pointer;
    position: relative;
    overflow: hidden;
}
.method-card:hover { transform: scale(1.05); }
.method-card.active { border-color: #3b82f6; box-shadow: 0 0 20px rgba(59, 130, 246, 0.3); }

.method-card img {
    height: 24px;
    width: auto;
    object-fit: contain;
}

/* Table Style */
#history_wrapper .dataTables_filter { display: none; }
.history-table { width: 100%; border-collapse: separate; border-spacing: 0 4px; }
.history-table th { padding: 1rem 1.5rem; font-size: 0.65rem; font-weight: 800; text-transform: uppercase; color: rgba(255,255,255,0.2); text-align: left; }
.history-table td { padding: 1.25rem 1.5rem; background: rgba(255,255,255,0.02); font-size: 0.8rem; color: #fff; }
.history-table tr td:first-child { border-radius: 12px 0 0 12px; }
.history-table tr td:last-child { border-radius: 0 12px 12px 0; }

.status-badge { padding: 4px 10px; border-radius: 8px; font-size: 9px; font-weight: 900; text-transform: uppercase; }

/* Responsive */
@media (max-width: 1024px) { .topup-grid { grid-template-columns: 1fr; } }
</style>

<div class="topup-page">
    <div class="mb-10">
        <h1 class="text-white text-3xl font-black italic tracking-tighter uppercase">Credit Recharge</h1>
        <p class="text-white/40 text-[10px] font-black uppercase tracking-[3px]">Top up your account balance for seamless checkout</p>
    </div>

    <div class="topup-grid">
        <!-- Input Area -->
        <div class="space-y-6">
            <div class="glass-panel p-8">
                <span class="form-label">Step 01. Specify Amount</span>
                <div class="relative">
                    <input type="number" id="nominal" class="custom-input-lg" placeholder="0" min="1000">
                </div>
                <p class="text-[10px] text-white/40 font-black uppercase mt-4 tracking-widest italic flex items-center gap-2">
                    <i class="fa-solid fa-circle-info text-blue-500"></i> Minimum recharge amount: <span class="text-white">Rp 1.000</span>
                </p>
            </div>

            <div class="glass-panel p-8">
                <span class="form-label">Step 02. Select Gateway</span>
                
                <div id="payment-accordion" class="space-y-3">
                    <!-- E-Wallet -->
                    <div>
                        <button class="payment-group-btn" type="button" data-collapse-toggle="group-ewallet">
                            <span>E-Wallet & QRIS</span>
                            <i class="fa-solid fa-chevron-down text-[10px] opacity-40"></i>
                        </button>
                        <div id="group-ewallet" class="hidden grid grid-cols-2 gap-3 p-3 bg-white/5 rounded-xl border border-white/5">
                            <?php foreach ($metode as $m) : ?>
                                <?php if ($m['kategori'] == 'ewallet'): ?>
                                    <div class="method-card flex items-center justify-center p-4 h-16" id="metodeBtn<?= $m['kode'] ?>" onclick="handleMetodeSelection('<?= $m['kode'] ?>', '<?= $m['nama'] ?>')">
                                        <img src="<?= base_url('img/metode/' . $m['gambar']) ?>" alt="<?= $m['nama'] ?>">
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Virtual Account -->
                    <div>
                        <button class="payment-group-btn" type="button" data-collapse-toggle="group-va">
                            <span>Virtual Account</span>
                            <i class="fa-solid fa-chevron-down text-[10px] opacity-40"></i>
                        </button>
                        <div id="group-va" class="hidden grid grid-cols-2 gap-3 p-3 bg-white/5 rounded-xl border border-white/5">
                            <?php foreach ($metode as $m) : ?>
                                <?php if ($m['kategori'] == 'virtual-account'): ?>
                                    <div class="method-card flex items-center justify-center p-4 h-16" id="metodeBtn<?= $m['kode'] ?>" onclick="handleMetodeSelection('<?= $m['kode'] ?>', '<?= $m['nama'] ?>')">
                                        <img src="<?= base_url('img/metode/' . $m['gambar']) ?>" alt="<?= $m['nama'] ?>">
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Retail -->
                    <div>
                        <button class="payment-group-btn" type="button" data-collapse-toggle="group-retail">
                            <span>Convenience Store</span>
                            <i class="fa-solid fa-chevron-down text-[10px] opacity-40"></i>
                        </button>
                        <div id="group-retail" class="hidden grid grid-cols-2 gap-3 p-3 bg-white/5 rounded-xl border border-white/5">
                            <?php foreach ($metode as $m) : ?>
                                <?php if ($m['kategori'] == 'retail'): ?>
                                    <div class="method-card flex items-center justify-center p-4 h-16" id="metodeBtn<?= $m['kode'] ?>" onclick="handleMetodeSelection('<?= $m['kode'] ?>', '<?= $m['nama'] ?>')">
                                        <img src="<?= base_url('img/metode/' . $m['gambar']) ?>" alt="<?= $m['nama'] ?>">
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <button onclick="placeTopup()" class="w-full mt-8 py-4 bg-blue-600 hover:bg-blue-700 text-white font-black uppercase tracking-[2px] rounded-2xl shadow-xl shadow-blue-600/20 flex items-center justify-center gap-3 transition-all">
                    Initialize Transaction <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>
        </div>

        <!-- History Area -->
        <div class="glass-panel overflow-hidden">
            <div class="p-6 border-b border-white/5 flex flex-col md:flex-row justify-between items-center bg-white/[0.01]">
                <h3 class="text-white font-black text-xs uppercase tracking-[3px] flex items-center gap-3">
                    <i class="fa-solid fa-history text-blue-500"></i> Recharge History
                </h3>
                <div class="relative w-full md:w-64">
                    <i class="fa-solid fa-search absolute left-4 top-1/2 -translate-y-1/2 text-white/10 text-xs"></i>
                    <input type="text" id="table-search" placeholder="Search logs..." class="w-full bg-white/5 border border-white/10 rounded-xl py-2 pl-10 pr-4 text-xs text-white focus:outline-none focus:border-white/30">
                </div>
            </div>

            <div class="overflow-x-auto">
                <table id="history" class="history-table">
                    <thead>
                        <tr>
                            <th>Ref ID</th>
                            <th>Amount</th>
                            <th>Gateway</th>
                            <th class="text-center">Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($topup as $key => $t): ?>
                        <tr>
                            <td>
                                <a href="<?= base_url('dashboard/topup/invoice/' . $t['topup_id']) ?>" class="text-blue-400 font-black hover:text-white transition-all">
                                    #<?= $t['topup_id'] ?>
                                </a>
                            </td>
                            <td class="font-black text-white">Rp <?= number_format($t['nominal'], 0, ',', '.') ?></td>
                            <td class="text-white/40 font-bold uppercase text-[10px]"><?= $t['metode'] ?></td>
                            <td class="text-center">
                                <?php 
                                $status = strtoupper($t['status']);
                                $sClass = 'bg-white/5 text-white/30';
                                if ($status == 'PAID') $sClass = 'bg-green-500 text-green-950';
                                elseif ($status == 'UNPAID') $sClass = 'bg-yellow-400 text-yellow-950';
                                elseif ($status == 'EXPIRED' || $status == 'FAILED') $sClass = 'bg-red-500 text-white';
                                ?>
                                <span class="status-badge <?= $sClass ?>"><?= $status ?></span>
                            </td>
                            <td class="text-white/20 text-[10px] font-bold"><?= date('d/m H:i', strtotime($t['created_at'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="p-6 flex items-center justify-between border-t border-white/5">
                <span id="paging-info" class="text-[9px] font-black text-white/10 uppercase tracking-[4px]">Syncing...</span>
                <div class="flex gap-2">
                    <button id="prev-button" class="w-10 h-10 rounded-xl glass-panel text-white hover:bg-white hover:text-black transition-all flex items-center justify-center disabled:opacity-10"><i class="fa-solid fa-chevron-left"></i></button>
                    <button id="next-button" class="w-10 h-10 rounded-xl glass-panel text-white hover:bg-white hover:text-black transition-all flex items-center justify-center disabled:opacity-10"><i class="fa-solid fa-chevron-right"></i></button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
var selectedMetodeCode = "";
var selectedMetodeName = "";

// Simple Collapse logic for accordion
document.querySelectorAll('[data-collapse-toggle]').forEach(btn => {
    btn.addEventListener('click', () => {
        const target = document.getElementById(btn.getAttribute('data-collapse-toggle'));
        target.classList.toggle('hidden');
        btn.querySelector('i').classList.toggle('rotate-180');
    });
});

function handleMetodeSelection(kodeMetode, namaMetode) {
    document.querySelectorAll('.method-card').forEach(card => card.classList.remove('active'));
    document.getElementById('metodeBtn' + kodeMetode).classList.add('active');
    selectedMetodeCode = kodeMetode;
    selectedMetodeName = namaMetode;
}

function placeTopup() {
    var nominal = document.getElementById("nominal").value;
    if (!nominal || nominal < 1000) {
        new Notyf({position: {x: 'right',y: 'top'}}).error('Nominal minimal Rp 1.000');
        return;
    }
    if (!selectedMetodeCode) {
        new Notyf({position: {x: 'right',y: 'top'}}).error('Pilih metode pembayaran');
        return;
    }

    Swal.fire({
        title: 'Initializing Payment',
        text: 'Please wait...',
        allowOutsideClick: false,
        didOpen: () => { Swal.showLoading(); }
    });

    fetch('<?= base_url('dashboard/topup/prosesPayment') ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ nominal, metodeName: selectedMetodeName, metodeCode: selectedMetodeCode })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success && data.topupID) {
            window.location.href = `<?= base_url('dashboard/topup/invoice/') ?>${data.topupID}`;
        } else {
            Swal.close();
            new Notyf({position: {x: 'right',y: 'top'}}).error(data.message || 'Payment failed');
        }
    })
    .catch(e => {
        Swal.close();
        new Notyf({position: {x: 'right',y: 'top'}}).error('System error');
    });
}

$(document).ready(function() {
    var table = $('#history').DataTable({
        lengthChange: false,
        dom: 'rtip',
        pageLength: 8,
        order: [[0, 'desc']],
        language: { "emptyTable": "No recharge history" }
    });
    
    $('#table-search').on('keyup', function() { table.search(this.value).draw(); });
    $('#prev-button').on('click', function() { table.page('previous').draw('page'); });
    $('#next-button').on('click', function() { table.page('next').draw('page'); });
    
    table.on('draw', function() {
        var info = table.page.info();
        $('#paging-info').html(`LOG ${info.start + 1} - ${Math.min(info.start + info.length, info.recordsTotal)} / TOTAL ${info.recordsTotal}`);
        $('#prev-button').prop('disabled', info.page === 0);
        $('#next-button').prop('disabled', info.page === info.pages - 1 || info.pages === 0);
    });
    table.draw();
});
</script>

<?= $this->endSection() ?>