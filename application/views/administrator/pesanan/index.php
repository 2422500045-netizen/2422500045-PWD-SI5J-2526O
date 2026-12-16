<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1 class="m-0">Daftar Pesanan</h1>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">

                    <?= $this->session->flashdata('message'); ?>

                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Nama</th>
                                <th>Item</th>
                                <th>Total Pesanan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (empty($list_pesanan)) : ?>

                                <tr>
                                    <td colspan="7" class="text-center">
                                        Belum ada data pesanan.
                                    </td>
                                </tr>

                            <?php else : ?>

                                <?php $no = 1; ?>

                                <?php foreach ($list_pesanan as $pesanan) : ?>

                                    <tr>

                                        <td><?= $no++; ?></td>

                                        <td>
                                            <?= htmlspecialchars($pesanan['tanggal_pesanan']); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($pesanan['nama_pelanggan'] ?? '-'); ?>
                                        </td>

                                        <td>
                                            <?php if (!empty($pesanan['items'])) : ?>

                                                <ul class="mb-0 pl-3">
                                                    <?php foreach ($pesanan['items'] as $item) : ?>

                                                        <li>
                                                            <?= htmlspecialchars($item['nama_produk'] ?? '-'); ?>
                                                            - Rp. <?= number_format($item['harga'] ?? 0); ?>
                                                            - Jumlah <?= (int) ($item['jumlah'] ?? 0); ?>
                                                        </li>

                                                    <?php endforeach; ?>
                                                </ul>

                                            <?php else : ?>

                                                <span class="text-muted">
                                                    Tidak ada item.
                                                </span>

                                            <?php endif; ?>
                                        </td>

                                        <td>
                                            Rp. <?= number_format($pesanan['total_pesanan'] ?? 0); ?>
                                        </td>

                                        <!-- Status Pembayaran dan Pengiriman -->
                                        <td>

                                            <?php if (($pesanan['status_pembayaran'] ?? '') === 'Bayar') : ?>

                                                <span class="badge badge-success">
                                                    Bayar
                                                </span>
                                                <br>

                                            <?php else : ?>

                                                <span class="badge badge-warning">
                                                    Menunggu Pembayaran
                                                </span>
                                                <br>

                                            <?php endif; ?>

                                            <?php if (!empty($pesanan['pengiriman'])) : ?>

                                                <span class="badge badge-info">
                                                    Sudah Dikirim
                                                </span>

                                                <br>

                                                <small class="text-muted">
                                                    <?= htmlspecialchars($pesanan['pengiriman']['ekspedisi'] ?? '-'); ?>
                                                    -
                                                    <?= htmlspecialchars($pesanan['pengiriman']['no_resi'] ?? '-'); ?>

                                                    (
                                                    <?= htmlspecialchars($pesanan['pengiriman']['tanggal_kirim'] ?? '-'); ?>
                                                    )
                                                </small>

                                            <?php else : ?>

                                                <span class="badge badge-secondary">
                                                    Belum Dikirim
                                                </span>

                                            <?php endif; ?>

                                        </td>

                                        <!-- Aksi -->
                                        <td>

                                            <a href="<?= base_url('admin/pesanan/cetak/' . $pesanan['id_pesanan']); ?>">
                                                <span class="badge badge-success">
                                                    Cetak Struk
                                                </span>
                                            </a>

                                            <br>

                                            <?php if (($pesanan['status_pembayaran'] ?? '') === 'Bayar') : ?>

                                                <?php if (!empty($pesanan['pengiriman'])) : ?>

                                                    <a href="<?= base_url('admin/pesanan/data-kirim/' . $pesanan['id_pesanan']); ?>">
                                                        <span class="badge badge-secondary">
                                                            Data Kirim
                                                        </span>
                                                    </a>

                                                    <br>

                                                    <a href="<?= base_url('admin/pesanan/cetak-kirim/' . $pesanan['id_pesanan']); ?>">
                                                        <span class="badge badge-warning">
                                                            Cetak Kirim
                                                        </span>
                                                    </a>

                                                    <br>

                                                    <a href="<?= base_url('admin/pesanan/input-kirim/' . $pesanan['id_pesanan']); ?>">
                                                        <span class="badge badge-primary">
                                                            Ubah Pengiriman
                                                        </span>
                                                    </a>

                                                <?php else : ?>

                                                    <a href="<?= base_url('admin/pesanan/input-kirim/' . $pesanan['id_pesanan']); ?>">
                                                        <span class="badge badge-primary">
                                                            Input Pengiriman
                                                        </span>
                                                    </a>

                                                <?php endif; ?>

                                            <?php endif; ?>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php endif; ?>

                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</div>