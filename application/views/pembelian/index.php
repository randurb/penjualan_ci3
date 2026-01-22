<!-- Content Header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Pembelian</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="<?php echo base_url('welcome/dashboard'); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">Pembelian</li>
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
                <h3 class="card-title">Daftar Pembelian</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-primary btn-sm" onclick="showModalCreate()">
                        <i class="fas fa-plus"></i> Tambah Pembelian
                    </button>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No. PO</th>
                            <th>Tanggal</th>
                            <th>Supplier</th>
                            <th>Total Item</th>
                            <th>Total</th>
                            <th>Pembayaran</th>
                            <th>Status</th>
                            <th width="80">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="purchaseList">
                        <tr><td colspan="8" class="text-center">Loading...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<!-- Modal Create -->
<div class="modal fade" id="modalCreate" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title">Tambah Pembelian</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Supplier <span class="text-danger">*</span></label>
                            <select id="supplier_id" class="form-control" required>
                                <option value="">-- Pilih Supplier --</option>
                                <?php foreach ($suppliers as $s): ?>
                                <option value="<?php echo $s->id; ?>"><?php echo $s->name; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Status Pembayaran</label>
                            <select id="payment_status" class="form-control">
                                <option value="unpaid">Belum Dibayar</option>
                                <option value="partial">Dibayar Sebagian</option>
                                <option value="paid">Lunas</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Catatan</label>
                            <textarea id="notes" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="card card-outline card-success mb-3">
                            <div class="card-header py-2">
                                <h6 class="mb-0">Tambah Item</h6>
                            </div>
                            <div class="card-body py-2">
                                <div class="row">
                                    <div class="col-md-5">
                                        <select id="product_select" class="form-control form-control-sm">
                                            <option value="">-- Pilih Produk --</option>
                                            <?php foreach ($products as $p): ?>
                                            <option value="<?php echo $p->id; ?>" 
                                                data-name="<?php echo $p->name; ?>"
                                                data-cost="<?php echo $p->cost; ?>">
                                                <?php echo $p->code; ?> - <?php echo $p->name; ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="number" id="item_cost" class="form-control form-control-sm" placeholder="Harga Beli">
                                    </div>
                                    <div class="col-md-2">
                                        <input type="number" id="item_qty" class="form-control form-control-sm" value="1" min="1" placeholder="Qty">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-success btn-sm btn-block" onclick="addItem()">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <table class="table table-sm table-bordered">
                            <thead class="bg-light">
                                <tr>
                                    <th>Produk</th>
                                    <th width="100">Harga</th>
                                    <th width="60">Qty</th>
                                    <th width="120">Subtotal</th>
                                    <th width="40"></th>
                                </tr>
                            </thead>
                            <tbody id="itemList"></tbody>
                            <tfoot>
                                <tr class="bg-light font-weight-bold">
                                    <td colspan="3" class="text-right">TOTAL:</td>
                                    <td id="grandTotal">Rp 0</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="savePurchase()" id="btnSave" disabled>
                    <i class="fas fa-save"></i> Simpan Pembelian
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal View -->
<div class="modal fade" id="modalView" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h5 class="modal-title">Detail Pembelian</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" id="viewContent">Loading...</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
var baseUrl = '<?php echo site_url(); ?>/';
var items = [];
var itemIndex = 0;

$(document).ready(function() {
    loadPurchases();
    
    $('#product_select').change(function() {
        var opt = $(this).find(':selected');
        $('#item_cost').val(opt.data('cost') || '');
    });
});

function loadPurchases() {
    $.get(baseUrl + 'pembelian/get_all', function(res) {
        var html = '';
        if (res.data.length > 0) {
            $.each(res.data, function(i, p) {
                var payBadge = p.payment_status == 'paid' ? 'success' : (p.payment_status == 'partial' ? 'warning' : 'danger');
                var payText = p.payment_status == 'paid' ? 'Lunas' : (p.payment_status == 'partial' ? 'Dibayar Sebagian' : 'Belum Dibayar');
                var statusBadge = p.status == 'received' ? 'success' : 'info';
                var statusText = p.status == 'received' ? 'Diterima' : 'Pending';
                html += '<tr>';
                html += '<td>' + p.purchase_number + '</td>';
                html += '<td>' + p.purchase_date + '</td>';
                html += '<td>' + (p.supplier_name || '-') + '</td>';
                html += '<td>' + p.total_items + '</td>';
                html += '<td>Rp ' + numberFormat(p.total_amount) + '</td>';
                html += '<td><span class="badge badge-' + payBadge + '">' + payText + '</span></td>';
                html += '<td><span class="badge badge-' + statusBadge + '">' + statusText + '</span></td>';
                html += '<td><button class="btn btn-info btn-xs" onclick="viewPurchase(' + p.id + ')"><i class="fas fa-eye"></i></button></td>';
                html += '</tr>';
            });
        } else {
            html = '<tr><td colspan="8" class="text-center">Tidak ada data</td></tr>';
        }
        $('#purchaseList').html(html);
    }, 'json');
}

