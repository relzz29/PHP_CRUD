<?php

//koneksi database
include 'koneksi.php';

// tangkap data yang dikirim dari form dengan validasi sederhana
$id_jurusan = isset($_POST['id_jurusan']) ? trim($_POST['id_jurusan']) : '';
$nama_jurusan = isset($_POST['nama_jurusan']) ? trim($_POST['nama_jurusan']) : '';

if ($id_jurusan === '' || $nama_jurusan === '') {
	// jika data kosong, kembali ke form dengan error sederhana
	header('Location: tambahjurusan.php?status=error');
	exit;
}

// gunakan prepared statement untuk mencegah SQL injection
$stmt = mysqli_prepare($koneksi, "INSERT INTO jurusan (id_jurusan, nama_jurusan) VALUES (?, ?)");
if ($stmt) {
	mysqli_stmt_bind_param($stmt, 'ss', $id_jurusan, $nama_jurusan);
	mysqli_stmt_execute($stmt);
	$errno = mysqli_errno($koneksi);
	mysqli_stmt_close($stmt);
	if ($errno === 0) {
		header('Location: jurusan.php?status=created');
		exit;
	}
}

// jika gagal
header('Location: tambahjurusan.php?status=failed');
exit;
?>