<?php
$koneksi = mysqli_connect("localhost", "root", "", "testing");
$id = "";

if (isset($_GET['op'])) {
    $op = $_GET['op'];
} else {
    $op = "";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="print.css">
</head>

<body>
    <div class="center">
        <div class="container">
            <?php
            if ($op == 'print') {
                $id = $_GET['id'];
                $sql = "SELECT * FROM data WHERE id='$id'";
                $q1 = mysqli_query($koneksi, $sql);

                while ($r1 = mysqli_fetch_array($q1)) {
                    $id = $r1['id'];
                    $no = $r1['no'];
                    $nama = $r1['nama'];
                    $jurusan = $r1['jurusan'];
                    $foto = $r1['foto'];
                }
            }
            ?>
            <div class="card">
                <img src="images/<?php echo $foto; ?>" alt="">

                <div class="teks">
                    <p>no:<?php echo $no; ?></p>
                    <p>nama:<?php echo $nama; ?></p>
                    <p>jurusan:<?php echo $jurusan; ?></p>
                </div>
            </div>

        </div>
    </div>
    <script>
        window.print();
    </script>
</body>

</html>