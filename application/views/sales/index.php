<!-- Content Header -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Daftar Penjualan</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="<?php echo base_url('welcome/dashboard'); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">Penjualan</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Main content -->
<div class="content">
    <div class="container-fluid">
        <?php if ($this->session->flashdata('success')) : ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> <?php echo $this->session->flashdata('success'); ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <?php endif; ?>

        <div class="row mb-3">
            <div class="col-md-12">
                <a href="<?php echo base_url('sales/create'); ?>" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Penjualan
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header with-border">
                        <h3 class="card-title">Data Penjualan</h3>
                    </div>
                    <div class="card-body table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th style="width: 50px">#</th>
                                    <th>No Invoice</th>
                                    <th>Tanggal</th>
                                    <th>Pelanggan</th>
                                    <th>User</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th style="width: 100px">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($sales)) : ?>
                                    <?php $no = 1; foreach ($sales as $sale) : ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo htmlspecialchars($sale->invoice_number); ?></td>
                                        <td><?php echo date('d-m-Y', strtotime($sale->sale_date)); ?></td>
                                        <td><?php echo htmlspecialchars($sale->customer_name ?? 'Umum'); ?></td>
                                        <td><?php echo htmlspecialchars($sale->username); ?></td>
                                        <td>Rp <?php echo number_format($sale->total_amount, 0, ',', '.'); ?></td>
                                        <td>
                                            <?php if ($sale->status == 'completed') : ?>
                                                <span class="badge badge-success">Selesai</span>
                                            <?php elseif ($sale->status == 'draft') : ?>
                                                <span class="badge badge-info">Draft</span>
                                            <?php else : ?>
                                                <span class="badge badge-danger">Batal</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="<?php echo base_url('sales/view/' . $sale->id); ?>" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?php echo base_url('sales/delete/' . $sale->id); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">Belum ada data penjualan</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
