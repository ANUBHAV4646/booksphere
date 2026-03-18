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
    <title>My Wishlist - Book Sphere</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            /* Emerald & Gold Theme */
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

        /* Custom Scrollbar */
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
            -webkit-backdrop-filter: blur(20px);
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
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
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

        .nav-links a:hover {
            color: var(--primary);
        }

        .nav-links a:hover::after {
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
            transform: translateY(-2px);
        }

        .btn-danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.4);
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(239, 68, 68, 0.5);
        }

        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
        }

        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--text-dark);
            padding: 0.5rem;
        }

        /* Main Content */
        .main-content {
            padding-top: 100px;
            min-height: 100vh;
        }

        /* Page Header */
        .page-header {
            background: var(--hero-gradient);
            padding: 3rem 5%;
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Ccircle cx='30' cy='30' r='1'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .page-header > * {
            position: relative;
            z-index: 1;
        }

        .page-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.6rem 1.25rem;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 500;
            margin-bottom: 1rem;
            backdrop-filter: blur(10px);
        }

        .page-badge i {
            color: var(--secondary-light);
        }

        .page-header h1 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            letter-spacing: -0.02em;
        }

        .page-header p {
            font-size: 1.1rem;
            opacity: 0.9;
            max-width: 500px;
            margin: 0 auto;
        }

        .wishlist-stats {
            display: flex;
            justify-content: center;
            gap: 3rem;
            margin-top: 2rem;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--secondary-light);
            line-height: 1;
        }

        .stat-label {
            font-size: 0.9rem;
            opacity: 0.8;
            margin-top: 0.25rem;
        }

        /* Wishlist Section */
        .wishlist-section {
            padding: 3rem 5%;
            max-width: 1400px;
            margin: 0 auto;
        }

        .wishlist-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .wishlist-header h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .wishlist-header h2 i {
            color: var(--primary);
        }

        .wishlist-actions {
            display: flex;
            gap: 1rem;
        }

        /* Wishlist Grid */
        .wishlist-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
        }

        .wishlist-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            display: flex;
            flex-direction: column;
        }

        .wishlist-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--card-hover-shadow);
        }

        .wishlist-card-content {
            display: flex;
            gap: 1.25rem;
            padding: 1.5rem;
            flex: 1;
        }

        .wishlist-cover {
            width: 100px;
            height: 150px;
            border-radius: 12px;
            overflow: hidden;
            flex-shrink: 0;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }

        .wishlist-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .wishlist-cover-placeholder {
            width: 100%;
            height: 100%;
            background: var(--hero-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255, 255, 255, 0.5);
            font-size: 2.5rem;
        }

        .wishlist-info {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .wishlist-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 0.25rem;
            line-height: 1.3;
        }

        .wishlist-author {
            font-size: 0.9rem;
            color: var(--text-light);
            margin-bottom: 0.75rem;
        }

        .wishlist-rating {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.75rem;
        }

        .wishlist-rating .stars {
            color: var(--secondary);
            font-size: 0.9rem;
            letter-spacing: 2px;
        }

        .wishlist-rating .rating-text {
            font-size: 0.85rem;
            color: var(--text-light);
        }

        .wishlist-date {
            font-size: 0.8rem;
            color: var(--text-light);
            margin-top: auto;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .wishlist-card-actions {
            display: flex;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
        }

        .wishlist-card-actions .btn {
            flex: 1;
            border-radius: 0;
            justify-content: center;
        }

        .wishlist-card-actions .btn:first-child {
            border-bottom-left-radius: 20px;
        }

        .wishlist-card-actions .btn:last-child {
            border-bottom-right-radius: 20px;
        }

        .btn-icon {
            background: none;
            border: none;
            padding: 1rem;
            color: var(--text-light);
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 1rem;
        }

        .btn-icon:hover {
            color: #ef4444;
            background: rgba(239, 68, 68, 0.1);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 6rem 2rem;
            grid-column: 1 / -1;
        }

        .empty-state-icon {
            width: 120px;
            height: 120px;
            background: rgba(5, 150, 105, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
        }

        .empty-state-icon i {
            font-size: 3.5rem;
            color: var(--primary);
        }

        .empty-state h2 {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 0.75rem;
        }

        .empty-state p {
            color: var(--text-medium);
            font-size: 1.1rem;
            margin-bottom: 2rem;
            max-width: 400px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Footer */
        .footer {
            background: var(--darker);
            color: white;
            padding: 2.5rem 5%;
            text-align: center;
            margin-top: 3rem;
        }

        .footer p {
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .footer a {
            color: var(--primary-light);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer a:hover {
            color: var(--secondary-light);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .nav-links, .nav-buttons {
                display: none;
            }

            .mobile-menu-btn {
                display: block;
            }

            .page-header h1 {
                font-size: 1.75rem;
            }

            .wishlist-stats {
                gap: 1.5rem;
            }

            .stat-number {
                font-size: 1.75rem;
            }

            .wishlist-grid {
                grid-template-columns: 1fr;
            }

            .wishlist-header {
                flex-direction: column;
                text-align: center;
            }
        }

        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .wishlist-card {
            animation: fadeIn 0.5s ease forwards;
        }

        .wishlist-card:nth-child(1) { animation-delay: 0.1s; }
        .wishlist-card:nth-child(2) { animation-delay: 0.2s; }
        .wishlist-card:nth-child(3) { animation-delay: 0.3s; }
        .wishlist-card:nth-child(4) { animation-delay: 0.4s; }
        .wishlist-card:nth-child(5) { animation-delay: 0.5s; }
        .wishlist-card:nth-child(6) { animation-delay: 0.6s; }
    </style>
</head>
<body>
    <!-- Navigation -->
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
            <li><a href="exchange.php">Exchange</a></li>
            <li><a href="wishlist.php" style="color: var(--primary);">Wishlist</a></li>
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
        <!-- Page Header -->
        <div class="page-header">
            <div class="page-badge">
                <i class="fas fa-heart"></i>
                Your Collection
            </div>
            <h1>My Wishlist</h1>
            <p>Books you've saved to read later</p>
            <div class="wishlist-stats">
                <div class="stat-item">
                    <div class="stat-number" id="totalBooks">0</div>
                    <div class="stat-label">Books Saved</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number" id="totalAuthors">0</div>
                    <div class="stat-label">Authors</div>
                </div>
            </div>
        </div>

        <!-- Wishlist Section -->
        <div class="wishlist-section">
            <div class="wishlist-header">
                <h2><i class="fas fa-bookmark"></i> Saved Books</h2>
                <div class="wishlist-actions">
                    <button class="btn btn-outline btn-sm" onclick="sortWishlist('date')">
                        <i class="fas fa-sort"></i> Sort by Date
                    </button>
                    <button class="btn btn-danger btn-sm" onclick="clearWishlist()" id="clearAllBtn" style="display: none;">
                        <i class="fas fa-trash"></i> Clear All
                    </button>
                </div>
            </div>

            <div class="wishlist-grid" id="wishlistGrid">
                <!-- Wishlist items will be loaded here -->
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2026 <a href="index.php">Book Sphere</a>. All rights reserved. | Powered by Google Books API</p>
    </footer>

    <script>
        let isUserLoggedIn = false;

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
                    return false;
                }
            } catch (error) {
                console.error('Auth check error:', error);
                isUserLoggedIn = false;
                return false;
            }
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

        // Get wishlist from localStorage (fallback)
        function getLocalWishlist() {
            return JSON.parse(localStorage.getItem('bookWishlist') || '[]');
        }

        // Save wishlist to localStorage (fallback)
        function saveLocalWishlist(wishlist) {
            localStorage.setItem('bookWishlist', JSON.stringify(wishlist));
        }

        // Get wishlist from database or localStorage
        async function getWishlist() {
            try {
                const response = await fetch('includes/wishlist_api.php', {
                    credentials: 'include'  // Include sessionid cookie
                });
                const data = await response.json();
                if (data.success && data.wishlist) {
                    console.log('✅ Loaded wishlist from database:', data.wishlist.length, 'items');
                    return data.wishlist.map(item => ({
                        id: item.book_id,
                        title: item.book_title,
                        authors: item.book_author,
                        thumbnail: item.book_thumbnail,
                        rating: parseFloat(item.book_rating) || 0,
                        addedAt: item.added_at
                    }));
                }
            } catch (error) {
                console.log('❌ Database error, using localStorage:', error);
            }
            return getLocalWishlist();
        }

        // Get star rating HTML
        function getStarRating(rating) {
            const fullStars = Math.floor(rating || 0);
            const emptyStars = 5 - fullStars;
            return '★'.repeat(fullStars) + '☆'.repeat(emptyStars);
        }

        // Format date
        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
        }

        // Load wishlist
        async function loadWishlist() {
            const wishlistGrid = document.getElementById('wishlistGrid');
            const clearAllBtn = document.getElementById('clearAllBtn');
            
            wishlistGrid.innerHTML = '<div style="text-align: center; padding: 2rem;"><i class="fas fa-spinner fa-spin"></i> Loading...</div>';
            
            const wishlist = await getWishlist();
            
            // Update stats
            document.getElementById('totalBooks').textContent = wishlist.length;
            const uniqueAuthors = new Set(wishlist.map(book => book.authors)).size;
            document.getElementById('totalAuthors').textContent = uniqueAuthors;

            if (wishlist.length === 0) {
                clearAllBtn.style.display = 'none';
                wishlistGrid.innerHTML = `
                    <div class="empty-state">
                        <div class="empty-state-icon">
                            <i class="far fa-heart"></i>
                        </div>
                        <h2>Your wishlist is empty</h2>
                        <p>Start adding books you'd like to read later!</p>
                        <a href="search.php" class="btn btn-primary">
                            <i class="fas fa-search"></i> Discover Books
                        </a>
                    </div>
                `;
                return;
            }

            clearAllBtn.style.display = 'inline-flex';

            wishlistGrid.innerHTML = wishlist.map((book, index) => `
                <div class="wishlist-card" data-id="${book.id}">
                    <div class="wishlist-card-content">
                        <div class="wishlist-cover">
                            ${book.thumbnail ? 
                                `<img src="${book.thumbnail}" alt="${book.title}" onerror="this.parentElement.innerHTML='<div class=\\'wishlist-cover-placeholder\\'><i class=\\'fas fa-book\\'></i></div>';">` :
                                `<div class="wishlist-cover-placeholder"><i class="fas fa-book"></i></div>`
                            }
                        </div>
                        <div class="wishlist-info">
                            <h3 class="wishlist-title">${book.title.length > 40 ? book.title.substring(0, 40) + '...' : book.title}</h3>
                            <p class="wishlist-author">by ${book.authors || 'Unknown Author'}</p>
                            <div class="wishlist-rating">
                                <span class="stars">${getStarRating(book.rating)}</span>
                                <span class="rating-text">${book.rating ? book.rating.toFixed(1) : 'N/A'}</span>
                            </div>
                            <p class="wishlist-date">
                                <i class="far fa-clock"></i>
                                Added ${formatDate(book.addedAt)}
                            </p>
                        </div>
                    </div>
                    <div class="wishlist-card-actions">
                        <a href="book-detail.php?id=${book.id}" class="btn btn-primary btn-sm">
                            <i class="fas fa-eye"></i> View Details
                        </a>
                        <button class="btn-icon" onclick="removeFromWishlist('${book.id}')" title="Remove from wishlist">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            `).join('');
        }

        // Remove from wishlist
        async function removeFromWishlist(bookId) {
            if (!confirm('Remove this book from your wishlist?')) return;
            
            if (isUserLoggedIn) {
                try {
                    const response = await fetch(`includes/wishlist_api.php?book_id=${bookId}`, {
                        method: 'DELETE',
                        credentials: 'include'  // Include sessionid cookie
                    });
                    const data = await response.json();
                    if (!data.success) {
                        throw new Error(data.error || 'Failed to remove');
                    }
                } catch (error) {
                    alert('Error: ' + error.message);
                    return;
                }
            } else {
                let wishlist = getLocalWishlist();
                wishlist = wishlist.filter(book => book.id !== bookId);
                saveLocalWishlist(wishlist);
            }
            
            // Animate removal
            const card = document.querySelector(`.wishlist-card[data-id="${bookId}"]`);
            if (card) {
                card.style.transform = 'scale(0.8)';
                card.style.opacity = '0';
                setTimeout(() => {
                    loadWishlist();
                }, 300);
            } else {
                loadWishlist();
            }
        }

        // Clear entire wishlist
        async function clearWishlist() {
            if (!confirm('Are you sure you want to clear your entire wishlist? This cannot be undone.')) return;
            
            if (isUserLoggedIn) {
                try {
                    const response = await fetch('includes/wishlist_api.php?action=clear', {
                        method: 'DELETE',
                        credentials: 'include'  // Include sessionid cookie
                    });
                    const data = await response.json();
                    if (!data.success) {
                        throw new Error(data.error || 'Failed to clear');
                    }
                } catch (error) {
                    alert('Error: ' + error.message);
                    return;
                }
            } else {
                localStorage.removeItem('bookWishlist');
            }
            loadWishlist();
        }

        // Sort wishlist - only works with localStorage for now
        async function sortWishlist(sortBy) {
            let wishlist = await getWishlist();
            
            if (sortBy === 'date') {
                wishlist.sort((a, b) => new Date(b.addedAt) - new Date(a.addedAt));
            } else if (sortBy === 'title') {
                wishlist.sort((a, b) => a.title.localeCompare(b.title));
            } else if (sortBy === 'rating') {
                wishlist.sort((a, b) => (b.rating || 0) - (a.rating || 0));
            }
            
            // For now, sorting creates a local copy for display
            // Re-display sorted list
            const wishlistGrid = document.getElementById('wishlistGrid');
            wishlistGrid.innerHTML = wishlist.map((book, index) => `
                <div class="wishlist-card" data-id="${book.id}">
                    <div class="wishlist-card-content">
                        <div class="wishlist-cover">
                            ${book.thumbnail ? 
                                `<img src="${book.thumbnail}" alt="${book.title}" onerror="this.parentElement.innerHTML='<div class=\\'wishlist-cover-placeholder\\'><i class=\\'fas fa-book\\'></i></div>';">` :
                                `<div class="wishlist-cover-placeholder"><i class="fas fa-book"></i></div>`
                            }
                        </div>
                        <div class="wishlist-info">
                            <h3 class="wishlist-title">${book.title.length > 40 ? book.title.substring(0, 40) + '...' : book.title}</h3>
                            <p class="wishlist-author">by ${book.authors || 'Unknown Author'}</p>
                            <div class="wishlist-rating">
                                <span class="stars">${getStarRating(book.rating)}</span>
                                <span class="rating-text">${book.rating ? book.rating.toFixed(1) : 'N/A'}</span>
                            </div>
                            <p class="wishlist-date">
                                <i class="far fa-clock"></i>
                                Added ${formatDate(book.addedAt)}
                            </p>
                        </div>
                    </div>
                    <div class="wishlist-card-actions">
                        <a href="book-detail.php?id=${book.id}" class="btn btn-primary btn-sm">
                            <i class="fas fa-eye"></i> View Details
                        </a>
                        <button class="btn-icon" onclick="removeFromWishlist('${book.id}')" title="Remove from wishlist">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            `).join('');
        }

        // Initialize
        async function init() {
            // Check login status first
            await checkLoginStatus();
            console.log('User logged in:', isUserLoggedIn);
            
            await loadWishlist();
        }

        // Start
        document.addEventListener('DOMContentLoaded', init);
    </script>
</body>
</html>