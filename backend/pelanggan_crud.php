<?php
require_once __DIR__ . '/../config/koneksi.php';

/**
 * Ambil semua data pelanggan
 */
function getAllPelanggan(mysqli $conn): array
{
    $sql = "SELECT id_pelanggan, nama_pelanggan, no_telepon, jenis_kunjungan, tanggal_daftar
            FROM pelanggan
            ORDER BY id_pelanggan DESC";
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        return [];
    }

    $data = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }

    return $data;
}

/**
 * Ambil satu data pelanggan berdasarkan ID
 */
function getPelangganById(mysqli $conn, int $id): ?array
{
    $sql = "SELECT id_pelanggan, nama_pelanggan, no_telepon, jenis_kunjungan, tanggal_daftar
            FROM pelanggan
            WHERE id_pelanggan = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        return null;
    }

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    return $row ?: null;
}

/**
 * Tambah data pelanggan baru (Create)
 */
function createPelanggan(mysqli $conn, string $nama, string $telepon, string $jenisKunjungan, string $tanggalDaftar): array
{
    $allowedJenis = ['Harian', 'Member'];
    if (!in_array($jenisKunjungan, $allowedJenis, true)) {
        return ['sukses' => false, 'pesan' => 'Jenis kunjungan harus Harian atau Member.'];
    }

    $sql = "INSERT INTO pelanggan (nama_pelanggan, no_telepon, jenis_kunjungan, tanggal_daftar)
            VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        return ['sukses' => false, 'pesan' => 'Gagal menyiapkan query tambah pelanggan.'];
    }

    mysqli_stmt_bind_param($stmt, "ssss", $nama, $telepon, $jenisKunjungan, $tanggalDaftar);
    $ok = mysqli_stmt_execute($stmt);
    $error = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);

    if ($ok) {
        return ['sukses' => true, 'pesan' => 'Data pelanggan berhasil ditambahkan.'];
    }

    return ['sukses' => false, 'pesan' => 'Gagal menambah pelanggan: ' . $error];
}

/**
 * Ubah data pelanggan (Update)
 */
function updatePelanggan(mysqli $conn, int $id, string $nama, string $telepon, string $jenisKunjungan, string $tanggalDaftar): array
{
    $allowedJenis = ['Harian', 'Member'];
    if (!in_array($jenisKunjungan, $allowedJenis, true)) {
        return ['sukses' => false, 'pesan' => 'Jenis kunjungan harus Harian atau Member.'];
    }

    $sql = "UPDATE pelanggan
            SET nama_pelanggan = ?, no_telepon = ?, jenis_kunjungan = ?, tanggal_daftar = ?
            WHERE id_pelanggan = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        return ['sukses' => false, 'pesan' => 'Gagal menyiapkan query update pelanggan.'];
    }

    mysqli_stmt_bind_param($stmt, "ssssi", $nama, $telepon, $jenisKunjungan, $tanggalDaftar, $id);
    $ok = mysqli_stmt_execute($stmt);
    $error = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);

    if ($ok) {
        return ['sukses' => true, 'pesan' => 'Data pelanggan berhasil diperbarui.'];
    }

    return ['sukses' => false, 'pesan' => 'Gagal memperbarui pelanggan: ' . $error];
}

/**
 * Hapus data pelanggan (Delete)
 * Menghormati FOREIGN KEY ON DELETE RESTRICT pada member & transaksi
 */
function deletePelanggan(mysqli $conn, int $id): array
{
    $sql = "DELETE FROM pelanggan WHERE id_pelanggan = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        return ['sukses' => false, 'pesan' => 'Gagal menyiapkan query hapus pelanggan.'];
    }

    mysqli_stmt_bind_param($stmt, "i", $id);

    try {
        $ok = mysqli_stmt_execute($stmt);
        $errno = mysqli_stmt_errno($stmt);
        $error = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);

        if ($ok) {
            return ['sukses' => true, 'pesan' => 'Data pelanggan berhasil dihapus.'];
        }

        if ($errno === 1451) {
            return [
                'sukses' => false,
                'pesan'  => 'Pelanggan tidak bisa dihapus karena masih tercatat pada data member atau transaksi.'
            ];
        }

        return ['sukses' => false, 'pesan' => 'Gagal menghapus pelanggan: ' . $error];
    } catch (mysqli_sql_exception $e) {
        mysqli_stmt_close($stmt);
        if ($e->getCode() === 1451) {
            return [
                'sukses' => false,
                'pesan'  => 'Pelanggan tidak bisa dihapus karena masih tercatat pada data member atau transaksi.'
            ];
        }
        return ['sukses' => false, 'pesan' => 'Gagal menghapus pelanggan: ' . $e->getMessage()];
    }
}