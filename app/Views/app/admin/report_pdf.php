<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Bisnis</title>
    <style>
        /* Mengatur batas margin kertas PDF (Atas-Bawah 40px, Kiri-Kanan 70px) */
        @page { margin: 40px 70px; }
        
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 10px; color: #111; line-height: 1.3; }
        
        .header { text-align: center; margin-bottom: 25px; }
        /* Memperbesar ukuran font nama toko */
        .header h1 { margin: 0; font-size: 22px; font-weight: bold; text-transform: uppercase; color: #000; letter-spacing: 1px; }
        .header h2 { margin: 5px 0; font-size: 13px; color: #000; }
        .header p { margin: 0; font-size: 10px; color: #444; }
        
        .section-title { font-size: 12px; font-weight: bold; margin-top: 20px; margin-bottom: 8px; text-align: center; color: #005580; }

        table.data { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        table.data th, table.data td { padding: 5px 4px; text-align: left; }
        
        table.data th { 
            background-color: #f5f5f5; 
            font-weight: bold; 
            border-top: 2px solid #333; 
            border-bottom: 1px solid #888; 
        }
        table.data td { border-bottom: 1px solid #eee; }
        
        table.data tr.total td { 
            border-top: 1px solid #333; 
            border-bottom: 2px solid #333; 
            font-weight: bold; 
            background-color: #f9f9f9; 
        }

        /* Tabel Ringkasan (Mendatar) */
        table.summary { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        table.summary th { border-top: 2px solid #333; border-bottom: 1px solid #ccc; padding: 6px; text-align: center; font-size: 10px; font-weight: bold; color: #333; background-color: #fdfdfd; }
        table.summary td { border-bottom: 2px solid #333; padding: 8px 6px; text-align: center; font-size: 11px; font-weight: bold; }
        
        .text-right { text-align: right !important; }
        .text-center { text-align: center !important; }
        .font-bold { font-weight: bold; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Bali Coconut Art</h1>
        <h2>Laporan Kinerja Bisnis</h2>
        <p>Periode: <?= date('d M Y', strtotime($start_date)) ?> - <?= date('d M Y', strtotime($end_date)) ?></p>
    </div>

    <div class="section-title">Ringkasan Keuangan</div>
    <table class="summary">
        <thead>
            <tr>
                <th width="20%">Total Pendapatan</th>
                <th width="20%">Total Modal (HPP)</th>
                <th width="20%">Keuntungan Bersih</th>
                <th width="20%">Total Transaksi</th>
                <th width="20%">Rata-rata Transaksi</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Rp <?= number_format($summary['omset'], 0, ',', '.') ?></td>
                <td>Rp <?= number_format($summary['omset'] - $summary['profit'], 0, ',', '.') ?></td>
                <td style="color: #005580;">Rp <?= number_format($summary['profit'], 0, ',', '.') ?></td>
                <td><?= $summary['total_trx'] ?></td>
                <td>Rp <?= $summary['total_trx'] > 0 ? number_format($summary['omset'] / $summary['total_trx'], 0, ',', '.') : 0 ?></td>
            </tr>
        </tbody>
    </table>

    <div class="section-title">Laporan Produk</div>
    <table class="data">
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th width="15%">Kategori</th>
                <th width="25%">Nama Produk</th>
                <th width="10%" class="text-center">Terjual</th>
                <th width="15%" class="text-right">Modal</th>
                <th width="15%" class="text-right">Omset</th>
                <th width="15%" class="text-right">Profit</th>
            </tr>
        </thead>
        <tbody>
            <?php if(empty($products)): ?>
                <tr><td colspan="7" class="text-center">Tidak ada data penjualan.</td></tr>
            <?php else: ?>
                <?php 
                $no=1; 
                $t_terjual=0; $t_modal=0; $t_omset=0; $t_profit=0;
                foreach($products as $p): 
                    $t_terjual += $p['terjual'];
                    $t_modal += $p['modal'];
                    $t_omset += $p['omset'];
                    $t_profit += $p['profit'];
                ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><?= $p['category_name'] ?? 'Lainnya' ?></td>
                    <td><?= $p['nama_product'] ?></td>
                    <td class="text-center"><?= $p['terjual'] ?></td>
                    <td class="text-right"><?= number_format($p['modal'], 0, ',', '.') ?></td>
                    <td class="text-right"><?= number_format($p['omset'], 0, ',', '.') ?></td>
                    <td class="text-right"><?= number_format($p['profit'], 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
                <tr class="total">
                    <td colspan="3" class="text-right">Total :</td>
                    <td class="text-center"><?= $t_terjual ?></td>
                    <td class="text-right"><?= number_format($t_modal, 0, ',', '.') ?></td>
                    <td class="text-right"><?= number_format($t_omset, 0, ',', '.') ?></td>
                    <td class="text-right"><?= number_format($t_profit, 0, ',', '.') ?></td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="section-title">Laporan Pelanggan</div>
    <table class="data">
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th width="25%">Nama Pelanggan</th>
                <th width="15%" class="text-center">Jml. Transaksi</th>
                <th width="20%" class="text-right">Rata-rata Belanja</th>
                <th width="20%" class="text-right">Total Belanja</th>
                <th width="15%" class="text-center">Terakhir Datang</th>
            </tr>
        </thead>
        <tbody>
            <?php if(empty($customers)): ?>
                <tr><td colspan="6" class="text-center">Tidak ada data pelanggan.</td></tr>
            <?php else: ?>
                <?php 
                $no=1; 
                $t_trx=0; $t_spent=0;
                foreach($customers as $c): 
                    $t_trx += $c['total_trx'];
                    $t_spent += $c['total_spent'];
                    $rata = $c['total_trx'] > 0 ? ($c['total_spent'] / $c['total_trx']) : 0;
                ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><?= $c['customer_name'] ?></td>
                    <td class="text-center"><?= $c['total_trx'] ?></td>
                    <td class="text-right"><?= number_format($rata, 0, ',', '.') ?></td>
                    <td class="text-right"><?= number_format($c['total_spent'], 0, ',', '.') ?></td>
                    <td class="text-center"><?= date('d/m/y', strtotime($c['last_order'])) ?></td>
                </tr>
                <?php endforeach; ?>
                <tr class="total">
                    <td colspan="2" class="text-right">Total :</td>
                    <td class="text-center"><?= $t_trx ?></td>
                    <td class="text-right">-</td>
                    <td class="text-right"><?= number_format($t_spent, 0, ',', '.') ?></td>
                    <td></td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div style="margin-top: 25px; font-size: 9px; color: #888; text-align: right;">
        Dicetak pada: <?= date('d F Y H:i') ?>
    </div>
</body>
</html>