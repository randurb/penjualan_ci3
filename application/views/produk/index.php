<!-- Content Header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Produk</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="<?php echo site_url('welcome/dashboard'); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">Produk</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <div id="alertContainer"></div>
        
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar Produk</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-primary btn-sm" onclick="showModal()">
                        <i class="fas fa-plus"></i> Tambah Produk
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
                            <th width="80">Status</th>
                            <th width="100">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="productList">
                        <tr><td colspan="7" class="text-center">Loading...</td></tr>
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

<script>
var baseUrl = '<?php echo site_url(); ?>';

$(document).ready(function() {
    loadProducts();
});

function loadProducts() {
    $.ajax({
        url: baseUrl + '/produk/get_all',
        type: 'GET',
        dataType: 'json',
        success: function(res) {
            var html = '';
            if (res.data && res.data.length > 0) {
                $.each(res.data, function(i, p) {
                    var statusBadge = p.status == 'active' ? 
                        '<span class="badge badge-success">Active</span>' : 
                        '<span class="badge badge-secondary">Inactive</span>';
                    html += '<tr>';
                    html += '<td>' + p.code + '</td>';
                    html += '<td>' + p.name + '</td>';
                    html += '<td>' + (p.category_name || '-') + '</td>';
                    html += '<td>Rp ' + numberFormat(p.price) + '</td>';
                    html += '<td>' + p.stock + '</td>';
                    html += '<td>' + statusBadge + '</td>';
                    html += '<td>';
                    html += '<button class="btn btn-warning btn-xs mr-1" onclick="editProduct(' + p.id + ')"><i class="fas fa-edit"></i></button>';
                    html += '<button class="btn btn-danger btn-xs" onclick="deleteProduct(' + p.id + ')"><i class="fas fa-trash"></i></button>';
                    html += '</td>';
                    html += '</tr>';
                });
            } else {
                html = '<tr><td colspan="7" class="text-center">Tidak ada data</td></tr>';
            }
            $('#productList').html(html);
        },
        error: function() {
            $('#productList').html('<tr><td colspan="7" class="text-center text-danger">Gagal memuat data</td></tr>');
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
