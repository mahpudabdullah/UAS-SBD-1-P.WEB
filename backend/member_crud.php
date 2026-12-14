<?php
require_once __DIR__ . '/../config/koneksi.php';

/**
 * Ambil semua data member beserta nama & telepon pelanggan
 */
function getAllMember(mysqli $conn): array
{
    $sql = "SELECT m.id_member,
                   m.id_pelanggan,
                   p.nama_pelanggan,
                   p.no_telepon,
                   m.jenis_paket,
                   m.tanggal_mulai,
                   m.tanggal_berakhir,
                   m.status_member
            FROM member m
            INNER JOIN pelanggan p ON m.id_pelanggan = p.id_pelanggan
            ORDER BY m.id_member DESC";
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
 * Ambil satu data member berdasarkan ID
 */
function getMemberById(mysqli $conn, int $id): ?array
{
    $sql = "SELECT id_member, id_pelanggan, jenis_paket, tanggal_mulai, tanggal_berakhir, status_member
            FROM member
            WHERE id_member = ?";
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
 * Tambah data member baru (Create)
 */
function createMember(
    mysqli $conn,
    int $idPelanggan,
    string $jenisPaket,
    string $tanggalMulai,
    string $tanggalBerakhir,
    string $statusMember = 'Aktif'
): array {
    $allowedStatus = ['Aktif', 'Nonaktif', 'Kedaluwarsa'];
    if (!in_array($statusMember, $allowedStatus, true)) {
        return ['sukses' => false, 'pesan' => 'Status member harus Aktif, Nonaktif, atau Kedaluwarsa.'];
    }

    if ($tanggalBerakhir < $tanggalMulai) {
        return ['sukses' => false, 'pesan' => 'Tanggal berakhir tidak boleh lebih awal dari tanggal mulai.'];
    }

    $sql = "INSERT INTO member (id_pelanggan, jenis_paket, tanggal_mulai, tanggal_berakhir, status_member)
            VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        return ['sukses' => false, 'pesan' => 'Gagal menyiapkan query tambah member.'];
    }

    mysqli_stmt_bind_param($stmt, "issss", $idPelanggan, $jenisPaket, $tanggalMulai, $tanggalBerakhir, $statusMember);

    try {
        $ok = mysqli_stmt_execute($stmt);
        $error = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);

        if ($ok) {
            return ['sukses' => true, 'pesan' => 'Data member berhasil ditambahkan.'];
        }

        return ['sukses' => false, 'pesan' => 'Gagal menambah member: ' . $error];
    } catch (mysqli_sql_exception $e) {
        mysqli_stmt_close($stmt);
        if ($e->getCode() === 1452) {
            return ['sukses' => false, 'pesan' => 'ID pelanggan tidak ditemukan. Pilih pelanggan yang valid.'];
        }
        return ['sukses' => false, 'pesan' => 'Gagal menambah member: ' . $e->getMessage()];
    }
}

/**
 * Ubah data member (Update)
 */
function updateMember(
    mysqli $conn,
    int $id,
    int $idPelanggan,
    string $jenisPaket,
    string $tanggalMulai,
    string $tanggalBerakhir,
    string $statusMember
): array {
    $allowedStatus = ['Aktif', 'Nonaktif', 'Kedaluwarsa'];
    if (!in_array($statusMember, $allowedStatus, true)) {
        return ['sukses' => false, 'pesan' => 'Status member harus Aktif, Nonaktif, atau Kedaluwarsa.'];
    }

    if ($tanggalBerakhir < $tanggalMulai) {
        return ['sukses' => false, 'pesan' => 'Tanggal berakhir tidak boleh lebih awal dari tanggal mulai.'];
    }

    $sql = "UPDATE member
            SET id_pelanggan = ?, jenis_paket = ?, tanggal_mulai = ?, tanggal_berakhir = ?, status_member = ?
            WHERE id_member = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        return ['sukses' => false, 'pesan' => 'Gagal menyiapkan query update member.'];
    }

    mysqli_stmt_bind_param($stmt, "issssi", $idPelanggan, $jenisPaket, $tanggalMulai, $tanggalBerakhir, $statusMember, $id);

    try {
        $ok = mysqli_stmt_execute($stmt);
        $error = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);

        if ($ok) {
            return ['sukses' => true, 'pesan' => 'Data member berhasil diperbarui.'];
        }

        return ['sukses' => false, 'pesan' => 'Gagal memperbarui member: ' . $error];
    } catch (mysqli_sql_exception $e) {
        mysqli_stmt_close($stmt);
        if ($e->getCode() === 1452) {
            return ['sukses' => false, 'pesan' => 'ID pelanggan tidak ditemukan. Pilih pelanggan yang valid.'];
        }
        return ['sukses' => false, 'pesan' => 'Gagal memperbarui member: ' . $e->getMessage()];
    }
}

/**
 * Hapus data member (Delete)
 * Pada transaksi.id_member menggunakan ON DELETE SET NULL
 */
function deleteMember(mysqli $conn, int $id): array
{
    $sql = "DELETE FROM member WHERE id_member = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        return ['sukses' => false, 'pesan' => 'Gagal menyiapkan query hapus member.'];
    }

    mysqli_stmt_bind_param($stmt, "i", $id);

    try {
        $ok = mysqli_stmt_execute($stmt);
        $error = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);

        if ($ok) {
            return ['sukses' => true, 'pesan' => 'Data member berhasil dihapus.'];
        }

        return ['sukses' => false, 'pesan' => 'Gagal menghapus member: ' . $error];
    } catch (mysqli_sql_exception $e) {
        mysqli_stmt_close($stmt);
        return ['sukses' => false, 'pesan' => 'Gagal menghapus member: ' . $e->getMessage()];
    }
}