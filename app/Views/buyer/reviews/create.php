<?= $this->extend('layout/buyer') ?>

<?= $this->section('styles') ?>
<style>
    body { background-color: var(--bg-main); }
    
    .review-container {
        max-width: 600px;
        margin: 3rem auto;
        padding: 0 1rem;
    }

    .review-card {
        background: white;
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 2.5rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
    }

    .product-preview {
        display: flex;
        align-items: center;
        gap: 1.25rem;
        padding: 1.25rem;
        background: rgba(45, 106, 79, 0.04);
        border-radius: 12px;
        margin-bottom: 2.5rem;
        border: 1px solid rgba(45, 106, 79, 0.1);
    }

    .product-img {
        width: 70px;
        height: 70px;
        object-fit: cover;
        border-radius: 8px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }

    .star-rating {
        display: flex;
        flex-direction: row-reverse; /* For CSS hover logic */
        justify-content: center;
        gap: 0.5rem;
        margin-bottom: 2rem;
    }

    .star-rating input {
        display: none;
    }

    .star-rating label {
        font-size: 3rem;
        color: #E5E7EB;
        cursor: pointer;
        transition: color 0.2s ease, transform 0.2s ease;
    }

    /* Magic CSS hover: hover over a star, highlights all stars to its right (which are actually left visually due to row-reverse) */
    .star-rating label:hover,
    .star-rating label:hover ~ label,
    .star-rating input:checked ~ label {
        color: #F59E0B;
    }

    .star-rating label:hover {
        transform: scale(1.15);
    }

    .review-textarea {
        background: #F9FAFB;
        border: 1px solid #E5E7EB;
        border-radius: 12px;
        padding: 1rem;
        font-size: 1rem;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
        resize: vertical;
    }

    .review-textarea:focus {
        background: white;
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(45, 106, 79, 0.1);
        outline: none;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="review-container">
    <a href="<?= site_url('buyer/transactions/detail/'.$id_transaction) ?>" style="color:var(--text-secondary); text-decoration:none; display:inline-block; margin-bottom:1.5rem; font-weight:500;">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Detail Pesanan
    </a>

    <div class="review-card">
        <div style="text-align: center; margin-bottom: 2rem;">
            <div style="font-size: 3rem; color: var(--warning); margin-bottom: 0.5rem;">
                <i class="bi bi-star-fill" style="filter: drop-shadow(0 4px 6px rgba(245, 158, 11, 0.3));"></i>
            </div>
            <h2 style="font-family:'Plus Jakarta Sans', serif; font-weight: 800; font-size: 1.75rem; color: var(--primary-dark);">Beri Ulasan Produk</h2>
            <p style="color: var(--text-muted); font-size: 0.95rem;">Bagaimana pengalaman Anda menggunakan produk ini?</p>
        </div>

        <div class="product-preview">
            <?php 
                $imgSrc = (isset($product['gambar']) && $product['gambar']) ? base_url('uploads/products/'.$product['gambar']) : 'https://placehold.co/100x100/e9ecef/a3a3a3';
            ?>
            <img src="<?= $imgSrc ?>" alt="<?= esc($product['nama_product']) ?>" class="product-img">
            <div>
                <h5 style="margin:0 0 0.25rem 0; font-weight:700; color:var(--text-primary); font-size:1.05rem;"><?= esc($product['nama_product']) ?></h5>
                <span style="font-size:0.85rem; color:var(--text-muted); background:white; padding:0.2rem 0.5rem; border-radius:4px; border:1px solid var(--border);">Trx: #<?= $id_transaction ?></span>
            </div>
        </div>

        <form action="<?= site_url('buyer/reviews/store') ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="id_transaction" value="<?= $id_transaction ?>">
            <input type="hidden" name="id_product" value="<?= $id_product ?>">
            
            <div style="text-align:center;">
                <label style="font-weight:600; font-size:1.1rem; color:var(--text-secondary); margin-bottom:0.5rem; display:block;">Nilai Kualitas Produk</label>
                
                <!-- Notice: Values are 5 to 1 for CSS row-reverse trick to work -->
                <div class="star-rating">
                    <input type="radio" id="star5" name="rating" value="5" required>
                    <label for="star5"><i class="bi bi-star-fill"></i></label>
                    
                    <input type="radio" id="star4" name="rating" value="4">
                    <label for="star4"><i class="bi bi-star-fill"></i></label>
                    
                    <input type="radio" id="star3" name="rating" value="3">
                    <label for="star3"><i class="bi bi-star-fill"></i></label>
                    
                    <input type="radio" id="star2" name="rating" value="2">
                    <label for="star2"><i class="bi bi-star-fill"></i></label>
                    
                    <input type="radio" id="star1" name="rating" value="1">
                    <label for="star1"><i class="bi bi-star-fill"></i></label>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label" style="font-weight:600; color:var(--text-secondary); margin-bottom:0.75rem;">Ceritakan Pengalaman Anda (Opsional)</label>
                <textarea name="komentar" class="form-control review-textarea" rows="4" placeholder="Misalnya: Barang sangat bagus, pengiriman cepat, dan penjual ramah..."><?= old('komentar') ?></textarea>
            </div>

            <button type="submit" class="btn-pasar btn-pasar-primary w-100 py-3" style="font-size:1.1rem; border-radius:12px; font-weight:700; box-shadow: 0 4px 15px rgba(45, 106, 79, 0.3);">
                Kirim Ulasan Sekarang
            </button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
