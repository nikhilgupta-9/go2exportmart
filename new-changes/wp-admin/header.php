<?php
ob_start();
require_once("../includes/dbsmain.inc.php");
// require_once("../includes/plugins/pager/pager_sql.class.php");

date_default_timezone_set("asia/kolkata");
if (empty($_SESSION['sess_admin_login_id'])) {
    header("location:login.php");
    exit;
}
$curr_date = date("Y-m-d");
$website_url = db_scalar("select admin_website_url from tbl_admin where admin_user_type='Admin'");
$website_name = db_scalar("select admin_company_name from tbl_admin where admin_user_type='Admin'");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title><?php echo htmlspecialchars($website_name ?? 'Admin Panel'); ?> - Dashboard</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/dist/img/favicon.ico">

    <!-- Start Global Mandatory Style =====================================================================-->
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Custom Admin CSS -->
    <link href="assets/dist/css/admin-panel.css" rel="stylesheet" type="text/css" />

    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3a0ca3;
            --sidebar-width: 250px;
            --header-height: 70px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f5f7fb;
            color: #333;
            overflow-x: hidden;
        }

        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* Header Styles */
        .admin-header {
            background: white;
            height: var(--header-height);
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
        }

        .logo-text h1 {
            font-size: 22px;
            font-weight: 700;
            color: #2c3e50;
            margin: 0;
            line-height: 1.2;
        }

        .logo-text span {
            font-size: 12px;
            color: #7f8c8d;
            font-weight: 500;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .header-notification {
            position: relative;
        }

        .notification-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #5d6d7e;
            font-size: 18px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .notification-icon:hover {
            background: var(--primary-color);
            color: white;
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #e74c3c;
            color: white;
            font-size: 10px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            padding: 8px 12px;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .admin-profile:hover {
            background: #f8f9fa;
        }

        .profile-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 16px;
        }

        .profile-info h4 {
            font-size: 14px;
            font-weight: 600;
            color: #2c3e50;
            margin: 0;
        }

        .profile-info span {
            font-size: 12px;
            color: #7f8c8d;
        }

        .profile-dropdown {
            position: absolute;
            top: 100%;
            right: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.1);
            min-width: 200px;
            padding: 10px 0;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
        }

        .admin-profile:hover .profile-dropdown {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-item {
            padding: 12px 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #5d6d7e;
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }

        .dropdown-item:hover {
            background: #f8f9fa;
            color: var(--primary-color);
            border-left-color: var(--primary-color);
        }

        .dropdown-item i {
            width: 20px;
            font-size: 14px;
        }

        /* Sidebar Styles */
        .admin-sidebar {
            width: var(--sidebar-width);
            background: white;
            box-shadow: 2px 0 15px rgba(0, 0, 0, 0.1);
            position: fixed;
            top: var(--header-height);
            left: 0;
            bottom: 0;
            padding: 20px 0;
            overflow-y: auto;
            z-index: 999;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
        }

        .menu-item {
            margin-bottom: 5px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 25px;
            color: #5d6d7e;
            text-decoration: none;
            border-left: 3px solid transparent;
            transition: all 0.3s ease;
        }

        .menu-link:hover {
            background: linear-gradient(90deg, rgba(67, 97, 238, 0.1), transparent);
            color: var(--primary-color);
            border-left-color: var(--primary-color);
        }

        .menu-link.active {
            background: linear-gradient(90deg, rgba(67, 97, 238, 0.15), transparent);
            color: var(--primary-color);
            border-left-color: var(--primary-color);
            font-weight: 600;
        }

        .menu-link i {
            width: 20px;
            font-size: 16px;
        }

        .menu-text {
            font-size: 14px;
            font-weight: 500;
        }

        .menu-badge {
            margin-left: auto;
            background: var(--primary-color);
            color: white;
            font-size: 10px;
            padding: 2px 8px;
            border-radius: 10px;
        }

        .menu-divider {
            padding: 15px 25px 5px;
            font-size: 11px;
            color: #95a5a6;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Main Content */
        .admin-main {
            flex: 1;
            margin-left: var(--sidebar-width);
            margin-top: var(--header-height);
            padding: 30px;
            /* min-height: calc(100vh - var(--header-height)); */
            height: 90svh;
        }

        .page-header {
            margin-bottom: 15px;
        }

        .page-title {
            font-size: 24px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .page-subtitle {
            color: #7f8c8d;
            font-size: 14px;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .admin-sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }

            .admin-sidebar.active {
                transform: translateX(0);
            }

            .admin-main {
                margin-left: 0;
            }

            .mobile-menu-toggle {
                display: block;
            }
        }

        @media (max-width: 768px) {
            .admin-header {
                padding: 0 15px;
            }

            .logo-text h1 {
                font-size: 18px;
            }

            .header-right {
                gap: 15px;
            }

            .profile-info {
                display: none;
            }

            .admin-main {
                padding: 20px 15px;
            }
        }

        /* Mobile Menu Toggle */
        .mobile-menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 24px;
            color: #2c3e50;
            cursor: pointer;
        }

        .content-wrapper {
            min-height: 1260px;
        }
    </style>
</head>

<body>
    <div class="admin-wrapper">
        <!-- Header -->
        <header class="admin-header">
            <div class="logo-container">
                <button class="mobile-menu-toggle">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="logo-icon">
                    <i class="fas fa-cube"></i>
                </div>
                <div class="logo-text">
                    <h1><?php echo htmlspecialchars($website_name ?? 'Admin Panel'); ?></h1>
                    <span>Administration Dashboard</span>
                </div>
            </div>

            <div class="header-right">
                <!-- Website Link -->
                <a href="<?php echo htmlspecialchars($website_url ?? '#'); ?>" target="_blank" class="notification-icon"
                    title="Visit Website">
                    <i class="fas fa-external-link-alt"></i>
                </a>

                <!-- Notifications -->
                <div class="header-notification">
                    <div class="notification-icon">
                        <i class="fas fa-bell"></i>
                    </div>
                    <span class="notification-badge">3</span>
                </div>

                <!-- User Profile -->
                <div class="admin-profile">
                    <div class="profile-avatar">
                        <?php
                        $user_name = $_SESSION['sess_admin_name'] ?? 'Admin';
                        echo strtoupper(substr($user_name, 0, 1));
                        ?>
                    </div>
                    <div class="profile-info">
                        <h4><?php echo htmlspecialchars($user_name); ?></h4>
                        <span>Administrator</span>
                    </div>
                    <div class="profile-dropdown">
                        <a href="profile.php" class="dropdown-item">
                            <i class="fas fa-user"></i>
                            <span>My Profile</span>
                        </a>
                        <a href="settings.php" class="dropdown-item">
                            <i class="fas fa-cog"></i>
                            <span>Settings</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="logout.php" class="dropdown-item">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Sidebar -->
        <nav class="admin-sidebar">
            <ul class="sidebar-menu">
                <li class="menu-divider">MAIN NAVIGATION</li>

                <li class="menu-item">
                    <a href="index.php"
                        class="menu-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                        <i class="fas fa-home"></i>
                        <span class="menu-text">Dashboard</span>
                    </a>
                </li>

                <li class="menu-divider">CONTENT MANAGEMENT</li>

                <li class="menu-item">
                    <a href="site_pages_list.php" class="menu-link">
                        <i class="fa-solid fa-paste"></i>
                        <span class="menu-text">Site Pages</span>
                        <span class="menu-badge"><?php
                        echo db_scalar("SELECT COUNT(*) FROM tbl_site_pages WHERE site_pages_status='Active'") ?? 0;
                        ?></span>
                    </a>
                </li>

                <li class="menu-item">
                    <a href="subcat_list.php?catID=360" class="menu-link">
                        <i class="fas fa-list-alt"></i>
                        <span class="menu-text">Categories</span>
                        <span class="menu-badge"><?php
                        echo db_scalar("SELECT COUNT(*) FROM tbl_category WHERE category_status='Active' AND category_parent_id=0") ?? 0;
                        ?></span>
                    </a>
                </li>

                <li class="menu-item">
                    <a href="companies_list.php" class="menu-link">
                        <i class="fas fa-building"></i>
                        <span class="menu-text">Companies</span>
                        <span class="menu-badge"><?php
                        echo db_scalar("SELECT COUNT(*) FROM tbl_companies WHERE comp_status='Active'") ?? 0;
                        ?></span>
                    </a>
                </li>

                <li class="menu-item">
                    <a href="leads_list.php" class="menu-link">
                        <i class="fas fa-bullhorn"></i>
                        <span class="menu-text">Leads</span>
                        <span class="menu-badge"><?php
                        echo db_scalar("SELECT COUNT(*) FROM tbl_offers WHERE status='Active'") ?? 0;
                        ?></span>
                    </a>
                </li>

                <li class="menu-divider">MANAGEMENT</li>

                <li class="menu-item">
                    <a href="enquiry-list.php" class="menu-link">
                        <i class="fas fa-envelope"></i>
                        <span class="menu-text">Enquiries</span>
                        <span class="menu-badge"><?php
                        echo db_scalar("SELECT COUNT(*) FROM tbl_enquiry") ?? 0;
                        ?></span>
                    </a>
                </li>

                <li class="menu-item">
                    <a href="manage-header-flash.php" class="menu-link">
                        <i class="fas fa-sliders-h"></i>
                        <span class="menu-text">Slider</span>
                    </a>
                </li>

                <li class="menu-item">
                    <a href="testimonial-list.php" class="menu-link">
                        <i class="fas fa-quote-left"></i>
                        <span class="menu-text">Testimonials</span>
                    </a>
                </li>

                <li class="menu-item">
                    <a href="manage_social_links.php" class="menu-link">
                        <i class="fas fa-share-alt"></i>
                        <span class="menu-text">Social Links</span>
                    </a>
                </li>

                <li class="menu-item">
                    <a href="udpate-enquiry.php" class="menu-link">
                        <i class="fas fa-sync-alt"></i>
                        <span class="menu-text">Update Enquiry</span>
                    </a>
                </li>

                <li class="menu-divider">SYSTEM</li>

                <li class="menu-item">
                    <a href="settings.php" class="menu-link">
                        <i class="fas fa-cog"></i>
                        <span class="menu-text">Settings</span>
                    </a>
                </li>

                <li class="menu-item">
                    <a href="logout.php" class="menu-link">
                        <i class="fas fa-sign-out-alt"></i>
                        <span class="menu-text">Logout</span>
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="admin-main">
            <div class="page-header">
                <h1 class="page-title"><?php
                // $page_title = 'Dashboard';
                // if (isset($_GET['page'])) {
                //     $page_title = ucfirst(str_replace('-', ' ', $_GET['page']));
                // } elseif (basename($_SERVER['PHP_SELF']) != 'index.php') {
                //     $page_title = ucfirst(str_replace(['.php', '-'], ['', ' '], basename($_SERVER['PHP_SELF'])));
                // }
                // echo $page_title;
                ?></h1>
                <p class="page-subtitle">Welcome back,
                    <?php echo htmlspecialchars($_SESSION['sess_admin_name'] ?? 'Admin'); ?>!
                </p>
            </div>

            <!-- Content will be loaded here -->