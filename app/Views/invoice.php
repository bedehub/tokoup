<?= $this->extend('template') ?>
<?= $this->section('content') ?>

<div class="flex flex-col gap-3 w-full max-w-screen-md mx-auto">
    <div class="flex flex-col gap-3 relative w-full">
      <div class="w-full p-4 bg-murky-900">
        <div class="mt-5">
          <p class="font-medium x-color-g">Terima Kasih!</p>
          <?php if ($invoice['status_pembayaran'] == 'Paid'): ?>
          <div>
            <p class="text-4xl text-gray-900 dark:text-white font-extrabold mt-3">Pembayaran anda terkonfirmasi.</p>
            <p class="font-normal text-gray-900 dark:text-gray-300 mt-3">Pesanan kamu <span class="x-color-g font-extrabold text-xl"><?= $invoice['order_id'] ?></span> berhasil di pesan, cek status pesanan anda pada invoice pembelian atau melalui menu cek transaksi.</p>
          </div>
          <?php else: ?>
          <div>
            <p class="text-4xl text-gray-900 dark:text-white font-extrabold mt-3">Harap selesaikan pembayaran.</p>
            <p class="font-normal text-gray-900 dark:text-gray-300 mt-3">Pesanan kamu <span class="x-color-g font-extrabold text-xl"><?= $invoice['order_id'] ?></span> menunggu pembayaran sebelum dikirim.</p>
            <div class="my-5">
              <p class="font-normal text-gray-900 dark:text-white mt-5">Pesanan ini akan kadaluwarsa pada</p>
              <div class="rounded-md x-bg-g px-4 py-2 my-2 text-center text-white" id="batasPembayaran">Waiting</div>
            </div>
          </div>
          <hr class="border-murky-600 mt-5 mb-5">
          <?php endif; ?>
          <div class="mt-5">
            <div class="flow-root">
              <ul role="list" class="divide-y divide-gray-200 dark:divide-gray-700">
                <li class="py-3 sm:py-4">
                  <div class="flex items-center">
                    <div class="flex-shrink-0">
                          <img class="object-cover lazy-image w-24 h-32 rounded" data-src="<?= base_url('img/games/' . $games['gambar']) ?>" alt="<?= $games['nama'] ?>" loading="lazy">
                    </div>
                    <div class="flex-1 min-w-0 ms-4">
                      <p class="text-xl font-medium text-gray-900 truncate dark:text-white"><?= $invoice['games'] ?></p>
                      <p class="text-sm text-gray-500 truncate dark:text-gray-400"><?= $invoice['produk'] ?></p>
                    <table class="mt-3">
                      <?php if ($invoice['nama_target'] !== 'Off'): ?>
                        <tr>
                          <th class="font-normal text-gray-900 dark:text-white">Nickname</th>
                          <td class="text-gray-500 truncate dark:text-gray-400 px-2"><?= $invoice['nama_target'] ?></td>
                        </tr>
                      <?php endif; ?>
                      <tr>
                        <th class="font-normal text-gray-900 dark:text-white">ID</th>
                        <td class="text-gray-500 truncate dark:text-gray-400 px-2"><?= $invoice['uid'] ?></td>
                      </tr>
                      <?php if ($invoice['server'] !== 'NoServer'): ?>
                          <tr>
                              <th class="font-normal text-gray-900 dark:text-white">Server</th>
                              <td class="text-gray-500 truncate dark:text-gray-400 px-2"><?= $invoice['server'] ?></td>
                          </tr>
                      <?php endif; ?>
                    </table>
                    </div>
                  </div>
                </li>
              </ul>
            </div>
          </div>
          <div class="mt-4">
            <div class="w-full bg-murky-800 text-white rounded-lg p-4 shadow">
              <table class="w-full">
                <tr>
                  <th class="text-left">Harga</th>
                  <td class="text-right py-1">Rp. <?= number_format($invoice['harga_jual'], 0, ',', '.') ?></td>
                </tr>
                <tr>
                  <th class="text-left">Fee</th>
                  <td class="text-right py-1">Rp. <?= number_format($invoice['fee'], 0, ',', '.') ?></td>
                </tr>
                <tr class="border-t border-murky-600">
                  <th class="text-left">Total Pembayaran</th>
                  <td class="font-bold x-color-g text-right py-3">Rp. <?= number_format($invoice['total_pembayaran'], 0, ',', '.') ?></td>
                </tr>
              </table>
            </div>
          </div><br>
          <div class="w-full bg-murky-800 text-white rounded-lg p-4 shadow">
        <!-- Transaksi Dibuat -->
        <div class="progress-step">
            <div class="step-icon completed">
                <span>✔</span>
            </div>
            <div class="step-text">
                <div class="text-green-500">
                    Transaksi Dibuat
                </div>
                <div class="subtext">Transaksi berhasil dibuat.</div>
            </div>
        </div>

        <!-- Pembayaran -->
        <div class="progress-step">
            <?php if ($invoice['status_pembelian'] == 'success' || $invoice['status_pembelian'] == 'Sukses'): ?>
                <div class="step-icon completed">
                    <span>✔</span>
                </div>
                <div class="step-text">
                    <div class="text-green-500">
                        Pembayaran
                    </div>
                    <div class="subtext">Pembayaran Berhasil.</div>
                </div>
            <?php elseif ($invoice['status_pembelian'] == 'Proses'): ?>
                <div class="step-icon completed">
                    <span>✔</span>
                </div>
                <div class="step-text">
                    <div class="text-green-500">
                        Pembayaran
                    </div>
                    <div class="subtext">Pembayaran Berhasil.</div>
                </div>
            <?php elseif ($invoice['status_pembelian'] == 'Pending'): ?>
                <div class="step-icon in-progress">
                    <span></span>
                </div>
                <div class="step-text">
                    <div class="text-yellow-500">
                        Pembayaran
                    </div>
                    <div class="subtext">Silakan Melakukan Pembayaran.</div>
                </div>
            <?php else: ?>
                <div class="step-icon expired">
                    <span>X</span>
                </div>
                <div class="step-text">
                    <div class="text-red-500">
                        Pembayaran
                    </div>
                    <div class="subtext">Pembayaran sudah kadaluwarsa.</div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Transaksi Selesai -->
        <div class="progress-step">
            <?php if ($invoice['status_pembelian'] == 'success' || $invoice['status_pembelian'] == 'Sukses'): ?>
                <div class="step-icon completed">
                    <span>✔</span>
                </div>
                <div class="step-text">
                    <div class="text-green-500">
                        Selesai
                    </div>
                    <div class="subtext">Pesanan Berhasil Dikirim.</div>
                </div>
            <?php elseif ($invoice['status_pembelian'] == 'Proses'): ?>
                <div class="step-icon in-progress">
                    <span></span>
                </div>
                <div class="step-text">
                    <div class="text-yellow-500">
                        Proses
                    </div>
                    <div class="subtext">Pesanan Sedang di Proses.</div>
                </div>
            <?php elseif ($invoice['status_pembelian'] == 'Pending'): ?>
                <div class="step-icon pending">
                    <span></span>
                </div>
                <div class="step-text">
                    <div class="text-grey-500">
                        Pending
                    </div>
                    <div class="subtext">Pesanan Pending.</div>
                </div>
            <?php else: ?>
                <div class="step-icon expired">
                    <span>X</span>
                </div>
                <div class="step-text">
                    <div class="text-red-500">
                        Gagal
                    </div>
                    <div class="subtext">Pesanan Gagal di Proses.</div>
                </div>
            <?php endif; ?>
        </div>
    </div>
          <div class="mt-5">
            <p class="text-xl text-gray-900 dark:text-white font-extrabold mt-3">Metode Pembayaran</p>
            <p class="text-md text-gray-900 dark:text-white font-normal"><?= $invoice['metode_pembayaran'] ?></p>
          </div>
          <hr class="border-murky-600 mt-5 mb-5">
          <div class="w-full">
            <div class="border-b border-murky-600 pb-3">
              <table class="w-full text-gray-900 dark:text-white">
                <tr>
                  <th class="text-left font-normal">Nomor Invoice</th>
                  <td class="text-right py-2"><?= $invoice['order_id'] ?></td>
                </tr>
                <tr>
                  <th class="text-left font-normal">Status Transaksi</th>
                  <td class="text-right py-2">
                    <?php if ($invoice['status_pembelian'] == 'success' || $invoice['status_pembelian'] == 'Sukses'): ?>
                          <span class="bg-green-100 text-green-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded dark:bg-green-900 dark:text-green-300"><?= $invoice['status_pembelian'] ?></span>
                            <?php elseif ($invoice['status_pembelian'] == 'Proses'): ?>
                            <span class="bg-indigo-100 text-indigo-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded dark:bg-indigo-900 dark:text-indigo-300"><?= $invoice['status_pembelian'] ?></span>
                            <?php elseif ($invoice['status_pembelian'] == 'Pending'): ?>
                            <span class="bg-yellow-100 text-yellow-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded dark:bg-yellow-900 dark:text-yellow-300"><?= $invoice['status_pembelian'] ?></span>
                            <?php else: ?>
                            <span class="bg-red-100 text-red-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded dark:bg-red-900 dark:text-red-300"><?= $invoice['status_pembelian'] ?></span>
                            <?php endif; ?>
                  </td>
                </tr>
                <tr>
                  <th class="text-left font-normal">Status Pembayaran</th>
                  <td class="text-right py-2">
                    <?php if ($invoice['status_pembayaran'] == 'Paid'): ?>
                          <span class="bg-green-100 text-green-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded dark:bg-green-900 dark:text-green-300"><?= $invoice['status_pembayaran'] ?></span>
                            <?php else: ?>
                            <span class="bg-red-100 text-red-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded dark:bg-red-900 dark:text-red-300"><?= $invoice['status_pembayaran'] ?></span>
                            <?php endif; ?>
                  </td>
                </tr>
                <tr>
                  <th class="text-left font-normal">Pesan</th>
                  <td class="text-right py-2"><?= $invoice['note'] ?></td>
                </tr>
              </table>
            </div>
            <?php if ($invoice['status_pembayaran'] == 'Unpaid'): ?>
            <div class="space-y-5">
              <div id="gambar-qris">
                <div class="mt-4">
                  <?php if ($invoice['metode_pembayaran'] == 'QRIS' || $invoice['metode_pembayaran'] == 'QRIS 2' || $invoice['metode_pembayaran'] == 'QRIS 3'): ?>
                  <p class="text-xl text-center font-bold text-gray-900 dark:text-white">Pindai kode QR</p>
                  <div class="flex items-center justify-center mx-auto my-3 mt-4">
                      <img src="<?= $invoice['kode_pembayaran'] ?>" class="bg-white rounded-lg p-1">
                  </div>
                  <?php elseif ($invoice['metode_pembayaran'] == 'DANA' || $invoice['metode_pembayaran'] == 'Dana' || $invoice['metode_pembayaran'] == 'OVO' || $invoice['metode_pembayaran'] == 'Ovo' || $invoice['metode_pembayaran'] == 'LINKAJA' || $invoice['metode_pembayaran'] == 'LinkAja' || $invoice['metode_pembayaran'] == 'GOPAY' || $invoice['metode_pembayaran'] == 'GoPay' || $invoice['metode_pembayaran'] == 'SHOPEEPAY' || $invoice['metode_pembayaran'] == 'ShopeePay' || $invoice['metode_pembayaran'] == 'Telkomsel' || $invoice['metode_pembayaran'] == 'Axis' || $invoice['metode_pembayaran'] == 'XL' || $invoice['metode_pembayaran'] == 'Tri'): ?>
                  <p class="text-xl text-center font-bold text-white">Bayar</p>
                  <span class="text-xs text-gray-500 dark:text-gray-300">Klik tombol bayar sekarang untuk melanjutkan pembayaran.</span>
                  <div class="flex items-center justify-center mx-auto my-3 mt-4 gap-3">
                      <a href="<?= $invoice['kode_pembayaran'] ?>" target="_blank" type="button" class="bg-blue-600 w-full text-white text-sm h-12 px-3 py-2 hover:opacity-80 rounded-md justify-center items-center gap-2 inline-flex">Bayar Sekarang</a>
                  </div>
                  <?php else: ?>
                  <p class="text-xl text-center font-bold text-gray-900 dark:text-white">Kode Pembayaran</p>
                  <div class="flex items-center justify-center mx-auto my-3 mt-4 gap-3">
                      <p id="kodePembayaran" class="text-2xl text-center font-bold text-gray-900 dark:text-white"><?= $invoice['kode_pembayaran'] ?></p>
                      <button onclick="salinKodePembayaran()"><i class="fa-regular fa-copy text-2xl text-center font-bold text-gray-900 dark:text-white"></i></button>
                  </div>
                  <?php endif; ?>
                </div>
              </div>
            </div>
            <?php endif; ?>
            <div class="mt-8">
              <div class="w-full bg-murky-800 text-white rounded-lg p-4 shadow">
                <p class="text-xl font-bold text-white">Panduan Pembayaran</p>
                <div class="pt-4">
                  <?= $invoice['cara_bayar'] ?>
                </div>
              </div>
            </div>

            <?php if ($invoice['status_pembelian'] == 'success' || $invoice['status_pembelian'] == 'Sukses'): ?>
            <div class="mt-8">
                <div class="w-full bg-murky-800 text-white rounded-lg p-6 shadow border border-green-500/30">
                    <div class="flex flex-col items-center text-center gap-4">
                        <div class="w-16 h-16 bg-green-500/10 rounded-full flex items-center justify-center">
                            <i class="fa fa-star text-green-500 text-2xl"></i>
                        </div>
                        <div>
                            <p class="text-xl font-bold text-white">Puas dengan layanan kami?</p>
                            <p class="text-gray-400 text-sm mt-1">Berikan rating dan ulasan Anda untuk membantu kami menjadi lebih baik.</p>
                        </div>
                        <button onclick="openRatingModal()" class="x-bg-g hover:opacity-90 text-white font-bold py-3 px-8 rounded-xl transition-all flex items-center gap-2">
                             <i class="fa fa-pen-nib"></i> Berikan Ulasan
                        </button>
                    </div>
                </div>
            </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
