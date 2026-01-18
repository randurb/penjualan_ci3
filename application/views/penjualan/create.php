<!-- Content Header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Tambah Penjualan</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="<?php echo base_url('penjualan'); ?>">Penjualan</a></li>
                    <li class="breadcrumb-item active">Tambah</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <form action="<?php echo base_url('penjualan/create'); ?>" method="post" id="formPenjualan">
            <div class="row">
                <!-- Info Penjualan -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header bg-primary">
                            <h3 class="card-title">Info Penjualan</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label>Pelanggan</label>
                                <select name="customer_id" class="form-control" required>
                                    <option value="">-- Pilih Pelanggan --</option>
                                    <?php foreach ($customers as $c): ?>
                                    <option value="<?php echo $c->id; ?>"><?php echo $c->name; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Metode Pembayaran</label>
                                <select name="payment_method" class="form-control">
                                    <option value="cash">Cash</option>
                                    <option value="bank_transfer">Bank Transfer</option>
                                    <option value="credit">Credit</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Catatan</label>
                                <textarea name="notes" class="form-control" rows="2"></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tambah Item -->
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header bg-success">
                            <h3 class="card-title">Tambah Item</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label>Produk</label>
                                        <select id="product_select" class="form-control">
                                            <option value="">-- Pilih Produk --</option>
                                            <?php foreach ($products as $p): ?>
                                            <option value="<?php echo $p->id; ?>" 
                                                data-name="<?php echo $p->name; ?>"
                                                data-price="<?php echo $p->price; ?>"
                                                data-stock="<?php echo $p->stock; ?>">
                                                <?php echo $p->code; ?> - <?php echo $p->name; ?> (Stok: <?php echo $p->stock; ?>)
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Harga</label>
                                        <input type="number" id="item_price" class="form-control" readonly>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Qty</label>
                                        <input type="number" id="item_qty" class="form-control" value="1" min="1">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <button type="button" id="btnAddItem" class="btn btn-success btn-block">
                                            <i class="fas fa-plus"></i> Tambah
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Daftar Item -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Daftar Item</h3>
                        </div>
                        <div class="card-body p-0">
                            <table class="table table-striped" id="tableItems">
                                <thead>
                                    <tr>
                                        <th>Produk</th>
                                        <th width="120">Harga</th>
                                        <th width="80">Qty</th>
                                        <th width="140">Subtotal</th>
                                        <th width="50">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr id="emptyRow">
                                        <td colspan="5" class="text-center text-muted">Belum ada item</td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr class="bg-light">
                                        <th colspan="3" class="text-right">Total:</th>
                                        <th id="grandTotal">Rp 0</th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <div class="card-footer">
                            <input type="hidden" name="items" id="itemsData">
                            <input type="hidden" name="total_amount" id="totalAmount" value="0">
                            <button type="submit" class="btn btn-primary" id="btnSubmit" disabled>
                                <i class="fas fa-save"></i> Simpan Penjualan
                            </button>
                            <a href="<?php echo base_url('penjualan'); ?>" class="btn btn-secondary">Batal</a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<script>
var items = [];
var itemIndex = 0;

document.getElementById('product_select').addEventListener('change', function() {
    var selected = this.options[this.selectedIndex];
    var price = selected.dataset.price || 0;
    document.getElementById('item_price').value = price;
    document.getElementById('item_qty').value = 1;
    document.getElementById('item_qty').max = selected.dataset.stock || 0;
});

document.getElementById('btnAddItem').addEventListener('click', function() {
    var productSelect = document.getElementById('product_select');
    var selected = productSelect.options[productSelect.selectedIndex];
    
    if (!productSelect.value) {
        alert('Pilih produk terlebih dahulu!');
        return;
    }
    
    var productId = productSelect.value;
    var productName = selected.dataset.name;
    var price = parseFloat(selected.dataset.price);
    var qty = parseInt(document.getElementById('item_qty').value);
    var stock = parseInt(selected.dataset.stock);
    
    if (qty <= 0) {
        alert('Quantity harus lebih dari 0!');
        return;
    }
    
    if (qty > stock) {
        alert('Stok tidak mencukupi! Stok tersedia: ' + stock);
        return;
    }
    
    // Cek apakah produk sudah ada di list
    var existingIndex = items.findIndex(item => item.product_id == productId);
    if (existingIndex >= 0) {
        items[existingIndex].qty += qty;
        items[existingIndex].subtotal = items[existingIndex].qty * items[existingIndex].price;
    } else {
        items.push({
            index: itemIndex++,
            product_id: productId,
            product_name: productName,
            price: price,
            qty: qty,
            subtotal: price * qty
        });
    }
    
    renderItems();
    productSelect.value = '';
    document.getElementById('item_price').value = '';
    document.getElementById('item_qty').value = 1;
});

function removeItem(index) {
    items = items.filter(item => item.index != index);
    renderItems();
}

function renderItems() {
    var tbody = document.querySelector('#tableItems tbody');
    var grandTotal = 0;
    
    if (items.length === 0) {
        tbody.innerHTML = '<tr id="emptyRow"><td colspan="5" class="text-center text-muted">Belum ada item</td></tr>';
        document.getElementById('btnSubmit').disabled = true;
    } else {
        tbody.innerHTML = '';
        items.forEach(function(item) {
            grandTotal += item.subtotal;
            tbody.innerHTML += `
                <tr>
                    <td>${item.product_name}</td>
                    <td>Rp ${numberFormat(item.price)}</td>
                    <td>${item.qty}</td>
                    <td>Rp ${numberFormat(item.subtotal)}</td>
                    <td>
                        <button type="button" class="btn btn-danger btn-xs" onclick="removeItem(${item.index})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
        });
        document.getElementById('btnSubmit').disabled = false;
    }
    
    document.getElementById('grandTotal').textContent = 'Rp ' + numberFormat(grandTotal);
    document.getElementById('totalAmount').value = grandTotal;
    document.getElementById('itemsData').value = JSON.stringify(items);
}

function numberFormat(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}
</script>
