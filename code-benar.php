<?php
$koneksi = mysqli_connect("localhost", "root", "", "testing");



if (isset($_GET['op'])) {
    $op = $_GET['op'];
} else {
    $op = "";
}

if ($op == 'delete') {
    $id = $_GET['id'];
    $sql = "DELETE FROM data WHERE id = '$id'";
    $q1 = mysqli_query($koneksi, $sql);
    echo "data telah di hapus";
}



if ($op == 'edit') { //edit data
    $id = $_GET['id'];
    $sql = "SELECT * FROM data WHERE id = '$id'";
    $q1  = mysqli_query($koneksi, $sql);
    $r1  = mysqli_fetch_array($q1);
    $no = $r1['no'];
    $nama  = $r1['nama'];
    echo "edit disini";
}
if (isset($_POST['submit'])) { //mengirim data
    $no = $_POST['no'];
    $nama   = $_POST['nama'];

    if ($op == 'edit') {
        $sql = "UPDATE data SET  no = '$no',nama = '$nama' WHERE id = '$id'";
        $q1  = mysqli_query($koneksi, $sql);
    } else {

        $sql = "INSERT INTO data VALUES ('$id','$no','$nama')";
        mysqli_query($koneksi, $sql);

        echo "data terkirim";
    }
}
$folder = "images/";
$foto = $_FILES["foto"]["name"];
$tmp_names = $_FILES["foto"]["tmp_name"];
move_uploaded_file($tmp_names, $folder . $foto);


?>
menampilkan data
$sql = "SELECT * FROM data ORDER BY nama";
$q1 = mysqli_query($koneksi,$sql);

if($q1->num_rows > 0){
while($r2 = mysqli_fetch_array($q1)){
@$teks .= ($r2['nama']);
}
}