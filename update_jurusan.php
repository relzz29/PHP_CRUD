<?php
include 'koneksi.php';

// ambil data dari form
$original_id = isset($_POST['original_id']) ? trim($_POST['original_id']) : '';
$id_jurusan = isset($_POST['id_jurusan']) ? trim($_POST['id_jurusan']) : $original_id;
$nama_jurusan = isset($_POST['nama_jurusan']) ? trim($_POST['nama_jurusan']) : '';

if ($original_id === '' || $id_jurusan === '' || $nama_jurusan === '') {
    header('Location: edit_jurusan.php?status=error');
    exit;
}

// update dengan prepared statement — memungkinkan mengubah id_jurusan
$stmt = mysqli_prepare($koneksi, "UPDATE jurusan SET id_jurusan = ?, nama_jurusan = ? WHERE id_jurusan = ?");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, 'sss', $id_jurusan, $nama_jurusan, $original_id);
    mysqli_stmt_execute($stmt);
    $errno = mysqli_errno($koneksi);
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    if ($affected > 0) {
        header('Location: jurusan.php?status=updated');
        exit;
    }
    // jika tidak ada baris berubah tetapi tidak ada error, anggap sukses
    if ($errno === 0) {
        header('Location: jurusan.php?status=updated');
        exit;
    }
    // duplicate key
    if ($errno === 1062) {
        header('Location: edit_jurusan.php?status=failed&reason=duplicate');
        exit;
    }
    // foreign key constraint atau error lain
    header('Location: edit_jurusan.php?status=failed');
    exit;
}

header('Location: edit_jurusan.php?status=failed');
exit;
?>