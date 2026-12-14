<?php
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/pelanggan_crud.php';
require_once __DIR__ . '/pt_crud.php';
require_once __DIR__ . '/member_crud.php';
require_once __DIR__ . '/transaksi_crud.php';
require_once __DIR__ . '/../config/koneksi.php';

/**
 * Ambil input gabungan dari $_POST dan JSON body (jika dikirim via fetch/AJAX).
 */
function getRequestInput(): array
{
    $raw = file_get_contents('php://input');
    $json = is_string($raw) && $raw !== '' ? json_decode($raw, true) : null;
    if (is_array($json)) {
        return array_merge($_POST, $json);
    }
    return $_POST;
}

/**
 * Konversi input ID opsional (kosong / "null" menjadi null, selain itu int).
 */
function parseNullableInt(mixed $val): ?int
{
    if ($val === null || $val === '' || $val === 'null') {
        return null;
    }
    return (int) $val;
}

$entity = $_GET['entity'] ?? ($_POST['entity'] ?? '');
$action = $_GET['action'] ?? ($_POST['action'] ?? '');
$input  = getRequestInput();

if ($entity === '' || $action === '') {
    http_response_code(400);
    echo json_encode([
        'sukses' => false,
        'pesan'  => 'Parameter entity dan action wajib diisi.'
    ]);
    exit;
}

