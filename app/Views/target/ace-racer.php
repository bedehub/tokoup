<div class="grid grid-cols-12 gap-3 items-end">
  <div class="col-span-6 md:col-span-5">
    <label for="uid">ID</label>
    <input type="number" name="uid" id="uid" class="custom-input" placeholder="Ketikan ID" required>
  </div>
  <div class="col-span-6 md:col-span-4">
    <label for="server">Server</label>
    <select class="custom-input" id="server" name="server">
        <option value="">Pilih Server</option>
        <option value="10001">JAPAN_A</option>
        <option value="10501">JAPAN_B</option>
        <option value="10011">KOREA_A</option>
        <option value="10511">KOREA_B</option>
        <option value="10021">ASIA_A</option>
        <option value="10521">ASIA_B</option>
        <option value="10031">NORTH AMERICA_A</option>
        <option value="10531">NORTH AMERICA_B</option>
        <option value="10041">EUROPE_A</option>
        <option value="10541">EUROPE_B</option>
    </select>
  </div>
  <div class="col-span-12 md:col-span-3">
    <button type="button" id="btn-cek-id" class="btn-tk-cek w-full" onclick="checkGameID()" style="height:45px;">
      <i class="fa fa-search"></i> Cek ID
    </button>
  </div>
</div>

<div id="nickname-result" class="nickname-box">
  <i class="fa fa-user-check"></i>
  <div>
    <div style="font-size:11px; opacity:0.6;">Nickname Akun:</div>
    <div id="nickname-text" class="nickname-text">-</div>
  </div>
</div>