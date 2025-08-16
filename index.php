<?php
$koneksi = mysqli_connect("localhost", "root", "", "testing");
$q1 = "";
$id = "";
$done = "";

if (isset($_GET['op'])) {
    $op = $_GET['op'];
} else {
    $op = "";
}

if ($op == "delete") {
    $id = $_GET['id'];
    $sql = "DELETE FROM data WHERE id='$id'";
    $q1 = mysqli_query($koneksi, $sql);
    $done = "data berhasil di hapus";
}

if ($op == "edit") {
    $id = $_GET['id'];
    $sql = "SELECT * FROM data WHERE id='$id'";
    $q1 = mysqli_query($koneksi, $sql);
    $r2 = mysqli_fetch_array($q1);
    $no = $r2['no'];
    $nama = $r2['nama'];
    $jurusan = $r2['jurusan'];
    $foto = $r2['foto'];
    $done = "edit disini";
}



if (isset($_POST['submit'])) {
    $no = $_POST['no'];
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];

    $folder = "images/";
    $foto = $_FILES["foto"]["name"];
    $tmp_names = $_FILES["foto"]["tmp_name"];
    move_uploaded_file($tmp_names, $folder . $foto);
    if ($op == "edit") {
        $id = $_GET['id'];
        $sql = "UPDATE data SET no = '$no',nama='$nama',jurusan='$jurusan',foto='$foto' WHERE id='$id'";
        $q1 = mysqli_query($koneksi, $sql);
        $done = "data berhasil di update";
    } else {
        $sql = "INSERT INTO data VALUES ('$id','$no','$nama','$jurusan','$foto')";
        $q1 = mysqli_query($koneksi, $sql);
        $done = "data terkirim";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="tes.css">
    <title>Document</title>
</head>

<body>
    <div class="flex">
        <div class="container">
            <div class="form">
                <form action="" method="post" enctype="multipart/form-data">
                    <?php
                    if ($q1) {
                        echo "<div class='done'>$done</div>";
                    }

                    ?>
                    <?php $sql = "SELECT * FROM data WHERE id='$id'"; ?>

                    <label for="no">no</label>
                    <input type="number" name="no" value="<?php echo $no; ?>">
                    <label for="nama">nama</label>
                    <input type="text" name="nama" value="<?php echo @$nama; ?>">
                    <label for="jurusan">jurusan</label>
                    <select name="jurusan">
                        <option value="tkj">tkj</option>
                        <option value="bdp">bdp</option>
                    </select>
                    <label for="foto">foto</label>
                    <input type="file" name="foto" id="input" value="<?php echo $foto; ?>">
                    <button name="submit" type="submit">submit</button>
                </form>

            </div>
        </div>
        <div class="container">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>no</th>
                        <th>nama</th>
                        <th>jurusan</th>
                        <th>foto</th>
                        <th>setting</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM data ORDER BY id desc";
                    $q1 = mysqli_query($koneksi, $sql);
                    $urut = 1;

                    while ($r1 = mysqli_fetch_array($q1)) {
                        $id = $r1['id'];
                        $no = $r1['no'];
                        $nama = $r1['nama'];
                        $jurusan = $r1['jurusan'];
                        $foto = $r1['foto'];

                    ?>
                        <tr>
                            <th><?php echo $urut++ ?></th>
                            <td><?php echo $no; ?></td>
                            <td><?php echo $nama; ?></td>
                            <td><?php echo $jurusan; ?></td>
                            <td><img src="images/<?php echo $foto; ?>" alt="<?php echo $nama ?>" width="100px"></td>
                            <td class="btn"><a href="index.php?op=edit&id=<?php echo $id ?>"><button>edit</button></a>
                                <a href="index.php?op=delete&id=<?php echo $id; ?>" onclick="return confirm('yakin ingin hapus')"><button>delete</button></a>
                                <a href="print.php?op=print&id=<?php echo $id; ?>" target="_blank"><button>print</button></a>
                            </td>

                        </tr>

                </tbody>
            <?php
                    }
            ?>

            </table>
            <?php
         
            ?>
        </div>
    </div>
    <marquee behavior="" direction="right">apa coba</marquee>
</body>

</html>