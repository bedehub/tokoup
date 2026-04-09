<?= $this->extend('admin/template') ?>
<?= $this->section('content') ?>

<div class="mb-6 flex items-center justify-between">
    <div>
        <h2 class="text-2xl font-bold text-white">Manajemen Paket Reseller</h2>
        <p class="text-gray-400 text-sm">Atur harga, durasi, dan deskripsi paket reseller yang tampil di halaman depan.</p>
    </div>
</div>

<?php if (session()->getFlashdata('success')) : ?>
    <div class="p-4 mb-4 text-sm text-green-400 rounded-lg bg-green-900/30 border border-green-800 animate__animated animate__fadeIn" role="alert">
        <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')) : ?>
    <div class="p-4 mb-4 text-sm text-red-400 rounded-lg bg-red-900/30 border border-red-800 animate__animated animate__fadeIn" role="alert">
        <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <?php foreach ($levels as $l) : ?>
        <div class="bg-murky-800 border border-murky-700 rounded-2xl overflow-hidden shadow-xl">
            <div class="p-6 border-b border-murky-700 flex items-center justify-between bg-murky-800/50">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-murky-700 rounded-xl flex items-center justify-center p-2">
                        <img src="<?= $l['icon_url'] ?>" alt="<?= $l['name'] ?>" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <h3 class="font-bold text-lg"><?= $l['name'] ?></h3>
                        <span class="text-xs text-gray-500 uppercase tracking-widest font-bold"><?= $l['is_featured'] ? 'Featured Plan' : 'Standard Plan' ?></span>
                    </div>
                </div>
                <button type="button" data-modal-target="editModal<?= $l['id'] ?>" data-modal-toggle="editModal<?= $l['id'] ?>" class="bg-murky-700 hover:bg-murky-600 text-white p-2 rounded-lg transition-colors">
                    <i class="fa fa-edit"></i>
                </button>
            </div>
            <div class="p-6 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-[10px] uppercase text-gray-500 font-bold block mb-1">Harga Promo</label>
                        <div class="text-xl font-bold text-green-400">Rp <?= number_format($l['price'], 0, ',', '.') ?></div>
                    </div>
                    <div>
                        <label class="text-[10px] uppercase text-gray-500 font-bold block mb-1">Durasi</label>
                        <div class="text-lg font-semibold text-white"><?= $l['duration'] ?: '-' ?></div>
                    </div>
                </div>
                <div>
                    <label class="text-[10px] uppercase text-gray-500 font-bold block mb-1">Deskripsi / Fitur</label>
                    <div class="text-sm text-gray-400 bg-black/20 p-3 rounded-lg border border-white/5 min-h-[80px] whitespace-pre-line"><?= $l['description'] ?></div>
                </div>
            </div>
        </div>

        <!-- Edit Modal -->
        <div id="editModal<?= $l['id'] ?>" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
            <div class="relative p-4 w-full max-w-2xl max-h-full">
                <!-- Modal content -->
                <div class="relative bg-murky-800 rounded-2xl shadow-2xl border border-murky-700">
                    <!-- Modal header -->
                    <div class="flex items-center justify-between p-4 md:p-5 border-b border-murky-700 rounded-t">
                        <h3 class="text-xl font-semibold text-white">
                            Edit <?= $l['name'] ?>
                        </h3>
                        <button type="button" class="text-gray-400 bg-transparent hover:bg-murky-700 hover:text-white rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center" data-modal-hide="editModal<?= $l['id'] ?>">
                            <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                            </svg>
                            <span class="sr-only">Close modal</span>
                        </button>
                    </div>
                    <!-- Modal body -->
                    <form action="<?= base_url('admin/reseller/update-level/' . $l['id']) ?>" method="POST">
                        <div class="p-4 md:p-5 space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block mb-2 text-sm font-medium text-white">Nama Paket</label>
                                    <input type="text" name="name" value="<?= $l['name'] ?>" class="custom-input w-full" required>
                                </div>
                                <div>
                                    <label class="block mb-2 text-sm font-medium text-white">Durasi Paket (Contoh: 1 bulan)</label>
                                    <input type="text" name="duration" value="<?= $l['duration'] ?>" class="custom-input w-full" placeholder="tulis misalnya: 1 bulan atau /bln">
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block mb-2 text-sm font-medium text-white">Harga Promo (Angka)</label>
                                    <input type="number" name="price" value="<?= $l['price'] ?>" class="custom-input w-full" required>
                                </div>
                                <div>
                                    <label class="block mb-2 text-sm font-medium text-white">Harga Normal (Angka)</label>
                                    <input type="number" name="old_price" value="<?= $l['old_price'] ?>" class="custom-input w-full">
                                </div>
                            </div>
                            <div>
                                <label class="block mb-2 text-sm font-medium text-white">Icon URL</label>
                                <input type="text" name="icon_url" value="<?= $l['icon_url'] ?>" class="custom-input w-full">
                            </div>
                            <div>
                                <label class="block mb-2 text-sm font-medium text-white">Deskripsi / Fitur (Satu per baris)</label>
                                <textarea name="description" rows="5" class="custom-input w-full"><?= $l['description'] ?></textarea>
                            </div>
                            <div class="flex items-center">
                                <input id="featured<?= $l['id'] ?>" type="checkbox" name="is_featured" value="1" <?= $l['is_featured'] ? 'checked' : '' ?> class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2">
                                <label for="featured<?= $l['id'] ?>" class="ms-2 text-sm font-medium text-gray-300">Tampilkan sebagai 'Most Popular' (Berwarna Biru)</label>
                            </div>
                        </div>
                        <!-- Modal footer -->
                        <div class="flex items-center p-4 md:p-5 border-t border-murky-700 rounded-b">
                            <button type="submit" class="text-white x-btn-g font-bold rounded-lg text-sm px-5 py-2.5 text-center">Simpan Perubahan</button>
                            <button data-modal-hide="editModal<?= $l['id'] ?>" type="button" class="ms-3 text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-blue-300 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>

<?= $this->endSection() ?>
