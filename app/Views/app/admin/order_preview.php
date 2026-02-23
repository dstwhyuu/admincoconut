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
    .invoice-box .company-info { font-size: 10px; color: #555; margin-top: 2px; }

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
                    <div class="company-info text-uppercase">
                        Jl. Raya Buleleng No. 123, Bali<br>
                        Phone: +62 812-3456-7890 | Email: info@balicoconut.com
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
                        <span class="font-bold">DATE:</span> <?= date('d/m/Y', strtotime($order['tgl_order'])) ?>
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
                            <strong style="font-size: 13px;"><?= $client['business_name'] ?></strong><br>
                            <?= $client['address'] ?><br>
                            Attn: <?= $client['name'] ?><br>
                            <?= $client['phone'] ?>
                        <?php else: ?>
                            <strong style="font-size: 13px; color: red;">DATA PELANGGAN HILANG</strong>
                        <?php endif; ?>
                    </div>
                </td>
                
                <td width="4%"></td>

                <td width="48%">
                    <div class="box-title">SHIP TO / DETAILS:</div>
                    <div class="address-text">
                        <?php if($client): ?>
                            <strong style="font-size: 13px;"><?= $client['business_name'] ?></strong><br>
                            
                            <?= !empty($order['alamat_pengiriman']) ? nl2br($order['alamat_pengiriman']) : $client['address'] ?><br>
                            
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
        </table>

        <table class="data-table">
            <thead>
                <tr>
                    <th class="col-qty">QTY</th>
                    <th>DESCRIPTION</th>
                    <th class="col-price">UNIT PRICE</th>
                    <th class="col-total">AMOUNT</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($items as $item): ?>
                <tr>
                    <td class="text-center"><?= $item['qty'] ?></td>
                    <td class="font-bold text-uppercase"><?= $item['product_name'] ?></td>
                    <td class="text-right">Rp <?= number_format($item['harga_satuan'], 0, ',', '.') ?></td>
                    <td class="text-right">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
                
                <?php for($i=count($items); $i<5; $i++): ?>
                <tr>
                    <td style="height: 25px;"></td><td></td><td></td><td></td>
                </tr>
                <?php endfor; ?>
            </tbody>
        </table>

        <table>
            <tr>
                <td width="55%" style="padding-right: 20px;">
                    <div class="notes-box">
                        <div class="font-bold" style="margin-bottom: 5px;">TERMS & CONDITIONS:</div>
                        <?= $order['catatan'] ? nl2br($order['catatan']) : 
                        "1. Payment is due upon receipt.<br>
                         2. Please transfer to <strong>BCA: 123-456-7890 (Bali Coconut Art)</strong>.<br>
                         3. <strong>Natural Variation:</strong> As this is a handmade product, slight variations in texture/color may occur.<br>
                         4. Custom/Personalized items are <strong>non-refundable</strong>." 
                        ?>
                    </div>
                </td>

                <td width="45%">
                    <table style="font-size: 11px;">
                        <tr>
                            <td class="font-bold text-uppercase" style="padding: 3px 0; border:none;">Subtotal</td>
                            <td class="text-right" style="padding: 3px 0; border:none;">Rp <?= number_format($order['total_tagihan'],0,',','.') ?></td>
                        </tr>
                        <?php if($order['jumlah_uang_muka'] > 0): ?>
                        <tr>
                            <td class="font-bold text-uppercase" style="color: #d32f2f; padding: 3px 0; border:none;">DP (Down Payment)</td>
                            <td class="text-right" style="color: #d32f2f; padding: 3px 0; border:none;">- Rp <?= number_format($order['jumlah_uang_muka'],0,',','.') ?></td>
                        </tr>
                        <?php endif; ?>
                        
                        <tr class="grand-total-row">
                            <td>TOTAL DUE</td>
                            <td class="text-right">
                                Rp <?= number_format($order['total_tagihan'] - $order['jumlah_uang_muka'],0,',','.') ?>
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