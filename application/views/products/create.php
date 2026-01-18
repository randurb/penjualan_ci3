<!-- Content Header -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Tambah Produk</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="<?php echo base_url('products'); ?>">Produk</a></li>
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
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header with-border">
                        <h3 class="card-title">Form Tambah Produk</h3>
                    </div>
                    <form action="<?php echo base_url('products/store'); ?>" method="POST" class="form-horizontal">
                        <div class="card-body">
                            <?php if (validation_errors()) : ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <?php echo validation_errors(); ?>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            <?php endif; ?>

                            <div class="form-group">
                                <label for="category_id">Kategori <span class="text-danger">*</span></label>
                                <select class="form-control" id="category_id" name="category_id" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    <?php foreach ($categories as $cat) : ?>
                                    <option value="<?php echo $cat->id; ?>"><?php echo htmlspecialchars($cat->name); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="code">Kode Produk <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="code" name="code" value="<?php echo $next_code; ?>" readonly>
                                <small class="form-text text-muted">Kode otomatis</small>
                            </div>

                            <div class="form-group">
                                <label for="name">Nama Produk <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name" value="<?php echo set_value('name'); ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="description">Deskripsi</label>
                                <textarea class="form-control" id="description" name="description" rows="3"><?php echo set_value('description'); ?></textarea>
                            </div>

                            <div class="form-group">
                                <label for="price">Harga Jual <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="price" name="price" step="0.01" value="<?php echo set_value('price'); ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="cost">Harga Pokok</label>
                                <input type="number" class="form-control" id="cost" name="cost" step="0.01" value="<?php echo set_value('cost'); ?>">
                            </div>

                            <div class="form-group">
                                <label for="stock">Stok <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="stock" name="stock" value="<?php echo set_value('stock'); ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="min_stock">Stok Minimum</label>
                                <input type="number" class="form-control" id="min_stock" name="min_stock" value="<?php echo set_value('min_stock', 5); ?>">
                            </div>

                            <div class="form-group">
                                <label for="status">Status</label>
                                <select class="form-control" id="status" name="status">
                                    <option value="active">Aktif</option>
                                    <option value="inactive">Nonaktif</option>
                                </select>
                            </div>
                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan
                            </button>
                            <a href="<?php echo base_url('products'); ?>" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
