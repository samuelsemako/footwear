<?php
// login.php

require_once 'config/database.php';
require_once 'src/auth.php';

init_session();

// Handle Logout Action
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
    header('Location: login.php?loggedout=1');
    exit;
}

// Redirect if already logged in
if (is_admin_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$success = '';

if (isset($_GET['loggedout']) && $_GET['loggedout'] == 1) {
    $success = 'You have logged out of the admin database.';
}

// Process Post Credentials
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $csrf_token = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
    
    if (!verify_csrf_token($csrf_token)) {
        $error = 'Security check failed. Please refresh and try again.';
    } elseif (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = :username LIMIT 1");
            $stmt->execute(['username' => $username]);
            $admin = $stmt->fetch();
            
            if ($admin && password_verify($password, $admin['password_hash'])) {
                session_regenerate_id(true);
                
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                
                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Invalid credentials. Access Denied.';
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = 'Internal database error. Please try again later.';
        }
    }
}

$token = get_csrf_token();

// Set login-specific SEO tags
$seo_title = "Admin Login | KlassicHighdee";
$seo_desc = "Secure curator dashboard access portal for KlassicHighdee bespoke showroom management.";
$seo_type = "website";

require_once 'templates/header.php';
?>

<section class="relative max-w-md mx-auto px-4 py-16 sm:py-20 flex flex-col justify-center min-h-[75vh] z-10 overflow-hidden bg-[#130b07]">
    <!-- Ambient Floating Auras -->
    <div class="absolute top-10 left-10 w-48 h-48 bg-[#dfba6b]/10 rounded-full blur-[80px] pointer-events-none animate-float-slow"></div>
    <div class="absolute bottom-10 right-10 w-48 h-48 bg-[#b58c3d]/10 rounded-full blur-[80px] pointer-events-none animate-float-medium" style="animation-delay: 1.5s;"></div>

    <div class="relative bg-[#1c110a]/70 backdrop-blur-xl border border-[#dfba6b]/15 p-6 sm:p-8 rounded-2xl sm:rounded-3xl shadow-xl shadow-black/40 z-10 animate-float-medium">
        
        <!-- Header -->
        <div class="text-center flex flex-col items-center mb-6 sm:mb-8">
            <div class="h-12 w-12 overflow-hidden rounded-full border border-[#dfba6b]/30 bg-[#0c0705] flex items-center justify-center p-0.5 mb-3 shadow-md animate-pulse-glow">
                <img src="<?= $base_url ?>/public/logo.png" alt="KlassicHighdee Logo" class="h-full w-full object-contain">
            </div>
            <h1 class="font-serif text-2xl font-bold bg-gradient-to-r from-[#b58c3d] to-[#dfba6b] bg-clip-text text-transparent uppercase tracking-wider">Admin Portal</h1>
            <p class="text-[10px] text-coffee-latte font-light mt-1">Authenticate credentials to manage gallery showroom.</p>
        </div>
        
        <!-- Alerts -->
        <?php if (!empty($error)): ?>
            <div class="bg-red-950/40 border border-red-900/50 text-red-400 text-[11px] font-light px-4 py-3 rounded-2xl mb-6 tracking-wide">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($success)): ?>
            <div class="bg-emerald-950/40 border border-emerald-900/50 text-emerald-400 text-[11px] font-light px-4 py-3 rounded-2xl mb-6 tracking-wide">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>
        
        <!-- Form -->
        <form action="login.php" method="POST" class="space-y-4 sm:space-y-5">
            <!-- CSRF Token -->
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($token) ?>">
            
            <!-- Username Input -->
            <div class="flex flex-col space-y-1">
                <label for="username" class="text-[10px] uppercase tracking-wider text-[#dfba6b] font-semibold px-2">Username</label>
                <input 
                    type="text" 
                    name="username" 
                    id="username" 
                    required 
                    autocomplete="username"
                    class="w-full bg-[#130b07]/50 border border-[#dfba6b]/15 px-4 py-3 rounded-full text-xs text-[#fcfaf7] placeholder-[#b5a499]/50 focus:outline-none focus:border-[#dfba6b] focus:bg-[#130b07]/80 transition-all duration-300 shadow-inner"
                >
            </div>
            
            <!-- Password Input -->
            <div class="flex flex-col space-y-1">
                <label for="password" class="text-[10px] uppercase tracking-wider text-[#dfba6b] font-semibold px-2">Password</label>
                <input 
                    type="password" 
                    name="password" 
                    id="password" 
                    required 
                    autocomplete="current-password"
                    class="w-full bg-[#130b07]/50 border border-[#dfba6b]/15 px-4 py-3 rounded-full text-xs text-[#fcfaf7] placeholder-[#b5a499]/50 focus:outline-none focus:border-[#dfba6b] focus:bg-[#130b07]/80 transition-all duration-300 shadow-inner"
                >
            </div>
            
            <!-- Submit -->
            <button 
                type="submit" 
                class="w-full btn-gold-gradient text-[#130b07] text-[11px] tracking-widest uppercase font-bold py-4 rounded-full shadow-lg focus:outline-none"
            >
                Authorize Admin
            </button>
        </form>
        
        
    </div>
</section>

<?php
require_once 'templates/footer.php';
?>
