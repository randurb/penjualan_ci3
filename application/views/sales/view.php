<!-- Content Header -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Detail Penjualan</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="<?php echo base_url('sales'); ?>">Penjualan</a></li>
                    <li class="breadcrumb-item active">Detail</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Main content -->
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header with-border">
                        <h3 class="card-title">Informasi Penjualan</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>No Invoice:</strong> <?php echo htmlspecialchars($sale->invoice_number); ?></p>
                                <p><strong>Tanggal:</strong> <?php echo date('d-m-Y', strtotime($sale->sale_date)); ?></p>
                                <p><strong>Pelanggan:</strong> <?php echo htmlspecialchars($sale->customer_name ?? 'Umum'); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>User:</strong> <?php echo htmlspecialchars($sale->username); ?></p>
                                <p><strong>Status:</strong> 
                                    <?php if ($sale->status == 'completed') : ?>
                                        <span class="badge badge-success">Selesai</span>
                                    <?php elseif ($sale->status == 'draft') : ?>
                                        <span class="badge badge-info">Draft</span>
                                    <?php else : ?>
                                        <span class="badge badge-danger">Batal</span>
                                    <?php endif; ?>
                                </p>
                                <p><strong>Metode Pembayaran:</strong> <?php echo ucfirst(str_replace('_', ' ', $sale->payment_method)); ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header with-border">
                        <h3 class="card-title">Detail Produk</h3>
                    </div>
                    <div class="card-body table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Produk</th>
                                    <th>Qty</th>
                                    <th>Harga</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item) : ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($item->code); ?></td>
                                    <td><?php echo htmlspecialchars($item->product_name); ?></td>
                                    <td><?php echo $item->quantity; ?></td>
                                    <td>Rp <?php echo number_format($item->unit_price, 0, ',', '.'); ?></td>
                                    <td>Rp <?php echo number_format($item->subtotal, 0, ',', '.'); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-primary">
                    <div class="card-header with-border">
                        <h3 class="card-title">Ringkasan</h3>
                    </div>
                    <div class="card-body">
                        <p>
                            <strong>Subtotal:</strong><br>
                            Rp <?php echo number_format($sale->subtotal, 0, ',', '.'); ?>
                        </p>
                        <p>
                            <strong>Diskon:</strong><br>
                            Rp <?php echo number_format($sale->discount, 0, ',', '.'); ?>
                        </p>
                        <p>
                            <strong>Pajak:</strong><br>
                            Rp <?php echo number_format($sale->tax, 0, ',', '.'); ?>
                        </p>
                        <hr>
                        <p>
                            <strong><h4>Total:</h4></strong>
                            <h3 class="text-primary">Rp <?php echo number_format($sale->total_amount, 0, ',', '.'); ?></h3>
                        </p>
                    </div>
                </div>

                <a href="<?php echo base_url('sales'); ?>" class="btn btn-secondary btn-block">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>
</div>
