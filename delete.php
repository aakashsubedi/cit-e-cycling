<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: admin_login.html");
    exit();
}
$currentPage = 'view_participants_edit_delete.php'; // Keep Participants active in navigation
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Delete Participant | Cit-E Cycling</title>

    <!-- Performance: preconnect to font hosts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Google Fonts: Poppins (display) + Inter (body) — same pairing as the main site -->
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap"
        rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        /* ── Custom overrides (consistent with other pages) ── */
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
            --danger: #dc3545;
            --danger-hover: #c82333;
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
            max-width: 820px;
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

        /* Alerts */
        .alert-custom {
            border-radius: var(--radius-md);
            padding: 1rem 1.25rem;
            margin-bottom: 1rem;
            border: 1px solid transparent;
        }
        .alert-success-custom {
            background: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
        }
        .alert-warning-custom {
            background: #fff3cd;
            border-color: #ffecb5;
            color: #664d03;
        }
        .alert-danger-custom {
            background: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
        }
        .alert-info-custom {
            background: #d1ecf1;
            border-color: #bee5eb;
            color: #0c5460;
        }

        /* Buttons */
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
        .btn-danger-custom {
            background: var(--danger);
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
            box-shadow: 0 4px 14px rgba(220, 53, 69, 0.25);
        }
        .btn-danger-custom:hover {
            background: var(--danger-hover);
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(220, 53, 69, 0.35);
        }

        /* Delete confirmation box */
        .delete-confirm-box {
            text-align: center;
            padding: 0.5rem 0;
        }
        .delete-confirm-box .warning-icon {
            font-size: 3.5rem;
            display: block;
            margin-bottom: 0.5rem;
            color: var(--danger);
        }
        .delete-confirm-box h4 {
            font-weight: 700;
            color: var(--color-primary-soft);
            margin-bottom: 0.5rem;
        }
        .delete-confirm-box p {
            color: #5f7a8c;
            font-size: 1.05rem;
            margin-bottom: 1.5rem;
        }

        .participant-preview {
            background: rgba(255, 255, 255, 0.5);
            border-radius: var(--radius-md);
            padding: 1.25rem 1.5rem;
            text-align: left;
            border: 1px solid rgba(255, 255, 255, 0.3);
            margin-bottom: 1.5rem;
        }
        .participant-preview p {
            margin-bottom: 0.3rem;
            color: #1a3a4a;
        }
        .participant-preview p strong {
            color: var(--color-primary-soft);
            font-weight: 600;
        }

        /* ---------- Logout button  ---------- */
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
            .page-wrap { padding-top: 100px; }
            .glass-card { padding: 1.25rem 1.1rem 1.5rem; }
            .card-header-custom { font-size: 1.1rem; }
            .delete-confirm-box .warning-icon { font-size: 2.8rem; }
            .btn-danger-custom, .btn-accent { width: 100%; justify-content: center; }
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
            <div class="col-lg-7 col-md-9">

                <div class="glass-card no-hover fade-in-up">

                    <?php
                    include 'dbconnect.php';

                    try {
                        $conn = new PDO("mysql:host=$db_servername;dbname=$db_database", $db_username, $db_password);
                        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                        // ── POST: confirmed deletion ──
                        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm_delete']) && isset($_POST['id'])) {
                            $id = intval($_POST['id']);

                            if ($id <= 0) {
                                echo '<div class="card-header-custom"><span class="icon">⚠️</span> Error</div>';
                                echo '<div class="alert-custom alert-danger-custom">Invalid participant ID.</div>';
                            } else {
                                $stmt = $conn->prepare("DELETE FROM participant WHERE id = :id");
                                $stmt->bindParam(':id', $id, PDO::PARAM_INT);
                                $stmt->execute();

                                if ($stmt->rowCount() > 0) {
                                    echo '<div class="card-header-custom"><span class="icon">✅</span> Participant Deleted</div>';
                                    echo '<div class="alert-custom alert-success-custom">The participant has been successfully removed from the system.</div>';
                                } else {
                                    echo '<div class="card-header-custom"><span class="icon">⚠️</span> Not Found</div>';
                                    echo '<div class="alert-custom alert-warning-custom">No participant found with that ID. They may have already been deleted.</div>';
                                }
                            }
                            echo '<a href="view_participants_edit_delete.php" class="btn btn-accent"><i class="bi bi-arrow-left"></i> Back to Participants</a>';
                        }
                        // ── GET: show confirmation ──
                        elseif (isset($_GET['id'])) {
                            $id = intval($_GET['id']);

                            if ($id <= 0) {
                                echo '<div class="card-header-custom"><span class="icon">⚠️</span> Error</div>';
                                echo '<div class="alert-custom alert-danger-custom">Invalid participant ID.</div>';
                                echo '<a href="view_participants_edit_delete.php" class="btn btn-outline-accent"><i class="bi bi-arrow-left"></i> Back to Participants</a>';
                            } else {
                                $stmt = $conn->prepare("SELECT * FROM participant WHERE id = :id");
                                $stmt->bindParam(':id', $id, PDO::PARAM_INT);
                                $stmt->execute();
                                $participant = $stmt->fetch(PDO::FETCH_ASSOC);

                                if ($participant) {
                                    // ── Confirmation UI ──
                                    echo '<div class="delete-confirm-box">';
                                    echo '<span class="warning-icon"><i class="bi bi-exclamation-triangle-fill"></i></span>';
                                    echo '<h4>Confirm Deletion</h4>';
                                    echo '<p>Are you sure you want to permanently delete the following participant? This action cannot be undone.</p>';

                                    // Participant details preview
                                    echo '<div class="participant-preview">';
                                    echo '<p><strong>Name:</strong> ' . htmlspecialchars($participant['firstname']) . ' ' . htmlspecialchars($participant['surname']) . '</p>';
                                    echo '<p><strong>Email:</strong> ' . htmlspecialchars($participant['email']) . '</p>';
                                    echo '<p><strong>Power Output:</strong> ' . htmlspecialchars($participant['power_output']) . ' W</p>';
                                    echo '<p><strong>Distance:</strong> ' . htmlspecialchars($participant['distance']) . ' KM</p>';
                                    echo '</div>';

                                    echo '<form method="POST" action="delete.php">';
                                    echo '<input type="hidden" name="id" value="' . htmlspecialchars($participant['id']) . '">';
                                    echo '<input type="hidden" name="confirm_delete" value="1">';
                                    echo '<div class="d-flex gap-2 justify-content-center flex-wrap">';
                                    echo '<button type="submit" class="btn btn-danger-custom"><i class="bi bi-trash-fill"></i> Yes, Delete Permanently</button>';
                                    echo '<a href="view_participants_edit_delete.php" class="btn btn-outline-secondary"><i class="bi bi-x-lg"></i> Cancel</a>';
                                    echo '</div>';
                                    echo '</form>';
                                    echo '</div>';
                                } else {
                                    echo '<div class="card-header-custom"><span class="icon">⚠️</span> Not Found</div>';
                                    echo '<div class="alert-custom alert-warning-custom">No participant found with ID ' . htmlspecialchars($id) . '.</div>';
                                    echo '<a href="view_participants_edit_delete.php" class="btn btn-outline-accent"><i class="bi bi-arrow-left"></i> Back to Participants</a>';
                                }
                            }
                        } else {
                            // No ID or POST
                            echo '<div class="card-header-custom"><span class="icon">⚠️</span> Invalid Access</div>';
                            echo '<div class="alert-custom alert-warning-custom">No participant specified for deletion.</div>';
                            echo '<a href="view_participants_edit_delete.php" class="btn btn-outline-accent"><i class="bi bi-arrow-left"></i> Back to Participants</a>';
                        }
                    } catch (PDOException $e) {
                        echo '<div class="card-header-custom"><span class="icon">❌</span> Error</div>';
                        echo '<div class="alert-custom alert-danger-custom">Database error: ' . htmlspecialchars($e->getMessage()) . '</div>';
                        echo '<a href="view_participants_edit_delete.php" class="btn btn-outline-accent"><i class="bi bi-arrow-left"></i> Back to Participants</a>';
                    }
                    ?>

                </div> <!-- /glass-card -->

            </div> <!-- /col -->
        </div> <!-- /row -->
    </main>

    <!-- FOOTER (same markup/classes as index.html) -->
    <footer class="ch-footer">
        <div class="container">
            <span id="ch-year">2026</span> Cit-E Cycling. All Rights Reserved.
        </div>
    </footer>

    <!-- Bootstrap 5 JS bundle (powers the mobile navbar collapse) -->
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