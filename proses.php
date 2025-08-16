<?php
    $koneksi = mysqli_connect("localhost","root","","testing");
//mengirim data//
    if(isset($_POST['submit'])){
        $nama =$_POST['nama'];

        $sql = "INSERT INTO data VALUES ('$nama')";
        mysqli_query($koneksi,$sql);

        echo "berhasil";
    }else{
        echo "data tidak ad";
    }
    

// menampilkan data
    $sql = "SELECT * FROM data ORDER BY nama";
    $q1 = mysqli_query($koneksi,$sql);

    if($q1->num_rows > 0){
        while($r2 = mysqli_fetch_array($q1)){
            @$teks .= ($r2['nama']);
        }
    }
?>