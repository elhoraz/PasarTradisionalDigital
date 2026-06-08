<?= $this->extend('layout/seller') ?>
<?= $this->section('content') ?>
<h5 style="font-weight:800;margin-bottom:1.5rem;">Pesanan Masuk</h5>
<div class="card-pd">
<?php if (!empty($transactions)) : ?>
<div class="table-responsive">
    <table class="table-pd">
        <thead><tr><th style="padding-left:1.25rem;">ID</th><th>Pembeli</th><th>Total</th><th>Metode</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($transactions as $trx) : ?>
            <?php $sm=['menunggu_pembayaran'=>['badge-menunggu','Menunggu Bayar'],'diproses'=>['badge-diproses','Diproses'],'dikirim'=>['badge-dikirim','Dikirim'],'selesai'=>['badge-selesai','Selesai'],'dibatalkan'=>['badge-dibatalkan','Dibatalkan']]; $st=$sm[$trx['status']]??['badge-menunggu',$trx['status']]; ?>
            <tr>
                <td style="padding-left:1.25rem;" class="fw-semibold">#<?= $trx['id_transaction'] ?></td>
                <td><?= esc($trx['nama_pembeli']) ?></td>
                <td class="fw-bold">Rp <?= number_format($trx['total_harga'],0,',','.') ?></td>
                <td><?= esc($trx['nama_method']) ?></td>
                <td><span class="badge-status <?= $st[0] ?>"><?= $st[1] ?></span></td>
                <td style="color:var(--pd-text-muted);font-size:.85rem;"><?= date('d M Y H:i',strtotime($trx['tanggal_transaction'])) ?></td>
                <td><a href="<?= site_url('seller/transactions/detail/'.$trx['id_transaction']) ?>" class="btn btn-pd-ghost btn-sm"><i class="bi bi-eye"></i></a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php else : ?>
<div class="empty-state"><i class="bi bi-receipt empty-icon"></i><h5>Belum Ada Pesanan</h5><p>Pesanan masuk akan tampil di sini.</p></div>
<?php endif; ?>
</div>
<?= $this->endSection() ?>
