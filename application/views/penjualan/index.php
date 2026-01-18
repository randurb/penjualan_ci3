<!-- Content Header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Penjualan</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="<?php echo base_url('welcome/dashboard'); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">Penjualan</li>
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
                <h3 class="card-title">Daftar Penjualan</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-primary btn-sm" onclick="showModalCreate()">
                        <i class="fas fa-plus"></i> Tambah Penjualan
                    </button>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No. Invoice</th>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            <th>Total Item</th>
                            <th>Total</th>
                            <th>Pembayaran</th>
                            <th>Status</th>
                            <th width="80">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="salesList">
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
                <h5 class="modal-title">Tambah Penjualan</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Pelanggan <span class="text-danger">*</span></label>
                            <select id="customer_id" class="form-control" required>
                                <option value="">-- Pilih Pelanggan --</option>
                                <?php foreach ($customers as $c): ?>
                                <option value="<?php echo $c->id; ?>"><?php echo $c->name; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Metode Pembayaran</label>
                            <select id="payment_method" class="form-control">
                                <option value="cash">Cash</option>
                                <option value="bank_transfer">Bank Transfer</option>
                                <option value="credit">Credit</option>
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
                                                data-price="<?php echo $p->price; ?>"
                                                data-stock="<?php echo $p->stock; ?>">
                                                <?php echo $p->code; ?> - <?php echo $p->name; ?> (<?php echo $p->stock; ?>)
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="number" id="item_price" class="form-control form-control-sm" placeholder="Harga" readonly>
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
                <button type="button" class="btn btn-primary" onclick="saveSale()" id="btnSaveSale" disabled>
                    <i class="fas fa-save"></i> Simpan Penjualan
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
                <h5 class="modal-title">Detail Penjualan</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" id="viewContent">
                Loading...
            </div>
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
    loadSales();
    
    $('#product_select').change(function() {
        var opt = $(this).find(':selected');
        $('#item_price').val(opt.data('price') || '');
        $('#item_qty').val(1).attr('max', opt.data('stock') || 0);
    });
});

function loadSales() {
    $.get(baseUrl + 'penjualan/get_all', function(res) {
        var html = '';
        if (res.data.length > 0) {
            $.each(res.data, function(i, s) {
                var statusBadge = s.status == 'completed' ? 'success' : (s.status == 'draft' ? 'warning' : 'danger');
                html += '<tr>';
                html += '<td>' + s.invoice_number + '</td>';
                html += '<td>' + s.sale_date + '</td>';
                html += '<td>' + (s.customer_name || 'Walk-in') + '</td>';
                html += '<td>' + s.total_items + '</td>';
                html += '<td>Rp ' + numberFormat(s.total_amount) + '</td>';
                html += '<td>' + s.payment_method.replace('_', ' ') + '</td>';
                html += '<td><span class="badge badge-' + statusBadge + '">' + s.status + '</span></td>';
                html += '<td><button class="btn btn-info btn-xs" onclick="viewSale(' + s.id + ')"><i class="fas fa-eye"></i></button></td>';
                html += '</tr>';
            });
        } else {
            html = '<tr><td colspan="8" class="text-center">Tidak ada data</td></tr>';
        }
        $('#salesList').html(html);
    }, 'json');
}

function showModalCreate() {
    items = [];
    itemIndex = 0;
    $('#customer_id').val('');
    $('#payment_method').val('cash');
    $('#notes').val('');
    $('#product_select').val('');
    $('#item_price').val('');
    $('#item_qty').val(1);
    renderItems();
    $('#modalCreate').modal('show');
}

function addItem() {
    var sel = $('#product_select');
    var opt = sel.find(':selected');
    
    if (!sel.val()) { alert('Pilih produk!'); return; }
    
    var qty = parseInt($('#item_qty').val());
    var stock = parseInt(opt.data('stock'));
    
    if (qty <= 0) { alert('Qty harus > 0!'); return; }
    if (qty > stock) { alert('Stok tidak cukup! Tersedia: ' + stock); return; }
    
    var existing = items.findIndex(x => x.product_id == sel.val());
    if (existing >= 0) {
        items[existing].qty += qty;
        items[existing].subtotal = items[existing].qty * items[existing].price;
    } else {
        items.push({
            idx: itemIndex++,
            product_id: sel.val(),
            product_name: opt.data('name'),
            price: parseFloat(opt.data('price')),
            qty: qty,
            subtotal: parseFloat(opt.data('price')) * qty
        });
    }
    
    sel.val('');
    $('#item_price').val('');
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
            html += '<td>Rp ' + numberFormat(item.price) + '</td>';
            html += '<td>' + item.qty + '</td>';
            html += '<td>Rp ' + numberFormat(item.subtotal) + '</td>';
            html += '<td><button type="button" class="btn btn-danger btn-xs" onclick="removeItem(' + item.idx + ')"><i class="fas fa-times"></i></button></td>';
            html += '</tr>';
        });
        $('#btnSaveSale').prop('disabled', false);
    } else {
        html = '<tr><td colspan="5" class="text-center text-muted">Belum ada item</td></tr>';
        $('#btnSaveSale').prop('disabled', true);
    }
    
    $('#itemList').html(html);
    $('#grandTotal').text('Rp ' + numberFormat(total));
}

function saveSale() {
    if (!$('#customer_id').val()) { alert('Pilih pelanggan!'); return; }
    if (items.length == 0) { alert('Tambahkan item!'); return; }
    
    $.ajax({
        url: baseUrl + 'penjualan/store',
        type: 'POST',
        data: {
            customer_id: $('#customer_id').val(),
            payment_method: $('#payment_method').val(),
            notes: $('#notes').val(),
            items: JSON.stringify(items)
        },
        dataType: 'json',
        success: function(res) {
            if (res.success) {
                $('#modalCreate').modal('hide');
                showAlert('success', res.message);
                loadSales();
            } else {
                showAlert('danger', res.message);
            }
        }
    });
}

function viewSale(id) {
    $('#viewContent').html('Loading...');
    $('#modalView').modal('show');
    
    $.get(baseUrl + 'penjualan/get/' + id, function(res) {
        if (res.success) {
            var s = res.data;
            var html = '<div class="row mb-3">';
            html += '<div class="col-md-6"><strong>Invoice:</strong> ' + s.invoice_number + '</div>';
            html += '<div class="col-md-6"><strong>Tanggal:</strong> ' + s.sale_date + '</div>';
            html += '<div class="col-md-6"><strong>Pelanggan:</strong> ' + (s.customer_name || '-') + '</div>';
            html += '<div class="col-md-6"><strong>Pembayaran:</strong> ' + s.payment_method + '</div>';
            html += '</div>';
            
            html += '<table class="table table-bordered table-sm">';
            html += '<thead><tr><th>Produk</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr></thead><tbody>';
            
            if (res.items.length > 0) {
                res.items.forEach(function(item) {
                    html += '<tr>';
                    html += '<td>' + item.product_name + '</td>';
                    html += '<td>Rp ' + numberFormat(item.unit_price) + '</td>';
                    html += '<td>' + item.quantity + '</td>';
                    html += '<td>Rp ' + numberFormat(item.subtotal) + '</td>';
                    html += '</tr>';
                });
            }
            
            html += '</tbody><tfoot><tr class="font-weight-bold"><td colspan="3" class="text-right">TOTAL:</td>';
            html += '<td>Rp ' + numberFormat(s.total_amount) + '</td></tr></tfoot></table>';
            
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
