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
  <?php if (session()->getFlashdata('info')) : ?>
    <div class="p-4 mb-4 text-sm text-yellow-300 rounded-lg bg-murky-800" role="alert">
      <span class="font-medium">Warning!</span> <?= session()->getFlashdata('info') ?>
    </div>
  <?php endif; ?>
  <?php if (session()->get('errors')) : ?>
    <div class="p-4 mb-4 text-sm text-red-500 rounded-lg bg-murky-800" role="alert">
        <span class="font-medium">Validasi Gagal!</span>
        <ul class="mt-1 list-disc list-inside">
            <?php foreach (session()->get('errors') as $error) : ?>
                <li><?= esc($error) ?></li>
            <?php endforeach ?>
        </ul>
    </div>
  <?php endif; ?>
  
  <div class="px-4 mx-auto w-full">
      <h2 class="mb-8 text-xl font-bold text-white">Pengaturan Website</h2>
      <form action="<?= base_url('admin/website/update') ?>" method="post" enctype="multipart/form-data">
          <div class="grid gap-4 sm:grid-cols-2 sm:gap-6 space-y-3">
              <div class="w-full">
                <?php if (!empty($settings['web_icon'])) : ?>
                <div>
                  <img src="<?= base_url('img/web/' . $settings['web_icon']) ?>" alt="Web Icon" class="mb-2" style="width: 50px;">
                </div>
                <?php endif; ?>
                  <label for="icon" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Icon</label>
                  <input type="file" name="web_icon" class="custom-input block w-full" accept="image/*">
              </div>
              <div class="w-full">
                <?php if (!empty($settings['web_logo'])) : ?>
                <div>
                  <img src="<?= base_url('img/web/' . $settings['web_logo']) ?>" alt="Web Logo" class="mb-2" style="width: 150px; height: 50px;">
                </div>
                <?php endif; ?>
                  <label for="logo" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Logo</label>
                  <input type="file" name="web_logo" class="custom-input block w-full" accept="image/*">
              </div>
              <div class="w-full">
                <?php if (!empty($settings['footer_logo'])) : ?>
                <div>
                  <img src="<?= base_url('img/web/' . $settings['footer_logo']) ?>" alt="Footer Logo" class="mb-2" style="height: 50px;">
                </div>
                <?php endif; ?>
                  <label for="footer_logo" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Footer Brand Logo</label>
                  <input type="file" name="footer_logo" class="custom-input block w-full" accept="image/*">
              </div>
              <div class="w-full">
                <?php if (!empty($settings['footer_banner'])) : ?>
                <div>
                  <img src="<?= base_url('img/web/' . $settings['footer_banner']) ?>" alt="Footer Banner" class="mb-2" style="width: 150px; height: 50px; object-fit: cover;">
                </div>
                <?php endif; ?>
                  <label for="footer_banner" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Footer Brand Banner (Background)</label>
                  <input type="file" name="footer_banner" class="custom-input block w-full" accept="image/*">
              </div>
              <div class="w-full">
                  <label for="title" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Title Website</label>
                  <input type="text" name="web_title" class="custom-input block w-full" value="<?= $settings['web_title'] ?>" required>
              </div>
              <div class="w-full">
                  <label for="author" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Author</label>
                  <input type="text" name="web_author" class="custom-input block w-full" value="<?= $settings['web_author'] ?>" required>
              </div>
              <div class="w-full">
                  <label for="keywords" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Keywords</label>
                  <input type="text" name="web_keywords" class="custom-input block w-full" value="<?= $settings['web_keywords'] ?>" required>
              </div>
              <div class="w-full">
                  <label for="deskripsi" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Deskripsi Website</label>
                  <textarea type="text" name="web_description" class="custom-input block w-full" required><?= $settings['web_description'] ?></textarea>
              </div>
              <div class="w-full">
                  <label for="whatsApp" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">WhatsApp Admin</label>
                  <input type="number" name="whatsapp_admin" class="custom-input block w-full" value="<?= $settings['whatsapp_admin'] ?>" required>
              </div>
              <div class="w-full">
                  <label for="instagram" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Instagram</label>
                  <input type="text" name="instagram" class="custom-input block w-full" value="<?= $settings['instagram'] ?>" required>
              </div>
              <div class="w-full">
                  <label for="tiktok" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tiktok</label>
                  <input type="text" name="tiktok" class="custom-input block w-full" value="<?= $settings['tiktok'] ?>" required>
              </div>
              <div class="w-full">
                  <label for="whatsapp_cs" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">WhatsApp CS</label>
                  <input type="number" name="whatsapp_cs" class="custom-input block w-full" value="<?= $settings['whatsapp_cs'] ?>" required>
              </div>
              <div class="w-full">
                  <label for="email" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Email CS</label>
                  <input type="email" name="email" class="custom-input block w-full" value="<?= $settings['email'] ?>" required>
              </div>
              <div class="w-full">
                  <label for="help_footer_title" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Help Footer Title</label>
                  <input type="text" name="help_footer_title" class="custom-input block w-full" value="<?= $settings['help_footer_title'] ?>" required>
              </div>
              <div class="w-full">
                  <label for="help_footer_btn" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Help Footer Button Text</label>
                  <input type="text" name="help_footer_btn" class="custom-input block w-full" value="<?= $settings['help_footer_btn'] ?>" required>
              </div>
              <div class="w-full sm:col-span-2">
                  <label for="help_footer_desc" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Help Footer Description</label>
                  <textarea name="help_footer_desc" class="custom-input block w-full" rows="3" required><?= $settings['help_footer_desc'] ?></textarea>
              </div>
              <div class="w-full">
                  <label for="menu_kalkulator_title" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Menu Kalkulator Title</label>
                  <input type="text" name="menu_kalkulator_title" class="custom-input block w-full" value="<?= !empty($settings['menu_kalkulator_title']) ? $settings['menu_kalkulator_title'] : 'Kalkulator' ?>" required>
              </div>
              <div class="w-full">
                  <label for="menu_bantuan_title" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Menu Bantuan Title</label>
                  <input type="text" name="menu_bantuan_title" class="custom-input block w-full" value="<?= !empty($settings['menu_bantuan_title']) ? $settings['menu_bantuan_title'] : 'Bantuan' ?>" required>
              </div>
              <div class="w-full">
                  <label for="menu_berita_title" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Menu Berita Title</label>
                  <input type="text" name="menu_berita_title" class="custom-input block w-full" value="<?= !empty($settings['menu_berita_title']) ? $settings['menu_berita_title'] : 'Berita' ?>" required>
              </div>
              <div class="w-full sm:col-span-2">
                  <label for="footer_description" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Footer Description (Dibawah Logo Footer)</label>
                  <textarea name="footer_description" class="custom-input block w-full" rows="3" required><?= !empty($settings['footer_description']) ? $settings['footer_description'] : '' ?></textarea>
              </div>
              <div class="w-full sm:col-span-2">
                  <label for="privacy_policy" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Kebijakan Privasi</label>
                  <textarea name="privacy_policy" class="custom-input block w-full" rows="5" required><?= !empty($settings['privacy_policy']) ? $settings['privacy_policy'] : '' ?></textarea>
              </div>
              <div class="w-full sm:col-span-2">
                  <label for="terms_conditions" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Syarat & Ketentuan</label>
                  <textarea name="terms_conditions" class="custom-input block w-full" rows="5" required><?= !empty($settings['terms_conditions']) ? $settings['terms_conditions'] : '' ?></textarea>
              </div>

          </div>
          <div class="flex mt-5 items-center">
            <div class="inline-flex">
              <button type="submit" class="text-white bg-blue-600 hover:bg-blue-700 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center me-2">Simpan</button>
            </div>
          </div>
      </form>
  </div>
</section>

<?php $this->endSection(); ?>