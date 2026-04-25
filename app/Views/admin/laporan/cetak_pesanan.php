<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan</title>
    <style>
        body {
            font-family: sans-serif;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
            text-transform: uppercase;
        }

        .header p {
            margin: 5px 0;
            font-size: 14px;
            color: #555;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 12px;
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

        .text-right {
            text-align: right;
        }

        .footer {
            margin-top: 40px;
            text-align: right;
            font-size: 12px;
        }

        /* Hilangkan elemen browser saat print */
        @media print {
            @page {
                margin: 0;
                size: A4;
            }

            body {
                margin: 1cm;
            }
        }
    </style>
</head>

<body onload="window.print()">

    <div class="header">
        <h1>SILVY KONVEKSI</h1>
        <p>Laporan Riwayat Pesanan & Pendapatan</p>
        <p>Periode: <?= date('d M Y', strtotime($tgl_awal)) ?> - <?= date('d M Y', strtotime($tgl_akhir)) ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Pemesan</th>
                <th>Detail Barang</th>
                <th>Jumlah</th>
                <th>Status</th>
                <th>Total Harga</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $grandTotal = 0;
            if (!empty($laporan)):
                foreach ($laporan as $key => $row):
                    $grandTotal += $row['total_harga'];
            ?>
                    <tr>
                        <td><?= $key + 1 ?></td>
                        <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                        <td>
                            <?= $row['nama_pemesan'] ?>
                            <br><small>(<?= $row['no_hp'] ?>)</small>
                        </td>
                        <td>
                            <!-- Logika Custom / Katalog -->
                            <?= ($row['jenis_pesanan'] == 'Katalog') ? 'Katalog' : $row['nama_custom'] ?>
                        </td>
                        <td><?= $row['jumlah'] ?> pcs</td>
                        <td><?= $row['status'] ?></td>
                        <td class="text-right">Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                    </tr>
                <?php endforeach;
            else: ?>
                <tr>
                    <td colspan="7" style="text-align: center;">Tidak ada data.</td>
                </tr>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="6" class="text-right"><strong>TOTAL PENDAPATAN</strong></td>
                <td class="text-right"><strong>Rp <?= number_format($grandTotal, 0, ',', '.') ?></strong></td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Dicetak pada: <?= date('d F Y H:i') ?></p>
        <br><br><br>
        <p>( Admin Silvy Konveksi )</p>
    </div>

</body>

</html>