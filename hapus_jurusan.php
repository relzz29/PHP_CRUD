<?php

include __DIR__ . '/koneksi.php';

// Terima parameter baik 'id_jurusan' maupun 'id' untuk kompatibilitas
$id_jurusan = 0;
if (isset($_GET['id_jurusan'])) {
	$id_jurusan = (int) $_GET['id_jurusan'];
} elseif (isset($_GET['id'])) {
	$id_jurusan = (int) $_GET['id'];
}

if ($id_jurusan <= 0) {
	header('Location: /akademik/jurusan.php');
	exit;
}

$stmt = mysqli_prepare($koneksi, "DELETE FROM jurusan WHERE id_jurusan = ?");
if ($stmt) {
	mysqli_stmt_bind_param($stmt, 'i', $id_jurusan);
	mysqli_stmt_execute($stmt);
	$affected = mysqli_stmt_affected_rows($stmt);
	mysqli_stmt_close($stmt);
	$errno = mysqli_errno($koneksi);
	// Jika berhasil hapus
	if ($affected > 0) {
		header('Location: /akademik/jurusan.php?status=deleted');
		exit;
	}
	// Jika gagal karena constraint (mis. FK), kembalikan kode khusus
	if ($errno == 1451) {
		header('Location: /akademik/jurusan.php?status=failed&reason=constraint');
		exit;
	}
	// Tidak ada baris terhapus atau error lain
	header('Location: /akademik/jurusan.php?status=failed');
	exit;
}
// Jika prepare gagal, kembalikan error
header('Location: /akademik/jurusan.php?status=failed');
exit;
?>
