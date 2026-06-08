<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>
<?php $sm=['menunggu_pembayaran'=>['badge-menunggu','Menunggu Bayar'],'diproses'=>['badge-diproses','Diproses'],'dikirim'=>['badge-dikirim','Dikirim'],'selesai'=>['badge-selesai','Selesai'],'dibatalkan'=>['badge-dibatalkan','Dibatalkan']]; $st=$sm[$transaction['status']]??['badge-menunggu',$transaction['status']]; ?>
<a href="<?= site_url('admin/transactions') ?>" class="btn btn-pd-ghost mb-3"><i class="bi bi-arrow-left"></i> Kembali</a>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card-pd">
            <div class="card-header-pd"><h6>Info Transaksi</h6></div>
            <div class="card-body-pd">
                <table class="w-100" style="font-size:.875rem;">
                    <tr><td class="py-1" style="color:var(--pd-text-muted);width:40%;">ID</td><td class="py-1 fw-bold">#<?= $transaction['id_transaction'] ?></td></tr>
                    <tr><td class="py-1" style="color:var(--pd-text-muted);">Pembeli</td><td class="py-1 fw-semibold"><?= esc($transaction['nama_pembeli']) ?></td></tr>
                    <tr><td class="py-1" style="color:var(--pd-text-muted);">Email</td><td class="py-1"><?= esc($transaction['email']) ?></td></tr>
                    <tr><td class="py-1" style="color:var(--pd-text-muted);">No. HP</td><td class="py-1"><?= esc($transaction['no_hp']??'-') ?></td></tr>
                    <tr><td class="py-1" style="color:var(--pd-text-muted);">Metode</td><td class="py-1"><?= esc($transaction['nama_method']) ?></td></tr>
                    <tr><td class="py-1" style="color:var(--pd-text-muted);">Status</td><td class="py-1"><span class="badge-status <?= $st[0] ?>"><?= $st[1] ?></span></td></tr>
                    <tr><td class="py-1" style="color:var(--pd-text-muted);">Tanggal</td><td class="py-1"><?= date('d M Y H:i',strtotime($transaction['tanggal_transaction'])) ?></td></tr>
                    <tr><td class="py-1" style="color:var(--pd-text-muted);">Alamat</td><td class="py-1" style="font-size:.8rem;"><?= esc($transaction['alamat_pengiriman']) ?></td></tr>
                    <tr><td class="py-2" style="color:var(--pd-text-muted);">Total</td><td class="py-2" style="font-weight:800;font-size:1.15rem;color:var(--pd-primary);">Rp <?= number_format($transaction['total_harga'],0,',','.') ?></td></tr>
                </table>
                <?php if ($transaction['bukti_pembayaran']) : ?>
                    <hr><label style="color:var(--pd-text-muted);font-size:.8rem;">Bukti Pembayaran</label>
                    <img src="<?= site_url('uploads/bukti_pembayaran/'.$transaction['bukti_pembayaran']) ?>" class="img-fluid rounded mt-2">
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card-pd">
            <div class="card-header-pd"><h6>Item Pesanan</h6></div>
            <div class="table-responsive">
                <table class="table-pd">
                    <thead><tr><th style="padding-left:1.25rem;">Produk</th><th>Toko</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr></thead>
                    <tbody>
                    <?php foreach ($details as $d) : ?>
                        <tr>
                            <td style="padding-left:1.25rem;"><div class="d-flex align-items-center gap-2"><?php if($d['gambar']): ?><img src="<?= site_url('uploads/products/'.$d['gambar']) ?>" class="rounded" style="width:40px;height:40px;object-fit:cover;"><?php endif; ?><span class="fw-semibold"><?= esc($d['nama_product']) ?></span></div></td>
                            <td style="color:var(--pd-text-muted);font-size:.85rem;"><?= esc($d['nama_toko']) ?></td>
                            <td>Rp <?= number_format($d['harga_satuan'],0,',','.') ?></td>
                            <td><?= $d['kuantitas'] ?> <?= esc($d['satuan']) ?></td>
                            <td class="fw-bold">Rp <?= number_format($d['subtotal'],0,',','.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                    <tfoot><tr style="background:#F8F9FA;"><td colspan="4" class="text-end fw-bold" style="padding-left:1.25rem;">Total</td><td class="fw-bold" style="color:var(--pd-primary);">Rp <?= number_format($transaction['total_harga'],0,',','.') ?></td></tr></tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
