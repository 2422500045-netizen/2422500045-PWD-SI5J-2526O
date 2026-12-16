<style>
    @media print {
        .no-print, .main-sidebar, .main-header, .main-footer, .content-header { display: none !important; }
        .content-wrapper { margin-left: 0 !important; min-height: 0 !important; }
        .card { border: 0 !important; box-shadow: none !important; }
    }
</style>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1>Surat Jalan Pengiriman</h1></div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">Surat Jalan Pesanan #<?= htmlspecialchars((string) ($pesanan['id_pesanan'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></h3>
                </div>
                <div class="card-body">
                    <p><strong>Tanggal Pesanan:</strong> <?= htmlspecialchars((string) ($pesanan['tanggal_pesanan'] ?? '-'), ENT_QUOTES, 'UTF-8'); ?></p>
                    <p><strong>Pelanggan:</strong> <?= htmlspecialchars((string) ($pesanan['nama_pelanggan'] ?? '-'), ENT_QUOTES, 'UTF-8'); ?></p>
                    <p><strong>Alamat:</strong> <?= htmlspecialchars((string) ($pesanan['alamat'] ?? '-'), ENT_QUOTES, 'UTF-8') . ', ' . htmlspecialchars((string) ($pesanan['kota'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></p>
                    <p><strong>Tanggal Kirim:</strong> <?= htmlspecialchars((string) ($pengiriman['tanggal_kirim'] ?? '-'), ENT_QUOTES, 'UTF-8'); ?></p>
                    <p><strong>Ekspedisi:</strong> <?= htmlspecialchars((string) ($pengiriman['ekspedisi'] ?? '-'), ENT_QUOTES, 'UTF-8'); ?></p>
                    <p><strong>No. Resi:</strong> <?= htmlspecialchars((string) ($pengiriman['no_resi'] ?? '-'), ENT_QUOTES, 'UTF-8'); ?></p>

                    <hr>
                    <h5>Daftar Produk</h5>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th style="width: 70px;">No.</th>
                                <th>Produk</th>
                                <th style="width: 130px;">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($items)) : ?>
                                <?php $no = 1; ?>
                                <?php foreach ($items as $item) : ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><?= htmlspecialchars((string) ($item['nama_produk'] ?? '-'), ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?= (int) ($item['jumlah'] ?? 0); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <tr><td colspan="3" class="text-center">Tidak ada detail produk.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>

                    <div class="row mt-5">
                        <div class="col-6"></div>
                        <div class="col-6 text-center">
                            <p>Penerima,</p>
                            <br><br><br>
                            <p>(................................)</p>
                        </div>
                    </div>
                </div>
                <div class="card-footer no-print">
                    <a href="<?= base_url('admin/pesanan'); ?>" class="btn btn-secondary">Kembali</a>
                    <button type="button" onclick="window.print()" class="btn btn-success">Cetak</button>
                </div>
            </div>
        </div>
    </section>
</div>
