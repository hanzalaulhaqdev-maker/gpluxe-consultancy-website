<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Simple auth (replace with proper authentication in production)
$admin_password = 'gpluxe2024';
$logged_in = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

if (!$logged_in && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'])) {
    if ($_POST['password'] === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
        $logged_in = true;
    }
}

if (!$logged_in) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GPLuxe Admin</title>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Montserrat', sans-serif; background: #0a0a0a; color: #f5e6c8; display: flex; justify-content: center; align-items: center; height: 100vh; }
.login-box { background: linear-gradient(145deg, rgba(20,20,20,0.9), rgba(10,10,10,0.95)); border: 1px solid rgba(201,168,76,0.15); padding: 3rem; text-align: center; max-width: 400px; width: 90%; }
.login-box h1 { font-family: 'Cormorant Garamond', serif; font-size: 2rem; font-weight: 300; letter-spacing: 0.2em; color: #c9a84c; margin-bottom: 2rem; }
.login-box input { width: 100%; background: transparent; border: none; border-bottom: 1px solid rgba(201,168,76,0.2); padding: 1rem 0; color: #f5e6c8; font-size: 0.9rem; outline: none; margin-bottom: 1.5rem; }
.login-box input::placeholder { color: #8a8478; }
.login-box button { width: 100%; padding: 1rem; background: rgba(201,168,76,0.1); border: 1px solid #c9a84c; color: #c9a84c; font-size: 0.8rem; letter-spacing: 0.2em; text-transform: uppercase; cursor: pointer; transition: all 0.4s ease; }
.login-box button:hover { background: rgba(201,168,76,0.2); }
</style>
</head>
<body>
<div class="login-box">
    <h1>GPLuxe</h1>
    <form method="POST">
        <input type="password" name="password" placeholder="Enter admin password" required autofocus>
        <button type="submit">Access Dashboard</button>
    </form>
</div>
</body>
</html>
<?php
    exit;
}

// Fetch data
$contacts = [];
$testimonials = [];
$portfolio_items = [];

if ($pdo) {
    try {
        $contacts = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC LIMIT 50")->fetchAll();
        $testimonials = $pdo->query("SELECT * FROM testimonials ORDER BY sort_order, created_at DESC")->fetchAll();
        $portfolio_items = $pdo->query("SELECT * FROM portfolio ORDER BY sort_order, year DESC")->fetchAll();
    } catch (Exception $e) {}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GPLuxe Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
:root { --gold: #c9a84c; --champagne: #f5e6c8; --black: #0a0a0a; --gray-warm: #8a8478; }
body { font-family: 'Montserrat', sans-serif; background: var(--black); color: var(--champagne); }
.sidebar { background: #050505; min-height: 100vh; border-right: 1px solid rgba(201,168,76,0.1); padding: 2rem 1rem; }
.sidebar-brand { font-family: 'Cormorant Garamond', serif; font-size: 1.5rem; color: var(--gold); text-align: center; margin-bottom: 2rem; letter-spacing: 0.15em; }
.sidebar-nav { list-style: none; padding: 0; }
.sidebar-nav li { margin-bottom: 0.5rem; }
.sidebar-nav a { display: block; padding: 0.75rem 1rem; color: var(--gray-warm); text-decoration: none; font-size: 0.85rem; border-radius: 4px; transition: all 0.3s ease; }
.sidebar-nav a:hover, .sidebar-nav a.active { background: rgba(201,168,76,0.1); color: var(--champagne); }
.sidebar-nav i { width: 24px; color: var(--gold); }
.main-content { padding: 2rem; }
.card-luxury { background: linear-gradient(145deg, rgba(20,20,20,0.8), rgba(10,10,10,0.9)); border: 1px solid rgba(201,168,76,0.08); }
.card-luxury .card-header { background: transparent; border-bottom: 1px solid rgba(201,168,76,0.1); color: var(--gold); font-size: 0.8rem; letter-spacing: 0.15em; text-transform: uppercase; }
.table-luxury { color: var(--champagne); }
.table-luxury thead th { border-bottom: 1px solid rgba(201,168,76,0.2); color: var(--gold); font-weight: 400; font-size: 0.75rem; letter-spacing: 0.1em; text-transform: uppercase; }
.table-luxury td { border-bottom: 1px solid rgba(201,168,76,0.05); font-size: 0.85rem; vertical-align: middle; }
.badge-status { padding: 0.35rem 0.75rem; font-size: 0.7rem; font-weight: 400; letter-spacing: 0.05em; }
.badge-new { background: rgba(201,168,76,0.15); color: var(--gold); }
.badge-contacted { background: rgba(100,200,100,0.15); color: #64c864; }
.stat-card { text-align: center; padding: 1.5rem; }
.stat-number { font-family: 'Cormorant Garamond', serif; font-size: 2.5rem; color: var(--gold); }
.stat-label { font-size: 0.7rem; color: var(--gray-warm); letter-spacing: 0.1em; text-transform: uppercase; margin-top: 0.5rem; }
</style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar">
            <div class="sidebar-brand">GPLuxe</div>
            <ul class="sidebar-nav">
                <li><a href="#dashboard" class="active"><i class="fas fa-chart-line"></i> Dashboard</a></li>
                <li><a href="#contacts"><i class="fas fa-envelope"></i> Contacts</a></li>
                <li><a href="#testimonials"><i class="fas fa-star"></i> Testimonials</a></li>
                <li><a href="#portfolio"><i class="fas fa-briefcase"></i> Portfolio</a></li>
                <li><a href="../index.php" target="_blank"><i class="fas fa-external-link-alt"></i> View Site</a></li>
                <li><a href="?logout=1"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>
        <div class="col-md-10 main-content">
            <h2 style="font-family:'Cormorant Garamond',serif; font-weight:300; margin-bottom:2rem;">Dashboard</h2>

            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="card card-luxury stat-card">
                        <div class="stat-number"><?php echo count($contacts); ?></div>
                        <div class="stat-label">Total Inquiries</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-luxury stat-card">
                        <div class="stat-number"><?php echo count(array_filter($contacts, fn($c) => $c['status'] === 'new')); ?></div>
                        <div class="stat-label">New Requests</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-luxury stat-card">
                        <div class="stat-number"><?php echo count($testimonials); ?></div>
                        <div class="stat-label">Testimonials</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-luxury stat-card">
                        <div class="stat-number"><?php echo count($portfolio_items); ?></div>
                        <div class="stat-label">Portfolio Items</div>
                    </div>
                </div>
            </div>

            <div class="card card-luxury mb-4" id="contacts">
                <div class="card-header">Recent Inquiries</div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-luxury mb-0">
                            <thead><tr><th>Name</th><th>Email</th><th>Service</th><th>Date</th><th>Status</th></tr></thead>
                            <tbody>
                                <?php if (empty($contacts)): ?>
                                <tr><td colspan="5" class="text-center py-4" style="color:var(--gray-warm);">No inquiries yet</td></tr>
                                <?php else: foreach ($contacts as $c): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($c['name']); ?></td>
                                    <td><?php echo htmlspecialchars($c['email']); ?></td>
                                    <td><?php echo htmlspecialchars($c['service'] ?? 'N/A'); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($c['created_at'])); ?></td>
                                    <td><span class="badge badge-status badge-<?php echo $c['status']; ?>"><?php echo ucfirst($c['status']); ?></span></td>
                                </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card card-luxury mb-4" id="testimonials">
                <div class="card-header">Testimonials</div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-luxury mb-0">
                            <thead><tr><th>Name</th><th>Title</th><th>Company</th><th>Rating</th><th>Status</th></tr></thead>
                            <tbody>
                                <?php if (empty($testimonials)): ?>
                                <tr><td colspan="5" class="text-center py-4" style="color:var(--gray-warm);">No testimonials yet</td></tr>
                                <?php else: foreach ($testimonials as $t): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($t['name']); ?></td>
                                    <td><?php echo htmlspecialchars($t['title']); ?></td>
                                    <td><?php echo htmlspecialchars($t['company']); ?></td>
                                    <td><?php echo str_repeat('★', $t['rating']); ?></td>
                                    <td><?php echo $t['active'] ? '<span style="color:#64c864">Active</span>' : '<span style="color:#8a8478">Inactive</span>'; ?></td>
                                </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card card-luxury" id="portfolio">
                <div class="card-header">Portfolio / Experience</div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-luxury mb-0">
                            <thead><tr><th>Title</th><th>Category</th><th>Location</th><th>Year</th><th>Scope</th></tr></thead>
                            <tbody>
                                <?php if (empty($portfolio_items)): ?>
                                <tr><td colspan="5" class="text-center py-4" style="color:var(--gray-warm);">No portfolio items yet</td></tr>
                                <?php else: foreach ($portfolio_items as $p): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($p['title']); ?></td>
                                    <td><?php echo htmlspecialchars($p['category']); ?></td>
                                    <td><?php echo htmlspecialchars($p['location']); ?></td>
                                    <td><?php echo $p['year']; ?></td>
                                    <td><?php echo htmlspecialchars($p['scope']); ?></td>
                                </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
