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
  
  <p class="text-xl font-semibold text-left rtl:text-right text-gray-900 dark:text-white">Data Bantuan / FAQ</p>
  <div class="relative overflow-x-auto mt-4">
      <div class="mt-1">
          <input type="text" id="table-search" class="custom-input block w-full" placeholder="Search pertanyaan...">
      </div>
  </div>
  <button type="button" class="bg-blue-500 text-white font-medium rounded-lg text-sm px-3 py-2 mt-3" data-modal-target="tambah-modal" data-modal-toggle="tambah-modal">
    Tambah Bantuan
  </button>
  
  <div class="relative overflow-x-auto mt-4">
      <table class="w-full text-sm text-left rtl:text-right text-white" id="table">
          <thead class="whitespace-nowrap">
              <tr class="border-y border-murky-800 bg-murky-900">
                  <th scope="col" class="px-6 py-3">No</th>
                  <th scope="col" class="px-6 py-3">Kategori</th>
                  <th scope="col" class="px-6 py-3">Pertanyaan</th>
                  <th scope="col" class="px-6 py-3 max-w-xs truncate">Jawaban</th>
                  <th scope="col" class="px-6 py-3">Aksi</th>
              </tr>
          </thead>
          <tbody>
              <?php foreach ($bantuan as $index => $b): ?>
                  <tr>
                      <td class="px-6 py-4"><?= $index + 1 ?></td>
                      <td class="px-6 py-4"><span class="bg-blue-600 px-2 py-1 rounded text-xs font-bold"><?= htmlspecialchars($b['kategori']) ?></span></td>
                      <td class="px-6 py-4"><?= htmlspecialchars($b['pertanyaan']) ?></td>
                      <td class="px-6 py-4 max-w-xs truncate"><?= htmlspecialchars($b['jawaban']) ?></td>
                      <td class="px-6 py-4 whitespace-nowrap">
        								<div class="flex">
        									<button type="button" class="focus:outline-none text-white bg-yellow-400 hover:bg-yellow-500 font-medium rounded-lg text-sm px-3 py-1 me-2" data-modal-target="edit-modal<?= $b['id'] ?>" data-modal-toggle="edit-modal<?= $b['id'] ?>">Edit</button>
        									<button type="button" class="focus:outline-none text-white bg-red-700 hover:bg-red-800 font-medium rounded-lg text-sm px-3 py-1 me-2" data-modal-target="hapus-modal<?= $b['id'] ?>" data-modal-toggle="hapus-modal<?= $b['id'] ?>">Hapus</button>
        								</div>		
        							</td>
                  </tr>
              <?php endforeach; ?>
          </tbody>
      </table>
      <div class="flex justify-center mt-5 items-center">
          <div class="inline-flex" id="custom-paging">
              <button class="flex items-center justify-center px-3 h-8 text-sm font-medium text-white bg-murky-800 rounded-s hover:bg-murky-800" id="prev-button">
                  Prev
              </button>
              <button class="flex items-center justify-center px-3 h-8 text-sm font-medium text-white bg-murky-800 rounded-e hover:bg-murky-800" id="next-button">
                  Next
              </button>
          </div>
      </div>
  </div>
</section>

<!-- Tambah Modal -->
<div id="tambah-modal" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-2xl max-h-full">
        <div class="relative bg-murky-800 rounded-lg shadow">
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                <h3 class="text-xl font-semibold text-white">Tambah Bantuan / FAQ</h3>
                <button type="button" class="bg-murky-800 inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-white rounded-lg hover:bg-gray-700" data-modal-hide="tambah-modal">
                    <i class="fa-solid fa-times"></i>
                </button>
            </div>
            <div class="p-4 md:p-5 space-y-4">
              <form action="<?= base_url('admin/bantuan/tambah') ?>" method="post">
                <?= csrf_field() ?>
                  <div class="mb-3">
                    <label class="block mb-2 text-sm font-medium text-white">Kategori</label>
                    <select name="kategori" class="custom-input block w-full" required>
                      <option value="Umum">Umum</option>
                      <option value="Top Up">Top Up</option>
                      <option value="Pembayaran">Pembayaran</option>
                      <option value="Pengembalian Dana">Pengembalian Dana</option>
                      <option value="Akun">Akun</option>
                      <option value="Promo">Promo</option>
                    </select>
                  </div>
                  <div class="mb-3">
                    <label class="block mb-2 text-sm font-medium text-white">Pertanyaan</label>
                    <input type="text" name="pertanyaan" class="custom-input block w-full" placeholder="Masukkan pertanyaan..." required>
                  </div>
                  <div class="mb-3">
                    <label class="block mb-2 text-sm font-medium text-white">Jawaban</label>
                    <textarea name="jawaban" class="custom-input block w-full" rows="5" placeholder="Masukkan jawaban..." required></textarea>
                  </div>
                  
                <div class="flex items-center justify-end mt-4">
                    <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-4 py-2 me-2">Simpan</button>
                    <button data-modal-hide="tambah-modal" type="button" class="bg-red-700 hover:bg-red-800 text-white font-medium rounded-lg text-sm px-4 py-2">Tutup</button>
                </div>
              </form>
            </div>
        </div>
    </div>
