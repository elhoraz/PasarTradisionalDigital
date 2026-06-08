<?= $this->extend('layout/seller') ?>

<?= $this->section('content') ?>

<?php if (!$verified) : ?>
    <div style="display:flex; justify-content:center; align-items:center; min-height:60vh;">
        <div class="pasar-card" style="max-width:500px; padding:4rem 2rem; text-align:center;">
            <?php if (isset($seller) && ($seller['status_verifikasi'] ?? '') === 'ditolak') : ?>
                <div style="width:80px; height:80px; background:rgba(192,57,43,0.1); color:var(--danger); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 2rem; font-size:2.5rem;">
                    <i class="bi bi-x-circle"></i>
                </div>
                <h2 style="margin-bottom:1rem;">Pendaftaran Ditolak</h2>
                <p class="text-secondary">Maaf, pendaftaran toko Anda ditolak oleh admin. Silakan periksa kembali data Anda atau hubungi dukungan kami.</p>
            <?php else : ?>
                <div style="width:80px; height:80px; background:rgba(212,168,83,0.1); color:var(--accent); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 2rem; font-size:2.5rem;">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <h2 style="margin-bottom:1rem;">Menunggu Verifikasi</h2>
                <p class="text-secondary">Akun toko Anda sedang dalam proses verifikasi oleh tim admin. Anda akan dapat mengakses fitur jualan segera setelah verifikasi selesai.</p>
                <div class="pasar-spinner mt-4" style="color:var(--accent); width:2rem; height:2rem;"></div>
            <?php endif; ?>
        </div>
    </div>
