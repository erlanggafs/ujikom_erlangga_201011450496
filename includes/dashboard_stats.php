<?php
// Statistik dasar
$total_customers = $db->query("SELECT COUNT(*) as total FROM customer")->fetch(PDO::FETCH_ASSOC)['total'];
$total_items = $db->query("SELECT COUNT(*) as total FROM item")->fetch(PDO::FETCH_ASSOC)['total'];
$total_items_sold = $db->query("SELECT SUM(quantity) as total FROM transaction")->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
$total_items_sold_formatted = number_format($total_items_sold, 0, ',', '.');

// Rekap Total Penjualan per Nama Barang
$items_sold_stmt = $db->query("
    SELECT 
        i.nama_item AS nama_barang,
        SUM(t.quantity) AS total_terjual
    FROM transaction t
    JOIN item i ON t.id_item = i.id_item
    GROUP BY t.id_item
    ORDER BY total_terjual DESC
");
$items_sold = $items_sold_stmt->fetchAll(PDO::FETCH_ASSOC);

$total_sales = $db->query("SELECT COUNT(*) as total FROM sales")->fetch(PDO::FETCH_ASSOC)['total'];
$total_revenue = $db->query("SELECT SUM(amount) as total FROM transaction")->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
$total_revenue_formatted = 'Rp ' . number_format($total_revenue, 0, ',', '.');

// Pendapatan minggu ini (Senin sampai hari ini)
$weeklyRevenue = $db->prepare("
    SELECT SUM(amount) as total 
    FROM transaction 
    WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL WEEKDAY(CURDATE()) DAY)
      AND created_at <= NOW()
");
$weeklyRevenue->execute();
$total_week = $weeklyRevenue->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
$total_week_formatted = 'Rp ' . number_format($total_week, 0, ',', '.');

// Pendapatan bulan ini
$monthlyRevenue = $db->prepare("
    SELECT SUM(amount) as total 
    FROM transaction 
    WHERE MONTH(created_at) = MONTH(CURDATE())
      AND YEAR(created_at) = YEAR(CURDATE())
");
$monthlyRevenue->execute();
$total_month = $monthlyRevenue->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
$total_month_formatted = 'Rp ' . number_format($total_month, 0, ',', '.');
?>

<div class="row mt-4">
    <!-- Total Pelanggan -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Pelanggan</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= htmlspecialchars($total_customers); ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Barang -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Barang</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= htmlspecialchars($total_items); ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-box fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Item Terjual -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-danger shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Total Item Terjual</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_items_sold_formatted; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Sales -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Sales</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= htmlspecialchars($total_sales); ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pendapatan Minggu Ini -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-secondary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">Pendapatan Minggu Ini</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_week_formatted; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar-week fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pendapatan Bulan Ini -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-dark shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-dark text-uppercase mb-1">Pendapatan Bulan Ini</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_month_formatted; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar-alt fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Pendapatan -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Pendapatan</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_revenue_formatted; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Rekap Penjualan Berdasarkan Nama Barang -->
<div class="card shadow mb-4">
    <div class="card-header py-3 bg-primary text-white">
        <h6 class="m-0 font-weight-bold">Rekapitulasi Penjualan per Barang</h6>
    </div>
    <div class="card-body">
        <?php if (count($items_sold) > 0): ?>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="thead-dark">
                        <tr>
                            <th>Nama Barang</th>
                            <th>Total Terjual</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items_sold as $item): ?>
                            <tr>
                                <td><?= htmlspecialchars($item['nama_barang']) ?></td>
                                <td><?= number_format($item['total_terjual'], 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted">Belum ada transaksi penjualan.</p>
        <?php endif; ?>
    </div>
</div>
