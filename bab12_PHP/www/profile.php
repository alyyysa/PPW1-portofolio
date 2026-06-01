<?php
$nama  = "Alyssa Intan Widowati";
$nim   = "1234567890123";
$prodi = "Teknik Rekayasa Perangkat Lunak";
$kota  = "Yogyakarta";
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <title>Profil Mahasiswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f0f4f8; }
    .card { max-width: 500px; margin: 60px auto; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.1); }
    .card-header { background-color: #4A90D9; color: white; font-weight: bold; font-size: 1.2rem; border-radius: 12px 12px 0 0; }
    th { background-color: #e8f0fb; width: 140px; }
  </style>
</head>
<body>
  <div class="card">
    <div class="card-header text-center py-3">Profil Mahasiswa</div>
    <div class="card-body p-0">
      <table class="table table-bordered table-hover mb-0">
        <tr><th>Nama</th><td><?php echo $nama; ?></td></tr>
        <tr><th>NIM</th><td><?php echo $nim; ?></td></tr>
        <tr><th>Prodi</th><td><?php echo $prodi; ?></td></tr>
        <tr><th>Asal Kota</th><td><?php echo $kota; ?></td></tr>
      </table>
    </div>
  </div>
</body>
</html>