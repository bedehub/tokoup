<div class="grid grid-cols-1 md:grid-cols-2 gap-3">
  <div>
    <label for="uid">UID</label>
    <input type="number" name="uid" id="uid" class="custom-input" placeholder="Ketikan UID" required>
  </div>
  <div>
    <label for="server">Server</label>
    <select class="custom-input" id="server" name="server" required>
      <option value="">Pilih Server</option>
      <option value="os_usa">America</option>
      <option value="os_asia">Asia</option>
      <option value="os_euro">Europe</option>
      <option value="os_cht">TW_HK_MO</option>
    </select>
  </div>
</div>

<div id="nickname-result" class="nickname-box">
  <i></i>
  <div>
    <div id="nickname-text" class="nickname-text">-</div>
  </div>
</div>