<?php
// Include db_config first - it handles session configuration
require_once __DIR__ . '/includes/db_config.php';

// Prevent caching
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Cache-Control: post-check=0, pre-check=0', false);
header('Pragma: no-cache');

// Debug: Check session and database connection
$dbConnection = getDBConnection();
if (!$dbConnection) {
    die('<h1>Database Connection Failed</h1><p>Unable to connect to the database. Please contact the administrator.</p>');
}

// Check if user is logged in
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Get user data (we know they're logged in because PHP check passed)
$user = getCurrentUser();
if (!$user) {
    // Session exists but user not found, clear session and redirect
    session_destroy();
    header('Location: login.php');
    exit();
}
$userName = $user ? ($user['full_name'] ?: $user['username']) : 'User';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Debug: Session user_id = <?php echo $_SESSION['user_id'] ?? 'NOT SET'; ?>, Session ID = <?php echo session_id(); ?> -->
    <script>console.log('PHP Session user_id:', '<?php echo $_SESSION['user_id'] ?? "NOT SET"; ?>');</script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Exchange - Book Sphere</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #059669;
            --primary-dark: #047857;
            --primary-light: #10b981;
            --secondary: #f59e0b;
            --secondary-light: #fbbf24;
            --accent: #0d9488;
            --dark: #134e4a;
            --darker: #0f172a;
            --primary-gradient: linear-gradient(135deg, #059669 0%, #0d9488 50%, #0891b2 100%);
            --secondary-gradient: linear-gradient(135deg, #f59e0b 0%, #ef4444 100%);
            --hero-gradient: linear-gradient(135deg, #134e4a 0%, #0f766e 50%, #0d9488 100%);
            --text-dark: #1e293b;
            --text-medium: #475569;
            --text-light: #94a3b8;
            --white: #ffffff;
            --off-white: #f8fafc;
            --card-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            --card-hover-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--text-dark);
            line-height: 1.6;
            background: var(--off-white);
            min-height: 100vh;
        }

        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: var(--off-white);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary-gradient);
            border-radius: 10px;
        }

        /* Navigation */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(5, 150, 105, 0.1);
            transition: all 0.3s ease;
        }

        .navbar.scrolled {
            padding: 0.75rem 5%;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--primary);
            text-decoration: none;
        }

        .logo-icon {
            width: 45px;
            height: 45px;
            background: var(--primary-gradient);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
        }

        .nav-links {
            display: flex;
            gap: 2.5rem;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text-medium);
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            position: relative;
            padding: 0.5rem 0;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 3px;
            background: var(--primary-gradient);
            border-radius: 10px;
            transition: width 0.3s ease;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: var(--primary);
        }

        .nav-links a:hover::after,
        .nav-links a.active::after {
            width: 100%;
        }

        .nav-buttons {
            display: flex;
            gap: 1rem;
        }

        .btn {
            padding: 0.85rem 1.75rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: none;
            font-family: inherit;
        }

        .btn-ghost {
            background: transparent;
            color: var(--text-medium);
        }

        .btn-ghost:hover {
            background: var(--off-white);
            color: var(--primary);
        }

        .btn-primary {
            background: var(--primary-gradient);
            color: white;
            box-shadow: 0 4px 15px rgba(5, 150, 105, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(5, 150, 105, 0.5);
        }

        .btn-secondary {
            background: var(--secondary-gradient);
            color: white;
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.4);
        }

        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(245, 158, 11, 0.5);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
        }

        .btn-outline:hover {
            background: var(--primary);
            color: white;
        }

        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            color: var(--text-dark);
            font-size: 1.5rem;
            cursor: pointer;
        }

        /* Main Content */
        .main-content {
            padding-top: 100px;
            min-height: 100vh;
        }

        /* Hero Section */
        .hero-section {
            background: var(--hero-gradient);
            padding: 4rem 5%;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Ccircle cx='30' cy='30' r='1'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .hero-section > * {
            position: relative;
            z-index: 1;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.6rem 1.25rem;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 500;
            margin-bottom: 1.5rem;
            backdrop-filter: blur(10px);
        }

        .hero-badge i {
            color: var(--secondary-light);
        }

        .exchange-icon {
            width: 100px;
            height: 100px;
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: white;
            margin: 0 auto 1.5rem;
            backdrop-filter: blur(10px);
        }

        .hero-section h1 {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 0.75rem;
        }

        .hero-section h1 span {
            background: linear-gradient(135deg, var(--secondary-light) 0%, #fcd34d 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-section p {
            font-size: 1.15rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto 2rem;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        /* Stats Section */
        .stats-section {
            padding: 2rem 5%;
            background: white;
            border-bottom: 1px solid rgba(5, 150, 105, 0.1);
        }

        .stats-container {
            display: flex;
            justify-content: center;
            gap: 3rem;
            flex-wrap: wrap;
            max-width: 900px;
            margin: 0 auto;
        }

        .stat-card {
            text-align: center;
            padding: 1rem 2rem;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-label {
            color: var(--text-light);
            font-size: 0.95rem;
            font-weight: 500;
        }

        /* Tabs Section */
        .tabs-section {
            padding: 2rem 5%;
            max-width: 1400px;
            margin: 0 auto;
        }

        .tabs-header {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            border-bottom: 2px solid rgba(0, 0, 0, 0.05);
            overflow-x: auto;
        }

        .tab-btn {
            padding: 1rem 2rem;
            background: none;
            border: none;
            font-family: inherit;
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-light);
            cursor: pointer;
            position: relative;
            transition: all 0.3s ease;
            white-space: nowrap;
        }

        .tab-btn::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--primary-gradient);
            border-radius: 3px 3px 0 0;
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .tab-btn:hover {
            color: var(--text-dark);
        }

        .tab-btn.active {
            color: var(--primary);
        }

        .tab-btn.active::after {
            transform: scaleX(1);
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        /* Exchange Grid */
        .exchange-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 1.5rem;
        }

        .exchange-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .exchange-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--card-hover-shadow);
        }

        .exchange-card-header {
            display: flex;
            gap: 1rem;
            padding: 1.5rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .exchange-book-cover {
            width: 80px;
            height: 120px;
            border-radius: 8px;
            overflow: hidden;
            flex-shrink: 0;
            background: linear-gradient(135deg, #e0e5ec 0%, #f5f7fa 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .exchange-book-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .exchange-book-cover i {
            font-size: 2rem;
            color: var(--text-light);
        }

        .exchange-book-info {
            flex: 1;
        }

        .exchange-book-title {
            font-weight: 700;
            font-size: 1.05rem;
            color: var(--text-dark);
            margin-bottom: 0.25rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .exchange-book-author {
            color: var(--text-light);
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .exchange-condition {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .condition-excellent {
            background: rgba(5, 150, 105, 0.1);
            color: var(--primary);
        }

        .condition-good {
            background: rgba(245, 158, 11, 0.1);
            color: var(--secondary);
        }

        .condition-fair {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
        }

        .exchange-card-body {
            padding: 1rem 1.5rem;
        }

        .exchange-user {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .user-info {
            flex: 1;
        }

        .user-name {
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--text-dark);
        }

        .user-location {
            font-size: 0.8rem;
            color: var(--text-light);
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .exchange-wants {
            background: var(--off-white);
            padding: 0.75rem 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
        }

        .exchange-wants-label {
            font-size: 0.75rem;
            color: var(--text-light);
            font-weight: 500;
            margin-bottom: 0.25rem;
        }

        .exchange-wants-text {
            font-size: 0.9rem;
            color: var(--text-dark);
        }

        .exchange-card-footer {
            padding: 1rem 1.5rem;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            gap: 0.75rem;
        }

        .exchange-card-footer .btn {
            flex: 1;
            justify-content: center;
            padding: 0.75rem 1rem;
        }

        /* List Book Form */
        .list-book-section {
            max-width: 800px;
            margin: 0 auto;
        }

        .form-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .form-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .form-header h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .form-header p {
            color: var(--text-light);
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-group.full-width {
            grid-column: span 2;
        }

        .form-group label {
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--text-dark);
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            padding: 0.9rem 1.25rem;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-family: inherit;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: white;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.1);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .form-actions {
            margin-top: 2rem;
            display: flex;
            gap: 1rem;
            justify-content: center;
        }

        /* My Listings */
        .my-listings-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .my-listings-header h3 {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-dark);
        }

        .listing-status {
            padding: 0.3rem 0.75rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .status-active {
            background: rgba(5, 150, 105, 0.1);
            color: var(--primary);
        }

        .status-pending {
            background: rgba(245, 158, 11, 0.1);
            color: var(--secondary);
        }

        .status-completed {
            background: rgba(139, 92, 246, 0.1);
            color: #8b5cf6;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .empty-state i {
            font-size: 4rem;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1.5rem;
        }

        .empty-state h3 {
            font-size: 1.5rem;
            margin-bottom: 0.75rem;
            color: var(--text-dark);
        }

        .empty-state p {
            color: var(--text-light);
            margin-bottom: 1.5rem;
        }

        /* How It Works */
        .how-it-works {
            padding: 3rem 5%;
            max-width: 1200px;
            margin: 0 auto;
        }

        .how-it-works h2 {
            text-align: center;
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 2rem;
        }

        .steps-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .step-card {
            text-align: center;
            padding: 2rem;
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .step-number {
            width: 60px;
            height: 60px;
            background: var(--primary-gradient);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            font-weight: 800;
            margin: 0 auto 1rem;
        }

        .step-card h3 {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .step-card p {
            color: var(--text-light);
            font-size: 0.9rem;
        }

        /* Modal */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 2000;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal {
            background: white;
            border-radius: 20px;
            max-width: 500px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h3 {
            font-size: 1.25rem;
            font-weight: 700;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--text-light);
            cursor: pointer;
        }

        .modal-body {
            padding: 1.5rem;
        }

        .modal-footer {
            padding: 1.5rem;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
        }

        /* Footer */
        .footer {
            background: var(--hero-gradient);
            padding: 3rem 5%;
            text-align: center;
            color: white;
            margin-top: 3rem;
        }

        .footer p {
            opacity: 0.9;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .nav-links {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: white;
                padding: 1rem;
                flex-direction: column;
                gap: 1rem;
                box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
            }

            .nav-links.active {
                display: flex;
            }

            .mobile-menu-btn {
                display: block;
            }

            .nav-buttons {
                display: none;
            }

            .hero-section h1 {
                font-size: 2rem;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full-width {
                grid-column: span 1;
            }

            .tabs-header {
                gap: 0;
            }

            .tab-btn {
                padding: 0.75rem 1rem;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <a href="index.php" class="logo">
            <div class="logo-icon">
                <i class="fas fa-book-open"></i>
            </div>
            <span>Book Sphere</span>
        </a>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="search.php">Search</a></li>
            <li><a href="recommendations.php">AI Picks</a></li>
            <li><a href="exchange.php" class="active">Exchange</a></li>
            <li><a href="wishlist.php">Wishlist</a></li>
        </ul>
        <div class="nav-buttons" id="navButtons">
            <?php if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])): ?>
                <div class="user-menu" style="display: flex; align-items: center; gap: 1rem;">
                    <span style="color: var(--primary); font-weight: 500;">
                        <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($userName); ?>
                    </span>
                    <button onclick="logoutUser()" class="btn btn-ghost" style="padding: 0.5rem 1rem;">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </div>
            <?php else: ?>
                <a href="login.php" class="btn btn-ghost">Login</a>
                <a href="signup.php" class="btn btn-primary">Get Started</a>
            <?php endif; ?>
        </div>
        <button class="mobile-menu-btn" onclick="toggleMobileMenu()">
            <i class="fas fa-bars"></i>
        </button>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Hero Section -->
        <section class="hero-section">
            <div class="hero-badge">
                <i class="fas fa-exchange-alt"></i>
                <span>Community Book Exchange</span>
            </div>
            <div class="exchange-icon">
                <i class="fas fa-exchange-alt"></i>
            </div>
            <h1>Trade Books, <span>Share Stories</span></h1>
            <p>Exchange your finished books with fellow readers. Give your books a new home and discover new adventures.</p>
            <div class="hero-buttons">
                <button class="btn btn-secondary" onclick="switchTab('list')">
                    <i class="fas fa-plus"></i> List a Book
                </button>
                <button class="btn btn-outline" style="border-color: white; color: white;" onclick="switchTab('browse')">
                    <i class="fas fa-search"></i> Browse Books
                </button>
            </div>
        </section>

        <!-- Stats Section -->
        <section class="stats-section">
            <div class="stats-container">
                <div class="stat-card">
                    <div class="stat-number" id="totalListings">0</div>
                    <div class="stat-label">Books Available</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number" id="totalExchanges">0</div>
                    <div class="stat-label">Exchanges Made</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number" id="totalUsers">0</div>
                    <div class="stat-label">Active Traders</div>
                </div>
            </div>
        </section>

        <!-- Tabs Section -->
        <section class="tabs-section">
            <div class="tabs-header">
                <button class="tab-btn active" data-tab="browse" onclick="switchTab('browse')">
                    <i class="fas fa-globe"></i> Browse All
                </button>
                <button class="tab-btn" data-tab="list" onclick="switchTab('list')">
                    <i class="fas fa-plus-circle"></i> List a Book
                </button>
                <button class="tab-btn" data-tab="my-listings" onclick="switchTab('my-listings')">
                    <i class="fas fa-list"></i> My Listings
                </button>
                <button class="tab-btn" data-tab="requests" onclick="switchTab('requests')">
                    <i class="fas fa-inbox"></i> Requests
                </button>
            </div>

            <!-- Browse Tab -->
            <div class="tab-content active" id="tab-browse">
                <div class="exchange-grid" id="exchangeGrid">
                    <!-- Exchange cards will be loaded here -->
                </div>
            </div>

            <!-- List Book Tab -->
            <div class="tab-content" id="tab-list">
                <div class="list-book-section">
                    <div class="form-card">
                        <div class="form-header">
                            <h2><i class="fas fa-book"></i> List Your Book</h2>
                            <p>Share details about the book you want to exchange</p>
                        </div>
                        <form id="listBookForm" onsubmit="listBook(event)">
                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="bookTitle">Book Title *</label>
                                    <input type="text" id="bookTitle" name="bookTitle" required placeholder="Enter book title" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="bookAuthor">Author *</label>
                                    <input type="text" id="bookAuthor" name="bookAuthor" required placeholder="Author name" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="bookCondition">Condition *</label>
                                    <select id="bookCondition" name="bookCondition" required autocomplete="off">
                                        <option value="">Select condition</option>
                                        <option value="excellent">Excellent - Like new</option>
                                        <option value="good">Good - Minor wear</option>
                                        <option value="fair">Fair - Visible wear</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="bookGenre">Genre</label>
                                    <select id="bookGenre" name="bookGenre" autocomplete="off">
                                        <option value="">Select genre</option>
                                        <option value="fiction">Fiction</option>
                                        <option value="non-fiction">Non-Fiction</option>
                                        <option value="mystery">Mystery/Thriller</option>
                                        <option value="romance">Romance</option>
                                        <option value="sci-fi">Sci-Fi/Fantasy</option>
                                        <option value="biography">Biography</option>
                                        <option value="self-help">Self-Help</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="userName">Your Name *</label>
                                    <input type="text" id="userName" name="userName" required placeholder="Your name" autocomplete="name">
                                </div>
                                <div class="form-group">
                                    <label for="userLocation">Location *</label>
                                    <input type="text" id="userLocation" name="userLocation" required placeholder="City, State" autocomplete="address-level1">
                                </div>
                                <div class="form-group full-width">
                                    <label for="bookCover">Book Cover URL (optional)</label>
                                    <input type="url" id="bookCover" name="bookCover" placeholder="https://..." autocomplete="url">
                                </div>
                                <div class="form-group full-width">
                                    <label for="wantedBooks">What do you want in exchange?</label>
                                    <textarea id="wantedBooks" name="wantedBooks" placeholder="Describe what kinds of books you're looking for, or specific titles..." autocomplete="off"></textarea>
                                </div>
                                <div class="form-group full-width">
                                    <label for="bookNotes">Additional Notes</label>
                                    <textarea id="bookNotes" name="bookNotes" placeholder="Any other details about your book..." autocomplete="off"></textarea>
                                </div>
                            </div>
                            <div class="form-actions">
                                <button type="button" class="btn btn-outline" onclick="resetForm()">
                                    <i class="fas fa-redo"></i> Reset
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-check"></i> List Book
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- My Listings Tab -->
            <div class="tab-content" id="tab-my-listings">
                <div class="my-listings-header">
                    <h3>My Listed Books</h3>
                </div>
                <div class="exchange-grid" id="myListingsGrid">
                    <!-- My listings will be loaded here -->
                </div>
            </div>

            <!-- Requests Tab -->
            <div class="tab-content" id="tab-requests">
                <div class="my-listings-header">
                    <h3>Exchange Requests</h3>
                </div>
                <div id="requestsContainer">
                    <!-- Requests will be loaded here -->
                </div>
            </div>
        </section>

        <!-- How It Works -->
        <section class="how-it-works">
            <h2>How Book Exchange Works</h2>
            <div class="steps-grid">
                <div class="step-card">
                    <div class="step-number">1</div>
                    <h3>List Your Book</h3>
                    <p>Add books you've finished and want to exchange with other readers</p>
                </div>
                <div class="step-card">
                    <div class="step-number">2</div>
                    <h3>Browse & Request</h3>
                    <p>Find books you want and send an exchange request to the owner</p>
                </div>
                <div class="step-card">
                    <div class="step-number">3</div>
                    <h3>Connect & Exchange</h3>
                    <p>Once accepted, connect with the trader and arrange the exchange</p>
                </div>
                <div class="step-card">
                    <div class="step-number">4</div>
                    <h3>Enjoy Reading!</h3>
                    <p>Receive your new book and dive into a new adventure</p>
                </div>
            </div>
        </section>
    </main>

    <!-- Exchange Request Modal -->
    <div class="modal-overlay" id="requestModal">
        <div class="modal">
            <div class="modal-header">
                <h3>Request Exchange</h3>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <div class="modal-body">
                <p style="margin-bottom: 1rem;">You're requesting to exchange for:</p>
                <div style="background: var(--off-white); padding: 1rem; border-radius: 10px; margin-bottom: 1.5rem;">
                    <strong id="modalBookTitle"></strong>
                    <p style="color: var(--text-light); font-size: 0.9rem;" id="modalBookAuthor"></p>
                </div>
                <div class="form-group">
                    <label for="requestMessage">Your Message</label>
                    <textarea id="requestMessage" name="requestMessage" style="width: 100%; padding: 0.9rem; border: 2px solid #e2e8f0; border-radius: 12px; font-family: inherit;" placeholder="Introduce yourself and mention what book you can offer in exchange..." autocomplete="off"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline" onclick="closeModal()">Cancel</button>
                <button class="btn btn-primary" onclick="submitRequest()">
                    <i class="fas fa-paper-plane"></i> Send Request
                </button>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2026 Book Sphere. Community Book Exchange.</p>
        <p style="margin-top: 0.5rem;"><a href="#" onclick="clearAllData(); return false;" style="color: #94a3b8; font-size: 0.75rem; text-decoration: none;">Clear All Data</a></p>
    </footer>

    <script>
        let currentRequestBook = null;

        let isUserLoggedIn = false;
        let currentUser = null;

        // Check login status
        async function checkLoginStatus() {
            console.log('Checking login status...');
            try {
                const response = await fetch('includes/auth_api.php?action=check', {
                    credentials: 'include'  // Include sessionid cookie
                });
                console.log('Auth API response status:', response.status);
                const data = await response.json();
                console.log('Auth API data:', data);
                
                if (data.success && data.user) {
                    console.log('Login confirmed, updating navbar...');
                    isUserLoggedIn = true;
                    currentUser = data.user;
                    // Update navbar
                    const navButtons = document.getElementById('navButtons');
                    if (navButtons) {
                        const displayName = data.user.full_name || data.user.username || 'User';
                        navButtons.innerHTML = `
                            <div class="user-menu" style="display: flex; align-items: center; gap: 1rem;">
                                <span style="color: var(--primary); font-weight: 500;">
                                    <i class="fas fa-user-circle"></i> ${displayName}
                                </span>
                                <button onclick="logoutUser()" class="btn btn-ghost" style="padding: 0.5rem 1rem;">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </button>
                            </div>
                        `;
                    }
                    return true;
                } else {
                    console.log('Not logged in or no user data');
                    isUserLoggedIn = false;
                    currentUser = null;
                    return false;
                }
            } catch (error) {
                console.error('Auth check error:', error);
                isUserLoggedIn = false;
                currentUser = null;
                return false;
            }
        }
        
        // Logout function
        async function logoutUser() {
            try {
                await fetch('includes/auth_api.php?action=logout', {
                    method: 'POST',
                    credentials: 'include'
                });
            } catch (error) {
                console.log('Logout error');
            }
            window.location.href = 'index.php';
        }

        // Mobile Menu Toggle
        function toggleMobileMenu() {
            const navLinks = document.querySelector('.nav-links');
            navLinks.classList.toggle('active');
        }

        // Navbar Scroll Effect
        window.addEventListener('scroll', () => {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Switch Tabs
        function switchTab(tabName) {
            // Update tab buttons
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
                if (btn.dataset.tab === tabName) {
                    btn.classList.add('active');
                }
            });

            // Update tab content
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });
            document.getElementById(`tab-${tabName}`).classList.add('active');

            // Load content for the tab
            if (tabName === 'browse') {
                loadExchangeListings();
            } else if (tabName === 'my-listings') {
                loadMyListings();
            } else if (tabName === 'requests') {
                loadRequests();
            }
        }

        // Get listings from localStorage (fallback)
        function getLocalListings() {
            return JSON.parse(localStorage.getItem('bookExchangeListings') || '[]');
        }

        // Save listings to localStorage (fallback)
        function saveLocalListings(listings) {
            localStorage.setItem('bookExchangeListings', JSON.stringify(listings));
        }

        // Get listings - from database if available, else localStorage
        async function getListings() {
            try {
                const response = await fetch('includes/exchange_api.php', {
                    credentials: 'include'  // Include sessionid cookie
                });
                const data = await response.json();
                if (data.success && data.listings && data.listings.length > 0) {
                    // Transform database format to local format
                    return data.listings.map(l => ({
                        id: String(l.id),  // Ensure ID is a string
                        title: l.book_title,
                        author: l.book_author,
                        condition: l.book_condition,
                        cover: l.book_image,
                        userName: l.user_name || l.username,
                        userLocation: l.location,
                        notes: l.description,
                        wantedBooks: '',
                        genre: '',
                        status: l.status,
                        createdAt: l.created_at
                    }));
                }
            } catch (error) {
                console.log('Using localStorage for listings');
            }
            return getLocalListings();
        }

        // Get my listings
        function getLocalMyListings() {
            return JSON.parse(localStorage.getItem('myBookListings') || '[]');
        }

        // Save my listings to localStorage
        function saveLocalMyListings(listings) {
            localStorage.setItem('myBookListings', JSON.stringify(listings));
        }

        // Get my listings from database or localStorage
        async function getMyListings() {
            try {
                const response = await fetch('includes/exchange_api.php?action=my', {
                    credentials: 'include'  // Include sessionid cookie
                });
                const data = await response.json();
                if (data.success && data.listings) {
                    console.log('✅ Loaded my listings from database:', data.listings.length, 'items');
                    return data.listings.map(l => ({
                        id: String(l.id),  // Ensure ID is a string
                        title: l.book_title,
                        author: l.book_author,
                        condition: l.book_condition,
                        cover: l.book_image,
                        userName: currentUser?.full_name || currentUser?.username || 'You',
                        userLocation: l.location,
                        notes: l.description,
                        status: l.status,
                        createdAt: l.created_at
                    }));
                }
            } catch (error) {
                console.log('❌ Database error, using localStorage:', error);
            }
            return getLocalMyListings();
        }

        // Get requests
        function getRequests() {
            return JSON.parse(localStorage.getItem('exchangeRequests') || '[]');
        }

        // Save requests
        function saveRequests(requests) {
            localStorage.setItem('exchangeRequests', JSON.stringify(requests));
        }

        // Load exchange listings
        async function loadExchangeListings() {
            const grid = document.getElementById('exchangeGrid');
            grid.innerHTML = '<div style="grid-column: 1/-1; text-align: center; padding: 2rem;"><i class="fas fa-spinner fa-spin"></i> Loading...</div>';
            
            const listings = await getListings();

            if (listings.length === 0) {
                grid.innerHTML = `
                    <div class="empty-state" style="grid-column: 1/-1;">
                        <i class="fas fa-book-open"></i>
                        <h3>No Books Available</h3>
                        <p>Be the first to list a book for exchange!</p>
                        <button class="btn btn-primary" onclick="switchTab('list')">
                            <i class="fas fa-plus"></i> List a Book
                        </button>
                    </div>
                `;
                return;
            }

            grid.innerHTML = listings.map(listing => createExchangeCard(listing)).join('');
        }

        // Create exchange card HTML
        function createExchangeCard(listing, showDelete = false) {
            const conditionClass = {
                'excellent': 'condition-excellent',
                'good': 'condition-good',
                'fair': 'condition-fair'
            }[listing.condition] || 'condition-good';

            const conditionLabel = {
                'excellent': 'Excellent',
                'good': 'Good',
                'fair': 'Fair'
            }[listing.condition] || 'Good';

            const initials = listing.userName.split(' ').map(n => n[0]).join('').toUpperCase();
            const escapedId = typeof listing.id === 'string' ? listing.id.replace(/'/g, "\\'") : listing.id;

            return `
                <div class="exchange-card">
                    <div class="exchange-card-header">
                        <div class="exchange-book-cover">
                            ${listing.cover 
                                ? `<img src="${listing.cover}" alt="${listing.title}" onerror="this.outerHTML='<i class=\\'fas fa-book\\'></i>'">`
                                : '<i class="fas fa-book"></i>'
                            }
                        </div>
                        <div class="exchange-book-info">
                            <div class="exchange-book-title">${listing.title}</div>
                            <div class="exchange-book-author">by ${listing.author}</div>
                            <span class="exchange-condition ${conditionClass}">
                                <i class="fas fa-star"></i> ${conditionLabel}
                            </span>
                        </div>
                    </div>
                    <div class="exchange-card-body">
                        <div class="exchange-user">
                            <div class="user-avatar">${initials}</div>
                            <div class="user-info">
                                <div class="user-name">${listing.userName}</div>
                                <div class="user-location">
                                    <i class="fas fa-map-marker-alt"></i> ${listing.userLocation}
                                </div>
                            </div>
                        </div>
                        ${listing.wantedBooks ? `
                            <div class="exchange-wants">
                                <div class="exchange-wants-label">Looking for:</div>
                                <div class="exchange-wants-text">${listing.wantedBooks}</div>
                            </div>
                        ` : ''}
                    </div>
                    <div class="exchange-card-footer">
                        ${showDelete ? `
                            <button class="btn btn-outline" onclick="deleteListing('${escapedId}')" style="color: #ef4444; border-color: #ef4444;">
                                <i class="fas fa-trash"></i> Remove
                            </button>
                        ` : `
                            <button class="btn btn-outline" onclick="viewDetails('${escapedId}')">
                                <i class="fas fa-eye"></i> Details
                            </button>
                            <button class="btn btn-primary" onclick="openRequestModal('${escapedId}')">
                                <i class="fas fa-exchange-alt"></i> Request
                            </button>
                        `}
                    </div>
                </div>
            `;
        }

        // Load my listings
        async function loadMyListings() {
            const grid = document.getElementById('myListingsGrid');
            grid.innerHTML = '<div style="grid-column: 1/-1; text-align: center; padding: 2rem;"><i class="fas fa-spinner fa-spin"></i> Loading...</div>';
            
            const listings = await getMyListings();

            if (listings.length === 0) {
                grid.innerHTML = `
                    <div class="empty-state" style="grid-column: 1/-1;">
                        <i class="fas fa-inbox"></i>
                        <h3>No Listings Yet</h3>
                        <p>You haven't listed any books for exchange.</p>
                        <button class="btn btn-primary" onclick="switchTab('list')">
                            <i class="fas fa-plus"></i> List Your First Book
                        </button>
                    </div>
                `;
                return;
            }

            grid.innerHTML = listings.map(listing => createExchangeCard(listing, true)).join('');
        }

        // Load requests
        function loadRequests() {
            const container = document.getElementById('requestsContainer');
            const requests = getRequests();

            if (requests.length === 0) {
                container.innerHTML = `
                    <div class="empty-state">
                        <i class="fas fa-envelope-open"></i>
                        <h3>No Requests Yet</h3>
                        <p>Exchange requests you send or receive will appear here.</p>
                        <button class="btn btn-primary" onclick="switchTab('browse')">
                            <i class="fas fa-search"></i> Browse Books
                        </button>
                    </div>
                `;
                return;
            }

            container.innerHTML = `
                <div class="exchange-grid">
                    ${requests.map(req => `
                        <div class="exchange-card">
                            <div class="exchange-card-header">
                                <div class="exchange-book-cover">
                                    ${req.bookCover 
                                        ? `<img src="${req.bookCover}" alt="${req.bookTitle}">`
                                        : '<i class="fas fa-book"></i>'
                                    }
                                </div>
                                <div class="exchange-book-info">
                                    <div class="exchange-book-title">${req.bookTitle}</div>
                                    <div class="exchange-book-author">by ${req.bookAuthor}</div>
                                    <span class="listing-status status-pending">Pending</span>
                                </div>
                            </div>
                            <div class="exchange-card-body">
                                <div class="exchange-wants">
                                    <div class="exchange-wants-label">Your Message:</div>
                                    <div class="exchange-wants-text">${req.message || 'No message'}</div>
                                </div>
                                <p style="font-size: 0.8rem; color: var(--text-light); margin-top: 0.5rem;">
                                    Sent: ${new Date(req.createdAt).toLocaleDateString()}
                                </p>
                            </div>
                        </div>
                    `).join('')}
                </div>
            `;
        }

        // List a new book
        async function listBook(event) {
            event.preventDefault();

            const listingData = {
                title: document.getElementById('bookTitle').value,
                author: document.getElementById('bookAuthor').value,
                condition: document.getElementById('bookCondition').value,
                genre: document.getElementById('bookGenre').value,
                cover: document.getElementById('bookCover').value,
                userName: document.getElementById('userName').value,
                userLocation: document.getElementById('userLocation').value,
                wantedBooks: document.getElementById('wantedBooks').value,
                notes: document.getElementById('bookNotes').value
            };

            if (isUserLoggedIn) {
                // Save to database
                console.log('📤 Saving listing to database...');
                try {
                    const response = await fetch('includes/exchange_api.php', {
                        method: 'POST',
                        credentials: 'include',  // Include sessionid cookie
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            book_title: listingData.title,
                            book_author: listingData.author,
                            book_condition: listingData.condition,
                            book_image: listingData.cover,
                            description: listingData.notes,
                            location: listingData.userLocation,
                            exchange_for: listingData.wantedBooks
                        })
                    });
                    const data = await response.json();
                    console.log('📥 API Response:', data);
                    if (!data.success) {
                        throw new Error(data.error || 'Failed to list book');
                    }
                } catch (error) {
                    alert('Error: ' + error.message);
                    return;
                }
            } else {
                // Save to localStorage
                console.log('💾 User not logged in - saving to localStorage');
                const listing = {
                    id: 'user_' + Date.now(),
                    ...listingData,
                    status: 'active',
                    createdAt: new Date().toISOString()
                };

                const allListings = getLocalListings();
                allListings.unshift(listing);
                saveLocalListings(allListings);

                const myListings = getLocalMyListings();
                myListings.unshift(listing);
                saveLocalMyListings(myListings);
            }

            // Update stats
            await updateStats();

            // Reset form and show success
            resetForm();
            alert('Book listed successfully! Others can now see your listing.');
            switchTab('my-listings');
        }

        // Reset form
        function resetForm() {
            document.getElementById('listBookForm').reset();
        }

        // Delete listing
        async function deleteListing(id) {
            if (!confirm('Are you sure you want to remove this listing?')) return;

            if (isUserLoggedIn) {
                // Delete from database
                try {
                    const response = await fetch(`includes/exchange_api.php?id=${id}`, {
                        method: 'DELETE',
                        credentials: 'include'  // Include sessionid cookie
                    });
                    const data = await response.json();
                    if (!data.success) {
                        throw new Error(data.error || 'Failed to delete listing');
                    }
                } catch (error) {
                    alert('Error: ' + error.message);
                    return;
                }
            } else {
                // Remove from localStorage
                let allListings = getLocalListings();
                allListings = allListings.filter(l => l.id !== id);
                saveLocalListings(allListings);

                let myListings = getLocalMyListings();
                myListings = myListings.filter(l => l.id !== id);
                saveLocalMyListings(myListings);
            }

            // Reload
            await loadMyListings();
            await updateStats();
        }

        // Open request modal
        async function openRequestModal(listingId) {
            try {
                console.log('Opening request modal for listing:', listingId, 'Type:', typeof listingId);
                const listings = await getListings();
                console.log('Listings loaded:', listings.length);
                if (listings.length > 0) {
                    console.log('First listing ID:', listings[0].id, 'Type:', typeof listings[0].id);
                }
                
                // Convert both to string for consistent comparison
                const listing = listings.find(l => String(l.id) === String(listingId));
                
                if (!listing) {
                    console.error('Listing not found. Searched for ID:', listingId);
                    console.log('Available IDs:', listings.map(l => ({ id: l.id, type: typeof l.id })));
                    alert('Book not found. Please refresh and try again.');
                    return;
                }

                currentRequestBook = listing;
                const titleEl = document.getElementById('modalBookTitle');
                const authorEl = document.getElementById('modalBookAuthor');
                const messageEl = document.getElementById('requestMessage');
                const modalEl = document.getElementById('requestModal');
                
                if (!titleEl || !authorEl || !messageEl || !modalEl) {
                    console.error('Modal elements not found');
                    alert('Modal elements not found. Please refresh the page.');
                    return;
                }
                
                titleEl.textContent = listing.title;
                authorEl.textContent = `by ${listing.author}`;
                messageEl.value = '';
                modalEl.classList.add('active');
                console.log('Modal opened successfully for:', listing.title);
            } catch (error) {
                console.error('Error opening modal:', error);
                alert('Error: ' + error.message);
            }
        }

        // Close modal
        function closeModal() {
            document.getElementById('requestModal').classList.remove('active');
            currentRequestBook = null;
        }

        // Submit request
        function submitRequest() {
            if (!currentRequestBook) return;

            const message = document.getElementById('requestMessage').value;
            
            const request = {
                id: 'req_' + Date.now(),
                bookId: currentRequestBook.id,
                bookTitle: currentRequestBook.title,
                bookAuthor: currentRequestBook.author,
                bookCover: currentRequestBook.cover,
                ownerName: currentRequestBook.userName,
                message: message,
                status: 'pending',
                createdAt: new Date().toISOString()
            };

            const requests = getRequests();
            requests.unshift(request);
            saveRequests(requests);

            closeModal();
            alert('Exchange request sent! The owner will be notified.');
        }

        // View details (placeholder)
        async function viewDetails(listingId) {
            try {
                console.log('Viewing details for listing:', listingId, 'Type:', typeof listingId);
                const listings = await getListings();
                console.log('Listings loaded:', listings.length);
                
                // Convert both to string for consistent comparison
                const listing = listings.find(l => String(l.id) === String(listingId));
                
                if (!listing) {
                    console.error('Listing not found. Searched for ID:', listingId);
                    console.log('Available IDs:', listings.map(l => ({ id: l.id, type: typeof l.id })));
                    alert('Book not found. Please refresh and try again.');
                    return;
                }

                let details = `📚 ${listing.title}\n`;
                details += `✍️ by ${listing.author}\n`;
                details += `📍 Location: ${listing.userLocation}\n`;
                details += `⭐ Condition: ${listing.condition}\n`;
                if (listing.notes) details += `📝 Notes: ${listing.notes}\n`;
                if (listing.wantedBooks) details += `🔄 Looking for: ${listing.wantedBooks}`;

                alert(details);
            } catch (error) {
                console.error('Error viewing details:', error);
                alert('Error: ' + error.message);
            }
        }

        // Update stats (real data only)
        async function updateStats() {
            const listings = await getListings();
            const requests = getRequests();
            
            document.getElementById('totalListings').textContent = listings.length;
            document.getElementById('totalExchanges').textContent = requests.filter(r => r.status === 'completed').length;
            document.getElementById('totalUsers').textContent = new Set(listings.map(l => l.userName)).size;
        }

        // Clear all exchange data
        function clearAllData() {
            if (!confirm('Are you sure you want to clear ALL exchange data? This cannot be undone.')) return;
            
            localStorage.removeItem('bookExchangeListings');
            localStorage.removeItem('myBookListings');
            localStorage.removeItem('exchangeRequests');
            
            alert('All exchange data has been cleared!');
            location.reload();
        }

        // Initialize
        async function init() {
            // Check login status first
            await checkLoginStatus();
            console.log('User logged in:', isUserLoggedIn);
            
            await loadExchangeListings();
            await updateStats();
            
            // Close modal on outside click
            const requestModal = document.getElementById('requestModal');
            if (requestModal) {
                requestModal.addEventListener('click', (e) => {
                    if (e.target.classList.contains('modal-overlay')) {
                        closeModal();
                    }
                });
            }
        }

        // Start
        document.addEventListener('DOMContentLoaded', init);
    </script>
</body>
</html>