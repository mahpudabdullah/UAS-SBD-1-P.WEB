<?php
require_once __DIR__ . '/../config/koneksi.php';

/**
 * Ambil semua data Personal Trainer (PT)
 */
function getAllPt(mysqli $conn): array
{
    $sql = "SELECT id_pt, nama_pt, spesialisasi, no_telepon, tarif_sesi
            FROM pt
            ORDER BY id_pt DESC";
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
 * Ambil satu data PT berdasarkan ID
 */
function getPtById(mysqli $conn, int $id): ?array
{
    $sql = "SELECT id_pt, nama_pt, spesialisasi, no_telepon, tarif_sesi
            FROM pt
            WHERE id_pt = ?";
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
 * Tambah data PT baru (Create)
 */
function createPt(mysqli $conn, string $namaPt, string $spesialisasi, string $noTelepon, float $tarifSesi): array
{
    if ($tarifSesi < 0) {
        return ['sukses' => false, 'pesan' => 'Tarif sesi tidak boleh bernilai negatif.'];
    }

    $sql = "INSERT INTO pt (nama_pt, spesialisasi, no_telepon, tarif_sesi)
            VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        return ['sukses' => false, 'pesan' => 'Gagal menyiapkan query tambah PT.'];
    }

    mysqli_stmt_bind_param($stmt, "sssd", $namaPt, $spesialisasi, $noTelepon, $tarifSesi);
    $ok = mysqli_stmt_execute($stmt);
    $error = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);

    if ($ok) {
        return ['sukses' => true, 'pesan' => 'Data PT berhasil ditambahkan.'];
    }

    return ['sukses' => false, 'pesan' => 'Gagal menambah PT: ' . $error];
}

/**
 * Ubah data PT (Update)
 */
function updatePt(mysqli $conn, int $id, string $namaPt, string $spesialisasi, string $noTelepon, float $tarifSesi): array
{
    if ($tarifSesi < 0) {
        return ['sukses' => false, 'pesan' => 'Tarif sesi tidak boleh bernilai negatif.'];
    }

    $sql = "UPDATE pt
            SET nama_pt = ?, spesialisasi = ?, no_telepon = ?, tarif_sesi = ?
            WHERE id_pt = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        return ['sukses' => false, 'pesan' => 'Gagal menyiapkan query update PT.'];
    }

    mysqli_stmt_bind_param($stmt, "sssdi", $namaPt, $spesialisasi, $noTelepon, $tarifSesi, $id);
    $ok = mysqli_stmt_execute($stmt);
    $error = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);

    if ($ok) {
        return ['sukses' => true, 'pesan' => 'Data PT berhasil diperbarui.'];
    }

    return ['sukses' => false, 'pesan' => 'Gagal memperbarui PT: ' . $error];
}

/**
 * Hapus data PT (Delete)
 * Pada transaksi.id_pt menggunakan ON DELETE SET NULL
 */
function deletePt(mysqli $conn, int $id): array
{
    $sql = "DELETE FROM pt WHERE id_pt = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        return ['sukses' => false, 'pesan' => 'Gagal menyiapkan query hapus PT.'];
    }

    mysqli_stmt_bind_param($stmt, "i", $id);

    try {
        $ok = mysqli_stmt_execute($stmt);
        $error = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);

        if ($ok) {
            return ['sukses' => true, 'pesan' => 'Data PT berhasil dihapus.'];
        }

        return ['sukses' => false, 'pesan' => 'Gagal menghapus PT: ' . $error];
    } catch (mysqli_sql_exception $e) {
        mysqli_stmt_close($stmt);
        return ['sukses' => false, 'pesan' => 'Gagal menghapus PT: ' . $e->getMessage()];
    }
}