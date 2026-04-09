<?php $this->extend('admin/template'); ?>
<?= $this->section('content') ?>

<section class="bg-murky-900 mb-8">
  <?php if (session()->getFlashdata('success')) : ?>
    <div class="p-4 mb-4 text-sm text-green-400 rounded-lg bg-murky-800" role="alert">
      <span class="font-medium">Sukses!</span> <?= session()->getFlashdata('success') ?>
    </div>
  <?php endif; ?>
  <?php if (session()->getFlashdata('error')) : ?>
    <div class="p-4 mb-4 text-sm text-red-400 rounded-lg bg-murky-800" role="alert">
      <span class="font-medium">Gagal!</span> <?= session()->getFlashdata('error') ?>
    </div>
  <?php endif; ?>

  <div class="flex items-center gap-3 mb-4">
      <div class="w-10 h-10 flex items-center justify-center rounded-xl bg-blue-500/10 text-blue-400 border border-blue-500/20">
          <i class="fa-solid fa-ticket"></i>
      </div>
      <h2 class="text-xl font-bold text-white tracking-tight">Manajemen Voucher</h2>
  </div>

  <div class="relative overflow-x-auto mt-4">
      <div class="mt-1">
          <input type="text" id="table-search" class="custom-input block w-full" placeholder="Cari voucher...">
      </div>
  </div>

  <button type="button" class="bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-lg text-sm px-4 py-2 mt-4 inline-flex items-center gap-2 transition-all" data-modal-target="tambah-modal" data-modal-toggle="tambah-modal">
    <i class="fa-solid fa-plus"></i> Tambah Voucher
  </button>

  <div class="relative overflow-x-auto mt-6">
      <table class="w-full text-sm text-left rtl:text-right text-white" id="table">
          <thead class="whitespace-nowrap">
              <tr class="border-y border-murky-800 bg-murky-900">
                  <th scope="col" class="px-6 py-3">No</th>
                  <th scope="col" class="px-6 py-3">Kode</th>
                  <th scope="col" class="px-6 py-3">Nilai</th>
                  <th scope="col" class="px-6 py-3">Min. Beli</th>
                  <th scope="col" class="px-6 py-3">Stok</th>
                  <th scope="col" class="px-6 py-3">Status</th>
                  <th scope="col" class="px-6 py-3 text-center">Aksi</th>
              </tr>
          </thead>
          <tbody>
              <?php foreach ($vouchers as $index => $v): ?>
                  <tr class="border-b border-murky-800 hover:bg-murky-800/50 transition-colors">
                      <td class="px-6 py-4"><?= $index + 1 ?></td>
                      <td class="px-6 py-4 font-bold text-blue-400"><?= $v['kode'] ?></td>
                      <td class="px-6 py-4">
                          <?= $v['tipe'] == 'persen' ? $v['nilai'] . '%' : 'Rp ' . number_format($v['nilai'], 0, ',', '.') ?>
                          <?= $v['tipe'] == 'persen' && $v['max_potongan'] > 0 ? '<br><small class="text-gray-500">(Max: Rp '.number_format($v['max_potongan'], 0, ',', '.').')</small>' : '' ?>
                      </td>
                      <td class="px-6 py-4">Rp <?= number_format($v['min_beli'], 0, ',', '.') ?></td>
                      <td class="px-6 py-4"><?= $v['stok'] ?></td>
                      <td class="px-6 py-4">
                          <span class="px-2 py-1 rounded-md text-[10px] font-bold uppercase <?= $v['status'] == 'aktif' ? 'bg-green-500/10 text-green-500' : 'bg-red-500/10 text-red-500' ?>">
                              <?= $v['status'] ?>
                          </span>
                      </td>
                      <td class="px-6 py-4">
        								<div class="flex justify-center gap-2">
                          <button type="button" class="text-white bg-yellow-600 hover:bg-yellow-700 font-medium rounded-lg text-xs px-3 py-1.5 transition-all" data-modal-target="edit-modal<?= $v['id'] ?>" data-modal-toggle="edit-modal<?= $v['id'] ?>">Edit</button>
        									<button type="button" class="text-white bg-red-600 hover:bg-red-700 font-medium rounded-lg text-xs px-3 py-1.5 transition-all" data-modal-target="hapus-modal<?= $v['id'] ?>" data-modal-toggle="hapus-modal<?= $v['id'] ?>">Hapus</button>
        								</div>		
        							</td>
                  </tr>
              <?php endforeach; ?>
          </tbody>
      </table>
  </div>
</section>