</div>

<?php foreach ($bantuan as $key => $b): ?>
  <!-- Modal Edit -->
  <div id="edit-modal<?= $b['id'] ?>" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-2xl max-h-full">
        <div class="relative bg-murky-800 rounded-lg shadow">
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                <h3 class="text-xl font-semibold text-white">Edit Bantuan #<?= $b['id'] ?></h3>
                <button type="button" class="bg-murky-800 inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-white rounded-lg hover:bg-gray-700" data-modal-hide="edit-modal<?= $b['id'] ?>">
                    <i class="fa-solid fa-times"></i>
                </button>
            </div>
            <div class="p-4 md:p-5 space-y-4">
              <form action="<?= base_url('admin/bantuan/update/' . $b['id']) ?>" method="post">
                <?= csrf_field() ?>
                  <div class="mb-3">
                    <label class="block mb-2 text-sm font-medium text-white">Kategori</label>
                    <select name="kategori" class="custom-input block w-full" required>
                      <option value="Umum" <?= $b['kategori'] == 'Umum' ? 'selected' : '' ?>>Umum</option>
                      <option value="Top Up" <?= $b['kategori'] == 'Top Up' ? 'selected' : '' ?>>Top Up</option>
                      <option value="Pembayaran" <?= $b['kategori'] == 'Pembayaran' ? 'selected' : '' ?>>Pembayaran</option>
                      <option value="Pengembalian Dana" <?= $b['kategori'] == 'Pengembalian Dana' ? 'selected' : '' ?>>Pengembalian Dana</option>
                      <option value="Akun" <?= $b['kategori'] == 'Akun' ? 'selected' : '' ?>>Akun</option>
                      <option value="Promo" <?= $b['kategori'] == 'Promo' ? 'selected' : '' ?>>Promo</option>
                    </select>
                  </div>
                  <div class="mb-3">
                    <label class="block mb-2 text-sm font-medium text-white">Pertanyaan</label>
                    <input type="text" name="pertanyaan" class="custom-input block w-full" value="<?= htmlspecialchars($b['pertanyaan']) ?>" required>
                  </div>
                  <div class="mb-3">
                    <label class="block mb-2 text-sm font-medium text-white">Jawaban</label>
                    <textarea name="jawaban" class="custom-input block w-full" rows="5" required><?= htmlspecialchars($b['jawaban']) ?></textarea>
                  </div>
                  
                <div class="flex items-center justify-end mt-4">
                    <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-4 py-2 me-2">Simpan</button>
                    <button data-modal-hide="edit-modal<?= $b['id'] ?>" type="button" class="bg-red-700 hover:bg-red-800 text-white font-medium rounded-lg text-sm px-4 py-2">Tutup</button>
                </div>
              </form>
            </div>
        </div>
    </div>
  </div>

  <!-- Modal Konfirmasi Hapus -->
  <div id="hapus-modal<?= $b['id'] ?>" tabindex="-1" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
      <div class="relative p-4 w-full max-w-md max-h-full">
          <div class="relative bg-murky-800 rounded-lg shadow">
              <button type="button" class="absolute top-3 end-2.5 text-gray-400 bg-transparent hover:bg-gray-700 hover:text-white rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center" data-modal-hide="hapus-modal<?= $b['id'] ?>">
                  <i class="fa-solid fa-times"></i>
              </button>
              <div class="p-4 md:p-5 text-center">
                  <i class="fa-solid fa-trash-can text-5xl text-gray-400 mb-4"></i>
                  <h3 class="mb-5 text-lg font-normal text-white">Apakah Anda yakin ingin menghapus data FAQ ini?</h3>
                  <button onclick="window.location.href='<?= base_url('admin/bantuan/hapus/' . $b['id']) ?>'" type="button" class="text-white bg-red-600 hover:bg-red-800 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5 text-center">
                      Hapus
                  </button>
                  <button data-modal-hide="hapus-modal<?= $b['id'] ?>" type="button" class="py-2.5 px-5 ms-3 text-sm font-medium text-white bg-murky-700 hover:bg-gray-600 rounded-lg">Batal</button>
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
      });
      
      $('.dataTables_paginate').hide();
      
      $('#table-search').on('keyup', function() {
          table.search(this.value).draw();
      });
      
      $('#table-search').on('change', function() {
          if (!this.value) {
              table.search('').draw();
          }
      });
      
      $('#prev-button').on('click', function() {
          table.page('previous').draw('page');
      });
      
      $('#next-button').on('click', function() {
          table.page('next').draw('page');
      });
      
      table.on('draw', function() {
          var info = table.page.info();
          $('#prev-button').prop('disabled', info.page === 0);
          $('#next-button').prop('disabled', info.page === info.pages - 1);
      });
  });
</script>

<?= $this->endSection() ?>
