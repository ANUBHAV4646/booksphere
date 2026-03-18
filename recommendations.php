<?php
// Include db_config first - it handles session configuration
require_once __DIR__ . '/includes/db_config.php';

// Prevent caching
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Cache-Control: post-check=0, pre-check=0', false);
header('Pragma: no-cache');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
// Get user data (we know they're logged in because PHP check passed)
$user = getCurrentUser();
$userName = $user ? ($user['full_name'] ?: $user['username']) : 'User';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Recommendations - Book Sphere</title>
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

        .nav-links a:hover::after,
        .nav-links a.active::after {
            width: 100%;
        }

        .nav-links a.active {
            color: var(--primary);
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

        .ai-icon {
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
            animation: float 3s ease-in-out infinite;
            backdrop-filter: blur(10px);
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .hero-section h1 {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 0.75rem;
            letter-spacing: -0.02em;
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
            margin: 0 auto;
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
            margin-top: 0.25rem;
        }

        /* Preferences Section */
        .preferences-section {
            padding: 3rem 5%;
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .section-title i {
            color: var(--secondary);
        }

        .clear-btn {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.3);
            padding: 0.6rem 1.25rem;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        .clear-btn:hover {
            background: rgba(239, 68, 68, 0.2);
        }

        .preferences-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .preference-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .preference-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .preference-icon {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .preference-icon.topics {
            background: rgba(5, 150, 105, 0.1);
            color: var(--primary);
        }

        .preference-icon.authors {
            background: rgba(245, 158, 11, 0.1);
            color: var(--secondary);
        }

        .preference-icon.recent {
            background: rgba(139, 92, 246, 0.1);
            color: #8b5cf6;
        }

        .preference-title {
            font-weight: 600;
            color: var(--text-dark);
        }

        .tags-container {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .tag {
            background: var(--off-white);
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.85rem;
            color: var(--text-medium);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            border: 1px solid rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .tag:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .tag-count {
            background: var(--primary-gradient);
            color: white;
            padding: 0.15rem 0.5rem;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .empty-preferences {
            color: var(--text-light);
            font-size: 0.9rem;
            padding: 1rem 0;
        }

        /* Recommendations Section */
        .recommendations-section {
            padding: 2rem 5%;
            max-width: 1400px;
            margin: 0 auto;
        }

        .recommendation-category {
            margin-bottom: 3rem;
        }

        .category-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .category-badge {
            background: var(--primary-gradient);
            color: white;
            padding: 0.5rem 1.25rem;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 4px 15px rgba(5, 150, 105, 0.3);
        }

        .category-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--text-dark);
        }

        .category-reason {
            font-size: 0.9rem;
            color: var(--text-medium);
            margin-top: 0.5rem;
            font-style: italic;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .category-reason i {
            color: var(--secondary);
            font-size: 0.85rem;
        }

        .books-scroll {
            display: flex;
            gap: 1.5rem;
            overflow-x: auto;
            padding: 1rem 0.5rem;
            scroll-snap-type: x mandatory;
            scrollbar-width: thin;
            scrollbar-color: var(--primary) transparent;
        }

        .books-scroll::-webkit-scrollbar {
            height: 8px;
        }

        .books-scroll::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.05);
            border-radius: 4px;
        }

        .books-scroll::-webkit-scrollbar-thumb {
            background: var(--primary-gradient);
            border-radius: 4px;
        }

        .book-card {
            flex: 0 0 220px;
            scroll-snap-align: start;
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            cursor: pointer;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .book-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--card-hover-shadow);
        }

        .book-cover {
            position: relative;
            height: 280px;
            background: linear-gradient(135deg, #e0e5ec 0%, #f5f7fa 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .book-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .book-cover-placeholder {
            font-size: 4rem;
            color: var(--text-light);
        }

        .book-rating {
            position: absolute;
            top: 12px;
            right: 12px;
            background: white;
            padding: 0.4rem 0.8rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.3rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
            color: var(--text-dark);
        }

        .book-rating i {
            color: var(--secondary);
        }

        .book-info {
            padding: 1.25rem;
        }

        .book-title {
            font-weight: 600;
            font-size: 0.95rem;
            margin-bottom: 0.3rem;
            color: var(--text-dark);
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .book-author {
            color: var(--text-light);
            font-size: 0.85rem;
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 5rem 2rem;
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin: 2rem auto;
            border: 1px solid rgba(0, 0, 0, 0.05);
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

        /* Loading State */
        .loading-container {
            text-align: center;
            padding: 4rem;
        }

        .loading-spinner {
            width: 60px;
            height: 60px;
            border: 4px solid rgba(5, 150, 105, 0.1);
            border-top-color: var(--primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 1.5rem;
        }

        .loading-container p {
            color: var(--text-light);
            font-size: 1rem;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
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
            font-size: 0.95rem;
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
                border-bottom: 1px solid rgba(5, 150, 105, 0.1);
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

            .stats-container {
                gap: 1.5rem;
            }

            .stat-card {
                padding: 0.75rem 1.5rem;
            }

            .stat-number {
                font-size: 2rem;
            }

            .preferences-grid {
                grid-template-columns: 1fr;
            }

            .category-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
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
            <li><a href="recommendations.php" class="active">AI Picks</a></li>
            <li><a href="exchange.php">Exchange</a></li>
            <li><a href="wishlist.php">Wishlist</a></li>
        </ul>
        <div class="nav-buttons" id="navButtons">
            <a href="login.php" class="btn btn-ghost">Login</a>
            <a href="signup.php" class="btn btn-primary">Get Started</a>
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
                <i class="fas fa-sparkles"></i>
                <span>Powered by Groq AI</span>
            </div>
            <div class="ai-icon">
                <i class="fas fa-brain"></i>
            </div>
            <h1>Your <span>Personalized</span> Book Picks</h1>
            <p>Llama 3.3 70B analyzes your search history to curate book suggestions tailored just for you</p>
            <div style="margin-top: 1rem; display: flex; align-items: center; justify-content: center; gap: 0.5rem; font-size: 0.9rem; color: var(--text-medium);">
                <img src="https://groq.com/wp-content/uploads/2024/03/PBG-mark1-color.svg" alt="Groq" style="height: 20px; width: auto;" onerror="this.style.display='none'">
                <span>Real AI recommendations using Groq AI</span>
            </div>
        </section>

        <!-- Stats Section -->
        <section class="stats-section">
            <div class="stats-container">
                <div class="stat-card">
                    <div class="stat-number" id="searchCount">0</div>
                    <div class="stat-label">Searches Made</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number" id="topicsCount">0</div>
                    <div class="stat-label">Topics Explored</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number" id="authorsCount">0</div>
                    <div class="stat-label">Authors Discovered</div>
                </div>
            </div>
        </section>

        <!-- Preferences Section -->
        <section class="preferences-section">
            <div class="section-header">
                <h2 class="section-title">
                    <i class="fas fa-sliders-h"></i>
                    Your Reading Profile
                </h2>
                <button class="clear-btn" onclick="clearSearchHistory()">
                    <i class="fas fa-trash-alt"></i> Clear History
                </button>
            </div>
            <div class="preferences-grid" id="preferencesGrid">
                <!-- Preferences will be loaded here -->
            </div>
        </section>

        <!-- Recommendations Section -->
        <section class="recommendations-section" id="recommendationsSection">
            <!-- Recommendations will be loaded here -->
        </section>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2026 Book Sphere. Powered by Groq AI (Llama 3.3 70B).</p>
    </footer>

    <script>
        // Google Books API Configuration
        const GOOGLE_BOOKS_API_KEY = 'AIzaSyDGiZU0CgqDB5k3i9GT9huU-skAOYt7onc';
        const GOOGLE_BOOKS_API_URL = 'https://www.googleapis.com/books/v1/volumes';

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

        let isUserLoggedIn = false;

        // Check login status
        async function checkLoginStatus() {
            try {
                const response = await fetch('includes/auth_api.php?action=check', {
                    credentials: 'include'  // Include sessionid cookie
                });
                const data = await response.json();
                
                if (data.success && data.user) {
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
                    isUserLoggedIn = false;
                    return false;
                }
            } catch (error) {
                isUserLoggedIn = false;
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

        // Get search history - from database if logged in, else localStorage
        async function getSearchHistory() {
            // Try to get from database first if logged in
            if (isUserLoggedIn) {
                try {
                    const response = await fetch('includes/history_api.php', {
                        credentials: 'include'  // Include sessionid cookie
                    });
                    const data = await response.json();
                    if (data.success && data.history && data.history.length > 0) {
                        console.log('%c📚 Using database history', 'color: #10b981;', `(${data.history.length} searches)`);
                        return data.history;
                    }
                } catch (error) {
                    console.log('Failed to fetch from database, using localStorage');
                }
            }
            
            // Fallback to localStorage
            console.log('%c💾 Using localStorage history', 'color: #f59e0b;');
            return JSON.parse(localStorage.getItem('bookSearchHistory') || '[]');
        }

        // Clear search history
        async function clearSearchHistory() {
            if (confirm('Are you sure you want to clear your search history? This will reset your recommendations.')) {
                // Clear localStorage
                localStorage.removeItem('bookSearchHistory');
                
                // Clear database if logged in
                if (isUserLoggedIn) {
                    try {
                        await fetch('includes/history_api.php', { 
                            method: 'DELETE',
                            credentials: 'include'  // Include sessionid cookie
                        });
                    } catch (error) {
                        console.log('Failed to clear database history');
                    }
                }
                
                location.reload();
            }
        }

        // Analyze search history to extract preferences
        function analyzePreferences(history) {
            const topics = {};
            const authors = {};
            const recentSearches = [];

            history.forEach(item => {
                // Count search terms as topics
                const terms = item.query.toLowerCase().split(' ');
                terms.forEach(term => {
                    if (term.length > 3) {
                        topics[term] = (topics[term] || 0) + 1;
                    }
                });

                // Track categories if available
                if (item.categories) {
                    item.categories.forEach(cat => {
                        topics[cat.toLowerCase()] = (topics[cat.toLowerCase()] || 0) + 2;
                    });
                }

                // Track authors if available
                if (item.authors) {
                    item.authors.forEach(author => {
                        authors[author] = (authors[author] || 0) + 1;
                    });
                }

                // Track recent unique searches
                if (!recentSearches.includes(item.query) && recentSearches.length < 10) {
                    recentSearches.push(item.query);
                }
            });

            // Sort by frequency and get top items
            const topTopics = Object.entries(topics)
                .sort((a, b) => b[1] - a[1])
                .slice(0, 8);

            const topAuthors = Object.entries(authors)
                .sort((a, b) => b[1] - a[1])
                .slice(0, 5);

            return {
                topics: topTopics,
                authors: topAuthors,
                recentSearches: recentSearches.slice(0, 5)
            };
        }

        // Render preferences cards
        function renderPreferences(preferences) {
            const grid = document.getElementById('preferencesGrid');
            
            grid.innerHTML = `
                <!-- Topics Card -->
                <div class="preference-card">
                    <div class="preference-header">
                        <div class="preference-icon topics">
                            <i class="fas fa-tags"></i>
                        </div>
                        <span class="preference-title">Favorite Topics</span>
                    </div>
                    <div class="tags-container">
                        ${preferences.topics.length > 0 
                            ? preferences.topics.map(([topic, count]) => `
                                <span class="tag">
                                    ${topic}
                                    <span class="tag-count">${count}</span>
                                </span>
                            `).join('')
                            : '<span class="empty-preferences">No topics yet. Start searching!</span>'
                        }
                    </div>
                </div>

                <!-- Authors Card -->
                <div class="preference-card">
                    <div class="preference-header">
                        <div class="preference-icon authors">
                            <i class="fas fa-user-edit"></i>
                        </div>
                        <span class="preference-title">Discovered Authors</span>
                    </div>
                    <div class="tags-container">
                        ${preferences.authors.length > 0 
                            ? preferences.authors.map(([author, count]) => `
                                <span class="tag">
                                    ${author}
                                    <span class="tag-count">${count}</span>
                                </span>
                            `).join('')
                            : '<span class="empty-preferences">No authors tracked yet</span>'
                        }
                    </div>
                </div>

                <!-- Recent Searches Card -->
                <div class="preference-card">
                    <div class="preference-header">
                        <div class="preference-icon recent">
                            <i class="fas fa-history"></i>
                        </div>
                        <span class="preference-title">Recent Searches</span>
                    </div>
                    <div class="tags-container">
                        ${preferences.recentSearches.length > 0 
                            ? preferences.recentSearches.map(search => `
                                <span class="tag" onclick="window.location.href='search.php?q=${encodeURIComponent(search)}'" style="cursor: pointer;">
                                    <i class="fas fa-search" style="font-size: 0.7rem; color: var(--primary);"></i>
                                    ${search}
                                </span>
                            `).join('')
                            : '<span class="empty-preferences">No recent searches</span>'
                        }
                    </div>
                </div>
            `;
        }

        // Update stats
        function updateStats(history, preferences) {
            document.getElementById('searchCount').textContent = history.length;
            document.getElementById('topicsCount').textContent = preferences.topics.length;
            document.getElementById('authorsCount').textContent = preferences.authors.length;
        }

        // Fetch books for a query
        async function fetchBooks(query, maxResults = 10) {
            try {
                const response = await fetch(
                    `${GOOGLE_BOOKS_API_URL}?q=${encodeURIComponent(query)}&maxResults=${maxResults}&key=${GOOGLE_BOOKS_API_KEY}&orderBy=relevance`
                );
                if (!response.ok) throw new Error('API request failed');
                const data = await response.json();
                return data.items || [];
            } catch (error) {
                console.error('Error fetching books:', error);
                return [];
            }
        }

        // Create book card HTML
        function createBookCard(book) {
            const volumeInfo = book.volumeInfo || {};
            const title = volumeInfo.title || 'Unknown Title';
            const authors = volumeInfo.authors ? volumeInfo.authors.join(', ') : 'Unknown Author';
            const thumbnail = volumeInfo.imageLinks?.thumbnail?.replace('http:', 'https:') || '';
            const rating = volumeInfo.averageRating || 0;

            return `
                <div class="book-card" onclick="window.location.href='book-detail.php?id=${book.id}'">
                    <div class="book-cover">
                        ${thumbnail 
                            ? `<img src="${thumbnail}" alt="${title}" onerror="this.outerHTML='<i class=\\'fas fa-book book-cover-placeholder\\'></i>'">`
                            : '<i class="fas fa-book book-cover-placeholder"></i>'
                        }
                        ${rating > 0 ? `
                            <div class="book-rating">
                                <i class="fas fa-star"></i>
                                ${rating.toFixed(1)}
                            </div>
                        ` : ''}
                    </div>
                    <div class="book-info">
                        <div class="book-title">${title}</div>
                        <div class="book-author">${authors}</div>
                    </div>
                </div>
            `;
        }

        // Call Groq AI for smart recommendations
        async function getAIRecommendations(history) {
            try {
                const response = await fetch('groq-recommend.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ history: history })
                });
                
                if (!response.ok) {
                    throw new Error('AI API request failed');
                }
                
                const data = await response.json();
                
                if (data.success && data.recommendations) {
                    // Log AI source for debugging
                    console.log('%c✅ AI Recommendations Active', 'color: #10b981; font-weight: bold; font-size: 14px;');
                    console.log('Source:', data.aiSource || 'Groq Llama 3.3 70B');
                    console.log('Categories generated:', data.recommendations.length);
                    if (data.debug) console.log('Debug:', data.debug);
                    return data.recommendations;
                }
                
                throw new Error(data.error || 'Unknown error');
            } catch (error) {
                console.error('%c❌ AI Recommendation error:', 'color: #ef4444; font-weight: bold;', error);
                console.log('%c⚠️ Falling back to basic recommendations', 'color: #f59e0b;');
                return null;
            }
        }

        // Render recommendations
        async function renderRecommendations(preferences, history) {
            const section = document.getElementById('recommendationsSection');

            // Show loading with AI branding
            section.innerHTML = `
                <div class="loading-container">
                    <div class="loading-spinner"></div>
                    <p><i class="fas fa-robot"></i> Groq AI (Llama 3.3 70B) is analyzing your reading preferences...</p>
                </div>
            `;

            // If no history, show empty state
            if (history.length === 0) {
                section.innerHTML = `
                    <div class="empty-state">
                        <i class="fas fa-search"></i>
                        <h3>No Search History Yet</h3>
                        <p>Start exploring books to get personalized recommendations from Groq AI based on your interests!</p>
                        <a href="search.php" class="btn btn-primary">
                            <i class="fas fa-search"></i> Start Searching
                        </a>
                    </div>
                `;
                return;
            }

            let recommendationsHTML = '';

            // Get AI-powered recommendations from Groq AI
            const aiRecommendations = await getAIRecommendations(history);
            
            if (aiRecommendations && aiRecommendations.length > 0) {
                // Process AI recommendations
                for (const rec of aiRecommendations) {
                    // Fetch books for the first query in this category
                    const query = rec.queries && rec.queries.length > 0 ? rec.queries[0] : rec.category;
                    const books = await fetchBooks(query, 12);
                    
                    if (books.length > 0) {
                        recommendationsHTML += `
                            <div class="recommendation-category">
                                <div class="category-header">
                                    <span class="category-badge"><i class="${rec.icon || 'fas fa-robot'}"></i> AI Pick</span>
                                    <h3 class="category-title">${rec.category}</h3>
                                    <p class="category-reason"><i class="fas fa-sparkles"></i> ${rec.reason}</p>
                                </div>
                                <div class="books-scroll">
                                    ${books.map(book => createBookCard(book)).join('')}
                                </div>
                            </div>
                        `;
                    }
                }
            }

            // Fallback: Add some standard recommendations based on preferences if AI returned few results
            if (recommendationsHTML === '' || (aiRecommendations && aiRecommendations.length < 3)) {
                // Based on top topics (fallback)
                if (preferences.topics.length > 0) {
                    const topTopic = preferences.topics[0][0];
                    const topicBooks = await fetchBooks(`subject:${topTopic}`, 12);
                    
                    if (topicBooks.length > 0) {
                        recommendationsHTML += `
                            <div class="recommendation-category">
                                <div class="category-header">
                                    <span class="category-badge"><i class="fas fa-fire"></i> Hot Topic</span>
                                    <h3 class="category-title">Because you love "${topTopic}"</h3>
                                </div>
                                <div class="books-scroll">
                                    ${topicBooks.map(book => createBookCard(book)).join('')}
                                </div>
                            </div>
                        `;
                    }
                }

                // Based on favorite author (fallback)
                if (preferences.authors.length > 0) {
                    const topAuthor = preferences.authors[0][0];
                    const authorBooks = await fetchBooks(`inauthor:"${topAuthor}"`, 10);
                    
                    if (authorBooks.length > 0) {
                        recommendationsHTML += `
                            <div class="recommendation-category">
                                <div class="category-header">
                                    <span class="category-badge"><i class="fas fa-user-edit"></i> Favorite Author</span>
                                    <h3 class="category-title">More from ${topAuthor}</h3>
                                </div>
                                <div class="books-scroll">
                                    ${authorBooks.map(book => createBookCard(book)).join('')}
                                </div>
                            </div>
                        `;
                    }
                }
            }

            // Fallback if no recommendations generated
            if (!recommendationsHTML) {
                recommendationsHTML = `
                    <div class="empty-state">
                        <i class="fas fa-book-open"></i>
                        <h3>Building Your Profile</h3>
                        <p>Search for more books to help our AI understand your preferences better!</p>
                        <a href="search.php" class="btn btn-primary">
                            <i class="fas fa-search"></i> Explore More
                        </a>
                    </div>
                `;
            }

            section.innerHTML = recommendationsHTML;
        }

        // Initialize
        async function init() {
            // Check login status first
            await checkLoginStatus();
            console.log('User logged in:', isUserLoggedIn);

            // Get history (from database if logged in, else localStorage)
            const history = await getSearchHistory();
            const preferences = analyzePreferences(history);

            updateStats(history, preferences);
            renderPreferences(preferences);
            await renderRecommendations(preferences, history);
        }

        // Start
        document.addEventListener('DOMContentLoaded', init);
    </script>
</body>
</html>