function showModalCreate() {
    items = [];
    itemIndex = 0;
    $('#supplier_id').val('');
    $('#payment_status').val('unpaid');
    $('#notes').val('');
    $('#product_select').val('');
    $('#item_cost').val('');
    $('#item_qty').val(1);
    renderItems();
    $('#modalCreate').modal('show');
}

function addItem() {
    var sel = $('#product_select');
    var opt = sel.find(':selected');
    
    if (!sel.val()) { alert('Pilih produk!'); return; }
    
    var cost = parseFloat($('#item_cost').val());
    var qty = parseInt($('#item_qty').val());
    
    if (!cost || cost <= 0) { alert('Masukkan harga beli!'); return; }
    if (qty <= 0) { alert('Qty harus > 0!'); return; }
    
    var existing = items.findIndex(x => x.product_id == sel.val());
    if (existing >= 0) {
        items[existing].qty += qty;
        items[existing].subtotal = items[existing].qty * items[existing].cost;
    } else {
        items.push({
            idx: itemIndex++,
            product_id: sel.val(),
            product_name: opt.data('name'),
            cost: cost,
            qty: qty,
            subtotal: cost * qty
        });
    }
    
    sel.val('');
    $('#item_cost').val('');
    $('#item_qty').val(1);
    renderItems();
}

function removeItem(idx) {
    items = items.filter(x => x.idx != idx);
    renderItems();
}

function renderItems() {
    var html = '';
    var total = 0;
    
    if (items.length > 0) {
        items.forEach(function(item) {
            total += item.subtotal;
            html += '<tr>';
            html += '<td>' + item.product_name + '</td>';
            html += '<td>Rp ' + numberFormat(item.cost) + '</td>';
            html += '<td>' + item.qty + '</td>';
            html += '<td>Rp ' + numberFormat(item.subtotal) + '</td>';
            html += '<td><button type="button" class="btn btn-danger btn-xs" onclick="removeItem(' + item.idx + ')"><i class="fas fa-times"></i></button></td>';
            html += '</tr>';
        });
        $('#btnSave').prop('disabled', false);
    } else {
        html = '<tr><td colspan="5" class="text-center text-muted">Belum ada item</td></tr>';
        $('#btnSave').prop('disabled', true);
    }
    
    $('#itemList').html(html);
    $('#grandTotal').text('Rp ' + numberFormat(total));
}

function savePurchase() {
    if (!$('#supplier_id').val()) { alert('Pilih supplier!'); return; }
    if (items.length == 0) { alert('Tambahkan item!'); return; }
    
    $.ajax({
        url: baseUrl + 'pembelian/store',
        type: 'POST',
        data: {
            supplier_id: $('#supplier_id').val(),
            payment_status: $('#payment_status').val(),
            notes: $('#notes').val(),
            items: JSON.stringify(items)
        },
        dataType: 'json',
        success: function(res) {
            if (res.success) {
                $('#modalCreate').modal('hide');
                showAlert('success', res.message);
                loadPurchases();
            } else {
                showAlert('danger', res.message);
            }
        }
    });
}

function viewPurchase(id) {
    $('#viewContent').html('Loading...');
    $('#modalView').modal('show');
    
    $.get(baseUrl + 'pembelian/get/' + id, function(res) {
        if (res.success) {
            var p = res.data;
            var html = '<div class="row mb-3">';
            html += '<div class="col-md-6"><strong>No. PO:</strong> ' + p.purchase_number + '</div>';
            html += '<div class="col-md-6"><strong>Tanggal:</strong> ' + p.purchase_date + '</div>';
            html += '<div class="col-md-6"><strong>Supplier:</strong> ' + (p.supplier_name || '-') + '</div>';
            html += '<div class="col-md-6"><strong>Status:</strong> ' + p.status + '</div>';
            html += '</div>';
            
            html += '<table class="table table-bordered table-sm">';
            html += '<thead><tr><th>Produk</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr></thead><tbody>';
            
            if (res.items.length > 0) {
                res.items.forEach(function(item) {
                    html += '<tr>';
                    html += '<td>' + item.product_name + '</td>';
                    html += '<td>Rp ' + numberFormat(item.unit_cost) + '</td>';
                    html += '<td>' + item.quantity + '</td>';
                    html += '<td>Rp ' + numberFormat(item.subtotal) + '</td>';
                    html += '</tr>';
                });
            }
            
            html += '</tbody><tfoot><tr class="font-weight-bold"><td colspan="3" class="text-right">TOTAL:</td>';
            html += '<td>Rp ' + numberFormat(p.total_amount) + '</td></tr></tfoot></table>';
            
            $('#viewContent').html(html);
        }
    }, 'json');
}

function showAlert(type, msg) {
    $('#alertContainer').html('<div class="alert alert-' + type + ' alert-dismissible"><button type="button" class="close" data-dismiss="alert">&times;</button>' + msg + '</div>');
    setTimeout(function() { $('#alertContainer').html(''); }, 3000);
}

function numberFormat(num) {
    return parseFloat(num).toLocaleString('id-ID');
}
</script>