<?php else : ?>
    <!-- Welcome Header -->
    <div style="margin-bottom:3rem;">
        <h2 style="font-size:2rem; margin-bottom:0.5rem;">Selamat Datang, <?= esc($seller['nama_toko']) ?>!</h2>
        <p class="text-secondary">Berikut adalah ringkasan performa toko Anda hari ini.</p>
    </div>

    <!-- Stats Row -->
    <div class="row" style="display:grid; grid-template-columns:repeat(4, 1fr); gap:1.5rem; margin-bottom:3rem;">
        <div class="pasar-card" style="padding:1.5rem; display:flex; align-items:center; gap:1rem;">
            <div style="width:50px; height:50px; background:rgba(45,106,79,0.1); color:var(--primary); border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.25rem;">
                <i class="bi bi-box-seam"></i>
            </div>
            <div>
                <div style="font-size:0.75rem; color:var(--text-secondary); font-weight:600; text-transform:uppercase; letter-spacing:1px;">Produk</div>
                <div style="font-size:1.5rem; font-weight:700; color:var(--text-primary);"><?= $total_products ?></div>
            </div>
        </div>
        <div class="pasar-card" style="padding:1.5rem; display:flex; align-items:center; gap:1rem;">
            <div style="width:50px; height:50px; background:rgba(41,128,185,0.1); color:var(--info); border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.25rem;">
                <i class="bi bi-check-circle"></i>
            </div>
            <div>
                <div style="font-size:0.75rem; color:var(--text-secondary); font-weight:600; text-transform:uppercase; letter-spacing:1px;">Aktif</div>
                <div style="font-size:1.5rem; font-weight:700; color:var(--text-primary);"><?= $active_products ?></div>
            </div>
        </div>
        <div class="pasar-card" style="padding:1.5rem; display:flex; align-items:center; gap:1rem;">
            <div style="width:50px; height:50px; background:rgba(212,168,83,0.1); color:var(--accent); border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.25rem;">
                <i class="bi bi-receipt"></i>
            </div>
            <div>
                <div style="font-size:0.75rem; color:var(--text-secondary); font-weight:600; text-transform:uppercase; letter-spacing:1px;">Pesanan</div>
                <div style="font-size:1.5rem; font-weight:700; color:var(--text-primary);"><?= count($transactions) ?></div>
            </div>
        </div>
        <div class="pasar-card" style="padding:1.5rem; display:flex; align-items:center; gap:1rem;">
            <div style="width:50px; height:50px; background:rgba(245,158,11,0.1); color:#F59E0B; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.25rem;">
                <i class="bi bi-star-fill"></i>
            </div>
            <div>
                <div style="font-size:0.75rem; color:var(--text-secondary); font-weight:600; text-transform:uppercase; letter-spacing:1px;">Rating Toko</div>
                <div style="font-size:1.5rem; font-weight:700; color:var(--text-primary);">
                    <?= $sellerRating && $sellerRating['avg_rating'] ? number_format($sellerRating['avg_rating'], 1) : '-' ?>
                    <span style="font-size:0.85rem; color:var(--text-muted); font-weight:500;">/ 5.0</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Sales Chart -->
    <div class="pasar-card" style="margin-bottom:3rem;">
        <div style="padding:1.5rem 2rem; border-bottom:1px solid var(--border);">
            <h4 style="margin:0; font-family:'Plus Jakarta Sans',sans-serif; font-size:1.1rem; font-weight:700;">Statistik Penjualan Toko (6 Bulan Terakhir)</h4>
        </div>
        <div style="padding:1.5rem 2rem;">
            <div id="sellerSalesChart"></div>
        </div>
    </div>

    <!-- Latest Transactions Table -->
    <div class="pasar-card">
        <div style="padding:1.5rem 2rem; border-bottom:1px solid var(--border); display:flex; justify-content:space-between; align-items:center;">
            <h4 style="margin:0; font-family:'Plus Jakarta Sans',sans-serif; font-size:1.1rem; font-weight:700;">Pesanan Terbaru</h4>
            <div style="display:flex; gap:0.5rem;">
                <a href="<?= site_url('seller/dashboard/export-excel') ?>" class="btn-pasar btn-pasar-primary" style="padding:0.4rem 1rem; font-size:0.85rem; background-color:#1B4332;"><i class="bi bi-file-earmark-excel"></i> Ekspor Excel Rinci</a>
                <a href="<?= site_url('seller/transactions') ?>" class="btn-pasar btn-pasar-outline" style="padding:0.4rem 1rem; font-size:0.85rem;">Lihat Semua</a>
            </div>
        </div>
        
        <?php if (!empty($transactions)) : ?>
            <div style="overflow-x:auto;">
                <table class="pasar-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Pembeli</th>
                            <th>Total Tagihan</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($transactions, 0, 5) as $trx) : ?>
                            <?php 
                                $statusMap = [
                                    'menunggu_pembayaran' => ['warning', 'Menunggu Pembayaran'],
                                    'diproses'            => ['info', 'Diproses'],
                                    'dikirim'             => ['primary', 'Dikirim'],
                                    'selesai'            => ['success', 'Selesai'],
                                    'dibatalkan'         => ['danger', 'Dibatalkan']
                                ];
                                $st = $statusMap[$trx['status']] ?? ['info', $trx['status']];
                            ?>
                            <tr>
                                <td style="font-weight:700; color:var(--primary);">#<?= $trx['id_transaction'] ?></td>
                                <td>
                                    <div style="font-weight:600;"><?= esc($trx['nama_pembeli']) ?></div>
                                    <div style="font-size:0.75rem; color:var(--text-muted);">Pembeli Terdaftar</div>
                                </td>
                                <td style="font-weight:700;">Rp <?= number_format($trx['total_harga'], 0, ',', '.') ?></td>
                                <td>
                                    <span class="pasar-badge pasar-badge--<?= $st[0] ?>"><?= $st[1] ?></span>
                                </td>
                                <td style="color:var(--text-secondary); font-size:0.85rem;"><?= date('d M Y, H:i', strtotime($trx['tanggal_transaction'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else : ?>
            <div style="padding:4rem; text-align:center;">
                <div style="font-size:3rem; opacity:0.1; margin-bottom:1rem;"><i class="bi bi-receipt"></i></div>
                <p class="text-secondary">Belum ada pesanan masuk untuk toko Anda.</p>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?php if ($verified) : ?>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    var rawData = <?= $sales_data ?? '[]' ?>;
    
    var categories = [];
    var revenueData = [];
    var transactionData = [];

    rawData.forEach(function(item) {
        // month is in YYYY-MM format
        var date = new Date(item.month + "-01");
        var monthName = date.toLocaleString('id-ID', { month: 'short', year: 'numeric' });
        
        categories.push(monthName);
        revenueData.push(parseInt(item.total_revenue));
        transactionData.push(parseInt(item.total_transactions));
    });

    var options = {
        series: [{
            name: 'Pendapatan Toko (Rp)',
            type: 'bar',
            data: revenueData
        }, {
            name: 'Total Pesanan',
            type: 'line',
            data: transactionData
        }],
        chart: {
            height: 350,
            type: 'line',
            fontFamily: "'Plus Jakarta Sans', sans-serif",
            toolbar: { 
                show: true,
                tools: {
                    download: true,
                    selection: false,
                    zoom: false,
                    zoomin: false,
                    zoomout: false,
                    pan: false,
                    reset: false
                },
                export: {
                    csv: { filename: 'Laporan_Penjualan_Toko', columnDelimiter: ',', headerCategory: 'Bulan' },
                    svg: { filename: 'Grafik_Penjualan_Toko' },
                    png: { filename: 'Grafik_Penjualan_Toko' }
                }
            }
        },
        stroke: {
            curve: 'smooth',
            width: [0, 3]
        },
        colors: ['#4361ee', '#f72585'],
        labels: categories,
        xaxis: {
            tooltip: { enabled: false }
        },
        yaxis: [{
            title: { text: 'Pendapatan (Rp)' },
            labels: {
                formatter: function (value) {
                    return "Rp " + value.toLocaleString('id-ID');
                }
            }
        }, {
            opposite: true,
            title: { text: 'Total Pesanan' },
            labels: {
                formatter: function (value) {
                    return value + " TRX";
                }
            }
        }],
        tooltip: {
            shared: true,
            intersect: false,
            y: {
                formatter: function (y, { seriesIndex }) {
                    if (typeof y !== "undefined") {
                        if(seriesIndex === 0) return "Rp " + y.toLocaleString('id-ID');
                        return y.toFixed(0) + " pesanan";
                    }
                    return y;
                }
            }
        }
    };

    var chart = new ApexCharts(document.querySelector("#sellerSalesChart"), options);
    chart.render();
});
</script>
<?php endif; ?>
<?= $this->endSection() ?>
