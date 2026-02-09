<?php
include 'koneksi.php';

// ambil data dari form
$original_id = isset($_POST['original_id']) ? trim($_POST['original_id']) : '';
$id_kelas = isset($_POST['id_kelas']) ? trim($_POST['id_kelas']) : $original_id;
$nama_kelas = isset($_POST['nama_kelas']) ? trim($_POST['nama_kelas']) : '';

if ($original_id === '' || $id_kelas === '' || $nama_kelas === '') {
    header('Location: edit_kelas.php?status=error');
    exit;
}

// update memungkinkan mengubah id_kelas dan nama_kelas
$stmt = mysqli_prepare($koneksi, "UPDATE kelas SET id_kelas = ?, nama_kelas = ? WHERE id_kelas = ?");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, 'sss', $id_kelas, $nama_kelas, $original_id);
    mysqli_stmt_execute($stmt);
    $errno = mysqli_errno($koneksi);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    if ($affected > 0) {
        header('Location: kelas.php?status=updated');
        exit;
    }
    // jika tidak ada perubahan tapi tidak ada error, anggap sukses
    if ($errno === 0) {
        header('Location: kelas.php?status=updated');
        exit;
    }
    if ($errno === 1062) {
        header('Location: edit_kelas.php?status=failed&reason=duplicate');
        exit;
    }
    header('Location: edit_kelas.php?status=failed');
    exit;
}

header('Location: edit_kelas.php?status=failed');
exit;
?>