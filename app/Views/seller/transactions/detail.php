<?= $this->extend('layout/seller') ?>
<?= $this->section('content') ?>
<?php $sm=['menunggu_pembayaran'=>['badge-menunggu','Menunggu Bayar'],'diproses'=>['badge-diproses','Diproses'],'dikirim'=>['badge-dikirim','Dikirim'],'selesai'=>['badge-selesai','Selesai'],'dibatalkan'=>['badge-dibatalkan','Dibatalkan']]; $st=$sm[$transaction['status']]??['badge-menunggu',$transaction['status']]; ?>
<a href="<?= site_url('seller/transactions') ?>" class="btn btn-pd-ghost mb-3"><i class="bi bi-arrow-left"></i> Kembali</a>
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-pd">
            <div class="card-header-pd"><h6>Info Pesanan</h6></div>
            <div class="card-body-pd">
                <table class="w-100" style="font-size:.875rem;">
                    <tr><td class="py-1" style="color:var(--pd-text-muted);width:35%;">ID</td><td class="py-1 fw-bold">#<?= $transaction['id_transaction'] ?></td></tr>
                    <tr><td class="py-1" style="color:var(--pd-text-muted);">Pembeli</td><td class="py-1"><?= esc($transaction['nama_pembeli']) ?></td></tr>
                    <tr><td class="py-1" style="color:var(--pd-text-muted);">Metode</td><td class="py-1"><?= esc($transaction['nama_method']) ?></td></tr>
                    <tr><td class="py-1" style="color:var(--pd-text-muted);">Tanggal</td><td class="py-1"><?= date('d M Y H:i',strtotime($transaction['tanggal_transaction'])) ?></td></tr>
                    <tr><td class="py-1" style="color:var(--pd-text-muted);">Alamat</td><td class="py-1" style="font-size:.8rem;"><?= esc($transaction['alamat_pengiriman']) ?></td></tr>
                    <tr><td class="py-2" style="color:var(--pd-text-muted);">Total Tagihan</td><td class="py-2" style="font-weight:800;font-size:1.15rem;color:var(--pd-primary);">Rp <?= number_format($transaction['total_harga'],0,',','.') ?></td></tr>
                </table>
            </div>
        </div>

        <?php if (!empty($transaction['bukti_pembayaran'])): ?>
        <div class="card-pd mt-4">
            <div class="card-header-pd"><h6>Bukti Pembayaran</h6></div>
            <div class="card-body-pd text-center">
                <img src="<?= base_url('uploads/bukti_pembayaran/' . $transaction['bukti_pembayaran']) ?>" alt="Bukti Pembayaran" style="max-width:100%; border-radius:8px; border:1px solid var(--pd-border);">
                <div class="mt-2 text-muted" style="font-size:0.85rem;">Diunggah oleh pembeli</div>
            </div>
        </div>
        <?php endif; ?>

        <div class="card-pd mt-4">
            <div class="card-header-pd"><h6>Item Pesanan (Produk Anda)</h6></div>
            <div class="table-responsive">
                <table class="table-pd">
                    <thead><tr><th style="padding-left:1.25rem;">Produk</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr></thead>
                    <tbody>
                    <?php foreach ($details as $d): ?>
                        <tr>
                            <td style="padding-left:1.25rem;"><div class="d-flex align-items-center gap-2"><?php if($d['gambar']): ?><img src="<?= site_url('uploads/products/'.$d['gambar']) ?>" class="rounded" style="width:40px;height:40px;object-fit:cover;" onerror="this.style.display='none';"><?php endif; ?><span class="fw-semibold"><?= esc($d['nama_product']) ?></span></div></td>
                            <td>Rp <?= number_format($d['harga_satuan'],0,',','.') ?></td>
                            <td><?= $d['kuantitas'] ?> <?= esc($d['satuan']) ?></td>
                            <td class="fw-bold">Rp <?= number_format($d['subtotal'],0,',','.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- RIGHT COLUMN: Timeline & Actions -->
    <div class="col-lg-5">
        <div class="card-pd" style="position:sticky; top:2rem;">
            <div class="card-header-pd"><h6>Status Pesanan</h6></div>
            <div class="card-body-pd">
                
                <?php 
                    $statuses = ['menunggu_pembayaran', 'diproses', 'dikirim', 'selesai'];
                    $currentIndex = array_search($transaction['status'], $statuses);
                ?>
                
                <style>
                    .timeline { position: relative; padding-left: 30px; }
                    .timeline::before { content: ''; position: absolute; top: 0; left: 11px; height: 100%; width: 2px; background: var(--pd-border); }
                    .timeline-step { position: relative; margin-bottom: 2rem; }
                    .timeline-step:last-child { margin-bottom: 0; }
                    .timeline-indicator { position: absolute; left: -30px; width: 24px; height: 24px; border-radius: 50%; background: white; border: 2px solid var(--pd-border); display: flex; align-items: center; justify-content: center; z-index: 2; }
                    .timeline-step.completed .timeline-indicator { background: var(--pd-success); border-color: var(--pd-success); color: white; }
                    .timeline-step.current .timeline-indicator { border-color: var(--pd-primary); border-width: 4px; }
                    .timeline-content h5 { margin: 0 0 0.25rem 0; font-size: 0.95rem; }
                    .timeline-content p { margin: 0; font-size: 0.85rem; color: var(--pd-text-muted); }
                    .timeline-step.completed .timeline-content h5, .timeline-step.current .timeline-content h5 { font-weight: 700; color: var(--pd-text-main); }
                    .timeline-step.future .timeline-content h5 { color: var(--pd-text-muted); }
                </style>

                <div class="timeline mb-4">
                    <div class="timeline-step <?= $currentIndex >= 0 ? ($currentIndex == -1 ? 'current' : 'completed') : 'future' ?>">
                        <div class="timeline-indicator"><i class="bi bi-check"></i></div>
                        <div class="timeline-content">
                            <h5>Pesanan Dibuat</h5>
                            <p><?= date('d M Y, H:i', strtotime($transaction['tanggal_transaction'])) ?></p>
                        </div>
                    </div>
                    
                    <div class="timeline-step <?= $currentIndex >= 0 ? ($currentIndex == 0 ? 'current' : 'completed') : 'future' ?>">
                        <div class="timeline-indicator"><?= $currentIndex > 0 ? '<i class="bi bi-check"></i>' : '' ?></div>
                        <div class="timeline-content">
                            <h5>Menunggu Pembayaran</h5>
                            <p><?= $currentIndex == 0 ? 'Pembeli sedang melakukan pembayaran' : 'Pembayaran terkonfirmasi' ?></p>
                        </div>
                    </div>
                    
                    <div class="timeline-step <?= $currentIndex >= 1 ? ($currentIndex == 1 ? 'current' : 'completed') : 'future' ?>">
                        <div class="timeline-indicator"><?= $currentIndex > 1 ? '<i class="bi bi-check"></i>' : '' ?></div>
                        <div class="timeline-content">
                            <h5>Diproses (Tugas Anda)</h5>
                            <p><?= $currentIndex == 1 ? 'Segera siapkan pesanan dan kirim!' : ($currentIndex > 1 ? 'Pesanan telah Anda kirim' : '') ?></p>
                        </div>
                    </div>
                    
                    <div class="timeline-step <?= $currentIndex >= 2 ? ($currentIndex == 2 ? 'current' : 'completed') : 'future' ?>">
                        <div class="timeline-indicator"><?= $currentIndex > 2 ? '<i class="bi bi-check"></i>' : '' ?></div>
                        <div class="timeline-content">
                            <h5>Dikirim</h5>
                            <p><?= $currentIndex == 2 ? 'Menunggu pembeli menerima barang' : ($currentIndex > 2 ? 'Pesanan tiba' : '') ?></p>
                        </div>
                    </div>
                    
                    <div class="timeline-step <?= $currentIndex == 3 ? 'completed' : 'future' ?>">
                        <div class="timeline-indicator"><?= $currentIndex == 3 ? '<i class="bi bi-check"></i>' : '' ?></div>
                        <div class="timeline-content">
                            <h5>Selesai</h5>
                            <p><?= $currentIndex == 3 ? 'Transaksi berhasil diselesaikan' : '' ?></p>
                        </div>
                    </div>
                </div>

                <?php if ($transaction['status']==='diproses'): ?>
                    <hr class="my-3">
                    <form action="<?= site_url('seller/transactions/update-status/'.$transaction['id_transaction']) ?>" method="post" id="formKirimPesanan">
                        <?= csrf_field() ?>
                        <input type="hidden" name="status" value="dikirim">
                        <button type="button" class="btn btn-pd-primary w-100 py-3 d-flex align-items-center justify-content-center gap-2" onclick="konfirmasiKirim()">
                            <i class="bi bi-truck fs-5"></i> 
                            <span class="fw-bold fs-6">Tandai Sudah Dikirim</span>
                        </button>
                        <small class="text-muted mt-2 d-block text-center">Klik tombol ini setelah Anda menyerahkan pesanan kepada pihak pengiriman atau pembeli.</small>
                    </form>
                <?php endif; ?>
                
                <?php if ($transaction['status']==='dikirim'): ?>
                    <div class="alert alert-info border-0 mt-3 mb-0" style="background: rgba(13,110,253,0.1); color: var(--pd-primary);">
                        <i class="bi bi-info-circle me-2"></i> Menunggu pembeli menekan tombol <strong>"Pesanan Diterima"</strong> di aplikasinya untuk menyelesaikan transaksi.
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function konfirmasiKirim() {
        Swal.fire({
            title: 'Kirim Pesanan?',
            text: 'Apakah Anda yakin barang sudah diserahkan ke kurir atau sedang dalam perjalanan ke pembeli?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#2D6A4F', // Warna primary Pasar Digital
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Sudah Dikirim!',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: {
                title: 'fs-5',
                popup: 'rounded-4'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('formKirimPesanan').submit();
            }
        });
    }
</script>
<?= $this->endSection() ?>
<?= $this->endSection() ?>
