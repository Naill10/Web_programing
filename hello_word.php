<!-- php -->
<?php
$hasil = null;
//jika apakah form sudah di submit,
//jika berisi method post, maka ambil data dari form
   if($_SERVER['REQUEST_METHOD'] == 'POST'){
    //ambil data dari form
    $angka1 = $_POST['angka1'];
    $angka2 = $_POST['angka2'];

    $hasil = $angka1 /  $angka2;
    //ambil operator
    $operator = $_POST['select-operator'];
    //lakukan perhitungan berdasarkan operator
    switch($operator){  
        case 'tambah':
            $hasil = $angka1 + $angka2;
            break;
        case 'kurang':
            $hasil = $angka1 - $angka2;
            break;
        case 'kali':
            $hasil = $angka1 * $angka2;
            break;
        case 'bagi':
            if($angka2 != 0){
                $hasil = $angka1 / $angka2;
            } else {
                $hasil = "Error: Pembagian dengan nol tidak diperbolehkan.";
            }
            break;
        default:
            $hasil = "Operator tidak valid.";
            break;
    }
    
   }
?>






<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator</title>
    <!-- link bootstrap -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body class= "d-flex justify-content-center align-items-center vh-100 bg-light">
   
   <div class="card shadow-lg p-3 mb-5 bg-body-tertiary rounded" style="width: 40%;">
        <div class="card-body">
            <h5 class="card-title text-center">Kalkulator </h5>
            <form method="POST">
                <div class="mb-3">
                    <input class="form-control mb-3" type="number" placeholder="Angka pertama" name="angka1" id="angka1" value="<?= $angka1 ?? ''; ?>">
                </div>  <div class="mb-3">
                    <input class="form-control mb-3" type="number" placeholder="Angka kedua" name="angka2" id="angka2" value="<?= $angka2 ?? ''; ?>">
                </div>
                 <div>
                    <select name="select-operator" id="" class="form-select mb-3">
                        <option value="tambah">Tambah</option>
                        <option value="kurang">Kurang</option>
                        <option value="kali">Kali</option>
                        <option value="bagi">Bagi</option>
                    </select>
                 </div>   

                <button class="btn btn-primary w-100" type="submit">Hitung</button>
            </form>

            <?php
            if($hasil !== null): ?>
          
            <div class="alert alert-primary mt-3" role="alert">
               Hasil =  <?= $hasil; ?>
            </div>
           
            <?php endif; ?>
        </div>
    </div>
  




  <!-- script bootstrap -->
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>