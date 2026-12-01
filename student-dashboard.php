
<?php
session_start();

/*
|--------------------------------------------------------------------------
| PARCELPOINT - PREMIUM STUDENT DASHBOARD
|--------------------------------------------------------------------------
| Interface development with temporary sample data.
| Database integration will be added later.
*/

$student = [
    'name' => $_SESSION['user_full_name'] ?? 'Aina Yusuf',
    'email' => $_SESSION['user_email'] ?? 'aina@example.com',
    'college' => $_SESSION['college_name'] ?? 'Kolej Allamanda'
];

// Temporary sample parcel records
$allParcels = [
    [
        'id' => 'PP001',
        'college' => 'Kolej Allamanda',
        'rack' => 'A-01',
        'status' => 'Ready for Collection',
        'received' => '30 Nov 2026',
        'collected' => '-'
    ],
    [
        'id' => 'PP002',
        'college' => 'Kolej Allamanda',
        'rack' => 'A-03',
        'status' => 'Ready for Collection',
        'received' => '29 Nov 2026',
        'collected' => '-'
    ],
    [
        'id' => 'PP003',
        'college' => 'Kolej Allamanda',
        'rack' => 'A-05',
        'status' => 'Collected',
        'received' => '27 Nov 2026',
        'collected' => '28 Nov 2026'
    ],
    [
        'id' => 'PP004',
        'college' => 'Kolej Cempaka',
        'rack' => 'C-01',
        'status' => 'Ready for Collection',
        'received' => '29 Nov 2026',
        'collected' => '-'
    ],
    [
        'id' => 'PP005',
        'college' => 'Kolej Rafflesia',
        'rack' => 'R-01',
        'status' => 'Collected',
        'received' => '26 Nov 2026',
        'collected' => '27 Nov 2026'
    ]
];

// Show only parcels belonging to the student's college
$parcels = array_values(array_filter(
    $allParcels,
    function ($parcel) use ($student) {
        return $parcel['college'] === $student['college'];
    }
));

// Calculate parcel statistics
$totalParcels = count($parcels);

$readyCount = count(array_filter($parcels, function ($parcel) {
    return $parcel['status'] === 'Ready for Collection';
}));

$collectedCount = count(array_filter($parcels, function ($parcel) {
    return $parcel['status'] === 'Collected';
}));

