<style>
    .product-img {
        width: 60px;
        height: auto;
    }

    .qty-control {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .qty-btn {
        width: 30px;
        height: 30px;
        text-align: center;
        padding: 0;
    }
</style>

<div class="container mb-3 mt-4">
    <h2 class="mb-4">Data Pesanan</h2>
    <?php if ($this->session->flashdata('message')): ?>
        <?= $this->session->flashdata('message'); ?>
    <?php endif; ?>

    <?php // pesanan terbaru ditampilkan paling atas, tiap pesanan dipisah berdasarkan id_pesanan ?>
    <?php foreach (array_reverse($pesanan) as $order): ?>
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong>Pesanan #<?= $order['id_pesanan'] ?></strong>
                <small class="text-muted">
                    Tanggal Pesanan: <?= date('d-m-Y H:i', strtotime($order['tanggal_pesanan'])) ?>
                </small>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Produk</th>
                            <th scope="col">Harga</th>
                            <th scope="col">Jumlah</th>
                            <th scope="col">Total</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order['produk'] as $item): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <?php if (!empty($item['gambar'])): ?>
                                            <img src="<?= $item['gambar'] ?>"
                                                alt="<?= htmlspecialchars($item['nama_produk']) ?>" class="me-3 product-img">
                                        <?php endif; ?>
                                        <strong><?= htmlspecialchars($item['nama_produk']) ?></strong>
                                    </div>
                                </td>
                                <td>Rp <?= number_format($item['harga'] ?? 0) ?></td>
                                <td><span><?= $item['jumlah'] ?></span></td>
                                <td>Rp <?= number_format(($item['harga'] ?? 0) * $item['jumlah']) ?></td>
                                <td></td>
                            </tr>
                        <?php endforeach; ?>

                        <tr class="table-light">
                            <td colspan="3" class="text-end"><strong>Total Pesanan #<?= $order['id_pesanan'] ?>:</strong></td>
                            <td><strong>Rp <?= number_format($order['total_pesanan']) ?></strong></td>
                            <td>
                                <?php if (isset($order['status_pembayaran']) && $order['status_pembayaran'] === 'Bayar'): ?>
                                    <button type="button" class="btn btn-secondary btn-sm" disabled>
                                        <i class="fas fa-check-circle"></i> Sudah Bayar
                                    </button>
                                <?php else: ?>
                                    <a href="<?= base_url('pembayaran/' . $order['id_pesanan']) ?>" class="btn btn-success btn-sm">
                                        <i class="fas fa-money-bill-wave"></i> Bayar Pesanan
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endforeach; ?>
</div>