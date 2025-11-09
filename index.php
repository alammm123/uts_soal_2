<?php
//DAFTAR PRODUK
$produk = [
  [
    "nama" => "Oli Mesin",
    "harga" => 45000,
    "gambar" => "img/OLI.jpeg"
  ],
  [
    "nama" => "Kampas Rem Depan",
    "harga" => 30000,
    "gambar" => "img/kampas_rem_depan.jpeg"
  ],
  [
    "nama" => "Busi",
    "harga" => 25000,
    "gambar" => "img/busi.jpeg"
  ],
  [
    "nama" => "Rantai Motor",
    "harga" => 80000,
    "gambar" => "img/rantai_motor.jpeg"
  ],
  [
    "nama" => "Filter Udara",
    "harga" => 40000,
    "gambar" => "img/filter_udara.jpeg"
  ],
  [
    "nama" => "Kabel Gas",
    "harga" => 20000,
    "gambar" => "img/kabel_gas.jpeg"
  ]
];

function tampilkanProduk($produk) {
  //LOOPING
  foreach ($produk as $p) {
    echo "
    <div class='produk'>
      <img src='{$p['gambar']}' alt='{$p['nama']}'>
      <h3>{$p['nama']}</h3>
      <p>Rp " . number_format($p['harga'], 0, ',', '.') . "</p>
      <button onclick=\"tambahKeranjang('{$p['nama']}', {$p['harga']})\">Tambah ke Keranjang</button>
    </div>
    ";
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Alam Sperpat Motor</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <!-- Navbar -->
  <header>
    <h1>Alam Sperpat Motor</h1>
  </header>

  <!-- Beranda -->
  <section id="beranda" class="hero">
    <h2>Selamat Datang di Toko Alam Sperpat Motor</h2>
    <p>Tersedia berbagai macam suku cadang motor berkualitas dengan harga terjangkau.</p>
  </section>

  <!-- Produk -->
  <section id="produk">
    <h2>Daftar Produk</h2>
    <div class="produk-container">
      <?php 
        tampilkanProduk($produk);
      ?>
    </div>
  </section>

  <!-- Keranjang Belanja -->
  <section id="keranjang">
    <h2>Keranjang Belanja</h2>
    <ul id="daftar-keranjang"></ul>
    <p id="total">Total: Rp 0</p>
  </section>

  <!-- Footer -->
  <footer>
    <p>© 2025 Alam Sperpat Motor | Suku Cadang Motor Berkualitas</p>
    <p>Alamat: Jl.Industri No. 17, Purwakarta | Telp:0899876781</p>
  </footer>

  <script src="script.js"></script>
</body>
</html>
