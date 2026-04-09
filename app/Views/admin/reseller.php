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
  
  <p class="text-xl font-semibold text-left rtl:text-right text-gray-900 dark:text-white">Data Reseller (Gold & Platinum)</p>
  
  <div class="flex justify-between items-center mt-4">
      <div class="w-full mr-2">
          <input type="text" id="table-search" class="custom-input block w-full" placeholder="Cari Reseller...">
      </div>
      <button type="button" class="focus:outline-none text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-5 py-2.5 whitespace-nowrap" data-modal-target="tambah-reseller-modal" data-modal-toggle="tambah-reseller-modal">Tambah Reseller</button>
  </div>
  
  <div class="relative overflow-x-auto mt-4">
      <table class="w-full text-sm text-left rtl:text-right text-white" id="table">
          <thead class="whitespace-nowrap">
              <tr class="border-y border-murky-800 bg-murky-900 whitespace-nowrap">
                  <th scope="col" class="px-6 py-3">No</th>
                  <th scope="col" class="px-6 py-3">User ID</th>
                  <th scope="col" class="px-6 py-3">Nama</th>
                  <th scope="col" class="px-6 py-3">Username</th>
                  <th scope="col" class="px-6 py-3">Saldo</th>
                  <th scope="col" class="px-6 py-3">Level</th>
                  <th scope="col" class="px-6 py-3">WhatsApp</th>
                  <th scope="col" class="px-6 py-3">Aksi</th>
              </tr>
          </thead>
          <tbody>
              <?php foreach ($resellers as $index => $user) : ?>
                  <tr class="whitespace-nowrap">
                      <td class="px-6 py-4"><?= $index + 1 ?></td>
                      <td class="px-6 py-4"><?= $user['id'] ?></td>
                      <td class="px-6 py-4"><?= $user['nama'] ?></td>
                      <td class="px-6 py-4"><?= $user['username'] ?></td>
                      <td class="px-6 py-4"><?= 'Rp ' . number_format($user['balance'], 0, ',', '.') ?></td>
                      <td class="px-6 py-4">
                          <?php if($user['role'] == 'Silver'): ?>
                              <span class="bg-gray-400 text-gray-900 text-xs font-medium px-2.5 py-0.5 rounded border border-gray-600">Silver</span>
                          <?php elseif($user['role'] == 'Gold'): ?>
                              <span class="bg-yellow-900 text-yellow-300 text-xs font-medium px-2.5 py-0.5 rounded border border-yellow-300">Gold</span>
                          <?php else: ?>
                              <span class="bg-blue-900 text-blue-300 text-xs font-medium px-2.5 py-0.5 rounded border border-blue-300">Platinum</span>
                          <?php endif; ?>
                      </td>
                      <td class="px-6 py-4"><?= $user['whatsapp'] ?></td>
                      <td class="px-6 py-4">
                          <div class="flex">
                              <button type="button" class="focus:outline-none text-white bg-yellow-400 hover:bg-yellow-500 font-medium rounded-lg text-sm px-3 py-1 me-2" data-modal-target="edit-modal<?= $user['id'] ?>" data-modal-toggle="edit-modal<?= $user['id'] ?>">Edit</button>
                              <button type="button" class="focus:outline-none text-white bg-red-700 hover:bg-red-800 font-medium rounded-lg text-sm px-3 py-1 me-2" data-modal-target="hapus-modal<?= $user['id'] ?>" data-modal-toggle="hapus-modal<?= $user['id'] ?>">Hapus</button>
                          </div>
                      </td>
                  </tr>
              <?php endforeach; ?>
          </tbody>
      </table>
  </div>
</section>

<!-- Include Modals from Admin/User page (Reusable) -->
<?php foreach ($resellers as $user) : ?>
<!-- Edit Modal -->
<div id="edit-modal<?= $user['id'] ?>" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-2xl max-h-full">
        <div class="relative bg-murky-800 rounded-lg shadow">
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                <h3 class="text-xl font-semibold text-white">Edit Reseller #<?= $user['username'] ?></h3>
                <button type="button" class="bg-murky-800 inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-white rounded-lg hover:bg-murky-800 focus:outline-none" data-modal-hide="edit-modal<?= $user['id'] ?>">
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <div class="p-4 md:p-5 space-y-4">
              <form action="<?= base_url('admin/user/update/' . $user['id']) ?>" method="post">
                <?= csrf_field() ?>
                  <div class="mb-3">
                    <label class="block mb-2 text-sm font-medium text-white">Nama</label>
                    <input type="text" name="nama" class="custom-input block w-full" value="<?= $user['nama'] ?>" required>
                  </div>
                  <div class="mb-3">
                    <label class="block mb-2 text-sm font-medium text-white">Username</label>
                    <input type="text" name="username" class="custom-input block w-full" value="<?= $user['username'] ?>" required>
                  </div>
                  <div class="mb-3">
                    <label class="block mb-2 text-sm font-medium text-white">Role / Level</label>
                    <select class="custom-input block w-full" name="role" required>
                        <option value="Basic" <?= ($user['role'] == 'Basic') ? 'selected' : '' ?>>Basic (Downgrade)</option>
                        <option value="Silver" <?= ($user['role'] == 'Silver') ? 'selected' : '' ?>>Silver</option>
                        <option value="Gold" <?= ($user['role'] == 'Gold') ? 'selected' : '' ?>>Gold</option>
                        <option value="Platinum" <?= ($user['role'] == 'Platinum') ? 'selected' : '' ?>>Platinum</option>
                    </select>
                  </div>
                  <div class="mb-3">
                    <label class="block mb-2 text-sm font-medium text-white">Saldo</label>
                    <input type="number" name="balance" class="custom-input block w-full" value="<?= $user['balance'] ?>" required>
                  </div>
                <div class="flex items-center justify-end p-4 md:p-5 border-t border-gray-200 rounded-b dark:border-gray-600">
                    <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-3 py-2 me-2 text-center">Simpan Perubahan</button>
                    <button data-modal-hide="edit-modal<?= $user['id'] ?>" type="button" class="bg-red-700 py-2 px-3 text-sm text-white rounded-lg">Tutup</button>
                </div>
              </form>
            </div>
        </div>
    </div>
