<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Distribusi - Silvy Konveksi</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }

        .header h1 {
            margin: 0;
            font-size: 20px;
            text-transform: uppercase;
        }

        .header p {
            margin: 5px 0;
            color: #555;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f0f0f0;
        }

        .footer {
            margin-top: 40px;
            text-align: right;
        }

        .ttd {
            height: 80px;
        }
    </style>
</head>

<body onload="window.print()">

    <div class="header">
        <h1>SILVY KONVEKSI</h1>
        <p>Laporan Distribusi Bahan ke Penjahit</p>
        <p>Periode: <?= $periode ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Tanggal Kirim</th>
                <th>Nama Penjahit</th>
                <th>Bahan Baku</th>
                <th>Jumlah</th>
                <th>Status Pengerjaan</th>
                <th>Tanggal Terima</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($laporan)): ?>
                <?php foreach ($laporan as $key => $row): ?>
                    <tr>
                        <td><?= $key + 1 ?></td>
                        <td><?= date('d/m/Y', strtotime($row['tgl_kirim'])) ?></td>
                        <td><?= $row['nama_penjahit'] ?></td>
                        <td><?= $row['nama_bahan'] ?></td>
                        <td><?= $row['jumlah'] ?> <?= $row['satuan'] ?></td>
                        <td><?= $row['status'] ?></td>
                        <td>
                            <?= ($row['tgl_terima']) ? date('d/m/Y', strtotime($row['tgl_terima'])) : '-' ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" style="text-align:center;">Tidak ada data distribusi pada periode ini.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak pada: <?= date('d F Y') ?></p>
        <div class="ttd"></div>
        <p>( Admin Silvy Konveksi )</p>
    </div>

</body>

</html>