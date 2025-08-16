<?php
  $koneksi  = mysqli_connect("localhost","root","","testing");

  $sukses="";
  $gagal="";

  if(isset($_POST['submit'])){
      $nama = $_POST['nama'];
      $id   = $_POST['id'];

      $sql  = "INSERT INTO data VALUES ('$nama','$id')";
      mysqli_query($koneksi,$sql);
      $sukses = "data berhasil di kirim";
  }else{
    $gagal  ="gagal mengirim data";
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="pendaftaran.css" />
    <title>pendaftaran</title>
  </head>
  <body>
    <div class="center">
      <div class="wrapper">
        <h1 style="text-align: center">login</h1>
        <div class="notif">
          <p><?php echo $sukses; ?></p>
          <p><?php echo $gagal ?></p>

        </div>
        <form class="input" action="" method="post">
          <label for="nama">nama</label>
          <input type="text" name="nama" />
          <label for="id">id</label>
          <input type="number" name="id" />
          <button type="submit" name="submit">submit</button>
        </form>
      </div>
    </div>
  </body>
</html>
