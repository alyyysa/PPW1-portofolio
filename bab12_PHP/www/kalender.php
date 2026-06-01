<?php
$bulan_angka = date('n');
$tahun       = date('Y');
$tanggal_ini = date('j');

$nama_bulan_id = [
    1=>'Januari', 2=>'Februari', 3=>'Maret',
    4=>'April',   5=>'Mei',      6=>'Juni',
    7=>'Juli',    8=>'Agustus',  9=>'September',
    10=>'Oktober',11=>'November',12=>'Desember'
];
$nama_bulan = $nama_bulan_id[$bulan_angka];
$total_hari = cal_days_in_month(CAL_GREGORIAN, $bulan_angka, $tahun);
$sisa_hari  = $total_hari - $tanggal_ini;

$persen = round(($tanggal_ini / $total_hari) * 100);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <title>Info Bulan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f0f4f8; }
    .card { max-width: 440px; margin: 60px auto; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.1); }
    .card-header { background-color: #4A90D9; color: white; font-weight: bold; border-radius: 12px 12px 0 0; }
  </style>
</head>
<body>
  <div class="card">
    <div class="card-header text-center py-3">Informasi Bulan Sekarang</div>
    <div class="card-body">
      <ul class="list-group list-group-flush mb-3">
        <li class="list-group-item d-flex justify-content-between">
          <span>Bulan</span><strong><?php echo $nama_bulan . " " . $tahun; ?></strong>
        </li>
        <li class="list-group-item d-flex justify-content-between">
          <span>Tanggal Hari Ini</span><strong><?php echo $tanggal_ini; ?></strong>
        </li>
        <li class="list-group-item d-flex justify-content-between">
          <span>Total Hari</span><strong><?php echo $total_hari; ?> hari</strong>
        </li>
        <li class="list-group-item d-flex justify-content-between">
          <span>Sisa Hari</span>
          <strong class="text-danger"><?php echo $sisa_hari; ?> hari</strong>
        </li>
      </ul>
      <p class="mb-1 small text-muted">Progress bulan berjalan:</p>
      <div class="progress" style="height: 20px;">
        <div class="progress-bar bg-primary" style="width: <?php echo $persen; ?>%">
          <?php echo $persen; ?>%
        </div>
      </div>
    </div>
  </div>
</body>
</html>