<?php $this->extend('admin/template'); ?>
<?php $this->section('content'); ?>

<style>
/* Dashboard Specific Premium Styles */
.admin-card {
    background: rgba(30, 32, 34, 0.95);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 24px;
    padding: 24px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}
.admin-card:hover {
    transform: translateY(-5px);
    border-color: rgba(255, 255, 255, 0.15);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
}
.admin-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; width: 100%; height: 4px;
    opacity: 0.8;
}

.card-sukses::before { background: #22c55e; box-shadow: 0 0 15px rgba(34, 197, 94, 0.5); }
.card-proses::before { background: #3b82f6; box-shadow: 0 0 15px rgba(59, 130, 246, 0.5); }
.card-pending::before { background: #facc15; box-shadow: 0 0 15px rgba(250, 204, 21, 0.5); }
.card-gagal::before { background: #ef4444; box-shadow: 0 0 15px rgba(239, 68, 68, 0.5); }
.card-keuntungan::before { background: linear-gradient(to right, #FF3131, #FF914D); box-shadow: 0 0 15px rgba(255, 49, 49, 0.5); }
.card-info::before { background: #a855f7; box-shadow: 0 0 15px rgba(168, 85, 247, 0.5); }

.glow-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    margin-bottom: 20px;
}

.bg-sukses { background: rgba(34, 197, 94, 0.1); color: #22c55e; }
.bg-proses { background: rgba(59, 130, 246, 0.1); color: #3b82f6; }
.bg-pending { background: rgba(250, 204, 21, 0.1); color: #facc15; }
.bg-gagal { background: rgba(239, 68, 68, 0.1); color: #ef4444; }
.bg-keuntungan { background: rgba(255, 49, 49, 0.1); color: #FF914D; }
.bg-info { background: rgba(168, 85, 247, 0.1); color: #a855f7; }

.text-numeric {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-weight: 800;
}

@keyframes spin-slow {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}
.animate-spin-slow {
    animation: spin-slow 3s linear infinite;
}
</style>

<div class="animate__animated animate__fadeIn">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-black text-white tracking-tight">Admin Command Center</h1>
            <p class="text-gray-500 text-sm mt-1">Sistem informasi pengelolaan dan monitoring transaksi real-time.</p>
        </div>
        <div class="flex items-center gap-3 px-4 py-2 bg-white/5 border border-white/10 rounded-2xl">
            <i class="fa-regular fa-calendar text-accent2"></i>
            <span class="text-xs font-bold text-gray-300 uppercase tracking-widest"><?= date('D, d M Y') ?></span>
        </div>
    </div>

    <!-- Keuntungan Section (Highlights) -->
    <div class="grid md:grid-cols-2 gap-6 mb-10">
        <div class="admin-card card-keuntungan animate__animated animate__zoomIn">
            <div class="flex items-start justify-between">
                <div>
                    <div class="glow-icon bg-keuntungan">
                        <i class="fa-solid fa-coins"></i>
                    </div>
                    <p class="text-gray-400 text-xs font-bold uppercase tracking-widest">Keuntungan Hari Ini</p>
                    <h3 class="text-3xl text-numeric text-white mt-1">Rp <?php echo number_format($totalKeuntunganToday, 0, ',', '.'); ?></h3>
                </div>
                <div class="px-2 py-1 rounded-lg bg-green-500/10 text-green-400 text-[10px] font-black uppercase">Live Updates</div>
            </div>
            <div class="mt-4 pt-4 border-t border-white/5 flex items-center gap-2">
                <i class="fa-solid fa-arrow-trend-up text-green-400 text-xs"></i>
                <span class="text-[10px] text-gray-500">Berdasarkan transaksi sukses hari ini</span>
            </div>
        </div>

        <div class="admin-card card-keuntungan animate__animated animate__zoomIn animate__delay-100ms">
            <div class="flex items-start justify-between">
                <div>
                    <div class="glow-icon bg-keuntungan">
                        <i class="fa-solid fa-vault"></i>
                    </div>
                    <p class="text-gray-400 text-xs font-bold uppercase tracking-widest">Total Keuntungan Bersih</p>
                    <h3 class="text-3xl text-numeric text-white mt-1">Rp <?php echo number_format($totalKeuntungan, 0, ',', '.'); ?></h3>
                </div>
                <div class="px-2 py-1 rounded-lg bg-blue-500/10 text-blue-400 text-[10px] font-black uppercase">Lifetime</div>
            </div>
            <div class="mt-4 pt-4 border-t border-white/5 flex items-center gap-2">
                <i class="fa-solid fa-chart-line text-blue-400 text-xs"></i>
                <span class="text-[10px] text-gray-500">Akumulasi keuntungan dari awal sistem berjalan</span>
            </div>
        </div>
    </div>

    <!-- Transaksi Hari Ini -->
    <div class="mb-10">
        <div class="flex items-center gap-3 mb-6">
            <div class="h-6 w-1 bg-accent rounded-full"></div>
            <h2 class="text-xl font-bold text-white uppercase tracking-tight">Operasional Hari Ini</h2>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="admin-card card-sukses animate__animated animate__fadeInUp">
                <div class="glow-icon bg-sukses">
                    <i class="fa-solid fa-check-double"></i>
                </div>
                <p class="text-gray-500 text-[10px] font-bold uppercase tracking-widest">Sukses</p>
                <div class="flex items-baseline gap-1 mt-1">
                    <h4 class="text-2xl text-numeric text-white"><?php echo number_format($totalPembelianSuksesToday, 0, ',', '.'); ?></h4>
                    <span class="text-[10px] text-gray-600 font-bold">TRX</span>
                </div>
                <p class="text-xs font-bold text-gray-400 mt-2">Rp <?php echo number_format($rupiahPembelianSuksesToday, 0, ',', '.'); ?></p>
            </div>

            <div class="admin-card card-proses animate__animated animate__fadeInUp">
                <div class="glow-icon bg-proses">
                    <i class="fa-solid fa-spinner animate-spin-slow"></i>
                </div>
                <p class="text-gray-500 text-[10px] font-bold uppercase tracking-widest">Proses</p>
                <div class="flex items-baseline gap-1 mt-1">
                    <h4 class="text-2xl text-numeric text-white"><?php echo number_format($totalPembelianProsesToday, 0, ',', '.'); ?></h4>
                    <span class="text-[10px] text-gray-600 font-bold">TRX</span>
                </div>
                <p class="text-xs font-bold text-gray-400 mt-2">Rp <?php echo number_format($rupiahPembelianProsesToday, 0, ',', '.'); ?></p>
            </div>

            <div class="admin-card card-pending animate__animated animate__fadeInUp">
                <div class="glow-icon bg-pending">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
                <p class="text-gray-500 text-[10px] font-bold uppercase tracking-widest">Pending</p>
                <div class="flex items-baseline gap-1 mt-1">
                    <h4 class="text-2xl text-numeric text-white"><?php echo number_format($totalPembelianPendingToday, 0, ',', '.'); ?></h4>
                    <span class="text-[10px] text-gray-600 font-bold">TRX</span>
                </div>
                <p class="text-xs font-bold text-gray-400 mt-2">Rp <?php echo number_format($rupiahPembelianPendingToday, 0, ',', '.'); ?></p>
            </div>

            <div class="admin-card card-gagal animate__animated animate__fadeInUp">
                <div class="glow-icon bg-gagal">
                    <i class="fa-solid fa-circle-xmark"></i>
                </div>
                <p class="text-gray-500 text-[10px] font-bold uppercase tracking-widest">Gagal</p>
                <div class="flex items-baseline gap-1 mt-1">
                    <h4 class="text-2xl text-numeric text-white"><?php echo number_format($totalPembelianGagalToday, 0, ',', '.'); ?></h4>
                    <span class="text-[10px] text-gray-600 font-bold">TRX</span>
                </div>
                <p class="text-xs font-bold text-gray-400 mt-2">Rp <?php echo number_format($rupiahPembelianGagalToday, 0, ',', '.'); ?></p>
            </div>
        </div>
    </div>

    <!-- Transaksi Keseluruhan -->
    <div class="mb-10">
        <div class="flex items-center gap-3 mb-6">
            <div class="h-6 w-1 bg-accent2 rounded-full"></div>
            <h2 class="text-xl font-bold text-white uppercase tracking-tight">Overview Sistem</h2>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 opacity-80 hover:opacity-100 transition-opacity">
            <div class="admin-card glass-card">
                <p class="text-gray-500 text-[9px] font-bold uppercase tracking-widest">Sukses (All Time)</p>
                <h4 class="text-xl text-numeric text-white mt-1"><?php echo number_format($totalPembelianSukses, 0, ',', '.'); ?></h4>
                <p class="text-[10px] text-gray-500 mt-1">Rp <?php echo number_format($rupiahPembelianSukses, 0, ',', '.'); ?></p>
            </div>
            <div class="admin-card glass-card">
                <p class="text-gray-500 text-[9px] font-bold uppercase tracking-widest">Proses (All Time)</p>
                <h4 class="text-xl text-numeric text-white mt-1"><?php echo number_format($totalPembelianProses, 0, ',', '.'); ?></h4>
                <p class="text-[10px] text-gray-500 mt-1">Rp <?php echo number_format($rupiahPembelianProses, 0, ',', '.'); ?></p>
            </div>
            <div class="admin-card glass-card">
                <p class="text-gray-500 text-[9px] font-bold uppercase tracking-widest">Pending (All Time)</p>
                <h4 class="text-xl text-numeric text-white mt-1"><?php echo number_format($totalPembelianPending, 0, ',', '.'); ?></h4>
                <p class="text-[10px] text-gray-500 mt-1">Rp <?php echo number_format($rupiahPembelianPending, 0, ',', '.'); ?></p>
            </div>
            <div class="admin-card glass-card">
                <p class="text-gray-500 text-[9px] font-bold uppercase tracking-widest">Gagal (All Time)</p>
                <h4 class="text-xl text-numeric text-white mt-1"><?php echo number_format($totalPembelianGagal, 0, ',', '.'); ?></h4>
                <p class="text-[10px] text-gray-500 mt-1">Rp <?php echo number_format($rupiahPembelianGagal, 0, ',', '.'); ?></p>
            </div>
        </div>
    </div>

    <!-- Data Platform Grid -->
    <div class="mb-8">
        <div class="flex items-center gap-3 mb-6">
            <div class="h-6 w-1 bg-white rounded-full"></div>
            <h2 class="text-xl font-bold text-white uppercase tracking-tight">Statistik Platform</h2>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
            <div class="admin-card card-info p-5">
                <div class="glow-icon bg-info" style="width:36px; height:36px; font-size:16px;">
                    <i class="fa-solid fa-users"></i>
                </div>
                <p class="text-gray-500 text-[9px] font-bold uppercase tracking-widest">Total Member</p>
                <h4 class="text-xl text-numeric text-white mt-1"><?php echo number_format($totalUser, 0, ',', '.'); ?></h4>
            </div>

            <div class="admin-card card-info p-5">
                <div class="glow-icon bg-info" style="width:36px; height:36px; font-size:16px;">
                    <i class="fa-solid fa-wallet"></i>
                </div>
                <p class="text-gray-500 text-[9px] font-bold uppercase tracking-widest">Saldo Member</p>
                <h4 class="text-lg text-numeric text-white mt-1">Rp <?php echo number_format($totalSaldoUser, 0, ',', '.'); ?></h4>
            </div>

            <div class="admin-card card-info p-5">
                <div class="glow-icon bg-info" style="width:36px; height:36px; font-size:16px;">
                    <i class="fa-solid fa-hand-holding-dollar"></i>
                </div>
                <p class="text-gray-500 text-[9px] font-bold uppercase tracking-widest">Total Deposit</p>
                <h4 class="text-lg text-numeric text-white mt-1">Rp <?php echo number_format($totalAmountTupupSukses, 0, ',', '.'); ?></h4>
                <span class="text-[9px] text-blue-400 font-bold uppercase"><?php echo number_format($totalTupupSukses, 0, ',', '.'); ?> Kali</span>
            </div>

            <div class="admin-card card-info p-5">
                <div class="glow-icon bg-info" style="width:36px; height:36px; font-size:16px;">
                    <i class="fa-solid fa-gamepad"></i>
                </div>
                <p class="text-gray-500 text-[9px] font-bold uppercase tracking-widest">Total Games</p>
                <h4 class="text-xl text-numeric text-white mt-1"><?php echo number_format($totalGames, 0, ',', '.'); ?></h4>
            </div>

            <div class="admin-card card-info p-5">
                <div class="glow-icon bg-info" style="width:36px; height:36px; font-size:16px;">
                    <i class="fa-solid fa-box-archive"></i>
                </div>
                <p class="text-gray-500 text-[9px] font-bold uppercase tracking-widest">Total Produk</p>
                <h4 class="text-xl text-numeric text-white mt-1"><?php echo number_format($totalProduk, 0, ',', '.'); ?></h4>
            </div>
        </div>
    </div>
</div>

<?php $this->endSection(); ?>