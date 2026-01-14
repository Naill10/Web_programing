<?php
$imt = null;
$kategori = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $berat = $_POST["bedan"];
    $tinggi = $_POST["tinggi"] / 100; // konversi cm ke meter

    if ($tinggi > 0) {
        $imt = $berat / ($tinggi * $tinggi);
        if ($imt < 18.49) {
            $kategori = "Underweight";
        } elseif ($imt >= 18.5 && $imt < 24.9) {
            $kategori = "Normal";
        } elseif ($imt >= 25 && $imt < 27) {
            $kategori = "Overweight";
        } else {
            $kategori = "Obesitas";
        }
    }
}
?>






<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berat Badan</title>
    <!-- link bootstrap -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>




<body class= "d-flex justify-content-center align-items-center vh-100 bg-light ">
   
   <div class="card shadow-lg p-3 mb-5 bg-body-tertiary " style="width: 40%;">
        <div class="card-body ">
            <h5 class="card-title text-center">Berat Badan</h5>
            <form method="POST" class="mt-4 rounded-3 p-3  bg-opacity-10">
                <div class="mb-3">
                    <input class="form-control mb-3" type="number" placeholder="Berat Badan (kg)" name="bedan" id="angka1" value="<?= $angka1 ?? ''; ?>">
                </div>  <div class="mb-3">
                    <input class="form-control mb-3" type="number" placeholder="Tinggi Badan (cm)" name="tinggi" id="angka2" value="<?= $angka2 ?? ''; ?>">
                </div>

                <button class="btn btn-danger w-100" type="submit">Hitung IMT</button>
            </form>
            <?php
            if($imt !== null): ?>
                <div class="alert alert-info mt-3 text-center" role="alert">
                    <h4 class="alert-heading">Hasil IMT Anda: <?= number_format($imt, 2); ?></h4>
                    <p>Kategori: <?= $kategori; ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
  




  <!-- script bootstrap -->
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>