<?php
// includes/sidebar.php
?>
<ul class="navbar-nav bg-gradient-dark sidebar sidebar-dark accordion" id="accordionSidebar" style="background: linear-gradient(135deg, #2b2d42 0%, #2b2d42 50%, #2b2d42 100%);">

    <!-- Sidebar Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center ml-4 mb-4 mt-3" href="index.php">
        <div class="sidebar-brand-icon rotate-n-15" style="transform: rotate(-90deg) scale(1.4);">
            <i class="fas fa-shekel-sign" style="font-size: 1.5rem;"></i>
        </div>
        <div class="sidebar-brand-text ms-2" style="font-weight: 600; letter-spacing: 1px;">HRIS PT ERLANGS</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0" style="border-color: rgba(255,255,255,0.1);">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item <?php echo (isset($current_page) && $current_page == 'dashboard') ? 'active' : ''; ?>">
        <a class="nav-link d-flex align-items-center py-3" href="index.php?page=dashboard" style="transition: all 0.3s;">
            <i class="fab fa-gitter" style="font-size: 1.1rem;"></i>
            <span style="font-size: 0.95rem; font-weight: 500;">Dashboard</span>
            <?php if(isset($current_page) && $current_page == 'dashboard'): ?>
                <span class="ml-auto"><i class="fas fa-chevron-right" style="font-size: 0.8rem;"></i></span>
            <?php endif; ?>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider" style="border-color: rgba(255,255,255,0.1);">

    <!-- Heading -->
    <div class="sidebar-heading mt-3 mb-2" style="font-size: 0.75rem; letter-spacing: 1px; color: rgba(255,255,255,0.6);">
        MANAJEMEN DATA
    </div>

    <!-- Nav Item - Data Collapse Menu -->
    <li class="nav-item <?php echo (isset($current_page) && in_array($current_page, ['perusahaan', 'karyawan','penggajian', 'petugas'])) ? 'active' : ''; ?>">
        <a class="nav-link collapsed py-3" href="#" data-toggle="collapse" data-target="#collapseMasterData"
            aria-expanded="true" aria-controls="collapseMasterData" style="transition: all 0.3s;">
            <i class="fas fa-fw fa-database mr-2" style="font-size: 1.1rem;"></i>
            <span style="font-size: 0.95rem; font-weight: 500;">Master Data</span>
            <i class="fas fa-fw fa-chevron-down float-right" style="font-size: 0.8rem; transition: transform 0.3s;"></i>
        </a>
        <div id="collapseMasterData" class="collapse <?php echo (isset($current_page) && in_array($current_page, ['perusahaan', 'karyawan', 'penggajian', 'petugas'])) ? 'show' : ''; ?>" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded" style="background: rgba(255,255,255,0.95); box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <h6 class="collapse-header py-2" style="font-size: 0.75rem; color: #6c757d; font-weight: 600;">PENGELOLAAN DATA</h6>
                <a class="collapse-item d-flex align-items-center <?php echo (isset($current_page) && $current_page == 'perusahaan') ? 'active' : ''; ?>" href="index.php?page=perusahaan" style="font-size: 0.9rem; padding: 0.5rem 1.5rem; transition: all 0.2s;">
                    <i class="fas fa-user-friends mr-2" style="width: 20px; text-align: center; font-size: 0.8rem;"></i>
                    Data Perusahaan
                    <?php if(isset($current_page) && $current_page == 'perusahaan'): ?>
                        <span class="ml-auto"><i class="fas fa-chevron-right" style="font-size: 0.7rem;"></i></span>
                    <?php endif; ?>
                </a>
                <a class="collapse-item d-flex align-items-center <?php echo (isset($current_page) && $current_page == 'karyawan') ? 'active' : ''; ?>" href="index.php?page=karyawan" style="font-size: 0.9rem; padding: 0.5rem 1.5rem; transition: all 0.2s;">
                    <i class="fas fa-dice-d6 mr-2" style="width: 20px; text-align: center; font-size: 0.8rem;"></i>
                    Data Karyawan
                    <?php if(isset($current_page) && $current_page == 'karyawan'): ?>
                        <span class="ml-auto"><i class="fas fa-chevron-right" style="font-size: 0.7rem;"></i></span>
                    <?php endif; ?>
                </a>
                
                <a class="collapse-item d-flex align-items-center <?php echo (isset($current_page) && $current_page == 'penggajian') ? 'active' : ''; ?>" href="index.php?page=penggajian" style="font-size: 0.9rem; padding: 0.5rem 1.5rem; transition: all 0.2s;">
                    <i class="fas fa-exchange-alt mr-2" style="width: 20px; text-align: center; font-size: 0.8rem;"></i>
                    Data Penggajian
                    <?php if(isset($current_page) && $current_page == 'penggajian'): ?>
                        <span class="ml-auto"><i class="fas fa-chevron-right" style="font-size: 0.7rem;"></i></span>
                    <?php endif; ?>
                </a>
                <a class="collapse-item d-flex align-items-center <?php echo (isset($current_page) && $current_page == 'petugas') ? 'active' : ''; ?>" href="index.php?page=petugas" style="font-size: 0.9rem; padding: 0.5rem 1.5rem; transition: all 0.2s;">
                    <i class="fas fa-user-cog mr-2" style="width: 20px; text-align: center; font-size: 0.8rem;"></i>
                    Data Petugas
                    <?php if(isset($current_page) && $current_page == 'petugas'): ?>
                        <span class="ml-auto"><i class="fas fa-chevron-right" style="font-size: 0.7rem;"></i></span>
                    <?php endif; ?>
                </a>
            </div>
        </div>
    </li>

    

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block mt-4" style="border-color: rgba(255,255,255,0.1);">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline mt-3 mb-4">
        <button class="rounded-circle border-0 bg-transparent" id="sidebarToggle" style="width: 40px; height: 40px; border: 1px solid rgba(255,255,255,0.2) !important; transition: all 0.3s;">
            <i class="fas fa-chevron-left text-white"></i>
        </button>
    </div>

</ul>

<style>
    .sidebar {
        box-shadow: 2px 0 20px rgba(0,0,0,0.2);
    }
    
    .sidebar-brand {
        padding: 1rem 0;
    }
    
    .sidebar-brand-icon {
        transition: transform 0.3s;
    }
    
    .sidebar-brand:hover .sidebar-brand-icon {
        transform: rotate(0deg) scale(1.3);
    }
    
    .nav-link {
        border-left: 3px solid transparent;
    }
    
    .nav-item.active > .nav-link, 
    .nav-link:hover {
        background: rgba(255,255,255,0.1) !important;
        border-left: 3px solid #2b2d42;;
    }
    
    .collapse-item {
        border-left: 3px solid transparent;
    }
    
    .collapse-item:hover, 
    .collapse-item.active {
        background: rgba(41, 98, 255, 0.1) !important;
        color: #ff0000ff !important;
        border-left: 3px solid #2b2d42;;

    }
    
    .collapse-item.active {
        font-weight: 500;
    }
    
    #sidebarToggle:hover {
        background: rgba(255,255,255,0.1) !important;
        transform: scale(1.1);
    }
    
    .nav-link.collapsed .fa-chevron-down {
        transform: rotate(-90deg);
    }
</style>