</div>

<!-- RATING MODAL -->
<div id="ratingModal" class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/90 hidden opacity-0 transition-opacity duration-300" data-backdrop="static" data-keyboard="false">
    <div class="bg-murky-900 border border-murky-700 w-full max-w-md rounded-2xl overflow-hidden shadow-2xl transform scale-95 transition-transform duration-300">
        <div class="p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold text-white">Beri Ulasan</h3>
                <?php if ($isReviewed): ?>
                <button onclick="closeRatingModal()" class="text-gray-400 hover:text-white"><i class="fa fa-times"></i></button>
                <?php endif; ?>
            </div>
            
            <div class="flex flex-col gap-6">
                <div class="text-center">
                    <p class="text-gray-400 text-sm mb-3">Ketuk bintang untuk memberi rating</p>
                    <div class="flex justify-center gap-3 text-3xl" id="star-container">
                        <i class="fa fa-star cursor-pointer text-murky-600 hover:text-yellow-400 transition-colors" data-value="1" onclick="setRating(1)"></i>
                        <i class="fa fa-star cursor-pointer text-murky-600 hover:text-yellow-400 transition-colors" data-value="2" onclick="setRating(2)"></i>
                        <i class="fa fa-star cursor-pointer text-murky-600 hover:text-yellow-400 transition-colors" data-value="3" onclick="setRating(3)"></i>
                        <i class="fa fa-star cursor-pointer text-murky-600 hover:text-yellow-400 transition-colors" data-value="4" onclick="setRating(4)"></i>
                        <i class="fa fa-star cursor-pointer text-murky-600 hover:text-yellow-400 transition-colors" data-value="5" onclick="setRating(5)"></i>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Tulis ulasan Anda</label>
                    <textarea id="ulasanText" class="w-full bg-murky-800 border-murky-700 rounded-xl p-4 text-white placeholder:text-gray-600 focus:ring-2 focus:ring-green-500 outline-none min-h-[120px]" placeholder="Bagaimana pengalaman Anda belanja di Bedetopup?"></textarea>
                </div>

                <button id="submitRating" onclick="submitTestimoni()" class="w-full x-bg-g text-white font-bold py-4 rounded-xl shadow-lg shadow-green-500/20 hover:scale-[1.02] active:scale-95 transition-all">
                    Kirim Ulasan
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  
  // Mandatory Rating Logic
  <?php if (($invoice['status_pembelian'] == 'success' || $invoice['status_pembelian'] == 'Sukses') && !$isReviewed): ?>
  setTimeout(() => {
    openRatingModal();
    // Add instruction message
    const modalBody = document.querySelector('#ratingModal .flex.flex-col.gap-6');
    const msg = document.createElement('div');
    msg.className = 'bg-green-500/10 border border-green-500/20 rounded-xl p-3 text-green-400 text-xs text-center mb-2';
    msg.innerHTML = '<i class="fa fa-info-circle mr-1"></i> Pesanan Anda sukses! Mohon berikan ulasan singkat.';
    modalBody.prepend(msg);
  }, 1000);
  <?php endif; ?>

  var thirtyMinutes = 30 * 60; // 30 minutes in seconds

  // Function to get or set endTime
  function updateEndTime() {
    var currentTime = Math.floor(Date.now() / 1000);
    var endTime = sessionStorage.getItem('endTime');
    
    if (!endTime) {
      // Set a new endTime if not already set
      endTime = currentTime + thirtyMinutes;
      sessionStorage.setItem('endTime', endTime);
    }

    return endTime;
  }

  var endTime = updateEndTime();

  var x = setInterval(function() {
    var now = Math.floor(Date.now() / 1000);
    var timeRemaining = endTime - now;

    if (timeRemaining <= 0) {
      clearInterval(x);
      document.getElementById("batasPembayaran").innerHTML = "Melewati batas waktu pembayaran!";

      var gambarQris = document.getElementById('gambar-qris');
      if (gambarQris) {
        gambarQris.style.display = 'none';
      }

      // Optionally, you might want to clear the endTime
      sessionStorage.removeItem('endTime');
      return;
    }

    var hours = Math.floor(timeRemaining / 3600);
    var minutes = Math.floor((timeRemaining % 3600) / 60);
    var seconds = timeRemaining % 60;

    var CountDown = `${minutes} Menit, ${seconds} Detik`;
    document.getElementById("batasPembayaran").innerHTML = CountDown;
  }, 1000);

  function salinKodePembayaran() {
    var kodePembayaran = document.getElementById('kodePembayaran');
    var textarea = document.createElement('textarea');
    textarea.value = kodePembayaran.textContent;
    textarea.style.position = 'fixed';
    textarea.style.opacity = 0;

    document.body.appendChild(textarea);
    textarea.select();
    document.execCommand('copy');
    document.body.removeChild(textarea);

    Swal.fire({
      toast: true,
      position: "top",
      showConfirmButton: false,
      timer: 3000,
      timerProgressBar: false,
      didOpen: (toast) => {
        toast.onmouseenter = Swal.stopTimer;
        toast.onmouseleave = Swal.resumeTimer;
      }
    }).fire({
      icon: 'success',
      title: 'Kode pembayaran telah disalin!'
    });
  }
});

