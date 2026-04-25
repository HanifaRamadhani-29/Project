<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Stok - Silvy Konveksi</title>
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

        .alert-danger {
            color: red;
            font-weight: bold;
        }
    </style>
</head>

<body onload="window.print()">

    <div class="header">
        <h1>SILVY KONVEKSI</h1>
        <p>Laporan Sisa Stok Bahan Baku (Gudang)</p>
        <p>Per Tanggal: <?= $tanggal ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Nama Bahan</th>
                <th>Jenis</th>
                <th>Sisa Stok</th>
                <th>Satuan</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($laporan)): ?>
                <?php foreach ($laporan as $key => $row): ?>
                    <tr>
                        <td><?= $key + 1 ?></td>
                        <td><?= $row['nama_bahan'] ?></td>
                        <td><?= $row['jenis'] ?></td>
                        <td>
                            <!-- Tandai Merah jika stok sedikit -->
                            <?php if ($row['stok'] <= 10): ?>
                                <span class="alert-danger"><?= $row['stok'] ?></span>
                            <?php else: ?>
                                <?= $row['stok'] ?>
                            <?php endif; ?>
                        </td>
                        <td><?= $row['satuan'] ?></td>
                        <td>
                            <?= ($row['stok'] <= 10) ? 'Harap Re-stock' : 'Aman' ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align:center;">Data stok kosong.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div style="margin-top: 30px; float: right; text-align: center;">
        <p>Mengetahui,</p>
        <br><br><br>
        <p>( Kepala Gudang )</p>
    </div>

</body>

</html>