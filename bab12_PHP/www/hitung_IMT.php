<?php
$imt      = null;
$kategori = null;
$berat    = "";
$tinggi   = "";

function hitungIMT($berat, $tinggi) {
    $tinggiMeter = $tinggi / 100;
    $imt = $berat / ($tinggiMeter * $tinggiMeter);
    if ($imt < 18.5)   return ["nilai" => $imt, "kategori" => "Kurus"];
    elseif ($imt < 25) return ["nilai" => $imt, "kategori" => "Normal"];
    elseif ($imt < 30) return ["nilai" => $imt, "kategori" => "Gemuk"];
    else               return ["nilai" => $imt, "kategori" => "Obesitas"];
}

$badge = [
    "Kurus"    => "warning",
    "Normal"   => "success",
    "Gemuk"    => "danger",
    "Obesitas" => "dark"
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $berat  = $_POST['berat'];
    $tinggi = $_POST['tinggi'];

    if ($berat > 0 && $tinggi > 0) {
        $hasil    = hitungIMT((float)$berat, (float)$tinggi);
        $imt      = $hasil["nilai"];
        $kategori = $hasil["kategori"];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <title>Kalkulator IMT</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #f0f4f8; }
    .card {
      max-width: 440px;
      margin: 60px auto;
      border-radius: 12px;
      box-shadow: 0 4px 16px rgba(0,0,0,0.1);
    }
    .card-header {
      background-color: #4A90D9;
      color: white;
      font-weight: bold;
      border-radius: 12px 12px 0 0;
    }
  </style>
</head>
<body>
  <div class="card">
    <div class="card-header text-center py-3">Kalkulator IMT</div>
    <div class="card-body">

      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Berat Badan (kg)</label>
          <input type="number" name="berat" class="form-control"
                 placeholder="Contoh: 65"
                 value="<?php echo $berat; ?>"
                 step="0.1" min="1" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Tinggi Badan (cm)</label>
          <input type="number" name="tinggi" class="form-control"
                 placeholder="Contoh: 170"
                 value="<?php echo $tinggi; ?>"
                 step="0.1" min="1" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Hitung IMT</button>
      </form>

      <?php if ($kategori !== null): ?>
        <?php $warna = $badge[$kategori]; ?>
        <hr>
        <ul class="list-group list-group-flush">
          <li class="list-group-item d-flex justify-content-between">
            <span>Berat Badan</span>
            <strong><?php echo $berat; ?> kg</strong>
          </li>
          <li class="list-group-item d-flex justify-content-between">
            <span>Tinggi Badan</span>
            <strong><?php echo $tinggi; ?> cm</strong>
          </li>
          <li class="list-group-item d-flex justify-content-between">
            <span>Nilai IMT</span>
            <strong><?php echo number_format($imt, 2); ?></strong>
          </li>
          <li class="list-group-item d-flex justify-content-between align-items-center">
            <span>Kategori</span>
            <span class="badge bg-<?php echo $warna; ?> fs-6">
              <?php echo $kategori; ?>
            </span>
          </li>
        </ul>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>