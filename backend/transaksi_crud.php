<?php
require_once __DIR__ . '/../config/koneksi.php';

/**
 * Ambil semua data transaksi lengkap dengan nama pelanggan, paket member, dan nama PT
 */
function getAllTransaksi(mysqli $conn): array
{
    $sql = "SELECT t.id_transaksi,
                   t.id_pelanggan,
                   p.nama_pelanggan,
                   t.id_member,
                   m.jenis_paket,
                   t.id_pt,
                   pt.nama_pt,
                   t.tanggal_transaksi,
                   t.jenis_transaksi,
                   t.total_bayar,
                   t.metode_bayar
            FROM transaksi t
            INNER JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
            LEFT JOIN member m ON t.id_member = m.id_member
            LEFT JOIN pt ON t.id_pt = pt.id_pt
            ORDER BY t.id_transaksi DESC";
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
 * Ambil satu data transaksi berdasarkan ID
 */
function getTransaksiById(mysqli $conn, int $id): ?array
{
    $sql = "SELECT id_transaksi, id_pelanggan, id_member, id_pt, tanggal_transaksi, jenis_transaksi, total_bayar, metode_bayar
            FROM transaksi
            WHERE id_transaksi = ?";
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
 * Tambah data transaksi baru (Create)
 * $idMember dan $idPt bernilai ?int (null jika tidak menggunakan paket member / PT)
 */
function createTransaksi(
    mysqli $conn,
    int $idPelanggan,
    ?int $idMember,
    ?int $idPt,
    string $tanggalTransaksi,
    string $jenisTransaksi,
    float $totalBayar,
    string $metodeBayar = 'Tunai'
): array {
    $allowedMetode = ['Tunai', 'Transfer', 'QRIS'];
    if (!in_array($metodeBayar, $allowedMetode, true)) {
        return ['sukses' => false, 'pesan' => 'Metode bayar harus Tunai, Transfer, atau QRIS.'];
    }

    if ($totalBayar < 0) {
        return ['sukses' => false, 'pesan' => 'Total bayar tidak boleh bernilai negatif.'];
    }

    $sql = "INSERT INTO transaksi (id_pelanggan, id_member, id_pt, tanggal_transaksi, jenis_transaksi, total_bayar, metode_bayar)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        return ['sukses' => false, 'pesan' => 'Gagal menyiapkan query tambah transaksi.'];
    }

    mysqli_stmt_bind_param(
        $stmt,
        "iiissds",
        $idPelanggan,
        $idMember,
        $idPt,
        $tanggalTransaksi,
        $jenisTransaksi,
        $totalBayar,
        $metodeBayar
    );

    try {
        $ok = mysqli_stmt_execute($stmt);
        $error = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);

        if ($ok) {
            return ['sukses' => true, 'pesan' => 'Data transaksi berhasil ditambahkan.'];
        }

        return ['sukses' => false, 'pesan' => 'Gagal menambah transaksi: ' . $error];
    } catch (mysqli_sql_exception $e) {
        mysqli_stmt_close($stmt);
        if ($e->getCode() === 1452) {
            return ['sukses' => false, 'pesan' => 'Referensi pelanggan, member, atau PT tidak valid.'];
        }
        return ['sukses' => false, 'pesan' => 'Gagal menambah transaksi: ' . $e->getMessage()];
    }
}

/**
 * Ubah data transaksi (Update)
 */
function updateTransaksi(
    mysqli $conn,
    int $id,
    int $idPelanggan,
    ?int $idMember,
    ?int $idPt,
    string $tanggalTransaksi,
    string $jenisTransaksi,
    float $totalBayar,
    string $metodeBayar
): array {
    $allowedMetode = ['Tunai', 'Transfer', 'QRIS'];
    if (!in_array($metodeBayar, $allowedMetode, true)) {
        return ['sukses' => false, 'pesan' => 'Metode bayar harus Tunai, Transfer, atau QRIS.'];
    }

    if ($totalBayar < 0) {
        return ['sukses' => false, 'pesan' => 'Total bayar tidak boleh bernilai negatif.'];
    }

    $sql = "UPDATE transaksi
            SET id_pelanggan = ?, id_member = ?, id_pt = ?, tanggal_transaksi = ?, jenis_transaksi = ?, total_bayar = ?, metode_bayar = ?
            WHERE id_transaksi = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        return ['sukses' => false, 'pesan' => 'Gagal menyiapkan query update transaksi.'];
    }

    mysqli_stmt_bind_param(
        $stmt,
        "iiissdsi",
        $idPelanggan,
        $idMember,
        $idPt,
        $tanggalTransaksi,
        $jenisTransaksi,
        $totalBayar,
        $metodeBayar,
        $id
    );

    try {
        $ok = mysqli_stmt_execute($stmt);
        $error = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);

        if ($ok) {
            return ['sukses' => true, 'pesan' => 'Data transaksi berhasil diperbarui.'];
        }

        return ['sukses' => false, 'pesan' => 'Gagal memperbarui transaksi: ' . $error];
    } catch (mysqli_sql_exception $e) {
        mysqli_stmt_close($stmt);
        if ($e->getCode() === 1452) {
            return ['sukses' => false, 'pesan' => 'Referensi pelanggan, member, atau PT tidak valid.'];
        }
        return ['sukses' => false, 'pesan' => 'Gagal memperbarui transaksi: ' . $e->getMessage()];
    }
}

/**
 * Hapus data transaksi (Delete)
 */
function deleteTransaksi(mysqli $conn, int $id): array
{
    $sql = "DELETE FROM transaksi WHERE id_transaksi = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        return ['sukses' => false, 'pesan' => 'Gagal menyiapkan query hapus transaksi.'];
    }

    mysqli_stmt_bind_param($stmt, "i", $id);

    try {
        $ok = mysqli_stmt_execute($stmt);
        $error = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);

        if ($ok) {
            return ['sukses' => true, 'pesan' => 'Data transaksi berhasil dihapus.'];
        }

        return ['sukses' => false, 'pesan' => 'Gagal menghapus transaksi: ' . $error];
    } catch (mysqli_sql_exception $e) {
        mysqli_stmt_close($stmt);
        return ['sukses' => false, 'pesan' => 'Gagal menghapus transaksi: ' . $e->getMessage()];
    }
}