<!-- Content Header -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Pengaturan User</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="<?php echo site_url('welcome/dashboard'); ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">Pengaturan User</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <div id="alertContainer"></div>
        
        <?php if (!empty($preferences_grouped)): ?>
        <div class="row">
            <?php foreach ($preferences_grouped as $section => $preferences): ?>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary">
                        <h3 class="card-title"><?php echo ucfirst(str_replace('_', ' ', $section)); ?></h3>
                    </div>
                    <div class="card-body">
                        <?php foreach ($preferences as $pref): ?>
                        <div class="form-group">
                            <label for="pref_<?php echo $pref->template_id; ?>">
                                <?php echo $pref->description; ?>
                            </label>
                            <input type="text" 
                                id="pref_<?php echo $pref->template_id; ?>" 
                                class="form-control user-preference" 
                                data-template-id="<?php echo $pref->template_id; ?>"
                                data-section="<?php echo $section; ?>"
                                value="<?php echo htmlspecialchars($pref->value); ?>"
                                placeholder="Default: <?php echo htmlspecialchars($pref->default); ?>">
                            <small class="form-text text-muted">
                                Default: <code><?php echo htmlspecialchars($pref->default); ?></code>
                            </small>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
        <div class="row">
            <div class="col-md-12">
                <button class="btn btn-warning" onclick="resetPreferences()">
                    <i class="fas fa-redo"></i> Reset ke Default
                </button>
            </div>
        </div>
    </div>
</section>

<script>
var baseUrl = '<?php echo site_url(); ?>';

$(document).ready(function() {
    // Auto save preference on change
    $(document).on('change', '.user-preference', function() {
        var templateId = $(this).data('template-id');
        var value = $(this).val();
        var templateText = $(this).parent().find('label').text();
        
        savePreference(templateId, value, templateText);
    });
});

function savePreference(templateId, value, templateText) {
    $.ajax({
        url: baseUrl + '/usersettings/save_preference',
        type: 'POST',
        data: {
            template_id: templateId,
            value: value
        },
        dataType: 'json',
        success: function(res) {
            if (res.success) {
                showAlert('success', 'Preferensi berhasil disimpan: ' + res.template);
            } else {
                showAlert('danger', res.message);
            }
        },
        error: function() {
            showAlert('danger', 'Gagal menyimpan preferensi');
        }
    });
}

function resetPreferences() {
    if (confirm('Apakah Anda yakin ingin mereset semua preferensi ke default?')) {
        $.ajax({
            url: baseUrl + '/usersettings/reset_preferences',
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

function showAlert(type, message) {
    var html = '<div class="alert alert-' + type + ' alert-dismissible">';
    html += '<button type="button" class="close" data-dismiss="alert">&times;</button>';
    html += message + '</div>';
    $('#alertContainer').html(html);
    setTimeout(function() { 
        $('#alertContainer').fadeOut(function() { 
            $(this).html('').show(); 
        }); 
    }, 4000);
}
</script>
