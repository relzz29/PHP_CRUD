<?php

// Koneksi database
include __DIR__ . '/koneksi.php';

// Ambil dan validasi ID dari URL
$id_kelas = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id_kelas <= 0) {
	header('Location: /akademik/kelas.php');
	exit;
}

// Hapus dengan prepared statement dan kembalikan status
$stmt = mysqli_prepare($koneksi, "DELETE FROM kelas WHERE id_kelas = ?");
if ($stmt) {
	mysqli_stmt_bind_param($stmt, 's', $id_kelas);
	mysqli_stmt_execute($stmt);
	$affected = mysqli_stmt_affected_rows($stmt);
	$errno = mysqli_errno($koneksi);
	mysqli_stmt_close($stmt);
	if ($affected > 0) {
		header('Location: /akademik/kelas.php?status=deleted');
		exit;
	}
	if ($errno == 1451) {
		header('Location: /akademik/kelas.php?status=failed&reason=constraint');
		exit;
	}
}

header('Location: /akademik/kelas.php?status=failed');
exit;
?>