</div>

<!-- Hapus Modal -->
<div id="hapus-modal<?= $user['id'] ?>" tabindex="-1" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-md max-h-full">
        <div class="relative bg-murky-800 rounded-lg shadow">
            <div class="p-4 md:p-5 text-center">
                <i class="fa fa-exclamation-triangle text-4xl text-red-500 mb-4"></i>
                <h3 class="mb-5 text-lg font-normal text-white">Hapus Reseller ini?</h3>
                <button onclick="window.location.href='<?= base_url('admin/user/hapus/' . $user['id']) ?>'" type="button" class="text-white bg-red-600 font-medium rounded-lg text-sm inline-flex items-center px-5 py-2.5">Hapus</button>
                <button data-modal-hide="hapus-modal<?= $user['id'] ?>" type="button" class="py-2.5 px-5 ms-3 text-sm font-medium text-white bg-murky-700 rounded-lg">Batal</button>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>

<!-- Tambah Reseller Modal -->
<div id="tambah-reseller-modal" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative p-4 w-full max-w-2xl max-h-full">
        <div class="relative bg-murky-800 rounded-lg shadow">
            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                <h3 class="text-xl font-semibold text-white">Tambah Reseller Baru</h3>
                <button type="button" class="bg-murky-800 inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-white rounded-lg hover:bg-murky-800 focus:outline-none" data-modal-hide="tambah-reseller-modal">
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <div class="p-4 md:p-5 space-y-4">
              <form action="<?= base_url('admin/reseller/upgrade') ?>" method="post">
                <?= csrf_field() ?>
                  <div class="mb-3">
                    <label class="block mb-2 text-sm font-medium text-white">Pilih User Dari Data Member</label>
                    <select class="custom-input block w-full searchable-select" name="user_id" required>
                        <option value="">-- Cari Username / Nama --</option>
                        <?php foreach($all_users as $u): ?>
                            <option value="<?= $u['id'] ?>"><?= $u['username'] ?> - <?= $u['nama'] ?> (Saldo: <?= number_format($u['balance'], 0, ',', '.') ?>)</option>
                        <?php endforeach; ?>
                    </select>
                    <span class="text-[10px] text-gray-500 mt-1 block">Hanya menampilkan user dengan role 'Basic'</span>
                  </div>
                  
                  <div class="mb-3">
                    <label class="block mb-2 text-sm font-medium text-white">Role / Level Reseller</label>
                    <select class="custom-input block w-full" name="role" required>
                        <option value="Silver">Silver</option>
                        <option value="Gold">Gold</option>
                        <option value="Platinum" selected>Platinum</option>
                    </select>
                  </div>
                  
                  <div class="mb-3">
                    <label class="block mb-2 text-sm font-medium text-white">Tambahan Saldo (Opsional)</label>
                    <input type="number" name="balance_add" class="custom-input block w-full" value="0">
                  </div>

                <div class="flex items-center justify-end p-4 md:p-5 border-t border-gray-200 rounded-b dark:border-gray-600">
                    <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 font-medium rounded-lg text-sm px-5 py-2.5 text-center me-2">Jadikan Reseller</button>
                    <button data-modal-hide="tambah-reseller-modal" type="button" class="bg-red-700 py-2.5 px-5 text-sm text-white rounded-lg">Tutup</button>
                </div>
              </form>
            </div>
        </div>
    </div>
</div>

<script>
  $(document).ready(function() {
      var table = $('#table').DataTable({
          lengthChange: false,
          dom: 'rtip',
          pageLength: 10,
      });
      $('#table-search').on('keyup', function() { table.search(this.value).draw(); });
  });
</script>

<?= $this->endSection(); ?>
