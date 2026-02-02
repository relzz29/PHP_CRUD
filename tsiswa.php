<?php 

// koneksi database
include 'koneksi.php';

// menangkap sebuah data yang di kirim dari form
$id = $_POST['id'];
$nis = $_POST['nis'];
$nama = $_POST['nama'];
$jk = $_POST['jk'];
$tgl_lahir = $_POST['tgl_lahir'];
$kelas = $_POST['kelas'];
$jurusan = $_POST['jurusan'];
$keterangan = $_POST['keterangan'];

// menginput data ke database
// Hapus '$id' dari query
// Sebutkan nama kolom secara spesifik agar lebih aman
$query = "INSERT INTO siswa (nis, nama, jk, tgl_lahir, kelas, jurusan, keterangan) 
          VALUES ('$nis', '$nama', '$jk', '$tgl_lahir', '$kelas', '$jurusan', '$keterangan')";

mysqli_query($koneksi, $query);

// mengalihkan halaman kembali ke *********.php
header("location:siswa.php");

?>