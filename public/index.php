<?php
declare(strict_types=1);

session_start();

// Load database connection
require __DIR__ . '/../config/database.php';

// Load helper functions
require __DIR__ . '/../src/Core/helpers.php';

// Expire authenticated sessions after 15 minutes of inactivity.
// This check runs on every request handled by the front controller.
$idleTimeout = 900; // 15 minutes
if (!empty($_SESSION['user_id'])) {
    $lastActivity = (int)($_SESSION['last_activity'] ?? 0);

    if ($lastActivity > 0 && (time() - $lastActivity) >= $idleTimeout) {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $cookie = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $cookie['path'], $cookie['domain'],
                $cookie['secure'], $cookie['httponly']);
        }
        session_destroy();
        header('Location: index.php?route=login&expired=1');
        exit;
    }

    $_SESSION['last_activity'] = time();
}

// Load models
foreach (['User', 'Child', 'Sponsor', 'Donation'] as $model) {
    require __DIR__ . '/../src/Models/' . $model . '.php';
}

// Load controllers
foreach ([
    'AuthController',
    'ChildController',
    'SponsorController',
    'DonationController',
    'ApiController',
    'UserController',
    'ProfileController'
] as $controller) {
    require __DIR__ . '/../src/Controllers/' . $controller . '.php';
}

// Get requested route
$route = trim((string)($_GET['route'] ?? 'home'), '/');

// Public pages are available without an account. Private modules remain protected.
if ($route === '' || $route === 'home') {
    require __DIR__ . '/../src/Views/public/home.php';
    exit;
}

// Initialize authentication controller
$auth = new AuthController($pdo);

// Authentication routes
if ($route === 'login') {
    $auth->login();
    exit;
}

if ($route === 'register') {
    $auth->register();
    exit;
}

if ($route === 'logout') {
    require_login();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verify_csrf();
        $auth->logout();
    }

    http_response_code(405);
    exit('Method not allowed');
}

// All remaining routes require authentication
require_login();

// Initialize API controller
$api = new ApiController($pdo);

// API routes
if ($route === 'api/children-search') {
    $api->childrenSearch();
    exit;
}

if ($route === 'api/sponsors-search') {
    $api->sponsorsSearch();
    exit;
}

if ($route === 'api/donations-search') {
    $api->donationsSearch();
    exit;
}

// Dashboard
if ($route === 'dashboard') {

    $childCount = (new Child($pdo))->count();
    $sponsorCount = (new Sponsor($pdo))->count();

    $donationModel = new Donation($pdo);
    $donationCount = $donationModel->count();
    $donationTotal = $donationModel->total();

    // Dashboard-only visual summaries. These read existing records and do not
    // change any CRUD workflow, table, route, or stored data.
    $monthlyDonationMap = [];
    $monthCursor = new DateTimeImmutable('first day of this month');
    for ($i = 5; $i >= 0; $i--) {
        $month = $monthCursor->modify('-' . $i . ' months');
        $monthlyDonationMap[$month->format('Y-m')] = [
            'label' => $month->format('M'),
            'total' => 0.0
        ];
    }
    $monthlyQuery = $pdo->prepare(
        "SELECT DATE_FORMAT(donated_at, '%Y-%m') AS month_key, COALESCE(SUM(amount), 0) AS month_total
         FROM donations
         WHERE donated_at >= :from_date
         GROUP BY DATE_FORMAT(donated_at, '%Y-%m')"
    );
    $monthlyQuery->execute(['from_date' => array_key_first($monthlyDonationMap) . '-01']);
    foreach ($monthlyQuery->fetchAll(PDO::FETCH_ASSOC) as $monthRow) {
        if (isset($monthlyDonationMap[$monthRow['month_key']])) {
            $monthlyDonationMap[$monthRow['month_key']]['total'] = (float)$monthRow['month_total'];
        }
    }
    $monthlyDonationData = array_values($monthlyDonationMap);
    $monthlyDonationMax = max(array_column($monthlyDonationData, 'total')) ?: 1;

    $genderQuery = $pdo->prepare(
        "SELECT gender, COUNT(*) AS total FROM children GROUP BY gender"
    );
    $genderQuery->execute();
    $childGenderCounts = ['Female' => 0, 'Male' => 0];
    foreach ($genderQuery->fetchAll(PDO::FETCH_ASSOC) as $genderRow) {
        if (array_key_exists($genderRow['gender'], $childGenderCounts)) {
            $childGenderCounts[$genderRow['gender']] = (int)$genderRow['total'];
        }
    }
    $genderTotal = array_sum($childGenderCounts);
    $femaleShare = $genderTotal > 0 ? ($childGenderCounts['Female'] / $genderTotal) * 100 : 50;

    require __DIR__ . '/../src/Views/dashboard.php';
    exit;
}

// Initialize module controllers
$children = new ChildController($pdo);
$sponsors = new SponsorController($pdo);
$donations = new DonationController($pdo);
$users = new UserController($pdo);
$profile = new ProfileController($pdo);

// Application routes
switch ($route) {

    // Children
    case 'children':
        $children->index();
        break;

    case 'children/create':
        $children->form();
        break;

    case 'children/edit':
        $children->form((int)($_GET['id'] ?? 0));
        break;

    case 'children/delete':
        $children->delete();
        break;

    // Sponsors
    case 'sponsors':
        $sponsors->index();
        break;

    case 'sponsors/create':
        $sponsors->form();
        break;

    case 'sponsors/edit':
        $sponsors->form((int)($_GET['id'] ?? 0));
        break;

    case 'sponsors/delete':
        $sponsors->delete();
        break;

    // Donations
    case 'donations':
        $donations->index();
        break;

    case 'donations/create':
        $donations->create();
        break;

    case 'donations/edit':
        $donations->edit();
        break;

    case 'donations/delete':
        $donations->delete();
        break;

    // User Management
    case 'users':
        require_admin();
        $users->index();
        break;

    case 'users/create':
        require_admin();
        $users->create();
        break;

    case 'users/edit':
        require_admin();
        $users->edit();
        break;

    case 'users/toggle':
        require_admin();
        $users->toggle();
        break;

    // Main Admin Profile
    case 'profile':
        require_admin();

        if (!is_main_admin()) {
            http_response_code(403);
            exit('Access denied. Main Administrator permission is required.');
        }

        $profile->edit();
        break;

    // Unknown route
    default:
        http_response_code(404);
        $pageTitle = 'Page not found';
        require __DIR__ . '/../src/Views/errors/404.php';
        break;
}
