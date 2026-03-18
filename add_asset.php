<?php
session_start();
require 'db1.php';

// Vérifier si l'utilisateur est loggé
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

$categories = $pdo->query("SELECT * FROM catiggorie")->fetchAll();
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $sql = "INSERT INTO assets (serial_number, device_name, price, status, category_id) 
                VALUES (:serial, :name, :price, :status, :cat_id)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'serial' => $_POST['serial_number'],
            'name'   => $_POST['device_name'],
            'price'  => $_POST['price'],
            'status' => $_POST['status'],
            'cat_id' => $_POST['category_id']
        ]);
        $_SESSION['msg'] = "Asset added successfully!";
        header("Location: index.php");
        exit();
    } catch (PDOException $e) {
        $error = ($e->getCode() == 23000) ? "Serial Number already exists!" : $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GearLog | Add Asset</title>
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
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            padding-bottom: 3rem;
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
        
        .form-container {
            background: white;
            border-radius: 12px;
            box-shadow: var(--shadow-lg);
            padding: 2.5rem;
            animation: slideUp 0.5s ease-out;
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
        
        .form-container h4 {
            color: var(--dark);
            font-weight: 700;
            margin-bottom: 2rem;
            font-size: 1.8rem;
            border-bottom: 2px solid var(--primary);
            padding-bottom: 1rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.6rem;
            font-size: 0.95rem;
            letter-spacing: 0.3px;
        }
        
        .form-control, .form-select {
            border: 2px solid var(--border);
            border-radius: 8px;
            padding: 0.8rem 1rem;
            font-size: 0.95rem;
            transition: var(--transition);
            background: #f8fafc;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            background: white;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
            outline: none;
        }
        
        .form-control::placeholder {
            color: #94a3b8;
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
        
        .btn-success-modern {
            background: linear-gradient(135deg, var(--success) 0%, #15803d 100%);
            color: white;
        }
        
        .btn-success-modern:hover {
            background: linear-gradient(135deg, #15803d 0%, var(--success) 100%);
        }
        
        .btn-link-modern {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            border: 2px solid var(--primary);
            background: transparent;
        }
        
        .btn-link-modern:hover {
            background: var(--primary);
            color: white;
        }
        
        .btn-w-100 {
            width: 100%;
            margin-bottom: 0.8rem;
        }
        
        .alert-custom {
            border: none;
            border-radius: 12px;
            border-left: 4px solid;
            animation: slideDown 0.4s ease-out;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .alert-danger {
            background: #fef2f2;
            color: #7f1d1d;
            border: none;
            border-left: 4px solid #dc2626;
        }
    </style>
</head>
<body style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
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
    
    <div class="container mt-5 pb-5">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="form-container">
                    <h4 class="mb-4">➕ Add New Asset</h4>
                    
                    <?php if($error): ?>
                        <div class="alert alert-danger alert-custom">
                            <strong>Error!</strong> <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="serial_number">Serial Number *</label>
                            <input 
                                type="text" 
                                id="serial_number"
                                name="serial_number" 
                                class="form-control" 
                                placeholder="e.g., SN-2024-001"
                                required
                            >
                        </div>
                        
                        <div class="form-group">
                            <label for="device_name">Device Name *</label>
                            <input 
                                type="text" 
                                id="device_name"
                                name="device_name" 
                                class="form-control" 
                                placeholder="e.g., Dell Laptop"
                                required
                            >
                        </div>
                        
                        <div class="form-group">
                            <label for="price">Price (DH) *</label>
                            <input 
                                type="number" 
                                id="price"
                                step="0.01" 
                                name="price" 
                                class="form-control" 
                                placeholder="0.00"
                                required
                            >
                        </div>
                        
                        <div class="form-group">
                            <label for="status">Status *</label>
                            <select name="status" id="status" class="form-select" required>
                                <option value="">Select Status...</option>
                                <option value="available">Available</option>
                                <option value="use">In Use</option>
                                <option value="maintenance">Maintenance</option>
                                <option value="retired">Retired</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="category_id">Category *</label>
                            <select name="category_id" id="category_id" class="form-select" required>
                                <option value="">Select Category...</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo htmlspecialchars($cat['id']); ?>">
                                        <?php echo htmlspecialchars($cat['type_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-modern btn-success-modern btn-w-100">
                            💾 Save Asset
                        </button>
                        <a href="index.php" class="btn btn-modern btn-link-modern btn-w-100">
                            ✕ Cancel
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>