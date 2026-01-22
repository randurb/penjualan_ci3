<!-- Content Header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Manage User Templates</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="<?php echo site_url('welcome/dashboard'); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">Admin Templates</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <div id="alertContainer"></div>
        
        <div class="row">
            <div class="col-md-4">
                <!-- Add Template Card -->
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Tambah Template Baru</h3>
                    </div>
                    <div class="card-body">
                        <form id="formAddTemplate">
                            <div class="form-group">
                                <label>Template ID *</label>
                                <input type="text" name="id" class="form-control" placeholder="Contoh: UI_001" required>
                                <small class="form-text text-muted">ID harus unik</small>
                            </div>
                            <div class="form-group">
                                <label>Kategori/Section *</label>
                                <select name="section" class="form-control" required>
                                    <option value="">-- Pilih atau Buat Baru --</option>
                                    <option value="interface">Interface</option>
                                    <option value="notifications">Notifications</option>
                                    <option value="dashboard">Dashboard</option>
                                    <option value="security">Security</option>
                                    <option value="reports">Reports</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Deskripsi *</label>
                                <input type="text" name="description" class="form-control" placeholder="Deskripsi template" required>
                            </div>
                            <div class="form-group">
                                <label>Nilai Default *</label>
                                <input type="text" name="default" class="form-control" placeholder="Nilai default" required>
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">
                                <i class="fas fa-plus"></i> Tambah Template
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-8">
                <!-- Templates List -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Daftar Template</h3>
                        <div class="card-tools">
                            <button class="btn btn-info btn-sm" onclick="loadStats()">
                                <i class="fas fa-chart-bar"></i> Lihat Statistik
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th width="120">ID</th>
                                    <th width="120">Kategori</th>
                                    <th>Deskripsi</th>
                                    <th width="150">Default</th>
                                    <th width="100">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="templateList">
                                <?php if (!empty($templates)): ?>
                                    <?php foreach ($templates as $template): ?>
                                    <tr>
                                        <td><strong><?php echo $template->id; ?></strong></td>
                                        <td><span class="badge badge-info"><?php echo $template->section; ?></span></td>
                                        <td><?php echo $template->description; ?></td>
                                        <td><code><?php echo htmlspecialchars($template->default); ?></code></td>
                                        <td>
                                            <button class="btn btn-warning btn-xs" onclick="editTemplate('<?php echo $template->id; ?>')">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-danger btn-xs" onclick="deleteTemplate('<?php echo $template->id; ?>')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="5" class="text-center text-muted">Belum ada template. Silakan tambahkan template terlebih dahulu.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Modal -->
        <div class="modal fade" id="modalStats">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-info">
                        <h5 class="modal-title">Statistik Template Preferences</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-bordered" id="statsTable">
                            <thead>
                                <tr>
                                    <th>ID Template</th>
                                    <th>Kategori</th>
                                    <th>Deskripsi</th>
                                    <th>Users Dikustomisasi</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
var baseUrl = '<?php echo site_url(); ?>';

$(document).ready(function() {
    $('#formAddTemplate').submit(function(e) {
        e.preventDefault();
        addTemplate();
    });
});

function addTemplate() {
    $.ajax({
        url: baseUrl + '/admin_templates/add',
        type: 'POST',
        data: $('#formAddTemplate').serialize(),
        dataType: 'json',
        success: function(res) {
            if (res.success) {
                showAlert('success', res.message);
                $('#formAddTemplate')[0].reset();
                location.reload();
            } else {
                showAlert('danger', res.message);
            }
        }
    });
}

function editTemplate(id) {
    var row = $('strong:contains("' + id + '")').closest('tr');
    var section = row.find('td:eq(1)').text();
    var description = row.find('td:eq(2)').text();
    var defaultValue = row.find('td:eq(3)').text();

    var newDesc = prompt('Deskripsi baru:', description);
    if (newDesc === null) return;

    var newDefault = prompt('Nilai default baru:', defaultValue);
    if (newDefault === null) return;

    $.ajax({
        url: baseUrl + '/admin_templates/update',
        type: 'POST',
        data: {
            id: id,
            description: newDesc,
            default: newDefault
        },
        dataType: 'json',
        success: function(res) {
            if (res.success) {
                showAlert('success', res.message);
                location.reload();
            } else {
                showAlert('danger', res.message);
            }
        }
    });
}

function deleteTemplate(id) {
    if (confirm('Yakin ingin menghapus template ini? Preferensi user akan dihapus juga.')) {
        $.ajax({
            url: baseUrl + '/admin_templates/delete/' + id,
            type: 'POST',
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    showAlert('success', res.message);
                    location.reload();
                } else {
                    showAlert('danger', res.message);
                }
            }
        });
    }
}

function loadStats() {
    $.ajax({
        url: baseUrl + '/admin_templates/preferences_stats',
        type: 'GET',
        dataType: 'json',
        success: function(res) {
            if (res.success) {
                var html = '';
                $.each(res.data, function(i, stat) {
                    html += '<tr>';
                    html += '<td><strong>' + stat.id + '</strong></td>';
                    html += '<td>' + stat.section + '</td>';
                    html += '<td>' + stat.description + '</td>';
                    html += '<td><span class="badge badge-primary">' + stat.users_customized + '</span></td>';
                    html += '</tr>';
                });
                $('#statsTable tbody').html(html);
                $('#modalStats').modal('show');
            }
        }
    });
}

function showAlert(type, message) {
    var html = '<div class="alert alert-' + type + ' alert-dismissible">';
    html += '<button type="button" class="close" data-dismiss="alert">&times;</button>';
    html += message + '</div>';
    $('#alertContainer').html(html);
    setTimeout(function() { $('#alertContainer').fadeOut(function() { $(this).html('').show(); }); }, 4000);
}
</script>