$initial = strtoupper(substr($student['name'], 0, 1));

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ParcelPoint | Student Dashboard</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #102A43;
            --navy-light: #193F5F;
            --teal: #17617A;
            --teal-light: #EAF3F6;

            --gold: #C9A35B;

            --background: #F4F7FA;
            --white: #FFFFFF;

            --text: #243B53;
            --muted: #64788D;
            --border: #E2E9F0;

            --green: #21845B;
            --orange: #A66C16;
            --purple: #7258A5;

            --shadow: 0 8px 26px rgba(16, 42, 67, 0.055);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--background);
            color: var(--text);
            min-height: 100vh;
            font-size: 14px;
        }

        button, a {
            font-family: inherit;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        /* SVG ICON STANDARD */

        .icon-svg {
            width: 25px;
            height: 25px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* SIDEBAR */

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 258px;
            height: 100vh;
            background: var(--navy);
            padding: 27px 19px;
            display: flex;
            flex-direction: column;
            z-index: 100;
            transition: transform 0.3s ease;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 9px 27px;
            border-bottom: 1px solid rgba(255,255,255,0.13);
        }

        .brand img {
            width: 46px;
            height: 46px;
            object-fit: contain;
            background: white;
            border-radius: 11px;
            padding: 4px;
        }

        .brand h2 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: white;
            font-size: 19px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .brand p {
            color: #B5C6D5;
            font-size: 10px;
            letter-spacing: 1px;
            margin-top: 3px;
        }

        .nav-label {
            color: #A5B8C9;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            padding: 29px 12px 13px;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            border-radius: 10px;
            color: #D1DCE6;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s;
        }

        .nav-item .icon-svg {
            width: 21px;
            height: 21px;
            flex-shrink: 0;
        }

        .nav-item:hover {
            background: rgba(255,255,255,0.09);
            color: white;
        }

        .nav-item.active {
            background: #1B5B72;
            color: white;
            box-shadow: inset 3px 0 var(--gold);
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid rgba(255,255,255,0.13);
            padding-top: 17px;
        }

        .logout-link {
            color: #F0C2C2;
        }

        .logout-link:hover {
            background: rgba(255,255,255,0.09);
            color: white;
        }

        .sidebar-note {
            padding: 17px 12px 0;
            color: #A5B8C9;
            font-size: 10px;
            line-height: 1.8;
        }

        /* MAIN CONTENT */

        .main-content {
            margin-left: 258px;
            padding: 32px 38px;
            min-height: 100vh;
        }

        /* TOP HEADER */

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .page-heading h1 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--navy);
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -0.7px;
        }

        .page-heading p {
            color: var(--muted);
            font-size: 13px;
            margin-top: 6px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .date-display {
            background: white;
            border: 1px solid var(--border);
            padding: 11px 15px;
            border-radius: 9px;
            color: var(--muted);
            font-size: 12px;
            font-weight: 500;
        }

        .profile-shortcut {
            display: flex;
            align-items: center;
            gap: 11px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 8px 13px;
            transition: 0.2s;
        }

        .profile-shortcut:hover {
            border-color: #B7C9D8;
            box-shadow: var(--shadow);
        }

        .profile-avatar {
            width: 39px;
            height: 39px;
            border-radius: 50%;
            background: var(--teal-light);
            color: var(--teal);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 700;
        }

        .profile-info strong {
            display: block;
            color: var(--navy);
            font-size: 12px;
            font-weight: 700;
        }

        .profile-info span {
            display: block;
            color: var(--muted);
            font-size: 10px;
            margin-top: 4px;
        }

        /* WELCOME BANNER */

        .welcome-banner {
            position: relative;
            overflow: hidden;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 25px;
            background: linear-gradient(115deg, #102A43, #17617A);
            color: white;
            border-radius: 17px;
            padding: 34px 37px;
            margin-bottom: 32px;
            box-shadow: 0 12px 28px rgba(16,42,67,0.10);
        }

        .welcome-content {
            position: relative;
            z-index: 2;
        }

        .welcome-label {
            color: #E0C78D;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            margin-bottom: 12px;
        }

        .welcome-banner h2 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 23px;
            font-weight: 800;
            letter-spacing: -0.5px;
            margin-bottom: 9px;
        }

        .welcome-banner p {
            color: #E0EAF1;
            font-size: 13px;
            line-height: 1.7;
        }

        .banner-decoration {
            position: relative;
            z-index: 2;
            width: 94px;
            height: 94px;
            flex-shrink: 0;
            border: 1px solid rgba(255,255,255,0.28);
            background: rgba(255,255,255,0.08);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .banner-decoration .icon-svg {
            width: 46px;
            height: 46px;
            color: #E7D4A6;
            stroke-width: 1.5;
        }

        .banner-circle {
            position: absolute;
            width: 230px;
            height: 230px;
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 50%;
            right: -55px;
            top: -80px;
        }

        .banner-circle::after {
            content: "";
            position: absolute;
            width: 155px;
            height: 155px;
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 50%;
            top: 36px;
            left: 36px;
        }

        /* SECTION HEADINGS */

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 17px;
        }

        .section-heading h2 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--navy);
            font-size: 17px;
            font-weight: 800;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 12px;
            margin-top: 5px;
        }

        /* STATISTICS */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 23px;
            min-width: 0;
            transition: 0.25s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow);
            border-color: #C6D5E1;
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 19px;
        }

        .stat-icon {
            width: 51px;
            height: 51px;
            border-radius: 13px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .stat-icon .icon-svg {
            width: 27px;
            height: 27px;
            stroke-width: 1.8;
        }

        .icon-blue {
            background: #EAF1F8;
            color: #315F91;
        }

        .icon-green {
            background: #E8F5EE;
            color: #21845B;
        }

        .icon-purple {
            background: #F1EDFA;
            color: #7258A5;
        }

        .stat-number {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--navy);
            font-size: 31px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .stat-title {
            color: #64788D;
            font-size: 12px;
            font-weight: 500;
            margin-top: 6px;
        }

        /* COLLEGE INFORMATION */

        .college-section {
            margin-bottom: 32px;
        }

        .college-card {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 25px 27px;
            transition: 0.25s;
        }

        .college-card:hover {
            border-color: #B8CBD9;
            box-shadow: var(--shadow);
        }

        .college-info {
            display: flex;
            align-items: center;
            gap: 18px;
            min-width: 0;
        }

        .college-icon {
            width: 59px;
            height: 59px;
            flex-shrink: 0;
            border-radius: 14px;
            background: var(--teal-light);
            color: var(--teal);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .college-icon .icon-svg {
            width: 31px;
            height: 31px;
            stroke-width: 1.7;
        }

        .college-info h3 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--navy);
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 7px;
        }

        .college-info p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
        }

        .college-count {
            background: #EAF3F6;
            color: var(--teal);
            border-radius: 9px;
            padding: 12px 15px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* PARCEL TABLE */

        .parcel-section {
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
        }

        .view-all {
            color: var(--teal);
            font-size: 12px;
            font-weight: 700;
            padding: 9px 13px;
            border-radius: 8px;
            transition: 0.2s;
        }

        .view-all:hover {
            background: var(--teal-light);
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 730px;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            color: #63788D;
            background: #F2F6FA;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.6px;
            padding: 16px 13px;
            border-bottom: 1px solid var(--border);
        }

        th:first-child {
            border-radius: 8px 0 0 8px;
        }

        th:last-child {
            border-radius: 0 8px 8px 0;
        }

        td {
            color: #52677B;
            font-size: 12px;
            padding: 18px 13px;
            border-bottom: 1px solid #EEF2F6;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #FAFCFE;
        }

        .parcel-id {
            color: var(--navy);
            font-weight: 700;
        }

        .status {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-ready {
            background: #FFF4E4;
            color: #96610F;
        }

        .status-collected {
            background: #E8F5EE;
            color: #20744F;
        }

        .status-transit {
            background: #EAF1F8;
            color: #315F91;
        }

        /* EMPTY STATE */

        .empty-state {
            text-align: center;
            padding: 42px 20px;
        }

        .empty-icon {
            width: 58px;
            height: 58px;
            background: #EFF4F8;
            color: #71869B;
            border-radius: 50%;
            margin: 0 auto 15px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .empty-icon .icon-svg {
            width: 27px;
            height: 27px;
        }

        .empty-state h3 {
            color: var(--navy);
            font-size: 14px;
            margin-bottom: 7px;
        }

        .empty-state p {
            color: var(--muted);
            font-size: 12px;
        }

        /* FOOTER */

        .dashboard-footer {
            text-align: center;
            color: #71869B;
            font-size: 11px;
            padding: 25px 0 5px;
        }

        /* MOBILE MENU */

        .mobile-menu-button {
            display: none;
            border: 1px solid var(--border);
            background: white;
            color: var(--navy);
            width: 41px;
            height: 41px;
            border-radius: 9px;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .mobile-menu-button .icon-svg {
            width: 22px;
            height: 22px;
        }

        .sidebar-overlay {
            display: none;
        }

        /* TABLET */

        @media (max-width: 1100px) {
            .main-content {
                padding: 27px 25px;
            }

            .stats-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        /* MOBILE */

        @media (max-width: 760px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(10,25,40,0.45);
                z-index: 90;
            }

            .main-content {
                margin-left: 0;
                padding: 20px 16px;
            }

            .mobile-menu-button {
                display: flex;
            }

            .topbar {
                align-items: flex-start;
                gap: 10px;
            }

            .page-heading h1 {
                font-size: 19px;
            }

            .page-heading p {
                font-size: 11px;
            }

            .date-display,
            .profile-info {
                display: none;
            }

            .profile-shortcut {
                padding: 5px;
            }

            .welcome-banner {
                padding: 25px 22px;
            }

            .welcome-banner h2 {
                font-size: 19px;
            }

            .welcome-banner p {
                font-size: 11px;
            }

            .banner-decoration {
                width: 68px;
                height: 68px;
            }

            .banner-decoration .icon-svg {
                width: 33px;
                height: 33px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .stats-grid .stat-card:first-child {
                grid-column: 1 / -1;
            }

            .college-card {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (max-width: 420px) {
            .main-content {
                padding: 17px 12px;
            }

            .stats-grid {
                gap: 10px;
            }

            .stat-card {
                padding: 16px;
            }

            .stat-number {
                font-size: 26px;
            }

            .stat-title {
                font-size: 11px;
            }

            .welcome-banner {
                padding: 22px 17px;
            }

            .banner-decoration {
                display: none;
            }

            .parcel-section {
                padding: 17px 13px;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">

        <div class="brand">

            <img src="images/parcelpoint-logo.png" alt="ParcelPoint Logo">

            <div>
                <h2>ParcelPoint</h2>
                <p>CAMPUS PARCEL PORTAL</p>
            </div>

        </div>

        <div class="nav-label">MAIN MENU</div>

        <nav class="nav-menu">

            <a href="student-dashboard.php" class="nav-item active">

                <svg class="icon-svg" viewBox="0 0 24 24">
                    <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                    <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                    <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                    <rect x="14" y="14" width="7" height="7" rx="1.5"/>
                </svg>

                Dashboard
            </a>

            <a href="my-parcels.php" class="nav-item">

                <svg class="icon-svg" viewBox="0 0 24 24">
                    <path d="m12 3 8 4.5-8 4.5-8-4.5L12 3Z"/>
                    <path d="M4 7.5v9l8 4.5 8-4.5v-9"/>
                    <path d="M12 12v9"/>
                    <path d="m8 5.2 8 4.5"/>
                </svg>

                My Parcels
            </a>

            <a href="parcel-history.php" class="nav-item">

                <svg class="icon-svg" viewBox="0 0 24 24">
                    <path d="M4 7h16"/>
                    <path d="M6 4h12v17H6z"/>
                    <path d="M9 11h6"/>
                    <path d="M9 15h6"/>
                    <path d="M9 18h4"/>
                    <path d="M9 4V2h6v2"/>
                </svg>

                Collection History
            </a>

            <a href="student-profile.php" class="nav-item">

                <svg class="icon-svg" viewBox="0 0 24 24">
                    <circle cx="12" cy="8" r="4"/>
                    <path d="M4 21c0-4.1 3.6-7 8-7s8 2.9 8 7"/>
                </svg>

                My Profile
            </a>

        </nav>

        <div class="sidebar-bottom">

            <a href="index.html" class="nav-item logout-link">

                <svg class="icon-svg" viewBox="0 0 24 24">
                    <path d="M10 17l5-5-5-5"/>
                    <path d="M15 12H3"/>
                    <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/>
                </svg>

                Sign Out
            </a>

            <div class="sidebar-note">
                ParcelPoint Student Portal<br>
                © 2026 All rights reserved.
            </div>

        </div>

    </aside>

    <div class="sidebar-overlay"
         id="sidebarOverlay"
         onclick="closeSidebar()"></div>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- HEADER -->
        <header class="topbar">

            <div style="display:flex;align-items:center;gap:12px;">

                <button class="mobile-menu-button"
                        onclick="toggleSidebar()"
                        aria-label="Open menu">

                    <svg class="icon-svg" viewBox="0 0 24 24">
                        <path d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>

                </button>

                <div class="page-heading">
                    <h1>Student Dashboard</h1>
                    <p>Manage and monitor your parcel activities.</p>
                </div>

            </div>

            <div class="topbar-right">

                <div class="date-display">
                    <?php echo date('d M Y'); ?>
                </div>

                <a href="student-profile.php" class="profile-shortcut">

                    <div class="profile-avatar">
                        <?php echo e($initial); ?>
                    </div>

                    <div class="profile-info">
                        <strong><?php echo e($student['name']); ?></strong>
                        <span>Student Account</span>
                    </div>

                </a>

            </div>

        </header>

        <!-- WELCOME -->
        <section class="welcome-banner">

            <div class="welcome-content">

                <div class="welcome-label">STUDENT PORTAL</div>

                <h2>
                    Welcome, <?php echo e($student['name']); ?>.
                </h2>

                <p>
                    Your parcel information and collection activities
                    are available here.
                </p>

            </div>

            <div class="banner-decoration">

                <svg class="icon-svg" viewBox="0 0 24 24">
                    <path d="m12 3 8 4.5-8 4.5-8-4.5L12 3Z"/>
                    <path d="M4 7.5v9l8 4.5 8-4.5v-9"/>
                    <path d="M12 12v9"/>
                    <path d="m8 5.2 8 4.5"/>
                </svg>

            </div>

            <div class="banner-circle"></div>

        </section>

        <!-- PARCEL OVERVIEW -->
        <section>

            <div class="section-heading">
                <div>
                    <h2>My Parcel Overview</h2>
                    <p>A quick summary of your parcel activities.</p>
                </div>
            </div>

            <div class="stats-grid">

                <!-- MY PARCELS -->
                <div class="stat-card">

                    <div class="stat-top">
                        <div class="stat-icon icon-blue">

                            <svg class="icon-svg" viewBox="0 0 24 24">
                                <path d="m12 3 8 4.5-8 4.5-8-4.5L12 3Z"/>
                                <path d="M4 7.5v9l8 4.5 8-4.5v-9"/>
                                <path d="M12 12v9"/>
                                <path d="m8 5.2 8 4.5"/>
                            </svg>

                        </div>
                    </div>

                    <div class="stat-number">
                        <?php echo $totalParcels; ?>
                    </div>

                    <div class="stat-title">My Parcels</div>

                </div>

                <!-- READY -->
                <div class="stat-card">

                    <div class="stat-top">
                        <div class="stat-icon icon-green">

                            <svg class="icon-svg" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9.5"/>
                                <path d="m7.5 12 3 3 6-6.5"/>
                            </svg>

                        </div>
                    </div>

                    <div class="stat-number">
                        <?php echo $readyCount; ?>
                    </div>

                    <div class="stat-title">Ready for Collection</div>

                </div>

                <!-- COLLECTED -->
                <div class="stat-card">

                    <div class="stat-top">
                        <div class="stat-icon icon-purple">

                            <svg class="icon-svg" viewBox="0 0 24 24">
                                <path d="M20 7 10 17l-5-5"/>
                                <path d="M20.2 12a8.5 8.5 0 1 1-4.8-7.7"/>
                            </svg>

                        </div>
                    </div>

                    <div class="stat-number">
                        <?php echo $collectedCount; ?>
                    </div>

                    <div class="stat-title">Collected</div>

                </div>

            </div>

        </section>

        <!-- MY RESIDENTIAL COLLEGE -->
        <section class="college-section">

            <div class="section-heading">
                <div>
                    <h2>My Residential College</h2>
                    <p>Your registered parcel collection location.</p>
                </div>
            </div>

            <div class="college-card">

                <div class="college-info">

                    <div class="college-icon">

                        <svg class="icon-svg" viewBox="0 0 24 24">
                            <path d="m3 9 9-6 9 6"/>
                            <path d="M5 8.5V21h14V8.5"/>
                            <path d="M9 21v-7h6v7"/>
                            <path d="M8 10h.01"/>
                            <path d="M16 10h.01"/>
                            <path d="M3 21h18"/>
                        </svg>

                    </div>

                    <div>
                        <h3><?php echo e($student['college']); ?></h3>

                        <p>
                            This is your registered residential college
                            for parcel collection.
                        </p>
                    </div>

                </div>

                <div class="college-count">
                    <?php echo $totalParcels; ?>
                    <?php echo $totalParcels === 1 ? 'Parcel' : 'Parcels'; ?>
                </div>

            </div>

        </section>

        <!-- RECENT PARCELS -->
        <section class="parcel-section">

            <div class="section-heading">

                <div>
                    <h2>Recent Parcels</h2>
                    <p>Latest parcel records for your residential college.</p>
                </div>

                <a href="my-parcels.php" class="view-all">
                    View All
                </a>

            </div>

            <?php if (count($parcels) > 0): ?>

                <div class="table-wrapper">

                    <table>

                        <thead>
                            <tr>
                                <th>PARCEL ID</th>
                                <th>COLLEGE</th>
                                <th>RACK</th>
                                <th>STATUS</th>
                                <th>RECEIVED DATE</th>
                                <th>COLLECTED DATE</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($parcels as $parcel): ?>

                                <tr>

                                    <td class="parcel-id">
                                        <?php echo e($parcel['id']); ?>
                                    </td>

                                    <td>
                                        <?php echo e($parcel['college']); ?>
                                    </td>

                                    <td>
                                        <?php echo e($parcel['rack']); ?>
                                    </td>

                                    <td>

                                        <?php if ($parcel['status'] === 'Ready for Collection'): ?>

                                            <span class="status status-ready">
                                                Ready for Collection
                                            </span>

                                        <?php elseif ($parcel['status'] === 'Collected'): ?>

                                            <span class="status status-collected">
                                                Collected
                                            </span>

                                        <?php else: ?>

                                            <span class="status status-transit">
                                                In Transit
                                            </span>

                                        <?php endif; ?>

                                    </td>

                                    <td>
                                        <?php echo e($parcel['received']); ?>
                                    </td>

                                    <td>
                                        <?php echo e($parcel['collected']); ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <div class="empty-state">

                    <div class="empty-icon">

                        <svg class="icon-svg" viewBox="0 0 24 24">
                            <path d="m12 3 8 4.5-8 4.5-8-4.5L12 3Z"/>
                            <path d="M4 7.5v9l8 4.5 8-4.5v-9"/>
                            <path d="M12 12v9"/>
                        </svg>

                    </div>

                    <h3>No Parcel Records Yet</h3>

                    <p>
                        There are currently no parcel records
                        registered under your residential college.
                    </p>

                </div>

            <?php endif; ?>

        </section>

        <!-- FOOTER -->
        <footer class="dashboard-footer">
            © 2026 ParcelPoint. All rights reserved.
        </footer>

    </main>

    <script>
        function toggleSidebar() {
            document.getElementById("sidebar").classList.toggle("open");
            document.getElementById("sidebarOverlay").classList.toggle("show");
        }

        function closeSidebar() {
            document.getElementById("sidebar").classList.remove("open");
            document.getElementById("sidebarOverlay").classList.remove("show");
        }
    </script>

</body>
</html>
