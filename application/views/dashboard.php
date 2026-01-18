<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Dashboard</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </div>
        </div>
    </div>
</div>
<!-- /.content-header -->

<!-- Main content -->
<div class="content">
    <div class="container-fluid">
        <!-- Small boxes (Stat boxes) -->
        <div class="row">
            <div class="col-lg-3 col-6">
                <!-- small box -->
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3><?php echo $total_sales; ?></h3>
                        <p>Total Penjualan</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <a href="<?php echo base_url('penjualan'); ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <!-- small box -->
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3><?php echo $growth_percentage; ?><sup style="font-size: 20px">%</sup></h3>
                        <p>Tingkat Pertumbuhan</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <!-- small box -->
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3><?php echo $total_products; ?></h3>
                        <p>Jumlah Produk</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <a href="<?php echo base_url('produk'); ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <!-- small box -->
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3><?php echo $total_customers; ?></h3>
                        <p>Jumlah Pelanggan</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <a href="<?php echo base_url('customers'); ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
        </div>
        <!-- /.row -->

        <!-- Main row -->
        <div class="row">
            <div class="col-md-8">
                <!-- LINE CHART -->
                <div class="card card-primary">
                    <div class="card-header with-border">
                        <h3 class="card-title"><i class="fas fa-chart-line mr-2"></i>Grafik Penjualan</h3>
                        <div class="card-tools pull-right">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="chart">
                            <canvas id="lineChart" style="height: 300px; min-height: 300px"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <!-- DONUT CHART -->
                <div class="card card-danger">
                    <div class="card-header with-border">
                        <h3 class="card-title"><i class="fas fa-chart-pie mr-2"></i>Distribusi Penjualan</h3>
                        <div class="card-tools pull-right">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="chart">
                            <canvas id="donutChart" style="height: 300px; min-height: 300px"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <!-- TABLE: LATEST ORDERS -->
                <div class="card">
                    <div class="card-header with-border">
                        <h3 class="card-title"><i class="fas fa-list mr-2"></i>Penjualan Terbaru</h3>
                        <div class="card-tools pull-right">
                            <span class="badge badge-primary"><?php echo count($latest_sales); ?> Penjualan</span>
                        </div>
                    </div>
                    <div class="card-body table-responsive p-0">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr style="background-color: #f8f9fa;">
                                    <th style="width: 15%;">ID Penjualan</th>
                                    <th style="width: 25%;">Pelanggan</th>
                                    <th style="width: 20%;">Tanggal</th>
                                    <th style="width: 20%;">Jumlah</th>
                                    <th style="width: 20%;">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($latest_sales)): ?>
                                    <?php foreach ($latest_sales as $sale): ?>
                                        <tr style="border-left: 3px solid #667eea;">
                                            <td><strong>#<?php echo $sale->id; ?></strong></td>
                                            <td>
                                                <i class="fas fa-user-circle mr-2"></i>
                                                <?php echo $sale->customer_name ?? 'N/A'; ?>
                                            </td>
                                            <td>
                                                <i class="fas fa-calendar mr-2"></i>
                                                <?php echo date('d M Y', strtotime($sale->sale_date)); ?>
                                            </td>
                                            <td>
                                                <strong style="color: #667eea;">Rp <?php echo number_format($sale->total_amount, 0, ',', '.'); ?></strong>
                                            </td>
                                            <td>
                                                <?php 
                                                    $status = $sale->status ?? 'completed';
                                                    $badge_class = ($status == 'completed') ? 'badge-success' : (($status == 'pending') ? 'badge-warning' : 'badge-danger');
                                                    $icon = ($status == 'completed') ? 'check-circle' : (($status == 'pending') ? 'clock' : 'times-circle');
                                                ?>
                                                <span class="badge <?php echo $badge_class; ?>">
                                                    <i class="fas fa-<?php echo $icon; ?> mr-1"></i><?php echo ucfirst($status); ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            <i class="fas fa-inbox fa-2x mb-3"></i>
                                            <p>Tidak ada data penjualan</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer">
                        <a href="<?php echo base_url('penjualan'); ?>" class="btn btn-sm btn-primary">
                            <i class="fas fa-eye mr-2"></i>Lihat Semua Penjualan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.content -->
