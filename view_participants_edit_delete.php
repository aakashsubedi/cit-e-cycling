<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: admin_login.html");
    exit();
}
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Participants · Cit‑E Cycling</title>
    
    <!-- Performance: preconnect to font hosts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Google Fonts: Poppins (display) + Inter (body) — same pairing as the main site -->
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Bootstrap 5 + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Shared site stylesheet -->
    <link rel="stylesheet" href="style.css">
    
    <style>
        /* ----- Custom Variables ----- */
        :root {
            --primary: #0f0e47;
            --primary-dark: #272757;
            --dark: #1E293B;
            --bg-light: #F8FAFC;
            --success: #22C55E;
            --color-accent: #0f0e47;
            --color-accent-dark: #0a0930;
            --color-accent-light: #60A5FA;
            --card-shadow: 0 4px 12px rgba(0,0,0,0.05);
            --transition: all 0.2s ease;
        }
        body {
            background-color: var(--color-bg-light);
            color: var(--color-primary-soft);
        }
        
        .page-wrap {
            padding-top: 150px;
            padding-bottom: 60px;
            padding-left: 40px;
            padding-right: 40px;
            max-width: 1180px;
            margin: 0 auto;
            width: 100%;
        }

        .page-header {
            padding: 0 0 1.5rem;
        }
        .page-header h1 {
            font-weight: 700;
            font-size: 1.95rem;
            color: var(--color-primary-soft);
        }
        .page-header .lead {
            color: var(--color-muted);
            font-size: 1rem;
            margin-bottom: 0;
        }
        .btn-primary-custom {
            background-color: var(--color-accent);
            border-color: var(--color-accent);
            color: #fff;
            font-weight: 600;
            padding: 0.6rem 1.4rem;
            border-radius: 50px;
            transition: var(--transition);
            box-shadow: 0 4px 14px rgba(15, 14, 71, 0.25);
        }
        .btn-primary-custom:hover {
            background-color: var(--color-accent-dark);
            border-color: var(--color-accent-dark);
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(15, 14, 71, 0.35);
        }
        .stat-card {
            background: #fff;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            padding: 1.25rem 1.25rem;
            transition: var(--transition);
            height: 100%;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.06);
            border-color: var(--color-accent-light);
        }
        .stat-card .stat-icon {
            font-size: 1.75rem;
            color: var(--color-accent);
            opacity: 0.9;
        }
        .stat-card .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--color-primary-soft);
            line-height: 1.2;
            font-family: var(--font-display);
        }
        .stat-card .stat-label {
            font-size: 0.85rem;
            color: var(--color-muted);
            font-weight: 500;
            letter-spacing: 0.3px;
            text-transform: uppercase;
        }
        .toolbar {
            background: #fff;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
        }
        .toolbar .form-control,
        .toolbar .form-select {
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            background-color: #fff;
            font-size: 0.9rem;
            padding: 0.45rem 1rem;
            transition: var(--transition);
        }
        .toolbar .form-control:focus,
        .toolbar .form-select:focus {
            border-color: var(--color-accent);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
        .toolbar .btn-outline-secondary {
            border-radius: 8px;
            border-color: #e2e8f0;
            color: #475569;
            transition: var(--transition);
        }
        .toolbar .btn-outline-secondary:hover {
            background-color: #f1f5f9;
            border-color: #cbd5e1;
        }
        .table-container {
            background: #fff;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
            padding: 0;
        }
        .table-custom {
            margin-bottom: 0;
            font-size: 0.9rem;
        }
        .table-custom thead th {
            background: #f8fafc;
            color: var(--color-primary-soft);
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.9rem 1rem;
            position: sticky;
            top: 0;
            z-index: 2;
        }
        .table-custom tbody td {
            padding: 0.8rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            color: var(--color-primary-soft);
        }
        .table-custom tbody tr:hover {
            background-color: #f8fafc;
            transition: var(--transition);
        }
        .table-custom tbody tr:last-child td {
            border-bottom: none;
        }
        .participant-name {
            font-weight: 600;
            color: var(--color-primary-soft);
        }
        .badge-club {
            background: #eef2ff;
            color: #4338ca;
            font-weight: 500;
            padding: 0.3rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
        }
        .stat-value {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            color: var(--color-primary-soft);
        }
        .stat-value i {
            color: var(--color-accent);
            font-size: 1rem;
        }
        .action-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: none;
            background: transparent;
            color: #94a3b8;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
            font-size: 1.1rem;
            text-decoration: none;
        }
        .action-btn:hover {
            background: #f1f5f9;
            color: var(--color-primary-soft);
        }
        .action-btn.delete:hover {
            background: #fee2e2;
            color: #dc2626;
        }
        .action-btn.edit:hover {
            background: #fef3c7;
            color: #d97706;
        }
        .participant-card {
            background: #fff;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            padding: 1rem 1.25rem;
            margin-bottom: 1rem;
            transition: var(--transition);
        }
        .participant-card:hover {
            box-shadow: 0 8px 20px rgba(0,0,0,0.06);
            border-color: var(--color-accent-light);
        }
        .participant-card .card-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            border-bottom: 1px solid #f1f5f9;
            padding-bottom: 0.5rem;
            margin-bottom: 0.5rem;
            background: none;
        }
        .participant-card .card-header .participant-name {
            font-weight: 600;
            font-size: 1rem;
        }
        .participant-card .card-body {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem 1.5rem;
            padding: 0.5rem 0 0;
        }
        .participant-card .card-body .info-item {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.9rem;
            color: var(--color-primary-soft);
        }
        .participant-card .card-body .info-item i {
            color: var(--color-accent);
            width: 1.2rem;
        }
        .participant-card .card-actions {
            margin-top: 0.75rem;
            display: flex;
            gap: 0.5rem;
            justify-content: flex-end;
            border-top: 1px solid #f1f5f9;
            padding-top: 0.75rem;
        }
        .empty-state {
            padding: 3rem 1rem;
            text-align: center;
        }
        .empty-state i {
            font-size: 4rem;
            color: #cbd5e1;
            display: block;
            margin-bottom: 1rem;
        }
        .empty-state h5 {
            color: var(--color-primary-soft);
            font-weight: 600;
        }
        .empty-state p {
            color: var(--color-muted);
        }

        /* ---------- Logout button ---------- */
        .Btn {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            width: 45px;
            height: 45px;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition-duration: 0.3s;
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.199);
            background-color: white;
        }

        .sign {
            width: 100%;
            transition-duration: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sign svg {
            width: 17px;
        }

        .sign svg path {
            fill: black;
        }

        .text {
            position: absolute;
            right: 0%;
            width: 0%;
            opacity: 0;
            color: white;
            font-size: 1.2em;
            font-weight: 600;
            transition-duration: 0.3s;
            white-space: nowrap;
        }

        .Btn:hover {
            background-color: black;
            width: 125px;
            border-radius: 40px;
            transition-duration: 0.3s;
        }

        .Btn:hover .sign {
            width: 30%;
            transition-duration: 0.3s;
            padding-left: 20px;
        }

        .Btn:hover .sign svg path {
            fill: white;
        }

        .Btn:hover .text {
            opacity: 1;
            width: 70%;
            transition-duration: 0.3s;
            padding-right: 10px;
        }

        .Btn:active {
            transform: translate(2px, 2px);
        }

        @media (max-width: 640px) {
            .page-wrap {
                padding-left: 20px;
                padding-right: 20px;
            }
        }
        @media (max-width: 767.98px) {
            .page-header .d-flex {
                flex-direction: column;
                align-items: flex-start !important;
                gap: 0.75rem;
            }
            .page-header .btn {
                align-self: stretch;
                text-align: center;
            }
            .stat-card .stat-number {
                font-size: 1.5rem;
            }
            .toolbar .row > * {
                margin-bottom: 0.5rem;
            }
            .toolbar .row > *:last-child {
                margin-bottom: 0;
            }
        }
    </style>
</head>
<body>

    <!-- Navbar (same markup/classes as index.html) -->
    <div class="ch-nav-wrapper" id="navWrapper">
        <nav class="ch-navbar navbar navbar-expand-lg">
            <div class="d-flex align-items-center justify-content-between w-100 position-relative">

                <!-- Brand -->
                <a class="ch-brand" href="admin_menu.php">
                    Cit-E Cycling
                </a>

                <!-- Mobile toggler -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#chNavCollapse"
                    aria-controls="chNavCollapse" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="bi bi-list"></i>
                </button>

                <div class="collapse navbar-collapse ch-navbar-collapse" id="chNavCollapse">
                    <div
                        class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between w-100 gap-3 gap-lg-0">

                        <div class="ch-nav-links order-lg-2 mx-lg-auto">
                            <a href="admin_menu.php"
                                class="<?php echo $currentPage === 'admin_menu.php' ? 'active' : ''; ?>">Dashboard</a>
                            <a href="search_form.php"
                                class="<?php echo $currentPage === 'search_form.php' ? 'active' : ''; ?>">Search</a>
                            <a href="view_participants_edit_delete.php"
                                class="<?php echo $currentPage === 'view_participants_edit_delete.php' ? 'active' : ''; ?>">Participants</a>
                        </div>

                        <div class="ch-nav-actions order-lg-3">
                            <button class="Btn" onclick="window.location.href='logout.php'" title="Logout">
                                <div class="sign">
                                    <svg viewBox="0 0 512 512">
                                        <path
                                            d="M377.9 105.9L500.7 228.7c7.2 7.2 11.3 17.1 11.3 27.3s-4.1 20.1-11.3 27.3L377.9 406.1c-6.4 6.4-15 9.9-24 9.9c-18.7 0-33.9-15.2-33.9-33.9l0-62.1-128 0c-17.7 0-32-14.3-32-32l0-64c0-17.7 14.3-32 32-32l128 0 0-62.1c0-18.7 15.2-33.9 33.9-33.9c9 0 17.6 3.6 24 9.9zM160 96L96 96c-17.7 0-32 14.3-32 32l0 256c0 17.7 14.3 32 32 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c-53 0-96-43-96-96L0 128C0 75 43 32 96 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32z">
                                        </path>
                                    </svg>
                                </div>
                                <div class="text">Logout</div>
                            </button>
                        </div>

                    </div>
                </div>

            </div>
        </nav>
    </div>

    <main class="page-wrap">

        <?php
        // ----- Database connection & data fetching -----
        include 'dbconnect.php';

        $participants = [];
        $total = $totalClubs = $avgPower = $avgDistance = 0;
        $clubOptions = [];
        $dbError = null;

        try {
            $conn = new PDO("mysql:host=$db_servername;port=$db_port;dbname=$db_database", $db_username, $db_password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Fetch participants with club names
            $stmt = $conn->prepare("SELECT p.id, p.firstname, p.surname, p.email, p.power_output, p.distance, c.name AS club_name 
                                    FROM participant p 
                                    LEFT JOIN club c ON p.club_id = c.id 
                                    ORDER BY p.surname ASC, p.firstname ASC");
            $stmt->execute();
            $participants = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Statistics
            $total = count($participants);
            $clubStmt = $conn->query("SELECT COUNT(DISTINCT club_id) FROM participant WHERE club_id IS NOT NULL");
            $totalClubs = (int)$clubStmt->fetchColumn();

            $powerStmt = $conn->query("SELECT AVG(power_output) FROM participant WHERE power_output > 0");
            $avgPower = round((float)$powerStmt->fetchColumn(), 1);

            $distStmt = $conn->query("SELECT AVG(distance) FROM participant WHERE distance > 0");
            $avgDistance = round((float)$distStmt->fetchColumn(), 1);

            // Club list for filter
            $clubList = $conn->query("SELECT id, name FROM club ORDER BY name");
            $clubOptions = $clubList->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            $dbError = $e->getMessage();
        }
        ?>

        <?php if ($dbError): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <strong>Database error:</strong> <?= htmlspecialchars($dbError) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- ====== Dashboard Header ====== -->
        <div class="page-header">
            <div>
                <h1><i class="bi bi-people-fill text-primary" style="color:var(--color-accent) !important;"></i> Participants</h1>
                <p class="lead">Manage all cycling event participants from one place.</p>
            </div>
        </div>

        <!-- ====== Statistics Cards ====== -->
        <div class="row g-4 mb-4">
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <span class="stat-icon"><i class="bi bi-people"></i></span>
                    </div>
                    <div class="stat-number"><?= $total ?></div>
                    <div class="stat-label">Total Participants</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <span class="stat-icon"><i class="bi bi-building"></i></span>
                    </div>
                    <div class="stat-number"><?= $totalClubs ?></div>
                    <div class="stat-label">Total Clubs</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <span class="stat-icon"><i class="bi bi-lightning-fill"></i></span>
                    </div>
                    <div class="stat-number"><?= $avgPower ?: '—' ?></div>
                    <div class="stat-label">Avg Power (W)</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <span class="stat-icon"><i class="bi bi-speedometer2"></i></span>
                    </div>
                    <div class="stat-number"><?= $avgDistance ?: '—' ?></div>
                    <div class="stat-label">Avg Distance (KM)</div>
                </div>
            </div>
        </div>

        <!-- ====== Toolbar ====== -->
        <div class="toolbar">
            <div class="row g-2 align-items-center">
                <div class="col-md-5 col-lg-4">
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control border-start-0" id="searchInput" placeholder="Search participants…" aria-label="Search">
                    </div>
                </div>
                <div class="col-md-3 col-lg-2">
                    <select class="form-select" id="clubFilter">
                        <option value="">All Clubs</option>
                        <?php foreach ($clubOptions as $club): ?>
                            <option value="<?= htmlspecialchars($club['name']) ?>"><?= htmlspecialchars($club['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3 col-lg-2">
                    <select class="form-select" id="sortSelect">
                        <option value="name_asc">Name (A–Z)</option>
                        <option value="name_desc">Name (Z–A)</option>
                        <option value="power_desc">Power (High)</option>
                        <option value="power_asc">Power (Low)</option>
                        <option value="distance_desc">Distance (High)</option>
                        <option value="distance_asc">Distance (Low)</option>
                    </select>
                </div>
                <div class="col-md-1 col-lg-2 text-md-end">
                    <button class="btn btn-outline-secondary w-100" id="clearFilters">
                        <i class="bi bi-arrow-counterclockwise"></i> Clear
                    </button>
                </div>
            </div>
        </div>

        <!-- ====== Participants Table (desktop) ====== -->
        <div class="table-container d-none d-md-block">
            <div class="table-responsive" style="max-height: 600px; overflow-y: auto;">
                <table class="table table-custom" id="participantTable">
                    <thead>
                        <tr>
                            <th style="width: 60px;">ID</th>
                            <th style="min-width: 180px;">Participant</th>
                            <th>Email</th>
                            <th>Club</th>
                            <th>Power</th>
                            <th>Distance</th>
                            <th class="text-center" style="min-width: 80px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        <?php if (!empty($participants)): ?>
                            <?php foreach ($participants as $row): ?>
                                <tr class="participant-row" data-id="<?= $row['id'] ?>" 
                                    data-name="<?= strtolower($row['firstname'] . ' ' . $row['surname']) ?>"
                                    data-club="<?= htmlspecialchars($row['club_name'] ?? '') ?>"
                                    data-power="<?= $row['power_output'] ?>"
                                    data-distance="<?= $row['distance'] ?>">
                                    <td><?= $row['id'] ?></td>
                                    <td><span class="participant-name"><?= htmlspecialchars($row['firstname'] . ' ' . $row['surname']) ?></span></td>
                                    <td><?= htmlspecialchars($row['email']) ?></td>
                                    <td><span class="badge-club"><?= htmlspecialchars($row['club_name'] ?? 'N/A') ?></span></td>
                                    <td><span class="stat-value"><i class="bi bi-lightning-fill"></i> <?= $row['power_output'] ?> W</span></td>
                                    <td><span class="stat-value"><i class="bi bi-speedometer2"></i> <?= $row['distance'] ?> KM</span></td>
                                    <td class="text-center">
                                        <a href="edit_participant.php?id=<?= $row['id'] ?>" class="action-btn edit" data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil"></i></a>
                                        <a href="delete.php?id=<?= $row['id'] ?>" class="action-btn delete" data-bs-toggle="tooltip" title="Delete" onclick="return confirm('Delete <?= addslashes($row['firstname'] . ' ' . $row['surname']) ?>? This cannot be undone.')"><i class="bi bi-trash3"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="7" class="empty-state">
                                <i class="bi bi-people"></i>
                                <h5>No participants found</h5>
                                <p class="text-muted">Get started by adding your first participant.</p>
                                <a href="add_participant.php" class="btn btn-primary-custom mt-2"><i class="bi bi-plus-lg"></i> Add First Participant</a>
                            </td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ====== Mobile Cards (visible on < md) ====== -->
        <div class="d-md-none" id="mobileCardContainer">
            <?php if (!empty($participants)): ?>
                <?php foreach ($participants as $row): ?>
                    <div class="participant-card" data-id="<?= $row['id'] ?>"
                         data-name="<?= strtolower($row['firstname'] . ' ' . $row['surname']) ?>"
                         data-club="<?= htmlspecialchars($row['club_name'] ?? '') ?>"
                         data-power="<?= $row['power_output'] ?>"
                         data-distance="<?= $row['distance'] ?>">
                        <div class="card-header">
                            <span class="participant-name">#<?= $row['id'] ?> <?= htmlspecialchars($row['firstname'] . ' ' . $row['surname']) ?></span>
                        </div>
                        <div class="card-body">
                            <span class="info-item"><i class="bi bi-envelope"></i> <?= htmlspecialchars($row['email']) ?></span>
                            <span class="info-item"><i class="bi bi-building"></i> <span class="badge-club"><?= htmlspecialchars($row['club_name'] ?? 'N/A') ?></span></span>
                            <span class="info-item"><i class="bi bi-lightning-fill"></i> <?= $row['power_output'] ?> W</span>
                            <span class="info-item"><i class="bi bi-speedometer2"></i> <?= $row['distance'] ?> KM</span>
                        </div>
                        <div class="card-actions">
                            <a href="edit_participant.php?id=<?= $row['id'] ?>" class="action-btn edit" data-bs-toggle="tooltip" title="Edit"><i class="bi bi-pencil"></i></a>
                            <a href="delete.php?id=<?= $row['id'] ?>" class="action-btn delete" data-bs-toggle="tooltip" title="Delete" onclick="return confirm('Delete <?= addslashes($row['firstname'] . ' ' . $row['surname']) ?>? This cannot be undone.')"><i class="bi bi-trash3"></i></a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <i class="bi bi-people"></i>
                    <h5>No participants found</h5>
                    <p class="text-muted">Get started by adding your first participant.</p>
                    <a href="add_participant.php" class="btn btn-primary-custom mt-2"><i class="bi bi-plus-lg"></i> Add First Participant</a>
                </div>
            <?php endif; ?>
        </div>

    </main>

    <!-- FOOTER (same markup/classes as index.html) -->
    <footer class="ch-footer">
        <div class="container">
            <span id="ch-year">2026</span> Cit-E Cycling. All Rights Reserved.
        </div>
    </footer>

    <!-- Bootstrap JS + Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Init tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (el) {
                return new bootstrap.Tooltip(el);
            });

            /* ---------- 1. Navbar scroll state ---------- */
            var navWrapper = document.getElementById('navWrapper');
            var ticking = false;

            function updateNavbar() {
                if (window.scrollY > 30) {
                    navWrapper.classList.add('scrolled');
                } else {
                    navWrapper.classList.remove('scrolled');
                }
                ticking = false;
            }

            window.addEventListener('scroll', function () {
                if (!ticking) {
                    window.requestAnimationFrame(updateNavbar);
                    ticking = true;
                }
            }, { passive: true });

            /* ---------- 2. Auto-close mobile menu after tapping a link ---------- */
            var navCollapseEl = document.getElementById('chNavCollapse');
            if (navCollapseEl) {
                var bsCollapse = null;
                navCollapseEl.querySelectorAll('a').forEach(function (link) {
                    link.addEventListener('click', function () {
                        if (navCollapseEl.classList.contains('show') && window.bootstrap) {
                            bsCollapse = window.bootstrap.Collapse.getOrCreateInstance(navCollapseEl);
                            bsCollapse.hide();
                        }
                    });
                });
            }

            /* ---------- 3. Footer year stays current automatically ---------- */
            var yearEl = document.getElementById('ch-year');
            if (yearEl) {
                yearEl.textContent = new Date().getFullYear();
            }

            // ---------- Filter / Sort logic ----------
            const searchInput = document.getElementById('searchInput');
            const clubFilter = document.getElementById('clubFilter');
            const sortSelect = document.getElementById('sortSelect');
            const clearBtn = document.getElementById('clearFilters');

            function applyFilters() {
                const searchTerm = searchInput.value.toLowerCase().trim();
                const clubTerm = clubFilter.value.toLowerCase().trim();
                const sortKey = sortSelect.value;

                // Select only rows that have data attributes (skip empty state rows)
                const allRows = Array.from(document.querySelectorAll('#tableBody tr.participant-row'));
                const allCards = Array.from(document.querySelectorAll('#mobileCardContainer .participant-card'));

                // 1. Apply visibility filter
                allRows.forEach(row => {
                    const name = row.dataset.name || '';
                    const club = row.dataset.club || '';
                    const matchesSearch = name.includes(searchTerm);
                    const matchesClub = clubTerm === '' || club.toLowerCase() === clubTerm;
                    row.style.display = (matchesSearch && matchesClub) ? '' : 'none';
                });
                allCards.forEach(card => {
                    const name = card.dataset.name || '';
                    const club = card.dataset.club || '';
                    const matchesSearch = name.includes(searchTerm);
                    const matchesClub = clubTerm === '' || club.toLowerCase() === clubTerm;
                    card.style.display = (matchesSearch && matchesClub) ? '' : 'none';
                });

                // 2. Sort all rows and cards (including hidden ones) based on sortKey
                function sortElements(elements, key) {
                    return elements.sort((a, b) => {
                        const aName = a.dataset.name || '';
                        const bName = b.dataset.name || '';
                        const aPower = parseFloat(a.dataset.power) || 0;
                        const bPower = parseFloat(b.dataset.power) || 0;
                        const aDist = parseFloat(a.dataset.distance) || 0;
                        const bDist = parseFloat(b.dataset.distance) || 0;
                        switch (key) {
                            case 'name_asc': return aName.localeCompare(bName);
                            case 'name_desc': return bName.localeCompare(aName);
                            case 'power_desc': return bPower - aPower;
                            case 'power_asc': return aPower - bPower;
                            case 'distance_desc': return bDist - aDist;
                            case 'distance_asc': return aDist - bDist;
                            default: return 0;
                        }
                    });
                }

                const sortedRows = sortElements(allRows, sortKey);
                const sortedCards = sortElements(allCards, sortKey);

                // 3. Reorder DOM
                const tbody = document.querySelector('#tableBody');
                tbody.innerHTML = '';
                if (sortedRows.length === 0) {
                    // No participants at all (database empty) – show empty state
                    tbody.innerHTML = `
                        <tr><td colspan="7" class="empty-state">
                            <i class="bi bi-people"></i>
                            <h5>No participants found</h5>
                            <p class="text-muted">Get started by adding your first participant.</p>
                            <a href="add_participant.php" class="btn btn-primary-custom mt-2"><i class="bi bi-plus-lg"></i> Add First Participant</a>
                        </td></tr>
                    `;
                } else {
                    // Append sorted rows
                    sortedRows.forEach(row => tbody.appendChild(row));
                    // After appending, check if any row is visible; if not, show a "no matches" message
                    const visibleRows = sortedRows.filter(row => row.style.display !== 'none');
                    if (visibleRows.length === 0) {
                        tbody.innerHTML = `
                            <tr><td colspan="7" class="empty-state">
                                <i class="bi bi-people"></i>
                                <h5>No participants match</h5>
                                <p class="text-muted">Try adjusting your filters.</p>
                            </td></tr>
                        `;
                    }
                }

                // Same for cards
                const cardContainer = document.getElementById('mobileCardContainer');
                cardContainer.innerHTML = '';
                if (sortedCards.length === 0) {
                    cardContainer.innerHTML = `
                        <div class="empty-state">
                            <i class="bi bi-people"></i>
                            <h5>No participants found</h5>
                            <p class="text-muted">Get started by adding your first participant.</p>
                            <a href="add_participant.php" class="btn btn-primary-custom mt-2"><i class="bi bi-plus-lg"></i> Add First Participant</a>
                        </div>
                    `;
                } else {
                    sortedCards.forEach(card => cardContainer.appendChild(card));
                    const visibleCards = sortedCards.filter(card => card.style.display !== 'none');
                    if (visibleCards.length === 0) {
                        cardContainer.innerHTML = `
                            <div class="empty-state">
                                <i class="bi bi-people"></i>
                                <h5>No participants match</h5>
                                <p class="text-muted">Try adjusting your filters.</p>
                            </div>
                        `;
                    }
                }

                // Re-init tooltips after DOM changes
                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                tooltipTriggerList.map(function (el) {
                    return new bootstrap.Tooltip(el);
                });
            }

            searchInput.addEventListener('input', applyFilters);
            clubFilter.addEventListener('change', applyFilters);
            sortSelect.addEventListener('change', applyFilters);
            clearBtn.addEventListener('click', function() {
                searchInput.value = '';
                clubFilter.value = '';
                sortSelect.value = 'name_asc';
                applyFilters();
            });

            applyFilters(); // initial run
        });
    </script>
</body>
</html>