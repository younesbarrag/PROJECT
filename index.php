<?php
session_start();
require 'db1.php';

// Vérifier si l'utilisateur est loggé
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

try {
    $search = $_GET['search'] ?? '';
    $sumStmt = $pdo->query("SELECT SUM(price) as total FROM assets");
    $totalValue = $sumStmt->fetch()['total'] ?? 0;

    $query = "SELECT assets.*, catiggorie.type_name 
              FROM assets 
              INNER JOIN catiggorie ON assets.category_id = catiggorie.id";

    if (!empty($search)) {
        $query .= " WHERE assets.device_name LIKE :search OR assets.serial_number LIKE :search";
        $stmt = $pdo->prepare($query);
        $stmt->execute(['search' => "%$search%"]);
    } else {
        $stmt = $pdo->query($query);
    }
    $assets = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GearLog | Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        :root {
            --primary: #2563eb;
            --secondary: #1e40af;
            --success: #16a34a;
            --warning: #ea580c;
            --danger: #dc2626;
            --light: #f8fafc;
            --dark: #1e293b;
            --border: #e2e8f0;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 20px 25px rgba(0, 0, 0, 0.15);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding-bottom: 3rem;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar-custom {
            background: linear-gradient(135deg, var(--dark) 0%, var(--secondary) 100%);
            box-shadow: var(--shadow-lg);
            padding: 1.2rem 0;
            border-bottom: 3px solid var(--primary);
        }
        
        .navbar-custom .navbar-brand {
            font-size: 1.8rem;
            font-weight: 700;
            color: #fff !important;
            letter-spacing: 1px;
            transition: var(--transition);
        }
        
        .navbar-custom .navbar-brand:hover {
            transform: translateX(5px);
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
        }
        
        .navbar-user {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .user-info {
            color: white;
            font-size: 0.95rem;
            font-weight: 600;
        }
        
        .user-info span {
            opacity: 0.8;
            font-size: 0.85rem;
        }
        
        .logout-btn {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 2px solid white;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            font-size: 0.9rem;
        }
        
        .logout-btn:hover {
            background: white;
            color: var(--primary);
            transform: translateY(-2px);
        }
        
        .stat-card {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: var(--shadow-lg);
            transition: var(--transition);
            animation: fadeIn 0.6s ease-out;
        }
        
        .stat-card:nth-child(2) {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }
        
        .stat-card:nth-child(3) {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        }
        
        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.3);
        }
        
        .stat-card h6 {
            opacity: 0.95;
            font-weight: 600;
            letter-spacing: 0.5px;
            margin-bottom: 0.5rem;
        }
        
        .stat-card h3 {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 0;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .table-container {
            background: white;
            border-radius: 12px;
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            animation: slideUp 0.6s ease-out 0.2s backwards;
        }
        
        .table-modern {
            margin-bottom: 0;
        }
        
        .table-modern thead {
            background: linear-gradient(135deg, var(--dark) 0%, var(--secondary) 100%);
            color: white;
        }
        
        .table-modern thead th {
            font-weight: 700;
            padding: 1rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.9rem;
        }
        
        .table-modern tbody tr {
            transition: var(--transition);
            border-bottom: 1px solid var(--border);
        }
        
        .table-modern tbody tr:hover {
            background: #f8fafc;
            transform: scale(1.01);
        }
        
        .table-modern tbody td {
            padding: 1rem;
            color: var(--dark);
        }
        
        .search-section {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: var(--shadow);
            margin-bottom: 2rem;
            animation: slideUp 0.6s ease-out backwards;
        }
        
        .search-input {
            border: 2px solid var(--border);
            border-radius: 8px;
            padding: 0.9rem 1.2rem;
            transition: var(--transition);
        }
        
        .search-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
            outline: none;
        }
        
        .btn-action {
            border-radius: 8px;
            padding: 0.5rem 0.8rem;
            font-weight: 600;
            transition: var(--transition);
            font-size: 0.85rem;
        }
        
        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }
        
        .badge-status {
            border-radius: 50px;
            padding: 0.4rem 0.8rem;
            font-weight: 600;
            font-size: 0.85rem;
            letter-spacing: 0.3px;
        }
        
        .btn-modern {
            border: none;
            border-radius: 8px;
            padding: 0.8rem 1.5rem;
            font-weight: 600;
            transition: var(--transition);
            cursor: pointer;
            font-size: 0.95rem;
            letter-spacing: 0.5px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        
        .btn-modern:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }
        
        .btn-primary-modern {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            border: none;
        }
        
        .btn-primary-modern:hover {
            background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
            color: white;
        }
        
        .btn-warning-modern {
            background: linear-gradient(135deg, var(--warning) 0%, #c2410c 100%);
            color: white;
        }
        
        .btn-warning-modern:hover {
            background: linear-gradient(135deg, #c2410c 0%, var(--warning) 100%);
            color: white;
        }
        
        .btn-danger-modern {
            background: linear-gradient(135deg, var(--danger) 0%, #b91c1c 100%);
            color: white;
        }
        
        .btn-danger-modern:hover {
            background: linear-gradient(135deg, #b91c1c 0%, var(--danger) 100%);
            color: white;
        }
        
        .alert-custom {
            border: none;
            border-radius: 12px;
            border-left: 4px solid;
            animation: slideDown 0.4s ease-out;
        }
        
        .alert-success {
            background: #ecfdf5;
            color: #065f46;
            border: none;
            border-left: 4px solid var(--success);
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .add-btn {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border: none;
            border-radius: 8px;
            padding: 0.8rem 1.8rem;
            color: white;
            font-weight: 700;
            transition: var(--transition);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .add-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
            color: white;
        }
        
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .stat-card h3 {
                font-size: 1.8rem;
            }
            
            .table-modern tbody td {
                padding: 0.8rem 0.5rem;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-custom">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand" href="index.php">🎯 GearLog Tracker</a>
            <div class="navbar-user">
                <div class="user-info">
                    👤 Welcome, <strong><?php echo htmlspecialchars($_SESSION['login']); ?></strong>
                    <br><span>Asset Manager</span>
                </div>
                <a href="logout.php" class="logout-btn">🚪 Logout</a>
            </div>
        </div>
    </nav>
    
    <div class="container mt-5">
        <?php if (isset($_SESSION['msg'])): ?>
            <div class="alert alert-success alert-custom" style="animation: slideDown 0.4s ease-out;">
                <strong>✓ Success!</strong> <?php echo htmlspecialchars($_SESSION['msg']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                <?php unset($_SESSION['msg']); ?>
            </div>
        <?php endif; ?>
        
        <!-- STATS -->
        <div class="stats-grid">
            <div class="stat-card">
                <h6>📊 Total Assets</h6>
                <h3><?php echo count($assets); ?></h3>
            </div>
            <div class="stat-card">
                <h6>💰 Inventory Value</h6>
                <h3><?php echo number_format($totalValue, 0); ?> DH</h3>
            </div>
            <div class="stat-card">
                <h6>✅ Available Items</h6>
                <h3><?php echo count(array_filter($assets, fn($a) => $a['status'] == 'available')); ?></h3>
            </div>
        </div>
        
        <!-- SEARCH & ADD -->
        <div class="search-section">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <form method="GET" class="d-flex gap-2">
                        <input 
                            type="text" 
                            name="search" 
                            class="search-input flex-grow-1"
                            placeholder="🔍 Search by device name or serial number..."
                            value="<?php echo htmlspecialchars($search); ?>"
                        >
                        <button type="submit" class="btn btn-modern btn-primary-modern">
                            Search
                        </button>
                    </form>
                </div>
                <div class="col-md-5 text-end">
                    <a href="add_asset.php" class="add-btn">
                        ➕ Add New Asset
                    </a>
                </div>
            </div>
        </div>
        
        <!-- TABLE -->
        <div class="table-container">
            <div class="table-responsive">
                <table class="table table-modern table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Serial #</th>
                            <th>Device</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($assets) > 0): ?>
                            <?php foreach ($assets as $asset): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($asset['serial_number']); ?></strong></td>
                                <td><?php echo htmlspecialchars($asset['device_name']); ?></td>
                                <td>
                                    <span class="badge bg-info text-dark" style="border-radius: 5px; padding: 0.4rem 0.8rem;">
                                        <?php echo htmlspecialchars($asset['type_name']); ?>
                                    </span>
                                </td>
                                <td>
                                    <strong><?php echo number_format($asset['price'], 2); ?> DH</strong>
                                </td>
                                <td>
                                    <?php 
                                    $badge_class = match($asset['status']) {
                                        'available' => 'bg-success',
                                        'use' => 'bg-primary',
                                        'maintenance' => 'bg-warning text-dark',
                                        'retired' => 'bg-danger',
                                        default => 'bg-secondary'
                                    };
                                    $badge_icon = match($asset['status']) {
                                        'available' => '✅',
                                        'use' => '⚙️',
                                        'maintenance' => '🔧',
                                        'retired' => '❌',
                                        default => '❓'
                                    };
                                    ?>
                                    <span class="badge badge-status <?php echo $badge_class; ?>">
                                        <?php echo $badge_icon; ?> <?php echo ucfirst($asset['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="edit_asset.php?id=<?php echo htmlspecialchars($asset['id']); ?>" class="btn btn-action btn-warning-modern">
                                        ✏️ Edit
                                    </a>
                                    <a href="delete_asset.php?id=<?php echo htmlspecialchars($asset['id']); ?>" class="btn btn-action btn-danger-modern" onclick="return confirm('Are you sure you want to delete this asset?');">
                                        🗑️ Delete
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <p style="color: #64748b; font-size: 1.1rem;">📭 No assets found. <a href="add_asset.php" style="color: var(--primary);">Add one now!</a></p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>