switch ($entity) {
    case 'pelanggan':
        if ($action === 'list') {
            echo json_encode(['sukses' => true, 'data' => getAllPelanggan($conn)]);
            exit;
        }
        if ($action === 'detail') {
            $id = (int) ($_GET['id'] ?? $input['id_pelanggan'] ?? 0);
            echo json_encode(['sukses' => true, 'data' => getPelangganById($conn, $id)]);
            exit;
        }
        if ($action === 'create') {
            $res = createPelanggan(
                $conn,
                trim((string) ($input['nama_pelanggan'] ?? '')),
                trim((string) ($input['no_telepon'] ?? '')),
                trim((string) ($input['jenis_kunjungan'] ?? 'Harian')),
                trim((string) ($input['tanggal_daftar'] ?? date('Y-m-d')))
            );
            echo json_encode($res);
            exit;
        }
        if ($action === 'update') {
            $res = updatePelanggan(
                $conn,
                (int) ($input['id_pelanggan'] ?? 0),
                trim((string) ($input['nama_pelanggan'] ?? '')),
                trim((string) ($input['no_telepon'] ?? '')),
                trim((string) ($input['jenis_kunjungan'] ?? 'Harian')),
                trim((string) ($input['tanggal_daftar'] ?? date('Y-m-d')))
            );
            echo json_encode($res);
            exit;
        }
        if ($action === 'delete') {
            $res = deletePelanggan($conn, (int) ($input['id_pelanggan'] ?? $_GET['id'] ?? 0));
            echo json_encode($res);
            exit;
        }
        break;

    case 'pt':
        if ($action === 'list') {
            echo json_encode(['sukses' => true, 'data' => getAllPt($conn)]);
            exit;
        }
        if ($action === 'detail') {
            $id = (int) ($_GET['id'] ?? $input['id_pt'] ?? 0);
            echo json_encode(['sukses' => true, 'data' => getPtById($conn, $id)]);
            exit;
        }
        if ($action === 'create') {
            $res = createPt(
                $conn,
                trim((string) ($input['nama_pt'] ?? '')),
                trim((string) ($input['spesialisasi'] ?? '')),
                trim((string) ($input['no_telepon'] ?? '')),
                (float) ($input['tarif_sesi'] ?? 0)
            );
            echo json_encode($res);
            exit;
        }
        if ($action === 'update') {
            $res = updatePt(
                $conn,
                (int) ($input['id_pt'] ?? 0),
                trim((string) ($input['nama_pt'] ?? '')),
                trim((string) ($input['spesialisasi'] ?? '')),
                trim((string) ($input['no_telepon'] ?? '')),
                (float) ($input['tarif_sesi'] ?? 0)
            );
            echo json_encode($res);
            exit;
        }
        if ($action === 'delete') {
            $res = deletePt($conn, (int) ($input['id_pt'] ?? $_GET['id'] ?? 0));
            echo json_encode($res);
            exit;
        }
        break;

    case 'member':
        if ($action === 'list') {
            echo json_encode(['sukses' => true, 'data' => getAllMember($conn)]);
            exit;
        }
        if ($action === 'detail') {
            $id = (int) ($_GET['id'] ?? $input['id_member'] ?? 0);
            echo json_encode(['sukses' => true, 'data' => getMemberById($conn, $id)]);
            exit;
        }
        if ($action === 'create') {
            $res = createMember(
                $conn,
                (int) ($input['id_pelanggan'] ?? 0),
                trim((string) ($input['jenis_paket'] ?? '')),
                trim((string) ($input['tanggal_mulai'] ?? date('Y-m-d'))),
                trim((string) ($input['tanggal_berakhir'] ?? date('Y-m-d'))),
                trim((string) ($input['status_member'] ?? 'Aktif'))
            );
            echo json_encode($res);
            exit;
        }
        if ($action === 'update') {
            $res = updateMember(
                $conn,
                (int) ($input['id_member'] ?? 0),
                (int) ($input['id_pelanggan'] ?? 0),
                trim((string) ($input['jenis_paket'] ?? '')),
                trim((string) ($input['tanggal_mulai'] ?? date('Y-m-d'))),
                trim((string) ($input['tanggal_berakhir'] ?? date('Y-m-d'))),
                trim((string) ($input['status_member'] ?? 'Aktif'))
            );
            echo json_encode($res);
            exit;
        }
        if ($action === 'delete') {
            $res = deleteMember($conn, (int) ($input['id_member'] ?? $_GET['id'] ?? 0));
            echo json_encode($res);
            exit;
        }
        break;

    case 'transaksi':
        if ($action === 'list') {
            echo json_encode(['sukses' => true, 'data' => getAllTransaksi($conn)]);
            exit;
        }
        if ($action === 'detail') {
            $id = (int) ($_GET['id'] ?? $input['id_transaksi'] ?? 0);
            echo json_encode(['sukses' => true, 'data' => getTransaksiById($conn, $id)]);
            exit;
        }
        if ($action === 'create') {
            $res = createTransaksi(
                $conn,
                (int) ($input['id_pelanggan'] ?? 0),
                parseNullableInt($input['id_member'] ?? null),
                parseNullableInt($input['id_pt'] ?? null),
                trim((string) ($input['tanggal_transaksi'] ?? date('Y-m-d'))),
                trim((string) ($input['jenis_transaksi'] ?? '')),
                (float) ($input['total_bayar'] ?? 0),
                trim((string) ($input['metode_bayar'] ?? 'Tunai'))
            );
            echo json_encode($res);
            exit;
        }
        if ($action === 'update') {
            $res = updateTransaksi(
                $conn,
                (int) ($input['id_transaksi'] ?? 0),
                (int) ($input['id_pelanggan'] ?? 0),
                parseNullableInt($input['id_member'] ?? null),
                parseNullableInt($input['id_pt'] ?? null),
                trim((string) ($input['tanggal_transaksi'] ?? date('Y-m-d'))),
                trim((string) ($input['jenis_transaksi'] ?? '')),
                (float) ($input['total_bayar'] ?? 0),
                trim((string) ($input['metode_bayar'] ?? 'Tunai'))
            );
            echo json_encode($res);
            exit;
        }
        if ($action === 'delete') {
            $res = deleteTransaksi($conn, (int) ($input['id_transaksi'] ?? $_GET['id'] ?? 0));
            echo json_encode($res);
            exit;
        }
        break;
}

http_response_code(400);
echo json_encode([
    'sukses' => false,
    'pesan'  => 'Entity atau action tidak dikenali.'
]);