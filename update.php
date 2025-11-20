<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Buku Tamu - Tambah</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container py-4">
    <h1 class="mb-4">Input Buku Tamu</h1>

    <?php
        include("koneksi.php");
        $edit = mysqli_query($koneksi, "SELECT * FROM tamu WHERE id = $_GET[id]");
        $data = mysqli_fetch_array($edit);
    ?>

    <form method="post">
      <div class="mb-3">
        <label for="exampleFormControlInput1" class="form-label">Nama</label>
        <input type="text" name="nama" class="form-control" id="nameInput" placeholder="Nama lengkap" value="<?php echo "$data[nama]"?>">
      </div>
      <div class="mb-3">
        <label for="exampleFormControlInput1" class="form-label">Email</label>
        <input type="email" name="email" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com" value="<?php echo "$data[email]"?>">
      </div>
      <div class="mb-3">
        <label for="exampleFormControlTextarea1" class="form-label">Komentar</label>
        <textarea name="komentar" class="form-control" id="exampleFormControlTextarea1" rows="3" value=""><?php echo "$data[komentar]"?></textarea>
      </div>

      <button type="submit" name="submit" class="btn btn-primary">Simpan</button>
      <button type="reset" class="btn btn-secondary">Reset</button>
    </form>
  </div>

    <?php
    
    if(isset($_POST['submit'])){
        $update = mysqli_query($koneksi, "UPDATE tamu SET nama = '$_POST[nama]', email = '$_POST[email]', komentar = '$_POST[komentar]' WHERE id = $_GET[id] ");
        if($update){
            header ("location:index.php");
        }else{
            print"Maaf, data anda gagal diubah";
        }
    }
    
    ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>