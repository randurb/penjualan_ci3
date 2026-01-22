<!-- Content Header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Produk & Persediaan</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="<?php echo site_url('welcome/dashboard'); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">Produk & Persediaan</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <div id="alertContainer"></div>
        
        <!-- Stock Summary Cards -->
        <div class="row" id="summaryCards" style="display:none;">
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
                <h3 class="card-title">Daftar Produk & Stok</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-primary btn-sm mr-2" onclick="showModal()">
                        <i class="fas fa-plus"></i> Tambah Produk
                    </button>
                    <button type="button" class="btn btn-warning btn-sm" onclick="showAdjustModal()">
                        <i class="fas fa-edit"></i> Penyesuaian Stok
                    </button>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped" id="tableProduct">
                    <thead>
                        <tr>
                            <th width="100">Kode</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th width="120">Harga</th>
                            <th width="80">Stok</th>
                            <th width="100">Min Stok</th>
                            <th width="100">Status</th>
                            <th width="120">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="productList">
                        <tr><td colspan="8" class="text-center">Loading...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<!-- Modal Form -->
<div class="modal fade" id="modalForm" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title" id="modalTitle">Tambah Produk</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form id="formProduct">
                <div class="modal-body">
                    <input type="hidden" name="id" id="productId">
                    <div class="form-group">
                        <label>Kategori <span class="text-danger">*</span></label>
                        <select name="category_id" id="category_id" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($categories as $c): ?>
                            <option value="<?php echo $c->id; ?>"><?php echo $c->name; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Nama Produk <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="description" id="description" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Harga Jual <span class="text-danger">*</span></label>
                                <input type="number" name="price" id="price" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Harga Beli</label>
                                <input type="number" name="cost" id="cost" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Stok</label>
                                <input type="number" name="stock" id="stock" class="form-control" value="0">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Min Stok</label>
                                <input type="number" name="min_stock" id="min_stock" class="form-control" value="5">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Status</label>
                                <select name="status" id="status" class="form-control">
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btnSave">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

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
var baseUrl = '<?php echo site_url(); ?>';

$(document).ready(function() {
    loadProducts();
    
    $('#product_id').change(function() {
        var option = $(this).find(':selected');
        var stock = option.data('stock') || 0;
        $('#current_stock').val(stock);
    });
    
    $('#formAdjust').submit(function(e) {
        e.preventDefault();
        $.ajax({
            url: baseUrl + '/produk/adjust',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    $('#modalAdjust').modal('hide');
                    showAlert('success', res.message);
                    loadProducts();
                } else {
                    showAlert('danger', res.message);
                }
            }
        });
    });
});

function loadProducts() {
    $.ajax({
        url: baseUrl + '/produk/get_all',
        type: 'GET',
        dataType: 'json',
        success: function(res) {
            var html = '';
            var total = 0, normal = 0, low = 0, out = 0;
            var productOptions = '<option value="">-- Pilih Produk --</option>';
            
            if (res.data && res.data.length > 0) {
                $.each(res.data, function(i, p) {
                    total++;
                    var statusBadge, statusText;
                    
                    if (p.stock <= 0) {
                        statusBadge = 'danger';
                        statusText = 'Habis';
                        out++;
                    } else if (p.stock < p.min_stock) {
                        statusBadge = 'warning';
                        statusText = 'Rendah';
                        low++;
                    } else {
                        statusBadge = 'success';
                        statusText = 'Normal';
                        normal++;
                    }
                    
                    var productStatusBadge = p.status == 'active' ? 
                        '<span class="badge badge-success">Active</span>' : 
                        '<span class="badge badge-secondary">Inactive</span>';
                    
                    html += '<tr>';
                    html += '<td>' + p.code + '</td>';
                    html += '<td>' + p.name + '</td>';
                    html += '<td>' + (p.category_name || '-') + '</td>';
                    html += '<td>Rp ' + numberFormat(p.price) + '</td>';
                    html += '<td class="text-center"><strong>' + p.stock + '</strong></td>';
                    html += '<td class="text-center">' + p.min_stock + '</td>';
                    html += '<td><span class="badge badge-' + statusBadge + '">' + statusText + '</span></td>';
                    html += '<td>';
                    html += '<button class="btn btn-warning btn-xs mr-1" onclick="editProduct(' + p.id + ')"><i class="fas fa-edit"></i></button>';
                    html += '<button class="btn btn-danger btn-xs" onclick="deleteProduct(' + p.id + ')"><i class="fas fa-trash"></i></button>';
                    html += '</td>';
                    html += '</tr>';
                    
                    productOptions += '<option value="' + p.id + '" data-stock="' + p.stock + '">' + p.code + ' - ' + p.name + ' (Stok: ' + p.stock + ')</option>';
                });
            } else {
                html = '<tr><td colspan="8" class="text-center">Tidak ada data</td></tr>';
            }
            
            $('#productList').html(html);
            $('#product_id').html(productOptions);
            $('#totalProducts').text(total);
            $('#normalStock').text(normal);
            $('#lowStock').text(low);
            $('#outStock').text(out);
            $('#summaryCards').show();
        },
        error: function() {
            $('#productList').html('<tr><td colspan="8" class="text-center text-danger">Gagal memuat data</td></tr>');
        }
    });
}

function showModal(id = null) {
    $('#formProduct')[0].reset();
    $('#productId').val('');
    $('#modalTitle').text('Tambah Produk');
    $('#stock').prop('readonly', false);
    $('#modalForm').modal('show');
}

function showAdjustModal() {
    $('#formAdjust')[0].reset();
    $('#current_stock').val('');
    $('#modalAdjust').modal('show');
}

function editProduct(id) {
    $.ajax({
        url: baseUrl + '/produk/get/' + id,
        type: 'GET',
        dataType: 'json',
        success: function(res) {
            if (res.success) {
                var p = res.data;
                $('#productId').val(p.id);
                $('#category_id').val(p.category_id);
                $('#name').val(p.name);
                $('#description').val(p.description);
                $('#price').val(p.price);
                $('#cost').val(p.cost);
                $('#stock').val(p.stock);
                $('#min_stock').val(p.min_stock);
                $('#status').val(p.status);
                $('#modalTitle').text('Edit Produk');
                // Stock can be edited
                $('#modalForm').modal('show');
            }
        }
    });
}

$('#formProduct').submit(function(e) {
    e.preventDefault();
    var id = $('#productId').val();
    var url = id ? baseUrl + '/produk/update/' + id : baseUrl + '/produk/store';
    
    $.ajax({
        url: url,
        type: 'POST',
        data: $(this).serialize(),
        dataType: 'json',
        success: function(res) {
            if (res.success) {
                $('#modalForm').modal('hide');
                showAlert('success', res.message);
                loadProducts();
            } else {
                showAlert('danger', res.message);
            }
        }
    });
});

function deleteProduct(id) {
    if (confirm('Yakin ingin menghapus produk ini?')) {
        $.ajax({
            url: baseUrl + '/produk/delete/' + id,
            type: 'POST',
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    showAlert('success', res.message);
                } else {
                    showAlert('warning', res.message);
                }
                loadProducts();
            }
        });
    }
}

function showAlert(type, message) {
    var html = '<div class="alert alert-' + type + ' alert-dismissible">';
    html += '<button type="button" class="close" data-dismiss="alert">&times;</button>';
    html += message + '</div>';
    $('#alertContainer').html(html);
    setTimeout(function() { $('#alertContainer').html(''); }, 3000);
}

function numberFormat(num) {
    return parseFloat(num).toLocaleString('id-ID');
}
</script>
