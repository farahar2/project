<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GearLog - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .status-deployed {
            background-color: #28a745;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
        }
        .status-available {
            background-color: #ffc107;
            color: black;
            padding: 5px 10px;
            border-radius: 5px;
        }
        .status-repair {
            background-color: #dc3545;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
        }
        .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        .summary-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }
        .btn {
            transition: all 0.3s ease;
        }
        .btn:hover {
            transform: scale(1.05);
        }
        table tbody tr {
            transition: all 0.3s ease;
        }
        table tbody tr:hover {
            transform: scale(1.01);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            animation: slideDown 0.8s ease;
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-30px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-light">

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-pc-display-horizontal"></i> GearLog
            </a>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">
                        <i class="bi bi-house"></i> Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="dashboard.php">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <span class="nav-link text-light">
                        <i class="bi bi-person-circle"></i>
                        <?= htmlspecialchars($_SESSION['username']) ?>
                    </span>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-warning" href="logout.php">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container">

        <!-- Title -->
        <h1 class="mb-4"><i class="bi bi-speedometer2"></i> IT Asset Dashboard</h1>

        <!-- Summary Cards -->
        <div class="row mb-4">
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="0">
                <div class="card text-white bg-primary summary-card">
                    <div class="card-body text-center">
                        <h6 class="card-title"><i class="bi bi-box-seam"></i> Total Assets</h6>
                        <h2><?= htmlspecialchars($summary['total_assets']) ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                <div class="card text-white bg-info summary-card">
                    <div class="card-body text-center">
                        <h6 class="card-title"><i class="bi bi-currency-dollar"></i> Total Value</h6>
                        <h2><?= htmlspecialchars(number_format($summary['total_value'] ?? 0, 2)) ?>DH</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-2" data-aos="fade-up" data-aos-delay="200">
                <div class="card text-white bg-success summary-card">
                    <div class="card-body text-center">
                        <h6 class="card-title"><i class="bi bi-check-circle"></i> Deployed</h6>
                        <h2><?= htmlspecialchars($status_summary['Deployed']) ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-2" data-aos="fade-up" data-aos-delay="300">
                <div class="card text-dark bg-warning summary-card">
                    <div class="card-body text-center">
                        <h6 class="card-title"><i class="bi bi-inbox"></i> Available</h6>
                        <h2><?= htmlspecialchars($status_summary['Available']) ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-2" data-aos="fade-up" data-aos-delay="400">
                <div class="card text-white bg-danger summary-card">
                    <div class="card-body text-center">
                        <h6 class="card-title"><i class="bi bi-tools"></i> Repair</h6>
                        <h2><?= htmlspecialchars($status_summary['Under Repair']) ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="card mb-4" data-aos="fade-right">
            <div class="card-body">
                <form method="GET" action="dashboard.php">
                    <div class="row">
                        <div class="col-md-8">
                            <input type="text" 
                                   name="search" 
                                   class="form-control" 
                                   placeholder="Search by device name or serial number..." 
                                   value="<?= htmlspecialchars($search) ?>">
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search"></i> Search
                            </button>
                            <?php if ($search !== '') : ?>
                                <a href="dashboard.php" class="btn btn-secondary">
                                    <i class="bi bi-x-circle"></i> Clear
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Search Results Count -->
        <?php if ($search !== '') : ?>
            <div class="alert alert-info" data-aos="fade-in">
                <i class="bi bi-info-circle"></i>
                Found <strong><?= count($assets) ?></strong> result(s) for "<strong><?= htmlspecialchars($search) ?></strong>"
            </div>
        <?php endif; ?>

        <!-- Asset Table -->
        <div class="card mb-4" data-aos="fade-up">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-table"></i> All Assets</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Serial Number</th>
                                <th>Device Name</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Category</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($assets) === 0) : ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                        <p class="mt-2">No assets found.</p>
                                    </td>
                                </tr>
                            <?php else : ?>
                                <?php foreach ($assets as $asset) : ?>
                                    <tr>
                                        <td><?= htmlspecialchars($asset['serial_number']) ?></td>
                                        <td><?= htmlspecialchars($asset['device_name']) ?></td>
                                        <td><?= htmlspecialchars(number_format($asset['price'], 2)) ?>DH</td>
                                        <td>
                                            <?php
                                            $status = $asset['status'];
                                            if ($status === 'Deployed') {
                                                echo '<span class="status-deployed"><i class="bi bi-check-circle"></i> Deployed</span>';
                                            } elseif ($status === 'Available') {
                                                echo '<span class="status-available"><i class="bi bi-inbox"></i> Available</span>';
                                            } elseif ($status === 'Under Repair') {
                                                echo '<span class="status-repair"><i class="bi bi-tools"></i> Under Repair</span>';
                                            } else {
                                                echo htmlspecialchars($status);
                                            }
                                            ?>
                                        </td>
                                        <td><?= htmlspecialchars($asset['category_name']) ?></td>
                                        <td>
                                            <a href="dashboard.php?edit=<?= htmlspecialchars($asset['id']) ?>" 
                                               class="btn btn-warning btn-sm">
                                                <i class="bi bi-pencil"></i> Edit
                                            </a>
                                            <form method="POST" action="actions/delete_asset.php" style="display:inline;">
                                                <input type="hidden" name="delete_id" value="<?= htmlspecialchars($asset['id']) ?>">
                                                <button type="submit" class="btn btn-danger btn-sm" 
                                                        onclick="return confirm('Are you sure you want to delete this asset?')">
                                                    <i class="bi bi-trash"></i> Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Add/Edit Form -->
        <div class="card mb-4" data-aos="fade-up">
            <div class="card-header <?= $edit_mode ? 'bg-warning' : 'bg-success' ?> text-white">
                <h5 class="mb-0">
                    <?php if ($edit_mode) : ?>
                        <i class="bi bi-pencil-square"></i> Edit Asset
                    <?php else : ?>
                        <i class="bi bi-plus-circle"></i> Add New Asset
                    <?php endif; ?>
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="<?= $edit_mode ? 'actions/update_asset.php' : 'actions/add_asset.php' ?>">
                    
                    <?php if ($edit_mode) : ?>
                        <input type="hidden" name="id" value="<?= htmlspecialchars($edit_asset['id']) ?>">
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Serial Number</label>
                            <input type="text" name="serial_number" class="form-control" 
                                   value="<?= $edit_mode ? htmlspecialchars($edit_asset['serial_number']) : '' ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Device Name</label>
                            <input type="text" name="device_name" class="form-control" 
                                   value="<?= $edit_mode ? htmlspecialchars($edit_asset['device_name']) : '' ?>" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Price</label>
                            <input type="number" step="0.01" min="0" name="price" class="form-control" 
                                   value="<?= $edit_mode ? htmlspecialchars($edit_asset['price']) : '' ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="Deployed" <?= ($edit_mode && $edit_asset['status'] === 'Deployed') ? 'selected' : '' ?>>Deployed</option>
                                <option value="Available" <?= ($edit_mode && $edit_asset['status'] === 'Available') ? 'selected' : '' ?>>Available</option>
                                <option value="Under Repair" <?= ($edit_mode && $edit_asset['status'] === 'Under Repair') ? 'selected' : '' ?>>Under Repair</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-select" required>
                                <?php foreach ($categories as $category) : ?>
                                    <option value="<?= htmlspecialchars($category['id']) ?>" 
                                        <?= ($edit_mode && $edit_asset['category_id'] == $category['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($category['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn <?= $edit_mode ? 'btn-warning' : 'btn-success' ?>">
                        <?php if ($edit_mode) : ?>
                            <i class="bi bi-check-lg"></i> Update Asset
                        <?php else : ?>
                            <i class="bi bi-plus-lg"></i> Add Asset
                        <?php endif; ?>
                    </button>
                    
                    <?php if ($edit_mode) : ?>
                        <a href="dashboard.php" class="btn btn-secondary">
                            <i class="bi bi-x-lg"></i> Cancel
                        </a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>AOS.init({ duration: 800, once: true });</script>
</body>
</html>