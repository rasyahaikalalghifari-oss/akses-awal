<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>WARUNG ABIES CUP</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navigasi.php';?>
<style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f8f6f6ff;
      color: #ffffff;
      padding: 30px;
    }

   

    .container {
      max-width: 700px;
      margin: auto;
      background-color: #444141ff;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 0 15px rgba(255, 215, 0, 0.2);
    }

    h1 {
      text-align: center;
      color: #ffd700;
      margin-bottom: 30px;
    }

    label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
    }

    input, select {
      width: 100%;
      padding: 10px;
      border-radius: 6px;
      border: none;
      margin-top: 5px;
      background-color: #666565ff;
      color: white;
    }

    input[type="submit"] {
      background-color: #ffd700;
      color: black;
      font-weight: bold;
      cursor: pointer;
      margin-top: 25px;
      transition: background-color 0.3s;
    }

    input[type="submit"]:hover {
      background-color: #e5c100;
    }
    
    .divider {
      margin: 20px 0;
      border-top: 1px dashed #444;
    }

    .player-section {
      margin-bottom: 20px;
    }

    .qris-info {
      text-align: center;
      margin: 20px 0;
      img: jpg('1.jpg')
    }

    .qris-img {
      max-width: 100%;
      height: auto;
      border-radius: 8px;
      margin-top: 10px;
    }

    .note {
      font-size: 14px;
      color: #aaa;
      margin-top: 10px;
    }
</style>
  
  <div class="container">
    <h1>Pendaftaran Turnamen MOBILE LEGENDS</h1>
    <form action="javascript:alert('Form submitted!');" method="POST" enctype="multipart/form-data">

      <label for="asal_Kota">Asal Kota</label>
      <input type="text" id="asal_Kota" name="asal_Kota" required>

      <label for="team_name">Nama Tim</label>
      <input type="text" id="team_name" name="team_name" required>

      <label for="wa_ketua">No. WhatsApp Ketua Tim</label>
      <input type="text" id="wa_ketua" name="wa_ketua" required>

      <div class="divider"></div>

      <h3 style="color:#ffd700;">Data Pemain</h3>

      <div class="player-section">
        <label for="pemain1">Nama Pemain 1</label>
        <input type="text" id="pemain1" name="pemain1" required>

        <label for="id1">ID ML (Contoh: 12345678)</label>
        <input type="text" id="id1" name="id1" required>

        <label for="role1">Role</label>
        <select id="role1" name="role1" required>
          <option value="">-- Pilih Role --</option>
          <option value="Tank">Tank</option>
          <option value="Fighter">Fighter</option>
          <option value="Assassin">Assassin</option>
          <option value="Mage">Mage</option>
          <option value="Marksman">Marksman</option>
          <option value="Support">Support</option>
        </select>
      </div>

      <div class="player-section">
        <label for="pemain2">Nama Pemain 2</label>
        <input type="text" id="pemain2" name="pemain2" required>

        <label for="id2">ID ML</label>
        <input type="text" id="id2" name="id2" required>

        <label for="role2">Role</label>
        <select id="role2" name="role2" required>
          <option value="">-- Pilih Role --</option>
          <option value="Tank">Tank</option>
          <option value="Fighter">Fighter</option>
          <option value="Assassin">Assassin</option>
          <option value="Mage">Mage</option>
          <option value="Marksman">Marksman</option>
          <option value="Support">Support</option>
        </select>
      </div>
      
      <div class="player-section">
        <label for="pemain3">Nama Pemain 3</label>
        <input type="text" id="pemain3" name="pemain3" required>

        <label for="id3">ID ML</label>
        <input type="text" id="id3" name="id3" required>

        <label for="role3">Role</label>
        <select id="role3" name="role3" required>
          <option value="">-- Pilih Role --</option>
          <option value="Tank">Tank</option>
          <option value="Fighter">Fighter</option>
          <option value="Assassin">Assassin</option>
          <option value="Mage">Mage</option>
          <option value="Marksman">Marksman</option>
          <option value="Support">Support</option>
        </select>
      </div>

      <div class="player-section">
        <label for="pemain4">Nama Pemain 4</label>
        <input type="text" id="pemain4" name="pemain4" required>

        <label for="id4">ID ML</label>
        <input type="text" id="id4" name="id4" required>

        <label for="role4">Role</label>
        <select id="role4" name="role4" required>
          <option value="">-- Pilih Role --</option>
          <option value="Tank">Tank</option>
          <option value="Fighter">Fighter</option>
          <option value="Assassin">Assassin</option>
          <option value="Mage">Mage</option>
          <option value="Marksman">Marksman</option>
          <option value="Support">Support</option>
        </select>
      </div>

      <div class="player-section">
        <label for="pemain5">Nama Pemain 5</label>
        <input type="text" id="pemain5" name="pemain5" required>

        <label for="id5">ID ML</label>
        <input type="text" id="id5" name="id5" required>

        <label for="role5">Role</label>
        <select id="role5" name="role5" required>
          <option value="">-- Pilih Role --</option>
          <option value="Tank">Tank</option>
          <option value="Fighter">Fighter</option>
          <option value="Assassin">Assassin</option>
          <option value="Mage">Mage</option>
          <option value="Marksman">Marksman</option>
          <option value="Support">Support</option>
        </select>
      </div>

      <div class="divider"></div>

      <div class="qris-info">
        <h2>Pembayaran via QRIS</h2>
        <p>Silakan transfer biaya pendaftaran ke QRIS berikut:</p>
        <img jgp="1.jpg" alt="kode QRIS untuk pembayaran turnamen mobile legends">
        <p class="note">Nominal: Rp 150.000<br>Nama Penerima: Rasya Haikal Al Ghifari</p>
      </div>

 
      <label for="bukti">Upload Bukti Pembayaran</label>
      <input type="file" name="bukti" id="bukti" accept=".jpg,.jpeg,.png,.pdf" required>

      <input type="submit" value="KIRIM" name="submit_button">
    </form>
  </div>

 

</body>
</html>