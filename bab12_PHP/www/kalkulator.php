<?php
$hasil   = null;
$angka1  = "";
$angka2  = "";
$operasi = "";
$error   = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $angka1  = $_POST['angka1'];
    $angka2  = $_POST['angka2'];
    $operasi = $_POST['operasi'];

    if ($angka1 === "" || $angka2 === "") {
        $error = "Masukkan dua bilangan terlebih dahulu!";
    } else {
        $a = (float)$angka1;
        $b = (float)$angka2;

        if ($operasi === 'tambah')  { $hasil = $a + $b; }
        elseif ($operasi === 'kurang') { $hasil = $a - $b; }
        elseif ($operasi === 'kali')   { $hasil = $a * $b; }
        elseif ($operasi === 'bagi')   {
            if ($b == 0) {
                $error = "Error: Tidak bisa membagi dengan 0!";
            } else {
                $hasil = $a / $b;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <title>Kalkulator PHP</title>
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
    .btn-op { width: 60px; font-size: 1.2rem; }
  </style>
</head>
<body>
  <div class="card">
    <div class="card-header text-center py-3">Kalkulator PHP</div>
    <div class="card-body">

      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Bilangan Pertama</label>
          <input type="number" name="angka1" class="form-control"
                 placeholder="Contoh: 10"
                 value="<?php echo $angka1; ?>"
                 step="any" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Bilangan Kedua</label>
          <input type="number" name="angka2" class="form-control"
                 placeholder="Contoh: 5"
                 value="<?php echo $angka2; ?>"
                 step="any" required>
        </div>

        <div class="d-flex justify-content-center gap-2 mb-3">
          <button type="submit" name="operasi" value="tambah" class="btn btn-primary btn-op">+</button>
          <button type="submit" name="operasi" value="kurang" class="btn btn-primary btn-op">−</button>
          <button type="submit" name="operasi" value="kali"   class="btn btn-primary btn-op">×</button>
          <button type="submit" name="operasi" value="bagi"   class="btn btn-primary btn-op">÷</button>
        </div>
      </form>

      <?php if ($error !== ""): ?>
        <div class="alert alert-danger text-center"><?php echo $error; ?></div>
      <?php elseif ($hasil !== null): ?>
        <div class="alert alert-success text-center">
          Hasil: <strong><?php echo $angka1 . " " . $_POST['operasi'] . " " . $angka2; ?></strong>
          = <strong><?php echo number_format($hasil, 2); ?></strong>
        </div>
      <?php endif; ?>

    </div>
  </div>
</body>
</html>