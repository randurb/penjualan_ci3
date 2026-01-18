<!-- Content Header -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Tambah Penjualan</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="<?php echo base_url('sales'); ?>">Penjualan</a></li>
                    <li class="breadcrumb-item active">Tambah</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Main content -->
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header with-border">
                        <h3 class="card-title">Form Tambah Penjualan</h3>
                    </div>
                    <form action="<?php echo base_url('sales/store'); ?>" method="POST" id="formSales">
                        <div class="card-body">
                            <?php if (validation_errors()) : ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <?php echo validation_errors(); ?>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            <?php endif; ?>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="invoice_number">No Invoice <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="invoice_number" name="invoice_number" value="<?php echo $next_invoice; ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="sale_date">Tanggal Penjualan <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" id="sale_date" name="sale_date" value="<?php echo date('Y-m-d'); ?>" required>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="customer_id">Pelanggan</label>
                                <select class="form-control" id="customer_id" name="customer_id">
                                    <option value="">-- Pilih Pelanggan (Opsional) --</option>
                                    <?php foreach ($customers as $customer) : ?>
                                    <option value="<?php echo $customer->id; ?>"><?php echo htmlspecialchars($customer->name); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <hr>

                            <div class="form-group">
                                <label for="product_id">Produk <span class="text-danger">*</span></label>
                                <select class="form-control" id="product_id" required>
                                    <option value="">-- Pilih Produk --</option>
                                    <?php foreach ($products as $product) : ?>
                                    <option value="<?php echo $product->id; ?>" data-price="<?php echo $product->price; ?>" data-name="<?php echo htmlspecialchars($product->name); ?>">
                                        <?php echo htmlspecialchars($product->name); ?> (Rp <?php echo number_format($product->price, 0, ',', '.'); ?>)
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="quantity">Jumlah</label>
                                        <input type="number" class="form-control" id="quantity" value="1" min="1">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="unit_price">Harga Satuan</label>
                                        <input type="number" class="form-control" id="unit_price" readonly>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <button type="button" class="form-control btn btn-success" id="btnAddProduct">
                                            <i class="fas fa-plus"></i> Tambah
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <h5>Produk yang Dipilih:</h5>
                            <div class="table-responsive">
                                <table class="table table-sm table-striped" id="tblProducts">
                                    <thead>
                                        <tr>
                                            <th style="width: 40%">Produk</th>
                                            <th style="width: 15%">Qty</th>
                                            <th style="width: 20%">Harga</th>
                                            <th style="width: 25%">Subtotal</th>
                                            <th style="width: 10%">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbodyProducts">
                                    </tbody>
                                </table>
                            </div>

                            <hr>

                            <div class="row">
                                <div class="col-md-8"></div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Total Amount</label>
                                        <h4><strong id="totalAmount">Rp 0</strong></h4>
                                        <input type="hidden" name="total_amount" id="totalAmountInput" value="0">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="payment_method">Metode Pembayaran</label>
                                <select class="form-control" id="payment_method" name="payment_method">
                                    <option value="cash">Tunai</option>
                                    <option value="credit">Kredit</option>
                                    <option value="bank_transfer">Transfer Bank</option>
                                    <option value="check">Cek</option>
                                </select>
                            </div>
                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary" id="btnSave">
                                <i class="fas fa-save"></i> Simpan
                            </button>
                            <a href="<?php echo base_url('sales'); ?>" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let salesItems = [];

$(document).ready(function() {
    $('#product_id').change(function() {
        let price = $(this).find('option:selected').data('price');
        $('#unit_price').val(price);
    });

    $('#btnAddProduct').click(function() {
        let productId = $('#product_id').val();
        let productName = $('#product_id').find('option:selected').data('name');
        let quantity = parseInt($('#quantity').val());
        let price = parseFloat($('#unit_price').val());

        if (!productId) {
            alert('Silakan pilih produk');
            return;
        }

        if (quantity <= 0) {
            alert('Jumlah harus lebih dari 0');
            return;
        }

        let subtotal = quantity * price;
        let itemIndex = salesItems.length;

        salesItems.push({
            product_id: productId,
            product_name: productName,
            quantity: quantity,
            price: price,
            subtotal: subtotal
        });

        let row = `<tr data-index="${itemIndex}">
            <td>${productName}</td>
            <td>${quantity}</td>
            <td>Rp ${price.toLocaleString('id-ID', {minimumFractionDigits: 0})}</td>
            <td>Rp ${subtotal.toLocaleString('id-ID', {minimumFractionDigits: 0})}</td>
            <td><button type="button" class="btn btn-sm btn-danger btnRemove"><i class="fas fa-trash"></i></button></td>
        </tr>`;

        $('#tbodyProducts').append(row);
        updateTotal();
        resetForm();
    });

    $(document).on('click', '.btnRemove', function() {
        let index = $(this).closest('tr').data('index');
        salesItems.splice(index, 1);
        $(this).closest('tr').remove();
        updateTotal();
    });

    function updateTotal() {
        let total = salesItems.reduce((sum, item) => sum + item.subtotal, 0);
        $('#totalAmount').text('Rp ' + total.toLocaleString('id-ID', {minimumFractionDigits: 0}));
        $('#totalAmountInput').val(total);
    }

    function resetForm() {
        $('#product_id').val('').change();
        $('#quantity').val(1);
        $('#unit_price').val('');
    }

    $('#formSales').submit(function(e) {
        if (salesItems.length === 0) {
            e.preventDefault();
            alert('Silakan tambahkan minimal 1 produk');
        }
    });
});
</script>
