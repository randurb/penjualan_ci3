<!-- Content Header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Persediaan</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="<?php echo base_url('welcome/dashboard'); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">Persediaan</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <div id="alertContainer"></div>
        
        <!-- Summary Cards -->
        <div class="row" id="summaryCards">
            <div class="col-md-3 col-sm-6">
                <div class="info-box bg-info">
                    <span class="info-box-icon"><i class="fas fa-boxes"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Produk</span>
                        <span class="info-box-number" id="totalProducts">0</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="info-box bg-success">
                    <span class="info-box-icon"><i class="fas fa-check"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Stok Normal</span>
                        <span class="info-box-number" id="normalStock">0</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="info-box bg-warning">
                    <span class="info-box-icon"><i class="fas fa-exclamation-triangle"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Stok Rendah</span>
                        <span class="info-box-number" id="lowStock">0</span>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="info-box bg-danger">
                    <span class="info-box-icon"><i class="fas fa-times"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Stok Habis</span>
                        <span class="info-box-number" id="outStock">0</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Data Persediaan / Stok</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-warning btn-sm" onclick="showAdjustModal()">
                        <i class="fas fa-edit"></i> Penyesuaian Stok
                    </button>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th width="100">Stok</th>
                            <th width="100">Min Stok</th>
                            <th width="100">Status</th>
                            <th width="80">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="inventoryList">
                        <tr><td colspan="7" class="text-center">Loading...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<!-- Modal Adjust Stock -->
<div class="modal fade" id="modalAdjust" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">Penyesuaian Stok</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <form id="formAdjust">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Produk <span class="text-danger">*</span></label>
                        <select name="product_id" id="product_id" class="form-control" required>
                            <option value="">-- Pilih Produk --</option>
                            <?php foreach ($products as $p): ?>
                            <option value="<?php echo $p->id; ?>" data-stock="<?php echo $p->stock; ?>">
                                <?php echo $p->code; ?> - <?php echo $p->name; ?> (Stok: <?php echo $p->stock; ?>)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Stok Saat Ini</label>
                        <input type="number" id="current_stock" class="form-control" readonly>
                    </div>
                    <div class="form-group">
                        <label>Tipe Penyesuaian <span class="text-danger">*</span></label>
                        <select name="type" id="adjust_type" class="form-control" required>
                            <option value="increase">Tambah Stok (+)</option>
                            <option value="decrease">Kurangi Stok (-)</option>
                            <option value="set">Set Stok Baru</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Jumlah <span class="text-danger">*</span></label>
                        <input type="number" name="quantity" id="quantity" class="form-control" required min="0">
                    </div>
                    <div class="form-group">
                        <label>Alasan</label>
                        <textarea name="reason" id="reason" class="form-control" rows="2" placeholder="Contoh: Koreksi stok fisik, barang rusak, dll"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Simpan Penyesuaian</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
var baseUrl = '<?php echo site_url(); ?>/';

$(document).ready(function() {
    loadInventory();
    
    $('#product_id').change(function() {
        var stock = $(this).find(':selected').data('stock') || 0;
        $('#current_stock').val(stock);
    });
});

function loadInventory() {
    $.get(baseUrl + 'persediaan/get_all', function(res) {
        var html = '';
        var total = 0, normal = 0, low = 0, out = 0;
        
        if (res.data.length > 0) {
            $.each(res.data, function(i, p) {
                total++;
                var statusBadge, statusText;
                
                if (p.stock <= 0) {
                    statusBadge = 'danger';
                    statusText = 'Habis';
                    out++;
                } else if (p.stock <= p.min_stock) {
                    statusBadge = 'warning';
                    statusText = 'Rendah';
                    low++;
                } else {
                    statusBadge = 'success';
                    statusText = 'Normal';
                    normal++;
                }
                
                html += '<tr>';
                html += '<td>' + p.code + '</td>';
                html += '<td>' + p.name + '</td>';
                html += '<td>' + (p.category_name || '-') + '</td>';
                html += '<td class="text-center"><strong>' + p.stock + '</strong></td>';
                html += '<td class="text-center">' + p.min_stock + '</td>';
                html += '<td><span class="badge badge-' + statusBadge + '">' + statusText + '</span></td>';
                html += '<td><button class="btn btn-warning btn-xs" onclick="adjustStock(' + p.id + ', \'' + p.name + '\', ' + p.stock + ')"><i class="fas fa-edit"></i></button></td>';
                html += '</tr>';
            });
        } else {
            html = '<tr><td colspan="7" class="text-center">Tidak ada data</td></tr>';
        }
        
        $('#inventoryList').html(html);
        $('#totalProducts').text(total);
        $('#normalStock').text(normal);
        $('#lowStock').text(low);
        $('#outStock').text(out);
    }, 'json');
}

function showAdjustModal() {
    $('#formAdjust')[0].reset();
    $('#current_stock').val('');
    $('#modalAdjust').modal('show');
}

function adjustStock(id, name, stock) {
    $('#product_id').val(id);
    $('#current_stock').val(stock);
    $('#quantity').val('');
    $('#reason').val('');
    $('#modalAdjust').modal('show');
}

$('#formAdjust').submit(function(e) {
    e.preventDefault();
    
    $.ajax({
        url: baseUrl + 'persediaan/adjust',
        type: 'POST',
        data: $(this).serialize(),
        dataType: 'json',
        success: function(res) {
            if (res.success) {
                $('#modalAdjust').modal('hide');
                showAlert('success', res.message);
                loadInventory();
                // Refresh product dropdown
                location.reload();
            } else {
                showAlert('danger', res.message);
            }
        }
    });
});

function showAlert(type, msg) {
    $('#alertContainer').html('<div class="alert alert-' + type + ' alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button>' + msg + '</div>');
    setTimeout(function() { $('#alertContainer').html(''); }, 3000);
}
</script>
