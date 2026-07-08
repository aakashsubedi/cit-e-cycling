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
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Search Participants & Clubs | Cit-E Cycling</title>
    <meta name="description" content="Search for participants or clubs in the Cit-E Cycling event." />
    
    <!-- Performance: preconnect to font hosts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Google Fonts: Poppins (display) + Inter (body) — same pairing as the main site -->
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    
    <!-- Shared site stylesheet -->
    <link rel="stylesheet" href="style.css" />
    
    <style>
        /* ── Custom overrides & enhancements ── */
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
            max-width: 820px;
            margin: 0 auto;
            width: 100%;
        }

        /* ── Page header ── */
        .page-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }
        .page-header h1 {
            font-weight: 700;
            font-size: 2.1rem;
            color: var(--color-primary-soft);
            letter-spacing: -0.5px;
        }
        .page-header h1 .highlight {
            color: var(--color-accent);
        }
        .page-header p {
            color: var(--color-muted);
            font-size: 1.05rem;
            max-width: 480px;
            margin: 0.25rem auto 0;
        }

        /* ── Glass cards ── */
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

        /* subtle accent stripe */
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
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--color-primary-soft);
            margin-bottom: 0.4rem;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }
        .card-header-custom .icon {
            font-size: 1.6rem;
            line-height: 1;
        }

        .card-subtext {
            color: var(--color-muted);
            font-size: 0.95rem;
            margin-bottom: 1.25rem;
            padding-left: 2.2rem;
        }

        /* ── Form elements ── */
        .form-label {
            font-weight: 600;
            color: var(--color-primary-soft);
            font-size: 0.92rem;
            margin-bottom: 0.3rem;
        }
        .form-label .text-danger {
            font-weight: 700;
        }

        .input-group-custom {
            position: relative;
        }
        .input-group-custom .form-control {
            height: 52px;
            padding-left: 48px;
            font-size: 1rem;
            border-radius: var(--radius-md);
            border: 1.5px solid #dde6ed;
            background: #ffffffcc;
            backdrop-filter: blur(4px);
            transition: border-color 0.25s, box-shadow 0.25s;
        }
        .input-group-custom .form-control:focus {
            border-color: var(--color-accent);
            box-shadow: 0 0 0 4px rgba(15, 14, 71, 0.15);
            background: #fff;
        }
        .input-group-custom .form-control.is-invalid {
            border-color: #dc3545;
            box-shadow: 0 0 0 4px rgba(220, 53, 69, 0.12);
        }

        .input-group-custom .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1.25rem;
            color: #8aa3b6;
            pointer-events: none;
            z-index: 5;
            line-height: 1;
            transition: color 0.25s;
        }
        .input-group-custom .form-control:focus~.input-icon {
            color: var(--color-accent);
        }

        .invalid-feedback {
            font-weight: 500;
            font-size: 0.85rem;
            margin-top: 0.4rem;
        }

        /* ── Buttons ── */
        .btn-accent {
            background: var(--color-accent);
            border: none;
            color: #fff;
            font-weight: 600;
            padding: 0.7rem 2rem;
            border-radius: 50px;
            font-size: 0.95rem;
            letter-spacing: 0.3px;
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
        .btn-accent:active {
            transform: scale(0.97);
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

        /* ── Spacing between cards ── */
        .card-gap {
            margin-bottom: 1.75rem;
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

        /* ── Responsive ── */
        @media (max-width: 640px) {
            .page-wrap {
                padding-left: 20px;
                padding-right: 20px;
            }
        }
        @media (max-width: 576px) {
            .page-header h1 {
                font-size: 1.6rem;
            }
            .glass-card {
                padding: 1.25rem 1.1rem 1.5rem;
            }
            .card-header-custom {
                font-size: 1.05rem;
            }
            .card-subtext {
                padding-left: 0;
                font-size: 0.88rem;
            }
            .input-group-custom .form-control {
                height: 46px;
                font-size: 0.95rem;
                padding-left: 42px;
            }
            .input-group-custom .input-icon {
                left: 13px;
                font-size: 1.1rem;
            }
            .btn-accent {
                width: 100%;
                justify-content: center;
                padding: 0.65rem 1.5rem;
            }
        }

        @media (min-width: 577px) and (max-width: 768px) {
            .glass-card {
                padding: 1.5rem 1.5rem 1.75rem;
            }
        }

        /* small tweak for the "was-validated" state */
        .was-validated .input-group-custom .form-control:invalid {
            border-color: #dc3545;
        }
        .was-validated .input-group-custom .form-control:invalid~.input-icon {
            color: #dc3545;
        }
        .was-validated .input-group-custom .form-control:valid {
            border-color: #198754;
        }
        .was-validated .input-group-custom .form-control:valid~.input-icon {
            color: #198754;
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

        <!-- Page Header -->
        <div class="page-header fade-in-up">
            <h1>🔎 Search <span class="highlight">Participants</span> or <span class="highlight">Clubs</span></h1>
            <p>Find individual riders or view club rosters &amp; stats</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-12">

                <!-- ─── PARTICIPANT SEARCH ─── -->
                <div class="glass-card no-hover fade-in-up card-gap">
                    <div class="card-header-custom">
                        <span class="icon">👤</span> Search for a Participant
                    </div>
                    <p class="card-subtext">Search by first name or surname to find an individual rider.</p>

                    <form id="participantSearchForm" action="search_result.php" method="POST" novalidate>
                        <div class="mb-3">
                            <label for="participantSearch" class="form-label">
                                First Name or Surname <span class="text-danger">*</span>
                            </label>
                            <div class="input-group-custom">
                                <input type="text"
                                class="form-control"
                                id="participantSearch"
                                name="firstname"
                                placeholder="e.g. Lorette or Lamacraft"
                                required
                                minlength="1"
                                autocomplete="off" />
                                <span class="input-icon"><i class="bi bi-person-fill"></i></span>
                                <div class="invalid-feedback">Please enter a name to search for.</div>
                            </div>
                        </div>
                        <input type="hidden" name="participant" value="1" />
                        <button type="submit" class="btn btn-accent">
                            <i class="bi bi-search"></i> Search Participants
                        </button>
                    </form>
                </div>

                <!-- ─── CLUB SEARCH ─── -->
                <div class="glass-card no-hover fade-in-up fade-in-up-delay-1">
                    <div class="card-header-custom">
                        <span class="icon">🏢</span> Search for a Club / Team
                    </div>
                    <p class="card-subtext">Search by club name to see all members and aggregated statistics.</p>

                    <form id="clubSearchForm" action="search_result.php" method="POST" novalidate>
                        <div class="mb-3">
                            <label for="clubSearch" class="form-label">
                                Club Name <span class="text-danger">*</span>
                            </label>
                            <div class="input-group-custom">
                                <input type="text"
                                class="form-control"
                                id="clubSearch"
                                name="club"
                                placeholder="e.g. Roker Rollers"
                                required
                                minlength="1"
                                autocomplete="off" />
                                <span class="input-icon"><i class="bi bi-building"></i></span>
                                <div class="invalid-feedback">Please enter a club name to search for.</div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-accent">
                            <i class="bi bi-search"></i> Search Clubs
                        </button>
                    </form>
                </div>

                <!-- Back link -->
                <div class="text-center mt-4">
                    <a href="admin_menu.php" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left"></i> Back to Dashboard
                    </a>
                </div>

            </div><!-- /col -->
        </div><!-- /row -->
    </main><!-- /page-wrap -->

    <!-- FOOTER (same markup/classes as index.html) -->
    <footer class="ch-footer">
        <div class="container">
            <span id="ch-year">2026</span> Cit-E Cycling. All Rights Reserved.
        </div>
    </footer>

    <!-- ====== SCRIPTS ====== -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function() {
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

            // ── Bootstrap validation for all forms ──
            document.querySelectorAll('form').forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });

            // ── (Optional) Clear validation state on input ──
            document.querySelectorAll('.form-control').forEach(function(input) {
                input.addEventListener('input', function() {
                    const form = this.closest('form');
                    if (form && form.classList.contains('was-validated')) {
                        if (this.checkValidity()) {
                            this.classList.remove('is-invalid');
                            this.classList.add('is-valid');
                        } else {
                            this.classList.remove('is-valid');
                            this.classList.add('is-invalid');
                        }
                    }
                });
            });

        })();
    </script>

</body>
</html>