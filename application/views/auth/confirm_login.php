<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Konfirmasi Login | Sistem Penjualan</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3/dist/css/adminlte.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .modal-content {
            border: none;
            border-radius: 15px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }
        .modal-header {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            border: none;
            border-radius: 15px 15px 0 0;
            padding: 20px 25px;
        }
        .modal-header .modal-title {
            font-weight: 600;
        }
        .modal-body {
            padding: 30px;
        }
        .session-card {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8eb 100%);
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 15px;
            border-left: 5px solid #667eea;
            transition: transform 0.2s;
        }
        .session-card:hover {
            transform: translateX(5px);
        }
        .session-card .icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
        }
        .session-info {
            flex: 1;
            margin-left: 15px;
        }
        .session-info .label {
            font-size: 0.75rem;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .session-info .value {
            font-weight: 500;
            color: #333;
        }
        .warning-box {
            background: linear-gradient(135deg, #fff3cd 0%, #ffeeba 100%);
            border: none;
            border-radius: 10px;
            padding: 20px;
        }
        .warning-box i {
            color: #856404;
        }
        .btn-cancel {
            background: #6c757d;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
        }
        .btn-continue {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
        }
        .btn-continue:hover {
            background: linear-gradient(135deg, #5a6fd6 0%, #6a4190 100%);
        }
        .user-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: 600;
            display: inline-block;
        }
    </style>
</head>
<body>
    <!-- Modal Konfirmasi -->
    <div class="modal fade show" id="confirmModal" tabindex="-1" style="display: block; background: rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-exclamation-triangle mr-2"></i> 
                        Peringatan: Session Aktif Terdeteksi
                    </h5>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <div class="user-badge mb-3">
                            <i class="fas fa-user mr-2"></i>
                            <?php echo htmlspecialchars($username); ?>
                        </div>
                        <p class="text-muted mb-0">
                            Akun ini sedang aktif di perangkat/browser lain
                        </p>
                    </div>

                    <h6 class="mb-3">
                        <i class="fas fa-desktop text-primary mr-2"></i>
                        Session Aktif Saat Ini:
                    </h6>

                    <?php foreach ($active_sessions as $session) : ?>
                    <div class="session-card d-flex align-items-center">
                        <div class="icon">
                            <i class="fas fa-laptop"></i>
                        </div>
                        <div class="session-info">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="label">IP Address</div>
                                    <div class="value"><?php echo htmlspecialchars($session->ip_address); ?></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="label">Login Pada</div>
                                    <div class="value"><?php echo date('d M Y, H:i', strtotime($session->login_at)); ?></div>
                                </div>
                            </div>
                            <div class="mt-2">
                                <div class="label">Browser/Device</div>
                                <div class="value small"><?php echo htmlspecialchars(substr($session->user_agent, 0, 80)); ?>...</div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>

                    <div class="warning-box mt-4">
                        <h6 class="mb-2">
                            <i class="fas fa-shield-alt mr-2"></i>
                            Informasi Keamanan:
                        </h6>
                        <ul class="mb-0 pl-3">
                            <li>Jika Anda melanjutkan, semua session lain akan diputuskan</li>
                            <li>User yang login di perangkat lain akan otomatis logout</li>
                            <li>Hanya satu session aktif yang diizinkan per akun</li>
                        </ul>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <a href="<?php echo base_url('auth/cancel_confirm'); ?>" class="btn btn-cancel text-white">
                        <i class="fas fa-times mr-2"></i> Batal
                    </a>
                    <form action="<?php echo base_url('auth/do_confirm_login'); ?>" method="POST" style="display: inline;">
                        <button type="submit" class="btn btn-continue text-white">
                            <i class="fas fa-sign-in-alt mr-2"></i> Lanjutkan Login
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
