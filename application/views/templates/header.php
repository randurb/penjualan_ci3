<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo isset($title) ? $title : 'Dashboard'; ?> | Sistem Penjualan</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Theme style -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3/dist/css/adminlte.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo base_url('public/assets/css/style.css'); ?>">
    
    <!-- Dashboard Custom CSS -->
    <link rel="stylesheet" href="<?php echo base_url('public/assets/css/dashboard-custom.css'); ?>">
    
    <!-- jQuery (load early for inline scripts) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">
        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                </li>
            </ul>

            <!-- Right navbar links -->
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                        <i class="fas fa-expand-alt"></i>
                    </a>
                </li>
                <li class="nav-item dropdown user-menu">
                    <a class="nav-link" href="#" data-toggle="dropdown">
                        <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=admin&scale=80" class="user-image img-circle elevation-2" alt="User Image">
                        <span class="d-none d-md-inline"><?php echo htmlspecialchars($this->session->userdata('username')); ?></span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                        <!-- User Image -->
                        <div class="dropdown-user-panel pb-3 pt-3 px-3 border-bottom">
                            <div class="float-left">
                                <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=admin&scale=80" class="img-circle" alt="User Image">
                            </div>
                            <div class="float-left ml-2">
                                <p><?php echo htmlspecialchars($this->session->userdata('username')); ?></p>
                                <p class="text-sm text-muted"><i class="fas fa-circle text-success"></i> Online</p>
                            </div>
                        </div>
                        <!-- Menu Footer-->
                        <a href="#" class="dropdown-item">
                            <i class="fas fa-user mr-2"></i> Profile
                        </a>
                        <a href="#" class="dropdown-item">
                            <i class="fas fa-cog mr-2"></i> Pengaturan
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="<?php echo base_url('auth/logout'); ?>" class="dropdown-item">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </a>
                    </div>
                </li>
            </ul>
        </nav>
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <!-- Sidebar -->
            <div class="sidebar">
                <!-- User Panel -->
                <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                    <div class="image">
                        <img src="https://api.dicebear.com/7.x/avataaars/svg?seed=admin&scale=80" class="img-circle elevation-2 admin-avatar" alt="Admin Image">
                        <span class="status-indicator"></span>
                    </div>
                    <div class="info">
                        <a href="#" class="d-block admin-name"><?php echo htmlspecialchars($this->session->userdata('username') ?? 'Admin'); ?></a>
                        <span class="status-text"><i class="fas fa-circle online-status"></i> Online</span>
                    </div>
                </div>

                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                        <!-- Dashboard -->
                        <li class="nav-item">
                            <a href="<?php echo base_url('welcome/dashboard'); ?>" class="nav-link <?php echo (isset($page) && $page === 'dashboard' ? 'active' : ''); ?>">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                        
                        <!-- Menu Header -->
                        <li class="nav-header">MENU</li>
                        
                        <!-- Produk -->
                        <li class="nav-item">
                            <a href="<?php echo base_url('produk'); ?>" class="nav-link <?php echo (isset($page) && $page === 'produk' ? 'active' : ''); ?>">
                                <i class="nav-icon fas fa-box"></i>
                                <p>Produk</p>
                            </a>
                        </li>
                        
                        <!-- Persediaan -->
                        <li class="nav-item">
                            <a href="<?php echo base_url('persediaan'); ?>" class="nav-link <?php echo (isset($page) && $page === 'persediaan' ? 'active' : ''); ?>">
                                <i class="nav-icon fas fa-warehouse"></i>
                                <p>Persediaan</p>
                            </a>
                        </li>
                        
                        <!-- Pembelian -->
                        <li class="nav-item">
                            <a href="<?php echo base_url('pembelian'); ?>" class="nav-link <?php echo (isset($page) && $page === 'pembelian' ? 'active' : ''); ?>">
                                <i class="nav-icon fas fa-truck"></i>
                                <p>Pembelian</p>
                            </a>
                        </li>
                        
                        <!-- Penjualan -->
                        <li class="nav-item">
                            <a href="<?php echo base_url('penjualan'); ?>" class="nav-link <?php echo (isset($page) && $page === 'penjualan' ? 'active' : ''); ?>">
                                <i class="nav-icon fas fa-shopping-cart"></i>
                                <p>Penjualan</p>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>

        <!-- Content Wrapper -->
        <div class="content-wrapper">
