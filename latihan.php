<?php
$nama = "Rani";
$jumlah = 1;
$status = "aktif";
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Latihan PHP - Minggu 10</title>
</head>
<body>
  <main>
    <h1>Buku Tamu</h1>
    <p>Nama: <?php echo $nama; ?></p>
    <p>Jumlah pesan: <?= $jumlah ?></p>
    <p>Status form:
      <?php
      if ($status === "aktif") {
          echo "Form siap";
      } else {
          echo "Form ditutup";
      }
      ?>
    </p>
  </main>
</body>
</html>