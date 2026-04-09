<?= $this->extend('template') ?>
<?= $this->section('content') ?>

<style>
/* Reset and Container */
.dashboard-page {
    padding: 2rem 1rem;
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
    box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.3);
}

/* Stat Cards Row - Horizontal */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.stat-card {
    padding: 1.5rem;
    display: flex;
    align-items: center;
    gap: 1.25rem;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}
.stat-card:hover {
    transform: translateY(-5px);
    background: rgba(255, 255, 255, 0.03);
    border-color: rgba(255, 255, 255, 0.1);
}
.stat-icon-box {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    flex-shrink: 0;
}

/* Specific Stat Colors */
.stat-total { background: rgba(59, 130, 246, 0.1); color: #3b82f6; }
.stat-pending { background: rgba(250, 204, 21, 0.1); color: #facc15; }
.stat-sukses { background: rgba(34, 197, 94, 0.1); color: #22c55e; }
.stat-gagal { background: rgba(239, 68, 68, 0.1); color: #ef4444; }

/* Main Grid Layout */
.main-grid {
    display: grid;
    grid-template-columns: 320px 1fr;
    gap: 1.5rem;
}

/* Profile Sidebar */
.profile-card {
    padding: 2rem;
    height: fit-content;
}
.avatar-ring {
    width: 64px;
    height: 64px;
    border-radius: 18px;
    background: linear-gradient(135deg, rgba(255,255,255,0.1), rgba(255,255,255,0.02));
    border: 1px solid rgba(255,255,255,0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 1.25rem;
}

.balance-widget {
    background: rgba(255, 255, 255, 0.03);
    border-radius: 16px;
    padding: 1.25rem;
    margin-top: 1.5rem;
    border: 1px dashed rgba(255, 255, 255, 0.1);
}

/* Table Style */
.table-wrapper {
    overflow-x: auto;
}
.history-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 4px;
}
.history-table th {
    padding: 1rem 1.5rem;
    font-size: 0.65rem;
    font-weight: 800;
    text-transform: uppercase;
    color: rgba(255, 255, 255, 0.2);
    text-align: left;
}
.history-table td {
    padding: 1rem 1.5rem;
    background: rgba(255, 255, 255, 0.02);
    font-size: 0.8rem;
    color: #fff;
}
.history-table tr td:first-child { border-radius: 12px 0 0 12px; }
.history-table tr td:last-child { border-radius: 0 12px 12px 0; }

.status-badge {
    padding: 4px 10px;
    border-radius: 8px;
    font-size: 9px;
    font-weight: 900;
    text-transform: uppercase;
}

/* Responsive fixes */
@media (max-width: 1024px) {
    .stats-grid { grid-template-columns: repeat(2, 1fr); }
    .main-grid { grid-template-columns: 1fr; }
}
@media (max-width: 640px) {
    .stats-grid { grid-template-columns: 1fr; }
}
</style>

<div class="dashboard-page">
    <!-- Header -->
    <div class="flex justify-between items-end mb-8">
        <div>
            <h1 class="text-white text-3xl font-black italic tracking-tighter uppercase">Command Center</h1>
            <p class="text-white/40 text-[10px] font-bold uppercase tracking-widest">Halo, <?= $user['username'] ?> • Member Dashboard</p>
        </div>
        <?php if (in_array(strtolower($user['role']), ['admin'])): ?>
            <a href="<?= base_url('admin') ?>" class="px-5 py-2 glass-panel text-[10px] font-black text-white hover:bg-white hover:text-black transition-all">SYSTEM ADMIN</a>
        <?php endif; ?>
    </div>

    <!-- Horizontal Stats Row -->
    <div class="stats-grid">
        <div class="glass-panel stat-card">
            <div class="stat-icon-box stat-total"><i class="fa-solid fa-receipt"></i></div>
            <div>
                <p class="text-[9px] font-black text-white/30 uppercase tracking-[2px]">Total Trx</p>
                <p class="text-2xl font-black text-white"><?= $totalTransaksiNew ?></p>
            </div>
        </div>
        <div class="glass-panel stat-card">
            <div class="stat-icon-box stat-pending"><i class="fa-solid fa-hourglass-half"></i></div>
            <div>
                <p class="text-[9px] font-black text-white/30 uppercase tracking-[2px]">Pending</p>
                <p class="text-2xl font-black text-white"><?= $totalTrxPendingNew ?></p>
            </div>
        </div>
        <div class="glass-panel stat-card">
            <div class="stat-icon-box stat-sukses"><i class="fa-solid fa-circle-check"></i></div>
            <div>
                <p class="text-[9px] font-black text-white/30 uppercase tracking-[2px]">Success</p>
                <p class="text-2xl font-black text-white"><?= $totalTrxSuksesNew ?></p>
            </div>
        </div>
        <div class="glass-panel stat-card">
            <div class="stat-icon-box stat-gagal"><i class="fa-solid fa-circle-xmark"></i></div>
            <div>
                <p class="text-[9px] font-black text-white/30 uppercase tracking-[2px]">Failed</p>
                <p class="text-2xl font-black text-white"><?= $totalTrxGagalNew ?></p>
            </div>
        </div>
    </div>

    <div class="main-grid">
        <!-- Profile Panel -->
        <div class="space-y-6">
            <div class="glass-panel profile-card">
                <div class="avatar-ring">
                    <i class="fa-solid fa-user-astronaut text-2xl text-white"></i>
                </div>
                <h3 class="text-xl font-black text-white"><?= $user['username'] ?></h3>
                <p class="text-[10px] text-white/40 font-bold uppercase tracking-widest"><?= $user['role'] ?> Member Account</p>

                <div class="balance-widget">
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-[10px] text-white/20 font-black uppercase tracking-widest">Balance</span>
                        <a href="<?= base_url('dashboard/topup') ?>" class="text-[10px] font-black text-blue-500 hover:text-white uppercase tracking-tighter">+ Recharge</a>
                    </div>
                    <div class="text-2xl font-black text-white">Rp <?= number_format($user['balance'], 0, ',', '.') ?></div>
                </div>

                <div class="mt-8 space-y-1">
                    <a href="<?= base_url('dashboard/akun') ?>" class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/5 text-white/50 hover:text-white text-xs font-bold transition-all">
                        <i class="fa-solid fa-sliders"></i> Account Settings
                    </a>
                    <a href="<?= base_url('dashboard/history') ?>" class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/5 text-white/50 hover:text-white text-xs font-bold transition-all">
                        <i class="fa-solid fa-history"></i> Full History
                    </a>
                    <a href="<?= base_url('logout') ?>" class="flex items-center gap-3 p-3 rounded-xl text-red-500/50 hover:bg-red-500/10 hover:text-red-500 text-xs font-bold transition-all mt-4">
                        <i class="fa-solid fa-power-off"></i> Logout System
                    </a>
                </div>
            </div>
        </div>

        <!-- Transactions Panel -->
        <div class="glass-panel overflow-hidden">
            <div class="p-6 border-b border-white/5 flex flex-col md:flex-row justify-between items-center gap-4">
                <h3 class="text-white font-black text-xs uppercase tracking-[3px] flex items-center gap-3">
                    <i class="fa-solid fa-list text-blue-500"></i> Recent Activity
                </h3>
                <div class="relative w-full md:w-64">
                    <i class="fa-solid fa-search absolute left-4 top-1/2 -translate-y-1/2 text-white/10 text-xs"></i>
                    <input type="text" id="table-search" placeholder="Search Activity..." class="w-full bg-white/5 border border-white/10 rounded-xl py-2 pl-10 pr-4 text-xs text-white focus:outline-none focus:border-white/30">
                </div>
            </div>

            <div class="table-wrapper">
                <table id="history" class="history-table">
                    <thead>
                        <tr>
                            <th>Ref</th>
                            <th>Service</th>
                            <th class="text-right">Price</th>
                            <th class="text-center">Status</th>
                            <th>Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($newTransaksi as $key => $t): ?>
                        <tr>
                            <td class="text-white/20 font-bold uppercase italic italic">#<?= $t['order_id'] ?></td>
                            <td>
                                <div class="font-bold text-white"><?= $t['games'] ?></div>
                                <div class="text-[9px] text-white/30 uppercase font-black"><?= $t['produk'] ?></div>
                            </td>
                            <td class="text-right font-black text-white">
                                <?= number_format($t['harga_jual'], 0, ',', '.') ?>
                            </td>
                            <td class="text-center">
                                <?php 
                                $status = strtolower($t['status_pembelian']);
                                $sClass = 'bg-white/5 text-white/30';
                                if (in_array($status, ['success', 'sukses'])) $sClass = 'bg-green-500 text-green-950';
                                elseif ($status == 'proses') $sClass = 'bg-blue-500 text-blue-950';
                                elseif ($status == 'pending') $sClass = 'bg-yellow-400 text-yellow-950';
                                elseif ($status == 'gagal') $sClass = 'bg-red-500 text-white';
                                ?>
                                <span class="status-badge <?= $sClass ?>"><?= $status ?></span>
                            </td>
                            <td class="text-white/20 text-[10px] font-bold">
                                <?= date('d/m H:i', strtotime($t['created_at'])) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Custom Paging -->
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
    $(document).ready(function() {
        const table = $('#history').DataTable({
            lengthChange: false,
            dom: 'rtip',
            pageLength: 6,
            order: [[0, 'desc']],
            language: {
                "emptyTable": "No logs found",
                "zeroRecords": "Mismatch search entry"
            },
            columnDefs: [{ targets: 0, orderable: false }]
        });
        
        $('#table-search').on('keyup', function() { table.search(this.value).draw(); });
        $('#prev-button').on('click', function() { table.page('previous').draw('page'); });
        $('#next-button').on('click', function() { table.page('next').draw('page'); });
        
        table.on('draw', function() {
            const info = table.page.info();
            $('#paging-info').html(`Activity ${info.start + 1} - ${Math.min(info.start + info.length, info.recordsTotal)} / Total ${info.recordsTotal}`);
            $('#prev-button').prop('disabled', info.page === 0);
            $('#next-button').prop('disabled', info.page === info.pages - 1 || info.pages === 0);
        });

        table.draw();
    });
</script>

<?= $this->endSection() ?>