<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Details - Book Sphere</title>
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

        .btn-lg {
            padding: 1rem 2.5rem;
            font-size: 1rem;
            border-radius: 14px;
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

        /* Breadcrumb */
        .breadcrumb {
            padding: 1.5rem 5%;
            background: white;
            border-bottom: 1px solid rgba(5, 150, 105, 0.1);
        }

        .breadcrumb-list {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            list-style: none;
            max-width: 1400px;
            margin: 0 auto;
        }

        .breadcrumb-list li {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .breadcrumb-list a {
            color: var(--primary);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .breadcrumb-list a:hover {
            color: var(--primary-dark);
        }

        .breadcrumb-list .separator {
            color: var(--text-light);
        }

        /* Book Detail Section */
        .book-detail-section {
            padding: 3rem 5%;
            max-width: 1400px;
            margin: 0 auto;
        }

        .book-detail-container {
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 4rem;
            align-items: start;
        }

        /* Book Cover */
        .book-cover-container {
            position: sticky;
            top: 120px;
        }

        .book-cover-wrapper {
            background: white;
            border-radius: 24px;
            padding: 2rem;
            box-shadow: var(--card-shadow);
            text-align: center;
        }

        .book-cover-image {
            width: 100%;
            max-width: 280px;
            height: auto;
            border-radius: 12px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            margin-bottom: 1.5rem;
        }

        .book-cover-placeholder {
            width: 100%;
            max-width: 280px;
            height: 400px;
            background: var(--hero-gradient);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }

        .book-cover-placeholder i {
            font-size: 5rem;
            color: rgba(255, 255, 255, 0.5);
        }

        .book-rating-large {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .stars-large {
            color: var(--secondary);
            font-size: 1.5rem;
            letter-spacing: 3px;
        }

        .rating-number {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-dark);
        }

        .rating-count {
            font-size: 0.9rem;
            color: var(--text-light);
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .action-buttons .btn {
            width: 100%;
            justify-content: center;
        }

        /* Book Info */
        .book-info-container {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        .book-header {
            margin-bottom: 1rem;
        }

        .book-category {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: rgba(5, 150, 105, 0.1);
            color: var(--primary);
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .book-title-large {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--text-dark);
            line-height: 1.2;
            margin-bottom: 0.75rem;
            letter-spacing: -0.02em;
        }

        .book-author-large {
            font-size: 1.25rem;
            color: var(--text-medium);
        }

        .book-author-large a {
            color: var(--primary);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .book-author-large a:hover {
            color: var(--primary-dark);
        }

        /* Meta Info */
        .book-meta-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1.5rem;
            padding: 2rem;
            background: white;
            border-radius: 20px;
            box-shadow: var(--card-shadow);
        }

        .meta-item {
            text-align: center;
            padding: 1rem;
        }

        .meta-icon {
            width: 50px;
            height: 50px;
            background: rgba(5, 150, 105, 0.1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.75rem;
            color: var(--primary);
            font-size: 1.25rem;
        }

        .meta-label {
            font-size: 0.8rem;
            color: var(--text-light);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.25rem;
        }

        .meta-value {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-dark);
        }

        /* Description */
        .book-description {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: var(--card-shadow);
        }

        .section-title-small {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .section-title-small i {
            color: var(--primary);
        }

        .description-text {
            color: var(--text-medium);
            line-height: 1.8;
            font-size: 1rem;
        }

        .description-text.truncated {
            display: -webkit-box;
            -webkit-line-clamp: 8;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .read-more-btn {
            background: none;
            border: none;
            color: var(--primary);
            font-weight: 600;
            cursor: pointer;
            margin-top: 1rem;
            font-family: inherit;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: color 0.3s ease;
        }

        .read-more-btn:hover {
            color: var(--primary-dark);
        }

        /* Buy Section */
        .buy-section {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: var(--card-shadow);
        }

        .buy-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-top: 1.5rem;
        }

        .buy-card {
            background: var(--off-white);
            border-radius: 16px;
            padding: 1.5rem;
            text-align: center;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .buy-card:hover {
            border-color: var(--primary);
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(5, 150, 105, 0.15);
        }

        .buy-card-icon {
            width: 60px;
            height: 60px;
            background: var(--primary-gradient);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.5rem;
            color: white;
        }

        .buy-card h4 {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .buy-card p {
            font-size: 0.85rem;
            color: var(--text-light);
            margin-bottom: 1rem;
        }

        .buy-card .price {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .buy-card .btn {
            width: 100%;
            justify-content: center;
        }

        /* Preview Link */
        .preview-section {
            background: var(--hero-gradient);
            border-radius: 20px;
            padding: 2rem;
            color: white;
            text-align: center;
        }

        .preview-section h3 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .preview-section p {
            opacity: 0.9;
            margin-bottom: 1.5rem;
        }

        .preview-section .btn {
            background: white;
            color: var(--primary);
        }

        .preview-section .btn:hover {
            background: var(--secondary-light);
            color: var(--darker);
        }

        /* Reviews Section */
        .reviews-section {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: var(--card-shadow);
        }

        .reviews-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .reviews-summary {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .average-rating {
            text-align: center;
        }

        .average-rating .big-number {
            font-size: 3rem;
            font-weight: 800;
            color: var(--text-dark);
            line-height: 1;
        }

        .average-rating .stars-display {
            color: var(--secondary);
            font-size: 1.25rem;
            letter-spacing: 2px;
            margin: 0.5rem 0;
        }

        .average-rating .total-reviews {
            font-size: 0.85rem;
            color: var(--text-light);
        }

        /* Add Review Form */
        .add-review-form {
            background: var(--off-white);
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .form-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-title i {
            color: var(--primary);
        }

        .rating-input {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .rating-input label {
            font-weight: 500;
            color: var(--text-medium);
        }

        .star-rating-input {
            display: flex;
            gap: 0.25rem;
            flex-direction: row-reverse;
            justify-content: flex-end;
        }

        .star-rating-input input {
            display: none;
        }

        .star-rating-input label {
            font-size: 1.75rem;
            color: #e2e8f0;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .star-rating-input label:hover,
        .star-rating-input label:hover ~ label,
        .star-rating-input input:checked ~ label {
            color: var(--secondary);
        }

        .review-textarea {
            width: 100%;
            min-height: 120px;
            padding: 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-family: inherit;
            font-size: 1rem;
            resize: vertical;
            transition: all 0.3s ease;
            margin-bottom: 1rem;
        }

        .review-textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.1);
        }

        .review-textarea::placeholder {
            color: var(--text-light);
        }

        .reviewer-name {
            width: 100%;
            padding: 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-family: inherit;
            font-size: 1rem;
            transition: all 0.3s ease;
            margin-bottom: 1rem;
        }

        .reviewer-name:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.1);
        }

        .form-actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        /* Review Cards */
        .reviews-list {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .review-card {
            background: var(--off-white);
            border-radius: 16px;
            padding: 1.5rem;
            border-left: 4px solid var(--primary);
        }

        .review-card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
            flex-wrap: wrap;
            gap: 0.75rem;
        }

        .reviewer-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .reviewer-avatar {
            width: 50px;
            height: 50px;
            background: var(--primary-gradient);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1.25rem;
        }

        .reviewer-details h4 {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.25rem;
        }

        .reviewer-details .review-date {
            font-size: 0.85rem;
            color: var(--text-light);
        }

        .review-rating {
            color: var(--secondary);
            font-size: 1.1rem;
            letter-spacing: 2px;
        }

        .review-text {
            color: var(--text-medium);
            line-height: 1.7;
        }

        .review-actions {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
        }

        .review-action-btn {
            background: none;
            border: none;
            color: var(--text-light);
            font-size: 0.9rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: color 0.3s ease;
            font-family: inherit;
        }

        .review-action-btn:hover {
            color: var(--primary);
        }

        .review-action-btn.liked {
            color: var(--secondary);
        }

        .no-reviews {
            text-align: center;
            padding: 3rem;
            color: var(--text-light);
        }

        .no-reviews i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #e2e8f0;
        }

        .no-reviews h4 {
            font-size: 1.25rem;
            color: var(--text-medium);
            margin-bottom: 0.5rem;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Loading State */
        .loading-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 6rem;
            gap: 1.5rem;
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

        .loading-container p {
            color: var(--text-medium);
            font-weight: 500;
        }

        /* Error State */
        .error-container {
            text-align: center;
            padding: 6rem;
        }

        .error-container i {
            font-size: 5rem;
            color: var(--secondary);
            margin-bottom: 1.5rem;
        }

        .error-container h2 {
            font-size: 2rem;
            margin-bottom: 0.75rem;
        }

        .error-container p {
            color: var(--text-medium);
            margin-bottom: 2rem;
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
        @media (max-width: 1024px) {
            .book-detail-container {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .book-cover-container {
                position: static;
                max-width: 350px;
                margin: 0 auto;
            }
        }

        @media (max-width: 768px) {
            .nav-links, .nav-buttons {
                display: none;
            }

            .mobile-menu-btn {
                display: block;
            }

            .book-title-large {
                font-size: 1.75rem;
            }

            .book-meta-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .buy-options {
                grid-template-columns: 1fr;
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
            <li><a href="search.php">Search</a></li>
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
        <!-- Breadcrumb -->
        <div class="breadcrumb">
            <ul class="breadcrumb-list">
                <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
                <li class="separator"><i class="fas fa-chevron-right"></i></li>
                <li><a href="search.php">Search</a></li>
                <li class="separator"><i class="fas fa-chevron-right"></i></li>
                <li id="breadcrumbTitle">Book Details</li>
            </ul>
        </div>

        <!-- Book Detail Section -->
        <div class="book-detail-section" id="bookDetailSection">
            <div class="loading-container" id="loadingState">
                <div class="loading-spinner"></div>
                <p>Loading book details...</p>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2026 <a href="index.php">Book Sphere</a>. All rights reserved. | Powered by Google Books API</p>
    </footer>

    <script>
        // Auth state
        let isUserLoggedIn = false;
        let currentUser = null;

        // Google Books API Configuration
        const GOOGLE_BOOKS_API_KEY = 'AIzaSyDGiZU0CgqDB5k3i9GT9huU-skAOYt7onc';
        const GOOGLE_BOOKS_API_URL = 'https://www.googleapis.com/books/v1/volumes';

        // Current book data for wishlist
        let currentBookData = null;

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

        // Check authentication
        async function checkAuth() {
            try {
                const response = await fetch('includes/auth_api.php?action=check', {
                    credentials: 'include'  // Include sessionid cookie
                });
                const data = await response.json();
                if (data.success && data.user) {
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
                }
            } catch (error) {
                console.log('Auth check failed');
            }
            isUserLoggedIn = false;
            currentUser = null;
            return false;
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

        // Get star rating HTML
        function getStarRating(rating) {
            const fullStars = Math.floor(rating || 0);
            const emptyStars = 5 - fullStars;
            return '★'.repeat(fullStars) + '☆'.repeat(emptyStars);
        }

        // Format date
        function formatDate(dateString) {
            if (!dateString) return 'N/A';
            const date = new Date(dateString);
            if (isNaN(date.getTime())) return dateString;
            return date.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
        }

        // Render book details
        function renderBookDetails(book) {
            const volumeInfo = book.volumeInfo || {};
            const saleInfo = book.saleInfo || {};
            const accessInfo = book.accessInfo || {};
            
            const title = volumeInfo.title || 'Unknown Title';
            
            // Store current book data for wishlist
            currentBookData = {
                id: book.id,
                title: volumeInfo.title || 'Unknown Title',
                authors: volumeInfo.authors ? volumeInfo.authors.join(', ') : 'Unknown Author',
                thumbnail: volumeInfo.imageLinks?.thumbnail?.replace('http:', 'https:') || '',
                rating: volumeInfo.averageRating || 0
            };
            const subtitle = volumeInfo.subtitle || '';
            const authors = volumeInfo.authors ? volumeInfo.authors.join(', ') : 'Unknown Author';
            const publisher = volumeInfo.publisher || 'Unknown Publisher';
            const publishedDate = formatDate(volumeInfo.publishedDate);
            const description = volumeInfo.description || 'No description available for this book.';
            const pageCount = volumeInfo.pageCount || 'N/A';
            const categories = volumeInfo.categories ? volumeInfo.categories[0] : 'Books';
            const language = volumeInfo.language?.toUpperCase() || 'EN';
            const rating = volumeInfo.averageRating || 0;
            const ratingsCount = volumeInfo.ratingsCount || 0;
            const thumbnail = volumeInfo.imageLinks?.thumbnail?.replace('http:', 'https:').replace('zoom=1', 'zoom=2') || '';
            const largeThumbnail = volumeInfo.imageLinks?.large || volumeInfo.imageLinks?.medium || thumbnail;
            const isbn = volumeInfo.industryIdentifiers ? volumeInfo.industryIdentifiers[0]?.identifier : 'N/A';
            const previewLink = volumeInfo.previewLink || '';
            const infoLink = volumeInfo.infoLink || '';
            const buyLink = saleInfo.buyLink || '';
            const isEbook = saleInfo.isEbook || false;
            const saleability = saleInfo.saleability || 'NOT_FOR_SALE';
            const listPrice = saleInfo.listPrice ? `${saleInfo.listPrice.currencyCode} ${saleInfo.listPrice.amount}` : '';
            const retailPrice = saleInfo.retailPrice ? `${saleInfo.retailPrice.currencyCode} ${saleInfo.retailPrice.amount}` : '';

            // Update breadcrumb
            document.getElementById('breadcrumbTitle').textContent = title.length > 30 ? title.substring(0, 30) + '...' : title;
            document.title = `${title} - Book Sphere`;

            const bookDetailHTML = `
                <div class="book-detail-container">
                    <!-- Book Cover Side -->
                    <div class="book-cover-container">
                        <div class="book-cover-wrapper">
                            ${largeThumbnail ? 
                                `<img src="${largeThumbnail}" alt="${title}" class="book-cover-image" onerror="this.outerHTML='<div class=\\'book-cover-placeholder\\'><i class=\\'fas fa-book\\'></i></div>';">` :
                                `<div class="book-cover-placeholder"><i class="fas fa-book"></i></div>`
                            }
                            
                            ${rating > 0 ? `
                                <div class="book-rating-large">
                                    <span class="stars-large">${getStarRating(rating)}</span>
                                    <span class="rating-number">${rating.toFixed(1)}</span>
                                    <span class="rating-count">(${ratingsCount.toLocaleString()} reviews)</span>
                                </div>
                            ` : `
                                <div class="book-rating-large">
                                    <span class="rating-count">No ratings yet</span>
                                </div>
                            `}

                            <div class="action-buttons">
                                ${previewLink ? `
                                    <a href="${previewLink}" target="_blank" class="btn btn-primary btn-lg">
                                        <i class="fas fa-eye"></i> Preview Book
                                    </a>
                                ` : ''}
                                <a href="${infoLink || '#'}" target="_blank" class="btn btn-outline btn-lg">
                                    <i class="fas fa-external-link-alt"></i> View on Google Books
                                </a>
                                <button id="wishlist-btn" class="btn btn-outline" onclick="addToWishlist('${book.id}')">
                                    <i class="far fa-heart"></i> Add to Wishlist
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Book Info Side -->
                    <div class="book-info-container">
                        <!-- Header -->
                        <div class="book-header">
                            <span class="book-category">
                                <i class="fas fa-bookmark"></i>
                                ${categories}
                            </span>
                            <h1 class="book-title-large">${title}</h1>
                            ${subtitle ? `<p style="font-size: 1.1rem; color: var(--text-medium); margin-bottom: 0.5rem;">${subtitle}</p>` : ''}
                            <p class="book-author-large">by <a href="search.php?q=${encodeURIComponent(authors)}">${authors}</a></p>
                        </div>

                        <!-- Meta Info -->
                        <div class="book-meta-grid">
                            <div class="meta-item">
                                <div class="meta-icon"><i class="fas fa-building"></i></div>
                                <div class="meta-label">Publisher</div>
                                <div class="meta-value">${publisher}</div>
                            </div>
                            <div class="meta-item">
                                <div class="meta-icon"><i class="fas fa-calendar"></i></div>
                                <div class="meta-label">Published</div>
                                <div class="meta-value">${publishedDate}</div>
                            </div>
                            <div class="meta-item">
                                <div class="meta-icon"><i class="fas fa-file-alt"></i></div>
                                <div class="meta-label">Pages</div>
                                <div class="meta-value">${pageCount}</div>
                            </div>
                            <div class="meta-item">
                                <div class="meta-icon"><i class="fas fa-language"></i></div>
                                <div class="meta-label">Language</div>
                                <div class="meta-value">${language}</div>
                            </div>
                            <div class="meta-item">
                                <div class="meta-icon"><i class="fas fa-barcode"></i></div>
                                <div class="meta-label">ISBN</div>
                                <div class="meta-value">${isbn}</div>
                            </div>
                            <div class="meta-item">
                                <div class="meta-icon"><i class="fas fa-${isEbook ? 'tablet-alt' : 'book'}"></i></div>
                                <div class="meta-label">Format</div>
                                <div class="meta-value">${isEbook ? 'eBook' : 'Print'}</div>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="book-description">
                            <h3 class="section-title-small">
                                <i class="fas fa-align-left"></i>
                                About This Book
                            </h3>
                            <div class="description-text ${description.length > 500 ? 'truncated' : ''}" id="descriptionText">
                                ${description}
                            </div>
                            ${description.length > 500 ? `
                                <button class="read-more-btn" onclick="toggleDescription()">
                                    <span id="readMoreText">Read More</span>
                                    <i class="fas fa-chevron-down" id="readMoreIcon"></i>
                                </button>
                            ` : ''}
                        </div>

                        <!-- Buy Section -->
                        <div class="buy-section">
                            <h3 class="section-title-small">
                                <i class="fas fa-shopping-cart"></i>
                                Get This Book
                            </h3>
                            <div class="buy-options">
                                ${saleability === 'FOR_SALE' && buyLink ? `
                                    <div class="buy-card">
                                        <div class="buy-card-icon">
                                            <i class="fab fa-google"></i>
                                        </div>
                                        <h4>Google Play Books</h4>
                                        <p>Buy directly from Google</p>
                                        ${retailPrice ? `<div class="price">${retailPrice}</div>` : '<div class="price">Check Price</div>'}
                                        <a href="${buyLink}" target="_blank" class="btn btn-primary">
                                            <i class="fas fa-shopping-bag"></i> Buy Now
                                        </a>
                                    </div>
                                ` : ''}
                                
                                <div class="buy-card">
                                    <div class="buy-card-icon" style="background: var(--secondary-gradient);">
                                        <i class="fab fa-amazon"></i>
                                    </div>
                                    <h4>Amazon</h4>
                                    <p>Buy from Amazon</p>
                                    <div class="price">Check Price</div>
                                    <a href="https://www.amazon.com/s?k=${encodeURIComponent(title + ' ' + authors)}" target="_blank" class="btn btn-secondary">
                                        <i class="fas fa-external-link-alt"></i> View on Amazon
                                    </a>
                                </div>

                                <div class="buy-card">
                                    <div class="buy-card-icon" style="background: linear-gradient(135deg, #00a651 0%, #007a3d 100%);">
                                        <i class="fas fa-exchange-alt"></i>
                                    </div>
                                    <h4>Book Exchange</h4>
                                    <p>Exchange with readers</p>
                                    <div class="price">Free</div>
                                    <a href="exchange.php?book=${encodeURIComponent(title)}" class="btn btn-outline">
                                        <i class="fas fa-handshake"></i> Find Exchange
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Preview Section -->
                        ${previewLink ? `
                            <div class="preview-section">
                                <h3><i class="fas fa-book-reader"></i> Read a Preview</h3>
                                <p>Start reading this book for free with Google Books preview</p>
                                <a href="${previewLink}" target="_blank" class="btn btn-lg">
                                    <i class="fas fa-eye"></i> Open Preview
                                </a>
                            </div>
                        ` : ''}

                        <!-- Reviews Section -->
                        <div class="reviews-section">
                            <div class="reviews-header">
                                <h3 class="section-title-small">
                                    <i class="fas fa-comments"></i>
                                    Reader Reviews
                                </h3>
                                <div class="reviews-summary">
                                    <div class="average-rating">
                                        <div class="big-number">${rating > 0 ? rating.toFixed(1) : '0.0'}</div>
                                        <div class="stars-display">${getStarRating(rating)}</div>
                                        <div class="total-reviews">${ratingsCount.toLocaleString()} reviews</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Add Review Form -->
                            <div class="add-review-form">
                                <h4 class="form-title">
                                    <i class="fas fa-pen"></i>
                                    Write a Review
                                </h4>
                                <div class="rating-input">
                                    <label>Your Rating:</label>
                                    <div class="star-rating-input">
                                        <input type="radio" id="star5" name="rating" value="5">
                                        <label for="star5" title="5 stars">★</label>
                                        <input type="radio" id="star4" name="rating" value="4">
                                        <label for="star4" title="4 stars">★</label>
                                        <input type="radio" id="star3" name="rating" value="3">
                                        <label for="star3" title="3 stars">★</label>
                                        <input type="radio" id="star2" name="rating" value="2">
                                        <label for="star2" title="2 stars">★</label>
                                        <input type="radio" id="star1" name="rating" value="1">
                                        <label for="star1" title="1 star">★</label>
                                    </div>
                                </div>
                                <input type="text" class="reviewer-name" id="reviewerName" placeholder="Your Name" maxlength="50">
                                <textarea class="review-textarea" id="reviewText" placeholder="Share your thoughts about this book... What did you like? Would you recommend it?"></textarea>
                                <div class="form-actions">
                                    <button class="btn btn-primary" onclick="submitReview('${book.id}')">
                                        <i class="fas fa-paper-plane"></i> Submit Review
                                    </button>
                                    <button class="btn btn-outline" onclick="clearReviewForm()">
                                        <i class="fas fa-times"></i> Clear
                                    </button>
                                </div>
                            </div>

                            <!-- Reviews List -->
                            <div class="reviews-list" id="reviewsList">
                                <div style="text-align:center;padding:1rem;"><i class="fas fa-spinner fa-spin"></i> Loading reviews...</div>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            document.getElementById('bookDetailSection').innerHTML = bookDetailHTML;
            
            // Load reviews asynchronously
            loadReviews();
        }

        // Toggle description
        function toggleDescription() {
            const descText = document.getElementById('descriptionText');
            const readMoreText = document.getElementById('readMoreText');
            const readMoreIcon = document.getElementById('readMoreIcon');
            
            if (descText.classList.contains('truncated')) {
                descText.classList.remove('truncated');
                readMoreText.textContent = 'Show Less';
                readMoreIcon.classList.replace('fa-chevron-down', 'fa-chevron-up');
            } else {
                descText.classList.add('truncated');
                readMoreText.textContent = 'Read More';
                readMoreIcon.classList.replace('fa-chevron-up', 'fa-chevron-down');
            }
        }

        // Generate reviews - load from database and localStorage
        async function generateSampleReviews(bookTitle, bookRating) {
            const bookId = getBookIdFromUrl();
            let allReviews = [];
            
            // Try to load from database first
            try {
                const response = await fetch(`includes/reviews_api.php?book_id=${bookId}`, {
                    credentials: 'include'  // Include sessionid cookie
                });
                const data = await response.json();
                if (data.success && data.reviews) {
                    allReviews = data.reviews.map(r => ({
                        name: r.full_name || r.username || 'Anonymous',
                        text: r.review_text,
                        rating: parseFloat(r.rating),
                        date: formatDate(r.created_at),
                        fromDB: true
                    }));
                }
            } catch (error) {
                console.log('Could not load reviews from database');
            }
            
            // Also get localStorage reviews (for guests)
            const storedReviews = JSON.parse(localStorage.getItem('bookReviews_' + bookId) || '[]');
            allReviews = [...allReviews, ...storedReviews.filter(r => !r.fromDB)];

            let reviewsHTML = '';

            // Show all reviews
            allReviews.forEach((review, index) => {
                reviewsHTML += `
                    <div class="review-card">
                        <div class="review-card-header">
                            <div class="reviewer-info">
                                <div class="reviewer-avatar">${review.name.charAt(0).toUpperCase()}</div>
                                <div class="reviewer-details">
                                    <h4>${review.name}</h4>
                                    <span class="review-date">${review.date}</span>
                                </div>
                            </div>
                            <div class="review-rating">${getStarRating(review.rating)}</div>
                        </div>
                        <p class="review-text">${review.text}</p>
                        <div class="review-actions">
                            <button class="review-action-btn" onclick="likeReview(this)">
                                <i class="far fa-thumbs-up"></i> <span>0</span> Helpful
                            </button>
                            <button class="review-action-btn" onclick="reportReview()">
                                <i class="far fa-flag"></i> Report
                            </button>
                        </div>
                    </div>
                `;
            });

            // If no reviews, show empty state
            if (allReviews.length === 0) {
                return `
                    <div class="no-reviews">
                        <i class="far fa-comment-dots"></i>
                        <h4>No reviews yet</h4>
                        <p>Be the first to share your thoughts about this book!</p>
                    </div>
                `;
            }

            return reviewsHTML;
        }

        // Load reviews into the page
        async function loadReviews() {
            const reviewsList = document.getElementById('reviewsList');
            if (reviewsList) {
                reviewsList.innerHTML = '<div style="text-align:center;padding:1rem;"><i class="fas fa-spinner fa-spin"></i> Loading reviews...</div>';
                const reviewsHTML = await generateSampleReviews('', 0);
                reviewsList.innerHTML = reviewsHTML;
            }
        }

        // Get book ID from URL
        function getBookIdFromUrl() {
            const urlParams = new URLSearchParams(window.location.search);
            return urlParams.get('id') || 'unknown';
        }

        // Submit review
        async function submitReview(bookId) {
            const name = document.getElementById('reviewerName').value.trim();
            const text = document.getElementById('reviewText').value.trim();
            const ratingInput = document.querySelector('input[name="rating"]:checked');
            
            if (!name) {
                alert('Please enter your name.');
                return;
            }
            
            if (!ratingInput) {
                alert('Please select a rating.');
                return;
            }
            
            if (!text || text.length < 10) {
                alert('Please write a review (at least 10 characters).');
                return;
            }

            const rating = parseInt(ratingInput.value);
            
            if (isUserLoggedIn) {
                // Save to database
                try {
                    const response = await fetch('includes/reviews_api.php', {
                        method: 'POST',
                        credentials: 'include',  // Include sessionid cookie
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            book_id: bookId,
                            rating: rating,
                            review_text: text
                        })
                    });
                    const text_response = await response.text();
                    console.log('Review API Response Status:', response.status);
                    console.log('Review API Response:', text_response);
                    
                    let data;
                    try {
                        data = JSON.parse(text_response);
                    } catch (e) {
                        throw new Error('Invalid response from server: ' + text_response);
                    }
                    
                    if (!data.success && response.status !== 200) {
                        throw new Error(data.error || `Server error (${response.status}): Failed to submit review`);
                    }
                    if (!data.success) {
                        throw new Error(data.error || 'Failed to submit review');
                    }
                } catch (error) {
                    console.error('Review submission error:', error);
                    alert('Error: ' + error.message);
                    return;
                }
            } else {
                // Save to localStorage for guests
                const review = {
                    name: name,
                    text: text,
                    rating: rating,
                    date: 'Just now',
                    bookId: bookId
                };

                const existingReviews = JSON.parse(localStorage.getItem('bookReviews_' + bookId) || '[]');
                existingReviews.unshift(review);
                localStorage.setItem('bookReviews_' + bookId, JSON.stringify(existingReviews));
            }

            // Reload reviews to show the new one
            await loadReviews();

            // Clear form
            clearReviewForm();
            
            // Show success message
            alert('Thank you for your review! It has been submitted successfully.');
        }

        // Clear review form
        function clearReviewForm() {
            document.getElementById('reviewerName').value = '';
            document.getElementById('reviewText').value = '';
            const checkedRating = document.querySelector('input[name="rating"]:checked');
            if (checkedRating) {
                checkedRating.checked = false;
            }
        }

        // Like review
        function likeReview(button) {
            const countSpan = button.querySelector('span');
            const icon = button.querySelector('i');
            let count = parseInt(countSpan.textContent);
            
            if (button.classList.contains('liked')) {
                button.classList.remove('liked');
                icon.classList.replace('fas', 'far');
                count--;
            } else {
                button.classList.add('liked');
                icon.classList.replace('far', 'fas');
                count++;
            }
            
            countSpan.textContent = count;
        }

        // Report review
        function reportReview() {
            alert('Thank you for reporting. Our team will review this content.');
        }

        // Add to wishlist
        async function addToWishlist(bookId) {
            if (!currentBookData) {
                alert('Unable to add book. Please refresh and try again.');
                return;
            }

            const bookToAdd = {
                ...currentBookData,
                addedAt: new Date().toISOString()
            };

            if (isUserLoggedIn) {
                // Save to database
                try {
                    const response = await fetch('includes/wishlist_api.php', {
                        method: 'POST',
                        credentials: 'include',  // Include sessionid cookie
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            book_id: currentBookData.id,
                            book_title: currentBookData.title,
                            book_author: currentBookData.authors,
                            book_thumbnail: currentBookData.thumbnail,
                            book_rating: currentBookData.rating
                        })
                    });
                    const data = await response.json();
                    if (!data.success) {
                        if (data.error?.includes('already')) {
                            alert('This book is already in your wishlist!');
                            return;
                        }
                        throw new Error(data.error || 'Failed to add to wishlist');
                    }
                } catch (error) {
                    alert('Error: ' + error.message);
                    return;
                }
            } else {
                // Save to localStorage
                let wishlist = JSON.parse(localStorage.getItem('bookWishlist') || '[]');

                if (wishlist.some(book => book.id === bookId)) {
                    alert('This book is already in your wishlist!');
                    return;
                }

                wishlist.push(bookToAdd);
                localStorage.setItem('bookWishlist', JSON.stringify(wishlist));
            }

            // Update button state
            const btn = document.getElementById('wishlist-btn');
            if (btn) {
                btn.innerHTML = '<i class="fas fa-heart"></i> Added to Wishlist';
                btn.classList.add('wishlisted');
                btn.style.background = 'linear-gradient(135deg, #059669, #047857)';
                btn.style.color = '#fff';
                btn.style.borderColor = '#059669';
            }

            alert('Book added to your wishlist!');
        }

        // Fetch book details
        async function fetchBookDetails() {
            const urlParams = new URLSearchParams(window.location.search);
            const bookId = urlParams.get('id');

            if (!bookId) {
                showError('No book ID provided', 'Please go back and select a book to view details.');
                return;
            }

            try {
                const response = await fetch(`${GOOGLE_BOOKS_API_URL}/${bookId}?key=${GOOGLE_BOOKS_API_KEY}`);
                
                if (!response.ok) throw new Error('Failed to fetch book details');
                
                const book = await response.json();
                renderBookDetails(book);
                
            } catch (error) {
                console.error('Error:', error);
                showError('Unable to load book details', 'There was an error fetching the book information. Please try again.');
            }
        }

        // Show error state
        function showError(title, message) {
            document.getElementById('bookDetailSection').innerHTML = `
                <div class="error-container">
                    <i class="fas fa-exclamation-triangle"></i>
                    <h2>${title}</h2>
                    <p>${message}</p>
                    <a href="search.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-search"></i> Search Books
                    </a>
                </div>
            `;
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', async () => {
            await checkAuth();
            fetchBookDetails();
        });
    </script>
</body>
</html>