<?php
require_once __DIR__ . '/../backend/dashboard_stats.php';
require_once __DIR__ . '/../config/koneksi.php';


$stats = getAllDashboardStats($conn);
$summary = $stats['summary'];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kinetix Gym — Manajemen & Analitik</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --bg: #f4f6f9;
            --card: #fff;
            --text: #191c1e;
            --muted: #626875;
            --primary: #00288e;
            --primary-hover: #1e40af;
            --danger: #ba1a1a;
            --border: #dfe2ea;
            --success-bg: #e8f5e9;
            --success-text: #15803d;
            --err-bg: #ffefee;
            --err-text: #93000a
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0
        }

        body {
            font-family: Inter, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5
        }

        .container {
            max-width: none;
            margin: 0;
            padding: 28px 36px 48px 276px
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin: 0 -36px 28px -276px;
            padding: 14px 36px 14px 276px;
            background: #fff;
            border-bottom: 1px solid var(--border)
        }

        header h1 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.35rem;
            font-weight: 700
        }

        header p {
            color: var(--muted);
            font-size: .84rem;
            margin-top: 2px
        }

        header:before {
            content: 'KINETIX  /  GYM';
            position: absolute;
            left: 26px;
            font-weight: 700;
            font-size: 15px;
            color: var(--primary);
            letter-spacing: .08em
        }

        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 20px
        }

        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 4px;
            padding: 20px
        }

        .kpi-label {
            font-size: .78rem;
            color: var(--muted);
            font-weight: 600
        }

        .kpi-value {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.48rem;
            font-weight: 700;
            margin-top: 7px;
            letter-spacing: -.03em
        }

        .kpi-grid .card:before {
            content: '';
            display: block;
            width: 26px;
            height: 3px;
            background: #65a30d;
            margin-bottom: 14px
        }

        .charts-grid {
            display: grid;
            grid-template-columns: 1.2fr .8fr;
            gap: 16px;
            margin-bottom: 20px
        }

        .charts-grid h3 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: .98rem;
            margin-bottom: 16px
        }

        .charts-grid canvas {
            max-height: 245px
        }

        .tabs {
            position: fixed;
            z-index: 5;
            left: 0;
            top: 0;
            bottom: 0;
            width: 240px;
            background: #fff;
            border-right: 1px solid var(--border);
            padding: 106px 16px 20px;
            display: flex;
            flex-direction: column;
            gap: 7px
        }

        .tabs:before {
            content: 'NAVIGASI';
            position: absolute;
            top: 76px;
            left: 24px;
            color: #8b9099;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .14em
        }

        .tab-btn {
            padding: 11px 13px;
            border: 0;
            border-radius: 4px;
            background: transparent;
            color: #555d69;
            text-align: left;
            font-weight: 600;
            font-size: .88rem;
            cursor: pointer;
            transition: .1s
        }

        .tab-btn:before {
            display: inline-block;
            width: 25px;
            color: #7c8490
        }

        .tab-btn[data-tab="pelanggan"]:before {
            content: '◉'
        }

        .tab-btn[data-tab="pt"]:before {
            content: '✦'
        }

        .tab-btn[data-tab="member"]:before {
            content: '▣'
        }

        .tab-btn[data-tab="transaksi"]:before {
            content: '≡'
        }

        .tab-btn:hover {
            background: #eff1f4
        }

        .tab-btn.active {
            background: var(--primary);
            color: #fff
        }

        .crud-layout {
            display: grid;
            grid-template-columns: minmax(260px, 310px) minmax(0, 1fr);
            gap: 16px;
            align-items: start
        }

        .crud-layout>.card h2 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1rem !important;
            margin-bottom: 16px !important
        }

        .form-group {
            margin-bottom: 13px
        }

        label {
            display: block;
            font-size: .78rem;
            font-weight: 600;
            margin-bottom: 5px;
            color: #444b56
        }

        input,
        select {
            width: 100%;
            padding: 9px 11px;
            border: 1px solid #c8ccd5;
            border-radius: 4px;
            font: inherit;
            font-size: .86rem;
            background: #fff;
            color: var(--text)
        }

        input:focus,
        select:focus {
            outline: 2px solid #b6c8ff;
            border-color: var(--primary)
        }

        .btn {
            padding: 9px 14px;
            border-radius: 4px;
            border: 0;
            font-weight: 600;
            font-size: .82rem;
            cursor: pointer;
            transition: .1s
        }

        .btn-primary {
            background: var(--primary);
            color: #fff
        }

        .btn-primary:hover {
            background: var(--primary-hover)
        }

        .btn-secondary {
            background: #eff1f4;
            color: var(--text)
        }

        .btn-danger {
            background: #ffefee;
            color: #a21d1d;
            padding: 6px 9px;
            font-size: .75rem
        }

        .btn-edit {
            background: #eef2ff;
            color: #173c9a;
            padding: 6px 9px;
            font-size: .75rem;
            margin-right: 4px
        }

        .table-wrap {
            overflow: auto
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: .82rem;
            white-space: nowrap
        }

        th,
        td {
            padding: 12px 11px;
            border-bottom: 1px solid #e8eaf0;
            text-align: left
        }

        th {
            background: #f7f8fa;
            color: #616875;
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .04em
        }

        tbody tr:hover {
            background: #f8f9fb
        }

        #alertBox {
            display: none;
            padding: 12px 16px;
            border-radius: 4px;
            margin-bottom: 16px;
            font-size: .88rem;
            font-weight: 500
        }

        .alert-ok {
            background: var(--success-bg);
            color: var(--success-text)
        }

        .alert-err {
            background: var(--err-bg);
            color: var(--err-text)
        }

        .hidden {
            display: none
        }

        @media(max-width:1050px) {
            .container {
                padding-left: 260px;
                padding-right: 22px
            }

            .kpi-grid {
                grid-template-columns: repeat(3, 1fr)
            }

            .charts-grid {
                grid-template-columns: 1fr
            }

            .crud-layout {
                grid-template-columns: 1fr
            }
        }

        @media(max-width:680px) {
            .container {
                padding: 18px 14px 32px;
                margin: 0
            }

            header {
                margin: 0 -14px 18px;
                padding: 14px
            }

            .container header:before {
                display: none
            }

            .kpi-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 9px
            }

            .kpi-grid .card {
                padding: 14px
            }

            .kpi-value {
                font-size: 1.15rem
            }

            .tabs {
                position: static;
                width: auto;
                flex-direction: row;
                overflow: auto;
                padding: 8px;
                margin: 0 -14px 16px;
                border: 0;
                border-bottom: 1px solid var(--border)
            }

            .tabs:before {
                display: none
            }

            .tab-btn {
                white-space: nowrap;
                padding: 9px 11px
            }

            .crud-layout>.card {
                padding: 15px
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <header>
            <div>
                <h1>Ringkasan Operasional &amp; Analitik</h1>
                <p>Pantau pelanggan, keanggotaan, personal trainer, dan transaksi gym.</p>
            </div>
            <button class="btn btn-secondary" onclick="refreshAll()">Refresh Data &amp; Grafik</button>
        </header>

        <!-- KPI Ringkasan -->
        <div class="kpi-grid">
            <div class="card">
                <div class="kpi-label">Total Pelanggan</div>
                <div class="kpi-value" id="kpiPelanggan"><?= (int) $summary['total_pelanggan'] ?></div>
            </div>
            <div class="card">
                <div class="kpi-label">Member Aktif</div>
                <div class="kpi-value" id="kpiMemberAktif"><?= (int) $summary['member_aktif'] ?> / <?= (int) $summary['total_member'] ?></div>
            </div>
            <div class="card">
                <div class="kpi-label">Personal Trainer</div>
                <div class="kpi-value" id="kpiPt"><?= (int) $summary['total_pt'] ?></div>
            </div>
            <div class="card">
                <div class="kpi-label">Total Transaksi</div>
                <div class="kpi-value" id="kpiTransaksi"><?= (int) $summary['total_transaksi'] ?></div>
            </div>
            <div class="card">
                <div class="kpi-label">Total Pendapatan</div>
                <div class="kpi-value" id="kpiPendapatan">Rp <?= number_format((float) $summary['total_pendapatan'], 0, ',', '.') ?></div>
            </div>
        </div>

        <!-- Grafik Statistik -->
        <div class="charts-grid">
            <div class="card">
                <h3 style="font-size:0.95rem;margin-bottom:10px;">Pendapatan per Metode Bayar</h3>
                <canvas id="chartMetode"></canvas>
            </div>
            <div class="card">
                <h3 style="font-size:0.95rem;margin-bottom:10px;">Pelanggan per Jenis Kunjungan</h3>
                <canvas id="chartKunjungan"></canvas>
            </div>
        </div>

        <div id="alertBox"></div>

        <!-- Tab Entitas CRUD -->
        <div class="tabs">
            <button class="tab-btn active" data-tab="pelanggan" onclick="switchTab('pelanggan')">Pelanggan</button>
            <button class="tab-btn" data-tab="pt" onclick="switchTab('pt')">Personal Trainer</button>
            <button class="tab-btn" data-tab="member" onclick="switchTab('member')">Member</button>
            <button class="tab-btn" data-tab="transaksi" onclick="switchTab('transaksi')">Transaksi</button>
        </div>

        <div class="crud-layout">
            <!-- Kolom Form -->
            <div class="card">
                <h2 id="formTitle" style="font-size:1.05rem;margin-bottom:14px;">Tambah Pelanggan</h2>

                <!-- Form Pelanggan -->
                <form id="form-pelanggan" class="entity-form" onsubmit="submitForm(event, 'pelanggan')">
                    <input type="hidden" name="id_pelanggan" id="pelanggan_id">
                    <div class="form-group">
                        <label>Nama Pelanggan</label>
                        <input type="text" name="nama_pelanggan" id="nama_pelanggan" required>
                    </div>
                    <div class="form-group">
                        <label>No. Telepon</label>
                        <input type="text" name="no_telepon" id="no_telepon" required>
                    </div>
                    <div class="form-group">
                        <label>Jenis Kunjungan</label>
                        <select name="jenis_kunjungan" id="jenis_kunjungan">
                            <option value="Harian">Harian</option>
                            <option value="Member">Member</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Daftar</label>
                        <input type="date" name="tanggal_daftar" id="tanggal_daftar" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="button" class="btn btn-secondary" onclick="resetForm('pelanggan')">Reset</button>
                </form>

                <!-- Form PT -->
                <form id="form-pt" class="entity-form hidden" onsubmit="submitForm(event, 'pt')">
                    <input type="hidden" name="id_pt" id="pt_id">
                    <div class="form-group">
                        <label>Nama PT</label>
                        <input type="text" name="nama_pt" id="nama_pt" required>
                    </div>
                    <div class="form-group">
                        <label>Spesialisasi</label>
                        <input type="text" name="spesialisasi" id="spesialisasi" required>
                    </div>
                    <div class="form-group">
                        <label>No. Telepon</label>
                        <input type="text" name="no_telepon" id="pt_no_telepon" required>
                    </div>
                    <div class="form-group">
                        <label>Tarif Sesi (Rp)</label>
                        <input type="number" step="0.01" name="tarif_sesi" id="tarif_sesi" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="button" class="btn btn-secondary" onclick="resetForm('pt')">Reset</button>
                </form>

                <!-- Form Member -->
                <form id="form-member" class="entity-form hidden" onsubmit="submitForm(event, 'member')">
                    <input type="hidden" name="id_member" id="member_id">
                    <div class="form-group">
                        <label>Pelanggan</label>
                        <select name="id_pelanggan" id="member_id_pelanggan" required></select>
                    </div>
                    <div class="form-group">
                        <label>Jenis Paket</label>
                        <input type="text" name="jenis_paket" id="jenis_paket" placeholder="Contoh: Paket Bulanan (1 Bulan)" required>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" id="tanggal_mulai" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Berakhir</label>
                        <input type="date" name="tanggal_berakhir" id="tanggal_berakhir" required>
                    </div>
                    <div class="form-group">
                        <label>Status Member</label>
                        <select name="status_member" id="status_member">
                            <option value="Aktif">Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                            <option value="Kedaluwarsa">Kedaluwarsa</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="button" class="btn btn-secondary" onclick="resetForm('member')">Reset</button>
                </form>

                <!-- Form Transaksi -->
                <form id="form-transaksi" class="entity-form hidden" onsubmit="submitForm(event, 'transaksi')">
                    <input type="hidden" name="id_transaksi" id="transaksi_id">
                    <div class="form-group">
                        <label>Pelanggan</label>
                        <select name="id_pelanggan" id="trx_id_pelanggan" required></select>
                    </div>
                    <div class="form-group">
                        <label>Member (Opsional)</label>
                        <select name="id_member" id="trx_id_member">
                            <option value="">-- Tidak Ada / Non-Member --</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Personal Trainer (Opsional)</label>
                        <select name="id_pt" id="trx_id_pt">
                            <option value="">-- Tanpa PT --</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Transaksi</label>
                        <input type="date" name="tanggal_transaksi" id="tanggal_transaksi" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Jenis Transaksi</label>
                        <input type="text" name="jenis_transaksi" id="jenis_transaksi" placeholder="Contoh: Kunjungan Harian" required>
                    </div>
                    <div class="form-group">
                        <label>Total Bayar (Rp)</label>
                        <input type="number" step="0.01" name="total_bayar" id="total_bayar" required>
                    </div>
                    <div class="form-group">
                        <label>Metode Bayar</label>
                        <select name="metode_bayar" id="metode_bayar">
                            <option value="Tunai">Tunai</option>
                            <option value="Transfer">Transfer</option>
                            <option value="QRIS">QRIS</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="button" class="btn btn-secondary" onclick="resetForm('transaksi')">Reset</button>
                </form>
            </div>

            <!-- Kolom Tabel -->
            <div class="card">
                <h2 id="tableTitle" style="font-size:1.05rem;margin-bottom:14px;">Daftar Pelanggan</h2>
                <div class="table-wrap" id="tableContainer">Memuat data...</div>
            </div>
        </div>
    </div>

    <script>
        const API_URL = '../backend/proses.php';
        const STATS_URL = '../backend/dashboard_stats.php';
        let activeTab = 'pelanggan';
        let chartMetodeObj = null;
        let chartKunjunganObj = null;

        function showAlert(ok, msg) {
            const box = document.getElementById('alertBox');
            box.className = ok ? 'alert-ok' : 'alert-err';
            box.textContent = msg;
            box.style.display = 'block';
            setTimeout(() => {
                box.style.display = 'none';
            }, 4000);
        }

        function switchTab(tab) {
            activeTab = tab;
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.toggle('active', btn.dataset.tab === tab);
            });
            document.querySelectorAll('.entity-form').forEach(f => f.classList.add('hidden'));
            document.getElementById('form-' + tab).classList.remove('hidden');

            const labels = {
                pelanggan: 'Pelanggan',
                pt: 'Personal Trainer',
                member: 'Member',
                transaksi: 'Transaksi'
            };
            document.getElementById('formTitle').textContent = 'Tambah ' + labels[tab];
            document.getElementById('tableTitle').textContent = 'Daftar ' + labels[tab];
            resetForm(tab);
            loadDropdowns();
            loadTable(tab);
        }

        function resetForm(tab) {
            const form = document.getElementById('form-' + tab);
            form.reset();
            if (tab === 'pelanggan') document.getElementById('pelanggan_id').value = '';
            if (tab === 'pt') document.getElementById('pt_id').value = '';
            if (tab === 'member') document.getElementById('member_id').value = '';
            if (tab === 'transaksi') document.getElementById('transaksi_id').value = '';
        }

        async function loadDropdowns() {
            const [resPel, resMember, resPt] = await Promise.all([
                fetch(`${API_URL}?entity=pelanggan&action=list`).then(r => r.json()),
                fetch(`${API_URL}?entity=member&action=list`).then(r => r.json()),
                fetch(`${API_URL}?entity=pt&action=list`).then(r => r.json())
            ]);

            const pelList = resPel.data || [];
            const memberList = resMember.data || [];
            const ptList = resPt.data || [];

            const selMemberPel = document.getElementById('member_id_pelanggan');
            const selTrxPel = document.getElementById('trx_id_pelanggan');
            const pelOptions = pelList.map(p => `<option value="${p.id_pelanggan}">${p.nama_pelanggan} (${p.jenis_kunjungan})</option>`).join('');
            selMemberPel.innerHTML = pelOptions;
            selTrxPel.innerHTML = pelOptions;

            const selTrxMember = document.getElementById('trx_id_member');
            selTrxMember.innerHTML = '<option value="">-- Tidak Ada / Non-Member --</option>' +
                memberList.map(m => `<option value="${m.id_member}">#${m.id_member} - ${m.nama_pelanggan} (${m.jenis_paket})</option>`).join('');

            const selTrxPt = document.getElementById('trx_id_pt');
            selTrxPt.innerHTML = '<option value="">-- Tanpa PT --</option>' +
                ptList.map(pt => `<option value="${pt.id_pt}">${pt.nama_pt} - ${pt.spesialisasi}</option>`).join('');
        }

        async function loadTable(tab) {
            const container = document.getElementById('tableContainer');
            const res = await fetch(`${API_URL}?entity=${tab}&action=list`).then(r => r.json());
            const rows = res.data || [];

            if (rows.length === 0) {
                container.innerHTML = '<p style="color:var(--muted);">Belum ada data.</p>';
                return;
            }

            let html = '<table><thead><tr>';
            if (tab === 'pelanggan') {
                html += '<th>ID</th><th>Nama</th><th>Telepon</th><th>Kunjungan</th><th>Tgl Daftar</th><th>Aksi</th></tr></thead><tbody>';
                rows.forEach(r => {
                    html += `<tr>
                <td>${r.id_pelanggan}</td>
                <td>${r.nama_pelanggan}</td>
                <td>${r.no_telepon}</td>
                <td>${r.jenis_kunjungan}</td>
                <td>${r.tanggal_daftar}</td>
                <td>
                    <button class="btn btn-edit" onclick='editItem("pelanggan", ${JSON.stringify(r)})'>Edit</button>
                    <button class="btn btn-danger" onclick='deleteItem("pelanggan", ${r.id_pelanggan})'>Hapus</button>
                </td>
            </tr>`;
                });
            } else if (tab === 'pt') {
                html += '<th>ID</th><th>Nama PT</th><th>Spesialisasi</th><th>Telepon</th><th>Tarif/Sesi</th><th>Aksi</th></tr></thead><tbody>';
                rows.forEach(r => {
                    html += `<tr>
                <td>${r.id_pt}</td>
                <td>${r.nama_pt}</td>
                <td>${r.spesialisasi}</td>
                <td>${r.no_telepon}</td>
                <td>Rp ${Number(r.tarif_sesi).toLocaleString('id-ID')}</td>
                <td>
                    <button class="btn btn-edit" onclick='editItem("pt", ${JSON.stringify(r)})'>Edit</button>
                    <button class="btn btn-danger" onclick='deleteItem("pt", ${r.id_pt})'>Hapus</button>
                </td>
            </tr>`;
                });
            } else if (tab === 'member') {
                html += '<th>ID</th><th>Pelanggan</th><th>Paket</th><th>Mulai</th><th>Berakhir</th><th>Status</th><th>Aksi</th></tr></thead><tbody>';
                rows.forEach(r => {
                    html += `<tr>
                <td>${r.id_member}</td>
                <td>${r.nama_pelanggan}</td>
                <td>${r.jenis_paket}</td>
                <td>${r.tanggal_mulai}</td>
                <td>${r.tanggal_berakhir}</td>
                <td>${r.status_member}</td>
                <td>
                    <button class="btn btn-edit" onclick='editItem("member", ${JSON.stringify(r)})'>Edit</button>
                    <button class="btn btn-danger" onclick='deleteItem("member", ${r.id_member})'>Hapus</button>
                </td>
            </tr>`;
                });
            } else if (tab === 'transaksi') {
                html += '<th>ID</th><th>Pelanggan</th><th>Paket</th><th>PT</th><th>Tanggal</th><th>Jenis</th><th>Total</th><th>Metode</th><th>Aksi</th></tr></thead><tbody>';
                rows.forEach(r => {
                    html += `<tr>
                <td>${r.id_transaksi}</td>
                <td>${r.nama_pelanggan}</td>
                <td>${r.jenis_paket || '-'}</td>
                <td>${r.nama_pt || '-'}</td>
                <td>${r.tanggal_transaksi}</td>
                <td>${r.jenis_transaksi}</td>
                <td>Rp ${Number(r.total_bayar).toLocaleString('id-ID')}</td>
                <td>${r.metode_bayar}</td>
                <td>
                    <button class="btn btn-edit" onclick='editItem("transaksi", ${JSON.stringify(r)})'>Edit</button>
                    <button class="btn btn-danger" onclick='deleteItem("transaksi", ${r.id_transaksi})'>Hapus</button>
                </td>
            </tr>`;
                });
            }
            html += '</tbody></table>';
            container.innerHTML = html;
        }

        function editItem(tab, row) {
            if (tab === 'pelanggan') {
                document.getElementById('pelanggan_id').value = row.id_pelanggan;
                document.getElementById('nama_pelanggan').value = row.nama_pelanggan;
                document.getElementById('no_telepon').value = row.no_telepon;
                document.getElementById('jenis_kunjungan').value = row.jenis_kunjungan;
                document.getElementById('tanggal_daftar').value = row.tanggal_daftar;
            } else if (tab === 'pt') {
                document.getElementById('pt_id').value = row.id_pt;
                document.getElementById('nama_pt').value = row.nama_pt;
                document.getElementById('spesialisasi').value = row.spesialisasi;
                document.getElementById('pt_no_telepon').value = row.no_telepon;
                document.getElementById('tarif_sesi').value = row.tarif_sesi;
            } else if (tab === 'member') {
                document.getElementById('member_id').value = row.id_member;
                document.getElementById('member_id_pelanggan').value = row.id_pelanggan;
                document.getElementById('jenis_paket').value = row.jenis_paket;
                document.getElementById('tanggal_mulai').value = row.tanggal_mulai;
                document.getElementById('tanggal_berakhir').value = row.tanggal_berakhir;
                document.getElementById('status_member').value = row.status_member;
            } else if (tab === 'transaksi') {
                document.getElementById('transaksi_id').value = row.id_transaksi;
                document.getElementById('trx_id_pelanggan').value = row.id_pelanggan;
                document.getElementById('trx_id_member').value = row.id_member || '';
                document.getElementById('trx_id_pt').value = row.id_pt || '';
                document.getElementById('tanggal_transaksi').value = row.tanggal_transaksi;
                document.getElementById('jenis_transaksi').value = row.jenis_transaksi;
                document.getElementById('total_bayar').value = row.total_bayar;
                document.getElementById('metode_bayar').value = row.metode_bayar;
            }
        }

        async function submitForm(e, tab) {
            e.preventDefault();
            const formData = new FormData(e.target);
            const idMap = {
                pelanggan: 'id_pelanggan',
                pt: 'id_pt',
                member: 'id_member',
                transaksi: 'id_transaksi'
            };
            const idVal = formData.get(idMap[tab]);
            const action = idVal ? 'update' : 'create';

            const res = await fetch(`${API_URL}?entity=${tab}&action=${action}`, {
                method: 'POST',
                body: formData
            }).then(r => r.json());

            showAlert(res.sukses, res.pesan);
            if (res.sukses) {
                resetForm(tab);
                refreshAll();
            }
        }

        async function deleteItem(tab, id) {
            if (!confirm('Yakin ingin menghapus data ini?')) return;
            const idMap = {
                pelanggan: 'id_pelanggan',
                pt: 'id_pt',
                member: 'id_member',
                transaksi: 'id_transaksi'
            };
            const body = new FormData();
            body.append(idMap[tab], id);

            const res = await fetch(`${API_URL}?entity=${tab}&action=delete`, {
                method: 'POST',
                body
            }).then(r => r.json());

            showAlert(res.sukses, res.pesan);
            if (res.sukses) {
                refreshAll();
            }
        }

        async function loadChartsAndKpi() {
            const res = await fetch(STATS_URL).then(r => r.json());
            if (!res.sukses) return;

            const s = res.data.summary;
            document.getElementById('kpiPelanggan').textContent = s.total_pelanggan;
            document.getElementById('kpiMemberAktif').textContent = `${s.member_aktif} / ${s.total_member}`;
            document.getElementById('kpiPt').textContent = s.total_pt;
            document.getElementById('kpiTransaksi').textContent = s.total_transaksi;
            document.getElementById('kpiPendapatan').textContent = 'Rp ' + Number(s.total_pendapatan).toLocaleString('id-ID');

            const metodeData = res.data.pendapatan_metode || [];
            if (chartMetodeObj) chartMetodeObj.destroy();
            chartMetodeObj = new Chart(document.getElementById('chartMetode'), {
                type: 'bar',
                data: {
                    labels: metodeData.map(x => x.metode_bayar),
                    datasets: [{
                        label: 'Pendapatan (Rp)',
                        data: metodeData.map(x => Number(x.total_pendapatan)),
                        backgroundColor: '#2563eb'
                    }]
                }
            });

            const kunjunganData = res.data.pelanggan_kunjungan || [];
            if (chartKunjunganObj) chartKunjunganObj.destroy();
            chartKunjunganObj = new Chart(document.getElementById('chartKunjungan'), {
                type: 'doughnut',
                data: {
                    labels: kunjunganData.map(x => x.jenis_kunjungan),
                    datasets: [{
                        data: kunjunganData.map(x => Number(x.jumlah)),
                        backgroundColor: ['#2563eb', '#10b981', '#f59e0b']
                    }]
                }
            });
        }

        function refreshAll() {
            loadDropdowns();
            loadTable(activeTab);
            loadChartsAndKpi();
        }

        refreshAll();
    </script>
</body>

</html>