<!-- Content Header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Detail Penjualan</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="<?php echo base_url('penjualan'); ?>">Penjualan</a></li>
                    <li class="breadcrumb-item active">Detail</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Invoice: <?php echo $sale->invoice_number; ?></h3>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <p><strong>Pelanggan:</strong> <?php echo $sale->customer_name ?? 'Walk-in'; ?></p>
                        <p><strong>Tanggal:</strong> <?php echo date('d/m/Y', strtotime($sale->sale_date)); ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Status:</strong> 
                            <span class="badge badge-<?php echo $sale->status == 'completed' ? 'success' : 'warning'; ?>">
                                <?php echo ucfirst($sale->status); ?>
                            </span>
                        </p>
                        <p><strong>Pembayaran:</strong> <?php echo ucfirst(str_replace('_', ' ', $sale->payment_method)); ?></p>
                    </div>
                </div>
                
                <table class="table table-bordered">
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
                        <?php if (!empty($items)): ?>
                            <?php foreach ($items as $item): ?>
                            <tr>
                                <td><?php echo $item->product_code; ?></td>
                                <td><?php echo $item->product_name; ?></td>
                                <td><?php echo $item->quantity; ?></td>
                                <td>Rp <?php echo number_format($item->unit_price, 0, ',', '.'); ?></td>
                                <td>Rp <?php echo number_format($item->subtotal, 0, ',', '.'); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="text-center">Tidak ada item</td></tr>
                        <?php endif; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-right">Total:</th>
                            <th>Rp <?php echo number_format($sale->total_amount, 0, ',', '.'); ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <div class="card-footer">
                <a href="<?php echo base_url('penjualan'); ?>" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</section>
