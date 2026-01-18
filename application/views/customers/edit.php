<!-- Content Header -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Edit Pelanggan</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="<?php echo base_url('customers'); ?>">Pelanggan</a></li>
                    <li class="breadcrumb-item active">Edit</li>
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
                        <h3 class="card-title">Form Edit Pelanggan</h3>
                    </div>
                    <form action="<?php echo base_url('customers/update/' . $customer->id); ?>" method="POST">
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
                                <label for="code">Kode Pelanggan</label>
                                <input type="text" class="form-control" id="code" value="<?php echo htmlspecialchars($customer->code); ?>" readonly>
                            </div>

                            <div class="form-group">
                                <label for="name">Nama Pelanggan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($customer->name); ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($customer->email); ?>">
                            </div>

                            <div class="form-group">
                                <label for="phone">No Telepon <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($customer->phone); ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="address">Alamat</label>
                                <textarea class="form-control" id="address" name="address" rows="3"><?php echo htmlspecialchars($customer->address); ?></textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="city">Kota</label>
                                        <input type="text" class="form-control" id="city" name="city" value="<?php echo htmlspecialchars($customer->city); ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="postal_code">Kode Pos</label>
                                        <input type="text" class="form-control" id="postal_code" name="postal_code" value="<?php echo htmlspecialchars($customer->postal_code); ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="type">Tipe Pelanggan</label>
                                <select class="form-control" id="type" name="type">
                                    <option value="retail" <?php echo ($customer->type == 'retail' ? 'selected' : ''); ?>>Retail</option>
                                    <option value="wholesale" <?php echo ($customer->type == 'wholesale' ? 'selected' : ''); ?>>Grosir</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="status">Status</label>
                                <select class="form-control" id="status" name="status">
                                    <option value="active" <?php echo ($customer->status == 'active' ? 'selected' : ''); ?>>Aktif</option>
                                    <option value="inactive" <?php echo ($customer->status == 'inactive' ? 'selected' : ''); ?>>Nonaktif</option>
                                </select>
                            </div>
                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update
                            </button>
                            <a href="<?php echo base_url('customers'); ?>" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
