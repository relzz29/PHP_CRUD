<?php
//koneksi database

include 'koneksi.php';

// tangkap data dari form
$id_kelas = isset($_POST['id_kelas']) ? trim($_POST['id_kelas']) : '';
$nama_kelas = isset($_POST['nama_kelas']) ? trim($_POST['nama_kelas']) : '';

if ($id_kelas === '' || $nama_kelas === '') {
	header('Location: tambahkelas.php?status=error');
	exit;
}

// prepared statement insert
$stmt = mysqli_prepare($koneksi, "INSERT INTO kelas (id_kelas, nama_kelas) VALUES (?, ?)");
if ($stmt) {
	mysqli_stmt_bind_param($stmt, 'ss', $id_kelas, $nama_kelas);
	mysqli_stmt_execute($stmt);
	$errno = mysqli_errno($koneksi);
	mysqli_stmt_close($stmt);
	if ($errno === 0) {
		header('Location: kelas.php?status=created');
		exit;
	}
}

header('Location: tambahkelas.php?status=failed');
exit;
?>