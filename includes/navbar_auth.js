// Navbar Authentication Handler
// Include this script in all pages with navbar

// Auth state
let isUserLoggedIn = false;
let currentUser = null;

// Check authentication and update navbar
async function checkAuthAndUpdateNav() {
    try {
        const response = await fetch('includes/auth_api.php?action=check');
        const data = await response.json();
        if (data.success && data.user) {
            isUserLoggedIn = true;
            currentUser = data.user;
            updateNavbar(true, data.user);
            console.log('✅ Logged in as:', data.user.username);
            return true;
        }
    } catch (error) {
        console.log('Auth check failed');
    }
    isUserLoggedIn = false;
    currentUser = null;
    updateNavbar(false, null);
    console.log('❌ Not logged in');
    return false;
}

// Update navbar based on auth state
function updateNavbar(loggedIn, user) {
    const navButtons = document.getElementById('navButtons');
    if (!navButtons) return;

    if (loggedIn && user) {
        const displayName = user.full_name || user.username || 'User';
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
        await fetch('includes/auth_api.php?action=logout', { method: 'POST' });
    } catch (error) {
        console.log('Logout error');
    }
    isUserLoggedIn = false;
    currentUser = null;
    updateNavbar(false, null);
    window.location.href = 'index.php';
}

// Auto-initialize when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    checkAuthAndUpdateNav();
});