let currentRating = 0;

function openRatingModal() {
    const modal = document.getElementById('ratingModal');
    modal.classList.remove('hidden');
    setTimeout(() => {
        modal.classList.remove('opacity-0');
        modal.querySelector('div').classList.remove('scale-95');
    }, 10);
}

function closeRatingModal() {
    const modal = document.getElementById('ratingModal');
    modal.classList.add('opacity-0');
    modal.querySelector('div').classList.add('scale-95');
    setTimeout(() => {
        modal.classList.add('hidden');
    }, 300);
}

function setRating(val) {
    currentRating = val;
    const stars = document.querySelectorAll('#star-container i');
    stars.forEach((star, idx) => {
        if (idx < val) {
            star.classList.replace('text-murky-600', 'text-yellow-400');
            star.classList.replace('fa-regular', 'fa-solid'); // If using mixed icons
        } else {
            star.classList.replace('text-yellow-400', 'text-murky-600');
        }
    });
}

function submitTestimoni() {
    const ulasan = document.getElementById('ulasanText').value;
    const orderId = '<?= $invoice['order_id'] ?>';

    if (currentRating === 0) {
        Swal.fire({ icon: 'error', title: 'Oops...', text: 'Silakan pilih rating bintang terlebih dahulu!' });
        return;
    }

    if (ulasan.length < 5) {
        Swal.fire({ icon: 'error', title: 'Oops...', text: 'Ulasan terlalu pendek!' });
        return;
    }

    const btn = document.getElementById('submitRating');
    btn.disabled = true;
    btn.innerText = 'Mengirim...';

    fetch('<?= base_url('testimoni/simpan') ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            order_id: orderId,
            rating: currentRating,
            ulasan: ulasan
        })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: data.message });
            closeRatingModal();
            // Hide the rating section
            document.querySelector('.border-green-500\\/30').parentElement.style.display = 'none';
        } else {
            Swal.fire({ icon: 'error', title: 'Gagal!', text: data.message });
            btn.disabled = false;
            btn.innerText = 'Kirim Ulasan';
        }
    })
    .catch(err => {
        console.error(err);
        btn.disabled = false;
        btn.innerText = 'Kirim Ulasan';
    });
}
</script>

<?= $this->endSection() ?>
