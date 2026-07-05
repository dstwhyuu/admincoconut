<?php if($is_pdf): ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice #<?= $order['no_order'] ?></title>
<?php endif; ?>

<style>
    /* --- CSS UTAMA (SCOPED) --- */
    
    .invoice-box {
        font-family: 'Helvetica', 'Arial', sans-serif;
        font-size: 12px;
        line-height: 1.4;
        color: #333;
    }

    /* KONDISI 1: PDF (TETAP A4 MURNI) */
    <?php if($is_pdf): ?>
        @page { margin: 40px 50px; }
        body { margin: 0; padding: 0; }
        .invoice-box { width: 100%; }
    
    /* KONDISI 2: PREVIEW WEB (LAPTOP & HP) */
    <?php else: ?>
        .invoice-box {
            width: 210mm;        /* Default: Lebar A4 */
            min-height: 297mm;   /* Default: Tinggi A4 */
            padding: 15mm;
            background: white;
            margin: 0 auto;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            box-sizing: border-box;
        }

        /* --- TAMBAHAN KHUSUS HP (RESPONSIVE) --- */
        /* Jika layar kurang dari 800px (Ukuran HP/Tablet) */
        @media only screen and (max-width: 800px) {
            .invoice-box {
                width: 100%;       /* Gunakan lebar layar penuh */
                min-height: auto;  /* Tinggi menyesuaikan isi */
                padding: 15px;     /* Padding diperkecil biar lega */
                margin: 0;         /* Hapus margin */
                box-shadow: none;  /* Hapus bayangan biar bersih */
            }
            
            /* Kecilkan font sedikit biar tabel muat */
            .invoice-box, .invoice-box table td {
                font-size: 11px; 
            }
            
            .header-title { font-size: 20px !important; }
        }
    <?php endif; ?>

    /* --- STYLING UMUM --- */
    
    .invoice-box table { width: 100%; border-collapse: collapse; border: 0; border-spacing: 0; }
    .invoice-box td, .invoice-box th { vertical-align: top; padding: 0; }
    
    .invoice-box .text-right { text-align: right; }
    .invoice-box .text-center { text-align: center; }
    .invoice-box .text-uppercase { text-transform: uppercase; }
    .invoice-box .font-bold { font-weight: bold; }

    /* Header */
    .invoice-box .header-title { font-size: 28px; font-weight: 800; letter-spacing: 1px; margin: 0; color: #111; line-height: 1; }
    .invoice-box .company-name { font-size: 14px; font-weight: bold; margin-top: 5px; }
    .invoice-box .company-info { font-size: 11px; color: #555; margin-top: 8px; }
    /* Separator */
    .invoice-box .separator { border-top: 2px solid #eee; border-bottom: 2px solid #eee; padding: 8px 0; margin-bottom: 20px; }

    /* Box Alamat */
    .invoice-box .box-title { font-size: 11px; font-weight: bold; border-bottom: 2px solid #333; padding-bottom: 3px; margin-bottom: 5px; color: #111; display: block; }
    .invoice-box .address-text { font-size: 11px; line-height: 1.4; text-transform: uppercase; }

    /* Tabel Barang */
    .invoice-box table.data-table { margin-bottom: 20px; }
    .invoice-box table.data-table th { background-color: #111; color: #fff; padding: 8px; font-size: 10px; text-transform: uppercase; text-align: left; }
    .invoice-box table.data-table td { border: 1px solid #ddd; padding: 8px; font-size: 11px; }
    
    .invoice-box .col-qty { width: 40px; text-align: center; }
    .invoice-box .col-price { width: 100px; text-align: right; }
    .invoice-box .col-total { width: 110px; text-align: right; }
    .invoice-box .col-date { width: 85px; text-align: left; }

    /* Footer */
    .invoice-box .notes-box { border: 1px solid #ddd; padding: 10px; font-size: 10px; color: #555; min-height: 80px; }
    .invoice-box .grand-total-row td { border-top: 2px solid #000 !important; font-size: 14px; font-weight: bold; color: #000; padding-top: 10px; border:none;}
</style>

<?php if($is_pdf): ?>
</head>
<body>
<?php endif; ?>

    <div class="invoice-box">
        
        <table>
            <tr>
                <td width="50%" valign="top">
                    <h1 class="header-title text-uppercase">INVOICE</h1>
                    <div class="company-name text-uppercase">Bali Coconut Art</div>
                    <div class="company-info">
                        Jl. Dharmawangsa, Kuta Selatan, Badung, Bali<br>
                        Phone: +62 821-4644-5465 | Email: balicoconutart@gmail.com
                    </div>
                </td>
                <td width="50%" align="right" valign="top" class="text-right">
                    <?php 
                        $path = FCPATH . 'images/logo/logo.png'; 
                        $base64 = '';
                        if (file_exists($path)) {
                            $type = pathinfo($path, PATHINFO_EXTENSION);
                            $data = file_get_contents($path);
                            $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                        }
                    ?>
                    <?php if($base64): ?>
                        <img src="<?= $base64 ?>" style="width: 100px; height: auto; display: inline-block;" alt="Logo">
                    <?php endif; ?>
                </td>
            </tr>
        </table>

        <div class="separator">
            <table>
                <tr>
                    <td width="50%">
                        <span class="font-bold">INVOICE #:</span> <?= $order['no_order'] ?>
                    </td>
                    <td width="50%" class="text-right">
                        <span class="font-bold">PRINTED DATE:</span> <?= date('d/m/Y') ?>
                    </td>
                </tr>
            </table>
        </div>

        <table style="margin-bottom: 25px;">
            <tr>
            <td width="48%">
                    <div class="box-title">BILL TO:</div>
                    <div class="address-text">
                        <?php if($client): ?>
                            <?php 
                                $namaUsaha = $client['business_name'];
                                $isUmum = (strtolower(trim($namaUsaha)) == 'umum' || strtolower(trim($client['name'])) == 'pelanggan umum');
                                
                                // Cek apakah nomor invoice mengandung kata "REKAP"
                                $isRekap = (strpos($order['no_order'], 'REKAP') !== false);

                                if($isUmum) {
                                    if($isRekap) {
                                        // Jika ini Rekap Pelanggan Umum, JANGAN ambil dari catatan!
                                        $namaUsaha = 'General Customer';
                                    } else {
                                        // Jika Invoice Biasa, baru ambil identitas dari catatan form
                                        $namaUsaha = !empty($order['catatan']) ? $order['catatan'] : 'General Customer';
                                    }
                                }
                            ?>
                            <strong style="font-size: 14px; color: #111;"><?= htmlspecialchars($namaUsaha) ?></strong>
                        <?php else: ?>
                            <strong style="font-size: 13px; color: red;">CUSTOMER DATA MISSING</strong>
                        <?php endif; ?>
                    </div>
                </td>
                
                <td width="4%"></td>

                <td width="48%">
                    <div class="box-title">DELIVERY TO:</div>
                    <div class="address-text" style="color: #444;">
                        <?php if($client): ?>
                            <?php 
                                $isUmum = (strtolower(trim($client['business_name'])) == 'umum' || strtolower(trim($client['name'])) == 'pelanggan umum');
                                $isRekap = (strpos($order['no_order'], 'REKAP') !== false);
                            ?>
                            
                            
                            <?php 
                                if (!empty($order['alamat_pengiriman'])) {
                                    echo nl2br(htmlspecialchars($order['alamat_pengiriman']));
                                } else {
                                    // Logika Cerdas untuk Alamat Kosong:
                                    if ($isUmum && $isRekap) {
                                        echo '-'; // Kalau rekap umum, kosongin aja
                                    } else {
                                        echo $isUmum ? '<i style="color: #666;">Take Away</i>' : nl2br(htmlspecialchars($client['address']));
                                    }
                                }
                            ?>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
        </table>

        <?php 
            $isRekap = (strpos($order['no_order'], 'REKAP') !== false); 
            
            // LOGIKA PINTAR: Hitung ada berapa barang di tiap order
            $itemCounts = [];
            if ($isRekap) {
                foreach($items as $it) {
                    $oid = $it['order_id'];
                    if(!isset($itemCounts[$oid])) $itemCounts[$oid] = 0;
                    $itemCounts[$oid]++;
                }
            }
            $lastOrderId = null; // Buat ngelacak urutan
        ?>
        
        <table class="data-table">
            <thead>
                <tr>
                    <th class="col-date">DATE</th>
                    <th>DESCRIPTION</th>
                    <th class="col-qty">QTY</th>
                    <th class="col-price">UNIT PRICE</th>
                    <th class="col-total">AMOUNT</th>
                    <?php if($isRekap): ?>
                        <th style="width: 125px; text-align: center;">STATUS</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach($items as $item): ?>
                <tr>
                    <td><?= date('d/m/Y', strtotime($item['tgl_order'] ?? $order['tgl_order'])) ?></td>
                    <td class="font-bold text-uppercase"><?= $item['product_name'] ?></td>
                    <td class="text-center"><?= $item['qty'] ?></td>
                    <td class="text-right">Rp <?= number_format($item['harga_satuan'], 0, ',', '.') ?></td>
                    <td class="text-right">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                    
                    <?php if($isRekap): ?>
                        <?php if($item['order_id'] !== $lastOrderId): ?>
                            <td class="text-center" rowspan="<?= $itemCounts[$item['order_id']] ?>" style="vertical-align: middle; font-size: 10px; border-left: 1px solid #ddd;">
                                <?php 
                                    if ($item['status_bayar'] == 'lunas') {
                                        echo '<span style="font-weight: 900;">PAID</span>';
                                    } elseif ($item['status_bayar'] == 'belum_bayar') {
                                        echo 'UNPAID';
                                    } elseif ($item['status_bayar'] == 'dp') {
                                        echo '<i>DP (Rp '.number_format($item['jumlah_uang_muka'], 0, ',', '.').')</i>';
                                    } else {
                                        echo '-';
                                    }
                                ?>
                            </td>
                            <?php $lastOrderId = $item['order_id']; // Update tracker order ?>
                        <?php endif; ?>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>
                
                <?php for($i=count($items); $i<5; $i++): ?>
                <tr>
                    <td style="height: 25px;"></td><td></td><td></td><td></td><td></td>
                    <?php if($isRekap): ?><td></td><?php endif; ?>
                </tr>
                <?php endfor; ?>
            </tbody>
        </table>
        
        <table>
            <tr>
                <td width="55%" style="padding-right: 20px;">
                    <div class="notes-box">
                        <div class="font-bold" style="margin-bottom: 5px;">TERMS & CONDITIONS:</div>
                        1. Payment must be completed before the due date.<br>
                        2. Please transfer the payment to: <strong>BNI 0364442468 (Gede Angga Darma Cahyadi)</strong><br>
                        3. Purchased or processed items cannot be canceled or refunded.<br>
                        4. Please provide the proof of transfer upon payment confirmation.
                    </div>
                </td>

                <td width="45%">
                    <table style="font-size: 11px;">
                    <tr>
                            <td class="font-bold text-uppercase" style="padding: 3px 0; border:none;">Subtotal</td>
                            <td class="text-right" style="padding: 3px 0; border:none;">Rp <?= number_format($order['total_tagihan'],0,',','.') ?></td>
                        </tr>
                        
                        <?php 
                            // Logika Cerdas Pemunculan Baris Pengurang
                            $showPaidRow = false;
                            if ($isRekap && $order['jumlah_uang_muka'] > 0) {
                                $showPaidRow = true; // Rekap: Selalu tampilkan jika ada uang masuk
                            } elseif (!$isRekap && $order['jumlah_uang_muka'] > 0 && $order['jumlah_uang_muka'] < $order['total_tagihan']) {
                                $showPaidRow = true; // Invoice Biasa: Hanya tampil jika DP sebagian
                            }
                        ?>

                        <?php if($showPaidRow): ?>
                        <tr>
                            <td class="font-bold text-uppercase" style="color: #d32f2f; padding: 3px 0; border:none;">
                                <?= $isRekap ? 'TOTAL PAID' : 'DOWN PAYMENT' ?>
                            </td>
                            <td class="text-right" style="color: #d32f2f; padding: 3px 0; border:none;">- Rp <?= number_format($order['jumlah_uang_muka'],0,',','.') ?></td>
                        </tr>
                        <?php endif; ?>
                        
                        <tr class="grand-total-row">
                            <td>TOTAL DUE</td>
                            <td class="text-right">
                                <?php 
                                    $sisaTagihan = $order['total_tagihan'] - $order['jumlah_uang_muka'];
                                    echo ($sisaTagihan <= 0) ? 'Rp 0' : 'Rp ' . number_format($sisaTagihan, 0, ',', '.');
                                ?>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <div class="text-center" style="margin-top: 40px; font-style: italic; font-weight: bold; font-family: serif; font-size: 14px;">
            Thank You For Your Business!
        </div>

    </div>

<?php if($is_pdf): ?>
</body>
</html>
<?php endif; ?>