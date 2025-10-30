<?php
date_default_timezone_set("Asia/Jakarta");

// Daftar produk
$produk = [
  ["kode" => "M001", "nama" => "Nasi Campur Anggrek", "harga" => 58000, "stok" => 50],
  ["kode" => "M002", "nama" => "Kwetiau Goreng Syahdan", "harga" => 52000, "stok" => 40],
  ["kode" => "M003", "nama" => "Ayam Penyet Khas Kampus", "harga" => 42000, "stok" => 30],
  ["kode" => "D001", "nama" => "Espresso Segar", "harga" => 25000, "stok" => 60],
  ["kode" => "D002", "nama" => "Kopi Karamel Manis", "harga" => 35000, "stok" => 50],
  ["kode" => "D003", "nama" => "Mocha Susu Cokelat", "harga" => 40000, "stok" => 40]
];


// Fungsi-fungsi
function cariProduk($array_produk, $kode) {
  foreach ($array_produk as $index => $item) {
    if ($item["kode"] === $kode) return $index;
  }
  return null;
}

function hitungSubtotal($harga, $jumlah) {
  return $harga * $jumlah;
}

function hitungDiskon($total) {
  if ($total >= 100000) return $total * 0.10;
  elseif ($total >= 50000) return $total * 0.05;
  else return 0;
}

function hitungPajak($total, $persen = 11) {
  return $total * ($persen / 100);
}

function kurangiStok(&$produk, $jumlah) {
  $produk["stok"] -= $jumlah;
}

function formatRupiah($angka) {
  return "Rp " . number_format($angka, 0, ',', '.');
}

// Simulasi transaksi (bisa diganti dengan input dari form)
$transaksi = [
  ["kode" => "M001", "jumlah" => 2],
  ["kode" => "D003", "jumlah" => 1]
];

// Ambil data dari form
$nama = $_POST['nama'] ?? 'Pelanggan';
$email = $_POST['email'] ?? '-';
$catatan = $_POST['catatan'] ?? '-';

// Proses transaksi
$subtotal = 0;
foreach ($transaksi as $item) {
  $index = cariProduk($produk, $item["kode"]);
  if ($index !== null) {
    $totalItem = hitungSubtotal($produk[$index]["harga"], $item["jumlah"]);
    $subtotal += $totalItem;
    kurangiStok($produk[$index], $item["jumlah"]);
  }
}
$diskon = hitungDiskon($subtotal);
$setelahDiskon = $subtotal - $diskon;
$ppn = hitungPajak($setelahDiskon);
$totalBayar = $setelahDiskon + $ppn;
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Struk Belanja - Minimarket Sejahtera</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="order-form-container">
  <h2>Struk Belanja - Minimarket Sejahtera</h2>
  <p><strong>Tanggal:</strong> <?= date("d F Y") ?></p>
  <p><strong>Nama:</strong> <?= htmlspecialchars($nama) ?></p>
  <p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
  <p><strong>Catatan:</strong> <?= nl2br(htmlspecialchars($catatan)) ?></p>

  <table>
    <thead>
      <tr>
        <th>Produk</th>
        <th>Harga</th>
        <th>Jumlah</th>
        <th>Total</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($transaksi as $item): 
        $index = cariProduk($produk, $item["kode"]);
        if ($index === null) continue;
        $p = $produk[$index];
        $totalItem = hitungSubtotal($p["harga"], $item["jumlah"]);
      ?>
      <tr>
        <td><?= $p["nama"] ?></td>
        <td><?= formatRupiah($p["harga"]) ?></td>
        <td><?= $item["jumlah"] ?></td>
        <td><?= formatRupiah($totalItem) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <p><strong>Subtotal:</strong> <?= formatRupiah($subtotal) ?></p>
  <p><strong>Diskon:</strong> <?= formatRupiah($diskon) ?></p>
  <p><strong>Subtotal setelah diskon:</strong> <?= formatRupiah($setelahDiskon) ?></p>
  <p><strong>PPN (11%):</strong> <?= formatRupiah($ppn) ?></p>
  <p><strong>Total Bayar:</strong> <?= formatRupiah($totalBayar) ?></p>

  <h3>Status Stok Setelah Transaksi:</h3>
  <ul>
    <?php foreach ($transaksi as $item): 
      $index = cariProduk($produk, $item["kode"]);
      if ($index !== null):
    ?>
      <li><?= $produk[$index]["nama"] ?>: <?= $produk[$index]["stok"] ?> pcs</li>
    <?php endif; endforeach; ?>
  </ul>
</div>
</body>
</html>