<!-- Tambah Modal -->
<div id="tambah-modal" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-2xl max-h-full">
        <div class="relative bg-murky-800 rounded-2xl shadow-2xl border border-white/10">
            <div class="flex items-center justify-between p-4 md:p-5 border-b border-white/5 rounded-t">
                <h3 class="text-xl font-bold text-white">Tambah Voucher Baru</h3>
                <button type="button" class="text-gray-400 bg-transparent hover:bg-white/5 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center" data-modal-hide="tambah-modal">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <form action="<?= base_url('admin/voucher/tambah') ?>" method="post">
                <?= csrf_field() ?>
                <div class="p-4 md:p-5 grid grid-cols-1 md:grid-cols-2 gap-4">
                  <div class="col-span-2 md:col-span-1">
                    <label class="block mb-2 text-sm font-medium text-gray-400">Kode Voucher</label>
                    <input type="text" name="kode" class="custom-input block w-full uppercase" placeholder="PROMOJSON" required>
                  </div>
                  <div class="col-span-2 md:col-span-1">
                    <label class="block mb-2 text-sm font-medium text-gray-400">Tipe</label>
                    <select name="tipe" class="custom-input block w-full" required>
                        <option value="tetap">Potongan Tetap (Rp)</option>
                        <option value="persen">Persentase (%)</option>
                    </select>
                  </div>
                  <div class="col-span-2 md:col-span-1">
                    <label class="block mb-2 text-sm font-medium text-gray-400">Nilai Potongan</label>
                    <input type="number" name="nilai" class="custom-input block w-full" placeholder="Contoh: 5000 atau 10" required>
                  </div>
                  <div class="col-span-2 md:col-span-1">
                    <label class="block mb-2 text-sm font-medium text-gray-400">Maks. Potongan (Hanya untuk Persen)</label>
                    <input type="number" name="max_potongan" class="custom-input block w-full" placeholder="Kosongkan jika tidak ada limit">
                  </div>
                  <div class="col-span-2 md:col-span-1">
                    <label class="block mb-2 text-sm font-medium text-gray-400">Min. Pembelian (Rp)</label>
                    <input type="number" name="min_beli" class="custom-input block w-full" value="0" required>
                  </div>
                  <div class="col-span-2 md:col-span-1">
                    <label class="block mb-2 text-sm font-medium text-gray-400">Stok Voucher</label>
                    <input type="number" name="stok" class="custom-input block w-full" value="100" required>
                  </div>
                  <div class="col-span-2">
                    <label class="block mb-2 text-sm font-medium text-gray-400">Status</label>
                    <select name="status" class="custom-input block w-full" required>
                        <option value="aktif">Aktif</option>
                        <option value="tidak aktif">Tidak Aktif</option>
                    </select>
                  </div>
                </div>
                <div class="flex items-center justify-end p-4 md:p-5 border-t border-white/5 rounded-b gap-3">
                    <button data-modal-hide="tambah-modal" type="button" class="py-2 px-4 text-sm font-medium text-white bg-murky-700 rounded-lg hover:bg-murky-600 transition-colors">Batal</button>
                    <button type="submit" class="text-white bg-blue-600 hover:bg-blue-700 font-bold rounded-lg text-sm px-5 py-2 text-center transition-all">Simpan Voucher</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php foreach ($vouchers as $v): ?>
  <!-- Edit Modal -->
  <div id="edit-modal<?= $v['id'] ?>" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
      <div class="relative p-4 w-full max-w-2xl max-h-full">
          <div class="relative bg-murky-800 rounded-2xl shadow-2xl border border-white/10">
              <div class="flex items-center justify-between p-4 md:p-5 border-b border-white/5 rounded-t">
                  <h3 class="text-xl font-bold text-white">Edit Voucher: <?= $v['kode'] ?></h3>
                  <button type="button" class="text-gray-400 bg-transparent hover:bg-white/5 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center" data-modal-hide="edit-modal<?= $v['id'] ?>">
                      <i class="fa-solid fa-xmark"></i>
                  </button>
              </div>
              <form action="<?= base_url('admin/voucher/update/' . $v['id']) ?>" method="post">
                  <?= csrf_field() ?>
                  <div class="p-4 md:p-5 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="col-span-2 md:col-span-1">
                      <label class="block mb-2 text-sm font-medium text-gray-400">Kode Voucher</label>
                      <input type="text" name="kode" class="custom-input block w-full uppercase" value="<?= $v['kode'] ?>" required>
                    </div>
                    <div class="col-span-2 md:col-span-1">
                      <label class="block mb-2 text-sm font-medium text-gray-400">Tipe</label>
                      <select name="tipe" class="custom-input block w-full" required>
                          <option value="tetap" <?= $v['tipe'] == 'tetap' ? 'selected' : '' ?>>Potongan Tetap (Rp)</option>
                          <option value="persen" <?= $v['tipe'] == 'persen' ? 'selected' : '' ?>>Persentase (%)</option>
                      </select>
                    </div>
                    <div class="col-span-2 md:col-span-1">
                      <label class="block mb-2 text-sm font-medium text-gray-400">Nilai Potongan</label>
                      <input type="number" name="nilai" class="custom-input block w-full" value="<?= (int)$v['nilai'] ?>" required>
                    </div>
                    <div class="col-span-2 md:col-span-1">
                      <label class="block mb-2 text-sm font-medium text-gray-400">Maks. Potongan (Hanya untuk Persen)</label>
                      <input type="number" name="max_potongan" class="custom-input block w-full" value="<?= (int)$v['max_potongan'] ?>">
                    </div>
                    <div class="col-span-2 md:col-span-1">
                      <label class="block mb-2 text-sm font-medium text-gray-400">Min. Pembelian (Rp)</label>
                      <input type="number" name="min_beli" class="custom-input block w-full" value="<?= (int)$v['min_beli'] ?>" required>
                    </div>
                    <div class="col-span-2 md:col-span-1">
                      <label class="block mb-2 text-sm font-medium text-gray-400">Stok Voucher</label>
                      <input type="number" name="stok" class="custom-input block w-full" value="<?= $v['stok'] ?>" required>
                    </div>
                    <div class="col-span-2">
                      <label class="block mb-2 text-sm font-medium text-gray-400">Status</label>
                      <select name="status" class="custom-input block w-full" required>
                          <option value="aktif" <?= $v['status'] == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                          <option value="tidak aktif" <?= $v['status'] == 'tidak aktif' ? 'selected' : '' ?>>Tidak Aktif</option>
                      </select>
                    </div>
                  </div>
                  <div class="flex items-center justify-end p-4 md:p-5 border-t border-white/5 rounded-b gap-3">
                      <button data-modal-hide="edit-modal<?= $v['id'] ?>" type="button" class="py-2 px-4 text-sm font-medium text-white bg-murky-700 rounded-lg hover:bg-murky-600 transition-colors">Batal</button>
                      <button type="submit" class="text-white bg-blue-600 hover:bg-blue-700 font-bold rounded-lg text-sm px-5 py-2 text-center transition-all">Update Voucher</button>
                  </div>
              </form>
          </div>
      </div>
  </div>

  <!-- Modal Konfirmasi Hapus -->
  <div id="hapus-modal<?= $v['id'] ?>" tabindex="-1" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-md max-h-full">
        <div class="relative bg-murky-800 rounded-2xl shadow-2xl border border-white/10">
            <div class="p-4 md:p-5 text-center">
                <div class="w-16 h-16 bg-red-500/10 text-red-500 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl border border-red-500/20">
                    <i class="fa-solid fa-trash-can"></i>
                </div>
                <h3 class="mb-5 text-lg font-bold text-white">Hapus Voucher "<?= $v['kode'] ?>"?</h3>
                <p class="text-gray-400 text-sm mb-6 text-center">Tindakan ini tidak dapat dibatalkan. Voucher ini akan dihapus permanen dari sistem.</p>
                <div class="flex items-center justify-center gap-3">
                    <button data-modal-hide="hapus-modal<?= $v['id'] ?>" type="button" class="py-2 px-4 text-sm font-medium text-white bg-murky-700 rounded-lg hover:bg-murky-600 transition-colors">Batal</button>
                    <a href="<?= base_url('admin/voucher/hapus/' . $v['id']) ?>" class="text-white bg-red-600 hover:bg-red-700 font-bold rounded-lg text-sm px-6 py-2 transition-all">Hapus Sekarang</a>
                </div>
            </div>
        </div>
    </div>
  </div>
<?php endforeach; ?>

<script>
    $(document).ready(function() {
      var table = $('#table').DataTable({
          lengthChange: false,
          dom: 'rtip',
          pagingType: 'simple',
          pageLength: 10,
          language: {
              search: "",
              paginate: {
                  previous: "<i class='fa fa-chevron-left'></i> Prev",
                  next: "Next <i class='fa fa-chevron-right'></i>"
              }
          }
      });
      
      $('#table-search').on('keyup', function() {
          table.search(this.value).draw();
      });
  });
</script>

<?= $this->endSection() ?>
