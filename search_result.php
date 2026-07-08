<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: admin_login.html");
    exit();
}
$currentPage = 'search_form.php'; // Keep Search active in navigation
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Search Results | Cit-E Cycling</title>
    
    <!-- Performance: preconnect to font hosts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Google Fonts: Poppins (display) + Inter (body) — same pairing as the main site -->
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Shared site stylesheet -->
    <link rel="stylesheet" href="style.css">
    
    <style>
        /* ── Custom overrides (same as search_form) ── */
        :root {
            --color-accent: #0f0e47;
            --color-accent-dark: #0a0930;
            --color-accent-light: #60A5FA;
            --primary-dark: #0b2b3b;
            --primary-accent: #0f0e47;
            --primary-accent-hover: #0a0930;
            --glass-bg: rgba(255, 255, 255, 0.75);
            --glass-border: rgba(255, 255, 255, 0.25);
            --shadow-soft: 0 12px 40px rgba(0, 0, 0, 0.08);
            --shadow-hover: 0 20px 60px rgba(0, 0, 0, 0.12);
            --radius-lg: 24px;
            --radius-md: 16px;
        }

        body {
            background: var(--color-bg-light);
            color: var(--color-primary-soft);
        }

        .page-wrap {
            padding-top: 150px;
            padding-bottom: 60px;
            padding-left: 40px;
            padding-right: 40px;
            max-width: 1100px;
            margin: 0 auto;
            width: 100%;
        }

        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--glass-border);
            border-radius: var(--radius-lg);
            padding: 1.75rem 2rem 2rem;
            box-shadow: var(--shadow-soft);
            transition: box-shadow 0.3s ease, transform 0.25s ease;
            position: relative;
            overflow: hidden;
        }
        .glass-card:hover {
            box-shadow: var(--shadow-hover);
            transform: translateY(-2px);
        }
        .glass-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--color-accent), var(--color-accent-light));
            border-radius: var(--radius-lg) var(--radius-lg) 0 0;
        }

        .card-header-custom {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--color-primary-soft);
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }
        .card-header-custom .icon {
            font-size: 1.8rem;
            line-height: 1;
        }

        .badge-accent {
            background: var(--color-accent);
            color: #fff;
            padding: 0.3rem 0.8rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.8rem;
            display: inline-block;
        }

        /* Tables */
        .table-custom {
            background: transparent;
            border-collapse: separate;
            border-spacing: 0 6px;
            width: 100%;
            font-size: 0.9rem;
        }
        .table-custom thead th {
            background: rgba(15, 23, 42, 0.06);
            color: var(--color-primary-soft);
            font-weight: 600;
            padding: 0.7rem 0.8rem;
            border-bottom: 2px solid rgba(37, 99, 235, 0.2);
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
        }
        .table-custom tbody tr {
            background: rgba(255, 255, 255, 0.5);
            backdrop-filter: blur(4px);
            border-radius: 10px;
            transition: background 0.2s;
        }
        .table-custom tbody tr:hover {
            background: rgba(255, 255, 255, 0.85);
        }
        .table-custom tbody td {
            padding: 0.7rem 0.8rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.03);
            vertical-align: middle;
            color: var(--color-primary-soft);
        }
        .table-custom tbody tr:last-child td {
            border-bottom: none;
        }
        .table-custom .badge-club {
            background: #eef2ff;
            color: #4338ca;
            padding: 0.2rem 0.7rem;
            border-radius: 50px;
            font-weight: 500;
            font-size: 0.75rem;
        }

        /* Stat cards */
        .stat-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(4px);
            border-radius: var(--radius-md);
            padding: 0.8rem 0.5rem;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .stat-card .stat-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--color-primary-soft);
            line-height: 1.2;
        }
        .stat-card .stat-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--color-muted);
            margin-top: 0.1rem;
        }

        /* Alerts */
        .alert-custom {
            border-radius: var(--radius-md);
            padding: 1rem 1.25rem;
            margin-bottom: 1rem;
            border: 1px solid transparent;
        }
        .alert-warning-custom {
            background: #fff3cd;
            border-color: #ffecb5;
            color: #664d03;
        }
        .alert-info-custom {
            background: #d1ecf1;
            border-color: #bee5eb;
            color: #0c5460;
        }
        .alert-danger-custom {
            background: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
        }

        .btn-accent {
            background: var(--color-accent);
            border: none;
            color: #fff;
            font-weight: 600;
            padding: 0.7rem 2rem;
            border-radius: 50px;
            font-size: 0.95rem;
            transition: background 0.25s, transform 0.15s, box-shadow 0.25s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 4px 14px rgba(15, 14, 71, 0.25);
        }
        .btn-accent:hover {
            background: var(--color-accent-dark);
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(15, 14, 71, 0.35);
        }

        .btn-outline-accent {
            background: transparent;
            border: 1.5px solid var(--color-accent);
            color: var(--color-accent);
            font-weight: 600;
            padding: 0.5rem 1.5rem;
            border-radius: 50px;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }
        .btn-outline-accent:hover {
            background: var(--color-accent);
            color: #fff;
            text-decoration: none;
        }

        .btn-outline-secondary {
            border-radius: 50px;
            padding: 0.5rem 1.5rem;
            font-weight: 500;
            border-color: #bcccd9;
            color: #3d5a6e;
            transition: all 0.2s;
        }
        .btn-outline-secondary:hover {
            background: #eaf0f6;
            border-color: #8aa3b6;
            color: #1a3a4a;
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

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in-up {
            animation: fadeInUp 0.55s ease forwards;
        }

        @media (max-width: 640px) {
            .page-wrap {
                padding-left: 20px;
                padding-right: 20px;
            }
        }
        @media (max-width: 576px) {
            .glass-card { padding: 1.25rem 1.1rem 1.5rem; }
            .card-header-custom { font-size: 1.1rem; }
            .stat-card .stat-value { font-size: 1.2rem; }
            .table-custom { font-size: 0.8rem; }
            .table-custom thead th, .table-custom tbody td { padding: 0.4rem 0.5rem; }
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

    <!-- ====== MAIN ====== -->
    <main class="page-wrap">
        <div class="row justify-content-center">
            <div class="col-lg-12">

                <!-- ====== RESULTS CARD ====== -->
                <div class="glass-card no-hover fade-in-up">

                    <?php
                    include 'dbconnect.php';

                    try {
                        $conn = new PDO("mysql:host=$db_servername;dbname=$db_database", $db_username, $db_password);
                        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                        // ── Participant Search ──
                        if (isset($_POST['participant']) && $_POST['participant'] == "1") {

                            $searchTerm = isset($_POST['firstname']) ? trim($_POST['firstname']) : '';

                            if (empty($searchTerm)) {
                                echo '<div class="card-header-custom"><span class="icon">⚠️</span> Validation Error</div>';
                                echo '<div class="alert-custom alert-warning-custom">Please enter a name to search for.</div>';
                                echo '<a href="search_form.php" class="btn btn-outline-accent"><i class="bi bi-arrow-left"></i> Search Again</a>';
                            } else {
                                echo '<div class="card-header-custom"><span class="icon">🔍</span> Participant Search Results</div>';
                                echo '<p class="text-secondary mb-3">Showing results for: <strong>"' . htmlspecialchars($searchTerm) . '"</strong></p>';

                                $likeTerm = '%' . $searchTerm . '%';
                                $stmt = $conn->prepare("SELECT p.*, c.name AS club_name 
                                                        FROM participant p 
                                                        LEFT JOIN club c ON p.club_id = c.id 
                                                        WHERE p.firstname LIKE :term1 OR p.surname LIKE :term2 
                                                        ORDER BY p.surname ASC, p.firstname ASC");
                                $stmt->bindParam(':term1', $likeTerm);
                                $stmt->bindParam(':term2', $likeTerm);
                                $stmt->execute();
                                $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                if (count($results) > 0) {
                                    echo '<p class="text-secondary mb-3"><span class="badge-accent">' . count($results) . ' result(s) found</span></p>';
                                    echo '<div class="table-responsive">';
                                    echo '<table class="table table-custom">';
                                    echo '<thead><tr>';
                                    echo '<th>ID</th>';
                                    echo '<th>First Name</th>';
                                    echo '<th>Surname</th>';
                                    echo '<th>Email</th>';
                                    echo '<th>Power (W)</th>';
                                    echo '<th>Distance (KM)</th>';
                                    echo '<th>Club</th>';
                                    echo '</tr></thead>';
                                    echo '<tbody>';
                                    foreach ($results as $row) {
                                        echo '<tr>';
                                        echo '<td>' . htmlspecialchars($row['id']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['firstname']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['surname']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['email']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['power_output']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['distance']) . '</td>';
                                        echo '<td><span class="badge-club">' . htmlspecialchars($row['club_name'] ?? 'N/A') . '</span></td>';
                                        echo '</tr>';
                                    }
                                    echo '</tbody></table>';
                                    echo '</div>';
                                } else {
                                    echo '<div class="alert-custom alert-info-custom">No participants found matching "' . htmlspecialchars($searchTerm) . '". Try a different search term.</div>';
                                }
                                echo '<div class="mt-3"><a href="search_form.php" class="btn btn-outline-accent"><i class="bi bi-search"></i> Search Again</a></div>';
                            }
                        } else {
                            // ── Club Search ──
                            $clubSearch = isset($_POST['club']) ? trim($_POST['club']) : '';

                            if (empty($clubSearch)) {
                                echo '<div class="card-header-custom"><span class="icon">⚠️</span> Validation Error</div>';
                                echo '<div class="alert-custom alert-warning-custom">Please enter a club name to search for.</div>';
                                echo '<a href="search_form.php" class="btn btn-outline-accent"><i class="bi bi-arrow-left"></i> Search Again</a>';
                            } else {
                                echo '<div class="card-header-custom"><span class="icon">🏢</span> Club Search Results</div>';
                                echo '<p class="text-secondary mb-3">Showing results for club: <strong>"' . htmlspecialchars($clubSearch) . '"</strong></p>';

                                $likeClub = '%' . $clubSearch . '%';
                                $stmtClub = $conn->prepare("SELECT * FROM club WHERE name LIKE :clubname");
                                $stmtClub->bindParam(':clubname', $likeClub);
                                $stmtClub->execute();
                                $clubs = $stmtClub->fetchAll(PDO::FETCH_ASSOC);

                                if (count($clubs) > 0) {
                                    foreach ($clubs as $club) {
                                        // Club header
                                        echo '<div class="mb-4 p-3" style="background: rgba(255,255,255,0.4); border-radius: var(--radius-md); border: 1px solid rgba(255,255,255,0.5);">';
                                        echo '<h4 style="color: var(--color-primary-soft); margin-bottom: 0.25rem;"><i class="bi bi-trophy-fill" style="color: var(--color-accent);"></i> ' . htmlspecialchars($club['name']) . '</h4>';
                                        echo '<p class="text-secondary mb-3"><i class="bi bi-geo-alt"></i> Location: <strong>' . htmlspecialchars($club['location']) . '</strong></p>';

                                        // Get members
                                        $stmtMembers = $conn->prepare("SELECT * FROM participant WHERE club_id = :club_id ORDER BY surname ASC, firstname ASC");
                                        $stmtMembers->bindParam(':club_id', $club['id'], PDO::PARAM_INT);
                                        $stmtMembers->execute();
                                        $members = $stmtMembers->fetchAll(PDO::FETCH_ASSOC);

                                        if (count($members) > 0) {
                                            // Stats
                                            $totalDistance = 0;
                                            $totalPower = 0;
                                            foreach ($members as $m) {
                                                $totalDistance += floatval($m['distance']);
                                                $totalPower += floatval($m['power_output']);
                                            }
                                            $memberCount = count($members);
                                            $avgDistance = $totalDistance / $memberCount;
                                            $avgPower = $totalPower / $memberCount;

                                            // Stats row
                                            echo '<div class="row g-2 mb-3">';
                                            echo '<div class="col-6 col-md-3"><div class="stat-card"><div class="stat-value">' . $memberCount . '</div><div class="stat-label">Members</div></div></div>';
                                            echo '<div class="col-6 col-md-3"><div class="stat-card"><div class="stat-value">' . number_format($totalDistance, 1) . '</div><div class="stat-label">Total KM</div></div></div>';
                                            echo '<div class="col-6 col-md-3"><div class="stat-card"><div class="stat-value">' . number_format($totalPower, 1) . '</div><div class="stat-label">Total Power (W)</div></div></div>';
                                            echo '<div class="col-6 col-md-3"><div class="stat-card"><div class="stat-value">' . number_format($avgDistance, 1) . '</div><div class="stat-label">Avg KM</div></div></div>';
                                            echo '</div>';

                                            // Additional stats row (avg power)
                                            echo '<div class="row g-2 mb-3">';
                                            echo '<div class="col-6 col-md-3 offset-md-3"><div class="stat-card"><div class="stat-value">' . number_format($avgPower, 1) . '</div><div class="stat-label">Avg Power (W)</div></div></div>';
                                            echo '</div>';

                                            // Members table
                                            echo '<h5 class="mt-3 mb-2" style="font-weight:600;"><i class="bi bi-people-fill"></i> Club Members</h5>';
                                            echo '<div class="table-responsive">';
                                            echo '<table class="table table-custom">';
                                            echo '<thead><tr>';
                                            echo '<th>ID</th>';
                                            echo '<th>First Name</th>';
                                            echo '<th>Surname</th>';
                                            echo '<th>Email</th>';
                                            echo '<th>Power (W)</th>';
                                            echo '<th>Distance (KM)</th>';
                                            echo '</tr></thead>';
                                            echo '<tbody>';
                                            foreach ($members as $member) {
                                                echo '<tr>';
                                                echo '<td>' . htmlspecialchars($member['id']) . '</td>';
                                                echo '<td>' . htmlspecialchars($member['firstname']) . '</td>';
                                                echo '<td>' . htmlspecialchars($member['surname']) . '</td>';
                                                echo '<td>' . htmlspecialchars($member['email']) . '</td>';
                                                echo '<td>' . htmlspecialchars($member['power_output']) . '</td>';
                                                echo '<td>' . htmlspecialchars($member['distance']) . '</td>';
                                                echo '</tr>';
                                            }
                                            echo '</tbody></table>';
                                            echo '</div>';
                                        } else {
                                            echo '<div class="alert-custom alert-info-custom">No members found in this club.</div>';
                                        }
                                        echo '</div>'; // end club card
                                    }
                                } else {
                                    echo '<div class="alert-custom alert-info-custom">No clubs found matching "' . htmlspecialchars($clubSearch) . '". Try a different search term.</div>';
                                }
                                echo '<div class="mt-3"><a href="search_form.php" class="btn btn-outline-accent"><i class="bi bi-search"></i> Search Again</a></div>';
                            }
                        }
                    } catch (PDOException $e) {
                        echo '<div class="card-header-custom"><span class="icon">❌</span> Database Error</div>';
                        echo '<div class="alert-custom alert-danger-custom">Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
                        echo '<a href="search_form.php" class="btn btn-outline-accent"><i class="bi bi-arrow-left"></i> Search Again</a>';
                    }
                    ?>

                </div> <!-- /glass-card -->

                <!-- Back link -->
                <div class="text-center mt-4">
                    <a href="admin_menu.php" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left"></i> Back to Dashboard
                    </a>
                </div>

            </div> <!-- /col -->
        </div> <!-- /row -->
    </main>

    <!-- FOOTER (same markup/classes as index.html) -->
    <footer class="ch-footer">
        <div class="container">
            <span id="ch-year">2026</span> Cit-E Cycling. All Rights Reserved.
        </div>
    </footer>

    <!-- ====== SCRIPTS ====== -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            'use strict';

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

        })();
    </script>
</body>
</html>