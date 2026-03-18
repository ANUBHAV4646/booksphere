 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Books - Book Sphere</title>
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

        .btn-primary {
            background: var(--primary-gradient);
            color: white;
            box-shadow: 0 4px 15px rgba(5, 150, 105, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(5, 150, 105, 0.5);
        }

        /* Main Content */
        .main-content {
            padding-top: 100px;
            min-height: 100vh;
        }

        /* Search Header */
        .search-header {
            background: var(--hero-gradient);
            padding: 4rem 5%;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .search-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Ccircle cx='30' cy='30' r='1'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .search-header > * {
            position: relative;
            z-index: 1;
        }

        .search-badge {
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

        .search-badge i {
            color: var(--secondary-light);
        }

        .search-header h1 {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 0.75rem;
            letter-spacing: -0.02em;
        }

        .search-header h1 span {
            background: linear-gradient(135deg, var(--secondary-light) 0%, #fcd34d 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .search-header p {
            font-size: 1.15rem;
            opacity: 0.9;
            margin-bottom: 2.5rem;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }

        .search-box {
            max-width: 700px;
            margin: 0 auto;
            display: flex;
            background: white;
            border-radius: 16px;
            padding: 0.5rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        .search-box input {
            flex: 1;
            border: none;
            padding: 1.25rem 1.5rem;
            font-size: 1.05rem;
            font-family: inherit;
            background: transparent;
            outline: none;
            color: var(--text-dark);
            border-radius: 12px;
        }

        .search-box input::placeholder {
            color: var(--text-light);
        }

        .search-box button {
            background: var(--primary-gradient);
            color: white;
            border: none;
            padding: 1.25rem 2.5rem;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            font-size: 1rem;
            font-family: inherit;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(5, 150, 105, 0.4);
        }

        .search-box button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(5, 150, 105, 0.5);
        }

        /* Filter Section */
        .filters-section {
            padding: 1.5rem 5%;
            background: white;
            border-bottom: 1px solid rgba(5, 150, 105, 0.1);
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
        }

        .filter-btn {
            padding: 0.6rem 1.5rem;
            border-radius: 10px;
            border: 2px solid #e2e8f0;
            background: white;
            color: var(--text-medium);
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: inherit;
            font-size: 0.9rem;
        }

        .filter-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: rgba(5, 150, 105, 0.05);
        }

        .filter-btn.active {
            border-color: var(--primary);
            color: white;
            background: var(--primary-gradient);
            box-shadow: 0 4px 15px rgba(5, 150, 105, 0.3);
        }

        /* Results Section */
        .results-section {
            padding: 2rem 5%;
            max-width: 1400px;
            margin: 0 auto;
        }

        .results-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .results-count {
            font-size: 1.1rem;
            color: var(--text-light);
        }

        .results-count span {
            font-weight: 600;
            color: var(--text-dark);
        }

        .sort-select {
            padding: 0.75rem 1.25rem;
            border-radius: 10px;
            border: 2px solid #e2e8f0;
            font-family: inherit;
            font-size: 0.9rem;
            cursor: pointer;
            outline: none;
            color: var(--text-medium);
            background: white;
            transition: all 0.3s ease;
        }

        .sort-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.1);
        }

        /* Books Grid */
        .books-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 2rem;
        }

        .book-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            cursor: pointer;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .book-card:hover {
            transform: translateY(-12px);
            box-shadow: var(--card-hover-shadow);
        }

        .book-cover {
            height: 280px;
            background: linear-gradient(135deg, #e0e5ec 0%, #f5f7fa 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        .book-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .book-badge {
            position: absolute;
            top: 1rem;
            left: 1rem;
            background: var(--secondary-gradient);
            color: white;
            padding: 0.4rem 1rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .book-info {
            padding: 1.5rem;
        }

        .book-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--text-dark);
        }

        .book-author {
            font-size: 0.9rem;
            color: var(--text-light);
            margin-bottom: 0.75rem;
        }

        .book-meta {
            display: flex;
            gap: 1rem;
            margin-bottom: 0.75rem;
            font-size: 0.85rem;
            color: var(--text-light);
        }

        .book-meta span {
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .book-rating {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .stars {
            color: var(--secondary);
            letter-spacing: 2px;
        }

        .rating-text {
            font-size: 0.85rem;
            color: var(--text-light);
        }

        .book-card .btn {
            width: 100%;
            justify-content: center;
        }

        /* Loading State */
        .loading-container {
            grid-column: 1 / -1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 4rem;
            gap: 1rem;
        }

        .loading-spinner {
            width: 60px;
            height: 60px;
            border: 4px solid rgba(5, 150, 105, 0.1);
            border-top: 4px solid var(--primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Empty State */
        .empty-state {
            grid-column: 1 / -1;
            text-align: center;
            padding: 4rem;
        }

        .empty-state i {
            font-size: 4rem;
            color: var(--secondary);
            margin-bottom: 1rem;
        }

        .empty-state h3 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }

        .empty-state p {
            color: var(--text-light);
            margin-bottom: 1.5rem;
        }

        /* Initial State */
        .initial-state {
            grid-column: 1 / -1;
            text-align: center;
            padding: 4rem;
        }

        .initial-state i {
            font-size: 5rem;
            color: var(--primary);
            margin-bottom: 1.5rem;
        }

        .initial-state h3 {
            font-size: 2rem;
            margin-bottom: 0.75rem;
            font-weight: 700;
            color: var(--text-dark);
        }

        .initial-state p {
            color: var(--text-medium);
            font-size: 1.1rem;
        }

        .suggestions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 2rem;
        }

        .suggestion-chip {
            padding: 0.75rem 1.5rem;
            background: white;
            border-radius: 12px;
            border: 2px solid #e2e8f0;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: inherit;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .suggestion-chip:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: rgba(5, 150, 105, 0.05);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(5, 150, 105, 0.15);
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
            margin-top: 3rem;
        }

        .page-btn {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            border: 2px solid #e2e8f0;
            background: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            transition: all 0.3s ease;
            font-family: inherit;
            color: var(--text-medium);
        }

        .page-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .page-btn.active {
            background: var(--primary-gradient);
            color: white;
            border-color: transparent;
            box-shadow: 0 4px 15px rgba(5, 150, 105, 0.3);
        }

        .page-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .page-btn:disabled:hover {
            border-color: #e2e8f0;
            color: var(--text-medium);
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

        /* Mobile Menu */
        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--text-dark);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .nav-links, .nav-buttons {
                display: none;
            }

            .mobile-menu-btn {
                display: block;
            }

            .search-header h1 {
                font-size: 1.8rem;
            }

            .search-box {
                flex-direction: column;
                border-radius: 20px;
            }

            .search-box button {
                width: 100%;
                justify-content: center;
            }

            .filters-section {
                justify-content: flex-start;
                overflow-x: auto;
                flex-wrap: nowrap;
                padding-bottom: 1rem;
            }

            .filter-btn {
                flex-shrink: 0;
            }

            .results-header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .books-grid {
                grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
                gap: 1rem;
            }

            .book-cover {
                height: 200px;
            }

            .book-info {
                padding: 1rem;
            }
        }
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
            <li><a href="#" class="active">Search</a></li>
            <li><a href="recommendations.php">AI Picks</a></li>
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
        <!-- Search Header -->
        <div class="search-header">
            <div class="search-badge">
                <i class="fas fa-sparkles"></i>
                Powered by Google Books
            </div>
            <h1>Search <span>Books</span></h1>
            <p>Explore millions of books from the world's largest library</p>
            <div class="search-box">
                <input type="text" id="searchInput" placeholder="Search by title, author, ISBN, or keyword...">
                <button onclick="performSearch()">
                    <i class="fas fa-search"></i>
                    Search
                </button>
            </div>
        </div>

        <!-- Filters -->
        <div class="filters-section">
            <button class="filter-btn active" data-filter="all">All Books</button>
            <button class="filter-btn" data-filter="fiction">Fiction</button>
            <button class="filter-btn" data-filter="non-fiction">Non-Fiction</button>
            <button class="filter-btn" data-filter="science">Science</button>
            <button class="filter-btn" data-filter="technology">Technology</button>
            <button class="filter-btn" data-filter="business">Business</button>
            <button class="filter-btn" data-filter="self-help">Self Help</button>
            <button class="filter-btn" data-filter="biography">Biography</button>
        </div>

        <!-- Results Section -->
        <div class="results-section">
            <div class="results-header" id="resultsHeader" style="display: none;">
                <div class="results-count">
                    Showing <span id="resultCount">0</span> results for "<span id="searchTerm"></span>"
                </div>
                <select class="sort-select" id="sortSelect" onchange="sortResults()">
                    <option value="relevance">Sort by: Relevance</option>
                    <option value="newest">Newest First</option>
                    <option value="rating">Highest Rated</option>
                </select>
            </div>

            <div class="books-grid" id="booksGrid">
                <!-- Initial State -->
                <div class="initial-state" id="initialState">
                    <i class="fas fa-book-reader"></i>
                    <h3>Start Your Book Discovery</h3>
                    <p>Search for any book by title, author, or topic</p>
                    <div class="suggestions">
                        <button class="suggestion-chip" onclick="searchFor('bestseller fiction')">📚 Bestsellers</button>
                        <button class="suggestion-chip" onclick="searchFor('self improvement')">🚀 Self Help</button>
                        <button class="suggestion-chip" onclick="searchFor('artificial intelligence')">🤖 AI & Tech</button>
                        <button class="suggestion-chip" onclick="searchFor('fantasy novels')">🐉 Fantasy</button>
                        <button class="suggestion-chip" onclick="searchFor('business strategy')">💼 Business</button>
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            <div class="pagination" id="pagination" style="display: none;">
                <button class="page-btn" id="prevBtn" onclick="changePage(-1)">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="page-btn active" data-page="1">1</button>
                <button class="page-btn" data-page="2">2</button>
                <button class="page-btn" data-page="3">3</button>
                <button class="page-btn" id="nextBtn" onclick="changePage(1)">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2026 <a href="index.php">Book Sphere</a>. All rights reserved. | Powered by Google Books API</p>
    </footer>

    <script>
        // Google Books API Configuration
        const GOOGLE_BOOKS_API_KEY = 'AIzaSyDGiZU0CgqDB5k3i9GT9huU-skAOYt7onc';
        const GOOGLE_BOOKS_API_URL = 'https://www.googleapis.com/books/v1/volumes';

        let currentQuery = '';
        let currentPage = 0;
        let currentFilter = 'all';
        const RESULTS_PER_PAGE = 12;
        let allBooks = [];
        let isUserLoggedIn = false;

        // Check if user is logged in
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
                } else {
                    isUserLoggedIn = false;
                }
                console.log('User logged in:', isUserLoggedIn);
            } catch (error) {
                console.log('Auth check failed');
                isUserLoggedIn = false;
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

        // Save search to history for AI recommendations
        async function saveSearchHistory(query, books) {
            // Extract categories and authors from results
            const categories = [];
            const authors = [];
            
            books.slice(0, 5).forEach(book => {
                const volumeInfo = book.volumeInfo || {};
                if (volumeInfo.categories) {
                    categories.push(...volumeInfo.categories);
                }
                if (volumeInfo.authors) {
                    authors.push(...volumeInfo.authors);
                }
            });

            const searchEntry = {
                query: query,
                categories: [...new Set(categories)],
                authors: [...new Set(authors)],
                timestamp: new Date().toISOString()
            };

            // Always save to localStorage as backup
            let history = JSON.parse(localStorage.getItem('bookSearchHistory') || '[]');
            if (history.length === 0 || history[history.length - 1].query !== query) {
                history.push(searchEntry);
            }
            if (history.length > 50) {
                history = history.slice(-50);
            }
            localStorage.setItem('bookSearchHistory', JSON.stringify(history));

            // If logged in, also save to database
            if (isUserLoggedIn) {
                try {
                    await fetch('includes/history_api.php', {
                        method: 'POST',
                        credentials: 'include',  // Include sessionid cookie
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(searchEntry)
                    });
                    console.log('Search saved to database');
                } catch (error) {
                    console.log('Failed to save to database, localStorage backup used');
                }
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

        // Check for URL parameters on load
        document.addEventListener('DOMContentLoaded', async () => {
            // Check login status for database sync
            await checkLoginStatus();

            const urlParams = new URLSearchParams(window.location.search);
            const query = urlParams.get('q');
            if (query) {
                document.getElementById('searchInput').value = query;
                performSearch();
            }

            // Setup filter buttons
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    currentFilter = btn.dataset.filter;
                    if (currentFilter !== 'all') {
                        searchFor(currentFilter);
                    }
                });
            });

            // Enter key search
            document.getElementById('searchInput').addEventListener('keypress', (e) => {
                if (e.key === 'Enter') performSearch();
            });
        });

        // Search for suggested term
        function searchFor(term) {
            document.getElementById('searchInput').value = term;
            performSearch();
        }

        // Generate star rating
        function getStarRating(rating) {
            const fullStars = Math.floor(rating || 0);
            const halfStar = (rating % 1) >= 0.5 ? 1 : 0;
            const emptyStars = 5 - fullStars - halfStar;
            return '★'.repeat(fullStars) + (halfStar ? '☆' : '') + '☆'.repeat(emptyStars);
        }

        // Create book card HTML
        function createBookCard(book) {
            const volumeInfo = book.volumeInfo || {};
            const title = volumeInfo.title || 'Unknown Title';
            const authors = volumeInfo.authors ? volumeInfo.authors.join(', ') : 'Unknown Author';
            const rating = volumeInfo.averageRating || (Math.random() * 2 + 3).toFixed(1);
            const ratingsCount = volumeInfo.ratingsCount || Math.floor(Math.random() * 500) + 50;
            const thumbnail = volumeInfo.imageLinks?.thumbnail?.replace('http:', 'https:') || '';
            const publishedDate = volumeInfo.publishedDate ? volumeInfo.publishedDate.split('-')[0] : 'N/A';
            const pageCount = volumeInfo.pageCount || 'N/A';
            const bookId = book.id;
            const categories = volumeInfo.categories ? volumeInfo.categories[0] : '';

            return `
                <div class="book-card">
                    <div class="book-cover">
                        ${categories ? `<span class="book-badge">${categories.split('/')[0]}</span>` : ''}
                        ${thumbnail ? 
                            `<img src="${thumbnail}" alt="${title}" onerror="this.parentElement.innerHTML='<i class=\\'fas fa-book\\' style=\\'font-size:4rem;color:var(--primary);\\'></i>';">` : 
                            `<i class="fas fa-book" style="font-size:4rem;color:var(--primary);"></i>`
                        }
                    </div>
                    <div class="book-info">
                        <h3 class="book-title">${title.length > 35 ? title.substring(0, 35) + '...' : title}</h3>
                        <p class="book-author">by ${authors.length > 30 ? authors.substring(0, 30) + '...' : authors}</p>
                        <div class="book-meta">
                            <span><i class="fas fa-calendar"></i> ${publishedDate}</span>
                            <span><i class="fas fa-file-alt"></i> ${pageCount} pages</span>
                        </div>
                        <div class="book-rating">
                            <span class="stars">${getStarRating(parseFloat(rating))}</span>
                            <span class="rating-text">${parseFloat(rating).toFixed(1)} (${ratingsCount})</span>
                        </div>
                        <a href="book-detail.php?id=${bookId}" class="btn btn-primary">View Details</a>
                    </div>
                </div>
            `;
        }

        // Perform search
        async function performSearch() {
            const query = document.getElementById('searchInput').value.trim();
            if (!query) return;

            currentQuery = query;
            currentPage = 0;
            
            // Update URL
            window.history.pushState({}, '', `search.php?q=${encodeURIComponent(query)}`);

            await fetchBooks();
        }

        // Fetch books from API
        async function fetchBooks() {
            const booksGrid = document.getElementById('booksGrid');
            const resultsHeader = document.getElementById('resultsHeader');
            const pagination = document.getElementById('pagination');

            // Show loading
            booksGrid.innerHTML = `
                <div class="loading-container">
                    <div class="loading-spinner"></div>
                    <p>Searching for books...</p>
                </div>
            `;
            resultsHeader.style.display = 'none';

            try {
                const startIndex = currentPage * RESULTS_PER_PAGE;
                const response = await fetch(
                    `${GOOGLE_BOOKS_API_URL}?q=${encodeURIComponent(currentQuery)}&startIndex=${startIndex}&maxResults=${RESULTS_PER_PAGE}&key=${GOOGLE_BOOKS_API_KEY}`
                );

                if (!response.ok) throw new Error('API request failed');

                const data = await response.json();
                const books = data.items || [];
                const totalItems = data.totalItems || 0;

                if (books.length === 0) {
                    booksGrid.innerHTML = `
                        <div class="empty-state">
                            <i class="fas fa-search"></i>
                            <h3>No books found</h3>
                            <p>Try a different search term or browse our suggestions</p>
                            <button onclick="document.getElementById('searchInput').value=''; document.getElementById('searchInput').focus();" class="btn btn-primary">
                                <i class="fas fa-redo"></i> New Search
                            </button>
                        </div>
                    `;
                    pagination.style.display = 'none';
                    return;
                }

                allBooks = books;

                // Save to search history for AI recommendations
                saveSearchHistory(currentQuery, books);

                // Update header
                resultsHeader.style.display = 'flex';
                document.getElementById('resultCount').textContent = totalItems.toLocaleString();
                document.getElementById('searchTerm').textContent = currentQuery;

                // Render books
                booksGrid.innerHTML = books.map(book => createBookCard(book)).join('');

                // Show pagination if needed
                if (totalItems > RESULTS_PER_PAGE) {
                    pagination.style.display = 'flex';
                    updatePagination(totalItems);
                } else {
                    pagination.style.display = 'none';
                }

            } catch (error) {
                console.error('Error:', error);
                booksGrid.innerHTML = `
                    <div class="empty-state">
                        <i class="fas fa-exclamation-triangle"></i>
                        <h3>Something went wrong</h3>
                        <p>Unable to fetch books. Please try again.</p>
                        <button onclick="performSearch()" class="btn btn-primary">
                            <i class="fas fa-redo"></i> Retry
                        </button>
                    </div>
                `;
            }
        }

        // Update pagination
        function updatePagination(totalItems) {
            const totalPages = Math.min(Math.ceil(totalItems / RESULTS_PER_PAGE), 10);
            const pagination = document.getElementById('pagination');
            
            let paginationHTML = `
                <button class="page-btn" id="prevBtn" onclick="changePage(-1)" ${currentPage === 0 ? 'disabled' : ''}>
                    <i class="fas fa-chevron-left"></i>
                </button>
            `;

            for (let i = 0; i < totalPages; i++) {
                paginationHTML += `
                    <button class="page-btn ${i === currentPage ? 'active' : ''}" onclick="goToPage(${i})">${i + 1}</button>
                `;
            }

            paginationHTML += `
                <button class="page-btn" id="nextBtn" onclick="changePage(1)" ${currentPage >= totalPages - 1 ? 'disabled' : ''}>
                    <i class="fas fa-chevron-right"></i>
                </button>
            `;

            pagination.innerHTML = paginationHTML;
        }

        // Change page
        function changePage(direction) {
            currentPage += direction;
            fetchBooks();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        // Go to specific page
        function goToPage(page) {
            currentPage = page;
            fetchBooks();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        // Sort results (client-side for current page)
        function sortResults() {
            const sortBy = document.getElementById('sortSelect').value;
            const booksGrid = document.getElementById('booksGrid');

            let sortedBooks = [...allBooks];

            switch(sortBy) {
                case 'newest':
                    sortedBooks.sort((a, b) => {
                        const dateA = a.volumeInfo?.publishedDate || '0000';
                        const dateB = b.volumeInfo?.publishedDate || '0000';
                        return dateB.localeCompare(dateA);
                    });
                    break;
                case 'rating':
                    sortedBooks.sort((a, b) => {
                        const ratingA = a.volumeInfo?.averageRating || 0;
                        const ratingB = b.volumeInfo?.averageRating || 0;
                        return ratingB - ratingA;
                    });
                    break;
                default:
                    // relevance - keep original order
                    break;
            }

            booksGrid.innerHTML = sortedBooks.map(book => createBookCard(book)).join('');
        }
    </script>
</body>
</html>