<!-- Content Header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Activity Log</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="<?php echo site_url('welcome/dashboard'); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">Activity Log</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <div id="alertContainer"></div>
        
        <!-- Filter Card -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Filter & Pencarian</h3>
            </div>
            <div class="card-body">
                <form id="filterForm" class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Modul</label>
                            <select name="module" id="filter_module" class="form-control">
                                <option value="">-- Semua Modul --</option>
                                <option value="produk">Produk</option>
                                <option value="penjualan">Penjualan</option>
                                <option value="pembelian">Pembelian</option>
                                <option value="persediaan">Persediaan</option>
                                <option value="pelanggan">Pelanggan</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Aksi</label>
                            <select name="action" id="filter_action" class="form-control">
                                <option value="">-- Semua Aksi --</option>
                                <option value="create">Create</option>
                                <option value="read">Read</option>
                                <option value="update">Update</option>
                                <option value="delete">Delete</option>
                                <option value="adjust_stock">Adjust Stock</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Dari Tanggal</label>
                            <input type="date" name="date_from" id="filter_date_from" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Sampai Tanggal</label>
                            <input type="date" name="date_to" id="filter_date_to" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <button type="button" class="btn btn-primary btn-block" onclick="filterActivities()">
                                <i class="fas fa-search"></i> Filter
                            </button>
                        </div>
                    </div>
                    <div class="col-md-12" style="margin-top: 10px;">
                        <a href="<?php echo site_url('activity/export_csv'); ?>" class="btn btn-success btn-sm">
                            <i class="fas fa-download"></i> Export CSV
                        </a>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Activity Table -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar Aktivitas User</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th width="80">ID</th>
                            <th width="150">User</th>
                            <th width="120">Modul</th>
                            <th width="100">Aksi</th>
                            <th>Deskripsi</th>
                            <th width="150">IP Address</th>
                            <th width="180">Waktu</th>
                        </tr>
                    </thead>
                    <tbody id="activityTable">
                        <?php if (!empty($activities)): ?>
                            <?php foreach ($activities as $activity): ?>
                            <tr>
                                <td><?php echo $activity->id; ?></td>
                                <td>
                                    <strong><?php echo $activity->username; ?></strong><br>
                                    <small><?php echo $activity->email; ?></small>
                                </td>
                                <td>
                                    <span class="badge badge-info"><?php echo strtoupper($activity->module); ?></span>
                                </td>
                                <td>
                                    <?php
                                    $action_color = 'secondary';
                                    if ($activity->action == 'create') $action_color = 'success';
                                    elseif ($activity->action == 'update' || $activity->action == 'adjust_stock') $action_color = 'warning';
                                    elseif ($activity->action == 'delete') $action_color = 'danger';
                                    elseif ($activity->action == 'read') $action_color = 'info';
                                    ?>
                                    <span class="badge badge-<?php echo $action_color; ?>"><?php echo strtoupper($activity->action); ?></span>
                                </td>
                                <td>
                                    <?php echo $activity->description; ?>
                                    <?php if ($activity->object_id): ?>
                                    <br><small class="text-muted">Object ID: <?php echo $activity->object_id; ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <code><?php echo $activity->ip_address; ?></code>
                                </td>
                                <td>
                                    <?php echo date('d-m-Y H:i:s', strtotime($activity->created_at)); ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="7" class="text-center text-muted">Tidak ada data aktivitas</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                <nav>
                    <?php echo $pagination; ?>
                </nav>
            </div>
        </div>
    </div>
</section>

<script>
var baseUrl = '<?php echo site_url(); ?>';

function filterActivities() {
    var module = $('#filter_module').val();
    var action = $('#filter_action').val();
    var dateFrom = $('#filter_date_from').val();
    var dateTo = $('#filter_date_to').val();
    
    var params = '';
    if (module) params += '&module=' + module;
    if (action) params += '&action=' + action;
    if (dateFrom) params += '&date_from=' + dateFrom;
    if (dateTo) params += '&date_to=' + dateTo;
    
    window.location.href = baseUrl + '/activity/index?' + params.substring(1);
}
</script>
