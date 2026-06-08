<?= $this->extend('layout/admin') ?>

<?= $this->section('content') ?>

<!-- Summary Stats -->
<div class="row" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap:1.5rem; margin-bottom:3rem;">
    <div class="pasar-card" style="padding:1.5rem; display:flex; align-items:center; gap:1rem;">
        <div style="width:50px; height:50px; background:rgba(45, 106, 79, 0.1); color:var(--primary); border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.25rem;">
            <i class="bi bi-people"></i>
        </div>
        <div>
            <div style="font-size:0.75rem; color:var(--text-secondary); font-weight:600; text-transform:uppercase;">User</div>
            <div style="font-size:1.5rem; font-weight:700;"><?= $total_users ?></div>
        </div>
    </div>
    <div class="pasar-card" style="padding:1.5rem; display:flex; align-items:center; gap:1rem;">
        <div style="width:50px; height:50px; background:rgba(41, 128, 185, 0.1); color:var(--info); border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.25rem;">
            <i class="bi bi-shop"></i>
        </div>
        <div>
            <div style="font-size:0.75rem; color:var(--text-secondary); font-weight:600; text-transform:uppercase;">Toko</div>
            <div style="font-size:1.5rem; font-weight:700;"><?= $total_sellers ?></div>
        </div>
    </div>
    <div class="pasar-card" style="padding:1.5rem; display:flex; align-items:center; gap:1rem;">
        <div style="width:50px; height:50px; background:rgba(212, 168, 83, 0.1); color:var(--accent); border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.25rem;">
            <i class="bi bi-hourglass-split"></i>
        </div>
        <div>
            <div style="font-size:0.75rem; color:var(--text-secondary); font-weight:600; text-transform:uppercase;">Pending</div>
            <div style="font-size:1.5rem; font-weight:700;"><?= $pending_sellers ?></div>
        </div>
    </div>
    <div class="pasar-card" style="padding:1.5rem; display:flex; align-items:center; gap:1rem;">
        <div style="width:50px; height:50px; background:rgba(45, 106, 79, 0.1); color:var(--primary); border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.25rem;">
            <i class="bi bi-box-seam"></i>
        </div>
        <div>
            <div style="font-size:0.75rem; color:var(--text-secondary); font-weight:600; text-transform:uppercase;">Produk</div>
            <div style="font-size:1.5rem; font-weight:700;"><?= $total_products ?></div>
        </div>
    </div>
    <div class="pasar-card" style="padding:1.5rem; display:flex; align-items:center; gap:1rem;">
        <div style="width:50px; height:50px; background:rgba(192, 57, 43, 0.1); color:var(--danger); border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.25rem;">
            <i class="bi bi-receipt"></i>
        </div>
        <div>
            <div style="font-size:0.75rem; color:var(--text-secondary); font-weight:600; text-transform:uppercase;">Order</div>
            <div style="font-size:1.5rem; font-weight:700;"><?= $total_transactions ?></div>
        </div>
    </div>
</div>

<!-- Sales Chart -->
<div class="pasar-card" style="margin-bottom:3rem;">
    <div style="padding:1.5rem 2rem; border-bottom:1px solid var(--border);">
        <h4 style="margin:0; font-family:'Plus Jakarta Sans',sans-serif; font-size:1.1rem; font-weight:700;">Statistik Pendapatan Platform (6 Bulan Terakhir)</h4>
    </div>
    <div style="padding:1.5rem 2rem;">
        <div id="adminSalesChart"></div>
    </div>
</div>

<!-- Main Table Card -->
<div class="pasar-card">
    <div style="padding:1.5rem 2rem; border-bottom:1px solid var(--border); display:flex; justify-content:space-between; align-items:center;">
        <h4 style="margin:0; font-family:'Plus Jakarta Sans',sans-serif; font-size:1.1rem; font-weight:700;">Transaksi Terbaru di Seluruh Platform</h4>
        <div style="display:flex; gap:0.5rem;">
            <a href="<?= site_url('admin/dashboard/export-excel') ?>" class="btn-pasar btn-pasar-primary" style="padding:0.4rem 1rem; font-size:0.85rem; background-color:#1B4332;"><i class="bi bi-file-earmark-excel"></i> Ekspor Excel Rinci</a>
            <a href="<?= site_url('admin/transactions') ?>" class="btn-pasar btn-pasar-outline" style="padding:0.4rem 1rem; font-size:0.85rem;">Lihat Semua</a>
        </div>
    </div>
    
    <?php if (!empty($recent_transactions)) : ?>
        <div style="overflow-x:auto;">
            <table class="pasar-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Pembeli</th>
                        <th>Total Tagihan</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (array_slice($recent_transactions, 0, 10) as $trx) : ?>
                        <?php 
                            $statusMap = [
                                'menunggu_pembayaran' => ['warning', 'Menunggu Bayar'],
                                'diproses'            => ['info', 'Diproses'],
                                'dikirim'             => ['primary', 'Dikirim'],
                                'selesai'            => ['success', 'Selesai'],
                                'dibatalkan'         => ['danger', 'Dibatalkan']
                            ];
                            $st = $statusMap[$trx['status']] ?? ['info', $trx['status']];
                        ?>
                        <tr>
                            <td style="font-weight:700; color:var(--primary);">#<?= $trx['id_transaction'] ?></td>
                            <td style="font-weight:600;"><?= esc($trx['nama_pembeli']) ?></td>
                            <td style="font-weight:700;">Rp <?= number_format($trx['total_harga'], 0, ',', '.') ?></td>
                            <td style="font-size:0.9rem;"><?= esc($trx['nama_method']) ?></td>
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
        <div style="padding:5rem; text-align:center;">
            <div style="font-size:4rem; opacity:0.1; margin-bottom:1.5rem;"><i class="bi bi-receipt"></i></div>
            <p class="text-secondary">Belum ada transaksi di platform ini.</p>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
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
            name: 'Pendapatan (Rp)',
            type: 'area',
            data: revenueData
        }, {
            name: 'Total Transaksi',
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
                    csv: { filename: 'Laporan_Penjualan_Platform', columnDelimiter: ',', headerCategory: 'Bulan' },
                    svg: { filename: 'Grafik_Penjualan_Platform' },
                    png: { filename: 'Grafik_Penjualan_Platform' }
                }
            }
        },
        stroke: {
            curve: 'smooth',
            width: [0, 3]
        },
        fill: {
            type: ['gradient', 'solid'],
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.7,
                opacityTo: 0.1,
                stops: [0, 90, 100]
            }
        },
        colors: ['#2d6a4f', '#d4a853'],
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
            title: { text: 'Total Transaksi' },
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
                        return y.toFixed(0) + " transaksi";
                    }
                    return y;
                }
            }
        }
    };

    var chart = new ApexCharts(document.querySelector("#adminSalesChart"), options);
    chart.render();
});
</script>
<?= $this->endSection() ?>
