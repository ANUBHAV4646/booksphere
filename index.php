<?php
// Include db_config to handle session and get user data if logged in
require_once __DIR__ . '/includes/db_config.php';

// Set user data for navbar - available even if not logged in
$isLoggedIn = isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
$userName = '';
if ($isLoggedIn) {
    $user = getCurrentUser();
    $userName = $user ? ($user['full_name'] ?: $user['username']) : 'User';
}
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Sphere - AI-Powered Book Discovery & Exchange</title>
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
            --text-dark: #1e293b;
            --text-medium: #475569;
            --text-light: #94a3b8;
            --white: #ffffff;
            --off-white: #f8fafc;
            --card-bg: #ffffff;
            
            /* Gradients */
            --gradient-primary: linear-gradient(135deg, #059669 0%, #0d9488 50%, #0891b2 100%);
            --gradient-secondary: linear-gradient(135deg, #f59e0b 0%, #ef4444 100%);
            --gradient-hero: linear-gradient(135deg, #134e4a 0%, #0f766e 50%, #0d9488 100%);
            --gradient-dark: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            --gradient-glass: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.05) 100%);
            
            /* Shadows */
            --shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            --shadow-md: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            --shadow-glow: 0 0 40px rgba(5, 150, 105, 0.3);
        }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--text-dark);
            line-height: 1.6;
            overflow-x: hidden;
            background: var(--off-white);
        }

        /* Smooth Scrolling */
        html {
            scroll-behavior: smooth;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: var(--off-white);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--gradient-primary);
            border-radius: 10px;
        }

        /* ============================================
           NAVIGATION
        ============================================ */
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
            box-shadow: var(--shadow-md);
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
            background: var(--gradient-primary);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
            box-shadow: var(--shadow-sm);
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
            background: var(--gradient-primary);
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
            background: var(--gradient-primary);
            color: white;
            box-shadow: 0 4px 15px rgba(5, 150, 105, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(5, 150, 105, 0.5);
        }

        .btn-secondary {
            background: var(--white);
            color: var(--primary);
            border: 2px solid var(--primary);
        }

        .btn-secondary:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
        }

        .btn-light {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .btn-light:hover {
            background: rgba(255, 255, 255, 0.25);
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

        /* ============================================
           HERO SECTION
        ============================================ */
        .hero {
            min-height: 100vh;
            background: var(--gradient-hero);
            display: flex;
            align-items: center;
            padding: 120px 5% 80px;
            position: relative;
            overflow: hidden;
        }

        /* Animated Background Elements */
        .hero-bg-elements {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            overflow: hidden;
            pointer-events: none;
        }

        .bg-circle {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.03);
        }

        .bg-circle-1 {
            width: 600px;
            height: 600px;
            top: -200px;
            right: -200px;
            animation: float-slow 20s infinite ease-in-out;
        }

        .bg-circle-2 {
            width: 400px;
            height: 400px;
            bottom: -100px;
            left: -100px;
            animation: float-slow 15s infinite ease-in-out reverse;
        }

        .bg-circle-3 {
            width: 200px;
            height: 200px;
            top: 40%;
            left: 30%;
            animation: float-slow 10s infinite ease-in-out;
        }

        @keyframes float-slow {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(30px, -30px) scale(1.05); }
        }

        /* Floating Icons */
        .floating-icons {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
        }

        .floating-icon {
            position: absolute;
            color: rgba(255, 255, 255, 0.1);
            font-size: 2.5rem;
            animation: float-icon 15s infinite ease-in-out;
        }

        @keyframes float-icon {
            0%, 100% { transform: translateY(0) rotate(0deg); opacity: 0.1; }
            50% { transform: translateY(-40px) rotate(15deg); opacity: 0.2; }
        }

        .hero-container {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
            position: relative;
            z-index: 2;
        }

        .hero-content {
            color: white;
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

        .hero-title {
            font-size: 4rem;
            font-weight: 900;
            line-height: 1.1;
            margin-bottom: 1.5rem;
            letter-spacing: -0.02em;
        }

        .hero-title span {
            background: linear-gradient(135deg, var(--secondary-light) 0%, #fcd34d 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-description {
            font-size: 1.2rem;
            line-height: 1.8;
            opacity: 0.9;
            margin-bottom: 2.5rem;
            max-width: 500px;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 3rem;
        }

        .hero-stats {
            display: flex;
            gap: 3rem;
        }

        .stat-item {
            text-align: left;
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

        /* Hero Visual */
        .hero-visual {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .hero-image-container {
            position: relative;
            width: 100%;
            max-width: 500px;
        }

        .hero-main-card {
            background: var(--gradient-glass);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 24px;
            padding: 2rem;
            box-shadow: var(--shadow-lg);
        }

        .book-preview {
            display: flex;
            gap: 1.5rem;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .book-cover-preview {
            width: 120px;
            height: 170px;
            background: linear-gradient(135deg, var(--secondary) 0%, #f97316 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: white;
            box-shadow: var(--shadow-md);
        }

        .book-details-preview {
            color: white;
            flex: 1;
        }

        .book-details-preview h4 {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .book-details-preview p {
            opacity: 0.8;
            font-size: 0.9rem;
            margin-bottom: 0.75rem;
        }

        .rating-preview {
            color: var(--secondary-light);
            font-size: 1.1rem;
        }

        .ai-suggestion-card {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 1.25rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .ai-icon {
            width: 50px;
            height: 50px;
            background: var(--gradient-secondary);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }

        .ai-text {
            color: white;
        }

        .ai-text small {
            opacity: 0.7;
            font-size: 0.8rem;
        }

        .ai-text p {
            font-weight: 600;
            margin-top: 0.25rem;
        }

        /* Floating Cards */
        .floating-card {
            position: absolute;
            background: white;
            border-radius: 16px;
            padding: 1rem;
            box-shadow: var(--shadow-lg);
            animation: float-card 6s infinite ease-in-out;
        }

        .floating-card-1 {
            top: -20px;
            left: -40px;
            animation-delay: 0s;
        }

        .floating-card-2 {
            bottom: 20px;
            right: -30px;
            animation-delay: -2s;
        }

        @keyframes float-card {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }

        .mini-book {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .mini-book-cover {
            width: 40px;
            height: 55px;
            background: var(--gradient-primary);
            border-radius: 6px;
        }

        .mini-book-info h5 {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-dark);
        }

        .mini-book-info p {
            font-size: 0.75rem;
            color: var(--text-light);
        }

        /* ============================================
           SECTIONS COMMON STYLES
        ============================================ */
        .section {
            padding: 100px 5%;
        }

        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1.25rem;
            background: rgba(5, 150, 105, 0.1);
            color: var(--primary);
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .section-title {
            font-size: 2.75rem;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 1rem;
            letter-spacing: -0.02em;
        }

        .section-subtitle {
            font-size: 1.15rem;
            color: var(--text-medium);
            max-width: 600px;
            margin: 0 auto;
        }

        /* ============================================
           FEATURED BOOKS SECTION
        ============================================ */
        .featured-section {
            background: var(--white);
        }

        .books-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 2rem;
            max-width: 1400px;
            margin: 0 auto;
        }

        .book-card {
            background: var(--white);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .book-card:hover {
            transform: translateY(-12px);
            box-shadow: var(--shadow-lg);
        }

        .book-cover {
            height: 300px;
            background: linear-gradient(135deg, #e2e8f0 0%, #f1f5f9 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .book-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .book-card:hover .book-cover img {
            transform: scale(1.05);
        }

        .book-badge {
            position: absolute;
            top: 1rem;
            left: 1rem;
            background: var(--gradient-secondary);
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
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
            line-height: 1.4;
        }

        .book-author {
            font-size: 0.9rem;
            color: var(--text-light);
            margin-bottom: 1rem;
        }

        .book-rating {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.25rem;
        }

        .stars {
            color: var(--secondary);
            font-size: 0.9rem;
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

        /* ============================================
           AI SECTION
        ============================================ */
        .ai-section {
            background: var(--gradient-dark);
            position: relative;
            overflow: hidden;
        }

        .ai-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Ccircle cx='30' cy='30' r='1'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .ai-section .section-badge {
            background: rgba(245, 158, 11, 0.2);
            color: var(--secondary-light);
        }

        .ai-section .section-title,
        .ai-section .section-subtitle {
            color: white;
        }

        .ai-section .section-subtitle {
            opacity: 0.8;
        }

        .ai-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto 4rem;
            position: relative;
            z-index: 1;
        }

        .ai-features-list {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        .ai-feature {
            display: flex;
            gap: 1.25rem;
            align-items: flex-start;
        }

        .ai-feature-icon {
            width: 60px;
            height: 60px;
            background: var(--gradient-primary);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            flex-shrink: 0;
            box-shadow: 0 10px 30px rgba(5, 150, 105, 0.3);
        }

        .ai-feature-text h4 {
            font-size: 1.2rem;
            font-weight: 700;
            color: white;
            margin-bottom: 0.5rem;
        }

        .ai-feature-text p {
            font-size: 0.95rem;
            color: rgba(255, 255, 255, 0.7);
            line-height: 1.6;
        }

        .ai-visual {
            display: flex;
            justify-content: center;
            position: relative;
        }

        .ai-brain-container {
            position: relative;
            width: 350px;
            height: 350px;
        }

        .ai-brain-ring {
            position: absolute;
            border-radius: 50%;
            border: 2px solid rgba(245, 158, 11, 0.2);
        }

        .ring-1 {
            width: 350px;
            height: 350px;
            top: 0;
            left: 0;
            animation: rotate 30s linear infinite;
        }

        .ring-2 {
            width: 280px;
            height: 280px;
            top: 35px;
            left: 35px;
            animation: rotate 20s linear infinite reverse;
        }

        .ring-3 {
            width: 210px;
            height: 210px;
            top: 70px;
            left: 70px;
            animation: rotate 15s linear infinite;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .ai-brain-center {
            position: absolute;
            width: 140px;
            height: 140px;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: var(--gradient-secondary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            color: white;
            box-shadow: 0 0 60px rgba(245, 158, 11, 0.4);
            animation: pulse-glow 3s infinite ease-in-out;
        }

        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 60px rgba(245, 158, 11, 0.4); }
            50% { box-shadow: 0 0 80px rgba(245, 158, 11, 0.6); }
        }

        /* AI Cards */
        .ai-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .ai-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s ease;
        }

        .ai-card:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-8px);
            border-color: rgba(245, 158, 11, 0.3);
        }

        .ai-card-icon {
            width: 80px;
            height: 80px;
            background: var(--gradient-primary);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            color: white;
            box-shadow: 0 10px 30px rgba(5, 150, 105, 0.3);
        }

        .ai-card h4 {
            font-size: 1.25rem;
            font-weight: 700;
            color: white;
            margin-bottom: 0.75rem;
        }

        .ai-card p {
            font-size: 0.95rem;
            color: rgba(255, 255, 255, 0.7);
            line-height: 1.6;
        }

        /* ============================================
           EXCHANGE SECTION
        ============================================ */
        .exchange-section {
            background: var(--off-white);
        }

        .exchange-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
        }

        .exchange-visual {
            position: relative;
        }

        .exchange-illustration {
            background: var(--gradient-primary);
            border-radius: 30px;
            padding: 3rem;
            position: relative;
            overflow: hidden;
        }

        .exchange-users {
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        .exchange-user {
            text-align: center;
            color: white;
        }

        .user-avatar {
            width: 100px;
            height: 100px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            margin: 0 auto 1rem;
            border: 3px solid rgba(255, 255, 255, 0.3);
        }

        .exchange-arrow {
            font-size: 2.5rem;
            color: var(--secondary-light);
            animation: exchange-pulse 2s infinite ease-in-out;
        }

        @keyframes exchange-pulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.2); opacity: 0.8; }
        }

        .exchange-text h3 {
            font-size: 2.25rem;
            font-weight: 800;
            color: var(--text-dark);
            margin-bottom: 1rem;
            line-height: 1.2;
        }

        .exchange-text > p {
            font-size: 1.1rem;
            color: var(--text-medium);
            margin-bottom: 2rem;
            line-height: 1.7;
        }

        .exchange-features {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .exchange-feature {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem;
            background: white;
            border-radius: 12px;
            box-shadow: var(--shadow-sm);
        }

        .exchange-feature i {
            color: var(--primary);
            font-size: 1.25rem;
        }

        .exchange-feature span {
            font-weight: 500;
            color: var(--text-dark);
            font-size: 0.95rem;
        }

        /* ============================================
           HOW IT WORKS
        ============================================ */
        .how-it-works {
            background: var(--white);
        }

        .steps-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 3rem;
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
        }

        .steps-line {
            position: absolute;
            top: 60px;
            left: 15%;
            right: 15%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary) 0%, var(--secondary) 100%);
            border-radius: 10px;
            z-index: 0;
        }

        .step-card {
            background: var(--white);
            border-radius: 24px;
            padding: 2.5rem;
            text-align: center;
            position: relative;
            z-index: 1;
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }

        .step-card:hover {
            border-color: var(--primary);
            box-shadow: var(--shadow-lg);
            transform: translateY(-8px);
        }

        .step-number {
            width: 70px;
            height: 70px;
            background: var(--gradient-primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            font-weight: 800;
            margin: 0 auto 1.5rem;
            box-shadow: 0 10px 30px rgba(5, 150, 105, 0.3);
        }

        .step-icon {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 1.25rem;
        }

        .step-card h3 {
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 0.75rem;
        }

        .step-card p {
            color: var(--text-medium);
            font-size: 0.95rem;
            line-height: 1.6;
        }

        /* ============================================
           CTA SECTION
        ============================================ */
        .cta-section {
            background: var(--gradient-hero);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3z' fill='%23ffffff' fill-opacity='0.03' fill-rule='evenodd'/%3E%3C/svg%3E");
        }

        .cta-content {
            position: relative;
            z-index: 1;
            max-width: 700px;
            margin: 0 auto;
            color: white;
        }

        .cta-icon {
            font-size: 4rem;
            margin-bottom: 1.5rem;
            color: var(--secondary-light);
        }

        .cta-title {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 1rem;
            line-height: 1.2;
        }

        .cta-text {
            font-size: 1.2rem;
            opacity: 0.9;
            margin-bottom: 2.5rem;
            line-height: 1.7;
        }

        .cta-buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        /* ============================================
           FOOTER
        ============================================ */
        .footer {
            background: var(--darker);
            color: white;
            padding: 80px 5% 30px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 3rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-brand .logo {
            margin-bottom: 1.5rem;
        }

        .footer-brand p {
            color: var(--text-light);
            font-size: 0.95rem;
            line-height: 1.7;
            margin-bottom: 1.5rem;
        }

        .social-links {
            display: flex;
            gap: 0.75rem;
        }

        .social-link {
            width: 45px;
            height: 45px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-link:hover {
            background: var(--gradient-primary);
            transform: translateY(-3px);
        }

        .footer-links h4 {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: white;
        }

        .footer-links ul {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 0.75rem;
        }

        .footer-links a {
            color: var(--text-light);
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }

        .footer-links a:hover {
            color: var(--primary-light);
            padding-left: 5px;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 4rem;
            padding-top: 2rem;
            text-align: center;
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .footer-bottom a {
            color: var(--primary-light);
            text-decoration: none;
        }

        /* ============================================
           ANIMATIONS
        ============================================ */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* ============================================
           RESPONSIVE DESIGN
        ============================================ */
        @media (max-width: 1024px) {
            .hero-container,
            .ai-content,
            .exchange-content {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .hero-content {
                order: 1;
            }

            .hero-visual {
                order: 2;
                margin-top: 2rem;
            }

            .hero-description {
                margin: 0 auto 2.5rem;
            }

            .hero-buttons {
                justify-content: center;
            }

            .hero-stats {
                justify-content: center;
            }

            .ai-features-list {
                text-align: left;
            }

            .ai-cards {
                grid-template-columns: 1fr;
            }

            .steps-line {
                display: none;
            }

            .steps-container {
                grid-template-columns: 1fr;
            }

            .footer-content {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 0.75rem 5%;
            }

            .nav-links, .nav-buttons {
                display: none;
            }

            .mobile-menu-btn {
                display: block;
            }

            .hero {
                padding: 100px 5% 60px;
            }

            .hero-title {
                font-size: 2.5rem;
            }

            .hero-description {
                font-size: 1rem;
            }

            .hero-stats {
                flex-wrap: wrap;
                gap: 2rem;
            }

            .stat-number {
                font-size: 2rem;
            }

            .section {
                padding: 60px 5%;
            }

            .section-title {
                font-size: 2rem;
            }

            .exchange-features {
                grid-template-columns: 1fr;
            }

            .cta-title {
                font-size: 2rem;
            }

            .footer-content {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .social-links {
                justify-content: center;
            }

            .floating-card {
                display: none;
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
            <li><a href="#home">Home</a></li>
            <li><a href="#books">Trending</a></li>
            <li><a href="recommendations.php">AI Picks</a></li>
            <li><a href="#exchange">Exchange</a></li>
            <li><a href="search.php">Search</a></li>
            <li><a href="wishlist.php">Wishlist</a></li>
        </ul>
        <div class="nav-buttons" id="navButtons">
            <?php if ($isLoggedIn): ?>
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

    <!-- Hero Section -->
    <section class="hero" id="home">
        <!-- Background Elements -->
        <div class="hero-bg-elements">
            <div class="bg-circle bg-circle-1"></div>
            <div class="bg-circle bg-circle-2"></div>
            <div class="bg-circle bg-circle-3"></div>
        </div>

        <!-- Floating Icons -->
        <div class="floating-icons">
            <i class="fas fa-book floating-icon" style="top: 15%; left: 8%; animation-delay: 0s;"></i>
            <i class="fas fa-bookmark floating-icon" style="top: 25%; right: 12%; animation-delay: -3s;"></i>
            <i class="fas fa-star floating-icon" style="bottom: 30%; left: 15%; animation-delay: -6s;"></i>
            <i class="fas fa-heart floating-icon" style="bottom: 20%; right: 8%; animation-delay: -9s;"></i>
            <i class="fas fa-lightbulb floating-icon" style="top: 45%; left: 5%; animation-delay: -12s;"></i>
        </div>

        <div class="hero-container">
            <div class="hero-content">
                <div class="hero-badge">
                    <i class="fas fa-sparkles"></i>
                    AI-Powered Book Platform
                </div>
                <h1 class="hero-title">
                    Discover Your Next<br>
                    <span>Favorite Book</span>
                </h1>
                <p class="hero-description">
                    Experience the future of reading with AI-powered recommendations, 
                    seamless book exchanges, and a vibrant community of book lovers.
                </p>
                <div class="hero-buttons">
                    <a href="search.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-compass"></i>
                        Explore Books
                    </a>
                    <a href="signup.php" class="btn btn-light btn-lg">
                        <i class="fas fa-rocket"></i>
                        Join Free
                    </a>
                </div>
                <div class="hero-stats">
                    <div class="stat-item">
                        <div class="stat-number">1M+</div>
                        <div class="stat-label">Books Database</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">100+</div>
                        <div class="stat-label">Book Genres</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">24/7</div>
                        <div class="stat-label">AI Assistance</div>
                    </div>
                </div>
            </div>

            <div class="hero-visual">
                <div class="hero-image-container">
                    <!-- Floating Cards -->
                    <div class="floating-card floating-card-1">
                        <div class="mini-book">
                            <div class="mini-book-cover"></div>
                            <div class="mini-book-info">
                                <h5>Atomic Habits</h5>
                                <p>James Clear</p>
                            </div>
                        </div>
                    </div>
                    <div class="floating-card floating-card-2">
                        <div class="mini-book">
                            <div class="mini-book-cover" style="background: var(--gradient-secondary);"></div>
                            <div class="mini-book-info">
                                <h5>Deep Work</h5>
                                <p>Cal Newport</p>
                            </div>
                        </div>
                    </div>

                    <!-- Main Card -->
                    <div class="hero-main-card">
                        <div class="book-preview">
                            <div class="book-cover-preview">
                                <i class="fas fa-book"></i>
                            </div>
                            <div class="book-details-preview">
                                <h4>Featured Book</h4>
                                <p>Personalized for you</p>
                                <div class="rating-preview">★★★★★ 4.9</div>
                            </div>
                        </div>
                        <div class="ai-suggestion-card">
                            <div class="ai-icon">
                                <i class="fas fa-robot"></i>
                            </div>
                            <div class="ai-text">
                                <small>AI Recommendation</small>
                                <p>Based on your reading taste</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Books Section -->
    <section class="section featured-section" id="books">
        <div class="section-header">
            <div class="section-badge">
                <i class="fas fa-fire"></i>
                Trending Now
            </div>
            <h2 class="section-title">Popular Books This Week</h2>
            <p class="section-subtitle">Discover what readers around the world are enjoying right now</p>
        </div>

        <div class="books-grid" id="booksGrid">
            <div class="loading-container" id="loadingBooks">
                <div class="loading-spinner"></div>
                <p>Loading trending books...</p>
            </div>
        </div>
    </section>

    <!-- AI Recommendations Section -->
    <section class="section ai-section" id="ai">
        <div class="section-header">
            <div class="section-badge">
                <i class="fas fa-brain"></i>
                Powered by AI
            </div>
            <h2 class="section-title">Intelligent Recommendations</h2>
            <p class="section-subtitle">Our AI learns your reading preferences to suggest books you'll love</p>
        </div>

        <div class="ai-content">
            <div class="ai-features-list">
                <div class="ai-feature">
                    <div class="ai-feature-icon">
                        <i class="fas fa-fingerprint"></i>
                    </div>
                    <div class="ai-feature-text">
                        <h4>Personalized Analysis</h4>
                        <p>Our AI analyzes your reading history, preferences, and ratings to build a unique profile of your literary taste.</p>
                    </div>
                </div>
                <div class="ai-feature">
                    <div class="ai-feature-icon">
                        <i class="fas fa-magic"></i>
                    </div>
                    <div class="ai-feature-text">
                        <h4>Smart Suggestions</h4>
                        <p>Get book recommendations that match your mood, interests, and reading goals with remarkable accuracy.</p>
                    </div>
                </div>
                <div class="ai-feature">
                    <div class="ai-feature-icon">
                        <i class="fas fa-sync-alt"></i>
                    </div>
                    <div class="ai-feature-text">
                        <h4>Continuous Learning</h4>
                        <p>The more you read and rate, the smarter your recommendations become. Your AI assistant evolves with you.</p>
                    </div>
                </div>
            </div>

            <div class="ai-visual">
                <div class="ai-brain-container">
                    <div class="ai-brain-ring ring-1"></div>
                    <div class="ai-brain-ring ring-2"></div>
                    <div class="ai-brain-ring ring-3"></div>
                    <div class="ai-brain-center">
                        <i class="fas fa-brain"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="ai-cards">
            <div class="ai-card">
                <div class="ai-card-icon">
                    <i class="fas fa-book-reader"></i>
                </div>
                <h4>Genre Matching</h4>
                <p>Find books in your favorite genres with precision accuracy and discover new genres you might love.</p>
            </div>
            <div class="ai-card">
                <div class="ai-card-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h4>Similar Readers</h4>
                <p>See what other readers with similar tastes are enjoying and get inspired by their collections.</p>
            </div>
            <div class="ai-card">
                <div class="ai-card-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h4>Rating Prediction</h4>
                <p>Know how likely you are to enjoy a book before you start reading it.</p>
            </div>
        </div>
    </section>

    <!-- Book Exchange Section -->
    <section class="section exchange-section" id="exchange">
        <div class="section-header">
            <div class="section-badge">
                <i class="fas fa-exchange-alt"></i>
                Community
            </div>
            <h2 class="section-title">Book Exchange Network</h2>
            <p class="section-subtitle">Connect with fellow readers and swap books in your community</p>
        </div>

        <div class="exchange-content">
            <div class="exchange-visual">
                <div class="exchange-illustration">
                    <div class="exchange-users">
                        <div class="exchange-user">
                            <div class="user-avatar">
                                <i class="fas fa-user"></i>
                            </div>
                            <p>You</p>
                        </div>
                        <div class="exchange-arrow">
                            <i class="fas fa-exchange-alt"></i>
                        </div>
                        <div class="exchange-user">
                            <div class="user-avatar">
                                <i class="fas fa-user-friends"></i>
                            </div>
                            <p>Readers</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="exchange-text">
                <h3>Share the Joy of Reading</h3>
                <p>Why let books gather dust when you can share them? Our peer-to-peer exchange platform connects you with readers in your area who are eager to swap books.</p>
                
                <div class="exchange-features">
                    <div class="exchange-feature">
                        <i class="fas fa-shield-alt"></i>
                        <span>Secure Exchanges</span>
                    </div>
                    <div class="exchange-feature">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Location-Based</span>
                    </div>
                    <div class="exchange-feature">
                        <i class="fas fa-star"></i>
                        <span>User Ratings</span>
                    </div>
                    <div class="exchange-feature">
                        <i class="fas fa-bell"></i>
                        <span>Wishlist Alerts</span>
                    </div>
                </div>

                <a href="exchange.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-handshake"></i>
                    Start Exchanging
                </a>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="section how-it-works" id="how-it-works">
        <div class="section-header">
            <div class="section-badge">
                <i class="fas fa-info-circle"></i>
                Simple Process
            </div>
            <h2 class="section-title">How It Works</h2>
            <p class="section-subtitle">Get started in just three simple steps</p>
        </div>

        <div class="steps-container">
            <div class="steps-line"></div>
            
            <div class="step-card">
                <div class="step-number">1</div>
                <div class="step-icon">
                    <i class="fas fa-search"></i>
                </div>
                <h3>Discover Books</h3>
                <p>Browse our extensive library powered by Google Books. Find any book by title, author, or genre.</p>
            </div>

            <div class="step-card">
                <div class="step-number">2</div>
                <div class="step-icon">
                    <i class="fas fa-robot"></i>
                </div>
                <h3>Get AI Picks</h3>
                <p>Let our AI analyze your preferences and suggest personalized book recommendations.</p>
            </div>

            <div class="step-card">
                <div class="step-number">3</div>
                <div class="step-icon">
                    <i class="fas fa-handshake"></i>
                </div>
                <h3>Exchange & Read</h3>
                <p>Connect with other readers, exchange books, and expand your library for free.</p>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section cta-section">
        <div class="cta-content">
            <div class="cta-icon">
                <i class="fas fa-rocket"></i>
            </div>
            <h2 class="cta-title">Ready to Start Reading?</h2>
            <p class="cta-text">Join thousands of book lovers on Book Sphere. Discover new books, exchange with readers, and let AI be your personal librarian.</p>
            <div class="cta-buttons">
                <a href="signup.php" class="btn btn-primary btn-lg" style="background: white; color: var(--primary);">
                    <i class="fas fa-user-plus"></i>
                    Create Free Account
                </a>
                <a href="search.php" class="btn btn-light btn-lg">
                    <i class="fas fa-search"></i>
                    Browse Books
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-brand">
                <a href="index.php" class="logo">
                    <div class="logo-icon">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <span>Book Sphere</span>
                </a>
                <p>Your AI-powered companion for discovering, reviewing, and exchanging books. Join our community of passionate readers today.</p>
                <div class="social-links">
                    <a href="https://www.facebook.com" class="social-link" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://www.twitter.com" class="social-link" target="_blank"><i class="fab fa-twitter"></i></a>
                    <a href="https://www.instagram.com" class="social-link" target="_blank"><i class="fab fa-instagram"></i></a>
                </div>
            </div>

            <div class="footer-links">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="search.php">Search Books</a></li>
                    <li><a href="exchange.php">Book Exchange</a></li>
                    <li><a href="recommendations.php">Recommendations</a></li>
                    <li><a href="wishlist.php">My Wishlist</a></li>
                    <li><a href="login.php">Login</a></li>
                </ul>
            </div>

            <div class="footer-links">
                <h4>Contact</h4>
                <ul>
                    <li><a href="mailto:booksphere051@gmail.com"><i class="fas fa-envelope"></i> booksphere051@gmail.com</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2026 <a href="#">Book Sphere</a>. All rights reserved. | Built with ❤️ for BCA Capstone Project</p>
        </div>
    </footer>

    <script>
        // Auth state
        let isUserLoggedIn = false;
        let currentUser = null;

        // Check authentication and update navbar
        async function checkAuthAndUpdateNav() {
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
                    console.log('✅ Logged in as:', data.user.username);
                    return true;
                } else {
                    isUserLoggedIn = false;
                    currentUser = null;
                    updateNavbar(false, null);
                    return false;
                }
            } catch (error) {
                console.log('Auth check failed:', error);
                isUserLoggedIn = false;
                currentUser = null;
                updateNavbar(false, null);
                return false;
            }
        }

        // Update navbar based on auth state
        function updateNavbar(loggedIn, user) {
            const navButtons = document.getElementById('navButtons');
            if (!navButtons) return;

            if (loggedIn && user) {
                const displayName = user.full_name || user.username || 'User';
                const initials = displayName.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2);
                navButtons.innerHTML = `
                    <div class="user-menu" style="display: flex; align-items: center; gap: 1rem;">
                        <span style="color: var(--primary); font-weight: 500;">
                            <i class="fas fa-user-circle"></i> ${displayName}
                        </span>
                        <button onclick="logout()" class="btn btn-ghost" style="padding: 0.5rem 1rem;">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </div>
                `;
            } else {
                navButtons.innerHTML = `
                    <a href="login.php" class="btn btn-ghost">Login</a>
                    <a href="signup.php" class="btn btn-primary">Get Started</a>
                `;
            }
        }

        // Logout function
        async function logout() {
            try {
                await fetch('includes/auth_api.php?action=logout', { 
                    method: 'POST',
                    credentials: 'include',  // Include sessionid cookie
                    headers: {
                        'Content-Type': 'application/json'
                    }
                });
            } catch (error) {
                console.log('Logout error:', error);
            }
            isUserLoggedIn = false;
            currentUser = null;
            updateNavbar(false, null);
            window.location.href = 'index.php';
        }

        // Alias for logout (used by navbar button)
        async function logoutUser() {
            await logout();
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

        // Smooth Scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Intersection Observer for Animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.section-header, .step-card, .ai-card, .ai-feature, .exchange-feature').forEach(el => {
            el.classList.add('fade-in');
            observer.observe(el);
        });

        // Google Books API
        const GOOGLE_BOOKS_API_KEY = 'AIzaSyDGiZU0CgqDB5k3i9GT9huU-skAOYt7onc';
        const GOOGLE_BOOKS_API_URL = 'https://www.googleapis.com/books/v1/volumes';

        const trendingCategories = [
            'bestseller fiction 2024',
            'popular self help books',
            'trending technology books',
            'top rated fantasy novels'
        ];

        function getStarRating(rating) {
            const fullStars = Math.floor(rating || 0);
            const emptyStars = 5 - fullStars;
            return '★'.repeat(fullStars) + '☆'.repeat(emptyStars);
        }

        function getBadge(index) {
            const badges = ['🔥 Hot', '⭐ Popular', '✨ New', '💎 Must Read', '🏆 Top Pick', '❤️ Loved', '📈 Trending', '👑 Best'];
            return badges[index % badges.length];
        }

        function createBookCard(book, index) {
            const volumeInfo = book.volumeInfo || {};
            const title = volumeInfo.title || 'Unknown Title';
            const authors = volumeInfo.authors ? volumeInfo.authors.join(', ') : 'Unknown Author';
            const rating = volumeInfo.averageRating || (Math.random() * 1.5 + 3.5);
            const ratingsCount = volumeInfo.ratingsCount || Math.floor(Math.random() * 1000) + 100;
            const thumbnail = volumeInfo.imageLinks?.thumbnail?.replace('http:', 'https:') || '';
            const bookId = book.id;

            return `
                <div class="book-card fade-in visible">
                    <div class="book-cover">
                        <span class="book-badge">${getBadge(index)}</span>
                        ${thumbnail ? 
                            `<img src="${thumbnail}" alt="${title}" onerror="this.style.display='none'; this.parentElement.innerHTML += '<i class=\\'fas fa-book\\' style=\\'font-size:4rem;color:var(--primary);\\'></i>';">` : 
                            `<i class="fas fa-book" style="font-size:4rem;color:var(--primary);"></i>`
                        }
                    </div>
                    <div class="book-info">
                        <h3 class="book-title">${title.length > 35 ? title.substring(0, 35) + '...' : title}</h3>
                        <p class="book-author">by ${authors.length > 30 ? authors.substring(0, 30) + '...' : authors}</p>
                        <div class="book-rating">
                            <span class="stars">${getStarRating(rating)}</span>
                            <span class="rating-text">${rating.toFixed(1)} (${ratingsCount.toLocaleString()})</span>
                        </div>
                        <a href="book-detail.php?id=${bookId}" class="btn btn-primary">View Details</a>
                    </div>
                </div>
            `;
        }

        async function loadFeaturedBooks() {
            const booksGrid = document.getElementById('booksGrid');
            
            try {
                const randomCategory = trendingCategories[Math.floor(Math.random() * trendingCategories.length)];
                const response = await fetch(
                    `${GOOGLE_BOOKS_API_URL}?q=${encodeURIComponent(randomCategory)}&maxResults=8&orderBy=relevance&key=${GOOGLE_BOOKS_API_KEY}`
                );
                
                if (!response.ok) throw new Error('Failed to fetch books');
                
                const data = await response.json();
                const books = data.items || [];
                
                if (books.length === 0) throw new Error('No books found');
                
                booksGrid.innerHTML = books.map((book, index) => createBookCard(book, index)).join('');
                
                document.querySelectorAll('.book-card').forEach(el => {
                    el.classList.add('fade-in');
                    observer.observe(el);
                });
                
                console.log('✅ Books loaded successfully!');
                
            } catch (error) {
                console.error('Error loading books:', error);
                booksGrid.innerHTML = `
                    <div style="grid-column: 1/-1; text-align: center; padding: 4rem;">
                        <i class="fas fa-exclamation-circle" style="font-size: 4rem; color: var(--secondary); margin-bottom: 1.5rem;"></i>
                        <h3 style="margin-bottom: 0.5rem;">Unable to load books</h3>
                        <p style="color: var(--text-medium); margin-bottom: 1.5rem;">Please check your connection and try again.</p>
                        <button onclick="loadFeaturedBooks()" class="btn btn-primary">
                            <i class="fas fa-redo"></i> Retry
                        </button>
                    </div>
                `;
            }
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', async () => {
            await checkAuthAndUpdateNav();
            loadFeaturedBooks();
            console.log('📚 Book Sphere loaded!');
        });
    </script>
</body>
</html>