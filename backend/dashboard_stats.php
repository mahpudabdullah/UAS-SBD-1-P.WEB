<?php
require_once __DIR__ . '/../config/koneksi.php';

/**
 * Ringkasan angka utama (KPI) untuk dashboard
 */
function getDashboardSummary(mysqli $conn): array
{
    $summary = [
        'total_pelanggan'  => 0,
        'total_member'     => 0,
        'member_aktif'     => 0,
        'total_pt'         => 0,
        'total_transaksi'  => 0,
        'total_pendapatan' => 0.0,
    ];

    $qPelanggan = mysqli_query($conn, "SELECT COUNT(*) AS jml FROM pelanggan");
    if ($qPelanggan && $row = mysqli_fetch_assoc($qPelanggan)) {
        $summary['total_pelanggan'] = (int) $row['jml'];
    }

    $qMember = mysqli_query($conn, "SELECT COUNT(*) AS jml FROM member");
    if ($qMember && $row = mysqli_fetch_assoc($qMember)) {
        $summary['total_member'] = (int) $row['jml'];
    }

    $qMemberAktif = mysqli_query($conn, "SELECT COUNT(*) AS jml FROM member WHERE status_member = 'Aktif'");
    if ($qMemberAktif && $row = mysqli_fetch_assoc($qMemberAktif)) {
        $summary['member_aktif'] = (int) $row['jml'];
    }

    $qPt = mysqli_query($conn, "SELECT COUNT(*) AS jml FROM pt");
    if ($qPt && $row = mysqli_fetch_assoc($qPt)) {
        $summary['total_pt'] = (int) $row['jml'];
    }

    $qTransaksi = mysqli_query($conn, "SELECT COUNT(*) AS jml, COALESCE(SUM(total_bayar), 0) AS total_bayar FROM transaksi");
    if ($qTransaksi && $row = mysqli_fetch_assoc($qTransaksi)) {
        $summary['total_transaksi']  = (int) $row['jml'];
        $summary['total_pendapatan'] = (float) $row['total_bayar'];
    }

    return $summary;
}

/**
 * Pendapatan & jumlah transaksi berdasarkan metode bayar (Tunai, Transfer, QRIS)
 */
function getPendapatanByMetode(mysqli $conn): array
{
    $sql = "SELECT metode_bayar,
                   COUNT(*) AS jumlah_transaksi,
                   COALESCE(SUM(total_bayar), 0) AS total_pendapatan
            FROM transaksi
            GROUP BY metode_bayar
            ORDER BY total_pendapatan DESC";
    $result = mysqli_query($conn, $sql);
    $rows = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $row['jumlah_transaksi'] = (int) $row['jumlah_transaksi'];
            $row['total_pendapatan'] = (float) $row['total_pendapatan'];
            $rows[] = $row;
        }
    }
    return $rows;
}

/**
 * Pendapatan & jumlah transaksi berdasarkan jenis transaksi
 */
function getPendapatanByJenisTransaksi(mysqli $conn): array
{
    $sql = "SELECT jenis_transaksi,
                   COUNT(*) AS jumlah_transaksi,
                   COALESCE(SUM(total_bayar), 0) AS total_pendapatan
            FROM transaksi
            GROUP BY jenis_transaksi
            ORDER BY total_pendapatan DESC";
    $result = mysqli_query($conn, $sql);
    $rows = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $row['jumlah_transaksi'] = (int) $row['jumlah_transaksi'];
            $row['total_pendapatan'] = (float) $row['total_pendapatan'];
            $rows[] = $row;
        }
    }
    return $rows;
}

/**
 * Rekap pelanggan berdasarkan jenis kunjungan (Harian vs Member)
 */
function getPelangganByKunjungan(mysqli $conn): array
{
    $sql = "SELECT jenis_kunjungan, COUNT(*) AS jumlah
            FROM pelanggan
            GROUP BY jenis_kunjungan";
    $result = mysqli_query($conn, $sql);
    $rows = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $row['jumlah'] = (int) $row['jumlah'];
            $rows[] = $row;
        }
    }
    return $rows;
}

/**
 * Rekap status member (Aktif, Nonaktif, Kedaluwarsa)
 */
function getMemberByStatus(mysqli $conn): array
{
    $sql = "SELECT status_member, COUNT(*) AS jumlah
            FROM member
            GROUP BY status_member";
    $result = mysqli_query($conn, $sql);
    $rows = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $row['jumlah'] = (int) $row['jumlah'];
            $rows[] = $row;
        }
    }
    return $rows;
}

/**
 * Pendapatan transaksi per Personal Trainer (PT)
 */
function getPendapatanByPt(mysqli $conn): array
{
    $sql = "SELECT pt.id_pt,
                   pt.nama_pt,
                   pt.spesialisasi,
                   COUNT(t.id_transaksi) AS jumlah_transaksi,
                   COALESCE(SUM(t.total_bayar), 0) AS total_pendapatan
            FROM pt
            LEFT JOIN transaksi t ON pt.id_pt = t.id_pt
            GROUP BY pt.id_pt, pt.nama_pt, pt.spesialisasi
            ORDER BY total_pendapatan DESC";
    $result = mysqli_query($conn, $sql);
    $rows = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $row['id_pt']            = (int) $row['id_pt'];
            $row['jumlah_transaksi'] = (int) $row['jumlah_transaksi'];
            $row['total_pendapatan'] = (float) $row['total_pendapatan'];
            $rows[] = $row;
        }
    }
    return $rows;
}

/**
 * Ambil seluruh paket data statistik sekaligus
 */
function getAllDashboardStats(mysqli $conn): array
{
    return [
        'summary'                => getDashboardSummary($conn),
        'pendapatan_metode'      => getPendapatanByMetode($conn),
        'pendapatan_jenis'       => getPendapatanByJenisTransaksi($conn),
        'pelanggan_kunjungan'    => getPelangganByKunjungan($conn),
        'member_status'          => getMemberByStatus($conn),
        'pendapatan_pt'          => getPendapatanByPt($conn),
    ];
}

// Jika file ini dipanggil langsung lewat HTTP/browser, kembalikan JSON
if (basename($_SERVER['SCRIPT_FILENAME'] ?? '') === basename(__FILE__)) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'sukses' => true,
        'data'   => getAllDashboardStats($conn),
    ]);
}